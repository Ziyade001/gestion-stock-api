<?php

namespace App\Services;

use App\Enums\StockMovementType;
use App\Enums\StockOperationType;
use App\Models\Article;
use App\Models\StockOperation;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SupplyService
{
    public function execute(
        Store $store,
        Article $article,
        int $quantity,
        ?string $reason = null
    ): StockOperation {
        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'La quantité doit être supérieure à zéro.',
            ]);
        }

        return DB::transaction(function () use (
            $store,
            $article,
            $quantity,
            $reason
        ) {
            // 1. Créer le stock s'il n'existe pas.
            DB::table('stocks')->insertOrIgnore([
                'store_id' => $store->id,
                'article_id' => $article->id,
                'quantity' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // 2. Vérifier que le stock existe bien.
            $stockExists = DB::table('stocks')
                ->where('store_id', $store->id)
                ->where('article_id', $article->id)
                ->exists();

            if (! $stockExists) {
                throw ValidationException::withMessages([
                    'stock' => 'Impossible de créer ou de récupérer le stock.',
                ]);
            }

            // 3. Augmenter le stock.
            DB::table('stocks')
                ->where('store_id', $store->id)
                ->where('article_id', $article->id)
                ->increment('quantity', $quantity, [
                    'updated_at' => now(),
                ]);

            // 4. Récupérer la quantité après l'approvisionnement.
            $stockAfter = DB::table('stocks')
                ->where('store_id', $store->id)
                ->where('article_id', $article->id)
                ->value('quantity');

            // 5. Enregistrer l'opération.
            $operation = StockOperation::create([
                'type' => StockOperationType::SUPPLY,
                'seller_id' => null,
                'reason' => $reason,
            ]);

            // 6. Enregistrer le mouvement d'entrée.
            $operation->movements()->create([
                'store_id' => $store->id,
                'article_id' => $article->id,
                'type' => StockMovementType::IN,
                'quantity' => $quantity,
                'stock_after' => $stockAfter,
            ]);

            // 7. Retourner l'opération avec ses relations.
            return $operation->load([
                'seller',
                'movements.store',
                'movements.article',
            ]);
        });
    }
}
