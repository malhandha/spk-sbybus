
@extends('layouts.app')

@section('title', 'Manajemen Akun')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Manajemen Akun</h3>
            <p class="text-muted mb-0">Kelola seluruh akun pengguna sistem.</p>
        </div>

        <a href="{{ route('superadmin.users.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Akun
        </a>
    </div>

    @if (session('success'))
<<<<<<< HEAD
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
=======
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
>>>>>>> yudha
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('superadmin.users.index') }}"
<<<<<<< HEAD
                  method="GET" class="mb-4">
=======
                method="GET" class="mb-4">
>>>>>>> yudha

                <div class="row g-2">
                    <div class="col-md-4">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama atau email..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-auto">
                        <button class="btn btn-secondary">
                            <i class="bi bi-search"></i> Cari
                        </button>

                        <a href="{{ route('superadmin.users.index') }}"
<<<<<<< HEAD
                           class="btn btn-light border">
=======
                            class="btn btn-light border">
>>>>>>> yudha
                            Reset
                        </a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Operator</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($users as $user)
<<<<<<< HEAD
                            <tr>
                                <td>{{ $users->firstItem() + $loop->index }}</td>
                                <td class="fw-semibold">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary">
                                        {{ $user->role?->name ?? '-' }}
                                    </span>
                                </td>
                                <td>{{ $user->operator?->operator_name ?? '-' }}</td>
                                <td>
                                    @php
                                        $statusColor = match($user->status) {
                                            'active' => 'success',
                                            'pending' => 'warning',
                                            'inactive' => 'secondary',
                                            default => 'secondary',
                                        };
                                    @endphp

                                    <span class="badge bg-{{ $statusColor }}">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-2">

                                        <a href="{{ route('superadmin.users.edit', $user->id) }}"
                                           class="btn btn-sm btn-warning">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>

                                        @if ($user->id !== auth()->id())
                                            <form action="{{ route('superadmin.users.destroy', $user->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus akun {{ $user->name }}?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @else
                                            <button class="btn btn-sm btn-secondary" disabled>
                                                Akun Anda
                                            </button>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada data pengguna.
                                </td>
                            </tr>
=======
                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge bg-primary-subtle text-primary">
                                    {{ $user->role?->name ?? '-' }}
                                </span>
                            </td>
                            <td>{{ $user->operator?->operator_name ?? '-' }}</td>
                            <td>
                                @php
                                $statusColor = match($user->status) {
                                'active' => 'success',
                                'pending' => 'warning',
                                'inactive' => 'secondary',
                                default => 'secondary',
                                };
                                @endphp

                                <span class="badge bg-{{ $statusColor }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>

                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route('superadmin.users.edit', $user->id) }}"
                                        class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>

                                    @if ($user->id !== auth()->id())
                                    <form action="{{ route('superadmin.users.destroy', $user->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus akun {{ $user->name }}?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                    @else
                                    <button class="btn btn-sm btn-secondary" disabled>
                                        Akun Anda
                                    </button>
                                    @endif

                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                Belum ada data pengguna.
                            </td>
                        </tr>
>>>>>>> yudha
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $users->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
