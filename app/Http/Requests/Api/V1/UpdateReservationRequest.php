<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

class UpdateReservationRequest extends BaseReservationRequest
{
    /**
     * PATCH validation rules.
     *
     * Only submitted fields are validated.
     *
     * A user can update:
     * - resourceId only
     * - purpose only
     * - both fields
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
                'required_without:data.relationships',
                'array:resourceId,purpose',
                'min:1',
            ],

            // Default: nobody may change the requester.
            'data.relationships.user.data.id' => ['prohibited'],

            'data.attributes.resourceId' => [
                'sometimes',
                'required',
                'integer',
                'exists:resources,id',
            ],

            'data.attributes.purpose' => [
                'sometimes',
                'required',
                'string',
                'min:3',
                'max:255',
            ],
        ];

        // Only the broad ability lifts the restriction (Staff and Admin).
        if ($this->user()?->tokenCan(Abilities::UpdateReservation)) {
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
                'description' => 'New resource ID (optional).',
                'example' => 1,
            ],
            'data.attributes.purpose' => [
                'description' => 'New purpose (optional, 3 to 255 characters).',
                'example' => 'Updated purpose',
            ],
            'data.relationships.user.data.id' => [
                'description' => 'New requester ID. Staff and Admin only; prohibited for regular users.',
                'example' => 2,
            ],
        ];
    }

    /**
     * Custom validation error messages.
     */
    public function messages(): array
    {
        return [
            'data.required' => 'The data field is required.',

            'data.type.required' => 'The reservation type is required.',

            'data.type.in' => 'The type must be reservations.',

            'data.attributes.required_without' => 'Reservation attributes are required.',

            'data.attributes.array' => 'Only resourceId and purpose can be updated.',

            'data.relationships.user.data.id.prohibited' => 'You are not allowed to change the requester of a reservation.',

            'data.relationships.user.data.id.exists' => 'The selected user does not exist.',

            'data.attributes.min' => 'Please provide at least one field to update.',

            'data.attributes.resourceId.required' => 'The resource ID cannot be empty.',

            'data.attributes.resourceId.integer' => 'The resource ID must be an integer.',

            'data.attributes.resourceId.exists' => 'The selected resource does not exist.',

            'data.attributes.purpose.required' => 'The purpose cannot be empty.',

            'data.attributes.purpose.min' => 'The purpose must contain at least 3 characters.',

            'data.attributes.purpose.max' => 'The purpose must not exceed 255 characters.',
        ];
    }
}
