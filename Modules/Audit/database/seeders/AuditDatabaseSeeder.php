<?php

namespace Modules\Audit\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Audit\Models\Audit;

class AuditDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Audit::factory()->count(10)->create();
    }
}
