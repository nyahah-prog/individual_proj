<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\RequesterFilter;
use App\Http\Resources\V1\RequesterResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group Requesters
 *
 * Users who have reservations. Staff and Admin only.
 */
class RequestersController extends APIController
{
    /**
     * List requesters
     *
     * @queryParam name string Search by name. Example: Daniel
     * @queryParam sort string Sort by id, name or createdAt (prefix - for descending). Example: name
     * @queryParam include string Related data to include: reservations. Example: reservations
     *
     * Supports:
     * - Filtering
     * - Sorting
     * - Pagination
     * - Optional relationships
     */
    public function index(
        Request $request,
        RequesterFilter $filters
    ): JsonResponse {

        $authenticatedUser = $request->user();

        // Only Staff and Admin can view the requester list.
        abort_unless(
            in_array(
                $authenticatedUser->role,
                ['staff', 'admin'],
                true
            ),
            403,
            'You are not authorized to view requesters.'
        );

        // Get users who have reservations.
        $query = User::query()
            ->whereHas('reservations');

        // Optional reservations relationship.
        if ($this->include('reservations')) {
            $query->with('reservations');
        }

        // Apply requester filters and sorting.
        $query->filter($filters);

        // Paginate results.
        $requesters = $query
            ->paginate(15)
            ->withQueryString();

        return response()->json([
            'message' => 'Requesters retrieved successfully',

            'data' => RequesterResource::collection(
                $requesters
            )->resolve(),

            'links' => [
                'first' => $requesters->url(1),
                'last' => $requesters->url(
                    $requesters->lastPage()
                ),
                'prev' => $requesters->previousPageUrl(),
                'next' => $requesters->nextPageUrl(),
            ],

            'meta' => [
                'current_page' => $requesters->currentPage(),
                'last_page' => $requesters->lastPage(),
                'per_page' => $requesters->perPage(),
                'total' => $requesters->total(),
            ],
        ]);
    }

    /**
     * Show a requester
     *
     * @urlParam requester integer required The user ID. Example: 1
     *
     * @queryParam include string Related data to include: reservations. Example: reservations
     */
    public function show(
        Request $request,
        User $requester
    ): JsonResponse {

        $authenticatedUser = $request->user();

        // Owner, Staff, or Admin only.
        abort_unless(
            (int) $authenticatedUser->id ===
                (int) $requester->id ||
            in_array(
                $authenticatedUser->role,
                ['staff', 'admin'],
                true
            ),
            403,
            'You are not authorized to view this requester.'
        );

        // Optional reservations relationship.
        if ($this->include('reservations')) {
            $requester->load('reservations');
        }

        return response()->json([
            'message' => 'Requester retrieved successfully',

            'data' => (new RequesterResource(
                $requester
            ))->resolve(),
        ]);
    }
}
