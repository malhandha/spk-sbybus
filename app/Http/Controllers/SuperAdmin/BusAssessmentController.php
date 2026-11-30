<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AssessmentSession;
use App\Models\Bus;
use App\Models\Criteria;
use App\Models\BusAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BusAssessmentController extends Controller
{
    public function store(Request $request, AssessmentSession $session)
    {
        $criteria = Criteria::where('is_active', true)->get();

        $buses = Bus::where('operator_id', $session->operator_id)
            ->where('route_id', $session->route_id)
            ->where('vehicle_type', $session->vehicle_type)
            ->where('status', 'active')
            ->get();

        if ($buses->isEmpty()) {
            return back()->with('error', 'Belum ada bus aktif untuk sesi ini.');
        }

        if ($criteria->isEmpty()) {
            return back()->with('error', 'Belum ada kriteria aktif.');
        }

        $validated = $request->validate([
            'scores' => ['required', 'array'],
            'scores.*' => ['required', 'array'],
            'scores.*.*' => ['required', 'numeric', 'min:1', 'max:5'],
            'notes' => ['nullable', 'array'],
            'notes.*' => ['nullable', 'array'],
            'notes.*.*' => ['nullable', 'string', 'max:1000'],
        ], [
            'scores.*.*.required' => 'Semua nilai penilaian wajib diisi.',
            'scores.*.*.min' => 'Nilai minimum adalah 1.',
            'scores.*.*.max' => 'Nilai maksimum adalah 5.',
        ]);

        $scores = $validated['scores'];

        // Pastikan semua bus dan kriteria mendapatkan nilai.
        foreach ($buses as $bus) {
            foreach ($criteria as $criterion) {
                if (!isset($scores[$bus->id][$criterion->id])) {
                    return back()
                        ->withInput()
                        ->with('error', "Nilai {$criterion->code} untuk bus {$bus->bus_code} belum diisi.");
                }
            }
        }

        DB::transaction(function () use ($buses, $criteria, $scores, $request, $session) {
            foreach ($buses as $bus) {
                foreach ($criteria as $criterion) {
                    BusAssessment::updateOrCreate(
                        [
                            'session_id' => $session->id,
                            'bus_id' => $bus->id,
                            'criterion_id' => $criterion->id,
                        ],
                        [
                            'score' => $scores[$bus->id][$criterion->id],
                            'notes' => $request->input(
                                "notes.{$bus->id}.{$criterion->id}"
                            ),
                        ]
                    );
                }
            }
        });

        return redirect()
            ->route('superadmin.assessments.show', $session)
            ->with('success', 'Penilaian bus berhasil disimpan.');
    }
}