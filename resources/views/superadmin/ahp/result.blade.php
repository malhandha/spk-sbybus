@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Hasil Perhitungan AHP</h3>
            <p class="text-muted mb-0">{{ $ahp->profile_name }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('superadmin.ahp.comparisons', $ahp) }}"
                class="btn btn-outline-primary">Ubah Matriks</a>
            <a href="{{ route('superadmin.ahp.index') }}"
                class="btn btn-secondary">Kembali</a>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(!$result)
    <div class="alert alert-warning">
        Matriks belum lengkap. Silakan lengkapi seluruh perbandingan.
    </div>
    @else
    @php
        $n = $criteria->count();
        $weights = $result['weights'];

        // 1. Hitung total tiap kolom matriks perbandingan
        $columnTotals = [];
        foreach ($criteria as $col) {
            $sum = 0;
            foreach ($criteria as $row) {
                $sum += (float) $matrix[$row->code][$col->code];
            }
            $columnTotals[$col->code] = $sum;
        }

        // 2. Hitung normalisasi matriks AHP & bobot prioritas (rata-rata baris)
        $normalized = [];
        $priorityWeights = [];
        foreach ($criteria as $row) {
            $rowSum = 0;
            foreach ($criteria as $col) {
                $val = $columnTotals[$col->code] > 0
                    ? (float) $matrix[$row->code][$col->code] / $columnTotals[$col->code]
                    : 0;
                $normalized[$row->code][$col->code] = $val;
                $rowSum += $val;
            }
            // Gunakan bobot dari controller jika tersedia, atau fallback ke rata-rata baris
            $priorityWeights[$row->code] = isset($weights[$row->code])
                ? (float) $weights[$row->code]
                : ($n > 0 ? $rowSum / $n : 0);
        }

        // 3. Hitung WSV (Weighted Sum Vector) & CV (Consistency Vector)
        $wsvMatrix = [];
        $wsvTotals = [];
        $consistencyVectors = [];
        foreach ($criteria as $row) {
            $rowWsv = 0;
            foreach ($criteria as $col) {
                $term = (float) $matrix[$row->code][$col->code] * $priorityWeights[$col->code];
                $wsvMatrix[$row->code][$col->code] = $term;
                $rowWsv += $term;
            }
            $wsvTotals[$row->code] = $rowWsv;
            $consistencyVectors[$row->code] = $priorityWeights[$row->code] > 0
                ? $rowWsv / $priorityWeights[$row->code]
                : 0;
        }

        $riTable = [
            1 => 0.00, 2 => 0.00, 3 => 0.58, 4 => 0.90, 5 => 1.12,
            6 => 1.24, 7 => 1.32, 8 => 1.41, 9 => 1.45, 10 => 1.49,
        ];
    @endphp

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
                    <div class="text-muted small">Lambda Maksimum (λmax)</div>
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
            1. Matriks Perbandingan Berpasangan
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered text-center align-middle mb-0">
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
                        <th class="table-light">{{ $row->code }}</th>
                        @foreach($criteria as $column)
                        <td>{{ number_format($matrix[$row->code][$column->code], 4) }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <th>Total</th>
                        @foreach($criteria as $column)
                        <td>{{ number_format($columnTotals[$column->code], 4) }}</td>
                        @endforeach
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">
            2. Normalisasi Matriks AHP & Bobot Prioritas
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered text-center align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kriteria</th>
                        @foreach($criteria as $criterion)
                        <th>{{ $criterion->code }}</th>
                        @endforeach
                        <th class="table-primary">Bobot Prioritas</th>
                        <th class="table-primary">Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($criteria as $row)
                    <tr>
                        <th class="table-light">{{ $row->code }}</th>
                        @foreach($criteria as $column)
                        <td>{{ number_format($normalized[$row->code][$column->code], 8) }}</td>
                        @endforeach
                        <td class="fw-bold">{{ number_format($priorityWeights[$row->code], 8) }}</td>
                        <td class="fw-bold">{{ number_format($priorityWeights[$row->code] * 100, 4) }}%</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="{{ $n + 1 }}" class="text-end">Total Bobot</td>
                        <td>{{ number_format(array_sum($priorityWeights), 8) }}</td>
                        <td>100.0000%</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">
            3. Uji Konsistensi (Perkalian Matriks × Bobot = Weighted Sum)
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered text-center align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kriteria</th>
                        @foreach($criteria as $criterion)
                        <th>{{ $criterion->code }}</th>
                        @endforeach
                        <th class="table-warning">Weighted Sum (WSV)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($criteria as $row)
                    <tr>
                        <th class="table-light">{{ $row->code }}</th>
                        @foreach($criteria as $column)
                        <td>{{ number_format($wsvMatrix[$row->code][$column->code], 4) }}</td>
                        @endforeach
                        <td class="fw-bold">{{ number_format($wsvTotals[$row->code], 4) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">
            4. Consistency Vector (CV) & Ringkasan Uji Konsistensi
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered text-center align-middle mb-4">
                <thead class="table-light">
                    <tr>
                        <th>Kriteria</th>
                        <th>Weighted Sum (WSV)</th>
                        <th>Bobot Prioritas</th>
                        <th class="table-info">Consistency Vector (CV)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($criteria as $row)
                    <tr>
                        <td class="text-start">
                            <strong>{{ $row->code }}</strong> - {{ $row->criterion_name }}
                        </td>
                        <td>{{ number_format($wsvTotals[$row->code], 4) }}</td>
                        <td>{{ number_format($priorityWeights[$row->code], 8) }}</td>
                        <td class="fw-bold">{{ number_format($consistencyVectors[$row->code], 3) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="3" class="text-end">λmaks (Rata-rata Consistency Vector)</td>
                        <td>{{ number_format($result['lambda_max'], 3) }}</td>
                    </tr>
                </tfoot>
            </table>

            <h6 class="fw-bold mb-2">Tabel Random Index (RI)</h6>
            <table class="table table-bordered table-sm text-center mb-3">
                <thead class="table-light">
                    <tr>
                        <th>n</th>
                        @foreach($riTable as $k => $v)
                        <th class="{{ $k == $n ? 'table-primary' : '' }}">{{ $k }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <th class="table-light">RI</th>
                        @foreach($riTable as $k => $v)
                        <td class="{{ $k == $n ? 'table-primary fw-bold' : '' }}">{{ number_format($v, 2) }}</td>
                        @endforeach
                    </tr>
                </tbody>
            </table>

            <div class="row g-2">
                <div class="col-md-3"><strong>Nilai n:</strong> {{ $n }}</div>
                <div class="col-md-3"><strong>CI:</strong> {{ number_format($result['ci'], 9) }}</div>
                <div class="col-md-3"><strong>CR:</strong> {{ number_format($result['cr'], 9) }}</div>
                <div class="col-md-3">
                    <strong>Status:</strong>
                    @if($result['is_consistent'])
                        <span class="badge bg-success">Konsisten</span>
                    @else
                        <span class="badge bg-danger">Tidak Konsisten</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">
            5. Diagnosis Ketidakkonsistenan Perbandingan
        </div>
        <div class="card-body table-responsive">
            @if(count($result['diagnostics'] ?? []) > 0)
            <table class="table table-sm table-hover mb-0">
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
                    @php
                    if (isset($item['criteria']) && is_array($item['criteria'])) {
                        $pairLabel = implode(' - ', $item['criteria']);
                    } elseif (isset($item['pair'])) {
                        $pairLabel = is_array($item['pair']) ? implode(' - ', $item['pair']) : $item['pair'];
                    } elseif (isset($item['criterion_1'], $item['criterion_2'])) {
                        $pairLabel = $item['criterion_1'] . ' - ' . $item['criterion_2'];
                    } elseif (isset($item['row'], $item['column'])) {
                        $pairLabel = $item['row'] . ' - ' . $item['column'];
                    } else {
                        $pairLabel = '-';
                    }
                    @endphp
                    <tr>
                        <td>{{ $pairLabel }}</td>
                        <td>{{ number_format((float) ($item['actual_value'] ?? $item['actual'] ?? 0), 4) }}</td>
                        <td>{{ number_format((float) ($item['expected_value'] ?? $item['expected'] ?? 0), 4) }}</td>
                        <td>{{ number_format((float) ($item['deviation'] ?? 0), 6) }}</td>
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
