@extends('layouts.app')

@section('title', 'Detail Penilaian')
@section('page-title', 'Detail Penilaian')

@section('page-heading')
<h4>Detail Sesi Penilaian</h4>
<p>Masukkan nilai setiap bus berdasarkan kriteria maintenance.</p>
@endsection

@section('content')

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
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

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-start">
            <div>
                <h5 class="fw-bold mb-3">
                    {{ $session->assessment_name ?? 'Penilaian Armada' }}
                </h5>

                <div class="row g-3">
                    <div class="col-md-4">
                        <small class="text-muted">Operator</small>
                        <div class="fw-semibold">{{ $session->operator->operator_name }}</div>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Rute</small>
                        <div class="fw-semibold">
                            {{ $session->route->route_code }} - {{ $session->route->route_name }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <small class="text-muted">Tipe Kendaraan</small>
                        <div class="fw-semibold">{{ $session->vehicle_type }}</div>
                    </div>
                </div>
            </div>

            <a href="{{ route('superadmin.assessments.index') }}"
                class="btn btn-outline-secondary btn-sm">
                Kembali
            </a>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-2">
            <strong>Progres Penilaian</strong>
            <span>{{ $totalFilled }} / {{ $totalRequired }}</span>
        </div>

        <div class="progress-bar"
            role="progressbar"
            style="width: {{ $totalRequired > 0 ? min(100, ($totalFilled / $totalRequired) * 100) : 0 }}%">
        </div>
    </div>
</div>

@if($buses->isEmpty())
<div class="alert alert-warning">
    <i class="fas fa-info-circle me-2"></i>
    Belum ada bus aktif untuk operator, rute, dan tipe kendaraan pada sesi ini.
    Tambahkan data bus terlebih dahulu sebelum melakukan penilaian.
</div>
@elseif($criteria->isEmpty())
<div class="alert alert-warning">
    Belum ada kriteria aktif untuk penilaian.
</div>
@else

<form action="{{ route('superadmin.assessments.scores.store', $session) }}"
    method="POST">
    @csrf

    @foreach($buses as $bus)
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <strong>
                <i class="fas fa-bus me-2 text-primary"></i>
                {{ $bus->bus_code }}
            </strong>
            <span class="text-muted small ms-2">
                {{ $bus->vehicle_type }}
            </span>
        </div>

        <div class="card-body">
            <div class="row g-3">
                @foreach($criteria as $criterion)
                @php
                $key = $bus->id . '_' . $criterion->id;
                $existing = $assessments->get($key);
                @endphp

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        {{ $criterion->code }} - {{ $criterion->criterion_name }}
                    </label>

                    <select
                        name="scores[{{ $bus->id }}][{{ $criterion->id }}]"
                        class="form-select"
                        required>

                        <option value="">Pilih Nilai</option>

                        @foreach(range(1, 5) as $score)
                        <option value="{{ $score }}"
                            @selected(old( "scores.{$bus->id}.{$criterion->id}" ,
                            $existing?->score
                            ) == $score)>
                            {{ $score }}
                        </option>
                        @endforeach
                    </select>

                    <small class="text-muted">
                        {{ $criterion->attribute === 'cost'
                                    ? 'Nilai rendah = prioritas maintenance lebih tinggi.'
                                    : 'Nilai tinggi = prioritas maintenance lebih tinggi.' }}
                    </small>

                    <input
                        type="text"
                        name="notes[{{ $bus->id }}][{{ $criterion->id }}]"
                        class="form-control form-control-sm mt-2"
                        placeholder="Catatan (opsional)"
                        value="{{ old(
                                    "notes.{$bus->id}.{$criterion->id}",
                                    $existing?->notes
                                ) }}">
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endforeach

    <div class="d-flex justify-content-end mb-4">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-1"></i>
            Simpan Seluruh Penilaian
        </button>
    </div>
</form>

@endif

@endsection