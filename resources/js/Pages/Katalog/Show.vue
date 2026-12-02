<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    menu: Object,
    relatedMenus: Array,
});

const page = usePage();
const user = page.props.auth?.user;

const formatRupiah = (num) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num ?? 0);
};
</script>

<template>
    <AppLayout :title="menu.nama" :page-title="menu.nama" :page-subtitle="`Kategori ${menu.category?.nama || 'Menu'}`">
        <div class="max-w-5xl mx-auto space-y-8">
            <div>
                <Link href="/katalog" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-amber-600">
                    &larr; Kembali ke Katalog Menu
                </Link>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-2">
                <div class="bg-slate-100 min-h-[280px]">
                    <img v-if="menu.foto_url || menu.foto" :src="menu.foto_url || `/storage/${menu.foto}`" :alt="menu.nama" class="w-full h-full object-cover" />
                    <div v-else class="w-full h-full flex items-center justify-center bg-amber-50 text-amber-600 text-sm font-bold">
                        Rasa Nusantara
                    </div>
                </div>

                <div class="p-6 sm:p-8 flex flex-col justify-between space-y-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-bold">
                                {{ menu.category?.nama || 'Menu' }}
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold" :class="menu.stok > 0 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'">
                                {{ menu.stok > 0 ? `Tersedia (${menu.stok} porsi)` : 'Stok Habis' }}
                            </span>
                        </div>

                        <h1 class="text-2xl font-extrabold text-slate-900">{{ menu.nama }}</h1>
                        <p class="text-2xl font-extrabold text-amber-600">{{ formatRupiah(menu.harga) }} <span class="text-xs font-medium text-slate-400">/ porsi</span></p>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ menu.deskripsi || 'Hidangan katering Nusantara pilihan dengan bahan baku segar harian.' }}</p>

                        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-700 flex items-center justify-between">
                            <span class="font-semibold">Minimal Pemesanan</span>
                            <span class="font-bold text-slate-900">{{ menu.min_porsi ?? 1 }} porsi</span>
                        </div>

                        <div v-if="menu.ingredients?.length > 0" class="space-y-2">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Komposisi Bahan Utama</p>
                            <div class="flex flex-wrap gap-2">
                                <span v-for="ing in menu.ingredients" :key="ing.id" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-medium">
                                    {{ ing.nama }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex flex-wrap gap-3">
                        <Link
                            v-if="user?.role === 'pelanggan' && menu.stok > 0"
                            :href="`/orders/create?menu_id=${menu.id}`"
                            class="flex-1 text-center py-3 px-5 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white text-xs sm:text-sm font-bold rounded-xl shadow-md transition"
                        >
                            Pesan Menu Ini Sekarang
                        </Link>
                        <Link
                            v-else-if="!user"
                            href="/login"
                            class="flex-1 text-center py-3 px-5 bg-amber-500 hover:bg-amber-600 text-white text-xs sm:text-sm font-bold rounded-xl shadow-md transition"
                        >
                            Masuk untuk Memesan
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Menu Terkait -->
            <div v-if="relatedMenus.length > 0" class="space-y-4">
                <h2 class="text-lg font-extrabold text-slate-900">Menu Serupa di Kategori Ini</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <Link
                        v-for="rel in relatedMenus"
                        :key="rel.id"
                        :href="`/katalog/${rel.id}`"
                        class="bg-white rounded-2xl border border-slate-200 hover:border-amber-300 shadow-sm p-4 transition"
                    >
                        <div class="h-32 rounded-xl overflow-hidden bg-slate-100 mb-3">
                            <img v-if="rel.foto_url || rel.foto" :src="rel.foto_url || `/storage/${rel.foto}`" :alt="rel.nama" class="w-full h-full object-cover" />
                        </div>
                        <p class="text-sm font-bold text-slate-900 truncate">{{ rel.nama }}</p>
                        <p class="text-xs font-bold text-amber-600 mt-1">{{ formatRupiah(rel.harga) }}</p>
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
