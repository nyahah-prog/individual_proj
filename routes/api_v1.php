<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;

// PUBLIC ROUTES
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// PROTECTED ROUTES — JWT required
Route::middleware('auth:api')->prefix('auth')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);

    // Logout — revoke current token
    Route::post('/logout', [AuthController::class, 'logout']);

    // Refresh — generate a new token
    Route::post('/refresh', [AuthController::class, 'refresh']);
});