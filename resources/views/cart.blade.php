{{-- resources/views/cart.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-8">Mon Panier</h1>
    
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif
    
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    
    @if(empty($cart))
        <div class="text-center py-12">
            <i class="fas fa-shopping-cart text-6xl text-gray-400 mb-4"></i>
            <p class="text-xl text-gray-600">Votre panier est vide</p>
            <a href="{{ route('menu') }}" class="inline-block mt-4 bg-orange-500 text-white px-6 py-2 rounded-lg">Commencer mes commandes</a>
        </div>
    @else
        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                @php $totalQuantity = 0; @endphp
                @foreach($cart as $id => $item)
                    @php $totalQuantity += $item['quantity']; @endphp
                    <div class="bg-white rounded-lg shadow-md p-4 mb-4 cart-item" data-id="{{ $id }}">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="text-lg font-bold">{{ $item['name'] }}</h3>
                                <p class="text-gray-600">
                                    @if($item['is_custom'] ?? false)
                                        Prix personnalisé: {{ number_format($item['price'], 0, ',', ' ') }} FCFA
                                    @else
                                        {{ number_format($item['price'], 0, ',', ' ') }} FCFA / unité
                                    @endif
                                </p>
                                <div class="flex items-center space-x-3 mt-2">
                                    <label class="text-sm">Quantité:</label>
                                    <input type="number" value="{{ $item['quantity'] }}" min="1" class="quantity-input w-20 border border-gray-300 rounded-lg px-2 py-1 text-center" data-id="{{ $id }}">
                                </div>
                                <p class="text-sm text-gray-500 mt-1">
                                    Prix avec emballage: {{ number_format(($item['price'] + ($packagingPerUnit ?? 0)) * $item['quantity'], 0, ',', ' ') }} FCFA
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="text-xl font-bold text-orange-600">{{ number_format(($item['price'] + ($packagingPerUnit ?? 0)) * $item['quantity'], 0, ',', ' ') }} FCFA</p>
                                <button class="remove-item text-red-500 hover:text-red-700 mt-2" data-id="{{ $id }}">
                                    <i class="fas fa-trash"></i> Supprimer
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                    <h2 class="text-xl font-bold mb-4">Récapitulatif</h2>
                    
                    <!-- CHOIX DE L'EMBALLAGE -->
                    <div class="mb-4 p-4 bg-gray-50 rounded-lg">
                        <label class="block text-gray-700 font-bold mb-3">Choisissez votre emballage :</label>
                        <div class="space-y-2">
                            @foreach($packagingOptions as $option)
                                <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-orange-50 transition {{ $packagingType == $option['type'] ? 'border-orange-500 bg-orange-50' : 'border-gray-200' }}">
                                    <input type="radio" name="packaging" value="{{ $option['value'] }}" 
                                           class="mr-3 w-4 h-4 text-orange-500 packaging-radio"
                                           {{ $packagingType == $option['type'] ? 'checked' : '' }}
                                           data-type="{{ $option['type'] }}">
                                    <span class="flex-1">
                                        <span class="font-semibold">{{ $option['icon'] }} {{ $option['label'] }}</span>
                                    </span>
                                    <span class="text-gray-600">
                                        @if($option['value'] == 0)
                                            Gratuit
                                        @else
                                            {{ number_format($option['value'], 0, ',', ' ') }} FCFA / unité
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <p class="text-sm text-gray-500 mt-2">
                            <i class="fas fa-info-circle"></i> 
                            Prix total de l'emballage = {{ number_format($packagingPerUnit ?? 0, 0, ',', ' ') }} FCFA × {{ $totalQuantity }} plat(s) = {{ number_format($packagingFee, 0, ',', ' ') }} FCFA
                        </p>
                    </div>
                    
                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between">
                            <span>Sous-total:</span>
                            <span class="font-semibold">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between">
                            <span>📦 Emballage (×{{ $totalQuantity }}):</span>
                            <span class="font-semibold" id="packagingDisplay">{{ number_format($packagingFee, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between">
                            <span>🚚 Livraison:</span>
                            <span class="font-semibold">{{ number_format($deliveryFee, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="border-t pt-2 mt-2">
                            <div class="flex justify-between text-xl font-bold">
                                <span>Total:</span>
                                <span class="text-orange-600" id="totalDisplay">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('checkout') }}" class="block w-full bg-orange-500 text-white text-center px-6 py-3 rounded-lg hover:bg-orange-600 transition">
                        Valider mes commandes
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Calculer le sous-total des plats
    function getSubtotal() {
        let subtotal = 0;
        $('.cart-item').each(function() {
            const priceText = $(this).find('.text-orange-600').first().text().replace(/\s/g, '').replace('FCFA', '');
            const price = parseInt(priceText.replace(/\s/g, ''));
            if (!isNaN(price)) {
                subtotal += price;
            }
        });
        return subtotal;
    }
    
    // Mettre à jour l'emballage
    function updatePackaging() {
        const selectedRadio = $('input[name="packaging"]:checked');
        if (selectedRadio.length === 0) return;
        
        const packagingValue = parseInt(selectedRadio.val());
        const packagingType = selectedRadio.data('type');
        
        $.ajax({
            url: '{{ route("cart.update.packaging") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                packaging: packagingValue
            },
            success: function(response) {
                if (response.success) {
                    // Mettre à jour l'affichage
                    const totalQuantity = response.total_quantity;
                    const packagingFee = response.packaging_fee;
                    
                    $('#packagingDisplay').text(packagingFee.toLocaleString() + ' FCFA');
                    
                    // Mettre à jour le total
                    const subtotal = parseInt($('.flex.justify-between .font-semibold').first().text().replace(/\s/g, '').replace('FCFA', ''));
                    const delivery = 1000;
                    const total = subtotal + packagingFee + delivery;
                    $('#totalDisplay').text(total.toLocaleString() + ' FCFA');
                    
                    // Mettre à jour les prix des articles avec l'emballage
                    $('.cart-item').each(function() {
                        const item = $(this);
                        const qty = parseInt(item.find('.quantity-input').val());
                        const basePriceText = item.find('.text-gray-600').text();
                        const basePriceMatch = basePriceText.match(/(\d+)/);
                        let basePrice = 0;
                        if (basePriceMatch) {
                            basePrice = parseInt(basePriceMatch[0].replace(/\s/g, ''));
                        }
                        const totalPrice = (basePrice + packagingValue) * qty;
                        item.find('.text-orange-600').text(totalPrice.toLocaleString() + ' FCFA');
                        item.find('.text-gray-500').text('Prix avec emballage: ' + ((basePrice + packagingValue) * qty).toLocaleString() + ' FCFA');
                    });
                    
                    // Mettre à jour le sous-total
                    updateSubtotal();
                }
            }
        });
    }
    
    // Mettre à jour le sous-total
    function updateSubtotal() {
        let subtotal = 0;
        $('.cart-item .text-orange-600').each(function() {
            const text = $(this).text().replace(/\s/g, '').replace('FCFA', '');
            const price = parseInt(text);
            if (!isNaN(price)) {
                subtotal += price;
            }
        });
        $('.flex.justify-between .font-semibold').first().text(subtotal.toLocaleString() + ' FCFA');
        
        // Mettre à jour le total
        const packagingFeeText = $('#packagingDisplay').text().replace(/\s/g, '').replace('FCFA', '');
        const packagingFee = parseInt(packagingFeeText) || 0;
        const delivery = 1000;
        const total = subtotal + packagingFee + delivery;
        $('#totalDisplay').text(total.toLocaleString() + ' FCFA');
    }
    
    // Changement de quantité
    $('.quantity-input').on('change', function() {
        const productId = $(this).data('id');
        const quantity = $(this).val();
        
        $.ajax({
            url: '{{ route("cart.update") }}',
            method: 'PUT',
            data: {
                _token: '{{ csrf_token() }}',
                product_id: productId,
                quantity: quantity
            },
            success: function() {
                // Mettre à jour l'emballage après changement de quantité
                updatePackaging();
            }
        });
    });
    
    // Supprimer un article
    $('.remove-item').on('click', function() {
        const productId = $(this).data('id');
        
        if (confirm('Supprimer cet article du panier ?')) {
            $.ajax({
                url: '{{ route("cart.remove") }}',
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}',
                    product_id: productId
                },
                success: function() {
                    location.reload();
                }
            });
        }
    });
    
    // Changement d'emballage
    $('.packaging-radio').on('change', function() {
        updatePackaging();
    });
});
</script>
@endpush
@endsection