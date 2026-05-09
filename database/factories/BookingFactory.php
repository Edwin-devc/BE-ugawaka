<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Provider;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'customer_id' => Customer::first()?->id ?? Customer::factory(),
            'provider_id' => Provider::first()?->id ?? Provider::factory(),
            'service_id' => Service::first()?->id ?? Service::factory(),
            'scheduled_at' => fake()->dateTimeBetween('+1 day', '+30 days'),
            'completed_at' => null,
            'total_cost' => null,
            'description' => fake()->sentence(),
            'notes' => fake()->paragraph(),
            'rating' => null,
            'review' => null,
            'status' => 'pending',
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'completed',
            'completed_at' => now(),
            'rating' => fake()->numberBetween(1, 5),
            'review' => fake()->paragraph(),
        ]);
    }

    public function accepted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'accepted',
        ]);
    }
}
