<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\ReservationFilter;
use App\Http\Requests\Api\V1\ReplaceReservationRequest;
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

    public function replace(
        ReplaceReservationRequest $request,
        int $id
    ): JsonResponse {
        $reservation = Reservation::findOrFail($id);

        abort_unless(
            (int) $reservation->user_id === (int) $request->user()->id ||
            in_array($request->user()->role, ['staff', 'admin'], true),
            403,
            'You are not authorized to update this reservation.'
        );

        $attributes = $request->mappedAttributes();
        unset($attributes['user_id']);

        $reservation->update($attributes);

        return response()->json([
            'message' => 'Reservation successfully updated.',
            'data' => (new ReservationResource(
                $reservation->fresh()
            ))->resolve(),
        ], 200);
    }

    public function destroy(Request $request, int $id): JsonResponse
    {
        $reservation = Reservation::findOrFail($id);

        abort_unless(
            (int) $reservation->user_id === (int) $request->user()->id ||
            in_array($request->user()->role, ['staff', 'admin'], true),
            403,
            'You are not authorized to delete this reservation.'
        );

        $reservation->delete();

        return response()->json([
            'message' => 'Reservation successfully deleted.',
        ], 200);
    }
}
