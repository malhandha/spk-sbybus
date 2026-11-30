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
use App\Models\TopsisDetail;
use App\Models\TopsisDistance;
use App\Models\TopsisIdealSolution;
use App\Models\Criteria;
use App\Services\SPK\TOPSISService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;
use InvalidArgumentException;

class CalculationController extends Controller
{
    public function store(
        Request $request,
        AssessmentSession $session,
        TOPSISService $topsisService
    ) {
        $criteria = Criteria::where('is_active', true)
            ->orderBy('code')
            ->get();

        if ($criteria->isEmpty()) {
            return back()->with('error', 'Belum ada kriteria aktif.');
        }

        // Ambil profil AHP konsisten yang sesuai dengan sesi.
        $validated = $request->validate([
            'profile_id' => [
                'required',
                'integer',
                'exists:ahp_profiles,id',
            ],
        ]);
        
        $profile = AhpProfile::with('weights')
            ->where('id', $validated['profile_id'])
            ->where('operator_id', $session->operator_id)
            ->where('route_id', $session->route_id)
            ->where('vehicle_type', $session->vehicle_type)
            ->where('validation_status', 'consistent')
            ->first();
        
        if (!$profile) {
            return back()->with(
                'error',
                'Profil AHP yang dipilih tidak sesuai dengan sesi atau belum konsisten.'
            );
        }

        if (!$profile) {
            return back()->with(
                'error',
                'Profil AHP konsisten untuk operator, rute, dan jenis kendaraan sesi ini belum tersedia.'
            );
        }

        $weights = $profile->weights->keyBy('criterion_id');

        if ($weights->count() !== $criteria->count()) {
            return back()->with(
                'error',
                'Jumlah bobot AHP tidak sesuai dengan jumlah kriteria aktif. Periksa kembali profil AHP.'
            );
        }

        foreach ($criteria as $criterion) {
            if (!$weights->has($criterion->id)) {
                return back()->with(
                    'error',
                    "Bobot AHP untuk {$criterion->code} belum tersedia."
                );
            }
        }

        // Ambil alternatif bus yang termasuk dalam sesi.
        $buses = Bus::where('operator_id', $session->operator_id)
            ->where('route_id', $session->route_id)
            ->where('vehicle_type', $session->vehicle_type)
            ->where('status', 'active')
            ->orderBy('bus_code')
            ->get();

        if ($buses->isEmpty()) {
            return back()->with('error', 'Tidak ada bus aktif untuk dihitung.');
        }

        $assessments = BusAssessment::where('session_id', $session->id)
            ->whereIn('bus_id', $buses->pluck('id'))
            ->whereIn('criterion_id', $criteria->pluck('id'))
            ->get()
            ->keyBy(fn ($item) => $item->bus_id . '_' . $item->criterion_id);

        // Pastikan setiap bus memiliki nilai untuk semua kriteria.
        $missing = [];

        foreach ($buses as $bus) {
            foreach ($criteria as $criterion) {
                $key = $bus->id . '_' . $criterion->id;

                if (!$assessments->has($key)) {
                    $missing[] = "{$bus->bus_code} - {$criterion->code}";
                }
            }
        }

        if (!empty($missing)) {
            return back()->with(
                'error',
                'Penilaian belum lengkap: ' . implode(', ', array_slice($missing, 0, 10)) .
                (count($missing) > 10 ? ' dan lainnya.' : '.')
            );
        }

        // Matriks keputusan menggunakan ID kriteria sebagai key.
        $matrix = [];

        foreach ($buses as $bus) {
            foreach ($criteria as $criterion) {
                $key = $bus->id . '_' . $criterion->id;

                $matrix[$bus->id][$criterion->id] =
                    (float) $assessments[$key]->score;
            }
        }

        $weightValues = [];
        $attributes = [];

        foreach ($criteria as $criterion) {
            $weightValues[$criterion->id] =
                (float) $weights[$criterion->id]->weight;

            $attributes[$criterion->id] = $criterion->attribute;
        }

        try {
            $result = $topsisService->calculate(
                $matrix,
                $weightValues,
                $attributes
            );
        } catch (InvalidArgumentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        // Simpan seluruh hasil dalam satu transaksi.
        $run = DB::transaction(function () use (
            $session,
            $profile,
            $criteria,
            $buses,
            $matrix,
            $weightValues,
            $result
        ) {
            $run = CalculationRun::create([
                'operator_id' => $session->operator_id,
                'route_id' => $session->route_id,
                'profile_id' => $profile->id,
                'session_id' => $session->id,
                'calculated_by' => Auth::id(),
                'vehicle_type' => $session->vehicle_type,
                'consistency_ratio' => $profile->consistency_ratio,
                'calculation_status' => 'completed',
                'calculated_at' => now(),
            ]);

            // Snapshot kriteria dan bobot AHP.
            foreach ($criteria as $criterion) {
                CalculationCriteriaSnapshot::create([
                    'calculation_run_id' => $run->id,
                    'criterion_id' => $criterion->id,
                    'criterion_code' => $criterion->code,
                    'criterion_name' => $criterion->criterion_name,
                    'attribute' => $criterion->attribute,
                    'weight' => $weightValues[$criterion->id],
                ]);
            }

            // Simpan solusi ideal positif dan negatif.
            foreach ($criteria as $criterion) {
                CalculationIdealSolution:
                TopsisIdealSolution::create([
                    'calculation_run_id' => $run->id,
                    'criterion_id' => $criterion->id,
                    'positive_ideal' => $result['positive_ideal'][$criterion->id],
                    'negative_ideal' => $result['negative_ideal'][$criterion->id],
                ]);
            }

            // Simpan detail normalisasi setiap bus dan kriteria.
            foreach ($buses as $bus) {
                foreach ($criteria as $criterion) {
                    TopsisDetail::create([
                        'calculation_run_id' => $run->id,
                        'bus_id' => $bus->id,
                        'criterion_id' => $criterion->id,
                        'raw_score' => $matrix[$bus->id][$criterion->id],
                        'normalized_value' => $result['normalized_matrix'][$bus->id][$criterion->id],
                        'weighted_value' => $result['weighted_matrix'][$bus->id][$criterion->id],
                    ]);
                }
            }

            // Simpan jarak dan hasil ranking.
            foreach ($result['ranking'] as $busId => $ranking) {
                $bus = $buses->firstWhere('id', $busId);

                TopsisDistance::create([
                    'calculation_run_id' => $run->id,
                    'bus_id' => $busId,
                    'distance_positive' => $ranking['d_positive'],
                    'distance_negative' => $ranking['d_negative'],
                    'preference_value' => $ranking['preference_value'],
                ]);

                CalculationResult::create([
                    'calculation_run_id' => $run->id,
                    'bus_id' => $busId,
                    'bus_code_snapshot' => $bus->bus_code,
                    'preference_value' => $ranking['preference_value'],
                    'ranking' => $ranking['rank'],
                    'maintenance_category' => null,
                ]);
            }

            return $run;
        });

        return redirect()
            ->route('superadmin.assessments.results.show', [$session, $run])
            ->with('success', 'Perhitungan TOPSIS berhasil disimpan.');
    }

    public function show(
        AssessmentSession $session,
        CalculationRun $run
    ) {
        abort_unless($run->session_id == $session->id, 404);

        $run->load([
            'profile',
            'calculatedBy',
            'results.bus',
            'criteriaSnapshots',
            'topsisDetails.criterion',
            'topsisDistances',
            'topsisIdealSolutions.criterion',
        ]);

        $results = $run->results->sortBy('ranking')->values();

        return view('superadmin.calculations.show', compact(
            'session',
            'run',
            'results'
        ));
    }
}
