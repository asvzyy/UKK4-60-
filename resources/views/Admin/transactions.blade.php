<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - PusPin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0077ff; /* Electric Blue */
            --secondary: #0a192f; /* Deep Navy */
            --cyan-glow: #00f2ff;
            --dark-bg: #f8fafc;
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
            border-right: 1px solid rgba(0, 119, 255, 0.1);
        }

        .sidebar-header { padding: 35px 25px; text-align: center; }
        .sidebar-logo { width: 180px; height: auto; margin-bottom: 10px; }
        .sidebar-nav { padding: 0 15px; }

        .sidebar a {
            color: #64748b;
            text-decoration: none;
            display: flex;
            align-items: center;
            padding: 14px 20px;
            margin-bottom: 8px;
            border-radius: 15px;
            transition: all 0.3s;
            font-weight: 600;
        }

        .sidebar a i { margin-right: 12px; font-size: 1.1rem; }
        .sidebar a:hover { background: rgba(0, 119, 255, 0.05); color: var(--primary); }
        .sidebar a.active {
            background: linear-gradient(135deg, var(--primary), var(--cyan-glow));
            color: white;
            box-shadow: 0 8px 20px rgba(0, 119, 255, 0.25);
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
            border-radius: 25px;
            background: white;
            box-shadow: 0 10px 30px rgba(0, 119, 255, 0.03);
            overflow: hidden;
        }

        .table thead {
            background-color: #f0f7ff;
            color: var(--secondary);
            font-weight: 800;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 1.2px;
        }

        .table thead th { padding: 20px; border-bottom: none; }
        .table tbody td { padding: 18px 20px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }

        .book-title-cell {
            max-width: 280px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            font-weight: 700;
            color: var(--secondary);
        }

        .badge-status {
            padding: 8px 14px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 0.7rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
        }

        .status-borrowed { background: #fff7ed; color: #c2410c; border: 1px solid #ffedd5; }
        .status-returned { background: #f0fdf4; color: #15803d; border: 1px solid #dcfce7; }

        .date-info {
            font-size: 0.85rem;
            font-weight: 600;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-delete {
            width: 36px;
            height: 36px;
            background: #fff1f2;
            color: #e11d48;
            border-radius: 10px;
            transition: all 0.2s;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-delete:hover {
            background: #e11d48;
            color: white;
            transform: scale(1.1);
        }

        .category-pill {
            background: #f0f7ff;
            color: var(--primary);
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 0.65rem;
            font-weight: 800;
            display: inline-block;
            margin-top: 6px;
            border: 1px solid rgba(0, 119, 255, 0.1);
        }

        .stat-badge {
            background: white;
            color: var(--secondary);
            border: 2px solid #f0f7ff;
            padding: 12px 24px;
            border-radius: 18px;
            font-weight: 800;
        }
    </style>
</head>
<body>

<div class="d-flex">
    <nav class="sidebar shadow-sm">
        <div class="sidebar-header">
            <img src="{{ asset('logo/Puspin.png') }}" alt="PusPin Logo" class="sidebar-logo">
            <p class="small text-muted mb-0 fw-bold">System Administrator</p>
        </div>

        <div class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
            <a href="{{ route('admin.books.index') }}">
                <i class="fas fa-book-medical"></i> Koleksi Buku
            </a>
            <a href="{{ route('admin.categories.index') }}">
                <i class="fas fa-tags"></i> Kategori
            </a>
            <a href="{{ route('admin.members') }}">
                <i class="fas fa-user-shield"></i> Data Anggota
            </a>
            <a href="{{ route('admin.transactions') }}" class="active">
                <i class="fas fa-receipt"></i> Transaksi
            </a>

            <div style="margin-top: 100px; padding: 0 20px;">
                <hr class="opacity-10">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 fw-bold border-2 py-2" style="border-radius: 12px;">
                        <i class="fas fa-power-off me-2"></i>Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h3 class="fw-800 mb-1" style="color: var(--secondary);">Log Transaksi</h3>
                <p class="text-muted mb-0">Audit riwayat sirkulasi aset literasi PusPin.</p>
            </div>
            <div class="text-end">
                <div class="stat-badge shadow-sm">
                    <i class="fas fa-exchange-alt me-2 text-primary"></i> {{ $transactions->count() }} <span class="text-muted fw-normal ms-1">Record Terdata</span>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show mb-4" style="border-radius: 18px; background: #ecfdf5; color: #065f46;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-double me-3 fs-5"></i>
                    <span class="fw-bold">{{ session('success') }}</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card card-table shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Entitas Peminjam</th>
                            <th>Detail Aset</th>
                            <th>Waktu Peminjaman</th>
                            <th class="text-center">Status Alur</th>
                            <th class="text-center">Audit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($transaction->user->name) }}&background=0077ff&color=fff&bold=true"
                                         class="rounded-3 me-3" width="38" height="38" alt="User">
                                    <span class="fw-800 text-dark">{{ $transaction->user->name }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="book-title-cell">{{ $transaction->book->title }}</div>
                                <div class="category-pill">
                                    <i class="fas fa-bookmark me-1" style="font-size: 0.6rem;"></i>
                                    {{ $transaction->book->category->name ?? 'Uncategorized' }}
                                </div>
                            </td>
                            <td>
                                <div class="date-info">
                                    <i class="far fa-clock text-primary"></i>
                                    {{ \Carbon\Carbon::parse($transaction->loan_date)->translatedFormat('d M Y') }}
                                </div>
                            </td>
                            <td class="text-center">
                                @if($transaction->status == 'borrowed')
                                    <span class="badge-status status-borrowed">
                                        <i class="fas fa-spinner fa-spin"></i> Dalam Pinjaman
                                    </span>
                                @else
                                    <span class="badge-status status-returned">
                                        <i class="fas fa-check-circle"></i> Dikembalikan
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <form action="{{ route('admin.transactions.destroy', $transaction->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete shadow-sm"
                                            onclick="return confirm('Hapus permanen record transaksi ini dari sistem?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="py-4">
                                    <h6 class="fw-bold text-dark">Arsip Kosong</h6>
                                    <p class="small text-muted">Belum ada aktivitas sirkulasi buku yang tercatat.</p>
                                </div>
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
