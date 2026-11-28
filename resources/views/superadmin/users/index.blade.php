@extends('layouts.app')
@section('content')
<h3>Manajemen Role Pengguna (Superadmin)</h3>
<table class="table table-bordered mt-3">
    <thead>
        <tr><th>Nama</th><th>Email</th><th>Role Saat Ini</th><th>Ubah Role</th></tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->nama }}</td>
            <td>{{ $user->email }}</td>
            <td><span class="badge bg-info text-dark">{{ $user->role }}</span></td>
            <td>
                <form method="POST" action="{{ route('superadmin.users.role.update', $user) }}" class="d-flex gap-2">
                    @csrf @method('PATCH')
                    <select name="role" class="form-select form-select-sm w-auto">
                        @foreach(['pelanggan', 'admin', 'staff', 'superadmin'] as $r)
                            <option value="{{ $r }}" @selected($user->role === $r)>{{ ucfirst($r) }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-sm btn-primary">Simpan</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $users->links() }}
@endsection