<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ReservationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_a_reservation(): void
    {
        $user = User::factory()->create();
        $resource = Resource::factory()->create();

        Auth::guard('api')->setUser($user);

        $response = $this->postJson('/api/v1/reservations', [
            'data' => [
                'type' => 'reservations',
                'attributes' => [
                    'resourceId' => $resource->id,
                    'purpose' => 'Team planning session',
                ],
            ],
        ]);

        $response
            ->assertCreated()
            ->assertJsonPath('data.type', 'reservation')
            ->assertJsonPath('data.attributes.resource_id', $resource->id)
            ->assertJsonPath('data.attributes.status', 'pending');

        $this->assertDatabaseHas('reservations', [
            'resource_id' => $resource->id,
            'user_id' => $user->id,
            'purpose' => 'Team planning session',
        ]);
    }

    public function test_reservation_requires_valid_attributes(): void
    {
        $user = User::factory()->create();

        Auth::guard('api')->setUser($user);

        $response = $this->postJson('/api/v1/reservations', [
            'data' => [
                'type' => 'reservations',
                'attributes' => [],
            ],
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'data.attributes.resourceId',
            'data.attributes.purpose',
        ]);
    }

    public function test_reservation_requires_an_existing_requester(): void
    {
        $user = User::factory()->create();
        $resource = Resource::factory()->create();

        Auth::guard('api')->setUser($user);

        $response = $this->postJson('/api/v1/reservations', [
            'data' => [
                'type' => 'reservations',
                'attributes' => [
                    'resourceId' => $resource->id,
                    'purpose' => 'Department meeting',
                ],
                'relationships' => [
                    'user' => [
                        'data' => [
                            'id' => 999999,
                        ],
                    ],
                ],
            ],
        ]);

        $response
            ->assertUnprocessable()
            ->assertJsonValidationErrors(
                'data.relationships.user.data.id'
            );
    }

    public function test_user_can_replace_a_reservation(): void
    {
        $user = User::factory()->create();
        $resource = Resource::factory()->create();
        $reservation = Reservation::create([
            'user_id' => $user->id,
            'resource_id' => $resource->id,
            'purpose' => 'Original purpose',
            'status' => 'pending',
        ]);

        Auth::guard('api')->setUser($user);

        $response = $this->putJson('/api/v1/reservations/'.$reservation->id, [
            'data' => [
                'type' => 'reservations',
                'attributes' => [
                    'resourceId' => $resource->id,
                    'purpose' => 'Updated purpose',
                ],
            ],
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('message', 'Reservation successfully updated.')
            ->assertJsonPath('data.id', $reservation->id);

        $this->assertDatabaseHas('reservations', [
            'id' => $reservation->id,
            'resource_id' => $resource->id,
            'purpose' => 'Updated purpose',
        ]);
    }
}
