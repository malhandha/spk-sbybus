<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Operator;
use App\Models\AssessmentSession;
use App\Models\CalculationRun;
use App\Models\CalculationResult;
use App\Models\Criteria;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama
        $statistics = [
            'total_buses' => Bus::count(),
            'total_operators' => Operator::count(),
            'total_sessions' => AssessmentSession::count(),
            'total_calculations' => CalculationRun::count(),
            'total_criteria' => Criteria::count(),
        ];

        // Distribusi armada berdasarkan rute dan tipe kendaraan
        $fleetDistribution = Bus::query()
            ->join('routes', 'buses.route_id', '=', 'routes.id')
            ->select(
                'routes.route_code',
                'buses.vehicle_type',
                DB::raw('COUNT(buses.id) as total')
            )
            ->groupBy('routes.route_code', 'buses.vehicle_type')
            ->orderBy('routes.route_code')
            ->get();

        // Kelompok penelitian berdasarkan operator, rute, dan tipe kendaraan
        $researchGroups = AssessmentSession::query()
            ->with(['operator', 'route'])
            ->withCount('assessments')
            ->orderByDesc('id')
            ->get()
            ->unique(function ($session) {
                return $session->operator_id . '-' .
                    $session->route_id . '-' .
                    $session->vehicle_type;
            })
            ->values();

        // Kriteria yang digunakan dalam penilaian C1-C5
        $criteriaIds = Criteria::query()
            ->whereIn('id', [1, 2, 3, 4, 5])
            ->pluck('id');

        // Kelengkapan penilaian per sesi
        $assessmentProgress = AssessmentSession::query()
            ->with(['operator', 'route'])
            ->withCount('assessments')
            ->orderByDesc('id')
            ->get()
            ->map(function ($session) use ($criteriaIds) {
                $busIds = DB::table('bus_assessments')
                    ->where('session_id', $session->id)
                    ->whereIn('criterion_id', $criteriaIds)
                    ->distinct()
                    ->pluck('bus_id');

                $totalAssessed = $busIds->count();

                $complete = 0;
                $incomplete = 0;

                foreach ($busIds as $busId) {
                    $filled = DB::table('bus_assessments')
                        ->where('session_id', $session->id)
                        ->where('bus_id', $busId)
                        ->whereIn('criterion_id', $criteriaIds)
                        ->whereNotNull('score')
                        ->distinct()
                        ->count('criterion_id');

                    if ($filled === $criteriaIds->count()) {
                        $complete++;
                    } else {
                        $incomplete++;
                    }
                }

                return [
                    'id' => $session->id,
                    'name' => $session->assessment_name,
                    'operator' => $session->operator?->operator_name ?? '-',
                    'route' => $session->route?->route_code ?? '-',
                    'vehicle_type' => $session->vehicle_type,
                    'total_buses' => $totalAssessed,
                    'complete' => $complete,
                    'incomplete' => $incomplete,
                    'percentage' => $totalAssessed > 0
                        ? round(($complete / $totalAssessed) * 100, 1)
                        : 0,
                ];
            });

        // Hasil perhitungan terbaru untuk masing-masing sesi.
        // Ranking tiap sesi tidak digabung.
        $latestRuns = CalculationRun::query()
            ->with(['operator', 'route', 'session'])
            ->withCount('results')
            ->orderByDesc('calculated_at')
            ->get()
            ->unique('session_id')
            ->values();

        $rankingGroups = $latestRuns->map(function ($run) {
            $results = CalculationResult::query()
                ->where('calculation_run_id', $run->id)
                ->orderBy('ranking')
                ->get();

            return [
                'run' => $run,
                'results' => $results,
            ];
        });

        // Armada prioritas tertinggi dari setiap kelompok
        $priorityBuses = collect();

        foreach ($rankingGroups as $group) {
            $first = $group['results']->first();

            if ($first) {
                $priorityBuses->push([
                    'bus_code' => $first->bus_code_snapshot,
                    'ranking' => $first->ranking,
                    'preference_value' => $first->preference_value,
                    'maintenance_category' => $first->maintenance_category,
                    'operator' => $group['run']->operator?->operator_name ?? '-',
                    'route' => $group['run']->route?->route_code ?? '-',
                    'vehicle_type' => $group['run']->vehicle_type,
                    'calculated_at' => $group['run']->calculated_at,
                ]);
            }
        }

        // Aktivitas penilaian terbaru
        $recentSessions = AssessmentSession::query()
            ->with(['operator', 'route', 'user'])
            ->orderByDesc('assessed_at')
            ->limit(5)
            ->get();

        // Aktivitas perhitungan terbaru
        $recentCalculations = CalculationRun::query()
            ->with(['operator', 'route', 'calculatedBy'])
            ->orderByDesc('calculated_at')
            ->limit(5)
            ->get();

        return view('superadmin.dashboard', compact(
            'statistics',
            'fleetDistribution',
            'researchGroups',
            'assessmentProgress',
            'rankingGroups',
            'priorityBuses',
            'recentSessions',
            'recentCalculations'
        ));
    }
}
