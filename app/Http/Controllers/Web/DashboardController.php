<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Seller;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\StockOperation;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function manager()
    {
        $stats = [
            'stores' => Store::count(),
            'articles' => Article::count(),
            'sellers' => Seller::count(),
            'active_sellers' => Seller::where('is_active', true)->count(),
            'total_units' => Stock::sum('quantity'),
            'low_stock_count' => DB::table('stocks')
                ->join('stock_thresholds', function ($join) {
                    $join->on('stocks.store_id', '=', 'stock_thresholds.store_id')
                        ->on('stocks.article_id', '=', 'stock_thresholds.article_id');
                })
                ->whereColumn('stocks.quantity', '<=', 'stock_thresholds.threshold')
                ->count(),
        ];

        $recentMovements = StockMovement::with([
            'store',
            'article',
            'operation.seller',
        ])->latest()->take(8)->get();

        $lowStocks = Stock::query()
            ->join('stock_thresholds', function ($join) {
                $join->on('stocks.store_id', '=', 'stock_thresholds.store_id')
                    ->on('stocks.article_id', '=', 'stock_thresholds.article_id');
            })
            ->whereColumn('stocks.quantity', '<=', 'stock_thresholds.threshold')
            ->select('stocks.*')
            ->with(['store', 'article'])
            ->orderBy('stocks.quantity')
            ->take(6)
            ->get();

        return view('manager.dashboard', compact(
            'stats',
            'recentMovements',
            'lowStocks'
        ));
    }

    public function seller(Request $request)
    {
        $seller = $request->user()->seller()
            ->with('store')
            ->firstOrFail();

        abort_unless($seller->is_active, 403);

        $storeId = $seller->store_id;

        $stats = [
            'articles' => Stock::where('store_id', $storeId)->count(),
            'total_units' => Stock::where('store_id', $storeId)->sum('quantity'),
            'low_stock_count' => DB::table('stocks')
                ->join('stock_thresholds', function ($join) {
                    $join->on('stocks.store_id', '=', 'stock_thresholds.store_id')
                        ->on('stocks.article_id', '=', 'stock_thresholds.article_id');
                })
                ->where('stocks.store_id', $storeId)
                ->whereColumn('stocks.quantity', '<=', 'stock_thresholds.threshold')
                ->count(),
        ];

        $stocks = Stock::with('article')
            ->where('store_id', $storeId)
            ->orderBy('quantity')
            ->paginate(8);

        $recentOperations = StockOperation::with([
            'movements.store',
            'movements.article',
        ])
            ->where('seller_id', $seller->id)
            ->latest()
            ->take(8)
            ->get();

        return view('seller.dashboard', compact(
            'seller',
            'stats',
            'stocks',
            'recentOperations'
        ));
    }
}
