<?php
// app/Http/Controllers/CheckoutController.php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function show()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Votre panier est vide');
        }
        
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $packaging = 300;
        $delivery = 1000;
        $total = $subtotal + $packaging + $delivery;
        
        return view('checkout', compact('cart', 'subtotal', 'packaging', 'delivery', 'total'));
    }
    
    public function process(Request $request)
    {
        $request->validate([
            'customer_phone' => 'required|string',
            'address' => 'required|string',
            'payment_method' => 'required|in:on_delivery,transfer',
            'instructions' => 'nullable|string',
        ]);
        
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('menu.index')->with('error', 'Votre panier est vide');
        }
        
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $packaging = 300;
        $delivery = 1000;
        $total = $subtotal + $packaging + $delivery;
        
        // Save order
        $order = Order::create([
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'address' => $request->address,
            'instructions' => $request->instructions,
            'payment_method' => $request->payment_method,
            'subtotal' => $subtotal,
            'packaging_fee' => $packaging,
            'delivery_fee' => $delivery,
            'total' => $total,
            'cart_snapshot' => $cart,
            'status' => 'pending',
        ]);
        
        // Save order items (optional)
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
            ]);
        }
        
        // Generate WhatsApp message
        $message = $this->generateWhatsAppMessage($order, $cart);
        $whatsappNumber = env('WHATSAPP_NUMBER', '2290167361400');
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);
        
        // Clear cart after order
        session()->forget('cart');
        
        return redirect()->away($whatsappUrl);
    }
    
    private function generateWhatsAppMessage($order, $cart)
    {
        $lines = [];
        $lines[] = "*NOUVELLE COMMANDE - Chez Maman Winners*";
        $lines[] = "";
        $lines[] = "👤 Client: {$order->customer_name}";
        $lines[] = "📞 Téléphone: {$order->customer_phone}";
        $lines[] = "📍 Adresse: {$order->address}";
        $lines[] = "";
        $lines[] = "*DÉTAILS DE LA COMMANDE:*";
        
        foreach ($cart as $item) {
            $lines[] = "• {$item['name']} x {$item['quantity']} = " . number_format($item['price'] * $item['quantity'], 0, ',', ' ') . " FCFA";
        }
        
        $lines[] = "";
        $lines[] = "📦 Emballage: " . number_format($order->packaging_fee, 0, ',', ' ') . " FCFA";
        $lines[] = "🚚 Livraison: " . number_format($order->delivery_fee, 0, ',', ' ') . " FCFA";
        $lines[] = "💰 *TOTAL: " . number_format($order->total, 0, ',', ' ') . " FCFA*";
        $lines[] = "";
        $lines[] = "💳 Paiement: " . ($order->payment_method == 'on_delivery' ? 'À la livraison' : 'Virement bancaire');
        
        if ($order->instructions) {
            $lines[] = "";
            $lines[] = "📝 Instructions spéciales:";
            $lines[] = $order->instructions;
        }
        
        $lines[] = "";
        $lines[] = "Merci de confirmer cette commande.";
        
        return implode("\n", $lines);
    }
}
