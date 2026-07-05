<?php
// app/Http/Controllers/ProductController.php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $categories = ['Attièkè','Couscous', 'Akassa', 'Riz', 'Piron', 'Accompagnement'];
        $productsByCategory = [];
        
        foreach ($categories as $category) {
            $productsByCategory[$category] = Product::where('category', $category)
                ->where('is_available', true)
                ->get();
        }
        
        return view('welcome', compact('productsByCategory'));
    }
     
    public function menu()
    {
        $products = Product::where('is_available', true)->get();
        $categories = ['Attièkè','Couscous', 'Akassa', 'Riz', 'Piron', 'Accompagnement'];
        
        return view('menu', compact('products', 'categories'));
    }
}