<?php
// app/Helpers/CartHelper.php

namespace App\Helpers;

use Illuminate\Support\Facades\Session;

class CartHelper
{
    public static function getCart()
    {
        return Session::get('cart', []);
    }
    
    public static function addToCart($productId, $productName, $price, $quantity = 1, $customPrice = null)
    {
        $cart = Session::get('cart', []);
        
        $finalPrice = $customPrice !== null ? $customPrice : $price;
        
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                'product_id' => $productId,
                'name' => $productName,
                'price' => $finalPrice,
                'quantity' => $quantity,
                'original_price' => $price,
                'is_custom' => $customPrice !== null
            ];
        }
        
        Session::put('cart', $cart);
        return true;
    }
    
    public static function updateQuantity($productId, $quantity)
    {
        $cart = Session::get('cart', []);
        
        if (isset($cart[$productId])) {
            if ($quantity <= 0) {
                unset($cart[$productId]);
            } else {
                $cart[$productId]['quantity'] = $quantity;
            }
            Session::put('cart', $cart);
        }
        
        return true;
    }
    
    public static function removeItem($productId)
    {
        $cart = Session::get('cart', []);
        
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            Session::put('cart', $cart);
        }
        
        return true;
    }
    
    public static function clearCart()
    {
        Session::forget('cart');
        return true;
    }
    
    public static function getCartTotal()
    {
        $cart = Session::get('cart', []);
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        return $total;
    }
    
    public static function getCartCount()
    {
        $cart = Session::get('cart', []);
        $count = 0;
        
        foreach ($cart as $item) {
            $count += $item['quantity'];
        }
        
        return $count;
    }
}