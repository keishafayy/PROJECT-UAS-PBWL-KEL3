@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran Pesanan - Admin Katering')
@section('page_title', 'Verifikasi Pesanan Masuk')
@section('page_subtitle', 'Tinjau bukti transfer pembayaran dari pelanggan dan konfirmasi pesanan agar dapat diproses dapur')

@section('content')
<div class="space-y-6" x-data="{
    proofModalOpen: false,
    rejectModalOpen: false,
    activeOrder: null,
    proofUrl: '',
    rejectActionUrl: '',
    
    viewProof(orderId, url) {
        this.activeOrder = orderId;
        this.proofUrl = url;
        this.proofModalOpen = true;
    },
    
    openRejectModal(orderId, actionUrl) {
        this.activeOrder = orderId;
        this.rejectActionUrl = actionUrl;
        this.rejectModalOpen = true;
    }
}">

    <!-- Header Stats Card -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-slate-900">Daftar Semua Pesanan Pelanggan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Periksa keabsahan transfer sebelum pesanan dijadwalkan ke dapur</p>
        </div>
        <div class="flex items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-blue-50 text-blue-800 text-xs font-bold border border-blue-200">
                <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                {{ $orders->where('status', 'menunggu_verifikasi')->count() }} Butuh Verifikasi Segera
            </span>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase text-[10px]">
                        <th class="py-3.5 px-4 sm:px-6">Pesanan & Pemesan</th>
                        <th class="py-3.5 px-4">Tgl Kirim & Menu</th>
                        <th class="py-3.5 px-4 text-right">Total Tagihan</th>
                        <th class="py-3.5 px-4 text-center">Bukti Bayar</th>
                        <th class="py-3.5 px-4">Status Pesanan</th>
                        <th class="py-3.5 px-4 sm:px-6 text-right">Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-slate-50 transition">
                            <!-- Pesanan & User -->
                            <td class="py-4 px-4 sm:px-6">
                                <div class="font-extrabold text-slate-900 text-xs">#{{ $order->id }}</div>
                                <p class="text-xs font-semibold text-slate-800 mt-0.5">{{ $order->user->nama ?? 'Pelanggan' }}</p>
                                <p class="text-[11px] text-slate-400">{{ $order->user->email ?? '-' }}</p>
                            </td>

                            <!-- Tanggal Kirim & Menu -->
                            <td class="py-4 px-4">
                                <span class="font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded text-[11px] border border-amber-200">
                                    {{ $order->tanggal_kirim->format('d M Y') }}
                                </span>
                                <div class="mt-1 text-[11px] text-slate-600 line-clamp-2 max-w-xs">
                                    @foreach($order->items as $item)
                                        <span>{{ $item->menu->nama ?? 'Menu' }} ({{ $item->jumlah }}x)</span>@if(!$loop->last), @endif
                                    @endforeach
                                </div>
                            </td>

                            <!-- Total -->
                            <td class="py-4 px-4 text-right font-extrabold text-amber-600 text-xs">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>

                            <!-- Bukti Bayar Preview -->
                            <td class="py-4 px-4 text-center">
                                @if($order->payment && $order->payment->bukti_bayar)
                                    <button type="button" 
                                            @click="viewProof({{ $order->id }}, '{{ asset('storage/' . $order->payment->bukti_bayar) }}')"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-amber-100 text-slate-700 hover:text-amber-800 text-[11px] font-semibold transition border border-slate-200">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        Lihat Bukti
                                    </button>
                                @else
                                    <span class="text-[11px] text-slate-400 italic">Belum unggah</span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="py-4 px-4">
                                @php
                                    $badge = match($order->status) {
                                        'menunggu_verifikasi' => 'bg-blue-50 text-blue-800 border-blue-200',
                                        'dikonfirmasi'        => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                                        'dimasak'             => 'bg-purple-50 text-purple-800 border-purple-200',
                                        'siap'                => 'bg-cyan-50 text-cyan-800 border-cyan-200',
                                        'diantar'             => 'bg-orange-50 text-orange-800 border-orange-200',
                                        'selesai'             => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                        'ditolak', 'dibatalkan' => 'bg-rose-50 text-rose-800 border-rose-200',
                                        default               => 'bg-amber-50 text-amber-800 border-amber-200',
                                    };
                                @endphp
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase border {{ $badge }}">
                                    {{ str_replace('_', ' ', $order->status) }}
                                </span>
                            </td>

                            <!-- Aksi Verifikasi -->
                            <td class="py-4 px-4 sm:px-6 text-right">
                                @if($order->status === 'menunggu_verifikasi' || ($order->payment && $order->payment->status === 'menunggu'))
                                    <div class="flex items-center justify-end gap-1.5">
                                        <!-- Tombol Setuju / Validasi -->
                                        <form method="POST" action="{{ route('admin.orders.verify', $order) }}">
                                            @csrf
                                            <input type="hidden" name="is_valid" value="1">
                                            <button type="submit" 
                                                    class="px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold rounded-lg shadow-sm transition">
                                                Konfirmasi
                                            </button>
                                        </form>

                                        <!-- Tombol Tolak Bukti Bayar -->
                                        <button type="button" 
                                                @click="openRejectModal({{ $order->id }}, '{{ route('admin.orders.verify', $order) }}')"
                                                class="px-2.5 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 text-[11px] font-bold rounded-lg border border-rose-200 transition">
                                            Tolak
                                        </button>
                                    </div>
                                @elseif($order->status === 'dikonfirmasi')
                                    <span class="text-[11px] text-emerald-600 font-semibold">Tervalidasi &bull; Masuk Dapur</span>
                                @else
                                    <span class="text-[11px] text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Belum ada pesanan katering masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 1: PREVIEW BUKTI TRANSFER PEMBAYARAN                     -->
    <!-- ============================================================== -->
    <div x-cloak x-show="proofModalOpen" class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex min-h-screen items-center justify-center p-4 text-center">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="proofModalOpen = false"></div>

            <div class="relative w-full max-w-lg transform overflow-hidden rounded-2xl bg-white p-6 text-left shadow-2xl transition-all border border-slate-200">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100 mb-4">
                    <h3 class="text-sm font-bold text-slate-900">Bukti Pembayaran Pesanan #<span x-text="activeOrder"></span></h3>
                    <button type="button" @click="proofModalOpen = false" class="text-slate-400 hover:text-slate-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="rounded-xl overflow-hidden bg-slate-100 border border-slate-200 mb-4 max-h-[420px] flex items-center justify-center">
                    <img :src="proofUrl" alt="Struk Transfer" class="max-h-[420px] w-auto object-contain">
                </div>

                <div class="flex justify-end">
                    <button type="button" @click="proofModalOpen = false" class="px-4 py-2 bg-slate-800 text-white rounded-xl text-xs font-semibold">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 2: TOLAK PEMBAYARAN DENGAN CATATAN                       -->
    <!-- ============================================================== -->
    <div x-cloak x-show="rejectModalOpen" class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex min-h-screen items-center justify-center p-4 text-center">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="rejectModalOpen = false"></div>

            <div class="relative w-full max-w-md transform overflow-hidden rounded-2xl bg-white p-6 text-left shadow-2xl transition-all border border-slate-200">
                <h3 class="text-base font-bold text-rose-800">Tolak Pembayaran Pesanan #<span x-text="activeOrder"></span></h3>
                <p class="text-xs text-slate-500 mt-1">Berikan alasan atau catatan agar pelanggan dapat mengunggah bukti yang benar.</p>

                <form :action="rejectActionUrl" method="POST" class="mt-4 space-y-4">
                    @csrf
                    <input type="hidden" name="is_valid" value="0">

                    <div>
                        <label for="catatan_admin" class="block text-xs font-semibold text-slate-700 mb-1">
                            Alasan Penolakan / Catatan Admin
                        </label>
                        <textarea id="catatan_admin" 
                                  name="catatan_admin" 
                                  rows="3" 
                                  required
                                  placeholder="Contoh: Nominal transfer kurang, foto struk buram / tidak terbaca, dll." 
                                  class="block w-full rounded-xl border-slate-200 text-xs focus:border-rose-500 focus:ring-rose-500 bg-slate-50 p-3"></textarea>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="rejectModalOpen = false" class="px-4 py-2 border border-slate-200 text-xs font-semibold rounded-xl text-slate-700 hover:bg-slate-100">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl">
                            Tolak Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
