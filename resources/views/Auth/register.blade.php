<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gabung PusPin - Literasi Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --deep-navy: #0a192f;
            --electric-blue: #0077ff;
            --cyan-glow: #00f2ff;
            --dark-surface: #112240;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            /* Latar belakang Oceanic Tech yang konsisten dengan halaman Login */
            background: radial-gradient(circle at 100% 100%, var(--dark-surface) 0%, var(--deep-navy) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Efek Glow dekoratif */
        body::after {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            background: var(--electric-blue);
            filter: blur(180px);
            border-radius: 50%;
            bottom: -150px;
            left: -150px;
            opacity: 0.15;
            z-index: 1;
        }

        .register-container {
            width: 100%;
            max-width: 450px;
            z-index: 2;
        }

        .card {
            border: 1px solid rgba(0, 242, 255, 0.1);
            border-radius: 32px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            overflow: hidden;
        }

        .card-header-custom {
            padding: 40px 40px 10px;
            text-align: center;
        }

        .logo-img {
            width: 200px;
            height: auto;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .logo-img:hover {
            transform: translateY(-5px);
        }

        .form-control {
            border-radius: 0 15px 15px 0 !important;
            padding: 12px 18px;
            border: 1px solid #e1e8f0;
            background: #f8fafc;
            transition: all 0.3s;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(0, 119, 255, 0.1);
            border-color: var(--electric-blue);
            background: #fff;
        }

        .input-group-text {
            background: #f8fafc;
            border-radius: 15px 0 0 15px !important;
            border: 1px solid #e1e8f0;
            color: var(--electric-blue);
            min-width: 50px;
            justify-content: center;
        }

        .btn-register {
            background: linear-gradient(135deg, var(--electric-blue), var(--cyan-glow));
            border: none;
            border-radius: 15px;
            padding: 16px;
            font-weight: 800;
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            margin-top: 10px;
        }

        .btn-register:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(0, 119, 255, 0.3);
            color: white;
            filter: brightness(1.1);
        }

        .text-primary-custom {
            color: var(--electric-blue);
            text-decoration: none;
            transition: 0.3s;
        }

        .text-primary-custom:hover {
            color: var(--deep-navy);
        }

        .alert-custom {
            border-radius: 15px;
            border-left: 5px solid #ef4444;
            background: #fee2e2;
            color: #b91c1c;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<div class="register-container">
    <div class="card shadow-lg">
        <div class="card-header-custom">
            <a href="{{ url('/') }}" class="brand-logo">
                <img src="{{ asset('logo/Puspin.png') }}" alt="PusPin Logo" class="logo-img">
            </a>
            <h4 class="fw-bold text-dark mb-1">Daftar Akun Baru</h4>
            <p class="text-muted small">Mulai petualangan literasimu bersama <strong>PusPin</strong></p>
        </div>

        <div class="card-body p-4 pt-0">
            @if ($errors->any())
                <div class="alert alert-custom shadow-sm mb-4">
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
                        <span class="input-group-text"><i class="fas fa-id-card"></i></span>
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
                        <span class="input-group-text"><i class="fas fa-key"></i></span>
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
                    Daftar Sekarang</>
                </button>
            </form>

            <div class="text-center mt-4 mb-2">
                <p class="small text-muted">Sudah menjadi anggota? <a href="{{ route('login') }}" class="text-primary-custom fw-bold">Masuk di sini</a></p>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <p class="text-white-50 small">&copy; 2026 PusPin Architecture. <br> Modernizing Digital Literacy.</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
