<?php

use App\Models\Resource;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// LESSON 5 - API RESPONSE
Route::get('/ping', function () {
    return (new class
    {
        use ApiResponses;

        public function run()
        {
            return $this->ok(
                'Reservation Management System API is working!',
                [
                    'system' => 'Reservation Management System',
                    'version' => 'v1',
                    'status' => 'running',
                ]
            );
        }
    })->run();
});

// LESSON 6 - GET ALL RESOURCES
Route::get('/resources', function (Request $request) {
    return Resource::query()
        ->with('user:id,name')
        ->get();
});
