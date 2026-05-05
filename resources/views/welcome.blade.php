{{-- resources/views/welcome.blade.php --}}
@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="hero-gradient text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-4">Chez Maman Winners</h1>
            <p class="text-xl mb-8">Fastfood en ligne - Livraison express à Cotonou & Calavi</p>
            <div class="flex justify-center space-x-4">
                <a href="{{ route('menu') }}" class="bg-orange-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-orange-600 transition">
                    Commander maintenant
                </a>
                <a href="tel:+2290169071566" class="bg-transparent border-2 border-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-gray-800 transition">
                    Appeler
                </a>
            </div>
        </div>
    </div>

    <!-- Features -->
    <div class="container mx-auto px-4 py-16">
        <div class="grid md:grid-cols-4 gap-8">
            <div class="text-center">
                <i class="fas fa-chef-hat text-5xl text-orange-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-2">Chefs Experts</h3>
                <p class="text-gray-600">Des chefs talentueux pour vous servir des mets succulents</p>
            </div>
            <div class="text-center">
                <i class="fas fa-leaf text-5xl text-orange-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-2">Ingrédients Frais</h3>
                <p class="text-gray-600">100% naturels, locaux et frais chaque jour</p>
            </div>
            <div class="text-center">
                <i class="fas fa-rocket text-5xl text-orange-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-2">Livraison Rapide</h3>
                <p class="text-gray-600">30 minutes maximum sur Cotonou & Calavi</p>
            </div>
            <div class="text-center">
                <i class="fas fa-headset text-5xl text-orange-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-2">Service Client</h3>
                <p class="text-gray-600">Disponible 7j/7 pour vous servir</p>
            </div>
        </div>
    </div>

    <!-- Nos Spécialités -->
    <div class="bg-gray-100 py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Nos Spécialités</h2>
            <div class="grid md:grid-cols-4 gap-6">
                <div class="bg-white rounded-lg overflow-hidden shadow-lg product-card transition">
                    <img src="https://images.unsplash.com/photo-1589302168068-964664d93dc0?w=400&h=300&fit=crop" alt="Attièkè" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-bold mb-2">Attièkè</h3>
                        <p class="text-gray-600 mb-4">Notre spécialité ivoirienne</p>
                        <a href="{{ route('menu') }}#attièkè" class="bg-orange-500 text-white px-4 py-2 rounded inline-block">Découvrir</a>
                    </div>
                </div>
                <div class="bg-white rounded-lg overflow-hidden shadow-lg product-card transition">
                    <img src="https://images.unsplash.com/photo-1589302168068-964664d93dc0?w=400&h=300&fit=crop" alt="Akassa" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-bold mb-2">Akassa</h3>
                        <p class="text-gray-600 mb-4">Tradition béninoise</p>
                        <a href="{{ route('menu') }}#akassa" class="bg-orange-500 text-white px-4 py-2 rounded inline-block">Découvrir</a>
                    </div>
                </div>
                <div class="bg-white rounded-lg overflow-hidden shadow-lg product-card transition">
                    <img src="https://images.unsplash.com/photo-1586201375761-83865001e8ac?w=400&h=300&fit=crop" alt="Riz" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-bold mb-2">Riz</h3>
                        <p class="text-gray-600 mb-4">Variété de garnitures</p>
                        <a href="{{ route('menu') }}#riz" class="bg-orange-500 text-white px-4 py-2 rounded inline-block">Découvrir</a>
                    </div>
                </div>
                <div class="bg-white rounded-lg overflow-hidden shadow-lg product-card transition">
                    <img src="https://images.unsplash.com/photo-1586201375761-83865001e8ac?w=400&h=300&fit=crop" alt="Piron" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-bold mb-2">Piron</h3>
                        <p class="text-gray-600 mb-4">Délicieuse pâte de maïs</p>
                        <a href="{{ route('menu') }}#piron" class="bg-orange-500 text-white px-4 py-2 rounded inline-block">Découvrir</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="container mx-auto px-4 py-16 text-center">
        <h2 class="text-3xl font-bold mb-4">Prêt à commander ?</h2>
        <p class="text-xl text-gray-600 mb-8">Contactez-nous maintenant ! Livraison en 30 minutes maximum garantie</p>
        <div class="flex justify-center space-x-4">
            <a href="tel:+2290169071566" class="bg-green-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-green-600 transition inline-flex items-center">
                <i class="fas fa-phone mr-2"></i> Appeler
            </a>
            <a href="{{ route('menu') }}" class="bg-orange-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-orange-600 transition">
                Voir le menu
            </a>
        </div>
    </div>
@endsection