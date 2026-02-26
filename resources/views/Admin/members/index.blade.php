<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Anggota - Admin Perpustakaan</title>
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
            font-size: 1.3rem;
            letter-spacing: -0.5px;
        }
        
        /* Stat Cards */
        .stat-card {
            background: white;
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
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
            width: 5px;
            height: 100%;
        }
        
        .stat-card.primary::before { background: var(--primary); }
        .stat-card.success::before { background: var(--success); }
        .stat-card.warning::before { background: var(--warning); }
        .stat-card.danger::before { background: var(--danger); }
        
        .stat-card .card-body {
            padding: 1.5rem;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark);
        }
        
        .stat-label {
            color: #64748b;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .stat-card.primary .stat-icon { background: #e0e7ff; color: var(--primary); }
        .stat-card.success .stat-icon { background: #d1fae5; color: var(--success); }
        .stat-card.warning .stat-icon { background: #fef3c7; color: var(--warning); }
        .stat-card.danger .stat-icon { background: #fee2e2; color: var(--danger); }
        
        /* Main Card */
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
        
        /* Table */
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
        
        /* Status Badges */
        .status-badge {
            padding: 0.4em 0.8em;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-active {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #059669;
        }
        
        .status-inactive {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #dc2626;
        }
        
        /* Buttons */
        .btn-action {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-toggle {
            background: linear-gradient(135deg, var(--info) 0%, #2563eb 100%);
            border: none;
            color: white;
        }
        
        .btn-toggle:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
            color: white;
        }
        
        .btn-delete {
            background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%);
            border: none;
            color: white;
        }
        
        .btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
            color: white;
        }
        
        /* Search Box */
        .search-box {
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            padding: 0.6rem 1rem;
            transition: all 0.3s ease;
        }
        
        .search-box:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 1rem;
            color: #94a3b8;
        }
        
        .empty-state i {
            font-size: 5rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }
        
        /* Alerts */
        .alert {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        
        /* Modal */
        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        }
        
        .modal-header {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 16px 16px 0 0;
            border-bottom: 2px solid #e2e8f0;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .stat-card { margin-bottom: 1rem; }
            .table-custom { font-size: 0.85rem; }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark navbar-admin mb-4">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="/admin/dashboard">
                <i class="bi bi-shield-lock me-2"></i>Dashboard Admin
            </a>
            <div class="d-flex gap-2">
                <a href="/admin/dashboard" class="btn btn-light btn-sm">Dashboard</a>
                <a href="/admin/books" class="btn btn-light btn-sm">Buku</a>
                <a href="/admin/transactions" class="btn btn-light btn-sm">Transaksi</a>
                <form action="/logout" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-light btn-sm text-primary fw-bold">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
            <div>
                <h4 class="fw-bold mb-1">
                    <i class="bi bi-people me-2 text-info"></i>Kelola Anggota
                </h4>
                <p class="text-muted small mb-0">Kelola status dan data anggota perpustakaan</p>
            </div>
        </div>

        @if(session('success')) 
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div> 
        @endif
        
        @if(session('error')) 
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div> 
        @endif

        <!-- Statistik Cards -->
        <div class="row mb-4">
            <div class="col-6 col-md-3">
                <div class="stat-card primary h-100">
                    <div class="card-body">
                        <div class="stat-label mb-2">Total Anggota</div>
                        <div class="stat-number">{{ $members->count() }}</div>
                        <small class="text-muted">Semua anggota</small>
                        <div class="stat-icon">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card success h-100">
                    <div class="card-body">
                        <div class="stat-label mb-2">Anggota Aktif</div>
                        <div class="stat-number">{{ $members->where('status_anggota', true)->count() }}</div>
                        <small class="text-muted">Dapat meminjam</small>
                        <div class="stat-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card warning h-100">
                    <div class="card-body">
                        <div class="stat-label mb-2">Anggota Non-Aktif</div>
                        <div class="stat-number">{{ $members->where('status_anggota', false)->count() }}</div>
                        <small class="text-muted">Perlu aktivasi</small>
                        <div class="stat-icon">
                            <i class="bi bi-pause-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card danger h-100">
                    <div class="card-body">
                        <div class="stat-label mb-2">Anggota Baru</div>
                        <div class="stat-number">{{ $members->where('created_at', '>=', now()->subDays(7))->count() }}</div>
                        <small class="text-muted">7 hari terakhir</small>
                        <div class="stat-icon">
                            <i class="bi bi-person-plus"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search & Filter -->
        <div class="main-card mb-4">
            <div class="card-body p-3">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="bi bi-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control search-box border-start-0" 
                                   id="searchMember" placeholder="Cari username...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select search-box" id="filterStatus">
                            <option value="all">Semua Status</option>
                            <option value="active">Aktif</option>
                            <option value="inactive">Non-Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-outline-secondary w-100" onclick="resetFilter()">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Anggota -->
        <div class="main-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-list-ul me-2"></i>Daftar Anggota
                </h6>
                <span class="badge bg-info">{{ $members->count() }} Anggota</span>
            </div>
            <div class="card-body p-0">
                @if($members->count() > 0)
                <div class="table-responsive">
                    <table class="table table-custom mb-0" id="membersTable">
                        <thead>
                            <tr>
                                <th class="ps-3">Username</th>
                                <th>Status</th>
                                <th>Terdaftar</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($members as $m)
                            <tr class="member-row" data-status="{{ $m->status_anggota ? 'active' : 'inactive' }}" data-username="{{ strtolower($m->username) }}">
                                <td class="ps-3">
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" 
                                             style="width: 40px; height: 40px;">
                                            <i class="bi bi-person-fill text-secondary"></i>
                                        </div>
                                        <div>
                                            <div class="fw-bold">{{ $m->username }}</div>
                                            <small class="text-muted">{{ $m->email ?? 'Tidak ada email' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($m->status_anggota)
                                        <span class="status-badge status-active">
                                            <i class="bi bi-check-circle me-1"></i>Aktif
                                        </span>
                                    @else
                                        <span class="status-badge status-inactive">
                                            <i class="bi bi-x-circle me-1"></i>Non-Aktif
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $m->created_at->format('d M Y') }}</div>
                                    <small class="text-muted">{{ $m->created_at->format('H:i') }}</small>
                                </td>
                                <td class="text-end pe-3">
                                    <form action="/admin/members/{{ $m->id }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-action btn-toggle" 
                                                title="{{ $m->status_anggota ? 'Non-Aktifkan' : 'Aktifkan' }}">
                                            <i class="bi bi-arrow-repeat me-1"></i>
                                            {{ $m->status_anggota ? 'Non-Aktif' : 'Aktif' }}
                                        </button>
                                    </form>
                                    <form action="/admin/members/{{ $m->id }}" method="POST" class="d-inline" 
                                          onsubmit="return confirm('Yakin ingin menghapus anggota ini? Pastikan tidak ada pinjaman aktif!')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-action btn-delete" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h5 class="fw-bold mb-2">Belum Ada Anggota</h5>
                    <p class="small mb-3">Anggota akan muncul setelah ada yang mendaftar</p>
                    <a href="/register" class="btn btn-action btn-toggle" target="_blank">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Lihat Halaman Register
                    </a>
                </div>
                @endif
            </div>
        </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Search & Filter
        document.getElementById('searchMember').addEventListener('keyup', function() {
            filterMembers();
        });

        document.getElementById('filterStatus').addEventListener('change', function() {
            filterMembers();
        });

        function filterMembers() {
            const search = document.getElementById('searchMember').value.toLowerCase();
            const filter = document.getElementById('filterStatus').value;
            const rows = document.querySelectorAll('.member-row');

            rows.forEach(row => {
                const username = row.getAttribute('data-username');
                const status = row.getAttribute('data-status');
                
                let show = true;

                // Search filter
                if (search && !username.includes(search)) {
                    show = false;
                }

                // Status filter
                if (filter === 'active' && status !== 'active') show = false;
                if (filter === 'inactive' && status !== 'inactive') show = false;

                row.style.display = show ? '' : 'none';
            });
        }

        function resetFilter() {
            document.getElementById('searchMember').value = '';
            document.getElementById('filterStatus').value = 'all';
            filterMembers();
        }
    </script>
</body>
</html>