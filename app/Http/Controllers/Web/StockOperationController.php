<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Store;
use App\Services\SupplyService;
use App\Services\TransferService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockOperationController extends Controller
{
    /**
     * Afficher le formulaire d'approvisionnement.
     */
    public function createSupply(): View
    {
        $stores = Store::orderBy('name')->get();
        $articles = Article::orderBy('name')->get();

        return view('manager.stocks.supply', compact(
            'stores',
            'articles'
        ));
    }

    /**
     * Effectuer un approvisionnement.
     */
    public function storeSupply(
        Request $request,
        SupplyService $supplyService
    ): RedirectResponse {
        $validated = $request->validate([
            'store_id' => ['required', 'integer', 'exists:stores,id'],
            'article_id' => ['required', 'integer', 'exists:articles,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $store = Store::findOrFail($validated['store_id']);
        $article = Article::findOrFail($validated['article_id']);

        $supplyService->execute(
            $store,
            $article,
            (int) $validated['quantity'],
            $validated['reason'] ?? null
        );

        return redirect()
            ->route('manager.stocks.index', [
                'store_id' => $store->id,
            ])
            ->with('success', 'L’approvisionnement a été effectué avec succès.');
    }

    /**
     * Afficher le formulaire de transfert.
     */
    public function createTransfer(): View
    {
        $stores = Store::orderBy('name')->get();
        $articles = Article::orderBy('name')->get();

        return view('manager.stocks.transfer', compact(
            'stores',
            'articles'
        ));
    }

    /**
     * Effectuer un transfert entre deux magasins.
     */
    public function storeTransfer(
        Request $request,
        TransferService $transferService
    ): RedirectResponse {
        $validated = $request->validate([
            'source_store_id' => [
                'required',
                'integer',
                'exists:stores,id',
                'different:destination_store_id',
            ],
            'destination_store_id' => [
                'required',
                'integer',
                'exists:stores,id',
                'different:source_store_id',
            ],
            'article_id' => ['required', 'integer', 'exists:articles,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $sourceStore = Store::findOrFail($validated['source_store_id']);
        $destinationStore = Store::findOrFail($validated['destination_store_id']);
        $article = Article::findOrFail($validated['article_id']);

        $transferService->execute(
            $sourceStore,
            $destinationStore,
            $article,
            (int) $validated['quantity'],
            $validated['reason'] ?? null
        );

        return redirect()
            ->route('manager.stocks.index', [
                'store_id' => $sourceStore->id,
            ])
            ->with('success', 'Le transfert de stock a été effectué avec succès.');
    }
}
