<?php

use App\Models\Provider;
use App\Models\Service;
use Laravel\Sanctum\Sanctum;

it('can register a provider', function () {
    $service = Service::factory()->create();

    $response = $this->postJson('/api/provider/register', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'phone_number' => '0987654321',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'service_id' => $service->id,
        'nin' => 'CM1234567890',
        'latitude' => 3.8480,
        'longitude' => 11.5021,
        'rate' => 15.50,
        'about' => 'Experienced provider.',
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'provider',
            'token',
        ]);
});

it('can login a provider', function () {
    $provider = Provider::factory()->create([
        'password' => bcrypt('password123'),
        'status' => 'active',
    ]);

    $response = $this->postJson('/api/provider/login', [
        'email' => $provider->email,
        'password' => 'password123',
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'provider',
            'token',
        ]);
});

it('can logout a provider', function () {
    $provider = Provider::factory()->create();
    Sanctum::actingAs($provider, ['*'], 'sanctum');

    $response = $this->postJson('/api/provider/logout');

    $response->assertStatus(200)
        ->assertJson([
            'message' => 'Successfully logged out',
        ]);
});
