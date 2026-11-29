<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});
</script>

<template>
    <Head title="Selamat Datang" />

    <div class="min-h-screen bg-slate-50 flex flex-col justify-center items-center p-6 text-slate-800">
        <div class="max-w-md w-full bg-white p-8 rounded-3xl border border-slate-200 shadow-sm text-center">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-amber-500/10 text-amber-600 flex items-center justify-center mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900">Katering Rasa Nusantara</h1>
            <p class="text-xs text-slate-500 mt-2">
                Inertia.js + Vue 3 berhasil dikonfigurasi dan siap digunakan.
            </p>
        </div>
    </div>
</template>
