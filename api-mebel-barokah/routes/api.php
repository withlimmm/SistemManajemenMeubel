<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProdukController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\CustomOrderController;
use App\Http\Controllers\Api\ProfileController;

// ==================== PUBLIC ROUTES ====================

// Auth Routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Kategori Routes (Public)
Route::get('/categories', [ProdukController::class, 'kategori']);
Route::get('/categories/{id}', [ProdukController::class, 'kategoriShow']);

// Produk Routes (Public)
Route::get('/products', [ProdukController::class, 'index']);
Route::get('/products/search', [ProdukController::class, 'search']);
Route::get('/products/{id}', [ProdukController::class, 'show']);
Route::get('/categories/{id}/products', [ProdukController::class, 'produkByKategori']);

// ==================== PROTECTED ROUTES ====================

Route::middleware('auth:sanctum')->group(function () {
    // Auth User
    Route::get('/user', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Profile Management
    Route::post('/user/update-profile-picture', [ProfileController::class, 'updateProfilePicture']);
    Route::post('/user/update-profile', [ProfileController::class, 'updateProfile']);
    Route::post('/user/change-password', [ProfileController::class, 'changePassword']);

    // Cart
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'add']);
    Route::put('/cart/{id}', [CartController::class, 'updateQuantity']);
    Route::delete('/cart/{id}', [CartController::class, 'remove']);

    // Checkout & Pesanan
    Route::post('/checkout', [CheckoutController::class, 'checkout']);
    Route::get('/pesanan', [CheckoutController::class, 'listPesanan']);
    Route::post('/pesanan/{id}/bukti-transfer', [CheckoutController::class, 'uploadBuktiTransfer']);

    // Request Custom
    Route::get('/custom-request', [CustomOrderController::class, 'index']);
    Route::post('/custom-request', [CustomOrderController::class, 'store']);
});
