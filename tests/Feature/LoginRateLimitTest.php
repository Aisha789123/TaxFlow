<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class LoginRateLimitTest extends TestCase
{
    use RefreshDatabase;

    private const WRONG_LOGIN = 'De inloggegevens komen niet overeen met onze administratie.';

    private const BLOCKED_ACCOUNT = 'Uw account is geblokkeerd. Neem contact op met de beheerder.';

    private const TOO_MANY = 'Te veel inlogpogingen. Probeer het over 60 seconden opnieuw.';

    protected function setUp(): void
    {
        parent::setUp();

        // Freeze the clock, so the remaining wait time in the message is always exact.
        $this->freezeTime();
    }

    public function test_user_can_log_in_with_correct_password(): void
    {
        $user = User::factory()->create(['email' => 'jan@example.com']);

        $this->login('jan@example.com', 'password')->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_four_wrong_attempts_do_not_block_login(): void
    {
        $user = User::factory()->create(['email' => 'jan@example.com']);

        for ($i = 0; $i < 4; $i++) {
            $this->login('jan@example.com', 'fout')->assertSessionHasErrors(['email' => self::WRONG_LOGIN]);
        }

        $this->login('jan@example.com', 'password')->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_sixth_attempt_is_blocked_even_with_correct_password(): void
    {
        User::factory()->create(['email' => 'jan@example.com']);

        $this->failLogins('jan@example.com', 5);

        $this->login('jan@example.com', 'password')
            ->assertSessionHasErrors(['email' => self::TOO_MANY])
            ->assertSessionHasInput('email', 'jan@example.com')
            ->assertSessionMissing('_old_input.password');

        $this->assertGuest();
    }

    public function test_message_shows_remaining_wait_time(): void
    {
        User::factory()->create(['email' => 'jan@example.com']);

        $this->failLogins('jan@example.com', 5);
        $this->travel(20)->seconds();

        $this->login('jan@example.com', 'fout')
            ->assertSessionHasErrors(['email' => 'Te veel inlogpogingen. Probeer het over 40 seconden opnieuw.']);
    }

    public function test_user_can_log_in_again_after_61_seconds(): void
    {
        $user = User::factory()->create(['email' => 'jan@example.com']);

        $this->failLogins('jan@example.com', 5);
        $this->login('jan@example.com', 'password')->assertSessionHasErrors(['email' => self::TOO_MANY]);

        $this->travel(61)->seconds();

        $this->login('jan@example.com', 'password')->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_successful_login_clears_earlier_failed_attempts(): void
    {
        User::factory()->create(['email' => 'jan@example.com']);

        $this->failLogins('jan@example.com', 4);
        $this->login('jan@example.com', 'password')->assertRedirect(route('dashboard'));
        $this->post(route('logout'));

        // Without clearing, the counter would now be at 8 attempts.
        $this->failLogins('jan@example.com', 4);
        $this->login('jan@example.com', 'password')->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }

    public function test_different_email_addresses_have_separate_counters(): void
    {
        User::factory()->create(['email' => 'jan@example.com']);
        $piet = User::factory()->create(['email' => 'piet@example.com']);

        $this->failLogins('jan@example.com', 5);
        $this->login('jan@example.com', 'password')->assertSessionHasErrors(['email' => self::TOO_MANY]);

        $this->login('piet@example.com', 'password')->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($piet);
    }

    public function test_capital_letters_do_not_bypass_the_counter(): void
    {
        User::factory()->create(['email' => 'jan@example.com']);

        $this->failLogins('jan@example.com', 3);
        $this->failLogins('JAN@Example.com', 1);
        $this->failLogins(' Jan@example.COM ', 1);

        $this->login('jan@example.com', 'password')->assertSessionHasErrors(['email' => self::TOO_MANY]);
        $this->assertGuest();
    }

    public function test_different_ip_addresses_have_separate_counters(): void
    {
        $user = User::factory()->create(['email' => 'jan@example.com']);

        $this->failLogins('jan@example.com', 5, '10.0.0.1');
        $this->login('jan@example.com', 'password', '10.0.0.1')->assertSessionHasErrors(['email' => self::TOO_MANY]);

        $this->login('jan@example.com', 'password', '10.0.0.2')->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_unknown_email_address_gets_the_same_rate_limit(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->login('onbekend@example.com', 'fout')->assertSessionHasErrors(['email' => self::WRONG_LOGIN]);
        }

        $this->login('onbekend@example.com', 'fout')->assertSessionHasErrors(['email' => self::TOO_MANY]);
        $this->assertGuest();
    }

    public function test_blocked_account_still_gets_blocked_message_and_stays_logged_out(): void
    {
        User::factory()->create(['email' => 'jan@example.com', 'is_blocked' => true]);

        $this->login('jan@example.com', 'password')
            ->assertSessionHasErrors(['email' => self::BLOCKED_ACCOUNT])
            ->assertSessionHasInput('email', 'jan@example.com');

        $this->assertGuest();
    }

    public function test_repeated_attempts_on_blocked_account_lead_to_rate_limit(): void
    {
        User::factory()->create(['email' => 'jan@example.com', 'is_blocked' => true]);

        for ($i = 0; $i < 5; $i++) {
            $this->login('jan@example.com', 'password')->assertSessionHasErrors(['email' => self::BLOCKED_ACCOUNT]);
        }

        $this->login('jan@example.com', 'password')->assertSessionHasErrors(['email' => self::TOO_MANY]);
        $this->assertGuest();
    }

    private function login(string $email, string $password, string $ip = '127.0.0.1'): TestResponse
    {
        return $this->withServerVariables(['REMOTE_ADDR' => $ip])
            ->from(route('login'))
            ->post(route('login.store'), ['email' => $email, 'password' => $password]);
    }

    private function failLogins(string $email, int $times, string $ip = '127.0.0.1'): void
    {
        for ($i = 0; $i < $times; $i++) {
            $this->login($email, 'fout', $ip);
        }
    }
}
