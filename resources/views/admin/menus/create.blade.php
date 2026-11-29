@extends('layouts.app')

@section('title', 'Tambah Menu Baru - Admin Katering')
@section('page_title', 'Tambah Menu Hidangan')
@section('page_subtitle', 'Tambahkan menu baru, harga, foto, dan takaran bahan baku resep')

@section('content')
<div class="max-w-3xl mx-auto" x-data="{
    ingredientsList: @js($ingredients),
    recipeItems: [],
    
    addRecipeItem() {
        if (this.ingredientsList.length === 0) {
            alert('Belum ada bahan baku yang terdaftar di master bahan baku.');
            return;
        }
        this.recipeItems.push({
            ingredient_id: this.ingredientsList[0].id,
            takaran: 100
        });
    },
    
    removeRecipeItem(index) {
        this.recipeItems.splice(index, 1);
    },
    
    getSatuan(ingId) {
        let ing = this.ingredientsList.find(i => i.id == ingId);
        return ing ? ing.satuan : '';
    }
}">
    <div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6">
        
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div>
                <h2 class="text-base font-bold text-slate-900">Formulir Menu Hidangan</h2>
                <p class="text-xs text-slate-500 mt-0.5">Lengkapi informasi dasar dan takaran bahan baku per porsi</p>
            </div>
            <a href="{{ route('admin.menus.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 px-3 py-1.5 rounded-lg border border-slate-200 hover:bg-slate-50 transition">
                &larr; Batal & Kembali
            </a>
        </div>

        <form method="POST" action="{{ route('admin.menus.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <!-- Baris 1: Kategori & Nama Menu -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category_id" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kategori Menu <span class="text-rose-500">*</span>
                    </label>
                    <select id="category_id" 
                            name="category_id" 
                            required 
                            class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                {{ $category->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="nama" class="block text-xs font-semibold text-slate-700 mb-1">
                        Nama Menu Hidangan <span class="text-rose-500">*</span>
                    </label>
                    <input id="nama" 
                           type="text" 
                           name="nama" 
                           value="{{ old('nama') }}" 
                           required 
                           placeholder="Contoh: Ayam Bakar Madu Pedas Manis" 
                           class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                </div>
            </div>

            <!-- Baris 2: Harga, Stok, dan Foto -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label for="harga" class="block text-xs font-semibold text-slate-700 mb-1">
                        Harga Satuan (Rp) <span class="text-rose-500">*</span>
                    </label>
                    <input id="harga" 
                           type="number" 
                           step="100" 
                           min="0" 
                           name="harga" 
                           value="{{ old('harga', 25000) }}" 
                           required 
                           class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                </div>

                <div>
                    <label for="stok" class="block text-xs font-semibold text-slate-700 mb-1">
                        Kapasitas Stok Awal <span class="text-rose-500">*</span>
                    </label>
                    <input id="stok" 
                           type="number" 
                           min="0" 
                           name="stok" 
                           value="{{ old('stok', 50) }}" 
                           required 
                           class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition py-2.5 px-3">
                </div>

                <div>
                    <label for="foto" class="block text-xs font-semibold text-slate-700 mb-1">
                        Foto Hidangan (Opsional)
                    </label>
                    <input id="foto" 
                           type="file" 
                           name="foto" 
                           accept="image/*" 
                           class="block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-[11px] file:font-semibold file:bg-amber-100 file:text-amber-800 hover:file:bg-amber-200 cursor-pointer">
                </div>
            </div>

            <!-- Deskripsi Menu -->
            <div>
                <label for="deskripsi" class="block text-xs font-semibold text-slate-700 mb-1">
                    Deskripsi Hidangan
                </label>
                <textarea id="deskripsi" 
                          name="deskripsi" 
                          rows="3" 
                          placeholder="Deskripsi kelezatan hidangan, lauk pendamping, atau bahan utama" 
                          class="block w-full rounded-xl border-slate-200 text-xs focus:border-amber-500 focus:ring-amber-500 bg-slate-50 focus:bg-white transition p-3">{{ old('deskripsi') }}</textarea>
            </div>

            <!-- Section Resep Bahan Baku -->
            <div class="pt-4 border-t border-slate-100 space-y-3">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-xs font-bold text-slate-900">Formulasi Resep Bahan Baku (Per Porsi)</h3>
                        <p class="text-[11px] text-slate-400">Takaran bahan baku per 1 porsi menu ini untuk laporan rekap bahan dapur</p>
                    </div>
                    <button type="button" 
                            @click="addRecipeItem()" 
                            class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold rounded-lg shadow-sm transition">
                        + Tambah Bahan
                    </button>
                </div>

                <!-- Recipe Items List -->
                <div class="space-y-2">
                    <template x-if="recipeItems.length === 0">
                        <div class="p-4 rounded-xl border border-dashed border-slate-200 text-center text-xs text-slate-400">
                            Belum ada bahan baku yang dimasukkan ke resep ini. Klik <strong>+ Tambah Bahan</strong> untuk menentukan komposisi.
                        </div>
                    </template>

                    <template x-for="(item, index) in recipeItems" :key="index">
                        <div class="flex items-center gap-3 p-2.5 rounded-xl bg-slate-50 border border-slate-200">
                            <!-- Dropdown Bahan -->
                            <div class="flex-1">
                                <label class="sr-only">Bahan</label>
                                <select :name="'ingredients[' + index + '][ingredient_id]'" 
                                        x-model="item.ingredient_id" 
                                        required 
                                        class="block w-full rounded-lg border-slate-200 text-xs py-1.5 px-2 bg-white">
                                    <template x-for="ing in ingredientsList" :key="ing.id">
                                        <option :value="ing.id" x-text="ing.nama + ' (' + ing.satuan + ')'"></option>
                                    </template>
                                </select>
                            </div>

                            <!-- Input Takaran -->
                            <div class="w-32">
                                <label class="sr-only">Takaran</label>
                                <div class="relative">
                                    <input type="number" 
                                           step="0.01" 
                                           min="0.01" 
                                           :name="'ingredients[' + index + '][takaran]'" 
                                           x-model="item.takaran" 
                                           required 
                                           class="block w-full rounded-lg border-slate-200 text-xs py-1.5 px-2 bg-white pr-8">
                                    <span class="absolute right-2 top-1.5 text-[10px] text-slate-400" x-text="getSatuan(item.ingredient_id)"></span>
                                </div>
                            </div>

                            <!-- Tombol Hapus Row -->
                            <button type="button" 
                                    @click="removeRecipeItem(index)" 
                                    class="p-1.5 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition" title="Hapus bahan">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-4 flex items-center justify-end gap-3 border-t border-slate-100">
                <a href="{{ route('admin.menus.index') }}" class="px-4 py-2 border border-slate-200 hover:bg-slate-100 text-slate-700 text-xs font-semibold rounded-xl transition">
                    Batal
                </a>
                <button type="submit" 
                        class="px-5 py-2.5 bg-gradient-to-r from-amber-500 to-culinary-600 hover:from-amber-600 hover:to-culinary-700 text-white text-xs font-bold rounded-xl shadow-sm transition">
                    Simpan Menu & Resep
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
