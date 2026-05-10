<?php

use App\Http\Controllers\Api\Customer\BookingController;
use App\Http\Controllers\Api\Customer\ProviderController as CustomerProviderController;
use App\Http\Controllers\Api\Customer\ServiceController;
use App\Http\Controllers\Api\CustomerAuthController;
use App\Http\Controllers\Api\Provider\BookingController as ProviderBookingController;
use App\Http\Controllers\Api\Provider\DashboardController as ProviderDashboardController;
use App\Http\Controllers\Api\Provider\ProfileController as ProviderProfileController;
use App\Http\Controllers\Api\ProviderAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('customer')->group(function () {
    Route::post('/register', [CustomerAuthController::class, 'register']);
    Route::post('/login', [CustomerAuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [CustomerAuthController::class, 'logout']);
        Route::get('/services', [ServiceController::class, 'index']);
        Route::get('/services/{service}', [ServiceController::class, 'show']);

        Route::get('/providers/{provider}', [CustomerProviderController::class, 'show']);

        Route::get('/bookings', [BookingController::class, 'index']);
        Route::post('/bookings', [BookingController::class, 'store']);
        Route::get('/bookings/{booking}', [BookingController::class, 'show']);
        Route::put('/bookings/{booking}/cancel', [BookingController::class, 'cancel']);
    });
});

Route::prefix('provider')->group(function () {
    Route::post('/register', [ProviderAuthController::class, 'register']);
    Route::post('/login', [ProviderAuthController::class, 'login']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [ProviderAuthController::class, 'logout']);

        Route::get('/profile', [ProviderProfileController::class, 'show']);
        Route::get('/home', [ProviderDashboardController::class, 'index']);
        Route::get('/bookings', [ProviderBookingController::class, 'index']);
        Route::post('/bookings/{booking}/accept', [ProviderBookingController::class, 'accept']);
        Route::post('/bookings/{booking}/reject', [ProviderBookingController::class, 'reject']);
        Route::post('/bookings/{booking}/start', [ProviderBookingController::class, 'start']);
        Route::post('/bookings/{booking}/complete', [ProviderBookingController::class, 'complete']);
    });
});
