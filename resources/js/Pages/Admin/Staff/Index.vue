<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import EmptyState from '@/Components/EmptyState.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'

defineProps({
  staffs: Object,
})

const showDeleteModal = ref(false)
const targetStaff = ref(null)
const processing = ref(false)

function confirmDelete(staff) {
  targetStaff.value = staff
  showDeleteModal.value = true
}

function destroyStaff() {
  if (!targetStaff.value) return
  processing.value = true
  router.delete(`/admin/staff/${targetStaff.value.id}`, {
    preserveScroll: true,
    onFinish: () => {
      processing.value = false
      showDeleteModal.value = false
      targetStaff.value = null
    },
  })
}
</script>

<template>
  <AppLayout title="Akun Staff" page-title="Kelola Akun Staff" page-subtitle="Kelola akun untuk petugas dapur dan pengantaran">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-slate-800">Akun Staff</h1>
          <p class="text-sm text-slate-500 mt-1">Kelola akun petugas operasional dapur & pengantaran</p>
        </div>
        <Link
          href="/admin/staff/create"
          class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold px-4 py-2 rounded-xl transition"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          Tambah Staff
        </Link>
      </div>

      <!-- Table -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-cream border-b border-slate-100">
              <tr>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">#</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Nama</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Email</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Alamat</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              <EmptyState
                v-if="staffs.data.length === 0"
                title="Belum Ada Akun Staff"
                message="Tambahkan akun staff untuk petugas dapur dan pengantaran katering."
                :colspan="5"
              >
                <template #action>
                  <Link href="/admin/staff/create" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold px-4 py-2 rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Staff
                  </Link>
                </template>
              </EmptyState>
              <tr
                v-for="(staff, idx) in staffs.data"
                :key="staff.id"
                class="hover:bg-cream transition"
              >
                <td class="px-6 py-4 text-slate-500">{{ staffs.from + idx }}</td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-sm uppercase">
                      {{ staff.nama?.charAt(0) ?? '?' }}
                    </div>
                    <span class="font-medium text-slate-800">{{ staff.nama }}</span>
                  </div>
                </td>
                <td class="px-6 py-4 text-slate-600">{{ staff.email }}</td>
                <td class="px-6 py-4 text-slate-500 max-w-xs truncate">{{ staff.alamat ?? '-' }}</td>
                <td class="px-6 py-4">
                  <div class="flex items-center justify-center gap-2">
                    <Link
                      :href="`/admin/staff/${staff.id}/edit`"
                      class="inline-flex items-center gap-1 text-xs bg-primary-50 text-primary-600 hover:bg-primary-100 px-3 py-1.5 rounded-lg font-medium transition"
                    >
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                      Edit
                    </Link>
                    <button
                      @click="confirmDelete(staff)"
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
        <div v-if="staffs.links?.length > 3" class="px-6 py-4 border-t border-slate-100 flex flex-wrap gap-1">
          <template v-for="link in staffs.links" :key="link.label">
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
      title="Hapus Akun Staff"
      :message="targetStaff ? `Hapus akun staff '${targetStaff.nama}'? Tindakan ini tidak dapat dibatalkan.` : ''"
      :processing="processing"
      @confirm="destroyStaff"
      @cancel="showDeleteModal = false"
    />
  </AppLayout>
</template>
