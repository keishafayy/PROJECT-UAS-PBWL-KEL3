<script setup>
import { ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    categories: Array,
    menus: Array,
    selectedCategoryId: [String, Number],
    search: {
        type: String,
        default: '',
    },
});

const page = usePage();
const user = page.props.auth?.user;

const searchQuery = ref(props.search || '');
const calendarOpen = ref(false);
const quotas = ref([]);
const loadingQuotas = ref(false);

const applyFilter = (categoryId = props.selectedCategoryId) => {
    const params = {};
    if (categoryId) params.category_id = categoryId;
    if (searchQuery.value.trim()) params.search = searchQuery.value.trim();

    router.get('/katalog', params, {
        preserveState: true,
        replace: true,
    });
};

const fetchQuotas = async () => {
    loadingQuotas.value = true;
    try {
        const res = await fetch('/data/kuota');
        const data = await res.json();
        quotas.value = data.data || [];
    } catch (e) {
        // Handle fetch error gracefully
    } finally {
        loadingQuotas.value = false;
    }
};

const toggleCalendar = () => {
    calendarOpen.value = !calendarOpen.value;
    if (calendarOpen.value && quotas.value.length === 0) {
        fetchQuotas();
    }
};

const formatRupiah = (num) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num ?? 0);
};
</script>

<template>
    <AppLayout title="Katalog Menu Katering" page-title="Katalog Menu Katering" page-subtitle="Temukan hidangan pilihan berdasarkan kategori atau kata kunci pencarian">
        <div class="space-y-6">
            <!-- Search & Quota Bar -->
            <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <form @submit.prevent="applyFilter(selectedCategoryId)" class="flex flex-1 gap-2">
                    <input
                        v-model="searchQuery"
                        type="text"
                        placeholder="Cari nama menu atau deskripsi hidangan..."
                        class="flex-1 rounded-xl border-slate-200 text-xs sm:text-sm py-2.5 px-4 focus:border-amber-500 focus:ring-amber-500 bg-cream focus:bg-white"
                    />
                    <button type="submit" class="px-4 py-2.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold rounded-xl transition shrink-0">
                        Cari Menu
                    </button>
                    <button
                        v-if="searchQuery || selectedCategoryId"
                        type="button"
                        @click="searchQuery = ''; applyFilter(null)"
                        class="px-3 py-2.5 border border-slate-200 hover:bg-cream text-slate-600 text-xs font-semibold rounded-xl transition shrink-0"
                    >
                        Reset
                    </button>
                </form>

                <button type="button" @click="toggleCalendar" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl transition shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    <span>{{ calendarOpen ? 'Tutup Info Kuota' : 'Cek Kuota Harian' }}</span>
                </button>
            </div>

            <!-- Kalender Kuota API Section -->
            <div v-if="calendarOpen" class="bg-white p-6 rounded-2xl border border-amber-200 shadow-sm transition">
                <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Ketersediaan Kuota Pesanan Mendatang</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Kapasitas slot masak & kirim yang masih dapat dipilih</p>
                    </div>
                    <button @click="fetchQuotas" class="text-xs text-amber-600 hover:text-amber-700 font-semibold">Refresh</button>
                </div>

                <div v-if="loadingQuotas" class="py-8 text-center text-xs text-slate-400">Memuat data kuota harian...</div>
                <div v-else-if="quotas.length === 0" class="py-6 text-center text-xs text-slate-400">Belum ada kuota aktif mendatang.</div>
                <div v-else class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                    <div v-for="q in quotas" :key="q.tanggal"
                         class="p-3 rounded-xl border text-center transition"
                         :class="q.status === 'tersedia' ? 'border-emerald-200 bg-emerald-50/50' : 'border-rose-200 bg-rose-50/50 opacity-75'">
                        <span class="text-[10px] font-bold uppercase tracking-wider block" :class="q.status === 'tersedia' ? 'text-emerald-700' : 'text-rose-700'">{{ q.tanggal }}</span>
                        <div class="mt-1 text-sm font-extrabold text-slate-800">
                            {{ q.sisa }} <span class="text-[10px] font-medium text-slate-500">slot sisa</span>
                        </div>
                        <span class="inline-block mt-1 text-[9px] font-bold px-2 py-0.5 rounded-full" :class="q.status === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'">
                            {{ q.status === 'tersedia' ? 'Tersedia' : 'Penuh' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Category Filter Tabs -->
            <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
                <button
                    type="button"
                    @click="applyFilter(null)"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition shrink-0"
                    :class="!selectedCategoryId ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                >
                    Semua Kategori
                </button>
                <button
                    v-for="cat in categories"
                    :key="cat.id"
                    type="button"
                    @click="applyFilter(cat.id)"
                    class="px-4 py-2 rounded-xl text-xs font-bold transition shrink-0"
                    :class="selectedCategoryId == cat.id ? 'bg-amber-500 text-white shadow-sm shadow-amber-500/25' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'"
                >
                    {{ cat.nama }}
                </button>
            </div>

            <!-- Menu Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <div v-for="menu in menus" :key="menu.id"
                     class="group bg-white rounded-2xl border border-slate-200 hover:border-amber-300 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col overflow-hidden">
                    <Link :href="`/katalog/${menu.id}`" class="relative h-48 w-full bg-slate-100 overflow-hidden block">
                        <img v-if="menu.foto_url || menu.foto" :src="menu.foto_url || (String(menu.foto).startsWith('http') ? menu.foto : `/storage/${menu.foto}`)" :alt="menu.nama" class="h-full w-full object-cover group-hover:scale-105 transition duration-300" @error="$event.target.src='https://images.unsplash.com/photo-1546069901-ba9599a7e63c?auto=format&fit=crop&w=600&q=80'">
                        <div v-else class="h-full w-full flex flex-col items-center justify-center bg-gradient-to-br from-amber-50 to-orange-100 text-amber-600">
                            <span class="text-xs font-semibold">Rasa Nusantara</span>
                        </div>

                        <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-md text-slate-800 text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm">
                            {{ menu.category?.nama || 'Menu' }}
                        </span>

                        <span class="absolute top-3 right-3 text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm" :class="menu.stok > 0 ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white'">
                            {{ menu.stok > 0 ? `Stok: ${menu.stok}` : 'Habis' }}
                        </span>
                    </Link>

                    <div class="p-5 flex flex-col flex-1">
                        <Link :href="`/katalog/${menu.id}`" class="text-sm font-bold text-slate-900 group-hover:text-amber-600 transition">
                            {{ menu.nama }}
                        </Link>
                        <p class="text-[11px] text-amber-700 font-semibold mt-0.5">Minimal pesan {{ menu.min_porsi ?? 1 }} porsi</p>
                        <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed flex-1">
                            {{ menu.deskripsi || 'Hidangan istimewa disiapkan dengan bumbu dan rempah pilihan.' }}
                        </p>

                        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                            <div>
                                <span class="text-[10px] text-slate-400 block uppercase font-bold tracking-wider">Harga</span>
                                <span class="text-sm font-extrabold text-amber-600">{{ formatRupiah(menu.harga) }}</span>
                            </div>

                            <div class="flex items-center gap-1.5">
                                <Link :href="`/katalog/${menu.id}`" class="px-3 py-1.5 border border-slate-200 hover:border-amber-400 text-slate-700 hover:text-amber-600 text-xs font-semibold rounded-xl transition">
                                    Detail
                                </Link>
                                <Link v-if="user?.role === 'pelanggan' && menu.stok > 0" :href="`/orders/create?menu_id=${menu.id}`" class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                                    Pesan
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="menus.length === 0" class="col-span-full py-16 text-center bg-white rounded-3xl border border-slate-200">
                    <p class="text-sm font-bold text-slate-800">Menu Tidak Ditemukan</p>
                    <p class="text-xs text-slate-500 mt-1">Coba kata kunci pencarian lain atau pilih kategori berbeda.</p>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
