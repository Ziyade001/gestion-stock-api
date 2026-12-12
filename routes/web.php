<?php

use App\Models\User;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\DashboardController;
use App\Http\Controllers\Web\SellerSalesController;
use App\Http\Controllers\Web\StoreController;
use App\Http\Controllers\Web\ArticleController;
use App\Http\Controllers\Web\SellerController;
use App\Http\Controllers\Web\StockThresholdController;
use App\Http\Controllers\Web\StockController;
use App\Http\Controllers\Web\StockHistoryController;
use App\Http\Controllers\Web\StockOperationController;
use App\Http\Controllers\Web\StockOperationsController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    /** @var User $user */
    $user = Auth::user();

    if ($user->must_change_password) {
        return redirect()->route('password.change');
    }

    if ($user->isManager()) {
        return redirect()->route('manager.dashboard');
    }

    if ($user->isSeller()) {
        return redirect()->route('seller.dashboard');
    }

    Auth::logout();

    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/change-password', [AuthController::class, 'showChangePassword'])
        ->name('password.change');

    Route::post('/change-password', [AuthController::class, 'changePassword'])
        ->name('password.update');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::middleware('web.password.changed')->group(function () {

        Route::middleware('web.role:manager')
            ->prefix('manager')
            ->name('manager.')
            ->group(function () {
                Route::get('/dashboard', [DashboardController::class, 'manager'])
                    ->name('dashboard');

                Route::resource('stores', StoreController::class)
                    ->except(['show'])
                    ->names('stores');

                Route::resource('articles', ArticleController::class)
                    ->except(['show'])
                    ->names('articles');

                Route::resource('sellers', SellerController::class)
                    ->except(['show', 'destroy'])
                    ->names('sellers');

                Route::patch('/sellers/{seller}/toggle-status', [SellerController::class, 'toggleStatus'])
                    ->name('sellers.toggle-status');

                Route::resource('stock-thresholds', StockThresholdController::class)
                    ->only(['index', 'create', 'store', 'edit', 'update'])
                    ->names('stock-thresholds');

                Route::get('/stocks', [StockController::class, 'index'])
                    ->name('stocks.index');

                Route::get('/stores/{store}/articles/{article}/history', [StockHistoryController::class, 'index'])
                    ->name('stocks.history');

                Route::get('/stocks/supply', [StockOperationController::class, 'createSupply'])
    ->name('stocks.supply.create');

Route::post('/stocks/supply', [StockOperationController::class, 'storeSupply'])
    ->name('stocks.supply.store');

    Route::get('/stocks/transfer', [StockOperationController::class, 'createTransfer'])
    ->name('stocks.transfer.create');

Route::post('/stocks/transfer', [StockOperationController::class, 'storeTransfer'])
    ->name('stocks.transfer.store');

    Route::get('/operations', [StockOperationsController::class, 'index'])
    ->name('operations.index');

            });

        Route::middleware('web.role:seller')
            ->prefix('seller')
            ->name('seller.')
            ->group(function () {
                Route::get('/dashboard', [DashboardController::class, 'seller'])
                    ->name('dashboard');

                Route::get('/sales', [SellerSalesController::class, 'index'])
                    ->name('sales.index');

                Route::get('/sales/create', [SellerSalesController::class, 'create'])
                    ->name('sales.create');

                Route::post('/sales', [SellerSalesController::class, 'store'])
                    ->name('sales.store');
            });
    });
});
