<?php

namespace App\Http\Controllers\Api\Provider;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $bookings = $request->user()->bookings()
            ->with(['customer', 'service'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'bookings' => $bookings,
        ]);
    }

    public function accept(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->provider_id !== $request->user()->id) {
            abort(403, 'Unauthorized access to this booking');
        }

        if ($booking->status !== 'pending') {
            return response()->json(['message' => 'Booking is not pending.'], 422);
        }

        $booking->update(['status' => 'accepted']);

        return response()->json([
            'message' => 'Booking accepted successfully',
            'booking' => $booking->fresh(['customer', 'service']),
        ]);
    }

    public function reject(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->provider_id !== $request->user()->id) {
            abort(403, 'Unauthorized access to this booking');
        }

        if ($booking->status !== 'pending') {
            return response()->json(['message' => 'Booking is not pending.'], 422);
        }

        $booking->update(['status' => 'rejected']);

        return response()->json([
            'message' => 'Booking rejected successfully',
            'booking' => $booking->fresh(['customer', 'service']),
        ]);
    }

    public function start(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->provider_id !== $request->user()->id) {
            abort(403, 'Unauthorized access to this booking');
        }

        if ($booking->status !== 'accepted') {
            return response()->json(['message' => 'Booking must be accepted before starting.'], 422);
        }

        $booking->update([
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        return response()->json([
            'message' => 'Booking started successfully',
            'booking' => $booking->fresh(['customer', 'service']),
        ]);
    }

    public function complete(Request $request, Booking $booking): JsonResponse
    {
        if ($booking->provider_id !== $request->user()->id) {
            abort(403, 'Unauthorized access to this booking');
        }

        if ($booking->status !== 'in_progress') {
            return response()->json(['message' => 'Booking must be in progress to complete.'], 422);
        }

        $provider = $request->user();
        $now = now();
        $startedAt = $booking->started_at;

        $minutesWorked = $startedAt->diffInMinutes($now);
        // Round up to the next hour (e.g. 61 mins -> 2 hours)
        $hoursWorked = ceil($minutesWorked / 60);
        // If they finish in less than 1 hour, maybe it's 1 hour? ceil(15/60) = 1.
        if ($hoursWorked < 1) {
            $hoursWorked = 1; // Minimum 1 hour charge typically, or leave it as ceil which handles > 0 as 1
        }

        $totalCost = $hoursWorked * $provider->rate;

        $booking->update([
            'status' => 'completed',
            'completed_at' => $now,
            'total_cost' => $totalCost,
        ]);

        // Update provider earnings
        $provider->increment('total_earnings', $totalCost);
        $provider->increment('balance', $totalCost);

        return response()->json([
            'message' => 'Booking completed successfully',
            'booking' => $booking->fresh(['customer', 'service']),
        ]);
    }
}
