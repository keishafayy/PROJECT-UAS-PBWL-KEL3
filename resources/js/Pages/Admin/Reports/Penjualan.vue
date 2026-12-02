<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import EmptyState from '@/Components/EmptyState.vue'
import { router } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

const props = defineProps({
  penjualanHarian: Array,
  penjualanBulanan: Array,
  totalBulanan: [Number, String],
  menuTerlaris: Array,
  bulan: String,
  tahun: String,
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

const maxMenuTerjual = computed(() => {
  const vals = (props.menuTerlaris || []).map((m) => Number(m.total_terjual || 0))
  return Math.max(1, ...vals)
})

const maxBulananOmzet = computed(() => {
  const vals = (props.penjualanBulanan || []).map((b) => Number(b.total_omzet || 0))
  return Math.max(1, ...vals)
})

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
  <AppLayout title="Laporan Penjualan" page-title="Laporan Penjualan" page-subtitle="Rekap omzet harian, bulanan, dan grafik menu terlaris">
    <div class="space-y-6">
      <!-- Filter -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
          <h1 class="text-xl font-bold text-slate-800">Laporan Penjualan — {{ formatBulan(bulan) }}</h1>
          <p class="text-xs text-slate-500 mt-0.5">Mencakup pesanan yang sudah dikonfirmasi / lunas hingga selesai.</p>
        </div>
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
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Omzet Bulan Dipilih</p>
          <p class="text-2xl font-extrabold text-emerald-600 mt-1">{{ formatRupiah(totalBulanan) }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Pesanan Bulan Ini</p>
          <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ totalPesanan }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Menu Terlaris</p>
          <p class="text-base font-bold text-slate-700 mt-1 truncate">{{ menuTerlaris?.[0]?.nama ?? '-' }}</p>
        </div>
      </div>

      <!-- Grafik Menu Terlaris -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-4">
        <div>
          <h2 class="text-sm font-bold text-slate-800">Grafik Top Menu Terlaris</h2>
          <p class="text-xs text-slate-500">Perbandingan jumlah porsi terjual antar menu</p>
        </div>
        <div v-if="menuTerlaris.length === 0" class="py-8 text-center text-xs text-slate-400">
          Belum ada data penjualan menu untuk ditampilkan.
        </div>
        <div v-else class="space-y-3">
          <div v-for="menu in menuTerlaris" :key="menu.nama" class="space-y-1">
            <div class="flex items-center justify-between text-xs">
              <span class="font-semibold text-slate-700 truncate pr-4">{{ menu.nama }}</span>
              <span class="font-bold text-amber-700 shrink-0">{{ menu.total_terjual }} porsi ({{ formatRupiah(menu.total_pendapatan) }})</span>
            </div>
            <div class="h-3 w-full rounded-full bg-slate-100 overflow-hidden">
              <div
                class="h-full rounded-full bg-gradient-to-r from-amber-500 to-orange-500 transition-all duration-300"
                :style="{ width: `${Math.max(4, Math.round((Number(menu.total_terjual) / maxMenuTerjual) * 100))}%` }"
              ></div>
            </div>
          </div>
        </div>
      </div>

      <!-- Rekap Penjualan Bulanan (Tahun Terpilih) -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
          <h2 class="text-sm font-bold text-slate-800">Rekap Penjualan Bulanan (Tahun {{ tahun }})</h2>
        </div>
        <div class="p-6 space-y-3" v-if="penjualanBulanan?.length">
          <div v-for="row in penjualanBulanan" :key="row.bulan" class="space-y-1">
            <div class="flex items-center justify-between text-xs">
              <span class="font-semibold text-slate-700 capitalize">{{ formatBulan(row.bulan) }} ({{ row.total_pesanan }} pesanan)</span>
              <span class="font-bold text-emerald-700">{{ formatRupiah(row.total_omzet) }}</span>
            </div>
            <div class="h-2.5 w-full rounded-full bg-slate-100 overflow-hidden">
              <div
                class="h-full rounded-full bg-emerald-500"
                :style="{ width: `${Math.max(4, Math.round((Number(row.total_omzet) / maxBulananOmzet) * 100))}%` }"
              ></div>
            </div>
          </div>
        </div>
        <div v-else class="px-6 py-8 text-center text-xs text-slate-400">
          Belum ada transaksi penjualan pada tahun {{ tahun }}.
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
    </div>
  </AppLayout>
</template>
