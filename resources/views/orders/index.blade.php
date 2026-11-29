@extends('layouts.app')

@section('title', 'Riwayat Pesanan Saya - Rasa Nusantara')
@section('page_title', 'Pesanan Saya')
@section('page_subtitle', 'Pantau status pemesanan, verifikasi pembayaran, proses masak dan pengantaran katering Anda')

@section('content')
<div class="space-y-6">

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-base font-bold text-slate-900">Daftar Riwayat Pesanan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Semua pesanan katering yang pernah Anda buat</p>
        </div>
        <a href="{{ route('orders.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-amber-500 to-culinary-600 hover:from-amber-600 hover:to-culinary-700 text-white text-xs font-semibold rounded-xl shadow-sm shadow-amber-500/25 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Buat Pesanan Baru
        </a>
    </div>

    <!-- Orders Cards List -->
    <div class="space-y-4">
        @forelse($orders as $order)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden hover:border-amber-300 transition">
                
                <!-- Card Header -->
                <div class="p-4 sm:px-6 bg-slate-50/75 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3 text-xs">
                    <div class="flex items-center gap-3">
                        <span class="font-extrabold text-slate-900">Pesanan #{{ $order->id }}</span>
                        <span class="text-slate-400">&bull;</span>
                        <span class="text-slate-500">
                            Dipesan: {{ $order->created_at->format('d M Y, H:i') }}
                        </span>
                        <span class="text-slate-400">&bull;</span>
                        <span class="font-semibold text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded-full border border-amber-200">
                            Kirim: {{ $order->tanggal_kirim->format('d M Y') }}
                        </span>
                    </div>

                    <!-- Status Badge -->
                    @php
                        $statusColors = match($order->status) {
                            'menunggu_pembayaran' => 'bg-amber-50 text-amber-800 border-amber-200',
                            'menunggu_verifikasi' => 'bg-blue-50 text-blue-800 border-blue-200',
                            'dikonfirmasi'        => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                            'dimasak'             => 'bg-purple-50 text-purple-800 border-purple-200',
                            'siap'                => 'bg-cyan-50 text-cyan-800 border-cyan-200',
                            'diantar'             => 'bg-orange-50 text-orange-800 border-orange-200',
                            'selesai'             => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                            'ditolak', 'dibatalkan' => 'bg-rose-50 text-rose-800 border-rose-200',
                            default               => 'bg-slate-100 text-slate-800 border-slate-200',
                        };
                        $statusLabels = [
                            'menunggu_pembayaran' => 'Menunggu Pembayaran',
                            'menunggu_verifikasi' => 'Verifikasi Pembayaran',
                            'dikonfirmasi'        => 'Pesanan Dikonfirmasi',
                            'dimasak'             => 'Sedang Dimasak di Dapur',
                            'siap'                => 'Siap Diantar',
                            'diantar'             => 'Dalam Pengantaran',
                            'selesai'             => 'Pesanan Selesai',
                            'ditolak'             => 'Ditolak',
                            'dibatalkan'          => 'Dibatalkan',
                        ];
                    @endphp
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-bold border {{ $statusColors }}">
                        {{ $statusLabels[$order->status] ?? ucfirst(str_replace('_', ' ', $order->status)) }}
                    </span>
                </div>

                <!-- Card Body -->
                <div class="p-5 sm:px-6 flex flex-col md:flex-row md:items-center justify-between gap-6">
                    
                    <!-- Items Preview -->
                    <div class="space-y-2 flex-1">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Rincian Menu</p>
                        <div class="space-y-1">
                            @foreach($order->items as $item)
                                <div class="flex items-center justify-between text-xs text-slate-700">
                                    <span>
                                        <strong class="text-slate-900">{{ $item->menu->nama ?? 'Menu' }}</strong> 
                                        &times; {{ $item->jumlah }} porsi
                                    </span>
                                    <span class="text-slate-500 font-medium">
                                        Rp {{ number_format($item->harga_satuan * $item->jumlah, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>

                        <p class="text-xs text-slate-500 pt-2 border-t border-slate-100 flex items-start gap-1">
                            <svg class="w-3.5 h-3.5 text-slate-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="truncate">{{ $order->alamat_pengiriman }}</span>
                        </p>
                    </div>

                    <!-- Total & Action Buttons -->
                    <div class="flex flex-col sm:flex-row md:flex-col items-start sm:items-center md:items-end justify-between gap-3 shrink-0 pt-4 md:pt-0 border-t md:border-t-0 border-slate-100">
                        <div class="text-left md:text-right">
                            <span class="text-[10px] uppercase font-bold text-slate-400">Total Tagihan</span>
                            <p class="text-base font-extrabold text-amber-600">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('orders.show', $order) }}" 
                               class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                                Detail Pesanan
                            </a>

                            @if(in_array($order->status, ['menunggu_pembayaran', 'menunggu_verifikasi']))
                                <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan #{{ $order->id }}?')">
                                    @csrf
                                    <button type="submit" 
                                            class="px-3 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-semibold rounded-xl border border-rose-200 transition">
                                        Batalkan
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                </div>

            </div>
        @empty
            <div class="py-16 text-center bg-white rounded-3xl border border-slate-200 p-6">
                <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <h4 class="text-sm font-bold text-slate-800">Belum Ada Pesanan</h4>
                <p class="text-xs text-slate-500 mt-1">Anda belum memiliki riwayat pesanan katering saat ini.</p>
                <a href="{{ route('orders.create') }}" class="inline-block mt-4 px-4 py-2 bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold rounded-xl shadow-sm">
                    Buat Pesanan Pertama Anda
                </a>
            </div>
        @endforelse
    </div>

    @if($orders->hasPages())
        <div class="bg-white p-4 rounded-2xl border border-slate-200">
            {{ $orders->links() }}
        </div>
    @endif

</div>
@endsection
