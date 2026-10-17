<?php

namespace Tests\Feature;

use App\Models\ToeslagApplication;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_login(): void
    {
        $aanvraag = ToeslagApplication::factory()->pending()->create();

        $this->get(route('admin.applications.index'))->assertRedirect(route('login'));
        $this->patch(route('admin.applications.approve', $aanvraag))->assertRedirect(route('login'));
        $this->patch(route('admin.applications.reject', $aanvraag))->assertRedirect(route('login'));

        $this->assertTrue($aanvraag->fresh()->isPending());
    }

    public function test_normal_user_cannot_review_applications(): void
    {
        $user = User::factory()->create();
        $aanvraag = ToeslagApplication::factory()->pending()->create();

        $this->actingAs($user)->get(route('admin.applications.index'))->assertForbidden();
        $this->actingAs($user)->patch(route('admin.applications.approve', $aanvraag))->assertForbidden();
        $this->actingAs($user)->patch(route('admin.applications.reject', $aanvraag), [
            'admin_notitie' => 'Afgewezen door een gewone gebruiker.',
        ])->assertForbidden();

        $this->assertTrue($aanvraag->fresh()->isPending());
    }

    public function test_normal_user_cannot_review_own_application(): void
    {
        $user = User::factory()->create();
        $aanvraag = ToeslagApplication::factory()->pending()->for($user)->create();

        $this->actingAs($user)->patch(route('admin.applications.approve', $aanvraag))->assertForbidden();

        $this->assertTrue($aanvraag->fresh()->isPending());
    }

    public function test_admin_can_approve_an_application(): void
    {
        $admin = User::factory()->admin()->create();
        $aanvraag = ToeslagApplication::factory()->pending()
            ->for(User::factory()->state(['name' => 'Jan Jansen']))
            ->create(['type' => 'huurtoeslag']);

        $this->actingAs($admin)->patch(route('admin.applications.approve', $aanvraag))
            ->assertRedirect(route('admin.applications.index'))
            ->assertSessionHas('status', 'De aanvraag voor Huurtoeslag van Jan Jansen is goedgekeurd.');

        $aanvraag->refresh();
        $this->assertSame('goedgekeurd', $aanvraag->status);
        $this->assertNull($aanvraag->admin_notitie);
        $this->assertNotNull($aanvraag->beoordeeld_op);
    }

    public function test_admin_can_approve_with_a_note(): void
    {
        $admin = User::factory()->admin()->create();
        $aanvraag = ToeslagApplication::factory()->pending()->create();

        $this->actingAs($admin)->patch(route('admin.applications.approve', $aanvraag), [
            'admin_notitie' => 'Alles is in orde.',
        ])->assertSessionHasNoErrors();

        $this->assertSame('Alles is in orde.', $aanvraag->fresh()->admin_notitie);
    }

    public function test_admin_can_reject_an_application_with_a_note(): void
    {
        $admin = User::factory()->admin()->create();
        $aanvraag = ToeslagApplication::factory()->pending()
            ->for(User::factory()->state(['name' => 'Jan Jansen']))
            ->create(['type' => 'zorgtoeslag']);

        $this->actingAs($admin)->patch(route('admin.applications.reject', $aanvraag), [
            'admin_notitie' => 'Uw inkomen is te hoog.',
        ])
            ->assertRedirect(route('admin.applications.index'))
            ->assertSessionHas('status', 'De aanvraag voor Zorgtoeslag van Jan Jansen is afgewezen.');

        $aanvraag->refresh();
        $this->assertSame('afgewezen', $aanvraag->status);
        $this->assertSame('Uw inkomen is te hoog.', $aanvraag->admin_notitie);
        $this->assertNotNull($aanvraag->beoordeeld_op);
    }

    public function test_reject_needs_a_note(): void
    {
        $admin = User::factory()->admin()->create();
        $aanvraag = ToeslagApplication::factory()->pending()->create();

        $this->actingAs($admin)->patch(route('admin.applications.reject', $aanvraag), [
            'admin_notitie' => '',
        ])->assertSessionHasErrors(['admin_notitie' => 'Geef een toelichting waarom de aanvraag wordt afgewezen.']);

        $this->assertTrue($aanvraag->fresh()->isPending());
    }

    public function test_note_can_not_be_longer_than_1000_characters(): void
    {
        $admin = User::factory()->admin()->create();
        $aanvraag = ToeslagApplication::factory()->pending()->create();
        $tooLong = str_repeat('a', 1001);
        $message = 'De toelichting mag maximaal 1000 tekens bevatten.';

        $this->actingAs($admin)->patch(route('admin.applications.approve', $aanvraag), [
            'admin_notitie' => $tooLong,
        ])->assertSessionHasErrors(['admin_notitie' => $message]);

        $this->actingAs($admin)->patch(route('admin.applications.reject', $aanvraag), [
            'admin_notitie' => $tooLong,
        ])->assertSessionHasErrors(['admin_notitie' => $message]);

        $this->assertTrue($aanvraag->fresh()->isPending());
    }

    public function test_note_must_be_text(): void
    {
        $admin = User::factory()->admin()->create();
        $aanvraag = ToeslagApplication::factory()->pending()->create();
        $message = 'De toelichting moet tekst zijn.';

        $this->actingAs($admin)->patch(route('admin.applications.approve', $aanvraag), [
            'admin_notitie' => ['geen', 'tekst'],
        ])->assertSessionHasErrors(['admin_notitie' => $message]);

        $this->actingAs($admin)->patch(route('admin.applications.reject', $aanvraag), [
            'admin_notitie' => ['geen', 'tekst'],
        ])->assertSessionHasErrors(['admin_notitie' => $message]);

        $this->assertTrue($aanvraag->fresh()->isPending());
    }

    public function test_validation_error_is_shown_in_dutch_on_the_overview(): void
    {
        $admin = User::factory()->admin()->create();
        $aanvraag = ToeslagApplication::factory()->pending()->create();

        $this->actingAs($admin)
            ->from(route('admin.applications.index'))
            ->followingRedirects()
            ->patch(route('admin.applications.reject', $aanvraag), ['admin_notitie' => ''])
            ->assertOk()
            ->assertSee('Geef een toelichting waarom de aanvraag wordt afgewezen.');
    }

    public function test_admin_cannot_review_own_application(): void
    {
        $admin = User::factory()->admin()->create();
        $aanvraag = ToeslagApplication::factory()->pending()->for($admin)->create();

        $this->actingAs($admin)->patch(route('admin.applications.approve', $aanvraag))
            ->assertRedirect(route('admin.applications.index'))
            ->assertSessionHas('error', 'U kunt uw eigen aanvraag niet beoordelen.');

        $this->actingAs($admin)->patch(route('admin.applications.reject', $aanvraag), [
            'admin_notitie' => 'Eigen aanvraag afwijzen.',
        ])->assertSessionHas('error', 'U kunt uw eigen aanvraag niet beoordelen.');

        $this->assertTrue($aanvraag->fresh()->isPending());
    }

    public function test_admin_cannot_review_an_application_that_is_already_handled(): void
    {
        $admin = User::factory()->admin()->create();
        $error = 'Deze aanvraag is al afgehandeld en kan niet meer worden beoordeeld.';

        foreach (['approved' => 'goedgekeurd', 'rejected' => 'afgewezen', 'withdrawn' => 'ingetrokken'] as $state => $status) {
            $aanvraag = ToeslagApplication::factory()->{$state}()->create();

            $this->actingAs($admin)->patch(route('admin.applications.approve', $aanvraag))
                ->assertRedirect(route('admin.applications.index'))
                ->assertSessionHas('error', $error);

            $this->actingAs($admin)->patch(route('admin.applications.reject', $aanvraag), [
                'admin_notitie' => 'Nogmaals beoordelen.',
            ])->assertSessionHas('error', $error);

            $this->assertSame($status, $aanvraag->fresh()->status);
        }
    }

    public function test_user_only_sees_the_decision_on_own_applications(): void
    {
        $admin = User::factory()->admin()->create();
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $aanvraag = ToeslagApplication::factory()->pending()->for($owner)->create();

        $this->actingAs($admin)->patch(route('admin.applications.reject', $aanvraag), [
            'admin_notitie' => 'Uw inkomen is te hoog.',
        ]);

        $this->actingAs($owner)->get(route('toeslag-aanvragen.index'))
            ->assertOk()
            ->assertSee('Afgewezen')
            ->assertSee('Uw inkomen is te hoog.');

        $this->actingAs($other)->get(route('toeslag-aanvragen.index'))
            ->assertOk()
            ->assertDontSee('Uw inkomen is te hoog.');
    }

    public function test_admin_can_open_the_overview_with_all_details(): void
    {
        $admin = User::factory()->admin()->create();
        $jan = User::factory()->create(['name' => 'Jan Jansen', 'email' => 'jan@example.com']);
        $piet = User::factory()->create(['name' => 'Piet Pietersen', 'email' => 'piet@example.com']);

        ToeslagApplication::factory()->pending()->for($jan)->create([
            'type' => 'huurtoeslag',
            'details' => ['huur_bedrag' => 750],
            'toelichting' => 'Ik woon sinds kort alleen.',
        ]);
        ToeslagApplication::factory()->for($piet)->create([
            'type' => 'zorgtoeslag',
            'status' => 'afgewezen',
            'admin_notitie' => 'Uw inkomen is te hoog.',
            'beoordeeld_op' => '2026-10-01 14:30:00',
        ]);

        $this->actingAs($admin)->get(route('admin.applications.index'))
            ->assertOk()
            ->assertSee('Jan Jansen')
            ->assertSee('jan@example.com')
            ->assertSee('Piet Pietersen')
            ->assertSee('piet@example.com')
            ->assertSee('Huurtoeslag')
            ->assertSee('Zorgtoeslag')
            ->assertSee('Huur bedrag')
            ->assertSee('750')
            ->assertSee('Ik woon sinds kort alleen.')
            ->assertSee('In behandeling')
            ->assertSee('Afgewezen')
            ->assertSee('Uw inkomen is te hoog.')
            ->assertSee('Beoordeeld op 01-10-2026 14:30');
    }

    public function test_overview_shows_a_message_when_there_are_no_applications(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.applications.index'))
            ->assertOk()
            ->assertSee('Er zijn nog geen toeslagaanvragen ingediend.');
    }

    public function test_pending_applications_come_first_and_newest_first_within_each_group(): void
    {
        $admin = User::factory()->admin()->create();
        $make = fn (string $name, string $status, int $daysAgo) => ToeslagApplication::factory()
            ->for(User::factory()->state(['name' => $name]))
            ->create(['status' => $status, 'created_at' => now()->subDays($daysAgo)]);

        $make('Gebruiker-Afgewezen-Oud', 'afgewezen', 5);
        $make('Gebruiker-Behandeling-Oud', 'in_behandeling', 3);
        $make('Gebruiker-Goedgekeurd-Nieuw', 'goedgekeurd', 0);
        $make('Gebruiker-Behandeling-Nieuw', 'in_behandeling', 1);

        $this->actingAs($admin)->get(route('admin.applications.index'))
            ->assertSeeInOrder([
                'Gebruiker-Behandeling-Nieuw',
                'Gebruiker-Behandeling-Oud',
                'Gebruiker-Goedgekeurd-Nieuw',
                'Gebruiker-Afgewezen-Oud',
            ]);
    }

    public function test_only_pending_applications_show_review_forms(): void
    {
        $admin = User::factory()->admin()->create();
        $pending = ToeslagApplication::factory()->pending()->create();
        $approved = ToeslagApplication::factory()->approved()->create();

        $this->actingAs($admin)->get(route('admin.applications.index'))
            ->assertSee('action="'.route('admin.applications.approve', $pending).'"', false)
            ->assertSee('action="'.route('admin.applications.reject', $pending).'"', false)
            ->assertDontSee('action="'.route('admin.applications.approve', $approved).'"', false)
            ->assertDontSee('action="'.route('admin.applications.reject', $approved).'"', false)
            ->assertSee('Afgehandeld');
    }

    public function test_own_application_of_admin_shows_no_review_forms(): void
    {
        $admin = User::factory()->admin()->create();
        $own = ToeslagApplication::factory()->pending()->for($admin)->create();

        $this->actingAs($admin)->get(route('admin.applications.index'))
            ->assertSee('Eigen aanvraag')
            ->assertDontSee('action="'.route('admin.applications.approve', $own).'"', false)
            ->assertDontSee('action="'.route('admin.applications.reject', $own).'"', false);
    }

    public function test_overview_is_paginated(): void
    {
        $admin = User::factory()->admin()->create();
        ToeslagApplication::factory()->count(16)->create();

        $this->actingAs($admin)->get(route('admin.applications.index'))
            ->assertViewHas('applications', fn ($applications) => $applications->count() === 15 && $applications->total() === 16);

        $this->actingAs($admin)->get(route('admin.applications.index', ['page' => 2]))
            ->assertOk()
            ->assertViewHas('applications', fn ($applications) => $applications->count() === 1);
    }

    public function test_pagination_links_are_visible_with_more_than_15_applications(): void
    {
        $admin = User::factory()->admin()->create();
        ToeslagApplication::factory()->count(16)->create();

        $this->actingAs($admin)->get(route('admin.applications.index'))
            ->assertOk()
            ->assertSee('href="'.route('admin.applications.index', ['page' => 2]).'"', false);
    }

    public function test_details_are_escaped_and_odd_values_do_not_break_the_page(): void
    {
        $admin = User::factory()->admin()->create();
        ToeslagApplication::factory()->pending()->create([
            'type' => 'zorgtoeslag',
            'details' => [
                'verzekeraar' => '<b>Zorg & Co</b>',
                'polisnummer' => null,
                'extra' => ['eerste', 'tweede'],
            ],
            'toelichting' => '<script>alert(1)</script>',
        ]);

        $this->actingAs($admin)->get(route('admin.applications.index'))
            ->assertOk()
            ->assertSee('&lt;b&gt;Zorg &amp; Co&lt;/b&gt;', false)
            ->assertDontSee('<b>Zorg & Co</b>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('Polisnummer')
            ->assertSee('eerste, tweede');
    }

    public function test_forms_use_csrf_and_data_confirm_without_inline_code(): void
    {
        $admin = User::factory()->admin()->create();
        ToeslagApplication::factory()->pending()->create();

        // Laravel skips the CSRF check while testing, so we check the token is in the form.
        $this->actingAs($admin)->get(route('admin.applications.index'))
            ->assertSee('name="_token"', false)
            ->assertSee('name="_method" value="PATCH"', false)
            ->assertSee('data-confirm="Weet u zeker dat u deze aanvraag wilt goedkeuren?"', false)
            ->assertSee('data-confirm="Weet u zeker dat u deze aanvraag wilt afwijzen?"', false)
            ->assertDontSee('onsubmit', false)
            ->assertDontSee('onclick', false)
            ->assertDontSee('<script>', false)
            ->assertDontSee('style=', false);
    }

    public function test_only_admin_sees_the_aanvragen_menu_link(): void
    {
        $user = User::factory()->create();
        $admin = User::factory()->admin()->create();
        $link = 'href="'.route('admin.applications.index').'"';

        $this->actingAs($user)->get(route('dashboard'))->assertDontSee($link, false);
        $this->actingAs($admin)->get(route('dashboard'))->assertSee($link, false);
    }

    public function test_only_the_aanvragen_link_is_active_on_the_overview(): void
    {
        $admin = User::factory()->admin()->create();

        $content = $this->actingAs($admin)->get(route('admin.applications.index'))->getContent();

        $this->assertSame(1, substr_count($content, 'bg-indigo-800 text-white'));
        $this->assertStringContainsString('bg-indigo-800 text-white">Aanvragen</a>', $content);
    }

    public function test_admin_dashboard_links_to_the_overview(): void
    {
        $admin = User::factory()->admin()->create();

        $content = $this->actingAs($admin)->get(route('admin.dashboard'))->getContent();
        $link = 'href="'.route('admin.applications.index').'"';

        // One link in the Beheer menu and one on the Aanvragen card, no more.
        $this->assertSame(2, substr_count($content, $link));
        $this->assertMatchesRegularExpression('/'.preg_quote($link, '/').'[^>]*>Aanvragen beoordelen/', $content);
    }
}
