
@extends('layouts.app')

@section('title', 'Tambah Operator')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Operator</h3>
        <p class="text-muted mb-0">
            Tambahkan data operator baru ke sistem.
        </p>
    </div>

    @if ($errors->any())
<<<<<<< HEAD
        <div class="alert alert-danger">
            <strong>Data belum berhasil disimpan!</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
=======
    <div class="alert alert-danger">
        <strong>Data belum berhasil disimpan!</strong>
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

            <form action="{{ route('superadmin.operators.store') }}"
<<<<<<< HEAD
                  method="POST">
=======
                method="POST">
>>>>>>> yudha

                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Operator
                    </label>

                    <input
                        type="text"
                        name="operator_name"
                        class="form-control"
                        placeholder="Contoh: Yutaka"
                        value="{{ old('operator_name') }}"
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
                        rows="4"
<<<<<<< HEAD
                        placeholder="Masukkan deskripsi operator..."
                    >{{ old('description') }}</textarea>

                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
=======
                        placeholder="Masukkan deskripsi operator...">{{ old('description') }}</textarea>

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
                        <option value="">-- Pilih Status --</option>
                        <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>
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
                        <i class="bi bi-save"></i> Simpan Operator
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
