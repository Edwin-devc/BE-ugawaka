<?php

use App\Models\Provider;
use App\Models\User;

describe('Provider Policy', function () {
    it('allows admin to view any provider', function () {
        $admin = User::factory()->create(['user_type' => 'admin']);
        $provider = Provider::factory()->create();

        expect($admin->can('viewAny', Provider::class))->toBeTrue();
    });

    it('prevents non-admin from viewing any provider', function () {
        $customer = User::factory()->create(['user_type' => 'customer']);

        expect($customer->can('viewAny', Provider::class))->toBeFalse();
    });

    it('allows provider to view their own profile', function () {
        $user = User::factory()->create(['user_type' => 'provider']);
        $provider = Provider::factory()->create(['user_id' => $user->id]);

        expect($user->can('view', $provider))->toBeTrue();
    });

    it('allows admin to view any provider profile', function () {
        $admin = User::factory()->create(['user_type' => 'admin']);
        $provider = Provider::factory()->create();

        expect($admin->can('view', $provider))->toBeTrue();
    });

    it('prevents customer from viewing provider profile', function () {
        $customer = User::factory()->create(['user_type' => 'customer']);
        $provider = Provider::factory()->create();

        expect($customer->can('view', $provider))->toBeFalse();
    });

    it('allows admin to create provider', function () {
        $admin = User::factory()->create(['user_type' => 'admin']);

        expect($admin->can('create', Provider::class))->toBeTrue();
    });

    it('prevents customer from creating provider', function () {
        $customer = User::factory()->create(['user_type' => 'customer']);

        expect($customer->can('create', Provider::class))->toBeFalse();
    });

    it('allows provider to update their own profile', function () {
        $user = User::factory()->create(['user_type' => 'provider']);
        $provider = Provider::factory()->create(['user_id' => $user->id]);

        expect($user->can('update', $provider))->toBeTrue();
    });

    it('allows admin to delete provider', function () {
        $admin = User::factory()->create(['user_type' => 'admin']);
        $provider = Provider::factory()->create();

        expect($admin->can('delete', $provider))->toBeTrue();
    });

    it('prevents non-admin from deleting provider', function () {
        $user = User::factory()->create(['user_type' => 'provider']);
        $provider = Provider::factory()->create(['user_id' => $user->id]);

        expect($user->can('delete', $provider))->toBeFalse();
    });
});
