@extends('layouts.app')

@section('title', 'Detail Penilaian')
@section('page-title', 'Penilaian Bus')

@section('page-heading')
<h4>Penilaian Alternatif Armada</h4>
<p>Masukkan nilai setiap bus berdasarkan seluruh kriteria maintenance.</p>
@endsection

@section('content')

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

@if($errors->any())
<div class="alert alert-danger">
    <strong>Penilaian belum berhasil disimpan.</strong>
    <ul class="mb-0 mt-2">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

{{-- INFORMASI SESI --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start flex-wrap">
            <div>
                <h5 class="fw-bold mb-3">
                    {{ $session->assessment_name ?? 'Penilaian Armada' }}
                </h5>

                <div class="row g-3">
                    <div class="col-md-4 mb-3">
                        <small class="text-muted">Operator</small>
                        <div class="fw-semibold">
                            {{ $session->operator->operator_name ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <small class="text-muted">Rute</small>
                        <div class="fw-semibold">
                            {{ $session->route->route_code ?? '-' }}
                            -
                            {{ $session->route->route_name ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-4 mb-3">
                        <small class="text-muted">Jenis Kendaraan</small>
                        <div class="fw-semibold">
                            {{ $session->vehicle_type }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Tanggal Penilaian</small>
                        <div class="fw-semibold">
                            {{ $session->assessed_at?->format('d-m-Y H:i') ?? '-' }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Jumlah Alternatif</small>
                        <div class="fw-semibold">
                            {{ $buses->count() }} Bus
                        </div>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Jumlah Kriteria</small>
                        <div class="fw-semibold">
                            {{ $criteria->count() }} Kriteria
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ route('superadmin.assessments.index') }}"
                class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i>
                Kembali
            </a>
        </div>
    </div>
</div>

{{-- PROGRES PENILAIAN --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        @php
        $progress = $totalRequired > 0
        ? min(100, ($totalFilled / $totalRequired) * 100)
        : 0;
        @endphp

        <div class="d-flex justify-content-between mb-2">
            <strong>Progres Penilaian</strong>
            <span class="fw-semibold">
                {{ $totalFilled }} / {{ $totalRequired }}
                ({{ number_format($progress, 0) }}%)
            </span>
        </div>

        <div class="progress" style="height: 12px;">
            <div class="progress-bar"
                role="progressbar"
                style="width: {{ $progress }}%"
                aria-valuenow="{{ $progress }}"
                aria-valuemin="0"
                aria-valuemax="100">
            </div>
        </div>
    </div>
</div>

@if($buses->isEmpty())

<div class="alert alert-warning">
    <i class="fas fa-info-circle me-2"></i>
    Belum ada bus aktif untuk operator, rute, dan jenis kendaraan pada sesi ini.
    Tambahkan data bus terlebih dahulu.
</div>

@elseif($criteria->isEmpty())

<div class="alert alert-warning">
    Belum ada kriteria aktif. Aktifkan kriteria terlebih dahulu.
</div>

@else

<form action="{{ route('superadmin.assessments.scores.store', $session) }}"
    method="POST">

    @csrf

    @foreach($buses as $bus)

    @php
    $busFilled = 0;

    foreach ($criteria as $criterion) {
    $key = $bus->id . '_' . $criterion->id;

    if ($assessments->has($key)) {
    $busFilled++;
    }
    }
    @endphp

    <div class="card border-0 shadow-sm mb-4">

        {{-- HEADER BUS --}}
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap">

                <div>
                    <h6 class="fw-bold mb-1">
                        <i class="fas fa-bus text-primary me-2"></i>
                        {{ $bus->bus_code }}
                    </h6>

                    <small class="text-muted">
                        {{ $bus->vehicleModel->brand ?? '-' }}
                        {{ $bus->vehicleModel->model_name ?? '' }}
                        | {{ $bus->vehicle_type }}
                    </small>
                </div>

                <span class="badge {{ $busFilled == $criteria->count() ? 'bg-success' : 'bg-warning text-dark' }}">
                    {{ $busFilled }} / {{ $criteria->count() }} Kriteria Terisi
                </span>

            </div>
        </div>

        {{-- FORM NILAI --}}
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="8%">Kode</th>
                            <th width="25%">Kriteria</th>
                            <th width="15%">Atribut</th>
                            <th width="25%">Input Nilai</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($criteria as $criterion)

                        @php
                        $key = $bus->id . '_' . $criterion->id;
                        $existing = $assessments->get($key);
                        @endphp

                        <tr>

                            <td class="fw-bold">
                                {{ $criterion->code }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ $criterion->criterion_name }}
                                </div>
                            </td>

                            <td>
                                @if($criterion->attribute === 'cost')
                                <span class="badge bg-danger">Cost</span>
                                @else
                                <span class="badge bg-success">Benefit</span>
                                @endif
                            </td>


                            <td>
                                @php
                                $inputValue = old(
                                "scores.{$bus->id}.{$criterion->id}",
                                $existing?->score
                                );

                                $scaleLabels = array_values($criterion->scale_labels ?? []);
                                $scaleMin = (int) $criterion->scale_min;
                                $scaleMax = (int) $criterion->scale_max;
                                @endphp

                                @if($criterion->input_type === 'scale')

                                <select
                                    name="scores[{{ $bus->id }}][{{ $criterion->id }}]"
                                    class="form-select"
                                    required>

                                    <option value="">Pilih Nilai</option>

                                    @foreach(range($scaleMin, $scaleMax) as $score)
                                    @php
                                    $label = $scaleLabels[$score - $scaleMin] ?? null;
                                    @endphp

                                    <option
                                        value="{{ $score }}"
                                        @selected((string) $inputValue===(string) $score)>

                                        {{ $score }}
                                        @if($label)
                                        - {{ $label }}
                                        @endif

                                    </option>
                                    @endforeach

                                </select>

                                <small class="text-muted">
                                    Skala {{ $scaleMin }}–{{ $scaleMax }}
                                </small>

                                @else

                                <input
                                    type="number"
                                    name="scores[{{ $bus->id }}][{{ $criterion->id }}]"
                                    class="form-control"
                                    step="any"
                                    min="0"
                                    value="{{ $inputValue }}"
                                    placeholder="Masukkan nilai angka"
                                    required>

                                <small class="text-muted">
                                    Input angka langsung
                                </small>

                                @endif
                            </td>


                            <td>
                                <input
                                    type="text"
                                    name="notes[{{ $bus->id }}][{{ $criterion->id }}]"
                                    class="form-control"
                                    placeholder="Catatan opsional"
                                    value="{{ old(
                                                "notes.{$bus->id}.{$criterion->id}",
                                                $existing?->notes
                                            ) }}">
                            </td>

                        </tr>

                        @endforeach

                    </tbody>

                </table>
            </div>

            <div class="small text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Jenis input dan rentang nilai mengikuti konfigurasi masing-masing kriteria.
            </div>

        </div>
    </div>

    @endforeach

    {{-- TOMBOL SIMPAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">

            <div>
                <strong>Penilaian Armada</strong>
                <div class="text-muted small">
                    Pastikan seluruh kriteria pada setiap bus telah diisi.
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i>
                Simpan / Perbarui Penilaian </button>

        </div>
    </div>

</form>

@endif

@endsection