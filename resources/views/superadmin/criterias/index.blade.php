@extends('layouts.app')

@section('title', 'Manajemen Kriteria')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Manajemen Kriteria</h3>
            <p class="text-muted">Kelola kriteria untuk perhitungan SPK AHP-TOPSIS.</p>
        </div>

        <a href="{{ route('superadmin.criterias.create') }}"
            class="btn btn-primary">
            + Tambah Kriteria
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control"
                placeholder="Cari kode atau nama kriteria..."
                value="{{ request('search') }}">
            <button class="btn btn-outline-primary">Cari</button>
        </div>
    </form>

    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Atribut</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th width="230">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($criterias as $criteria)
                    <tr>
                        <td>{{ $criterias->firstItem() + $loop->index }}</td>
                        <td>{{ $criteria->code }}</td>
                        <td>{{ $criteria->criterion_name }}</td>
                        <td>
                            <span class="badge bg-info">
                                {{ strtoupper($criteria->attribute) }}
                            </span>
                        </td>
                        <td>{{ $criteria->description ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $criteria->is_active ? 'success' : 'secondary' }}">
                                {{ $criteria->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('superadmin.criterias.edit', $criteria->id) }}"
                                class="btn btn-sm btn-warning">
                                Edit
                            </a>

                            <form action="{{ route('superadmin.criterias.status', $criteria->id) }}"
                                method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-secondary">
                                    {{ $criteria->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>

                            <form action="{{ route('superadmin.criterias.destroy', $criteria->id) }}"
                                method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus kriteria ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            Belum ada kriteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $criterias->links() }}
        </div>
    </div>
</div>
@endsection