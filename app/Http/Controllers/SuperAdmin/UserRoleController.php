<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class UserRoleController extends Controller
{
    private array $allowedRoles = ['pelanggan', 'admin', 'staff', 'superadmin'];

    public function index(Request $request): Response
    {
        $query = User::with('roles')->orderBy('nama');

        if ($request->filled('search')) {
            $search = $request->search;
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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::in($this->allowedRoles)],
            'alamat' => ['nullable', 'string'],
        ]);

        $user = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'alamat' => $validated['alamat'] ?? null,
        ]);

        $user->syncRoles([$validated['role']]);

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

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'role' => ['required', Rule::in($this->allowedRoles)],
            'alamat' => ['nullable', 'string'],
        ]);

        if ($error = $this->validateSuperadminDemotion($user, $validated['role'])) {
            return back()->withErrors(['role' => $error])->withInput();
        }

        $data = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'alamat' => $validated['alamat'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);
        $user->syncRoles([$validated['role']]);

        return redirect()->route('superadmin.users.index')
            ->with('success', "Data dan role {$user->nama} berhasil diperbarui.");
    }

    public function updateRole(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in($this->allowedRoles)],
        ]);

        if ($error = $this->validateSuperadminDemotion($user, $validated['role'])) {
            return back()->withErrors(['role' => $error]);
        }

        $user->update(['role' => $validated['role']]);
        $user->syncRoles([$validated['role']]);

        return back()->with('success', "Role {$user->nama} berhasil diubah menjadi {$validated['role']}.");
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['error' => 'Anda tidak bisa menghapus akun Anda sendiri saat sedang login.']);
        }

        if ($user->role === 'superadmin' && User::where('role', 'superadmin')->count() <= 1) {
            return back()->withErrors(['error' => 'Tidak bisa menghapus akun superadmin terakhir.']);
        }

        $user->syncRoles([]);
        $user->delete();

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
