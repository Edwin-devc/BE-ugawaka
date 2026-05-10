<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ProviderAuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:providers',
            'phone_number' => 'required|string|max:20|unique:providers',
            'password' => 'required|string|min:8|confirmed',
            'service_id' => 'required|exists:services,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'nin' => 'required|string|max:255',
        ]);

        $provider = Provider::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'password' => Hash::make($validated['password']),
            'service_id' => $validated['service_id'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'nin' => $validated['nin'],
            'rate' => 0.00,
            'status' => 'inactive',
            'total_earnings' => 0.00,
            'balance' => 0.00,
        ]);

        $token = $provider->createToken('provider_token', ['provider'])->plainTextToken;

        return response()->json([
            'provider' => $provider,
            'token' => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $provider = Provider::where('email', $request->email)->first();

        if (! $provider || ! Hash::check($request->password, $provider->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $token = $provider->createToken('provider_token', ['provider'])->plainTextToken;

        return response()->json([
            'provider' => $provider,
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Successfully logged out',
        ]);
    }
}
