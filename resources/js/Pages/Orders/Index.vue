<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    orders: Object,
});

const formatRupiah = (num) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num);
};

const getStatusBadge = (status) => {
    switch (status) {
        case 'menunggu_pembayaran':
        case 'menunggu_verifikasi':
            return 'bg-amber-100 text-amber-800 border-amber-200';
        case 'dikonfirmasi':
        case 'selesai':
            return 'bg-emerald-100 text-emerald-800 border-emerald-200';
        case 'dimasak':
        case 'siap':
        case 'diantar':
            return 'bg-amber-50 text-amber-800 border-amber-200';
        case 'ditolak':
        case 'dibatalkan':
            return 'bg-rose-100 text-rose-800 border-rose-200';
        default:
            return 'bg-slate-100 text-slate-800 border-slate-200';
    }
};

const cancelOrder = (orderId) => {
    if (confirm(`Apakah Anda yakin ingin membatalkan pesanan #${orderId}?`)) {
        router.post(`/orders/${orderId}/cancel`);
    }
};
</script>

<template>
    <AppLayout title="Riwayat Pesanan Saya" page-title="Pesanan Saya" page-subtitle="Pantau status pemesanan, verifikasi pembayaran, proses masak dan pengantaran katering Anda">
        <div class="space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Daftar Riwayat Pesanan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Semua pesanan katering yang pernah Anda buat</p>
                </div>
                <Link href="/orders/create" class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Buat Pesanan Baru
                </Link>
            </div>

            <div class="space-y-4">
                <div v-for="order in orders.data" :key="order.id" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden hover:border-amber-300 transition">
                    <!-- Header Card -->
                    <div class="p-4 sm:px-6 bg-slate-50/75 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-3">
                            <span class="font-extrabold text-slate-900">{{ order.kode_invoice || `Pesanan #${order.id}` }}</span>
                            <span class="text-slate-400">&bull;</span>
                            <span class="font-semibold text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded-full border border-amber-200">
                                Kirim: {{ new Date(order.tanggal_kirim).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) }}
                            </span>
                        </div>

                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold border" :class="getStatusBadge(order.status)">
                            {{ order.status.replace('_', ' ').toUpperCase() }}
                        </span>
                    </div>

                    <!-- Body Card -->
                    <div class="p-5 sm:px-6 flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="space-y-2 flex-1">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rincian Menu</p>
                            <div class="space-y-1">
                                <div v-for="item in order.items" :key="item.id" class="flex items-center justify-between text-xs text-slate-700">
                                    <span>
                                        <strong class="text-slate-900">{{ item.menu?.nama || 'Menu' }}</strong> &times; {{ item.jumlah }} porsi
                                    </span>
                                    <span class="text-slate-500 font-medium">
                                        {{ formatRupiah(item.harga_satuan * item.jumlah) }}
                                    </span>
                                </div>
                            </div>
                            <p class="text-xs text-slate-500 pt-2 border-t border-slate-100 flex items-start gap-1">
                                <svg class="w-3.5 h-3.5 text-slate-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                                <span class="truncate">{{ order.alamat_pengiriman }}</span>
                            </p>
                            <p v-if="order.catatan" class="text-[11px] text-slate-500 italic">Catatan: {{ order.catatan }}</p>
                        </div>

                        <div class="flex flex-col sm:flex-row md:flex-col items-start sm:items-center md:items-end justify-between gap-3 shrink-0 pt-4 md:pt-0 border-t md:border-t-0 border-slate-100">
                            <div class="text-left md:text-right">
                                <span class="text-[10px] uppercase font-bold text-slate-400">Total Tagihan</span>
                                <p class="text-base font-extrabold text-amber-600">{{ formatRupiah(order.total) }}</p>
                            </div>

                            <div class="flex items-center gap-2">
                                <a v-if="order.payment?.status === 'lunas'" :href="`/struk/${order.id}`" target="_blank" class="px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                                    Cetak Struk
                                </a>
                                <Link :href="`/orders/${order.id}`" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                                    Detail Pesanan
                                </Link>
                                <button v-if="['menunggu_pembayaran', 'menunggu_verifikasi', 'ditolak'].includes(order.status)" 
                                        @click="cancelOrder(order.id)"
                                        type="button" 
                                        class="px-3 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold rounded-xl border border-rose-200 transition">
                                    Batalkan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="orders.data.length === 0" class="py-16 text-center bg-white rounded-3xl border border-slate-200 p-6">
                    <p class="text-sm font-bold text-slate-800">Belum Ada Pesanan</p>
                    <p class="text-xs text-slate-500 mt-1">Anda belum memiliki riwayat pesanan katering saat ini.</p>
                    <Link href="/orders/create" class="inline-block mt-4 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-xl shadow-sm">
                        Buat Pesanan Pertama Anda
                    </Link>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="orders.links?.length > 3" class="bg-white p-4 rounded-2xl border border-slate-200 flex justify-center gap-1">
                <Link v-for="(link, idx) in orders.links" :key="idx" 
                      :href="link.url || '#'" 
                      v-html="link.label"
                      :class="[
                          'px-3 py-1.5 rounded-lg text-xs font-semibold transition',
                          link.active ? 'bg-amber-500 text-white' : 'text-slate-600 hover:bg-slate-100',
                          !link.url ? 'opacity-40 pointer-events-none' : ''
                      ]" />
            </div>
        </div>
    </AppLayout>
</template>
