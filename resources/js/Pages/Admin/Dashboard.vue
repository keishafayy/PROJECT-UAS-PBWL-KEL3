<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
  stats: Object,
  recentOrders: Array,
})

function formatRupiah(val) {
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(val ?? 0)
}
</script>

<template>
  <AppLayout title="Dashboard Admin" page-title="Dashboard Admin Katering" page-subtitle="Ringkasan operasional harian, verifikasi pembayaran, dan kuota">
    <div class="space-y-6">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Pesanan Hari Ini</p>
          <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ stats.pesananHariIni }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Menunggu Verifikasi</p>
          <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ stats.menungguVerifikasi }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kuota Terpakai Hari Ini</p>
          <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ stats.kuotaTerpakai }} / {{ stats.kuotaTotal }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Menu</p>
          <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ stats.totalMenu }}</p>
        </div>
      </div>

      <div class="flex flex-wrap gap-3">
        <Link href="/admin/orders" class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl shadow-sm transition">
          Verifikasi Pembayaran
        </Link>
        <Link href="/admin/menus" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl transition">
          Kelola Menu
        </Link>
        <Link href="/admin/quotas" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold rounded-xl transition">
          Atur Kuota Harian
        </Link>
      </div>

      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
          <h2 class="text-sm font-bold text-slate-800">Pesanan Terbaru</h2>
          <Link href="/admin/orders" class="text-xs font-semibold text-amber-600 hover:text-amber-700">Lihat semua &rarr;</Link>
        </div>
        <div class="divide-y divide-slate-100">
          <div v-if="recentOrders.length === 0" class="px-6 py-10 text-center text-xs text-slate-400">
            Belum ada pesanan masuk.
          </div>
          <div v-for="order in recentOrders" :key="order.id" class="px-6 py-3.5 flex items-center justify-between text-xs">
            <div>
              <p class="font-bold text-slate-800">#{{ order.id }} — {{ order.user?.nama ?? 'Pelanggan' }}</p>
              <p class="text-slate-500">Status: {{ order.status.replace('_', ' ') }}</p>
            </div>
            <span class="font-bold text-amber-600">{{ formatRupiah(order.total) }}</span>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
