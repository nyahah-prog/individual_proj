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
                'resource' => $this->resource_id,
                'status' => $this->status,

                // Show purpose only on reservation details.
                'purpose' => $this->when(
                    $request->routeIs('reservations.show'),
                    $this->purpose
                ),

                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],

            // Only show requester if relationship is loaded.
            'relationships' => [
                'requester' => $this->whenLoaded(
                    'user',
                    fn () => $this->user ? [
                        'type' => 'user',
                        'id' => $this->user->id,
                        'name' => $this->user->name,
                    ] : null
                ),
            ],

            'links' => [
                'self' => route('reservations.show', [
                    'id' => $this->id,
                ]),
            ],
        ];
    }
}
