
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

    // List reservations with filters and sorting.
    Route::get('/reservations', [
        ReservationController::class,
        'index',
    ])->name('reservations.index');

    // Topic 15: Create a new reservation.
    Route::post('/reservations', [
        ReservationController::class,
        'store',
    ])->name('reservations.store');

    // View a single reservation.
    Route::get('/reservations/{reservation}', [
        ReservationController::class,
        'show',
    ])
        ->name('reservations.show');

    // ======================================
    // NESTED RESERVATIONS
    // ======================================

    Route::apiResource(
        'users.reservations',
        UserReservationsController::class
    )->only(['index']);

    // ======================================
    // REQUESTER MANAGEMENT
    // ======================================

    Route::apiResource(
        'requesters',
        RequestersController::class
    )->only(['index', 'show']);

});
