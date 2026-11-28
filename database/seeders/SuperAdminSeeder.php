<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $role = Role::firstOrCreate(
            ['name' => 'Superadmin'],
            ['description' => 'Administrator utama sistem']
        );

        User::updateOrCreate(
            ['email' => 'superadmin@spksuroboyobus.com'],
            [
                'role_id' => $role->id,
                'operator_id' => null,
                'approved_by' => null,
                'name' => 'Superadmin',
                'password' => Hash::make('Admin12345!'),
                'status' => 'active',
                'approved_at' => now(),
            ]
        );
    }
}
