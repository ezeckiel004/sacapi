<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ThemeController;
use App\Http\Controllers\Api\CouponController;
use App\Http\Controllers\Api\ContactController;

/**
 * @OA\Info(
 *     title="Maison Aura API",
 *     version="1.0.0",
 *     description="API complète pour la boutique de luxe Maison Aura - Gestion de produits, panier, commandes, avis et dashboard admin",
 *     @OA\Contact(
 *         email="contact@maisonaura.com"
 *     )
 * )
 *
 * @OA\Server(
 *     url="http://localhost:8000",
 *     description="Serveur de développement"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="sanctum",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Token d'authentification Sanctum (Bearer {token})"
 * )
 */

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);
// Themes
Route::get('/themes', [ThemeController::class, 'index']);
Route::get('/themes/active', [ThemeController::class, 'active']);
Route::post('/coupons/validate', [CouponController::class, 'validate']);

// Contacts (public write)
Route::post('/contacts', [ContactController::class, 'store']);

// Product reviews
Route::get('/products/{productId}/reviews', [ReviewController::class, 'index']);
Route::post('/products/{productId}/reviews', [ReviewController::class, 'store']);

// Cart (supports authenticated & guest via session_id)
Route::post('/cart', [CartController::class, 'store']);
Route::put('/cart/{id}', [CartController::class, 'update']);
Route::delete('/cart/clear', [CartController::class, 'clear']);
Route::delete('/cart/{id}', [CartController::class, 'destroy']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/update-profile', [AuthController::class, 'updateProfile']);
        Route::post('/change-password', [AuthController::class, 'changePassword']);
    });

    // Cart (authenticated user cart)
    Route::get('/cart', [CartController::class, 'index']);

    // Orders
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::post('/orders', [OrderController::class, 'store']);

    // Reviews

    // Themes
    Route::post('/themes/{id}/activate', [ThemeController::class, 'activate']);

    // Admin routes
    Route::middleware('admin')->group(function () {

        // Products CRUD
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{id}', [ProductController::class, 'update']);
        Route::delete('/products/{id}', [ProductController::class, 'destroy']);
        Route::post('/products/{id}/stock', [ProductController::class, 'updateStock']);
        Route::post('/upload', [ProductController::class, 'uploadImage']);

        // Categories CRUD
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{id}', [CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

        // Orders management
        Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus']);
        Route::delete('/orders/{id}', [OrderController::class, 'destroy']);

        // Reviews moderation
        Route::get('/reviews', [ReviewController::class, 'adminIndex']);
        Route::put('/reviews/{id}', [ReviewController::class, 'update']);
        Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);

        // Admins management
        Route::get('/admins', function () {
            return response()->json(\App\Models\User::where('is_admin', true)->get());
        });
        Route::delete('/admins/{id}', function ($id) {
            $user = \App\Models\User::findOrFail($id);
            if ($user->email !== 'zinadelice24@gmail.com') {
                $user->delete();
            }
            return response()->json(['message' => 'Admin révoqué']);
        });

        // Dashboard
        Route::get('/dashboard/stats', [DashboardController::class, 'stats']);
        Route::get('/dashboard/revenue', [DashboardController::class, 'revenue']);
        Route::get('/dashboard/low-stock', [DashboardController::class, 'lowStock']);
        Route::get('/dashboard/recent-activity', [DashboardController::class, 'recentActivity']);

        // Contacts management
        Route::get('/contacts', [ContactController::class, 'index']);
        Route::post('/contacts/{id}/reply', [ContactController::class, 'reply']);

        // Themes management
        Route::put('/themes/{id}', [ThemeController::class, 'update']);

        // Coupons CRUD
        Route::get('/coupons', [CouponController::class, 'index']);
        Route::post('/coupons', [CouponController::class, 'store']);
        Route::put('/coupons/{id}', [CouponController::class, 'update']);
        Route::delete('/coupons/{id}', [CouponController::class, 'destroy']);
    });
});
