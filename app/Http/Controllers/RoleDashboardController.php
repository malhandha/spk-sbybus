<?php

namespace App\Http\Controllers;

use App\Models\Bus;
use App\Models\AssessmentSession;
use App\Models\CalculationRun;
use Illuminate\Support\Facades\Auth;

class RoleDashboardController extends Controller
{
    /**
     * Dashboard User
     * Hanya menampilkan sesi penilaian milik user yang login.
     */
    public function user()
    {
        $user = Auth::user();

        $sessions = AssessmentSession::with(['operator', 'route'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $runs = CalculationRun::with(['operator', 'route', 'session'])
            ->where('calculated_by', $user->id)
            ->latest('calculated_at')
            ->get();

        $statistics = [
            'total_buses' => 0,
            'total_sessions' => $sessions->count(),
            'total_calculations' => $runs->count(),
        ];

        return view('dashboards.role', [
            'roleTitle' => 'Dashboard User',
            'operatorName' => null,
            'statistics' => $statistics,
            'sessions' => $sessions,
            'runs' => $runs,
            'notice' => null,
        ]);
    }

    /**
     * Dashboard Manager
     * Data dibatasi berdasarkan operator_id akun Manager.
     */
    public function manager()
    {
        $user = Auth::user();
        $operatorId = $user->operator_id;

        if (!$operatorId) {
            abort(403, 'Akun Manager belum terhubung dengan operator.');
        }

        $sessions = AssessmentSession::with(['operator', 'route'])
            ->where('operator_id', $operatorId)
            ->latest()
            ->get();

        $runs = CalculationRun::with(['operator', 'route', 'session'])
            ->where('operator_id', $operatorId)
            ->latest('calculated_at')
            ->get();

        $statistics = [
            'total_buses' => Bus::where('operator_id', $operatorId)->count(),
            'total_sessions' => $sessions->count(),
            'total_calculations' => $runs->count(),
        ];

        return view('dashboards.role', [
            'roleTitle' => 'Dashboard Manager',
            'operatorName' => $user->operator?->operator_name ?? '-',
            'statistics' => $statistics,
            'sessions' => $sessions,
            'runs' => $runs,
            'notice' => null,
        ]);
    }

    /**
     * Dashboard Kepala Cabang
     * Data hanya ditampilkan jika akun sudah memiliki operator_id.
     */
    public function kepalaCabang()
    {
        $user = Auth::user();
        $operatorId = $user->operator_id;

        if (!$operatorId) {
            return view('dashboards.role', [
                'roleTitle' => 'Dashboard Kepala Cabang',
                'operatorName' => null,
                'statistics' => [
                    'total_buses' => 0,
                    'total_sessions' => 0,
                    'total_calculations' => 0,
                ],
                'sessions' => collect(),
                'runs' => collect(),
                'notice' => 'Akun Kepala Cabang belum dihubungkan dengan operator. Hubungi Admin untuk pengaturan akses.',
            ]);
        }

        $sessions = AssessmentSession::with(['operator', 'route'])
            ->where('operator_id', $operatorId)
            ->latest()
            ->get();

        $runs = CalculationRun::with(['operator', 'route', 'session'])
            ->where('operator_id', $operatorId)
            ->latest('calculated_at')
            ->get();

        $statistics = [
            'total_buses' => Bus::where('operator_id', $operatorId)->count(),
            'total_sessions' => $sessions->count(),
            'total_calculations' => $runs->count(),
        ];

        return view('dashboards.role', [
            'roleTitle' => 'Dashboard Kepala Cabang',
            'operatorName' => $user->operator?->operator_name ?? '-',
            'statistics' => $statistics,
            'sessions' => $sessions,
            'runs' => $runs,
            'notice' => null,
        ]);
    }
}
