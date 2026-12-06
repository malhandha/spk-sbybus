
@extends('layouts.app')

@section('title', 'Edit Operator')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Edit Operator</h3>
        <p class="text-muted mb-0">
            Perbarui informasi operator.
        </p>
    </div>

    @if ($errors->any())
<<<<<<< HEAD
        <div class="alert alert-danger">
            <strong>Data belum berhasil diperbarui!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
=======
    <div class="alert alert-danger">
        <strong>Data belum berhasil diperbarui!</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
>>>>>>> yudha
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('superadmin.operators.update', $operator->id) }}"
<<<<<<< HEAD
                  method="POST">
=======
                method="POST">
>>>>>>> yudha

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Operator
                    </label>

                    <input
                        type="text"
                        name="operator_name"
                        class="form-control"
                        value="{{ old('operator_name', $operator->operator_name) }}"
<<<<<<< HEAD
                        required
                    >

                    @error('operator_name')
                        <small class="text-danger">{{ $message }}</small>
=======
                        required>

                    @error('operator_name')
                    <small class="text-danger">{{ $message }}</small>
>>>>>>> yudha
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Deskripsi
                    </label>

                    <textarea
                        name="description"
                        class="form-control"
<<<<<<< HEAD
                        rows="4"
                    >{{ old('description', $operator->description) }}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
=======
                        rows="4">{{ old('description', $operator->description) }}</textarea>

                    @error('description')
                    <small class="text-danger">{{ $message }}</small>
>>>>>>> yudha
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Status Operator
                    </label>

                    <select name="status" class="form-select" required>
                        <option value="active"
                            {{ old('status', $operator->status) == 'active' ? 'selected' : '' }}>
                            Aktif
                        </option>

                        <option value="inactive"
                            {{ old('status', $operator->status) == 'inactive' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>

                    @error('status')
<<<<<<< HEAD
                        <small class="text-danger">{{ $message }}</small>
=======
                    <small class="text-danger">{{ $message }}</small>
>>>>>>> yudha
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>

                    <a href="{{ route('superadmin.operators.index') }}"
<<<<<<< HEAD
                       class="btn btn-light border">
=======
                        class="btn btn-light border">
>>>>>>> yudha
                        Kembali
                    </a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
