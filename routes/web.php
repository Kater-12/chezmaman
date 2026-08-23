<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MenuController;

// Page d'accueil
Route::get('/', [ProductController::class, 'index'])->name('home');

// Route du menu (une seule !)
Route::get('/menu', [ProductController::class, 'menu'])->name('menu');

// Routes du panier
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/update', [CartController::class, 'update'])->name('cart.update');

Route::delete('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/cart/update-packaging', [CartController::class, 'updatePackaging'])->name('cart.update.packaging');
// Routes du checkout
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::post('/checkout/update-delivery', [CheckoutController::class, 'updateDelivery'])->name('checkout.update.delivery');