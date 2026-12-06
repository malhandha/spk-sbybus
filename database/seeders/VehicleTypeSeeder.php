<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VehicleTypeSeeder extends Seeder
{
    public function run(): void
    {
        // Standarisasi tipe kendaraan pada data yang sudah tersimpan.
        $mapping = [
            'Listrik' => 'Electric',
            'listrik' => 'Electric',
            'electric' => 'Electric',
            'Diesel' => 'Diesel',
            'diesel' => 'Diesel',
        ];

        $tables = [
            'buses',
            'ahp_profiles',
            'assessment_sessions',
        ];

        foreach ($tables as $table) {
            foreach ($mapping as $oldValue => $newValue) {
                DB::table($table)
                    ->where('vehicle_type', $oldValue)
                    ->update(['vehicle_type' => $newValue]);
            }
        }
    }
}
