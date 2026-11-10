<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'type' => 'users',
            'id' => $this->id,

            'attributes' => [
                'name' => $this->name,
                'email' => $this->email,
                'role' => $this->role,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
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
                'self' => route('users.show', ['user' => $this->id]),
            ],
        ];
    }
}
