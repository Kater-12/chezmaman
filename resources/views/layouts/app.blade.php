{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Marquis Chez Maman Winners - Fastfood & Livraison Cotonou/Calavi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');
        body { font-family: 'Poppins', sans-serif; }
        .hero-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .cart-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 12px;
            font-weight: bold;
        }
        .product-card:hover {
            transform: translateY(-5px);
            transition: all 0.3s ease;
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-utensils text-3xl text-orange-500"></i>
                    <h1 class="text-2xl font-bold text-gray-800"> Marquis Chez <span class="text-orange-500">Maman Winners</span></h1>
                </div>
                
                <nav class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-600 hover:text-orange-500 transition">Accueil</a>
                    <a href="{{ route('menu') }}" class="text-gray-600 hover:text-orange-500 transition">Menu</a>
                    <a href="{{ route('cart') }}" class="text-gray-600 hover:text-orange-500 transition relative">
                        <i class="fas fa-shopping-cart text-xl"></i>
                        <span class="cart-badge" id="cart-count">{{ \App\Helpers\CartHelper::getCartCount() }}</span>
                    </a>
                </nav>
                
                <div class="flex items-center space-x-4">
                    <a href="https://wa.me/2290167361400" class="bg-green-500 text-white px-4 py-2 rounded-lg flex items-center space-x-2 hover:bg-green-600 transition">
                        <i class="fab fa-whatsapp"></i>
                        <span>WhatsApp</span>
                        <a href="https://wa.me/2290195313398" class="bg-green-500 text-white px-4 py-2 rounded-lg flex items-center space-x-2 hover:bg-green-600 transition">
                        <i class="fab fa-whatsapp"></i>
                        <span>WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white mt-16">
        <div class="container mx-auto px-4 py-12">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Marquis Chez Maman Winners</h3>
                    <p class="text-gray-400">Fastfood en ligne avec livraison rapide sur Cotonou et Calavi. Des mets succulents préparés avec des ingrédients frais et locaux.</p>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-4">Liens utiles</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-orange-500">Accueil</a></li>
                        <li><a href="{{ route('menu') }}" class="text-gray-400 hover:text-orange-500">Menu</a></li>
                        <li><a href="{{ route('cart') }}" class="text-gray-400 hover:text-orange-500">Panier</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-4">Contact</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Cotonou & Calavi, Bénin</li>
                        <li><i class="fas fa-phone mr-2"></i> +229 01 67 36 14 00</li>
                        <li><i class="fas fa-phone mr-2"></i> +229 01 95 31 33 98</li>
                        <li><i class="fas fa-clock mr-2"></i> 09H - 22H (Livraison dès 12H)</li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold mb-4">Horaires</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li>Lundi - Dimanche: 09H - 01H</li>
                        <li>Livraison: 12H - 22H</li>
                        <li>🚚 Livraison  15-30min max</li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2026 Marquis Chez Maman Winners - Tous droits réservés</p>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Update cart count via AJAX
        function updateCartCount() {
            $.get('/cart/count', function(data) {
                $('#cart-count').text(data.count);
            });
        }
    </script>
    @stack('scripts')
</body>
</html>