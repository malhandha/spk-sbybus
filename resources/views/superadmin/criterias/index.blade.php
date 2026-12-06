
@extends('layouts.app')

@section('title', 'Manajemen Kriteria')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Manajemen Kriteria</h3>
            <p class="text-muted mb-0">
                Kelola kriteria yang digunakan dalam perhitungan AHP dan TOPSIS.
            </p>
        </div>

        <a href="{{ route('superadmin.criterias.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Kriteria
        </a>
    </div>

    @if(session('success'))
<<<<<<< HEAD
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
=======
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
>>>>>>> yudha
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('superadmin.criterias.index') }}"
<<<<<<< HEAD
                  method="GET"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari kode atau nama kriteria..."
                           value="{{ request('search') }}">
=======
                method="GET"
                class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari kode atau nama kriteria..."
                        value="{{ request('search') }}">
>>>>>>> yudha
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('superadmin.criterias.index') }}"
<<<<<<< HEAD
                       class="btn btn-outline-secondary">
=======
                        class="btn btn-outline-secondary">
>>>>>>> yudha
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Kriteria</th>
                            <th>Atribut</th>
<<<<<<< HEAD
=======
                            <th>Metode Input</th>
>>>>>>> yudha
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($criterias as $criteria)
<<<<<<< HEAD
                            <tr>
                                <td>{{ $criterias->firstItem() + $loop->index }}</td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ $criteria->code }}
                                    </span>
                                </td>
                                <td>{{ $criteria->criterion_name }}</td>
                                <td>
                                    @if($criteria->attribute === 'benefit')
                                        <span class="badge bg-success">Benefit</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Cost</span>
                                    @endif
                                </td>
                                <td>{{ $criteria->description ?: '-' }}</td>
                                <td>
                                    @if($criteria->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('superadmin.criterias.edit', $criteria->id) }}"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('superadmin.criterias.destroy', $criteria->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus kriteria ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Belum ada data kriteria.
                                </td>
                            </tr>
=======
                        <tr>
                            <td>{{ $criterias->firstItem() + $loop->index }}</td>
                            <td>
                                <span class="badge bg-primary">
                                    {{ $criteria->code }}
                                </span>
                            </td>
                            <td>{{ $criteria->criterion_name }}</td>
                            <td>
                                @if($criteria->attribute === 'benefit')
                                <span class="badge bg-success">Benefit</span>
                                @else
                                <span class="badge bg-warning text-dark">Cost</span>
                                @endif
                            </td>
                            <td>
                                @if($criteria->input_type === 'scale')
                                <span class="badge bg-info text-dark">
                                    Skala {{ $criteria->scale_min }}–{{ $criteria->scale_max }}
                                </span>
                                @else
                                <span class="badge bg-primary">
                                    Input Angka
                                </span>
                                @endif
                            </td>
                            <td>{{ $criteria->description ?: '-' }}</td>
                            <td>
                                @if($criteria->is_active)
                                <span class="badge bg-success">Aktif</span>
                                @else
                                <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('superadmin.criterias.edit', $criteria->id) }}"
                                    class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('superadmin.criterias.destroy', $criteria->id) }}"
                                    method="POST"
                                    class="d-inline"
                                    onsubmit="return confirm('Yakin ingin menghapus kriteria ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada data kriteria.
                            </td>
                        </tr>
>>>>>>> yudha
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $criterias->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
