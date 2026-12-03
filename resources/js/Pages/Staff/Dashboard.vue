<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
  tanggal: String,
  stats: Object,
  orders: Array,
})
</script>

<template>
  <AppLayout title="Dashboard Staff" page-title="Dashboard Staff & Dapur" page-subtitle="Ringkasan jadwal masak dan pengantaran hari ini">
    <div class="space-y-6">
      <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm text-center">
          <p class="text-[10px] font-bold uppercase text-slate-400">Perlu Dimasak</p>
          <p class="text-2xl font-extrabold text-primary-600 mt-1">{{ stats.perluDimasak }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm text-center">
          <p class="text-[10px] font-bold uppercase text-slate-400">Dimasak</p>
          <p class="text-2xl font-extrabold text-primary-600 mt-1">{{ stats.sedangDimasak }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm text-center">
          <p class="text-[10px] font-bold uppercase text-slate-400">Siap</p>
          <p class="text-2xl font-extrabold text-cyan-600 mt-1">{{ stats.siapDiantar }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm text-center">
          <p class="text-[10px] font-bold uppercase text-slate-400">Diantar</p>
          <p class="text-2xl font-extrabold text-orange-600 mt-1">{{ stats.dalamAntar }}</p>
        </div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm text-center col-span-2 sm:col-span-1">
          <p class="text-[10px] font-bold uppercase text-slate-400">Selesai</p>
          <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ stats.selesai }}</p>
        </div>
      </div>

      <div>
        <Link href="/staff/orders" class="inline-flex items-center gap-2 px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl shadow-sm transition">
          Buka Antrean Dapur & Pengantaran
        </Link>
      </div>

      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
          <h2 class="text-sm font-bold text-slate-800">Jadwal Hari Ini ({{ tanggal }})</h2>
        </div>
        <div class="divide-y divide-slate-100">
          <div v-if="orders.length === 0" class="px-6 py-10 text-center text-xs text-slate-400">
            Belum ada jadwal pesanan aktif untuk hari ini.
          </div>
          <div v-for="order in orders" :key="order.id" class="px-6 py-3.5 flex items-center justify-between text-xs">
            <div>
              <p class="font-bold text-slate-800">#{{ order.id }} — {{ order.user?.nama ?? 'Pelanggan' }}</p>
              <p class="text-slate-500 truncate max-w-md">{{ order.alamat_pengiriman }}</p>
            </div>
            <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase bg-slate-100 text-slate-700">{{ order.status }}</span>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
