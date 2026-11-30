@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Data Bus</h4>
        <p class="text-muted mb-0">Perbarui informasi {{ $bus->bus_code }}.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('superadmin.buses.update', $bus) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Kode Bus</label>
                        <input type="text" name="bus_code"
                            class="form-control @error('bus_code') is-invalid @enderror"
                            value="{{ old('bus_code', $bus->bus_code) }}" required>
                        @error('bus_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Operator</label>
                        <select name="operator_id" class="form-select" required>
                            @foreach($operators as $operator)
                            <option value="{{ $operator->id }}"
                                @selected(old('operator_id', $bus->operator_id) == $operator->id)>
                                {{ $operator->operator_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Rute</label>
                        <select name="route_id" class="form-select" required>
                            @foreach($routes as $route)
                            <option value="{{ $route->id }}"
                                @selected(old('route_id', $bus->route_id) == $route->id)>
                                {{ $route->route_code }} - {{ $route->route_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Model Kendaraan</label>
                        <select name="vehicle_model_id" class="form-select" required>
                            @foreach($vehicleModels as $model)
                            <option value="{{ $model->id }}"
                                @selected(old('vehicle_model_id', $bus->vehicle_model_id) == $model->id)>
                                {{ $model->brand }} - {{ $model->model_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jenis Kendaraan</label>
                        <select name="vehicle_type" class="form-select" required>
                            <option value="Diesel" @selected(old('vehicle_type', $bus->vehicle_type) == 'Diesel')>Diesel</option>
                            <option value="Electric" @selected(old('vehicle_type', $bus->vehicle_type) == 'Electric')>Electric</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Odometer (KM)</label>
                        <input type="number" name="current_odometer"
                            class="form-control"
                            min="0" step="0.01"
                            value="{{ old('current_odometer', $bus->current_odometer) }}"
                            required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="active" @selected(old('status', $bus->status) == 'active')>Aktif</option>
                            <option value="inactive" @selected(old('status', $bus->status) == 'inactive')>Tidak Aktif</option>
                            <option value="maintenance" @selected(old('status', $bus->status) == 'maintenance')>Maintenance</option>
                        </select>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('superadmin.buses.index') }}"
                        class="btn btn-light border">Batal</a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Perbarui Bus
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection