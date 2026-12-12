<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Stock;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TransferTest extends TestCase
{
    use RefreshDatabase;

    public function test_transfer_is_rejected_when_source_stock_is_insufficient(): void
    {
        // Connexion du manager.
        $manager = User::factory()->manager()->create();
        Sanctum::actingAs($manager);

        // Création des deux magasins.
        $sourceStore = Store::factory()->create();
        $destinationStore = Store::factory()->create();

        // Création de l'article.
        $article = Article::factory()->create();

        // Le magasin source possède 5 unités.
        Stock::factory()->for($sourceStore)->for($article)->create([
            'quantity' => 5,
        ]);

        // Le magasin destinataire possède 2 unités.
        Stock::factory()->for($destinationStore)->for($article)->create([
            'quantity' => 2,
        ]);

        // Tentative de transfert de 8 unités.
        $response = $this->postJson('/api/transfers', [
            'source_store_id' => $sourceStore->id,
            'destination_store_id' => $destinationStore->id,
            'article_id' => $article->id,
            'quantity' => 8,
            'reason' => 'Transfert de stock',
        ]);

        // Le transfert doit être refusé.
        $response->assertUnprocessable()
            ->assertJsonValidationErrors('quantity');

        // Le stock source doit rester à 5.
        $this->assertDatabaseHas('stocks', [
            'store_id' => $sourceStore->id,
            'article_id' => $article->id,
            'quantity' => 5,
        ]);

        // Le stock destinataire doit rester à 2.
        $this->assertDatabaseHas('stocks', [
            'store_id' => $destinationStore->id,
            'article_id' => $article->id,
            'quantity' => 2,
        ]);

        // Aucune opération ni aucun mouvement ne doivent être enregistrés.
        $this->assertDatabaseCount('stock_operations', 0);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_transfer_successfully_updates_both_stocks_and_records_movements(): void
    {
        // Connexion du manager.
        $manager = User::factory()->manager()->create();
        Sanctum::actingAs($manager);

        // Création des deux magasins.
        $sourceStore = Store::factory()->create();
        $destinationStore = Store::factory()->create();

        // Création de l'article.
        $article = Article::factory()->create();

        // Stock initial du magasin source : 10 unités.
        Stock::factory()->for($sourceStore)->for($article)->create([
            'quantity' => 10,
        ]);

        // Stock initial du magasin destinataire : 2 unités.
        Stock::factory()->for($destinationStore)->for($article)->create([
            'quantity' => 2,
        ]);

        // Transfert de 4 unités.
        $response = $this->postJson('/api/transfers', [
            'source_store_id' => $sourceStore->id,
            'destination_store_id' => $destinationStore->id,
            'article_id' => $article->id,
            'quantity' => 4,
            'reason' => 'Transfert de test',
        ]);

        // Le transfert doit être enregistré.
        $response->assertCreated()
            ->assertJsonPath('data.type', 'transfer')
            ->assertJsonCount(2, 'data.movements')
            ->assertJsonPath('data.movements.0.type', 'out')
            ->assertJsonPath('data.movements.0.quantity', 4)
            ->assertJsonPath('data.movements.0.stock_after', 6)
            ->assertJsonPath('data.movements.1.type', 'in')
            ->assertJsonPath('data.movements.1.quantity', 4)
            ->assertJsonPath('data.movements.1.stock_after', 6);

        // Vérifier le stock restant dans le magasin source : 10 - 4 = 6.
        $this->assertDatabaseHas('stocks', [
            'store_id' => $sourceStore->id,
            'article_id' => $article->id,
            'quantity' => 6,
        ]);

        // Vérifier le stock dans le magasin destinataire : 2 + 4 = 6.
        $this->assertDatabaseHas('stocks', [
            'store_id' => $destinationStore->id,
            'article_id' => $article->id,
            'quantity' => 6,
        ]);

        // Vérifier l'enregistrement de l'opération.
        $this->assertDatabaseHas('stock_operations', [
            'type' => 'transfer',
            'seller_id' => null,
            'reason' => 'Transfert de test',
        ]);

        // Vérifier le mouvement de sortie.
        $this->assertDatabaseHas('stock_movements', [
            'store_id' => $sourceStore->id,
            'article_id' => $article->id,
            'type' => 'out',
            'quantity' => 4,
            'stock_after' => 6,
        ]);

        // Vérifier le mouvement d'entrée.
        $this->assertDatabaseHas('stock_movements', [
            'store_id' => $destinationStore->id,
            'article_id' => $article->id,
            'type' => 'in',
            'quantity' => 4,
            'stock_after' => 6,
        ]);
    }


public function test_seller_cannot_create_a_transfer(): void
{
    $seller = User::factory()->create([
        'role' => 'seller',
    ]);

    Sanctum::actingAs($seller);

    $sourceStore = Store::factory()->create();
    $destinationStore = Store::factory()->create();
    $article = Article::factory()->create();

    Stock::factory()->for($sourceStore)->for($article)->create([
        'quantity' => 10,
    ]);

    Stock::factory()->for($destinationStore)->for($article)->create([
        'quantity' => 2,
    ]);

    $response = $this->postJson('/api/transfers', [
        'source_store_id' => $sourceStore->id,
        'destination_store_id' => $destinationStore->id,
        'article_id' => $article->id,
        'quantity' => 4,
        'reason' => 'Tentative par vendeur',
    ]);

    $response->assertForbidden();

    $this->assertDatabaseHas('stocks', [
        'store_id' => $sourceStore->id,
        'article_id' => $article->id,
        'quantity' => 10,
    ]);

    $this->assertDatabaseHas('stocks', [
        'store_id' => $destinationStore->id,
        'article_id' => $article->id,
        'quantity' => 2,
    ]);

    $this->assertDatabaseCount('stock_operations', 0);
    $this->assertDatabaseCount('stock_movements', 0);
}

}
