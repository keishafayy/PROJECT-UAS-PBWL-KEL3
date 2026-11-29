@extends('layouts.app')

@section('title', 'Rekap Kebutuhan Bahan Baku - Admin Katering')
@section('page_title', 'Rekapitulasi Kebutuhan Bahan Baku')
@section('page_subtitle', 'Kalkulasi otomatis total kebutuhan bahan mentah dapur berdasarkan pesanan yang telah dikonfirmasi')

@section('content')
<div class="space-y-6">

    <!-- Filter Tanggal & Header Info -->
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-slate-900">Perencanaan Belanja & Logistik Dapur</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Target masak untuk tanggal: <strong>{{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</strong>
            </p>
        </div>

        <div class="flex items-center gap-3">
            <form method="GET" action="{{ route('admin.reports.bahan-baku') }}" class="flex items-center gap-2">
                <label for="tanggal" class="text-xs font-bold text-slate-700">Tanggal Masak:</label>
                <input type="date" 
                       id="tanggal"
                       name="tanggal" 
                       value="{{ $tanggal }}" 
                       class="rounded-xl border-slate-200 text-xs py-2 px-3 focus:border-amber-500 focus:ring-amber-500 bg-slate-50">
                <button type="submit" class="px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-xl shadow-sm transition">
                    Hitung
                </button>
            </form>

            <button type="button" 
                    onclick="window.print()" 
                    class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded-xl transition flex items-center gap-1.5"
                    title="Cetak Rekap Belanja">
                <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak
            </button>
        </div>
    </div>

    <!-- Alert Info Formula -->
    <div class="p-4 rounded-xl bg-amber-50/70 border border-amber-200 text-xs text-amber-900 flex items-start gap-3">
        <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
        <div>
            <p class="font-bold">Informasi Perhitungan Dapur:</p>
            <p class="mt-0.5 text-amber-800">
                Kebutuhan di bawah dihitung otomatis dari akumulasi: <code>Jumlah Porsi Pesanan &times; Takaran Resep Menu</code> untuk semua pesanan berstatus <em>dikonfirmasi</em>, <em>dimasak</em>, atau <em>siap</em> pada tanggal pengantaran yang dipilih.
            </p>
        </div>
    </div>

    <!-- Tabel Rekapitulasi Bahan Baku -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase text-[10px]">
                        <th class="py-3.5 px-4 sm:px-6 w-16">No</th>
                        <th class="py-3.5 px-4">Nama Bahan Baku</th>
                        <th class="py-3.5 px-4 text-center">Satuan Takaran</th>
                        <th class="py-3.5 px-4 sm:px-6 text-right">Total Kebutuhan Bersih</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($rekap as $index => $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-3.5 px-4 sm:px-6 font-bold text-slate-400">
                                {{ $index + 1 }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-slate-900 text-sm">
                                {{ $item->nama_bahan }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700">
                                    {{ $item->satuan }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 sm:px-6 text-right">
                                <span class="text-base font-extrabold text-amber-600">
                                    {{ rtrim(rtrim(number_format($item->total_kebutuhan, 2, ',', '.'), '0'), ',') }}
                                </span>
                                <span class="text-xs font-bold text-slate-600 ml-1">{{ $item->satuan }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-slate-400">
                                <svg class="w-10 h-10 mx-auto text-slate-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                                <p class="text-xs font-semibold text-slate-700">Tidak ada kebutuhan bahan baku</p>
                                <p class="text-[11px] text-slate-400 mt-0.5">Belum ada pesanan aktif yang terkonfirmasi untuk tanggal {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
