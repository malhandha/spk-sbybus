@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-1">Buat Profil AHP</h3>
    <p class="text-muted mb-4">Tentukan identitas profil pembobotan kriteria.</p>

    @if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('superadmin.ahp.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Profil</label>
                    <input type="text" name="profile_name"
                        class="form-control"
                        value="{{ old('profile_name', 'Pembobotan Gabungan Vendor') }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Operator</label>
                    <select name="operator_id" class="form-select" required>
                        <option value="">Pilih Operator</option>
                        @foreach($operators as $operator)
                        <option value="{{ $operator->id }}"
                            @selected(old('operator_id')==$operator->id)>
                            {{ $operator->operator_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Rute</label>
                    <select name="route_id" class="form-select" required>
                        <option value="">Pilih Rute</option>
                        @foreach($routes as $route)
                        <option value="{{ $route->id }}"
                            @selected(old('route_id')==$route->id)>
                            {{ $route->route_code }} - {{ $route->route_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Jenis Kendaraan</label>
                    <select name="vehicle_type" class="form-select" required>
                        <option value="">Pilih Jenis Kendaraan</option>
                        <option value="Electric" @selected(old('vehicle_type')==='Electric' )>
                            Electric
                        </option>
                        <option value="Diesel" @selected(old('vehicle_type')==='Diesel' )>
                            Diesel
                        </option>
                    </select>
                </div>

                <div class="alert alert-info">
                    Profil baru akan dibuat dengan matriks awal hasil penggabungan kedua vendor.
                    Periksa kembali nilai perbandingan sebelum melakukan perhitungan.
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary">Simpan dan Isi Matriks</button>
                    <a href="{{ route('superadmin.ahp.index') }}"
                        class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection