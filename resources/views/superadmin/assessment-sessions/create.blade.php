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
                        placeholder="Contoh: Penilaian Armada November 2026">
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
                    <select name="operator_id" class="form-select" required>
                        <option value="">Pilih Operator</option>
                        @foreach($operators as $operator)
                        <option value="{{ $operator->id }}"
                            @selected(old('operator_id')==$operator->id)>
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
                    <select name="route_id" class="form-select" required>
                        <option value="">Pilih Rute</option>
                        @foreach($routes as $route)
                        <option value="{{ $route->id }}"
                            @selected(old('route_id')==$route->id)>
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
                    <input type="text"
                        name="vehicle_type"
                        class="form-control"
                        value="{{ old('vehicle_type') }}"
                        placeholder="Contoh: Bus Listrik"
                        required>
                    @error('vehicle_type')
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

@endsection