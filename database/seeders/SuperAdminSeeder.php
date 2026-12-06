<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Operator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            /*
            |--------------------------------------------------------------------------
            | 1. Buat atau perbarui Role
            |--------------------------------------------------------------------------
            */

            $adminRole = Role::whereIn('name', ['Superadmin', 'Admin'])
                ->orderByRaw("CASE WHEN name = 'Superadmin' THEN 0 ELSE 1 END")
                ->first();

            if ($adminRole) {
                $oldAdminRole = $adminRole;

                $existingAdminRole = Role::where('name', 'Admin')
                    ->where('id', '!=', $oldAdminRole->id)
                    ->first();

                // Jika Superadmin dan Admin sudah sama-sama ada,
                // pindahkan seluruh user ke role Admin yang tersedia.
                if ($existingAdminRole) {
                    User::where('role_id', $oldAdminRole->id)
                        ->update(['role_id' => $existingAdminRole->id]);

                    $oldAdminRole->delete();

                    $adminRole = $existingAdminRole;
                } else {
                    $oldAdminRole->update([
                        'name' => 'Admin',
                        'description' => 'Administrator sistem dengan akses penuh.',
                    ]);

                    $adminRole = $oldAdminRole;
                }
            } else {
                $adminRole = Role::firstOrCreate(
                    ['name' => 'Admin'],
                    ['description' => 'Administrator sistem dengan akses penuh.']
                );
            }

            $roles = [
                'User' => 'Petugas penginputan penilaian armada.',
                'Manager' => 'Pemantau hasil analisis dan laporan.',
                'Kepala Cabang' => 'Pemantau armada dan laporan sesuai cabang.',
            ];

            $roleModels = [
                'Admin' => $adminRole,
            ];

            foreach ($roles as $name => $description) {
                $roleModels[$name] = Role::firstOrCreate(
                    ['name' => $name],
                    ['description' => $description]
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 2. Cari Operator
            |--------------------------------------------------------------------------
            */

            $yutaka = Operator::whereIn('operator_name', [
                'PT Yutaka',
                'Yutaka',
            ])->first();

            $sbs = Operator::where(
                'operator_name',
                'PT Seduluran Suroboyo Bus'
            )->first();

            if (!$yutaka) {
                throw new RuntimeException(
                    'Operator Yutaka tidak ditemukan.'
                );
            }

            if (!$sbs) {
                throw new RuntimeException(
                    'Operator PT Seduluran Suroboyo Bus tidak ditemukan.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | 3. Buat Akun Admin
            |--------------------------------------------------------------------------
            */

            $admin = User::updateOrCreate(
                ['email' => 'superadmin@spksuroboyobus.com'],
                [
                    'name' => 'Admin',
                    'role_id' => $roleModels['Admin']->id,
                    'operator_id' => null,
                    'password' => Hash::make('Admin12345!'),
                    'status' => 'active',
                    'approved_by' => null,
                    'approved_at' => now(),
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | 4. Buat Akun User
            |--------------------------------------------------------------------------
            */

            User::updateOrCreate(
                ['email' => 'user@spksuroboyobus.com'],
                [
                    'name' => 'User Sistem',
                    'role_id' => $roleModels['User']->id,
                    'operator_id' => null,
                    'password' => Hash::make('User12345!'),
                    'status' => 'active',
                    'approved_by' => $admin->id,
                    'approved_at' => now(),
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | 5. Buat Manager Yutaka
            |--------------------------------------------------------------------------
            */

            User::updateOrCreate(
                ['email' => 'manager.yutaka@spksuroboyobus.com'],
                [
                    'name' => 'Manager Yutaka',
                    'role_id' => $roleModels['Manager']->id,
                    'operator_id' => $yutaka->id,
                    'password' => Hash::make('Manager12345!'),
                    'status' => 'active',
                    'approved_by' => $admin->id,
                    'approved_at' => now(),
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | 6. Buat Manager SBS
            |--------------------------------------------------------------------------
            */

            User::updateOrCreate(
                ['email' => 'manager.sbs@spksuroboyobus.com'],
                [
                    'name' => 'Manager SBS',
                    'role_id' => $roleModels['Manager']->id,
                    'operator_id' => $sbs->id,
                    'password' => Hash::make('Manager12345!'),
                    'status' => 'active',
                    'approved_by' => $admin->id,
                    'approved_at' => now(),
                ]
            );

            /*
            |--------------------------------------------------------------------------
            | 7. Buat Akun Kepala Cabang
            |--------------------------------------------------------------------------
            */

            User::updateOrCreate(
                ['email' => 'kepalacabang@spksuroboyobus.com'],
                [
                    'name' => 'Kepala Cabang',
                    'role_id' => $roleModels['Kepala Cabang']->id,
                    'operator_id' => null,
                    'password' => Hash::make('Kepala12345!'),
                    'status' => 'active',
                    'approved_by' => $admin->id,
                    'approved_at' => now(),
                ]
            );
        });

        $this->command->info('Role dan seluruh akun berhasil dibuat.');
    }
}
