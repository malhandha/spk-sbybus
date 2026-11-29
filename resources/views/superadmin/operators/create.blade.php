@extends('layouts.app')

@section('title', 'Tambah Operator')

@section('content')
<div class="container">
    <h3 class="mb-4">Tambah Operator</h3>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('superadmin.operators.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Operator</label>
                    <input type="text" name="operator_name"
                        class="form-control @error('operator_name') is-invalid @enderror"
                        value="{{ old('operator_name') }}" required>
                    @error('operator_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description" class="form-control"
                        rows="3">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('superadmin.operators.index') }}"
                    class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection