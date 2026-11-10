<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Gate;

class APIController extends Controller
{
    use ApiResponses;

    /**
     * Check if a relationship is requested.
     *
     * Example:
     * ?include=user
     * ?include=user,resource
     */
    protected function include(string $relationship): bool
    {
        $param = request()->query('include', '');

        if (! is_string($param)) {
            return false;
        }

        $includes = array_map(
            'trim',
            explode(',', strtolower($param))
        );

        return in_array(
            strtolower($relationship),
            $includes,
            true
        );
    }

    /**
     * Check if the authenticated user has permission
     * to perform an action on a specific model.
     *
     * Examples:
     *
     * $this->isAble('view', $reservation);
     * $this->isAble('replace', $reservation);
     * $this->isAble('update', $reservation);
     * $this->isAble('delete', $reservation);
     */
    protected function isAble(
        string $ability,
        Model|string $model
    ): bool {

        // Get the authenticated JWT user.
        $user = auth('api')->user();

        // Reject unauthenticated requests.
        if (! $user instanceof User) {
            return false;
        }

        // Check authorization using registered policy.
        return Gate::forUser($user)
            ->allows($ability, $model);
    }
}
