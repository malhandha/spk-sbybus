<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            OperatorSeeder::class,
            RouteSeeder::class,
            SuperAdminSeeder::class,
            CriteriaSeeder::class,
            VehicleModelSeeder::class,
            VehicleTypeSeeder::class,
            BusSeeder::class,
            AssessmentSessionSeeder::class,
            BusAssessmentSeeder::class,
        ]);
    }
}