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
                'status' => $this->status,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],

            'links' => [
                'self' => route('reservations.show', [
                    'id' => $this->id,
                ]),
            ],
        ];
    }
}
