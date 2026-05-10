<?php

namespace App\Http\Controllers\Api\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $provider = $request->user();

        $pendingBookings = $provider->bookings()
            ->with(['customer', 'service'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();

        $completedCount = $provider->bookings()->where('status', 'completed')->count();
        $pendingCount = $provider->bookings()->where('status', 'pending')->count();
        $averageRating = (float) $provider->bookings()->where('status', 'completed')->avg('rating') ?: 0.0;

        return response()->json([
            'statistics' => [
                'total_earnings' => (float) $provider->total_earnings,
                'completed' => $completedCount,
                'pending' => $pendingCount,
                'rating' => round($averageRating, 1),
            ],
            'pending_bookings' => $pendingBookings,
        ]);
    }
}
