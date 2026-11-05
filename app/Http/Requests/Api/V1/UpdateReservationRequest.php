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
                'array:type,attributes',
            ],

            'data.type' => [
                'required',
                'in:reservations',
            ],

            'data.attributes' => [
                'required',
                'array:resourceId,purpose',
                'min:1',
            ],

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

            'data.attributes.required' => 'Reservation attributes are required.',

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
