@extends('layouts.app')

@section('title', 'Bahan Baku Resep - Admin Katering')
@section('page_title', 'Master Bahan Baku')
@section('page_subtitle', 'Kelola daftar bahan baku dan satuan takaran untuk penyusunan resep hidangan')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-base font-bold text-slate-900">Daftar Bahan Baku</h2>
            <p class="text-xs text-slate-500 mt-0.5">Bahan baku yang dipakai dalam perhitungan rekap logistik dapur</p>
        </div>
        <a href="{{ route('admin.ingredients.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-amber-500 to-culinary-600 hover:from-amber-600 hover:to-culinary-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Bahan Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase text-[10px]">
                        <th class="py-3.5 px-4 sm:px-6">Nama Bahan Baku</th>
                        <th class="py-3.5 px-4">Satuan Takaran</th>
                        <th class="py-3.5 px-4 sm:px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($ingredients as $ingredient)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="py-4 px-4 sm:px-6 font-bold text-slate-900">
                                {{ $ingredient->nama }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-800 border border-slate-200">
                                    {{ $ingredient->satuan }}
                                </span>
                            </td>
                            <td class="py-4 px-4 sm:px-6 text-right space-x-2">
                                <a href="{{ route('admin.ingredients.edit', $ingredient) }}" 
                                   class="inline-flex items-center text-slate-600 hover:text-amber-600 transition" title="Edit Bahan Baku">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>

                                <form method="POST" action="{{ route('admin.ingredients.destroy', $ingredient) }}" class="inline" onsubmit="return confirm('Hapus bahan baku {{ $ingredient->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-700 transition" title="Hapus">
                                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-slate-400">Belum ada bahan baku yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($ingredients->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $ingredients->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
