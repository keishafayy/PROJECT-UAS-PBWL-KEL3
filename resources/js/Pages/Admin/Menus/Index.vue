<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import EmptyState from '@/Components/EmptyState.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({
  menus: Object,
})

const showDeleteModal = ref(false)
const targetMenu = ref(null)
const processing = ref(false)

function confirmDelete(menu) {
  targetMenu.value = menu
  showDeleteModal.value = true
}

function destroyMenu() {
  if (!targetMenu.value) return
  processing.value = true
  router.delete(`/admin/menus/${targetMenu.value.id}`, {
    preserveScroll: true,
    onFinish: () => {
      processing.value = false
      showDeleteModal.value = false
      targetMenu.value = null
    },
  })
}

function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value ?? 0)
}
</script>

<template>
  <AppLayout title="Kelola Menu" page-title="Kelola Menu Katering" page-subtitle="Atur daftar menu, harga, stok, dan resep bahan baku">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-slate-800">Kelola Menu</h1>
          <p class="text-sm text-slate-500 mt-1">Kelola menu katering beserta resep bahan bakunya</p>
        </div>
        <Link
          href="/admin/menus/create"
          class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold px-4 py-2 rounded-xl transition"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          Tambah Menu
        </Link>
      </div>

      <!-- Table -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-cream border-b border-slate-100">
              <tr>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">#</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Menu</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Kategori</th>
                <th class="text-right px-6 py-4 font-semibold text-slate-600">Harga</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Stok</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Bahan</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              <EmptyState
                v-if="menus.data.length === 0"
                title="Belum Ada Menu"
                message="Tambahkan menu katering pertama Anda untuk mulai menerima pesanan."
                :colspan="7"
              >
                <template #action>
                  <Link href="/admin/menus/create" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold px-4 py-2 rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Menu
                  </Link>
                </template>
              </EmptyState>
              <tr
                v-for="(menu, idx) in menus.data"
                :key="menu.id"
                class="hover:bg-cream transition"
              >
                <td class="px-6 py-4 text-slate-500">{{ menus.from + idx }}</td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-3">
                    <img
                      v-if="menu.foto_url || menu.foto"
                      :src="menu.foto_url || `/storage/${menu.foto}`"
                      :alt="menu.nama"
                      class="w-10 h-10 rounded-lg object-cover border border-slate-200"
                    />
                    <div v-else class="w-10 h-10 rounded-lg bg-amber-100 text-amber-600 flex items-center justify-center">
                      <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div>
                      <div class="flex items-center gap-2">
                        <p class="font-medium text-slate-800">{{ menu.nama }}</p>
                        <span v-if="!menu.is_active" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-500">Nonaktif</span>
                      </div>
                      <p class="text-xs text-slate-400 line-clamp-1 max-w-xs">{{ menu.deskripsi ?? 'Tanpa deskripsi' }} · Min. {{ menu.min_porsi ?? 1 }} porsi</p>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <span class="bg-orange-50 text-orange-600 text-xs font-semibold px-2.5 py-1 rounded-full">
                    {{ menu.category?.nama ?? '-' }}
                  </span>
                </td>
                <td class="px-6 py-4 text-right font-semibold text-slate-700">{{ formatRupiah(menu.harga) }}</td>
                <td class="px-6 py-4 text-center">
                  <span
                    class="text-xs font-semibold px-2.5 py-1 rounded-full"
                    :class="menu.stok > 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600'"
                  >
                    {{ menu.stok }}
                  </span>
                </td>
                <td class="px-6 py-4 text-center text-xs text-slate-500">{{ menu.ingredients?.length ?? 0 }} bahan</td>
                <td class="px-6 py-4">
                  <div class="flex items-center justify-center gap-2">
                    <Link
                      :href="`/admin/menus/${menu.id}/edit`"
                      class="inline-flex items-center gap-1 text-xs bg-primary-50 text-primary-600 hover:bg-primary-100 px-3 py-1.5 rounded-lg font-medium transition"
                    >
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                      Edit
                    </Link>
                    <button
                      @click="confirmDelete(menu)"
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
        <div v-if="menus.links?.length > 3" class="px-6 py-4 border-t border-slate-100 flex flex-wrap gap-1">
          <template v-for="link in menus.links" :key="link.label">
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
      title="Hapus Menu"
      :message="targetMenu ? `Hapus menu '${targetMenu.nama}'? Menu yang sudah pernah dipesan tidak dapat dihapus.` : ''"
      :processing="processing"
      @confirm="destroyMenu"
      @cancel="showDeleteModal = false"
    />
  </AppLayout>
</template>
