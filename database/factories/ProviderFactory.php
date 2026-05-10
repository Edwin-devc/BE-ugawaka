<?php

namespace Database\Factories;

use App\Models\Provider;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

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
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone_number' => fake()->phoneNumber(),
            'password' => Hash::make('password'),
            'latitude' => fake()->latitude(),
            'longitude' => fake()->longitude(),
            'nin' => fake()->unique()->numerify('##############'),
            'rate' => fake()->randomFloat(2, 20, 150),
            'status' => 'inactive',
            'about' => fake()->paragraph(),
            'total_earnings' => fake()->randomFloat(2, 0, 10000),
            'balance' => fake()->randomFloat(2, 0, 2000),
            'service_id' => Service::first()?->id ?? Service::factory()->create()->id,
        ];
    }
}
