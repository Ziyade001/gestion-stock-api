<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StoreController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\StockThresholdController;
use App\Http\Controllers\SupplyController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\StockHistoryController;

// Gestion des magasins
Route::apiResource('stores', StoreController::class)
    ->only(['index', 'store', 'show', 'update']);

// Gestion des articles
Route::apiResource('articles', ArticleController::class)
    ->only(['index', 'store', 'show', 'update']);

// Gestion des vendeurs
Route::apiResource('sellers', SellerController::class)
    ->only(['index', 'store', 'show', 'update']);

// Consultation des stocks
Route::get('stores/{store}/stocks', [StockController::class, 'index']);

Route::get('stores/{store}/stocks/{article}', [StockController::class, 'show']);

// Gestion des seuils et alertes
Route::get('stores/{store}/low-stock', [StockThresholdController::class, 'lowStock']);

Route::put(
    'stores/{store}/stocks/{article}/threshold',
    [StockThresholdController::class, 'update']
);

// Opérations sur les stocks
Route::post('stores/{store}/supplies', [SupplyController::class, 'store']);

Route::post('stores/{store}/sales', [SaleController::class, 'store']);

Route::post('transfers', [TransferController::class, 'store']);

// Historique des mouvements
Route::get(
    'stores/{store}/articles/{article}/history',
    [StockHistoryController::class, 'index']
);
