<script setup>
import { ref, computed } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    menus: Array,
});

const page = usePage();
const user = page.props.auth?.user;

const tomorrow = new Date();
tomorrow.setDate(tomorrow.getDate() + 1);
const defaultDate = tomorrow.toISOString().split('T')[0];

const cart = ref([]);

const form = useForm({
    tanggal_kirim: defaultDate,
    alamat_pengiriman: user?.alamat || '',
    items: [],
});

const addToCart = (menu) => {
    const existing = cart.value.find(i => i.id === menu.id);
    if (existing) {
        if (existing.jumlah < menu.stok) {
            existing.jumlah++;
        } else {
            alert(`Jumlah pesanan sudah mencapai stok maksimal (${menu.stok}).`);
        }
    } else {
        cart.value.push({
            id: menu.id,
            nama: menu.nama,
            harga: parseFloat(menu.harga),
            stok: menu.stok,
            jumlah: 1,
        });
    }
};

const updateJumlah = (menuId, delta) => {
    const item = cart.value.find(i => i.id === menuId);
    if (!item) return;

    const newQty = item.jumlah + delta;
    if (newQty <= 0) {
        removeFromCart(menuId);
    } else if (newQty > item.stok) {
        alert(`Stok maksimal hanya ${item.stok}.`);
    } else {
        item.jumlah = newQty;
    }
};

const removeFromCart = (menuId) => {
    cart.value = cart.value.filter(i => i.id !== menuId);
};

const totalHarga = computed(() => {
    return cart.value.reduce((sum, item) => sum + (item.harga * item.jumlah), 0);
});

const formatRupiah = (num) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num);
};

const submit = () => {
    if (cart.value.length === 0) {
        alert('Keranjang belanja katering Anda masih kosong.');
        return;
    }

    form.items = cart.value.map(i => ({
        menu_id: i.id,
        jumlah: i.jumlah,
    }));

    form.post('/orders');
};
</script>

<template>
    <AppLayout title="Buat Pesanan Katering" page-title="Form Pemesanan Katering" page-subtitle="Tentukan tanggal pengantaran dan pilih menu katering yang Anda inginkan">
        <div class="max-w-5xl mx-auto">
            <form @submit.prevent="submit">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left: Menu Selection & Shipping Details -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Menu Selection -->
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                            <h2 class="text-sm font-bold text-slate-900 mb-1">Pilih Hidangan Katering</h2>
                            <p class="text-xs text-slate-500 mb-4">Klik tombol tambah pada menu yang ingin Anda pesan.</p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-h-[500px] overflow-y-auto pr-1">
                                <div v-for="menu in menus" :key="menu.id" class="p-3 rounded-xl border border-slate-200 hover:border-amber-300 transition flex items-center justify-between gap-3 bg-slate-50/50 hover:bg-white">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-bold text-slate-900 truncate">{{ menu.nama }}</p>
                                        <p class="text-[11px] font-semibold text-amber-600 mt-0.5">{{ formatRupiah(menu.harga) }}</p>
                                        <span class="text-[10px] text-slate-400">Tersedia: {{ menu.stok }} porsi</span>
                                    </div>
                                    <button type="button" @click="addToCart(menu)" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg shadow-sm transition shrink-0">
                                        + Tambah
                                    </button>
                                </div>

                                <div v-if="menus.length === 0" class="col-span-full py-8 text-center text-xs text-slate-400">
                                    Maaf, saat ini belum ada stok menu yang tersedia untuk dipesan.
                                </div>
                            </div>
                        </div>

                        <!-- Delivery details -->
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                            <h2 class="text-sm font-bold text-slate-900">Jadwal & Lokasi Pengantaran</h2>

                            <div>
                                <label for="tanggal_kirim" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Tanggal Pengantaran Katering <span class="text-rose-500">*</span>
                                </label>
                                <input id="tanggal_kirim" 
                                       v-model="form.tanggal_kirim" 
                                       type="date" 
                                       :min="defaultDate" 
                                       required 
                                       class="block w-full sm:w-64 rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                                <p v-if="form.errors.tanggal_kirim" class="text-xs text-rose-600 mt-1">{{ form.errors.tanggal_kirim }}</p>
                                <p class="text-[11px] text-slate-400 mt-1">Pemesanan minimal dilakukan H-1 sebelum tanggal pengantaran.</p>
                            </div>

                            <div>
                                <label for="alamat_pengiriman" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Alamat Lengkap Pengiriman <span class="text-rose-500">*</span>
                                </label>
                                <textarea id="alamat_pengiriman" 
                                          v-model="form.alamat_pengiriman" 
                                          rows="3" 
                                          required 
                                          placeholder="Nama jalan, nomor gedung/rumah, kantor/lantai, nomor HP penerima" 
                                          class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition p-3"></textarea>
                                <p v-if="form.errors.alamat_pengiriman" class="text-xs text-rose-600 mt-1">{{ form.errors.alamat_pengiriman }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Cart & Checkout -->
                    <div class="space-y-6">
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm sticky top-24">
                            <h2 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100 flex items-center justify-between">
                                <span>Ringkasan Pesanan</span>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold">{{ cart.length }} Item</span>
                            </h2>

                            <!-- Cart Items -->
                            <div class="py-4 space-y-3 max-h-[320px] overflow-y-auto">
                                <div v-if="cart.length === 0" class="py-8 text-center text-xs text-slate-400">
                                    <svg class="w-8 h-8 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                                    Keranjang masih kosong.<br>Silakan pilih menu di sebelah kiri.
                                </div>

                                <div v-for="item in cart" :key="item.id" class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-bold text-slate-800 truncate">{{ item.nama }}</p>
                                        <p class="text-[11px] text-amber-600 font-semibold">{{ formatRupiah(item.harga * item.jumlah) }}</p>
                                    </div>

                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <button type="button" @click="updateJumlah(item.id, -1)" class="w-6 h-6 rounded-md bg-white border border-slate-200 flex items-center justify-center text-xs text-slate-600 hover:bg-slate-100">-</button>
                                        <span class="text-xs font-bold text-slate-800 w-6 text-center">{{ item.jumlah }}</span>
                                        <button type="button" @click="updateJumlah(item.id, 1)" class="w-6 h-6 rounded-md bg-white border border-slate-200 flex items-center justify-center text-xs text-slate-600 hover:bg-slate-100">+</button>
                                        <button type="button" @click="removeFromCart(item.id)" class="text-rose-500 hover:text-rose-700 ml-1 p-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Total -->
                            <div class="pt-3 border-t border-slate-100 space-y-2">
                                <div class="flex items-center justify-between text-xs text-slate-600">
                                    <span>Subtotal Menu</span>
                                    <span class="font-semibold">{{ formatRupiah(totalHarga) }}</span>
                                </div>
                                <div class="flex items-center justify-between text-xs text-slate-600">
                                    <span>Biaya Pengantaran</span>
                                    <span class="font-semibold text-emerald-600">Gratis (Promo)</span>
                                </div>
                                <div class="flex items-center justify-between text-sm font-bold text-slate-900 pt-2 border-t border-slate-100">
                                    <span>Total Pembayaran</span>
                                    <span class="text-base text-amber-600">{{ formatRupiah(totalHarga) }}</span>
                                </div>
                            </div>

                            <!-- Submit -->
                            <div class="mt-5">
                                <button type="submit" 
                                        :disabled="cart.length === 0 || form.processing"
                                        class="w-full py-2.5 px-4 text-xs font-bold rounded-xl transition bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white shadow-md shadow-amber-500/20 disabled:opacity-40 disabled:cursor-not-allowed">
                                    {{ form.processing ? 'Sedang Memproses...' : 'Konfirmasi & Buat Pesanan' }}
                                </button>
                                <p v-if="form.errors.items" class="text-xs text-rose-600 mt-2 text-center">{{ form.errors.items }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
