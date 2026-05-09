<?php

namespace Database\Factories;

use App\Models\Provider;
use App\Models\ProviderLocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProviderLocation>
 */
class ProviderLocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'provider_id' => Provider::factory(),
            'city' => fake()->city(),
            'postal_code' => fake()->postcode(),
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
            'service_radius_km' => fake()->numberBetween(5, 50),
        ];
    }
}
