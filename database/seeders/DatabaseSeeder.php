<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Resource;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create 10 sample users.
        $users = User::factory(10)->create();

        // Create 100 sample resources.
        Resource::factory(100)
            ->recycle($users)
            ->create();
    }
}
