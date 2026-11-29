@extends('layouts.app')

@section('title', 'Edit Kriteria')

@section('content')
<div class="container">
    <h3 class="mb-4">Edit Kriteria</h3>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('superadmin.criterias.update', $criteria->id) }}"
                method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kode Kriteria</label>
                    <input type="text" name="code"
                        class="form-control @error('code') is-invalid @enderror"
                        value="{{ old('code', $criteria->code) }}" required>
                    @error('code')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Kriteria</label>
                    <input type="text" name="criterion_name"
                        class="form-control @error('criterion_name') is-invalid @enderror"
                        value="{{ old('criterion_name', $criteria->criterion_name) }}" required>
                    @error('criterion_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Atribut</label>
                    <select name="attribute" class="form-select" required>
                        <option value="benefit" {{ old('attribute', $criteria->attribute) === 'benefit' ? 'selected' : '' }}>Benefit</option>
                        <option value="cost" {{ old('attribute', $criteria->attribute) === 'cost' ? 'selected' : '' }}>Cost</option>
                    </select>
                    @error('attribute')
                    <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control"
                        rows="3">{{ old('description', $criteria->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select" required>
                        <option value="1" {{ old('is_active', $criteria->is_active) == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ old('is_active', $criteria->is_active) == '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <button class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('superadmin.criterias.index') }}"
                    class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection