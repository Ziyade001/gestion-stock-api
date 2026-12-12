<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Auth;
use App\Models\Seller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Facades\Hash;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_login_and_receive_an_api_token(): void
    {
        $user = User::factory()->manager()->create();

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonPath('message', 'Connexion réussie.')
            ->assertJsonPath('token_type', 'Bearer')
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.role', 'manager')
            ->assertJsonStructure([
                'message',
                'token',
                'token_type',
                'user' => [
                    'id',
                    'name',
                    'email',
                    'role',
                ],
            ]);

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'name' => 'api-token',
        ]);
    }

    public function test_active_seller_can_login_and_receive_an_api_token(): void
    {
        $store = Store::factory()->create();

        $user = User::factory()->create([
            'role' => 'seller',
        ]);

        Seller::factory()->for($store)->create([
            'user_id' => $user->id,
            'email' => $user->email,
            'is_active' => true,
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonPath('message', 'Connexion réussie.')
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.role', 'seller');

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $user->id,
            'name' => 'api-token',
        ]);
    }

    public function test_login_is_rejected_with_incorrect_credentials(): void
    {
        $user = User::factory()->manager()->create();

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_seller_without_associated_seller_record_cannot_login(): void
    {
        $user = User::factory()->create([
            'role' => 'seller',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertForbidden()
            ->assertJson([
                'message' => 'Ce compte vendeur est inactif ou non associé à un vendeur.',
            ]);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_inactive_seller_cannot_login(): void
    {
        $store = Store::factory()->create();

        $user = User::factory()->create([
            'role' => 'seller',
        ]);

        Seller::factory()->for($store)->create([
            'user_id' => $user->id,
            'email' => $user->email,
            'is_active' => false,
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertForbidden()
            ->assertJson([
                'message' => 'Ce compte vendeur est inactif ou non associé à un vendeur.',
            ]);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_user_with_unauthorized_role_cannot_login(): void
    {
        $user = User::factory()->create([
            'role' => 'unknown',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertForbidden()
            ->assertJson([
                'message' => 'Ce compte ne possède pas un rôle autorisé.',
            ]);

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_authenticated_user_can_access_own_profile(): void
    {
        $store = Store::factory()->create();

        $user = User::factory()->create([
            'role' => 'seller',
        ]);

        $seller = Seller::factory()->for($store)->create([
            'user_id' => $user->id,
            'email' => $user->email,
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $response = $this->withToken($token)->getJson('/api/me');

        $response->assertOk()
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.role', 'seller')
            ->assertJsonPath('user.seller.id', $seller->id)
            ->assertJsonPath('user.seller.store.id', $store->id);
    }

    public function test_unauthenticated_user_cannot_access_profile(): void
    {
        $response = $this->getJson('/api/me');

        $response->assertUnauthorized();
    }

    public function test_user_can_logout_and_revoke_current_token(): void
{
    $user = User::factory()->manager()->create();

    $token = $user->createToken('test-token')->plainTextToken;

    $response = $this->withToken($token)->postJson('/api/logout');

    $response->assertOk()
        ->assertJson([
            'message' => 'Déconnexion réussie.',
        ]);

    // Vérifier que le token a bien été supprimé de la base.
    $this->assertDatabaseCount('personal_access_tokens', 0);

    // Réinitialiser les guards pour simuler une nouvelle authentification.
    Auth::forgetGuards();

    // Le token révoqué ne doit plus permettre l'accès au profil.
    $this->withToken($token)
        ->getJson('/api/me')
        ->assertUnauthorized();
}


/**
 * La connexion indique si le vendeur doit changer son mot de passe.
 */
public function test_login_indicates_when_seller_must_change_password(): void
{
    $store = Store::factory()->create();

    $user = User::factory()->create([
        'role' => 'seller',
        'must_change_password' => true,
    ]);

    Seller::factory()->for($store)->create([
        'user_id' => $user->id,
        'email' => $user->email,
        'is_active' => true,
    ]);

    $response = $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertOk()
        ->assertJsonPath('user.must_change_password', true);
}

/**
 * Un vendeur doit changer son mot de passe avant d'accéder aux routes métier.
 */
public function test_seller_with_temporary_password_cannot_access_business_routes(): void
{
    $store = Store::factory()->create();

    $user = User::factory()->create([
        'role' => 'seller',
        'must_change_password' => true,
    ]);

    Seller::factory()->for($store)->create([
        'user_id' => $user->id,
        'email' => $user->email,
        'is_active' => true,
    ]);

    $token = $user->createToken('test-token')->plainTextToken;

    $response = $this->withToken($token)->getJson('/api/sellers');

    $response->assertForbidden()
        ->assertJsonPath('must_change_password', true);
}

/**
 * Un vendeur peut modifier son mot de passe temporaire.
 */
public function test_seller_can_change_temporary_password(): void
{
    $user = User::factory()->create([
        'role' => 'seller',
        'password' => 'Temporary123!',
        'must_change_password' => true,
    ]);

    $token = $user->createToken('test-token')->plainTextToken;

    $response = $this->withToken($token)->postJson('/api/change-password', [
        'current_password' => 'Temporary123!',
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ]);

    $response->assertOk()
        ->assertJsonPath('must_change_password', false);

    $user->refresh();

    $this->assertFalse($user->must_change_password);
    $this->assertTrue(Hash::check('NewPassword123!', $user->password));
}

/**
 * Un mauvais mot de passe actuel empêche le changement.
 */
public function test_password_change_is_rejected_with_incorrect_current_password(): void
{
    $user = User::factory()->create([
        'role' => 'seller',
        'password' => 'Temporary123!',
        'must_change_password' => true,
    ]);

    $token = $user->createToken('test-token')->plainTextToken;

    $response = $this->withToken($token)->postJson('/api/change-password', [
        'current_password' => 'WrongPassword123!',
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('current_password');

    $user->refresh();

    $this->assertTrue($user->must_change_password);
    $this->assertTrue(Hash::check('Temporary123!', $user->password));
}

/**
 * Un nouveau mot de passe non confirmé est refusé.
 */
public function test_password_change_is_rejected_when_confirmation_does_not_match(): void
{
    $user = User::factory()->create([
        'role' => 'seller',
        'password' => 'Temporary123!',
        'must_change_password' => true,
    ]);

    $token = $user->createToken('test-token')->plainTextToken;

    $response = $this->withToken($token)->postJson('/api/change-password', [
        'current_password' => 'Temporary123!',
        'password' => 'NewPassword123!',
        'password_confirmation' => 'DifferentPassword123!',
    ]);

    $response->assertUnprocessable()
        ->assertJsonValidationErrors('password');

    $user->refresh();

    $this->assertTrue($user->must_change_password);
    $this->assertTrue(Hash::check('Temporary123!', $user->password));
}


/**
 * Après le changement, le vendeur passe le middleware de mot de passe.
 */
public function test_seller_can_pass_password_middleware_after_changing_password(): void
{
    $user = User::factory()->create([
        'role' => 'seller',
        'password' => 'Temporary123!',
        'must_change_password' => true,
    ]);

    $token = $user->createToken('test-token')->plainTextToken;

    $this->withToken($token)->postJson('/api/change-password', [
        'current_password' => 'Temporary123!',
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ])->assertOk();

    // La route reste réservée au gestionnaire.
    // L'absence de must_change_password prouve que le middleware
    // de changement obligatoire a laissé passer la requête.
    $response = $this->withToken($token)->getJson('/api/sellers');

    $response->assertForbidden()
        ->assertJsonMissing(['must_change_password' => true]);
}

}
