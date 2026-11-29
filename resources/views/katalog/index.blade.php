@extends('layouts.app')

@section('title', 'Katalog Menu Katering - Rasa Nusantara')
@section('page_title', 'Katalog Menu Katering')
@section('page_subtitle', 'Pilihan hidangan lezat dan berkualitas untuk katering harian dan acara spesial Anda')

@section('content')
<div class="space-y-8" x-data="{ 
    selectedCategory: '{{ request('category_id', '') }}',
    calendarOpen: false,
    quotas: [],
    loadingQuotas: false,
    fetchQuotas() {
        this.loadingQuotas = true;
        fetch('{{ route('api.quotas') }}')
            .then(res => res.json())
            .then(data => {
                this.quotas = data.data || [];
                this.loadingQuotas = false;
            })
            .catch(() => { this.loadingQuotas = false; });
    }
}">

    <!-- Hero Banner -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-amber-600 via-amber-500 to-culinary-600 p-8 sm:p-10 text-white shadow-lg shadow-amber-500/20">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-white/20 backdrop-blur-md text-white mb-3">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                </svg>
                Pilihan Terbaik & Bergizi
            </span>
            <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight">Kelezatan Tradisional Nusantara Diantar ke Depan Pintu Anda</h1>
            <p class="mt-3 text-xs sm:text-sm text-amber-50/90 leading-relaxed">
                Nikmati kemudahan pemesanan katering harian terencana. Bahan baku segar setiap hari, dimasak oleh koki berpengalaman, dengan kontrol kuota harian terjamin.
            </p>
            <div class="mt-6 flex flex-wrap items-center gap-3">
                @auth
                    @role('pelanggan')
                        <a href="{{ route('orders.create') }}" 
                           class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-slate-900 hover:bg-amber-50 text-xs font-bold rounded-xl shadow-md transition">
                            <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                            Mulai Pesan Sekarang
                        </a>
                    @endrole
                @else
                    <a href="{{ route('register') }}" 
                       class="inline-flex items-center gap-2 px-5 py-2.5 bg-white text-slate-900 hover:bg-amber-50 text-xs font-bold rounded-xl shadow-md transition">
                        Daftar & Pesan Sekarang
                    </a>
                @endauth

                <!-- Tombol Cek Kuota Harian via API -->
                <button type="button" 
                        @click="calendarOpen = !calendarOpen; if(calendarOpen && quotas.length === 0) fetchQuotas();" 
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-white/20 hover:bg-white/30 text-white text-xs font-semibold rounded-xl backdrop-blur-md transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span x-text="calendarOpen ? 'Tutup Info Kuota' : 'Lihat Ketersediaan Kuota Harian'"></span>
                </button>
            </div>
        </div>
        
        <!-- Decorative subtle pattern -->
        <div class="absolute -right-10 -bottom-10 w-72 h-72 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
    </div>

    <!-- Kalender / Info Ketersediaan Kuota Harian (Live API) -->
    <div x-cloak x-show="calendarOpen" x-transition class="bg-white p-6 rounded-2xl border border-amber-200 shadow-sm">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Ketersediaan Kuota Pesanan Mendatang
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">Informasi kapasitas slot masak & kirim yang masih dapat Anda pesan</p>
            </div>
            <button @click="fetchQuotas()" class="text-xs text-amber-600 hover:text-amber-700 font-semibold flex items-center gap-1">
                <svg class="w-3.5 h-3.5" :class="{ 'animate-spin': loadingQuotas }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                </svg>
                Refresh
            </button>
        </div>

        <template x-if="loadingQuotas">
            <div class="py-8 text-center text-xs text-slate-400">Memuat data kuota harian...</div>
        </template>

        <template x-if="!loadingQuotas && quotas.length === 0">
            <div class="py-6 text-center text-xs text-slate-400">Belum ada data kuota aktif untuk tanggal mendatang.</div>
        </template>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3" x-show="!loadingQuotas && quotas.length > 0">
            <template x-for="q in quotas" :key="q.tanggal">
                <div class="p-3 rounded-xl border text-center transition"
                     :class="q.status === 'tersedia' ? 'border-emerald-200 bg-emerald-50/50' : 'border-rose-200 bg-rose-50/50 opacity-75'">
                    <span class="text-[10px] font-bold uppercase tracking-wider block"
                          :class="q.status === 'tersedia' ? 'text-emerald-700' : 'text-rose-700'"
                          x-text="q.tanggal"></span>
                    <div class="mt-1 text-sm font-extrabold text-slate-800">
                        <span x-text="q.sisa"></span> <span class="text-[10px] font-medium text-slate-500">porsi sisa</span>
                    </div>
                    <span class="inline-block mt-1 text-[9px] font-bold px-2 py-0.5 rounded-full"
                          :class="q.status === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'"
                          x-text="q.status === 'tersedia' ? 'Tersedia' : 'Penuh'"></span>
                </div>
            </template>
        </div>
    </div>

    <!-- Filter Kategori Tabs -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-none">
        <a href="{{ route('katalog.index') }}" 
           class="px-4 py-2 rounded-xl text-xs font-bold transition shrink-0 {{ !request('category_id') ? 'bg-slate-900 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
            Semua Menu ({{ $menus->count() }})
        </a>
        @foreach($categories as $cat)
            <a href="{{ route('katalog.index', ['category_id' => $cat->id]) }}" 
               class="px-4 py-2 rounded-xl text-xs font-bold transition shrink-0 {{ request('category_id') == $cat->id ? 'bg-amber-500 text-white shadow-sm shadow-amber-500/25' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200' }}">
                {{ $cat->nama }}
            </a>
        @endforeach
    </div>

    <!-- Grid Menu Makanan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($menus as $menu)
            <div class="group bg-white rounded-2xl border border-slate-200 hover:border-amber-300 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col overflow-hidden">
                
                <!-- Foto Menu -->
                <div class="relative h-48 w-full bg-slate-100 overflow-hidden">
                    @if($menu->foto)
                        <img src="{{ asset('storage/' . $menu->foto) }}" 
                             alt="{{ $menu->nama }}" 
                             class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <!-- Fallback jika belum upload foto -->
                        <div class="h-full w-full flex flex-col items-center justify-center bg-gradient-to-br from-amber-50 to-orange-100 text-amber-600">
                            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                            </svg>
                            <span class="text-[11px] font-semibold mt-1">Rasa Nusantara</span>
                        </div>
                    @endif

                    <!-- Category Pill -->
                    <span class="absolute top-3 left-3 bg-white/90 backdrop-blur-md text-slate-800 text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm">
                        {{ $menu->category->nama ?? 'Menu' }}
                    </span>

                    <!-- Stock Badge -->
                    <span class="absolute top-3 right-3 text-[10px] font-bold px-2.5 py-1 rounded-full shadow-sm {{ $menu->stok > 0 ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' }}">
                        {{ $menu->stok > 0 ? 'Stok: ' . $menu->stok : 'Habis' }}
                    </span>
                </div>

                <!-- Info Menu -->
                <div class="p-5 flex flex-col flex-1">
                    <h3 class="text-sm font-bold text-slate-900 group-hover:text-amber-600 transition">
                        {{ $menu->nama }}
                    </h3>
                    <p class="text-xs text-slate-500 mt-1 line-clamp-2 leading-relaxed flex-1">
                        {{ $menu->deskripsi ?: 'Hidangan istimewa disiapkan dengan bumbu dan rempah pilihan.' }}
                    </p>

                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-slate-400 block uppercase font-bold tracking-wider">Harga</span>
                            <span class="text-sm font-extrabold text-amber-600">
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </span>
                        </div>

                        @auth
                            @role('pelanggan')
                                @if($menu->stok > 0)
                                    <a href="{{ route('orders.create') }}" 
                                       class="px-3.5 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                                        Pesan
                                    </a>
                                @else
                                    <button disabled class="px-3.5 py-1.5 bg-slate-100 text-slate-400 text-xs font-semibold rounded-xl cursor-not-allowed">
                                        Habis
                                    </button>
                                @endif
                            @endrole
                        @else
                            <a href="{{ route('login') }}" 
                               class="px-3 py-1.5 border border-slate-200 hover:border-amber-400 text-slate-700 hover:text-amber-600 text-xs font-semibold rounded-xl transition">
                                Masuk
                            </a>
                        @endauth
                    </div>
                </div>

            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-white rounded-3xl border border-slate-200">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                <h4 class="text-sm font-bold text-slate-800">Belum Ada Menu</h4>
                <p class="text-xs text-slate-500 mt-1">Menu untuk kategori ini belum tersedia atau sedang disiapkan oleh admin.</p>
            </div>
        @endforelse
    </div>

</div>
@endsection
