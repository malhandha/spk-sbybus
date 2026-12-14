<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AssessmentSession;
use App\Models\Bus;
use App\Models\BusAssessment;
use App\Models\Criteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BusAssessmentController extends Controller
{
    /**
     * Memastikan bus sesuai dengan operator,
     * rute, dan tipe kendaraan pada sesi penilaian.
     */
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

    /**
     * Menampilkan detail penilaian bus satuan.
     */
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

    /**
     * Form edit penilaian bus satuan.
     */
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

    /**
     * Menyimpan atau memperbarui penilaian seluruh bus dalam satu sesi
     * (dipanggil dari form pada halaman assessments/show.blade.php).
     */
    public function storeSessionScores(Request $request, AssessmentSession $session)
    {
        $criteria = Criteria::where('is_active', true)
            ->whereIn('code', ['C1', 'C2', 'C3', 'C4', 'C5'])
            ->orderBy('code')
            ->get()
            ->keyBy('id');

        abort_if(
            $criteria->isEmpty(),
            422,
            'Belum ada kriteria aktif.'
        );

        $buses = Bus::where('operator_id', $session->operator_id)
            ->where('route_id', $session->route_id)
            ->where('vehicle_type', $session->vehicle_type)
            ->where('status', 'active')
            ->get();

        $rules = [
            'scores' => ['required', 'array'],
            'notes' => ['nullable', 'array'],
        ];

        foreach ($buses as $bus) {
            foreach ($criteria as $criterion) {
                $scoreKey = "scores.{$bus->id}.{$criterion->id}";

                if ($criterion->input_type === 'scale') {
                    $rules[$scoreKey] = [
                        'required',
                        'integer',
                        'min:' . $criterion->scale_min,
                        'max:' . $criterion->scale_max,
                    ];
                } else {
                    $rules[$scoreKey] = [
                        'required',
                        'numeric',
                        'min:0',
                        'max:99999999.9999',
                    ];
                }

                $rules["notes.{$bus->id}.{$criterion->id}"] = [
                    'nullable',
                    'string',
                    'max:1000',
                ];
            }
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($session, $buses, $criteria, $validated) {
            foreach ($buses as $bus) {
                foreach ($criteria as $criterion) {
                    $score = (float) $validated['scores'][$bus->id][$criterion->id];
                    $notes = $validated['notes'][$bus->id][$criterion->id] ?? null;

                    BusAssessment::updateOrCreate(
                        [
                            'session_id' => $session->id,
                            'bus_id' => $bus->id,
                            'criterion_id' => $criterion->id,
                        ],
                        [
                            'score' => $score,
                            'notes' => $notes,
                        ]
                    );
                }
            }
        });

        return redirect()
            ->route('superadmin.assessments.show', $session)
            ->with('success', 'Seluruh penilaian armada pada sesi ini berhasil disimpan.');
    }

    /**
     * Menyimpan atau memperbarui penilaian satu bus satuan
     * (dipanggil dari halaman assessments/bus-edit.blade.php).
     */
    public function store(
        Request $request,
        AssessmentSession $session,
        Bus $bus
    ) {
        $bus = $this->getBus($session, $bus);

        $criteria = Criteria::where('is_active', true)
            ->orderBy('code')
            ->get();

        abort_if(
            $criteria->isEmpty(),
            422,
            'Belum ada kriteria aktif.'
        );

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

                $score = (float) $input['score'];
                $notes = $input['notes'] ?? null;

                BusAssessment::updateOrCreate(
                    [
                        'session_id' => $session->id,
                        'bus_id' => $bus->id,
                        'criterion_id' => $criterion->id,
                    ],
                    [
                        'score' => $score,
                        'notes' => $notes,
                    ]
                );
            }
        });

        return redirect()
            ->route(
                'superadmin.assessments.buses.show',
                [$session, $bus]
            )
            ->with(
                'success',
                'Penilaian bus berhasil disimpan.'
            );
    }
}