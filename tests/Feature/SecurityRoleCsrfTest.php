<?php

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;

test('pelanggan tidak boleh mengakses halaman admin dan mendapat 403', function () {
    $pelanggan = User::factory()->create(['role' => 'pelanggan']);

    $this->actingAs($pelanggan)->get('/admin/dashboard')->assertStatus(403);
    $this->actingAs($pelanggan)->get('/admin/orders')->assertStatus(403);
    $this->actingAs($pelanggan)->get('/admin/menus')->assertStatus(403);
    $this->actingAs($pelanggan)->get('/superadmin/users')->assertStatus(403);
    $this->actingAs($pelanggan)->get('/staff/orders')->assertStatus(403);
});

test('setiap role diarahkan ke dashboard masing-masing setelah login', function () {
    $superadmin = User::factory()->create(['role' => 'superadmin']);
    $admin = User::factory()->create(['role' => 'admin']);
    $staff = User::factory()->create(['role' => 'staff']);
    $pelanggan = User::factory()->create(['role' => 'pelanggan']);

    $this->post('/login', ['email' => $superadmin->email, 'password' => 'password'])
        ->assertRedirect('/superadmin/dashboard');
    $this->post('/logout');

    $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
        ->assertRedirect('/admin/dashboard');
    $this->post('/logout');

    $this->post('/login', ['email' => $staff->email, 'password' => 'password'])
        ->assertRedirect('/staff/dashboard');
    $this->post('/logout');

    $this->post('/login', ['email' => $pelanggan->email, 'password' => 'password'])
        ->assertRedirect('/pelanggan/dashboard');
});

test('post tanpa token csrf ditolak dengan status 419', function () {
    $this->app->bind(PreventRequestForgery::class, function ($app) {
        return new class($app, $app->make('encrypter')) extends PreventRequestForgery {
            protected function runningUnitTests()
            {
                return false;
            }
        };
    });

    $response = $this->post('/login', [
        'email' => 'test@example.com',
        'password' => 'password',
    ]);

    $response->assertStatus(419);
});

test('registrasi publik selalu menetapkan role pelanggan meski input role dikirim', function () {
    $response = $this->post('/register', [
        'nama' => 'Hacker Coba Admin',
        'email' => 'cobaadmin@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'alamat' => 'Jl. Pengujian No. 99',
        'role' => 'superadmin',
        'is_active' => false,
    ]);

    $response->assertRedirect('/pelanggan/dashboard');

    $user = User::where('email', 'cobaadmin@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->role)->toBe('pelanggan');
    expect($user->is_active)->toBeTrue();
});

test('login dibatasi throttle setelah 5 kali gagal', function () {
    $user = User::factory()->create(['role' => 'pelanggan']);

    for ($i = 0; $i < 5; $i++) {
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'salah',
        ])->assertSessionHasErrors('email');
    }

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'salah',
    ]);

    $response->assertSessionHasErrors('email');
    expect(session('errors')->first('email'))->toContain('seconds');
});

test('superadmin dapat menonaktifkan akun dan mencatat log aktivitas', function () {
    $superadmin = User::factory()->create(['role' => 'superadmin']);
    $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

    $this->actingAs($superadmin)
        ->patch("/superadmin/users/{$admin->id}/toggle-active")
        ->assertRedirect();

    expect($admin->fresh()->is_active)->toBeFalse();
    expect(ActivityLog::where('action', 'user_deactivated')->exists())->toBeTrue();

    $this->post('/logout');

    $this->post('/login', [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});
