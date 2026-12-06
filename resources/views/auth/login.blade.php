
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SPK Suroboyo Bus</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f172a, #1e3a8a, #2563eb);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
        }

        .brand-icon {
            width: 65px;
            height: 65px;
            background: #dbeafe;
            color: #1d4ed8;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 18px;
        }

        .form-control {
            padding: 12px 14px;
            border-radius: 10px;
        }

        .btn-login {
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            background: #1d4ed8;
            border: none;
        }

        .btn-login:hover {
            background: #1e40af;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="text-center mb-4">
            <div class="brand-icon">🚌</div>
            <h3 class="fw-bold mb-1">SPK Suroboyo Bus</h3>
            <p class="text-muted mb-0">Sistem Pendukung Keputusan</p>
        </div>

        <hr class="mb-4">

        <h5 class="fw-bold mb-1">Login Superadmin</h5>
        <p class="text-muted small mb-4">Silakan masuk untuk mengakses sistem.</p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

<<<<<<< HEAD
        <form action="{{ route('login.process') }}" method="POST">
=======
        <form action="{{ route('login.process', [], false) }}" method="POST">
>>>>>>> yudha
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                >
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="btn btn-primary btn-login w-100">
                Login Sekarang
            </button>
        </form>

        <div class="text-center mt-4">
            <small class="text-muted">
                &copy; {{ date('Y') }} SPK Suroboyo Bus
            </small>
        </div>

    </div>

</body>
</html>