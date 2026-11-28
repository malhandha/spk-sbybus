@extends('layouts.app')

@section('title', 'Manajemen Akun')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Manajemen Akun</h3>
            <p class="text-muted mb-0">Kelola seluruh akun pengguna sistem.</p>
        </div>

        <button class="btn btn-primary" disabled>
            + Tambah Akun
        </button>
    </div>

    <div class="card">
        <div class="card-body">

            <form action="{{ route('superadmin.users.index') }}"
                  method="GET"
                  class="mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama atau email..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-secondary">
                            Cari
                        </button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Operator</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $users->firstItem() + $loop->index }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->role?->name ?? '-' }}</td>
                                <td>{{ $user->operator?->operator_name ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-{{ $user->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    Belum ada data pengguna.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $users->links() }}

        </div>
    </div>
</div>
@endsection
