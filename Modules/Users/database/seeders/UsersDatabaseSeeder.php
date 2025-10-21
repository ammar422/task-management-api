<?php

namespace Modules\Users\Database\Seeders;

use Modules\Users\Models\User;
use Illuminate\Database\Seeder;

class UsersDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);

        // Create 10 Regular Users
        User::factory(10)->create();
    }
}
