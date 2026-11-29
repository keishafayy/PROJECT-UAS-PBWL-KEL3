<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Link, useForm } from '@inertiajs/vue3'

const props = defineProps({
  quota: Object,
})

function toInputDate(value) {
  if (!value) return ''
  return String(value).slice(0, 10)
}

const form = useForm({
  tanggal: toInputDate(props.quota.tanggal),
  kuota: props.quota.kuota ?? '',
})

function submit() {
  form.put(`/admin/quotas/${props.quota.id}`)
}
</script>

<template>
  <AppLayout title="Edit Kuota" page-title="Edit Kuota Harian" page-subtitle="Perbarui batas maksimal pesanan pada tanggal ini">
    <div class="max-w-lg mx-auto space-y-6">
      <div class="flex items-center gap-4">
        <Link href="/admin/quotas" class="p-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 transition">
          <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        </Link>
        <div>
          <h1 class="text-2xl font-bold text-slate-800">Edit Kuota</h1>
          <p class="text-sm text-slate-500">Terpakai saat ini: {{ quota.terpakai }} pesanan</p>
        </div>
      </div>

      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-6 space-y-5">
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Tanggal <span class="text-red-500">*</span></label>
          <input
            v-model="form.tanggal"
            type="date"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
            :class="form.errors.tanggal ? 'border-red-400 bg-red-50' : 'border-slate-200'"
          />
          <p v-if="form.errors.tanggal" class="mt-1 text-xs text-red-500">{{ form.errors.tanggal }}</p>
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Kuota (jumlah pesanan) <span class="text-red-500">*</span></label>
          <input
            v-model="form.kuota"
            type="number"
            :min="quota.terpakai"
            class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400"
            :class="form.errors.kuota ? 'border-red-400 bg-red-50' : 'border-slate-200'"
          />
          <p v-if="form.errors.kuota" class="mt-1 text-xs text-red-500">{{ form.errors.kuota }}</p>
          <p class="mt-1 text-xs text-slate-400">Kuota minimal {{ quota.terpakai }} (sesuai jumlah yang sudah terpakai).</p>
        </div>

        <div class="flex gap-3 pt-2">
          <button
            @click="submit"
            :disabled="form.processing"
            class="flex-1 bg-amber-500 hover:bg-amber-600 disabled:opacity-60 text-white font-semibold py-2.5 rounded-xl transition"
          >
            {{ form.processing ? 'Menyimpan...' : 'Perbarui Kuota' }}
          </button>
          <Link href="/admin/quotas" class="flex-1 text-center border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold py-2.5 rounded-xl transition">
            Batal
          </Link>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
