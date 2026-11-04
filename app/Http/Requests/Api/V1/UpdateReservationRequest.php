<?php

namespace App\Http\Requests\Api\V1;

class UpdateReservationRequest extends BaseReservationRequest
{
    /**
     * PATCH validation rules.
     *
     * Only fields supplied by the client
     * are validated.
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
     * Map only submitted, validated fields.
     */
    public function mappedAttributes(): array
    {
        $validated = $this->validated();

        $attributes = $validated['data']['attributes'] ?? [];

        $mapped = [];

        if (array_key_exists('resourceId', $attributes)) {
            $mapped['resource_id'] = $attributes['resourceId'];
        }

        if (array_key_exists('purpose', $attributes)) {
            $mapped['purpose'] = $attributes['purpose'];
        }

        return $mapped;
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
