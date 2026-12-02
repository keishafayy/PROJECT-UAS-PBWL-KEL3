<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Permission\Models\Role;

class RegisteredUserController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'pelanggan',
            'alamat' => $validated['alamat'],
            'no_hp' => $validated['no_hp'] ?? null,
            'is_active' => true,
        ]);

        Role::firstOrCreate(['name' => 'pelanggan']);
        $user->assignRole('pelanggan');

        ActivityLogger::log(
            $user,
            'register',
            "Pelanggan baru {$user->nama} mendaftar akun.",
            $user
        );

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($user->dashboardRoute());
    }
}
