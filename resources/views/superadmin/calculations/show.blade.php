@extends('layouts.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Hasil Pemeringkatan TOPSIS</h3>
            <p class="text-muted mb-0">
                {{ $session->assessment_name }}
            </p>
        </div>

        <a href="{{ route('superadmin.assessments.show', $session) }}"
            class="btn btn-secondary">
            Kembali ke Sesi
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <small class="text-muted">Total Armada</small>
                    <h3>{{ $results->count() }} Bus</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <small class="text-muted">Consistency Ratio AHP</small>
                    <h3>{{ rtrim(rtrim(number_format((float) $run->consistency_ratio, 4, '.', ''), '0'), '.') }}</h3>
                    <span class="badge bg-success">Consistent</span>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <small class="text-muted">Waktu Perhitungan</small>
                    <h5>{{ $run->calculated_at?->format('d/m/Y H:i') }}</h5>
                    <small>{{ $run->calculatedBy->name ?? '-' }}</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <strong>Ranking Prioritas Maintenance Armada</strong>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead>
                    <tr>
                        <th width="70">Peringkat</th>
                        <th>Kode Armada</th>
                        <th>Nilai Preferensi</th>
                        <th>Jarak Positif (D+)</th>
                        <th>Jarak Negatif (D-)</th>
                        <th>Prioritas</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($results as $item)
                    @php
                    $distance = $run->topsisDistances
                    ->firstWhere('bus_id', $item->bus_id);
                    @endphp

                    <tr>
                        <td>
                            @if($item->ranking == 1)
                            <span class="badge bg-danger">1</span>
                            @else
                            <strong>{{ $item->ranking }}</strong>
                            @endif
                        </td>

                        <td>
                            <strong>{{ $item->bus_code_snapshot }}</strong>
                        </td>

                        <td>
                            {{ rtrim(rtrim(number_format((float) $item->preference_value, 8, '.', ''), '0'), '.') }}
                        </td>

                        <td>
                            {{ $distance ? rtrim(rtrim(number_format((float) $distance->distance_positive, 8, '.', ''), '0'), '.') : '-' }}
                        </td>

                        <td>
                            {{ $distance ? rtrim(rtrim(number_format((float) $distance->distance_negative, 8, '.', ''), '0'), '.') : '-' }}
                        </td>

                        <td>
                            @if($item->ranking == 1)
                            <span class="badge bg-danger">Prioritas Utama</span>
                            @elseif($item->ranking <= 3)
                                <span class="badge bg-warning text-dark">Prioritas Tinggi</span>
                                @else
                                <span class="badge bg-secondary">Prioritas Berikutnya</span>
                                @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <strong>Bobot Kriteria AHP yang Digunakan</strong>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Kriteria</th>
                        <th>Atribut</th>
                        <th>Bobot</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($run->criteriaSnapshots as $snapshot)
                    <tr>
                        <td>{{ $snapshot->criterion_code }}</td>
                        <td>{{ $snapshot->criterion_name }}</td>
                        <td>{{ ucfirst($snapshot->attribute) }}</td>
                        <td>{{ rtrim(rtrim(number_format((float) $snapshot->weight, 8, '.', ''), '0'), '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <strong>Solusi Ideal TOPSIS</strong>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kriteria</th>
                        <th>Solusi Ideal Positif (A+)</th>
                        <th>Solusi Ideal Negatif (A-)</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($run->topsisIdealSolutions as $ideal)
                    <tr>
                        <td>
                            {{ $ideal->criterion->code ?? '-' }}
                            - {{ $ideal->criterion->criterion_name ?? '-' }}
                        </td>
                        <td>{{ rtrim(rtrim(number_format((float) $ideal->positive_ideal, 8, '.', ''), '0'), '.') }}</td>
                        <td>{{ rtrim(rtrim(number_format((float) $ideal->negative_ideal, 8, '.', ''), '0'), '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <strong>Detail Matriks Normalisasi dan Terbobot</strong>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Armada</th>
                        <th>Kriteria</th>
                        <th>Nilai Awal</th>
                        <th>Normalisasi</th>
                        <th>Normalisasi Terbobot</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($run->topsisDetails as $detail)
                    <tr>
                        <td>{{ $detail->bus->bus_code ?? '-' }}</td>
                        <td>{{ $detail->criterion->code ?? '-' }}</td>
                        <td>{{ rtrim(rtrim(number_format((float) $detail->raw_score, 4, '.', ''), '0'), '.') }}</td>
                        <td>{{ rtrim(rtrim(number_format((float) $detail->normalized_value, 8, '.', ''), '0'), '.') }}</td>
                        <td>{{ rtrim(rtrim(number_format((float) $detail->weighted_value, 8, '.', ''), '0'), '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection