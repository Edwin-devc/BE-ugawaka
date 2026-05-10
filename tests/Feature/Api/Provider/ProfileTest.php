<?php

use App\Models\Provider;
use App\Models\Service;
use Laravel\Sanctum\Sanctum;

it('returns the provider profile', function () {
    $service = Service::factory()->create(['name' => 'Plumbing']);

    $provider = Provider::factory()->create([
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'status' => 'active',
        'rate' => 25.50,
        'service_id' => $service->id,
        'phone_number' => '1234567890',
        'about' => 'I am a plumber',
        'total_earnings' => 100.50,
        'balance' => 100.50,
    ]);

    Sanctum::actingAs($provider, ['*'], 'sanctum');

    $response = $this->getJson('/api/provider/profile');

    $response->assertStatus(200)
        ->assertJsonPath('profile.name', 'John Doe')
        ->assertJsonPath('profile.email', 'john@example.com')
        ->assertJsonPath('profile.status', 'active')
        ->assertJsonPath('profile.rate', 25.50)
        ->assertJsonPath('profile.service_id', $service->id)
        ->assertJsonPath('profile.service_name', 'Plumbing')
        ->assertJsonPath('profile.phone_number', '1234567890')
        ->assertJsonPath('profile.about', 'I am a plumber')
        ->assertJsonPath('profile.total_earnings', 100.50)
        ->assertJsonPath('profile.balance', 100.50);
});
