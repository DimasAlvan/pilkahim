<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PILKAHIM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #1E3A8A 0%, #0F172A 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
        }
        .btn-navy {
            background-color: #1E3A8A;
            color: #fff;
            font-weight: 600;
            padding: 12px;
        }
        .btn-navy:hover {
            background-color: #172554;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="card login-card p-4 p-md-5 bg-white">
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-3" style="width: 60px; height: 60px;">
                <i class="bi bi-award-fill fs-2"></i>
            </div>
            <h3 class="fw-bold text-dark mb-1">PILKAHIM</h3>
            <p class="text-muted small">Sistem Penunjang Keputusan Pemilihan Ketua Himpunan (HIMAIRO)</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-medium small">Username</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                    <input type="text" name="username" class="form-control" placeholder="Masukkan username" value="{{ old('username') }}" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-medium small">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                </div>
            </div>
            <button type="submit" class="btn btn-navy w-100 rounded-3">
                Masuk Sistem <i class="bi bi-arrow-right ms-1"></i>
            </button>
        </form>

        <div class="mt-4 pt-3 border-top text-center">
            <small class="text-muted d-block">Akun Demo:</small>
            <small class="text-secondary">Admin: <b>admin</b> / <b>admin123</b> &nbsp;|&nbsp; Penilai: <b>penilai</b> / <b>penilai123</b></small>
        </div>
    </div>
</body>
</html>