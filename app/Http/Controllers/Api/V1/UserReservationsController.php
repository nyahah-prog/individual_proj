<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\ReservationFilter;
use App\Http\Requests\Api\V1\ReplaceReservationRequest;
use App\Http\Requests\Api\V1\StoreReservationRequest;
use App\Http\Requests\Api\V1\UpdateReservationRequest;
use App\Http\Resources\V1\ReservationResource;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserReservationsController extends APIController
{
    /**
     * GET /api/v1/users/{user}/reservations
     *
     * Display reservations belonging to one user.
     * Supports filtering, sorting, and pagination.
     */
    public function index(
        Request $request,
        User $user,
        ReservationFilter $filters
    ): JsonResponse {

        // Get authenticated user.
        $authenticatedUser = $request->user();

        // Only owner, Staff, or Admin can access.
        abort_unless(
            (int) $authenticatedUser->id === (int) $user->id ||
            in_array(
                $authenticatedUser->role,
                ['staff', 'admin'],
                true
            ),
            403,
            'You are not authorized to view these reservations.'
        );

        // Get reservations belonging to selected user.
        $query = Reservation::query()
            ->where('user_id', $user->id);

        // Optional requester relationship.
        if ($this->include('user')) {
            $query->with('user');
        }

        // Optional reserved resource relationship.
        if ($this->include('resource')) {
            $query->with('resource');
        }

        /**
         * Apply reservation filters and sorting.
         *
         * Examples:
         * ?status=pending
         * ?sort=status
         * ?sort=-createdAt
         * ?status=pending&sort=-createdAt
         */
        $query->filter($filters);

        // Paginate using the sorting from QueryFilter.
        $reservations = $query
            ->paginate(15)
            ->withQueryString();

        return response()->json([
            'message' => 'User reservations retrieved successfully',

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
     * POST /api/v1/users/{user}/reservations
     *
     * The requester comes from the URL. Regular users
     * may only use their own user ID (validated in the request).
     */
    public function store(
        StoreReservationRequest $request,
        User $user
    ): JsonResponse {

        abort_unless(
            $this->isAble('store', Reservation::class),
            403,
            'You are not authorized to create a reservation.'
        );

        $attributes = $request->mappedAttributes();

        $reservation = $user->reservations()->create([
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
     * PUT /api/v1/users/{user}/reservations/{reservation}
     *
     * Scoped binding returns 404 if the reservation
     * does not belong to the user.
     */
    public function replace(
        ReplaceReservationRequest $request,
        User $user,
        Reservation $reservation
    ): JsonResponse {

        abort_unless(
            $this->isAble('replace', $reservation),
            403,
            'You are not authorized to replace this reservation.'
        );

        $reservation->update($request->mappedAttributes());

        return response()->json([
            'message' => 'Reservation successfully updated.',

            'data' => (new ReservationResource(
                $reservation->refresh()
            ))->resolve(),
        ]);
    }

    /**
     * PATCH /api/v1/users/{user}/reservations/{reservation}
     */
    public function update(
        UpdateReservationRequest $request,
        User $user,
        Reservation $reservation
    ): JsonResponse {

        abort_unless(
            $this->isAble('update', $reservation),
            403,
            'You are not authorized to update this reservation.'
        );

        $reservation->update($request->mappedAttributes());

        return response()->json([
            'message' => 'Reservation partially updated successfully.',

            'data' => (new ReservationResource(
                $reservation->refresh()
            ))->resolve(),
        ]);
    }

    /**
     * DELETE /api/v1/users/{user}/reservations/{reservation}
     */
    public function destroy(
        User $user,
        Reservation $reservation
    ): JsonResponse {

        abort_unless(
            $this->isAble('delete', $reservation),
            403,
            'You are not authorized to delete this reservation.'
        );

        $reservation->delete();

        return response()->json([
            'message' => 'Reservation successfully deleted.',
        ]);
    }
}
