<?php

use Spatie\Permission\Models\Role;

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    Role::create(['name' => 'pelanggan']);

    $response = $this->post('/register', [
        'nama' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'alamat' => 'Jl. Uji Registrasi No. 1',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('pelanggan.dashboard', absolute: false));
});
