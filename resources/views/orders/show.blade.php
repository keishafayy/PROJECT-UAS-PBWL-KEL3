@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $order->id . ' - Rasa Nusantara')
@section('page_title', 'Detail Pesanan #' . $order->id)
@section('page_subtitle', 'Informasi lengkap rincian pesanan, pembayaran, dan pelacakan pengiriman')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    status: '{{ $order->status }}',
    paymentStatus: '{{ $order->payment?->status }}',
    pollStatus() {
        fetch('{{ route('api.orders.status', $order) }}')
            .then(res => res.json())
            .then(data => {
                if (data.status && data.status !== this.status) {
                    this.status = data.status;
                }
            })
            .catch(() => {});
    }
}" x-init="setInterval(() => pollStatus(), 10000)">

    <!-- Top Status Banner & Progress Tracker -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Status Saat Ini</span>
                <h2 class="text-xl font-extrabold text-slate-900 mt-0.5">
                    Pesanan #{{ $order->id }}
                </h2>
            </div>

            @php
                $statusColors = match($order->status) {
                    'menunggu_pembayaran' => 'bg-amber-100 text-amber-800 border-amber-300',
                    'menunggu_verifikasi' => 'bg-blue-100 text-blue-800 border-blue-300',
                    'dikonfirmasi'        => 'bg-indigo-100 text-indigo-800 border-indigo-300',
                    'dimasak'             => 'bg-purple-100 text-purple-800 border-purple-300',
                    'siap'                => 'bg-cyan-100 text-cyan-800 border-cyan-300',
                    'diantar'             => 'bg-orange-100 text-orange-800 border-orange-300',
                    'selesai'             => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                    default               => 'bg-rose-100 text-rose-800 border-rose-300',
                };
            @endphp
            <span class="px-3.5 py-1.5 rounded-full text-xs font-bold border {{ $statusColors }}">
                {{ strtoupper(str_replace('_', ' ', $order->status)) }}
            </span>
        </div>

        <!-- Step Progress Visualizer -->
        @if(!in_array($order->status, ['ditolak', 'dibatalkan']))
            @php
                $steps = [
                    'menunggu_pembayaran' => 1,
                    'menunggu_verifikasi' => 2,
                    'dikonfirmasi'        => 3,
                    'dimasak'             => 4,
                    'siap'                => 5,
                    'diantar'             => 5,
                    'selesai'             => 6,
                ];
                $currentStep = $steps[$order->status] ?? 1;
            @endphp
            <div class="pt-2">
                <div class="grid grid-cols-2 sm:grid-cols-6 gap-2 text-center text-[11px] font-medium">
                    <div class="p-2 rounded-xl {{ $currentStep >= 1 ? 'bg-amber-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400' }}">
                        1. Pesan
                    </div>
                    <div class="p-2 rounded-xl {{ $currentStep >= 2 ? 'bg-amber-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400' }}">
                        2. Verifikasi
                    </div>
                    <div class="p-2 rounded-xl {{ $currentStep >= 3 ? 'bg-amber-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400' }}">
                        3. Dikonfirmasi
                    </div>
                    <div class="p-2 rounded-xl {{ $currentStep >= 4 ? 'bg-amber-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400' }}">
                        4. Dimasak
                    </div>
                    <div class="p-2 rounded-xl {{ $currentStep >= 5 ? 'bg-amber-500 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400' }}">
                        5. Diantar
                    </div>
                    <div class="p-2 rounded-xl {{ $currentStep >= 6 ? 'bg-emerald-600 text-white font-bold shadow-sm' : 'bg-slate-100 text-slate-400' }}">
                        6. Selesai
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Section Pembayaran / Upload Bukti Bayar -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
        <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            Informasi Pembayaran
        </h3>

        <!-- Instruksi Transfer Rekening -->
        <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 text-xs text-amber-900 space-y-2">
            <p class="font-bold">Silakan transfer sejumlah <strong>Rp {{ number_format($order->total, 0, ',', '.') }}</strong> ke salah satu rekening resmi berikut:</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                <div class="bg-white p-2.5 rounded-lg border border-amber-200">
                    <span class="text-[10px] text-slate-400 block font-bold">BANK BCA</span>
                    <span class="font-extrabold text-slate-900 text-sm">8830-1928-3011</span>
                    <span class="text-[10px] text-slate-500 block">a.n. Katering Rasa Nusantara</span>
                </div>
                <div class="bg-white p-2.5 rounded-lg border border-amber-200">
                    <span class="text-[10px] text-slate-400 block font-bold">BANK MANDIRI</span>
                    <span class="font-extrabold text-slate-900 text-sm">1370-0019-8273</span>
                    <span class="text-[10px] text-slate-500 block">a.n. Katering Rasa Nusantara</span>
                </div>
            </div>
        </div>

        @if($order->payment)
            <!-- Bukti Bayar yang Sudah Diunggah -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 space-y-3">
                <div class="flex items-center justify-between text-xs">
                    <span class="font-semibold text-slate-700">Status Pembayaran:</span>
                    <span class="font-bold uppercase px-2.5 py-0.5 rounded-full {{ $order->payment->status === 'valid' ? 'bg-emerald-100 text-emerald-800' : ($order->payment->status === 'ditolak' ? 'bg-rose-100 text-rose-800' : 'bg-blue-100 text-blue-800') }}">
                        {{ $order->payment->status }}
                    </span>
                </div>

                @if($order->payment->catatan_admin)
                    <div class="p-2.5 rounded-lg bg-rose-50 border border-rose-200 text-xs text-rose-800">
                        <strong>Catatan Admin:</strong> {{ $order->payment->catatan_admin }}
                    </div>
                @endif

                <div>
                    <span class="text-[11px] text-slate-500 block mb-1">Bukti Transfer:</span>
                    <a href="{{ asset('storage/' . $order->payment->bukti_bayar) }}" target="_blank" class="inline-block group relative rounded-lg overflow-hidden border border-slate-300">
                        <img src="{{ asset('storage/' . $order->payment->bukti_bayar) }}" alt="Bukti Transfer" class="h-32 w-auto object-cover group-hover:opacity-90 transition">
                        <span class="absolute inset-0 flex items-center justify-center bg-black/40 text-white text-[11px] opacity-0 group-hover:opacity-100 transition font-semibold">
                            Klik untuk memperbesar
                        </span>
                    </a>
                </div>
            </div>
        @endif

        <!-- Form Unggah Bukti Bayar (Jika belum bayar atau pembayaran ditolak) -->
        @if(!$order->payment || $order->payment->status === 'ditolak' || $order->status === 'menunggu_pembayaran')
            <form method="POST" action="{{ route('orders.payment', $order) }}" enctype="multipart/form-data" class="space-y-3 pt-2">
                @csrf
                <div>
                    <label for="bukti_bayar" class="block text-xs font-semibold text-slate-700 mb-1">
                        {{ $order->payment ? 'Unggah Ulang Bukti Pembayaran' : 'Unggah Bukti Pembayaran (Foto/Struk Transfer)' }}
                    </label>
                    <input id="bukti_bayar" 
                           type="file" 
                           name="bukti_bayar" 
                           accept="image/*" 
                           required 
                           class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-500 file:text-white hover:file:bg-amber-600 cursor-pointer">
                    <p class="text-[11px] text-slate-400 mt-1">Format gambar: JPG, JPEG, atau PNG (maksimal 2MB).</p>
                </div>

                <button type="submit" class="px-4 py-2 bg-gradient-to-r from-amber-500 to-culinary-600 hover:from-amber-600 hover:to-culinary-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                    Unggah Bukti Transfer
                </button>
            </form>
        @endif
    </div>

    <!-- Rincian Pesanan & Lokasi Pengantaran -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
        <h3 class="text-sm font-bold text-slate-900">Rincian Menu yang Dipesan</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 font-semibold uppercase text-[10px]">
                        <th class="py-2.5">Menu</th>
                        <th class="py-2.5 text-center">Jumlah</th>
                        <th class="py-2.5 text-right">Harga Satuan</th>
                        <th class="py-2.5 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="py-3 font-semibold text-slate-800">
                                {{ $item->menu->nama ?? 'Menu Terhapus' }}
                            </td>
                            <td class="py-3 text-center text-slate-600">
                                {{ $item->jumlah }} porsi
                            </td>
                            <td class="py-3 text-right text-slate-600">
                                Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}
                            </td>
                            <td class="py-3 text-right font-bold text-slate-900">
                                Rp {{ number_format($item->harga_satuan * $item->jumlah, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t-2 border-slate-200 text-sm font-extrabold">
                        <td colspan="3" class="pt-4 text-right text-slate-900">Total Keseluruhan:</td>
                        <td class="pt-4 text-right text-amber-600">
                            Rp {{ number_format($order->total, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
            <div>
                <span class="text-[10px] uppercase font-bold text-slate-400 block">Tanggal Pengantaran:</span>
                <span class="font-bold text-slate-900 mt-0.5 block">{{ $order->tanggal_kirim->format('l, d F Y') }}</span>
            </div>
            <div>
                <span class="text-[10px] uppercase font-bold text-slate-400 block">Alamat Tujuan:</span>
                <span class="text-slate-700 mt-0.5 block">{{ $order->alamat_pengiriman }}</span>
            </div>
            @if($order->delivery && $order->delivery->staff)
                <div class="sm:col-span-2 p-3 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-[10px] uppercase font-bold text-slate-400 block">Kurir / Petugas Pengantar:</span>
                    <span class="font-bold text-slate-900">{{ $order->delivery->staff->nama }}</span>
                    <span class="text-slate-500">({{ $order->delivery->staff->email }})</span>
                </div>
            @endif
        </div>
    </div>

    <!-- Tombol Navigasi Bawah -->
    <div class="flex items-center justify-between">
        <a href="{{ route('orders.index') }}" class="px-4 py-2 border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl transition">
            &larr; Kembali ke Daftar Pesanan
        </a>

        @if(in_array($order->status, ['menunggu_pembayaran', 'menunggu_verifikasi']))
            <form method="POST" action="{{ route('orders.cancel', $order) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                @csrf
                <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                    Batalkan Pesanan
                </button>
            </form>
        @endif
    </div>

</div>
@endsection
