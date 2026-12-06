@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>a
@extends('layouts.app')

@section('content')
<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Detail Penilaian Bus</h3>
            <p class="text-muted mb-0">
                Sesi: {{ $session->assessment_name }}
            </p>
        </div>

        <a href="{{ route('superadmin.assessments.show', $session) }}"
            class="btn btn-secondary">
            Kembali
        </a>
    </div>

    {{-- Notifikasi --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Informasi Bus --}}
    <div class="card mb-4">
        <div class="card-body">
            <h5>{{ $bus->bus_code }}</h5>

            <p class="mb-1">
                Jenis: {{ $bus->vehicle_type }}
            </p>

            <p class="mb-0">
                Operator: {{ $session->operator->operator_name }}
            </p>
        </div>
    </div>

    {{-- Tabel Penilaian --}}
    <div class="card">
        <div class="card-header">
            <strong>Nilai Kriteria</strong>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="10%">Kode</th>
                        <th>Kriteria</th>
                        <th width="15%">Nilai</th>
                        <th>Keterangan Skala</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($criteria as $criterion)
                        @php
                            $assessment = $assessments->get($criterion->id);
                            $score = $assessment?->score;

                            $label = $criterion->input_type === 'scale'
                                && $score !== null
                                ? (
                                    $criterion->scale_labels[(string)(int)$score]
                                    ?? $criterion->scale_labels[(int)$score]
                                    ?? null
                                )
                                : null;
                        @endphp

                        <tr>
                            <td>{{ $criterion->code }}</td>

                            <td>
                                {{ $criterion->criterion_name }}
                            </td>

                            <td>
                                {{ $score !== null ? (float) $score : '-' }}
                            </td>

                            <td>
                                {{ $label ?? '-' }}
                            </td>

                            <td>
                                {{ $assessment?->notes ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Belum ada kriteria aktif.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Aksi --}}
    <div class="mt-3">
        <a href="{{ route('superadmin.assessments.buses.edit', [$session, $bus]) }}"
            class="btn btn-primary">
            <i class="fas fa-edit"></i>
            Edit Penilaian
        </a>
    </div>

</div>
@endsection

            <h3>Detail Penilaian Bus</h3>
            <p class="text-muted mb-0">
                Sesi: {{ $session->assessment_name }}
            </p>
        </div>
        <a href="{{ route('superadmin.assessments.show', $session) }}"
            class="btn btn-secondary">Kembali</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <h5>{{ $bus->bus_code }}</h5>
            <p class="mb-1">Jenis: {{ $bus->vehicle_type }}</p>
            <p class="mb-0">
                Operator: {{ $session->operator->operator_name }}
            </p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <strong>Nilai Kriteria</strong>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Kriteria</th>
                        <th>Nilai</th>
                        <th>Keterangan Skala</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($criteria as $criterion)
                    @php
                    $assessment = $assessments->get($criterion->id);
                    $score = $assessment?->score;
                    $label = $criterion->input_type === 'scale'
                    ? ($criterion->scale_labels[(string)(int)$score] ?? null)
                    : null;
                    @endphp
                    <tr>
                        <td>{{ $criterion->code }}</td>
                        <td>{{ $criterion->criterion_name }}</td>
                        <td>{{ $score !== null ? (float) $score : '-' }}</td>
                        <td>{{ $label ?? '-' }}</td>
                        <td>{{ $assessment?->notes ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3 d-flex flex-wrap gap-2">
        <a href="{{ route('superadmin.assessments.buses.edit', [$session, $bus]) }}"
            class="btn btn-primary">Edit Penilaian</a>

    </div>
</div>
@endsection