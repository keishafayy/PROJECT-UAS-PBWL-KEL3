<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMenuRequest;
use App\Http\Requests\Admin\UpdateMenuRequest;
use App\Models\{Category, Ingredient, Menu};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class MenuController extends Controller
{
    public function index(): Response
    {
        $menus = Menu::with(['category', 'ingredients'])->orderBy('nama')->paginate(15);

        return Inertia::render('Admin/Menus/Index', [
            'menus' => $menus,
        ]);
    }

    public function create(): Response
    {
        $categories = Category::orderBy('nama')->get();
        $ingredients = Ingredient::orderBy('nama')->get();

        return Inertia::render('Admin/Menus/Create', [
            'categories' => $categories,
            'ingredients' => $ingredients,
        ]);
    }

    public function store(StoreMenuRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated) {
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('menus', 'public');
            }

            $menu = Menu::create([
                'category_id' => $validated['category_id'],
                'nama' => $validated['nama'],
                'harga' => $validated['harga'],
                'stok' => $validated['stok'],
                'min_porsi' => $validated['min_porsi'],
                'is_active' => $request->boolean('is_active', true),
                'deskripsi' => $validated['deskripsi'] ?? null,
                'foto' => $fotoPath,
            ]);

            $this->syncIngredients($menu, $validated['ingredients'] ?? []);
        });

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu dan resep bahan baku berhasil disimpan.');
    }

    public function edit(Menu $menu): Response
    {
        $menu->load('ingredients');
        $categories = Category::orderBy('nama')->get();
        $ingredients = Ingredient::orderBy('nama')->get();

        return Inertia::render('Admin/Menus/Edit', [
            'menu' => $menu,
            'categories' => $categories,
            'ingredients' => $ingredients,
        ]);
    }

    public function update(UpdateMenuRequest $request, Menu $menu)
    {
        $validated = $request->validated();
        $oldFoto = $menu->foto;
        $hasNewFoto = $request->hasFile('foto');

        DB::transaction(function () use ($request, $validated, $menu, $hasNewFoto) {
            $data = [
                'category_id' => $validated['category_id'],
                'nama' => $validated['nama'],
                'harga' => $validated['harga'],
                'stok' => $validated['stok'],
                'min_porsi' => $validated['min_porsi'],
                'is_active' => $request->boolean('is_active', true),
                'deskripsi' => $validated['deskripsi'] ?? null,
            ];

            if ($hasNewFoto) {
                $data['foto'] = $request->file('foto')->store('menus', 'public');
            }

            $menu->update($data);
            $this->syncIngredients($menu, $validated['ingredients'] ?? []);
        });

        if ($hasNewFoto && $oldFoto && str_starts_with($oldFoto, 'menus/')) {
            Storage::disk('public')->delete($oldFoto);
        }

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu dan resep bahan baku berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if ($menu->orderItems()->exists()) {
            return back()->withErrors([
                'error' => 'Menu tidak bisa dihapus karena sudah pernah dipesan.',
            ]);
        }

        $oldFoto = $menu->foto;
        $menu->ingredients()->detach();
        $menu->delete();

        if ($oldFoto && str_starts_with($oldFoto, 'menus/')) {
            Storage::disk('public')->delete($oldFoto);
        }

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }

    private function syncIngredients(Menu $menu, array $ingredientsInput): void
    {
        $pivotData = [];
        foreach ($ingredientsInput as $row) {
            $pivotData[$row['ingredient_id']] = [
                'takaran' => $row['takaran'],
            ];
        }

        $menu->ingredients()->sync($pivotData);
    }
}
