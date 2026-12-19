<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Criteria;

class CriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $criterias = [
            [
                'code' => 'C1',
                'criterion_name' => 'Kedekatan Interval Maintenance',
                'attribute' => 'benefit',
                'input_type' => 'number',
                'description' => 'Mengukur tingkat kedekatan bus terhadap jadwal maintenance. Semakin tinggi skor berarti semakin mendesak untuk dilakukan maintenance.',
                'scale_min' => null,
                'scale_max' => null,
                'scale_labels' => null,
                'is_active' => true,
            ],
            [
                'code' => 'C2',
                'criterion_name' => 'Frekuensi Kerusakan',
                'attribute' => 'benefit',
                'input_type' => 'number',
                'description' => 'Mengukur jumlah kejadian kerusakan pada bus. Semakin tinggi frekuensi kerusakan, semakin tinggi prioritas maintenance.',
                'scale_min' => null,
                'scale_max' => null,
                'scale_labels' => null,
                'is_active' => true,
            ],
            [
                'code' => 'C3',
                'criterion_name' => 'Tingkat Keparahan Kerusakan',
                'attribute' => 'benefit',
                'input_type' => 'number',
                'description' => 'Mengukur tingkat keparahan kerusakan yang dialami bus. Semakin tinggi tingkat keparahan, semakin tinggi prioritas maintenance.',
                'scale_min' => null,
                'scale_max' => null,
                'scale_labels' => null,
                'is_active' => true,
            ],
            [
                'code' => 'C4',
                'criterion_name' => 'Kondisi Komponen Kendaraan',
                'attribute' => 'cost',
                'input_type' => 'scale',
                'description' => 'Mengukur tingkat penurunan kondisi komponen kendaraan. Semakin buruk kondisi komponen, semakin tinggi prioritas maintenance. Dan nilainya semakin kecil',
                'scale_min' => '1',
                'scale_max' => '5',
                'scale_labels' => [
                    'Sangat Buruk',
                    'Buruk',
                    'Normal',
                    'Baik',
                    'Sangat Baik',
                ],
                'is_active' => true,
            ],
            [
                'code' => 'C5',
                'criterion_name' => 'Riwayat Kerusakan Berulang',
                'attribute' => 'benefit',
                'input_type' => 'number',
                'description' => 'Mengukur kejadian kerusakan berulang pada bus. Semakin sering kerusakan berulang, semakin tinggi prioritas maintenance.',
                'scale_min' => null,
                'scale_max' => null,
                'scale_labels' => null,
                'is_active' => true,
            ],
        ];

        foreach ($criterias as $criteria) {
            Criteria::updateOrCreate(
                ['code' => $criteria['code']],
                $criteria
            );
        }
    }
}
