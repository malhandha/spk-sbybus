
@extends('layouts.app')

@section('title', 'Manajemen Operator')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Manajemen Operator</h3>
            <p class="text-muted">Kelola data operator Suroboyo Bus.</p>
        </div>

        <a href="{{ route('superadmin.operators.create') }}"
           class="btn btn-primary">
            + Tambah Operator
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
                   placeholder="Cari operator..."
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
                        <th>Nama Operator</th>
                        <th>Deskripsi</th>
                        <th>Status</th>
                        <th width="250">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($operators as $operator)
                        <tr>
                            <td>{{ $operators->firstItem() + $loop->index }}</td>
                            <td>{{ $operator->operator_name }}</td>
                            <td>{{ $operator->description ?? '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $operator->status === 'active' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($operator->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('superadmin.operators.edit', $operator->id) }}"
                                   class="btn btn-sm btn-warning">Edit</a>

                                <form action="{{ route('superadmin.operators.status', $operator->id) }}"
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-secondary">
                                        {{ $operator->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>

                                <form action="{{ route('superadmin.operators.destroy', $operator->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus operator ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Belum ada data operator.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $operators->links() }}
        </div>
    </div>
</div>
@endsection
