<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\UserFilter;
use App\Http\Requests\Api\V1\ReplaceUserRequest;
use App\Http\Requests\Api\V1\StoreUserRequest;
use App\Http\Requests\Api\V1\UpdateUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class UserController extends APIController
{
    /**
     * GET /api/v1/users
     *
     * List, filter, sort and paginate users (Admin only).
     */
    public function index(UserFilter $filters): JsonResponse
    {
        abort_unless(
            $this->isAble('viewAny', User::class),
            403,
            'You are not authorized to manage users.'
        );

        $query = User::query();

        if ($this->include('reservations')) {
            $query->with('reservations');
        }

        $users = $query
            ->filter($filters)
            ->paginate(15)
            ->withQueryString();

        return response()->json([
            'message' => 'Users retrieved successfully',

            'data' => UserResource::collection($users)->resolve(),

            'links' => [
                'first' => $users->url(1),
                'last' => $users->url($users->lastPage()),
                'prev' => $users->previousPageUrl(),
                'next' => $users->nextPageUrl(),
            ],

            'meta' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
            ],
        ]);
    }

    /**
     * POST /api/v1/users
     */
    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = User::create([
            'role' => 'user',
            ...$request->mappedAttributes(),
        ]);

        $location = route('users.show', ['user' => $user->id]);

        return response()->json([
            'message' => 'User created successfully',

            'data' => (new UserResource($user))->resolve(),

            'links' => [
                'self' => $location,
            ],
        ], 201)->header('Location', $location);
    }

    /**
     * GET /api/v1/users/{user}
     */
    public function show(User $user): JsonResponse
    {
        abort_unless(
            $this->isAble('view', $user),
            403,
            'You are not authorized to manage users.'
        );

        if ($this->include('reservations')) {
            $user->load('reservations');
        }

        return response()->json([
            'message' => 'User retrieved successfully',

            'data' => (new UserResource($user))->resolve(),
        ]);
    }

    /**
     * PUT /api/v1/users/{user}
     */
    public function replace(ReplaceUserRequest $request, User $user): JsonResponse
    {
        $user->update($request->mappedAttributes());

        return response()->json([
            'message' => 'User successfully replaced.',

            'data' => (new UserResource($user->refresh()))->resolve(),
        ]);
    }

    /**
     * PATCH /api/v1/users/{user}
     */
    public function update(UpdateUserRequest $request, User $user): JsonResponse
    {
        $user->update($request->mappedAttributes());

        return response()->json([
            'message' => 'User successfully updated.',

            'data' => (new UserResource($user->refresh()))->resolve(),
        ]);
    }

    /**
     * DELETE /api/v1/users/{user}
     */
    public function destroy(User $user): JsonResponse
    {
        abort_unless(
            $this->isAble('delete', $user),
            403,
            'You are not authorized to manage users.'
        );

        $user->delete();

        return response()->json([
            'message' => 'User successfully deleted.',
        ]);
    }
}
