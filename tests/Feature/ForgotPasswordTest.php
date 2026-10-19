<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class ForgotPasswordTest extends TestCase
{
    use RefreshDatabase;

    private const GENERAL_MESSAGE = 'Als het e-mailadres bij ons bekend is, ontvangt u een link om uw wachtwoord opnieuw in te stellen.';

    private const INVALID_LINK = 'Deze link om uw wachtwoord opnieuw in te stellen is ongeldig of verlopen.';

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
    }

    public function test_existing_and_unknown_email_get_the_same_response(): void
    {
        User::factory()->create(['email' => 'jan@example.com']);

        $this->requestLink('jan@example.com')
            ->assertRedirect(route('password.request'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', self::GENERAL_MESSAGE);

        $this->requestLink('onbekend@example.com')
            ->assertRedirect(route('password.request'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', self::GENERAL_MESSAGE);
    }

    public function test_only_an_existing_account_receives_a_reset_notification(): void
    {
        $user = User::factory()->create(['email' => 'jan@example.com']);

        $this->requestLink('jan@example.com');

        Notification::assertSentToTimes($user, ResetPassword::class, 1);
    }

    public function test_unknown_email_receives_no_notification(): void
    {
        User::factory()->create(['email' => 'jan@example.com']);

        $this->requestLink('onbekend@example.com');

        Notification::assertNothingSent();
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_general_message_appears_once_on_the_page(): void
    {
        User::factory()->create(['email' => 'jan@example.com']);

        foreach (['jan@example.com', 'onbekend@example.com'] as $email) {
            $html = $this->requestLink($email, followRedirects: true)->assertOk()->getContent();

            $this->assertSame(1, substr_count($html, self::GENERAL_MESSAGE), $email);
        }
    }

    public function test_dutch_validation_still_works(): void
    {
        $this->requestLink('')->assertSessionHasErrors(['email' => 'E-mailadres is verplicht.']);
        $this->requestLink('geen-email')->assertSessionHasErrors(['email' => 'Vul een geldig e-mailadres in.']);

        Notification::assertNothingSent();
    }

    public function test_broker_throttling_still_works_with_the_same_message(): void
    {
        $this->freezeTime();
        $user = User::factory()->create(['email' => 'jan@example.com']);

        $this->requestLink('jan@example.com')->assertSessionHas('status', self::GENERAL_MESSAGE);
        $this->requestLink('jan@example.com')
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', self::GENERAL_MESSAGE);

        Notification::assertSentToTimes($user, ResetPassword::class, 1);

        $this->travel(61)->seconds();
        $this->requestLink('jan@example.com');

        Notification::assertSentToTimes($user, ResetPassword::class, 2);
    }

    public function test_reset_link_from_the_email_still_works(): void
    {
        $user = User::factory()->create(['email' => 'jan@example.com']);
        $this->requestLink('jan@example.com');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token) {
            $token = $notification->token;

            return true;
        });

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => 'jan@example.com',
            'password' => 'nieuw-wachtwoord',
            'password_confirmation' => 'nieuw-wachtwoord',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Uw wachtwoord is opnieuw ingesteld. U kunt nu inloggen.');

        $this->assertTrue(Hash::check('nieuw-wachtwoord', $user->fresh()->password));

        $this->post(route('login.store'), ['email' => 'jan@example.com', 'password' => 'nieuw-wachtwoord'])
            ->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_failed_reset_gives_the_same_message_for_existing_and_unknown_email(): void
    {
        $user = User::factory()->create(['email' => 'jan@example.com']);
        Password::createToken($user);

        foreach (['jan@example.com', 'onbekend@example.com'] as $email) {
            $this->post(route('password.update'), [
                'token' => 'verzonnen-token',
                'email' => $email,
                'password' => 'nieuw-wachtwoord',
                'password_confirmation' => 'nieuw-wachtwoord',
            ])->assertSessionHasErrors(['email' => self::INVALID_LINK]);
        }

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    private function requestLink(string $email, bool $followRedirects = false): TestResponse
    {
        $request = $this->from(route('password.request'));

        if ($followRedirects) {
            $request = $request->followingRedirects();
        }

        return $request->post(route('password.email'), ['email' => $email]);
    }
}
