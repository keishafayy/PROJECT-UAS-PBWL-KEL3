<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class StaffController extends Controller
{
    public function index()
    {
        $staffs = User::where('role', 'staff')
            ->orderBy('nama')
            ->paginate(15);

        return view('admin.staff.index', compact('staffs'));
    }

    public function create()
    {
        return view('admin.staff.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'alamat' => ['nullable', 'string'],
        ]);

        $staff = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'staff',
            'alamat' => $validated['alamat'] ?? null,
        ]);

        $staff->assignRole('staff');

        return redirect()->route('admin.staff.index')
            ->with('success', 'Akun staff berhasil dibuat.');
    }

    public function edit(User $staff)
    {
        abort_if($staff->role !== 'staff', 404);

        return view('admin.staff.edit', compact('staff'));
    }

    public function update(Request $request, User $staff)
    {
        abort_if($staff->role !== 'staff', 404);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $staff->id],
            'password' => ['nullable', 'confirmed', Password::defaults()],
            'alamat' => ['nullable', 'string'],
        ]);

        $data = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'alamat' => $validated['alamat'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $staff->update($data);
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