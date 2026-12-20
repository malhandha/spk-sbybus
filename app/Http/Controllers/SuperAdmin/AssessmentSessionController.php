<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AhpProfile;
use App\Models\AssessmentSession;
use App\Models\Bus;
use App\Models\BusAssessment;
use App\Models\Criteria;
use App\Models\Operator;
use Illuminate\Support\Facades\DB;
use App\Models\Route as BusRoute;
use App\Models\UserRouteAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssessmentSessionController extends Controller
{
    /**
     * Helper internal untuk mengecek apakah user adalah Superadmin/Admin
     * serta mengambil daftar route_id yang ditugaskan.
     */
    private function getUserScope(): array
    {
        $user = Auth::user();
        $roleName = strtolower(trim($user->role->name ?? ''));
        $isAdmin = in_array($roleName, ['superadmin', 'admin'], true);

        $assignedRouteIds = UserRouteAccess::where('user_id', $user->id)
            ->pluck('route_id');

        return [
            'user' => $user,
            'roleName' => $roleName,
            'isAdmin' => $isAdmin,
            'operatorId' => $user->operator_id,
            'assignedRouteIds' => $assignedRouteIds,
        ];
    }

    /**
     * Menampilkan seluruh sesi penilaian sesuai hak akses operator/rute user.
     */
    public function index()
{
    $scope = $this->getUserScope();

    $query = AssessmentSession::with(['operator', 'route'])
        ->withCount(['assessments', 'calculationRuns'])
        ->latest('assessed_at')
        ->latest();

    // Jika bukan Superadmin/Admin, batasi hanya sesuai operator (dan rute) milik user
    if (!$scope['isAdmin']) {
        if (!empty($scope['operatorId'])) {
            $query->where('operator_id', $scope['operatorId']);
        }

        if ($scope['assignedRouteIds']->isNotEmpty()) {
            $query->whereIn('route_id', $scope['assignedRouteIds']);
        } elseif (empty($scope['operatorId'])) {
            // Jika user belum di-assign ke operator maupun rute manapun
            $query->whereRaw('1 = 0');
        }
    }

    $sessions = $query->paginate(10)->withQueryString();

    return view('superadmin.assessment-sessions.index', compact('sessions'));
}

    /**
     * Form membuat sesi penilaian (dropdown terfilter sesuai operator/rute user).
     */
    public function create()
    {
        $scope = $this->getUserScope();

        $operatorsQuery = Operator::where('status', 'active')
            ->orderBy('operator_name');

        $routesQuery = BusRoute::where('status', 'active')
            ->orderBy('route_code');

        $busComboQuery = Bus::where('status', 'active');

        if (!$scope['isAdmin']) {
            if (!empty($scope['operatorId'])) {
                $operatorsQuery->where('id', $scope['operatorId']);
                $routesQuery->where('operator_id', $scope['operatorId']);
                $busComboQuery->where('operator_id', $scope['operatorId']);
            }

            if ($scope['assignedRouteIds']->isNotEmpty()) {
                $routesQuery->whereIn('id', $scope['assignedRouteIds']);
                $busComboQuery->whereIn('route_id', $scope['assignedRouteIds']);
            } elseif (empty($scope['operatorId'])) {
                $operatorsQuery->whereRaw('1 = 0');
                $routesQuery->whereRaw('1 = 0');
                $busComboQuery->whereRaw('1 = 0');
            }
        }

        $operators = $operatorsQuery->get();
        $routes = $routesQuery->get();

        // Ambil kombinasi operator, rute, dan tipe kendaraan yang memiliki bus aktif.
        $vehicleTypesByCombination = $busComboQuery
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
        $scope = $this->getUserScope();

        $validated = $request->validate([
            'operator_id' => ['required', 'exists:operators,id'],
            'route_id' => ['required', 'exists:routes,id'],
            'vehicle_type' => ['required', 'string'],
            'assessment_name' => ['required', 'string', 'max:255'],
            'assessed_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        // Cegah user non-admin menyimpan sesi untuk operator/rute di luar hak aksesnya
        if (!$scope['isAdmin']) {
            if (!empty($scope['operatorId']) && (int) $validated['operator_id'] !== (int) $scope['operatorId']) {
                abort(403, 'Anda tidak memiliki akses untuk membuat sesi pada operator ini.');
            }

            if ($scope['assignedRouteIds']->isNotEmpty() && !$scope['assignedRouteIds']->contains((int) $validated['route_id'])) {
                abort(403, 'Anda tidak memiliki akses untuk membuat sesi pada rute ini.');
            }
        }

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
        $scope = $this->getUserScope();

        // Tolak akses langsung lewat URL jika sesi bukan milik operator/rute user
        if (!$scope['isAdmin']) {
            if (!empty($scope['operatorId']) && (int) $session->operator_id !== (int) $scope['operatorId']) {
                abort(403, 'Anda tidak memiliki akses ke sesi penilaian operator ini.');
            }

            if ($scope['assignedRouteIds']->isNotEmpty() && !$scope['assignedRouteIds']->contains((int) $session->route_id)) {
                abort(403, 'Anda tidak memiliki akses ke sesi penilaian rute ini.');
            }
        }

        $session->load([
            'operator',
            'route',
            'user',
            'calculationRuns',
        ]);

        // Ambil ID bus yang memang sudah menjadi alternatif dalam sesi penilaian ini.
        $busIds = BusAssessment::where('session_id', $session->id)
            ->distinct()
            ->pluck('bus_id');

        // Jika sesi belum memiliki penilaian sama sekali, gunakan seluruh bus aktif sesuai kombinasi sesi.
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
        $scope = $this->getUserScope();

        if (!in_array($scope['roleName'], ['superadmin', 'super admin', 'admin', 'operator'], true)) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus sesi penilaian.');
        }

        DB::transaction(function () use ($session) {
            foreach ($session->calculationRuns as $run) {
                $run->results()->delete();
            }
            $session->calculationRuns()->delete();

            $session->assessments()->delete();

            $session->delete();
        });

        return redirect()
            ->route('superadmin.assessments.index')
            ->with('success', 'Sesi penilaian beserta seluruh data terkait berhasil dihapus.');
    }
}