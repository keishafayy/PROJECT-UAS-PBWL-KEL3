@extends('layouts.app')

@section('title', 'Tambah Akun Staff - Admin Katering')
@section('page_title', 'Tambah Akun Staff')
@section('page_subtitle', 'Buat akun login untuk staf dapur atau kurir pengantaran')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-bold text-slate-900">Form Akun Staff</h2>
                <p class="text-xs text-slate-500 mt-0.5">Akun otomatis mendapatkan hak akses staff</p>
            </div>
            <a href="{{ route('admin.staff.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                &larr; Batal
            </a>
        </div>

        <form method="POST" action="{{ route('admin.staff.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1">
                    Nama Lengkap Staff <span class="text-rose-500">*</span>
                </label>
                <input id="nama" 
                       type="text" 
                       name="nama" 
                       value="{{ old('nama') }}" 
                       required 
                       placeholder="Contoh: Rian Anggara" 
                       class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
            </div>

            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">
                    Alamat Email <span class="text-rose-500">*</span>
                </label>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       placeholder="rian.staff@katering.com" 
                       class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
            </div>

            <div>
                <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1">
                    Alamat Domisili
                </label>
                <textarea id="alamat" 
                          name="alamat" 
                          rows="3" 
                          placeholder="Alamat tempat tinggal staff (opsional)" 
                          class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition p-3">{{ old('alamat') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kata Sandi <span class="text-rose-500">*</span>
                    </label>
                    <input id="password" 
                           type="password" 
                           name="password" 
                           required 
                           placeholder="Minimal 8 karakter" 
                           class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">
                        Konfirmasi Kata Sandi <span class="text-rose-500">*</span>
                    </label>
                    <input id="password_confirmation" 
                           type="password" 
                           name="password_confirmation" 
                           required 
                           placeholder="Ulangi kata sandi" 
                           class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('admin.staff.index') }}" class="px-4 py-2 border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl transition">
                    Batal
                </a>
                <button type="submit" 
                        class="px-5 py-2.5 bg-gradient-to-r from-amber-500 to-culinary-600 hover:from-amber-600 hover:to-culinary-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    Simpan Akun Staff
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
