<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $bookings = $request->user()->bookings()->with(['service', 'provider'])->get();

        return response()->json([
            'bookings' => $bookings,
        ]);
    }
}
