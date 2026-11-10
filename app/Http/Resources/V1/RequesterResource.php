<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RequesterResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'requester',
            'id' => $this->id,

            'attributes' => [
                'name' => $this->name,
                'email' => $this->email,
            ],

            // Absent unless ?include=reservations is used.
            'includes' => $this->when(
                $request->query('include'),
                [
                    'reservations' => ReservationResource::collection(
                        $this->whenLoaded('reservations')
                    ),
                ]
            ),

            'links' => [
                'self' => route('requesters.show', [
                    'requester' => $this->id,
                ]),
            ],
        ];
    }
}
