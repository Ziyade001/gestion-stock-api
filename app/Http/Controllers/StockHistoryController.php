<?php

namespace App\Http\Controllers;

use App\Http\Resources\StockMovementResource;
use App\Models\Article;
use App\Models\StockMovement;
use App\Models\Store;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StockHistoryController extends Controller
{
    /**
     * Consulter l'historique des mouvements d'un article dans un magasin.
     */
    public function index(
        string $store,
        string $article
    ): AnonymousResourceCollection {
        // 1. Vérifier que le magasin existe.
        $store = Store::findOrFail($store);

        // 2. Vérifier que l'article existe.
        $article = Article::findOrFail($article);

        // 3. Récupérer les mouvements du magasin et de l'article.
        $movements = StockMovement::query()
            ->with(['store', 'article'])
            ->where('store_id', $store->id)
            ->where('article_id', $article->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20);

        // 4. Retourner l'historique au format JSON.
        return StockMovementResource::collection($movements);
    }
}
