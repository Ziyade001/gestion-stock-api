<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Seller;
use App\Models\Stock;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_sale_is_rejected_when_quantity_exceeds_available_stock(): void
    {
        $manager = User::factory()->manager()->create();
        Sanctum::actingAs($manager);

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
        $manager = User::factory()->manager()->create();
        Sanctum::actingAs($manager);

        $storeA = Store::factory()->create();
        $storeB = Store::factory()->create();

        $article = Article::factory()->create();

        $sellerB = Seller::factory()->for($storeB)->create();

        Stock::factory()->for($storeA)->for($article)->create([
            'quantity' => 10,
        ]);

        $response = $this->postJson("/api/stores/{$storeA->id}/sales", [
            'article_id' => $article->id,
            'seller_id' => $sellerB->id,
            'quantity' => 3,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('seller_id');

        $this->assertDatabaseHas('stocks', [
            'store_id' => $storeA->id,
            'article_id' => $article->id,
            'quantity' => 10,
        ]);

        $this->assertDatabaseCount('stock_operations', 0);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_manager_can_make_a_sale_by_selecting_a_seller(): void
    {
        $manager = User::factory()->manager()->create();
        Sanctum::actingAs($manager);

        $store = Store::factory()->create();
        $article = Article::factory()->create();
        $seller = Seller::factory()->for($store)->create();

        Stock::factory()->for($store)->for($article)->create([
            'quantity' => 10,
        ]);

        $response = $this->postJson("/api/stores/{$store->id}/sales", [
            'article_id' => $article->id,
            'seller_id' => $seller->id,
            'quantity' => 3,
            'reason' => 'Vente de test',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.type', 'sale')
            ->assertJsonPath('data.seller.id', $seller->id)
            ->assertJsonPath('data.movements.0.type', 'out')
            ->assertJsonPath('data.movements.0.quantity', 3)
            ->assertJsonPath('data.movements.0.stock_after', 7);

        $this->assertDatabaseHas('stocks', [
            'store_id' => $store->id,
            'article_id' => $article->id,
            'quantity' => 7,
        ]);

        $this->assertDatabaseHas('stock_operations', [
            'type' => 'sale',
            'seller_id' => $seller->id,
            'reason' => 'Vente de test',
        ]);

        $this->assertDatabaseHas('stock_movements', [
            'store_id' => $store->id,
            'article_id' => $article->id,
            'type' => 'out',
            'quantity' => 3,
            'stock_after' => 7,
        ]);
    }

    public function test_authenticated_seller_can_make_a_sale_using_own_identity(): void
    {
        $store = Store::factory()->create();
        $article = Article::factory()->create();

        $user = User::factory()->create([
            'role' => 'seller',
        ]);

        $seller = Seller::factory()
            ->for($store)
            ->create([
                'user_id' => $user->id,
                'is_active' => true,
            ]);

        Sanctum::actingAs($user);

        Stock::factory()->for($store)->for($article)->create([
            'quantity' => 10,
        ]);

        $response = $this->postJson("/api/stores/{$store->id}/sales", [
            'article_id' => $article->id,
            'quantity' => 3,
            'reason' => 'Vente par vendeur connecté',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.type', 'sale')
            ->assertJsonPath('data.seller.id', $seller->id)
            ->assertJsonPath('data.movements.0.stock_after', 7);

        $this->assertDatabaseHas('stock_operations', [
            'type' => 'sale',
            'seller_id' => $seller->id,
        ]);

        $this->assertDatabaseHas('stocks', [
            'store_id' => $store->id,
            'article_id' => $article->id,
            'quantity' => 7,
        ]);
    }

    public function test_seller_cannot_choose_another_seller_identity(): void
    {
        $store = Store::factory()->create();
        $article = Article::factory()->create();

        $user = User::factory()->create([
            'role' => 'seller',
        ]);

        $ownSeller = Seller::factory()
            ->for($store)
            ->create([
                'user_id' => $user->id,
                'is_active' => true,
            ]);

        $otherSeller = Seller::factory()->for($store)->create();

        Sanctum::actingAs($user);

        Stock::factory()->for($store)->for($article)->create([
            'quantity' => 10,
        ]);

        $response = $this->postJson("/api/stores/{$store->id}/sales", [
            'article_id' => $article->id,
            'seller_id' => $otherSeller->id,
            'quantity' => 3,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('seller_id');

        $this->assertDatabaseHas('stocks', [
            'store_id' => $store->id,
            'article_id' => $article->id,
            'quantity' => 10,
        ]);

        $this->assertDatabaseCount('stock_operations', 0);
        $this->assertDatabaseCount('stock_movements', 0);
    }

    public function test_seller_cannot_make_a_sale_in_another_store(): void
    {
        $storeA = Store::factory()->create();
        $storeB = Store::factory()->create();

        $article = Article::factory()->create();

        $user = User::factory()->create([
            'role' => 'seller',
        ]);

        Seller::factory()
            ->for($storeB)
            ->create([
                'user_id' => $user->id,
                'is_active' => true,
            ]);

        Sanctum::actingAs($user);

        Stock::factory()->for($storeA)->for($article)->create([
            'quantity' => 10,
        ]);

        $response = $this->postJson("/api/stores/{$storeA->id}/sales", [
            'article_id' => $article->id,
            'quantity' => 3,
        ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('stocks', [
            'store_id' => $storeA->id,
            'article_id' => $article->id,
            'quantity' => 10,
        ]);

        $this->assertDatabaseCount('stock_operations', 0);
        $this->assertDatabaseCount('stock_movements', 0);
    }
}
