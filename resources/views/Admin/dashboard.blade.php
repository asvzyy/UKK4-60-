<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - ReadNest</title>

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

        .sidebar-header {
            padding: 30px 25px;
            text-align: center;
        }

        .sidebar-logo {
            width: 230px;
            height: 100%;
            object-fit: contain;
            margin-bottom: 15px;
            filter: drop-shadow(0 5px 15px rgba(102, 126, 234, 0.2));
        }

        .sidebar-nav {
            padding: 0 15px;
        }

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

        .sidebar a i {
            margin-right: 12px;
            font-size: 1.1rem;
            transition: all 0.3s;
        }

        .sidebar a:hover {
            background: rgba(102, 126, 234, 0.05);
            color: var(--primary);
        }

        .sidebar a.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.2);
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 40px;
            width: calc(100% - var(--sidebar-width));
        }

        /* Stats Cards */
        .stat-card {
            border: none;
            border-radius: 20px;
            padding: 25px;
            background: white;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        }

        .icon-shape {
            width: 60px;
            height: 60px;
            background: #f4f7fe;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        .stat-label {
            color: #8392a5;
            font-size: 0.9rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: #2d3436;
        }

        /* Quick Action */
        .quick-action-card {
            background: white;
            border: 2px dashed #e1e8f0;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
        }

        .quick-action-card:hover {
            border-color: var(--primary);
            background: rgba(102, 126, 234, 0.02);
            transform: scale(1.02);
        }

        /* Header Dropdown */
        .admin-profile {
            background: white;
            padding: 8px 18px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.02);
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
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="{{ route('admin.books.index') }}" class="{{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                <i class="fas fa-book"></i> Koleksi Buku
            </a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="fas fa-list me-2"></i> Kelola Kategori
            </a>
            <a href="{{ route('admin.members') }}" class="{{ request()->routeIs('admin.members*') ? 'active' : '' }}">
                <i class="fas fa-user-friends"></i> Data Anggota
            </a>
            <a href="{{ route('admin.transactions') }}" class="{{ request()->routeIs('admin.transactions*') ? 'active' : '' }}">
                <i class="fas fa-sync-alt"></i> Transaksi
            </a>

            <div style="margin-top: 100px; padding: 0 20px;">
                <hr class="opacity-10">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-light w-100 text-danger fw-bold border-0 py-2" style="border-radius: 10px;">
                        <i class="fas fa-power-off me-2"></i> Keluar
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h3 class="fw-bold mb-1">Ringkasan Data</h3>
                <p class="text-muted mb-0">Pantau aktivitas perpustakaan Anda secara real-time.</p>
            </div>

            <div class="dropdown">
                <div class="admin-profile d-flex align-items-center dropdown-toggle cursor-pointer" data-bs-toggle="dropdown" role="button">
                    <div class="me-3 text-end">
                        <p class="small fw-bold mb-0 text-dark">{{ Auth::user()->name }}</p>
                    </div>
                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=667eea&color=fff" class="rounded-circle" width="35" alt="Avatar">
                </div>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 p-2" style="border-radius: 15px;">
                    <li><a class="dropdown-item py-2" href="#"><i class="fas fa-cog me-2 opacity-50"></i> Pengaturan</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item py-2 text-danger fw-bold"><i class="fas fa-power-off me-2 opacity-50"></i> Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon-shape text-primary">
                        <i class="fas fa-book-open"></i>
                    </div>
                    <p class="stat-label">Koleksi Buku</p>
                    <h2 class="stat-value mb-0">{{ number_format($countBooks) }}</h2>
                    <div class="progress mt-3" style="height: 6px;">
                        <div class="progress-bar bg-primary" style="width: 70%"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon-shape text-success">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <p class="stat-label">Peminjaman Aktif</p>
                    <h2 class="stat-value mb-0">{{ number_format($countLoans) }}</h2>
                    <div class="progress mt-3" style="height: 6px;">
                        <div class="progress-bar bg-success" style="width: 45%"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon-shape text-warning">
                        <i class="fas fa-users"></i>
                    </div>
                    <p class="stat-label">Total Anggota</p>
                    <h2 class="stat-value mb-0">{{ number_format($countMembers) }}</h2>
                    <div class="progress mt-3" style="height: 6px;">
                        <div class="progress-bar bg-warning" style="width: 85%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4" style="border-radius: 20px;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Aksi Cepat Admin</h5>
                        <i class="fas fa-ellipsis-h text-muted"></i>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <a href="{{ route('admin.books.create') }}" class="text-decoration-none">
                                <div class="quick-action-card">
                                    <div class="mb-3 text-primary"><i class="fas fa-plus-circle fs-2"></i></div>
                                    <span class="fw-bold text-dark">Tambah Buku</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('admin.transactions') }}" class="text-decoration-none">
                                <div class="quick-action-card">
                                    <div class="mb-3 text-success"><i class="fas fa-file-export fs-2"></i></div>
                                    <span class="fw-bold text-dark">Laporan</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4 text-white" style="border-radius: 20px; background: linear-gradient(135deg, var(--primary), var(--secondary));">
                    <h5 class="fw-bold mb-3">Saran Hari Ini</h5>
                    <p class="small opacity-75 mb-4">Ingatkan anggota untuk mengembalikan buku tepat waktu agar sirkulasi koleksi tetap lancar.</p>
                    <button class="btn btn-light btn-sm fw-bold w-100 py-2" style="border-radius: 10px; color: var(--primary);">Buat Notifikasi</button>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
