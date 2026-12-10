<?php

namespace App\Services;

use App\Enums\StockMovementType;
use App\Enums\StockOperationType;
use App\Models\Article;
use App\Models\Seller;
use App\Models\StockOperation;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaleService
{
    public function execute(
        Store $store,
        Article $article,
        Seller $seller,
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
            $seller,
            $quantity,
            $reason
        ) {
            // 1. Vérifier que le vendeur appartient au magasin
            // et qu'il est toujours actif.
            $sellerIsValid = Seller::whereKey($seller->id)
                ->where('store_id', $store->id)
                ->where('is_active', true)
                ->exists();

            if (! $sellerIsValid) {
                throw ValidationException::withMessages([
                    'seller_id' => 'Ce vendeur est inactif ou n’appartient pas à ce magasin.',
                ]);
            }

            // 2. Déduire la quantité uniquement si le stock
            // disponible est suffisant.
            $updated = DB::table('stocks')
                ->where('store_id', $store->id)
                ->where('article_id', $article->id)
                ->where('quantity', '>=', $quantity)
                ->decrement('quantity', $quantity, [
                    'updated_at' => now(),
                ]);

            // 3. Refuser la vente si aucun stock n'a été modifié.
            if ($updated !== 1) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stock insuffisant pour effectuer cette vente.',
                ]);
            }

            // 4. Récupérer la quantité restante.
            $stockAfter = DB::table('stocks')
                ->where('store_id', $store->id)
                ->where('article_id', $article->id)
                ->value('quantity');

            // 5. Enregistrer l'opération de vente.
            $operation = StockOperation::create([
                'type' => StockOperationType::SALE,
                'seller_id' => $seller->id,
                'reason' => $reason,
            ]);

            // 6. Enregistrer le mouvement de sortie.
            $operation->movements()->create([
                'store_id' => $store->id,
                'article_id' => $article->id,
                'type' => StockMovementType::OUT,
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
