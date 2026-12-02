<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
  setting: Object,
})

const form = useForm({
  nama_usaha: props.setting?.nama_usaha ?? '',
  tagline: props.setting?.tagline ?? '',
  alamat: props.setting?.alamat ?? '',
  no_hp: props.setting?.no_hp ?? '',
  email: props.setting?.email ?? '',
  rekening_bank_1: props.setting?.rekening_bank_1 ?? '',
  rekening_bank_2: props.setting?.rekening_bank_2 ?? '',
})

function submit() {
  form.put('/superadmin/settings', { preserveScroll: true })
}
</script>

<template>
  <AppLayout title="Pengaturan Usaha" page-title="Pengaturan Usaha" page-subtitle="Kelola identitas usaha, kontak, dan rekening simulasi yang tampil pada struk">
    <div class="max-w-2xl mx-auto">
      <form @submit.prevent="submit" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Usaha <span class="text-rose-500">*</span></label>
          <input v-model="form.nama_usaha" type="text" class="w-full rounded-xl border-slate-200 text-sm py-2.5 px-4" />
          <p v-if="form.errors.nama_usaha" class="mt-1 text-xs text-rose-600">{{ form.errors.nama_usaha }}</p>
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Tagline</label>
          <input v-model="form.tagline" type="text" class="w-full rounded-xl border-slate-200 text-sm py-2.5 px-4" />
          <p v-if="form.errors.tagline" class="mt-1 text-xs text-rose-600">{{ form.errors.tagline }}</p>
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Alamat Usaha</label>
          <textarea v-model="form.alamat" rows="2" class="w-full rounded-xl border-slate-200 text-sm py-2.5 px-4"></textarea>
          <p v-if="form.errors.alamat" class="mt-1 text-xs text-rose-600">{{ form.errors.alamat }}</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">No. HP / WhatsApp</label>
            <input v-model="form.no_hp" type="text" class="w-full rounded-xl border-slate-200 text-sm py-2.5 px-4" />
            <p v-if="form.errors.no_hp" class="mt-1 text-xs text-rose-600">{{ form.errors.no_hp }}</p>
          </div>
          <div>
            <label class="block text-sm font-semibold text-slate-700 mb-1">Email Usaha</label>
            <input v-model="form.email" type="email" class="w-full rounded-xl border-slate-200 text-sm py-2.5 px-4" />
            <p v-if="form.errors.email" class="mt-1 text-xs text-rose-600">{{ form.errors.email }}</p>
          </div>
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Rekening Bank Simulasi 1</label>
          <input v-model="form.rekening_bank_1" type="text" class="w-full rounded-xl border-slate-200 text-sm py-2.5 px-4" />
        </div>

        <div>
          <label class="block text-sm font-semibold text-slate-700 mb-1">Rekening Bank Simulasi 2</label>
          <input v-model="form.rekening_bank_2" type="text" class="w-full rounded-xl border-slate-200 text-sm py-2.5 px-4" />
        </div>

        <button type="submit" :disabled="form.processing" class="w-full py-2.5 px-4 bg-amber-500 hover:bg-amber-600 text-white text-sm font-bold rounded-xl transition disabled:opacity-50">
          {{ form.processing ? 'Menyimpan...' : 'Simpan Pengaturan Usaha' }}
        </button>
      </form>
    </div>
  </AppLayout>
</template>
