<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        
        $packagingPerUnit = session()->get('packaging_per_unit', 0);
        $packagingType = session()->get('packaging_type', 'sachet');
        
        $totalQuantity = 0;
        foreach ($cart as $item) {
            $totalQuantity += $item['quantity'];
        }
        
        $packagingFee = $packagingPerUnit * $totalQuantity;
        session()->put('packaging_fee', $packagingFee);
        
        $deliveryFee =0;
        $total = $subtotal + $packagingFee + $deliveryFee;
        
        $packagingOptions = [
            ['value' => 0, 'label' => 'Sachet (gratuit)', 'icon' => '🛍️', 'type' => 'sachet'],
            ['value' => 100, 'label' => 'Emballage Standard (100 FCFA/unité)', 'icon' => '📦', 'type' => 'standard'],
            ['value' => 300, 'label' => 'Emballage Premium (300 FCFA/unité)', 'icon' => '🎁', 'type' => 'premium'],
        ];
        
        return view('cart', compact(
            'cart', 
            'subtotal', 
            'packagingFee', 
            'packagingPerUnit',
            'packagingType', 
            'deliveryFee', 
            'total', 
            'packagingOptions',
            'totalQuantity'
        ));
    }
    
    public function add(Request $request)
    {
        // Valider les données
        $request->validate([
            'product_id' => 'required',
            'name' => 'required|string',
            'price' => 'required|numeric',
            'quantity' => 'required|integer|min:1',
        ]);
        
        // Récupérer le panier
        $cart = session()->get('cart', []);
        $productId = $request->product_id;
        
        // Créer ou mettre à jour l'article
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $request->quantity;
        } else {
            $cart[$productId] = [
                'name' => $request->name,
                'price' => (float) $request->price,
                'quantity' => (int) $request->quantity,
                'is_custom' => $request->is_custom ?? false
            ];
        }
        
        // Sauvegarder le panier
        session()->put('cart', $cart);
        
        // Calculer le nombre d'articles
        $totalItems = 0;
        foreach ($cart as $item) {
            $totalItems += $item['quantity'];
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Produit ajouté au panier !',
            'cart_count' => count($cart),
            'total_items' => $totalItems
        ]);
    }
    
    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'quantity' => 'required|integer|min:1'
        ]);
        
        $cart = session()->get('cart', []);
        $productId = $request->product_id;
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }
        
        return response()->json(['success' => true]);
    }
    
    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required'
        ]);
        
        $cart = session()->get('cart', []);
        $productId = $request->product_id;
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }
        
        return response()->json(['success' => true]);
    }
    
    public function updatePackaging(Request $request)
    {
        $request->validate([
            'packaging' => 'required|in:0,100,300'
        ]);
        
        $packagingPerUnit = (int) $request->packaging;
        
        $packagingType = 'sachet';
        if ($packagingPerUnit == 100) {
            $packagingType = 'standard';
        } elseif ($packagingPerUnit == 300) {
            $packagingType = 'premium';
        }
        
        session()->put('packaging_per_unit', $packagingPerUnit);
        session()->put('packaging_type', $packagingType);
        
        // Recalculer
        $cart = session()->get('cart', []);
        $subtotal = 0;
        $totalQuantity = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
            $totalQuantity += $item['quantity'];
        }
        
        $packagingFee = $packagingPerUnit * $totalQuantity;
        session()->put('packaging_fee', $packagingFee);
        
        $deliveryFee = 0;
        $total = $subtotal + $packagingFee + $deliveryFee;
        
        return response()->json([
            'success' => true,
            'subtotal' => $subtotal,
            'packaging_fee' => $packagingFee,
            'packaging_per_unit' => $packagingPerUnit,
            'packaging_type' => $packagingType,
            'total_quantity' => $totalQuantity,
            'delivery_fee' => $deliveryFee,
            'total' => $total
        ]);
    }
}