<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\RequesterResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RequestersController extends APIController
{
    public function index(Request $request): JsonResponse
    {
        // Directory is restricted to Staff and Admin.
        abort_unless(
            in_array(
                $request->user()->role,
                ['staff', 'admin'],
                true
            ),
            403
        );

        $query = User::query()
            ->whereHas('reservations');

        if ($this->include('reservations')) {
            $query->with('reservations');
        }

        $requesters = $query->paginate(15);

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

    public function show(
        Request $request,
        User $requester
    ): JsonResponse {
        abort_unless(
            (int) $request->user()->id ===
                (int) $requester->id ||
            in_array(
                $request->user()->role,
                ['staff', 'admin'],
                true
            ),
            403
        );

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
