<?php

namespace App\Services\SPK;

use InvalidArgumentException;

class AHPService
{
    /**
     * Tabel Random Index (RI) Saaty untuk ukuran matriks 1 sampai 10.
     */
    private const RANDOM_INDEX = [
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
    ];

    /**
     * Menghitung bobot prioritas kriteria menggunakan metode Normalisasi Kolom
     * dan Rata-rata Baris (Arithmetic Mean), serta menguji konsistensi (CR).
     */
    public function calculateWeights(array $matrix): array
    {
        $codes = array_keys($matrix);
        $n = count($codes);

        if ($n < 2) {
            throw new InvalidArgumentException('Minimal diperlukan 2 kriteria untuk perhitungan AHP.');
        }

        // 1. Hitung jumlah total setiap kolom
        $columnSums = [];
        foreach ($codes as $colCode) {
            $sum = 0.0;
            foreach ($codes as $rowCode) {
                $val = (float) ($matrix[$rowCode][$colCode] ?? 0);
                if ($val <= 0) {
                    throw new InvalidArgumentException("Nilai matriks pada [$rowCode][$colCode] harus lebih dari 0.");
                }
                $sum += $val;
            }
            $columnSums[$colCode] = $sum;
        }

        // 2. Normalisasi matriks (nilai sel dibagi jumlah total kolomnya)
        $normalizedMatrix = [];
        $rowSums = [];
        $weights = [];
        $geometricMeans = [];

        foreach ($codes as $rowCode) {
            $rowTotal = 0.0;
            $product = 1.0;

            foreach ($codes as $colCode) {
                $val = (float) $matrix[$rowCode][$colCode];
                $norm = $val / $columnSums[$colCode];

                $normalizedMatrix[$rowCode][$colCode] = $norm;
                $rowTotal += $norm;
                $product *= $val;
            }

            $rowSums[$rowCode] = $rowTotal;
            // Bobot prioritas = rata-rata baris matriks ternormalisasi (sama dengan Excel)
            $weights[$rowCode] = $rowTotal / $n;
            $geometricMeans[$rowCode] = pow($product, 1 / $n);
        }

        // 3. Uji Konsistensi: Hitung Weighted Sum Vector (WSV) dan Consistency Vector (CV)
        $weightedSums = [];
        $consistencyVectors = [];
        $lambdaMaxSum = 0.0;

        foreach ($codes as $rowCode) {
            $wsv = 0.0;
            foreach ($codes as $colCode) {
                $wsv += (float) $matrix[$rowCode][$colCode] * $weights[$colCode];
            }

            $weightedSums[$rowCode] = $wsv;
            $cv = $weights[$rowCode] > 0 ? ($wsv / $weights[$rowCode]) : 0.0;
            $consistencyVectors[$rowCode] = $cv;
            $lambdaMaxSum += $cv;
        }

        $lambdaMax = $lambdaMaxSum / $n;
        $ci = ($n > 1) ? (($lambdaMax - $n) / ($n - 1)) : 0.0;
        $ri = self::RANDOM_INDEX[$n] ?? 1.49;
        $cr = ($ri > 0) ? ($ci / $ri) : 0.0;
        $isConsistent = $cr <= 0.10;

        // 4. Diagnosis Ketidakkonsistenan (membandingkan input a_ij dengan rasio bobot w_i / w_j)
        $diagnostics = [];
        if (!$isConsistent) {
            for ($i = 0; $i < $n; $i++) {
                for ($j = $i + 1; $j < $n; $j++) {
                    $codeA = $codes[$i];
                    $codeB = $codes[$j];
                    $inputVal = (float) $matrix[$codeA][$codeB];
                    $idealRatio = $weights[$codeB] > 0 ? ($weights[$codeA] / $weights[$codeB]) : 0.0;
                    $deviation = abs($inputVal - $idealRatio);

                    if ($deviation > 0.5) {
                        $diagnostics[] = [
                            'pair' => "$codeA vs $codeB",
                            'criterion_a' => $codeA,
                            'criterion_b' => $codeB,
                            'input_value' => $inputVal,
                            'ideal_ratio' => $idealRatio,
                            'deviation' => $deviation,
                            'suggestion' => 'Sesuaikan nilai perbandingan mendekati ' . number_format($idealRatio, 2),
                        ];
                    }
                }
            }

            usort($diagnostics, fn ($a, $b) => $b['deviation'] <=> $a['deviation']);
        }

        return [
            'column_sums' => $columnSums,
            'normalized_matrix' => $normalizedMatrix,
            'row_sums' => $rowSums,
            'geometric_means' => $geometricMeans,
            'weights' => $weights,
            'weighted_sums' => $weightedSums,
            'consistency_vectors' => $consistencyVectors,
            'lambda_max' => $lambdaMax,
            'ci' => $ci,
            'ri' => $ri,
            'cr' => $cr,
            'is_consistent' => $isConsistent,
            'diagnostics' => $diagnostics,
        ];
    }
}