<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
  ingredient: Object,
})

const form = useForm({
  nama: props.ingredient.nama ?? '',
  satuan: props.ingredient.satuan ?? '',
})

function submit() {
  form.put(`/admin/ingredients/${props.ingredient.id}`)
}
</script>

<template>
  <AppLayout :title="`Edit Bahan: ${ingredient.nama}`">
    <div class="max-w-lg mx-auto space-y-6">
      <div class="flex items-center gap-4">
        <Link href="/admin/ingredients" class="p-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 transition">
          <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </Link>
        <div>
          <h1 class="text-2xl font-bold text-slate-800">Edit Bahan Baku</h1>
          <p class="text-sm text-slate-500">ID: #{{ ingredient.id }}</p>
        </div>
      </div>

      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-5">
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Bahan <span class="text-red-500">*</span></label>
          <input v-model="form.nama" type="text"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
            :class="form.errors.nama ? 'border-red-400 bg-red-50' : 'border-slate-200'"
          />
          <p v-if="form.errors.nama" class="mt-1 text-xs text-red-500">{{ form.errors.nama }}</p>
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Satuan <span class="text-red-500">*</span></label>
          <input v-model="form.satuan" type="text"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
            :class="form.errors.satuan ? 'border-red-400 bg-red-50' : 'border-slate-200'"
          />
          <p v-if="form.errors.satuan" class="mt-1 text-xs text-red-500">{{ form.errors.satuan }}</p>
        </div>

        <div class="flex gap-3 pt-2">
          <button @click="submit" :disabled="form.processing"
            class="flex-1 bg-amber-500 hover:bg-amber-600 disabled:opacity-60 text-white font-semibold py-2.5 rounded-xl transition">
            {{ form.processing ? 'Menyimpan...' : 'Perbarui Bahan' }}
          </button>
          <Link href="/admin/ingredients" class="flex-1 text-center border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold py-2.5 rounded-xl transition">
            Batal
          </Link>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
