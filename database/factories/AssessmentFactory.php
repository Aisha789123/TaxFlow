<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Assessment>
 */
class AssessmentFactory extends Factory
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
            'reference' => strtoupper(fake()->unique()->bothify('??-####-###')),
            'type' => fake()->randomElement(['voorlopige_aanslag', 'definitieve_aanslag']),
            'year' => fake()->numberBetween(2022, 2025),
            'amount' => fake()->randomFloat(2, 10, 2000),
            'direction' => fake()->randomElement(['te_betalen', 'te_ontvangen']),
            'due_date' => fake()->dateTimeBetween('now', '+6 months'),
            'status' => fake()->randomElement(['open', 'betaald', 'verrekend']),
        ];
    }
}
