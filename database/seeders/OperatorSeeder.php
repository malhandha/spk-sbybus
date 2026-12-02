<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Operator;

class OperatorSeeder extends Seeder
{
    public function run(): void
    {
        $operators = [
            [
                'operator_name' => 'Dinas Pengelolaan Transportasi Umum',
                'description' => 'Operator armada Suroboyo Bus pada rute R1.',
                'status' => 'active',
            ],
            [
                'operator_name' => 'Yutaka',
                'description' => 'Operator armada Suroboyo Bus pada rute R4.',
                'status' => 'active',
            ],
            [
                'operator_name' => 'PT Seduluran Suroboyo Bus',
                'description' => 'Operator armada Suroboyo Bus pada rute R2.',
                'status' => 'active',
            ],
        ];

        foreach ($operators as $operator) {
            Operator::updateOrCreate(
                ['operator_name' => $operator['operator_name']],
                $operator
            );
        }
    }
}
