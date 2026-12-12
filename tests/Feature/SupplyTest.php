<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Stock;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SupplyTest extends TestCase
{
    use RefreshDatabase;

    public function test_supply_successfully_increases_stock_and_records_movement(): void
    {
        // Connexion du manager.
        $manager = User::factory()->manager()->create();
        Sanctum::actingAs($manager);

        // Création du magasin et de l'article.
        $store = Store::factory()->create();
        $article = Article::factory()->create();

        // Stock initial : 10 unités.
        Stock::factory()->for($store)->for($article)->create([
            'quantity' => 10,
        ]);

        // Approvisionnement de 5 unités.
        $response = $this->postJson("/api/stores/{$store->id}/supplies", [
            'article_id' => $article->id,
            'quantity' => 5,
            'reason' => 'Approvisionnement de test',
        ]);

        // L'approvisionnement doit être enregistré.
        $response->assertCreated()
            ->assertJsonPath('data.type', 'supply')
            ->assertJsonPath('data.movements.0.type', 'in')
            ->assertJsonPath('data.movements.0.quantity', 5)
            ->assertJsonPath('data.movements.0.stock_after', 15);

        // Le stock doit passer de 10 à 15.
        $this->assertDatabaseHas('stocks', [
            'store_id' => $store->id,
            'article_id' => $article->id,
            'quantity' => 15,
        ]);

        // Vérifier l'enregistrement de l'opération.
        $this->assertDatabaseHas('stock_operations', [
            'type' => 'supply',
            'seller_id' => null,
            'reason' => 'Approvisionnement de test',
        ]);

        // Vérifier l'enregistrement du mouvement.
        $this->assertDatabaseHas('stock_movements', [
            'store_id' => $store->id,
            'article_id' => $article->id,
            'type' => 'in',
            'quantity' => 5,
            'stock_after' => 15,
        ]);
    }

    public function test_seller_cannot_create_a_supply(): void
{
    $seller = User::factory()->create([
        'role' => 'seller',
    ]);

    Sanctum::actingAs($seller);

    $store = Store::factory()->create();
    $article = Article::factory()->create();

    Stock::factory()->for($store)->for($article)->create([
        'quantity' => 10,
    ]);

    $response = $this->postJson("/api/stores/{$store->id}/supplies", [
        'article_id' => $article->id,
        'quantity' => 5,
        'reason' => 'Tentative par vendeur',
    ]);

    $response->assertForbidden();

    $this->assertDatabaseHas('stocks', [
        'store_id' => $store->id,
        'article_id' => $article->id,
        'quantity' => 10,
    ]);

    $this->assertDatabaseCount('stock_operations', 0);
    $this->assertDatabaseCount('stock_movements', 0);
}

}
