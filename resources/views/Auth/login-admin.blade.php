<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Perpustakaan Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            width: 100%;
            max-width: 400px;
            border-top: 5px solid #1e3c72;
        }
        .btn-admin {
            background: #1e3c72;
            color: white;
            font-weight: 700;
        }
        .btn-admin:hover {
            background: #162d5a;
            color: white;
        }
        .info-akun {
            background: #e7f3ff;
            border-radius: 8px;
            padding: 1rem;
            margin-top: 1.5rem;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="login-card p-4">
                    <div class="text-center mb-4">
                        <h1 class="display-3">👤</h1>
                        <h3 class="fw-bold">Login Admin</h3>
                        <p class="text-muted">Kelola Sistem Perpustakaan</p>
                    </div>

                    @if(session('error')) 
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div> 
                    @endif

                    @if(session('success')) 
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div> 
                    @endif

                    <form action="/login" method="POST">
                        @csrf
                        <input type="hidden" name="role_select" value="admin">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Username</label>
                            <input type="text" name="username" class="form-control form-control-lg" placeholder="admin" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" placeholder="••••••" required>
                        </div>
                        <button type="submit" class="btn btn-admin btn-lg w-100">
                            🔐 MASUK SEBAGAI ADMIN
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <small class="text-muted">Bukan admin?</small><br>
                        <a href="/login/siswa" class="text-decoration-none fw-bold">Login sebagai Siswa →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>