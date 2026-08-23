{{-- resources/views/menu.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold text-center mb-4">Notre Menu</h1>
    <p class="text-center text-gray-600 mb-12">Découvrez nos délicieuses spécialités préparées avec passion</p>
    
    @php
        $groupedProducts = $products->groupBy('category');
    @endphp
    
    @foreach($groupedProducts as $category => $products)
        <div id="{{ strtolower($category) }}" class="mb-16">
            <h2 class="text-3xl font-bold mb-8 text-orange-600 border-b-2 border-orange-200 pb-2">{{ ucfirst($category) }}</h2>
            <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="bg-white rounded-lg overflow-hidden shadow-lg product-card transition hover:shadow-xl">
                        <img src="{{ $product->image_url ?? 'https://via.placeholder.com/400x300/FFA500/ffffff?text=Menu' }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-48 object-cover">
                        <div class="p-4">
                            <h3 class="text-lg font-bold mb-2">{{ $product->name }}</h3>
                            <p class="text-gray-600 text-sm mb-3">{{ $product->description ?? '' }}</p>
                            
                            <p class="text-2xl font-bold text-orange-600 mb-3">{{ number_format($product->price, 0, ',', ' ') }} FCFA</p>
                            
                            <div class="flex items-center space-x-2 mb-3">
                                <label class="text-sm font-medium">Quantité:</label>
                                <input type="number" class="quantity-input w-20 border border-gray-300 rounded-lg px-2 py-1 text-center" value="1" min="1">
                            </div>
                            
                            <button class="add-to-cart w-full bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition font-semibold" 
                                    data-id="{{ $product->id }}" 
                                    data-name="{{ $product->name }}" 
                                    data-price="{{ $product->price }}">
                                <i class="fas fa-cart-plus mr-2"></i> Ajouter au panier
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Ajout au panier - Version SIMPLE et fonctionnelle
    $('.add-to-cart').on('click', function(e) {
        e.preventDefault();
        
        const $btn = $(this);
        const $card = $btn.closest('.p-4');
        const quantity = parseInt($card.find('.quantity-input').val()) || 1;
        
        // Récupérer les données
        const data = {
            _token: '{{ csrf_token() }}',
            product_id: $btn.data('id'),
            name: $btn.data('name'),
            price: $btn.data('price'),
            quantity: quantity,
            is_custom: false
        };
        
        console.log('📦 Ajout au panier:', data);
        
        // Désactiver le bouton
        $btn.prop('disabled', true);
        $btn.html('<i class="fas fa-spinner fa-spin mr-2"></i> Ajout...');
        
        $.ajax({
            url: '{{ route("cart.add") }}',
            method: 'POST',
            data: data,
            dataType: 'json',
            success: function(response) {
                console.log('✅ Succès:', response);
                
                if (response.success) {
                    // Animation de succès
                    $btn.html('<i class="fas fa-check mr-2"></i> Ajouté !');
                    $btn.removeClass('bg-orange-500').addClass('bg-green-500');
                    
                    setTimeout(function() {
                        $btn.html('<i class="fas fa-cart-plus mr-2"></i> Ajouter au panier');
                        $btn.removeClass('bg-green-500').addClass('bg-orange-500');
                        $btn.prop('disabled', false);
                    }, 1500);
                    
                    // Mettre à jour le compteur
                    if (response.total_items) {
                        $('.cart-count').text(response.total_items);
                    }
                }
            },
            error: function(xhr) {
                console.error('❌ Erreur:', xhr);
                console.error('❌ Réponse:', xhr.responseText);
                
                $btn.prop('disabled', false);
                $btn.html('<i class="fas fa-cart-plus mr-2"></i> Ajouter au panier');
                
                alert('❌ Erreur lors de l\'ajout: ' + xhr.status);
            }
        });
    });
});
</script>
@endpush
@endsection