<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'reservation',
            'id' => $this->id,

            'attributes' => [
                'resource' => $this->resource,

                // Show purpose only in reservation details
                'purpose' => $this->when(
                    $request->routeIs('reservations.show'),
                    fn () => $this->purpose
                ),

                'status' => $this->status,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],

            'relationships' => [
                'requester' => [
                    'data' => [
                        'type' => 'user',
                        'id' => $this->user_id,
                    ],
                ],
            ],

            'links' => [
                'self' => route('reservations.show', [
                    'id' => $this->id,
                ]),
            ],
        ];
    }
}
