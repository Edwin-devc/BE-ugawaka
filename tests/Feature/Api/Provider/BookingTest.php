<?php

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Provider;
use App\Models\Service;
use Laravel\Sanctum\Sanctum;

it('can list all bookings for a provider', function () {
    $provider = Provider::factory()->create();
    $customer = Customer::factory()->create();
    $service = Service::factory()->create();

    Booking::factory(5)->create([
        'provider_id' => $provider->id,
        'customer_id' => $customer->id,
        'service_id' => $service->id,
    ]);

    Sanctum::actingAs($provider, ['*'], 'sanctum');

    $response = $this->getJson('/api/provider/bookings');

    $response->assertStatus(200)
        ->assertJsonCount(5, 'bookings');
});

it('can accept a pending booking', function () {
    $provider = Provider::factory()->create();
    $booking = Booking::factory()->create([
        'provider_id' => $provider->id,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($provider, ['*'], 'sanctum');

    $response = $this->postJson("/api/provider/bookings/{$booking->id}/accept");

    $response->assertStatus(200);
    expect($booking->fresh()->status)->toBe('accepted');
});

it('can reject a pending booking', function () {
    $provider = Provider::factory()->create();
    $booking = Booking::factory()->create([
        'provider_id' => $provider->id,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($provider, ['*'], 'sanctum');

    $response = $this->postJson("/api/provider/bookings/{$booking->id}/reject");

    $response->assertStatus(200);
    expect($booking->fresh()->status)->toBe('rejected');
});

it('can start an accepted booking', function () {
    $provider = Provider::factory()->create();
    $booking = Booking::factory()->create([
        'provider_id' => $provider->id,
        'status' => 'accepted',
    ]);

    Sanctum::actingAs($provider, ['*'], 'sanctum');

    $response = $this->postJson("/api/provider/bookings/{$booking->id}/start");

    $response->assertStatus(200);
    $booking->refresh();
    expect($booking->status)->toBe('in_progress');
    expect($booking->started_at)->not->toBeNull();
});

it('can complete an in_progress booking and calculate cost', function () {
    $provider = Provider::factory()->create([
        'rate' => 20.00,
        'total_earnings' => 100.00,
        'balance' => 100.00,
    ]);

    // Set started_at to 65 minutes ago (so it should count as 2 hours)
    $booking = Booking::factory()->create([
        'provider_id' => $provider->id,
        'status' => 'in_progress',
        'started_at' => now()->subMinutes(65),
    ]);

    Sanctum::actingAs($provider, ['*'], 'sanctum');

    $response = $this->postJson("/api/provider/bookings/{$booking->id}/complete");

    $response->assertStatus(200);
    $booking->refresh();
    $provider->refresh();

    expect($booking->status)->toBe('completed');
    expect($booking->completed_at)->not->toBeNull();
    // 65 minutes is 2 hours -> 2 * UGX 20 = UGX 40
    expect((float) $booking->total_cost)->toBe(40.0);

    // Earnings updated
    expect((float) $provider->total_earnings)->toBe(140.0);
    expect((float) $provider->balance)->toBe(140.0);
});
