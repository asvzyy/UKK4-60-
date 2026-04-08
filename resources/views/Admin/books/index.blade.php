<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Buku - ReadNest</title>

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

        /* Sidebar Styling (Consistent) */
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
        .table tbody td { padding: 15px 20px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }

        /* Book Specific */
        .book-cover {
            width: 45px;
            height: 65px;
            object-fit: cover;
            border-radius: 6px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            margin-right: 15px;
        }

        .stock-badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.8rem;
        }

        .btn-add {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            padding: 10px 24px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(102, 126, 234, 0.3);
            color: white;
        }

        .action-icon {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: all 0.2s;
            text-decoration: none !important;
        }

        .icon-edit { background: rgba(245, 158, 11, 0.1); color: #d97706; }
        .icon-delete { background: rgba(239, 68, 68, 0.1); color: #dc2626; border: none; }

        .action-icon:hover { transform: scale(1.1); }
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
            <a href="{{ route('admin.books.index') }}" class="active">
                <i class="fas fa-book"></i> Koleksi Buku
            </a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="fas fa-list me-2"></i> Kelola Kategori
            </a>
            <a href="{{ route('admin.members') }}">
                <i class="fas fa-user-friends"></i> Data Anggota
            </a>
            <a href="{{ route('admin.transactions') }}">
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
                <h3 class="fw-bold mb-1">Koleksi Buku</h3>
                <p class="text-muted mb-0">Kelola ketersediaan stok buku.</p>
            </div>
            <a href="{{ route('admin.books.create') }}" class="btn btn-primary btn-add text-white shadow-sm">
                <i class="fas fa-plus-circle me-2"></i> Tambah Buku
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show mb-4" style="border-radius: 15px;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle me-2 fs-5"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card card-table shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Informasi Buku</th>
                            <th>Penulis</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Aksi</th>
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
                                        <div class="fw-bold text-dark">{{ $book->title }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-dark fw-semibold">{{ $book->author }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-light text-secondary rounded-pill px-3">{{ $book->category->name ?? 'Umum' }}</span>
                            </td>
                            <td class="text-center">
                                @if($book->stock <= 0)
                                    <span class="stock-badge bg-danger-subtle text-danger">Habis</span>
                                @elseif($book->stock <= 3)
                                    <span class="stock-badge bg-warning-subtle text-warning">{{ $book->stock }} Tersisa</span>
                                @else
                                    <span class="stock-badge bg-info-subtle text-info">{{ $book->stock }} Buku</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.books.edit', $book->id) }}" class="action-icon icon-edit" title="Edit Buku">
                                        <i class="fas fa-edit small"></i>
                                    </a>
                                    <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus buku ini dari koleksi?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="action-icon icon-delete" title="Hapus Buku">
                                            <i class="fas fa-trash small"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/white/reading-a-book.svg" width="180" alt="Kosong" class="mb-3">
                                <h6 class="fw-bold text-muted">Koleksi masih kosong</h6>
                                <p class="small text-muted">Mulai tambahkan buku pertama Anda.</p>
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
