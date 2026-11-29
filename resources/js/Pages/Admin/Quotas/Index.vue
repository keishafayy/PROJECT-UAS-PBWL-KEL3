<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import EmptyState from '@/Components/EmptyState.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'

defineProps({
  quotas: Object,
})

const showDeleteModal = ref(false)
const targetQuota = ref(null)
const processing = ref(false)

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
  <AppLayout title="Kuota Harian" page-title="Kelola Kuota Harian" page-subtitle="Atur batas maksimal pesanan katering per hari">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-slate-800">Kuota Harian</h1>
          <p class="text-sm text-slate-500 mt-1">Batasi jumlah pesanan yang dapat diterima setiap hari</p>
        </div>
        <Link
          href="/admin/quotas/create"
          class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold px-4 py-2 rounded-xl transition"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          Tambah Kuota
        </Link>
      </div>

      <!-- Table -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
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
                message="Tambahkan kuota harian untuk mengatur batas maksimal pesanan per tanggal."
                :colspan="6"
              >
                <template #action>
                  <Link href="/admin/quotas/create" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold px-4 py-2 rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Kuota
                  </Link>
                </template>
              </EmptyState>
              <tr
                v-for="(quota, idx) in quotas.data"
                :key="quota.id"
                class="hover:bg-slate-50 transition"
              >
                <td class="px-6 py-4 text-slate-500">{{ quotas.from + idx }}</td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="font-medium text-slate-800">{{ formatTanggal(quota.tanggal) }}</span>
                  </div>
                </td>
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
                    <Link
                      :href="`/admin/quotas/${quota.id}/edit`"
                      class="inline-flex items-center gap-1 text-xs bg-blue-50 text-blue-600 hover:bg-blue-100 px-3 py-1.5 rounded-lg font-medium transition"
                    >
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                      Edit
                    </Link>
                    <button
                      @click="confirmDelete(quota)"
                      class="inline-flex items-center gap-1 text-xs bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1.5 rounded-lg font-medium transition"
                    >
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                      Hapus
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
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
