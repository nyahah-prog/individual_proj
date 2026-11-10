<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\RequestersController;
use App\Http\Controllers\Api\V1\ReservationController;
use App\Http\Controllers\Api\V1\UserController;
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

    // GET - List reservations.
    Route::get('/reservations', [
        ReservationController::class,
        'index',
    ])->name('reservations.index');

    // POST - Create reservation.
    Route::post('/reservations', [
        ReservationController::class,
        'store',
    ])->name('reservations.store');

    // GET - View single reservation.
    Route::get('/reservations/{id}', [
        ReservationController::class,
        'show',
    ])
        ->whereNumber('id')
        ->name('reservations.show');

    // DELETE - Delete reservation.
    Route::delete('/reservations/{id}', [
        ReservationController::class,
        'destroy',
    ])
        ->whereNumber('id')
        ->name('reservations.destroy');

    // PUT - Replace reservation.
    Route::put('/reservations/{id}', [
        ReservationController::class,
        'replace',
    ])
        ->whereNumber('id')
        ->name('reservations.replace');

    // ======================================
    // TOPIC 18 — PATCH RESERVATIONS
    // ======================================

    // PATCH - Partially update reservation.
    Route::patch('/reservations/{id}', [
        ReservationController::class,
        'update',
    ])
        ->whereNumber('id')
        ->name('reservations.update');

    // ======================================
    // NESTED RESERVATIONS
    // ======================================

    Route::apiResource(
        'users.reservations',
        UserReservationsController::class
    )->only(['index', 'store', 'destroy'])->scoped([
        'reservation' => 'id',
    ]);

    // PUT - Replace a user's reservation.
    Route::put('/users/{user}/reservations/{reservation}', [
        UserReservationsController::class,
        'replace',
    ])
        ->scopeBindings()
        ->name('users.reservations.replace');

    // PATCH - Partially update a user's reservation.
    Route::patch('/users/{user}/reservations/{reservation}', [
        UserReservationsController::class,
        'update',
    ])
        ->scopeBindings()
        ->name('users.reservations.update');

    // ======================================
    // USER MANAGEMENT (ADMIN ONLY)
    // ======================================

    Route::apiResource(
        'users',
        UserController::class
    )->except(['update']);

    // PUT - Replace a user.
    Route::put('/users/{user}', [
        UserController::class,
        'replace',
    ])->name('users.replace');

    // PATCH - Partially update a user.
    Route::patch('/users/{user}', [
        UserController::class,
        'update',
    ])->name('users.update');

    // ======================================
    // REQUESTER MANAGEMENT
    // ======================================

    Route::apiResource(
        'requesters',
        RequestersController::class
    )->only(['index', 'show']);

});
