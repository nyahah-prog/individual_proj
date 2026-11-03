<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

abstract class BaseReservationRequest extends FormRequest
{
    /**
     * Authorization is handled by JWT middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Convert validated JSON API attributes
     * into Reservation database columns.
     */
    public function mappedAttributes(): array
    {
        $validated = $this->validated();

        $attributes = $validated['data']['attributes'];

        return [
            'resource_id' => $attributes['resourceId'],
            'purpose' => $attributes['purpose'],
            'user_id' => $validated['data']['relationships']['user']['data']['id']
                ?? null,
        ];
    }
}
