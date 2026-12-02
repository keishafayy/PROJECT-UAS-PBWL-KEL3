<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import EmptyState from '@/Components/EmptyState.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { Link, router, useForm } from '@inertiajs/vue3'
import { computed, ref } from 'vue'

const props = defineProps({
  quotas: Object,
  monthQuotas: Array,
  bulan: String,
})

const showDeleteModal = ref(false)
const targetQuota = ref(null)
const processing = ref(false)

const showUpsertModal = ref(false)
const upsertForm = useForm({
  tanggal: '',
  kuota: 30,
  terpakai: 0,
})

const monthMeta = computed(() => {
  const [y, m] = String(props.bulan).split('-').map(Number)
  const firstDay = new Date(y, m - 1, 1)
  const daysInMonth = new Date(y, m, 0).getDate()
  const startWeekday = firstDay.getDay() // 0 = Min
  const label = firstDay.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' })
  return { y, m, daysInMonth, startWeekday, label }
})

const quotaMap = computed(() => {
  const map = {}
  for (const q of props.monthQuotas || []) {
    map[q.tanggal] = q
  }
  return map
})

const calendarCells = computed(() => {
  const cells = []
  for (let i = 0; i < monthMeta.value.startWeekday; i++) {
    cells.push(null)
  }
  for (let d = 1; d <= monthMeta.value.daysInMonth; d++) {
    const mm = String(monthMeta.value.m).padStart(2, '0')
    const dd = String(d).padStart(2, '0')
    const dateStr = `${monthMeta.value.y}-${mm}-${dd}`
    cells.push({
      day: d,
      tanggal: dateStr,
      quota: quotaMap.value[dateStr] || null,
    })
  }
  return cells
})

function changeMonth(delta) {
  const dt = new Date(monthMeta.value.y, monthMeta.value.m - 1 + delta, 1)
  const nextBulan = `${dt.getFullYear()}-${String(dt.getMonth() + 1).padStart(2, '0')}`
  router.get('/admin/quotas', { bulan: nextBulan }, { preserveState: true, preserveScroll: true })
}

function openDayModal(cell) {
  upsertForm.clearErrors()
  upsertForm.tanggal = cell.tanggal
  upsertForm.kuota = cell.quota ? cell.quota.kuota : 30
  upsertForm.terpakai = cell.quota ? cell.quota.terpakai : 0
  showUpsertModal.value = true
}

function submitUpsert() {
  upsertForm.post('/admin/quotas/upsert', {
    preserveScroll: true,
    onSuccess: () => {
      showUpsertModal.value = false
    },
  })
}

function confirmDelete(quota) {
  targetQuota.value = quota
  showDeleteModal.value = true
}

function destroyQuota() {
  if (!targetQuota.value) return
  processing.value = true
  router.delete(`/admin/quotas/${targetQuota.value.id}`, {
    preserveScroll: true,
    onFinish: () => {
      processing.value = false
      showDeleteModal.value = false
      targetQuota.value = null
    },
  })
}

function formatTanggal(value) {
  if (!value) return '-'
  return new Date(value).toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
}
</script>

<template>
  <AppLayout title="Kuota Harian" page-title="Kelola Kuota Harian" page-subtitle="Atur batas maksimal pesanan katering melalui tampilan kalender">
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-slate-800">Kalender Kuota Harian</h1>
          <p class="text-sm text-slate-500 mt-1">Klik tanggal pada kalender untuk menetapkan atau mengubah kuota pesanan</p>
        </div>
        <Link
          href="/admin/quotas/create"
          class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-xs sm:text-sm font-semibold px-4 py-2 rounded-xl transition self-start sm:self-auto"
        >
          + Tambah Kuota Manual
        </Link>
      </div>

      <!-- Kalender Kuota Admin -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 sm:p-6 space-y-4">
        <div class="flex items-center justify-between">
          <button type="button" @click="changeMonth(-1)" class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700">
            &larr; Bulan Sebelumnya
          </button>
          <h2 class="text-base font-bold text-slate-900 capitalize">{{ monthMeta.label }}</h2>
          <button type="button" @click="changeMonth(1)" class="px-3 py-1.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-xs font-semibold text-slate-700">
            Bulan Berikutnya &rarr;
          </button>
        </div>

        <div class="grid grid-cols-7 gap-2 text-center text-[11px] font-bold uppercase text-slate-400">
          <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
        </div>

        <div class="grid grid-cols-7 gap-2">
          <div
            v-for="(cell, idx) in calendarCells"
            :key="idx"
            class="min-h-[76px] sm:min-h-[88px] rounded-xl border p-2 text-left transition"
            :class="!cell ? 'border-transparent bg-transparent' : (cell.quota ? (cell.quota.sisa > 0 ? 'border-emerald-200 bg-emerald-50/50 hover:border-amber-400 cursor-pointer' : 'border-rose-200 bg-rose-50/50 hover:border-amber-400 cursor-pointer') : 'border-slate-200 bg-slate-50/50 hover:border-amber-400 cursor-pointer')"
            @click="cell && openDayModal(cell)"
          >
            <template v-if="cell">
              <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-800">{{ cell.day }}</span>
                <span
                  v-if="cell.quota"
                  class="text-[10px] font-bold px-1.5 py-0.5 rounded-full"
                  :class="cell.quota.sisa > 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'"
                >
                  {{ cell.quota.sisa > 0 ? `Sisa ${cell.quota.sisa}` : 'Penuh' }}
                </span>
              </div>
              <div v-if="cell.quota" class="mt-2 text-[11px] text-slate-600 space-y-0.5">
                <p>Kuota: <strong class="text-slate-900">{{ cell.quota.kuota }}</strong></p>
                <p>Terpakai: <strong>{{ cell.quota.terpakai }}</strong></p>
              </div>
              <p v-else class="mt-3 text-[10px] text-slate-400">Klik untuk atur</p>
            </template>
          </div>
        </div>
      </div>

      <!-- Tabel Ringkasan Kuota -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100">
          <h2 class="text-sm font-bold text-slate-800">Daftar Semua Kuota Terjadwal</h2>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
              <tr>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">#</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Tanggal</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Kuota</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Terpakai</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Sisa</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              <EmptyState
                v-if="quotas.data.length === 0"
                title="Belum Ada Kuota"
                message="Klik tanggal pada kalender di atas untuk menetapkan kuota harian."
                :colspan="6"
              />
              <tr v-for="(quota, idx) in quotas.data" :key="quota.id" class="hover:bg-slate-50 transition">
                <td class="px-6 py-4 text-slate-500">{{ quotas.from + idx }}</td>
                <td class="px-6 py-4 font-medium text-slate-800">{{ formatTanggal(quota.tanggal) }}</td>
                <td class="px-6 py-4 text-center font-semibold text-slate-700">{{ quota.kuota }}</td>
                <td class="px-6 py-4 text-center text-slate-600">{{ quota.terpakai }}</td>
                <td class="px-6 py-4 text-center">
                  <span
                    class="text-xs font-semibold px-2.5 py-1 rounded-full"
                    :class="(quota.kuota - quota.terpakai) > 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600'"
                  >
                    {{ Math.max(0, quota.kuota - quota.terpakai) }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center justify-center gap-2">
                    <Link :href="`/admin/quotas/${quota.id}/edit`" class="text-xs bg-blue-50 text-blue-600 hover:bg-blue-100 px-3 py-1.5 rounded-lg font-medium transition">
                      Edit
                    </Link>
                    <button @click="confirmDelete(quota)" class="text-xs bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1.5 rounded-lg font-medium transition">
                      Hapus
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div v-if="quotas.links?.length > 3" class="px-6 py-4 border-t border-slate-100 flex flex-wrap gap-1">
          <template v-for="link in quotas.links" :key="link.label">
            <Link v-if="link.url" :href="link.url" v-html="link.label"
              class="px-3 py-1.5 rounded-lg text-sm transition"
              :class="link.active ? 'bg-amber-500 text-white font-semibold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
            />
            <span v-else v-html="link.label" class="px-3 py-1.5 rounded-lg text-sm text-slate-300 cursor-default"/>
          </template>
        </div>
      </div>
    </div>

    <!-- Modal Set Kuota Kalender -->
    <Teleport to="body">
      <div v-if="showUpsertModal" class="fixed inset-0 z-[60] overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex min-h-screen items-center justify-center p-4">
          <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" @click="showUpsertModal = false"></div>
          <form @submit.prevent="submitUpsert" class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-xl border border-slate-200 space-y-4">
            <h3 class="text-base font-bold text-slate-900">Atur Kuota Tanggal {{ upsertForm.tanggal }}</h3>
            <p class="text-xs text-slate-500">Terpakai saat ini: {{ upsertForm.terpakai }} pesanan.</p>

            <div>
              <label class="block text-xs font-semibold text-slate-700 mb-1">Jumlah Kuota Pesanan</label>
              <input
                v-model="upsertForm.kuota"
                type="number"
                :min="upsertForm.terpakai"
                required
                class="w-full rounded-xl border px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
                :class="upsertForm.errors.kuota ? 'border-red-400 bg-red-50' : 'border-slate-200'"
              />
              <p v-if="upsertForm.errors.kuota" class="mt-1 text-xs text-red-500">{{ upsertForm.errors.kuota }}</p>
            </div>

            <div class="flex justify-end gap-2 pt-2">
              <button type="button" @click="showUpsertModal = false" class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                Batal
              </button>
              <button type="submit" :disabled="upsertForm.processing" class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold disabled:opacity-50">
                {{ upsertForm.processing ? 'Menyimpan...' : 'Simpan Kuota' }}
              </button>
            </div>
          </form>
        </div>
      </div>
    </Teleport>

    <ConfirmModal
      :show="showDeleteModal"
      title="Hapus Kuota"
      :message="targetQuota ? `Hapus kuota tanggal ${formatTanggal(targetQuota.tanggal)}? Kuota yang sudah terpakai tidak dapat dihapus.` : ''"
      :processing="processing"
      @confirm="destroyQuota"
      @cancel="showDeleteModal = false"
    />
  </AppLayout>
</template>
