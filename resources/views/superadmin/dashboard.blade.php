@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="id">
<!-- <head>
    <meta charset="UTF-8">
    <title>Dashboard Superadmin</title>
</head> -->
<body>
<!-- 
    <h1>Dashboard Superadmin</h1> -->

    <p>
        Selamat datang,
        {{ auth()->user()->name }}
    </p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>
@endsection