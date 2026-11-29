<?php

namespace App\Http\Controllers;

use App\Models\{Category, Menu};
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class KatalogController extends Controller
{
    public function index(Request $request): Response
    {
        $categories = Category::orderBy('nama')->get();
        $menus = Menu::with('category')
            ->when($request->category_id, fn ($q, $catId) => $q->where('category_id', $catId))
            ->orderBy('nama')
            ->get();

        return Inertia::render('Katalog/Index', [
            'categories' => $categories,
            'menus' => $menus,
            'selectedCategoryId' => $request->category_id,
        ]);
    }
}
