<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
  category: Object,
})

const form = useForm({
  nama: props.category.nama ?? '',
  slug: props.category.slug ?? '',
  deskripsi: props.category.deskripsi ?? '',
  foto: null,
  is_active: props.category.is_active ?? true,
})

function onFileChange(event) {
  form.foto = event.target.files[0] ?? null
}

function submit() {
  form.transform((data) => ({
    ...data,
    _method: 'put',
  })).post(`/admin/categories/${props.category.id}`, {
    forceFormData: true,
  })
}
</script>

<template>
  <AppLayout :title="`Edit Kategori: ${category.nama}`" page-title="Edit Kategori" page-subtitle="Perbarui informasi kategori menu">
    <div class="max-w-lg mx-auto space-y-6">
      <div class="flex items-center gap-4">
        <Link href="/admin/categories" class="p-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 transition">
          <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </Link>
        <div>
          <h1 class="text-2xl font-bold text-slate-800">Edit Kategori</h1>
          <p class="text-sm text-slate-500">ID: #{{ category.id }}</p>
        </div>
      </div>

      <form @submit.prevent="submit" class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-5">
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Kategori <span class="text-red-500">*</span></label>
          <input
            v-model="form.nama"
            type="text"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
            :class="form.errors.nama ? 'border-red-400 bg-red-50' : 'border-slate-200'"
          />
          <p v-if="form.errors.nama" class="mt-1 text-xs text-red-500">{{ form.errors.nama }}</p>
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Slug</label>
          <input
            v-model="form.slug"
            type="text"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
            :class="form.errors.slug ? 'border-red-400 bg-red-50' : 'border-slate-200'"
          />
          <p v-if="form.errors.slug" class="mt-1 text-xs text-red-500">{{ form.errors.slug }}</p>
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi</label>
          <textarea
            v-model="form.deskripsi"
            rows="3"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 resize-none"
            :class="form.errors.deskripsi ? 'border-red-400 bg-red-50' : 'border-slate-200'"
          ></textarea>
          <p v-if="form.errors.deskripsi" class="mt-1 text-xs text-red-500">{{ form.errors.deskripsi }}</p>
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Foto Kategori</label>
          <div v-if="category.foto_url || category.foto" class="mb-2 flex items-center gap-3">
            <img :src="category.foto_url || `/storage/${category.foto}`" :alt="category.nama" class="w-16 h-16 rounded-xl object-cover border border-slate-200" />
            <span class="text-xs text-slate-400">Foto saat ini</span>
          </div>
          <input
            type="file"
            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-amber-700"
            :class="form.errors.foto ? 'border-red-400 bg-red-50' : 'border-slate-200'"
            @change="onFileChange"
          />
          <p v-if="form.errors.foto" class="mt-1 text-xs text-red-500">{{ form.errors.foto }}</p>
          <p class="mt-1 text-xs text-slate-400">Format JPG/PNG, maksimal 2 MB. Kosongkan jika tidak ingin mengganti.</p>
        </div>

        <label class="flex items-center gap-2.5 cursor-pointer">
          <input v-model="form.is_active" type="checkbox" class="rounded border-slate-300 text-amber-600 focus:ring-amber-500 h-4 w-4">
          <span class="text-sm font-medium text-slate-700">Kategori aktif ditampilkan di katalog</span>
        </label>

        <div class="flex gap-3 pt-2">
          <button
            type="submit"
            :disabled="form.processing"
            class="flex-1 bg-amber-500 hover:bg-amber-600 disabled:opacity-60 text-white font-semibold py-2.5 rounded-xl transition"
          >
            {{ form.processing ? 'Menyimpan...' : 'Perbarui Kategori' }}
          </button>
          <Link href="/admin/categories" class="flex-1 text-center border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold py-2.5 rounded-xl transition">
            Batal
          </Link>
        </div>
      </form>
    </div>
  </AppLayout>
</template>
