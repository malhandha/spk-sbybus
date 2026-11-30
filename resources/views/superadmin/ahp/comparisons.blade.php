
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold mb-1">Matriks Perbandingan AHP</h3>
            <p class="text-muted mb-0">
                Profil: {{ $ahp->profile_name }}
            </p>
        </div>
        <a href="{{ route('superadmin.ahp.index') }}"
           class="btn btn-secondary">Kembali</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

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

    <div class="alert alert-info">
        Masukkan nilai perbandingan untuk setiap pasangan kriteria.
        Nilai diagonal otomatis 1 dan nilai di bawah diagonal merupakan
        kebalikan dari nilai di atas diagonal.
        Matriks awal telah diisi dari hasil penggabungan kedua vendor.
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('superadmin.ahp.calculate', $ahp) }}"
                  method="POST">
                @csrf

                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Kriteria</th>
                                @foreach($criteria as $criterion)
                                    <th>{{ $criterion->code }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($criteria as $i => $row)
                                <tr>
                                    <th class="table-light text-start">
                                        {{ $row->code }} - {{ $row->criterion_name }}
                                    </th>

                                    @foreach($criteria as $j => $column)
                                        <td style="min-width: 115px">
                                            @if($i === $j)
                                                <span class="fw-bold">1</span>
                                            @elseif($i < $j)
                                                @php
                                                    $key = $row->id . '_' . $column->id;
                                                    $value = old(
                                                        'comparisons.' . $key,
                                                        $matrix[$row->id][$column->id]
                                                    );
                                                @endphp

                                                <input
                                                    type="number"
                                                    name="comparisons[{{ $key }}]"
                                                    class="form-control text-center"
                                                    value="{{ $value }}"
                                                    min="0.000001"
                                                    max="100000"
                                                    step="any"
                                                    required
                                                >
                                            @else
                                                @php
                                                    $value = $matrix[$row->id][$column->id];
                                                @endphp
                                                <span class="text-muted">
                                                    {{ $value !== null
                                                        ? number_format((float)$value, 4)
                                                        : '-' }}
                                                </span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <h6 class="fw-bold">Panduan interpretasi</h6>
                    <ul class="text-muted small">
                        <li>Nilai 1: kedua kriteria sama penting.</li>
                        <li>Nilai lebih dari 1: kriteria pada baris lebih penting.</li>
                        <li>Nilai antara 0 dan 1: kriteria pada kolom lebih penting.</li>
                        <li>Nilai pecahan dapat digunakan untuk hasil agregasi beberapa penilai.</li>
                    </ul>
                </div>

                <button class="btn btn-primary"
                        onclick="return confirm('Simpan matriks dan hitung AHP sekarang?')">
                    Simpan Matriks dan Hitung AHP
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
