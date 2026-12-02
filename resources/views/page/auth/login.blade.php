<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(rgba(0,0,0,.55), rgba(0,0,0,.55)),
                        url('{{ asset('images/unpam.jpg') }}') center / cover no-repeat;
        }
        .login-card { width: 100%; max-width: 500px; border: 0; border-radius: 12px; overflow: hidden; }
        .login-card .card-header { background: #0d6efd; color: #fff; text-align: center; font-size: 1.5rem; padding: 18px; }
    </style>
</head>
<body>
    <div class="card login-card shadow">
        <div class="card-header">Login</div>
        <div class="card-body p-4">
            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email address</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" autofocus>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2">Login</button>
            </form>

            <hr>
            <p class="text-center text-muted small mb-1">Demo user : user@example.com / password</p>
            <p class="text-center small mb-1">Belum punya akun? <a href="{{ route('register') }}">Register</a></p>
            <p class="text-center small mb-0"><a href="{{ route('admin.login') }}">Login sebagai admin</a></p>
        </div>
    </div>
</body>
</html>