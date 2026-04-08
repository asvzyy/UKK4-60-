<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - ReadNest</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --dark-bg: #f4f7fe;
            --sidebar-width: 280px;
        }

        body {
            background-color: var(--dark-bg);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #2d3436;
        }

        /* Sidebar Styling */
        .sidebar {
            min-height: 100vh;
            width: var(--sidebar-width);
            background: white;
            position: fixed;
            transition: all 0.3s;
            z-index: 1000;
            border-right: 1px solid rgba(0,0,0,0.05);
        }

        .sidebar-header { padding: 30px 25px; text-align: center; }
        .sidebar-logo { width: 230px; height: 100%; object-fit: contain; margin-bottom: 15px; }
        .sidebar-nav { padding: 0 15px; }

        .sidebar a {
            color: #8392a5;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 14px 20px;
            margin-bottom: 8px;
            border-radius: 12px;
            transition: all 0.3s;
            font-weight: 600;
        }

        .sidebar a i { margin-right: 12px; font-size: 1.1rem; }
        .sidebar a:hover { background: rgba(102, 126, 234, 0.05); color: var(--primary); }
        .sidebar a.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.2);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 40px;
            width: calc(100% - var(--sidebar-width));
        }

        /* Table Card */
        .card-table {
            border: none;
            border-radius: 20px;
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            overflow: hidden;
        }

        .table thead {
            background-color: #f8fafc;
            color: #8392a5;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
        }

        .table thead th { padding: 20px; border-bottom: none; }
        .table tbody td { padding: 20px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }

        .book-title-cell {
            max-width: 250px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-weight: 600;
        }

        .badge-status {
            padding: 8px 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.7rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-borrowed { background: rgba(245, 158, 11, 0.1); color: #d97706; }
        .status-returned { background: rgba(34, 197, 94, 0.1); color: #16a34a; }

        .date-info {
            font-size: 0.85rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-delete {
            color: #cbd5e1;
            transition: all 0.2s;
            border: none;
            background: none;
        }

        .btn-delete:hover { color: #ef4444; transform: scale(1.1); }

        /* Category Badge Style */
        .category-pill {
            background: #f0f3ff;
            color: var(--primary);
            padding: 2px 10px;
            border-radius: 6px;
            font-size: 0.7rem;
            font-weight: 700;
            display: inline-block;
            margin-top: 4px;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <nav class="sidebar shadow-sm">
        <div class="sidebar-header">
            <img src="{{ asset('logo/Readnest.png') }}" alt="Logo" class="sidebar-logo">
            <h5 class="fw-bold mb-0" style="background: linear-gradient(to right, #667eea, #764ba2); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">ReadNest</h5>
            <p class="small text-muted mb-0">Administrator</p>
        </div>

        <div class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="{{ route('admin.books.index') }}">
                <i class="fas fa-book"></i> Koleksi Buku
            </a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="fas fa-list me-2"></i> Kelola Kategori
            </a>
            <a href="{{ route('admin.members') }}">
                <i class="fas fa-user-friends"></i> Data Anggota
            </a>
            <a href="{{ route('admin.transactions') }}" class="active">
                <i class="fas fa-sync-alt"></i> Transaksi
            </a>

            <div style="margin-top: 100px; padding: 0 20px;">
                <hr class="opacity-10">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-light w-100 text-danger fw-bold border-0 py-2">
                        <i class="fas fa-power-off me-2"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h3 class="fw-bold mb-1">Log Peminjaman</h3>
                <p class="text-muted mb-0">Riwayat buku keluar dan masuk.</p>
            </div>
            <div class="text-end">
                <span class="badge bg-white text-primary shadow-sm px-4 py-3 rounded-pill border fw-bold">
                    <i class="fas fa-exchange-alt me-2"></i> {{ $transactions->count() }} Transaksi Terdata
                </span>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show mb-4" style="border-radius: 15px;">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card card-table shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Peminjam</th>
                            <th>Info Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($transaction->user->name) }}&background=667eea&color=fff&bold=true"
                                         class="rounded-circle me-3" width="35" height="35" alt="User">
                                    <span class="fw-bold text-dark">{{ $transaction->user->name }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="book-title-cell text-dark">{{ $transaction->book->title }}</div>
                                <div class="category-pill">
                                    <i class="" style="font-size: 0.6rem;"></i>
                                    {{ $transaction->book->category->name ?? 'Tanpa Kategori' }}
                                </div>
                            </td>
                            <td>
                                <div class="date-info">
                                    <i class="far fa-calendar-alt text-primary"></i>
                                    {{ \Carbon\Carbon::parse($transaction->loan_date)->translatedFormat('d M Y') }}
                                </div>
                            </td>
                            <td class="text-center">
                                @if($transaction->status == 'borrowed')
                                    <span class="badge-status status-borrowed">
                                        <i class="fas fa-hourglass-half"></i> Dipinjam
                                    </span>
                                @else
                                    <span class="badge-status status-returned">
                                        <i class="fas fa-check-double"></i> Selesai
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.transactions.destroy', $transaction->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete"
                                            onclick="return confirm('Hapus permanen riwayat transaksi ini?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="opacity-25 mb-3">
                                    <i class="fas fa-receipt fa-4x"></i>
                                </div>
                                <h6 class="fw-bold text-muted">Tidak ada riwayat transaksi</h6>
                                <p class="small text-muted">Aktivitas peminjaman akan muncul di sini.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
