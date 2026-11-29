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
        <div class="max-w-md mx-auto my-6">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                <!-- Header -->
                <div class="text-center mb-6">
                    <div class="w-12 h-12 mx-auto rounded-2xl bg-amber-500/10 text-amber-600 flex items-center justify-center mb-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900">Selamat Datang Kembali</h2>
                    <p class="text-xs text-slate-500 mt-1">Masuk dengan email dan kata sandi akun Anda</p>
                </div>

                <div v-if="status" class="mb-4 text-xs font-semibold text-emerald-600 bg-emerald-50 p-3 rounded-xl border border-emerald-200">
                    {{ status }}
                </div>

                <form @submit.prevent="submit" class="space-y-4">
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Email</label>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                                </svg>
                            </div>
                            <input id="email" 
                                   v-model="form.email" 
                                   type="email" 
                                   required 
                                   autofocus 
                                   placeholder="nama@email.com" 
                                   class="block w-full rounded-xl border-slate-200 pl-10 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5">
                        </div>
                        <p v-if="form.errors.email" class="text-xs text-rose-600 mt-1">{{ form.errors.email }}</p>
                    </div>

                    <!-- Password -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs font-semibold text-slate-700">Kata Sandi</label>
                            <Link v-if="canResetPassword" href="/forgot-password" class="text-[11px] font-medium text-amber-600 hover:text-amber-700">
                                Lupa kata sandi?
                            </Link>
                        </div>
                        <div class="relative">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <input id="password" 
                                   v-model="form.password" 
                                   type="password" 
                                   required 
                                   autocomplete="current-password" 
                                   placeholder="••••••••" 
                                   class="block w-full rounded-xl border-slate-200 pl-10 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5">
                        </div>
                        <p v-if="form.errors.password" class="text-xs text-rose-600 mt-1">{{ form.errors.password }}</p>
                    </div>

                    <!-- Remember -->
                    <div class="flex items-center justify-between pt-1">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input v-model="form.remember" type="checkbox" class="rounded border-slate-300 text-amber-600 focus:ring-amber-500 h-4 w-4">
                            <span class="text-xs text-slate-600">Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    <!-- Submit -->
                    <div class="pt-2">
                        <button type="submit" 
                                :disabled="form.processing"
                                class="w-full py-2.5 px-4 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white font-semibold text-xs rounded-xl shadow-md shadow-amber-500/20 transition disabled:opacity-50">
                            {{ form.processing ? 'Sedang Memproses...' : 'Masuk Sekarang' }}
                        </button>
                    </div>
                </form>

                <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                    <p class="text-xs text-slate-500">
                        Belum memiliki akun pelanggan? 
                        <Link href="/register" class="font-bold text-amber-600 hover:text-amber-700">Daftar Akun Baru</Link>
                    </p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
