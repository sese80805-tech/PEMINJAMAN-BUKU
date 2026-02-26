<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Buku - Admin Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #3b82f6;
            --purple: #8b5cf6;
            --pink: #ec4899;
            --orange: #f97316;
        }
        
        * {
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f0f4ff 0%, #e8efff 100%);
            min-height: 100vh;
        }
        
        .navbar-admin {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            box-shadow: 0 4px 20px rgba(79, 70, 229, 0.3);
        }
        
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
            color: #1e293b;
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
        }
        
        .table-custom tbody tr {
            transition: all 0.2s ease;
        }
        
        .table-custom tbody tr:hover {
            background: #f8fafc;
        }
        
        .book-thumbnail {
            width: 60px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .book-preview {
            max-width: 200px;
            max-height: 280px;
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .btn-action {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-edit {
            background: linear-gradient(135deg, var(--info) 0%, #2563eb 100%);
            border: none;
            color: white;
        }
        
        .btn-edit:hover {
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
        
        .btn-add {
            background: linear-gradient(135deg, var(--success) 0%, #059669 100%);
            border: none;
            color: white;
            padding: 0.6rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
        }
        
        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(16, 185, 129, 0.4);
            color: white;
        }
        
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
        
        .stock-badge {
            padding: 0.5em 0.9em;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
        }
        
        .category-badge {
            padding: 0.4em 0.8em;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .kategori-fiksi { background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%); color: #dc2626; }
        .kategori-sains { background: linear-gradient(135deg, #bfdbfe 0%, #93c5fd 100%); color: #2563eb; }
        .kategori-sejarah { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); color: #d97706; }
        .kategori-teknologi { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); color: #059669; }
        .kategori-umum { background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); color: #4f46e5; }
        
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
        
        .category-select {
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            padding: 0.6rem 1rem;
            transition: all 0.3s ease;
        }
        
        .category-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }
        
        @media (max-width: 768px) {
            .stat-card { margin-bottom: 1rem; }
            .table-custom { font-size: 0.85rem; }
            .book-thumbnail { width: 50px; height: 70px; }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark navbar-admin mb-4">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="/admin/dashboard">
                <i class="bi bi-shield-lock me-2"></i>Dashboard Admin
            </a>
            <div class="d-flex gap-2">
                <a href="/admin/dashboard" class="btn btn-light btn-sm">Dashboard</a>
                <a href="/admin/members" class="btn btn-light btn-sm">Anggota</a>
                <a href="/admin/transactions" class="btn btn-light btn-sm">Transaksi</a>
                <a href="/admin/visitors" class="btn btn-light btn-sm">Pengunjung</a>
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
                    <i class="bi bi-book me-2 text-success"></i>Kelola Buku
                </h4>
                <p class="text-muted small mb-0">Tambah, edit, dan hapus data buku perpustakaan</p>
            </div>
            <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addBookModal">
                <i class="bi bi-plus-circle me-2"></i>Tambah Buku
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
                        <div class="stat-label mb-2">Total Buku</div>
                        <div class="stat-number">{{ $books->count() }}</div>
                        <small class="text-muted">Semua buku</small>
                        <div class="stat-icon">
                            <i class="bi bi-collection"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card success h-100">
                    <div class="card-body">
                        <div class="stat-label mb-2">Stok Tersedia</div>
                        <div class="stat-number">{{ $books->sum('stok') }}</div>
                        <small class="text-muted">Total stok</small>
                        <div class="stat-icon">
                            <i class="bi bi-box-seam"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card warning h-100">
                    <div class="card-body">
                        <div class="stat-label mb-2">Stok Rendah</div>
                        <div class="stat-number">{{ $books->where('stok', '<=', 5)->count() }}</div>
                        <small class="text-muted">Perlu ditambah</small>
                        <div class="stat-icon">
                            <i class="bi bi-exclamation-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="stat-card danger h-100">
                    <div class="card-body">
                        <div class="stat-label mb-2">Stok Habis</div>
                        <div class="stat-number">{{ $books->where('stok', 0)->count() }}</div>
                        <small class="text-muted">Tidak tersedia</small>
                        <div class="stat-icon">
                            <i class="bi bi-x-circle"></i>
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
                                   id="searchBook" placeholder="Cari judul atau pengarang...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select search-box" id="filterCategory">
                            <option value="all">Semua Kategori</option>
                            <option value="fiksi">Fiksi</option>
                            <option value="sains">Sains</option>
                            <option value="sejarah">Sejarah</option>
                            <option value="teknologi">Teknologi</option>
                            <option value="umum">Umum</option>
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

        <!-- Tabel Buku -->
        <div class="main-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-list-ul me-2"></i>Daftar Buku
                </h6>
                <span class="badge bg-primary">{{ $books->count() }} Buku</span>
            </div>
            <div class="card-body p-0">
                @if($books->count() > 0)
                <div class="table-responsive">
                    <table class="table table-custom mb-0" id="booksTable">
                        <thead>
                            <tr>
                                <th class="ps-3">Foto</th>
                                <th>Judul Buku</th>
                                <th>Kategori</th>
                                <th>Pengarang</th>
                                <th>Stok</th>
                                <th class="text-end pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($books as $book)
                            <tr class="book-row" 
                                data-category="{{ strtolower($book->kategori ?? 'umum') }}" 
                                data-title="{{ strtolower($book->judul) }}" 
                                data-author="{{ strtolower($book->pengarang) }}">
                                <td class="ps-3">
                                    @if($book->foto && file_exists(public_path($book->foto)))
                                        <img src="{{ asset($book->foto) }}" alt="{{ $book->judul }}" class="book-thumbnail">
                                    @else
                                        <div class="book-thumbnail d-flex align-items-center justify-content-center bg-light">
                                            <i class="bi bi-book text-muted fs-4"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $book->judul }}</div>
                                    @if($book->isbn)
                                    <small class="text-muted"><i class="bi bi-upc me-1"></i>{{ $book->isbn }}</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="category-badge kategori-{{ strtolower($book->kategori ?? 'umum') }}">
                                        {{ $book->kategori ?? 'Umum' }}
                                    </span>
                                </td>
                                <td>{{ $book->pengarang }}</td>
                                <td>
                                    @if($book->stok > 5)
                                        <span class="stock-badge bg-success text-white">
                                            <i class="bi bi-check-circle me-1"></i>{{ $book->stok }}
                                        </span>
                                    @elseif($book->stok > 0)
                                        <span class="stock-badge bg-warning text-dark">
                                            <i class="bi bi-exclamation-circle me-1"></i>{{ $book->stok }}
                                        </span>
                                    @else
                                        <span class="stock-badge bg-danger text-white">
                                            <i class="bi bi-x-circle me-1"></i>Habis
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-3">
                                    <button class="btn btn-action btn-edit" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#editBookModal{{ $book->id }}">
                                        <i class="bi bi-pencil me-1"></i>Edit
                                    </button>
                                    <form action="/admin/books/{{ $book->id }}" method="POST" class="d-inline" 
                                          onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-action btn-delete">
                                            <i class="bi bi-trash me-1"></i>Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal Edit -->
                            <div class="modal fade" id="editBookModal{{ $book->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="/admin/books/{{ $book->id }}" method="POST" enctype="multipart/form-data">
                                            @csrf @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">
                                                    <i class="bi bi-pencil me-2"></i>Edit Buku
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                @if($book->foto && file_exists(public_path($book->foto)))
                                                <div class="text-center mb-4">
                                                    <img src="{{ asset($book->foto) }}" alt="{{ $book->judul }}" class="book-preview">
                                                    <p class="text-muted small mt-2">Foto saat ini</p>
                                                </div>
                                                @endif

                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Judul Buku</label>
                                                    <input type="text" name="judul" class="form-control" value="{{ $book->judul }}" required>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Kategori</label>
                                                    <select name="kategori" class="form-select category-select" required>
                                                        <option value="Umum" {{ $book->kategori == 'Umum' ? 'selected' : '' }}>Umum</option>
                                                        <option value="Fiksi" {{ $book->kategori == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                                                        <option value="Sains" {{ $book->kategori == 'Sains' ? 'selected' : '' }}>Sains</option>
                                                        <option value="Sejarah" {{ $book->kategori == 'Sejarah' ? 'selected' : '' }}>Sejarah</option>
                                                        <option value="Teknologi" {{ $book->kategori == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                                                    </select>
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">ISBN (Opsional)</label>
                                                    <input type="text" name="isbn" class="form-control" value="{{ $book->isbn }}" placeholder="Contoh: 978-602-03-1234-5">
                                                </div>
                                                
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Pengarang</label>
                                                    <input type="text" name="pengarang" class="form-control" value="{{ $book->pengarang }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Stok</label>
                                                    <input type="number" name="stok" class="form-control" value="{{ $book->stok }}" required min="0">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">Foto Buku (Opsional)</label>
                                                    <input type="file" name="foto" class="form-control" accept="image/*" onchange="previewImage(this, 'preview-edit-{{ $book->id }}')">
                                                    <small class="text-muted">Format: JPG, PNG, GIF. Max 2MB</small>
                                                    <img id="preview-edit-{{ $book->id }}" class="mt-2 d-none" style="max-width: 150px; border-radius: 8px;">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label fw-bold">File Buku PDF/EPUB (Opsional)</label>
                                                    <input type="file" name="file_buku" class="form-control" accept=".pdf,.epub">
                                                    @if($book->file_buku)
                                                        <small class="text-success"><i class="bi bi-check-circle me-1"></i>File sudah ada: {{ $book->file_type }}</small>
                                                    @endif
                                                    <small class="text-muted">Format: PDF, EPUB. Max 10MB</small>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="bi bi-check-circle me-1"></i>Update
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <h5 class="fw-bold mb-2">Belum Ada Buku</h5>
                    <p class="small mb-3">Mulai tambahkan buku untuk mengelola koleksi perpustakaan</p>
                    <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addBookModal">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Buku Pertama
                    </button>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="addBookModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="/admin/books" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">
                            <i class="bi bi-plus-circle me-2"></i>Tambah Buku Baru
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Judul Buku</label>
                            <input type="text" name="judul" class="form-control" required placeholder="Contoh: Laskar Pelangi">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="kategori" class="form-select category-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Umum">📚 Umum</option>
                                <option value="Fiksi">📖 Novel</option>
                                <option value="Sains">🔬 Sains</option>
                                <option value="Sejarah">📜 Sejarah</option>
                                <option value="Teknologi">💻 Teknologi</option>
                            </select>
                            <small class="text-muted">Pilih kategori yang sesuai dengan isi buku</small>
                        </div>
                        
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pengarang</label>
                            <input type="text" name="pengarang" class="form-control" required placeholder="Contoh: Andrea Hirata">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Stok Awal</label>
                            <input type="number" name="stok" class="form-control" required min="1" placeholder="Contoh: 5">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Foto Buku (Opsional)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*" onchange="previewImage(this, 'preview-add')">
                            <small class="text-muted">Format: JPG, PNG, GIF. Max 2MB</small>
                            <img id="preview-add" class="mt-2 d-none" style="max-width: 150px; border-radius: 8px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">File Buku PDF/EPUB (Opsional)</label>
                            <input type="file" name="file_buku" class="form-control" accept=".pdf,.epub">
                            <small class="text-muted">Format: PDF, EPUB. Max 10MB. Untuk fitur baca online.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-x-circle me-1"></i>Batal
                        </button>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-check-circle me-1"></i>Simpan Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Preview Gambar
        function previewImage(input, previewId) {
            const preview = document.getElementById(previewId);
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('d-none');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Search & Filter
        document.getElementById('searchBook').addEventListener('keyup', function() {
            filterBooks();
        });

        document.getElementById('filterCategory').addEventListener('change', function() {
            filterBooks();
        });

        function filterBooks() {
            const search = document.getElementById('searchBook').value.toLowerCase();
            const filter = document.getElementById('filterCategory').value;
            const rows = document.querySelectorAll('.book-row');

            rows.forEach(row => {
                const title = row.getAttribute('data-title');
                const author = row.getAttribute('data-author');
                const category = row.getAttribute('data-category');
                
                let show = true;

                // Search filter
                if (search && !title.includes(search) && !author.includes(search)) {
                    show = false;
                }

                // Category filter
                if (filter !== 'all' && category !== filter) show = false;

                row.style.display = show ? '' : 'none';
            });
        }

        function resetFilter() {
            document.getElementById('searchBook').value = '';
            document.getElementById('filterCategory').value = 'all';
            filterBooks();
        }
    </script>
</body>
</html>