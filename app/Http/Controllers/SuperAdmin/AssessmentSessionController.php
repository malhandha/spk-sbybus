<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AssessmentSession;
use App\Models\Bus;
use App\Models\Operator;
use App\Models\Route as BusRoute;
use App\Models\Criteria;
use App\Models\BusAssessment;
use App\Models\AhpProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssessmentSessionController extends Controller
{
    /**
     * Menampilkan seluruh sesi penilaian.
     */
    public function index()
    {
        $sessions = AssessmentSession::with([
            'operator',
            'route',
            'user',
        ])
            ->withCount([
                'assessments',
                'calculationRuns',
            ])
            ->latest('assessed_at')
            ->paginate(10);

        return view(
            'superadmin.assessment-sessions.index',
            compact('sessions')
        );
    }

    /**
     * Form membuat sesi penilaian.
     */
    public function create()
    {
        $operators = Operator::where('status', 'active')
            ->orderBy('operator_name')
            ->get();

        $routes = BusRoute::where('status', 'active')
            ->orderBy('route_code')
            ->get();

        // Ambil kombinasi operator, rute, dan tipe kendaraan
        // yang benar-benar memiliki bus aktif.
        $vehicleTypesByCombination = Bus::where('status', 'active')
            ->select('operator_id', 'route_id', 'vehicle_type')
            ->distinct()
            ->get()
            ->groupBy(function ($bus) {
                return $bus->operator_id . '_' . $bus->route_id;
            })
            ->map(function ($buses) {
                return $buses->pluck('vehicle_type')
                    ->unique()
                    ->values();
            });

        return view(
            'superadmin.assessments.create',
            compact('operators', 'routes', 'vehicleTypesByCombination')
        );
    }

    /**
     * Menyimpan sesi penilaian.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'operator_id' => ['required', 'exists:operators,id'],
            'route_id' => ['required', 'exists:routes,id'],
            'vehicle_type' => ['required', 'string'],
            'assessment_name' => ['required', 'string', 'max:255'],
            'assessed_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $hasBuses = Bus::where('operator_id', $validated['operator_id'])
            ->where('route_id', $validated['route_id'])
            ->where('vehicle_type', $validated['vehicle_type'])
            ->where('status', 'active')
            ->exists();

        if (! $hasBuses) {
            return back()
                ->withInput()
                ->withErrors([
                    'vehicle_type' => 'Tidak ada bus aktif untuk kombinasi operator, rute, dan jenis kendaraan tersebut.',
                ]);
        }

        $validated['user_id'] = Auth::id();

        $session = AssessmentSession::create($validated);

        return redirect()
            ->route('superadmin.assessments.show', $session)
            ->with('success', 'Sesi penilaian berhasil dibuat.');
    }

    /**
     * Detail sesi sekaligus form input nilai alternatif.
     */
    public function show(AssessmentSession $session)
    {
        $session->load([
            'operator',
            'route',
            'user',
            'calculationRuns',
        ]);

        // Ambil ID bus yang memang sudah menjadi alternatif
        // dalam sesi penilaian ini.
        $busIds = BusAssessment::where('session_id', $session->id)
            ->distinct()
            ->pluck('bus_id');

        // Jika sesi belum memiliki penilaian sama sekali,
        // gunakan seluruh bus aktif sesuai kombinasi sesi.
        $busQuery = Bus::with('vehicleModel')
            ->where('operator_id', $session->operator_id)
            ->where('route_id', $session->route_id)
            ->where('vehicle_type', $session->vehicle_type)
            ->where('status', 'active');

        if ($busIds->isNotEmpty()) {
            $busQuery->whereIn('id', $busIds);
        }

        $buses = $busQuery
            ->orderBy('bus_code')
            ->get();

        // Gunakan hanya kriteria penelitian C1 sampai C5.
        $criteria = Criteria::where('is_active', true)
            ->whereIn('code', ['C1', 'C2', 'C3', 'C4', 'C5'])
            ->orderBy('code')
            ->get();

        // Ambil penilaian yang sudah tersimpan.
        $assessments = BusAssessment::where('session_id', $session->id)
            ->get()
            ->keyBy(function ($item) {
                return $item->bus_id . '_' . $item->criterion_id;
            });

        // Hitung progres penilaian.
        $totalRequired = $buses->count() * $criteria->count();

        $totalFilled = $assessments->filter(function ($item) use ($buses, $criteria) {
            return $buses->contains('id', $item->bus_id)
                && $criteria->contains('id', $item->criterion_id);
        })->count();

        // Ambil profil AHP sesuai kombinasi sesi.
        $ahpProfiles = AhpProfile::withCount('weights')
            ->where('operator_id', $session->operator_id)
            ->where('route_id', $session->route_id)
            ->where('vehicle_type', $session->vehicle_type)
            ->where('validation_status', 'consistent')
            ->orderByDesc('validated_at')
            ->get();

        return view('superadmin.assessments.show', compact(
            'session',
            'buses',
            'criteria',
            'assessments',
            'totalFilled',
            'totalRequired',
            'ahpProfiles'
        ));
    }

    /**
     * Menghapus sesi yang belum memiliki penilaian/perhitungan.
     */
    public function destroy(AssessmentSession $session)
    {
        if (
            $session->assessments()->exists() ||
            $session->calculationRuns()->exists()
        ) {
            return back()->with(
                'error',
                'Sesi tidak dapat dihapus karena sudah memiliki penilaian atau riwayat perhitungan.'
            );
        }

        $session->delete();

        return redirect()
            ->route('superadmin.assessments.index')
            ->with('success', 'Sesi penilaian berhasil dihapus.');
    }
}
