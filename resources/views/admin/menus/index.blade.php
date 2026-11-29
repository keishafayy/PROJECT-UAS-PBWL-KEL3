@extends('layouts.app')

@section('title', 'Kelola Menu Katering - Admin')
@section('page_title', 'Katalog & Resep Menu')
@section('page_subtitle', 'Manajemen daftar menu makanan, harga, stok, foto, dan formulasi resep bahan baku')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-5 rounded-2xl border border-slate-200 shadow-sm">
        <div>
            <h2 class="text-base font-bold text-slate-900">Daftar Menu Hidangan</h2>
            <p class="text-xs text-slate-500 mt-0.5">Seluruh menu makanan dan minuman katering yang aktif di sistem</p>
        </div>
        <a href="{{ route('admin.menus.create') }}" 
           class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-amber-500 to-culinary-600 hover:from-amber-600 hover:to-culinary-700 text-white text-xs font-semibold rounded-xl shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Menu & Resep
        </a>
    </div>

    <!-- Table of Menus -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-500 font-semibold uppercase text-[10px]">
                        <th class="py-3.5 px-4 sm:px-6">Menu Hidangan</th>
                        <th class="py-3.5 px-4">Kategori</th>
                        <th class="py-3.5 px-4 text-right">Harga Satuan</th>
                        <th class="py-3.5 px-4 text-center">Stok</th>
                        <th class="py-3.5 px-4">Resep Bahan Baku</th>
                        <th class="py-3.5 px-4 sm:px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($menus as $menu)
                        <tr class="hover:bg-slate-50 transition">
                            <!-- Foto & Nama Menu -->
                            <td class="py-4 px-4 sm:px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200">
                                        @if($menu->foto)
                                            <img src="{{ asset('storage/' . $menu->foto) }}" alt="{{ $menu->nama }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-amber-500 bg-amber-50">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-slate-900 text-xs truncate">{{ $menu->nama }}</p>
                                        <p class="text-[11px] text-slate-400 line-clamp-1 max-w-xs">{{ $menu->deskripsi ?: 'Tidak ada deskripsi' }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Kategori -->
                            <td class="py-4 px-4 font-medium text-slate-700">
                                <span class="bg-slate-100 text-slate-800 px-2 py-0.5 rounded-lg text-[11px]">
                                    {{ $menu->category->nama ?? 'Tanpa Kategori' }}
                                </span>
                            </td>

                            <!-- Harga -->
                            <td class="py-4 px-4 text-right font-extrabold text-amber-600">
                                Rp {{ number_format($menu->harga, 0, ',', '.') }}
                            </td>

                            <!-- Stok -->
                            <td class="py-4 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $menu->stok > 0 ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' }}">
                                    {{ $menu->stok }}
                                </span>
                            </td>

                            <!-- Resep Bahan Baku -->
                            <td class="py-4 px-4">
                                @if($menu->ingredients->isNotEmpty())
                                    <div class="flex flex-wrap gap-1 max-w-xs">
                                        @foreach($menu->ingredients->take(3) as $ing)
                                            <span class="text-[10px] bg-slate-100 text-slate-700 px-2 py-0.5 rounded-md">
                                                {{ $ing->nama }} ({{ $ing->pivot->takaran }} {{ $ing->satuan }})
                                            </span>
                                        @endforeach
                                        @if($menu->ingredients->count() > 3)
                                            <span class="text-[10px] text-slate-400 font-semibold">+{{ $menu->ingredients->count() - 3 }} lainnya</span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-[11px] text-slate-400 italic">Belum ada resep bahan</span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="py-4 px-4 sm:px-6 text-right space-x-2">
                                <a href="{{ route('admin.menus.edit', $menu) }}" 
                                   class="inline-flex items-center text-slate-600 hover:text-amber-600 transition" title="Edit Menu & Resep">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>

                                <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" class="inline" onsubmit="return confirm('Hapus menu {{ $menu->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:text-rose-700 transition" title="Hapus Menu">
                                        <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-400">Belum ada menu katering yang didaftarkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($menus->hasPages())
            <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                {{ $menus->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
