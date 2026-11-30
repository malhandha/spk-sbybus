<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Route as BusRoute;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RouteController extends Controller
{
    public function index()
    {
        $routes = BusRoute::withCount('buses')
            ->orderBy('route_code')
            ->paginate(10);

        return view('superadmin.routes.index', compact('routes'));
    }

    public function create()
    {
        return view('superadmin.routes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'route_code' => ['required', 'string', 'max:50', 'unique:routes,route_code'],
            'route_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        BusRoute::create($validated);

        return redirect()
            ->route('superadmin.routes.index')
            ->with('success', 'Rute berhasil ditambahkan.');
    }

    public function edit(BusRoute $route)
    {
        return view('superadmin.routes.edit', compact('route'));
    }

    public function update(Request $request, BusRoute $route)
    {
        $validated = $request->validate([
            'route_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('routes', 'route_code')->ignore($route->id),
            ],
            'route_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $route->update($validated);

        return redirect()
            ->route('superadmin.routes.index')
            ->with('success', 'Rute berhasil diperbarui.');
    }

    public function destroy(BusRoute $route)
    {
        if ($route->buses()->exists()) {
            return back()->with(
                'error',
                'Rute tidak dapat dihapus karena masih digunakan oleh data bus.'
            );
        }

        $route->delete();

        return redirect()
            ->route('superadmin.routes.index')
            ->with('success', 'Rute berhasil dihapus.');
    }

    public function toggleStatus(BusRoute $route)
    {
        $route->update([
            'status' => $route->status === 'active'
                ? 'inactive'
                : 'active',
        ]);

        return back()->with('success', 'Status rute berhasil diperbarui.');
    }
}
