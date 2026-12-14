<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AhpProfile;
use App\Models\AssessmentSession;
use App\Models\Bus;
use App\Models\BusAssessment;
use App\Models\CalculationCriteriaSnapshot;
use App\Models\CalculationResult;
use App\Models\CalculationRun;
use App\Models\Criteria;
use App\Models\TopsisDetail;
use App\Models\TopsisDistance;
use App\Models\TopsisIdealSolution;
use App\Models\UserRouteAccess;
use App\Services\SPK\DecisionInsightService;
use App\Services\SPK\TOPSISService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CalculationController extends Controller
{
    /**
     * Memastikan user non-admin hanya mengakses sesi milik operator/rutenya.
     */
    private function authorizeSessionAccess(AssessmentSession $session): void
    {
        $user = Auth::user();
        $roleName = strtolower(trim($user->role->name ?? ''));
        $isAdmin = in_array($roleName, ['superadmin', 'admin'], true);

        if ($isAdmin) {
            return;
        }

        if (!empty($user->operator_id) && (int) $session->operator_id !== (int) $user->operator_id) {
            abort(403, 'Anda tidak memiliki akses ke hasil perhitungan operator ini.');
        }

        $assignedRouteIds = UserRouteAccess::where('user_id', $user->id)->pluck('route_id');
        if ($assignedRouteIds->isNotEmpty() && !$assignedRouteIds->contains((int) $session->route_id)) {
            abort(403, 'Anda tidak memiliki akses ke hasil perhitungan rute ini.');
        }
    }

    /**
     * Menjalankan perhitungan TOPSIS untuk sebuah sesi penilaian
     * dan menyimpan seluruh rekam jejak perhitungannya.
     */
    public function store(
        Request $request,
        AssessmentSession $session,
        TOPSISService $topsisService
    ) {
        $this->authorizeSessionAccess($session);

        $validated = $request->validate([
            'ahp_profile_id' => ['required', 'exists:ahp_profiles,id'],
        ]);

        $ahpProfile = AhpProfile::with('weights.criterion')
            ->findOrFail($validated['ahp_profile_id']);

        if ($ahpProfile->validation_status !== 'consistent' || $ahpProfile->weights->isEmpty()) {
            return back()->with(
                'error',
                'Profil AHP yang dipilih belum konsisten (CR > 0,10) atau belum memiliki bobot valid.'
            );
        }

        if (
            (int) $ahpProfile->operator_id !== (int) $session->operator_id ||
            (int) $ahpProfile->route_id !== (int) $session->route_id ||
            $ahpProfile->vehicle_type !== $session->vehicle_type
        ) {
            return back()->with(
                'error',
                'Profil AHP harus sesuai dengan operator, rute, dan jenis kendaraan pada sesi penilaian.'
            );
        }

        $criteria = Criteria::where('is_active', true)
            ->whereIn('code', ['C1', 'C2', 'C3', 'C4', 'C5'])
            ->orderBy('code')
            ->get();

        $assessedBusIds = BusAssessment::where('session_id', $session->id)
            ->distinct()
            ->pluck('bus_id');

        $buses = Bus::whereIn('id', $assessedBusIds)
            ->where('status', 'active')
            ->orderBy('bus_code')
            ->get();

        if ($buses->count() < 2) {
            return back()->with(
                'error',
                'Minimal diperlukan 2 unit bus yang sudah dinilai untuk menjalankan pemeringkatan TOPSIS.'
            );
        }

        $assessments = BusAssessment::where('session_id', $session->id)
            ->get()
            ->keyBy(fn($item) => $item->bus_id . '_' . $item->criterion_id);

        $decisionMatrix = [];
        foreach ($buses as $bus) {
            foreach ($criteria as $criterion) {
                $key = $bus->id . '_' . $criterion->id;
                if (!$assessments->has($key)) {
                    return back()->with(
                        'error',
                        "Nilai untuk bus {$bus->bus_code} pada kriteria {$criterion->code} belum diisi."
                    );
                }
                $decisionMatrix[$bus->id][$criterion->id] = (float) $assessments[$key]->score;
            }
        }

        $weightsByCriterionId = $ahpProfile->weights->keyBy('criterion_id');
        $weights = [];
        $attributes = [];

        foreach ($criteria as $criterion) {
            if (!$weightsByCriterionId->has($criterion->id)) {
                return back()->with(
                    'error',
                    "Bobot AHP untuk kriteria {$criterion->code} tidak ditemukan."
                );
            }
            $weights[$criterion->id] = (float) $weightsByCriterionId[$criterion->id]->weight;
            $attributes[$criterion->id] = $criterion->attribute;
        }

        $topsisResult = $topsisService->calculate($decisionMatrix, $weights, $attributes);

        $run = DB::transaction(function () use (
            $session,
            $ahpProfile,
            $criteria,
            $buses,
            $decisionMatrix,
            $weights,
            $topsisResult
        ) {
            $run = CalculationRun::create([
                'operator_id' => $session->operator_id,
                'route_id' => $session->route_id,
                'profile_id' => $ahpProfile->id,
                'session_id' => $session->id,
                'calculated_by' => Auth::id(),
                'vehicle_type' => $session->vehicle_type,
                'consistency_ratio' => $ahpProfile->consistency_ratio,
                'calculation_status' => 'completed',
                'calculated_at' => now(),
            ]);

            // 1. Snapshot bobot kriteria AHP yang digunakan
            foreach ($criteria as $criterion) {
                CalculationCriteriaSnapshot::create([
                    'calculation_run_id' => $run->id,
                    'criterion_id' => $criterion->id,
                    'criterion_code' => $criterion->code,
                    'criterion_name' => $criterion->criterion_name,
                    'attribute' => $criterion->attribute,
                    'weight' => $weights[$criterion->id],
                ]);
            }

            // 2. Detail matriks keputusan, normalisasi (R), dan matriks terbobot (Y)
            foreach ($buses as $bus) {
                foreach ($criteria as $criterion) {
                    TopsisDetail::create([
                        'calculation_run_id' => $run->id,
                        'bus_id' => $bus->id,
                        'criterion_id' => $criterion->id,
                        'raw_score' => $decisionMatrix[$bus->id][$criterion->id],
                        'normalized_value' => $topsisResult['normalized'][$bus->id][$criterion->id],
                        'weighted_value' => $topsisResult['weighted'][$bus->id][$criterion->id],
                    ]);
                }
            }

            // 3. Solusi Ideal Positif (A+) dan Negatif (A-)
            foreach ($criteria as $criterion) {
                TopsisIdealSolution::create([
                    'calculation_run_id' => $run->id,
                    'criterion_id' => $criterion->id,
                    'positive_ideal' => $topsisResult['ideal_positive'][$criterion->id],
                    'negative_ideal' => $topsisResult['ideal_negative'][$criterion->id],
                ]);
            }

            // 4. Jarak Euclidean (D+, D-) dan Nilai Preferensi (Vi)
            foreach ($buses as $bus) {
                TopsisDistance::create([
                    'calculation_run_id' => $run->id,
                    'bus_id' => $bus->id,
                    'distance_positive' => $topsisResult['distance_positive'][$bus->id],
                    'distance_negative' => $topsisResult['distance_negative'][$bus->id],
                    'preference_value' => $topsisResult['preference'][$bus->id],
                ]);
            }

            // 5. Hasil Ranking Akhir (menggunakan kolom 'ranking')
            // 5. Hasil Ranking Akhir (menyertakan bus_code_snapshot)
            $busesById = $buses->keyBy('id');

            foreach ($topsisResult['ranking'] as $item) {
                $busModel = $busesById->get($item['bus_id']);

                CalculationResult::create([
                    'calculation_run_id' => $run->id,
                    'bus_id' => $item['bus_id'],
                    'bus_code_snapshot' => $busModel?->bus_code ?? ('BUS-' . $item['bus_id']),
                    'preference_value' => $item['preference_value'],
                    'ranking' => $item['ranking'] ?? $item['rank'],
                ]);
            }

            return $run;
        });

        return redirect()
            ->route('superadmin.assessments.results.show', [$session, $run])
            ->with('success', 'Perhitungan prioritas pemeliharaan TOPSIS berhasil dijalankan.');
    }

    /**
     * Menampilkan seluruh tahapan perhitungan TOPSIS, hasil ranking,
     * dan insight keputusan dinamis pada view superadmin.assessments.show.
     */
    public function show(
        AssessmentSession $session,
        CalculationRun $run,
        DecisionInsightService $insightService
    ) {
        $this->authorizeSessionAccess($session);

        abort_if((int) $run->session_id !== (int) $session->id, 404);

        $session->load(['operator', 'route', 'user', 'calculationRuns']);

        $run->load([
            'profile',
            'calculatedBy',
            'criteriaSnapshots' => fn($q) => $q->orderBy('criterion_code'),
            'topsisDetails.bus.vehicleModel',
            'topsisDetails.criterion',
            'topsisIdealSolutions.criterion',
            'topsisDistances.bus.vehicleModel',
            'results' => fn($q) => $q->orderBy('ranking'),
            'results.bus.vehicleModel',
        ]);

        $criteria = $run->criteriaSnapshots;

        $buses = $run->results
            ->map(fn($res) => $res->bus)
            ->filter()
            ->sortBy('bus_code')
            ->values();

        $detailsMap = $run->topsisDetails->keyBy(
            fn($d) => $d->bus_id . '_' . $d->criterion_id
        );

        $idealMap = $run->topsisIdealSolutions->keyBy('criterion_id');
        $distancesMap = $run->topsisDistances->keyBy('bus_id');

        $insights = $insightService->generateInsights(
            $run->results,
            $run->criteriaSnapshots,
            $run->topsisDetails
        );

        return view('superadmin.assessments.show', compact(
            'session',
            'run',
            'criteria',
            'buses',
            'detailsMap',
            'idealMap',
            'distancesMap',
            'insights'
        ));
    }
}
