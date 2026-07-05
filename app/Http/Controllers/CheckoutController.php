<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('menu')->with('error', 'Votre panier est vide');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // ✅ Options d'emballage
        $packagingOptions = [
            ['value' => 0, 'label' => 'Sachet (gratuit)', 'icon' => '🛍️'],
            ['value' => 100, 'label' => 'Emballage Standard (100 FCFA)', 'icon' => '📦'],
            ['value' => 300, 'label' => 'Emballage Premium (300 FCFA)', 'icon' => '🎁'],
        ];

        // Valeur par défaut : Sachet (0)
        $packagingFee = 0;
        $deliveryFee = 1000;
        $total = $subtotal + $packagingFee + $deliveryFee;

        return view('checkout', compact('cart', 'subtotal', 'packagingOptions', 'packagingFee', 'deliveryFee', 'total'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'customer_phone' => 'required|string',
            'address' => 'required|string',
            'payment_method' => 'required|in:on_delivery,transfer',
            'instructions' => 'nullable|string',
            'packaging' => 'required|in:0,100,300', // ✅ Validation du choix
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('menu')->with('error', 'Votre panier est vide');
        }

        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // ✅ Récupération du choix d'emballage
        $packaging = (int) $request->input('packaging', 0);
        $delivery = 1000;
        $total = $subtotal + $packaging + $delivery;

        // Création de la commande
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

        // Sauvegarde des articles
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
            ]);
        }

        // Génération du message WhatsApp
        $message = $this->generateWhatsAppMessage($order, $cart);
        $whatsappNumber = env('WHATSAPP_NUMBER', '2290195313398');
        $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);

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
        
        // Affichage de l'emballage
        if ($order->packaging_fee > 0) {
            $packagingLabel = $order->packaging_fee == 100 ? 'Emballage Standard' : 'Emballage Premium';
            $lines[] = "📦 {$packagingLabel}: " . number_format($order->packaging_fee, 0, ',', ' ') . " FCFA";
        } else {
            $lines[] = "🛍️ Emballage: Sachet (gratuit)";
        }
        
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