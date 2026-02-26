<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Transaksi - Admin Perpustakaan</title>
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
        .stat-card.warning::before { background: var(--warning); }
        .stat-card.success::before { background: var(--success); }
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
        .stat-card.warning .stat-icon { background: #fef3c7; color: var(--warning); }
        .stat-card.success .stat-icon { background: #d1fae5; color: var(--success); }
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
            padding: 0.5rem 1.25rem;
            font-size: 0.85rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-return {
            background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
            border: none;
            color: white;
        }
        
        .btn-return:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
            color: white;
        }
        
        .btn-add {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border: none;
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
        }
        
        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.4);
            color: white;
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
                <a href="/admin/members" class="btn btn-light btn-sm">Anggota</a>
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
                    <i class="bi bi-table me-2 text-primary"></i>Monitoring Transaksi
                </h4>
                <p class="text-muted small mb-0">Pantau semua transaksi peminjaman buku</p>
            </div>
            <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addTransactionModal">
                <i class="bi bi-plus-circle me-2"></i>Transaksi Manual
            </button>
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
                        <div class="stat-label mb-2">Total Transaksi</div>
                        <div class="stat-number">{{ $stats['total'] ?? 0 }}</div>
                        <small class="text-muted">Semua waktu</small>
                        <div class="stat-icon">
                            <i class="bi bi-receipt"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card warning h-100">
                    <div class="card-body">
                        <div class="stat-label mb-2">Sedang Dipinjam</div>
                        <div class="stat-number">{{ $stats['dipinjam'] ?? 0 }}</div>
                        <small class="text-muted">Belum kembali</small>
                        <div class="stat-icon">
                            <i class="bi bi-book"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card success h-100">
                    <div class="card-body">
                        <div class="stat-label mb-2">Sudah Kembali</div>
                        <div class="stat-number">{{ $stats['kembali'] ?? 0 }}</div>
                        <small class="text-muted">Selesai</small>
                        <div class="stat-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card danger h-100">
                    <div class="card-body">
                        <div class="stat-label mb-2">Terlambat</div>
                        <div class="stat-number">{{ $stats['terlambat'] ?? 0 }}</div>
                        <small class="text-muted">Perlu tindakan</small>
                        <div class="stat-icon">
                            <i class="bi bi-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Transaksi -->
        <div class="main-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-list-ul me-2"></i>Daftar Semua Transaksi
                </h6>
                <span class="badge bg-primary">{{ $transactions->count() }} Data</span>
            </div>
            <div class="card-body p-0">
                @if($transactions->count() > 0)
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
                            @foreach($transactions as $t)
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
                                        @if($t->isLate()) 
                                            <i class="bi bi-exclamation-triangle-fill text-danger"></i>
                                        @endif
                                    </div>
                                    @if($t->isLate() && $t->status == 'dipinjam')
                                        <small class="text-danger" style="font-size: 0.7rem;">
                                            TERLAMBAT
                                        </small>
                                    @endif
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
                                    @if($t->status == 'dipinjam')
                                    <form action="/admin/transactions/return/{{ $t->id }}" method="POST" class="d-inline" onsubmit="return confirm('Konfirmasi pengembalian buku ini?')">
                                        @csrf
                                        <button type="submit" class="btn btn-action btn-return">
                                            <i class="bi bi-arrow-return-left me-1"></i>Kembalikan
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-success small">
                                        <i class="bi bi-check-circle-fill"></i> Selesai
                                    </span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h5 class="fw-bold mb-2">Belum Ada Transaksi</h5>
                    <p class="small mb-3">Mulai buat transaksi untuk melihat data</p>
                    <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addTransactionModal">
                        <i class="bi bi-plus-circle me-1"></i>Buat Transaksi Pertama
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Transaksi Manual -->
    <div class="modal fade" id="addTransactionModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="/admin/transactions" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-plus-circle me-2"></i>Transaksi Manual
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-info small">
                            <i class="bi bi-info-circle me-1"></i>
                            <strong>Info:</strong> Peminjaman buku berlaku selama <strong>7 hari</strong> dari tanggal pinjam.
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Siswa</label>
                            <select name="user_id" class="form-select" required>
                                <option value="">-- Pilih Siswa --</option>
                                @foreach($members as $m)
                                    <option value="{{ $m->id }}">{{ $m->username }} 
                                        @if(!$m->status_anggota) (Non-Aktif) @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih Buku</label>
                            <select name="book_id" class="form-select" required>
                                <option value="">-- Pilih Buku --</option>
                                @foreach($books as $b)
                                    <option value="{{ $b->id }}">
                                        {{ $b->judul }} (Stok: {{ $b->stok }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label fw-bold">Tanggal Pinjam</label>
                                <input type="date" name="tanggal_pinjam" class="form-control" 
                                       value="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label fw-bold">Jatuh Tempo (+7 Hari)</label>
                                <input type="date" name="tanggal_jatuh_tempo" class="form-control" 
                                       value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>Buat Transaksi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>