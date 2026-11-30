<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AhpProfile;
use App\Models\AhpComparison;
use App\Models\AhpWeight;
use App\Models\Operator;
use App\Models\Route as BusRoute;
use App\Models\Criteria;
use App\Services\SPK\AHPService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AhpProfileController extends Controller
{
    /**
     * Matriks hasil penggabungan kedua vendor.
     * Hanya nilai segitiga atas yang disimpan.
     */
    private function defaultMatrix(): array
    {
        return [
            'C1_C2' => 4.243,
            'C1_C3' => 4.243,
            'C1_C4' => 5.196,
            'C1_C5' => 4.000,
            'C2_C3' => 1.732,
            'C2_C4' => 4.583,
            'C2_C5' => 1.155,
            'C3_C4' => 1.633,
            'C3_C5' => 1.414,
            'C4_C5' => 1.414,
        ];
    }

    public function index()
    {
        $profiles = AhpProfile::with(['operator', 'route'])
            ->withCount(['comparisons', 'weights'])
            ->latest()
            ->paginate(10);

        return view('superadmin.ahp.index', compact('profiles'));
    }

    public function create()
    {
        $operators = Operator::where('status', 'active')
            ->orderBy('operator_name')
            ->get();

        $routes = BusRoute::where('status', 'active')
            ->orderBy('route_code')
            ->get();

        return view('superadmin.ahp.create', compact(
            'operators',
            'routes'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'operator_id' => [
                'required',
                'exists:operators,id',
            ],
            'route_id' => [
                'required',
                'exists:routes,id',
            ],
            'vehicle_type' => [
                'required',
                'string',
                'max:255',
            ],
            'profile_name' => [
                'required',
                'string',
                'max:255',
            ],
        ]);

        $criteria = Criteria::where('is_active', true)
            ->orderBy('code')
            ->get();

        if ($criteria->count() < 2) {
            return back()
                ->withInput()
                ->with('error', 'Minimal harus ada dua kriteria aktif.');
        }

        $profile = DB::transaction(function () use (
            $validated,
            $criteria
        ) {
            $profile = AhpProfile::create([
                ...$validated,
                'validation_status' => 'draft',
                'consistency_ratio' => null,
                'validated_at' => null,
            ]);

            // Isi otomatis matriks awal untuk lima kriteria penelitian.
            $defaults = $this->defaultMatrix();
            $criteriaByCode = $criteria->keyBy('code');

            foreach ($defaults as $pair => $value) {
                [$codeA, $codeB] = explode('_', $pair);

                if (
                    !$criteriaByCode->has($codeA) ||
                    !$criteriaByCode->has($codeB)
                ) {
                    continue;
                }

                AhpComparison::create([
                    'profile_id' => $profile->id,
                    'criterion_a_id' => $criteriaByCode[$codeA]->id,
                    'criterion_b_id' => $criteriaByCode[$codeB]->id,
                    'comparison_value' => $value,
                ]);
            }

            return $profile;
        });

        return redirect()
            ->route('superadmin.ahp.comparisons', $profile)
            ->with('success', 'Profil AHP berhasil dibuat. Periksa matriks awal sebelum menghitung.');
    }

    public function show(AhpProfile $ahp)
    {
        $ahp->load([
            'operator',
            'route',
            'weights.criterion',
            'comparisons.criterionA',
            'comparisons.criterionB',
        ]);

        return view('superadmin.ahp.show', [
            'profile' => $ahp,
        ]);
    }

    public function edit(AhpProfile $ahp)
    {
        $operators = Operator::where('status', 'active')
            ->orderBy('operator_name')
            ->get();

        $routes = BusRoute::where('status', 'active')
            ->orderBy('route_code')
            ->get();

        return view('superadmin.ahp.edit', [
            'profile' => $ahp,
            'operators' => $operators,
            'routes' => $routes,
        ]);
    }

    public function update(Request $request, AhpProfile $ahp)
    {
        $validated = $request->validate([
            'operator_id' => 'required|exists:operators,id',
            'route_id' => 'required|exists:routes,id',
            'vehicle_type' => 'required|string|max:255',
            'profile_name' => 'required|string|max:255',
        ]);

        DB::transaction(function () use ($ahp, $validated) {
            $ahp->update([
                ...$validated,
                'validation_status' => 'draft',
                'consistency_ratio' => null,
                'validated_at' => null,
            ]);

            // Bobot lama tidak boleh dipakai setelah profil diubah.
            $ahp->weights()->delete();
        });

        return redirect()
            ->route('superadmin.ahp.comparisons', $ahp)
            ->with('success', 'Profil diperbarui. Silakan periksa matriks dan hitung ulang.');
    }

    public function destroy(AhpProfile $ahp)
    {
        if ($ahp->calculationRuns()->exists()) {
            return back()->with(
                'error',
                'Profil tidak dapat dihapus karena sudah digunakan dalam perhitungan.'
            );
        }

        $ahp->delete();

        return redirect()
            ->route('superadmin.ahp.index')
            ->with('success', 'Profil AHP berhasil dihapus.');
    }

    /**
     * Menampilkan matriks perbandingan.
     */
    public function comparisons(AhpProfile $ahp)
    {
        $criteria = Criteria::where('is_active', true)
            ->orderBy('code')
            ->get();

        $saved = $ahp->comparisons()
            ->get()
            ->keyBy(fn ($item) =>
                $item->criterion_a_id . '_' . $item->criterion_b_id
            );

        $matrix = [];

        foreach ($criteria as $i => $criterionA) {
            foreach ($criteria as $j => $criterionB) {
                if ($i === $j) {
                    $matrix[$criterionA->id][$criterionB->id] = 1;
                } elseif ($i < $j) {
                    $key = $criterionA->id . '_' . $criterionB->id;
                    $matrix[$criterionA->id][$criterionB->id] =
                        $saved[$key]->comparison_value ?? null;
                } else {
                    $key = $criterionB->id . '_' . $criterionA->id;
                    $value = $saved[$key]->comparison_value ?? null;

                    $matrix[$criterionA->id][$criterionB->id] =
                        $value ? 1 / (float) $value : null;
                }
            }
        }

        return view('superadmin.ahp.comparisons', compact(
            'ahp',
            'criteria',
            'matrix'
        ));
    }

    /**
     * Menyimpan perbandingan dan menghitung AHP.
     */
    public function calculate(
        Request $request,
        AhpProfile $ahp,
        AHPService $ahpService
    ) {
        $criteria = Criteria::where('is_active', true)
            ->orderBy('code')
            ->get();

        $rules = [];

        for ($i = 0; $i < $criteria->count(); $i++) {
            for ($j = $i + 1; $j < $criteria->count(); $j++) {
                $key = $criteria[$i]->id . '_' . $criteria[$j]->id;

                $rules["comparisons.$key"] = [
                    'required',
                    'numeric',
                    'gt:0',
                    'max:100000',
                ];
            }
        }

        $validated = $request->validate($rules);

        if ($criteria->count() < 2) {
            return back()->with('error', 'Minimal dua kriteria aktif diperlukan.');
        }

        $matrix = [];

        foreach ($criteria as $criterionA) {
            foreach ($criteria as $criterionB) {
                $matrix[$criterionA->code][$criterionB->code] =
                    $criterionA->id === $criterionB->id ? 1.0 : null;
            }
        }

        $comparisonsToSave = [];

        for ($i = 0; $i < $criteria->count(); $i++) {
            for ($j = $i + 1; $j < $criteria->count(); $j++) {
                $a = $criteria[$i];
                $b = $criteria[$j];

                $key = $a->id . '_' . $b->id;
                $value = (float) $validated['comparisons'][$key];

                $matrix[$a->code][$b->code] = $value;
                $matrix[$b->code][$a->code] = 1 / $value;

                $comparisonsToSave[] = [
                    'profile_id' => $ahp->id,
                    'criterion_a_id' => $a->id,
                    'criterion_b_id' => $b->id,
                    'comparison_value' => $value,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        try {
            $result = $ahpService->calculateWeights($matrix);
        } catch (\InvalidArgumentException $exception) {
            return back()
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        DB::transaction(function () use (
            $ahp,
            $comparisonsToSave,
            $criteria,
            $result
        ) {
            $ahp->comparisons()->delete();

            AhpComparison::insert($comparisonsToSave);

            // Hapus bobot sebelumnya agar tidak ada duplikasi.
            $ahp->weights()->delete();

            // Bobot hanya disimpan jika CR konsisten.
            if ($result['is_consistent']) {
                foreach ($criteria as $criterion) {
                    AhpWeight::create([
                        'profile_id' => $ahp->id,
                        'criterion_id' => $criterion->id,
                        'weight' => $result['weights'][$criterion->code],
                    ]);
                }
            }

            $ahp->update([
                'consistency_ratio' => $result['cr'],
                'validation_status' => $result['is_consistent']
                    ? 'consistent'
                    : 'inconsistent',
                'validated_at' => $result['is_consistent']
                    ? now()
                    : null,
            ]);
        });

        return redirect()
            ->route('superadmin.ahp.result', $ahp)
            ->with('success', $result['is_consistent']
                ? 'Perhitungan AHP berhasil. Bobot berhasil disimpan.'
                : 'Perhitungan selesai, tetapi CR lebih dari 0,10. Bobot belum disahkan.'
            );
    }

    /**
     * Menampilkan hasil perhitungan.
     */
    public function result(AhpProfile $ahp, AHPService $ahpService)
    {
        $criteria = Criteria::where('is_active', true)
            ->orderBy('code')
            ->get();

        $comparisons = $ahp->comparisons()
            ->get()
            ->keyBy(fn ($item) =>
                $item->criterion_a_id . '_' . $item->criterion_b_id
            );

        $matrix = [];

        foreach ($criteria as $i => $a) {
            foreach ($criteria as $j => $b) {
                if ($i === $j) {
                    $matrix[$a->code][$b->code] = 1;
                } elseif ($i < $j) {
                    $key = $a->id . '_' . $b->id;
                    $matrix[$a->code][$b->code] =
                        (float) ($comparisons[$key]->comparison_value ?? 1);
                } else {
                    $key = $b->id . '_' . $a->id;
                    $value = (float) ($comparisons[$key]->comparison_value ?? 1);
                    $matrix[$a->code][$b->code] = 1 / $value;
                }
            }
        }

        $result = null;

        if ($ahp->comparisons()->count() ===
            ($criteria->count() * ($criteria->count() - 1)) / 2) {
            $result = $ahpService->calculateWeights($matrix);
        }

        $ahp->load(['operator', 'route', 'weights.criterion']);

        return view('superadmin.ahp.result', compact(
            'ahp',
            'criteria',
            'matrix',
            'result'
        ));
    }
}
