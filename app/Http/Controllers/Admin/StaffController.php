<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStaffRequest;
use App\Http\Requests\Admin\UpdateStaffRequest;
use App\Models\User;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class StaffController extends Controller
{
    public function index(): Response
    {
        $staffs = User::where('role', 'staff')
            ->orderBy('nama')
            ->paginate(15);

        return Inertia::render('Admin/Staff/Index', [
            'staffs' => $staffs,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Staff/Create');
    }

    public function store(StoreStaffRequest $request)
    {
        $validated = $request->validated();

        $staff = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'staff',
            'alamat' => $validated['alamat'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'is_active' => true,
        ]);

        Role::firstOrCreate(['name' => 'staff']);
        $staff->assignRole('staff');

        return redirect()->route('admin.staff.index')
            ->with('success', 'Akun staff berhasil dibuat.');
    }

    public function edit(User $staff): Response
    {
        abort_if($staff->role !== 'staff', 404);

        return Inertia::render('Admin/Staff/Edit', [
            'staff' => $staff,
        ]);
    }

    public function update(UpdateStaffRequest $request, User $staff)
    {
        abort_if($staff->role !== 'staff', 404);

        $validated = $request->validated();

        $data = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'alamat' => $validated['alamat'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $staff->update($data);
        Role::firstOrCreate(['name' => 'staff']);
        $staff->syncRoles(['staff']);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Data akun staff berhasil diperbarui.');
    }

    public function destroy(User $staff)
    {
        abort_if($staff->role !== 'staff', 404);

        $staff->delete();

        return redirect()->route('admin.staff.index')
            ->with('success', 'Akun staff berhasil dihapus.');
    }
}
