<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Audit\Database\Seeders\AuditDatabaseSeeder;
use Modules\Tasks\Database\Seeders\TasksDatabaseSeeder;
use Modules\Users\Database\Seeders\UsersDatabaseSeeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UsersDatabaseSeeder::class,
            TasksDatabaseSeeder::class,
            AuditDatabaseSeeder::class,
        ]);
    }
}
