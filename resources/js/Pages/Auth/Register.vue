<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const form = useForm({
    nama: '',
    email: '',
    no_hp: '',
    alamat: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post('/register', {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <AppLayout title="Daftar Akun" page-title="Registrasi Pelanggan" page-subtitle="Buat akun baru untuk memesan katering harian dan berkala">
        <div class="max-w-xl mx-auto my-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <div class="text-center mb-6">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-orange-500/10 text-orange-600 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900">Pendaftaran Akun Baru</h2>
                    <p class="text-xs text-slate-500 mt-1">Lengkapi data diri Anda untuk memulai pemesanan katering</p>
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <!-- Nama Lengkap -->
                    <div>
                        <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input id="nama" 
                               v-model="form.nama" 
                               type="text" 
                               required 
                               autofocus 
                               placeholder="Nama lengkap Anda" 
                               class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                        <p v-if="form.errors.nama" class="text-xs text-rose-600 mt-1">{{ form.errors.nama }}</p>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email Aktif <span class="text-rose-500">*</span></label>
                        <input id="email" 
                               v-model="form.email" 
                               type="email" 
                               required 
                               placeholder="nama@email.com" 
                               class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                        <p v-if="form.errors.email" class="text-xs text-rose-600 mt-1">{{ form.errors.email }}</p>
                    </div>

                    <!-- No HP -->
                    <div>
                        <label for="no_hp" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor HP / WhatsApp</label>
                        <input id="no_hp"
                               v-model="form.no_hp"
                               type="text"
                               placeholder="Contoh: 081234567890"
                               class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                        <p v-if="form.errors.no_hp" class="text-xs text-rose-600 mt-1">{{ form.errors.no_hp }}</p>
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Pengiriman Utama <span class="text-rose-500">*</span></label>
                        <textarea id="alamat" 
                                  v-model="form.alamat" 
                                  rows="3" 
                                  required 
                                  placeholder="Jalan, nomor rumah, RT/RW, kelurahan, kecamatan, dan patokan pengantaran" 
                                  class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition p-3"></textarea>
                        <p v-if="form.errors.alamat" class="text-xs text-rose-600 mt-1">{{ form.errors.alamat }}</p>
                    </div>

                    <!-- Password & Confirmation -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi <span class="text-rose-500">*</span></label>
                            <input id="password" 
                                   v-model="form.password" 
                                   type="password" 
                                   required 
                                   autocomplete="new-password" 
                                   placeholder="Minimal 8 karakter" 
                                   class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                            <p v-if="form.errors.password" class="text-xs text-rose-600 mt-1">{{ form.errors.password }}</p>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi <span class="text-rose-500">*</span></label>
                            <input id="password_confirmation" 
                                   v-model="form.password_confirmation" 
                                   type="password" 
                                   required 
                                   placeholder="Ulangi kata sandi" 
                                   class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="pt-3">
                        <button type="submit" 
                                :disabled="form.processing"
                                class="w-full py-2.5 px-4 bg-gradient-to-r from-orange-600 to-amber-600 hover:from-orange-700 hover:to-amber-700 text-white font-semibold text-xs rounded-xl shadow-md shadow-orange-500/20 transition disabled:opacity-50">
                            {{ form.processing ? 'Sedang Mendaftarkan...' : 'Selesaikan Pendaftaran' }}
                        </button>
                    </div>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                    <p class="text-xs text-slate-500">
                        Sudah punya akun terdaftar? 
                        <Link href="/login" class="font-bold text-amber-600 hover:text-amber-700">Masuk di sini</Link>
                    </p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
