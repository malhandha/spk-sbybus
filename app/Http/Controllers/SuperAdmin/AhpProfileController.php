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

class AhpProfileController extends Controller
{
    /**
     * Menampilkan daftar profil AHP.
     */
    public function index()
    {
        $profiles = AhpProfile::with(['operator', 'route'])
            ->withCount(['comparisons', 'weights'])
            ->latest()
            ->paginate(10);

        return view('superadmin.ahp.index', compact('profiles'));
    }

    /**
     * Form pembuatan profil AHP.
     */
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

    /**
     * Menyimpan profil AHP baru.
     * Matriks perbandingan sengaja dibiarkan kosong.
     */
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
                'in:Diesel,Electric',
            ],
            'profile_name' => [
                'required',
                'string',
                'max:255',
            ],
        ]);

        $criteriaCount = Criteria::where('is_active', true)->count();

        if ($criteriaCount < 2) {
            return back()
                ->withInput()
                ->with('error', 'Minimal harus ada dua kriteria aktif.');
        }

        $profile = AhpProfile::create([
            ...$validated,
            'validation_status' => 'draft',
            'consistency_ratio' => null,
            'validated_at' => null,
        ]);

        // Tidak membuat data perbandingan secara otomatis.
        // User akan mengisi matriks secara manual.

        return redirect()
            ->route('superadmin.ahp.comparisons', $profile)
            ->with(
                'success',
                'Profil AHP berhasil dibuat. Silakan isi matriks perbandingan kriteria.'
            );
    }

    /**
     * Menampilkan detail profil AHP.
     */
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

    /**
     * Form edit profil AHP.
     */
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

    /**
     * Memperbarui profil AHP.
     */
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

            // Bobot lama tidak boleh digunakan setelah profil diubah.
            $ahp->weights()->delete();
        });

        return redirect()
            ->route('superadmin.ahp.comparisons', $ahp)
            ->with(
                'success',
                'Profil diperbarui. Silakan periksa matriks dan hitung ulang.'
            );
    }

    /**
     * Menghapus profil AHP.
     */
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
            ->keyBy(
                fn($item) =>
                $item->criterion_a_id . '_' . $item->criterion_b_id
            );

        $matrix = [];

        foreach ($criteria as $i => $criterionA) {
            foreach ($criteria as $j => $criterionB) {
                if ($i === $j) {
                    // Diagonal selalu bernilai 1.
                    $matrix[$criterionA->id][$criterionB->id] = 1;
                } elseif ($i < $j) {
                    $key = $criterionA->id . '_' . $criterionB->id;

                    // Kosong jika belum pernah diisi.
                    $matrix[$criterionA->id][$criterionB->id] =
                        $saved[$key]->comparison_value ?? null;
                } else {
                    $key = $criterionB->id . '_' . $criterionA->id;

                    $value = $saved[$key]->comparison_value ?? null;

                    // Nilai kebalikan otomatis.
                    $matrix[$criterionA->id][$criterionB->id] =
                        $value !== null && (float) $value > 0
                        ? 1 / (float) $value
                        : null;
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

        if ($criteria->count() < 2) {
            return back()->with(
                'error',
                'Minimal dua kriteria aktif diperlukan.'
            );
        }

        // Validasi semua pasangan kriteria wajib diisi.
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
            // Hapus perbandingan sebelumnya.
            $ahp->comparisons()->delete();

            // Simpan perbandingan terbaru.
            AhpComparison::insert($comparisonsToSave);

            // Hapus bobot sebelumnya.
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
            ->with(
                'success',
                $result['is_consistent']
                    ? 'Perhitungan AHP berhasil. Bobot berhasil disimpan.'
                    : 'Perhitungan selesai, tetapi CR lebih dari 0,10. Bobot belum disahkan.'
            );
    }

    /**
     * Menampilkan hasil perhitungan AHP.
     */
    public function result(AhpProfile $ahp, AHPService $ahpService)
    {
        $criteria = Criteria::where('is_active', true)
            ->orderBy('code')
            ->get();

        $comparisons = $ahp->comparisons()
            ->get()
            ->keyBy(
                fn($item) =>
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

                    $value = (float) (
                        $comparisons[$key]->comparison_value ?? 1
                    );

                    $matrix[$a->code][$b->code] = 1 / $value;
                }
            }
        }

        $result = null;

        $expectedComparisons =
            ($criteria->count() * ($criteria->count() - 1)) / 2;

        if (
            $ahp->comparisons()->count() === $expectedComparisons &&
            $expectedComparisons > 0
        ) {
            $result = $ahpService->calculateWeights($matrix);
        }

        $ahp->load([
            'operator',
            'route',
            'weights.criterion',
        ]);

        return view('superadmin.ahp.result', compact(
            'ahp',
            'criteria',
            'matrix',
            'result'
        ));
    }
}
