<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_empty_number_of_children_is_refused_and_keeps_the_old_value(): void
    {
        $user = User::factory()->create(['number_of_children' => 2]);

        $this->updateChildren($user, '')
            ->assertRedirect(route('profile.show'))
            ->assertSessionHasErrors([
                'number_of_children' => 'Vul het aantal kinderen in. Heeft u geen kinderen, vul dan 0 in.',
            ]);

        $this->assertSame(2, $user->fresh()->number_of_children);
    }

    public function test_zero_children_is_saved(): void
    {
        $user = User::factory()->create(['number_of_children' => 2]);

        $this->updateChildren($user, '0')
            ->assertRedirect(route('profile.show'))
            ->assertSessionHasNoErrors()
            ->assertSessionHas('status', 'Uw gegevens zijn bijgewerkt.');

        $this->assertSame(0, $user->fresh()->number_of_children);
    }

    public function test_a_valid_number_of_children_is_saved(): void
    {
        $user = User::factory()->create(['number_of_children' => 2]);

        $this->updateChildren($user, '3')->assertSessionHasNoErrors();

        $this->assertSame(3, $user->fresh()->number_of_children);
    }

    public function test_a_negative_number_of_children_is_refused(): void
    {
        $user = User::factory()->create(['number_of_children' => 2]);

        $this->updateChildren($user, '-1')
            ->assertSessionHasErrors(['number_of_children' => 'Het aantal kinderen kan niet negatief zijn.']);

        $this->assertSame(2, $user->fresh()->number_of_children);
    }

    public function test_more_than_20_children_is_refused(): void
    {
        $user = User::factory()->create(['number_of_children' => 2]);

        $this->updateChildren($user, '21')
            ->assertSessionHasErrors(['number_of_children' => 'Het aantal kinderen mag maximaal 20 zijn.']);

        $this->assertSame(2, $user->fresh()->number_of_children);
    }

    public function test_text_or_a_decimal_number_is_refused(): void
    {
        $user = User::factory()->create(['number_of_children' => 2]);

        foreach (['abc', '1.5', '1,5'] as $value) {
            $this->updateChildren($user, $value)
                ->assertSessionHasErrors(['number_of_children' => 'Het aantal kinderen moet een heel getal zijn.']);
        }

        $this->assertSame(2, $user->fresh()->number_of_children);
    }

    public function test_the_children_field_is_required_in_the_form(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('profile.show'))
            ->assertOk()
            ->assertSee('name="number_of_children" value="'.$user->number_of_children.'" required', false);
    }

    /**
     * Send the profile form with only the number of children changed.
     */
    private function updateChildren(User $user, string $children)
    {
        return $this->actingAs($user)
            ->from(route('profile.show'))
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'number_of_children' => $children,
            ]);
    }
}
