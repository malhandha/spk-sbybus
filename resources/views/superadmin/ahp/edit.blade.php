@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <h3 class="fw-bold mb-4">Edit Profil AHP</h3>

    @if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
        <div>{{ $error }}</div>
        @endforeach
    </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form action="{{ route('superadmin.ahp.update', $profile) }}"
                method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Profil</label>
                    <input type="text" name="profile_name"
                        class="form-control"
                        value="{{ old('profile_name', $profile->profile_name) }}"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Operator</label>
                    <select name="operator_id" class="form-select" required>
                        @foreach($operators as $operator)
                        <option value="{{ $operator->id }}"
                            @selected(old('operator_id', $profile->operator_id) == $operator->id)>
                            {{ $operator->operator_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Rute</label>
                    <select name="route_id" class="form-select" required>
                        @foreach($routes as $route)
                        <option value="{{ $route->id }}"
                            @selected(old('route_id', $profile->route_id) == $route->id)>
                            {{ $route->route_code }} - {{ $route->route_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Jenis Kendaraan</label>
                    <select name="vehicle_type" class="form-select" required>
                        <option value="Electric"
                            @selected(old('vehicle_type', $profile->vehicle_type) === 'Electric')>
                            Electric
                        </option>
                        <option value="Diesel"
                            @selected(old('vehicle_type', $profile->vehicle_type) === 'Diesel')>
                            Diesel
                        </option>
                    </select>
                </div>

                <button class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('superadmin.ahp.index') }}"
                    class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection