<?php

namespace Tests\Feature;

use App\Models\User;
use DOMDocument;
use DOMXPath;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthPagesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Every account page: route, title/h1, form action, expected inputs (id => autocomplete) and links.
     */
    public static function pages(): array
    {
        return [
            'inloggen' => [[
                'route' => ['login', []],
                'title' => 'Inloggen',
                'h1' => 'Inloggen bij TaxFlow NL',
                'action' => 'login.store',
                'inputs' => ['email' => 'email', 'password' => 'current-password'],
                'links' => ['password.request', 'register'],
            ]],
            'registreren' => [[
                'route' => ['register', []],
                'title' => 'Account aanmaken',
                'h1' => 'Account aanmaken',
                'action' => 'register.store',
                'inputs' => ['name' => 'name', 'email' => 'email', 'password' => 'new-password', 'password_confirmation' => 'new-password'],
                'links' => ['login'],
            ]],
            'wachtwoord vergeten' => [[
                'route' => ['password.request', []],
                'title' => 'Wachtwoord vergeten',
                'h1' => 'Wachtwoord vergeten',
                'action' => 'password.email',
                'inputs' => ['email' => 'email'],
                'links' => ['login'],
            ]],
            'wachtwoord resetten' => [[
                'route' => ['password.reset', ['token' => 'test-token', 'email' => 'jan@example.com']],
                'title' => 'Nieuw wachtwoord instellen',
                'h1' => 'Nieuw wachtwoord instellen',
                'action' => 'password.update',
                'inputs' => ['email' => 'email', 'password' => 'new-password', 'password_confirmation' => 'new-password'],
                'links' => ['login'],
            ]],
        ];
    }

    #[DataProvider('pages')]
    public function test_page_loads_with_its_own_title_and_heading(array $page): void
    {
        $response = $this->get(route(...$page['route']))->assertOk();
        $xpath = $this->xpath($response->getContent());

        $response->assertSee('<title>'.$page['title'].' &mdash;', false);
        $h1 = $xpath->query('//h1');
        $this->assertSame(1, $h1->length);
        $this->assertSame($page['h1'], trim($h1->item(0)->textContent));
    }

    #[DataProvider('pages')]
    public function test_page_has_exactly_one_form_with_csrf_token_and_correct_action(array $page): void
    {
        $xpath = $this->xpath($this->get(route(...$page['route']))->getContent());

        $this->assertSame(1, $xpath->query('//main//form')->length);
        $this->assertSame(1, $xpath->query('//main//input[@name="_token"]')->length);
        $this->assertSame(1, $xpath->query('//main//form[@method="POST"][@action="'.route($page['action']).'"]//input[@type="hidden"][@name="_token"]')->length);
        $this->assertSame(1, $xpath->query('//main//form//button[@type="submit"]')->length);
    }

    #[DataProvider('pages')]
    public function test_required_inputs_have_a_label_and_autocomplete(array $page): void
    {
        $xpath = $this->xpath($this->get(route(...$page['route']))->getContent());

        foreach ($page['inputs'] as $id => $autocomplete) {
            $this->assertSame(1, $xpath->query("//main//form//input[@id='{$id}'][@name='{$id}'][@required][@autocomplete='{$autocomplete}']")->length, "Input #{$id} needs required and autocomplete={$autocomplete}.");
        }
    }

    #[DataProvider('pages')]
    public function test_every_input_has_a_linked_label(array $page): void
    {
        $xpath = $this->xpath($this->get(route(...$page['route']))->getContent());

        foreach ($xpath->query('//main//input[not(@type="hidden")]') as $input) {
            $id = $input->getAttribute('id');

            if ($id === '') {
                $this->assertSame(1, $xpath->query('ancestor::label', $input)->length, 'Input without id must be inside a label.');
            } else {
                $this->assertSame(1, $xpath->query("//label[@for='{$id}']")->length, "Input #{$id} needs exactly one label.");
            }
        }
    }

    #[DataProvider('pages')]
    public function test_page_has_no_duplicate_ids(array $page): void
    {
        $xpath = $this->xpath($this->get(route(...$page['route']))->getContent());

        $ids = array_map(fn ($node) => $node->getAttribute('id'), iterator_to_array($xpath->query('//*[@id]')));
        $this->assertSame(array_unique($ids), $ids);
    }

    #[DataProvider('pages')]
    public function test_page_has_no_duplicate_inputs_or_attributes(array $page): void
    {
        $html = $this->get(route(...$page['route']))->getContent();
        $xpath = $this->xpath($html);

        $names = array_map(fn ($node) => $node->getAttribute('name'), iterator_to_array($xpath->query('//main//input')));
        $this->assertSame(array_unique($names), $names);
        $this->assertNoDuplicateAttributes($html);
    }

    #[DataProvider('pages')]
    public function test_page_links_to_the_other_account_pages(array $page): void
    {
        $response = $this->get(route(...$page['route']))->assertOk();

        foreach ($page['links'] as $link) {
            $response->assertSee('href="'.route($link).'"', false);
        }
    }

    #[DataProvider('pages')]
    public function test_page_has_no_inline_css_or_javascript(array $page): void
    {
        $html = $this->get(route(...$page['route']))->assertOk()->getContent();

        $this->assertStringNotContainsString('style=', $html);
        $this->assertStringNotContainsString('<style', $html);
        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\bsrc=)[^>]*>/i', $html);
        $this->assertDoesNotMatchRegularExpression('/\son[a-z]+=/i', $html);
    }

    #[DataProvider('pages')]
    public function test_page_does_not_mention_general_tax_matters(array $page): void
    {
        $html = $this->get(route(...$page['route']))->assertOk()->getContent();

        $this->assertStringNotContainsStringIgnoringCase('belastingzaken', $html);
    }

    #[DataProvider('pages')]
    public function test_page_shows_the_shared_information_panel(array $page): void
    {
        $xpath = $this->xpath($this->get(route(...$page['route']))->getContent());

        $this->assertSame(1, $xpath->query('//aside[.//h2[contains(., "Uw toeslagen op één plek")]]')->length);
        $this->assertSame(3, $xpath->query('//aside//li')->length);
        $this->assertSame(1, $xpath->query('//aside//p[contains(., "Schoolproject")]')->length);
    }

    #[DataProvider('pages')]
    public function test_logo_is_only_shown_once_in_the_navigation(array $page): void
    {
        $xpath = $this->xpath($this->get(route(...$page['route']))->getContent());

        $this->assertSame(1, $xpath->query('//span[normalize-space()="TF"]')->length);
        $this->assertSame(1, $xpath->query('//header//span[normalize-space()="TF"]')->length);
    }

    #[DataProvider('pages')]
    public function test_decorative_image_has_an_empty_alt_text(array $page): void
    {
        $xpath = $this->xpath($this->get(route(...$page['route']))->getContent());

        $images = $xpath->query('//img');
        $this->assertSame(1, $images->length);
        $this->assertStringEndsWith('images/homepage/consulting.jpg', $images->item(0)->getAttribute('src'));
        $this->assertTrue($images->item(0)->hasAttribute('alt'));
        $this->assertSame('', $images->item(0)->getAttribute('alt'));
    }

    public function test_login_form_has_a_remember_me_checkbox(): void
    {
        $xpath = $this->xpath($this->get(route('login'))->getContent());

        $this->assertSame(1, $xpath->query('//main//form//input[@type="checkbox"][@name="remember"]')->length);
    }

    public function test_login_page_shows_a_status_message(): void
    {
        $this->withSession(['status' => 'Uw wachtwoord is gewijzigd.'])
            ->get(route('login'))
            ->assertOk()
            ->assertSee('Uw wachtwoord is gewijzigd.');
    }

    public function test_failed_login_shows_an_accessible_error(): void
    {
        User::factory()->create(['email' => 'jan@example.com']);

        $html = $this->from(route('login'))
            ->followingRedirects()
            ->post(route('login.store'), ['email' => 'jan@example.com', 'password' => 'fout'])
            ->assertOk()
            ->getContent();
        $xpath = $this->xpath($html);

        $alert = $xpath->query('//*[@role="alert"]');
        $this->assertSame(1, $alert->length);
        $this->assertStringContainsString('Controleer het gemarkeerde veld.', $alert->item(0)->textContent);

        $this->assertSame(1, $xpath->query('//input[@id="email"][@aria-invalid="true"][@aria-describedby="email-error"][@value="jan@example.com"]')->length);
        $this->assertStringContainsString('De inloggegevens komen niet overeen met onze administratie.', $xpath->query('//*[@id="email-error"]')->item(0)->textContent);
        $this->assertSame(1, substr_count($html, 'De inloggegevens komen niet overeen met onze administratie.'));

        $this->assertSame(0, $xpath->query('//input[@id="password"][@aria-invalid]')->length);
        $this->assertSame(0, $xpath->query('//input[@id="password"][@aria-describedby]')->length);
    }

    public function test_register_errors_are_shown_at_each_field(): void
    {
        $html = $this->from(route('register'))
            ->followingRedirects()
            ->post(route('register.store'), [
                'name' => 'Jan Jansen',
                'email' => 'geen-email',
                'password' => 'kort',
                'password_confirmation' => 'anders',
            ])
            ->assertOk()
            ->getContent();
        $xpath = $this->xpath($html);

        $alert = $xpath->query('//*[@role="alert"]');
        $this->assertSame(1, $alert->length);
        $this->assertStringContainsString('Controleer de gemarkeerde velden.', $alert->item(0)->textContent);

        $this->assertSame(1, $xpath->query('//input[@id="email"][@aria-invalid="true"][@aria-describedby="email-error"][@value="geen-email"]')->length);
        $this->assertSame(1, $xpath->query('//input[@id="password"][@aria-invalid="true"][@aria-describedby="password-hint password-error"]')->length);
        $this->assertSame(1, $xpath->query('//*[@id="email-error"]')->length);
        $this->assertSame(1, $xpath->query('//*[@id="password-error"]')->length);
        $this->assertSame(1, substr_count($html, 'Vul een geldig e-mailadres in.'));

        $this->assertNoDuplicateAttributes($html);

        $this->assertSame(1, $xpath->query('//input[@id="name"][@value="Jan Jansen"][not(@aria-invalid)]')->length);
        $this->assertSame(0, $xpath->query('//input[@type="password"][@value]')->length);
    }

    public function test_register_still_creates_an_account(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Jan Jansen',
            'email' => 'jan@example.com',
            'password' => 'geheim123',
            'password_confirmation' => 'geheim123',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['email' => 'jan@example.com']);
        $this->assertAuthenticated();
    }

    public function test_forgot_password_shows_field_error_for_invalid_email(): void
    {
        $xpath = $this->xpath($this->from(route('password.request'))
            ->followingRedirects()
            ->post(route('password.email'), ['email' => 'geen-email'])
            ->assertOk()
            ->getContent());

        $this->assertSame(1, $xpath->query('//*[@role="alert"]')->length);
        $this->assertSame(1, $xpath->query('//input[@id="email"][@aria-invalid="true"][@aria-describedby="email-error"]')->length);
    }

    public function test_forgot_password_shows_the_general_status_message_once(): void
    {
        $html = $this->from(route('password.request'))
            ->followingRedirects()
            ->post(route('password.email'), ['email' => 'onbekend@example.com'])
            ->assertOk()
            ->getContent();

        $this->assertSame(1, substr_count($html, 'Als het e-mailadres bij ons bekend is, ontvangt u een link om uw wachtwoord opnieuw in te stellen.'));
        $this->assertStringNotContainsString('role="alert"', $html);
    }

    public function test_reset_page_keeps_token_and_email_in_the_form(): void
    {
        $xpath = $this->xpath($this->get(route('password.reset', ['token' => 'test-token', 'email' => 'jan@example.com']))->getContent());

        $this->assertSame(1, $xpath->query('//main//form//input[@type="hidden"][@name="token"][@value="test-token"]')->length);
        $this->assertSame(1, $xpath->query('//input[@id="email"][@value="jan@example.com"]')->length);
    }

    public function test_reset_with_invalid_token_shows_an_error_at_the_email_field(): void
    {
        User::factory()->create(['email' => 'jan@example.com']);
        $resetPage = route('password.reset', ['token' => 'ongeldig', 'email' => 'jan@example.com']);

        $html = $this->from($resetPage)
            ->followingRedirects()
            ->post(route('password.update'), [
                'token' => 'ongeldig',
                'email' => 'jan@example.com',
                'password' => 'nieuwgeheim',
                'password_confirmation' => 'nieuwgeheim',
            ])
            ->assertOk()
            ->getContent();
        $xpath = $this->xpath($html);

        $this->assertSame(1, $xpath->query('//*[@role="alert"]')->length);
        $this->assertSame(1, $xpath->query('//input[@id="email"][@aria-invalid="true"][@aria-describedby="email-error"]')->length);
        $this->assertSame(1, substr_count($html, 'Deze link om uw wachtwoord opnieuw in te stellen is ongeldig of verlopen.'));
    }

    public function test_reset_error_without_field_is_shown_in_the_general_message(): void
    {
        $resetPage = route('password.reset', ['token' => 'test-token', 'email' => 'jan@example.com']);

        $this->from($resetPage)
            ->post(route('password.update'), [
                'email' => 'jan@example.com',
                'password' => 'nieuwgeheim',
                'password_confirmation' => 'nieuwgeheim',
            ])
            ->assertSessionHasErrors('token');
        $message = session('errors')->first('token');

        $xpath = $this->xpath($this->get($resetPage)->getContent());

        $alert = $xpath->query('//*[@role="alert"]');
        $this->assertSame(1, $alert->length);
        $this->assertStringContainsString($message, $alert->item(0)->textContent);
        $this->assertStringNotContainsString('Controleer', $alert->item(0)->textContent);
    }

    public function test_reset_with_valid_token_changes_the_password(): void
    {
        $user = User::factory()->create(['email' => 'jan@example.com']);
        $token = Password::createToken($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => 'jan@example.com']))->assertOk();

        $html = $this->followingRedirects()
            ->post(route('password.update'), [
                'token' => $token,
                'email' => 'jan@example.com',
                'password' => 'nieuwgeheim',
                'password_confirmation' => 'nieuwgeheim',
            ])
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('Inloggen bij TaxFlow NL', $html);
        $this->assertSame(1, substr_count($html, __(Password::PASSWORD_RESET)));
        $this->assertTrue(Hash::check('nieuwgeheim', $user->fresh()->password));
    }

    /**
     * DOMDocument silently drops repeated attributes, so check the raw HTML of every tag.
     */
    private function assertNoDuplicateAttributes(string $html): void
    {
        preg_match_all('/<[a-z][a-z0-9-]*\s[^>]*>/i', $html, $tags);

        foreach ($tags[0] as $tag) {
            preg_match_all('/\s([a-z][a-z0-9:_-]*)(?==|\s|\/?>)/i', preg_replace('/"[^"]*"/', '""', $tag), $attributes);
            $names = array_map('strtolower', $attributes[1]);
            $this->assertSame(array_unique($names), $names, "Duplicate attribute in: {$tag}");
        }
    }

    private function xpath(string $html): DOMXPath
    {
        $dom = new DOMDocument;
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">'.$html);
        libxml_clear_errors();

        return new DOMXPath($dom);
    }
}
