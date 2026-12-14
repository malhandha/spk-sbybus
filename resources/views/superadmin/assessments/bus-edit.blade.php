@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Input / Edit Penilaian Bus</h3>
            <p class="text-muted mb-0">{{ $bus->bus_code }}</p>
        </div>
        <a href="{{ route('superadmin.assessments.buses.show', [$session, $bus]) }}"
            class="btn btn-secondary">Kembali</a>
    </div>

    @if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa input berikut:</strong>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST"
        action="{{ route('superadmin.assessments.buses.scores.store', [$session, $bus]) }}">
        @csrf

        @foreach($criteria as $criterion)
        @php
        $assessment = $assessments->get($criterion->id);
        $value = old("scores.{$criterion->id}.score", $assessment?->score);
        $notes = old("scores.{$criterion->id}.notes", $assessment?->notes);
        @endphp

        <div class="card mb-3">
            <div class="card-header">
                <strong>{{ $criterion->code }} - {{ $criterion->criterion_name }}</strong>
                <span class="badge bg-secondary ms-2">
                    {{ ucfirst($criterion->attribute) }}
                </span>
            </div>

            <div class="card-body">
                <label class="form-label">Nilai</label>

                @if($criterion->input_type === 'scale')
                <select name="scores[{{ $criterion->id }}][score]"
                    class="form-select" required>
                    <option value="">Pilih nilai</option>

                    @for($i = $criterion->scale_min; $i <= $criterion->scale_max; $i++)
                        @php
                        $labelIndex = $i - $criterion->scale_min;
                        $scaleLabel = $criterion->scale_labels[$labelIndex] ?? '-';
                        @endphp
                        <option value="{{ $i }}"
                            @selected((string)$value===(string)$i)>
                            {{ $i }} - {{ $scaleLabel }}
                        </option>
                        @endfor
                </select>
                @else
                <input type="number"
                    name="scores[{{ $criterion->id }}][score]"
                    class="form-control"
                    value="{{ $value }}"
                    min="0"
                    step="any"
                    required>
                @endif

                <label class="form-label mt-3">Catatan (opsional)</label>
                <textarea name="scores[{{ $criterion->id }}][notes]"
                    class="form-control"
                    rows="2">{{ $notes }}</textarea>
            </div>
        </div>
        @endforeach

        <div class="d-flex gap-2 mb-4">
            <button type="submit" class="btn btn-success">
                Simpan Penilaian Bus
            </button>

            <a href="{{ route('superadmin.assessments.buses.show', [$session, $bus]) }}"
                class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection