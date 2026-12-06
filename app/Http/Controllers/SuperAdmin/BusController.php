<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Bus;
use App\Models\Operator;
use App\Models\Route as BusRoute;
use App\Models\VehicleModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BusController extends Controller
{
    public function index(Request $request)
    {
        $buses = Bus::with(['operator', 'route', 'vehicleModel'])
            ->when($request->search, function ($query, $search) {
                $query->where('bus_code', 'like', "%{$search}%")
                    ->orWhereHas('operator', function ($q) use ($search) {
                        $q->where('operator_name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('route', function ($q) use ($search) {
                        $q->where('route_code', 'like', "%{$search}%");
                    });
            })
            ->when($request->operator_id, function ($query, $operatorId) {
                $query->where('operator_id', $operatorId);
            })
            ->when($request->route_id, function ($query, $routeId) {
                $query->where('route_id', $routeId);
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $operators = Operator::orderBy('operator_name')->get();
        $routes = BusRoute::orderBy('route_code')->get();

        return view('superadmin.buses.index', compact(
            'buses',
            'operators',
            'routes'
        ));
    }

    public function create()
    {
        $operators = Operator::where('status', 'active')
            ->orderBy('operator_name')
            ->get();

        $routes = BusRoute::where('status', 'active')
            ->orderBy('route_code')
            ->get();

        $vehicleModels = VehicleModel::orderBy('brand')
            ->orderBy('model_name')
            ->get();

        return view('superadmin.buses.create', compact(
            'operators',
            'routes',
            'vehicleModels'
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
            'vehicle_model_id' => [
                'required',
                'exists:vehicle_models,id',
            ],
            'bus_code' => [
                'required',
                'string',
                'max:255',
                'unique:buses,bus_code',
            ],
            'vehicle_type' => [
                'required',
                Rule::in(['Diesel', 'Electric']),
            ],
            'current_odometer' => [
                'required',
                'numeric',
                'min:0',
            ],
            'status' => [
                'required',
                Rule::in(['active', 'inactive', 'maintenance']),
            ],
        ]);

        Bus::create($validated);

        return redirect()
            ->route('superadmin.buses.index')
            ->with('success', 'Data bus berhasil ditambahkan.');
    }

    public function edit(Bus $bus)
    {
        $operators = Operator::orderBy('operator_name')->get();
        $routes = BusRoute::orderBy('route_code')->get();
        $vehicleModels = VehicleModel::orderBy('brand')
            ->orderBy('model_name')
            ->get();

        return view('superadmin.buses.edit', compact(
            'bus',
            'operators',
            'routes',
            'vehicleModels'
        ));
    }

    public function update(Request $request, Bus $bus)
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
            'vehicle_model_id' => [
                'required',
                'exists:vehicle_models,id',
            ],
            'bus_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('buses', 'bus_code')->ignore($bus->id),
            ],
            'vehicle_type' => [
                'required',
                Rule::in(['Diesel', 'Electric']),
            ],
            'current_odometer' => [
                'required',
                'numeric',
                'min:0',
            ],
            'status' => [
                'required',
                Rule::in(['active', 'inactive', 'maintenance']),
            ],
        ]);

        $bus->update($validated);

        return redirect()
            ->route('superadmin.buses.index')
            ->with('success', 'Data bus berhasil diperbarui.');
    }

    public function destroy(Bus $bus)
    {
        if (
            $bus->assessments()->exists() ||
            $bus->calculationResults()->exists() ||
            $bus->topsisDetails()->exists() ||
            $bus->topsisDistances()->exists() ||
            $bus->maintenanceStatuses()->exists() ||
            $bus->maintenanceRecords()->exists()
        ) {
            return back()->with(
                'error',
                'Bus tidak dapat dihapus karena sudah memiliki riwayat penilaian, perhitungan, atau maintenance. Ubah status menjadi inactive jika bus tidak digunakan.'
            );
        }

        $bus->delete();

        return redirect()
            ->route('superadmin.buses.index')
            ->with('success', 'Data bus berhasil dihapus.');
    }

    public function toggleStatus(Bus $bus)
    {
        $nextStatus = $bus->status === 'active'
            ? 'inactive'
            : 'active';

        $bus->update([
            'status' => $nextStatus,
        ]);

        return back()->with(
            'success',
            'Status bus berhasil diperbarui.'
        );
    }
}
