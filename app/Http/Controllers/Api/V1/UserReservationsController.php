<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\ReservationFilter;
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
}
