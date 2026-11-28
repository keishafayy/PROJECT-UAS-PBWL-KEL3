<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katering Jadwal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('katalog.index') }}">Katering Jadwal</a>
        <div class="navbar-nav ms-auto">
            @auth
                @role('superadmin')
                    <a class="nav-link" href="{{ route('superadmin.users.index') }}">Kelola Role</a>
                @endrole
                @role('admin')
                    <a class="nav-link" href="{{ route('admin.orders.index') }}">Verifikasi Pesanan</a>
                    <a class="nav-link" href="{{ route('admin.menus.index') }}">Menu</a>
                    <a class="nav-link" href="{{ route('admin.quotas.index') }}">Kuota</a>
                    <a class="nav-link" href="{{ route('admin.reports.penjualan') }}">Laporan</a>
                    <a class="nav-link" href="{{ route('admin.reports.bahan-baku') }}">Rekap Bahan</a>
                @endrole
                @role('staff')
                    <a class="nav-link" href="{{ route('staff.orders.index') }}">Dapur & Antar</a>
                @endrole
                @role('pelanggan')
                    <a class="nav-link" href="{{ route('orders.create') }}">Pesan Sekarang</a>
                    <a class="nav-link" href="{{ route('orders.index') }}">Pesanan Saya</a>
                @endrole
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-outline-light ms-2">Logout ({{ auth()->user()->nama }})</button>
                </form>
            @else
                <a class="nav-link" href="{{ route('login') }}">Login</a>
                <a class="nav-link" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>
</body>
</html>