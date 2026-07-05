<?php
// app/Http/Controllers/CartController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\CartHelper;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = CartHelper::getCart();
        $subtotal = CartHelper::getCartTotal();
        $packagingFee = 100;
        $packagingFee = 300;
        $deliveryFee = 1000;
        $total = $subtotal + $packagingFee + $deliveryFee;
        
        return view('cart', compact('cart', 'subtotal', 'packagingFee', 'deliveryFee', 'total'));
    }
    
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'custom_price' => 'nullable|numeric|min:0'
        ]);
        
        $product = Product::findOrFail($request->product_id);
        
        $customPrice = null;
        if ($product->is_custom_price && $request->has('custom_price') && $request->custom_price > 0) {
            $customPrice = $request->custom_price;
        } elseif ($product->is_custom_price && (!$request->has('custom_price') || $request->custom_price <= 0)) {
            return back()->with('error', 'Veuillez entrer un prix pour l\'Aloco');
        }
        
        CartHelper::addToCart(
            $product->id,
            $product->name,
            $product->price,
            $request->quantity,
            $customPrice
        );
        
        return back()->with('success', 'Produit ajouté au panier !');
    }
    
    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'quantity' => 'required|integer|min:0'
        ]);
        
        CartHelper::updateQuantity($request->product_id, $request->quantity);
        
        return response()->json(['success' => true]);
    }
    
    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required'
        ]);
        
        CartHelper::removeItem($request->product_id);
        
        return response()->json(['success' => true]);
    }
}