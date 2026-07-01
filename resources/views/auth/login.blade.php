<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rekayasa Web | SI UNPAM</title>
    <link href="https://unpkg.com/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url("{{ asset('bg-unpam.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            font-family: 'Segoe UI', sans-serif;
        }
        /* OVERLAY MAROON KHAS UNPAM */
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(128, 0, 0, 0.7);
            z-index: 1;
        }
        .login-container {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 400px;
        }
        .card-login {
            border: none;
            border-radius: 10px;
            background: #ffffff;
            box-shadow: 0 8px 24px rgba(0,0,0,0.3);
            overflow: hidden;
        }
        .login-header {
            background: #800000; /* Maroon */
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .btn-login {
            background-color: #800000;
            border: none;
        }
        .btn-login:hover {
            background-color: #600000;
        }
    </style>
</head>
<body>

<div class="login-container px-3">
    <div class="card card-login">
        <div class="login-header">
            <h3 class="fw-bold m-0">Login</h3>
            <small class="text-white-50">Rekayasa Web | SI UNPAM</small>
        </div>
        <div class="card-body p-4">

            @if($errors->has('loginError'))
                <div class="alert alert-danger py-2 small border-0 text-center" role="alert">
                    {{ $errors->first('loginError') }}
                </div>
            @endif

            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-secondary">Email / Username</label>
                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" placeholder="Masukkan username">
                    @error('username')
                        <div class="invalid-feedback small">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold text-secondary">Password</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password">
                    @error('password')
                        <div class="invalid-feedback small">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-login btn-primary w-100 fw-bold py-2 shadow-sm">Login</button>
            </form>
            <div class="text-center mt-3">
                <small class="text-muted" style="font-size: 11px;">Rekayasa Web | SI UNPAM</small>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
