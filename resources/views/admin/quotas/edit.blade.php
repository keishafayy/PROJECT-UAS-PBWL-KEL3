@extends('layouts.app')

@section('title', 'Edit Kuota Harian - Admin Katering')
@section('page_title', 'Edit Kuota Harian')
@section('page_subtitle', 'Perbarui kapasitas batas pesanan harian')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-bold text-slate-900">Edit Kuota: {{ $quota->tanggal->format('d M Y') }}</h2>
                <p class="text-xs text-slate-500 mt-0.5">Porsi Terpakai Saat Ini: <strong>{{ $quota->terpakai }}</strong> porsi</p>
            </div>
            <a href="{{ route('admin.quotas.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                &larr; Batal
            </a>
        </div>

        <form method="POST" action="{{ route('admin.quotas.update', $quota) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="tanggal" class="block text-xs font-semibold text-slate-700 mb-1">
                    Tanggal Pengantaran <span class="text-rose-500">*</span>
                </label>
                <input id="tanggal" 
                       type="date" 
                       name="tanggal" 
                       value="{{ old('tanggal', $quota->tanggal->toDateString()) }}" 
                       required 
                       class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
            </div>

            <div>
                <label for="kuota" class="block text-xs font-semibold text-slate-700 mb-1">
                    Batas Kuota Porsi Maksimal <span class="text-rose-500">*</span>
                </label>
                <input id="kuota" 
                       type="number" 
                       min="{{ $quota->terpakai }}" 
                       name="kuota" 
                       value="{{ old('kuota', $quota->kuota) }}" 
                       required 
                       class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                <p class="text-[11px] text-amber-700 mt-1">
                    Nilai kuota tidak boleh lebih kecil dari porsi yang sudah terpakai (minimal: {{ $quota->terpakai }}).
                </p>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('admin.quotas.index') }}" class="px-4 py-2 border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl transition">
                    Batal
                </a>
                <button type="submit" 
                        class="px-5 py-2.5 bg-gradient-to-r from-amber-500 to-culinary-600 hover:from-amber-600 hover:to-culinary-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
