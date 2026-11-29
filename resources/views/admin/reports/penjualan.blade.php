@extends('layouts.app')

@section('title', 'Laporan Penjualan & Omzet - Admin Katering')
@section('page_title', 'Laporan Omzet Penjualan')
@section('page_subtitle', 'Analisis performa pendapatan harian, total omzet bulanan, dan 10 menu terlaris')

@section('content')
<div class="space-y-6">

    <!-- Filter Bulan & Ringkasan Total Omzet -->
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div>
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Pendapatan Bersih Bulan Ini</span>
            <div class="text-3xl font-extrabold text-amber-600 mt-1">
                Rp {{ number_format($totalBulanan, 0, ',', '.') }}
            </div>
            <p class="text-xs text-slate-500 mt-1">
                Periode: <strong>{{ \Carbon\Carbon::createFromFormat('Y-m', $bulan)->translatedFormat('F Y') }}</strong>
            </p>
        </div>

        <form method="GET" action="{{ route('admin.reports.penjualan') }}" class="flex items-center gap-2 self-start md:self-auto">
            <label for="bulan" class="text-xs font-bold text-slate-700">Pilih Bulan:</label>
            <input type="month" 
                   id="bulan"
                   name="bulan" 
                   value="{{ $bulan }}" 
                   class="rounded-xl border-slate-200 text-xs py-2 px-3 focus:border-amber-500 focus:ring-amber-500 bg-slate-50">
            <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                Terapkan
            </button>
        </form>
    </div>

    <!-- Grid: Menu Terlaris & Penjualan Harian -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Kolom Kiri: 10 Menu Terlaris -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                    </svg>
                    Top 10 Menu Terlaris
                </h3>
            </div>

            <div class="space-y-3">
                @forelse($menuTerlaris as $index => $menu)
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-5 h-5 rounded-full {{ $index === 0 ? 'bg-amber-500 text-white' : ($index === 1 ? 'bg-slate-300 text-slate-800' : 'bg-slate-200 text-slate-700') }} font-extrabold text-[10px] flex items-center justify-center shrink-0">
                                {{ $index + 1 }}
                            </span>
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-800 truncate">{{ $menu->nama }}</p>
                                <p class="text-[10px] text-slate-400">Total: Rp {{ number_format($menu->total_pendapatan, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <span class="text-xs font-extrabold text-amber-600 bg-amber-50 px-2 py-0.5 rounded-lg shrink-0">
                            {{ $menu->total_terjual }} porsi
                        </span>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-slate-400">Belum ada data penjualan menu untuk periode ini.</div>
                @endforelse
            </div>
        </div>

        <!-- Kolom Kanan: Rincian Penjualan Harian -->
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Rincian Penjualan Harian</h3>
                <span class="text-xs text-slate-400">{{ $penjualanHarian->count() }} Hari Transaksi</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase text-[10px]">
                            <th class="py-3 px-4 sm:px-6">Tanggal Pengantaran</th>
                            <th class="py-3 px-4 text-center">Pesanan Berhasil</th>
                            <th class="py-3 px-4 sm:px-6 text-right">Omzet Harian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($penjualanHarian as $row)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-3.5 px-4 sm:px-6 font-bold text-slate-800">
                                    {{ \Carbon\Carbon::parse($row->tanggal_kirim)->translatedFormat('l, d F Y') }}
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        {{ $row->total_pesanan }} Pesanan
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 sm:px-6 text-right font-extrabold text-amber-600">
                                    Rp {{ number_format($row->total_omzet, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-8 text-center text-slate-400">Tidak ada riwayat penjualan pada bulan ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</div>
@endsection
