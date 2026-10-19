<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class StatusMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_status_message_appears_once_on_login_page(): void
    {
        $response = $this->withSession(['status' => 'Testmelding'])->get(route('login'));

        $this->assertSeenOnce($response, 'Testmelding');
    }

    public function test_status_message_appears_once_on_forgot_password_page(): void
    {
        $response = $this->withSession(['status' => 'Testmelding'])->get(route('password.request'));

        $this->assertSeenOnce($response, 'Testmelding');
    }

    public function test_forgot_password_flow_shows_status_once(): void
    {
        Notification::fake();
        User::factory()->create(['email' => 'jan@example.com']);

        $response = $this->from(route('password.request'))
            ->followingRedirects()
            ->post(route('password.email'), ['email' => 'jan@example.com']);

        $this->assertSeenOnce($response, __(Password::RESET_LINK_SENT));
    }

    public function test_successful_password_reset_shows_status_once_on_login_page(): void
    {
        $user = User::factory()->create(['email' => 'jan@example.com']);

        $response = $this->followingRedirects()->post(route('password.update'), [
            'token' => Password::createToken($user),
            'email' => 'jan@example.com',
            'password' => 'nieuw-wachtwoord',
            'password_confirmation' => 'nieuw-wachtwoord',
        ]);

        $response->assertSee('Inloggen bij TaxFlow NL');
        $this->assertSeenOnce($response, __(Password::PASSWORD_RESET));
    }

    public function test_status_message_appears_once_for_logged_in_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->followingRedirects()
            ->patch(route('profile.update'), ['name' => 'Jan Jansen', 'number_of_children' => 0]);

        $this->assertSeenOnce($response, 'Uw gegevens zijn bijgewerkt.');
    }

    private function assertSeenOnce(TestResponse $response, string $message): void
    {
        $response->assertOk();

        $this->assertSame(1, substr_count($response->getContent(), e($message)), "\"{$message}\" should appear exactly once.");
    }
}
