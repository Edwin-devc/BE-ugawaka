<?php

use App\Models\Booking;
use App\Models\Provider;
use App\Models\ProviderLocation;
use App\Models\Service;
use App\Models\User;

describe('Provider Model', function () {
    it('belongs to a user', function () {
        $provider = Provider::factory()->create();

        expect($provider->user)->toBeInstanceOf(User::class);
        expect($provider->user->isProvider())->toBeTrue();
    });

    it('belongs to a service', function () {
        $provider = Provider::factory()->create();

        expect($provider->service)->toBeInstanceOf(Service::class);
    });

    it('can have multiple locations', function () {
        $provider = Provider::factory()->create();
        ProviderLocation::factory(3)->create(['provider_id' => $provider->id]);

        expect($provider->refresh()->locations)->toHaveCount(3);
    });

    it('can have multiple bookings', function () {
        $provider = Provider::factory()->create();
        Booking::factory(5)->create(['provider_id' => $provider->id]);

        expect($provider->refresh()->bookings)->toHaveCount(5);
    });

    it('can check if provider is available', function () {
        $activeProvider = Provider::factory()->create(['status' => 'active']);
        $inactiveProvider = Provider::factory()->create(['status' => 'inactive']);

        expect($activeProvider->isAvailable())->toBeTrue();
        expect($inactiveProvider->isAvailable())->toBeFalse();
    });

    it('has required attributes', function () {
        $provider = Provider::factory()->create();

        expect($provider->phone)->not()->toBeEmpty();
        expect($provider->hourly_rate)->toBeGreaterThan(0);
        expect($provider->status)->toBeIn(['active', 'inactive', 'suspended']);
    });
});
