<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category', 'all');
        
        // ✅ Utiliser 'available' au lieu de 'is_available'
        $query = Product::where('available', true);
        if ($category !== 'all') {
            $query->where('category', $category);
        }
        $products = $query->get();
        
        $categories = Product::select('category')->distinct()->pluck('category');
        
        return view('menu', compact('products', 'categories', 'category'));
    }
}