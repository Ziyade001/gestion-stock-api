<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateStockThresholdRequest;
use App\Http\Resources\StockThresholdResource;
use App\Models\Article;
use App\Models\Stock;
use App\Models\StockThreshold;
use App\Models\Store;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StockThresholdController extends Controller
{
    /**
     * Lister les articles dont le stock est inférieur ou égal au seuil.
     */
    public function lowStock(string $store): AnonymousResourceCollection
    {
        // 1. Vérifier que le magasin existe.
        $store = Store::findOrFail($store);

        // 2. Récupérer les seuils et les quantités actuelles.
        $thresholds = StockThreshold::query()
            ->select('stock_thresholds.*')
            ->selectRaw('COALESCE(stocks.quantity, 0) AS current_quantity')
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
            ->where('stock_thresholds.store_id', $store->id)
            ->whereRaw(
                'COALESCE(stocks.quantity, 0) <= stock_thresholds.threshold'
            )
            ->with(['store', 'article'])
            ->orderBy('stock_thresholds.article_id')
            ->get();

        // 3. Retourner les résultats au format JSON.
        return StockThresholdResource::collection($thresholds);
    }

    /**
     * Créer ou modifier le seuil d'un article dans un magasin.
     */
    public function update(
        UpdateStockThresholdRequest $request,
        string $store,
        string $article
    ): StockThresholdResource {
        // 1. Vérifier que le magasin et l'article existent.
        $store = Store::findOrFail($store);
        $article = Article::findOrFail($article);

        // 2. Créer le seuil ou mettre à jour celui qui existe.
        $threshold = StockThreshold::updateOrCreate(
            [
                'store_id' => $store->id,
                'article_id' => $article->id,
            ],
            $request->validated()
        );

        // 3. Récupérer la quantité actuelle du stock.
        $currentQuantity = Stock::query()
            ->where('store_id', $store->id)
            ->where('article_id', $article->id)
            ->value('quantity') ?? 0;

        // 4. Charger les relations et ajouter la quantité actuelle.
        $threshold->load(['store', 'article']);
        $threshold->setAttribute('current_quantity', $currentQuantity);

        // 5. Retourner la réponse JSON.
        return new StockThresholdResource($threshold);
    }
}
