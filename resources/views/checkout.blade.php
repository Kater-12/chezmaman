{{-- resources/views/checkout.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">Validation de la commande</h1>
    
    <div class="grid lg:grid-cols-2 gap-8">
        <!-- Order Summary -->
        <div>
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold mb-4">Votre commande</h2>
                
                @foreach($cart as $item)
                    <div class="flex justify-between mb-3 pb-3 border-b">
                        <div>
                            <span class="font-semibold">{{ $item['name'] }}</span>
                            <span class="text-gray-600 text-sm"> x{{ $item['quantity'] }}</span>
                        </div>
                        <span>{{ number_format($item['price'] * $item['quantity'], 0, ',', ' ') }} FCFA</span>
                    </div>
                @endforeach
                
                <div class="space-y-2 mt-4">
                    <div class="flex justify-between">
                        <span>Sous-total:</span>
                        <span>{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="flex justify-between">
                        <span>📦 Emballage:</span>
                        <span>{{ number_format($packagingFee, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="flex justify-between">
                        <span>🚚 Livraison:</span>
                        <span>{{ number_format($deliveryFee, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="border-t pt-2 mt-2">
                        <div class="flex justify-between text-xl font-bold">
                            <span>TOTAL:</span>
                            <span class="text-orange-600">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Checkout Form -->
        <div>
            <form action="{{ route('checkout.store') }}" method="POST" id="checkoutForm">
                @csrf
                
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h2 class="text-xl font-bold mb-4">Informations de livraison</h2>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Nom complet *</label>
                        <input type="text" name="customer_name" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-orange-500">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Téléphone *</label>
                        <input type="tel" name="phone" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-orange-500" placeholder="+229 XX XX XX XX">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Adresse de livraison *</label>
                        <textarea name="address" required rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-orange-500" placeholder="Votre adresse complète à Cotonou ou Calavi"></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 mb-2">Instructions spéciales</label>
                        <textarea name="instructions" rows="3" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:border-orange-500" placeholder="Ex: Sans piment, sans oignon, sans mayonnaise, sans cube, etc..."></textarea>
                        <p class="text-xs text-gray-500 mt-1">Indiquez ici vos préférences (piment, oignon, mayonnaise, etc.)</p>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-gray-700 mb-3">Mode de paiement *</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="radio" name="payment_method" value="livraison" required class="mr-3">
                                <span class="font-semibold">💰 Paiement à la livraison</span>
                                <span class="text-gray-600 text-sm ml-2">(Payer à la réception)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="payment_method" value="transfert" required class="mr-3">
                                <span class="font-semibold">💸 Transfert immédiat</span>
                                <span class="text-gray-600 text-sm ml-2">(Payer par Mobile Money ou virement)</span>
                            </label>
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 transition text-lg font-semibold">
                        <i class="fab fa-whatsapp mr-2"></i>
                        Confirmer et envoyer sur WhatsApp
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked');
        if (!paymentMethod) {
            e.preventDefault();
            alert('Veuillez choisir un mode de paiement');
            return false;
        }
        
        // Show loading
        const btn = this.querySelector('button[type="submit"]');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Envoi en cours...';
    });
</script>
@endpush
@endsection