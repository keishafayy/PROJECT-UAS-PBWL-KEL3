<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import EmptyState from '@/Components/EmptyState.vue'
import { router } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const props = defineProps({
  penjualanHarian: Array,
  totalBulanan: [Number, String],
  menuTerlaris: Array,
  bulan: String,
})

const selectedBulan = ref(props.bulan)

function applyFilter() {
  router.get('/admin/reports/penjualan', { bulan: selectedBulan.value }, {
    preserveState: true,
    preserveScroll: true,
  })
}

const totalPesanan = computed(() =>
  props.penjualanHarian.reduce((sum, row) => sum + Number(row.total_pesanan || 0), 0)
)

function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value ?? 0)
}

function formatTanggal(value) {
  if (!value) return '-'
  return new Date(value).toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' })
}

function formatBulan(value) {
  if (!value) return '-'
  const [year, month] = String(value).split('-')
  return new Date(`${year}-${month}-01`).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' })
}
</script>

<template>
  <AppLayout title="Laporan Penjualan" page-title="Laporan Penjualan" page-subtitle="Ringkasan omzet harian dan menu terlaris katering">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-slate-800">Laporan Penjualan</h1>
          <p class="text-sm text-slate-500 mt-1">Periode {{ formatBulan(bulan) }}</p>
        </div>
      </div>

      <!-- Filter -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4">
        <form @submit.prevent="applyFilter" class="flex flex-wrap items-end gap-3">
          <div>
            <label for="bulan" class="block text-xs font-bold text-slate-700 mb-1">Pilih Bulan</label>
            <input
              id="bulan"
              v-model="selectedBulan"
              type="month"
              class="rounded-xl border-slate-200 text-sm py-2 px-3 focus:border-amber-500 focus:ring-amber-500 bg-slate-50"
            />
          </div>
          <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl shadow-sm transition">
            Tampilkan
          </button>
        </form>
      </div>

      <!-- Ringkasan Kartu -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Omzet</p>
          <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ formatRupiah(totalBulanan) }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Pesanan</p>
          <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ totalPesanan }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Menu Terlaris</p>
          <p class="text-base font-bold text-slate-700 mt-1 truncate">{{ menuTerlaris?.[0]?.nama ?? '-' }}</p>
        </div>
      </div>

      <!-- Penjualan Harian -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
          <h2 class="text-sm font-bold text-slate-800">Rekap Penjualan Harian</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
              <tr>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Tanggal Kirim</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Jumlah Pesanan</th>
                <th class="text-right px-6 py-4 font-semibold text-slate-600">Total Omzet</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              <EmptyState
                v-if="penjualanHarian.length === 0"
                title="Belum Ada Penjualan"
                message="Belum ada transaksi penjualan pada periode bulan ini."
                :colspan="3"
              />
              <tr v-for="row in penjualanHarian" :key="row.tanggal_kirim" class="hover:bg-slate-50 transition">
                <td class="px-6 py-4 font-medium text-slate-800">{{ formatTanggal(row.tanggal_kirim) }}</td>
                <td class="px-6 py-4 text-center text-slate-600">{{ row.total_pesanan }}</td>
                <td class="px-6 py-4 text-right font-semibold text-emerald-600">{{ formatRupiah(row.total_omzet) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Menu Terlaris -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
          <h2 class="text-sm font-bold text-slate-800">Top 10 Menu Terlaris</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
              <tr>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">#</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Nama Menu</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Total Terjual</th>
                <th class="text-right px-6 py-4 font-semibold text-slate-600">Total Pendapatan</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              <EmptyState
                v-if="menuTerlaris.length === 0"
                title="Belum Ada Data Menu"
                message="Belum ada menu terjual yang tercatat pada periode ini."
                :colspan="4"
              />
              <tr v-for="(menu, idx) in menuTerlaris" :key="menu.nama" class="hover:bg-slate-50 transition">
                <td class="px-6 py-4 text-slate-500">{{ idx + 1 }}</td>
                <td class="px-6 py-4 font-medium text-slate-800">{{ menu.nama }}</td>
                <td class="px-6 py-4 text-center">
                  <span class="bg-amber-50 text-amber-600 text-xs font-semibold px-2.5 py-1 rounded-full">{{ menu.total_terjual }} porsi</span>
                </td>
                <td class="px-6 py-4 text-right font-semibold text-slate-700">{{ formatRupiah(menu.total_pendapatan) }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
