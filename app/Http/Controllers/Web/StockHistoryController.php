<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\StockMovement;
use App\Models\Store;
use Illuminate\Http\Request;

class StockHistoryController extends Controller
{
    /**
     * Afficher l'historique des mouvements d'un article dans un magasin.
     */
    public function index(Request $request, Store $store, Article $article)
    {
        $movements = StockMovement::query()
            ->with([
                'store',
                'article',
                'operation.seller',
            ])
            ->where('store_id', $store->id)
            ->where('article_id', $article->id)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('manager.stocks.history', compact(
            'store',
            'article',
            'movements'
        ));
    }
}
