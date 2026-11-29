<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class IngredientController extends Controller
{
    public function index(): Response
    {
        $ingredients = Ingredient::orderBy('nama')->paginate(15);

        return Inertia::render('Admin/Ingredients/Index', [
            'ingredients' => $ingredients,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Admin/Ingredients/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:ingredients,nama'],
            'satuan' => ['required', 'string', 'max:50'],
        ]);

        Ingredient::create($validated);

        return redirect()->route('admin.ingredients.index')
            ->with('success', 'Bahan baku berhasil ditambahkan.');
    }

    public function edit(Ingredient $ingredient): Response
    {
        return Inertia::render('Admin/Ingredients/Edit', [
            'ingredient' => $ingredient,
        ]);
    }

    public function update(Request $request, Ingredient $ingredient)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:ingredients,nama,' . $ingredient->id],
            'satuan' => ['required', 'string', 'max:50'],
        ]);

        $ingredient->update($validated);

        return redirect()->route('admin.ingredients.index')
            ->with('success', 'Bahan baku berhasil diperbarui.');
    }

    public function destroy(Ingredient $ingredient)
    {
        if ($ingredient->menus()->exists()) {
            return back()->withErrors(['error' => 'Bahan baku masih dipakai pada resep menu.']);
        }

        $ingredient->delete();

        return redirect()->route('admin.ingredients.index')
            ->with('success', 'Bahan baku berhasil dihapus.');
    }
}
