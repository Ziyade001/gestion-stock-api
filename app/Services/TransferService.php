<?php

namespace App\Services;

use App\Enums\StockMovementType;
use App\Enums\StockOperationType;
use App\Models\Article;
use App\Models\StockOperation;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransferService
{
    public function execute(
        Store $sourceStore,
        Store $destinationStore,
        Article $article,
        int $quantity,
        ?string $reason = null
    ): StockOperation {
        // 1. Vérifier la quantité demandée.
        if ($quantity < 1) {
            throw ValidationException::withMessages([
                'quantity' => 'La quantité doit être supérieure à zéro.',
            ]);
        }

        // 2. Vérifier que les deux magasins sont différents.
        if ($sourceStore->id === $destinationStore->id) {
            throw ValidationException::withMessages([
                'destination_store_id' => 'Le magasin source et le magasin destinataire doivent être différents.',
            ]);
        }

        return DB::transaction(function () use (
            $sourceStore,
            $destinationStore,
            $article,
            $quantity,
            $reason
        ) {
            // 3. Déduire la quantité du magasin source
            // uniquement si le stock est suffisant.
            $updated = DB::table('stocks')
                ->where('store_id', $sourceStore->id)
                ->where('article_id', $article->id)
                ->where('quantity', '>=', $quantity)
                ->decrement('quantity', $quantity, [
                    'updated_at' => now(),
                ]);

            // 4. Refuser le transfert si le stock est insuffisant.
            if ($updated !== 1) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stock insuffisant dans le magasin source.',
                ]);
            }

            // 5. Récupérer le stock restant dans le magasin source.
            $sourceStockAfter = DB::table('stocks')
                ->where('store_id', $sourceStore->id)
                ->where('article_id', $article->id)
                ->value('quantity');

            // 6. Créer le stock du magasin destinataire
            // s'il n'existe pas encore.
            DB::table('stocks')->insertOrIgnore([
                'store_id' => $destinationStore->id,
                'article_id' => $article->id,
                'quantity' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

                        // 7. Vérifier que le stock destinataire existe.
            $destinationStockExists = DB::table('stocks')
                ->where('store_id', $destinationStore->id)
                ->where('article_id', $article->id)
                ->exists();

            if (! $destinationStockExists) {
                throw ValidationException::withMessages([
                    'stock' => 'Impossible de créer ou de récupérer le stock du magasin destinataire.',
                ]);
            }

            // 8. Ajouter la quantité au magasin destinataire.
            DB::table('stocks')
                ->where('store_id', $destinationStore->id)
                ->where('article_id', $article->id)
                ->increment('quantity', $quantity, [
                    'updated_at' => now(),
                ]);

            // 9. Récupérer le stock du magasin destinataire.
            $destinationStockAfter = DB::table('stocks')
                ->where('store_id', $destinationStore->id)
                ->where('article_id', $article->id)
                ->value('quantity');

            // 10. Enregistrer l'opération de transfert.
            $operation = StockOperation::create([
                'type' => StockOperationType::TRANSFER,
                'seller_id' => null,
                'reason' => $reason,
            ]);

            // 11. Enregistrer le mouvement de sortie.
            $operation->movements()->create([
                'store_id' => $sourceStore->id,
                'article_id' => $article->id,
                'type' => StockMovementType::OUT,
                'quantity' => $quantity,
                'stock_after' => $sourceStockAfter,
            ]);

            // 12. Enregistrer le mouvement d'entrée.
            $operation->movements()->create([
                'store_id' => $destinationStore->id,
                'article_id' => $article->id,
                'type' => StockMovementType::IN,
                'quantity' => $quantity,
                'stock_after' => $destinationStockAfter,
            ]);

            // 13. Retourner l'opération avec ses relations.
            return $operation->load([
                'seller',
                'movements.store',
                'movements.article',
            ]);
        });
    }
}
