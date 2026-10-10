<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolesTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_accounts_are_normal_users(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Nieuwe Gebruiker',
            'email' => 'nieuw@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ]);

        $user = User::where('email', 'nieuw@example.com')->first();

        $this->assertNotNull($user);
        $this->assertFalse($user->isAdmin());
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_normal_user_cannot_open_admin_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_open_admin_pages(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Beheer');
    }

    public function test_only_admin_sees_the_beheer_menu(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($user)->get(route('dashboard'))->assertDontSee('Beheeroverzicht');
        $this->actingAs($admin)->get(route('dashboard'))->assertSee('Beheeroverzicht');
    }
}
