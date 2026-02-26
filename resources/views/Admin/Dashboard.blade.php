<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --secondary: #64748b;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --dark: #1e293b;
            --light: #f8fafc;
        }
        
        * {
            font-family: 'Inter', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f0f4ff 0%, #e8efff 100%);
            min-height: 100vh;
        }
        
        /* Navbar */
        .navbar-admin {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            box-shadow: 0 4px 20px rgba(79, 70, 229, 0.3);
            padding: 1rem 0;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: -0.5px;
        }
        
        /* Stats Cards */
        .stat-card {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
        }
        
        .stat-card.primary::before { background: var(--primary); }
        .stat-card.warning::before { background: var(--warning); }
        .stat-card.danger::before { background: var(--danger); }
        .stat-card.success::before { background: var(--success); }
        .stat-card.info::before { background: var(--info); }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .stat-card.primary .stat-icon { background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); color: var(--primary); }
        .stat-card.warning .stat-icon { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); color: var(--warning); }
        .stat-card.danger .stat-icon { background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); color: var(--danger); }
        .stat-card.success .stat-icon { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); color: var(--success); }
        .stat-card.info .stat-icon { background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); color: var(--info); }
        
        /* Menu Cards */
        .menu-card {
            text-decoration: none;
            color: inherit;
        }
        
        .menu-card:hover {
            text-decoration: none;
        }
        
        .menu-card .card {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        
        .menu-card:hover .card {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .menu-icon {
            width: 70px;
            height: 70px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 1rem;
        }
        
        .menu-card.books .menu-icon { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); color: var(--success); }
        .menu-card.members .menu-icon { background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); color: var(--info); }
        .menu-card.transactions .menu-icon { background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); color: var(--primary); }
        
        /* Table */
        .main-card {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .main-card .card-header {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 2px solid #e2e8f0;
            padding: 1.25rem 1.5rem;
        }
        
        .table-custom thead th {
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            color: #64748b;
            padding: 1rem;
        }
        
        .table-custom tbody td {
            padding: 1rem;
            vertical-align: middle;
            font-size: 0.9rem;
        }
        
        .table-custom tbody tr {
            transition: all 0.2s ease;
        }
        
        .table-custom tbody tr:hover {
            background: #f8fafc;
        }
        
        /* Badges */
        .status-badge {
            padding: 0.4em 0.8em;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-borrowed {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #d97706;
        }
        
        .status-returned {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #059669;
        }
        
        .status-late {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #dc2626;
        }
        
        /* Buttons */
        .btn-action {
            padding: 0.4rem 1rem;
            font-size: 0.85rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-view {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border: none;
            color: white;
        }
        
        .btn-view:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
            color: white;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #94a3b8;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        /* Quick Actions */
        .quick-action-btn {
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem;
            text-align: center;
            transition: all 0.3s ease;
            color: var(--dark);
            text-decoration: none;
            display: block;
        }
        
        .quick-action-btn:hover {
            border-color: var(--primary);
            background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
            color: var(--primary);
            text-decoration: none;
            transform: translateY(-2px);
        }
        
        .quick-action-btn i {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        
        /* Welcome Section */
        .welcome-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 16px;
            padding: 2rem;
            color: white;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 20px rgba(79, 70, 229, 0.3);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .stat-card { margin-bottom: 1rem; }
            .menu-card .card { margin-bottom: 1rem; }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark navbar-admin">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="#">
                <i class="bi bi-shield-lock me-2"></i>Dashboard Admin
            </a>
            <div class="d-flex align-items-center gap-3">
                <div class="d-none d-md-block text-white opacity-75">
                    <small>{{ date('d M Y') }}</small>
                </div>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>Admin
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/admin/dashboard"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="/logout" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 py-4">
        <!-- Menu Utama -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <a href="/admin/books" class="menu-card books">
                    <div class="card h-100">
                        <div class="card-body text-center py-5">
                            <div class="menu-icon">
                                <i class="bi bi-book"></i>
                            </div>
                            <h5 class="fw-bold mb-2">Kelola Buku</h5>
                            <p class="text-muted small mb-3">Tambah, edit, hapus buku</p>
                            <span class="badge bg-success">CRUD Lengkap</span>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="/admin/members" class="menu-card members">
                    <div class="card h-100">
                        <div class="card-body text-center py-5">
                            <div class="menu-icon">
                                <i class="bi bi-people"></i>
                            </div>
                            <h5 class="fw-bold mb-2">Kelola Anggota</h5>
                            <p class="text-muted small mb-3">Aktifkan/hapus anggota</p>
                            <span class="badge bg-info">User Management</span>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 mb-3">
                <a href="/admin/transactions" class="menu-card transactions">
                    <div class="card h-100">
                        <div class="card-body text-center py-5">
                            <div class="menu-icon">
                                <i class="bi bi-table"></i>
                            </div>
                            <h5 class="fw-bold mb-2">Monitoring Transaksi</h5>
                            <p class="text-muted small mb-3">Semua transaksi peminjaman</p>
                            <span class="badge bg-primary">Real-time</span>
                        </div>
                    </div>
                </a>
            </div>
        </div>

        <!-- Transaksi Terbaru -->
        <div class="main-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-clock-history me-2"></i>Transaksi Terbaru
                </h6>
                <a href="/admin/transactions" class="btn btn-sm btn-view">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body p-0">
                @if($recentTransactions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-custom mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Siswa</th>
                                <th>Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentTransactions->take(5) as $t)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-bold">{{ $t->user->username }}</div>
                                    <small class="text-muted">{{ $t->user->email ?? 'Siswa' }}</small>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ Str::limit($t->book->judul, 30) }}</div>
                                    <small class="text-muted">{{ $t->book->pengarang }}</small>
                                </td>
                                <td>
                                    <div>{{ $t->tanggal_pinjam }}</div>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($t->tanggal_pinjam)->diffForHumans() }}</small>
                                </td>
                                <td>
                                    <div class="{{ $t->isLate() ? 'text-danger fw-bold' : '' }}">
                                        {{ $t->tanggal_jatuh_tempo }}
                                        @if($t->isLate()) <i class="bi bi-exclamation-triangle text-danger"></i> @endif
                                    </div>
                                </td>
                                <td>
                                    @if($t->status == 'dipinjam')
                                        @if($t->isLate())
                                            <span class="status-badge status-late">
                                                <i class="bi bi-exclamation-circle me-1"></i>Terlambat
                                            </span>
                                        @else
                                            <span class="status-badge status-borrowed">
                                                <i class="bi bi-clock me-1"></i>Dipinjam
                                            </span>
                                        @endif
                                    @else
                                        <span class="status-badge status-returned">
                                            <i class="bi bi-check-circle me-1"></i>Kembali
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <a href="/admin/transactions" class="btn btn-action btn-view btn-sm">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h5 class="fw-bold">Belum Ada Transaksi</h5>
                    <p class="small mb-3">Mulai buat transaksi untuk melihat data</p>
                    <a href="/admin/transactions" class="btn btn-view btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Buat Transaksi Pertama
                    </a>
                </div>
                @endif
            </div>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>