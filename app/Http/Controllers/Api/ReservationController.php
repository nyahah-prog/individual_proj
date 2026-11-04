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
    /**
     * GET /api/v1/reservations
     *
     * List reservations with filtering,
     * sorting and pagination.
     */
    public function index(
        Request $request,
        ReservationFilter $filters
    ): JsonResponse {

        $query = Reservation::query();

        // Regular users can only view their records.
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

        // Apply filtering and sorting.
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
     * Create a new reservation.
     */
    public function store(
        StoreReservationRequest $request
    ): JsonResponse {

        $attributes = $request->mappedAttributes();

        // Create for the authenticated user.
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

        // Only owner, Staff or Admin.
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

        // Only owner, Staff or Admin.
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
     * Replace editable reservation attributes.
     * All editable fields are required.
     */
    public function replace(
        ReplaceReservationRequest $request,
        int $id
    ): JsonResponse {

        // Find reservation or return 404.
        $reservation = Reservation::findOrFail($id);

        // Only owner, Staff or Admin can update.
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

        // Map validated JSON fields to columns.
        $attributes = $request->mappedAttributes();

        // Replace the editable reservation fields.
        $reservation->update($attributes);

        // Refresh with the latest database values.
        $reservation->refresh();

        return response()->json([
            'message' => 'Reservation successfully updated.',

            'data' => (new ReservationResource(
                $reservation
            ))->resolve(),
        ], 200);
    }
}
