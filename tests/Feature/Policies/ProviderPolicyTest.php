<?php

use App\Models\Provider;
use App\Models\User;
use Spatie\Permission\Models\Permission;

describe('Provider Policy', function () {
    it('allows admin to view any provider', function () {
        $admin = User::factory()->create();
        Permission::findOrCreate('ViewAny:Provider');
        $admin->givePermissionTo('ViewAny:Provider');
        $provider = Provider::factory()->create();

        expect($admin->can('viewAny', Provider::class))->toBeTrue();
    });

    it('prevents non-admin from viewing any provider', function () {
        $customer = User::factory()->create();
        Permission::findOrCreate('ViewAny:Provider');

        expect($customer->can('viewAny', Provider::class))->toBeFalse();
    });

    it('allows users with permission to view provider profiles', function () {
        $user = User::factory()->create();
        Permission::findOrCreate('View:Provider');
        $user->givePermissionTo('View:Provider');
        $provider = Provider::factory()->create();

        expect($user->can('view', $provider))->toBeTrue();
    });

    it('allows admin to view any provider profile', function () {
        $admin = User::factory()->create();
        Permission::findOrCreate('View:Provider');
        $admin->givePermissionTo('View:Provider');
        $provider = Provider::factory()->create();

        expect($admin->can('view', $provider))->toBeTrue();
    });

    it('prevents customer from viewing provider profile', function () {
        $customer = User::factory()->create();
        $provider = Provider::factory()->create();
        Permission::findOrCreate('View:Provider');

        expect($customer->can('view', $provider))->toBeFalse();
    });

    it('allows admin to create provider', function () {
        $admin = User::factory()->create();
        Permission::findOrCreate('Create:Provider');
        $admin->givePermissionTo('Create:Provider');

        expect($admin->can('create', Provider::class))->toBeTrue();
    });

    it('prevents customer from creating provider', function () {
        $customer = User::factory()->create();
        Permission::findOrCreate('Create:Provider');

        expect($customer->can('create', Provider::class))->toBeFalse();
    });

    it('allows users with permission to update providers', function () {
        $user = User::factory()->create();
        Permission::findOrCreate('Update:Provider');
        $user->givePermissionTo('Update:Provider');
        $provider = Provider::factory()->create();

        expect($user->can('update', $provider))->toBeTrue();
    });

    it('allows admin to delete provider', function () {
        $admin = User::factory()->create();
        Permission::findOrCreate('Delete:Provider');
        $admin->givePermissionTo('Delete:Provider');
        $provider = Provider::factory()->create();

        expect($admin->can('delete', $provider))->toBeTrue();
    });

    it('prevents non-admin from deleting provider', function () {
        $user = User::factory()->create();
        $provider = Provider::factory()->create();
        Permission::findOrCreate('Delete:Provider');

        expect($user->can('delete', $provider))->toBeFalse();
    });
});
