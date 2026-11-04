<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\RequestersController;
use App\Http\Controllers\Api\V1\ReservationController;
use App\Http\Controllers\Api\V1\UserReservationsController;
use Illuminate\Support\Facades\Route;

// ==========================================
// PUBLIC ROUTES
// ==========================================

Route::prefix('auth')->group(function () {

    Route::post('/register', [
        AuthController::class,
        'register',
    ]);

    Route::post('/login', [
        AuthController::class,
        'login',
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
            'me',
        ]);

        Route::post('/logout', [
            AuthController::class,
            'logout',
        ]);

        Route::post('/refresh', [
            AuthController::class,
            'refresh',
        ]);

    });

    // ======================================
    // RESERVATION MANAGEMENT
    // ======================================

    // GET - List reservations with filtering,
    // sorting and pagination.
    Route::get('/reservations', [
        ReservationController::class,
        'index',
    ])->name('reservations.index');

    // POST - Create a new reservation.
    Route::post('/reservations', [
        ReservationController::class,
        'store',
    ])->name('reservations.store');

    // GET - View a specific reservation.
    Route::get('/reservations/{id}', [
        ReservationController::class,
        'show',
    ])
        ->whereNumber('id')
        ->name('reservations.show');

    // ======================================
    // TOPIC 16 — DELETE RESERVATIONS
    // ======================================

    // DELETE - Delete an existing reservation.
    Route::delete('/reservations/{id}', [
        ReservationController::class,
        'destroy',
    ])
        ->whereNumber('id')
        ->name('reservations.destroy');

    // ======================================
    // NESTED RESERVATIONS
    // ======================================

    // GET - Reservations belonging to one user.
    Route::apiResource(
        'users.reservations',
        UserReservationsController::class
    )->only(['index']);

    // ======================================
    // REQUESTER MANAGEMENT
    // ======================================

    // Read-only requester directory.
    Route::apiResource(
        'requesters',
        RequestersController::class
    )->only(['index', 'show']);

});
