<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    canResetPassword: {
        type: Boolean,
        default: false,
    },
    status: {
        type: String,
        default: '',
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post('/login', {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <AppLayout title="Masuk Akun" page-title="Masuk Akun" page-subtitle="Silakan masuk untuk mengakses fitur pemesanan dan manajemen">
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
                <div v-if="status" class="mb-4 text-xs font-semibold text-emerald-600 bg-emerald-50 p-3 rounded-xl border border-emerald-200">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-4">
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

                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-semibold text-slate-700">Kata Sandi</label>
                            <Link v-if="canResetPassword" href="/forgot-password" class="text-[11px] font-medium text-primary hover:text-primary/80">
                                Lupa kata sandi?
                            </Link>
                        </div>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input id="password" v-model="form.password" type="password" required autocomplete="current-password" placeholder="••••••••" class="block w-full rounded-xl border-stone-300 pl-10 text-sm py-2.5 focus:border-primary focus:ring-primary/20 bg-cream focus:bg-white transition" />
                        </div>
                        <p v-if="form.errors.password" class="text-xs text-rose-600 mt-1">{{ form.errors.password }}</p>
                    </div>

                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input v-model="form.remember" type="checkbox" class="rounded border-stone-300 text-primary focus:ring-primary h-4 w-4" />
                            <span class="text-xs text-slate-600">Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" :disabled="form.processing" class="w-full py-3 px-4 bg-primary hover:bg-primary/90 text-white font-semibold text-sm rounded-xl shadow-sm transition disabled:opacity-50">
                            {{ form.processing ? 'Sedang Memproses...' : 'Masuk Sekarang' }}
                        </button>
                    </div>
                </form>

                <div class="mt-6 pt-5 border-t border-stone-100 text-center">
                    <p class="text-xs text-slate-500">
                        Belum memiliki akun pelanggan?
                        <Link href="/register" class="font-bold text-primary hover:text-primary/80">Daftar Akun Baru</Link>
                    </p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
EOF