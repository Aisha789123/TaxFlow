<?php

namespace Database\Factories;

use App\Models\ToeslagApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ToeslagApplication>
 */
class ToeslagApplicationFactory extends Factory
{
    /**
     * Define the model's default state: a new application that still has to be reviewed.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => fake()->randomElement(array_keys(ToeslagApplication::TYPES)),
            'status' => 'in_behandeling',
            'details' => [],
            'toelichting' => null,
            'admin_notitie' => null,
            'beoordeeld_op' => null,
        ];
    }

    public function pending(): static
    {
        return $this->withStatus('in_behandeling');
    }

    public function approved(): static
    {
        return $this->withStatus('goedgekeurd')->state(fn (array $attributes) => [
            'beoordeeld_op' => now(),
        ]);
    }

    public function rejected(): static
    {
        return $this->withStatus('afgewezen')->state(fn (array $attributes) => [
            'admin_notitie' => fake()->sentence(),
            'beoordeeld_op' => now(),
        ]);
    }

    public function withdrawn(): static
    {
        return $this->withStatus('ingetrokken');
    }

    /**
     * Only allow statuses that exist in ToeslagApplication::STATUSES.
     */
    private function withStatus(string $status): static
    {
        if (! array_key_exists($status, ToeslagApplication::STATUSES)) {
            throw new \InvalidArgumentException("Onbekende status: {$status}");
        }

        return $this->state(fn (array $attributes) => [
            'status' => $status,
        ]);
    }
}
