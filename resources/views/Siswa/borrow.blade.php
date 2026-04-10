<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Koleksi - PusPin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0077ff; /* Electric Blue */
            --secondary: #0a192f; /* Deep Navy */
            --accent: #00f2ff; /* Cyan Glow */
            --bg-light: #f4f7fa;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: #1e293b;
        }

        .navbar {
            background: white !important;
            border-bottom: 2px solid rgba(0, 119, 255, 0.05);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-title {
            font-weight: 800;
            color: var(--secondary);
            letter-spacing: -1px;
        }

        /* Filter Section Styles */
        .filter-card {
            border: none;
            border-radius: 24px;
            background: white;
            box-shadow: 0 10px 40px rgba(0, 119, 255, 0.05);
            border: 1px solid rgba(0, 119, 255, 0.05);
        }

        .input-group-custom {
            background: #f8fafc;
            border-radius: 16px;
            padding: 5px 15px;
            display: flex;
            align-items: center;
            border: 1px solid #e2e8f0;
            transition: all 0.3s;
        }

        .input-group-custom:focus-within {
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(0, 119, 255, 0.1);
        }

        /* Book Card Styles */
        .book-card {
            border: none;
            border-radius: 28px;
            background: white;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            position: relative;
            border: 1px solid rgba(0,0,0,0.03);
        }

        .book-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 50px rgba(0, 119, 255, 0.12);
        }

        .stock-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            z-index: 10;
            padding: 7px 14px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .badge-available { background: rgba(255, 255, 255, 0.9); color: #059669; border: 1px solid #d1fae5; }
        .badge-empty { background: rgba(255, 255, 255, 0.9); color: #dc2626; border: 1px solid #fee2e2; }

        .book-cover-wrapper {
            height: 280px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .book-cover-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .book-card:hover .book-cover-img {
            transform: scale(1.15) rotate(2deg);
        }

        .btn-pinjam {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: white;
            padding: 14px;
            border-radius: 18px;
            font-weight: 800;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-pinjam:hover {
            box-shadow: 0 10px 25px rgba(0, 119, 255, 0.4);
            transform: scale(1.02);
            color: white;
        }

        .btn-back {
            border-radius: 15px;
            font-weight: 700;
            padding: 12px 24px;
            border: none;
            background: white;
            color: var(--secondary);
            transition: all 0.3s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .btn-back:hover {
            background: var(--secondary);
            color: white;
        }

        .category-pill {
            background: #f0f7ff;
            color: var(--primary);
            font-size: 0.65rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 6px 14px;
            border-radius: 10px;
            display: inline-block;
        }

        .alert-custom {
            border: none;
            border-radius: 20px;
            padding: 18px 25px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('siswa.dashboard') }}">
            PusPin
        </a>
    </div>
</nav>

<div class="container py-5">

    @if(session('warning'))
        <div class="alert alert-warning alert-custom shadow-sm border-0 alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center text-dark">
                <i class="fas fa-triangle-exclamation me-3 fs-4 text-warning"></i>
                <div>{{ session('warning') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-custom shadow-sm border-0 alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center text-dark">
                <i class="fas fa-circle-check me-3 fs-4 text-success"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 gap-3">
        <div>
            <h1 class="header-title mb-1">Eksplorasi Koleksi</h1>
            <p class="text-muted mb-0 fw-500">Akses pengetahuan tanpa batas di Katalog PusPin.</p>
        </div>
        <a href="{{ route('siswa.dashboard') }}" class="btn btn-back">
            <i class="fas fa-chevron-left me-2"></i> Panel Utama
        </a>
    </div>

    <div class="card filter-card mb-5">
        <div class="card-body p-4">
            <form action="{{ route('siswa.borrow') }}" method="GET" class="row g-3">
                <div class="col-md-5">
                    <div class="input-group-custom">
                        <i class="fas fa-search text-muted me-3"></i>
                        <input type="text" name="search" class="form-control border-0 bg-transparent shadow-none"
                               placeholder="Cari judul, penulis, atau kode..." value="{{ request('search') }}"
                               style="height: 45px;">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="input-group-custom">
                        <i class="fas fa-filter text-muted me-3"></i>
                        <select name="category" class="form-select border-0 bg-transparent shadow-none" style="height: 45px; cursor: pointer;">
                            <option value="">Semua Kategori Koleksi</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1 fw-800 rounded-4" style="background: var(--primary); border: none;">
                        Terapkan
                    </button>
                    @if(request('search') || request('category'))
                        <a href="{{ route('siswa.borrow') }}" class="btn btn-light rounded-4 px-3 border">
                            <i class="fas fa-rotate-right"></i>
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="row g-4">
        @forelse($books as $book)
        <div class="col-sm-6 col-md-4 col-xl-3">
            <div class="card book-card shadow-sm h-100">

                <div class="stock-badge {{ $book->stock > 0 ? 'badge-available' : 'badge-empty' }}">
                    <i class="fas {{ $book->stock > 0 ? 'fa-bolt-lightning' : 'fa-circle-xmark' }} me-1"></i>
                    {{ $book->stock > 0 ? $book->stock . ' Tersedia' : 'Kosong' }}
                </div>

                <div class="book-cover-wrapper">
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" class="book-cover-img" alt="{{ $book->title }}">
                    @else
                        <div class="text-center" style="color: #cbd5e1;">
                            <i class="fas fa-microchip fa-4x mb-2"></i>
                            <p class="small fw-800 mb-0 text-uppercase">Digital Asset</p>
                        </div>
                    @endif
                </div>

                <div class="card-body p-4 d-flex flex-column">
                    <div class="mb-3">
                        <span class="category-pill">
                            {{ $book->category->name ?? 'General' }}
                        </span>
                    </div>
                    <h6 class="fw-800 text-dark mb-1 text-truncate-2" style="line-height: 1.4; height: 2.8em;" title="{{ $book->title }}">
                        {{ $book->title }}
                    </h6>
                    <p class="small text-muted mb-4 fw-600">
                        <i class="fas fa-user-circle me-1"></i> {{ $book->author }}
                    </p>

                    <form action="{{ route('siswa.pinjam.proses') }}" method="POST" class="mt-auto">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">

                        @if($book->stock > 0)
                            <button type="submit" class="btn btn-pinjam w-100">
                                <i class="fas fa-paper-plane me-2"></i> Ajukan Pinjaman
                            </button>
                        @else
                            <button type="button" class="btn btn-light w-100 text-muted" disabled style="border-radius: 18px; font-weight: 800;">
                                <i class="fas fa-lock me-2"></i> Stok Habis
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 mt-4">
            <div class="opacity-50 mb-4">
                <i class="fas fa-magnifying-glass-chart fa-5x text-primary"></i>
            </div>
            <h4 class="fw-800 text-secondary">Koleksi Tidak Ditemukan</h4>
            <p class="text-muted">Parameter pencarian Anda tidak cocok dengan database kami.</p>
            <a href="{{ route('siswa.borrow') }}" class="btn btn-primary rounded-pill px-4 mt-2" style="background: var(--primary); border: none;">Reset Pencarian</a>
        </div>
        @endforelse
    </div>

    <div class="text-center mt-5 pt-4">
        <p class="small text-muted fw-bold">PusPin Library Engine • &copy; 2026</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
