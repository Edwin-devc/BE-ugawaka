<?php

use App\Models\Booking;
use App\Models\Provider;
use App\Models\Service;

describe('Provider Model', function () {
    it('belongs to a service', function () {
        $provider = Provider::factory()->create();

        expect($provider->service)->toBeInstanceOf(Service::class);
    });

    it('can have multiple bookings', function () {
        $provider = Provider::factory()->create();
        Booking::factory(5)->create(['provider_id' => $provider->id]);

        expect($provider->refresh()->bookings)->toHaveCount(5);
    });

    it('has required attributes', function () {
        $provider = Provider::factory()->create();

        expect($provider->phone_number)->not()->toBeEmpty();
        expect($provider->rate)->toBeGreaterThan(0);
        expect($provider->status)->toBeIn(['active', 'inactive', 'suspended']);
    });
});
