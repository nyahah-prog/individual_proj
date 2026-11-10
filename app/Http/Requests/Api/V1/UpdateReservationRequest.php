<?php

namespace App\Http\Requests\Api\V1;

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
        return [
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

            // Only Staff and Admin may change the requester.
            'data.relationships.user.data.id' => $this->canManageAnyReservation()
                ? ['sometimes', 'integer', 'exists:users,id']
                : ['prohibited'],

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
