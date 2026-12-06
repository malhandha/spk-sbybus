@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Bus</h4>
            <p class="text-muted mb-0">Kelola data armada Suroboyo Bus.</p>
        </div>

        <a href="{{ route('superadmin.buses.create') }}"
            class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Bus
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

    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('superadmin.buses.index') }}" method="GET">
                <div class="row g-3">

                    <div class="col-lg-4">
                        <label class="form-label">Cari Bus</label>
                        <input type="text"
                            name="search"
                            class="form-control"
                            placeholder="Kode bus, operator, atau rute..."
                            value="{{ request('search') }}">
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label">Operator</label>
                        <select name="operator_id" class="form-select">
                            <option value="">Semua Operator</option>
                            @foreach($operators as $operator)
                            <option value="{{ $operator->id }}"
                                @selected(request('operator_id')==$operator->id)>
                                {{ $operator->operator_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label">Rute</label>
                        <select name="route_id" class="form-select">
                            <option value="">Semua Rute</option>
                            @foreach($routes as $route)
                            <option value="{{ $route->id }}"
                                @selected(request('route_id')==$route->id)>
                                {{ $route->route_code }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="active" @selected(request('status')=='active' )>Aktif</option>
                            <option value="inactive" @selected(request('status')=='inactive' )>Tidak Aktif</option>
                            <option value="maintenance" @selected(request('status')=='maintenance' )>Maintenance</option>
                        </select>
                    </div>

                    <div class="col-lg-2 d-flex align-items-end gap-2">
                        <button class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Filter
                        </button>
                        <a href="{{ route('superadmin.buses.index') }}"
                            class="btn btn-light border">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Bus</th>
                            <th>Operator</th>
                            <th>Rute</th>
                            <th>Model Kendaraan</th>
                            <th>Jenis</th>
                            <th>Odometer</th>
                            <th>Status</th>
                            <th width="150">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($buses as $bus)
                        <tr>
                            <td>{{ $buses->firstItem() + $loop->index }}</td>

                            <td class="fw-bold">
                                {{ $bus->bus_code }}
                            </td>

                            <td>
                                {{ $bus->operator->operator_name }}
                            </td>

                            <td>
                                <span class="badge bg-primary-subtle text-primary">
                                    {{ $bus->route->route_code }}
                                </span>
                                <div class="small text-muted">
                                    {{ $bus->route->route_name }}
                                </div>
                            </td>

                            <td>
                                {{ $bus->vehicleModel->brand }}
                                {{ $bus->vehicleModel->model_name }}
                            </td>

                            <td>{{ $bus->vehicle_type }}</td>

                            <td>
                                {{ number_format((float) $bus->current_odometer, 2, ',', '.') }} km
                            </td>

                            <td>
                                @if($bus->status === 'active')
                                <span class="badge bg-success">Aktif</span>
                                @elseif($bus->status === 'inactive')
                                <span class="badge bg-secondary">Tidak Aktif</span>
                                @else
                                <span class="badge bg-warning text-dark">Maintenance</span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-1">

                                    <a href="{{ route('superadmin.buses.edit', $bus) }}"
                                        class="btn btn-sm btn-warning"
                                        title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form action="{{ route('superadmin.buses.toggle-status', $bus) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="btn btn-sm btn-info"
                                            title="Aktif/Nonaktif">
                                            <i class="bi bi-arrow-repeat"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('superadmin.buses.destroy', $bus) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus bus ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-bus-front fs-1 d-block mb-2"></i>
                                Belum ada data bus.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $buses->links() }}
            </div>

        </div>
    </div>

</div>

@endsection