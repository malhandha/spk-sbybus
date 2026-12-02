<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BusAssessmentSeeder extends Seeder
{
    public function run(): void
    {
        $criteria = DB::table('criteria')
            ->whereIn('code', ['C1', 'C2', 'C3', 'C4', 'C5'])
            ->pluck('id', 'code');

        if ($criteria->count() !== 5) {
            throw new RuntimeException(
                'Kriteria C1 sampai C5 belum lengkap.'
            );
        }

        $total = 0;

        foreach (SuroboyoBusSeedData::groups() as $group) {
            $operator = DB::table('operators')
                ->where('operator_name', $group['operator'])
                ->first();

            $route = DB::table('routes')
                ->where('route_code', $group['route'])
                ->first();

            if (!$operator || !$route) {
                throw new RuntimeException(
                    "Operator atau rute tidak ditemukan untuk {$group['operator']}."
                );
            }

            $assessmentName = 'Penilaian Armada '
                . $group['route'] . ' - ' . $group['vehicle_type'];

            $session = DB::table('assessment_sessions')
                ->where('operator_id', $operator->id)
                ->where('route_id', $route->id)
                ->where('vehicle_type', $group['vehicle_type'])
                ->where('assessment_name', $assessmentName)
                ->first();

            if (!$session) {
                throw new RuntimeException(
                    "Sesi {$assessmentName} tidak ditemukan. Jalankan AssessmentSessionSeeder terlebih dahulu."
                );
            }

            foreach ($group['buses'] as $busData) {
                $bus = DB::table('buses')
                    ->where('bus_code', $busData[0])
                    ->first();

                if (!$bus) {
                    throw new RuntimeException(
                        "Bus {$busData[0]} tidak ditemukan."
                    );
                }

                if (
                    (int) $bus->operator_id !== (int) $operator->id ||
                    (int) $bus->route_id !== (int) $route->id ||
                    $bus->vehicle_type !== $group['vehicle_type']
                ) {
                    throw new RuntimeException(
                        "Identitas bus {$busData[0]} tidak sesuai kelompok penilaiannya."
                    );
                }

                $scores = [
                    'C1' => $busData[1],
                    'C2' => $busData[2],
                    'C3' => $busData[3],
                    'C4' => $busData[4],
                    'C5' => $busData[5],
                ];

                foreach ($scores as $code => $score) {
                    $identity = [
                        'session_id' => $session->id,
                        'bus_id' => $bus->id,
                        'criterion_id' => $criteria[$code],
                    ];

                    $existing = DB::table('bus_assessments')
                        ->where($identity)
                        ->first();

                    $data = [
                        'score' => $score,
                        'notes' => null,
                        'updated_at' => now(),
                    ];

                    if ($existing) {
                        DB::table('bus_assessments')
                            ->where('id', $existing->id)
                            ->update($data);
                    } else {
                        DB::table('bus_assessments')->insert(
                            array_merge(
                                $identity,
                                $data,
                                ['created_at' => now()]
                            )
                        );
                    }

                    $total++;
                }
            }
        }

        $this->command->info(
            "Berhasil memproses {$total} nilai penilaian."
        );
    }
}
