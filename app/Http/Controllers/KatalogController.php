<?php

namespace App\Http\Controllers;

use App\Models\{Category, Menu};
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('nama')->get();
        $menus = Menu::with('category')
            ->when($request->category_id, fn ($q, $catId) => $q->where('category_id', $catId))
            ->orderBy('nama')
            ->get();

        return view('katalog.index', compact('categories', 'menus'));
    }
}