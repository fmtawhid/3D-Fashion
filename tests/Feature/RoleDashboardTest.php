<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_renders_a_logout_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('Log out');
    }

    public function test_seeded_accounts_are_redirected_to_their_own_dashboards(): void
    {
        $this->seed();

        $this->get(route('user.dashboard'))
            ->assertRedirect(route('login'));

        $this->post('/login', [
            'email' => 'admin@orilove.test',
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('Log out');

        $this->post('/logout')->assertRedirect('/');

        $this->post('/login', [
            'email' => 'user@orilove.test',
            'password' => 'password',
        ])->assertRedirect(route('user.dashboard'));

        $this->get(route('dashboard'))
            ->assertRedirect(route('user.dashboard'));
        $this->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('User Dashboard');
    }

    public function test_each_role_is_forbidden_from_the_other_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($admin)
            ->get(route('user.dashboard'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }
}
