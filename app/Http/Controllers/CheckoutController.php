<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('menu')->with('error', 'Votre panier est vide');
        }

        // Calcul du sous-total
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // Calcul de la quantité totale
        $totalQuantity = 0;
        foreach ($cart as $item) {
            $totalQuantity += $item['quantity'];
        }

        // Options d'emballage
        $packagingOptions = [
            ['value' => 0, 'label' => 'Sachet (gratuit)', 'icon' => '🛍️', 'type' => 'sachet'],
            ['value' => 100, 'label' => 'Emballage Standard (100 FCFA/unité)', 'icon' => '📦', 'type' => 'standard'],
            ['value' => 300, 'label' => 'Emballage Premium (300 FCFA/unité)', 'icon' => '🎁', 'type' => 'premium'],
        ];

        $packagingPerUnit = session()->get('packaging_per_unit', 0);
        $packagingType = session()->get('packaging_type', 'sachet');
        $packagingFee = $packagingPerUnit * $totalQuantity;
        
        // ✅ ZONES DE LIVRAISON
        $deliveryZones = [
            ['zone' => 'Kouhounou, Menontin, Zogbo proche', 'price' => 500],
            ['zone' => 'Gbégamey, Sainte-Rita, Étoile Rouge, Mènontin éloigné', 'price' => 700],
            ['zone' => 'Agla, Fidjrossè, Cadjèhoun, Vodjè', 'price' => 1000],
            ['zone' => 'Akpakpa, Jéricho, Ganhi, centre Cotonou', 'price' => 1200],
            ['zone' => 'Godomey', 'price' => 1200],
            ['zone' => 'Cococodji / Cocotomey', 'price' => 1500],
            ['zone' => 'Calavi centre / Tankpè', 'price' => 1500],
            ['zone' => 'Zogbadjè / Bidossessi', 'price' => 1800],
            ['zone' => 'Ouèdo / Akassato / Calavi éloigné', 'price' => 2500],
        ];

        // Récupérer la zone de livraison de la session
        $selectedZone = session()->get('delivery_zone', '');
        $deliveryFee = session()->get('delivery_fee',0);
        
        $total = $subtotal + $packagingFee + $deliveryFee;

        $whatsappNumbers = [
            ['number' => '2291915851', 'label' => 'WhatsApp 1 - +229 19 19 15 851'],
            ['number' => '229195313398', 'label' => 'WhatsApp 2 - +229 19 53 13 398'],
        ];

        return view('checkout', compact(
            'cart', 
            'subtotal', 
            'packagingOptions',
            'packagingPerUnit',
            'packagingType',
            'packagingFee',
            'deliveryZones',
            'selectedZone',
            'deliveryFee',
            'total',
            'totalQuantity',
            'whatsappNumbers'
        ));
    }

    public function store(Request $request)
    {
        try {
            // Validation
            $request->validate([
                'customer_name' => 'required|string|max:255',
                'customer_phone' => 'required|string|max:255',
                'address' => 'required|string|max:255',
                'delivery_zone' => 'required|string',
                'payment_method' => 'required|in:on_delivery,transfer',
                'instructions' => 'nullable|string',
                'packaging' => 'required|in:0,100,300',
                'whatsapp_number' => 'required|string|max:20',
            ]);

            $cart = session()->get('cart', []);
            if (empty($cart)) {
                return redirect()->back()->with('error', 'Votre panier est vide');
            }

            // Calculs
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }

            $totalQuantity = 0;
            foreach ($cart as $item) {
                $totalQuantity += $item['quantity'];
            }

            $packaging = (int) $request->input('packaging', 0);
            $packagingFee = $packaging * $totalQuantity;
            
            // ✅ Récupérer le prix de la zone de livraison
            $deliveryFee = (int) $request->input('delivery_fee', 0);
            
            $total = $subtotal + $packagingFee + $deliveryFee;

            // Création de la commande
            $order = Order::create([
                'customer_name' => $request->customer_name,
                'customer_phone' => $request->customer_phone,
                'address' => $request->address,
                'delivery_zone' => $request->delivery_zone,
                'instructions' => $request->instructions,
                'payment_method' => $request->payment_method,
                'subtotal' => $subtotal,
                'packaging_fee' => $packagingFee,
                'packaging_per_unit' => $packaging,
                'delivery_fee' => $deliveryFee,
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
            
            // Nettoyer le numéro WhatsApp
            $whatsappNumber = $request->whatsapp_number;
            $whatsappNumber = preg_replace('/[^0-9]/', '', $whatsappNumber);
            
            if (!str_starts_with($whatsappNumber, '229')) {
                $whatsappNumber = '229' . $whatsappNumber;
            }
            
            $whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . urlencode($message);

            // Vider le panier
            session()->forget('cart');
            session()->forget('delivery_zone');
            session()->forget('delivery_fee');

            return redirect()->away($whatsappUrl);

        } catch (\Exception $e) {
            Log::error('Erreur lors de la commande:', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return redirect()->back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    // ✅ AJOUTER CETTE METHODE pour mettre à jour la livraison via AJAX
    public function updateDelivery(Request $request)
    {
        $request->validate([
            'zone' => 'required|string',
            'price' => 'required|numeric'
        ]);

        session()->put('delivery_zone', $request->zone);
        session()->put('delivery_fee', (int) $request->price);

        // Recalculer le total
        $cart = session()->get('cart', []);
        $subtotal = 0;
        foreach ($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $totalQuantity = 0;
        foreach ($cart as $item) {
            $totalQuantity += $item['quantity'];
        }

        $packagingPerUnit = session()->get('packaging_per_unit', 0);
        $packagingFee = $packagingPerUnit * $totalQuantity;
        $deliveryFee = (int) $request->price;
        $total = $subtotal + $packagingFee + $deliveryFee;

        return response()->json([
            'success' => true,
            'delivery_fee' => $deliveryFee,
            'total' => $total,
            'subtotal' => $subtotal,
            'packaging_fee' => $packagingFee
        ]);
    }

    private function generateWhatsAppMessage($order, $cart)
    {
        $lines = [];
        $lines[] = "*NOUVELLE COMMANDE - Chez Maman Winners*";
        $lines[] = "";
        $lines[] = "👤 Client: {$order->customer_name}";
        $lines[] = "📞 Téléphone: {$order->customer_phone}";
        $lines[] = "📍 Adresse: {$order->address}";
        $lines[] = "📍 Zone: {$order->delivery_zone}";
        $lines[] = "";
        $lines[] = "*DÉTAILS DE LA COMMANDE:*";

        foreach ($cart as $item) {
            $lines[] = "• {$item['name']} x {$item['quantity']} = " . number_format($item['price'] * $item['quantity'], 0, ',', ' ') . " FCFA";
        }

        $lines[] = "";
        
        if ($order->packaging_fee > 0) {
            $packagingLabel = $order->packaging_per_unit == 100 ? 'Emballage Standard' : 'Emballage Premium';
            $lines[] = "📦 {$packagingLabel}: " . number_format($order->packaging_fee, 0, ',', ' ') . " FCFA";
        } else {
            $lines[] = "🛍️ Emballage: Sachet (gratuit)";
        }
        
        $lines[] = "🚚 Livraison ({$order->delivery_zone}): " . number_format($order->delivery_fee, 0, ',', ' ') . " FCFA";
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