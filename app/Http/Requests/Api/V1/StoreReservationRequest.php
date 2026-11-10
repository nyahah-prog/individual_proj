<?php

namespace App\Http\Requests\Api\V1;

class StoreReservationRequest extends BaseReservationRequest
{
    /**
     * Validation rules for creating a reservation.
     */
    /**
     * On nested routes (/users/{user}/reservations),
     * the requester comes from the URL.
     */
    protected function prepareForValidation(): void
    {
        $routeUser = $this->route('user');

        if ($routeUser === null) {
            return;
        }

        $data = $this->input('data', []);

        if (! is_array($data)) {
            return;
        }

        $data['type'] ??= 'reservations';
        $data['relationships']['user']['data']['id'] = (int) (is_object($routeUser) ? $routeUser->id : $routeUser);

        $this->merge(['data' => $data]);
    }

    public function rules(): array
    {
        $userIdRules = [
            'sometimes',
            'integer',
            'exists:users,id',
        ];

        // Regular users may only create reservations for themselves.
        if (! $this->canManageAnyReservation()) {
            $userIdRules[] = 'size:'.$this->user()->id;
        }

        return [
            'data' => [
                'required',
                'array',
            ],

            'data.type' => [
                'required',
                'in:reservations',
            ],

            'data.attributes' => [
                'required',
                'array',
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
            'data.relationships.user.data.id' => $userIdRules,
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

            'data.attributes.resourceId.required' => 'Please select a resource.',

            'data.attributes.resourceId.integer' => 'The resource ID must be an integer.',

            'data.attributes.resourceId.exists' => 'The selected resource does not exist.',

            'data.attributes.purpose.required' => 'Please provide a reservation purpose.',

            'data.attributes.purpose.min' => 'The purpose must contain at least 3 characters.',

            'data.attributes.purpose.max' => 'The purpose must not exceed 255 characters.',

            'data.relationships.user.data.id.integer' => 'The selected user must be a valid user ID.',

            'data.relationships.user.data.id.exists' => 'The selected user does not exist.',

            'data.relationships.user.data.id.size' => 'You can only create reservations for yourself.',
        ];
    }
}
