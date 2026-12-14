<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Route;

class RouteSeeder extends Seeder
{
    public function run(): void
    {
        $routes = [
            [
                'route_code' => 'R1',
                'route_name' => 'Purabaya - Tanjung Perak',
                'description' => 'Rute R1 dengan 55 halte. Jam operasional 05.30–21.00 WIB.',
                'status' => 'active',
            ],
            [
                'route_code' => 'R2',
                'route_name' => 'Kejawan Putih Tambak - UNESA',
                'description' => 'Rute R2 dengan 71 halte. Jam operasional 05.30–22.00 WIB.',
                'status' => 'active',
            ],
            [
                'route_code' => 'R4',
                'route_name' => 'Purabaya - UNAIR Kampus C - PENS A',
                'description' => 'Rute R4 dengan 80 halte. Jam operasional 05.00–21.00 WIB.',
                'status' => 'active',
            ],
            [
                'route_code' => 'R5',
                'route_name' => 'Benowo - Tunjungan',
                'description' => 'Rute R5 dengan 69 halte. Jam operasional 05.30–21.00 WIB.',
                'status' => 'active',
            ],
        ];

        foreach ($routes as $route) {
            Route::updateOrCreate(
                ['route_code' => $route['route_code']],
                $route
            );
        }
    }
}
