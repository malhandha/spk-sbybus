<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Criteria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

        $criterias = $query->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        return view('superadmin.criterias.index', compact('criterias'));
    }

    public function create()
    {
        return view('superadmin.criterias.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateCriteria($request);

        Criteria::create($this->prepareData($validated));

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
        $validated = $this->validateCriteria($request, $criteria);

        $criteria->update($this->prepareData($validated));

        return redirect()
            ->route('superadmin.criterias.index')
            ->with('success', 'Kriteria berhasil diperbarui.');
    }

    private function validateCriteria(Request $request, ?Criteria $criteria = null): array
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('criteria', 'code')->ignore($criteria?->id),
            ],
            'criterion_name' => ['required', 'string', 'max:255'],
            'attribute' => ['required', Rule::in(['benefit', 'cost'])],
            'input_type' => ['required', Rule::in(['number', 'scale'])],

            'scale_min' => [
                'required_if:input_type,scale',
                'nullable',
                'integer',
                'min:1',
            ],
            'scale_max' => [
                'required_if:input_type,scale',
                'nullable',
                'integer',
                'gt:scale_min',
            ],
            'scale_labels' => ['nullable', 'string'],

            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
        ], [
            'input_type.required' => 'Pilih metode input nilai.',
            'scale_min.required_if' => 'Nilai minimum skala wajib diisi.',
            'scale_max.required_if' => 'Nilai maksimum skala wajib diisi.',
            'scale_max.gt' => 'Nilai maksimum harus lebih besar dari minimum.',
        ]);

        if ($validated['input_type'] === 'scale') {
            $labels = preg_split(
                '/\r\n|\r|\n/',
                $validated['scale_labels'] ?? ''
            );

            $labels = array_map('trim', $labels);
            $labels = array_values($labels);

            $labels = array_slice(
                $labels,
                0,
                $validated['scale_max'] - $validated['scale_min'] + 1
            );

            foreach ($labels as $label) {
                if (mb_strlen($label) > 255) {
                    throw ValidationException::withMessages([
                        'scale_labels' => 'Setiap keterangan skala maksimal 255 karakter.',
                    ]);
                }
            }

            $validated['scale_labels'] = $labels;
        }

        return $validated;
    }

    private function prepareData(array $validated): array
    {
        if ($validated['input_type'] === 'number') {
            $validated['scale_min'] = null;
            $validated['scale_max'] = null;
            $validated['scale_labels'] = null;
        }

        return $validated;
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
        $hasRelatedData =
            DB::table('ahp_comparisons')
                ->where('criterion_a_id', $criteria->id)
                ->orWhere('criterion_b_id', $criteria->id)
                ->exists()
            || DB::table('ahp_weights')
                ->where('criterion_id', $criteria->id)
                ->exists()
            || DB::table('bus_assessments')
                ->where('criterion_id', $criteria->id)
                ->exists()
            || DB::table('calculation_criteria_snapshots')
                ->where('criterion_id', $criteria->id)
                ->exists();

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
