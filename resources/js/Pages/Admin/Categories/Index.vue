<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import EmptyState from '@/Components/EmptyState.vue'
import ConfirmModal from '@/Components/ConfirmModal.vue'
import { Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'

defineProps({
  categories: Object,
})

const showDeleteModal = ref(false)
const targetCat = ref(null)
const processing = ref(false)

function confirmDelete(cat) {
  targetCat.value = cat
  showDeleteModal.value = true
}

function destroyCat() {
  if (!targetCat.value) return
  processing.value = true
  router.delete(`/admin/categories/${targetCat.value.id}`, {
    preserveScroll: true,
    onFinish: () => {
      processing.value = false
      showDeleteModal.value = false
      targetCat.value = null
    },
  })
}
</script>

<template>
  <AppLayout title="Kategori Menu" page-title="Kategori Menu" page-subtitle="Kelola kategori untuk pengelompokan menu katering">
    <div class="space-y-6">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-slate-800">Kategori Menu</h1>
          <p class="text-sm text-slate-500 mt-1">Kelola foto, deskripsi, dan status kategori menu katering</p>
        </div>
        <Link
          href="/admin/categories/create"
          class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-semibold px-4 py-2 rounded-xl transition"
        >
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
          Tambah Kategori
        </Link>
      </div>

      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-cream border-b border-slate-100">
              <tr>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">#</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Kategori</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Slug</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Status</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Jumlah Menu</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              <EmptyState
                v-if="categories.data.length === 0"
                title="Belum Ada Kategori"
                message="Tambahkan kategori untuk mengelompokkan menu katering Anda."
                :colspan="6"
              >
                <template #action>
                  <Link href="/admin/categories/create" class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold px-4 py-2 rounded-xl transition">
                    Tambah Kategori
                  </Link>
                </template>
              </EmptyState>
              <tr v-for="(cat, idx) in categories.data" :key="cat.id" class="hover:bg-cream transition">
                <td class="px-6 py-4 text-slate-500">{{ categories.from + idx }}</td>
                <td class="px-6 py-4">
                  <div class="flex items-center gap-3">
                    <img
                      v-if="cat.foto_url || cat.foto"
                      :src="cat.foto_url || `/storage/${cat.foto}`"
                      :alt="cat.nama"
                      class="w-10 h-10 rounded-lg object-cover border border-slate-200 shrink-0"
                    />
                    <div v-else class="w-10 h-10 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center shrink-0">
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                    </div>
                    <div>
                      <p class="font-medium text-slate-800">{{ cat.nama }}</p>
                      <p class="text-xs text-slate-400 line-clamp-1 max-w-xs">{{ cat.deskripsi || 'Tanpa deskripsi' }}</p>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 text-xs text-slate-500 font-mono">{{ cat.slug || '-' }}</td>
                <td class="px-6 py-4 text-center">
                  <span
                    class="text-xs font-semibold px-2.5 py-1 rounded-full"
                    :class="cat.is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500'"
                  >
                    {{ cat.is_active ? 'Aktif' : 'Nonaktif' }}
                  </span>
                </td>
                <td class="px-6 py-4 text-center">
                  <span class="bg-slate-100 text-slate-700 text-xs font-semibold px-2.5 py-1 rounded-full">
                    {{ cat.menus_count ?? 0 }} menu
                  </span>
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center justify-center gap-2">
                    <Link
                      :href="`/admin/categories/${cat.id}/edit`"
                      class="inline-flex items-center gap-1 text-xs bg-primary-50 text-primary-600 hover:bg-primary-100 px-3 py-1.5 rounded-lg font-medium transition"
                    >
                      Edit
                    </Link>
                    <button
                      @click="confirmDelete(cat)"
                      class="inline-flex items-center gap-1 text-xs bg-red-50 text-red-600 hover:bg-red-100 px-3 py-1.5 rounded-lg font-medium transition"
                    >
                      Hapus
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div v-if="categories.links?.length > 3" class="px-6 py-4 border-t border-slate-100 flex flex-wrap gap-1">
          <template v-for="link in categories.links" :key="link.label">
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
      title="Hapus Kategori"
      :message="targetCat ? `Hapus kategori '${targetCat.nama}'? Kategori yang masih memiliki menu tidak dapat dihapus.` : ''"
      :processing="processing"
      @confirm="destroyCat"
      @cancel="showDeleteModal = false"
    />
  </AppLayout>
</template>
