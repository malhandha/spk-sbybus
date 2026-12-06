
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h3>Dashboard</h3>
        <p class="text-muted">
            Selamat datang, {{ $user->name }}.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <h5>Informasi Akun</h5>

            <p class="mb-1">
                Nama: {{ $user->name }}
            </p>

            <p class="mb-1">
                Email: {{ $user->email }}
            </p>

            <p class="mb-0">
                Role: {{ $roleName }}
            </p>
        </div>
    </div>

</div>
@endsection
