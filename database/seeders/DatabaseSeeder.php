<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SuperAdminSeeder::class,
            CriteriaSeeder::class,
            VehicleModelSeeder::class,
            VehicleTypeSeeder::class,
            OperatorSeeder::class,
            RouteSeeder::class,
            BusSeeder::class,
            AssessmentSessionSeeder::class,
            BusAssessmentSeeder::class,
        ]);
    }
}
