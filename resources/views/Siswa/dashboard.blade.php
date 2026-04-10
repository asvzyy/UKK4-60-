<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Siswa Dashboard - PusPin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0077ff; /* Electric Blue */
            --secondary: #0a192f; /* Deep Navy */
            --cyan-glow: #00f2ff;
            --bg-light: #f4f7fa;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
            color: #1e293b;
        }

        /* Navbar */
        .navbar {
            background: white !important;
            border-bottom: 2px solid rgba(0, 119, 255, 0.05);
            padding: 15px 0;
        }

        .navbar-brand span {
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Banner */
        .welcome-banner {
            background: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%);
            border-radius: 30px;
            padding: 50px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 119, 255, 0.15);
            margin-bottom: 40px;
        }

        .welcome-banner::after {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 200px;
            height: 200px;
            background: var(--cyan-glow);
            filter: blur(100px);
            opacity: 0.2;
        }

        /* Stats */
        .stat-card {
            border: none;
            border-radius: 24px;
            background: white;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(0,0,0,0.02);
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 119, 255, 0.1) !important;
        }

        /* Table & Cards */
        .custom-card {
            border: none;
            border-radius: 30px;
            background: white;
            box-shadow: 0 10px 40px rgba(0,0,0,0.03);
            overflow: hidden;
        }

        .card-header {
            border-bottom: 1px solid #f1f5f9 !important;
        }

        .table thead th {
            background-color: #f8fafc;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 1.2px;
            font-weight: 800;
            color: #94a3b8;
            padding: 20px;
        }

        .book-img-placeholder {
            width: 55px;
            height: 75px;
            background: #f1f5f9;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        .book-img-placeholder img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 12px;
        }

        .btn-action {
            border-radius: 14px;
            padding: 10px 24px;
            font-weight: 700;
            font-size: 0.85rem;
            transition: all 0.3s;
        }

        .btn-primary-puspin {
            background: var(--primary);
            border: none;
            color: white;
        }

        .btn-primary-puspin:hover {
            background: var(--secondary);
            transform: scale(1.05);
        }

        .badge-puspin {
            background: rgba(0, 119, 255, 0.1);
            color: var(--primary);
            font-weight: 700;
            border: 1px solid rgba(0, 119, 255, 0.1);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="#">
            <span>PusPin</span>
        </a>

        <div class="d-flex align-items-center">
            <div class="text-end me-3 d-none d-md-block">
                <small class="text-muted d-block" style="font-size: 10px; font-weight: 700; text-transform: uppercase;">Akses Siswa</small>
                <span class="fw-bold">{{ Auth::user()->name }}</span>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-light rounded-pill px-3 fw-bold text-danger btn-sm">
                    <i class="fas fa-power-off me-1"></i> Keluar
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container py-5">
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-circle-check me-3 fs-4"></i>
                <div class="fw-bold text-dark">{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="welcome-banner">
        <div style="position: relative; z-index: 10;">
            <span class="badge bg-white text-primary mb-3 rounded-pill px-3 py-2 fw-bold">Pusat Pintar Literasi</span>
            <h1 class="fw-800 mb-2">Eksplorasi Ide, {{ Auth::user()->name }}!</h1>
            <p class="lead mb-4 opacity-75">Akses ribuan pengetahuan dalam genggamanmu.</p>
            <a href="{{ route('siswa.borrow') }}" class="btn btn-white btn-lg fw-800 px-5 rounded-pill shadow" style="background: white; color: var(--secondary);">
                <i class="fas fa-compass me-2"></i> Jelajahi Koleksi
            </a>
        </div>
        <i class="fas fa-microchip" style="font-size: 180px; position: absolute; right: 30px; bottom: -40px; opacity: 0.07;"></i>
    </div>

    <div class="row mb-5">
        <div class="col-md-4">
            <div class="card stat-card shadow-sm p-4 border-0">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 p-4 rounded-4 text-primary me-4">
                        <i class="fas fa-layer-group fs-3"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 small fw-bold text-uppercase">Buku Aktif</h6>
                        <h3 class="fw-800 mb-0">{{ $myLoans->count() }} <span class="fs-6 fw-normal text-muted">Unit</span></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card custom-card shadow-sm">
        <div class="card-header bg-white py-4 px-4 d-flex align-items-center justify-content-between">
            <h5 class="mb-0 fw-800" style="color: var(--secondary);">
                <i class="fas fa-boxes-stacked text-primary me-2"></i> Inventaris Pinjaman
            </h5>
            <span class="badge badge-puspin px-4 py-2 rounded-pill">
                {{ $myLoans->count() }} Koleksi Aktif
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-5">Informasi Koleksi</th>
                            <th>Periode Pinjam</th>
                            <th>Status Deadline</th>
                            <th class="text-center">Kendali</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($myLoans as $loan)
                        <tr>
                            <td class="ps-5 py-4">
                                <div class="d-flex align-items-center">
                                    <div class="book-img-placeholder me-4">
                                        @if($loan->book && $loan->book->cover)
                                            <img src="{{ asset('storage/' . $loan->book->cover) }}" alt="Cover">
                                        @else
                                            <i class="fas fa-file-invoice"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <div class="fw-800 text-dark fs-6">{{ $loan->book->title ?? 'N/A' }}</div>
                                        <div class="text-muted small fw-600">
                                            <i class="fas fa-user-tag me-1 text-primary" style="font-size: 10px;"></i> {{ $loan->book->author ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold text-secondary">
                                    {{ \Carbon\Carbon::parse($loan->loan_date)->translatedFormat('d M Y') }}
                                </div>
                            </td>
                            <td>
                                @php
                                    $dueDate = \Carbon\Carbon::parse($loan->due_date);
                                    $isOverdue = $dueDate->isPast();
                                @endphp
                                <div class="d-flex flex-column">
                                    <span class="badge rounded-pill {{ $isOverdue ? 'bg-danger' : 'bg-light text-primary border border-primary' }} px-3 py-2 fw-bold" style="width: fit-content;">
                                        <i class="far fa-calendar-check me-1"></i> {{ $dueDate->translatedFormat('d M Y') }}
                                    </span>
                                    @if($isOverdue)
                                        <small class="text-danger mt-1 fw-800 text-uppercase" style="font-size: 9px;">Segera Kembalikan!</small>
                                    @endif
                                </div>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('siswa.kembali.proses', $loan->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary-puspin btn-action shadow-sm" onclick="return confirm('Proses pengembalian buku ini?')">
                                        Selesaikan
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-5">
                                <div class="py-4">
                                    <i class="fas fa-ghost fs-1 text-light mb-3"></i>
                                    <h5 class="text-muted fw-800">Rak Masih Kosong</h5>
                                    <p class="text-muted small">Cari koleksi pertamamu di menu jelajah.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="text-center mt-5 mb-4">
        <p class="text-muted small fw-bold">PusPin Engine v2.0 • Sistem Manajemen Literasi</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
