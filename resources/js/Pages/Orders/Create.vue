<script setup>
import { ref, computed, onMounted } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    menus: Array,
    preselectedMenuId: [Number, String, null],
    initialBulan: String,
});

const page = usePage();
const user = page.props.auth?.user;

const currentBulan = ref(props.initialBulan || new Date().toISOString().slice(0, 7));
const calendarDays = ref([]);
const loadingCalendar = ref(false);
const calendarError = ref('');
const menuSearch = ref('');

const cart = ref([]);

const form = useForm({
    tanggal_kirim: '',
    alamat_pengiriman: user?.alamat || '',
    catatan: '',
    items: [],
});

const fetchMonthQuotas = async (bulan) => {
    loadingCalendar.value = true;
    calendarError.value = '';
    try {
        const res = await fetch(`/api/quotas?bulan=${encodeURIComponent(bulan)}`);
        if (!res.ok) throw new Error('Gagal memuat jadwal kuota.');
        const data = await res.json();
        calendarDays.value = data.days || [];
    } catch (e) {
        calendarError.value = 'Tidak dapat memuat kalender kuota. Silakan muat ulang.';
    } finally {
        loadingCalendar.value = false;
    }
};

const monthLabel = computed(() => {
    const [y, m] = currentBulan.value.split('-').map(Number);
    return new Date(y, m - 1, 1).toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
});

const leadingEmptyCells = computed(() => {
    const [y, m] = currentBulan.value.split('-').map(Number);
    return new Date(y, m - 1, 1).getDay();
});

const shiftMonth = (delta) => {
    const [y, m] = currentBulan.value.split('-').map(Number);
    const dt = new Date(y, m - 1 + delta, 1);
    currentBulan.value = `${dt.getFullYear()}-${String(dt.getMonth() + 1).padStart(2, '0')}`;
    fetchMonthQuotas(currentBulan.value);
};

const selectDate = (day) => {
    if (!day.is_available) return;
    form.tanggal_kirim = day.tanggal;
};

const filteredMenus = computed(() => {
    const q = menuSearch.value.trim().toLowerCase();
    if (!q) return props.menus || [];
    return (props.menus || []).filter((m) =>
        m.nama.toLowerCase().includes(q) || (m.category?.nama || '').toLowerCase().includes(q)
    );
});

const addToCart = (menu) => {
    const minPorsi = Math.max(1, Number(menu.min_porsi || 1));
    const existing = cart.value.find((i) => i.id === menu.id);
    if (existing) {
        if (existing.jumlah < menu.stok) {
            existing.jumlah++;
        } else {
            alert(`Jumlah pesanan sudah mencapai stok maksimal (${menu.stok}).`);
        }
    } else {
        if (menu.stok < minPorsi) {
            alert(`Stok menu ${menu.nama} (${menu.stok}) kurang dari minimal pesan (${minPorsi} porsi).`);
            return;
        }
        cart.value.push({
            id: menu.id,
            nama: menu.nama,
            harga: parseFloat(menu.harga),
            stok: menu.stok,
            min_porsi: minPorsi,
            jumlah: minPorsi,
        });
    }
};

const updateJumlah = (menuId, delta) => {
    const item = cart.value.find((i) => i.id === menuId);
    if (!item) return;

    const newQty = item.jumlah + delta;
    if (newQty < item.min_porsi) {
        removeFromCart(menuId);
    } else if (newQty > item.stok) {
        alert(`Stok maksimal hanya ${item.stok}.`);
    } else {
        item.jumlah = newQty;
    }
};

const removeFromCart = (menuId) => {
    cart.value = cart.value.filter((i) => i.id !== menuId);
};

const totalHarga = computed(() => {
    return cart.value.reduce((sum, item) => sum + item.harga * item.jumlah, 0);
});

const formatRupiah = (num) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num ?? 0);
};

const submit = () => {
    if (!form.tanggal_kirim) {
        alert('Silakan pilih tanggal pengantaran yang tersedia pada kalender.');
        return;
    }
    if (cart.value.length === 0) {
        alert('Keranjang belanja katering Anda masih kosong.');
        return;
    }

    form.items = cart.value.map((i) => ({
        menu_id: i.id,
        jumlah: i.jumlah,
    }));

    form.post('/orders');
};

onMounted(() => {
    fetchMonthQuotas(currentBulan.value);
    if (props.preselectedMenuId) {
        const pre = (props.menus || []).find((m) => Number(m.id) === Number(props.preselectedMenuId));
        if (pre) addToCart(pre);
    }
});
</script>

<template>
    <AppLayout title="Buat Pesanan Katering" page-title="Form Pemesanan & Checkout" page-subtitle="Pilih tanggal kirim yang tersedia pada kalender dan susun keranjang menu Anda">
        <div class="max-w-6xl mx-auto">
            <form @submit.prevent="submit">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Left: Menu Selection & Calendar -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- Menu Selection -->
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <h2 class="text-sm font-bold text-slate-900">1. Pilih Hidangan Katering</h2>
                                    <p class="text-xs text-slate-500">Perhatikan minimal porsi masing-masing menu.</p>
                                </div>
                                <input
                                    v-model="menuSearch"
                                    type="text"
                                    placeholder="Cari menu..."
                                    class="rounded-xl border-slate-200 text-xs py-2 px-3 bg-slate-50 focus:border-amber-500 focus:ring-amber-500 sm:w-56"
                                />
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-[380px] overflow-y-auto pr-1">
                                <div v-for="menu in filteredMenus" :key="menu.id" class="p-3 rounded-xl border border-slate-200 hover:border-amber-300 transition flex items-center justify-between gap-3 bg-slate-50/50 hover:bg-white">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-bold text-slate-900 truncate">{{ menu.nama }}</p>
                                        <p class="text-[11px] font-semibold text-amber-600 mt-0.5">{{ formatRupiah(menu.harga) }}</p>
                                        <span class="text-[10px] text-slate-500 block">Stok: {{ menu.stok }} · Min. {{ menu.min_porsi ?? 1 }} porsi</span>
                                    </div>
                                    <button type="button" @click="addToCart(menu)" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg shadow-sm transition shrink-0">
                                        + Tambah
                                    </button>
                                </div>

                                <div v-if="filteredMenus.length === 0" class="col-span-full py-8 text-center text-xs text-slate-400">
                                    Menu tidak ditemukan atau stok sedang kosong.
                                </div>
                            </div>
                        </div>

                        <!-- Kalender Pilih Tanggal Kirim -->
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <h2 class="text-sm font-bold text-slate-900">2. Pilih Tanggal Pengiriman <span class="text-rose-500">*</span></h2>
                                    <p class="text-xs text-slate-500">Tanggal penuh atau lewat tidak dapat dipilih.</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="shiftMonth(-1)" class="px-2.5 py-1 rounded-lg border border-slate-200 text-xs font-semibold hover:bg-slate-50">&larr;</button>
                                    <span class="text-xs font-bold text-slate-800 capitalize min-w-[110px] text-center">{{ monthLabel }}</span>
                                    <button type="button" @click="shiftMonth(1)" class="px-2.5 py-1 rounded-lg border border-slate-200 text-xs font-semibold hover:bg-slate-50">&rarr;</button>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-3 text-[11px]">
                                <span class="inline-flex items-center gap-1.5 text-emerald-700"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Tersedia</span>
                                <span class="inline-flex items-center gap-1.5 text-amber-700"><span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span> Dipilih</span>
                                <span class="inline-flex items-center gap-1.5 text-rose-700"><span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span> Penuh</span>
                                <span class="inline-flex items-center gap-1.5 text-slate-500"><span class="w-2.5 h-2.5 rounded-full bg-slate-300"></span> Lewat / Tutup</span>
                            </div>

                            <div v-if="loadingCalendar" class="py-8 text-center text-xs text-slate-400">Memuat kalender kuota...</div>
                            <div v-else-if="calendarError" class="py-4 text-center text-xs text-rose-600">{{ calendarError }}</div>
                            <div v-else>
                                <div class="grid grid-cols-7 gap-1.5 text-center text-[10px] font-bold uppercase text-slate-400 mb-1.5">
                                    <div>Min</div><div>Sen</div><div>Sel</div><div>Rab</div><div>Kam</div><div>Jum</div><div>Sab</div>
                                </div>
                                <div class="grid grid-cols-7 gap-1.5">
                                    <div v-for="n in leadingEmptyCells" :key="`empty-${n}`"></div>
                                    <button
                                        v-for="day in calendarDays"
                                        :key="day.tanggal"
                                        type="button"
                                        :disabled="!day.is_available"
                                        @click="selectDate(day)"
                                        class="p-2 rounded-xl border text-center transition flex flex-col items-center justify-center min-h-[58px]"
                                        :class="[
                                            form.tanggal_kirim === day.tanggal
                                                ? 'bg-amber-500 text-white border-amber-600 ring-2 ring-amber-300 font-bold'
                                                : day.is_available
                                                    ? 'bg-emerald-50/70 border-emerald-200 text-slate-800 hover:border-amber-400 cursor-pointer'
                                                    : day.status === 'penuh'
                                                        ? 'bg-rose-50 border-rose-200 text-rose-400 cursor-not-allowed'
                                                        : 'bg-slate-100 border-slate-200 text-slate-400 cursor-not-allowed opacity-70'
                                        ]"
                                    >
                                        <span class="text-xs font-bold">{{ day.hari }}</span>
                                        <span class="text-[9px] mt-0.5 leading-tight">
                                            {{ day.is_available ? `Sisa ${day.sisa}` : (day.status === 'penuh' ? 'Penuh' : (day.status === 'lewat' ? 'Lewat' : 'Tutup')) }}
                                        </span>
                                    </button>
                                </div>
                            </div>
                            <p v-if="form.tanggal_kirim" class="text-xs font-semibold text-amber-700">
                                Tanggal dipilih: {{ form.tanggal_kirim }}
                            </p>
                            <p v-if="form.errors.tanggal_kirim" class="text-xs text-rose-600">{{ form.errors.tanggal_kirim }}</p>
                        </div>

                        <!-- Alamat & Catatan -->
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                            <h2 class="text-sm font-bold text-slate-900">3. Alamat & Catatan Pengantaran</h2>

                            <div>
                                <label for="alamat_pengiriman" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Alamat Lengkap Pengiriman <span class="text-rose-500">*</span>
                                </label>
                                <textarea
                                    id="alamat_pengiriman"
                                    v-model="form.alamat_pengiriman"
                                    rows="3"
                                    required
                                    placeholder="Nama jalan, nomor gedung/rumah, kantor/lantai, dan nomor HP penerima"
                                    class="block w-full rounded-xl text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition p-3"
                                    :class="form.errors.alamat_pengiriman ? 'border-rose-400 bg-rose-50' : 'border-slate-200'"
                                ></textarea>
                                <p v-if="form.errors.alamat_pengiriman" class="text-xs text-rose-600 mt-1">{{ form.errors.alamat_pengiriman }}</p>
                            </div>

                            <div>
                                <label for="catatan" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Catatan Tambahan (Opsional)
                                </label>
                                <textarea
                                    id="catatan"
                                    v-model="form.catatan"
                                    rows="2"
                                    placeholder="Mis. jam pengantaran pukul 11.00 WIB, tidak pedas, dll."
                                    class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition p-3"
                                ></textarea>
                                <p v-if="form.errors.catatan" class="text-xs text-rose-600 mt-1">{{ form.errors.catatan }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Cart & Checkout -->
                    <div class="space-y-6">
                        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm sticky top-24">
                            <h2 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100 flex items-center justify-between">
                                <span>Keranjang Pesanan</span>
                                <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold">{{ cart.length }} Item</span>
                            </h2>

                            <div class="py-4 space-y-3 max-h-[320px] overflow-y-auto">
                                <div v-if="cart.length === 0" class="py-8 text-center text-xs text-slate-400">
                                    Keranjang masih kosong.<br>Silakan pilih menu di sebelah kiri.
                                </div>

                                <div v-for="item in cart" :key="item.id" class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs font-bold text-slate-800 truncate">{{ item.nama }}</p>
                                        <p class="text-[11px] text-amber-600 font-semibold">{{ formatRupiah(item.harga * item.jumlah) }}</p>
                                        <span class="text-[10px] text-slate-400">Min. {{ item.min_porsi }} porsi</span>
                                    </div>

                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <button type="button" @click="updateJumlah(item.id, -1)" class="w-6 h-6 rounded-md bg-white border border-slate-200 flex items-center justify-center text-xs text-slate-600 hover:bg-slate-100">-</button>
                                        <span class="text-xs font-bold text-slate-800 w-7 text-center">{{ item.jumlah }}</span>
                                        <button type="button" @click="updateJumlah(item.id, 1)" class="w-6 h-6 rounded-md bg-white border border-slate-200 flex items-center justify-center text-xs text-slate-600 hover:bg-slate-100">+</button>
                                        <button type="button" @click="removeFromCart(item.id)" class="text-rose-500 hover:text-rose-700 ml-1 p-1" title="Hapus">
                                            &times;
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-slate-100 space-y-2">
                                <div class="flex items-center justify-between text-xs text-slate-600">
                                    <span>Tanggal Kirim</span>
                                    <span class="font-semibold text-slate-900">{{ form.tanggal_kirim || 'Belum dipilih' }}</span>
                                </div>
                                <div class="flex items-center justify-between text-sm font-bold text-slate-900 pt-2 border-t border-slate-100">
                                    <span>Total Pembayaran</span>
                                    <span class="text-base text-amber-600">{{ formatRupiah(totalHarga) }}</span>
                                </div>
                            </div>

                            <div class="mt-5">
                                <button type="submit"
                                        :disabled="cart.length === 0 || !form.tanggal_kirim || form.processing"
                                        class="w-full py-2.5 px-4 text-xs font-bold rounded-xl transition bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white shadow-md shadow-amber-500/20 disabled:opacity-40 disabled:cursor-not-allowed">
                                    {{ form.processing ? 'Sedang Memproses...' : 'Checkout & Buat Pesanan' }}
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
