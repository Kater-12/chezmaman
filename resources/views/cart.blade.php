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
    
    @if(empty($cart))
        <div class="text-center py-12">
            <i class="fas fa-shopping-cart text-6xl text-gray-400 mb-4"></i>
            <p class="text-xl text-gray-600">Votre panier est vide</p>
            <a href="{{ route('menu') }}" class="inline-block mt-4 bg-orange-500 text-white px-6 py-2 rounded-lg">Commencer mes commandes</a>
        </div>
    @else
        <div class="grid lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                @foreach($cart as $id => $item)
                    <div class="bg-white rounded-lg shadow-md p-4 mb-4 cart-item" data-id="{{ $id }}">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="text-lg font-bold">{{ $item['name'] }}</h3>
                                <p class="text-gray-600">
                                    @if($item['is_custom'])
                                        Prix personnalisé: {{ number_format($item['price'], 0, ',', ' ') }} FCFA
                                    @else
                                        {{ number_format($item['price'], 0, ',', ' ') }} FCFA / unité
                                    @endif
                                </p>
                                <div class="flex items-center space-x-3 mt-2">
                                    <label class="text-sm">Quantité:</label>
                                    <input type="number" value="{{ $item['quantity'] }}" min="1" class="quantity-input w-20 border border-gray-300 rounded-lg px-2 py-1 text-center" data-id="{{ $id }}">
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-xl font-bold text-orange-600">{{ number_format($item['price'] * $item['quantity'], 0, ',', ' ') }} FCFA</p>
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
                    <div class="space-y-2 mb-4">
                        <div class="flex justify-between">
                            <span>Sous-total:</span>
                            <span class="font-semibold">{{ number_format($subtotal, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Emballage:</span>
                            <span class="font-semibold">{{ number_format($packagingFee, 0, ',', ' ') }} FCFA</span>
                        </div>
                        
                        <div class="flex justify-between">
                            <span>Livraison:</span>
                            <span class="font-semibold">{{ number_format($deliveryFee, 0, ',', ' ') }} FCFA</span>
                        </div>
                        <div class="border-t pt-2 mt-2">
                            <div class="flex justify-between text-xl font-bold">
                                <span>Total:</span>
                                <span class="text-orange-600">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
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
<script>
    // Update quantity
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
                location.reload();
            }
        });
    });
    
    // Remove item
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
</script>
@endpush
@endsection