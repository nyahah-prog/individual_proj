<?php

use App\Models\Resource;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// LESSON 5 - API RESPONSE
Route::get('/ping',
    /**
     * Ping
     *
     * Check that the API is running.
     *
     * @group Public
     *
     * @unauthenticated
     */
    function () {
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
Route::get('/resources',
    /**
     * List resources
     *
     * Every reservable resource with its owner.
     *
     * @group Public
     *
     * @unauthenticated
     */
    function (Request $request) {
        return Resource::query()
            ->with('user:id,name')
            ->get();
    });
