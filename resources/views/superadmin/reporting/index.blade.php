
@extends('layouts.app')

@section('content')

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>
    .reporting-page {
        color: #1e293b;
    }

    .reporting-page .page-header {
        background: linear-gradient(110deg, #1e40af, #3b82f6);
        padding: 26px;
        border-radius: 15px;
        color: white;
        margin-bottom: 24px;
    }

    .reporting-page .content-card {
        background: white;
        border: 1px solid #e9edf3;
        border-radius: 15px;
        padding: 22px;
    }

    .reporting-page .table {
        font-size: 13px;
        vertical-align: middle;
    }

    .reporting-page .table th {
        color: #64748b;
        white-space: nowrap;
    }

    .reporting-page .download-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .reporting-page .empty-state {
        padding: 45px 15px;
        text-align: center;
        color: #94a3b8;
    }
</style>

<div class="reporting-page">

    <div class="page-header">
        <h3 class="fw-bold mb-2">
            <i class="bi bi-file-earmark-bar-graph me-2"></i>
            Reporting
        </h3>

        <p class="mb-0 opacity-75">
            Kelola dan unduh laporan hasil perhitungan
            prioritas perawatan armada Suroboyo Bus.
        </p>
    </div>

    {{-- FILTER --}}
    <div class="content-card mb-4">

        <form method="GET"
            action="{{ route('superadmin.reporting.index') }}"
            class="row g-3 align-items-end">

            <div class="col-md-8">
                <label class="form-label fw-semibold">
                    Filter Sesi Penilaian
                </label>

                <select name="session_id" class="form-select">
                    <option value="">Semua sesi perhitungan</option>

                    @foreach($sessions as $session)
                        <option value="{{ $session->id }}"
                            @selected(request('session_id') == $session->id)>
                            {{ $session->assessment_name }}
                            —
                            {{ data_get($session, 'operator.operator_name', '-') }}
                            /
                            {{ data_get($session, 'route.route_code', '-') }}
                            /
                            {{ $session->vehicle_type }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1"></i>
                    Filter
                </button>

                <a href="{{ route('superadmin.reporting.index') }}"
                    class="btn btn-light border">
                    Reset
                </a>
            </div>

        </form>

    </div>

    {{-- REPORT TABLE --}}
    <div class="content-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Riwayat Laporan</h5>
                <small class="text-muted">
                    Setiap laporan merepresentasikan satu proses perhitungan TOPSIS.
                </small>
            </div>

            <span class="badge bg-primary-subtle text-primary">
                {{ $reports->total() }} Perhitungan
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Sesi Penilaian</th>
                        <th>Operator</th>
                        <th>Rute</th>
                        <th>Tipe Kendaraan</th>
                        <th>Jumlah Armada</th>
                        <th>CR</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Download</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($reports as $index => $report)

                        @php
                            $status = strtolower((string) $report->calculation_status);

                            $statusClass = match($status) {
                                'success', 'completed', 'berhasil', 'sukses' => 'bg-success-subtle text-success',
                                'failed', 'error', 'gagal' => 'bg-danger-subtle text-danger',
                                default => 'bg-secondary-subtle text-secondary',
                            };
                        @endphp

                        <tr>
                            <td>
                                {{ $reports->firstItem() + $index }}
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ data_get($report, 'session.assessment_name', 'Sesi #' . $report->session_id) }}
                                </div>
                                <small class="text-muted">
                                    Perhitungan #{{ $report->id }}
                                </small>
                            </td>

                            <td>
                                {{ data_get($report, 'operator.operator_name')
                                    ?? data_get($report, 'operator.name', '-') }}
                            </td>

                            <td>
                                {{ data_get($report, 'route.route_code')
                                    ?? data_get($report, 'route.route_name', '-') }}
                            </td>

                            <td>{{ $report->vehicle_type }}</td>

                            <td>{{ $report->results_count }}</td>

                            <td>
                                {{ $report->consistency_ratio }}
                            </td>

                            <td>
                                {{ $report->calculated_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td>
                                <span class="badge {{ $statusClass }}">
                                    {{ ucfirst($report->calculation_status) }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex gap-1">

                                    <a href="{{ route('superadmin.reporting.excel', $report) }}"
                                        class="btn btn-sm btn-outline-success download-btn"
                                        title="Download Excel">
                                        <i class="bi bi-file-earmark-excel"></i>
                                        Excel
                                    </a>

                                    <a href="{{ route('superadmin.reporting.pdf', $report) }}"
                                        class="btn btn-sm btn-outline-danger download-btn"
                                        title="Download PDF">
                                        <i class="bi bi-file-earmark-pdf"></i>
                                        PDF
                                    </a>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="10">
                                <div class="empty-state">
                                    <i class="bi bi-file-earmark-x display-4"></i>
                                    <h6 class="fw-bold mt-3">
                                        Belum Ada Laporan
                                    </h6>
                                    <p class="mb-0">
                                        Laporan akan muncul setelah proses perhitungan TOPSIS dilakukan.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $reports->links() }}
        </div>

    </div>

</div>

@endsection
