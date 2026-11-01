<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ReservationResource;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;

class ReservationController extends Controller
{
    public function index(): JsonResponse
    {
        $reservations = Reservation::paginate(15);

        return response()->json([
            'message' => 'Reservations retrieved successfully',
            'data' => ReservationResource::collection(
                $reservations
            )->resolve(),
            'links' => [
                'first' => $reservations->url(1),
                'last' => $reservations->url(
                    $reservations->lastPage()
                ),
                'prev' => $reservations->previousPageUrl(),
                'next' => $reservations->nextPageUrl(),
            ],
            'meta' => [
                'current_page' => $reservations->currentPage(),
                'last_page' => $reservations->lastPage(),
                'per_page' => $reservations->perPage(),
                'total' => $reservations->total(),
            ],
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $reservation = Reservation::findOrFail($id);

        return response()->json([
            'data' => (new ReservationResource($reservation))->resolve(),
            'message' => 'Reservation retrieved successfully',
        ]);
    }
}
