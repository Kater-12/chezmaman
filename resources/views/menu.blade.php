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
            <h2 class="text-3xl font-bold mb-8 text-orange-600 border-b-2 border-orange-200 pb-2">{{ $category }}</h2>
            <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <div class="bg-white rounded-lg overflow-hidden shadow-lg product-card transition">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                        <div class="p-4">
                            <h3 class="text-lg font-bold mb-2">{{ $product->name }}</h3>
                            <p class="text-gray-600 text-sm mb-3">{{ $product->description }}</p>
                            
                            @if($product->is_custom_price)
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Prix personnalisé (FCFA)</label>
                                    <input type="number" id="custom_price_{{ $product->id }}" class="w-full border border-gray-300 rounded-lg px-3 py-2" placeholder="Entrez le prix">
                                </div>
                                <p class="text-xs text-gray-500 mb-3">* Prix à définir par le client</p>
                            @else
                                <p class="text-2xl font-bold text-orange-600 mb-3">{{ number_format($product->price, 0, ',', ' ') }} FCFA</p>
                            @endif
                            
                            <form action="{{ route('cart.add') }}" method="POST" class="add-to-cart-form">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="custom_price" class="custom-price-input" value="">
                                <div class="flex items-center space-x-2 mb-3">
                                    <label class="text-sm">Quantité:</label>
                                    <input type="number" name="quantity" value="1" min="1" class="w-20 border border-gray-300 rounded-lg px-2 py-1 text-center">
                                </div>
                                <button type="submit" class="w-full bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600 transition flex items-center justify-center space-x-2">
                                    <i class="fas fa-cart-plus"></i>
                                    <span>Ajouter au panier</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>

@push('scripts')
<script>
    // Handle custom price for Aloco
    document.querySelectorAll('.add-to-cart-form').forEach(form => {
        const productId = form.querySelector('input[name="product_id"]').value;
        const customPriceInput = form.querySelector('.custom-price-input');
        const priceField = document.getElementById(`custom_price_${productId}`);
        
        if (priceField) {
            form.addEventListener('submit', function(e) {
                const price = priceField.value;
                if (!price || price <= 0) {
                    e.preventDefault();
                    alert('Veuillez entrer un prix pour l\'Aloco');
                    return false;
                }
                customPriceInput.value = price;
            });
        }
    });
</script>
@endpush
@endsection