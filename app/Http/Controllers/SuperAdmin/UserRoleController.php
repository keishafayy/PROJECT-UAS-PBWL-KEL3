<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\StoreUserRequest;
use App\Http\Requests\SuperAdmin\UpdateUserRequest;
use App\Http\Requests\SuperAdmin\UpdateUserRoleRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    private array $allowedRoles = ['pelanggan', 'admin', 'staff', 'superadmin'];

    public function index(Request $request): Response
    {
        $query = User::with('roles')->orderBy('nama');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && in_array($request->role, $this->allowedRoles, true)) {
            $query->where('role', $request->role);
        }

        $users = $query->paginate(15)->withQueryString();

        return Inertia::render('SuperAdmin/Users/Index', [
            'users' => $users,
            'filters' => $request->only(['search', 'role']),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('SuperAdmin/Users/Create', [
            'roles' => $this->allowedRoles,
        ]);
    }

    public function store(StoreUserRequest $request)
    {
        $validated = $request->validated();

        $user = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'alamat' => $validated['alamat'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'is_active' => true,
        ]);

        Role::firstOrCreate(['name' => $validated['role']]);
        $user->syncRoles([$validated['role']]);

        ActivityLogger::log(
            $request->user(),
            'user_created',
            "Superadmin membuat akun {$user->nama} dengan role {$user->role}.",
            $user,
            ['role' => $user->role]
        );

        return redirect()->route('superadmin.users.index')
            ->with('success', "Pengguna {$user->nama} dengan role {$user->role} berhasil ditambahkan.");
    }

    public function edit(User $user): Response
    {
        return Inertia::render('SuperAdmin/Users/Edit', [
            'user' => $user,
            'roles' => $this->allowedRoles,
        ]);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validated();

        if ($error = $this->validateSuperadminDemotion($user, $validated['role'])) {
            return back()->withErrors(['role' => $error])->withInput();
        }

        $oldRole = $user->role;

        $data = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'alamat' => $validated['alamat'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);
        Role::firstOrCreate(['name' => $validated['role']]);
        $user->syncRoles([$validated['role']]);

        ActivityLogger::log(
            $request->user(),
            'user_updated',
            "Superadmin memperbarui akun {$user->nama} (role: {$oldRole} -> {$user->role}).",
            $user,
            ['old_role' => $oldRole, 'new_role' => $user->role]
        );

        return redirect()->route('superadmin.users.index')
            ->with('success', "Data dan role {$user->nama} berhasil diperbarui.");
    }

    public function updateRole(UpdateUserRoleRequest $request, User $user)
    {
        $validated = $request->validated();

        if ($error = $this->validateSuperadminDemotion($user, $validated['role'])) {
            return back()->withErrors(['role' => $error]);
        }

        $oldRole = $user->role;
        $user->update(['role' => $validated['role']]);
        Role::firstOrCreate(['name' => $validated['role']]);
        $user->syncRoles([$validated['role']]);

        ActivityLogger::log(
            $request->user(),
            'user_role_changed',
            "Role {$user->nama} diubah dari {$oldRole} menjadi {$validated['role']}.",
            $user,
            ['old_role' => $oldRole, 'new_role' => $validated['role']]
        );

        return back()->with('success', "Role {$user->nama} berhasil diubah menjadi {$validated['role']}.");
    }

    public function toggleActive(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['error' => 'Anda tidak dapat menonaktifkan akun Anda sendiri.']);
        }

        if ($user->role === 'superadmin' && $user->is_active && User::where('role', 'superadmin')->where('is_active', true)->count() <= 1) {
            return back()->withErrors(['error' => 'Tidak dapat menonaktifkan akun superadmin aktif terakhir.']);
        }

        $newStatus = ! $user->is_active;
        $user->update(['is_active' => $newStatus]);

        ActivityLogger::log(
            $request->user(),
            $newStatus ? 'user_activated' : 'user_deactivated',
            "Akun {$user->nama} " . ($newStatus ? 'diaktifkan kembali.' : 'dinonaktifkan.'),
            $user,
            ['is_active' => $newStatus]
        );

        return back()->with('success', "Akun {$user->nama} berhasil " . ($newStatus ? 'diaktifkan.' : 'dinonaktifkan.'));
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'Anda tidak bisa menghapus akun Anda sendiri saat sedang login.']);
        }

        if ($user->role === 'superadmin' && User::where('role', 'superadmin')->count() <= 1) {
            return back()->withErrors(['error' => 'Tidak bisa menghapus akun superadmin terakhir.']);
        }

        $nama = $user->nama;
        $email = $user->email;
        $user->syncRoles([]);
        $user->delete();

        ActivityLogger::log(
            $request->user(),
            'user_deleted',
            "Akun {$nama} ({$email}) dihapus oleh superadmin.",
            null,
            ['deleted_email' => $email]
        );

        return redirect()->route('superadmin.users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }

    private function validateSuperadminDemotion(User $targetUser, string $newRole): ?string
    {
        if (
            $targetUser->id === auth()->id()
            && $targetUser->role === 'superadmin'
            && $newRole !== 'superadmin'
            && User::where('role', 'superadmin')->count() <= 1
        ) {
            return 'Tidak bisa menurunkan role karena Anda adalah superadmin terakhir.';
        }

        return null;
    }
}
