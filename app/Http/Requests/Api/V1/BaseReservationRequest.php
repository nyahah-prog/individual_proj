<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;
use Illuminate\Foundation\Http\FormRequest;

abstract class BaseReservationRequest extends FormRequest
{
    /**
     * Determine whether the request can proceed
     * to validation.
     *
     * Authentication is handled by JWT middleware.
     * Reservation ownership and permissions are
     * checked using ReservationPolicy.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Check if the token can manage any user's reservations.
     */
    protected function canManageAnyReservation(): bool
    {
        return (bool) $this->user()?->tokenCan(Abilities::UpdateReservation);
    }

    /**
     * Convert validated JSON API attributes
     * into Reservation database column names.
     *
     * JSON fields:
     * resourceId -> resource_id
     * purpose    -> purpose
     *
     * Supports:
     * POST  - Creating reservations
     * PUT   - Replacing reservation fields
     * PATCH - Updating selected fields
     *
     * The user_id is not accepted from the client.
     * It is assigned using the authenticated user
     * when creating a reservation.
     */
    public function mappedAttributes(): array
    {
        // Get validated request data.
        $validated = $this->validated();

        // Extract reservation attributes.
        $attributes = $validated['data']['attributes'] ?? [];

        // Prepare the database attributes.
        $mapped = [];

        // Map resource ID if provided.
        if (array_key_exists('resourceId', $attributes)) {
            $mapped['resource_id'] = $attributes['resourceId'];
        }

        // Map purpose if provided.
        if (array_key_exists('purpose', $attributes)) {
            $mapped['purpose'] = $attributes['purpose'];
        }

        // Map the requester (owner) if provided.
        $userId = $validated['data']['relationships']['user']['data']['id'] ?? null;

        if ($userId !== null) {
            $mapped['user_id'] = $userId;
        }

        // Return only submitted and validated fields.
        return $mapped;
    }
}
