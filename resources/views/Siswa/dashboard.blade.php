<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa Dashboard - ReadNest</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --bg-light: #f8fafc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: #2d3436;
        }

        /* Navbar & Brand */
        .navbar {
            background: white !important;
            border-bottom: 1px solid #e2e8f0;
        }

        /* Welcome Section */
        .welcome-banner {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 24px;
            padding: 40px;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 30px;
        }

        /* Stats Cards */
        .stat-card {
            border: none;
            border-radius: 20px;
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        /* Table Styling */
        .custom-card {
            border: none;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .table thead th {
            background-color: #f8fafc;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
            font-weight: 700;
            color: #64748b;
            border: none;
        }

        .book-img-placeholder {
            width: 50px;
            height: 70px;
            background: #e2e8f0;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
            overflow: hidden; /* Agar gambar tidak keluar dari border radius */
        }

        .book-img-placeholder img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .btn-action {
            border-radius: 12px;
            padding: 8px 20px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
            <span style="background: linear-gradient(to right, var(--primary), var(--secondary)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">ReadNest</span>
        </a>

        <div class="d-flex align-items-center">
            <span class="me-3 d-none d-md-inline text-muted small">Halo, <strong>{{ Auth::user()->name }}</strong></span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm border-0 fw-bold">
                    <i class="fas fa-sign-out-alt me-1"></i>Keluar
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-4">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-3 fs-4"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="welcome-banner shadow-lg">
        <div style="position: relative; z-index: 10;">
            <h1 class="fw-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h1>
            <p class="lead mb-4 opacity-75">Sudahkah kamu menemukan buku favoritmu hari ini?</p>
            <a href="{{ route('siswa.borrow') }}" class="btn btn-light btn-lg text-primary fw-bold px-4 rounded-pill">
                <i class="fas fa-search me-2"></i> Cari Buku Baru
            </a>
        </div>
        <i class="fas fa-book-open" style="font-size: 150px; position: absolute; right: 50px; bottom: -20px; opacity: 0.1;"></i>
    </div>

    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card stat-card shadow-sm p-3 border-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-4 text-primary me-3">
                        <i class="fas fa-bookmark fs-4"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-0 small fw-bold">Dipinjam</h6>
                        <h4 class="fw-bold mb-0">{{ $myLoans->count() }} Buku</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card custom-card shadow-sm mt-2">
        <div class="card-header bg-white py-4 px-4 border-0 d-flex align-items-center justify-content-between">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-swatchbook text-primary me-2"></i> Rak Buku Kamu
            </h5>
            <span class="badge px-3 py-2 rounded-pill" style="background: rgba(102, 126, 234, 0.1); color: var(--primary);">
                Total: {{ $myLoans->count() }}
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Detail Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Waktu</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myLoans as $loan)
                        <tr>
                            <td class="ps-4 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="book-img-placeholder me-3 shadow-sm">
                                        @if($loan->book && $loan->book->cover)
                                            <img src="{{ asset('storage/' . $loan->book->cover) }}" alt="Cover">
                                        @else
                                            <i class="fas fa-book"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $loan->book->title ?? 'Buku Tidak Ditemukan' }}</div>
                                        <div class="text-muted small">
                                            <i class="fas fa-pen-nib me-1" style="font-size: 10px;"></i> {{ $loan->book->author ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-secondary small fw-bold">
                                    {{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}
                                </span>
                            </td>
                            <td>
                                @php
                                    $dueDate = \Carbon\Carbon::parse($loan->due_date);
                                    $isOverdue = $dueDate->isPast();
                                @endphp
                                <div class="d-flex flex-column">
                                    <span class="badge rounded-pill {{ $isOverdue ? 'bg-danger' : 'bg-warning text-dark' }} px-3 py-2" style="width: fit-content;">
                                        <i class="far fa-clock me-1"></i> {{ $dueDate->translatedFormat('d M Y') }}
                                    </span>
                                    @if($isOverdue)
                                        <small class="text-danger mt-1 fw-bold">Sudah telat!</small>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('siswa.kembali.proses', $loan->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-action shadow-sm" onclick="return confirm('Apakah Anda yakin ingin mengembalikan buku ini?')">
                                        Kembalikan
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <h5 class="text-muted fw-bold">Belum ada buku di rakmu</h5>
                                <p class="text-muted small">Cari buku menarik dan mulailah membaca!</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="text-center mt-5 mb-4 text-muted small">
        &copy; 2026 <strong>ReadNest Library</strong>. Dibuat untuk Literasi.
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
