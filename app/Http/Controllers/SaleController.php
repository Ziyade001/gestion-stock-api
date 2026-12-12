<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSaleRequest;
use App\Http\Resources\StockOperationResource;
use App\Models\Article;
use App\Models\Seller;
use App\Models\Store;
use App\Services\SaleService;
use Illuminate\Http\JsonResponse;

class SaleController extends Controller
{
    public function __construct(
        private readonly SaleService $saleService
    ) {
    }

    /**
     * Effectuer une vente dans un magasin.
     */
    public function store(
        StoreSaleRequest $request,
        string $store
    ): JsonResponse {
        // 1. Récupérer le magasin concerné.
        $store = Store::findOrFail($store);

        // 2. Récupérer les données validées.
        $validated = $request->validated();

        // 3. Récupérer l'article concerné.
        $article = Article::findOrFail($validated['article_id']);

        // 4. Identifier le vendeur.
        if ($request->user()->isSeller()) {
            // Le vendeur connecté réalise sa propre vente.
            $seller = $request->user()->seller;
        } else {
            // Le manager sélectionne le vendeur.
            $seller = Seller::findOrFail($validated['seller_id']);
        }

        // 5. Exécuter la vente.
        $operation = $this->saleService->execute(
            $store,
            $article,
            $seller,
            (int) $validated['quantity'],
            $validated['reason'] ?? null
        );

        // 6. Retourner la réponse JSON.
        return (new StockOperationResource($operation))
            ->response()
            ->setStatusCode(201);
    }
}
