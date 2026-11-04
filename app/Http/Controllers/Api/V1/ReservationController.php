<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\ReservationFilter;
use App\Http\Requests\Api\V1\ReplaceReservationRequest;
use App\Http\Requests\Api\V1\StoreReservationRequest;
use App\Http\Requests\Api\V1\UpdateReservationRequest;
use App\Http\Resources\V1\ReservationResource;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationController extends APIController
{
    /**
     * GET /api/v1/reservations
     *
     * List, filter, sort and paginate reservations.
     */
    public function index(
        Request $request,
        ReservationFilter $filters
    ): JsonResponse {

        $query = Reservation::query();

        // Users see only their own reservations.
        // Staff and Admin can view all reservations.
        if (! in_array(
            $request->user()->role,
            ['staff', 'admin'],
            true
        )) {
            $query->where(
                'user_id',
                $request->user()->id
            );
        }

        // Optional relationships.
        if ($this->include('user')) {
            $query->with('user');
        }

        if ($this->include('resource')) {
            $query->with('resource');
        }

        // Apply filters and sorting.
        $query->filter($filters);

        $reservations = $query
            ->paginate(15)
            ->withQueryString();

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

    /**
     * POST /api/v1/reservations
     *
     * Create a reservation.
     */
    public function store(
        StoreReservationRequest $request
    ): JsonResponse {

        $attributes = $request->mappedAttributes();

        $reservation = $request->user()
            ->reservations()
            ->create([
                'resource_id' => $attributes['resource_id'],
                'purpose' => $attributes['purpose'],
                'status' => 'pending',
            ]);

        $location = route(
            'reservations.show',
            ['id' => $reservation->id]
        );

        return response()->json([
            'message' => 'Reservation created successfully',

            'data' => (new ReservationResource(
                $reservation
            ))->resolve(),

            'links' => [
                'self' => $location,
            ],
        ], 201)->header('Location', $location);
    }

    /**
     * GET /api/v1/reservations/{id}
     *
     * View a specific reservation.
     */
    public function show(
        Request $request,
        int $id
    ): JsonResponse {

        $reservation = Reservation::findOrFail($id);

        // Only Owner, Staff or Admin.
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

        if ($this->include('user')) {
            $reservation->load('user');
        }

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

    /**
     * DELETE /api/v1/reservations/{id}
     *
     * Delete a reservation.
     */
    public function destroy(
        Request $request,
        int $id
    ): JsonResponse {

        $reservation = Reservation::findOrFail($id);

        // Only Owner, Staff or Admin.
        abort_unless(
            (int) $reservation->user_id ===
                (int) $request->user()->id ||
            in_array(
                $request->user()->role,
                ['staff', 'admin'],
                true
            ),
            403,
            'You are not authorized to delete this reservation.'
        );

        $reservation->delete();

        return response()->json([
            'message' => 'Reservation successfully deleted.',
        ], 200);
    }

    /**
     * PUT /api/v1/reservations/{id}
     *
     * Replace all editable reservation fields.
     */
    public function replace(
        ReplaceReservationRequest $request,
        int $id
    ): JsonResponse {

        $reservation = Reservation::findOrFail($id);

        // Only Owner, Staff or Admin.
        abort_unless(
            (int) $reservation->user_id ===
                (int) $request->user()->id ||
            in_array(
                $request->user()->role,
                ['staff', 'admin'],
                true
            ),
            403,
            'You are not authorized to replace this reservation.'
        );

        $attributes = $request->mappedAttributes();

        $reservation->update($attributes);

        $reservation->refresh();

        return response()->json([
            'message' => 'Reservation successfully updated.',

            'data' => (new ReservationResource(
                $reservation
            ))->resolve(),
        ], 200);
    }

    /**
     * PATCH /api/v1/reservations/{id}
     *
     * Update only the submitted reservation fields.
     */
    public function update(
        UpdateReservationRequest $request,
        int $id
    ): JsonResponse {

        // Find the reservation or return 404.
        $reservation = Reservation::findOrFail($id);

        // Only Owner, Staff or Admin.
        abort_unless(
            (int) $reservation->user_id ===
                (int) $request->user()->id ||
            in_array(
                $request->user()->role,
                ['staff', 'admin'],
                true
            ),
            403,
            'You are not authorized to update this reservation.'
        );

        // Get only validated submitted fields.
        $attributes = $request->mappedAttributes();

        // Update only those fields.
        $reservation->update($attributes);

        // Reload current database values.
        $reservation->refresh();

        return response()->json([
            'message' => 'Reservation partially updated successfully.',

            'data' => (new ReservationResource(
                $reservation
            ))->resolve(),
        ], 200);
    }
}
