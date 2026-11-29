@extends('layouts.app')

@section('title', 'Buat Pesanan Katering Baru - Rasa Nusantara')
@section('page_title', 'Form Pemesanan Katering')
@section('page_subtitle', 'Tentukan tanggal pengantaran dan pilih menu katering yang Anda inginkan')

@section('content')
<div class="max-w-5xl mx-auto" x-data="{
    cart: [],
    menus: @js($menus),
    tanggalKirim: '{{ old('tanggal_kirim', now()->addDay()->toDateString()) }}',
    alamatPengiriman: '{{ old('alamat_pengiriman', auth()->user()->alamat ?? '') }}',
    
    addToCart(menu) {
        let existing = this.cart.find(i => i.id === menu.id);
        if (existing) {
            if (existing.jumlah < menu.stok) {
                existing.jumlah++;
            } else {
                alert('Jumlah pesanan sudah mencapai stok maksimal (' + menu.stok + ').');
            }
        } else {
            this.cart.push({
                id: menu.id,
                nama: menu.nama,
                harga: parseFloat(menu.harga),
                stok: menu.stok,
                jumlah: 1
            });
        }
    },
    
    updateJumlah(menuId, delta) {
        let item = this.cart.find(i => i.id === menuId);
        if (!item) return;
        
        let newQty = item.jumlah + delta;
        if (newQty <= 0) {
            this.removeFromCart(menuId);
        } else if (newQty > item.stok) {
            alert('Stok maksimal hanya ' + item.stok);
        } else {
            item.jumlah = newQty;
        }
    },
    
    removeFromCart(menuId) {
        this.cart = this.cart.filter(i => i.id !== menuId);
    },
    
    getTotalHarga() {
        return this.cart.reduce((sum, item) => sum + (item.harga * item.jumlah), 0);
    },
    
    formatRupiah(num) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(num);
    }
}">

    <form method="POST" action="{{ route('orders.store') }}">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Left Column: Menu Selection -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Info Section -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
                    <h2 class="text-sm font-bold text-slate-900 mb-1">Pilih Hidangan Katering</h2>
                    <p class="text-xs text-slate-500 mb-4">Klik tombol tambah pada menu yang ingin Anda sertakan ke dalam pesanan.</p>

                    <!-- List Available Menus -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 max-h-[500px] overflow-y-auto pr-1">
                        @forelse($menus as $menu)
                            <div class="p-3 rounded-xl border border-slate-200 hover:border-amber-300 transition flex items-center justify-between gap-3 bg-slate-50/50 hover:bg-white">
                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-slate-900 truncate">{{ $menu->nama }}</p>
                                    <p class="text-[11px] font-semibold text-amber-600 mt-0.5">
                                        Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                    </p>
                                    <span class="text-[10px] text-slate-400">Tersedia: {{ $menu->stok }} porsi</span>
                                </div>
                                <button type="button" 
                                        @click="addToCart({{ json_encode($menu) }})"
                                        class="px-3 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-lg shadow-sm transition shrink-0">
                                    + Tambah
                                </button>
                            </div>
                        @empty
                            <div class="col-span-full py-8 text-center text-xs text-slate-400">
                                Maaf, saat ini belum ada stok menu yang tersedia untuk dipesan.
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Detail Pengiriman -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                    <h2 class="text-sm font-bold text-slate-900">Jadwal & Lokasi Pengantaran</h2>

                    <div>
                        <label for="tanggal_kirim" class="block text-xs font-semibold text-slate-700 mb-1">
                            Tanggal Pengantaran Katering <span class="text-rose-500">*</span>
                        </label>
                        <input id="tanggal_kirim" 
                               type="date" 
                               name="tanggal_kirim" 
                               x-model="tanggalKirim"
                               min="{{ now()->addDay()->toDateString() }}" 
                               required 
                               class="block w-full sm:w-64 rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                        <p class="text-[11px] text-slate-400 mt-1">Pemesanan minimal dilakukan H-1 sebelum tanggal pengantaran.</p>
                    </div>

                    <div>
                        <label for="alamat_pengiriman" class="block text-xs font-semibold text-slate-700 mb-1">
                            Alamat Lengkap Pengiriman <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="alamat_pengiriman" 
                                  name="alamat_pengiriman" 
                                  rows="3" 
                                  x-model="alamatPengiriman"
                                  required 
                                  placeholder="Nama jalan, nomor gedung/rumah, kantor/lantai, nomor HP penerima" 
                                  class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition p-3"></textarea>
                    </div>
                </div>

            </div>

            <!-- Right Column: Cart Summary & Checkout -->
            <div class="space-y-6">
                
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm sticky top-24">
                    <h2 class="text-sm font-bold text-slate-900 pb-3 border-b border-slate-100 flex items-center justify-between">
                        <span>Ringkasan Pesanan</span>
                        <span class="text-xs px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold" x-text="cart.length + ' Item'"></span>
                    </h2>

                    <!-- Cart Item List -->
                    <div class="py-4 space-y-3 max-h-[320px] overflow-y-auto">
                        <template x-if="cart.length === 0">
                            <div class="py-8 text-center text-xs text-slate-400">
                                <svg class="w-8 h-8 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                Keranjang masih kosong.<br>Silakan pilih menu di sebelah kiri.
                            </div>
                        </template>

                        <template x-for="(item, index) in cart" :key="item.id">
                            <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-slate-50 border border-slate-100">
                                <!-- Hidden form inputs for backend OrderController -->
                                <input type="hidden" :name="'items[' + index + '][menu_id]'" :value="item.id">
                                <input type="hidden" :name="'items[' + index + '][jumlah]'" :value="item.jumlah">

                                <div class="min-w-0 flex-1">
                                    <p class="text-xs font-bold text-slate-800 truncate" x-text="item.nama"></p>
                                    <p class="text-[11px] text-amber-600 font-semibold" x-text="formatRupiah(item.harga * item.jumlah)"></p>
                                </div>

                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button" 
                                            @click="updateJumlah(item.id, -1)" 
                                            class="w-6 h-6 rounded-md bg-white border border-slate-200 flex items-center justify-center text-xs text-slate-600 hover:bg-slate-100">
                                        -
                                    </button>
                                    <span class="text-xs font-bold text-slate-800 w-6 text-center" x-text="item.jumlah"></span>
                                    <button type="button" 
                                            @click="updateJumlah(item.id, 1)" 
                                            class="w-6 h-6 rounded-md bg-white border border-slate-200 flex items-center justify-center text-xs text-slate-600 hover:bg-slate-100">
                                        +
                                    </button>
                                    <button type="button" 
                                            @click="removeFromCart(item.id)" 
                                            class="text-rose-500 hover:text-rose-700 ml-1 p-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Total Calculation -->
                    <div class="pt-3 border-t border-slate-100 space-y-2">
                        <div class="flex items-center justify-between text-xs text-slate-600">
                            <span>Subtotal Menu</span>
                            <span class="font-semibold" x-text="formatRupiah(getTotalHarga())"></span>
                        </div>
                        <div class="flex items-center justify-between text-xs text-slate-600">
                            <span>Biaya Pengantaran</span>
                            <span class="font-semibold text-emerald-600">Gratis (Promo)</span>
                        </div>
                        <div class="flex items-center justify-between text-sm font-bold text-slate-900 pt-2 border-t border-slate-100">
                            <span>Total Pembayaran</span>
                            <span class="text-base text-amber-600" x-text="formatRupiah(getTotalHarga())"></span>
                        </div>
                    </div>

                    <!-- Checkout Button -->
                    <div class="mt-5">
                        <button type="submit" 
                                :disabled="cart.length === 0"
                                :class="cart.length === 0 ? 'bg-slate-200 text-slate-400 cursor-not-allowed' : 'bg-gradient-to-r from-amber-500 to-culinary-600 hover:from-amber-600 hover:to-culinary-700 text-white shadow-md shadow-amber-500/20'"
                                class="w-full py-2.5 px-4 text-xs font-bold rounded-xl transition">
                            Konfirmasi & Buat Pesanan
                        </button>
                        <p class="text-[11px] text-center text-slate-400 mt-2">
                            Setelah dibuat, Anda dapat mengunggah bukti transfer pembayaran.
                        </p>
                    </div>

                </div>

            </div>

        </div>
    </form>

</div>
@endsection
