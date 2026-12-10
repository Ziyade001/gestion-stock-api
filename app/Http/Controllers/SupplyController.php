<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplyRequest;
use App\Http\Resources\StockOperationResource;
use App\Models\Article;
use App\Models\Store;
use App\Services\SupplyService;
use Illuminate\Http\JsonResponse;

class SupplyController extends Controller
{
    public function __construct(
        private readonly SupplyService $supplyService
    ) {
    }

    /**
     * Effectuer un approvisionnement dans un magasin.
     */
    public function store(
        StoreSupplyRequest $request,
        string $store
    ): JsonResponse {
        // 1. Récupérer le magasin concerné.
        $store = Store::findOrFail($store);

        // 2. Récupérer les données validées.
        $validated = $request->validated();

        // 3. Récupérer l'article à approvisionner.
        $article = Article::findOrFail($validated['article_id']);

        // 4. Exécuter l'approvisionnement.
        $operation = $this->supplyService->execute(
            $store,
            $article,
            (int) $validated['quantity'],
            $validated['reason'] ?? null
        );

        // 5. Retourner le résultat au format JSON.
        return (new StockOperationResource($operation))
            ->response()
            ->setStatusCode(201);
    }
}
