{{-- resources/views/auth/register.blade.php --}}
@extends('layouts.app')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <h3>Daftar Akun Pelanggan</h3>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3"><label>Nama Lengkap</label><input type="text" name="nama" class="form-control" required></div>
            <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" required></div>
            <div class="mb-3"><label>Alamat Pengiriman</label><textarea name="alamat" class="form-control" required></textarea></div>
            <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
            <div class="mb-3"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
            <button class="btn btn-success w-100">Daftar</button>
        </form>
    </div>
</div>
@endsection