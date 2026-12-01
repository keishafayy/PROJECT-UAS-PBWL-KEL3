<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import EmptyState from '@/Components/EmptyState.vue'
import { Link, router } from '@inertiajs/vue3'
import { reactive } from 'vue'

const props = defineProps({
  logs: Object,
  actions: Array,
  filters: Object,
})

const filters = reactive({
  search: props.filters?.search ?? '',
  action: props.filters?.action ?? '',
})

function applyFilter() {
  router.get('/superadmin/activity-logs', { search: filters.search, action: filters.action }, {
    preserveState: true,
    replace: true,
  })
}

function formatDate(val) {
  if (!val) return '-'
  return new Date(val).toLocaleString('id-ID', {
    day: '2-digit',
    month: 'short',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}
</script>

<template>
  <AppLayout title="Log Aktivitas" page-title="Log Aktivitas Sistem" page-subtitle="Riwayat tindakan autentikasi dan manajemen pengguna">
    <div class="space-y-6">
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 flex flex-col sm:flex-row gap-3">
        <input
          v-model="filters.search"
          type="text"
          placeholder="Cari deskripsi, nama, atau email..."
          class="flex-1 border border-slate-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
          @keyup.enter="applyFilter"
        />
        <select
          v-model="filters.action"
          class="border border-slate-200 rounded-xl px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
          @change="applyFilter"
        >
          <option value="">Semua Aksi</option>
          <option v-for="act in actions" :key="act" :value="act">{{ act }}</option>
        </select>
        <button @click="applyFilter" class="bg-slate-700 hover:bg-slate-800 text-white px-4 py-2 rounded-xl text-sm font-medium transition">
          Filter
        </button>
      </div>

      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
              <tr>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Waktu</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Pengguna</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Aksi</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Deskripsi</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">IP</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              <EmptyState
                v-if="logs.data.length === 0"
                title="Belum Ada Log Aktivitas"
                message="Belum ada aktivitas yang cocok dengan filter pencarian."
                :colspan="5"
              />
              <tr v-for="log in logs.data" :key="log.id" class="hover:bg-slate-50 transition">
                <td class="px-6 py-4 text-xs text-slate-500 whitespace-nowrap">{{ formatDate(log.created_at) }}</td>
                <td class="px-6 py-4">
                  <p class="font-medium text-slate-800">{{ log.user?.nama ?? 'Sistem / Tamu' }}</p>
                  <p class="text-xs text-slate-400">{{ log.user?.email ?? '-' }}</p>
                </td>
                <td class="px-6 py-4">
                  <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                    {{ log.action }}
                  </span>
                </td>
                <td class="px-6 py-4 text-slate-700">{{ log.description }}</td>
                <td class="px-6 py-4 text-xs text-slate-400">{{ log.ip_address ?? '-' }}</td>
              </tr>
            </tbody>
          </table>
        </div>

        <div v-if="logs.links?.length > 3" class="px-6 py-4 border-t border-slate-100 flex flex-wrap gap-1">
          <template v-for="link in logs.links" :key="link.label">
            <Link
              v-if="link.url"
              :href="link.url"
              v-html="link.label"
              class="px-3 py-1.5 rounded-lg text-sm transition"
              :class="link.active ? 'bg-amber-500 text-white font-semibold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
            />
            <span v-else v-html="link.label" class="px-3 py-1.5 rounded-lg text-sm text-slate-300 cursor-default" />
          </template>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
