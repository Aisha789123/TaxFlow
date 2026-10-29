<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class DutchMessagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_application_uses_dutch_locale(): void
    {
        $this->assertSame('nl', app()->getLocale());
    }

    public function test_registration_shows_dutch_required_messages(): void
    {
        $this->post(route('register.store'), [])
            ->assertSessionHasErrors([
                'name' => 'Naam is verplicht.',
                'email' => 'E-mailadres is verplicht.',
                'password' => 'Wachtwoord is verplicht.',
            ]);
    }

    public function test_registration_shows_dutch_email_and_password_messages(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Jan Jansen',
            'email' => 'geen-email',
            'password' => 'kort',
            'password_confirmation' => 'anders',
        ])->assertSessionHasErrors([
            'email' => 'Vul een geldig e-mailadres in.',
            'password' => 'Wachtwoord moet minimaal 8 tekens bevatten.',
        ])->assertSessionHasErrors([
            'password' => 'Wachtwoord en de bevestiging komen niet overeen.',
        ]);
    }

    public function test_registration_with_existing_email_shows_dutch_message(): void
    {
        User::factory()->create(['email' => 'jan@example.com']);

        $this->post(route('register.store'), [
            'name' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'password' => 'wachtwoord',
            'password_confirmation' => 'wachtwoord',
        ])->assertSessionHasErrors(['email' => 'E-mailadres is al in gebruik.']);
    }

    public function test_profile_shows_dutch_messages_with_readable_field_names(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Jan Jansen',
            'number_of_children' => 0,
            'date_of_birth' => 'geen-datum',
            'postal_code' => '12345678901',
            'annual_income' => 'veel',
            'has_partner' => '1',
            'partner_name' => '',
        ])->assertSessionHasErrors([
            'date_of_birth' => 'Geboortedatum moet een geldige datum zijn.',
            'postal_code' => 'Postcode mag maximaal 10 tekens bevatten.',
            'annual_income' => 'Bruto jaarinkomen moet een getal zijn.',
            'partner_name' => 'Vul de naam van uw partner in als u een partner heeft.',
        ]);
    }

    public function test_wrong_current_password_shows_dutch_message(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch(route('profile.password.update'), [
            'current_password' => 'fout',
            'password' => 'nieuw-wachtwoord',
            'password_confirmation' => 'nieuw-wachtwoord',
        ])->assertSessionHasErrors(['current_password' => 'Het huidige wachtwoord is onjuist.']);
    }

    public function test_toeslag_applications_show_dutch_messages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('toeslag-aanvragen.store', 'huurtoeslag'), [])
            ->assertSessionHasErrors(['huur_bedrag' => 'Maandelijkse huur is verplicht.']);

        $this->actingAs($user)
            ->post(route('toeslag-aanvragen.store', 'zorgtoeslag'), [])
            ->assertSessionHasErrors(['verzekeraar' => 'Zorgverzekeraar is verplicht.']);

        $this->actingAs($user)
            ->post(route('toeslag-aanvragen.store', 'kinderopvangtoeslag'), [
                'kinderen_in_opvang' => 0,
                'opvang_kosten_per_maand' => 'veel',
            ])->assertSessionHasErrors([
                'kinderen_in_opvang' => 'Aantal kinderen in opvang moet minimaal 1 zijn.',
                'opvang_kosten_per_maand' => 'Opvangkosten per maand moet een getal zijn.',
            ]);
    }

    public function test_forgot_password_shows_dutch_messages(): void
    {
        Notification::fake();
        User::factory()->create(['email' => 'jan@example.com']);

        // Sent, throttled and unknown all get the same general message, so nobody can tell if an account exists.
        foreach (['jan@example.com', 'jan@example.com', 'onbekend@example.com'] as $email) {
            $this->post(route('password.email'), ['email' => $email])
                ->assertSessionHasNoErrors()
                ->assertSessionHas('status', 'Als het e-mailadres bij ons bekend is, ontvangt u een link om uw wachtwoord opnieuw in te stellen.');
        }
    }

    public function test_password_reset_shows_dutch_messages(): void
    {
        $user = User::factory()->create(['email' => 'jan@example.com']);
        $data = [
            'email' => 'jan@example.com',
            'password' => 'nieuw-wachtwoord',
            'password_confirmation' => 'nieuw-wachtwoord',
        ];

        $this->post(route('password.update'), ['token' => 'ongeldig'] + $data)
            ->assertSessionHasErrors(['email' => 'Deze link om uw wachtwoord opnieuw in te stellen is ongeldig of verlopen.']);

        $this->post(route('password.update'), ['token' => 'ongeldig', 'email' => 'onbekend@example.com'] + $data)
            ->assertSessionHasErrors(['email' => 'Deze link om uw wachtwoord opnieuw in te stellen is ongeldig of verlopen.']);

        $this->post(route('password.update'), ['token' => Password::createToken($user)] + $data)
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Uw wachtwoord is opnieuw ingesteld. U kunt nu inloggen.');
    }

    public function test_pagination_is_dutch(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->count(20)->create();

        $this->actingAs($admin)->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Vorige')
            ->assertSee('Volgende')
            ->assertSee('Toont')
            ->assertSee('resultaten')
            ->assertDontSee('Previous')
            ->assertDontSee('Showing');
    }

    public function test_error_page_is_dutch(): void
    {
        $this->get('/bestaat-niet')
            ->assertNotFound()
            ->assertSee('Niet gevonden')
            ->assertDontSee('Not Found');
    }
}
