<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Criteria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class CriteriaController extends Controller
{
    public function index(Request $request)
    {
        $query = Criteria::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('criterion_name', 'like', "%{$search}%");
            });
        }

        $criterias = $query->orderBy('code')->paginate(10)->withQueryString();

        return view('superadmin.criterias.index', compact('criterias'));
    }

    public function create()
    {
        return view('superadmin.criterias.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:criteria,code'],
            'criterion_name' => ['required', 'string', 'max:255'],
            'attribute' => ['required', Rule::in(['benefit', 'cost'])],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        Criteria::create($validated);

        return redirect()
            ->route('superadmin.criterias.index')
            ->with('success', 'Kriteria berhasil ditambahkan.');
    }

    public function edit(Criteria $criteria)
    {
        return view('superadmin.criterias.edit', compact('criteria'));
    }

    public function update(Request $request, Criteria $criteria)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('criteria', 'code')->ignore($criteria->id),
            ],
            'criterion_name' => ['required', 'string', 'max:255'],
            'attribute' => ['required', Rule::in(['benefit', 'cost'])],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ]);

        $criteria->update($validated);

        return redirect()
            ->route('superadmin.criterias.index')
            ->with('success', 'Kriteria berhasil diperbarui.');
    }

    public function toggleStatus(Criteria $criteria)
    {
        $criteria->update([
            'is_active' => !$criteria->is_active,
        ]);

        return back()->with('success', 'Status kriteria berhasil diubah.');
    }

    public function destroy(Criteria $criteria)
    {
        // Lindungi kriteria yang sudah digunakan dalam proses SPK.
        $hasRelatedData =
            DB::table('ahp_comparisons')
                ->where('criterion_a_id', $criteria->id)
                ->orWhere('criterion_b_id', $criteria->id)
                ->exists()
            || DB::table('ahp_weights')->where('criterion_id', $criteria->id)->exists()
            || DB::table('bus_assessments')->where('criterion_id', $criteria->id)->exists()
            || DB::table('calculation_criteria_snapshots')->where('criterion_id', $criteria->id)->exists();

        if ($hasRelatedData) {
            return back()->with(
                'error',
                'Kriteria sudah digunakan dan tidak dapat dihapus. Silakan nonaktifkan kriteria.'
            );
        }

        $criteria->delete();

        return back()->with('success', 'Kriteria berhasil dihapus.');
    }
}
