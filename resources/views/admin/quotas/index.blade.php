@extends('layouts.app')

@section('title', 'Kuota Harian Katering - Admin')
@section('page_title', 'Kuota Pesanan Harian')
@section('page_subtitle', 'Batasi kapasitas maksimal porsi pesanan harian agar dapur tidak overload')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-base font-bold text-slate-900">Jadwal & Kuota Harian</h2>
            <p class="text-xs text-slate-500 mt-0.5">Kapasitas harian untuk mengontrol ketersediaan slot pemesanan pelanggan</p>
        </div>
        <a href="{{ route('admin.quotas.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-amber-500 to-culinary-600 hover:from-amber-600 hover:to-culinary-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Kuota Tanggal Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase text-[10px]">
                        <th class="py-3.5 px-4 sm:px-6">Tanggal Pengantaran</th>
                        <th class="py-3.5 px-4 text-center">Batas Kuota</th>
                        <th class="py-3.5 px-4 text-center">Porsi Terpakai</th>
                        <th class="py-3.5 px-4 text-center">Sisa Kuota</th>
                        <th class="py-3.5 px-4">Status Ketersediaan</th>
                        <th class="py-3.5 px-4 sm:px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($quotas as $quota)
                        @php
                            $sisa = $quota->sisaKuota();
                            $persen = $quota->kuota > 0 ? min(100, round(($quota->terpakai / $quota->kuota) * 100)) : 0;
                        @endphp
                        <tr class="hover:bg-slate-50 transition">
                            <!-- Tanggal -->
                            <td class="py-4 px-4 sm:px-6">
                                <span class="font-bold text-slate-900 block text-xs">
                                    {{ $quota->tanggal->format('l, d F Y') }}
                                </span>
                                <span class="text-[11px] text-slate-400">
                                    {{ $quota->tanggal->isToday() ? 'Hari ini' : ($quota->tanggal->isFuture() ? $quota->tanggal->diffForHumans() : 'Sudah lewat') }}
                                </span>
                            </td>

                            <!-- Total Kuota -->
                            <td class="py-4 px-4 text-center font-bold text-slate-800">
                                {{ $quota->kuota }} porsi
                            </td>

                            <!-- Terpakai -->
                            <td class="py-4 px-4 text-center font-bold text-amber-600">
                                {{ $quota->terpakai }} porsi
                            </td>

                            <!-- Sisa Kuota -->
                            <td class="py-4 px-4 text-center font-bold {{ $sisa > 0 ? 'text-emerald-600' : 'text-rose-600' }}">
                                {{ $sisa }} porsi
                            </td>

                            <!-- Status Progress -->
                            <td class="py-4 px-4 w-48">
                                <div class="flex items-center justify-between text-[10px] text-slate-500 mb-1">
                                    <span>{{ $persen }}% terisi</span>
                                    <span class="font-bold uppercase {{ $sisa > 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                        {{ $sisa > 0 ? 'Tersedia' : 'Penuh' }}
                                    </span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                    <div class="h-1.5 rounded-full {{ $persen >= 100 ? 'bg-rose-500' : ($persen >= 75 ? 'bg-amber-500' : 'bg-emerald-500') }}" style="width: {{ $persen }}%"></div>
                                </div>
                            </td>

                            <!-- Aksi -->
                            <td class="py-4 px-4 sm:px-6 text-right space-x-2">
                                <a href="{{ route('admin.quotas.edit', $quota) }}" 
                                   class="inline-flex items-center text-slate-600 hover:text-amber-600 transition" title="Edit Kuota">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>

                                @if($quota->terpakai == 0)
                                    <form method="POST" action="{{ route('admin.quotas.destroy', $quota) }}" class="inline" onsubmit="return confirm('Hapus kuota tanggal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-rose-500 hover:text-rose-700 transition" title="Hapus Kuota">
                                            <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Belum ada pengaturan kuota harian yang dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($quotas->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $quotas->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
