<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponses
{
    protected function ok(
        string $message,
        mixed $data = null
    ): JsonResponse {
        return $this->success($message, $data, 200);
    }

    protected function success(
        string $message,
        mixed $data = null,
        int $statusCode = 200
    ): JsonResponse {
        return response()->json([
            'data' => $data,
            'message' => $message,
            'status' => $statusCode,
        ], $statusCode);
    }

    /**
     * Error response in the standard format.
     *
     * Accepts a single message ("Reservation not found.")
     * or a list of error objects:
     * [['status' => 422, 'message' => '...', 'source' => '...'], ...]
     *
     * The HTTP status comes from the first error.
     *
     * @param  string|list<array{status: int, message: string, source?: string}>  $errors
     */
    protected function error(
        string|array $errors = [],
        ?int $statusCode = null
    ): JsonResponse {
        if (is_string($errors)) {
            return response()->json([
                'errors' => [[
                    'status' => $statusCode ?? 500,
                    'message' => $errors,
                    'source' => '',
                ]],
            ], $statusCode ?? 500);
        }

        $statusCode ??= $errors[0]['status'] ?? 500;

        if ($statusCode < 400 || $statusCode > 599) {
            $statusCode = 500;
        }

        return response()->json(['errors' => $errors], $statusCode);
    }

    /**
     * 403 - The user is logged in but not allowed.
     */
    protected function notAuthorized(string $message): JsonResponse
    {
        return $this->error([[
            'status' => 403,
            'message' => $message,
            'source' => '',
        ]]);
    }
}
