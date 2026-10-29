<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomepageTest extends TestCase
{
    public function test_homepage_shows_the_working_features(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Huurtoeslag')
            ->assertSee('Zorgtoeslag')
            ->assertSee('Kinderopvangtoeslag')
            ->assertSee('Volg uw aanvraag')
            ->assertSee('Mijn gegevens');
    }

    public function test_homepage_says_it_is_a_school_project_with_fictional_data(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('schoolproject')
            ->assertSee('fictief');
    }

    public function test_homepage_does_not_promise_tax_return_features(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Aangifte doen')
            ->assertDontSee('verstuur uw jaarlijkse aangifte')
            ->assertDontSee('Vul uw aangifte in')
            ->assertDontSee('indienen van uw aangifte')
            ->assertDontSee('persoonlijke ondersteuning');
    }

    public function test_homepage_keeps_images_and_animations(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('images/homepage/hero-tax-forms.jpg', false)
            ->assertSee('alt="Formulieren en een rekenmachine op tafel"', false)
            ->assertSee('images/homepage/signing-document.jpg', false)
            ->assertSee('images/homepage/handshake.jpg', false)
            ->assertSee('class="reveal', false);
    }

    public function test_homepage_has_no_inline_css_or_javascript(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();

        $this->assertStringNotContainsString('style=', $html);
        $this->assertStringNotContainsString('<style', $html);
        $this->assertDoesNotMatchRegularExpression('/<script(?![^>]*\bsrc=)[^>]*>/i', $html);
        $this->assertDoesNotMatchRegularExpression('/\son[a-z]+=/i', $html);
    }
}
