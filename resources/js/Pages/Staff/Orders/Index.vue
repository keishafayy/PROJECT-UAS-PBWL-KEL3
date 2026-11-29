<script setup>
import { ref, computed } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    orders: Array,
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

const counts = computed(() => {
    return {
        dikonfirmasi: props.orders.filter(o => o.status === 'dikonfirmasi').length,
        dimasak: props.orders.filter(o => o.status === 'dimasak').length,
        siap: props.orders.filter(o => o.status === 'siap').length,
        diantar: props.orders.filter(o => o.status === 'diantar').length,
        selesai: props.orders.filter(o => o.status === 'selesai').length,
    };
});
</script>

<template>
    <AppLayout title="Dapur & Pengantaran - Staff Katering" page-title="Antrean Dapur & Pengantaran" page-subtitle="Pantau dan perbarui alur proses masak di dapur hingga pengantaran ke pelanggan">
        <div class="space-y-6">
            <!-- Filter & Mode Switcher -->
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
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

                <div class="flex items-center gap-2 border border-slate-200 p-1 rounded-xl bg-slate-50 self-start md:self-auto">
                    <button type="button" 
                            @click="viewMode = 'kanban'" 
                            :class="viewMode === 'kanban' ? 'bg-white shadow-sm font-bold text-amber-600' : 'text-slate-600 font-medium'"
                            class="px-3 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2" /></svg>
                        Papan Kanban
                    </button>
                    <button type="button" 
                            @click="viewMode = 'table'" 
                            :class="viewMode === 'table' ? 'bg-white shadow-sm font-bold text-amber-600' : 'text-slate-600 font-medium'"
                            class="px-3 py-1.5 rounded-lg text-xs transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" /></svg>
                        Tabel Ringkas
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
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Selesai Hari Ini</span>
                    <p class="text-xl font-extrabold text-emerald-600 mt-0.5">{{ counts.selesai }}</p>
                </div>
            </div>

            <!-- KANBAN VIEW -->
            <div v-if="viewMode === 'kanban'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5 items-start">
                <!-- 1. Menunggu Dimasak -->
                <div class="bg-slate-100/70 p-4 rounded-2xl border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                        <span class="text-xs font-bold text-indigo-900 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-indigo-500"></span> 1. Menunggu Dimasak
                        </span>
                        <span class="text-[11px] font-bold bg-indigo-100 text-indigo-700 px-2 py-0.5 rounded-full">{{ counts.dikonfirmasi }}</span>
                    </div>

                    <div class="space-y-3 min-h-[250px]">
                        <div v-for="order in orders.filter(o => o.status === 'dikonfirmasi')" :key="order.id" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-3 hover:border-amber-300 transition">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-extrabold text-slate-900">#{{ order.id }}</span>
                                <span class="text-[10px] text-slate-400 font-medium">Jam: {{ new Date(order.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">{{ order.user?.nama || 'Pelanggan' }}</p>
                                <p class="text-[11px] text-slate-500 line-clamp-2 mt-0.5">📍 {{ order.alamat_pengiriman }}</p>
                            </div>
                            <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-100 space-y-1">
                                <div v-for="item in order.items" :key="item.id" class="flex items-center justify-between text-xs text-slate-700">
                                    <span class="font-medium truncate max-w-[130px]">{{ item.menu?.nama || 'Menu' }}</span>
                                    <span class="font-extrabold text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded text-[10px]">&times; {{ item.jumlah }}</span>
                                </div>
                            </div>
                            <button @click="updateStatus(order.id, 'dimasak')" class="w-full py-2 px-3 text-white text-xs font-bold rounded-xl shadow-sm transition bg-indigo-600 hover:bg-indigo-700">
                                Mulai Masak &rarr;
                            </button>
                        </div>

                        <div v-if="counts.dikonfirmasi === 0" class="py-8 text-center text-xs text-slate-400">Tidak ada antrean masak</div>
                    </div>
                </div>

                <!-- 2. Proses Masak -->
                <div class="bg-slate-100/70 p-4 rounded-2xl border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                        <span class="text-xs font-bold text-purple-900 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-purple-500 animate-pulse"></span> 2. Proses Masak
                        </span>
                        <span class="text-[11px] font-bold bg-purple-100 text-purple-700 px-2 py-0.5 rounded-full">{{ counts.dimasak }}</span>
                    </div>

                    <div class="space-y-3 min-h-[250px]">
                        <div v-for="order in orders.filter(o => o.status === 'dimasak')" :key="order.id" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-3 hover:border-amber-300 transition">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-extrabold text-slate-900">#{{ order.id }}</span>
                                <span class="text-[10px] text-slate-400 font-medium">Jam: {{ new Date(order.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) }}</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">{{ order.user?.nama || 'Pelanggan' }}</p>
                                <p class="text-[11px] text-slate-500 line-clamp-2 mt-0.5">📍 {{ order.alamat_pengiriman }}</p>
                            </div>
                            <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-100 space-y-1">
                                <div v-for="item in order.items" :key="item.id" class="flex items-center justify-between text-xs text-slate-700">
                                    <span class="font-medium truncate max-w-[130px]">{{ item.menu?.nama || 'Menu' }}</span>
                                    <span class="font-extrabold text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded text-[10px]">&times; {{ item.jumlah }}</span>
                                </div>
                            </div>
                            <button @click="updateStatus(order.id, 'siap')" class="w-full py-2 px-3 text-white text-xs font-bold rounded-xl shadow-sm transition bg-purple-600 hover:bg-purple-700">
                                Selesai Masak (Siap) &rarr;
                            </button>
                        </div>

                        <div v-if="counts.dimasak === 0" class="py-8 text-center text-xs text-slate-400">Tidak ada yang sedang dimasak</div>
                    </div>
                </div>

                <!-- 3. Siap & Dalam Antar -->
                <div class="bg-slate-100/70 p-4 rounded-2xl border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                        <span class="text-xs font-bold text-cyan-900 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-cyan-500"></span> 3. Siap & Antar
                        </span>
                        <span class="text-[11px] font-bold bg-cyan-100 text-cyan-700 px-2 py-0.5 rounded-full">{{ counts.siap + counts.diantar }}</span>
                    </div>

                    <div class="space-y-3 min-h-[250px]">
                        <!-- Siap Diantar -->
                        <div v-for="order in orders.filter(o => o.status === 'siap')" :key="order.id" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-3 hover:border-amber-300 transition">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-extrabold text-slate-900">#{{ order.id }}</span>
                                <span class="text-[10px] text-cyan-700 bg-cyan-50 px-2 py-0.5 rounded font-bold">Siap</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">{{ order.user?.nama || 'Pelanggan' }}</p>
                                <p class="text-[11px] text-slate-500 line-clamp-2 mt-0.5">📍 {{ order.alamat_pengiriman }}</p>
                            </div>
                            <button @click="updateStatus(order.id, 'diantar')" class="w-full py-2 px-3 text-white text-xs font-bold rounded-xl shadow-sm transition bg-cyan-600 hover:bg-cyan-700">
                                Kirim / Berangkat &rarr;
                            </button>
                        </div>

                        <!-- Dalam Antar -->
                        <div v-for="order in orders.filter(o => o.status === 'diantar')" :key="order.id" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm space-y-3 hover:border-amber-300 transition">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-extrabold text-slate-900">#{{ order.id }}</span>
                                <span class="text-[10px] text-orange-700 bg-orange-50 px-2 py-0.5 rounded font-bold">Diantar</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-800">{{ order.user?.nama || 'Pelanggan' }}</p>
                                <p class="text-[11px] text-slate-500 line-clamp-2 mt-0.5">📍 {{ order.alamat_pengiriman }}</p>
                            </div>
                            <button @click="updateStatus(order.id, 'selesai')" class="w-full py-2 px-3 text-white text-xs font-bold rounded-xl shadow-sm transition bg-emerald-600 hover:bg-emerald-700">
                                Tandai Sampai (Selesai) &check;
                            </button>
                        </div>

                        <div v-if="counts.siap + counts.diantar === 0" class="py-8 text-center text-xs text-slate-400">Tidak ada antrean kirim</div>
                    </div>
                </div>

                <!-- 4. Selesai -->
                <div class="bg-slate-100/70 p-4 rounded-2xl border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                        <span class="text-xs font-bold text-emerald-900 flex items-center gap-1.5">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> 4. Selesai
                        </span>
                        <span class="text-[11px] font-bold bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full">{{ counts.selesai }}</span>
                    </div>

                    <div class="space-y-3 min-h-[250px]">
                        <div v-for="order in orders.filter(o => o.status === 'selesai')" :key="order.id" class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm opacity-85">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-extrabold text-slate-900 text-xs">#{{ order.id }} - {{ order.user?.nama || 'Pelanggan' }}</span>
                                <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">Selesai</span>
                            </div>
                            <p class="text-[11px] text-slate-500 truncate">📍 {{ order.alamat_pengiriman }}</p>
                        </div>

                        <div v-if="counts.selesai === 0" class="py-8 text-center text-xs text-slate-400">Belum ada pesanan selesai hari ini</div>
                    </div>
                </div>
            </div>

            <!-- TABLE VIEW -->
            <div v-else class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 font-semibold uppercase text-[10px] border-b border-slate-200">
                                <th class="py-3 px-4">Order</th>
                                <th class="py-3 px-4">Pemesan & Lokasi</th>
                                <th class="py-3 px-4">Menu & Jumlah</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Ubah Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="order in orders" :key="order.id" class="hover:bg-slate-50">
                                <td class="py-3.5 px-4 font-bold text-slate-900">#{{ order.id }}</td>
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-slate-800">{{ order.user?.nama || 'Pelanggan' }}</p>
                                    <p class="text-[11px] text-slate-500 truncate max-w-xs">{{ order.alamat_pengiriman }}</p>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div v-for="item in order.items" :key="item.id">
                                        {{ item.menu?.nama || 'Menu' }} &times; <strong>{{ item.jumlah }}</strong>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase"
                                          :class="order.status === 'dimasak' ? 'bg-purple-100 text-purple-800' : (order.status === 'siap' ? 'bg-cyan-100 text-cyan-800' : (order.status === 'diantar' ? 'bg-orange-100 text-orange-800' : (order.status === 'selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-indigo-100 text-indigo-800')))">
                                        {{ order.status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-right">
                                    <select :value="order.status" @change="updateStatus(order.id, $event.target.value)" class="rounded-lg border-slate-200 text-xs py-1 px-2 bg-slate-50">
                                        <option value="dikonfirmasi">Dikonfirmasi</option>
                                        <option value="dimasak">Dimasak</option>
                                        <option value="siap">Siap Diantar</option>
                                        <option value="diantar">Diantar</option>
                                        <option value="selesai">Selesai</option>
                                    </select>
                                </td>
                            </tr>
                            <tr v-if="orders.length === 0">
                                <td colspan="5" class="py-8 text-center text-slate-400">Tidak ada pesanan untuk tanggal {{ selectedTanggal }}.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
