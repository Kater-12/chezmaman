<?php
// app/Http/Controllers/MenuController.php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category', 'all');

        $query = Product::where('available', true);
        if ($category !== 'all') {
            $query->where('category', $category);
        }
        $products = $query->get();

        // Récupération des catégories distinctes
        $categories = Product::select('category')->distinct()->pluck('category');

        // ✅ Retourner la vue dédiée au menu (pas 'welcome')
        return view('menu', compact('products', 'categories', 'category'));
    }
}