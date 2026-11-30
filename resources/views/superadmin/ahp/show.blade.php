@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Detail Profil AHP</h3>
            <p class="text-muted mb-0">{{ $profile->profile_name }}</p>
        </div>
        <a href="{{ route('superadmin.ahp.index') }}"
            class="btn btn-secondary">Kembali</a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <small class="text-muted">Operator</small>
                    <div class="fw-semibold">{{ $profile->operator->operator_name }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Rute</small>
                    <div class="fw-semibold">
                        {{ $profile->route->route_code }} -
                        {{ $profile->route->route_name }}
                    </div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Jenis Kendaraan</small>
                    <div class="fw-semibold">{{ $profile->vehicle_type }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Status AHP</small>
                    <div class="fw-semibold">{{ ucfirst($profile->validation_status) }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Consistency Ratio</small>
                    <div class="fw-semibold">
                        {{ $profile->consistency_ratio !== null
                            ? number_format((float)$profile->consistency_ratio, 6)
                            : '-' }}
                    </div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Tanggal Validasi</small>
                    <div class="fw-semibold">
                        {{ $profile->validated_at?->format('d-m-Y H:i') ?? '-' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white fw-bold">Bobot Kriteria</div>
        <div class="card-body table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Bobot</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($profile->weights as $weight)
                    <tr>
                        <td>{{ $weight->criterion->code }}</td>
                        <td>{{ $weight->criterion->criterion_name }}</td>
                        <td>{{ number_format((float)$weight->weight, 8) }}</td>
                        <td>{{ number_format((float)$weight->weight * 100, 4) }}%</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">
                            Bobot belum tersedia. Matriks mungkin belum konsisten.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('superadmin.ahp.comparisons', $profile) }}"
            class="btn btn-primary">Kelola Matriks</a>
        <a href="{{ route('superadmin.ahp.result', $profile) }}"
            class="btn btn-outline-primary">Lihat Hasil Perhitungan</a>
        <a href="{{ route('superadmin.ahp.edit', $profile) }}"
            class="btn btn-outline-warning">Edit Profil</a>
    </div>
</div>
@endsection