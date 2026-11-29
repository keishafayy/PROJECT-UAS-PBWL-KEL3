@extends('layouts.app')

@section('title', 'Daftar Akun Pelanggan - Katering Rasa Nusantara')
@section('page_title', 'Registrasi Pelanggan')
@section('page_subtitle', 'Buat akun baru untuk memesan katering harian dan berkala')

@section('content')
<div class="max-w-xl mx-auto my-6">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
        
        <div class="text-center mb-6">
            <div class="w-12 h-12 mx-auto rounded-2xl bg-culinary-500/10 text-culinary-600 flex items-center justify-center mb-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
            </div>
            <h2 class="text-xl font-bold text-slate-900">Pendaftaran Akun Baru</h2>
            <p class="text-xs text-slate-500 mt-1">Lengkapi formulir di bawah ini untuk memulai pesanan Anda</p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf

            <!-- Nama Lengkap -->
            <div>
                <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input id="nama" 
                       type="text" 
                       name="nama" 
                       value="{{ old('nama') }}" 
                       required 
                       autofocus 
                       placeholder="Masukkan nama lengkap Anda" 
                       class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email Aktif <span class="text-rose-500">*</span></label>
                <input id="email" 
                       type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       placeholder="nama@email.com" 
                       class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
            </div>

            <!-- Alamat Pengiriman Default -->
            <div>
                <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Pengiriman Utama <span class="text-rose-500">*</span></label>
                <textarea id="alamat" 
                          name="alamat" 
                          rows="3" 
                          required 
                          placeholder="Jalan, nomor rumah, RT/RW, kelurahan, kecamatan, dan patokan pengantaran" 
                          class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition p-3">{{ old('alamat') }}</textarea>
                <p class="text-[11px] text-slate-400 mt-1">Alamat ini akan otomatis menjadi alamat pengantaran katering Anda.</p>
            </div>

            <!-- Password & Confirmation -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi <span class="text-rose-500">*</span></label>
                    <input id="password" 
                           type="password" 
                           name="password" 
                           required 
                           autocomplete="new-password" 
                           placeholder="Minimal 8 karakter" 
                           class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi <span class="text-rose-500">*</span></label>
                    <input id="password_confirmation" 
                           type="password" 
                           name="password_confirmation" 
                           required 
                           placeholder="Ulangi kata sandi" 
                           class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-3">
                <button type="submit" 
                        class="w-full py-2.5 px-4 bg-gradient-to-r from-culinary-600 to-amber-600 hover:from-culinary-700 hover:to-amber-700 text-white font-semibold text-xs rounded-xl shadow-md shadow-culinary-500/20 transition duration-150">
                    Selesaikan Pendaftaran
                </button>
            </div>
        </form>

        <div class="mt-6 pt-5 border-t border-slate-100 text-center">
            <p class="text-xs text-slate-500">
                Sudah punya akun terdaftar? 
                <a href="{{ route('login') }}" class="font-bold text-amber-600 hover:text-amber-700">Masuk di sini</a>
            </p>
        </div>

    </div>
</div>
@endsection
