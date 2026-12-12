<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\StockThreshold;
use App\Models\Store;
use Illuminate\Http\Request;

class StockThresholdController extends Controller
{
    /**
     * Afficher la liste des seuils de stock.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $storeId = $request->input('store_id');

        $thresholds = StockThreshold::query()
            ->leftJoin('stocks', function ($join) {
                $join->on(
                    'stocks.store_id',
                    '=',
                    'stock_thresholds.store_id'
                )->on(
                    'stocks.article_id',
                    '=',
                    'stock_thresholds.article_id'
                );
            })
            ->select('stock_thresholds.*')
            ->selectRaw('COALESCE(stocks.quantity, 0) AS current_quantity')
            ->with(['store', 'article'])
            ->when($storeId, function ($query, $storeId) {
                $query->where('stock_thresholds.store_id', $storeId);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('store', function ($storeQuery) use ($search) {
                        $storeQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    })
                    ->orWhereHas('article', function ($articleQuery) use ($search) {
                        $articleQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('sku', 'like', "%{$search}%");
                    });
                });
            })
            ->orderBy('stock_thresholds.store_id')
            ->orderBy('stock_thresholds.article_id')
            ->paginate(10)
            ->withQueryString();

        $stores = Store::orderBy('name')->get();

        return view('manager.stock-thresholds.index', compact(
            'thresholds',
            'stores',
            'search',
            'storeId'
        ));
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create()
    {
        $stores = Store::orderBy('name')->get();
        $articles = Article::orderBy('name')->get();

        return view('manager.stock-thresholds.create', compact(
            'stores',
            'articles'
        ));
    }

    /**
     * Enregistrer un nouveau seuil.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'store_id' => ['required', 'integer', 'exists:stores,id'],
            'article_id' => ['required', 'integer', 'exists:articles,id'],
            'threshold' => ['required', 'integer', 'min:0'],
        ]);

        $existingThreshold = StockThreshold::where(
            'store_id',
            $validated['store_id']
        )->where(
            'article_id',
            $validated['article_id']
        )->first();

        if ($existingThreshold) {
            return redirect()
                ->route('manager.stock-thresholds.edit', $existingThreshold)
                ->with(
                    'error',
                    'Un seuil existe déjà pour ce magasin et cet article. Vous pouvez le modifier ici.'
                );
        }

        StockThreshold::create($validated);

        return redirect()
            ->route('manager.stock-thresholds.index')
            ->with('success', 'Le seuil de stock a été créé avec succès.');
    }

    /**
     * Afficher le formulaire de modification.
     */
    public function edit(StockThreshold $stockThreshold)
    {
        $stockThreshold->load(['store', 'article']);

        return view('manager.stock-thresholds.edit', compact(
            'stockThreshold'
        ));
    }

    /**
     * Modifier un seuil existant.
     */
    public function update(Request $request, StockThreshold $stockThreshold)
    {
        $validated = $request->validate([
            'threshold' => ['required', 'integer', 'min:0'],
        ]);

        $stockThreshold->update($validated);

        return redirect()
            ->route('manager.stock-thresholds.index')
            ->with('success', 'Le seuil de stock a été modifié avec succès.');
    }
}