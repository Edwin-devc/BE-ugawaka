<?php

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Provider;
use App\Models\Service;

describe('Booking Model', function () {
    it('belongs to a customer', function () {
        $booking = Booking::factory()->create();

        expect($booking->customer)->toBeInstanceOf(Customer::class);
    });

    it('belongs to a provider', function () {
        $booking = Booking::factory()->create();

        expect($booking->provider)->toBeInstanceOf(Provider::class);
    });

    it('belongs to a service', function () {
        $booking = Booking::factory()->create();

        expect($booking->service)->toBeInstanceOf(Service::class);
    });

    it('can check if booking is pending', function () {
        $pendingBooking = Booking::factory()->create(['status' => 'pending']);
        $acceptedBooking = Booking::factory()->create(['status' => 'accepted']);

        expect($pendingBooking->isPending())->toBeTrue();
        expect($acceptedBooking->isPending())->toBeFalse();
    });

    it('can check if booking is accepted', function () {
        $acceptedBooking = Booking::factory()->create(['status' => 'accepted']);
        $pendingBooking = Booking::factory()->create(['status' => 'pending']);

        expect($acceptedBooking->isAccepted())->toBeTrue();
        expect($pendingBooking->isAccepted())->toBeFalse();
    });

    it('can check if booking is completed', function () {
        $completedBooking = Booking::factory()->completed()->create();
        $pendingBooking = Booking::factory()->create();

        expect($completedBooking->isCompleted())->toBeTrue();
        expect($pendingBooking->isCompleted())->toBeFalse();
    });

    it('has required attributes', function () {
        $booking = Booking::factory()->create();

        expect($booking->customer_id)->not()->toBeNull();
        expect($booking->provider_id)->not()->toBeNull();
        expect($booking->service_id)->not()->toBeNull();
        expect($booking->scheduled_on)->not()->toBeNull();
        expect($booking->status)->toBeIn(['pending', 'accepted', 'rejected', 'in_progress', 'completed', 'cancelled']);
    });

    it('can be marked as completed with rating', function () {
        $booking = Booking::factory()->completed()->create();

        expect($booking->status)->toBe('completed');
        expect($booking->rating)->not()->toBeNull();
        expect($booking->completed_at)->not()->toBeNull();
    });
});
