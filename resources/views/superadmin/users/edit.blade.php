
@extends('layouts.app')

@section('title', 'Edit Akun')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
<<<<<<< HEAD
        <h3>Edit Akun</h3>
=======
        <h3 class="text-bold">Edit Akun</h3>
>>>>>>> yudha
        <p class="text-muted">Perbarui informasi akun pengguna.</p>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('superadmin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name"
                        class="form-control"
                        value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                        class="form-control"
                        value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password"
                            class="form-control">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
                        @error('password')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation"
                            class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role_id" class="form-select" required>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}"
                                @selected(old('role_id', $user->role_id) == $role->id)>
                                {{ $role->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Operator</label>
                    <select name="operator_id" class="form-select">
                        <option value="">Tidak memilih operator</option>
                        @foreach ($operators as $operator)
                            <option value="{{ $operator->id }}"
                                @selected(old('operator_id', $user->operator_id) == $operator->id)>
                                {{ $operator->operator_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Status Akun</label>
                    <select name="status" class="form-select" required>
                        <option value="active" @selected(old('status', $user->status) == 'active')>Active</option>
                        <option value="pending" @selected(old('status', $user->status) == 'pending')>Pending</option>
                        <option value="inactive" @selected(old('status', $user->status) == 'inactive')>Inactive</option>
                    </select>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('superadmin.users.index') }}"
                        class="btn btn-secondary">
                        Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection
