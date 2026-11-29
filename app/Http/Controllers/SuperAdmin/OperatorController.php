<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Operator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OperatorController extends Controller
{
    public function index(Request $request)
    {
        $query = Operator::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where('operator_name', 'like', "%{$search}%");
        }

        $operators = $query->latest()->paginate(10)->withQueryString();

        return view('superadmin.operators.index', compact('operators'));
    }

    public function create()
    {
        return view('superadmin.operators.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'operator_name' => ['required', 'string', 'max:255', 'unique:operators,operator_name'],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        Operator::create($validated);

        return redirect()
            ->route('superadmin.operators.index')
            ->with('success', 'Operator berhasil ditambahkan.');
    }

    public function edit(Operator $operator)
    {
        return view('superadmin.operators.edit', compact('operator'));
    }

    public function update(Request $request, Operator $operator)
    {
        $validated = $request->validate([
            'operator_name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('operators', 'operator_name')->ignore($operator->id),
            ],
            'description' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ]);

        $operator->update($validated);

        return redirect()
            ->route('superadmin.operators.index')
            ->with('success', 'Data operator berhasil diperbarui.');
    }

    public function toggleStatus(Operator $operator)
    {
        $operator->update([
            'status' => $operator->status === 'active' ? 'inactive' : 'active',
        ]);

        return back()->with('success', 'Status operator berhasil diubah.');
    }

    public function destroy(Operator $operator)
    {
        // Jangan hapus operator yang masih digunakan data lain.
        $hasRelatedData =
            DB::table('users')->where('operator_id', $operator->id)->exists()
            || DB::table('buses')->where('operator_id', $operator->id)->exists()
            || DB::table('assessment_sessions')->where('operator_id', $operator->id)->exists()
            || DB::table('calculation_runs')->where('operator_id', $operator->id)->exists()
            || DB::table('ahp_profiles')->where('operator_id', $operator->id)->exists();

        if ($hasRelatedData) {
            return back()->with('error', 'Operator tidak dapat dihapus karena masih memiliki data terkait. Ubah statusnya menjadi nonaktif.');
        }

        $operator->delete();

        return back()->with('success', 'Operator berhasil dihapus.');
    }
}
