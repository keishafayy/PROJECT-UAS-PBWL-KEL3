@extends('layouts.app')

@section('title', 'Profil Pengguna - Katering Rasa Nusantara')
@section('page_title', 'Pengaturan Profil Akun')
@section('page_subtitle', 'Perbarui informasi identitas, kata sandi, dan keamanan akun Anda')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Card 1: Informasi Profil -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
        <div class="max-w-xl">
            <h2 class="text-base font-bold text-slate-900">Informasi Pribadi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Perbarui nama pengguna dan alamat email Anda.</p>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1">Nama Pengguna</label>
                    <input id="name" 
                           type="text" 
                           name="name" 
                           value="{{ old('name', $user->name ?? $user->nama) }}" 
                           required 
                           class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2 px-3">
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1">Alamat Email</label>
                    <input id="email" 
                           type="email" 
                           name="email" 
                           value="{{ old('email', $user->email) }}" 
                           required 
                           class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2 px-3">
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <button type="submit" 
                            class="px-4 py-2 bg-slate-900 hover:bg-black text-white text-xs font-semibold rounded-xl shadow-sm transition">
                        Simpan Perubahan
                    </button>
                    @if (session('status') === 'profile-updated')
                        <span class="text-xs text-emerald-600 font-medium">Profil berhasil diperbarui.</span>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Card 2: Ubah Password -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm">
        <div class="max-w-xl">
            <h2 class="text-base font-bold text-slate-900">Perbarui Kata Sandi</h2>
            <p class="text-xs text-slate-500 mt-0.5">Pastikan akun Anda menggunakan kata sandi yang kuat dan aman.</p>

            <form method="POST" action="{{ route('password.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="update_password_current_password" class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Saat Ini</label>
                    <input id="update_password_current_password" 
                           type="password" 
                           name="current_password" 
                           autocomplete="current-password" 
                           class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2 px-3">
                </div>

                <div>
                    <label for="update_password_password" class="block text-xs font-semibold text-slate-700 mb-1">Kata Sandi Baru</label>
                    <input id="update_password_password" 
                           type="password" 
                           name="password" 
                           autocomplete="new-password" 
                           class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2 px-3">
                </div>

                <div>
                    <label for="update_password_password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input id="update_password_password_confirmation" 
                           type="password" 
                           name="password_confirmation" 
                           autocomplete="new-password" 
                           class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2 px-3">
                </div>

                <div class="pt-2 flex items-center gap-3">
                    <button type="submit" 
                            class="px-4 py-2 bg-slate-900 hover:bg-black text-white text-xs font-semibold rounded-xl shadow-sm transition">
                        Perbarui Kata Sandi
                    </button>
                    @if (session('status') === 'password-updated')
                        <span class="text-xs text-emerald-600 font-medium">Kata sandi berhasil diperbarui.</span>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Card 3: Hapus Akun -->
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-rose-200 shadow-sm" x-data="{ confirmingUserDeletion: false }">
        <div class="max-w-xl">
            <h2 class="text-base font-bold text-rose-800">Hapus Akun Pengguna</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Setelah akun Anda dihapus, seluruh data dan riwayat pesanan akan dihapus secara permanen.
            </p>

            <div class="mt-4">
                <button type="button" 
                        @click="confirmingUserDeletion = true" 
                        class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                    Hapus Akun Saya
                </button>
            </div>

            <!-- Modal Konfirmasi Hapus Akun -->
            <div x-cloak x-show="confirmingUserDeletion" class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
                <div class="flex min-h-screen items-center justify-center p-4 text-center">
                    <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" @click="confirmingUserDeletion = false"></div>

                    <div class="relative w-full max-w-md transform overflow-hidden rounded-2xl bg-white p-6 text-left shadow-xl transition-all border border-slate-200">
                        <h3 class="text-base font-bold text-slate-900">Konfirmasi Penghapusan Akun</h3>
                        <p class="mt-2 text-xs text-slate-500">
                            Masukkan kata sandi Anda untuk mengonfirmasi bahwa Anda benar-benar ingin menghapus akun ini secara permanen.
                        </p>

                        <form method="POST" action="{{ route('profile.destroy') }}" class="mt-4 space-y-4">
                            @csrf
                            @method('DELETE')

                            <div>
                                <label for="delete_password" class="sr-only">Kata Sandi</label>
                                <input id="delete_password" 
                                       type="password" 
                                       name="password" 
                                       placeholder="Kata sandi akun" 
                                       class="block w-full rounded-xl border-slate-200 text-xs focus:border-rose-500 focus:ring-rose-500 bg-slate-50 py-2 px-3">
                            </div>

                            <div class="flex justify-end gap-2">
                                <button type="button" 
                                        @click="confirmingUserDeletion = false" 
                                        class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-100">
                                    Batal
                                </button>
                                <button type="submit" 
                                        class="px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold">
                                    Ya, Hapus Akun
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
