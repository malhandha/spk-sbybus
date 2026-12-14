@extends('layouts.app')

@section('title', 'Sesi Penilaian')
@section('page-title', 'Sesi Penilaian')

@section('page-heading')
<h4>Sesi Penilaian</h4>
<p>Kelola sesi penilaian armada untuk proses pemeringkatan maintenance.</p>
@endsection

@section('content')
@php
    $roleName = strtolower(trim(auth()->user()?->role?->name ?? ''));
    $canManage = in_array($roleName, ['superadmin', 'admin', 'user'], true);
    $isAdmin = in_array($roleName, ['superadmin', 'admin'], true);
@endphp

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Daftar Sesi Penilaian</h5>
                <small class="text-muted">Seluruh sesi penilaian yang telah dibuat.</small>
            </div>

            @if($canManage)
            <a href="{{ route('superadmin.assessments.create') }}"
                class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Buat Sesi
            </a>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Sesi</th>
                        <th>Operator</th>
                        <th>Rute</th>
                        <th>Tipe Kendaraan</th>
                        <th>Tanggal</th>
                        <th>Jumlah Penilaian</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($sessions as $index => $session)
                    <tr>
                        <td>{{ $sessions->firstItem() + $index }}</td>
                        <td class="fw-semibold">
                            {{ $session->assessment_name ?? 'Penilaian Armada' }}
                        </td>
                        <td>{{ $session->operator->operator_name ?? '-' }}</td>
                        <td>{{ $session->route->route_code ?? '-' }}</td>
                        <td>{{ $session->vehicle_type }}</td>
                        <td>{{ $session->assessed_at?->format('d/m/Y') ?? '-' }}</td>
                        <td>{{ $session->assessments_count }}</td>

                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('superadmin.assessments.show', $session) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    @if($canManage)
                                        <i class="fas fa-edit"></i> Detail / Edit
                                    @else
                                        <i class="fas fa-eye"></i> Detail / Ranking
                                    @endif
                                </a>

                                @if($isAdmin)
                                    @if($session->assessments_count == 0 && $session->calculation_runs_count == 0)
                                    <form action="{{ route('superadmin.assessments.destroy', $session) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus sesi {{ $session->assessment_name }}? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                    @else
                                    <button type="button"
                                        class="btn btn-sm btn-outline-secondary"
                                        disabled
                                        title="Sesi sudah memiliki penilaian atau riwayat perhitungan">
                                        <i class="fas fa-lock"></i> Hapus
                                    </button>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fas fa-clipboard-list fa-2x mb-3"></i>
                            <p class="mb-0">Belum ada sesi penilaian.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $sessions->links() }}
        </div>

    </div>
</div>
@endsection