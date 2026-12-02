<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    orders: Array,
    cookingSummary: Array,
    tanggal: String,
});

const viewMode = ref('kanban');
const selectedTanggal = ref(props.tanggal);

const filterTanggal = () => {
    router.get('/staff/orders', { tanggal: selectedTanggal.value }, { preserveState: true });
};

const updateStatus = (orderId, newStatus) => {
    router.patch(`/staff/orders/${orderId}/status`, { status: newStatus }, { preserveScroll: true });
};

const nextActionMap = {
    dikonfirmasi: { status: 'dimasak', label: 'Mulai Masak', btnClass: 'bg-indigo-600 hover:bg-indigo-700' },
    dimasak: { status: 'siap', label: 'Tandai Siap', btnClass: 'bg-purple-600 hover:bg-purple-700' },
    siap: { status: 'diantar', label: 'Mulai Antar', btnClass: 'bg-cyan-600 hover:bg-cyan-700' },
    diantar: { status: 'selesai', label: 'Tandai Selesai', btnClass: 'bg-emerald-600 hover:bg-emerald-700' },
};

const counts = computed(() => {
    return {
        dikonfirmasi: props.orders.filter(o => o.status === 'dikonfirmasi').length,
        dimasak: props.orders.filter(o => o.status === 'dimasak').length,
        siap: props.orders.filter(o => o.status === 'siap').length,
        diantar: props.orders.filter(o => o.status === 'diantar').length,
        selesai: props.orders.filter(o => o.status === 'selesai').length,
    };
});

const deliveryOrders = computed(() =>
    props.orders.filter(o => ['siap', 'diantar', 'selesai'].includes(o.status))
);
</script>

<template>
    <AppLayout title="Dapur & Pengantaran - Staff Katering" page-title="Dapur, Pengantaran & Daftar Masak" page-subtitle="Kelola jadwal masak per menu, antrean status berurutan, dan pengantaran ke pelanggan">
        <div class="space-y-6">
            <!-- Filter & Mode Switcher -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <form @submit.prevent="filterTanggal" class="flex flex-wrap items-center gap-3">
                    <label for="tanggal" class="text-xs font-bold text-slate-700">Tanggal Pengantaran:</label>
                    <input id="tanggal"
                           v-model="selectedTanggal"
                           type="date"
                           class="rounded-xl border-slate-200 text-xs py-2 px-3 focus:border-amber-500 focus:ring-amber-500 bg-slate-50">
                    <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                        Tampilkan
                    </button>
                    <button type="button" @click="selectedTanggal = new Date().toISOString().split('T')[0]; filterTanggal()" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition">
                        Hari Ini
                    </button>
                </form>

                <div class="flex flex-wrap items-center gap-1.5 border border-slate-200 p-1 rounded-xl bg-slate-50 self-start lg:self-auto">
                    <button type="button" @click="viewMode = 'kanban'" :class="viewMode === 'kanban' ? 'bg-white shadow-sm font-bold text-amber-600' : 'text-slate-600 font-medium'" class="px-3 py-1.5 rounded-lg text-xs transition">
                        Papan Kanban
                    </button>
                    <button type="button" @click="viewMode = 'masak'" :class="viewMode === 'masak' ? 'bg-white shadow-sm font-bold text-amber-600' : 'text-slate-600 font-medium'" class="px-3 py-1.5 rounded-lg text-xs transition">
                        Daftar Masak ({{ cookingSummary.length }})
                    </button>
                    <button type="button" @click="viewMode = 'antar'" :class="viewMode === 'antar' ? 'bg-white shadow-sm font-bold text-amber-600' : 'text-slate-600 font-medium'" class="px-3 py-1.5 rounded-lg text-xs transition">
                        Daftar Antar ({{ deliveryOrders.length }})
                    </button>
                </div>
            </div>

            <!-- Stats Bar -->
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-sm text-center">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Perlu Dimasak</span>
                    <p class="text-xl font-extrabold text-indigo-600 mt-0.5">{{ counts.dikonfirmasi }}</p>
                </div>
                <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-sm text-center">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Sedang Dimasak</span>
                    <p class="text-xl font-extrabold text-purple-600 mt-0.5">{{ counts.dimasak }}</p>
                </div>
                <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-sm text-center">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Siap Dikirim</span>
                    <p class="text-xl font-extrabold text-cyan-600 mt-0.5">{{ counts.siap }}</p>
                </div>
                <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-sm text-center">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Dalam Antar</span>
                    <p class="text-xl font-extrabold text-orange-600 mt-0.5">{{ counts.diantar }}</p>
                </div>
                <div class="bg-white p-3.5 rounded-2xl border border-slate-200 shadow-sm text-center col-span-2 sm:col-span-1">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Selesai</span>
                    <p class="text-xl font-extrabold text-emerald-600 mt-0.5">{{ counts.selesai }}</p>
                </div>
            </div>

            <!-- KANBAN VIEW -->
            <div v-if="viewMode === 'kanban'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 items-start">
                <!-- 1. Menunggu Dimasak -->
                <div class="bg-slate-100/70 p-4 rounded-2xl border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                        <span class="text-xs font-bold text-indigo-900">1. Menunggu Dimasak</span>
                        <span class="text-[11px] font-bold bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full">{{ counts.dikonfirmasi }}</span>
                    </div>
                    <div class="space-y-3 min-h-[220px]">
                        <div v-for="order in orders.filter(o => o.status === 'dikonfirmasi')" :key="order.id" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-extrabold text-slate-900">{{ order.kode_invoice || `#${order.id}` }}</span>
                                <a v-if="order.payment?.status === 'lunas'" :href="`/struk/${order.id}`" target="_blank" class="text-[11px] font-semibold text-emerald-700 hover:underline">Struk</a>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">{{ order.user?.nama || 'Pelanggan' }}</p>
                                <p class="text-[11px] text-slate-500 line-clamp-2 mt-0.5">{{ order.alamat_pengiriman }}</p>
                            </div>
                            <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-100 space-y-1">
                                <div v-for="item in order.items" :key="item.id" class="flex items-center justify-between text-xs text-slate-700">
                                    <span class="font-medium truncate max-w-[140px]">{{ item.menu?.nama || 'Menu' }}</span>
                                    <span class="font-extrabold text-amber-600">&times; {{ item.jumlah }}</span>
                                </div>
                            </div>
                            <button @click="updateStatus(order.id, 'dimasak')" class="w-full py-2 px-3 text-white text-xs font-bold rounded-xl bg-indigo-600 hover:bg-indigo-700">
                                Mulai Masak &rarr;
                            </button>
                        </div>
                        <div v-if="counts.dikonfirmasi === 0" class="py-8 text-center text-xs text-slate-400">Tidak ada antrean masak</div>
                    </div>
                </div>

                <!-- 2. Proses Masak -->
                <div class="bg-slate-100/70 p-4 rounded-2xl border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                        <span class="text-xs font-bold text-purple-900">2. Proses Masak</span>
                        <span class="text-[11px] font-bold bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full">{{ counts.dimasak }}</span>
                    </div>
                    <div class="space-y-3 min-h-[220px]">
                        <div v-for="order in orders.filter(o => o.status === 'dimasak')" :key="order.id" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-extrabold text-slate-900">{{ order.kode_invoice || `#${order.id}` }}</span>
                                <a v-if="order.payment?.status === 'lunas'" :href="`/struk/${order.id}`" target="_blank" class="text-[11px] font-semibold text-emerald-700 hover:underline">Struk</a>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">{{ order.user?.nama || 'Pelanggan' }}</p>
                                <p class="text-[11px] text-slate-500 line-clamp-2 mt-0.5">{{ order.alamat_pengiriman }}</p>
                            </div>
                            <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-100 space-y-1">
                                <div v-for="item in order.items" :key="item.id" class="flex items-center justify-between text-xs text-slate-700">
                                    <span class="font-medium truncate max-w-[140px]">{{ item.menu?.nama || 'Menu' }}</span>
                                    <span class="font-extrabold text-amber-600">&times; {{ item.jumlah }}</span>
                                </div>
                            </div>
                            <button @click="updateStatus(order.id, 'siap')" class="w-full py-2 px-3 text-white text-xs font-bold rounded-xl bg-purple-600 hover:bg-purple-700">
                                Tandai Siap &rarr;
                            </button>
                        </div>
                        <div v-if="counts.dimasak === 0" class="py-8 text-center text-xs text-slate-400">Tidak ada yang sedang dimasak</div>
                    </div>
                </div>

                <!-- 3. Siap & Dalam Antar -->
                <div class="bg-slate-100/70 p-4 rounded-2xl border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                        <span class="text-xs font-bold text-cyan-900">3. Siap & Antar</span>
                        <span class="text-[11px] font-bold bg-cyan-100 text-cyan-700 px-2 py-0.5 rounded-full">{{ counts.siap + counts.diantar }}</span>
                    </div>
                    <div class="space-y-3 min-h-[220px]">
                        <div v-for="order in orders.filter(o => o.status === 'siap')" :key="order.id" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-extrabold text-slate-900">{{ order.kode_invoice || `#${order.id}` }}</span>
                                <span class="text-[10px] text-cyan-700 bg-cyan-50 px-2 py-0.5 rounded font-bold">Siap</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">{{ order.user?.nama || 'Pelanggan' }}</p>
                                <p class="text-[11px] text-slate-500">HP: {{ order.user?.no_hp || '-' }}</p>
                                <p class="text-[11px] text-slate-500 line-clamp-2 mt-0.5">{{ order.alamat_pengiriman }}</p>
                            </div>
                            <button @click="updateStatus(order.id, 'diantar')" class="w-full py-2 px-3 text-white text-xs font-bold rounded-xl bg-cyan-600 hover:bg-cyan-700">
                                Mulai Antar &rarr;
                            </button>
                        </div>

                        <div v-for="order in orders.filter(o => o.status === 'diantar')" :key="order.id" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-3">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-extrabold text-slate-900">{{ order.kode_invoice || `#${order.id}` }}</span>
                                <span class="text-[10px] text-orange-700 bg-orange-50 px-2 py-0.5 rounded font-bold">Diantar</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">{{ order.user?.nama || 'Pelanggan' }}</p>
                                <p class="text-[11px] text-slate-500">HP: {{ order.user?.no_hp || '-' }}</p>
                                <p class="text-[11px] text-slate-500 line-clamp-2 mt-0.5">{{ order.alamat_pengiriman }}</p>
                            </div>
                            <button @click="updateStatus(order.id, 'selesai')" class="w-full py-2 px-3 text-white text-xs font-bold rounded-xl bg-emerald-600 hover:bg-emerald-700">
                                Tandai Selesai &check;
                            </button>
                        </div>

                        <div v-if="counts.siap + counts.diantar === 0" class="py-8 text-center text-xs text-slate-400">Tidak ada antrean kirim</div>
                    </div>
                </div>

                <!-- 4. Selesai -->
                <div class="bg-slate-100/70 p-4 rounded-2xl border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                        <span class="text-xs font-bold text-emerald-900">4. Selesai</span>
                        <span class="text-[11px] font-bold bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full">{{ counts.selesai }}</span>
                    </div>
                    <div class="space-y-3 min-h-[220px]">
                        <div v-for="order in orders.filter(o => o.status === 'selesai')" :key="order.id" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-extrabold text-slate-900 text-xs">{{ order.kode_invoice || `#${order.id}` }}</span>
                                <a v-if="order.payment?.status === 'lunas'" :href="`/struk/${order.id}`" target="_blank" class="text-[11px] font-semibold text-emerald-700 hover:underline">Struk</a>
                            </div>
                            <p class="text-xs font-medium text-slate-700">{{ order.user?.nama || 'Pelanggan' }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ order.alamat_pengiriman }}</p>
                        </div>
                        <div v-if="counts.selesai === 0" class="py-8 text-center text-xs text-slate-400">Belum ada pesanan selesai</div>
                    </div>
                </div>
            </div>

            <!-- DAFTAR MASAK PER MENU -->
            <div v-else-if="viewMode === 'masak'" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h2 class="text-sm font-bold text-slate-900">Daftar Masak Per Menu — Tanggal {{ selectedTanggal }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Rekap total porsi per menu dari pesanan berstatus dikonfirmasi, dimasak, dan siap.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead class="bg-slate-50 border-b border-slate-100 text-slate-500 uppercase text-[11px]">
                            <tr>
                                <th class="py-3.5 px-6">#</th>
                                <th class="py-3.5 px-6">Nama Menu</th>
                                <th class="py-3.5 px-6">Kategori</th>
                                <th class="py-3.5 px-6 text-center">Jumlah Pesanan</th>
                                <th class="py-3.5 px-6 text-right">Total Porsi Dimasak</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-if="cookingSummary.length === 0">
                                <td colspan="5" class="py-10 text-center text-xs text-slate-400">Tidak ada jadwal masak untuk tanggal {{ selectedTanggal }}.</td>
                            </tr>
                            <tr v-for="(row, idx) in cookingSummary" :key="row.menu_id" class="hover:bg-slate-50">
                                <td class="py-3.5 px-6 text-slate-500">{{ idx + 1 }}</td>
                                <td class="py-3.5 px-6 font-bold text-slate-800">{{ row.menu_nama }}</td>
                                <td class="py-3.5 px-6 text-slate-600">{{ row.category_nama || '-' }}</td>
                                <td class="py-3.5 px-6 text-center text-slate-600">{{ row.jumlah_pesanan }} pesanan</td>
                                <td class="py-3.5 px-6 text-right font-extrabold text-amber-600">{{ row.total_porsi }} porsi</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- DAFTAR ANTAR -->
            <div v-else class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h2 class="text-sm font-bold text-slate-900">Daftar Pengantaran — Tanggal {{ selectedTanggal }}</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pesanan siap antar beserta alamat pengiriman, no HP penerima, dan aksi status berurutan.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 font-semibold uppercase text-[10px] border-b border-slate-200">
                                <th class="py-3 px-4">Kode</th>
                                <th class="py-3 px-4">Pemesan & No HP</th>
                                <th class="py-3 px-4">Alamat Pengiriman</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Kurir</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-if="deliveryOrders.length === 0">
                                <td colspan="6" class="py-10 text-center text-slate-400">Belum ada pesanan siap antar untuk tanggal {{ selectedTanggal }}.</td>
                            </tr>
                            <tr v-for="order in deliveryOrders" :key="order.id" class="hover:bg-slate-50">
                                <td class="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap">{{ order.kode_invoice || `#${order.id}` }}</td>
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-slate-800">{{ order.user?.nama || 'Pelanggan' }}</p>
                                    <p class="text-[11px] text-slate-500">HP: {{ order.user?.no_hp || '-' }}</p>
                                </td>
                                <td class="py-3.5 px-4 text-slate-700 max-w-xs">{{ order.alamat_pengiriman }}</td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase"
                                          :class="order.status === 'selesai' ? 'bg-emerald-100 text-emerald-800' : (order.status === 'diantar' ? 'bg-orange-100 text-orange-800' : 'bg-cyan-100 text-cyan-800')">
                                        {{ order.status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-slate-600">{{ order.delivery?.staff?.nama || '-' }}</td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-2">
                                    <a v-if="order.payment?.status === 'lunas'" :href="`/struk/${order.id}`" target="_blank" class="inline-block px-2.5 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 hover:bg-emerald-100 font-semibold">
                                        Struk
                                    </a>
                                    <button
                                        v-if="nextActionMap[order.status]"
                                        type="button"
                                        @click="updateStatus(order.id, nextActionMap[order.status].status)"
                                        class="px-3 py-1.5 rounded-lg text-white font-semibold transition"
                                        :class="nextActionMap[order.status].btnClass"
                                    >
                                        {{ nextActionMap[order.status].label }}
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
