<?php

namespace Tests\Feature\Web;

use App\Models\Seller;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_manager_can_login_and_access_manager_dashboard(): void
    {
        $user = User::factory()->manager()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('manager.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->get(route('manager.dashboard'))->assertOk();
    }

    public function test_active_seller_can_login_and_access_seller_dashboard(): void
    {
        $store = Store::factory()->create();

        $user = User::factory()->create(['role' => 'seller']);

        Seller::factory()->for($store)->create([
            'user_id' => $user->id,
            'email' => $user->email,
            'is_active' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('seller.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->get(route('seller.dashboard'))->assertOk();
    }

    public function test_inactive_seller_cannot_login(): void
    {
        $store = Store::factory()->create();

        $user = User::factory()->create(['role' => 'seller']);

        Seller::factory()->for($store)->create([
            'user_id' => $user->id,
            'email' => $user->email,
            'is_active' => false,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect()
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_seller_cannot_access_manager_dashboard(): void
    {
        $store = Store::factory()->create();

        $user = User::factory()->create(['role' => 'seller']);

        Seller::factory()->for($store)->create([
            'user_id' => $user->id,
            'email' => $user->email,
        ]);

        $this->actingAs($user)
            ->get(route('manager.dashboard'))
            ->assertForbidden();
    }

    public function test_manager_cannot_access_seller_dashboard(): void
    {
        $user = User::factory()->manager()->create();

        $this->actingAs($user)
            ->get(route('seller.dashboard'))
            ->assertForbidden();
    }

    public function test_user_must_change_temporary_password_before_accessing_dashboard(): void
    {
        $user = User::factory()->manager()->create([
            'must_change_password' => true,
        ]);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('password.change'));

        $this->assertAuthenticatedAs($user);

        $this->get(route('manager.dashboard'))
            ->assertRedirect(route('password.change'));
    }

    public function test_user_can_change_temporary_password(): void
    {
        $user = User::factory()->manager()->create([
            'must_change_password' => true,
        ]);

        $this->actingAs($user);

        $response = $this->post(route('password.update'), [
            'current_password' => 'password',
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ]);

        $response->assertRedirect(route('manager.dashboard'));

        $user->refresh();

        $this->assertFalse($user->must_change_password);
        $this->assertAuthenticatedAs($user);
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->manager()->create();

        $response = $this->actingAs($user)
            ->post(route('logout'));

        $response->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
