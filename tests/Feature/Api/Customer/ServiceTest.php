<?php

use App\Models\Customer;
use App\Models\Provider;
use App\Models\Service;
use Laravel\Sanctum\Sanctum;

it('can retrieve services', function () {
    $customer = Customer::factory()->create();
    Service::factory()->count(3)->create();

    Sanctum::actingAs($customer, ['*'], 'sanctum');
    $response = $this->getJson('/api/customer/services');

    $response->assertStatus(200)
        ->assertJsonCount(3, 'services');
});

it('can retrieve a single service with its providers', function () {
    $customer = Customer::factory()->create();
    $service = Service::factory()->create();
    Provider::factory()->count(2)->create(['service_id' => $service->id]);

    Sanctum::actingAs($customer, ['*'], 'sanctum');
    $response = $this->getJson("/api/customer/services/{$service->id}");

    $response->assertStatus(200)
        ->assertJsonCount(2, 'service.providers')
        ->assertJsonStructure([
            'service' => [
                'id',
                'name',
                'providers' => [
                    '*' => ['id', 'name', 'rate', 'status'],
                ],
            ],
        ]);
});

it('cannot retrieve services without authentication', function () {
    $response = $this->getJson('/api/customer/services');

    $response->assertStatus(401);
});
