<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #10b981;
            --primary-dark: #059669;
            --secondary: #6366f1;
            --warning: #f59e0b;
            --danger: #ef4444;
            --success: #10b981;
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
        
        .navbar-student {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.3);
        }
        
        .stat-card {
            background: white;
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        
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
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
        }
        
        .stat-card.borrowed .stat-icon { background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); color: var(--info); }
        .stat-card.available .stat-icon { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); color: var(--success); }
        .stat-card.history .stat-icon { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); color: var(--warning); }
        
        .main-card {
            background: white;
            border: none;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .main-card .card-header {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 2px solid #e2e8f0;
            padding: 1.25rem 1.5rem;
        }
        
        .book-card {
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            transition: all 0.3s ease;
            overflow: hidden;
            height: 100%;
        }
        
        .book-card:hover {
            border-color: var(--primary);
            box-shadow: 0 8px 25px rgba(16, 185, 129, 0.2);
            transform: translateY(-5px);
        }
        
        .book-cover {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            position: relative;
        }
        
        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .book-category-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 0.4em 0.8em;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            backdrop-filter: blur(10px);
        }
        
        .kategori-fiksi { background: linear-gradient(135deg, #fecaca 0%, #fca5a5 100%); color: #dc2626; }
        .kategori-sains { background: linear-gradient(135deg, #bfdbfe 0%, #93c5fd 100%); color: #2563eb; }
        .kategori-sejarah { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); color: #d97706; }
        .kategori-teknologi { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); color: #059669; }
        .kategori-umum { background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); color: #4f46e5; }
        
        .book-info {
            padding: 1.25rem;
        }
        
        .book-title {
            font-weight: 700;
            font-size: 1rem;
            margin-bottom: 0.5rem;
            color: #1e293b;
        }
        
        .book-author {
            color: #64748b;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
        
        .btn-borrow {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border: none;
            color: white;
            padding: 0.5rem 1.25rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-borrow:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
            color: white;
        }
        
        .category-filter {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        
        .category-btn {
            padding: 0.5rem 1.25rem;
            border-radius: 25px;
            border: 2px solid #e2e8f0;
            background: white;
            color: #64748b;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .category-btn:hover, .category-btn.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-color: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
        
        .search-box {
            border-radius: 12px;
            border: 2px solid #e2e8f0;
            padding: 0.75rem 1rem;
            transition: all 0.3s ease;
        }
        
        .search-box:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }
        
        .status-badge {
            padding: 0.4em 0.8em;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .welcome-banner {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 20px;
            padding: 2rem;
            color: white;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 20px rgba(16, 185, 129, 0.3);
        }
        
        .table-custom thead th {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 2px solid #e2e8f0;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            color: #64748b;
        }
        
        .btn-return {
            background: linear-gradient(135deg, var(--secondary) 0%, #4f46e5 100%);
            border: none;
            color: white;
            padding: 0.4rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        
        .btn-read {
            background: linear-gradient(135deg, var(--info) 0%, #2563eb 100%);
            border: none;
            color: white;
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.8rem;
        }
        
        @media (max-width: 768px) {
            .stat-number { font-size: 2rem; }
            .book-cover { height: 160px; }
            .category-filter { justify-content: center; }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark navbar-student">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="#">
                <i class="bi bi-book-half me-2"></i>Dashboard Siswa
            </a>
            <div class="d-flex align-items-center gap-3">
                <div class="d-none d-md-block text-white">
                    <small class="d-block opacity-75">Selamat Datang</small>
                    <strong>{{ auth()->user()->username ?? 'Siswa' }}</strong>
                </div>
                <form action="/logout" method="POST">
                    @csrf
                    <button class="btn btn-light btn-sm text-success fw-bold">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4 py-4">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="fw-bold mb-2">📚 Selamat Datang di Perpustakaan!</h3>
                    <p class="mb-0 opacity-75">Temukan dan baca buku favoritmu dengan mudah</p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <div class="d-inline-block bg-white bg-opacity-25 px-3 py-2 rounded">
                        <small class="d-block opacity-75">Tanggal Hari Ini</small>
                        <strong>{{ date('d M Y') }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistik Cards -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="stat-card borrowed h-100">
                    <div class="card-body">
                        <div class="stat-label mb-2">Sedang Dipinjam</div>
                        <div class="stat-number">{{ $borrowedCount ?? 0 }}</div>
                        <small class="text-muted">Buku aktif</small>
                        <div class="stat-icon">
                            <i class="bi bi-book"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card available h-100">
                    <div class="card-body">
                        <div class="stat-label mb-2">Buku Tersedia</div>
                        <div class="stat-number">{{ $books->count() }}</div>
                        <small class="text-muted">Siap dipinjam</small>
                        <div class="stat-icon">
                            <i class="bi bi-collection"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card history h-100">
                    <div class="card-body">
                        <div class="stat-label mb-2">Total Transaksi</div>
                        <div class="stat-number">{{ $myTransactions->count() }}</div>
                        <small class="text-muted">Riwayat peminjaman</small>
                        <div class="stat-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Daftar Buku -->
            <div class="col-lg-8 mb-4">
                <div class="main-card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="bi bi-grid-3x3-gap me-2 text-success"></i>Daftar Buku Tersedia
                        </h6>
                        <span class="badge bg-success">{{ $books->count() }} Buku</span>
                    </div>
                    <div class="card-body p-4">
                        <!-- Search & Filter -->
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0">
                                        <i class="bi bi-search text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control search-box border-start-0" 
                                           id="searchBook" placeholder="Cari judul atau pengarang...">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="category-filter justify-content-end">
                                    <button class="category-btn active" data-category="all">Semua</button>
                                    <button class="category-btn" data-category="fiksi">Fiksi</button>
                                    <button class="category-btn" data-category="sains">Sains</button>
                                    <button class="category-btn" data-category="sejarah">Sejarah</button>
                                    <button class="category-btn" data-category="teknologi">Teknologi</button>
                                    <button class="category-btn" data-category="umum">Umum</button>
                                </div>
                            </div>
                        </div>

                        @if($books->count() > 0)
                        <div class="row g-4" id="booksGrid">
                            @foreach($books as $book)
                            <div class="col-md-6 col-lg-4 book-item" 
                                 data-category="{{ strtolower($book->kategori ?? 'umum') }}" 
                                 data-title="{{ strtolower($book->judul) }}" 
                                 data-author="{{ strtolower($book->pengarang) }}">
                                <div class="book-card h-100">
                                    <div class="book-cover">
                                        @if($book->foto && file_exists(public_path($book->foto)))
                                            <img src="{{ asset($book->foto) }}" alt="{{ $book->judul }}">
                                        @else
                                            <i class="bi bi-book"></i>
                                        @endif
                                        <span class="book-category-badge kategori-{{ strtolower($book->kategori ?? 'umum') }}">
                                            {{ $book->kategori ?? 'Umum' }}
                                        </span>
                                    </div>
                                    <div class="book-info">
                                        <h6 class="book-title">{{ Str::limit($book->judul, 40) }}</h6>
                                        <p class="book-author">
                                            <i class="bi bi-person me-1"></i>{{ $book->pengarang }}
                                        </p>
                                        @if($book->isbn)
                                        <p class="text-muted small mb-2">
                                            <i class="bi bi-upc me-1"></i>ISBN: {{ $book->isbn }}
                                        </p>
                                        @endif
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="badge bg-{{ $book->stok > 5 ? 'success' : ($book->stok > 0 ? 'warning' : 'danger') }}">
                                                <i class="bi bi-box me-1"></i>{{ $book->stok }} Stok
                                            </span>
                                            <form action="/student/borrow" method="POST" class="d-inline">
                                                @csrf
                                                <input type="hidden" name="book_id" value="{{ $book->id }}">
                                                <button type="submit" class="btn btn-borrow btn-sm" {{ $book->stok <= 0 ? 'disabled' : '' }}>
                                                    <i class="bi bi-plus-circle me-1"></i>Pinjam
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        @else
                        <div class="text-center py-5">
                            <i class="bi bi-inbox fs-1 text-muted"></i>
                            <h5 class="fw-bold mt-3">Belum Ada Buku Tersedia</h5>
                            <p class="text-muted">Silahkan hubungi admin untuk menambahkan buku</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Riwayat Peminjaman -->
            <div class="col-lg-4 mb-4">
                <div class="main-card h-100">
                    <div class="card-header">
                        <h6 class="mb-0 fw-bold">
                            <i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Saya
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        @if($myTransactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th class="ps-3">Buku</th>
                                        <th>Status</th>
                                        <th class="text-end pe-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($myTransactions as $t)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-bold small">{{ Str::limit($t->book->judul, 20) }}</div>
                                            <small class="text-muted">{{ $t->tanggal_pinjam }}</small>
                                        </td>
                                        <td>
                                            @if($t->status == 'dipinjam')
                                                <span class="badge bg-warning text-dark">Dipinjam</span>
                                            @else
                                                <span class="badge bg-success">Kembali</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            @if($t->status == 'dipinjam')
                                                @if($t->book->file_buku && file_exists(public_path($t->book->file_buku)))
                                                    <a href="/student/read/{{ $t->book->id }}" 
                                                       class="btn btn-read btn-sm me-1" 
                                                       target="_blank">
                                                        <i class="bi bi-book"></i>
                                                    </a>
                                                @endif
                                                <form action="/student/return/{{ $t->id }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-return btn-sm">
                                                        <i class="bi bi-arrow-return-left"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-success">✓</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @else
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-journal-x fs-1"></i>
                            <p class="mt-2 small">Belum ada riwayat</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Search & Filter functionality
        const searchInput = document.getElementById('searchBook');
        const categoryBtns = document.querySelectorAll('.category-btn');
        const bookItems = document.querySelectorAll('.book-item');
        
        let activeCategory = 'all';

        // Category filter
        categoryBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                categoryBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeCategory = btn.dataset.category;
                filterBooks();
            });
        });

        // Search filter
        searchInput.addEventListener('keyup', filterBooks);

        function filterBooks() {
            const searchTerm = searchInput.value.toLowerCase();
            
            bookItems.forEach(item => {
                const category = item.dataset.category;
                const title = item.dataset.title;
                const author = item.dataset.author;
                
                const matchesCategory = activeCategory === 'all' || category === activeCategory;
                const matchesSearch = !searchTerm || title.includes(searchTerm) || author.includes(searchTerm);
                
                item.style.display = (matchesCategory && matchesSearch) ? '' : 'none';
            });
        }
    </script>
</body>
</html>