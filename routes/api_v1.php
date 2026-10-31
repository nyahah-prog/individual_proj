
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ResourceController;

Route::get('/resources', [
    ResourceController::class,
    'index'
]);
