@extends('layouts.app')

@section('title', 'Edit Akun Staff: ' . $staff->nama . ' - Admin Katering')
@section('page_title', 'Edit Akun Staff')
@section('page_subtitle', 'Perbarui data akun operasional staff')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-bold text-slate-900">Edit Staff: {{ $staff->nama }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">ID Akun: #{{ $staff->id }}</p>
            </div>
            <a href="{{ route('admin.staff.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                &larr; Batal
            </a>
        </div>

        <form method="POST" action="{{ route('admin.staff.update', $staff) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1">
                    Nama Lengkap Staff <span class="text-rose-500">*</span>
                </label>
                <input id="nama" 
                       type="text" 
                       name="nama" 
                       value="{{ old('nama', $staff->nama) }}" 
                       required 
                       class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">
                    Alamat Email <span class="text-rose-500">*</span>
                </label>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email', $staff->email) }}" 
                       required 
                       class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
            </div>

            <div>
                <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1">
                    Alamat Domisili
                </label>
                <textarea id="alamat" 
                          name="alamat" 
                          rows="3" 
                          class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition p-3">{{ old('alamat', $staff->alamat) }}</textarea>
            </div>

            <div class="pt-2 border-t border-slate-100">
                <span class="text-xs font-bold text-slate-800 block mb-1">Ubah Kata Sandi (Opsional)</span>
                <p class="text-[11px] text-slate-400 mb-3">Biarkan kosong jika tidak ingin mengubah password akun staff ini.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
                        <input id="password" 
                               type="password" 
                               name="password" 
                               placeholder="Biarkan kosong jika tetap" 
                               class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2 px-3">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Ulangi Kata Sandi Baru</label>
                        <input id="password_confirmation" 
                               type="password" 
                               name="password_confirmation" 
                               placeholder="Konfirmasi password baru" 
                               class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2 px-3">
                    </div>
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('admin.staff.index') }}" class="px-4 py-2 border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl transition">
                    Batal
                </a>
                <button type="submit" 
                        class="px-5 py-2.5 bg-gradient-to-r from-amber-500 to-culinary-600 hover:from-amber-600 hover:to-culinary-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
