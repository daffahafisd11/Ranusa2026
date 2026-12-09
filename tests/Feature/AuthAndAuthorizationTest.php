<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_as_user_or_owner_and_is_redirected_to_role_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Sinta Penjelajah',
            'email' => 'sinta@example.com',
            'role' => 'user',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('user.dashboard'));
        $this->assertAuthenticated();

        $this->post('/logout');

        $ownerResponse = $this->post('/register', [
            'name' => 'Budi Pemilik',
            'email' => 'budi.owner@example.com',
            'role' => 'owner',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $ownerResponse->assertRedirect(route('owner.dashboard'));
    }

    public function test_user_cannot_self_register_as_admin(): void
    {
        $response = $this->post('/register', [
            'name' => 'Attacker',
            'email' => 'attacker@example.com',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['email' => 'attacker@example.com']);
    }

    public function test_login_redirects_each_role_to_their_own_dashboard(): void
    {
        $admin = User::factory()->admin()->create();
        $owner = User::factory()->owner()->create();
        $user = User::factory()->user()->create();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->post('/logout');

        $this->post('/login', ['email' => $owner->email, 'password' => 'password'])
            ->assertRedirect(route('owner.dashboard'));
        $this->post('/logout');

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('user.dashboard'));
    }

    public function test_role_middleware_blocks_cross_role_dashboard_access(): void
    {
        $user = User::factory()->user()->create();
        $owner = User::factory()->owner()->create();

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($user)->get(route('owner.dashboard'))->assertForbidden();

        $this->actingAs($owner)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($owner)->get(route('user.dashboard'))->assertForbidden();
    }
}
