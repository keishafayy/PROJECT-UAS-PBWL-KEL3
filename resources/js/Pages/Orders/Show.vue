<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    order: Object,
    businessSetting: Object,
});

const currentStatus = ref(props.order.status);
let pollInterval = null;

const checkStatus = async () => {
    try {
        const res = await fetch(`/data/pesanan/${props.order.id}/status`);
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
    if (previewUrl.value) URL.revokeObjectURL(previewUrl.value);
});

const formPayment = useForm({
    bukti_bayar: null,
});

// --- Fitur ganti bukti transfer ---
const showReupload = ref(false);
const previewUrl = ref(null);
const fileInput = ref(null);
const fileError = ref('');
const showPreview = ref(false);

const MAX_SIZE = 2 * 1024 * 1024; // 2 MB
const ALLOWED_TYPES = ['image/jpeg', 'image/png'];

const hasProof = computed(() => !!props.order.payment?.bukti_bayar);

// Boleh upload / ganti selama pembayaran belum lunas dan pesanan belum diproses
const canUpload = computed(() =>
    ['menunggu_pembayaran', 'menunggu_verifikasi', 'ditolak'].includes(currentStatus.value)
    && props.order.payment?.status !== 'lunas'
);

// Form tampil: belum ada bukti, atau ditolak, atau pelanggan klik tombol (x)
const showForm = computed(() =>
    canUpload.value && (!hasProof.value || currentStatus.value === 'ditolak' || showReupload.value)
);

const fileSizeLabel = computed(() => {
    const size = formPayment.bukti_bayar?.size;
    if (!size) return '';
    return size < 1024 * 1024
        ? `${(size / 1024).toFixed(0)} KB`
        : `${(size / 1024 / 1024).toFixed(2)} MB`;
});

const openPicker = () => {
    fileInput.value?.click();
};

const clearPreview = () => {
    if (previewUrl.value) URL.revokeObjectURL(previewUrl.value);
    previewUrl.value = null;
};

const onFileChange = (e) => {
    const file = e.target.files[0] || null;
    // Kosongkan input supaya file yang sama bisa dipilih ulang setelah dihapus
    e.target.value = '';
    if (!file) return;

    fileError.value = '';
    formPayment.clearErrors();

    if (!ALLOWED_TYPES.includes(file.type)) {
        fileError.value = 'File harus berformat JPG atau PNG.';
        return;
    }
    if (file.size > MAX_SIZE) {
        fileError.value = 'Ukuran file maksimal 2 MB.';
        return;
    }

    clearPreview();
    formPayment.bukti_bayar = file;
    previewUrl.value = URL.createObjectURL(file);
};

// Hapus file yang sudah dipilih (tombol x pada kartu preview)
const removeFile = () => {
    showPreview.value = false;
    clearPreview();
    formPayment.reset();
    formPayment.clearErrors();
    fileError.value = '';
};

const cancelReupload = () => {
    showReupload.value = false;
    removeFile();
};

const uploadBukti = () => {
    if (!formPayment.bukti_bayar) return;
    formPayment.post(`/orders/${props.order.id}/payment`, {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            showReupload.value = false;
            removeFile();
        },
    });
};
// --- akhir fitur ganti bukti transfer ---

const cancelOrder = () => {
    if (confirm(`Apakah Anda yakin ingin membatalkan pesanan ${props.order.kode_invoice || '#' + props.order.id}?`)) {
        router.post(`/orders/${props.order.id}/cancel`);
    }
};

const formatRupiah = (num) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num ?? 0);
};

const paymentBadgeClass = (status) => {
    switch (status) {
        case 'lunas': return 'bg-emerald-100 text-emerald-800';
        case 'ditolak': return 'bg-rose-100 text-rose-800';
        case 'menunggu_verifikasi':
        case 'belum_bayar':
        default: return 'bg-amber-100 text-amber-800';
    }
};

const orderBadgeClass = (status) => {
    if (['ditolak', 'dibatalkan'].includes(status)) return 'bg-rose-100 text-rose-800 border-rose-300';
    if (['selesai', 'dikonfirmasi'].includes(status)) return 'bg-emerald-100 text-emerald-800 border-emerald-300';
    return 'bg-amber-100 text-amber-800 border-amber-300';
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
    <AppLayout :title="`Detail Pesanan ${order.kode_invoice || '#' + order.id}`" :page-title="`Detail Pesanan ${order.kode_invoice || '#' + order.id}`" page-subtitle="Informasi pembayaran simulasi, status verifikasi, dan pelacakan pengiriman">
        <div class="max-w-4xl mx-auto space-y-6">
            <!-- Status Card -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kode Invoice</span>
                        <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">{{ order.kode_invoice || `#${order.id}` }}</h2>
                    </div>
                    <div class="flex items-center gap-2">
                        <a
                            v-if="order.payment?.status === 'lunas'"
                            :href="`/struk/${order.id}`"
                            target="_blank"
                            class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition"
                        >
                            Cetak Struk
                        </a>
                        <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border uppercase" :class="orderBadgeClass(currentStatus)">
                            {{ currentStatus.replace('_', ' ') }}
                        </span>
                    </div>
                </div>

                <!-- Step progress -->
                <div v-if="!['ditolak', 'dibatalkan'].includes(currentStatus)" class="pt-2">
                    <div class="grid grid-cols-2 sm:grid-cols-6 gap-2 text-center text-[11px] font-medium">
                        <div class="p-2 rounded-xl" :class="getStepNumber(currentStatus) >= 1 ? 'bg-amber-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400'">1. Pesan</div>
                        <div class="p-2 rounded-xl" :class="getStepNumber(currentStatus) >= 2 ? 'bg-amber-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400'">2. Verifikasi</div>
                        <div class="p-2 rounded-xl" :class="getStepNumber(currentStatus) >= 3 ? 'bg-amber-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400'">3. Dikonfirmasi</div>
                        <div class="p-2 rounded-xl" :class="getStepNumber(currentStatus) >= 4 ? 'bg-amber-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400'">4. Dimasak</div>
                        <div class="p-2 rounded-xl" :class="getStepNumber(currentStatus) >= 5 ? 'bg-amber-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400'">5. Diantar</div>
                        <div class="p-2 rounded-xl" :class="getStepNumber(currentStatus) >= 6 ? 'bg-emerald-600 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400'">6. Selesai</div>
                    </div>
                </div>
            </div>

            <!-- Payment Details & Upload -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h3 class="text-sm font-bold text-slate-900">Informasi Pembayaran</h3>
                    <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">
                        Mode simulasi, tidak ada transaksi nyata
                    </span>
                </div>

                <!-- Rekening Fiktif -->
                <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 text-xs text-amber-900 space-y-2">
                    <p class="font-bold">Total Tagihan: <strong>{{ formatRupiah(order.total) }}</strong> · Kode Pesanan: <strong>{{ order.kode_invoice || `#${order.id}` }}</strong></p>
                    <p>Silakan unggah bukti transfer fiktif ke salah satu rekening simulasi berikut:</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                        <div class="bg-white p-2.5 rounded-lg border border-amber-200">
                            <span class="text-[10px] text-slate-400 block font-bold">REKENING SIMULASI 1</span>
                            <span class="font-bold text-slate-900 text-xs">{{ businessSetting?.rekening_bank_1 || 'Bank BCA 8830-1928-3011 a.n. Katering Rasa Nusantara' }}</span>
                        </div>
                        <div class="bg-white p-2.5 rounded-lg border border-amber-200">
                            <span class="text-[10px] text-slate-400 block font-bold">REKENING SIMULASI 2</span>
                            <span class="font-bold text-slate-900 text-xs">{{ businessSetting?.rekening_bank_2 || 'Bank Mandiri 1370-0019-8273 a.n. Katering Rasa Nusantara' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Existing payment info -->
                <div v-if="order.payment" class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-semibold text-slate-700">Status Pembayaran:</span>
                        <span class="font-bold uppercase px-2.5 py-0.5 rounded-full" :class="paymentBadgeClass(order.payment.status)">
                            {{ order.payment.status.replace('_', ' ') }}
                        </span>
                    </div>

                    <div v-if="order.payment.catatan_penolakan || order.payment.catatan_admin" class="p-2.5 rounded-lg bg-rose-50 border border-rose-200 text-xs text-rose-800">
                        <strong>Catatan Admin:</strong> {{ order.payment.catatan_penolakan || order.payment.catatan_admin }}
                    </div>

                    <div v-if="order.payment.bukti_bayar_url || order.payment.bukti_bayar">
                        <span class="text-[11px] text-slate-500 block mb-1">Bukti Transfer:</span>

                        <div class="relative inline-block">
                            <a :href="order.payment.bukti_bayar_url || `/storage/${order.payment.bukti_bayar}`" target="_blank" class="inline-block rounded-lg overflow-hidden border border-slate-300">
                                <img :src="order.payment.bukti_bayar_url || `/storage/${order.payment.bukti_bayar}`" alt="Bukti Transfer" class="h-32 w-auto object-cover">
                            </a>

                            <!-- Tombol (x) untuk ganti bukti -->
                            <button
                                v-if="canUpload && hasProof && !showForm"
                                type="button"
                                title="Ganti bukti transfer"
                                @click="showReupload = true"
                                class="absolute -top-2 -right-2 w-6 h-6 flex items-center justify-center rounded-full bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold shadow"
                            >
                                &times;
                            </button>
                        </div>

                        <p v-if="canUpload && hasProof && !showForm" class="text-[11px] text-slate-400 mt-1">
                            Salah upload? Klik tanda <strong>&times;</strong> untuk mengganti bukti.
                        </p>
                    </div>
                </div>

                <!-- Upload Form -->
                <form
                    v-if="showForm"
                    @submit.prevent="uploadBukti"
                    class="space-y-3 pt-2"
                >
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">
                            {{ hasProof ? 'Pilih Bukti Pembayaran Baru (JPG/PNG, maks 2 MB)' : 'Unggah Bukti Pembayaran (JPG/PNG, maks 2 MB)' }}
                        </label>

                        <!-- Input asli disembunyikan, dibuka lewat tombol -->
                        <input
                            ref="fileInput"
                            type="file"
                            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                            class="hidden"
                            @change="onFileChange"
                        >

                        <!-- Belum ada file dipilih -->
                        <button
                            v-if="!formPayment.bukti_bayar"
                            type="button"
                            @click="openPicker"
                            class="px-4 py-2.5 rounded-xl border border-dashed border-slate-300 hover:border-amber-400 hover:bg-amber-50 text-slate-600 text-xs font-semibold transition"
                        >
                            + Pilih file
                        </button>

                        <!-- Sudah ada file: kartu preview dengan tombol (x) -->
                        <div
                            v-else
                            class="flex items-center gap-3 p-2 pr-3 max-w-md rounded-xl border border-slate-200 bg-white"
                        >
                            <button
                                type="button"
                                title="Klik untuk memperbesar"
                                @click="showPreview = true"
                                class="shrink-0 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-400"
                            >
                                <img :src="previewUrl" alt="Preview bukti baru" class="h-14 w-14 rounded-lg object-cover border border-slate-200 hover:opacity-80 transition">
                            </button>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-slate-800">{{ formPayment.bukti_bayar.name }}</p>
                                <p class="text-[11px] text-slate-500">{{ fileSizeLabel }} (belum diunggah)</p>
                            </div>
                            <button
                                type="button"
                                title="Hapus file"
                                @click="removeFile"
                                class="w-7 h-7 flex items-center justify-center rounded-full text-slate-500 hover:bg-rose-50 hover:text-rose-600 text-base font-bold transition"
                            >
                                &times;
                            </button>
                        </div>

                        <!-- Preview besar sebelum diunggah -->
                        <div
                            v-if="showPreview && previewUrl"
                            class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4"
                            @click.self="showPreview = false"
                            @keydown.esc="showPreview = false"
                        >
                            <div class="relative max-h-full max-w-3xl">
                                <img :src="previewUrl" alt="Preview besar bukti baru" class="max-h-[85vh] w-auto rounded-xl bg-white shadow-xl">
                                <button
                                    type="button"
                                    title="Tutup"
                                    @click="showPreview = false"
                                    class="absolute -top-3 -right-3 w-8 h-8 flex items-center justify-center rounded-full bg-white text-slate-700 hover:bg-slate-100 text-lg font-bold shadow"
                                >
                                    &times;
                                </button>
                            </div>
                        </div>

                        <p v-if="fileError || formPayment.errors.bukti_bayar" class="text-xs text-rose-600 mt-2">
                            {{ fileError || formPayment.errors.bukti_bayar }}
                        </p>
                    </div>

                    <div class="flex items-center gap-2">
                        <button
                            type="submit"
                            :disabled="!formPayment.bukti_bayar || formPayment.processing"
                            class="px-4 py-2 bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white text-xs font-semibold rounded-xl shadow-sm transition disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ formPayment.processing ? 'Mengunggah...' : (hasProof ? 'Ganti Bukti Transfer' : 'Unggah Bukti Transfer') }}
                        </button>

                        <button
                            v-if="hasProof && currentStatus !== 'ditolak'"
                            type="button"
                            @click="cancelReupload"
                            class="px-4 py-2 border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl transition"
                        >
                            Batal
                        </button>
                    </div>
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
                    <div v-if="order.catatan" class="sm:col-span-2">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Catatan Pesanan:</span>
                        <span class="text-slate-700 mt-0.5 block">{{ order.catatan }}</span>
                    </div>
                    <div v-if="order.delivery?.staff" class="sm:col-span-2 p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Kurir / Petugas Pengantar:</span>
                        <span class="font-bold text-slate-900">{{ order.delivery.staff.nama }}</span>
                        <span class="text-slate-500"> ({{ order.delivery.staff.no_hp || order.delivery.staff.email }})</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <Link href="/orders" class="px-4 py-2 border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl transition">
                    &larr; Kembali ke Daftar Pesanan
                </Link>
                <button
                    v-if="['menunggu_pembayaran', 'menunggu_verifikasi', 'ditolak'].includes(currentStatus)"
                    @click="cancelOrder"
                    type="button"
                    class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl shadow-sm transition"
                >
                    Batalkan Pesanan
                </button>
            </div>
        </div>
    </AppLayout>
</template>