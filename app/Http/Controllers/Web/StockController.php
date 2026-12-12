<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Stock;
use App\Models\Store;
use Illuminate\Http\Request;

class StockController extends Controller
{
    /**
     * Afficher les stocks des magasins.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $storeId = $request->input('store_id');

        $stocks = Stock::query()
            ->leftJoin('stock_thresholds', function ($join) {
                $join->on(
                    'stock_thresholds.store_id',
                    '=',
                    'stocks.store_id'
                )->on(
                    'stock_thresholds.article_id',
                    '=',
                    'stocks.article_id'
                );
            })
            ->select('stocks.*')
            ->selectRaw(
                'stock_thresholds.threshold AS threshold'
            )
            ->with(['store', 'article'])
            ->when($storeId, function ($query, $storeId) {
                $query->where('stocks.store_id', $storeId);
            })
            ->when($search, function ($query, $search) {
                $query->whereHas('article', function ($articleQuery) use ($search) {
                    $articleQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->orderBy('stocks.store_id')
            ->orderBy('stocks.article_id')
            ->paginate(10)
            ->withQueryString();

        $stores = Store::orderBy('name')->get();

        return view('manager.stocks.index', compact(
            'stocks',
            'stores',
            'search',
            'storeId'
        ));
    }
}