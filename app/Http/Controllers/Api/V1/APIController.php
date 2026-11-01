<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class APIController extends Controller
{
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

        if (!is_string($param)) {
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
}
