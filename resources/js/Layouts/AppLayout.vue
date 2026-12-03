<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';

defineProps({
    title: {
        type: String,
        default: 'Katering Rasa Nusantara'
    },
    pageTitle: {
        type: String,
        default: 'Sistem Katering & Pemesanan'
    },
    pageSubtitle: {
        type: String,
        default: 'Kelola pesanan jadwal katering harian Anda'
    }
});

const page = usePage();
const user = computed(() => page.props.auth?.user);
const flash = computed(() => page.props.flash || {});
const errors = computed(() => page.props.errors || {});

// Pesan error global (mis. kegagalan aksi dari controller via withErrors(['error' => ...]))
const globalError = computed(() => errors.value?.error || flash.value.error);

const mobileSidebarOpen = ref(false);
const userDropdownOpen = ref(false);
const userDropdownRef = ref(null);

const closeAlertSuccess = ref(false);
const closeAlertError = ref(false);

let successTimer = null;
let errorTimer = null;

// Notifikasi muncul ulang setiap ada flash baru & otomatis hilang setelah beberapa detik
watch(
    () => flash.value.success,
    (value) => {
        if (!value) return;
        closeAlertSuccess.value = false;
        clearTimeout(successTimer);
        successTimer = setTimeout(() => { closeAlertSuccess.value = true; }, 5000);
    },
    { immediate: true }
);

watch(
    () => globalError.value,
    (value) => {
        if (!value) return;
        closeAlertError.value = false;
        clearTimeout(errorTimer);
        errorTimer = setTimeout(() => { closeAlertError.value = true; }, 8000);
    },
    { immediate: true }
);

const handleClickOutside = (event) => {
    if (userDropdownOpen.value && userDropdownRef.value && !userDropdownRef.value.contains(event.target)) {
        userDropdownOpen.value = false;
    }
};

onMounted(() => document.addEventListener('click', handleClickOutside));
onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside);
    clearTimeout(successTimer);
    clearTimeout(errorTimer);
});

const roleBadgeClass = computed(() => {
    switch (user.value?.role) {
        case 'superadmin': return 'bg-primary-100 text-primary-700 border-primary-200';
        case 'admin': return 'bg-primary-100 text-primary-700 border-primary-200';
        case 'staff': return 'bg-amber-100 text-amber-800 border-amber-200';
        default: return 'bg-emerald-100 text-emerald-800 border-emerald-200';
    }
});

const isCurrentUrl = (path) => {
    if (path === '/') {
        return page.url === '/' || page.url.startsWith('/?');
    }
    return page.url.startsWith(path);
};
</script>

<template>
    <div class="h-full antialiased text-slate-800 bg-cream min-h-screen flex flex-col lg:flex-row">
        <Head :title="title ? `${title} - Katering Rasa Nusantara` : 'Katering Rasa Nusantara'" />

        <!-- =============================================================== -->
        <!-- MOBILE SIDEBAR BACKDROP & DRAWER                               -->
        <!-- =============================================================== -->
        <div v-if="mobileSidebarOpen" class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="mobileSidebarOpen = false"></div>

            <div class="relative mr-16 flex w-full max-w-xs flex-1 flex-col bg-white shadow-2xl border-r border-slate-100 h-full">
                <div class="absolute right-0 top-0 -mr-12 pt-4">
                    <button type="button" @click="mobileSidebarOpen = false" class="ml-1 flex h-10 w-10 items-center justify-center rounded-full text-white hover:bg-white/20 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="flex flex-col h-full overflow-y-auto">
                    <!-- Brand -->
                    <div class="flex h-16 shrink-0 items-center gap-x-3 px-6 border-b border-slate-100 bg-white">
                        <div class="h-10 w-10 rounded-xl bg-gradient-to-tr from-amber-500 to-orange-600 flex items-center justify-center text-white shadow-md shadow-amber-500/20">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-extrabold text-slate-900 tracking-tight text-base leading-none">Rasa Nusantara</span>
                            <span class="text-[11px] font-medium text-amber-600 tracking-wide mt-1">Katering & Pemesanan</span>
                        </div>
                    </div>

                    <!-- Navigation Items -->
                    <div class="flex-1 overflow-y-auto px-4 py-4 space-y-6">
                        <!-- Navigation content matches desktop sidebar -->
                        <div v-if="user" class="p-3 rounded-xl bg-cream border border-slate-100 flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-500 to-orange-600 text-white font-bold flex items-center justify-center text-sm shadow-sm shrink-0">
                                {{ (user.nama || 'U').charAt(0).toUpperCase() }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-bold text-slate-800 truncate">{{ user.nama }}</p>
                                <div class="mt-0.5">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wider border" :class="roleBadgeClass">
                                        {{ user.role }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Menu links -->
                        <nav class="space-y-4">
                            <!-- Pelanggan -->
                            <div v-if="user?.role === 'pelanggan'">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Pemesanan</div>
                                <div class="space-y-1">
                                    <Link href="/pelanggan/dashboard" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/pelanggan/dashboard') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        Dashboard
                                    </Link>
                                    <Link href="/" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="page.url === '/' ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        Beranda
                                    </Link>
                                    <Link href="/katalog" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/katalog') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        Katalog Menu
                                    </Link>
                                    <Link href="/orders/create" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/orders/create') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        Pesan Katering
                                    </Link>
                                    <Link href="/orders" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/orders') && !isCurrentUrl('/orders/create') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        Pesanan Saya
                                    </Link>
                                </div>
                            </div>

                            <!-- Staff -->
                            <div v-if="user?.role === 'staff'">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Operasional Staff</div>
                                <div class="space-y-1">
                                    <Link href="/staff/dashboard" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/staff/dashboard') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        Dashboard Staff
                                    </Link>
                                    <Link href="/staff/orders" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/staff/orders') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        Antrean Dapur & Antar
                                    </Link>
                                </div>
                            </div>

                            <!-- Admin -->
                            <div v-if="user?.role === 'admin'" class="space-y-4">
                                <div>
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Operasional Admin</div>
                                    <div class="space-y-1">
                                        <Link href="/admin/dashboard" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/dashboard') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Dashboard Admin</Link>
                                        <Link href="/admin/orders" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/orders') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Verifikasi Pesanan</Link>
                                        <Link href="/admin/menus" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/menus') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Kelola Menu</Link>
                                        <Link href="/admin/categories" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/categories') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Kategori Menu</Link>
                                        <Link href="/admin/ingredients" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/ingredients') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Bahan Baku</Link>
                                        <Link href="/admin/quotas" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/quotas') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Kuota Harian</Link>
                                        <Link href="/admin/staff" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/staff') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Akun Staff</Link>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Laporan & Rekap</div>
                                    <div class="space-y-1">
                                        <Link href="/admin/reports/penjualan" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/reports/penjualan') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Laporan Penjualan</Link>
                                        <Link href="/admin/reports/bahan-baku" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/reports/bahan-baku') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Rekap Bahan Baku</Link>
                                    </div>
                                </div>
                            </div>

                            <!-- Superadmin -->
                            <div v-if="user?.role === 'superadmin'">
                                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Administrasi Utama</div>
                                <div class="space-y-1">
                                    <Link href="/superadmin/dashboard" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/superadmin/dashboard') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Dashboard Superadmin</Link>
                                    <Link href="/superadmin/users" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/superadmin/users') && !isCurrentUrl('/superadmin/users/create') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Manajemen Role User</Link>
                                    <Link href="/superadmin/users/create" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/superadmin/users/create') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Tambah Pengguna</Link>
                                    <Link href="/superadmin/activity-logs" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/superadmin/activity-logs') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Log Aktivitas</Link>
                                    <Link href="/superadmin/settings" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/superadmin/settings') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Pengaturan Usaha</Link>
                                    <Link href="/admin/reports/penjualan" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/reports/penjualan') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Laporan Penjualan</Link>
                                    <Link href="/admin/reports/bahan-baku" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/reports/bahan-baku') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Rekap Bahan Baku</Link>
                                </div>
                            </div>

                            <!-- Guest -->
                            <div v-if="!user" class="space-y-1">
                                <Link href="/" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="page.url === '/' ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Beranda</Link>
                                <Link href="/katalog" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/katalog') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">Katalog Menu</Link>
                                <Link href="/login" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100">Masuk Akun</Link>
                                <Link href="/register" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-orange-600 bg-orange-50 hover:bg-orange-100">Daftar Akun Baru</Link>
                            </div>
                        </nav>
                    </div>

                    <!-- Footer Mobile Drawer -->
                    <div v-if="user" class="p-4 border-t border-slate-100 bg-cream/50 space-y-2">
                        <Link href="/profile" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold text-slate-600 hover:bg-white border border-transparent hover:border-slate-200">
                            Pengaturan Akun
                        </Link>
                        <Link href="/logout" method="post" as="button" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 text-left">
                            Keluar Aplikasi
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- =============================================================== -->
        <!-- DESKTOP STATIC SIDEBAR                                          -->
        <!-- =============================================================== -->
        <aside v-if="user && user.role !== 'pelanggan'" class="hidden lg:flex lg:w-72 lg:flex-col lg:fixed lg:inset-y-0 bg-white border-r border-slate-200 z-30">
            <div class="flex flex-col h-full">
                <!-- Brand Header -->
                <div class="flex h-16 shrink-0 items-center gap-x-3 px-6 border-b border-slate-100 bg-white">
                    <div class="h-10 w-10 rounded-xl bg-gradient-to-tr from-amber-500 to-orange-600 flex items-center justify-center text-white shadow-md shadow-amber-500/20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-extrabold text-slate-900 tracking-tight text-base leading-none">Rasa Nusantara</span>
                        <span class="text-[11px] font-medium text-amber-600 tracking-wide mt-1">Katering & Pemesanan</span>
                    </div>
                </div>

                <!-- Navigation List -->
                <div class="flex-1 overflow-y-auto px-4 py-4 space-y-6">
                    <!-- User Card -->
                    <div v-if="user" class="p-3 rounded-xl bg-cream border border-slate-100 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-500 to-orange-600 text-white font-bold flex items-center justify-center text-sm shadow-sm shrink-0">
                            {{ (user.nama || 'U').charAt(0).toUpperCase() }}
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-bold text-slate-800 truncate">{{ user.nama }}</p>
                            <div class="mt-0.5">
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold uppercase tracking-wider border" :class="roleBadgeClass">
                                    {{ user.role }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Role Groups -->
                    <nav class="space-y-5">
                        <!-- Pelanggan -->
                        <div v-if="user?.role === 'pelanggan'">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Pemesanan</div>
                            <div class="space-y-1">
                                <Link href="/pelanggan/dashboard" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/pelanggan/dashboard') ? 'bg-amber-500 text-white shadow-sm shadow-amber-500/20' : 'text-slate-600 hover:bg-slate-100'">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                                    Dashboard
                                </Link>
                                <Link href="/" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="page.url === '/' ? 'bg-amber-500 text-white shadow-sm shadow-amber-500/20' : 'text-slate-600 hover:bg-slate-100'">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                                    Beranda
                                </Link>
                                <Link href="/katalog" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/katalog') ? 'bg-amber-500 text-white shadow-sm shadow-amber-500/20' : 'text-slate-600 hover:bg-slate-100'">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M4 6h16M4 10h16M4 14h16M4 18h16" /></svg>
                                    Katalog Menu
                                </Link>
                                <Link href="/orders/create" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/orders/create') ? 'bg-amber-500 text-white shadow-sm shadow-amber-500/20' : 'text-slate-600 hover:bg-slate-100'">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    Pesan Katering
                                </Link>
                                <Link href="/orders" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/orders') && !isCurrentUrl('/orders/create') ? 'bg-amber-500 text-white shadow-sm shadow-amber-500/20' : 'text-slate-600 hover:bg-slate-100'">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                                    Pesanan Saya
                                </Link>
                            </div>
                        </div>

                        <!-- Staff -->
                        <div v-if="user?.role === 'staff'">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Dapur & Pengantaran</div>
                            <div class="space-y-1">
                                <Link href="/staff/dashboard" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/staff/dashboard') ? 'bg-amber-500 text-white shadow-sm shadow-amber-500/20' : 'text-slate-600 hover:bg-slate-100'">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                                    Dashboard Staff
                                </Link>
                                <Link href="/staff/orders" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/staff/orders') ? 'bg-amber-500 text-white shadow-sm shadow-amber-500/20' : 'text-slate-600 hover:bg-slate-100'">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                                    Antrean Dapur & Antar
                                </Link>
                            </div>
                        </div>

                        <!-- Admin -->
                        <div v-if="user?.role === 'admin'" class="space-y-5">
                            <div>
                                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Operasional Admin</div>
                                <div class="space-y-1">
                                    <Link href="/admin/dashboard" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/dashboard') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                                        Dashboard Admin
                                    </Link>
                                    <Link href="/admin/orders" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/orders') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        Verifikasi Pesanan
                                    </Link>
                                    <Link href="/admin/menus" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/menus') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                        Kelola Menu
                                    </Link>
                                    <Link href="/admin/categories" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/categories') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                                        Kategori Menu
                                    </Link>
                                    <Link href="/admin/ingredients" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/ingredients') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                        Bahan Baku
                                    </Link>
                                    <Link href="/admin/quotas" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/quotas') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                        Kuota Harian
                                    </Link>
                                    <Link href="/admin/staff" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/staff') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                        Akun Staff
                                    </Link>
                                </div>
                            </div>
                            <div>
                                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Laporan & Analisis</div>
                                <div class="space-y-1">
                                    <Link href="/admin/reports/penjualan" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/reports/penjualan') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                                        Laporan Penjualan
                                    </Link>
                                    <Link href="/admin/reports/bahan-baku" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/reports/bahan-baku') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        Rekap Bahan Baku
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <!-- Superadmin -->
                        <div v-if="user?.role === 'superadmin'">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Administrasi Utama</div>
                            <div class="space-y-1">
                                <Link href="/superadmin/dashboard" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/superadmin/dashboard') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                                    Dashboard Superadmin
                                </Link>
                                <Link href="/superadmin/users" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/superadmin/users') && !isCurrentUrl('/superadmin/users/create') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                    Manajemen Role User
                                </Link>
                                <Link href="/superadmin/users/create" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/superadmin/users/create') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>
                                    Tambah Pengguna
                                </Link>
                                <Link href="/superadmin/activity-logs" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/superadmin/activity-logs') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    Log Aktivitas
                                </Link>
                                <Link href="/superadmin/settings" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/superadmin/settings') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    Pengaturan Usaha
                                </Link>
                                <Link href="/admin/reports/penjualan" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/reports/penjualan') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                                    Laporan Penjualan
                                </Link>
                                <Link href="/admin/reports/bahan-baku" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/admin/reports/bahan-baku') ? 'bg-amber-500 text-white shadow-sm' : 'text-slate-600 hover:bg-slate-100'">
                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    Rekap Bahan Baku
                                </Link>
                            </div>
                        </div>

                        <!-- Guest -->
                        <div v-if="!user" class="space-y-2">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400 px-3 mb-2">Menu Utama</div>
                            <Link href="/" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="page.url === '/' ? 'bg-amber-500 text-white' : 'text-slate-600 hover:bg-slate-100'">
                                Beranda
                            </Link>
                            <Link href="/katalog" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition" :class="isCurrentUrl('/katalog') ? 'bg-amber-500 text-white' : 'text-slate-600 hover:bg-slate-100'">
                                Katalog Menu Katering
                            </Link>
                            <Link href="/login" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-slate-600 hover:bg-slate-100">
                                Masuk Akun
                            </Link>
                            <Link href="/register" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium text-orange-600 bg-orange-50 hover:bg-orange-100">
                                Daftar Akun Baru
                            </Link>
                        </div>
                    </nav>
                </div>

                <!-- Footer Sidebar -->
                <div v-if="user" class="p-4 border-t border-slate-100 bg-cream/50 space-y-2">
                    <Link href="/profile" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold text-slate-600 hover:bg-white border border-transparent hover:border-slate-200 transition">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        Pengaturan Akun
                    </Link>
                    <Link href="/logout" method="post" as="button" class="w-full flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs font-semibold text-rose-600 hover:bg-rose-50 border border-transparent hover:border-rose-100 transition text-left">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                        Keluar Aplikasi
                    </Link>
                </div>
            </div>
        </aside>

        <!-- =============================================================== -->
        <!-- MAIN CONTENT WRAPPER                                            -->
        <!-- =============================================================== -->
        <div :class="user && user.role !== 'pelanggan' ? 'lg:pl-72' : ''" class="flex flex-col flex-1 min-w-0">
            <!-- Header Navbar -->
            <header class="sticky top-0 z-20 flex h-16 shrink-0 items-center gap-x-4 border-b border-stone-200/60 bg-cream/90 backdrop-blur-md px-4 sm:px-6 lg:px-8 shadow-sm justify-between">
                <div class="flex items-center gap-x-3">
                    <button type="button" @click="mobileSidebarOpen = true" class="-m-2.5 p-2.5 text-slate-700 hover:text-slate-900 lg:hidden rounded-lg hover:bg-slate-100 transition">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.75" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <div class="hidden sm:block">
                        <h1 class="text-lg font-bold text-slate-900">{{ pageTitle }}</h1>
                        <p class="text-xs text-slate-500">{{ pageSubtitle }}</p>
                    </div>
                </div>

                <div class="flex items-center gap-x-3 sm:gap-x-4">
                    <Link href="/katalog" class="inline-flex items-center gap-x-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg border border-slate-200 text-slate-700 bg-white hover:bg-cream shadow-sm transition">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                        <span class="hidden md:inline">Katalog Menu</span>
                    </Link>

                    <div v-if="user" class="relative" ref="userDropdownRef">
                        <button type="button" @click="userDropdownOpen = !userDropdownOpen" class="flex items-center gap-x-3 p-1.5 rounded-full hover:bg-slate-100 transition focus:outline-none">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-amber-500 to-orange-500 text-white font-bold text-sm flex items-center justify-center shadow-sm">
                                {{ (user.nama || 'U').charAt(0).toUpperCase() }}
                            </div>
                            <div class="hidden md:flex flex-col text-left">
                                <span class="text-xs font-semibold text-slate-800 truncate max-w-[120px]">{{ user.nama }}</span>
                                <span class="text-[10px] uppercase font-bold tracking-wider text-slate-500">{{ user.role }}</span>
                            </div>
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </button>

                        <div v-if="userDropdownOpen" class="absolute right-0 z-50 mt-2.5 w-56 origin-top-right rounded-xl bg-white p-1.5 shadow-lg ring-1 ring-slate-900/10 focus:outline-none">
                            <div class="px-3 py-2 border-b border-slate-100">
                                <p class="text-xs text-slate-500">Masuk sebagai</p>
                                <p class="text-sm font-semibold text-slate-900 truncate">{{ user.email }}</p>
                            </div>
                            <Link href="/profile" class="flex items-center gap-x-2.5 rounded-lg px-3 py-2 text-xs font-medium text-slate-700 hover:bg-cream transition">
                                Edit Profil
                            </Link>
                            <Link href="/logout" method="post" as="button" class="w-full flex items-center gap-x-2.5 rounded-lg px-3 py-2 text-xs font-medium text-rose-600 hover:bg-rose-50 transition text-left">
                                Keluar (Logout)
                            </Link>
                        </div>
                    </div>

                    <div v-else class="flex items-center gap-2">
                        <Link href="/login" class="text-xs font-semibold text-slate-700 hover:text-slate-900 px-3 py-1.5 rounded-lg hover:bg-slate-100 transition">Masuk</Link>
                        <Link href="/register" class="text-xs font-semibold text-white bg-orange-600 hover:bg-orange-700 px-3 py-1.5 rounded-lg shadow-sm transition">Daftar</Link>
                    </div>
                </div>
            </header>

            <!-- Main Body Slot -->
            <main class="flex-1 py-6 px-4 sm:px-6 lg:px-8 max-w-7xl w-full mx-auto">
                <!-- Global Flash Notifications -->
                <div class="space-y-4 mb-6">
                    <!-- Success Alert -->
                    <div v-if="flash.success && !closeAlertSuccess" class="flex items-start justify-between rounded-xl border border-emerald-200 bg-emerald-50/90 p-4 text-emerald-900 shadow-sm backdrop-blur">
                        <div class="flex items-start gap-3">
                            <div class="rounded-lg bg-emerald-100 p-1.5 text-emerald-600 mt-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-emerald-800">Operasi Berhasil</h3>
                                <p class="mt-0.5 text-xs text-emerald-700">{{ flash.success }}</p>
                            </div>
                        </div>
                        <button type="button" @click="closeAlertSuccess = true" class="text-emerald-500 hover:text-emerald-700 rounded-lg p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>

                    <!-- Error Alert -->
                    <div v-if="globalError && !closeAlertError" class="flex items-start justify-between rounded-xl border border-rose-200 bg-rose-50/90 p-4 text-rose-900 shadow-sm backdrop-blur">
                        <div class="flex items-start gap-3">
                            <div class="rounded-lg bg-rose-100 p-1.5 text-rose-600 mt-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div>
                                <h3 class="text-sm font-semibold text-rose-800">Perhatian</h3>
                                <p class="mt-0.5 text-xs text-rose-700">{{ globalError }}</p>
                            </div>
                        </div>
                        <button type="button" @click="closeAlertError = true" class="text-rose-500 hover:text-rose-700 rounded-lg p-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                        </button>
                    </div>
                </div>

                <slot />
            </main>

            <!-- Footer -->
            <footer class="mt-auto border-t border-slate-200 bg-white py-4 px-4 sm:px-6 lg:px-8 text-center text-xs text-slate-500">
                <div class="max-w-7xl mx-auto flex flex-col sm:flex-row justify-between items-center gap-2">
                    <p>&copy; {{ new Date().getFullYear() }} <strong>Katering Rasa Nusantara</strong>. All rights reserved.</p>
                    <p class="text-slate-400">Sistem Manajemen Pesanan Katering Berbasis SPA (Inertia + Vue 3)</p>
                </div>
            </footer>
        </div>
    </div>
</template>
