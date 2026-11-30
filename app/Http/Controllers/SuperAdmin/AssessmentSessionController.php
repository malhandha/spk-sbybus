<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AssessmentSession;
use App\Models\Operator;
use App\Models\Route as BusRoute;
use App\Models\Bus;
use App\Models\Criteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssessmentSessionController extends Controller
{
    public function index()
    {
        $sessions = AssessmentSession::with(['operator', 'route', 'user'])
            ->withCount('assessments')
            ->latest()
            ->paginate(10);

        return view('superadmin.assessments.index', compact('sessions'));
    }

    public function create()
    {
        $operators = Operator::where('status', 'active')
            ->orderBy('operator_name')
            ->get();

        $routes = BusRoute::where('status', 'active')
            ->orderBy('route_code')
            ->get();

        return view('superadmin.assessments.create', compact(
            'operators',
            'routes'
        ));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login')
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $validated = $request->validate([
            'operator_id' => ['required', 'exists:operators,id'],
            'route_id' => ['required', 'exists:routes,id'],
            'vehicle_type' => ['required', 'string', 'max:255'],
            'assessment_name' => ['nullable', 'string', 'max:255'],
            'assessed_at' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $session = AssessmentSession::create([
            ...$validated,
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('superadmin.assessments.show', $session)
            ->with('success', 'Sesi penilaian berhasil dibuat.');
    }

    public function show(AssessmentSession $session)
    {
        $session->load(['operator', 'route', 'user']);

        $buses = Bus::where('operator_id', $session->operator_id)
            ->where('route_id', $session->route_id)
            ->where('vehicle_type', $session->vehicle_type)
            ->where('status', 'active')
            ->orderBy('bus_code')
            ->get();

        $criteria = Criteria::where('is_active', true)
            ->orderBy('code')
            ->get();

        $assessments = $session->assessments()
            ->get()
            ->keyBy(fn($item) => $item->bus_id . '_' . $item->criterion_id);

        $totalRequired = $buses->count() * $criteria->count();
        $totalFilled = $assessments->count();

        return view('superadmin.assessments.show', compact(
            'session',
            'buses',
            'criteria',
            'assessments',
            'totalRequired',
            'totalFilled'
        ));
    }
}
