<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PusPin</title>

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

        .sidebar-header {
            padding: 35px 25px;
            text-align: center;
        }

        .sidebar-logo {
            width: 180px;
            height: auto;
            margin-bottom: 10px;
            filter: drop-shadow(0 5px 15px rgba(0, 119, 255, 0.1));
        }

        .sidebar-nav {
            padding: 0 15px;
        }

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

        .sidebar a i {
            margin-right: 12px;
            font-size: 1.1rem;
        }

        .sidebar a:hover {
            background: rgba(0, 119, 255, 0.05);
            color: var(--primary);
        }

        .sidebar a.active {
            background: linear-gradient(135deg, var(--primary), var(--cyan-glow));
            color: white;
            box-shadow: 0 8px 20px rgba(0, 119, 255, 0.25);
        }

        .main-content {
            margin-left: var(--sidebar-width);
            padding: 40px;
            width: calc(100% - var(--sidebar-width));
        }

        /* Stats Cards */
        .stat-card {
            border: none;
            border-radius: 24px;
            padding: 25px;
            background: white;
            transition: all 0.3s;
            box-shadow: 0 10px 30px rgba(0, 119, 255, 0.03);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 119, 255, 0.08);
        }

        .icon-shape {
            width: 55px;
            height: 55px;
            background: #f0f7ff;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            margin-bottom: 20px;
            color: var(--primary);
        }

        .stat-label {
            color: #94a3b8;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 800;
            color: var(--secondary);
        }

        /* Quick Action */
        .quick-action-card {
            background: white;
            border: 2px dashed #cbd5e1;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            transition: all 0.3s;
            cursor: pointer;
        }

        .quick-action-card:hover {
            border-color: var(--primary);
            background: rgba(0, 119, 255, 0.02);
            transform: scale(1.03);
        }

        /* Header UI */
        .admin-profile {
            background: white;
            padding: 6px 15px;
            border-radius: 15px;
            border: 1px solid rgba(0,0,0,0.03);
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
        }

        .btn-gradient-puspin {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            border: none;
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
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-pie"></i> Dashboard
            </a>
            <a href="{{ route('admin.books.index') }}" class="{{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                <i class="fas fa-book-medical"></i> Koleksi Buku
            </a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i> Kategori
            </a>
            <a href="{{ route('admin.members') }}" class="{{ request()->routeIs('admin.members*') ? 'active' : '' }}">
                <i class="fas fa-user-shield"></i> Data Anggota
            </a>
            <a href="{{ route('admin.transactions') }}" class="{{ request()->routeIs('admin.transactions*') ? 'active' : '' }}">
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
                <h3 class="fw-800 mb-1" style="color: var(--secondary);">Panel Kendali PusPin</h3>
                <p class="text-muted mb-0">Manajemen sirkulasi literasi digital Anda.</p>
            </div>

            <div class="dropdown">
                <div class="admin-profile d-flex align-items-center dropdown-toggle cursor-pointer" data-bs-toggle="dropdown" role="button">
                    <div class="me-3 text-end">
                        <p class="small fw-bold mb-0 text-dark">{{ Auth::user()->name }}</p>
                        <span class="badge bg-primary" style="font-size: 0.6rem;">SUPER ADMIN</span>
                    </div>
                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}&background=0077ff&color=fff" class="rounded-circle" width="38" alt="Avatar">
                </div>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 p-2" style="border-radius: 18px;">
                    <li><a class="dropdown-item py-2" href="#"><i class="fas fa-user-cog me-2 opacity-50"></i> Profil Admin</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="dropdown-item py-2 text-danger fw-bold"><i class="fas fa-sign-out-alt me-2 opacity-50"></i> Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon-shape">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <p class="stat-label">Total Koleksi</p>
                    <h2 class="stat-value mb-0">{{ number_format($countBooks) }}</h2>
                    <div class="progress mt-3" style="height: 6px; border-radius: 10px;">
                        <div class="progress-bar" style="width: 70%; background-color: var(--primary);"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon-shape" style="color: #10b981; background: #ecfdf5;">
                        <i class="fas fa-clock-rotate-left"></i>
                    </div>
                    <p class="stat-label">Peminjaman Aktif</p>
                    <h2 class="stat-value mb-0">{{ number_format($countLoans) }}</h2>
                    <div class="progress mt-3" style="height: 6px; border-radius: 10px;">
                        <div class="progress-bar bg-success" style="width: 45%"></div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="icon-shape" style="color: #f59e0b; background: #fffbeb;">
                        <i class="fas fa-address-card"></i>
                    </div>
                    <p class="stat-label">Anggota Terdaftar</p>
                    <h2 class="stat-value mb-0">{{ number_format($countMembers) }}</h2>
                    <div class="progress mt-3" style="height: 6px; border-radius: 10px;">
                        <div class="progress-bar bg-warning" style="width: 85%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm p-4" style="border-radius: 25px;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Aksi Cepat PusPin</h5>
                        <i class="fas fa-bolt text-warning"></i>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <a href="{{ route('admin.books.create') }}" class="text-decoration-none">
                                <div class="quick-action-card">
                                    <div class="mb-3 text-primary"><i class="fas fa-cloud-upload-alt fs-2"></i></div>
                                    <span class="fw-bold text-dark">Input Buku Baru</span>
                                </div>
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('admin.transactions') }}" class="text-decoration-none">
                                <div class="quick-action-card">
                                    <div class="mb-3 text-success"><i class="fas fa-chart-line fs-2"></i></div>
                                    <span class="fw-bold text-dark">Lihat Laporan</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-lg p-4 text-white btn-gradient-puspin" style="border-radius: 25px;">
                    <h5 class="fw-bold mb-3"><i class="fas fa-lightbulb me-2"></i>Tips Admin</h5>
                    <p class="small opacity-75 mb-4">Optimalkan ketersediaan buku dengan memantau kategori yang paling banyak diminati minggu ini.</p>
                    <button class="btn btn-light btn-sm fw-bold w-100 py-2" style="border-radius: 12px; color: var(--secondary);">Analisis Tren</button>
                </div>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
