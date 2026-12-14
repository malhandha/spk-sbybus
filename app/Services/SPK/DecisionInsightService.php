<?php

namespace App\Services\SPK;

class DecisionInsightService
{
    /**
     * Menghasilkan rekomendasi keputusan dalam bahasa manusia yang dinamis
     * berdasarkan daftar hasil ranking TOPSIS dan snapshot kriteria.
     *
     * @param iterable $results Koleksi CalculationResult (memuat relasi 'bus')
     * @param iterable $criteriaSnapshots Koleksi CalculationCriteriaSnapshot
     * @param iterable $topsisDetails Koleksi TopsisDetail (opsional, untuk menyorot kriteria pemicu)
     * @return array
     */
    public function generateInsights($results, $criteriaSnapshots = [], $topsisDetails = []): array
    {
        $rankedList = collect($results)
            ->sortBy(fn ($item) => (int) ($item->ranking ?? $item->rank ?? 0))
            ->values();

        $totalUnits = $rankedList->count();

        if ($totalUnits === 0) {
            return [
                'executive_summary' => 'Belum tersedia hasil pemeringkatan untuk dianalisis.',
                'items' => [],
            ];
        }

        // Cari kriteria dengan bobot AHP tertinggi
        $topCriterion = collect($criteriaSnapshots)->sortByDesc('weight')->first();
        $topCriterionLabel = $topCriterion
            ? "{$topCriterion->criterion_name} (" . number_format((float) $topCriterion->weight * 100, 1) . "%)"
            : 'bobot kriteria utama';

        // Kelompokkan detail terbobot per bus untuk mengetahui faktor pemicu dominan tiap bus
        $detailsByBus = collect($topsisDetails)->groupBy('bus_id');

        $items = [];
        foreach ($rankedList as $item) {
            $rank = (int) ($item->ranking ?? $item->rank ?? 0);
            $busCode = $item->bus->bus_code ?? ('Bus #' . $item->bus_id);
            $score = (float) $item->preference_value;
            $scoreText = number_format($score, 4);

            // Cari 1-2 kriteria dengan kontribusi skor terbobot tertinggi pada bus ini
            $busDetails = $detailsByBus->get($item->bus_id, collect())
                ->sortByDesc('weighted_value')
                ->take(2);

            $triggerNames = $busDetails->map(function ($d) {
                return $d->criterion->criterion_name ?? $d->criterion_code ?? null;
            })->filter()->values()->all();

            $triggerPhrase = count($triggerNames) > 0
                ? ' terutama dipicu oleh faktor ' . implode(' dan ', $triggerNames)
                : '';

            // Tentukan kategori urgensi & kalimat aksi dinamis
            if ($rank === 1) {
                $urgency = 'Prioritas Tertinggi (Segera)';
                $badge = 'danger';
                $action = "{$busCode} direkomendasikan sebagai prioritas tertinggi untuk segera dilakukan perbaikan/maintenance (skor preferensi {$scoreText}){$triggerPhrase}.";
            } elseif ($rank <= max(2, (int) ceil($totalUnits * 0.25))) {
                $urgency = 'Prioritas Tinggi';
                $badge = 'warning';
                $action = "{$busCode} masuk dalam kelompok prioritas tinggi (Peringkat #{$rank}, skor {$scoreText}) dan perlu dijadwalkan perbaikan pada gelombang pemeliharaan berikutnya{$triggerPhrase}.";
            } elseif ($rank <= (int) ceil($totalUnits * 0.65)) {
                $urgency = 'Prioritas Menengah';
                $badge = 'info';
                $action = "{$busCode} berada pada tingkat urgensi menengah (Peringkat #{$rank}, skor {$scoreText}); disarankan dilakukan pengecekan berkala sambil memantau kondisi operasional.";
            } else {
                $urgency = 'Kondisi Relatif Baik';
                $badge = 'success';
                $action = "{$busCode} memiliki tingkat urgensi paling rendah (Peringkat #{$rank}, skor {$scoreText}) sehingga armada masih layak beroperasi normal dengan perawatan rutin terjadwal.";
            }

            $items[] = [
                'rank' => $rank,
                'bus_code' => $busCode,
                'score' => $score,
                'urgency' => $urgency,
                'badge' => $badge,
                'sentence' => $action,
            ];
        }

        $first = $items[0];
        $second = $items[1] ?? null;

        $executiveSummary = "Berdasarkan evaluasi terhadap {$totalUnits} unit armada dengan faktor penentu utama pada {$topCriterionLabel}, "
            . "unit {$first['bus_code']} menempati peringkat pertama (skor " . number_format($first['score'], 4) . ") sehingga wajib menjadi prioritas utama perbaikan.";

        if ($second) {
            $executiveSummary .= " Selanjutnya, unit {$second['bus_code']} berada di urutan kedua (skor " . number_format($second['score'], 4) . ") sebagai kandidat perbaikan tahap berikutnya.";
        }

        return [
            'executive_summary' => $executiveSummary,
            'items' => $items,
        ];
    }
}