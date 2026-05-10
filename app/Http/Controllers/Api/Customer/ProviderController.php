<?php

namespace App\Http\Controllers\Api\Customer;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProviderController extends Controller
{
    public function show(Provider $provider): JsonResponse
    {
        // Only allow viewing active/approved providers
        if ($provider->status !== 'active') {
            return response()->json([
                'message' => 'Provider not found or unavailable'
            ], 404);
        }

        return response()->json([
            'provider' => $provider->load('service')
        ]);
    }
}
