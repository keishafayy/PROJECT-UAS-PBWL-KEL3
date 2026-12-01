<?php

namespace App\Http\Controllers;

use App\Models\{Category, Menu};
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class KatalogController extends Controller
{
    public function landing(): Response
    {
        $categories = Category::where('is_active', true)
            ->withCount(['menus' => fn ($q) => $q->where('is_active', true)])
            ->orderBy('nama')
            ->get();

        $featuredMenus = Menu::with('category')
            ->where('is_active', true)
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->orderByDesc('stok')
            ->limit(8)
            ->get();

        return Inertia::render('Landing/Index', [
            'categories' => $categories,
            'featuredMenus' => $featuredMenus,
        ]);
    }

    public function index(Request $request): Response
    {
        $categories = Category::where('is_active', true)
            ->orderBy('nama')
            ->get();

        $search = trim((string) $request->input('search', ''));
        $selectedCategoryId = $request->input('category_id');

        $menus = Menu::with('category')
            ->where('is_active', true)
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->when($selectedCategoryId, fn ($q, $catId) => $q->where('category_id', $catId))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('deskripsi', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->get();

        return Inertia::render('Katalog/Index', [
            'categories' => $categories,
            'menus' => $menus,
            'selectedCategoryId' => $selectedCategoryId,
            'search' => $search,
        ]);
    }

    public function show(Menu $menu): Response
    {
        abort_if(! $menu->is_active || ! $menu->category?->is_active, 404);

        $menu->load(['category', 'ingredients']);

        $relatedMenus = Menu::with('category')
            ->where('is_active', true)
            ->where('category_id', $menu->category_id)
            ->where('id', '!=', $menu->id)
            ->limit(4)
            ->get();

        return Inertia::render('Katalog/Show', [
            'menu' => $menu,
            'relatedMenus' => $relatedMenus,
        ]);
    }
}
