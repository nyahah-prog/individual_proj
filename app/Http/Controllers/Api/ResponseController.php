<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\Response;
use Illuminate\Http\JsonResponse;

class ResponseController extends Controller
{
    use Response;

    public function index(): JsonResponse
    {
        return $this->success([
            'system' => 'Reservation Management System',
            'api_version' => 'v1',
            'status' => 'running',
        ], 'API is working successfully');
    }

    public function testError(): JsonResponse
    {
        return $this->error(
            'Reservation not found.',
            404
        );
    }
}
