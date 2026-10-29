<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\TaxReturn>
 */
class TaxReturnFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'year' => fake()->numberBetween(2022, 2025),
            'status' => fake()->randomElement(['te_starten', 'in_behandeling', 'afgehandeld']),
            'amount' => fake()->randomFloat(2, -500, 1500),
            'submitted_at' => fake()->dateTimeBetween('-2 years', 'now'),
            'deadline' => fake()->dateTimeBetween('now', '+6 months'),
        ];
    }
}
