<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Provider;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $bookings = $request->user()->bookings()->with(['service', 'provider'])->get();

        return response()->json([
            'bookings' => $bookings,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'provider_id' => 'required|exists:providers,id',
            'scheduled_on' => 'required|date|after_or_equal:today',
            'description' => 'nullable|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        $provider = Provider::query()->findOrFail($validated['provider_id']);

        $booking = $request->user()->bookings()->create([
            'provider_id' => $provider->id,
            'service_id' => $provider->service_id,
            'scheduled_on' => $validated['scheduled_on'],
            'description' => $validated['description'] ?? null,
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'Booking created successfully',
            'booking' => $booking->load(['provider', 'service']),
        ], 201);
    }

    public function show(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->customer_id !== $request->user()->id) {
            abort(403, 'Unauthorized access to this booking');
        }

        return response()->json([
            'booking' => $booking->load(['provider', 'service']),
        ]);
    }

    public function cancel(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->customer_id !== $request->user()->id) {
            abort(403, 'Unauthorized access to this booking');
        }

        if (! in_array($booking->status, ['pending', 'accepted'])) {
            return response()->json([
                'message' => 'Cannot cancel a booking that is already '.$booking->status,
            ], 422);
        }

        $booking->update([
            'status' => 'cancelled',
        ]);

        return response()->json([
            'message' => 'Booking cancelled successfully',
            'booking' => $booking->load(['provider', 'service']),
        ]);
    }
}
