<?php

namespace App\Services\SPK;

use InvalidArgumentException;

class TOPSISService
{
    public function calculate(
        array $matrix,
        array $weights,
        array $attributes
    ): array {
        if (empty($matrix) || empty($weights)) {
            throw new InvalidArgumentException(
                'Data alternatif dan bobot tidak boleh kosong.'
            );
        }

        $criteria = array_keys($weights);
        $alternatives = array_keys($matrix);

        // Validasi data
        foreach ($criteria as $criterion) {
            if (!isset($attributes[$criterion]) ||
                !in_array($attributes[$criterion], ['benefit', 'cost'])) {
                throw new InvalidArgumentException(
                    "Atribut kriteria {$criterion} tidak valid."
                );
            }
        }

        foreach ($matrix as $alternative => $values) {
            foreach ($criteria as $criterion) {
                if (!isset($values[$criterion]) ||
                    !is_numeric($values[$criterion]) ||
                    $values[$criterion] < 0) {
                    throw new InvalidArgumentException(
                        "Nilai {$alternative} pada {$criterion} tidak valid."
                    );
                }
            }
        }

        // 1. Normalisasi matriks keputusan
        $normalized = [];

        foreach ($criteria as $criterion) {
            $denominator = 0;

            foreach ($alternatives as $alternative) {
                $value = (float) $matrix[$alternative][$criterion];
                $denominator += pow($value, 2);
            }

            $denominator = sqrt($denominator);

            if ($denominator == 0) {
                throw new InvalidArgumentException(
                    "Semua nilai pada {$criterion} bernilai nol."
                );
            }

            foreach ($alternatives as $alternative) {
                $normalized[$alternative][$criterion] =
                    (float) $matrix[$alternative][$criterion]
                    / $denominator;
            }
        }

        // 2. Matriks normalisasi terbobot (Y_ij = R_ij * W_j)
        $weighted = [];

        foreach ($alternatives as $alternative) {
            foreach ($criteria as $criterion) {
                $weighted[$alternative][$criterion] =
                    $normalized[$alternative][$criterion]
                    * (float) $weights[$criterion];
            }
        }

        // 3. Solusi ideal positif dan negatif
        $positiveIdeal = [];
        $negativeIdeal = [];

        foreach ($criteria as $criterion) {
            $values = [];

            foreach ($alternatives as $alternative) {
                $values[] = $weighted[$alternative][$criterion];
            }

            if ($attributes[$criterion] === 'benefit') {
                $positiveIdeal[$criterion] = max($values);
                $negativeIdeal[$criterion] = min($values);
            } else {
                $positiveIdeal[$criterion] = min($values);
                $negativeIdeal[$criterion] = max($values);
            }
        }

        // 4. Menghitung jarak solusi ideal
        $distances = [];
        $distancePositive = [];
        $distanceNegative = [];
        $preferences = [];

        foreach ($alternatives as $alternative) {
            $positiveDistance = 0;
            $negativeDistance = 0;

            foreach ($criteria as $criterion) {
                $positiveDistance += pow(
                    $weighted[$alternative][$criterion]
                    - $positiveIdeal[$criterion],
                    2
                );

                $negativeDistance += pow(
                    $weighted[$alternative][$criterion]
                    - $negativeIdeal[$criterion],
                    2
                );
            }

            $dPositive = sqrt($positiveDistance);
            $dNegative = sqrt($negativeDistance);

            $totalDistance = $dPositive + $dNegative;

            $preference = $totalDistance > 0
                ? $dNegative / $totalDistance
                : 0;

            $distances[$alternative] = [
                'd_positive' => $dPositive,
                'd_negative' => $dNegative,
            ];

            $distancePositive[$alternative] = $dPositive;
            $distanceNegative[$alternative] = $dNegative;
            $preferences[$alternative] = $preference;
        }

        // 5. Mengurutkan ranking
        arsort($preferences);

        $ranking = [];
        $rank = 1;

        foreach ($preferences as $alternative => $preference) {
            $ranking[$alternative] = [
                'bus_id' => $alternative,
                'rank' => $rank,
                'ranking' => $rank,
                'preference_value' => $preference,
                'd_positive' => $distances[$alternative]['d_positive'],
                'd_negative' => $distances[$alternative]['d_negative'],
            ];
            $rank++;
        }

        return [
            'normalized' => $normalized,
            'normalized_matrix' => $normalized,
            'weighted' => $weighted,
            'weighted_matrix' => $weighted,
            'ideal_positive' => $positiveIdeal,
            'positive_ideal' => $positiveIdeal,
            'ideal_negative' => $negativeIdeal,
            'negative_ideal' => $negativeIdeal,
            'distance_positive' => $distancePositive,
            'distance_negative' => $distanceNegative,
            'distances' => $distances,
            'preference' => $preferences,
            'ranking' => $ranking,
        ];
    }
}