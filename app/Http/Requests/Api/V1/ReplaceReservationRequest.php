<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;
use Illuminate\Auth\Access\AuthorizationException;

class ReplaceReservationRequest extends BaseReservationRequest
{
    /**
     * Only tokens with the replace ability may use PUT.
     *
     * Runs before validation, so regular users get 403, not 422.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->tokenCan(Abilities::ReplaceReservation);
    }

    /**
     * 403 response with a clear message.
     */
    protected function failedAuthorization(): void
    {
        throw new AuthorizationException('You are not authorized to replace this reservation.');
    }

    /**
     * Validation rules for replacing a reservation.
     *
     * PUT requires all editable fields.
     */
    public function rules(): array
    {
        $rules = [
            'data' => [
                'required',
                'array:type,attributes,relationships',
            ],

            'data.type' => [
                'required',
                'in:reservations',
            ],

            'data.attributes' => [
                'required',
                'array:resourceId,purpose',
            ],

            'data.attributes.resourceId' => [
                'required',
                'integer',
                'exists:resources,id',
            ],

            'data.attributes.purpose' => [
                'required',
                'string',
                'min:3',
                'max:255',
            ],

            // Default: nobody may change the requester.
            'data.relationships.user.data.id' => ['prohibited'],
        ];

        // Only the broad ability lifts the restriction (Staff and Admin).
        if ($this->user()?->tokenCan(Abilities::ReplaceReservation)) {
            $rules['data.relationships.user.data.id'] = [
                'sometimes',
                'integer',
                'exists:users,id',
            ];
        }

        return $rules;
    }

    /**
     * Body parameter descriptions and examples for Scribe.
     *
     * @return array<string, array{description: string, example?: mixed}>
     */
    public function bodyParameters(): array
    {
        return [
            'data.type' => [
                'description' => 'Must be "reservations".',
                'example' => 'reservations',
            ],
            'data.attributes.resourceId' => [
                'description' => 'Resource ID (required).',
                'example' => 1,
            ],
            'data.attributes.purpose' => [
                'description' => 'Purpose (required, 3 to 255 characters).',
                'example' => 'Replaced purpose',
            ],
            'data.relationships.user.data.id' => [
                'description' => 'Requester ID (optional).',
                'example' => 1,
            ],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'data.required' => 'The data field is required.',

            'data.type.required' => 'The reservation type is required.',

            'data.type.in' => 'The type must be reservations.',

            'data.attributes.required' => 'Reservation attributes are required.',

            'data.attributes.resourceId.required' => 'The resource ID is required.',

            'data.attributes.resourceId.integer' => 'The resource ID must be an integer.',

            'data.attributes.resourceId.exists' => 'The selected resource does not exist.',

            'data.attributes.purpose.required' => 'The reservation purpose is required.',

            'data.attributes.purpose.min' => 'The purpose must contain at least 3 characters.',

            'data.attributes.purpose.max' => 'The purpose must not exceed 255 characters.',

            'data.relationships.user.data.id.prohibited' => 'You are not allowed to change the requester of a reservation.',

            'data.relationships.user.data.id.exists' => 'The selected user does not exist.',
        ];
    }
}
