<?php

namespace Database\Factories;

use App\Models\Provider;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Provider>
 */
class ProviderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->create(['user_type' => 'provider'])->id,
            'service_id' => Service::first()?->id ?? Service::factory()->create()->id,
            'phone' => fake()->phoneNumber(),
            'hourly_rate' => fake()->numberBetween(20, 150),
            'rating' => fake()->numberBetween(1, 5),
            'status' => 'active',
            'bio' => fake()->paragraph(),
            'total_bookings' => fake()->numberBetween(0, 50),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }

    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'suspended',
        ]);
    }
}
