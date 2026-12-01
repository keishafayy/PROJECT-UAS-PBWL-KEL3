<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link } from '@inertiajs/vue3'

defineProps({
  stats: Object,
  recentLogs: Array,
})

function formatTanggal(val) {
  if (!val) return '-'
  return new Date(val).toLocaleString('id-ID', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' })
}
</script>

<template>
  <AppLayout title="Dashboard Superadmin" page-title="Dashboard Superadmin" page-subtitle="Kontrol pengguna, hak akses role, dan pemantauan aktivitas sistem">
    <div class="space-y-6">
      <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Pengguna</p>
          <p class="text-2xl font-extrabold text-slate-900 mt-1">{{ stats.totalUsers }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Admin & Staff</p>
          <p class="text-2xl font-extrabold text-amber-600 mt-1">{{ stats.adminCount + stats.staffCount }}</p>
          <p class="text-xs text-slate-500 mt-1">{{ stats.adminCount }} admin · {{ stats.staffCount }} staff</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm col-span-2 lg:col-span-1">
          <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Akun Nonaktif</p>
          <p class="text-2xl font-extrabold text-rose-600 mt-1">{{ stats.inactiveUsers }}</p>
        </div>
      </div>

      <div class="flex flex-wrap gap-3">
        <Link href="/superadmin/users" class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl shadow-sm transition">
          Kelola Pengguna & Role
        </Link>
        <Link href="/superadmin/activity-logs" class="px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold rounded-xl shadow-sm transition">
          Lihat Log Aktivitas
        </Link>
      </div>

      <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
          <h2 class="text-sm font-bold text-slate-800">Aktivitas Terbaru</h2>
          <Link href="/superadmin/activity-logs" class="text-xs font-semibold text-amber-600 hover:text-amber-700">Lihat semua &rarr;</Link>
        </div>
        <div class="divide-y divide-slate-100">
          <div v-if="recentLogs.length === 0" class="px-6 py-10 text-center text-xs text-slate-400">
            Belum ada aktivitas tercatat.
          </div>
          <div v-for="log in recentLogs" :key="log.id" class="px-6 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
            <div>
              <span class="inline-block px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-bold uppercase text-[10px] mr-2">{{ log.action }}</span>
              <span class="text-slate-700">{{ log.description }}</span>
            </div>
            <span class="text-slate-400 shrink-0">{{ formatTanggal(log.created_at) }}</span>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
