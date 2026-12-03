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
        <div class="max-w-5xl mx-auto my-6 bg-white rounded-3xl shadow-sm border border-stone-200/80 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            <!-- Left branding panel -->
            <div class="hidden lg:flex lg:col-span-5 relative min-h-[560px]">
                <img src="https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=900&q=80" alt="Prasmanan" class="absolute inset-0 w-full h-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-t from-stone-900/85 via-stone-900/50 to-transparent"></div>
                <div class="relative z-10 flex flex-col justify-end p-8 text-white">
                    <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-extrabold tracking-tight">Bergabung Sekarang</h2>
                    <p class="text-sm text-stone-200 mt-2 leading-relaxed">Hidangan segar dan tepat waktu untuk setiap momen istimewa Anda.</p>
                </div>
            </div>

            <!-- Right form panel -->
            <div class="lg:col-span-7 p-8 sm:p-12">
                <form @submit.prevent="submit" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                            <input id="nama" v-model="form.nama" type="text" required autofocus placeholder="Nama lengkap Anda" class="block w-full rounded-xl border-stone-300 text-sm py-2.5 px-3 focus:border-primary focus:ring-primary/20 bg-cream focus:bg-white transition" />
                            <p v-if="form.errors.nama" class="text-xs text-rose-600 mt-1">{{ form.errors.nama }}</p>
                        </div>
                        <div>
                            <label for="no_hp" class="block text-xs font-semibold text-slate-700 mb-1.5">Nomor HP / WhatsApp</label>
                            <input id="no_hp" v-model="form.no_hp" type="text" placeholder="Contoh: 081234567890" class="block w-full rounded-xl border-stone-300 text-sm py-2.5 px-3 focus:border-primary focus:ring-primary/20 bg-cream focus:bg-white transition" />
                            <p v-if="form.errors.no_hp" class="text-xs text-rose-600 mt-1">{{ form.errors.no_hp }}</p>
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email Aktif <span class="text-rose-500">*</span></label>
                        <input id="email" v-model="form.email" type="email" required placeholder="nama@email.com" class="block w-full rounded-xl border-stone-300 text-sm py-2.5 px-3 focus:border-primary focus:ring-primary/20 bg-cream focus:bg-white transition" />
                        <p v-if="form.errors.email" class="text-xs text-rose-600 mt-1">{{ form.errors.email }}</p>
                    </div>

                    <div>
                        <label for="alamat" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Pengiriman Utama <span class="text-rose-500">*</span></label>
                        <textarea id="alamat" v-model="form.alamat" rows="3" required placeholder="Jalan, nomor rumah, RT/RW, kelurahan, kecamatan, dan patokan pengantaran" class="block w-full rounded-xl border-stone-300 text-sm focus:border-primary focus:ring-primary/20 bg-cream focus:bg-white transition p-3"></textarea>
                        <p v-if="form.errors.alamat" class="text-xs text-rose-600 mt-1">{{ form.errors.alamat }}</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi <span class="text-rose-500">*</span></label>
                            <input id="password" v-model="form.password" type="password" required autocomplete="new-password" placeholder="Minimal 8 karakter" class="block w-full rounded-xl border-stone-300 text-sm py-2.5 px-3 focus:border-primary focus:ring-primary/20 bg-cream focus:bg-white transition" />
                            <p v-if="form.errors.password" class="text-xs text-rose-600 mt-1">{{ form.errors.password }}</p>
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi <span class="text-rose-500">*</span></label>
                            <input id="password_confirmation" v-model="form.password_confirmation" type="password" required placeholder="Ulangi kata sandi" class="block w-full rounded-xl border-stone-300 text-sm py-2.5 px-3 focus:border-primary focus:ring-primary/20 bg-cream focus:bg-white transition" />
                        </div>
                    </div>

                    <div class="pt-3">
                        <button type="submit" :disabled="form.processing" class="w-full py-3 px-4 bg-primary hover:bg-primary/90 text-white font-semibold text-sm rounded-xl shadow-sm transition disabled:opacity-50">
                            {{ form.processing ? 'Sedang Mendaftarkan...' : 'Selesaikan Pendaftaran' }}
                        </button>
                    </div>
                </form>

                <div class="mt-6 pt-5 border-t border-stone-100 text-center">
                    <p class="text-xs text-slate-500">
                        Sudah punya akun terdaftar?
                        <Link href="/login" class="font-bold text-primary hover:text-primary/80">Masuk di sini</Link>
                    </p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
EOF