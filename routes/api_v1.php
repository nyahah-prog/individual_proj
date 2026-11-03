<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\RequestersController;
use App\Http\Controllers\Api\V1\UserReservationsController;
use App\Http\Controllers\Api\ReservationController;

// ==========================================
// PUBLIC ROUTES
// ==========================================

Route::prefix('auth')->group(function () {

    Route::post('/register', [
        AuthController::class,
        'register'
    ]);

    Route::post('/login', [
        AuthController::class,
        'login'
    ]);

});

// ==========================================
// PROTECTED ROUTES — JWT REQUIRED
// ==========================================

Route::middleware('auth:api')->group(function () {

    // ======================================
    // AUTHENTICATION
    // ======================================

    Route::prefix('auth')->group(function () {

        Route::get('/me', [
            AuthController::class,
            'me'
        ]);

        Route::post('/logout', [
            AuthController::class,
            'logout'
        ]);

        Route::post('/refresh', [
            AuthController::class,
            'refresh'
        ]);

    });

    // ======================================
    // RESERVATION MANAGEMENT
    // ======================================

    // List reservations with filtering and pagination
    Route::get('/reservations', [
        ReservationController::class,
        'index'
    ])->name('reservations.index');

    // View reservation details
    Route::get('/reservations/{id}', [
        ReservationController::class,
        'show'
    ])
    ->whereNumber('id')
    ->name('reservations.show');

    // ======================================
    // TOPIC 13 — NESTED RESERVATIONS
    // ======================================

    // Get reservations belonging to a specific user
    // GET /api/v1/users/{user}/reservations
    // Supports filters from Topic 12
    Route::apiResource(
        'users.reservations',
        UserReservationsController::class
    )->only(['index']);

    // ======================================
    // REQUESTER MANAGEMENT
    // ======================================

    // Read-only requester directory
    Route::apiResource(
        'requesters',
        RequestersController::class
    )->only(['index', 'show']);

});
