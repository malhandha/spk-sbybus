
@extends('layouts.app')

@section('title', 'Tambah Kriteria')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3>Tambah Kriteria</h3>
        <p class="text-muted mb-0">
            Tambahkan kriteria baru untuk penilaian prioritas perawatan bus.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('superadmin.criterias.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Kode Kriteria</label>
                    <input type="text"
                           name="code"
                           class="form-control @error('code') is-invalid @enderror"
                           value="{{ old('code') }}"
                           placeholder="Contoh: C1"
                           required>
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Kriteria</label>
                    <input type="text"
                           name="criterion_name"
                           class="form-control @error('criterion_name') is-invalid @enderror"
                           value="{{ old('criterion_name') }}"
                           placeholder="Masukkan nama kriteria"
                           required>
                    @error('criterion_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Atribut Kriteria</label>
                    <select name="attribute"
                            class="form-select @error('attribute') is-invalid @enderror"
                            required>
                        <option value="">-- Pilih Atribut --</option>
                        <option value="benefit" {{ old('attribute') == 'benefit' ? 'selected' : '' }}>
                            Benefit (Semakin tinggi semakin baik)
                        </option>
                        <option value="cost" {{ old('attribute') == 'cost' ? 'selected' : '' }}>
                            Cost (Semakin rendah semakin baik)
                        </option>
                    </select>
                    @error('attribute')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description"
                              class="form-control @error('description') is-invalid @enderror"
                              rows="3"
                              placeholder="Jelaskan fungsi kriteria">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select" required>
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Kriteria
                    </button>

                    <a href="{{ route('superadmin.criterias.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
