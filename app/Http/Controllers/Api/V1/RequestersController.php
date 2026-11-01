<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class RequestersController extends Controller
{
    public function index(Request $request)
    {
        // Only staff and admin can view the requester directory.
        abort_unless(
            in_array($request->user()->role, ['staff', 'admin']),
            403
        );

        return UserResource::collection(
            User::whereHas('reservations')->paginate(15)
        );
    }

    public function show(Request $request, User $requester)
    {
        abort_unless(
            $request->user()->id === $requester->id ||
            in_array($request->user()->role, ['staff', 'admin']),
            403
        );

        return new UserResource($requester);
    }
}
