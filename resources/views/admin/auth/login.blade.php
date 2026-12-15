<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - AdTracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 40%, #ffffff 100%);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            position: relative;
            overflow: hidden;
        }
        body::before, body::after {
            content: '';
            position: absolute;
            border-radius: 999px;
            filter: blur(10px);
            z-index: 0;
        }
        body::before { width: 320px; height: 320px; background: rgba(249,115,22,.15); top: -80px; left: -60px; }
        body::after { width: 260px; height: 260px; background: rgba(251,146,60,.18); bottom: -60px; right: -40px; }
        .login-wrap { position: relative; z-index: 1; width: 100%; max-width: 440px; }
        .brand { text-align: center; margin-bottom: 24px; }
        .brand-mark { color: #ea580c; font-weight: 800; font-size: 1.8rem; letter-spacing: .5px; text-decoration: none; }
        .brand-mark span { color: #1f2937; }
        .login-card { border: 0; border-radius: 20px; box-shadow: 0 20px 50px rgba(234, 88, 12, .10); overflow: hidden; }
        .login-card .card-header { background: linear-gradient(135deg, #f97316, #ea580c); color: #fff; padding: 28px 28px 22px; border: 0; }
        .login-card .card-body { padding: 28px; }
        .form-control { padding: 12px 14px; border-radius: 10px; border: 1px solid #e5e7eb; }
        .form-control:focus { border-color: #fdba74; box-shadow: 0 0 0 .2rem rgba(249,115,22,.12); }
        .btn-orange { background: #f97316; color: #fff; border: none; padding: 12px; border-radius: 10px; font-weight: 700; }
        .btn-orange:hover { background: #ea580c; color: #fff; }
        .demo-box { background: #fff7ed; border: 1px solid #fed7aa; border-radius: 10px; padding: 12px 14px; font-size: .85rem; color: #9a3412; }
    </style>
</head>
<body>
    <div class="login-wrap">
        <div class="brand">
            <a class="brand-mark" href="{{ route('home') }}"><i class="bi bi-bullseye"></i> AD<span>TRACKER</span></a>
            <p class="text-muted mt-2 mb-0">Masuk ke panel admin</p>
        </div>
        <div class="card login-card">
            <div class="card-header text-center">
                <div class="d-inline-flex align-items-center justify-content-center bg-white bg-opacity-25 rounded-circle mb-2" style="width:52px;height:52px;">
                    <i class="bi bi-shield-lock-fill fs-4"></i>
                </div>
                <h4 class="mb-1 fw-bold">Admin Login</h4>
                <p class="mb-0 small text-white-50">Gunakan akun admin untuk mengelola campaign</p>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger py-2">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.login.attempt') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="admin@adtracker.com" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-orange w-100">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Login
                    </button>
                </form>

                <div class="demo-box mt-4">
                    <div class="fw-semibold mb-1"><i class="bi bi-info-circle me-1"></i>Demo Login</div>
                    <div>Email: <code>admin@adtracker.com</code></div>
                    <div>Password: <code>admin12345</code></div>
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('home') }}" class="text-decoration-none text-muted small"><i class="bi bi-arrow-left me-1"></i>Kembali ke website</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
