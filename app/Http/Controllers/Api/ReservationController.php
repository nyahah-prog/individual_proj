<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ReservationResource;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Reservation::query();

        // Users can view only their own reservations.
        // Staff and Admin can view all reservations.
        if (!in_array($request->user()->role, ['staff', 'admin'])) {
            $query->where('user_id', $request->user()->id);
        }

        $reservations = $query
            ->latest()
            ->paginate(15);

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

    public function show(Request $request, int $id): JsonResponse
    {
        $reservation = Reservation::findOrFail($id);

        // Only the owner, Staff, or Admin can view details.
        abort_unless(
            $reservation->user_id === $request->user()->id ||
            in_array($request->user()->role, ['staff', 'admin']),
            403,
            'You are not authorized to view this reservation.'
        );

        return response()->json([
            'message' => 'Reservation retrieved successfully',
            'data' => (new ReservationResource($reservation))->resolve(),
        ]);
    }
}
