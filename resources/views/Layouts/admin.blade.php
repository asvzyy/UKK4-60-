<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - ReadNest Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; }
        .wrapper { display: flex; align-items: stretch; min-height: 100vh; }

        #sidebar {
            min-width: 250px;
            max-width: 250px;
            background: #343a40;
            color: #fff;
            transition: all 0.3s;
        }
        #sidebar .sidebar-header { padding: 25px 20px; text-align: center; background: #2c3136; }
        #sidebar ul li a {
            padding: 15px 20px;
            display: block;
            color: #adb5bd;
            text-decoration: none;
            transition: 0.3s;
        }
        #sidebar ul li a:hover { color: #fff; background: #495057; }
        #sidebar ul li.active > a {
            color: #fff;
            background: #007bff;
        }
        .content { width: 100%; padding: 30px; }
        .line { width: 100%; height: 1px; border-bottom: 1px solid #474f57; margin: 10px 0; }
        .btn-logout { width: 90%; margin: 15px auto; display: block; }
    </style>
</head>
<body>

<div class="wrapper">
    <nav id="sidebar">
        <div class="sidebar-header">
            <h3 class="fw-bold mb-0">ReadNest</h3>
            <small class="text-muted">Administrator</small>
        </div>

        <ul class="list-unstyled components mt-3">
            <li class="{{ Request::is('admin/dashboard') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
            </li>
            <li class="{{ Request::is('admin/books*') ? 'active' : '' }}">
                <a href="{{ route('admin.books.index') }}"><i class="bi bi-book me-2"></i> Kelola Data Buku</a>
            </li>
            <li class="{{ Request::is('admin/members*') ? 'active' : '' }}">
                <a href="{{ route('admin.members') }}"><i class="bi bi-people me-2"></i> Kelola Anggota</a>
            </li>
            <li class="{{ Request::is('admin/transactions*') ? 'active' : '' }}">
                <a href="{{ route('admin.transactions') }}"><i class="bi bi-arrow-left-right me-2"></i> Transaksi</a>
            </li>
        </ul>

        <div class="line"></div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-logout fw-bold">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>
    </nav>

    <div class="content">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 shadow-sm">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
