{{-- resources/views/welcome.blade.php --}}
@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="hero-gradient text-white py-20">
        <div class="container mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-4">Marquis Chez Maman Winners</h1>
            <p class="text-xl mb-8">Fastfood en ligne - Livraison express à Cotonou & Calavi  Regalez vous du gôut authentique de nos mets </p>
            <div class="flex justify-center space-x-4">
                <a href="{{ route('menu') }}" class="bg-orange-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-orange-600 transition">
                    Commander maintenant
                </a>
                <a href="https://wa.me/2290167361400" target="_blank" class="bg-green-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-green-600 transition inline-flex items-center">
                    <i class="fab fa-whatsapp mr-2"></i> WhatsApp
                </a>
                <a href="https://wa.me/2290195313398" target="_blank" class="bg-green-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-green-600 transition inline-flex items-center">
                    <i class="fab fa-whatsapp mr-2"></i> WhatsApp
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
                <p class="text-gray-600">15-30 minutes maximum sur Cotonou & Calavi</p>
            </div>
            <div class="text-center">
                <i class="fas fa-headset text-5xl text-orange-500 mb-4"></i>
                <h3 class="text-xl font-bold mb-2">Service Client</h3>
                <p class="text-gray-600">Disponible 7j/7 pour vous servir</p>
            </div>
        </div>
    </div>

    <!-- Service Traiteur -->
    <div class="bg-orange-50 py-16">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <span class="text-orange-500 font-semibold text-sm uppercase tracking-wider">Service Traiteur</span>
                <h2 class="text-3xl font-bold mt-2">Pour vos Événements Spéciaux</h2>
                <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Nous mettons notre savoir-faire culinaire à votre service pour rendre vos moments inoubliables</p>
            </div>
            <div class="grid md:grid-cols-4 gap-6">
                <!-- Mariage -->
                <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-ring text-3xl text-orange-500"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Mariages</h3>
                    <p class="text-gray-600">Des menus raffinés pour votre jour de bonheur</p>
                </div>
                <!-- Cérémonie -->
                <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-3xl text-orange-500"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Cérémonies</h3>
                    <p class="text-gray-600">Des repas traditionnels pour vos grandes célébrations</p>
                </div>
                <!-- Communion -->
                <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-church text-3xl text-orange-500"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Communions</h3>
                    <p class="text-gray-600">Des buffets adaptés à vos invités</p>
                </div>
                <!-- Autres événements -->
                <div class="bg-white rounded-lg shadow-lg p-6 text-center hover:shadow-xl transition">
                    <div class="w-16 h-16 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-glass-cheers text-3xl text-orange-500"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Autres Événements</h3>
                    <p class="text-gray-600">Anniversaires, baptêmes, fêtes de famille...</p>
                </div>
            </div>
            <div class="text-center mt-8">
                <a href="https://wa.me/2290167361400" target="_blank" class="bg-orange-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-orange-600 transition inline-flex items-center">
                    <i class="fab fa-whatsapp mr-2"></i> Contactez-nous pour votre événement
                </a>
            </div>
        </div>
    </div>

    <!-- Nos Spécialités -->
    <div class="bg-gray-100 py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12">Nos Spécialités</h2>
            <div class="grid md:grid-cols-5 gap-6">
                <!-- Attièkè -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg product-card transition">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTwzK1H_bmnPPH6Sntp4LD-UIBhgI5gxHXeJ10s01HVfokkzaPQFxJiSplnBFbanL6tR4GB_ZeJQYS9IZeR1lcsqHOFMhl806T54Esz27QFkg&s=10" alt="Attièkè" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-bold mb-2">Attièkè</h3>
                        <p class="text-gray-600 mb-4">Notre spécialité ivoirienne</p>
                        <a href="{{ route('menu') }}#attièkè" class="bg-orange-500 text-white px-4 py-2 rounded inline-block">Découvrir</a>
                    </div>
                </div>

                <!-- Couscous -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg product-card transition">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTieeCZTU7we06dqLNm18b7-9oDVrxRwWpbmQRPO45qh3G8QrrQVh6Q6nPrzAw3SG5VWN3FlwL7z11qjE3Yea9GLjp5MJPcSTFapxnqGjt7&s=10" alt="Couscous" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-bold mb-2">Couscous</h3>
                        <p class="text-gray-600 mb-4">Délicieux couscous aux saveurs authentiques</p>
                        <a href="{{ route('menu') }}#couscous" class="bg-orange-500 text-white px-4 py-2 rounded inline-block">Découvrir</a>
                    </div>
                </div>

                <!-- Akassa -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg product-card transition">
                    <img src="data:image/jpeg;base64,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" alt="Akassa" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-bold mb-2">Akassa</h3>
                        <p class="text-gray-600 mb-4">Tradition béninoise</p>
                        <a href="{{ route('menu') }}#akassa" class="bg-orange-500 text-white px-4 py-2 rounded inline-block">Découvrir</a>
                    </div>
                </div>

                <!-- Riz -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg product-card transition">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTk1E5kflXhLV-teWw4d6_vGDDUrb2jWvdQcXQvGtdCZg&s=10" alt="Riz" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="text-xl font-bold mb-2">Riz</h3>
                        <p class="text-gray-600 mb-4">Variété de garnitures</p>
                        <a href="{{ route('menu') }}#riz" class="bg-orange-500 text-white px-4 py-2 rounded inline-block">Découvrir</a>
                    </div>
                </div>

                <!-- Piron -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg product-card transition">
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSMN52iJ5mEEdPnOIKlGWsuMWuB572jo9pCr4sws0zR2Q&s=10" alt="Piron" class="w-full h-48 object-cover">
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
        <p class="text-xl text-gray-600 mb-8">Contactez-nous maintenant ! Livraison en 15-30 minutes maximum garantie</p>
        <div class="flex justify-center space-x-4 flex-wrap gap-4">
            <a href="https://wa.me/2290167361400" target="_blank" class="bg-green-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-green-600 transition inline-flex items-center">
                <i class="fab fa-whatsapp mr-2"></i> WhatsApp 1
            </a>
            <a href="https://wa.me/2290195313398" target="_blank" class="bg-green-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-green-600 transition inline-flex items-center">
                <i class="fab fa-whatsapp mr-2"></i> WhatsApp 2
            </a>
            <a href="{{ route('menu') }}" class="bg-orange-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-orange-600 transition">
                Voir le menu
            </a>
        </div>
    </div>
@endsection