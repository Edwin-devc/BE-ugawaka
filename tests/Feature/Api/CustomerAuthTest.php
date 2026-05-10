<?php

use App\Models\Customer;
use Laravel\Sanctum\Sanctum;

it('can register a customer', function () {
    $response = $this->postJson('/api/customer/register', [
        'name' => 'John Doe',
        'email' => 'john@example.com',
        'phone_number' => '1234567890',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'latitude' => 0.0,
        'longitude' => 0.0,
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'customer',
            'token',
        ]);
});

it('can login a customer', function () {
    $customer = Customer::factory()->create([
        'password' => bcrypt('password123'),
    ]);

    $response = $this->postJson('/api/customer/login', [
        'email' => $customer->email,
        'password' => 'password123',
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'customer',
            'token',
        ]);
});

it('can logout a customer', function () {
    $customer = Customer::factory()->create();
    Sanctum::actingAs($customer, ['*'], 'sanctum');

    $response = $this->postJson('/api/customer/logout');

    $response->assertStatus(200)
        ->assertJson([
            'message' => 'Successfully logged out',
        ]);
});
