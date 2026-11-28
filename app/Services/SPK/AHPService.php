<?php

namespace App\Services\SPK;
use InvalidArgumentException;

class AHPService
{
    
    private array $randomIndex = [
        1 => 0.00,
        2 => 0.00,
        3 => 0.58,
        4 => 0.90,
        5 => 1.12,
        6 => 1.24,
        7 => 1.32,
        8 => 1.41,
        9 => 1.45,
        10 => 1.49,
        11 => 1.51,
        12 => 1.48,
        13 => 1.56,
        14 => 1.57,
        15 => 1.59,
    ];

    public function calculateWeights(array $matrix): array
    {
        $criteria = array_keys($matrix);
        $n = count($criteria);

        if ($n === 0 || $n > 15) {
            throw new InvalidArgumentException(
                'Jumlah kriteria harus antara 1 sampai 15.'
            );
        }

        // Validasi matriks
        foreach ($criteria as $row) {
            if (!isset($matrix[$row]) ||
                count($matrix[$row]) !== $n) {
                throw new InvalidArgumentException(
                    'Matriks AHP harus berbentuk persegi.'
                );
            }

            foreach ($criteria as $column) {
                $value = $matrix[$row][$column] ?? null;

                if (!is_numeric($value) || $value <= 0) {
                    throw new InvalidArgumentException(
                        'Nilai perbandingan harus berupa angka positif.'
                    );
                }

                // Diagonal harus bernilai 1
                if ($row === $column && abs($value - 1) > 0.000001) {
                    throw new InvalidArgumentException(
                        'Nilai diagonal matriks harus 1.'
                    );
                }

                // Nilai harus saling resiprokal
                if (abs(
                    (float) $value *
                    (float) $matrix[$column][$row] - 1
                ) > 0.0001) {
                    throw new InvalidArgumentException(
                        'Matriks perbandingan tidak resiprokal.'
                    );
                }
            }
        }

        // Menghitung geometric mean setiap baris
        $geometricMeans = [];

        foreach ($criteria as $row) {
            $product = 1;

            foreach ($criteria as $column) {
                $product *= (float) $matrix[$row][$column];
            }

            $geometricMeans[$row] = pow($product, 1 / $n);
        }

        // Normalisasi menjadi bobot prioritas
        $total = array_sum($geometricMeans);
        $weights = [];

        foreach ($criteria as $criterion) {
            $weights[$criterion] =
                $geometricMeans[$criterion] / $total;
        }

        // Menghitung lambda max
        $lambdaValues = [];

        foreach ($criteria as $row) {
            $weightedSum = 0;

            foreach ($criteria as $column) {
                $weightedSum +=
                    (float) $matrix[$row][$column] *
                    $weights[$column];
            }

            $lambdaValues[] =
                $weightedSum / $weights[$row];
        }

        $lambdaMax = array_sum($lambdaValues) / $n;

        // Menghitung CI dan CR
        $ci = $n > 1
            ? ($lambdaMax - $n) / ($n - 1)
            : 0;

        $ri = $this->randomIndex[$n];

        $cr = $ri > 0 ? $ci / $ri : 0;

        return [
            'criteria' => $criteria,
            'weights' => $weights,
            'lambda_max' => $lambdaMax,
            'ci' => $ci,
            'ri' => $ri,
            'cr' => $cr,
            'is_consistent' => $cr <= 0.10,
            'diagnostics' => $this->diagnoseInconsistency($matrix),
        ];
    }

public function diagnoseInconsistency(array $matrix): array
{
    $criteria = array_keys($matrix);
    $n = count($criteria);
    $diagnostics = [];

    // Memeriksa setiap kombinasi tiga kriteria
    for ($i = 0; $i < $n; $i++) {
        for ($j = $i + 1; $j < $n; $j++) {
            for ($k = $j + 1; $k < $n; $k++) {

                $a = $criteria[$i];
                $b = $criteria[$j];
                $c = $criteria[$k];

                $ab = (float) $matrix[$a][$b];
                $bc = (float) $matrix[$b][$c];
                $ac = (float) $matrix[$a][$c];

                $expected = $ab * $bc;

                // Semakin besar nilainya, semakin besar
                // ketidaksesuaian hubungan ketiga kriteria.
                $deviation = abs(log($expected / $ac));

                $diagnostics[] = [
                    'criteria' => [$a, $b, $c],
                    'comparison_values' => [
                        "{$a}-{$b}" => $ab,
                        "{$b}-{$c}" => $bc,
                        "{$a}-{$c}" => $ac,
                    ],
                    'expected_value' => $expected,
                    'actual_value' => $ac,
                    'deviation' => $deviation,
                ];
            }
        }
    }

    // Urutkan dari ketidaksesuaian terbesar
    usort(
        $diagnostics,
        fn ($a, $b) => $b['deviation'] <=> $a['deviation']
    );

    return $diagnostics;
}

}
