<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_the_admin_login_page(): void
    {
        $this->get('/')->assertRedirect('/admin/login');
    }

    public function test_admin_can_log_in(): void
    {
        $admin = $this->createAdmin();

        $this->postJson('/admin/login', [
            'email' => $admin->email,
            'password' => 'admin-password',
        ])
            ->assertOk()
            ->assertJsonPath('message', 'Admin login successful.')
            ->assertJsonPath('user.role', User::ROLE_ADMIN);

        $this->assertAuthenticatedAs($admin, 'web');
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $admin = $this->createAdmin();

        $this->postJson('/admin/login', [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'The provided credentials are invalid.');

        $this->assertGuest('web');
    }

    public function test_normal_users_cannot_log_in_to_the_admin_panel(): void
    {
        $user = User::factory()->create([
            'password' => 'user-password',
        ]);

        $this->postJson('/admin/login', [
            'email' => $user->email,
            'password' => 'user-password',
        ])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'The provided credentials are invalid.');

        $this->assertGuest('web');
    }

    public function test_authenticated_admin_can_access_the_dashboard(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin, 'web')
            ->getJson('/admin/dashboard')
            ->assertOk()
            ->assertJsonPath('data.user.role', User::ROLE_ADMIN);
    }

    public function test_normal_users_cannot_access_the_dashboard(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'web')
            ->getJson('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_unauthenticated_users_cannot_access_the_dashboard(): void
    {
        $this->getJson('/admin/dashboard')->assertUnauthorized();

        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_admin_logout_invalidates_access_to_protected_routes(): void
    {
        $admin = $this->createAdmin();

        $this->actingAs($admin, 'web')
            ->postJson('/admin/logout')
            ->assertOk()
            ->assertJsonPath('message', 'Admin logout successful.');

        $this->assertGuest('web');
        $this->getJson('/admin/dashboard')->assertUnauthorized();
    }

    public function test_role_cannot_be_set_through_mass_assignment(): void
    {
        $user = User::factory()->create();
        $user->fill(['role' => User::ROLE_ADMIN]);

        $this->assertFalse($user->isAdmin());
    }

    private function createAdmin(): User
    {
        $admin = User::factory()->create([
            'password' => 'admin-password',
        ]);

        $admin->forceFill(['role' => User::ROLE_ADMIN])->save();

        return $admin;
    }
}
