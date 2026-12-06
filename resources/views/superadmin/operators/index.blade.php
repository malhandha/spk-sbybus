@extends('layouts.app')

@section('title', 'Manajemen Operator')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Operator</h3>
            <p class="text-muted mb-0">
                Kelola data operator Suroboyo Bus.
            </p>
        </div>

        <a href="{{ route('superadmin.operators.create') }}"
<<<<<<< HEAD
           class="btn btn-primary">
=======
            class="btn btn-primary">
>>>>>>> yudha
            <i class="bi bi-plus-lg"></i> Tambah Operator
        </a>
    </div>

    @if (session('success'))
<<<<<<< HEAD
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('superadmin.operators.index') }}"
                  method="GET" class="mb-4">
=======
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('superadmin.operators.index') }}"
                method="GET" class="mb-4">
>>>>>>> yudha

                <div class="row g-2">
                    <div class="col-md-4">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama operator..."
<<<<<<< HEAD
                            value="{{ request('search') }}"
                        >
=======
                            value="{{ request('search') }}">
>>>>>>> yudha
                    </div>

                    <div class="col-auto">
                        <button class="btn btn-secondary">
                            <i class="bi bi-search"></i> Cari
                        </button>

                        <a href="{{ route('superadmin.operators.index') }}"
<<<<<<< HEAD
                           class="btn btn-light border">
=======
                            class="btn btn-light border">
>>>>>>> yudha
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
<<<<<<< HEAD
                        <tr>
                            <th>No</th>
                            <th>Nama Operator</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($operators as $operator)
                            <tr>
                                <td>
                                    {{ $operators->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $operator->operator_name }}
                                </td>

                                <td>
                                    {{ $operator->description ?: '-' }}
                                </td>

                                <td>
                                    @if ($operator->status === 'active')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('superadmin.operators.edit', $operator->id) }}"
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        <form
                                            action="{{ route('superadmin.operators.destroy', $operator->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus operator ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5"
                                    class="text-center py-4 text-muted">
                                    Belum ada data operator.
                                </td>
                            </tr>
=======
                        <tr>
                            <th>No</th>
                            <th>Nama Operator</th>
                            <th>Deskripsi</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($operators as $operator)
                        <tr>
                            <td>
                                {{ $operators->firstItem() + $loop->index }}
                            </td>

                            <td class="fw-semibold">
                                {{ $operator->operator_name }}
                            </td>

                            <td>
                                {{ $operator->description ?: '-' }}
                            </td>

                            <td>
                                @if ($operator->status === 'active')
                                <span class="badge bg-success">Aktif</span>
                                @else
                                <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('superadmin.operators.edit', $operator->id) }}"
                                        class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    <form
                                        action="{{ route('superadmin.operators.destroy', $operator->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus operator ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5"
                                class="text-center py-4 text-muted">
                                Belum ada data operator.
                            </td>
                        </tr>
>>>>>>> yudha
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $operators->links() }}
            </div>

        </div>
    </div>
</div>
@endsection