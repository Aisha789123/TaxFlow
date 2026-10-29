<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResponsiveNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_logged_in_user_has_a_mobile_menu_button(): void
    {
        $content = $this->actingAs(User::factory()->create())->get(route('dashboard'))->getContent();

        $this->assertMatchesRegularExpression(
            '/<button type="button" aria-controls="hoofdmenu" aria-expanded="false"[^>]*>\s*Menu\s*<\/button>/',
            $content
        );
    }

    public function test_menu_button_is_only_shown_on_small_screens(): void
    {
        $content = $this->actingAs(User::factory()->create())->get(route('dashboard'))->getContent();

        $this->assertMatchesRegularExpression('/<header class="[^"]*md:hidden[^"]*">.*?aria-controls="hoofdmenu".*?<\/header>/s', $content);
    }

    public function test_menu_is_closed_by_default_and_visible_on_desktop(): void
    {
        $content = $this->actingAs(User::factory()->create())->get(route('dashboard'))->getContent();

        $this->assertMatchesRegularExpression('/<aside id="hoofdmenu" class="hidden md:flex [^"]*">/', $content);
    }

    public function test_menu_contains_all_user_links(): void
    {
        $menu = $this->menuOf(User::factory()->create());

        foreach (['dashboard', 'toeslagen.index', 'toeslag-aanvragen.index', 'tax-returns.index', 'assessments.index', 'messages.index', 'profile.show'] as $route) {
            $this->assertStringContainsString('href="'.route($route).'"', $menu);
        }
    }

    public function test_normal_user_does_not_see_admin_links(): void
    {
        $content = $this->actingAs(User::factory()->create())->get(route('dashboard'))->getContent();

        foreach (['admin.dashboard', 'admin.users.index', 'admin.applications.index'] as $route) {
            $this->assertStringNotContainsString('href="'.route($route).'"', $content);
        }
        $this->assertStringNotContainsString('Beheeroverzicht', $content);
    }

    public function test_admin_sees_admin_links_in_the_menu(): void
    {
        $menu = $this->menuOf(User::factory()->admin()->create());

        foreach (['admin.dashboard', 'admin.users.index', 'admin.applications.index'] as $route) {
            $this->assertStringContainsString('href="'.route($route).'"', $menu);
        }
    }

    public function test_menu_links_are_only_rendered_once(): void
    {
        $content = $this->actingAs(User::factory()->create())->get(route('messages.index'))->getContent();

        // One navigation list for mobile and desktop, so every menu link appears exactly once.
        $this->assertSame(1, substr_count($content, 'href="'.route('assessments.index').'"'));
        $this->assertSame(1, substr_count($content, 'aria-label="Hoofdmenu"'));
    }

    public function test_guest_does_not_see_the_menu_button(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertDontSee('aria-controls="hoofdmenu"', false);
    }

    public function test_layout_has_no_inline_css_or_javascript(): void
    {
        $this->actingAs(User::factory()->admin()->create())->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('style=', false)
            ->assertDontSee('onclick', false)
            ->assertDontSee('<script>', false);
    }

    public function test_tax_returns_table_can_scroll_horizontally(): void
    {
        $this->actingAs(User::factory()->create())->get(route('tax-returns.index'))
            ->assertOk()
            ->assertSee('overflow-x-auto', false)
            ->assertDontSee('overflow-hidden', false);
    }

    public function test_assessments_table_can_scroll_horizontally(): void
    {
        $this->actingAs(User::factory()->create())->get(route('assessments.index'))
            ->assertOk()
            ->assertSee('overflow-x-auto', false)
            ->assertDontSee('overflow-hidden', false);
    }

    /**
     * Return only the HTML of the sidebar menu, so links elsewhere on the page do not count.
     */
    private function menuOf(User $user): string
    {
        $content = $this->actingAs($user)->get(route('dashboard'))->getContent();

        $this->assertMatchesRegularExpression('/<aside id="hoofdmenu".*?<\/aside>/s', $content);
        preg_match('/<aside id="hoofdmenu".*?<\/aside>/s', $content, $match);

        return $match[0];
    }
}
