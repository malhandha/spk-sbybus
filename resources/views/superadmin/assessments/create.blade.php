
@extends('layouts.app')

@section('title', 'Buat Sesi Penilaian')
@section('page-title', 'Buat Sesi Penilaian')

@section('page-heading')
    <h4>Buat Sesi Penilaian</h4>
    <p>Tentukan operator, rute, dan tipe kendaraan yang akan dinilai.</p>
@endsection

@section('content')

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">

        <form action="{{ route('superadmin.assessments.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Nama Sesi</label>
                    <input type="text"
                        name="assessment_name"
                        class="form-control"
                        value="{{ old('assessment_name') }}"
                        placeholder="Contoh: Penilaian Armada November 2026"
                        required>

                    @error('assessment_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Penilaian</label>
                    <input type="datetime-local"
                        name="assessed_at"
                        class="form-control"
                        value="{{ old('assessed_at', now()->format('Y-m-d\TH:i')) }}"
                        required>

                    @error('assessed_at')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Operator</label>
                    <select name="operator_id"
                        id="operator_id"
                        class="form-select"
                        required>

                        <option value="">Pilih Operator</option>

                        @foreach($operators as $operator)
                            <option value="{{ $operator->id }}"
                                @selected(old('operator_id') == $operator->id)>
                                {{ $operator->operator_name }}
                            </option>
                        @endforeach
                    </select>

                    @error('operator_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Rute</label>
                    <select name="route_id"
                        id="route_id"
                        class="form-select"
                        required>

                        <option value="">Pilih Rute</option>

                        @foreach($routes as $route)
                            <option value="{{ $route->id }}"
                                @selected(old('route_id') == $route->id)>
                                {{ $route->route_code }} - {{ $route->route_name }}
                            </option>
                        @endforeach
                    </select>

                    @error('route_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tipe Kendaraan</label>

                    <select name="vehicle_type"
                        id="vehicle_type"
                        class="form-select"
                        required
                        disabled>

                        <option value="">Pilih operator dan rute terlebih dahulu</option>
                    </select>

                    <small id="vehicle_type_info" class="text-muted">
                        Pilihan tipe kendaraan mengikuti ketersediaan bus aktif.
                    </small>

                    @error('vehicle_type')
                        <br>
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">Catatan</label>
                    <textarea name="notes"
                        class="form-control"
                        rows="3"
                        placeholder="Catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('superadmin.assessments.index') }}"
                    class="btn btn-light">Batal</a>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan Sesi
                </button>
            </div>

        </form>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const operatorSelect = document.getElementById('operator_id');
    const routeSelect = document.getElementById('route_id');
    const vehicleTypeSelect = document.getElementById('vehicle_type');
    const vehicleTypeInfo = document.getElementById('vehicle_type_info');

    // Data tipe kendaraan dari bus aktif di database.
    const vehicleTypesByCombination = @json($vehicleTypesByCombination);

    // Nilai lama jika validasi form sebelumnya gagal.
    const oldVehicleType = @json(old('vehicle_type'));

    function updateVehicleTypes() {

        const operatorId = operatorSelect.value;
        const routeId = routeSelect.value;

        // Reset dropdown tipe kendaraan.
        vehicleTypeSelect.innerHTML = '';

        const placeholder = document.createElement('option');
        placeholder.value = '';

        if (!operatorId || !routeId) {
            placeholder.textContent = 'Pilih operator dan rute terlebih dahulu';

            vehicleTypeSelect.appendChild(placeholder);
            vehicleTypeSelect.disabled = true;

            vehicleTypeInfo.textContent =
                'Pilihan tipe kendaraan mengikuti ketersediaan bus aktif.';

            return;
        }

        const combinationKey = operatorId + '_' + routeId;
        const vehicleTypes = vehicleTypesByCombination[combinationKey] || [];

        if (vehicleTypes.length === 0) {
            placeholder.textContent = 'Tidak ada tipe kendaraan tersedia';

            vehicleTypeSelect.appendChild(placeholder);
            vehicleTypeSelect.disabled = true;

            vehicleTypeInfo.textContent =
                'Tidak ditemukan bus aktif untuk operator dan rute ini.';

            return;
        }

        placeholder.textContent = 'Pilih Tipe Kendaraan';
        vehicleTypeSelect.appendChild(placeholder);

        vehicleTypes.forEach(function (type) {

            const option = document.createElement('option');

            option.value = type;
            option.textContent = type;

            if (type === oldVehicleType) {
                option.selected = true;
            }

            vehicleTypeSelect.appendChild(option);
        });

        vehicleTypeSelect.disabled = false;

        vehicleTypeInfo.textContent =
            vehicleTypes.length + ' tipe kendaraan tersedia untuk kombinasi ini.';
    }

    // Perbarui pilihan ketika operator atau rute berubah.
    operatorSelect.addEventListener('change', function () {
        updateVehicleTypes();
    });

    routeSelect.addEventListener('change', function () {
        updateVehicleTypes();
    });

    // Inisialisasi ketika halaman pertama kali dibuka.
    updateVehicleTypes();

});
</script>

@endsection
