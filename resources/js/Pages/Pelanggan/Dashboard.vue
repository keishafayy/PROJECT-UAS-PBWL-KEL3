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
  <AppLayout title="Dashboard Pelanggan" page-title="Dashboard Pelanggan" page-subtitle="Ringkasan pesanan katering dan pintasan pemesanan Anda">
    <div class="space-y-6">
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Pesanan</p>
          <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ stats.totalPesanan }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Perlu Pembayaran</p>
          <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ stats.menungguBayar }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Sedang Diproses</p>
          <p class="text-2xl font-extrabold text-primary-600 mt-1">{{ stats.sedangDiproses }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Selesai</p>
          <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ stats.selesai }}</p>
        </div>
      </div>

      <div class="flex flex-wrap gap-3">
        <Link href="/" class="px-4 py-2.5 bg-white border border-slate-200 hover:bg-cream text-slate-700 text-xs font-bold rounded-xl transition">
          Lihat Katalog Menu
        </Link>
        <Link href="/orders/create" class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl shadow-sm transition">
          + Buat Pesanan Baru
        </Link>
        <Link href="/orders" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl shadow-sm transition">
          Riwayat Pesanan Saya
        </Link>
      </div>

      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
          <h2 class="text-sm font-bold text-slate-800">Pesanan Terbaru Anda</h2>
          <Link href="/orders" class="text-xs font-semibold text-amber-600 hover:text-amber-700">Lihat semua &rarr;</Link>
        </div>
        <div class="divide-y divide-slate-100">
          <div v-if="recentOrders.length === 0" class="px-6 py-10 text-center text-xs text-slate-400">
            Anda belum memiliki pesanan. Yuk mulai pesan dari katalog menu!
          </div>
          <div v-for="order in recentOrders" :key="order.id" class="px-6 py-3.5 flex items-center justify-between text-xs">
            <div>
              <Link :href="`/orders/${order.id}`" class="font-bold text-slate-800 hover:text-amber-600">
                Pesanan #{{ order.id }}
              </Link>
              <p class="text-slate-500">Status: {{ order.status.replace('_', ' ') }}</p>
            </div>
            <span class="font-bold text-amber-600">{{ formatRupiah(order.total) }}</span>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
