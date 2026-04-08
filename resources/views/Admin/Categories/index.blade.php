<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - ReadNest</title>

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

        /* Card & Table Styling */
        .card-custom {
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

        /* Category Badge */
        .category-badge {
            background: rgba(102, 126, 234, 0.1);
            color: var(--primary);
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.85rem;
        }

        /* Forms */
        .form-control-custom {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
        }

        .btn-add {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            color: white;
            transition: all 0.3s;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(102, 126, 234, 0.3);
            color: white;
        }

        .action-icon {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: all 0.2s;
            text-decoration: none !important;
        }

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
            <a href="{{ route('admin.books.index') }}">
                <i class="fas fa-book"></i> Koleksi Buku
            </a>
            <a href="{{ route('admin.categories.index') }}" class="active">
                <i class="fas fa-list"></i> Kelola Kategori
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
        <div class="mb-5">
            <h3 class="fw-bold mb-1">Kelola Kategori</h3>
            <p class="text-muted mb-0">Organisir buku berdasarkan genre dan topik.</p>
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

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card card-custom p-4 shadow-sm">
                    <h5 class="fw-bold mb-4">Tambah Kategori</h5>
                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-600 text-muted">Nama Kategori</label>
                            <input type="text" name="name" class="form-control form-control-custom" placeholder="Contoh: Novel, Sains..." required>
                        </div>
                        <button type="submit" class="btn btn-add w-100">
                            <i class="fas fa-plus-circle me-2"></i>Simpan
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card card-custom shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Nama Kategori</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $cat)
                                <tr>
                                    <td class="ps-4">
                                        <span class="category-badge">{{ $cat->name }}</span>
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini? Buku yang terhubung akan kehilangan label kategorinya.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="action-icon icon-delete">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="text-center py-5">
                                        <div class="text-muted small">Belum ada kategori yang ditambahkan.</div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
