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

/**
 * @group Reservations
 *
 * Create, view, update and delete reservations.
 */
class ReservationController extends APIController
{
    /**
     * List reservations
     *
     * Paginated (15 per page). Regular users see only their own reservations; Staff and Admin see all.
     *
     * @queryParam status string Filter by status (comma list). Example: pending,approved
     * @queryParam purpose string Search by purpose. Use * as a wildcard. Example: *meeting*
     * @queryParam resourceId integer Filter by resource ID. Example: 1
     * @queryParam userId integer Filter by requester ID. Example: 1
     * @queryParam createdAt string A date or a date range (YYYY-MM-DD,YYYY-MM-DD). Example: 2026-11-01,2026-11-30
     * @queryParam sort string Sort fields, prefix with - for descending. Example: -createdAt
     * @queryParam include string Related data to include: user, resource. Example: user
     * @queryParam page integer Page number. Example: 1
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
        if ($this->include('user') || $this->include('requester')) {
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
     * Create a reservation
     *
     * Regular users may only create reservations for themselves.
     */
    public function store(
        StoreReservationRequest $request
    ): JsonResponse {

        // Token ability: create any, or create own.
        abort_unless(
            $this->isAble('store', Reservation::class),
            403,
            'You are not authorized to create a reservation.'
        );

        $attributes = $request->mappedAttributes();

        // Default the requester to the authenticated user.
        $reservation = Reservation::create([
            'resource_id' => $attributes['resource_id'],
            'user_id' => $attributes['user_id'] ?? $request->user()->id,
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
     * Show a reservation
     *
     * Owner, Staff or Admin only.
     *
     * @urlParam id integer required The reservation ID. Example: 2
     *
     * @queryParam include string Related data to include: user, resource. Example: user
     */
    public function show(
        Request $request,
        int $id
    ): JsonResponse {

        $reservation = Reservation::findOrFail($id);

        // Only Owner, Staff or Admin.
        abort_unless(
            $this->isAble('view', $reservation),
            403,
            'You are not authorized to view this reservation.'
        );

        if ($this->include('user') || $this->include('requester')) {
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
     * Delete a reservation
     *
     * Regular users may only delete their own reservations.
     *
     * @urlParam id integer required The reservation ID. Example: 2
     */
    public function destroy(
        Request $request,
        int $id
    ): JsonResponse {

        $reservation = Reservation::findOrFail($id);

        // Token ability: delete any, or delete own.
        abort_unless(
            $this->isAble('delete', $reservation),
            403,
            'You are not authorized to delete this reservation.'
        );

        $reservation->delete();

        return response()->json([
            'message' => 'Reservation successfully deleted.',
        ], 200);
    }

    /**
     * Replace a reservation
     *
     * Every field is required. Staff and Admin only.
     *
     * @urlParam id integer required The reservation ID. Example: 2
     */
    public function replace(
        ReplaceReservationRequest $request,
        int $id
    ): JsonResponse {

        $reservation = Reservation::findOrFail($id);

        // Token ability: replace (Staff and Admin only).
        abort_unless(
            $this->isAble('replace', $reservation),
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
     * Update a reservation
     *
     * Send only the fields to change. Regular users may only update their own reservations.
     *
     * @urlParam id integer required The reservation ID. Example: 2
     */
    public function update(
        UpdateReservationRequest $request,
        int $id
    ): JsonResponse {

        // Find the reservation or return 404.
        $reservation = Reservation::findOrFail($id);

        // Token ability: update any, or update own.
        abort_unless(
            $this->isAble('update', $reservation),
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
