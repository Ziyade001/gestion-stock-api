<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Seller;
use App\Models\Stock;
use App\Models\Store;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_sale_is_rejected_when_quantity_exceeds_available_stock(): void
    {
        $store = Store::factory()->create();
        $article = Article::factory()->create();
        $seller = Seller::factory()->for($store)->create();

        Stock::factory()->for($store)->for($article)->create([
            'quantity' => 5,
        ]);

        $response = $this->postJson("/api/stores/{$store->id}/sales", [
            'article_id' => $article->id,
            'seller_id' => $seller->id,
            'quantity' => 8,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('quantity');

        $this->assertDatabaseHas('stocks', [
            'store_id' => $store->id,
            'article_id' => $article->id,
            'quantity' => 5,
        ]);

        $this->assertDatabaseCount('stock_operations', 0);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_sale_is_rejected_when_seller_belongs_to_another_store(): void
    {
        // Création de deux magasins
        $storeA = Store::factory()->create();
        $storeB = Store::factory()->create();

        $article = Article::factory()->create();

        // Le vendeur appartient au magasin B
        $sellerB = Seller::factory()->for($storeB)->create();

        // Le magasin A possède 10 unités de l'article
        Stock::factory()->for($storeA)->for($article)->create([
            'quantity' => 10,
        ]);

        // Tentative de vente dans A avec le vendeur de B
        $response = $this->postJson("/api/stores/{$storeA->id}/sales", [
            'article_id' => $article->id,
            'seller_id' => $sellerB->id,
            'quantity' => 3,
        ]);

        // La vente doit être refusée
        $response->assertUnprocessable()
            ->assertJsonValidationErrors('seller_id');

        // Le stock du magasin A doit rester inchangé
        $this->assertDatabaseHas('stocks', [
            'store_id' => $storeA->id,
            'article_id' => $article->id,
            'quantity' => 10,
        ]);

        // Aucune opération ni aucun mouvement ne doivent être créés
        $this->assertDatabaseCount('stock_operations', 0);
        $this->assertDatabaseCount('stock_movements', 0);
    }

public function test_sale_successfully_decreases_stock_and_records_movement(): void
{
    // Création du magasin, de l'article et du vendeur
    $store = Store::factory()->create();
    $article = Article::factory()->create();
    $seller = Seller::factory()->for($store)->create();

    // Stock initial : 10 unités
    Stock::factory()->for($store)->for($article)->create([
        'quantity' => 10,
    ]);

    // Vente de 3 unités
    $response = $this->postJson("/api/stores/{$store->id}/sales", [
        'article_id' => $article->id,
        'seller_id' => $seller->id,
        'quantity' => 3,
        'reason' => 'Vente de test',
    ]);

    // La vente doit être enregistrée
    $response->assertCreated()
        ->assertJsonPath('data.type', 'sale')
        ->assertJsonPath('data.seller.id', $seller->id)
        ->assertJsonPath('data.movements.0.type', 'out')
        ->assertJsonPath('data.movements.0.quantity', 3)
        ->assertJsonPath('data.movements.0.stock_after', 7);

    // Le stock doit passer de 10 à 7
    $this->assertDatabaseHas('stocks', [
        'store_id' => $store->id,
        'article_id' => $article->id,
        'quantity' => 7,
    ]);

    // Vérifier l'enregistrement de l'opération
    $this->assertDatabaseHas('stock_operations', [
        'type' => 'sale',
        'seller_id' => $seller->id,
        'reason' => 'Vente de test',
    ]);

    // Vérifier l'enregistrement du mouvement
    $this->assertDatabaseHas('stock_movements', [
        'store_id' => $store->id,
        'article_id' => $article->id,
        'type' => 'out',
        'quantity' => 3,
        'stock_after' => 7,
    ]);
}
}