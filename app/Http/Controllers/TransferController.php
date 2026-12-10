<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransferRequest;
use App\Http\Resources\StockOperationResource;
use App\Models\Article;
use App\Models\Store;
use App\Services\TransferService;
use Illuminate\Http\JsonResponse;

class TransferController extends Controller
{
    public function __construct(
        private readonly TransferService $transferService
    ) {
    }

    /**
     * Transférer un article entre deux magasins.
     */
    public function store(StoreTransferRequest $request): JsonResponse
    {
        // 1. Récupérer les données validées.
        $validated = $request->validated();

        // 2. Récupérer le magasin source.
        $sourceStore = Store::findOrFail(
            $validated['source_store_id']
        );

        // 3. Récupérer le magasin de destination.
        $destinationStore = Store::findOrFail(
            $validated['destination_store_id']
        );

        // 4. Récupérer l'article concerné.
        $article = Article::findOrFail(
            $validated['article_id']
        );

        // 5. Exécuter le transfert.
        $operation = $this->transferService->execute(
            $sourceStore,
            $destinationStore,
            $article,
            (int) $validated['quantity'],
            $validated['reason'] ?? null
        );

        // 6. Retourner la réponse JSON.
        return (new StockOperationResource($operation))
            ->response()
            ->setStatusCode(201);
    }
}
