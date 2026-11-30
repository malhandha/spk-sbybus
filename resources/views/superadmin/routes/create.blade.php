@extends('layouts.app')

@section('title', 'Tambah Rute')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Tambah Rute</h4>
        <p class="text-muted mb-0">Masukkan informasi rute operasional baru.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('superadmin.routes.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode Rute</label>
                    <input type="text"
                        name="route_code"
                        class="form-control @error('route_code') is-invalid @enderror"
                        value="{{ old('route_code') }}"
                        placeholder="Contoh: R1"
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
                        value="{{ old('route_name') }}"
                        placeholder="Contoh: Purabaya - Tanjung Perak"
                        required>

                    @error('route_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description"
                        rows="3"
                        class="form-control @error('description') is-invalid @enderror"
                        placeholder="Masukkan deskripsi rute (opsional)">{{ old('description') }}</textarea>

                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status"
                        class="form-select @error('status') is-invalid @enderror"
                        required>
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>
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
                        <i class="fas fa-save me-1"></i> Simpan Rute
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection