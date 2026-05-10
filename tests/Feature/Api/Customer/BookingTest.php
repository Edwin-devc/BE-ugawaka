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

it('can create a booking for the authenticated customer', function () {
    $customer = Customer::factory()->create();
    $service = Service::factory()->create();
    $provider = Provider::factory()->create(['service_id' => $service->id]);

    Sanctum::actingAs($customer, ['*'], 'sanctum');

    $response = $this->postJson('/api/customer/bookings', [
        'provider_id' => $provider->id,
        'scheduled_on' => now()->addDay()->toDateString(),
        'description' => 'Fix my sink',
    ]);

    $response->assertCreated()
        ->assertJsonPath('booking.provider_id', $provider->id)
        ->assertJsonPath('booking.service_id', $service->id)
        ->assertJsonPath('booking.status', 'pending');

    $this->assertDatabaseHas('bookings', [
        'customer_id' => $customer->id,
        'provider_id' => $provider->id,
        'service_id' => $service->id,
        'description' => 'Fix my sink',
        'status' => 'pending',
    ]);
});

it('can create a booking with latitude and longitude', function () {
    $customer = Customer::factory()->create();
    $service = Service::factory()->create();
    $provider = Provider::factory()->create(['service_id' => $service->id]);

    Sanctum::actingAs($customer, ['*'], 'sanctum');

    $response = $this->postJson('/api/customer/bookings', [
        'provider_id' => $provider->id,
        'scheduled_on' => now()->addDay()->toDateString(),
        'description' => 'Fix my sink',
        'latitude' => -1.2833,
        'longitude' => 36.8167,
    ]);

    $response->assertCreated()
        ->assertJsonPath('booking.latitude', -1.2833)
        ->assertJsonPath('booking.longitude', 36.8167);

    $this->assertDatabaseHas('bookings', [
        'customer_id' => $customer->id,
        'latitude' => -1.2833,
        'longitude' => 36.8167,
    ]);
});

it('can retrieve a specific booking that belongs to the authenticated customer', function () {
    $customer = Customer::factory()->create();
    $service = Service::factory()->create();
    $provider = Provider::factory()->create(['service_id' => $service->id]);
    $booking = Booking::factory()->create([
        'customer_id' => $customer->id,
        'provider_id' => $provider->id,
        'service_id' => $service->id,
    ]);

    Sanctum::actingAs($customer, ['*'], 'sanctum');

    $response = $this->getJson('/api/customer/bookings/'.$booking->id);

    $response->assertSuccessful()
        ->assertJsonPath('booking.id', $booking->id)
        ->assertJsonPath('booking.provider.id', $provider->id)
        ->assertJsonPath('booking.service.id', $service->id);
});

it('cannot retrieve another customer booking', function () {
    $customer = Customer::factory()->create();
    $otherCustomer = Customer::factory()->create();
    $booking = Booking::factory()->create([
        'customer_id' => $otherCustomer->id,
    ]);

    Sanctum::actingAs($customer, ['*'], 'sanctum');

    $response = $this->getJson('/api/customer/bookings/'.$booking->id);

    $response->assertForbidden();
});

it('can cancel a pending booking', function () {
    $customer = Customer::factory()->create();
    $booking = Booking::factory()->create([
        'customer_id' => $customer->id,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($customer, ['*'], 'sanctum');

    $response = $this->putJson('/api/customer/bookings/'.$booking->id.'/cancel');

    $response->assertSuccessful()
        ->assertJsonPath('message', 'Booking cancelled successfully')
        ->assertJsonPath('booking.status', 'cancelled');

    $this->assertDatabaseHas('bookings', [
        'id' => $booking->id,
        'status' => 'cancelled',
    ]);
});

it('can cancel an accepted booking', function () {
    $customer = Customer::factory()->create();
    $booking = Booking::factory()->accepted()->create([
        'customer_id' => $customer->id,
    ]);

    Sanctum::actingAs($customer, ['*'], 'sanctum');

    $response = $this->putJson('/api/customer/bookings/'.$booking->id.'/cancel');

    $response->assertSuccessful()
        ->assertJsonPath('booking.status', 'cancelled');
});

it('cannot cancel a completed booking', function () {
    $customer = Customer::factory()->create();
    $booking = Booking::factory()->completed()->create([
        'customer_id' => $customer->id,
    ]);

    Sanctum::actingAs($customer, ['*'], 'sanctum');

    $response = $this->putJson('/api/customer/bookings/'.$booking->id.'/cancel');

    $response->assertStatus(422)
        ->assertJsonPath('message', 'Cannot cancel a booking that is already completed');
});

it('cannot retrieve bookings without authentication', function () {
    $response = $this->getJson('/api/customer/bookings');

    $response->assertStatus(401);
});
