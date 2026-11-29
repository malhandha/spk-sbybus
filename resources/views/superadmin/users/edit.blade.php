@extends('layouts.app')

@section('title', 'Edit Akun')

@section('content')
<div class="container-fluid">
    <h3 class="mb-4">Edit Akun Pengguna</h3>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('superadmin.users.update', $user->id) }}"
                method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name"
                        class="form-control"
                        value="{{ old('name', $user->name) }}" required>
                    @error('name')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                        class="form-control"
                        value="{{ old('email', $user->email) }}" required>
                    @error('email')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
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
                    @error('role_id')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Operator</label>
                    <select name="operator_id" class="form-select">
                        <option value="">Tidak terikat operator</option>
                        @foreach ($operators as $operator)
                        <option value="{{ $operator->id }}"
                            @selected(old('operator_id', $user->operator_id) == $operator->id)>
                            {{ $operator->operator_name }}
                        </option>
                        @endforeach
                    </select>
                    @error('operator_id')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <p class="text-muted">
                    Kosongkan password jika tidak ingin mengubahnya.
                </p>

                <div class="mb-3">
                    <label class="form-label">Password Baru</label>
                    <input type="password" name="password"
                        class="form-control">
                    @error('password')
                    <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation"
                        class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>

                <a href="{{ route('superadmin.users.index') }}"
                    class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>
@endsection