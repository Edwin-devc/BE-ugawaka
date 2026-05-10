<?php

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Provider;
use App\Models\Service;
use Laravel\Sanctum\Sanctum;

it('returns provider dashboard statistics and pending bookings', function () {
    $provider = Provider::factory()->create([
        'total_earnings' => 1000.50,
    ]);

    $customer = Customer::factory()->create();
    $service = Service::factory()->create();

    // 2 completed bookings (with ratings)
    Booking::factory()->create([
        'provider_id' => $provider->id,
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'status' => 'completed',
        'rating' => 4.0,
    ]);
    Booking::factory()->create([
        'provider_id' => $provider->id,
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'status' => 'completed',
        'rating' => 5.0,
    ]);

    // 4 pending bookings
    Booking::factory(4)->create([
        'provider_id' => $provider->id,
        'customer_id' => $customer->id,
        'service_id' => $service->id,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($provider, ['*'], 'sanctum');

    $response = $this->getJson('/api/provider/home');

    $response->assertStatus(200)
        ->assertJsonPath('statistics.total_earnings', 1000.50)
        ->assertJsonPath('statistics.completed', 2)
        ->assertJsonPath('statistics.pending', 4)
        ->assertJsonPath('statistics.rating', 4.5)
        ->assertJsonCount(3, 'pending_bookings'); // Limited to 3
});
