<?php

namespace App\Services\SPK;

use InvalidArgumentException;

class SPKCalculationService
{
    public function __construct(
        protected AHPService $ahpService,
        protected TOPSISService $topsisService
    ) {}

    public function calculate(array $data): array
    {
        // 1. Perhitungan AHP
        $ahpResult = $this->ahpService->calculateWeights(
            $data['ahp_matrix']
        );

        // 2. Validasi CR
        if (!$ahpResult['is_consistent']) {
            throw new InvalidArgumentException(
                'Matriks AHP tidak konsisten. Nilai CR: ' .
                round($ahpResult['cr'], 4)
            );
        }

        // 3. Perhitungan TOPSIS
        $topsisResult = $this->topsisService->calculate(
            $data['decision_matrix'],
            $ahpResult['weights'],
            $data['attributes']
        );

        // 4. Mengembalikan hasil
        return [
            'ahp' => $ahpResult,
            'topsis' => $topsisResult,
            'calculated_at' => now(),
        ];
    }
}
