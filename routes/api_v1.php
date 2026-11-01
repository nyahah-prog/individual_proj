
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\ReservationController;

// ==========================================
// PUBLIC ROUTES
// ==========================================

Route::prefix('auth')->group(function () {

    // Register
    Route::post('/register', [
        AuthController::class,
        'register'
    ]);

    // Login
    Route::post('/login', [
        AuthController::class,
        'login'
    ]);

});

// ==========================================
// PROTECTED ROUTES — JWT REQUIRED
// ==========================================

Route::middleware('auth:api')->group(function () {

    // AUTHENTICATION
    Route::prefix('auth')->group(function () {

        // Current authenticated user
        Route::get('/me', [
            AuthController::class,
            'me'
        ]);

        // Logout — revoke current token
        Route::post('/logout', [
            AuthController::class,
            'logout'
        ]);

        // Refresh — generate new token
        Route::post('/refresh', [
            AuthController::class,
            'refresh'
        ]);

    });

    // ======================================
    // RESERVATION MANAGEMENT SYSTEM
    // ======================================

    // GET all reservations (paginated)
    Route::get('/reservations', [
        ReservationController::class,
        'index'
    ])->name('reservations.index');

    // GET a single reservation
    Route::get('/reservations/{id}', [
        ReservationController::class,
        'show'
    ])->whereNumber('id')
      ->name('reservations.show');

});
