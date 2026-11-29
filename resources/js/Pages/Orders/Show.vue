<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    order: Object,
});

const currentStatus = ref(props.order.status);
let pollInterval = null;

const checkStatus = async () => {
    try {
        const res = await fetch(`/api/orders/${props.order.id}/status`);
        const data = await res.json();
        if (data.status && data.status !== currentStatus.value) {
            currentStatus.value = data.status;
        }
    } catch (e) {}
};

onMounted(() => {
    pollInterval = setInterval(checkStatus, 10000);
});

onUnmounted(() => {
    if (pollInterval) clearInterval(pollInterval);
});

const formPayment = useForm({
    bukti_bayar: null,
});

const uploadBukti = () => {
    formPayment.post(`/orders/${props.order.id}/payment`, {
        preserveScroll: true,
        onSuccess: () => formPayment.reset(),
    });
};

const cancelOrder = () => {
    if (confirm(`Apakah Anda yakin ingin membatalkan pesanan #${props.order.id}?`)) {
        router.post(`/orders/${props.order.id}/cancel`);
    }
};

const formatRupiah = (num) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num);
};

const getStepNumber = (st) => {
    switch (st) {
        case 'menunggu_pembayaran': return 1;
        case 'menunggu_verifikasi': return 2;
        case 'dikonfirmasi': return 3;
        case 'dimasak': return 4;
        case 'siap':
        case 'diantar': return 5;
        case 'selesai': return 6;
        default: return 1;
    }
};
</script>

<template>
    <AppLayout :title="`Detail Pesanan #${order.id}`" :page-title="`Detail Pesanan #${order.id}`" page-subtitle="Informasi lengkap rincian pesanan, pembayaran, dan pelacakan pengiriman">
        <div class="max-w-4xl mx-auto space-y-6">
            <!-- Status Card -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Status Saat Ini</span>
                        <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">Pesanan #{{ order.id }}</h2>
                    </div>
                    <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border uppercase"
                          :class="['ditolak', 'dibatalkan'].includes(currentStatus) ? 'bg-rose-100 text-rose-800 border-rose-300' : 'bg-amber-100 text-amber-800 border-amber-300'">
                        {{ currentStatus.replace('_', ' ') }}
                    </span>
                </div>

                <!-- Step progress -->
                <div v-if="!['ditolak', 'dibatalkan'].includes(currentStatus)" class="pt-2">
                    <div class="grid grid-cols-2 sm:grid-cols-6 gap-2 text-center text-[11px] font-medium">
                        <div class="p-2 rounded-xl" :class="getStepNumber(currentStatus) >= 1 ? 'bg-amber-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400'">
                            1. Pesan
                        </div>
                        <div class="p-2 rounded-xl" :class="getStepNumber(currentStatus) >= 2 ? 'bg-amber-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400'">
                            2. Verifikasi
                        </div>
                        <div class="p-2 rounded-xl" :class="getStepNumber(currentStatus) >= 3 ? 'bg-amber-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400'">
                            3. Dikonfirmasi
                        </div>
                        <div class="p-2 rounded-xl" :class="getStepNumber(currentStatus) >= 4 ? 'bg-amber-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400'">
                            4. Dimasak
                        </div>
                        <div class="p-2 rounded-xl" :class="getStepNumber(currentStatus) >= 5 ? 'bg-amber-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400'">
                            5. Diantar
                        </div>
                        <div class="p-2 rounded-xl" :class="getStepNumber(currentStatus) >= 6 ? 'bg-emerald-600 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400'">
                            6. Selesai
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Details & Upload -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                    Informasi Pembayaran
                </h3>

                <!-- Instructions -->
                <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 text-xs text-amber-900 space-y-2">
                    <p class="font-bold">Silakan transfer sejumlah <strong>{{ formatRupiah(order.total) }}</strong> ke rekening resmi berikut:</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <div class="bg-white p-2.5 rounded-lg border border-amber-200">
                            <span class="text-[10px] text-slate-400 block font-bold">BANK BCA</span>
                            <span class="font-extrabold text-slate-900 text-sm">8830-1928-3011</span>
                            <span class="text-[10px] text-slate-500 block">a.n. Katering Rasa Nusantara</span>
                        </div>
                        <div class="bg-white p-2.5 rounded-lg border border-amber-200">
                            <span class="text-[10px] text-slate-400 block font-bold">BANK MANDIRI</span>
                            <span class="font-extrabold text-slate-900 text-sm">1370-0019-8273</span>
                            <span class="text-[10px] text-slate-500 block">a.n. Katering Rasa Nusantara</span>
                        </div>
                    </div>
                </div>

                <!-- Existing payment info -->
                <div v-if="order.payment" class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-semibold text-slate-700">Status Pembayaran:</span>
                        <span class="font-bold uppercase px-2.5 py-0.5 rounded-full"
                              :class="order.payment.status === 'valid' ? 'bg-emerald-100 text-emerald-800' : (order.payment.status === 'ditolak' ? 'bg-rose-100 text-rose-800' : 'bg-blue-100 text-blue-800')">
                            {{ order.payment.status }}
                        </span>
                    </div>

                    <div v-if="order.payment.catatan_admin" class="p-2.5 rounded-lg bg-rose-50 border border-rose-200 text-xs text-rose-800">
                        <strong>Catatan Admin:</strong> {{ order.payment.catatan_admin }}
                    </div>

                    <div>
                        <span class="text-[11px] text-slate-500 block mb-1">Bukti Transfer:</span>
                        <a :href="`/storage/${order.payment.bukti_bayar}`" target="_blank" class="inline-block group relative rounded-lg overflow-hidden border border-slate-300">
                            <img :src="`/storage/${order.payment.bukti_bayar}`" alt="Bukti Transfer" class="h-32 w-auto object-cover group-hover:opacity-90 transition">
                            <span class="absolute inset-0 flex items-center justify-center bg-black/40 text-white text-[11px] opacity-0 group-hover:opacity-100 transition font-semibold">
                                Klik untuk memperbesar
                            </span>
                        </a>
                    </div>
                </div>

                <!-- Upload Form -->
                <form v-if="!order.payment || order.payment.status === 'ditolak' || order.status === 'menunggu_pembayaran'" 
                      @submit.prevent="uploadBukti" 
                      class="space-y-3 pt-2">
                    <div>
                        <label for="bukti_bayar" class="block text-xs font-semibold text-slate-700 mb-1">
                            {{ order.payment ? 'Unggah Ulang Bukti Pembayaran' : 'Unggah Bukti Pembayaran (Foto/Struk Transfer)' }}
                        </label>
                        <input id="bukti_bayar" 
                               type="file" 
                               accept="image/*" 
                               required 
                               @input="formPayment.bukti_bayar = $event.target.files[0]"
                               class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-500 file:text-white hover:file:bg-amber-600 cursor-pointer">
                        <p v-if="formPayment.errors.bukti_bayar" class="text-xs text-rose-600 mt-1">{{ formPayment.errors.bukti_bayar }}</p>
                    </div>

                    <button type="submit" 
                            :disabled="formPayment.processing"
                            class="px-4 py-2 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white text-xs font-semibold rounded-xl shadow-sm transition disabled:opacity-50">
                        {{ formPayment.processing ? 'Mengunggah...' : 'Unggah Bukti Transfer' }}
                    </button>
                </form>
            </div>

            <!-- Items list -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-slate-900">Rincian Menu yang Dipesan</h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500 font-semibold uppercase text-[10px]">
                                <th class="py-2.5">Menu</th>
                                <th class="py-2.5 text-center">Jumlah</th>
                                <th class="py-2.5 text-right">Harga Satuan</th>
                                <th class="py-2.5 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="item in order.items" :key="item.id">
                                <td class="py-3 font-semibold text-slate-800">{{ item.menu?.nama || 'Menu Terhapus' }}</td>
                                <td class="py-3 text-center text-slate-600">{{ item.jumlah }} porsi</td>
                                <td class="py-3 text-right text-slate-600">{{ formatRupiah(item.harga_satuan) }}</td>
                                <td class="py-3 text-right font-bold text-slate-900">{{ formatRupiah(item.harga_satuan * item.jumlah) }}</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr class="border-t-2 border-slate-200 text-sm font-extrabold">
                                <td colspan="3" class="pt-4 text-right text-slate-900">Total Keseluruhan:</td>
                                <td class="pt-4 text-right text-amber-600">{{ formatRupiah(order.total) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Tanggal Pengantaran:</span>
                        <span class="font-bold text-slate-900 mt-0.5 block">
                            {{ new Date(order.tanggal_kirim).toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) }}
                        </span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Alamat Tujuan:</span>
                        <span class="text-slate-700 mt-0.5 block">{{ order.alamat_pengiriman }}</span>
                    </div>
                    <div v-if="order.delivery?.staff" class="sm:col-span-2 p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Kurir / Petugas Pengantar:</span>
                        <span class="font-bold text-slate-900">{{ order.delivery.staff.nama }}</span>
                        <span class="text-slate-500"> ({{ order.delivery.staff.email }})</span>
                    </div>
                </div>
            </div>

            <!-- Back / Cancel -->
            <div class="flex items-center justify-between">
                <Link href="/orders" class="px-4 py-2 border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl transition">
                    &larr; Kembali ke Daftar Pesanan
                </Link>
                <button v-if="['menunggu_pembayaran', 'menunggu_verifikasi'].includes(currentStatus)" 
                        @click="cancelOrder" 
                        type="button" 
                        class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                    Batalkan Pesanan
                </button>
            </div>
        </div>
    </AppLayout>
</template>
