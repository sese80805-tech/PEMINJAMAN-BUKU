<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Perpustakaan Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .register-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
        }
        .card-header-custom {
            background: #f8f9fa;
            padding: 2rem;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
        }
        .nav-pills .nav-link {
            color: #495057;
            font-weight: 600;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
        }
        .nav-pills .nav-link.active {
            background: #667eea;
            color: white;
        }
        .form-control-lg {
            border-radius: 8px;
            border: 1px solid #ced4da;
        }
        .form-control-lg:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .btn-register {
            padding: 0.75rem;
            font-size: 1rem;
            font-weight: 700;
            width: 100%;
        }
        .btn-admin {
            background: #667eea;
            border-color: #667eea;
            color: white;
        }
        .btn-siswa {
            background: #28a745;
            border-color: #28a745;
            color: white;
        }
        .hidden { display: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="register-card">
                    <div class="card-header-custom">
                        <h2 class="fw-bold mb-1">📝 Daftar Akun</h2>
                        <p class="text-muted mb-0">Registrasi Anggota Perpustakaan</p>
                    </div>

                    <div class="p-4">
                        @if(session('success')) 
                            <div class="alert alert-success alert-dismissible fade show">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div> 
                        @endif

                        @if(session('error')) 
                            <div class="alert alert-danger alert-dismissible fade show">
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div> 
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <!-- Tab Pilihan Role -->
                        <ul class="nav nav-pills nav-fill mb-4" id="registerTab" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active" id="siswa-tab" data-bs-toggle="pill" type="button" onclick="setRole('siswa')">
                                    🎓 Siswa
                                </button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link" id="admin-tab" data-bs-toggle="pill" type="button" onclick="setRole('admin')">
                                    👤 Admin
                                </button>
                            </li>
                        </ul>

                        <form action="/register" method="POST">
                            @csrf
                            <input type="hidden" name="role_select" id="role_select" value="siswa">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Username</label>
                                <input type="text" name="username" class="form-control form-control-lg" required value="{{ old('username') }}">
                                <small class="text-muted">Minimal 4 karakter</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Password</label>
                                <input type="password" name="password" class="form-control form-control-lg" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="form-control form-control-lg" required>
                            </div>

                            <button type="submit" class="btn btn-register btn-siswa" id="btn-register">
                                DAFTAR SEBAGAI <span id="btn-role-text">SISWA</span>
                            </button>
                        </form>

                        <div class="info-box mt-3 p-3 bg-light rounded text-center small">
                            <strong>ℹ️ Informasi:</strong>
                            <p class="mb-0 mt-1">Akun akan langsung aktif setelah registrasi.</p>
                        </div>
                    </div>

                    <div class="text-center py-3 bg-light border-top">
                        <span class="text-muted">Sudah punya akun?</span>
                        <a href="/login/admin" class="text-decoration-none fw-bold">Login Disini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function setRole(role) {
            document.getElementById('role_select').value = role;
            const btn = document.getElementById('btn-register');
            const text = document.getElementById('btn-role-text');
            
            if(role === 'admin') {
                text.innerText = 'ADMIN';
                btn.className = 'btn btn-register btn-admin';
            } else {
                text.innerText = 'SISWA';
                btn.className = 'btn btn-register btn-siswa';
            }
        }
    </script>
</body>
</html>