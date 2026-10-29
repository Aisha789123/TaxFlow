<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_login(): void
    {
        $this->get(route('admin.users.index'))->assertRedirect(route('login'));
    }

    public function test_normal_user_cannot_open_user_overview(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
    }

    public function test_admin_sees_name_email_role_and_status(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Jan Jansen', 'email' => 'jan@example.com', 'is_blocked' => true]);

        $this->actingAs($admin)->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Jan Jansen')
            ->assertSee('jan@example.com')
            ->assertSee('Gebruiker')
            ->assertSee('Beheerder')
            ->assertSee('Geblokkeerd');
    }

    public function test_forms_contain_a_csrf_token(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create();

        // Laravel skips the CSRF check while testing, so we check the token is in the form.
        $this->actingAs($admin)->get(route('admin.users.index'))
            ->assertSee('name="_token"', false);
    }

    public function test_forms_ask_for_confirmation_without_inline_scripts(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->create();

        $this->actingAs($admin)->get(route('admin.users.index'))
            ->assertSee('data-confirm="Weet u zeker dat u deze gebruiker wilt blokkeren?"', false)
            ->assertDontSee('onsubmit', false);
    }

    public function test_admin_can_block_and_unblock_a_user(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Jan Jansen']);

        $this->actingAs($admin)->patch(route('admin.users.block', $user))
            ->assertRedirect()
            ->assertSessionHas('status', 'Jan Jansen is geblokkeerd.');
        $this->assertTrue($user->fresh()->isBlocked());

        $this->actingAs($admin)->patch(route('admin.users.unblock', $user))
            ->assertRedirect()
            ->assertSessionHas('status', 'Jan Jansen is gedeblokkeerd.');
        $this->assertFalse($user->fresh()->isBlocked());
    }

    public function test_blocked_user_cannot_log_in(): void
    {
        $user = User::factory()->create(['email' => 'jan@example.com', 'is_blocked' => true]);

        $this->post(route('login.store'), [
            'email' => 'jan@example.com',
            'password' => 'password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logged_in_user_is_logged_out_after_being_blocked(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard'))->assertOk();

        $user->is_blocked = true;
        $user->save();

        $this->actingAs($user)->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_delete_a_user(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create(['name' => 'Jan Jansen']);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('status', 'Jan Jansen is verwijderd.');

        $this->assertModelMissing($user);
    }

    public function test_admin_cannot_block_or_delete_themselves(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->patch(route('admin.users.block', $admin))
            ->assertSessionHas('error', 'U kunt uw eigen account niet blokkeren.');
        $this->assertFalse($admin->fresh()->isBlocked());

        $this->actingAs($admin)->delete(route('admin.users.destroy', $admin))
            ->assertSessionHas('error', 'U kunt uw eigen account niet verwijderen.');
        $this->assertModelExists($admin);
    }

    public function test_admin_cannot_block_or_delete_another_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $otherAdmin = User::factory()->admin()->create();

        $this->actingAs($admin)->patch(route('admin.users.block', $otherAdmin))
            ->assertSessionHas('error', 'U kunt een beheerder niet blokkeren.');
        $this->assertFalse($otherAdmin->fresh()->isBlocked());

        $this->actingAs($admin)->delete(route('admin.users.destroy', $otherAdmin))
            ->assertSessionHas('error', 'U kunt een beheerder niet verwijderen.');
        $this->assertModelExists($otherAdmin);
    }

    public function test_normal_user_cannot_use_admin_actions(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create(['is_blocked' => true]);

        $this->actingAs($user)->patch(route('admin.users.block', $other))->assertForbidden();
        $this->actingAs($user)->patch(route('admin.users.unblock', $other))->assertForbidden();
        $this->actingAs($user)->delete(route('admin.users.destroy', $other))->assertForbidden();

        $this->assertTrue($other->fresh()->isBlocked());
        $this->assertModelExists($other);
    }
}
