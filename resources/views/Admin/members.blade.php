<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Anggota - PusPin</title>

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

        /* Sidebar Styling (Consistent) */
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

        /* Table Card Styling */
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

        .member-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            margin-right: 15px;
            object-fit: cover;
            border: 2px solid #f0f7ff;
        }

        /* Badge Status Styling */
        .badge-status {
            padding: 8px 16px;
            border-radius: 12px;
            font-weight: 800;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .bg-aktif { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .bg-nonaktif { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        .btn-action {
            width: 38px;
            height: 38px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            transition: all 0.2s;
            border: none;
            text-decoration: none !important;
        }

        .btn-action:hover {
            transform: scale(1.1) translateY(-2px);
            filter: brightness(0.95);
        }

        .bg-view { background: #f0f7ff; color: var(--primary); }
        .bg-toggle-off { background: #fee2e2; color: #ef4444; }
        .bg-toggle-on { background: #dcfce7; color: #22c55e; }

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
            <a href="{{ route('admin.members') }}" class="active">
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
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h3 class="fw-800 mb-1" style="color: var(--secondary);">Manajemen Anggota</h3>
                <p class="text-muted mb-0">Otorisasi dan monitoring akses keanggotaan PusPin.</p>
            </div>
            <div class="text-end">
                <div class="stat-badge shadow-sm">
                    <i class="fas fa-user-graduate me-2 text-primary"></i> {{ $members->count() }} <span class="text-muted fw-normal ms-1">Total Entitas</span>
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
                            <th class="ps-4">Index</th>
                            <th>Profil Anggota</th>
                            <th>Kontak Email</th>
                            <th class="text-center">Akses Sistem</th>
                            <th class="text-center">Kontrol</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $index => $member)
                        <tr>
                            <td class="ps-4 text-muted fw-bold" style="font-size: 0.8rem;">#{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=0077ff&color=ffffff&bold=true"
                                         class="member-avatar shadow-sm" alt="Avatar">
                                    <div>
                                        <div class="fw-800 text-dark mb-0">{{ $member->name }}</div>
                                        <small class="text-primary fw-bold" style="font-size: 0.7rem;">UID: PID-{{ 2000 + $member->id }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="fw-semibold text-muted" style="font-size: 0.9rem;">{{ $member->email }}</span></td>
                            <td class="text-center">
                                @if($member->status == 'aktif')
                                    <span class="badge-status bg-aktif"><i class="fas fa-circle me-1 fs-xs" style="font-size: 0.5rem;"></i> Aktif</span>
                                @else
                                    <span class="badge-status bg-nonaktif"><i class="fas fa-circle me-1 fs-xs" style="font-size: 0.5rem;"></i> Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.members.show', $member->id) }}"
                                       class="btn-action bg-view" title="Inspeksi Data">
                                        <i class="fas fa-fingerprint"></i>
                                    </a>

                                    <form action="{{ route('admin.members.toggle', $member->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit"
                                                class="btn-action {{ $member->status == 'aktif' ? 'bg-toggle-off' : 'bg-toggle-on' }}"
                                                onclick="return confirm('Apakah Anda yakin ingin mengubah status akses anggota ini?')"
                                                title="{{ $member->status == 'aktif' ? 'Blokir Akses' : 'Buka Akses' }}">
                                            <i class="fas {{ $member->status == 'aktif' ? 'fa-user-lock' : 'fa-user-check' }}"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/blue/work-from-home.svg" width="180" alt="Kosong" class="mb-4">
                                <h5 class="fw-bold text-dark">Data Tidak Ditemukan</h5>
                                <p class="text-muted">Belum ada anggota yang terdaftar di basis data PusPin.</p>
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
