<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({
    categories: Array,
    featuredMenus: Array,
});

const page = usePage();
const user = page.props.auth?.user;

const formatRupiah = (num) => {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num ?? 0);
};
</script>

<template>
    <AppLayout title="Beranda" page-title="Katering Rasa Nusantara" page-subtitle="Layanan katering terjadwal untuk acara kantor, syukuran, dan harian">
        <div class="space-y-12">
            <!-- Hero -->
            <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-amber-600 via-amber-500 to-orange-600 p-8 sm:p-12 text-white shadow-lg shadow-amber-500/20">
                <div class="relative z-10 max-w-2xl space-y-4">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/20 backdrop-blur">
                        Katering Berbasis Jadwal & Kuota Terjamin
                    </span>
                    <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                        Sajian Nusantara Segar, Tepat Waktu di Setiap Acara
                    </h1>
                    <p class="text-sm sm:text-base text-amber-50/95 leading-relaxed">
                        Pesan Nasi Box, Tumpeng, Prasmanan, hingga Snack Box dengan jadwal kirim pilihan Anda. Bahan baku segar setiap hari dan kuota dapur terjaga.
                    </p>
                    <div class="pt-2 flex flex-wrap gap-3">
                        <Link href="/katalog" class="px-5 py-3 bg-white text-slate-900 hover:bg-amber-50 text-xs sm:text-sm font-bold rounded-xl shadow-md transition">
                            Jelajahi Katalog Menu
                        </Link>
                        <Link v-if="user?.role === 'pelanggan'" href="/orders/create" class="px-5 py-3 bg-slate-900/25 hover:bg-slate-900/35 text-white text-xs sm:text-sm font-bold rounded-xl backdrop-blur transition">
                            Pesan Sekarang
                        </Link>
                        <Link v-else-if="!user" href="/register" class="px-5 py-3 bg-slate-900/25 hover:bg-slate-900/35 text-white text-xs sm:text-sm font-bold rounded-xl backdrop-blur transition">
                            Daftar Pelanggan
                        </Link>
                    </div>
                </div>
                <div class="absolute -right-14 -bottom-14 w-80 h-80 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
            </section>

            <!-- Keunggulan -->
            <section class="space-y-4">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Mengapa Memilih Rasa Nusantara?</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Standar kualitas dapur profesional untuk menjaga kelezatan setiap porsi</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center font-bold">1</div>
                        <h3 class="text-sm font-bold text-slate-900">Bahan Baku Segar Harian</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Belanja bahan baku disesuaikan dengan jadwal masak terkonfirmasi agar selalu segar.</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center font-bold">2</div>
                        <h3 class="text-sm font-bold text-slate-900">Kuota Harian Terkendali</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Cek ketersediaan tanggal pengiriman secara real-time sebelum checkout.</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold">3</div>
                        <h3 class="text-sm font-bold text-slate-900">Pelacakan Transparan</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">Pantau status dari verifikasi bayar, dimasak, siap, diantar hingga selesai.</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                        <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center font-bold">4</div>
                        <h3 class="text-sm font-bold text-slate-900">Pilihan Paket Lengkap</h3>
                        <p class="text-xs text-slate-500 leading-relaxed">8 kategori mulai dari Nasi Box, Tumpeng, Prasmanan, hingga Kue Tradisional.</p>
                    </div>
                </div>
            </section>

            <!-- Kategori Pilihan -->
            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-900">Kategori Menu</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">Pilih kategori hidangan sesuai kebutuhan acara Anda</p>
                    </div>
                    <Link href="/katalog" class="text-xs font-bold text-amber-600 hover:text-amber-700">Lihat Katalog &rarr;</Link>
                </div>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <Link
                        v-for="cat in categories"
                        :key="cat.id"
                        :href="`/katalog?category_id=${cat.id}`"
                        class="bg-white p-4 rounded-2xl border border-slate-200 hover:border-amber-300 shadow-sm hover:shadow-md transition flex flex-col gap-2"
                    >
                        <div class="h-24 rounded-xl overflow-hidden bg-slate-100">
                            <img v-if="cat.foto_url || cat.foto" :src="cat.foto_url || `/storage/${cat.foto}`" :alt="cat.nama" class="w-full h-full object-cover" />
                        </div>
                        <p class="text-sm font-bold text-slate-900">{{ cat.nama }}</p>
                        <span class="text-[11px] text-slate-500">{{ cat.menus_count ?? 0 }} menu tersedia</span>
                    </Link>
                </div>
            </section>

            <!-- Menu Unggulan -->
            <section class="space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-900">Menu Unggulan</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">Hidangan favorit pelanggan untuk berbagai acara</p>
                    </div>
                    <Link href="/katalog" class="text-xs font-bold text-amber-600 hover:text-amber-700">Semua Menu &rarr;</Link>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <Link
                        v-for="menu in featuredMenus"
                        :key="menu.id"
                        :href="`/katalog/${menu.id}`"
                        class="group bg-white rounded-2xl border border-slate-200 hover:border-amber-300 shadow-sm hover:shadow-md transition overflow-hidden flex flex-col"
                    >
                        <div class="relative h-40 bg-slate-100 overflow-hidden">
                            <img v-if="menu.foto_url || menu.foto" :src="menu.foto_url || `/storage/${menu.foto}`" :alt="menu.nama" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" />
                            <span class="absolute top-3 left-3 bg-white/90 text-slate-800 text-[10px] font-bold px-2.5 py-1 rounded-full">
                                {{ menu.category?.nama }}
                            </span>
                        </div>
                        <div class="p-4 flex flex-col flex-1">
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-amber-600 transition">{{ menu.nama }}</h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2 flex-1">{{ menu.deskripsi }}</p>
                            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between">
                                <span class="text-sm font-extrabold text-amber-600">{{ formatRupiah(menu.harga) }}</span>
                                <span class="text-[11px] text-slate-400">Min. {{ menu.min_porsi }} porsi</span>
                            </div>
                        </div>
                    </Link>
                </div>
            </section>

            <!-- Cara Pesan -->
            <section class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5">
                <div>
                    <h2 class="text-xl font-extrabold text-slate-900">Cara Pemesanan</h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1">Empat langkah mudah memesan katering terjadwal</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1.5">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold">Langkah 1</span>
                        <p class="font-bold text-slate-900 text-sm">Pilih Menu & Tanggal</p>
                        <p class="text-slate-500">Pilih menu di katalog lalu tentukan tanggal pengiriman yang kuotanya masih tersedia.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1.5">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold">Langkah 2</span>
                        <p class="font-bold text-slate-900 text-sm">Checkout Pesanan</p>
                        <p class="text-slate-500">Isi alamat pengiriman dan catatan, lalu dapatkan kode invoice pesanan Anda.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1.5">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold">Langkah 3</span>
                        <p class="font-bold text-slate-900 text-sm">Unggah Bukti Bayar</p>
                        <p class="text-slate-500">Lakukan simulasi transfer dan unggah bukti bayar agar diverifikasi admin.</p>
                    </div>
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-1.5">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-bold">Langkah 4</span>
                        <p class="font-bold text-slate-900 text-sm">Dimasak & Diantar</p>
                        <p class="text-slate-500">Tim dapur menyiapkan pesanan sesuai tanggal kirim dan mencetak struk lunas.</p>
                    </div>
                </div>
            </section>

            <!-- Kontak -->
            <section class="bg-slate-900 text-white rounded-3xl p-6 sm:p-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <h2 class="text-lg font-extrabold">Hubungi Kami</h2>
                    <p class="text-xs text-slate-300 mt-1">Konsultasikan kebutuhan katering acara besar atau harian Anda.</p>
                </div>
                <div class="text-xs space-y-1">
                    <p class="font-bold text-amber-400 uppercase tracking-wider">Alamat Dapur</p>
                    <p class="text-slate-200">Jl. Raya Nusantara No. 88, Gresik, Jawa Timur</p>
                    <p class="text-slate-400">Buka Setiap Hari: 06.00 - 20.00 WIB</p>
                </div>
                <div class="text-xs space-y-1">
                    <p class="font-bold text-amber-400 uppercase tracking-wider">Kontak Layanan</p>
                    <p class="text-slate-200">WhatsApp: 0812-3456-7890 (Simulasi)</p>
                    <p class="text-slate-200">Email: halo@rasanusantara.test</p>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
