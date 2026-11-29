@extends('layouts.app')

@section('title', 'Kelola Akun Staff - Admin Katering')
@section('page_title', 'Manajemen Staff Dapur & Antar')
@section('page_subtitle', 'Kelola akun operasional staff dapur masak dan kurir pengantaran')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-base font-bold text-slate-900">Daftar Akun Staff</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pengguna dengan peran staff yang bertugas mengelola proses dapur dan logistik</p>
        </div>
        <a href="{{ route('admin.staff.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-amber-500 to-culinary-600 hover:from-amber-600 hover:to-culinary-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Akun Staff Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase text-[10px]">
                        <th class="py-3.5 px-4 sm:px-6">Nama Staff</th>
                        <th class="py-3.5 px-4">Email</th>
                        <th class="py-3.5 px-4">Alamat Domisili</th>
                        <th class="py-3.5 px-4">Role</th>
                        <th class="py-3.5 px-4 sm:px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($staffs as $staff)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-4 px-4 sm:px-6 font-bold text-slate-900 flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-800 font-bold flex items-center justify-center shrink-0">
                                    {{ strtoupper(substr($staff->nama, 0, 1)) }}
                                </div>
                                <span>{{ $staff->nama }}</span>
                            </td>
                            <td class="py-4 px-4 text-slate-600 font-medium">
                                {{ $staff->email }}
                            </td>
                            <td class="py-4 px-4 text-slate-500">
                                {{ $staff->alamat ?: '-' }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                    Staff Operasional
                                </span>
                            </td>
                            <td class="py-4 px-4 sm:px-6 text-right space-x-2">
                                <a href="{{ route('admin.staff.edit', $staff) }}" 
                                   class="inline-flex items-center text-slate-600 hover:text-amber-600 transition" title="Edit Akun Staff">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>

                                <form method="POST" action="{{ route('admin.staff.destroy', $staff) }}" class="inline" onsubmit="return confirm('Hapus akun staff {{ $staff->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-700 transition" title="Hapus Staff">
                                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-400">Belum ada akun staff yang dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($staffs->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $staffs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
