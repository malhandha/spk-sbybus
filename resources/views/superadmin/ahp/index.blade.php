
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Profil AHP</h3>
            <p class="text-muted mb-0">Pengelolaan profil pembobotan kriteria.</p>
        </div>
        <a href="{{ route('superadmin.ahp.create') }}" class="btn btn-primary">
            + Buat Profil AHP
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Profil</th>
                            <th>Operator</th>
                            <th>Rute</th>
                            <th>Jenis Kendaraan</th>
                            <th>CR</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($profiles as $profile)
                            <tr>
                                <td>{{ $profiles->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $profile->profile_name }}</td>
                                <td>{{ $profile->operator->operator_name ?? '-' }}</td>
                                <td>{{ $profile->route->route_code ?? '-' }}</td>
                                <td>{{ $profile->vehicle_type }}</td>
                                <td>
                                    {{ $profile->consistency_ratio !== null
                                        ? number_format((float)$profile->consistency_ratio, 4)
                                        : '-' }}
                                </td>
                                <td>
                                    @if($profile->validation_status === 'consistent')
                                        <span class="badge bg-success">Konsisten</span>
                                    @elseif($profile->validation_status === 'inconsistent')
                                        <span class="badge bg-danger">Tidak Konsisten</span>
                                    @else
                                        <span class="badge bg-secondary">Draft</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('superadmin.ahp.show', $profile) }}"
                                           class="btn btn-sm btn-outline-info">Detail</a>

                                        <a href="{{ route('superadmin.ahp.comparisons', $profile) }}"
                                           class="btn btn-sm btn-outline-primary">Matriks</a>

                                        <a href="{{ route('superadmin.ahp.edit', $profile) }}"
                                           class="btn btn-sm btn-outline-warning">Edit</a>

                                        <form action="{{ route('superadmin.ahp.destroy', $profile) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin menghapus profil ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada profil AHP.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $profiles->links() }}
        </div>
    </div>
</div>
@endsection
