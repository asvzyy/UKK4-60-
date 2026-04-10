<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - PusPin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0077ff;
            --secondary: #0a192f;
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

        /* Card & Table Styling */
        .card-custom {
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

        /* Category Badge */
        .category-badge {
            background: #e0f2fe;
            color: #0369a1;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 0.8rem;
            border: 1px solid rgba(3, 105, 161, 0.1);
            display: inline-block;
        }

        /* Forms */
        .form-control-custom {
            border-radius: 15px;
            padding: 14px 18px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s;
        }

        .form-control-custom:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(0, 119, 255, 0.1);
        }

        .btn-add {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            border: none;
            padding: 14px;
            border-radius: 15px;
            font-weight: 700;
            color: white;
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
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            transition: all 0.2s;
            text-decoration: none !important;
            border: none;
        }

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
            <a href="{{ route('admin.books.index') }}">
                <i class="fas fa-book-medical"></i> Koleksi Buku
            </a>
            <a href="{{ route('admin.categories.index') }}" class="active">
                <i class="fas fa-tags"></i> Kategori
            </a>
            <a href="{{ route('admin.members') }}">
                <i class="fas fa-user-shield"></i> Data Anggota
            </a>
            <a href="{{ route('admin.transactions') }}">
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
        <div class="mb-5">
            <h3 class="fw-800 mb-1" style="color: var(--secondary);">Kelola Kategori</h3>
            <p class="text-muted mb-0">Klasifikasi aset literasi berdasarkan genre dan segmen perpustakaan.</p>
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

        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card card-custom p-4 shadow-sm border-top border-primary border-4">
                    <h5 class="fw-800 mb-4" style="color: var(--secondary);">Entri Kategori Baru</h5>
                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase text-muted" style="letter-spacing: 1px;">Nama Kategori</label>
                            <input type="text" name="name" class="form-control form-control-custom" placeholder="e.g. Teknologi, Fiksi Ilmiah..." required>
                        </div>
                        <button type="submit" class="btn btn-add w-100 shadow-sm">
                            <i class="fas fa-save me-2"></i>Simpan Kategori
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
                                    <th class="ps-4">Nama Label Kategori</th>
                                    <th class="text-center">Tindakan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($categories as $cat)
                                <tr>
                                    <td class="ps-4">
                                        <span class="category-badge"><i class="fas fa-tag me-2 opacity-50"></i>{{ $cat->name }}</span>
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini? Buku yang terhubung akan kehilangan label kategorinya.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="action-icon icon-delete" title="Hapus Label">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="2" class="text-center py-5">
                                        <div class="py-4">
                                            <i class="fas fa-folder-open fa-3x text-light mb-3"></i>
                                            <p class="text-muted fw-bold">Belum ada kategori yang terdata.</p>
                                        </div>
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
