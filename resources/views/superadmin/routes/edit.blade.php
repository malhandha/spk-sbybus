@extends('layouts.app')

@section('title', 'Edit Rute')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Rute</h4>
        <p class="text-muted mb-0">
            Perbarui informasi rute {{ $route->route_code }}.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('superadmin.routes.update', $route) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode Rute</label>
                    <input type="text"
                        name="route_code"
                        class="form-control @error('route_code') is-invalid @enderror"
                        value="{{ old('route_code', $route->route_code) }}"
                        required>

                    @error('route_code')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Rute</label>
                    <input type="text"
                        name="route_name"
                        class="form-control @error('route_name') is-invalid @enderror"
                        value="{{ old('route_name', $route->route_name) }}"
                        required>

                    @error('route_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description"
                        rows="3"
                        class="form-control @error('description') is-invalid @enderror">{{ old('description', $route->description) }}</textarea>

                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status"
                        class="form-select @error('status') is-invalid @enderror"
                        required>
                        <option value="active" {{ old('status', $route->status) === 'active' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="inactive" {{ old('status', $route->status) === 'inactive' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('superadmin.routes.index') }}"
                        class="btn btn-light border">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection