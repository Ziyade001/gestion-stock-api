<?php

namespace Tests\Feature;

use App\Models\Seller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SellerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Un gestionnaire peut créer un vendeur et son compte utilisateur.
     */
    public function test_manager_can_create_seller_with_user_account(): void
    {
        $manager = User::factory()->manager()->create();
        Sanctum::actingAs($manager);

        $store = Store::factory()->create();

        $response = $this->postJson('/api/sellers', [
            'store_id' => $store->id,
            'first_name' => 'Jean',
            'last_name' => 'Dupont',
            'email' => 'jean.dupont@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'is_active' => true,
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.first_name', 'Jean')
            ->assertJsonPath('data.last_name', 'Dupont')
            ->assertJsonPath('data.email', 'jean.dupont@example.com')
            ->assertJsonPath('data.is_active', true);

        $user = User::where('email', 'jean.dupont@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('Jean Dupont', $user->name);
        $this->assertSame('seller', $user->role);
        $this->assertTrue($user->must_change_password);
        $this->assertTrue(Hash::check('Password123!', $user->password));

        $seller = Seller::where('email', 'jean.dupont@example.com')->first();

        $this->assertNotNull($seller);
        $this->assertSame($user->id, $seller->user_id);
        $this->assertSame($store->id, $seller->store_id);
    }

    /**
     * Une adresse e-mail déjà utilisée par un compte est refusée.
     */
    public function test_seller_creation_is_rejected_when_email_already_exists_in_users(): void
    {
        $manager = User::factory()->manager()->create();
        Sanctum::actingAs($manager);

        User::factory()->create([
            'email' => 'existing@example.com',
        ]);

        $store = Store::factory()->create();

        $response = $this->postJson('/api/sellers', [
            'store_id' => $store->id,
            'first_name' => 'Paul',
            'last_name' => 'Martin',
            'email' => 'existing@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertDatabaseMissing('sellers', [
            'email' => 'existing@example.com',
        ]);
    }

    /**
     * Un mot de passe non confirmé est refusé.
     */
    public function test_seller_creation_is_rejected_when_password_confirmation_does_not_match(): void
    {
        $manager = User::factory()->manager()->create();
        Sanctum::actingAs($manager);

        $store = Store::factory()->create();

        $response = $this->postJson('/api/sellers', [
            'store_id' => $store->id,
            'first_name' => 'Paul',
            'last_name' => 'Martin',
            'email' => 'paul.martin@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Different123!',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('password');

        $this->assertDatabaseMissing('users', [
            'email' => 'paul.martin@example.com',
        ]);

        $this->assertDatabaseMissing('sellers', [
            'email' => 'paul.martin@example.com',
        ]);
    }

    /**
     * Un vendeur ne peut pas créer un autre vendeur.
     */
    public function test_seller_cannot_create_another_seller(): void
    {
        $seller = User::factory()->create([
            'role' => 'seller',
        ]);

        Sanctum::actingAs($seller);

        $store = Store::factory()->create();

        $response = $this->postJson('/api/sellers', [
            'store_id' => $store->id,
            'first_name' => 'Paul',
            'last_name' => 'Martin',
            'email' => 'paul.martin@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertForbidden();

        $this->assertDatabaseMissing('users', [
            'email' => 'paul.martin@example.com',
        ]);

        $this->assertDatabaseMissing('sellers', [
            'email' => 'paul.martin@example.com',
        ]);
    }

    /**
     * La modification du nom et du prénom synchronise le compte utilisateur.
     */
    public function test_updating_seller_name_synchronizes_user_name(): void
    {
        $manager = User::factory()->manager()->create();
        Sanctum::actingAs($manager);

        $store = Store::factory()->create();

        $user = User::factory()->create([
            'name' => 'Jean Dupont',
            'email' => 'jean@example.com',
            'role' => 'seller',
        ]);

        $seller = Seller::factory()->create([
            'store_id' => $store->id,
            'user_id' => $user->id,
            'first_name' => 'Jean',
            'last_name' => 'Dupont',
            'email' => 'jean@example.com',
        ]);

        $response = $this->putJson("/api/sellers/{$seller->id}", [
            'first_name' => 'Paul',
            'last_name' => 'Martin',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.first_name', 'Paul')
            ->assertJsonPath('data.last_name', 'Martin');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Paul Martin',
        ]);
    }

    /**
     * La modification de l'e-mail synchronise les deux tables.
     */
    public function test_updating_seller_email_synchronizes_user_email(): void
    {
        $manager = User::factory()->manager()->create();
        Sanctum::actingAs($manager);

        $store = Store::factory()->create();

        $user = User::factory()->create([
            'email' => 'jean@example.com',
            'role' => 'seller',
        ]);

        $seller = Seller::factory()->create([
            'store_id' => $store->id,
            'user_id' => $user->id,
            'email' => 'jean@example.com',
        ]);

        $response = $this->putJson("/api/sellers/{$seller->id}", [
            'email' => 'nouveau@example.com',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.email', 'nouveau@example.com');

        $this->assertDatabaseHas('sellers', [
            'id' => $seller->id,
            'email' => 'nouveau@example.com',
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'nouveau@example.com',
        ]);
    }

    /**
     * Un e-mail déjà utilisé par un autre compte est refusé.
     */
    public function test_seller_email_update_is_rejected_when_email_belongs_to_another_user(): void
    {
        $manager = User::factory()->manager()->create();
        Sanctum::actingAs($manager);

        $store = Store::factory()->create();

        $user = User::factory()->create([
            'email' => 'jean@example.com',
            'role' => 'seller',
        ]);

        $seller = Seller::factory()->create([
            'store_id' => $store->id,
            'user_id' => $user->id,
            'email' => 'jean@example.com',
        ]);

        User::factory()->create([
            'email' => 'autre@example.com',
        ]);

        $response = $this->putJson("/api/sellers/{$seller->id}", [
            'email' => 'autre@example.com',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertDatabaseHas('sellers', [
            'id' => $seller->id,
            'email' => 'jean@example.com',
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => 'jean@example.com',
        ]);
    }

    /**
     * Un vendeur désactivé ne peut plus se connecter.
     */
    public function test_deactivated_seller_cannot_login(): void
    {
        $user = User::factory()->create([
            'email' => 'jean@example.com',
            'password' => 'Password123!',
            'role' => 'seller',
        ]);

        Seller::factory()->create([
            'user_id' => $user->id,
            'email' => 'jean@example.com',
            'is_active' => false,
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'jean@example.com',
            'password' => 'Password123!',
        ]);

        $response->assertForbidden();
    }
}
