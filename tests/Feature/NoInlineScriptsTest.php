<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoInlineScriptsTest extends TestCase
{
    use RefreshDatabase;

    public function test_toeslag_forms_ask_for_confirmation_without_inline_scripts(): void
    {
        $user = User::factory()->create();
        $user->toeslagApplications()->create([
            'type' => 'zorgtoeslag',
            'status' => 'in_behandeling',
            'details' => [],
        ]);

        $this->actingAs($user)->get(route('toeslag-aanvragen.index'))
            ->assertOk()
            ->assertSee('data-confirm="Weet u zeker dat u deze aanvraag wilt intrekken?"', false)
            ->assertSee('data-confirm="Weet u zeker dat u deze aanvraag wilt verwijderen? Dit kan niet ongedaan worden gemaakt."', false)
            ->assertDontSee('onsubmit', false);
    }

    public function test_profile_page_has_no_inline_script(): void
    {
        $user = User::factory()->create(['has_partner' => false]);

        // profile.js needs these ids to show and hide the partner fields.
        $this->actingAs($user)->get(route('profile.show'))
            ->assertOk()
            ->assertSee('id="has_partner"', false)
            ->assertSee('id="partner-fields" class="space-y-4 hidden"', false)
            ->assertDontSee('<script>', false);
    }

    public function test_welcome_page_has_no_inline_styles(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('reveal delay-100', false)
            ->assertDontSee('style=', false);
    }

    public function test_partner_fields_are_visible_when_user_has_a_partner(): void
    {
        $user = User::factory()->create(['has_partner' => true]);

        $this->actingAs($user)->get(route('profile.show'))
            ->assertOk()
            ->assertSee('id="partner-fields" class="space-y-4 "', false);
    }
}
