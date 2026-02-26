<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baca Buku - {{ $book->judul }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #10b981;
            --primary-dark: #059669;
        }
        
        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', sans-serif;
        }
        
        .navbar-student {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        }
        
        .reader-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        
        .reader-header {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-bottom: 2px solid #e2e8f0;
            padding: 1.5rem;
        }
        
        .pdf-viewer {
            width: 100%;
            height: 80vh;
            border: none;
        }
        
        .book-info {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        
        .book-cover-small {
            width: 100px;
            height: 140px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }
        
        .status-badge {
            padding: 0.4em 0.8em;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.75rem;
        }
        
        .status-active {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #059669;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-dark navbar-student mb-4">
        <div class="container-fluid px-4">
            <a class="navbar-brand fw-bold" href="/student/dashboard">
                <i class="bi bi-book-half me-2"></i>Dashboard Siswa
            </a>
            <div class="d-flex gap-2">
                <a href="/student/dashboard" class="btn btn-light btn-sm">Kembali</a>
                <form action="/logout" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-light btn-sm text-success">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid px-4">
        <!-- Book Info -->
        <div class="book-info">
            <div class="row align-items-center">
                <div class="col-md-2 text-center">
                    @if($book->foto && file_exists(public_path($book->foto)))
                        <img src="{{ asset($book->foto) }}" alt="{{ $book->judul }}" class="book-cover-small">
                    @else
                        <div class="book-cover-small d-flex align-items-center justify-content-center bg-light">
                            <i class="bi bi-book text-muted fs-1"></i>
                        </div>
                    @endif
                </div>
                <div class="col-md-7">
                    <h4 class="fw-bold mb-2">{{ $book->judul }}</h4>
                    <p class="text-muted mb-2">
                        <i class="bi bi-person me-1"></i>{{ $book->pengarang }}
                    </p>
                    <div class="d-flex gap-2">
                        <span class="status-badge status-active">
                            <i class="bi bi-check-circle me-1"></i>Sedang Dipinjam
                        </span>
                        <span class="badge bg-info">
                            <i class="bi bi-calendar me-1"></i>Kembali: {{ $transaction->tanggal_jatuh_tempo }}
                        </span>
                    </div>
                </div>
                <div class="col-md-3 text-end">
                    @if($book->file_type == 'pdf')
                        <span class="badge bg-danger">
                            <i class="bi bi-file-pdf me-1"></i>PDF
                        </span>
                    @elseif($book->file_type == 'epub')
                        <span class="badge bg-primary">
                            <i class="bi bi-book me-1"></i>EPUB
                        </span>
                    @else
                        <span class="badge bg-secondary">
                            <i class="bi bi-file me-1"></i>{{ strtoupper($book->file_type ?? 'UNKNOWN') }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Reader -->
        <div class="reader-container">
            <div class="reader-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">
                    <i class="bi bi-book me-2"></i>{{ $book->judul }}
                </h6>
                <div class="d-flex gap-2">
                    <a href="{{ asset($book->file_buku) }}" download class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-download me-1"></i>Download
                    </a>
                    <button onclick="toggleFullscreen()" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrows-fullscreen me-1"></i>Fullscreen
                    </button>
                </div>
            </div>
            <div class="p-0">
                @if($book->file_buku && file_exists(public_path($book->file_buku)))
                    @if($book->file_type == 'pdf')
                        <iframe src="{{ asset($book->file_buku) }}#toolbar=0" class="pdf-viewer"></iframe>
                    @elseif($book->file_type == 'epub')
                        <div class="text-center py-5">
                            <i class="bi bi-book fs-1 text-muted"></i>
                            <p class="mt-3">Format EPUB tidak dapat ditampilkan di browser.</p>
                            <a href="{{ asset($book->file_buku) }}" download class="btn btn-primary">
                                <i class="bi bi-download me-1"></i>Download untuk membaca
                            </a>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-file-text fs-1 text-muted"></i>
                            <p class="mt-3">Preview tidak tersedia untuk format ini.</p>
                            <a href="{{ asset($book->file_buku) }}" download class="btn btn-primary">
                                <i class="bi bi-download me-1"></i>Download File
                            </a>
                        </div>
                    @endif
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-exclamation-triangle fs-1 text-warning"></i>
                        <h5 class="fw-bold mt-3">File Buku Tidak Tersedia</h5>
                        <p class="text-muted">Buku ini belum memiliki file digital untuk dibaca.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Info Card -->
        <div class="card mt-4 border-0 shadow-sm">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-info-circle me-2 text-info"></i>Informasi Peminjaman
                </h6>
                <div class="row">
                    <div class="col-md-3">
                        <small class="text-muted">Tanggal Pinjam</small>
                        <div class="fw-bold">{{ $transaction->tanggal_pinjam }}</div>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Jatuh Tempo</small>
                        <div class="fw-bold {{ \Carbon\Carbon::parse($transaction->tanggal_jatuh_tempo)->isPast() ? 'text-danger' : '' }}">
                            {{ $transaction->tanggal_jatuh_tempo }}
                        </div>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted">Sisa Waktu</small>
                        <div class="fw-bold">
                            @php
                                $dueDate = \Carbon\Carbon::parse($transaction->tanggal_jatuh_tempo);
                                $now = \Carbon\Carbon::now();
                                $diff = $now->diff($dueDate);
                            @endphp
                            @if($diff->invert)
                                <span class="text-danger">{{ $diff->d }} hari terlambat</span>
                            @else
                                {{ $diff->d }} hari lagi
                            @endif
                        </div>
                    </div>
                    <div class="col-md-3 text-end">
                        <form action="/student/return/{{ $transaction->id }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Kembalikan buku ini?')">
                                <i class="bi bi-arrow-return-left me-1"></i>Kembalikan Buku
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleFullscreen() {
            const reader = document.querySelector('.reader-container');
            if (!document.fullscreenElement) {
                reader.requestFullscreen().catch(err => {
                    alert('Fullscreen tidak didukung browser Anda');
                });
            } else {
                document.exitFullscreen();
            }
        }
    </script>
</body>
</html>