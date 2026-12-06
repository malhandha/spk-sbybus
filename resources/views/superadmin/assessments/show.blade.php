@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>{{ $session->assessment_name }}</h3>
            <p class="text-muted mb-0">
                {{ $session->operator->operator_name }} |
                {{ $session->route->route_code }} |
                {{ $session->vehicle_type }}
            </p>
        </div>

        <a href="{{ route('superadmin.assessments.index') }}"
            class="btn btn-secondary">Kembali</a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @php
    $percentage = $totalRequired > 0
    ? round(($totalFilled / $totalRequired) * 100)
    : 0;
    @endphp

    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between">
                <strong>Kelengkapan Penilaian</strong>
                <strong>{{ $percentage }}%</strong>
            </div>

            <div class="progress mt-2" style="height: 12px">
                <div class="progress-bar"
                    role="progressbar"
                    style="width: {{ $percentage }}%">
                </div>
            </div>

            <small class="text-muted mt-2 d-block">
                {{ $totalFilled }} dari {{ $totalRequired }} nilai telah diisi.
            </small>
        </div>
    </div>

    
<div class="card mb-4">
    <div class="card-header">
        <strong>Perhitungan Prioritas Maintenance</strong>
    </div>

    <div class="card-body">
        <p class="text-muted">
            Pilih profil AHP yang sudah dihitung dan memiliki nilai
            Consistency Ratio (CR) maksimal 0,10.
        </p>

        @if($ahpProfiles->isEmpty())
            <div class="alert alert-warning mb-0">
                Belum ada profil AHP konsisten yang sesuai dengan
                operator, rute, dan jenis kendaraan sesi ini.

                <a href="{{ route('superadmin.ahp.index') }}"
                   class="alert-link">
                    Buka Manajemen AHP
                </a>
            </div>
        @else
            <form
                action="{{ route('superadmin.assessments.calculate', $session) }}"
                method="POST"
                onsubmit="return confirm('Gunakan profil AHP yang dipilih untuk menghitung TOPSIS?')"
            >
                @csrf

                <div class="row align-items-end">
                    <div class="col-md-8">
                        <label class="form-label">
                            Pilih Profil AHP
                        </label>

                        <select name="profile_id"
                                class="form-select"
                                required>
                            <option value="">-- Pilih Profil AHP --</option>

                            @foreach($ahpProfiles as $profile)
                                <option value="{{ $profile->id }}"
                                    @selected(old('profile_id') == $profile->id)>
                                    {{ $profile->profile_name }}
                                    | CR:
                                    {{ rtrim(rtrim(number_format((float) $profile->consistency_ratio, 4, '.', ''), '0'), '.') }}
                                    | {{ $profile->weights_count }} Bobot
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4 mt-3 mt-md-0">
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-calculator"></i>
                            Hitung TOPSIS
                        </button>
                    </div>
                </div>
            </form>
        @endif
    </div>
</div>


    @if($session->calculationRuns->isNotEmpty())
    <div class="card mb-4">
        <div class="card-header">
            <strong>Riwayat Hasil Perhitungan</strong>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Perhitungan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($session->calculationRuns->sortByDesc('calculated_at') as $index => $run)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $run->calculated_at?->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge bg-success">
                                {{ ucfirst($run->calculation_status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('superadmin.assessments.results.show', [$session, $run]) }}"
                                class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i> Lihat Hasil
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <strong>Daftar Armada</strong>
            <span class="badge bg-primary">{{ $buses->count() }} Bus</span>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover table-bordered align-middle">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Bus</th>
                        <th>Model</th>
                        <th>Progress</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($buses as $index => $bus)
                    @php
                    $filled = $assessments->filter(
                    fn($item) => $item->bus_id == $bus->id
                    )->count();

                    $complete = $criteria->count() > 0 &&
                    $filled >= $criteria->count();
                    @endphp

                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $bus->bus_code }}</strong></td>
                        <td>{{ $bus->vehicleModel->model_name ?? '-' }}</td>
                        <td>
                            {{ min($filled, $criteria->count()) }}/{{ $criteria->count() }}
                        </td>
                        <td>
                            @if($complete)
                            <span class="badge bg-success">Lengkap</span>
                            @else
                            <span class="badge bg-warning text-dark">Belum Lengkap</span>
                            @endif
                        </td>
                        <td>

                            <div class="d-flex align-items-center gap-1 flex-nowrap">
                                <a href="{{ route('superadmin.assessments.buses.show', [$session, $bus]) }}"
                                    class="btn btn-sm btn-info"
                                    title="Detail"
                                    aria-label="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <a href="{{ route('superadmin.assessments.buses.edit', [$session, $bus]) }}"
                                    class="btn btn-sm btn-warning"
                                    title="Edit Penilaian"
                                    aria-label="Edit Penilaian">
                                    <i class="fas fa-pencil-alt"></i>
                                </a>

                            </div>

                        </td>
                    </tr>
                    @endforeach

                    @if($buses->isEmpty())
                    <tr>
                        <td colspan="6" class="text-center">
                            Tidak ada bus aktif pada sesi ini.
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection