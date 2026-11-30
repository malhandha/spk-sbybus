
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Hasil Perhitungan AHP</h3>
            <p class="text-muted mb-0">{{ $ahp->profile_name }}</p>
        </div>
        <a href="{{ route('superadmin.ahp.comparisons', $ahp) }}"
           class="btn btn-outline-primary">Ubah Matriks</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(!$result)
        <div class="alert alert-warning">
            Matriks belum lengkap. Silakan lengkapi seluruh perbandingan.
        </div>
    @else
        @if($result['is_consistent'])
            <div class="alert alert-success">
                <strong>Matriks konsisten.</strong>
                Bobot kriteria berhasil disimpan dan dapat digunakan untuk TOPSIS.
            </div>
        @else
            <div class="alert alert-danger">
                <strong>Matriks belum konsisten.</strong>
                Nilai CR lebih besar dari 0,10. Tinjau kembali penilaian
                perbandingan kriteria sebelum bobot digunakan.
            </div>
        @endif

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Lambda Maksimum</div>
                        <h4>{{ number_format($result['lambda_max'], 6) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Consistency Index (CI)</div>
                        <h4>{{ number_format($result['ci'], 6) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Random Index (RI)</div>
                        <h4>{{ number_format($result['ri'], 6) }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="text-muted small">Consistency Ratio (CR)</div>
                        <h4>{{ number_format($result['cr'], 6) }}</h4>
                        <small class="text-muted">Batas konsistensi: 0,10</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">
                Matriks Perbandingan
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered text-center">
                    <thead class="table-light">
                        <tr>
                            <th>Kriteria</th>
                            @foreach($criteria as $criterion)
                                <th>{{ $criterion->code }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($criteria as $row)
                            <tr>
                                <th>{{ $row->code }}</th>
                                @foreach($criteria as $column)
                                    <td>
                                        {{ number_format(
                                            $matrix[$row->code][$column->code],
                                            4
                                        ) }}
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">
                Bobot Prioritas Kriteria
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Kriteria</th>
                            <th>Geometric Mean</th>
                            <th>Bobot</th>
                            <th>Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($criteria as $criterion)
                            @php
                                $code = $criterion->code;
                                $weight = $result['weights'][$code];
                                $product = 1;

                                foreach($criteria as $column) {
                                    $product *= $matrix[$code][$column->code];
                                }

                                $geometricMean = pow(
                                    $product,
                                    1 / $criteria->count()
                                );
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $criterion->code }}</strong>
                                    - {{ $criterion->criterion_name }}
                                </td>
                                <td>{{ number_format($geometricMean, 6) }}</td>
                                <td>{{ number_format($weight, 8) }}</td>
                                <td>{{ number_format($weight * 100, 4) }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-light fw-bold">
                            <td colspan="3">Total Bobot</td>
                            <td>100%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-bold">
                Diagnosis Ketidakkonsistenan Perbandingan
            </div>
            <div class="card-body table-responsive">
                @if(count($result['diagnostics']) > 0)
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Kombinasi</th>
                                <th>Nilai Aktual</th>
                                <th>Nilai Ekspektasi</th>
                                <th>Deviasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(array_slice($result['diagnostics'], 0, 10) as $item)
                                <tr>
                                    <td>{{ implode(' - ', $item['criteria']) }}</td>
                                    <td>{{ number_format($item['actual_value'], 4) }}</td>
                                    <td>{{ number_format($item['expected_value'], 4) }}</td>
                                    <td>{{ number_format($item['deviation'], 6) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <small class="text-muted">
                        Deviasi terbesar ditampilkan terlebih dahulu.
                        Diagnosis merupakan petunjuk evaluasi, bukan rekomendasi
                        untuk mengubah penilaian ahli secara otomatis.
                    </small>
                @else
                    <p class="text-muted mb-0">Tidak ada diagnosis yang tersedia.</p>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
