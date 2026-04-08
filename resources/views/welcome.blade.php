<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReadNest - Literasi dalam Genggaman</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --dark: #2d3436;
            --light: #f9f9f9;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            overflow-x: hidden;
        }

        /* Navbar Styling */
        .navbar {
            padding: 12px 0;
            transition: all 0.4s;
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
        }

        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
            filter: drop-shadow(0 2px 5px rgba(102, 126, 234, 0.2));
        }

        .brand-text {
            font-weight: 800;
            font-size: 1.5rem;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Hero Section */
        .hero-section {
            background: linear-gradient(-45deg, #667eea, #764ba2, #6B8DD6, #8E37D7);
            background-size: 400% 400%;
            animation: gradient 15s ease infinite;
            color: white;
            padding: 100px 0 160px 0;
            position: relative;
            clip-path: polygon(0 0, 100% 0, 100% 90%, 0% 100%);
        }

        @keyframes gradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .hero-logo {
            width: 80px;
            margin-bottom: 20px;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.1));
        }

        .hero-image {
            transition: transform 0.5s ease-in-out;
            filter: drop-shadow(0 20px 30px rgba(0,0,0,0.15));
        }

        .hero-image:hover {
            transform: translateY(-15px) rotate(2deg);
        }

        /* Features */
        .feature-card {
            border: none;
            border-radius: 24px;
            padding: 40px;
            background: #ffffff;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            height: 100%;
            position: relative;
            z-index: 1;
        }

        .feature-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            border-radius: 24px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            z-index: -1;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            color: white;
        }

        .feature-card:hover::before { opacity: 1; }

        .feature-card:hover .icon-box {
            background: rgba(255,255,255,0.2);
            color: white;
        }

        .feature-card:hover .text-muted {
            color: rgba(255,255,255,0.8) !important;
        }

        .icon-box {
            width: 70px;
            height: 70px;
            background: #f0f4ff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 20px;
            font-size: 1.8rem;
            margin-bottom: 25px;
            transition: 0.3s;
        }

        /* Buttons */
        .btn-modern {
            padding: 14px 32px;
            border-radius: 14px;
            font-weight: 700;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
        }

        .btn-primary-gradient {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-primary-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(102, 126, 234, 0.4);
            color: white;
        }

        /* Stats */
        .stats-section {
            margin-top: -80px;
            position: relative;
            z-index: 10;
        }

        .stat-item {
            background: white;
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            text-align: center;
            border: 1px solid rgba(102, 126, 234, 0.05);
        }

        /* Footer */
        footer {
            background: #1a1d23;
            padding: 80px 0 30px;
            color: #a0aec0;
        }

        .footer-logo {
            height: 45px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
                <span class="brand-text">ReadNest</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link px-3 fw-bold" href="#fitur">Fitur</a></li>

                    @auth
                        <li class="nav-item ms-lg-3">
                            <a href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : route('siswa.dashboard') }}"
                               class="btn btn-modern btn-primary-gradient">Dashboard</a>
                        </li>
                    @else
                        <li class="nav-item ms-lg-3">
                            <a href="{{ route('login') }}" class="nav-link fw-bold text-primary px-3">Masuk</a>
                        </li>
                        <li class="nav-item ms-lg-2">
                            <a href="{{ route('register') }}" class="btn btn-modern btn-primary-gradient">Gabung Sekarang</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <span class="badge bg-white text-primary mb-3 px-3 py-2 rounded-pill fw-bold">E-PERPUS TERBAIK 2026</span>
                    <h1 class="display-3 fw-bold mb-4">Literasi Digital dalam Genggaman.</h1>
                    <p class="lead mb-5 opacity-90">ReadNest adalah ekosistem cerdas yang menghubungkan pembaca dengan koleksi buku terbaik tanpa batas ruang dan waktu.</p>
                    <div class="d-flex gap-3">
                        <a href="{{ route('register') }}" class="btn btn-light btn-modern text-primary py-3 px-4">Mulai Secara Gratis</a>
                        <a href="#fitur" class="btn btn-outline-light btn-modern py-3 px-4"><i class="fas fa-play me-2"></i>Lihat Fitur</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center d-none d-lg-block" data-aos="zoom-in">
                    <img src="https://illustrations.popsy.co/white/reading-a-book.svg" alt="Reading" class="hero-image img-fluid" style="max-height: 450px;">
                </div>
            </div>
        </div>
    </header>

    <section class="stats-section container">
        <div class="row g-4 justify-content-center">
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-item">
                    <h2 class="fw-bold text-primary counter" data-target="{{ $countBooks ?? 0 }}">0</h2>
                    <p class="text-muted mb-0">Koleksi Buku</p>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-item">
                    <h2 class="fw-bold text-primary counter" data-target="{{ $countMembers ?? 0 }}">0</h2>
                    <p class="text-muted mb-0">Siswa Aktif</p>
                </div>
            </div>
            <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-item">
                    <h2 class="fw-bold text-primary counter" data-target="{{ $countActiveLoans ?? 0 }}">0</h2>
                    <p class="text-muted mb-0">Peminjaman</p>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="py-5 mt-5">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h6 class="text-primary fw-bold text-uppercase">Fitur Unggulan</h6>
                <h2 class="display-5 fw-bold">Kemudahan Untuk Anda</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="icon-box shadow-sm"><i class="fas fa-bolt"></i></div>
                        <h4 class="fw-bold">Pinjam Kilat</h4>
                        <p class="text-muted">Pinjam buku favorit hanya dengan satu klik tanpa perlu antri di meja perpustakaan.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="icon-box shadow-sm"><i class="fas fa-chart-line"></i></div>
                        <h4 class="fw-bold">Analitik Cerdas</h4>
                        <p class="text-muted">Pantau riwayat baca dan peroleh rekomendasi buku berdasarkan minat Anda.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="icon-box shadow-sm"><i class="fas fa-mobile-alt"></i></div>
                        <h4 class="fw-bold">Responsif</h4>
                        <p class="text-muted">Akses perpustakaan dari smartphone, tablet, maupun komputer dengan nyaman.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container my-5" data-aos="zoom-in">
        <div class="p-5 text-center bg-white rounded-5 shadow-sm border position-relative overflow-hidden">
            <div class="py-4">
                <h2 class="display-6 fw-bold mb-3">Siap Modernisasi Perpustakaan?</h2>
                <p class="text-muted mb-5 px-lg-5">Daftar sekarang dan nikmati pengalaman literasi digital yang lebih menyenangkan.</p>
                <a href="{{ route('register') }}" class="btn btn-primary-gradient btn-modern px-5 py-3">Buat Akun Gratis</a>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-4 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <h4 class="text-white fw-bold mb-0">ReadNest</h4>
                    </div>
                    <p>ReadNest berdedikasi untuk menciptakan masa depan literasi melalui teknologi yang inklusif dan mudah diakses semua orang.</p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 ms-auto mb-4">
                    <h6 class="text-white fw-bold mb-4">Navigasi</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#fitur" class="text-decoration-none text-white">Fitur</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-white">Tentang Kami</a></li>
                        <li class="mb-2"><a href="#" class="text-decoration-none text-white">Panduan</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 mb-4">
                    <h6 class="text-white fw-bold mb-4">Hubungi Kami</h6>
                    <p class="small"><i class="fas fa-envelope me-2"></i> hello@readnest.id</p>
                    <p class="small"><i class="fas fa-map-marker-alt me-2"></i> Jakarta, Indonesia</p>
                </div>
            </div>
            <hr class="border-secondary opacity-25">
            <div class="text-center small py-3">
                &copy; 2026 <strong>ReadNest Library</strong>. Dibuat untuk Pembaca Indonesia.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true
        });

        // Script Animasi Counter
        const counters = document.querySelectorAll('.counter');
        const speed = 200;

        counters.forEach(counter => {
            const animate = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const increment = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(animate, 1);
                } else {
                    counter.innerText = target;
                }
            }
            animate();
        });
    </script>
</body>
</html>
