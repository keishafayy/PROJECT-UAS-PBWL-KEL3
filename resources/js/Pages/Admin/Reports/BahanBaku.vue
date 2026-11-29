<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import EmptyState from '@/Components/EmptyState.vue'
import { router } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({
  rekap: Array,
  tanggal: String,
})

const selectedTanggal = ref(props.tanggal)

function applyFilter() {
  router.get('/admin/reports/bahan-baku', { tanggal: selectedTanggal.value }, {
    preserveState: true,
    preserveScroll: true,
  })
}

function formatTanggal(value) {
  if (!value) return '-'
  return new Date(value).toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
}

function formatAngka(value) {
  return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 2 }).format(value ?? 0)
}
</script>

<template>
  <AppLayout title="Rekap Bahan Baku" page-title="Rekap Kebutuhan Bahan Baku" page-subtitle="Estimasi total bahan baku yang dibutuhkan berdasarkan pesanan terkonfirmasi">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-slate-800">Rekap Bahan Baku</h1>
          <p class="text-sm text-slate-500 mt-1">Total kebutuhan bahan baku untuk tanggal pengantaran terpilih</p>
        </div>
      </div>

      <!-- Filter -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4">
        <form @submit.prevent="applyFilter" class="flex flex-wrap items-end gap-3">
          <div>
            <label for="tanggal" class="block text-xs font-bold text-slate-700 mb-1">Tanggal Pengantaran</label>
            <input
              id="tanggal"
              v-model="selectedTanggal"
              type="date"
              class="rounded-xl border-slate-200 text-sm py-2 px-3 focus:border-amber-500 focus:ring-amber-500 bg-slate-50"
            />
          </div>
          <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl shadow-sm transition">
            Tampilkan
          </button>
        </form>
      </div>

      <!-- Ringkasan -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Jenis Bahan</p>
          <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ rekap.length }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Tanggal</p>
          <p class="text-base font-bold text-slate-700 mt-1">{{ formatTanggal(tanggal) }}</p>
        </div>
      </div>

      <!-- Table -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
              <tr>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">#</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Nama Bahan</th>
                <th class="text-right px-6 py-4 font-semibold text-slate-600">Total Kebutuhan</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Satuan</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              <EmptyState
                v-if="rekap.length === 0"
                title="Belum Ada Kebutuhan Bahan"
                message="Belum ada pesanan terkonfirmasi pada tanggal ini, sehingga kebutuhan bahan baku masih kosong."
                :colspan="4"
              />
              <tr v-for="(item, idx) in rekap" :key="item.id" class="hover:bg-slate-50 transition">
                <td class="px-6 py-4 text-slate-500">{{ idx + 1 }}</td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <span class="font-medium text-slate-800">{{ item.nama_bahan }}</span>
                  </div>
                </td>
                <td class="px-6 py-4 text-right font-bold text-amber-600">{{ formatAngka(item.total_kebutuhan) }}</td>
                <td class="px-6 py-4 text-slate-500">{{ item.satuan }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
