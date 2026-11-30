<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AssessmentSession;
use App\Models\Bus;
use App\Models\BusAssessment;
use App\Models\BusAssessmentHistory;
use App\Models\Criteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BusAssessmentController extends Controller
{
    private function getBus(AssessmentSession $session, Bus $bus): Bus
    {
        abort_unless(
            $bus->operator_id == $session->operator_id &&
            $bus->route_id == $session->route_id &&
            $bus->vehicle_type == $session->vehicle_type,
            404
        );

        return $bus;
    }

    private function getLabel(Criteria $criterion, $score): ?string
    {
        if ($score === null || $criterion->input_type !== 'scale') {
            return null;
        }

        return $criterion->scale_labels[(string) (int) $score]
            ?? $criterion->scale_labels[(int) $score]
            ?? null;
    }

    public function show(AssessmentSession $session, Bus $bus)
    {
        $bus = $this->getBus($session, $bus);

        $criteria = Criteria::where('is_active', true)
            ->orderBy('code')
            ->get();

        $assessments = BusAssessment::where('session_id', $session->id)
            ->where('bus_id', $bus->id)
            ->get()
            ->keyBy('criterion_id');

        return view('superadmin.assessments.bus-show', compact(
            'session',
            'bus',
            'criteria',
            'assessments'
        ));
    }

    public function edit(AssessmentSession $session, Bus $bus)
    {
        $bus = $this->getBus($session, $bus);

        $criteria = Criteria::where('is_active', true)
            ->orderBy('code')
            ->get();

        $assessments = BusAssessment::where('session_id', $session->id)
            ->where('bus_id', $bus->id)
            ->get()
            ->keyBy('criterion_id');

        return view('superadmin.assessments.bus-edit', compact(
            'session',
            'bus',
            'criteria',
            'assessments'
        ));
    }

    public function store(Request $request, AssessmentSession $session, Bus $bus)
    {
        $bus = $this->getBus($session, $bus);

        $criteria = Criteria::where('is_active', true)
            ->orderBy('code')
            ->get();

        abort_if($criteria->isEmpty(), 422, 'Belum ada kriteria aktif.');

        $rules = [];

        foreach ($criteria as $criterion) {
            $key = "scores.{$criterion->id}.score";

            if ($criterion->input_type === 'scale') {
                $rules[$key] = [
                    'required',
                    'integer',
                    'min:' . $criterion->scale_min,
                    'max:' . $criterion->scale_max,
                ];
            } else {
                $rules[$key] = [
                    'required',
                    'numeric',
                    'min:0',
                    'max:99999999.9999',
                ];
            }

            $rules["scores.{$criterion->id}.notes"] = [
                'nullable',
                'string',
                'max:1000',
            ];
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use (
            $session,
            $bus,
            $criteria,
            $validated
        ) {
            foreach ($criteria as $criterion) {
                $input = $validated['scores'][$criterion->id];

                $newScore = (float) $input['score'];
                $newNotes = $input['notes'] ?? null;

                $assessment = BusAssessment::where('session_id', $session->id)
                    ->where('bus_id', $bus->id)
                    ->where('criterion_id', $criterion->id)
                    ->lockForUpdate()
                    ->first();

                $oldScore = $assessment?->score;
                $oldNotes = $assessment?->notes;

                $changed = !$assessment ||
                    (float) $oldScore !== $newScore ||
                    $oldNotes !== $newNotes;

                if (!$changed) {
                    continue;
                }

                BusAssessmentHistory::create([
                    'session_id' => $session->id,
                    'bus_id' => $bus->id,
                    'criterion_id' => $criterion->id,
                    'changed_by' => Auth::id(),
                    'old_score' => $oldScore,
                    'new_score' => $newScore,
                    'old_label' => $this->getLabel($criterion, $oldScore),
                    'new_label' => $this->getLabel($criterion, $newScore),
                    'old_notes' => $oldNotes,
                    'new_notes' => $newNotes,
                    'changed_at' => now(),
                ]);

                BusAssessment::updateOrCreate(
                    [
                        'session_id' => $session->id,
                        'bus_id' => $bus->id,
                        'criterion_id' => $criterion->id,
                    ],
                    [
                        'score' => $newScore,
                        'notes' => $newNotes,
                    ]
                );
            }
        });

        return redirect()
            ->route('superadmin.assessments.buses.show', [$session, $bus])
            ->with('success', 'Penilaian bus berhasil disimpan.');
    }

    public function history(AssessmentSession $session, Bus $bus)
    {
        $bus = $this->getBus($session, $bus);

        $histories = BusAssessmentHistory::with([
                'criterion',
                'changedBy',
            ])
            ->where('session_id', $session->id)
            ->where('bus_id', $bus->id)
            ->latest('changed_at')
            ->paginate(20);

        return view('superadmin.assessments.bus-history', compact(
            'session',
            'bus',
            'histories'
        ));
    }
}
