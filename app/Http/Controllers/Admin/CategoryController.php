<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use App\Models\Category;
use App\Support\MediaStorage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    public function index(): Response
    {
        $categories = Category::withCount('menus')->orderBy('nama')->paginate(15);

        return Inertia::render('Admin/Categories/Index', [
            'categories' => $categories,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Categories/Create');
    }

    public function store(StoreCategoryRequest $request)
    {
        $validated = $request->validated();

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = MediaStorage::store($request->file('foto'), 'categories');
        }

        Category::create([
            'nama' => $validated['nama'],
            'slug' => ! empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['nama']),
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto' => $fotoPath,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Category $category): Response
    {
        return Inertia::render('Admin/Categories/Edit', [
            'category' => $category,
        ]);
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $validated = $request->validated();
        $oldFoto = $category->foto;

        $data = [
            'nama' => $validated['nama'],
            'slug' => ! empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['nama']),
            'deskripsi' => $validated['deskripsi'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->hasFile('foto')) {
            $data['foto'] = MediaStorage::store($request->file('foto'), 'categories');
        }

        $category->update($data);

        if ($request->hasFile('foto')) {
            MediaStorage::deleteIfManaged($oldFoto, ['categories/']);
        }

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        if ($category->menus()->exists()) {
            return back()->withErrors([
                'error' => 'Kategori tidak dapat dihapus karena masih memiliki menu.',
            ]);
        }

        $oldFoto = $category->foto;
        $category->delete();

        MediaStorage::deleteIfManaged($oldFoto, ['categories/']);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
