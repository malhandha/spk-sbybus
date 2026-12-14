@extends('layouts.app')

@section('title', isset($run) ? 'Detail Hasil Perhitungan TOPSIS' : 'Detail Penilaian')
@section('page-title', isset($run) ? 'Detail Hasil Perhitungan SPK' : 'Penilaian Bus')

@section('page-heading')
    @isset($run)
        <h4>Detail Perhitungan &amp; Hasil Ranking TOPSIS</h4>
        <p>Penelusuran lengkap tahapan perhitungan AHP–TOPSIS dan rekomendasi prioritas pemeliharaan.</p>
    @else
        <h4>Penilaian Alternatif Armada</h4>
        <p>Masukkan nilai setiap bus berdasarkan seluruh kriteria maintenance dan jalankan perhitungan TOPSIS.</p>
    @endisset
@endsection

@section('content')
@php
    $roleName = strtolower(trim(auth()->user()?->role?->name ?? ''));
    $canEditScore = in_array($roleName, ['superadmin', 'admin', 'user'], true);
    $canCalculate = in_array($roleName, ['superadmin', 'admin'], true);
    $canExport = in_array($roleName, ['superadmin', 'admin', 'manager', 'kepala cabang'], true);
@endphp

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">
    <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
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

{{-- ===================================================================== --}}
{{-- MODE 1: TAMPILAN HASIL PERHITUNGAN TOPSIS & INSIGHT (JIKA $run ADA)    --}}
{{-- ===================================================================== --}}
@isset($run)

    {{-- 1. HEADER & METADATA EKSEKUSI --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold mb-1">{{ $session->assessment_name ?? 'Penilaian Armada' }}</h5>
                    <p class="text-muted small mb-3">
                        Dihitung pada {{ $run->calculated_at?->format('d/m/Y H:i') ?? $run->created_at?->format('d/m/Y H:i') }}
                        oleh <strong>{{ $run->calculatedBy->name ?? '-' }}</strong>
                    </p>

                    <div class="row g-3">
                        <div class="col-auto">
                            <small class="text-muted d-block">Operator</small>
                            <span class="fw-semibold">{{ $session->operator->operator_name ?? '-' }}</span>
                        </div>
                        <div class="col-auto">
                            <small class="text-muted d-block">Rute</small>
                            <span class="badge bg-primary-subtle text-primary">
                                {{ $session->route->route_code ?? '-' }} - {{ $session->route->route_name ?? '-' }}
                            </span>
                        </div>
                        <div class="col-auto">
                            <small class="text-muted d-block">Tipe Kendaraan</small>
                            <span class="fw-semibold">{{ $session->vehicle_type }}</span>
                        </div>
                        <div class="col-auto">
                            <small class="text-muted d-block">Profil AHP &amp; CR</small>
                            <span class="fw-semibold">{{ $run->profile->profile_name ?? '-' }}</span>
                            <span class="badge bg-success ms-1">
                                CR: {{ number_format((float) $run->consistency_ratio, 4) }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    @if($canExport && Route::has('superadmin.reporting.pdf'))
                    <a href="{{ route('superadmin.reporting.pdf', $run) }}"
                        class="btn btn-danger btn-sm" target="_blank">
                        <i class="fas fa-file-pdf me-1"></i> Export PDF
                    </a>
                    @endif

                    @if($canExport && Route::has('superadmin.reporting.excel'))
                    <a href="{{ route('superadmin.reporting.excel', $run) }}"
                        class="btn btn-success btn-sm">
                        <i class="fas fa-file-excel me-1"></i> Export Excel
                    </a>
                    @endif

                    <a href="{{ route('superadmin.assessments.show', $session) }}"
                        class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Sesi
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. INSIGHT & REKOMENDASI PENGAMBIL KEPUTUSAN --}}
    <div class="card border-0 shadow-sm mb-4 border-start border-4 border-warning">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-lightbulb text-warning me-2"></i>
                Insight &amp; Rekomendasi Pengambil Keputusan
            </h6>
            <small class="text-muted">Interpretasi otomatis hasil pemeringkatan untuk mendukung tindakan pemeliharaan</small>
        </div>

        <div class="card-body">
            <div class="alert alert-primary border-0 mb-3">
                <i class="fas fa-chart-line me-2"></i>
                <strong>Ringkasan Eksekutif:</strong> {{ $insights['executive_summary'] }}
            </div>

            <div class="list-group list-group-flush">
                @foreach($insights['items'] as $insight)
                <div class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="pe-2">
                        <span class="badge bg-dark me-2">#{{ $insight['rank'] }}</span>
                        <span>{{ $insight['sentence'] }}</span>
                    </div>
                    <span class="badge bg-{{ $insight['badge'] }} px-3 py-2">
                        {{ $insight['urgency'] }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- 3. HASIL PEMERINGKATAN AKHIR (RANKING TOPSIS) --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-trophy text-primary me-2"></i>
                Hasil Akhir Pemeringkatan Prioritas Maintenance (Nilai Preferensi V<sub>i</sub>)
            </h6>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="10%">Peringkat</th>
                        <th width="15%">Kode Bus</th>
                        <th width="25%">Model Kendaraan</th>
                        <th width="15%">Jarak Positif (D<sup>+</sup>)</th>
                        <th width="15%">Jarak Negatif (D<sup>-</sup>)</th>
                        <th width="20%">Nilai Preferensi (V<sub>i</sub>)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($run->results as $result)
                    @php
                        $dist = $distancesMap->get($result->bus_id);
                        $isTop = (int) $result->ranking === 1;
                    @endphp
                    <tr class="{{ $isTop ? 'table-warning fw-semibold' : '' }}">
                        <td>
                            @if($isTop)
                                <span class="badge bg-danger fs-6">Rank #1</span>
                            @else
                                <span class="badge bg-secondary">Rank #{{ $result->ranking }}</span>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $result->bus->bus_code ?? '-' }}</td>
                        <td>
                            {{ $result->bus->vehicleModel->brand ?? '-' }}
                            {{ $result->bus->vehicleModel->model_name ?? '' }}
                        </td>
                        <td>{{ number_format((float) ($dist->distance_positive ?? 0), 6) }}</td>
                        <td>{{ number_format((float) ($dist->distance_negative ?? 0), 6) }}</td>
                        <td class="fw-bold text-primary">
                            {{ number_format((float) $result->preference_value, 6) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- 4. SNAPSHOT BOBOT KRITERIA AHP --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-balance-scale text-primary me-2"></i>
                Tahap 1: Snapshot Bobot Kriteria AHP yang Digunakan
            </h6>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Atribut</th>
                        <th>Bobot Prioritas (w<sub>j</sub>)</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($criteria as $crit)
                    <tr>
                        <td class="fw-bold">{{ $crit->criterion_code }}</td>
                        <td>{{ $crit->criterion_name }}</td>
                        <td>
                            @if($crit->attribute === 'cost')
                                <span class="badge bg-danger">Cost</span>
                            @else
                                <span class="badge bg-success">Benefit</span>
                            @endif
                        </td>
                        <td>{{ number_format((float) $crit->weight, 8) }}</td>
                        <td>{{ number_format((float) $crit->weight * 100, 4) }}%</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- 5. MATRIKS KEPUTUSAN AWAL (X) --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-table text-primary me-2"></i>
                Tahap 2: Matriks Keputusan (X)
            </h6>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Alternatif Bus</th>
                        @foreach($criteria as $crit)
                        <th class="text-center">
                            {{ $crit->criterion_code }}
                            <div class="small text-muted fw-normal">{{ $crit->criterion_name }}</div>
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($buses as $bus)
                    <tr>
                        <td class="fw-bold">{{ $bus->bus_code }}</td>
                        @foreach($criteria as $crit)
                        @php $cell = $detailsMap->get($bus->id . '_' . $crit->criterion_id); @endphp
                        <td class="text-center">{{ number_format((float) ($cell->raw_score ?? 0), 2) }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- 6. MATRIKS NORMALISASI EUCLIDEAN (R) --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-calculator text-primary me-2"></i>
                Tahap 3: Matriks Keputusan Ternormalisasi (R)
            </h6>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Alternatif Bus</th>
                        @foreach($criteria as $crit)
                        <th class="text-center">{{ $crit->criterion_code }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($buses as $bus)
                    <tr>
                        <td class="fw-bold">{{ $bus->bus_code }}</td>
                        @foreach($criteria as $crit)
                        @php $cell = $detailsMap->get($bus->id . '_' . $crit->criterion_id); @endphp
                        <td class="text-center">{{ number_format((float) ($cell->normalized_value ?? 0), 6) }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- 7. MATRIKS TERBOBOT (Y) & SOLUSI IDEAL (A+ / A-) --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-layer-group text-primary me-2"></i>
                Tahap 4: Matriks Ternormalisasi Terbobot (Y) &amp; Solusi Ideal (A<sup>+</sup>, A<sup>-</sup>)
            </h6>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Alternatif / Solusi Ideal</th>
                        @foreach($criteria as $crit)
                        <th class="text-center">
                            {{ $crit->criterion_code }}
                            <span class="badge {{ $crit->attribute === 'cost' ? 'bg-danger' : 'bg-success' }}">
                                {{ ucfirst($crit->attribute) }}
                            </span>
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($buses as $bus)
                    <tr>
                        <td class="fw-bold">{{ $bus->bus_code }}</td>
                        @foreach($criteria as $crit)
                        @php $cell = $detailsMap->get($bus->id . '_' . $crit->criterion_id); @endphp
                        <td class="text-center">{{ number_format((float) ($cell->weighted_value ?? 0), 6) }}</td>
                        @endforeach
                    </tr>
                    @endforeach

                    <tr class="table-success fw-semibold">
                        <td>Solusi Ideal Positif (A<sup>+</sup>)</td>
                        @foreach($criteria as $crit)
                        @php $ideal = $idealMap->get($crit->criterion_id); @endphp
                        <td class="text-center">{{ number_format((float) ($ideal->positive_ideal ?? 0), 6) }}</td>
                        @endforeach
                    </tr>

                    <tr class="table-danger fw-semibold">
                        <td>Solusi Ideal Negatif (A<sup>-</sup>)</td>
                        @foreach($criteria as $crit)
                        @php $ideal = $idealMap->get($crit->criterion_id); @endphp
                        <td class="text-center">{{ number_format((float) ($ideal->negative_ideal ?? 0), 6) }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

{{-- ===================================================================== --}}
{{-- MODE 2: TAMPILAN INPUT NILAI SESI & EKSEKUSI TOPSIS (JIKA $run KOSONG) --}}
{{-- ===================================================================== --}}
@else

    {{-- INFORMASI SESI --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold mb-3">{{ $session->assessment_name ?? 'Penilaian Armada' }}</h5>

                    <div class="row g-3">
                        <div class="col-md-4 mb-2">
                            <small class="text-muted">Operator</small>
                            <div class="fw-semibold">{{ $session->operator->operator_name ?? '-' }}</div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <small class="text-muted">Rute</small>
                            <div class="fw-semibold">
                                {{ $session->route->route_code ?? '-' }} - {{ $session->route->route_name ?? '-' }}
                            </div>
                        </div>
                        <div class="col-md-4 mb-2">
                            <small class="text-muted">Jenis Kendaraan</small>
                            <div class="fw-semibold">{{ $session->vehicle_type }}</div>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Tanggal Penilaian</small>
                            <div class="fw-semibold">{{ $session->assessed_at?->format('d-m-Y H:i') ?? '-' }}</div>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Jumlah Alternatif</small>
                            <div class="fw-semibold">{{ $buses->count() }} Bus</div>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted">Jumlah Kriteria</small>
                            <div class="fw-semibold">{{ $criteria->count() }} Kriteria</div>
                        </div>
                    </div>
                </div>

                <a href="{{ route('superadmin.assessments.index') }}"
                    class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    {{-- PROGRES PENILAIAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            @php
                $progress = ($totalRequired ?? 0) > 0
                    ? min(100, ($totalFilled / $totalRequired) * 100)
                    : 0;
            @endphp

            <div class="d-flex justify-content-between mb-2">
                <strong>Progres Penilaian</strong>
                <span class="fw-semibold">
                    {{ $totalFilled }} / {{ $totalRequired }} ({{ number_format($progress, 0) }}%)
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

    {{-- PANEL JALANKAN PERHITUNGAN TOPSIS & RIWAYAT HASIL --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">
                <i class="fas fa-calculator text-primary me-2"></i>
                Perhitungan Pemeringkatan TOPSIS &amp; Riwayat Hasil
            </h6>
        </div>
        <div class="card-body">
            @if($canCalculate)
                @if($totalRequired > 0 && $totalFilled < $totalRequired)
                    <div class="alert alert-warning mb-3">
                        Lengkapi seluruh penilaian kriteria pada setiap bus terlebih dahulu sebelum menjalankan perhitungan TOPSIS.
                    </div>
                @elseif($ahpProfiles->isEmpty())
                    <div class="alert alert-warning mb-3">
                        Belum ada profil AHP yang berstatus <strong>Consistent</strong> untuk operator, rute, dan jenis kendaraan ini.
                    </div>
                @else
                    <form action="{{ route('superadmin.assessments.calculate', $session) }}" method="POST" class="row g-3 align-items-end mb-4">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Pilih Profil Bobot AHP</label>
                            <select name="ahp_profile_id" class="form-select" required>
                                <option value="">-- Pilih Profil AHP Konsisten --</option>
                                @foreach($ahpProfiles as $profile)
                                <option value="{{ $profile->id }}">
                                    {{ $profile->profile_name }} (CR: {{ number_format((float) $profile->consistency_ratio, 4) }})
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="fas fa-play me-1"></i> Hitung TOPSIS
                            </button>
                        </div>
                    </form>
                @endif
            @endif

            @if($session->calculationRuns->isNotEmpty())
                <h6 class="fw-semibold mb-2">Riwayat Hasil Perhitungan</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Waktu Hitung</th>
                                <th>CR Snapshot</th>
                                <th>Status</th>
                                <th width="190">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($session->calculationRuns->sortByDesc('id')->values() as $idx => $calcRun)
                            <tr>
                                <td>{{ $idx + 1 }}</td>
                                <td>{{ $calcRun->calculated_at?->format('d/m/Y H:i') ?? $calcRun->created_at?->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-success">
                                        {{ number_format((float) $calcRun->consistency_ratio, 4) }}
                                    </span>
                                </td>
                                <td>{{ ucfirst($calcRun->calculation_status ?? 'completed') }}</td>
                                <td>
                                    <a href="{{ route('superadmin.assessments.results.show', [$session, $calcRun]) }}"
                                        class="btn btn-sm btn-primary">
                                        <i class="fas fa-eye me-1"></i> Lihat Hasil &amp; Insight
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted small mb-0">Belum ada riwayat perhitungan TOPSIS untuk sesi ini.</p>
            @endif
        </div>
    </div>

    {{-- FORM INPUT NILAI ALTERNATIF BUS --}}
    @if($buses->isEmpty())
    <div class="alert alert-warning">
        <i class="fas fa-info-circle me-2"></i>
        Belum ada bus aktif untuk operator, rute, dan jenis kendaraan pada sesi ini.
    </div>
    @elseif($criteria->isEmpty())
    <div class="alert alert-warning">
        Belum ada kriteria aktif. Aktifkan kriteria terlebih dahulu.
    </div>
    @else
    <form action="{{ route('superadmin.assessments.scores.store', $session) }}" method="POST">
        @csrf

        @foreach($buses as $bus)
        @php
            $busFilled = 0;
            foreach ($criteria as $criterion) {
                if ($assessments->has($bus->id . '_' . $criterion->id)) {
                    $busFilled++;
                }
            }
        @endphp

        <div class="card border-0 shadow-sm mb-4">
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
                                $inputValue = old("scores.{$bus->id}.{$criterion->id}", $existing?->score);
                                $scaleLabels = array_values($criterion->scale_labels ?? []);
                                $scaleMin = (int) $criterion->scale_min;
                                $scaleMax = (int) $criterion->scale_max;
                            @endphp
                            <tr>
                                <td class="fw-bold">{{ $criterion->code }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $criterion->criterion_name }}</div>
                                </td>
                                <td>
                                    @if($criterion->attribute === 'cost')
                                        <span class="badge bg-danger">Cost</span>
                                    @else
                                        <span class="badge bg-success">Benefit</span>
                                    @endif
                                </td>
                                <td>
                                    @if($criterion->input_type === 'scale')
                                        <select name="scores[{{ $bus->id }}][{{ $criterion->id }}]"
                                            class="form-select"
                                            @disabled(!$canEditScore)
                                            required>
                                            <option value="">Pilih Nilai</option>
                                            @foreach(range($scaleMin, $scaleMax) as $score)
                                                @php $label = $scaleLabels[$score - $scaleMin] ?? null; @endphp
                                                <option value="{{ $score }}" @selected((string) $inputValue === (string) $score)>
                                                    {{ $score }} @if($label) - {{ $label }} @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">Skala {{ $scaleMin }}–{{ $scaleMax }}</small>
                                    @else
                                        <input type="number"
                                            name="scores[{{ $bus->id }}][{{ $criterion->id }}]"
                                            class="form-control"
                                            step="any"
                                            min="0"
                                            value="{{ $inputValue }}"
                                            placeholder="Masukkan nilai angka"
                                            @disabled(!$canEditScore)
                                            required>
                                        <small class="text-muted">Input angka langsung</small>
                                    @endif
                                </td>
                                <td>
                                    <input type="text"
                                        name="notes[{{ $bus->id }}][{{ $criterion->id }}]"
                                        class="form-control"
                                        placeholder="Catatan opsional"
                                        @disabled(!$canEditScore)
                                        value="{{ old("notes.{$bus->id}.{$criterion->id}", $existing?->notes) }}">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endforeach

        @if($canEditScore)
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <strong>Penilaian Armada</strong>
                    <div class="text-muted small">Pastikan seluruh kriteria pada setiap bus telah diisi.</div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan / Perbarui Penilaian
                </button>
            </div>
        </div>
        @endif
    </form>
    @endif

@endisset
@endsection