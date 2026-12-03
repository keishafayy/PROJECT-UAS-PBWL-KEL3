<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import EmptyState from '@/Components/EmptyState.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { Link, router, useForm } from '@inertiajs/vue3'
import { ref, reactive } from 'vue'

const props = defineProps({
  users: Object,
  filters: Object,
})

const filters = reactive({
  search: props.filters?.search ?? '',
  role: props.filters?.role ?? '',
})

function applyFilter() {
  router.get('/superadmin/users', { search: filters.search, role: filters.role }, {
    preserveState: true,
    replace: true,
  })
}

const showDeleteModal = ref(false)
const targetUser = ref(null)
const processing = ref(false)

function confirmDelete(user) {
  targetUser.value = user
  showDeleteModal.value = true
}

function destroyUser() {
  if (!targetUser.value) return
  processing.value = true
  router.delete(`/superadmin/users/${targetUser.value.id}`, {
    preserveScroll: true,
    onFinish: () => {
      processing.value = false
      showDeleteModal.value = false
      targetUser.value = null
    },
  })
}

const roleForm = useForm({ role: '' })

function changeRole(user, newRole) {
  roleForm.role = newRole
  roleForm.patch(`/superadmin/users/${user.id}/role`, {
    preserveScroll: true,
  })
}

function toggleActive(user) {
  router.patch(`/superadmin/users/${user.id}/toggle-active`, {}, {
    preserveScroll: true,
  })
}

const roleBadge = {
  superadmin: 'bg-red-100 text-red-700',
  admin: 'bg-primary-100 text-primary-700',
  staff: 'bg-primary-100 text-primary-700',
  pelanggan: 'bg-green-100 text-green-700',
}

const roleOptions = ['superadmin', 'admin', 'staff', 'pelanggan']
</script>

<template>
  <AppLayout title="Manajemen User">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-slate-800">Manajemen User</h1>
          <p class="text-sm text-slate-500 mt-1">Kelola semua pengguna dan role mereka</p>
        </div>
        <Link
          href="/superadmin/users/create"
          class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold px-4 py-2 rounded-xl transition"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          Tambah User
        </Link>
      </div>

      <!-- Filter Bar -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 flex flex-col sm:flex-row gap-3">
        <input
          v-model="filters.search"
          type="text"
          placeholder="Cari nama atau email..."
          class="flex-1 border border-slate-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
          @keyup.enter="applyFilter"
        />
        <select
          v-model="filters.role"
          class="border border-slate-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
          @change="applyFilter"
        >
          <option value="">Semua Role</option>
          <option v-for="r in roleOptions" :key="r" :value="r">{{ r }}</option>
        </select>
        <button
          @click="applyFilter"
          class="bg-slate-700 hover:bg-slate-800 text-white px-4 py-2 rounded-xl text-sm font-medium transition"
        >
          Cari
        </button>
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
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Role</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Status</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              <EmptyState
                v-if="users.data.length === 0"
                title="Tidak Ada User Ditemukan"
                message="Belum ada user yang cocok dengan filter, atau data user masih kosong."
                :colspan="7"
              />
              <tr
                v-for="(user, idx) in users.data"
                :key="user.id"
                class="hover:bg-cream transition"
              >
                <td class="px-6 py-4 text-slate-500">{{ users.from + idx }}</td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-full bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-sm uppercase">
                      {{ user.nama?.charAt(0) ?? '?' }}
                    </div>
                    <span class="font-medium text-slate-800">{{ user.nama }}</span>
                  </div>
                </td>
                <td class="px-6 py-4 text-slate-600">{{ user.email }}</td>
                <td class="px-6 py-4 text-slate-500 max-w-xs truncate">{{ user.alamat ?? '-' }}</td>
                <td class="px-6 py-4">
                  <select
                    :value="user.role"
                    class="border border-slate-200 rounded-lg px-2 py-1 text-xs focus:outline-none focus:ring-2 focus:ring-amber-400"
                    @change="changeRole(user, $event.target.value)"
                  >
                    <option v-for="r in roleOptions" :key="r" :value="r">{{ r }}</option>
                  </select>
                </td>
                <td class="px-6 py-4 text-center">
                  <span
                    class="px-2.5 py-1 rounded-full text-xs font-semibold"
                    :class="user.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700'"
                  >
                    {{ user.is_active ? 'Aktif' : 'Nonaktif' }}
                  </span>
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center justify-center gap-2">
                    <button
                      type="button"
                      @click="toggleActive(user)"
                      class="inline-flex items-center gap-1 text-xs px-3 py-1.5 rounded-lg font-medium transition"
                      :class="user.is_active ? 'bg-amber-50 text-amber-700 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100'"
                    >
                      {{ user.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                    </button>
                    <Link
                      :href="`/superadmin/users/${user.id}/edit`"
                      class="inline-flex items-center gap-1 text-xs bg-primary-50 text-primary-600 hover:bg-primary-100 px-3 py-1.5 rounded-lg font-medium transition"
                    >
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                      Edit
                    </Link>
                    <button
                      @click="confirmDelete(user)"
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
        <div v-if="users.links?.length > 3" class="px-6 py-4 border-t border-slate-100 flex flex-wrap gap-1">
          <template v-for="link in users.links" :key="link.label">
            <Link
              v-if="link.url"
              :href="link.url"
              v-html="link.label"
              class="px-3 py-1.5 rounded-lg text-sm transition"
              :class="link.active
                ? 'bg-amber-500 text-white font-semibold'
                : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
            />
            <span
              v-else
              v-html="link.label"
              class="px-3 py-1.5 rounded-lg text-sm text-slate-300 cursor-default"
            />
          </template>
        </div>
      </div>
    </div>

    <ConfirmModal
      :show="showDeleteModal"
      title="Hapus User"
      :message="targetUser ? `Hapus user '${targetUser.nama}'? Tindakan ini tidak dapat dibatalkan.` : ''"
      :processing="processing"
      @confirm="destroyUser"
      @cancel="showDeleteModal = false"
    />
  </AppLayout>
</template>
