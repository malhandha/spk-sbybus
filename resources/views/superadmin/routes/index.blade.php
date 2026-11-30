
@extends('layouts.app')

@section('title', 'Kelola Rute')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Rute</h4>
            <p class="text-muted mb-0">Mengelola data rute operasional bus.</p>
        </div>

        <a href="{{ route('superadmin.routes.create') }}"
           class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Rute
        </a>
    </div>

    @if(session('success'))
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
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th width="60">No</th>
                            <th>Kode Rute</th>
                            <th>Nama Rute</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Jumlah Bus</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" width="220">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($routes as $index => $route)
                            <tr>
                                <td>{{ $routes->firstItem() + $index }}</td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $route->route_code }}
                                    </span>
                                </td>

                                <td>{{ $route->route_name }}</td>

                                <td>
                                    {{ $route->description ?: '-' }}
                                </td>

                                <td class="text-center">
                                    <span class="badge bg-info">
                                        {{ $route->buses_count }} Bus
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if($route->status === 'active')
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">

                                        <a href="{{ route('superadmin.routes.edit', $route) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('superadmin.routes.status', $route) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="btn btn-sm {{ $route->status === 'active' ? 'btn-secondary' : 'btn-success' }}"
                                                    title="Ubah Status">
                                                <i class="fas {{ $route->status === 'active' ? 'fa-ban' : 'fa-check' }}"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('superadmin.routes.destroy', $route) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus rute ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada data rute.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $routes->links() }}
            </div>

        </div>
    </div>

</div>
@endsection
