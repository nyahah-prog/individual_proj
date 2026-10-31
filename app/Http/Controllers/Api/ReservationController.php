<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\Response;
use Illuminate\Http\JsonResponse;

class ReservationController extends Controller
{
    use Response;

    public function index(): JsonResponse
    {
        return $this->success([
            [
                'id' => 1,
                'resource' => 'Conference Room',
                'status' => 'pending',
            ],
            [
                'id' => 2,
                'resource' => 'Computer Laboratory',
                'status' => 'approved',
            ],
        ], 'Reservations retrieved successfully');
    }

    public function show(int $id): JsonResponse
    {
        return $this->success([
            'id' => $id,
            'resource' => 'Conference Room',
            'status' => 'pending',
        ], 'Reservation retrieved successfully');
    }
}
