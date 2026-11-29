<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import EmptyState from '@/Components/EmptyState.vue'
import { Link, useForm } from '@inertiajs/vue3'
import { ref, computed } from 'vue'

defineProps({
  orders: Object,
})

const selectedOrder = ref(null)
const showModal = ref(false)

const form = useForm({
  is_valid: true,
  catatan_admin: '',
})

function openModal(order) {
  selectedOrder.value = order
  form.reset()
  form.clearErrors()
  form.is_valid = true
  showModal.value = true
}

function closeModal() {
  showModal.value = false
  selectedOrder.value = null
}

function submitVerify(isValid) {
  if (!selectedOrder.value) return
  form.is_valid = isValid
  form.post(`/admin/orders/${selectedOrder.value.id}/verify`, {
    preserveScroll: true,
    onSuccess: () => closeModal(),
  })
}

const orderStatusClass = {
  menunggu_pembayaran: 'bg-amber-100 text-amber-700',
  menunggu_verifikasi: 'bg-blue-100 text-blue-700',
  dikonfirmasi: 'bg-indigo-100 text-indigo-700',
  dimasak: 'bg-purple-100 text-purple-700',
  siap: 'bg-cyan-100 text-cyan-700',
  diantar: 'bg-orange-100 text-orange-700',
  selesai: 'bg-emerald-100 text-emerald-700',
  ditolak: 'bg-red-100 text-red-700',
  dibatalkan: 'bg-slate-200 text-slate-600',
}

const paymentStatusClass = {
  menunggu: 'bg-amber-100 text-amber-700',
  valid: 'bg-emerald-100 text-emerald-700',
  ditolak: 'bg-red-100 text-red-700',
}

function formatRupiah(value) {
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(value ?? 0)
}

function formatTanggal(value) {
  if (!value) return '-'
  return new Date(value).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' })
}

const canVerify = computed(() => selectedOrder.value?.status === 'menunggu_verifikasi')
</script>

<template>
  <AppLayout title="Verifikasi Pesanan" page-title="Verifikasi Pesanan" page-subtitle="Periksa bukti bayar dan konfirmasi pesanan pelanggan">
    <div class="space-y-6">
      <!-- Header -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-slate-800">Verifikasi Pesanan</h1>
          <p class="text-sm text-slate-500 mt-1">Verifikasi bukti pembayaran pelanggan sebelum pesanan diproses</p>
        </div>
      </div>

      <!-- Table -->
      <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="bg-slate-50 border-b border-slate-100">
              <tr>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">#</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Pemesan</th>
                <th class="text-left px-6 py-4 font-semibold text-slate-600">Tgl Kirim</th>
                <th class="text-right px-6 py-4 font-semibold text-slate-600">Total</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Status Pesanan</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Pembayaran</th>
                <th class="text-center px-6 py-4 font-semibold text-slate-600">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
              <EmptyState
                v-if="orders.data.length === 0"
                title="Belum Ada Pesanan"
                message="Belum ada pesanan masuk yang perlu diverifikasi saat ini."
                :colspan="7"
              />
              <tr
                v-for="(order, idx) in orders.data"
                :key="order.id"
                class="hover:bg-slate-50 transition"
              >
                <td class="px-6 py-4 text-slate-500">{{ orders.from + idx }}</td>
                <td class="px-6 py-4">
                  <p class="font-medium text-slate-800">{{ order.user?.nama ?? 'Pelanggan' }}</p>
                  <p class="text-xs text-slate-400 truncate max-w-xs">{{ order.alamat_pengiriman }}</p>
                </td>
                <td class="px-6 py-4 text-slate-600">{{ formatTanggal(order.tanggal_kirim) }}</td>
                <td class="px-6 py-4 text-right font-semibold text-slate-700">{{ formatRupiah(order.total) }}</td>
                <td class="px-6 py-4 text-center">
                  <span class="text-xs font-semibold px-2.5 py-1 rounded-full" :class="orderStatusClass[order.status] ?? 'bg-slate-100 text-slate-600'">
                    {{ order.status.replace('_', ' ') }}
                  </span>
                </td>
                <td class="px-6 py-4 text-center">
                  <span
                    v-if="order.payment"
                    class="text-xs font-semibold px-2.5 py-1 rounded-full"
                    :class="paymentStatusClass[order.payment.status] ?? 'bg-slate-100 text-slate-600'"
                  >
                    {{ order.payment.status }}
                  </span>
                  <span v-else class="text-xs text-slate-400">Belum bayar</span>
                </td>
                <td class="px-6 py-4">
                  <div class="flex items-center justify-center">
                    <button
                      @click="openModal(order)"
                      class="inline-flex items-center gap-1 text-xs bg-slate-700 hover:bg-slate-800 text-white px-3 py-1.5 rounded-lg font-medium transition"
                    >
                      <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                      Detail
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="orders.links?.length > 3" class="px-6 py-4 border-t border-slate-100 flex flex-wrap gap-1">
          <template v-for="link in orders.links" :key="link.label">
            <Link v-if="link.url" :href="link.url" v-html="link.label"
              class="px-3 py-1.5 rounded-lg text-sm transition"
              :class="link.active ? 'bg-amber-500 text-white font-semibold' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
            />
            <span v-else v-html="link.label" class="px-3 py-1.5 rounded-lg text-sm text-slate-300 cursor-default"/>
          </template>
        </div>
      </div>
    </div>

    <!-- Modal Detail & Verifikasi -->
    <Teleport to="body">
      <div v-if="showModal && selectedOrder" class="fixed inset-0 z-[60] overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex min-h-screen items-center justify-center p-4 text-center">
          <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm" @click="closeModal"></div>

          <div class="relative w-full max-w-2xl transform overflow-hidden rounded-2xl bg-white p-6 text-left shadow-xl border border-slate-200 my-8">
            <div class="flex items-start justify-between border-b border-slate-100 pb-4">
              <div>
                <h3 class="text-base font-bold text-slate-900">Pesanan #{{ selectedOrder.id }}</h3>
                <p class="text-xs text-slate-500 mt-0.5">{{ selectedOrder.user?.nama }} &middot; {{ formatTanggal(selectedOrder.tanggal_kirim) }}</p>
              </div>
              <button type="button" @click="closeModal" class="p-1.5 rounded-lg text-slate-400 hover:bg-slate-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
              </button>
            </div>

            <div class="py-4 space-y-4 max-h-[60vh] overflow-y-auto">
              <!-- Alamat -->
              <div class="bg-slate-50 border border-slate-100 rounded-xl p-3">
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Alamat Pengiriman</p>
                <p class="text-sm text-slate-700">{{ selectedOrder.alamat_pengiriman }}</p>
              </div>

              <!-- Items -->
              <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Rincian Menu</p>
                <div class="border border-slate-100 rounded-xl overflow-hidden">
                  <table class="w-full text-sm">
                    <tbody class="divide-y divide-slate-50">
                      <tr v-for="item in selectedOrder.items" :key="item.id">
                        <td class="px-3 py-2 text-slate-700">{{ item.menu?.nama ?? 'Menu' }}</td>
                        <td class="px-3 py-2 text-center text-slate-500">&times; {{ item.jumlah }}</td>
                        <td class="px-3 py-2 text-right font-medium text-slate-700">{{ formatRupiah(item.jumlah * item.harga_satuan) }}</td>
                      </tr>
                    </tbody>
                    <tfoot>
                      <tr class="bg-slate-50 border-t border-slate-100">
                        <td colspan="2" class="px-3 py-2.5 text-sm font-bold text-slate-700 text-right">Total</td>
                        <td class="px-3 py-2.5 text-right font-bold text-amber-600">{{ formatRupiah(selectedOrder.total) }}</td>
                      </tr>
                    </tfoot>
                  </table>
                </div>
              </div>

              <!-- Bukti Bayar -->
              <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Bukti Pembayaran</p>
                <div v-if="selectedOrder.payment?.bukti_bayar" class="border border-slate-100 rounded-xl p-2 bg-slate-50">
                  <img :src="`/storage/${selectedOrder.payment.bukti_bayar}`" alt="Bukti Bayar" class="w-full max-h-72 object-contain rounded-lg" />
                </div>
                <p v-else class="text-sm text-slate-400 bg-slate-50 border border-dashed border-slate-200 rounded-xl px-3 py-6 text-center">
                  Pelanggan belum mengunggah bukti pembayaran.
                </p>
              </div>

              <!-- Catatan -->
              <div v-if="canVerify">
                <label class="block text-sm font-semibold text-slate-700 mb-1">Catatan Admin (opsional)</label>
                <textarea
                  v-model="form.catatan_admin"
                  rows="2"
                  placeholder="Catatan untuk pelanggan, mis. alasan penolakan..."
                  class="w-full border rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-amber-400 resize-none"
                  :class="form.errors.catatan_admin ? 'border-red-400 bg-red-50' : 'border-slate-200'"
                ></textarea>
                <p v-if="form.errors.catatan_admin" class="mt-1 text-xs text-red-500">{{ form.errors.catatan_admin }}</p>
              </div>
            </div>

            <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
              <template v-if="canVerify">
                <button
                  type="button"
                  @click="submitVerify(false)"
                  :disabled="form.processing"
                  class="px-4 py-2 rounded-xl border border-red-200 text-xs font-semibold text-red-600 hover:bg-red-50 transition disabled:opacity-50"
                >
                  Tolak Pembayaran
                </button>
                <button
                  type="button"
                  @click="submitVerify(true)"
                  :disabled="form.processing"
                  class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition disabled:opacity-50"
                >
                  {{ form.processing ? 'Memproses...' : 'Verifikasi & Konfirmasi' }}
                </button>
              </template>
              <button
                v-else
                type="button"
                @click="closeModal"
                class="px-4 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition"
              >
                Tutup
              </button>
            </div>
          </div>
        </div>
      </div>
    </Teleport>
  </AppLayout>
</template>
