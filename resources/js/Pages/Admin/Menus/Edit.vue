<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
  menu: Object,
  categories: Array,
  ingredients: Array,
})

const form = useForm({
  category_id: props.menu.category_id ?? '',
  nama: props.menu.nama ?? '',
  harga: props.menu.harga ?? '',
  stok: props.menu.stok ?? '',
  min_porsi: props.menu.min_porsi ?? 1,
  is_active: props.menu.is_active ?? true,
  deskripsi: props.menu.deskripsi ?? '',
  foto: null,
  ingredients: (props.menu.ingredients ?? []).map((ing) => ({
    ingredient_id: ing.id,
    takaran: ing.pivot?.takaran ?? '',
  })),
})

function addIngredient() {
  form.ingredients.push({ ingredient_id: '', takaran: '' })
}

function removeIngredient(index) {
  form.ingredients.splice(index, 1)
}

function onFileChange(event) {
  form.foto = event.target.files[0] ?? null
}

function submit() {
  form.transform((data) => ({
    ...data,
    _method: 'put',
  })).post(`/admin/menus/${props.menu.id}`, { forceFormData: true })
}
</script>

<template>
  <AppLayout :title="`Edit Menu: ${menu.nama}`" page-title="Edit Menu" page-subtitle="Perbarui data menu dan resep bahan bakunya">
    <div class="max-w-3xl mx-auto space-y-6">
      <div class="flex items-center gap-4">
        <Link href="/admin/menus" class="p-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 transition">
          <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </Link>
        <div>
          <h1 class="text-2xl font-bold text-slate-800">Edit Menu</h1>
          <p class="text-sm text-slate-500">ID Menu: #{{ menu.id }}</p>
        </div>
      </div>

      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-5">
        <!-- Kategori -->
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori <span class="text-red-500">*</span></label>
          <select
            v-model="form.category_id"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
            :class="form.errors.category_id ? 'border-red-400 bg-red-50' : 'border-slate-200'"
          >
            <option value="" disabled>Pilih kategori</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">{{ cat.nama }}</option>
          </select>
          <p v-if="form.errors.category_id" class="mt-1 text-xs text-red-500">{{ form.errors.category_id }}</p>
        </div>

        <!-- Nama -->
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Menu <span class="text-red-500">*</span></label>
          <input
            v-model="form.nama"
            type="text"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
            :class="form.errors.nama ? 'border-red-400 bg-red-50' : 'border-slate-200'"
          />
          <p v-if="form.errors.nama" class="mt-1 text-xs text-red-500">{{ form.errors.nama }}</p>
        </div>

        <!-- Harga, Stok & Min Porsi -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Harga (Rp) <span class="text-red-500">*</span></label>
            <input
              v-model="form.harga"
              type="number"
              min="0"
              class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
              :class="form.errors.harga ? 'border-red-400 bg-red-50' : 'border-slate-200'"
            />
            <p v-if="form.errors.harga" class="mt-1 text-xs text-red-500">{{ form.errors.harga }}</p>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Stok Porsi <span class="text-red-500">*</span></label>
            <input
              v-model="form.stok"
              type="number"
              min="0"
              class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
              :class="form.errors.stok ? 'border-red-400 bg-red-50' : 'border-slate-200'"
            />
            <p v-if="form.errors.stok" class="mt-1 text-xs text-red-500">{{ form.errors.stok }}</p>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Minimal Porsi <span class="text-red-500">*</span></label>
            <input
              v-model="form.min_porsi"
              type="number"
              min="1"
              class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
              :class="form.errors.min_porsi ? 'border-red-400 bg-red-50' : 'border-slate-200'"
            />
            <p v-if="form.errors.min_porsi" class="mt-1 text-xs text-red-500">{{ form.errors.min_porsi }}</p>
          </div>
        </div>

        <label class="flex items-center gap-2.5 cursor-pointer">
          <input v-model="form.is_active" type="checkbox" class="rounded border-slate-300 text-amber-600 focus:ring-amber-500 h-4 w-4">
          <span class="text-sm font-medium text-slate-700">Menu aktif dan dapat dipesan pelanggan</span>
        </label>

        <!-- Deskripsi -->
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

        <!-- Foto -->
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Foto Menu</label>
          <div v-if="menu.foto_url || menu.foto" class="mb-2 flex items-center gap-3">
            <img :src="menu.foto_url || `/storage/${menu.foto}`" :alt="menu.nama" class="w-16 h-16 rounded-xl object-cover border border-slate-200" />
            <span class="text-xs text-slate-400">Foto saat ini</span>
          </div>
          <input
            type="file"
            accept="image/*"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-amber-700"
            :class="form.errors.foto ? 'border-red-400 bg-red-50' : 'border-slate-200'"
            @change="onFileChange"
          />
          <p v-if="form.errors.foto" class="mt-1 text-xs text-red-500">{{ form.errors.foto }}</p>
          <p class="mt-1 text-xs text-slate-400">Biarkan kosong jika tidak ingin mengganti foto.</p>
        </div>

        <!-- Resep Bahan Baku -->
        <div class="border-t border-slate-100 pt-5">
          <div class="flex items-center justify-between mb-3">
            <div>
              <h3 class="text-sm font-bold text-slate-800">Resep Bahan Baku</h3>
              <p class="text-xs text-slate-500">Takaran bahan yang dibutuhkan untuk 1 porsi menu ini.</p>
            </div>
            <button type="button" @click="addIngredient" class="inline-flex items-center gap-1.5 text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 px-3 py-2 rounded-xl transition">
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
              Tambah Bahan
            </button>
          </div>

          <div v-if="form.ingredients.length === 0" class="text-xs text-slate-400 bg-slate-50 border border-dashed border-slate-200 rounded-xl px-4 py-6 text-center">
            Belum ada bahan baku. Klik "Tambah Bahan" untuk menambahkan resep.
          </div>

          <div class="space-y-3">
            <div v-for="(row, index) in form.ingredients" :key="index" class="flex flex-col sm:flex-row gap-3 items-start sm:items-center bg-slate-50 border border-slate-100 rounded-xl p-3">
              <div class="flex-1 w-full">
                <select
                  v-model="row.ingredient_id"
                  class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
                  :class="form.errors[`ingredients.${index}.ingredient_id`] ? 'border-red-400 bg-red-50' : 'border-slate-200'"
                >
                  <option value="" disabled>Pilih bahan</option>
                  <option v-for="ing in ingredients" :key="ing.id" :value="ing.id">{{ ing.nama }} ({{ ing.satuan }})</option>
                </select>
                <p v-if="form.errors[`ingredients.${index}.ingredient_id`]" class="mt-1 text-xs text-red-500">{{ form.errors[`ingredients.${index}.ingredient_id`] }}</p>
              </div>
              <div class="w-full sm:w-40">
                <input
                  v-model="row.takaran"
                  type="number"
                  step="0.01"
                  min="0.01"
                  placeholder="Takaran"
                  class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
                  :class="form.errors[`ingredients.${index}.takaran`] ? 'border-red-400 bg-red-50' : 'border-slate-200'"
                />
                <p v-if="form.errors[`ingredients.${index}.takaran`]" class="mt-1 text-xs text-red-500">{{ form.errors[`ingredients.${index}.takaran`] }}</p>
              </div>
              <button type="button" @click="removeIngredient(index)" class="p-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 transition shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
              </button>
            </div>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex gap-3 pt-2">
          <button
            @click="submit"
            :disabled="form.processing"
            class="flex-1 bg-amber-500 hover:bg-amber-600 disabled:opacity-60 text-white font-semibold py-2.5 rounded-xl transition"
          >
            {{ form.processing ? 'Menyimpan...' : 'Perbarui Menu' }}
          </button>
          <Link href="/admin/menus" class="flex-1 text-center border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold py-2.5 rounded-xl transition">
            Batal
          </Link>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
