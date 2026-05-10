<?php

use App\Filament\Resources\Providers\Pages\ListProviders;
use App\Mail\ProviderApprovedEmail;
use App\Models\Provider;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('can approve an inactive provider and send email', function () {
    Mail::fake();
    $provider = Provider::factory()->create(['status' => 'inactive']);

    Livewire::test(ListProviders::class)
        ->callTableAction('approve', $provider);

    expect($provider->fresh()->status)->toBe('active');

    Mail::assertSent(ProviderApprovedEmail::class, function ($mail) use ($provider) {
        return $mail->hasTo($provider->email);
    });
});

it('can suspend an active provider', function () {
    $provider = Provider::factory()->create(['status' => 'active']);

    Livewire::test(ListProviders::class)
        ->callTableAction('suspend', $provider);

    expect($provider->fresh()->status)->toBe('suspended');
});

it('can unsuspend a suspended provider', function () {
    $provider = Provider::factory()->create(['status' => 'suspended']);

    Livewire::test(ListProviders::class)
        ->callTableAction('unsuspend', $provider);

    expect($provider->fresh()->status)->toBe('active');
});
