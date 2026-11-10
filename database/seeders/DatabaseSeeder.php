<?php

namespace Database\Seeders;

use App\Models\Reservation;
use App\Models\Resource;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Manager account with full reservation abilities.
        User::factory()->create([
            'name' => 'Manager',
            'email' => 'manager@manager.com',
            'role' => 'admin',
        ]);

        // Create 10 sample users.
        $users = User::factory(10)->create();

        // Create 100 sample resources.
        $resources = Resource::factory(100)
            ->recycle($users)
            ->create();

        // Create 100 sample reservations.
        Reservation::factory(100)
            ->recycle($users)
            ->recycle($resources)
            ->create();
    }
}
