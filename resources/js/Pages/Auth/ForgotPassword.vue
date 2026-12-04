<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    verifiedEmail: {
        type: String,
        default: '',
    },
    step: {
        type: Number,
        default: 1,
    },
});

const currentStep = computed(() => props.step);

const form = useForm({
    email: props.verifiedEmail || '',
    password: '',
    password_confirmation: '',
});

const checkEmail = () => {
    form.post('/forgot-password/check-email');
};

const resetPassword = () => {
    form.email = props.verifiedEmail || form.email;
    form.post('/forgot-password/reset');
};
</script>

<template>
    <AppLayout title="Lupa Kata Sandi" page-title="Lupa Kata Sandi" page-subtitle="Atur ulang kata sandi akun Anda tanpa mengirim email">
        <div class="max-w-5xl mx-auto my-6 bg-white rounded-3xl shadow-sm border border-stone-200/80 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            <!-- Left branding panel -->
            <div class="hidden lg:flex lg:col-span-5 relative min-h-[520px]">
                <img src="https://images.unsplash.com/photo-1596797038530-2c107229654b?auto=format&fit=crop&w=900&q=80" alt="Nasi tumpeng" class="absolute inset-0 w-full h-full object-cover" />
                <div class="absolute inset-0 bg-gradient-to-t from-stone-900/85 via-stone-900/50 to-transparent"></div>
                <div class="relative z-10 flex flex-col justify-end p-8 text-white">
                    <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur flex items-center justify-center mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h2 class="text-2xl font-extrabold tracking-tight">Rasa Nusantara</h2>
                    <p class="text-sm text-stone-200 mt-2 leading-relaxed">Hidangan segar dan tepat waktu untuk setiap momen istimewa Anda.</p>
                </div>
            </div>

            <!-- Right form panel -->
            <div class="lg:col-span-7 p-8 sm:p-12">
                <!-- Step 1: Verifikasi Email -->
                <div v-if="currentStep === 1" class="flex flex-col items-center text-center mb-8">
                    <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center mb-3 text-primary">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V21a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 tracking-tight">Lupa Kata Sandi?</h3>
                    <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">Masukkan alamat email akun Anda untuk memverifikasi dan mengatur ulang kata sandi.</p>
                </div>

                <!-- Step 2: Atur Ulang Kata Sandi -->
                <div v-else-if="currentStep === 2" class="flex flex-col items-center text-center mb-8">
                    <div class="w-14 h-14 rounded-2xl bg-emerald-10 flex items-center justify-center mb-3 text-emerald-600">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 tracking-tight">Atur Ulang Kata Sandi</h3>
                    <p class="text-sm text-slate-500 mt-1 max-w-md mx-auto">Masukkan kata sandi baru untuk akun dengan email <span class="font-semibold text-slate-700 capitalize">{{ form.email }}</span>.</p>
                </div>

                <form @submit.prevent="currentStep === 1 ? checkEmail() : resetPassword()" class="space-y-5">
                    <!-- Step 1: Email -->
                    <div v-if="currentStep === 1">
                        <div>
                            <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                    </svg>
                                </div>
                                <input id="email" v-model="form.email" type="email" required autofocus placeholder="nama@email.com" class="block w-full rounded-xl border-stone-300 pl-10 text-sm py-2.5 focus:border-primary focus:ring-primary/20 bg-cream focus:bg-white transition" />
                            </div>
                            <p v-if="form.errors.email" class="text-xs text-rose-600 mt-1">{{ form.errors.email }}</p>
                        </div>

                        <div class="pt-4">
                            <button type="submit" :disabled="form.processing" class="w-full py-3 px-4 bg-primary hover:bg-primary/90 text-white font-semibold text-sm rounded-xl shadow-sm transition disabled:opacity-50">
                                {{ form.processing ? 'Sedang Memverifikasi...' : 'Lanjutkan' }}
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Password -->
                    <div v-else-if="currentStep === 2">
                        <div>
                            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi Baru</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <input id="password" v-model="form.password" type="password" required autocomplete="new-password" placeholder="••••••••" class="block w-full rounded-xl border-stone-300 pl-10 text-sm py-2.5 focus:border-primary focus:ring-primary/20 bg-cream focus:bg-white transition" />
                            </div>
                            <p v-if="form.errors.password" class="text-xs text-rose-600 mt-1">{{ form.errors.password }}</p>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Konfirmasi Kata Sandi</label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                    <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </div>
                                <input id="password_confirmation" v-model="form.password_confirmation" type="password" required autocomplete="new-password" placeholder="Ulangi kata sandi baru" class="block w-full rounded-xl border-stone-300 pl-10 text-sm py-2.5 focus:border-primary focus:ring-primary/20 bg-cream focus:bg-white transition" />
                            </div>
                            <p v-if="form.errors.password_confirmation" class="text-xs text-rose-600 mt-1">{{ form.errors.password_confirmation }}</p>
                        </div>

                        <div class="pt-4">
                            <button type="submit" :disabled="form.processing" class="w-full py-3 px-4 bg-primary hover:bg-primary/90 text-white font-semibold text-sm rounded-xl shadow-sm transition disabled:opacity-50">
                                {{ form.processing ? 'Sedang Menyimpan...' : 'Simpan Kata Sandi Baru' }}
                            </button>
                        </div>
                    </div>
                </form>

                <div class="mt-8 pt-6 border-t border-stone-100 text-center">
                    <p class="text-xs text-slate-500">
                        Sudah ingat kata sandi Anda?
                        <Link href="/login" class="font-bold text-primary hover:text-primary/80">Kembali ke Login</Link>
                    </p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
