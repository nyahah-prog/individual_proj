<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\ReservationFilter;
use App\Http\Requests\Api\V1\StoreReservationRequest;
use App\Http\Resources\V1\ReservationResource;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationController extends APIController
{
    public function index(
        Request $request,
        ReservationFilter $filters
    ): JsonResponse {
        $query = Reservation::query();

        if ($this->include('user')) {
            $query->with('user');
        }

        if ($this->include('resource')) {
            $query->with('resource');
        }

        $reservations = $query
            ->filter($filters)
            ->paginate(15)
            ->withQueryString();

        return response()->json([
            'message' => 'Reservations retrieved successfully',
            'data' => ReservationResource::collection($reservations)->resolve(),
            'links' => [
                'first' => $reservations->url(1),
                'last' => $reservations->url($reservations->lastPage()),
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

    public function store(StoreReservationRequest $request): JsonResponse
    {
        $attributes = $request->mappedAttributes();
        $userId = $attributes['user_id'] ?? $request->user()->id;
        unset($attributes['user_id']);

        $reservation = Reservation::create([
            ...$attributes,
            'user_id' => $userId,
        ])->fresh();

        return response()->json([
            'message' => 'Reservation created successfully',
            'data' => (new ReservationResource(
                $reservation->load(['user', 'resource'])
            ))->resolve(),
        ], 201);
    }

    public function show(Reservation $reservation): JsonResponse
    {
        if ($this->include('user')) {
            $reservation->load('user');
        }

        if ($this->include('resource')) {
            $reservation->load('resource');
        }

        return response()->json([
            'message' => 'Reservation retrieved successfully',
            'data' => (new ReservationResource($reservation))->resolve(),
        ]);
    }
}
