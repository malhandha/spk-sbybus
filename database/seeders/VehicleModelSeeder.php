<?php

namespace Database\Seeders;

use App\Models\VehicleModel;
use Illuminate\Database\Seeder;

class VehicleModelSeeder extends Seeder
{
    public function run(): void
    {
        $vehicleModels = [
            [
                'brand' => 'Data Awal',
                'model_name' => 'Model Bus Diesel',
                'description' => 'Data sementara. Sesuaikan dengan model bus diesel sebenarnya.',
            ],
            [
                'brand' => 'Data Awal',
                'model_name' => 'Model Bus Electric',
                'description' => 'Data sementara. Sesuaikan dengan model bus listrik sebenarnya.',
            ],
        ];

        foreach ($vehicleModels as $vehicleModel) {
            VehicleModel::updateOrCreate(
                [
                    'brand' => $vehicleModel['brand'],
                    'model_name' => $vehicleModel['model_name'],
                ],
                [
                    'description' => $vehicleModel['description'],
                ]
            );
        }
    }
}
