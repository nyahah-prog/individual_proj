<?php

namespace Database\Factories;

use App\Models\Resource;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Resource>
 */
class ResourceFactory extends Factory
{
    protected $model = Resource::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Conference Room',
                'Computer Laboratory',
                'Meeting Room',
                'Function Hall',
                'Training Room',
            ]),
            'description' => fake()->sentence(),
            'location' => fake()->randomElement([
                'Main Building',
                'Administration Building',
                'IT Building',
                'Academic Building',
            ]),
            'capacity' => fake()->numberBetween(10, 100),
            'status' => fake()->randomElement([
                'available',
                'maintenance',
                'inactive',
            ]),
            'user_id' => User::factory(),
        ];
    }
}
