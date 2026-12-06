
@extends('layouts.app')

@section('title', 'Edit Kriteria')

@section('content')
<div class="container-fluid">
<<<<<<< HEAD

    <div class="mb-4">
        <h3>Edit Kriteria</h3>
        <p class="text-muted mb-0">
            Perbarui informasi kriteria penilaian bus.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('superadmin.criterias.update', $criteria->id) }}" method="POST">
=======

    <div class="mb-4">
        <h3>Edit Kriteria</h3>
        <p class="text-muted mb-0">
            Perbarui informasi dan metode input nilai kriteria.
        </p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('superadmin.criterias.update', $criteria->id) }}"
                method="POST">
>>>>>>> yudha
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kode Kriteria</label>
                    <input type="text"
                           name="code"
                           class="form-control @error('code') is-invalid @enderror"
                           value="{{ old('code', $criteria->code) }}"
                           required>
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Kriteria</label>
<<<<<<< HEAD
                    <input type="text"
                           name="criterion_name"
                           class="form-control @error('criterion_name') is-invalid @enderror"
                           value="{{ old('criterion_name', $criteria->criterion_name) }}"
                           required>
=======
                    <input type="text" name="criterion_name"
                        class="form-control @error('criterion_name') is-invalid @enderror"
                        value="{{ old('criterion_name', $criteria->criterion_name) }}"
                        required>
>>>>>>> yudha
                    @error('criterion_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Atribut Kriteria</label>
                    <select name="attribute"
<<<<<<< HEAD
                            class="form-select @error('attribute') is-invalid @enderror"
                            required>
                        <option value="benefit" {{ old('attribute', $criteria->attribute) == 'benefit' ? 'selected' : '' }}>
                            Benefit (Semakin tinggi semakin baik)
                        </option>
                        <option value="cost" {{ old('attribute', $criteria->attribute) == 'cost' ? 'selected' : '' }}>
=======
                        class="form-select @error('attribute') is-invalid @enderror" required>
                        <option value="benefit" @selected(old('attribute', $criteria->attribute) == 'benefit')>
                            Benefit (Semakin tinggi semakin baik)
                        </option>
                        <option value="cost" @selected(old('attribute', $criteria->attribute) == 'cost')>
>>>>>>> yudha
                            Cost (Semakin rendah semakin baik)
                        </option>
                    </select>
                    @error('attribute')
<<<<<<< HEAD
                        <div class="invalid-feedback">{{ $message }}</div>
=======
                    <div class="invalid-feedback">{{ $message }}</div>
>>>>>>> yudha
                    @enderror
                </div>

                <hr>

                <h5 class="mb-3">Konfigurasi Input Nilai</h5>

                <div class="mb-3">
                    <label class="form-label">Metode Input</label>
                    <select name="input_type" id="inputType"
                        class="form-select @error('input_type') is-invalid @enderror" required>
                        <option value="number" @selected(old('input_type', $criteria->input_type) == 'number')>
                            Input Angka
                        </option>
                        <option value="scale" @selected(old('input_type', $criteria->input_type) == 'scale')>
                            Skala Penilaian
                        </option>
                    </select>
                    @error('input_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div id="scaleConfiguration" class="border rounded p-3 mb-3"
                    style="display: none;">

                    <h6>Pengaturan Skala</h6>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nilai Minimum</label>
                            <input type="number" name="scale_min" id="scaleMin"
                                class="form-control @error('scale_min') is-invalid @enderror"
                                value="{{ old('scale_min', $criteria->scale_min ?? 1) }}"
                                min="1">
                            @error('scale_min')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nilai Maksimum</label>
                            <input type="number" name="scale_max" id="scaleMax"
                                class="form-control @error('scale_max') is-invalid @enderror"
                                value="{{ old('scale_max', $criteria->scale_max ?? 5) }}"
                                min="2">
                            @error('scale_max')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <label class="form-label">Keterangan Setiap Skala</label>
                    <textarea name="scale_labels" id="scaleLabels"
                        class="form-control @error('scale_labels') is-invalid @enderror"
                        rows="5"
                        placeholder="Sangat Buruk&#10;Buruk&#10;Cukup&#10;Baik&#10;Sangat Baik">{{ old('scale_labels', implode("\n", $criteria->scale_labels ?? [])) }}</textarea>
                    @error('scale_labels')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Tulis satu keterangan per baris, urut dari nilai minimum.
                    </small>

                    <div id="scalePreview" class="mt-3"></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="description"
<<<<<<< HEAD
                              class="form-control @error('description') is-invalid @enderror"
                              rows="3">{{ old('description', $criteria->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
=======
                        class="form-control @error('description') is-invalid @enderror"
                        rows="3">{{ old('description', $criteria->description) }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
>>>>>>> yudha
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-select" required>
<<<<<<< HEAD
                        <option value="1" {{ old('is_active', $criteria->is_active ? '1' : '0') == '1' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="0" {{ old('is_active', $criteria->is_active ? '1' : '0') == '0' ? 'selected' : '' }}>
=======
                        <option value="1" @selected(old('is_active', $criteria->is_active ? '1' : '0') == '1')>
                            Aktif
                        </option>
                        <option value="0" @selected(old('is_active', $criteria->is_active ? '1' : '0') == '0')>
>>>>>>> yudha
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
<<<<<<< HEAD

                    <a href="{{ route('superadmin.criterias.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>
=======
                    <a href="{{ route('superadmin.criterias.index') }}"
                        class="btn btn-secondary">Kembali</a>
>>>>>>> yudha
                </div>

            </form>

        </div>
    </div>
</div>
<<<<<<< HEAD
@endsection

=======

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputType = document.getElementById('inputType');
        const configuration = document.getElementById('scaleConfiguration');
        const minInput = document.getElementById('scaleMin');
        const maxInput = document.getElementById('scaleMax');
        const labelsInput = document.getElementById('scaleLabels');
        const preview = document.getElementById('scalePreview');

        function renderPreview() {
            const min = parseInt(minInput.value);
            const max = parseInt(maxInput.value);
            const labels = labelsInput.value.split(/\r?\n/);

            preview.innerHTML = '';

            if (!Number.isInteger(min) || !Number.isInteger(max) ||
                max < min || max - min > 20) {
                preview.textContent = 'Rentang skala harus valid dan maksimal 21 tingkat.';
                return;
            }

            for (let value = min; value <= max; value++) {
                const row = document.createElement('div');
                row.className = 'd-flex gap-2 align-items-center mb-2';

                const badge = document.createElement('span');
                badge.className = 'badge bg-primary';
                badge.textContent = value;

                const description = document.createElement('span');
                description.textContent = labels[value - min] || '(Belum ada keterangan)';

                row.append(badge, description);
                preview.appendChild(row);
            }
        }

        function toggleConfiguration() {
            const isScale = inputType.value === 'scale';
            configuration.style.display = isScale ? 'block' : 'none';

            minInput.required = isScale;
            maxInput.required = isScale;
            renderPreview();
        }

        inputType.addEventListener('change', toggleConfiguration);
        minInput.addEventListener('input', renderPreview);
        maxInput.addEventListener('input', renderPreview);
        labelsInput.addEventListener('input', renderPreview);

        toggleConfiguration();
    });
</script>
@endsection
>>>>>>> yudha
