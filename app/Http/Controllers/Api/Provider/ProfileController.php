<?php

namespace App\Http\Controllers\Api\Provider;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $provider = $request->user()->load('service');

        return response()->json([
            'profile' => [
                'id' => $provider->id,
                'name' => $provider->name,
                'email' => $provider->email,
                'status' => $provider->status,
                'rate' => (float) $provider->rate,
                'service_id' => $provider->service_id,
                'service_name' => $provider->service?->name,
                'phone_number' => $provider->phone_number,
                'about' => $provider->about,
                'total_earnings' => (float) $provider->total_earnings,
                'balance' => (float) $provider->balance,
            ],
        ]);
    }
}
