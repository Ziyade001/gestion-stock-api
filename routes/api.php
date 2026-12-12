<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockThresholdController;
use App\Http\Controllers\SupplyController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\StockHistoryController;

// Connexion publique
Route::post('/login', [AuthController::class, 'login']);

// Routes accessibles uniquement aux utilisateurs connectés
Route::middleware('auth:sanctum')->group(function () {

    // Profil, déconnexion et changement du mot de passe
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::post(
        '/change-password',
        [AuthController::class, 'changePassword']
    );

    // Fonctionnalités métier : mot de passe temporaire interdit
    Route::middleware('password.changed')->group(function () {

        // Administration : manager uniquement
        Route::middleware('role:manager')->group(function () {

            // Gestion des magasins
            Route::apiResource('stores', StoreController::class)
                ->only(['index', 'store', 'show', 'update']);

            // Gestion des articles
            Route::apiResource('articles', ArticleController::class)
                ->only(['index', 'store', 'show', 'update']);

            // Gestion des vendeurs
            Route::apiResource('sellers', SellerController::class)
                ->only(['index', 'store', 'show', 'update']);

            // Modification des seuils
            Route::put(
                'stores/{store}/stocks/{article}/threshold',
                [StockThresholdController::class, 'update']
            );

            // Approvisionnements
            Route::post(
                'stores/{store}/supplies',
                [SupplyController::class, 'store']
            );

            // Transferts entre magasins
            Route::post('/transfers', [TransferController::class, 'store']);
        });

        // Consultation et ventes : manager ou vendeur
        Route::middleware([
            'role:manager,seller',
            'store.access',
        ])->group(function () {

            // Consultation des stocks
            Route::get(
                'stores/{store}/stocks',
                [StockController::class, 'index']
            );

            Route::get(
                'stores/{store}/stocks/{article}',
                [StockController::class, 'show']
            );

            // Consultation des alertes de stock bas
            Route::get(
                'stores/{store}/low-stock',
                [StockThresholdController::class, 'lowStock']
            );

            // Enregistrement des ventes
            Route::post(
                'stores/{store}/sales',
                [SaleController::class, 'store']
            );

            // Historique des mouvements
            Route::get(
                'stores/{store}/articles/{article}/history',
                [StockHistoryController::class, 'index']
            );
        });
    });
});
