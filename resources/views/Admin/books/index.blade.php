<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku - PusPin Admin</title>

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

        /* Sidebar Styling (Consistent with Dashboard) */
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
        .sidebar-logo { width: 180px; height: auto; margin-bottom: 10px; filter: drop-shadow(0 5px 15px rgba(0, 119, 255, 0.1)); }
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

        /* Book Specific UI */
        .book-cover {
            width: 48px;
            height: 68px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 5px 12px rgba(0,0,0,0.12);
            margin-right: 15px;
            border: 1px solid #eee;
        }

        .stock-badge {
            padding: 6px 14px;
            border-radius: 10px;
            font-weight: 800;
            font-size: 0.75rem;
            text-transform: uppercase;
        }

        .bg-info-subtle { background-color: #e0f2fe !important; color: #0369a1 !important; }
        .bg-warning-subtle { background-color: #fef3c7 !important; color: #92400e !important; }
        .bg-danger-subtle { background-color: #fee2e2 !important; color: #b91c1c !important; }

        .btn-add {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            border: none;
            padding: 12px 28px;
            border-radius: 15px;
            font-weight: 700;
            transition: all 0.3s;
            letter-spacing: 0.5px;
        }

        .btn-add:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 119, 255, 0.2);
            filter: brightness(1.1);
            color: white;
        }

        .action-icon {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: all 0.2s;
            text-decoration: none !important;
            border: none;
        }

        .icon-edit { background: #f0f7ff; color: var(--primary); }
        .icon-delete { background: #fee2e2; color: #ef4444; }

        .action-icon:hover {
            transform: scale(1.15);
            background: var(--secondary);
            color: white;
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
            <a href="{{ route('admin.books.index') }}" class="active">
                <i class="fas fa-book-medical"></i> Koleksi Buku
            </a>
            <a href="{{ route('admin.categories.index') }}">
                <i class="fas fa-tags"></i> Kategori
            </a>
            <a href="{{ route('admin.members') }}">
                <i class="fas fa-user-shield"></i> Data Anggota
            </a>
            <a href="{{ route('admin.transactions') }}">
                <i class="fas fa-receipt"></i> Transaksi
            </a>

            <div style="margin-top: 80px; padding: 0 20px;">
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
                <h3 class="fw-800 mb-1" style="color: var(--secondary);">Koleksi Buku</h3>
                <p class="text-muted mb-0">Manajemen inventaris aset literasi digital.</p>
            </div>
            <a href="{{ route('admin.books.create') }}" class="btn btn-primary btn-add text-white shadow">
                <i class="fas fa-plus-square me-2"></i> Registrasi Buku
            </a>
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
                            <th class="ps-4">Detail Buku</th>
                            <th>Penulis</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-center">Status Stok</th>
                            <th class="text-center">Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $book)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $book->cover ? asset('storage/' . $book->cover) : 'https://placehold.co/400x600?text=No+Cover' }}"
                                         class="book-cover" alt="Cover">
                                    <div>
                                        <div class="fw-800 text-dark mb-0">{{ $book->title }}</div>
                                        <small class="text-muted">ID: #B-{{ str_pad($book->id, 4, '0', STR_PAD_LEFT) }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-dark fw-bold" style="font-size: 0.9rem;">{{ $book->author }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-primary border border-primary-subtle rounded-pill px-3">{{ $book->category->name ?? 'Umum' }}</span>
                            </td>
                            <td class="text-center">
                                @if($book->stock <= 0)
                                    <span class="stock-badge bg-danger-subtle text-danger">Out of Stock</span>
                                @elseif($book->stock <= 1)
                                    <span class="stock-badge bg-warning-subtle text-warning">{{ $book->stock }} Unit</span>
                                @else
                                    <span class="stock-badge bg-info-subtle text-info">{{ $book->stock }} Tersedia</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.books.edit', $book->id) }}" class="action-icon icon-edit" title="Modifikasi">
                                        <i class="fas fa-pen-nib"></i>
                                    </a>
                                    <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus buku ini secara permanen?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="action-icon icon-delete" title="Eliminasi">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/blue/abstract-art-4.svg" width="220" alt="Kosong" class="mb-4">
                                <h5 class="fw-bold text-dark">Database Kosong</h5>
                                <p class="text-muted">Belum ada data buku yang terdaftar di sistem PusPin.</p>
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
