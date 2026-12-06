@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Tambah Bus</h4>
        <p class="text-muted mb-0">Masukkan informasi armada baru.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('superadmin.buses.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Kode Bus <span class="text-danger">*</span></label>
                        <input type="text"
                            name="bus_code"
                            class="form-control @error('bus_code') is-invalid @enderror"
                            value="{{ old('bus_code') }}"
                            placeholder="Contoh: SB-001"
                            required>
                        @error('bus_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Operator <span class="text-danger">*</span></label>
                        <select name="operator_id" class="form-select @error('operator_id') is-invalid @enderror" required>
                            <option value="">Pilih Operator</option>
                            @foreach($operators as $operator)
                            <option value="{{ $operator->id }}"
                                @selected(old('operator_id')==$operator->id)>
                                {{ $operator->operator_name }}
                            </option>
                            @endforeach
                        </select>
                        @error('operator_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Rute <span class="text-danger">*</span></label>
                        <select name="route_id" class="form-select @error('route_id') is-invalid @enderror" required>
                            <option value="">Pilih Rute</option>
                            @foreach($routes as $route)
                            <option value="{{ $route->id }}"
                                @selected(old('route_id')==$route->id)>
                                {{ $route->route_code }} - {{ $route->route_name }}
                            </option>
                            @endforeach
                        </select>
                        @error('route_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Model Kendaraan <span class="text-danger">*</span></label>
                        <select name="vehicle_model_id" class="form-select @error('vehicle_model_id') is-invalid @enderror" required>
                            <option value="">Pilih Model Kendaraan</option>
                            @foreach($vehicleModels as $model)
                            <option value="{{ $model->id }}"
                                @selected(old('vehicle_model_id')==$model->id)>
                                {{ $model->brand }} - {{ $model->model_name }}
                            </option>
                            @endforeach
                        </select>
                        @error('vehicle_model_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Jenis Kendaraan <span class="text-danger">*</span></label>
                        <select name="vehicle_type" class="form-select" required>
                            <option value="">Pilih Jenis</option>
                            <option value="Diesel" @selected(old('vehicle_type')=='Diesel' )>Diesel</option>
                            <option value="Electric" @selected(old('vehicle_type')=='Electric' )>Electric</option>
                        </select>
                        @error('vehicle_type')
                        <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Odometer (KM) <span class="text-danger">*</span></label>
                        <input type="number"
                            name="current_odometer"
                            class="form-control @error('current_odometer') is-invalid @enderror"
                            value="{{ old('current_odometer', 0) }}"
                            min="0"
                            step="0.01"
                            required>
                        @error('current_odometer')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="active" @selected(old('status', 'active' )=='active' )>Aktif</option>
                            <option value="inactive" @selected(old('status')=='inactive' )>Tidak Aktif</option>
                            <option value="maintenance" @selected(old('status')=='maintenance' )>Maintenance</option>
                        </select>
                    </div>

                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('superadmin.buses.index') }}"
                        class="btn btn-light border">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Simpan Bus
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection