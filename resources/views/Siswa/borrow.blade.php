<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - ReadNest</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --accent: #ff7e5f;
            --bg-light: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: #2d3436;
        }

        .navbar {
            background: white !important;
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-title {
            font-weight: 800;
            color: #1e293b;
            letter-spacing: -0.5px;
        }

        /* Filter Section Styles */
        .filter-card {
            border: none;
            border-radius: 20px;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
        }

        .form-control-custom {
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            padding: 12px 15px;
            transition: all 0.3s;
        }

        .form-control-custom:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        /* Book Card Styles */
        .book-card {
            border: none;
            border-radius: 24px;
            background: white;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            position: relative;
        }

        .book-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.15);
        }

        .stock-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            z-index: 10;
            padding: 6px 14px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 0.7rem;
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
            border: 1px solid rgba(0,0,0,0.05);
        }

        .book-cover-wrapper {
            height: 250px;
            background: linear-gradient(45deg, #f1f5f9, #e2e8f0);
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
            transition: transform 0.5s ease;
        }

        .book-card:hover .book-cover-img {
            transform: scale(1.1);
        }

        .btn-pinjam {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border: none;
            color: white;
            padding: 12px;
            border-radius: 14px;
            font-weight: 700;
            transition: all 0.3s ease;
        }

        .btn-pinjam:hover {
            box-shadow: 0 10px 20px rgba(118, 75, 162, 0.3);
            transform: scale(1.02);
            color: white;
        }

        .btn-back {
            border-radius: 12px;
            font-weight: 600;
            padding: 10px 20px;
            border: 1px solid #e2e8f0;
            background: white;
            color: #64748b;
            transition: all 0.3s;
        }

        .alert-custom {
            border: none;
            border-radius: 16px;
            padding: 15px 20px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('siswa.dashboard') }}">
            ReadNest
        </a>
    </div>
</nav>

<div class="container py-5">

    @if(session('warning'))
        <div class="alert alert-warning alert-custom shadow-sm border-start border-4 border-warning alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
                <div><strong>Ops!</strong> {{ session('warning') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-custom shadow-sm border-start border-4 border-success alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-3 fs-4"></i>
                <div><strong>Berhasil!</strong> {{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="header-title mb-1">Katalog Buku</h1>
            <p class="text-muted mb-0">Temukan buku favoritmu dan pinjam sekarang!</p>
        </div>
        <a href="{{ route('siswa.dashboard') }}" class="btn btn-back shadow-sm">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="card filter-card mb-5">
        <div class="card-body p-4">
            <form action="{{ route('siswa.borrow') }}" method="GET" class="row g-3">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0" style="border-radius: 12px 0 0 12px;">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" name="search" class="form-control bg-light border-0 ps-0"
                               placeholder="Cari judul atau penulis..." value="{{ request('search') }}"
                               style="border-radius: 0 12px 12px 0; height: 50px;">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="category" class="form-select bg-light border-0" style="border-radius: 12px; height: 50px;">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1 fw-bold" style="border-radius: 12px; background: var(--primary); border: none;">
                        Filter
                    </button>
                    @if(request('search') || request('category'))
                        <a href="{{ route('siswa.borrow') }}" class="btn btn-light" style="border-radius: 12px; border: 1px solid #e2e8f0;">
                            <i class="fas fa-undo"></i>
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

                <div class="stock-badge {{ $book->stock > 0 ? 'text-success' : 'text-danger' }}">
                    <i class="fas {{ $book->stock > 0 ? 'fa-check-circle' : 'fa-times-circle' }} me-1"></i>
                    {{ $book->stock > 0 ? $book->stock . ' Tersedia' : 'Habis' }}
                </div>

                <div class="book-cover-wrapper">
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" class="book-cover-img" alt="{{ $book->title }}">
                    @else
                        <div class="text-center text-muted">
                            <i class="fas fa-book-open fa-4x mb-2 opacity-25"></i>
                            <p class="small mb-0">No Cover</p>
                        </div>
                    @endif
                </div>

                <div class="card-body p-4">
                    <div class="mb-2">
                        <span class="badge bg-light text-primary border-0 rounded-pill px-3 py-2" style="font-size: 0.65rem; font-weight: 700;">
                            {{ $book->category->name ?? 'Uncategorized' }}
                        </span>
                    </div>
                    <h5 class="card-title fw-bold text-dark mb-1 text-truncate" title="{{ $book->title }}">
                        {{ $book->title }}
                    </h5>
                    <p class="small text-muted mb-4">
                        <i class="fas fa-pen-nib me-1" style="font-size: 10px;"></i> {{ $book->author }}
                    </p>

                    <form action="{{ route('siswa.pinjam.proses') }}" method="POST">
                        @csrf
                        <input type="hidden" name="book_id" value="{{ $book->id }}">

                        @if($book->stock > 0)
                            <button type="submit" class="btn btn-pinjam w-100 shadow-sm">
                                <i class="fas fa-sign-in-alt me-2"></i> Pinjam Buku
                            </button>
                        @else
                            <button type="button" class="btn btn-secondary w-100 shadow-sm" disabled style="border-radius: 14px; font-weight: 700; opacity: 0.6;">
                                <i class="fas fa-ban me-2"></i> Stok Habis
                            </button>
                        @endif
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <img src="https://illustrations.popsy.co/gray/home-office.svg" alt="Empty" style="width: 200px;" class="mb-4">
            <h4 class="fw-bold text-muted">Buku tidak ditemukan!</h4>
            <p class="text-secondary">Coba gunakan kata kunci lain atau reset filter.</p>
            <a href="{{ route('siswa.borrow') }}" class="btn btn-primary mt-2" style="border-radius: 10px;">Lihat Semua Buku</a>
        </div>
        @endforelse
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
