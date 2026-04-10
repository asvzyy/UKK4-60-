<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PusPin - Digital Library Ecosystem</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --deep-navy: #0a192f;
            --electric-blue: #0077ff;
            --cyan-glow: #00f2ff;
            --soft-blue: #e6f0ff;
            --white: #ffffff;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--white);
            color: var(--deep-navy);
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            padding: 20px 0;
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(0, 119, 255, 0.1);
        }

        .brand-text {
            font-weight: 800;
            font-size: 1.7rem;
            color: var(--deep-navy);
            letter-spacing: -1.5px;
            text-decoration: none;
        }

        .brand-dot { color: var(--electric-blue); }

        /* Hero Section */
        .hero-section {
            background: radial-gradient(circle at 20% 30%, #112240 0%, var(--deep-navy) 100%);
            color: white;
            padding: 160px 0 200px 0;
            position: relative;
            clip-path: polygon(0 0, 100% 0, 100% 85%, 0% 100%);
        }

        .hero-badge {
            background: rgba(0, 242, 255, 0.1);
            border: 1px solid rgba(0, 242, 255, 0.3);
            color: var(--cyan-glow);
            padding: 10px 24px;
            border-radius: 100px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 30px;
            display: inline-block;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .hero-image {
            animation: float 5s ease-in-out infinite;
            filter: drop-shadow(0 0 30px rgba(0, 119, 255, 0.3));
        }

        /* Stats Section */
        .stats-section { margin-top: -120px; }

        .stat-item {
            background: white;
            padding: 45px 35px;
            border-radius: 40px;
            box-shadow: 0 40px 80px -20px rgba(10, 25, 47, 0.1);
            border: 1px solid rgba(0,0,0,0.03);
            text-align: center;
        }

        .stat-number {
            font-size: 2.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--electric-blue), var(--cyan-glow));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Feature Cards */
        .feature-card {
            border-radius: 40px;
            padding: 60px 45px;
            background: var(--soft-blue);
            transition: 0.4s;
            height: 100%;
        }

        .feature-card:hover {
            background: white;
            transform: translateY(-10px);
            box-shadow: 0 30px 60px rgba(0, 119, 255, 0.1);
        }

        .icon-box {
            width: 80px; height: 80px;
            background: var(--white);
            color: var(--electric-blue);
            display: flex; align-items: center; justify-content: center;
            border-radius: 25px;
            font-size: 2.2rem;
            margin-bottom: 35px;
        }

        /* Buttons */
        .btn-modern {
            padding: 18px 38px;
            border-radius: 20px;
            font-weight: 800;
            transition: all 0.4s;
            display: inline-block;
            text-decoration: none;
        }

        .btn-electric {
            background: var(--electric-blue);
            color: white !important;
        }

        .btn-electric:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 119, 255, 0.4);
        }

        .btn-glass {
            background: rgba(255, 255, 255, 0.1);
            color: white !important;
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
        }

        .btn-glass:hover {
            background: white;
            color: var(--deep-navy) !important;
        }

        footer { background: #020617; color: #64748b; padding: 80px 0 40px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="brand-text" href="{{ url('/') }}">
                PusPin<span class="brand-dot">.</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link px-3 fw-bold text-dark" href="#fitur">Eksplorasi</a></li>
                    <li class="nav-item ms-lg-4">
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ Auth::user()->role == 'admin' ? route('admin.dashboard') : route('siswa.dashboard') }}"
                               class="btn btn-modern btn-electric">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-modern btn-electric">Masuk Perpus</a>
                            @endauth
                        @endif
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="hero-badge"><i class="fas fa-sparkles me-2"></i>PusPin Library 2026</div>
                    <h1 class="display-3 fw-bold mb-4">Literasi Tanpa <span style="color: var(--cyan-glow);">Batas Fisik</span>.</h1>
                    <p class="lead mb-5 opacity-75">Ekosistem baca digital paling responsif untuk generasi penjelajah ilmu masa kini melalui PusPin.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        @auth
                            <a href="{{ url('/register') }}" class="btn btn-electric btn-modern">Buka Koleksi</a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-electric btn-modern">Mulai Jelajah</a>
                        @endauth
                        <a href="#fitur" class="btn btn-glass btn-modern">Pelajari Fitur</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center d-none d-lg-block" data-aos="zoom-in">
                    <img src="https://illustrations.popsy.co/white/abstract-art-4.svg" alt="PusPin Digital Lib" class="hero-image img-fluid" style="max-height: 500px;">
                </div>
            </div>
        </div>
    </header>

    <section class="stats-section container">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-item">
                    <div class="stat-number counter" data-target="3800">0</div>
                    <p class="text-uppercase fw-bold text-muted small mt-2">Koleksi PusPin</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-item">
                    <div class="stat-number counter" data-target="1500">0</div>
                    <p class="text-uppercase fw-bold text-muted small mt-2">Siswa Terdaftar</p>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="py-5" style="margin-top: 100px;">
        <div class="container py-5">
            <div class="row mb-5 text-center justify-content-center">
                <div class="col-lg-7">
                    <h6 class="text-primary fw-bold text-uppercase mb-3">The Experience</h6>
                    <h2 class="display-5 fw-bold">Pengalaman PusPin yang Interaktif.</h2>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-box"><i class="fas fa-layer-group"></i></div>
                        <h4 class="fw-bold">Rak Pintar</h4>
                        <p class="text-muted">Organisir buku favoritmu secara otomatis di dalam PusPin.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-box"><i class="fas fa-shield-halved"></i></div>
                        <h4 class="fw-bold">Keamanan</h4>
                        <p class="text-muted">Privasi bacaanmu terlindungi sepenuhnya oleh enkripsi PusPin.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="icon-box"><i class="fas fa-gauge-high"></i></div>
                        <h4 class="fw-bold">Cepat</h4>
                        <p class="text-muted">Akses literasi digital PusPin hanya dalam hitungan detik.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="text-center">
        <div class="container">
            <h4 class="text-white mb-4">PusPin<span class="brand-dot">.</span></h4>
            <p class="small opacity-50">&copy; 2026 PusPin Architecture. All Rights Reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1000, once: true });

        const counters = document.querySelectorAll('.counter');
        const startCounters = () => {
            counters.forEach(counter => {
                const animate = () => {
                    const target = +counter.getAttribute('data-target');
                    const count = +counter.innerText;
                    const increment = target / 100;
                    if (count < target) {
                        counter.innerText = Math.ceil(count + increment);
                        setTimeout(animate, 20);
                    } else { counter.innerText = target; }
                }
                animate();
            });
        }

        let started = false;
        window.onscroll = () => {
            if (window.scrollY > 200 && !started) {
                startCounters();
                started = true;
            }
        };
    </script>
</body>
</html>
