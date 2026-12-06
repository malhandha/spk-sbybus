
@extends('layouts.app')

@section('title', $roleTitle)
@section('page-title', $roleTitle)

@section('page-heading')
    <h4>{{ $roleTitle }}</h4>
    <p>Ringkasan aktivitas dan informasi sistem SPK Suroboyo Bus.</p>
@endsection

@section('content')

<div class="container-fluid px-0">

    @if ($notice)
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ $notice }}
        </div>
    @endif

    @if ($operatorName)
        <div class="alert alert-primary">
            <i class="fas fa-building me-2"></i>
            Operator: <strong>{{ $operatorName }}</strong>
        </div>
    @endif

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">Total Armada</div>
                    <h3 class="fw-bold mb-0">
                        {{ $statistics['total_buses'] }}
                    </h3>
                    <i class="fas fa-bus text-primary mt-3"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">Sesi Penilaian</div>
                    <h3 class="fw-bold mb-0">
                        {{ $statistics['total_sessions'] }}
                    </h3>
                    <i class="fas fa-clipboard-list text-success mt-3"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small mb-2">Total Perhitungan</div>
                    <h3 class="fw-bold mb-0">
                        {{ $statistics['total_calculations'] }}
                    </h3>
                    <i class="fas fa-calculator text-warning mt-3"></i>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Sesi Penilaian</h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Sesi</th>
                            <th>Operator</th>
                            <th>Rute</th>
                            <th>Tipe Kendaraan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($sessions as $session)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $session->assessment_name }}</td>
                                <td>{{ $session->operator?->operator_name ?? '-' }}</td>
                                <td>{{ $session->route?->route_code ?? '-' }}</td>
                                <td>{{ $session->vehicle_type ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada sesi penilaian.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Riwayat Perhitungan Terbaru</h6>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Operator</th>
                            <th>Rute</th>
                            <th>Tipe Kendaraan</th>
                            <th>Tanggal Perhitungan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($runs as $run)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $run->operator?->operator_name ?? '-' }}</td>
                                <td>{{ $run->route?->route_code ?? '-' }}</td>
                                <td>{{ $run->vehicle_type ?? '-' }}</td>
                                <td>
                                    {{ $run->calculated_at
                                        ? \Carbon\Carbon::parse($run->calculated_at)->format('d-m-Y H:i')
                                        : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    Belum ada riwayat perhitungan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>

@endsection
