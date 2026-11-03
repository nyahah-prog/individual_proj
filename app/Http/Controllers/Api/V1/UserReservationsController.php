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
     * Display reservations that belong to a user.
     * Supports filters from Topic 12.
     */
    public function index(
        Request $request,
        User $user,
        ReservationFilter $filters
    ): JsonResponse {

        // Get authenticated user.
        $authenticatedUser = $request->user();

        // Only owner, staff, and admin can access.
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

        // Get only reservations of the selected user.
        $query = Reservation::query()
            ->where('user_id', $user->id);

        // Optional user relationship.
        if ($this->include('user')) {
            $query->with('user');
        }

        // Optional resource relationship.
        if ($this->include('resource')) {
            $query->with('resource');
        }

        // Apply filters from Topic 12.
        $query->filter($filters);

        // Sort and paginate results.
        $reservations = $query
            ->latest()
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
