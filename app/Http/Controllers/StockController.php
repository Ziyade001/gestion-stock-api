<?php

namespace App\Http\Controllers;

use App\Http\Resources\StockResource;
use App\Models\Stock;
use App\Models\Store;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StockController extends Controller
{
    /**
     * Afficher tous les stocks d'un magasin.
     */
    public function index(string $store): AnonymousResourceCollection
    {
        $store = Store::findOrFail($store);

        $stocks = Stock::query()
            ->with(['store', 'article'])
            ->where('store_id', $store->id)
            ->orderBy('id')
            ->get();

        return StockResource::collection($stocks);
    }

    /**
     * Afficher le stock d'un article dans un magasin.
     */
    public function show(string $store, string $article): StockResource
    {
        $store = Store::findOrFail($store);

        $stock = Stock::query()
            ->with(['store', 'article'])
            ->where('store_id', $store->id)
            ->where('article_id', $article)
            ->firstOrFail();

        return new StockResource($stock);
    }
}
