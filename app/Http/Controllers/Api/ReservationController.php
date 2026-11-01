<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\V1\APIController;
use App\Http\Resources\V1\ReservationResource;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationController extends APIController
{
    public function index(Request $request): JsonResponse
    {
        $query = Reservation::query();

        // Regular users can view only their own reservations.
        // Staff and Admin can view all reservations.
        if (!in_array(
            $request->user()->role,
            ['staff', 'admin'],
            true
        )) {
            $query->where(
                'user_id',
                $request->user()->id
            );
        }

        // Optional requester relationship.
        if ($this->include('user')) {
            $query->with('user');
        }

        // Optional reserved resource relationship.
        if ($this->include('resource')) {
            $query->with('resource');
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

    public function show(
        Request $request,
        int $id
    ): JsonResponse {
        $reservation = Reservation::findOrFail($id);

        // Owner, Staff, or Admin only.
        abort_unless(
            (int) $reservation->user_id ===
                (int) $request->user()->id ||
            in_array(
                $request->user()->role,
                ['staff', 'admin'],
                true
            ),
            403,
            'You are not authorized to view this reservation.'
        );

        // Optional requester data.
        if ($this->include('user')) {
            $reservation->load('user');
        }

        // Optional resource data.
        if ($this->include('resource')) {
            $reservation->load('resource');
        }

        return response()->json([
            'message' => 'Reservation retrieved successfully',
            'data' => (new ReservationResource(
                $reservation
            ))->resolve(),
        ]);
    }
}
