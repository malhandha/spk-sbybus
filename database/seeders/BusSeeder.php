<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BusSeeder extends Seeder
{
    public function run(): void
    {
        $total = 0;

        foreach (SuroboyoBusSeedData::groups() as $group) {
            $operator = DB::table('operators')
                ->where('operator_name', $group['operator'])
                ->first();

            if (!$operator) {
                throw new RuntimeException(
                    "Operator {$group['operator']} tidak ditemukan."
                );
            }

            $route = DB::table('routes')
                ->where('route_code', $group['route'])
                ->first();

            if (!$route) {
                throw new RuntimeException(
                    "Rute {$group['route']} tidak ditemukan."
                );
            }

            $modelName = $group['vehicle_type'] === 'Electric'
                ? 'Model Bus Electric'
                : 'Model Bus Diesel';

            $vehicleModel = DB::table('vehicle_models')
                ->where('model_name', $modelName)
                ->first();

            if (!$vehicleModel) {
                throw new RuntimeException(
                    "Model kendaraan {$modelName} tidak ditemukan."
                );
            }

            foreach ($group['buses'] as $bus) {
                $existing = DB::table('buses')
                    ->where('bus_code', $bus[0])
                    ->first();

                $data = [
                    'operator_id' => $operator->id,
                    'route_id' => $route->id,
                    'vehicle_model_id' => $vehicleModel->id,
                    'vehicle_type' => $group['vehicle_type'],
                    'current_odometer' => 0,
                    'status' => 'active',
                    'updated_at' => now(),
                ];

                if ($existing) {
                    DB::table('buses')
                        ->where('id', $existing->id)
                        ->update($data);
                } else {
                    DB::table('buses')->insert(array_merge(
                        $data,
                        [
                            'bus_code' => $bus[0],
                            'created_at' => now(),
                        ]
                    ));
                }

                $total++;
            }
        }

        $this->command->info(
            "Berhasil memproses {$total} data bus."
        );
    }
}
