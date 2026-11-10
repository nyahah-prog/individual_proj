<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'type' => 'reservations',
            'id' => $this->id,

            'attributes' => [
                'resource_id' => $this->resource_id,
                'status' => $this->status,

                // Lesson 10: Purpose only on detail endpoint.
                'purpose' => $this->when(
                    $request->routeIs(
                        'reservations.show',
                        'reservations.store',
                        'reservations.replace',
                        'reservations.update'
                    ),
                    $this->purpose
                ),

                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],

            // Absent unless ?include= is used.
            'includes' => $this->when(
                $request->query('include'),
                [
                    // Only included when ?include=user or requester.
                    'requester' => $this->whenLoaded(
                        'user',
                        fn () => $this->user ? [
                            'id' => $this->user->id,
                            'name' => $this->user->name,
                            'email' => $this->user->email,
                            'links' => [
                                'self' => route('requesters.show', [
                                    'requester' => $this->user->id,
                                ]),
                            ],
                        ] : null
                    ),

                    // Only included when ?include=resource.
                    'resource' => $this->whenLoaded(
                        'resource',
                        fn () => $this->resource ? [
                            'id' => $this->resource->id,
                            'name' => $this->resource->name,
                        ] : null
                    ),
                ]
            ),

            'links' => [
                'self' => route(
                    'reservations.show',
                    ['id' => $this->id]
                ),
                'requester' => route('requesters.show', [
                    'requester' => $this->user_id,
                ]),
            ],
        ];
    }
}
