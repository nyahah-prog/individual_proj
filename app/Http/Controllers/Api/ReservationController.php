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

        // Regular users can only see their reservations.
        if (!in_array($request->user()->role, ['staff', 'admin'])) {
            $query->where('user_id', $request->user()->id);
        }

        $reservations = $query->latest()->paginate(15);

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

        abort_unless(
            (int) $reservation->user_id === (int) $request->user()->id ||
            in_array($request->user()->role, ['staff', 'admin']),
            403,
            'You are not authorized to view this reservation.'
        );

        // Load requester information for the detail page.
        $reservation->load('user');

        return response()->json([
            'message' => 'Reservation retrieved successfully',
            'data' => (new ReservationResource($reservation))->resolve(),
        ]);
    }
}
