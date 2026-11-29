<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Category, Ingredient, Menu};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'nama' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'ingredients' => ['nullable', 'array'],
            'ingredients.*.ingredient_id' => ['required', 'exists:ingredients,id'],
            'ingredients.*.takaran' => ['required', 'numeric', 'min:0.01'],
        ]);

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

    public function update(Request $request, Menu $menu)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'nama' => ['required', 'string', 'max:255'],
            'harga' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:2048'],
            'ingredients' => ['nullable', 'array'],
            'ingredients.*.ingredient_id' => ['required', 'exists:ingredients,id'],
            'ingredients.*.takaran' => ['required', 'numeric', 'min:0.01'],
        ]);

        DB::transaction(function () use ($request, $validated, $menu) {
            $data = [
                'category_id' => $validated['category_id'],
                'nama' => $validated['nama'],
                'harga' => $validated['harga'],
                'stok' => $validated['stok'],
                'deskripsi' => $validated['deskripsi'] ?? null,
            ];

            if ($request->hasFile('foto')) {
                $data['foto'] = $request->file('foto')->store('menus', 'public');
            }

            $menu->update($data);
            $this->syncIngredients($menu, $validated['ingredients'] ?? []);
        });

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

        $menu->ingredients()->detach();
        $menu->delete();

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
