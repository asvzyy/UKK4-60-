<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Anggota - ReadNest</title>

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

        .sidebar a:hover {
            background: rgba(102, 126, 234, 0.05);
            color: var(--primary);
        }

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

        /* Table Card Styling */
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
        .table tbody td { padding: 18px 20px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }

        .member-avatar {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            margin-right: 15px;
            object-fit: cover;
        }

        /* Badge Styling */
        .badge-status {
            padding: 8px 14px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 0.75rem;
            border: none;
        }

        .bg-aktif { background: rgba(34, 197, 94, 0.1); color: #16a34a; }
        .bg-nonaktif { background: rgba(239, 68, 68, 0.1); color: #dc2626; }

        .btn-action {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: all 0.2s;
            border: none;
        }

        .btn-action:hover { transform: translateY(-2px); }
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
            <a href="{{ route('admin.members') }}" class="active">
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
                <h3 class="fw-bold mb-1">Manajemen Anggota</h3>
                <p class="text-muted mb-0">Lihat dan kelola status keanggotaan siswa Anda.</p>
            </div>
            <div class="text-end">
                <span class="badge bg-white text-primary shadow-sm px-4 py-3 rounded-pill border fw-bold">
                    <i class="fas fa-users me-2"></i> {{ $members->count() }} Total Anggota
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
                            <th class="ps-4">No</th>
                            <th>Anggota</th>
                            <th>Email</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $index => $member)
                        <tr>
                            <td class="ps-4 text-muted" style="font-size: 0.85rem;">{{ $index + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=f4f7fe&color=667eea&bold=true"
                                         class="member-avatar" alt="Avatar">
                                    <div>
                                        <div class="fw-bold text-dark">{{ $member->name }}</div>
                                        <div class="text-muted small">ID Member: #{{ 1000 + $member->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span class="text-muted">{{ $member->email }}</span></td>
                            <td class="text-center">
                                @if($member->status == 'aktif')
                                    <span class="badge-status bg-aktif">Aktif</span>
                                @else
                                    <span class="badge-status bg-nonaktif">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('admin.members.show', $member->id) }}"
                                       class="btn-action bg-primary-subtle text-primary" title="Lihat Detail">
                                        <i class="fas fa-eye small"></i>
                                    </a>

                                    <form action="{{ route('admin.members.toggle', $member->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit"
                                                class="btn-action {{ $member->status == 'aktif' ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success' }}"
                                                onclick="return confirm('Ubah status akses anggota ini?')"
                                                title="{{ $member->status == 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="fas {{ $member->status == 'aktif' ? 'fa-user-slash' : 'fa-user-check' }} small"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <img src="https://illustrations.popsy.co/white/surfers.svg" width="150" alt="Kosong" class="mb-3">
                                <p class="text-muted fw-bold">Belum ada anggota yang terdaftar.</p>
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
