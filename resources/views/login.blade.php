<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Jadwal Kereta Api</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <style>
        body {
            margin: 0;
            min-height: 100vh;
        }

        .login-bg {
            min-height: 100vh;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            background:
                url('{{ asset('uploads/kereta/keretabg.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .login-card {
            width: 100%;
            max-width: 490px;
            background: #fff;
            border: none;
            border-radius: 18px;
            padding: 30px !important;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.25);
        }

        .logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 75px;
            height: 75px;
            background: #142d4e;
            color: white;
            border-radius: 20px;
            font-size: 32px;
        }

        .text-navy {
            color: #142d4e;
        }

        .btn-accent {
            background: #f58220;
            color: white;
            border: none;
            font-weight: 600;
        }

        .btn-accent:hover {
            background: #df7015;
            color: white;
        }

        .form-control,
        .input-group-text {
            padding: 11px;
        }

        @media (max-width: 576px) {
            .login-card {
                padding: 24px !important;
            }
        }
    </style>
</head>
<body>
    <div class="login-bg">
        <div class="card login-card">
            <div class="text-center mb-4">
                <span class="logo mb-3">
                    <i class="bi bi-train-front-fill"></i>
                </span>
                <h4 class="fw-bold text-navy mb-1">
                    Login Admin
                </h4>
                <p class="text-muted small mb-0">
                    Masuk untuk mengelola data jadwal kereta api
                </p>
            </div>

            @if (session('error'))
                <div class="alert alert-danger py-2">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.action') }}" method="POST" novalidate>

                @csrf
                <div class="mb-3">

                    <label for="username" class="form-label fw-semibold">
                        Username
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>

                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            class="form-control @error('username') is-invalid @enderror"
                            placeholder="Masukkan username"
                            autofocus
                        >

                        @error('username')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>
                </div>
                <div class="mb-3">

                    <label for="password" class="form-label fw-semibold">
                        Password
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password"
                        >

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>
                </div>
                <div class="form-check mb-4">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="remember"
                        id="remember"
                        value="1"
                    >

                    <label class="form-check-label small" for="remember">
                        Ingat saya
                    </label>

                </div>
                <button type="submit" class="btn btn-accent w-100 py-2">

                    <i class="bi bi-box-arrow-in-right me-1"></i>
                    Login

                </button>

            </form>
            <div class="text-center mt-3">
                <a href="{{ route('home') }}"
                    class="small text-decoration-none text-muted">

                    <i class="bi bi-arrow-left me-1"></i>
                    Kembali ke beranda
                </a>
            </div>
            <a>Username: admin</a>
                <a>Password: admin123</a>
        </div>

    </div>
</body>
</html>