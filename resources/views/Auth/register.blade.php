<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gabung ReadNest - Literasi Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --dark: #2d3436;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(-45deg, #667eea, #764ba2, #6B8DD6, #8E37D7);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .register-container {
            width: 100%;
            max-width: 450px;
        }

        .card {
            border: none;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            overflow: hidden;
        }

        .card-header-custom {
            background: transparent;
            padding: 30px 40px 10px;
            text-align: center;
        }

        /* Styling untuk mengecilkan logo */
        .logo-img {
            width: 300px;
            height: auto;
            margin-bottom: 15px;
            transition: transform 0.3s ease;
        }

        .logo-img:hover {
            transform: scale(1.05);
        }

        .brand-logo {
            text-decoration: none;
            display: inline-block;
        }

        .form-control {
            border-radius: 0 12px 12px 0 !important;
            padding: 12px 15px;
            border: 1px solid #e1e8f0;
            background: #f8fafc;
            transition: all 0.3s;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            border-color: var(--primary);
            background: #fff;
        }

        .btn-register {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 700;
            color: white;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
            color: white;
        }

        .input-group-text {
            background: #f8fafc;
            border-radius: 12px 0 0 12px !important;
            border: 1px solid #e1e8f0;
            color: #64748b;
            min-width: 45px;
            justify-content: center;
        }

        .alert-custom {
            border-radius: 12px;
            border: none;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="card">
        <div class="card-header-custom">
            <a href="{{ url('/') }}" class="brand-logo">
                <img src="{{ asset('logo/Readnest.png') }}" alt="ReadNest Logo" class="logo-img">
            </a>
            <h4 class="fw-bold text-dark mb-1">Daftar Akun Baru</h4>
            <p class="text-muted small">Mulai petualangan literasimu hari ini</p>
        </div>

        <div class="card-body p-4 pt-0">
            @if ($errors->any())
                <div class="alert alert-danger alert-custom shadow-sm mb-4">
                    <ul class="mb-0 px-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required placeholder="Masukkan Nama Lengkap">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="nama@email.com">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" required placeholder="Minimal 8 karakter">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold text-secondary">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-shield-alt"></i></span>
                        <input type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi password">
                    </div>
                </div>

                <button type="submit" class="btn btn-register w-100 shadow">
                    Daftar Sekarang <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </form>

            <div class="text-center mt-4 mb-2">
                <p class="small text-muted">Sudah menjadi anggota? <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none">Masuk di sini</a></p>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <p class="text-white-50 small">&copy; 2026 ReadNest Library. All rights reserved.</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
