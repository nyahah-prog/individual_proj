<?php

namespace App\Http\Requests\Api\V1;

class ReplaceReservationRequest extends BaseReservationRequest
{
    /**
     * Validation rules for replacing a reservation.
     *
     * PUT requires all editable fields.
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
        ];
    }
}
