<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AssessmentSessionSeeder extends Seeder
{
    public function run(): void
    {
        $user = DB::table('users')
            ->where('email', 'superadmin@spksuroboyobus.com')
            ->first();

        if (!$user) {
            throw new RuntimeException(
                'User Superadmin tidak ditemukan.'
            );
        }

        foreach (SuroboyoBusSeedData::groups() as $group) {
            $operator = DB::table('operators')
                ->where('operator_name', $group['operator'])
                ->first();

            $route = DB::table('routes')
                ->where('route_code', $group['route'])
                ->first();

            if (!$operator || !$route) {
                throw new RuntimeException(
                    "Operator atau rute tidak ditemukan untuk {$group['operator']} - {$group['route']}."
                );
            }

            $assessmentName = 'Penilaian Armada '
                . $group['route'] . ' - ' . $group['vehicle_type'];

            $identity = [
                'operator_id' => $operator->id,
                'route_id' => $route->id,
                'vehicle_type' => $group['vehicle_type'],
                'assessment_name' => $assessmentName,
            ];

            $existing = DB::table('assessment_sessions')
                ->where($identity)
                ->first();

            $data = [
                'user_id' => $user->id,
                'notes' => 'Data penilaian penelitian SPK Suroboyo Bus.',
                'updated_at' => now(),
            ];

            if ($existing) {
                DB::table('assessment_sessions')
                    ->where('id', $existing->id)
                    ->update($data);
            } else {
                DB::table('assessment_sessions')->insert(
                    array_merge(
                        $identity,
                        $data,
                        [
                            'assessed_at' => now(),
                            'created_at' => now(),
                        ]
                    )
                );
            }
        }

        $this->command->info(
            'Berhasil memproses 3 sesi penilaian.'
        );
    }
}
