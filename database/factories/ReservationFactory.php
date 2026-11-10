<?php

namespace Database\Factories;

use App\Models\Reservation;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    protected $model = Reservation::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'resource_id' => Resource::factory(),
            'user_id' => User::factory(),
            'purpose' => fake()->sentence(),
            'status' => fake()->randomElement([
                'pending',
                'approved',
                'rejected',
                'cancelled',
            ]),
        ];
    }
}
