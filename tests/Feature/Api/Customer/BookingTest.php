<?php

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Provider;
use App\Models\Service;
use Laravel\Sanctum\Sanctum;

it('can retrieve customer bookings', function () {
    $customer = Customer::factory()->create();
    $service = Service::factory()->create();
    $provider = Provider::factory()->create(['service_id' => $service->id]);

    Booking::factory()->count(2)->create([
        'customer_id' => $customer->id,
        'provider_id' => $provider->id,
        'service_id' => $service->id,
    ]);

    // Create a booking for another customer
    Booking::factory()->create([
        'customer_id' => Customer::factory(),
    ]);

    Sanctum::actingAs($customer, ['*'], 'sanctum');
    $response = $this->getJson('/api/customer/bookings');

    $response->assertStatus(200)
        ->assertJsonCount(2, 'bookings')
        ->assertJsonStructure([
            'bookings' => [
                '*' => [
                    'id',
                    'service',
                    'provider',
                ],
            ],
        ]);
});

it('cannot retrieve bookings without authentication', function () {
    $response = $this->getJson('/api/customer/bookings');

    $response->assertStatus(401);
});
