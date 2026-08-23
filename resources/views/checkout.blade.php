{{-- resources/views/checkout.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">Validation de la commande</h1>
    
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif
    
    <div class="grid lg:grid-cols-2 gap-8">
        <!-- Order Summary -->
        <div>
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold mb-4">Votre commande</h2>

                @if(empty($cart) || count($cart) === 0)
                    <p class="text-gray-500">Votre panier est vide.</p>
                @else
                    @foreach($cart as $item)
                        <div class="flex justify-between mb-3 pb-3 border-b">
                            <div>
                                <span class="font-semibold">{{ $item['name'] }}</span>
                                <span class="text-gray-600 text-sm"> x{{ $item['quantity'] }}</span>
                            </div>
                            <span>{{ number_format($item['price'] * $item['quantity'], 0, ',', ' ') }} FCFA</span>
                        </div>
                    @endforeach

                    <!-- AFFICHAGE DES TOTAUX -->
                    <div class="space-y-2 mt-4">
                        <div class="flex justify-between">
                            <span>Sous-total :</span>
                            <span id="subtotalDisplay">{{ number_format($subtotal ?? 0, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between">
                            <span>📦 Emballage :</span>
                            <span id="packagingDisplay">{{ number_format($packagingFee ?? 0, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between">
                            <span>🚚 Livraison :</span>
                            <span id="deliveryDisplay">{{ number_format($deliveryFee ?? 0, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="border-t pt-2 mt-2">
                            <div class="flex justify-between font-bold text-lg">
                                <span>Total :</span>
                                <span id="totalDisplay" class="text-orange-600">{{ number_format($total ?? 0, 0, ',', ' ') }} FCFA</span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Form -->
        <div>
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4">Informations de livraison</h2>
                
                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Nom complet *</label>
                        <input type="text" name="customer_name" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Téléphone *</label>
                        <input type="tel" name="customer_phone" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Adresse de livraison *</label>
                        <input type="text" name="address" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    </div>

                    <!-- ✅ ZONE DE LIVRAISON -->
                    <div class="mb-4 p-4 bg-blue-50 rounded-lg border border-blue-200">
                        <label class="block text-gray-700 font-bold mb-3">
                            <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                            Zone de livraison *
                        </label>
                        <div class="space-y-2">
                            @foreach($deliveryZones as $zone)
                                <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-blue-50 transition {{ $selectedZone == $zone['zone'] ? 'border-blue-500 bg-blue-50' : 'border-gray-200' }}">
                                    <input type="radio" name="delivery_zone" 
                                           value="{{ $zone['zone'] }}" 
                                           data-price="{{ $zone['price'] }}"
                                           class="mr-3 w-4 h-4 text-blue-500 delivery-zone"
                                           {{ $selectedZone == $zone['zone'] ? 'checked' : '' }}>
                                    <span class="flex-1">
                                        <span class="font-semibold">{{ $zone['zone'] }}</span>
                                    </span>
                                    <span class="text-blue-600 font-bold">
                                        {{ number_format($zone['price'], 0, ',', ' ') }} FCFA
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-500 mt-2">
                            <i class="fas fa-info-circle"></i> 
                            Sélectionnez votre zone pour connaître les frais de livraison
                        </p>
                        <!-- Champ caché pour stocker le prix de la livraison -->
                        <input type="hidden" name="delivery_fee" id="deliveryFeeInput" value="{{ $deliveryFee ?? 0 }}">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Instructions spéciales</label>
                        <textarea name="instructions" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2">Mode de paiement *</label>
                        <div class="space-y-2">
                            <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-orange-50 transition">
                                <input type="radio" name="payment_method" value="on_delivery" checked class="mr-3 w-4 h-4 text-orange-500">
                                <span class="flex-1">
                                    <span class="font-semibold">💵 Paiement à la livraison</span>
                                </span>
                            </label>
                            <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-orange-50 transition">
                                <input type="radio" name="payment_method" value="transfer" class="mr-3 w-4 h-4 text-orange-500">
                                <span class="flex-1">
                                    <span class="font-semibold">Transfert mobile</span>
                                </span>
                            </label>
                        </div>
                    </div>
                    
                    <!-- CHOIX DE L'EMBALLAGE -->
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <label class="block text-gray-700 font-bold mb-3">Choisissez votre emballage :</label>
                        <div class="space-y-2">
                            @foreach($packagingOptions ?? [] as $option)
                                <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-orange-50  transition {{ ($packagingType ?? 'sachet') == $option['type'] ? 'border-orange-500 bg-orange-50' : 'border-gray-200' }}">
                                    <input type="radio" name="packaging" value="{{ $option['value'] }}" 
                                           class="mr-3 w-4 h-4 text-orange-500 packaging-radio"
                                           {{ ($packagingType ?? 'sachet') == $option['type'] ? 'checked' : '' }}>
                                    <span class="flex-1">
                                        <span class="font-semibold">{{ $option['icon'] }} {{ $option['label'] }}</span>
                                    </span>
                                    <span class="text-gray-600 font-semibold">
                                        @if($option['value'] == 0)
                                            Gratuit
                                        @else
                                            {{ number_format($option['value'], 0, ',', ' ') }} FCFA
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-500 mt-2">
                            <i class="fas fa-info-circle"></i> 
                            Prix total de l'emballage = {{ number_format($packagingPerUnit ?? 0, 0, ',', ' ') }} FCFA × {{ $totalQuantity ?? 0 }} plat(s)
                        </p>
                    </div>
                    
                    <!-- CHOIX DU NUMÉRO WHATSAPP -->
                    <div class="mb-4 p-4 bg-green-50 rounded-lg border border-green-200">
                        <label class="block text-gray-700 font-bold mb-3">
                            <i class="fab fa-whatsapp text-green-500 mr-2"></i>
                            Envoyer la commande sur :
                        </label>
                        <div class="space-y-2">
                            @foreach($whatsappNumbers as $whatsapp)
                                <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-green-50 transition {{ $loop->first ? 'border-green-500 bg-green-50' : 'border-gray-200' }}">
                                    <input type="radio" name="whatsapp_number" value="{{ $whatsapp['number'] }}" 
                                           class="mr-3 w-4 h-4 text-green-500"
                                           {{ $loop->first ? 'checked' : '' }}>
                                    <span class="flex-1">
                                        <span class="font-semibold">
                                            <i class="fab fa-whatsapp text-green-500 mr-2"></i>
                                            {{ $whatsapp['label'] }}
                                        </span>
                                    </span>
                                    <span class="text-green-600 font-bold">
                                        <i class="fas fa-check-circle"></i>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <p class="text-xs text-gray-500 mt-2">
                            <i class="fas fa-info-circle"></i> 
                            La commande sera envoyée sur le numéro WhatsApp que vous avez sélectionné
                        </p>
                    </div>
                    
                    <button type="submit" class="w-full bg-green-500 text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-600 transition flex items-center justify-center text-lg">
                        <i class="fab fa-whatsapp mr-3 text-2xl"></i>
                        Confirmer et envoyer sur WhatsApp
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    updateTotal();
    
    // ✅ Mise à jour de la livraison
    const deliveryRadios = document.querySelectorAll('.delivery-zone');
    const deliveryDisplay = document.getElementById('deliveryDisplay');
    const totalDisplay = document.getElementById('totalDisplay');
    const deliveryFeeInput = document.getElementById('deliveryFeeInput');
    const subtotal = {{ $subtotal ?? 0 }};
    
    deliveryRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.checked) {
                const price = parseInt(this.dataset.price);
                deliveryFeeInput.value = price;
                
                // Mettre à jour l'affichage
                const packagingRadios = document.querySelectorAll('.packaging-radio');
                let packaging = 0;
                packagingRadios.forEach(pr => {
                    if (pr.checked) {
                        packaging = parseInt(pr.value);
                    }
                });
                
                const totalQuantity = {{ $totalQuantity ?? 0 }};
                const packagingTotal = packaging * totalQuantity;
                const total = subtotal + packagingTotal + price;
                
                deliveryDisplay.textContent = price.toLocaleString() + ' FCFA';
                totalDisplay.textContent = total.toLocaleString() + ' FCFA';
            }
        });
    });
    
    // ✅ Mise à jour de l'emballage
    const packagingRadios = document.querySelectorAll('.packaging-radio');
    packagingRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            updateTotal();
        });
    });
});

function updateTotal() {
    const subtotal = {{ $subtotal ?? 0 }};
    const deliveryRadios = document.querySelectorAll('.delivery-zone');
    const packagingRadios = document.querySelectorAll('.packaging-radio');
    const packagingDisplay = document.getElementById('packagingDisplay');
    const totalDisplay = document.getElementById('totalDisplay');
    const deliveryDisplay = document.getElementById('deliveryDisplay');
    const deliveryFeeInput = document.getElementById('deliveryFeeInput');
    
    let packaging = 0;
    packagingRadios.forEach(radio => {
        if (radio.checked) {
            packaging = parseInt(radio.value);
        }
    });
    
    let delivery = 0;
    deliveryRadios.forEach(radio => {
        if (radio.checked) {
            delivery = parseInt(radio.dataset.price);
            deliveryFeeInput.value = delivery;
        }
    });
    
    const totalQuantity = {{ $totalQuantity ?? 0 }};
    const packagingTotal = packaging * totalQuantity;
    const total = subtotal + packagingTotal + delivery;
    
    packagingDisplay.textContent = packagingTotal > 0 ? packagingTotal.toLocaleString() + ' FCFA' : '0 FCFA';
    deliveryDisplay.textContent = delivery > 0 ? delivery.toLocaleString() + ' FCFA' : '0 FCFA';
    totalDisplay.textContent = total.toLocaleString() + ' FCFA';
}
</script>

@endsection