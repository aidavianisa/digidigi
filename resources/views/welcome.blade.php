<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>DigiDigi - Solusi Undangan & Kehadiran Digital Premium</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --card-border: rgba(99, 102, 241, 0.08);
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #db2777 100%);
            --accent-purple: #7c3aed;
            --accent-pink: #db2777;
            --accent-blue: #2563eb;
            --text-main: #0f172a;
            --text-muted: #475569;
        }

        html, body {
            overflow-x: hidden;
            width: 100%;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            position: relative;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            color: var(--text-main);
        }

        /* Ambient background glow */
        .ambient-glow {
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.08) 0%, rgba(219, 39, 119, 0.03) 50%, transparent 100%);
            z-index: -1;
            filter: blur(80px);
        }
        .glow-top-right {
            top: -200px;
            right: -100px;
        }
        .glow-bottom-left {
            bottom: -200px;
            left: -100px;
        }

        /* Glassmorphism navbar */
        .navbar-custom {
            background: rgba(248, 250, 252, 0.8);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(15, 23, 42, 0.05);
            padding: 1.25rem 0;
            transition: all 0.3s ease;
        }

        .navbar-brand-gradient {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .nav-link-custom {
            color: var(--text-muted);
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .nav-link-custom:hover, .nav-link-custom.active {
            color: var(--text-main);
        }

        /* Hero Section */
        .hero-section {
            padding: 9rem 0 6rem;
            position: relative;
        }

        .gradient-text {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-size: 200% auto;
            animation: shine 4s linear infinite;
        }

        @keyframes shine {
            to { background-position: 200% center; }
        }

        .btn-gradient {
            background: var(--primary-gradient);
            color: #fff;
            border: none;
            font-weight: 600;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            box-shadow: 0 4px 20px rgba(124, 58, 237, 0.3);
            text-decoration: none;
        }
        .btn-gradient:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(124, 58, 237, 0.5);
            color: #fff;
        }

        .btn-outline-custom {
            background: transparent;
            color: var(--text-main);
            border: 1px solid rgba(15, 23, 42, 0.15);
            font-weight: 600;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .btn-outline-custom:hover {
            background: rgba(15, 23, 42, 0.04);
            border-color: var(--text-main);
            color: var(--text-main);
        }

        /* Product Cards */
        .product-card {
            background: var(--card-bg);
            border: 1px solid rgba(15, 23, 42, 0.06);
            border-radius: 20px;
            padding: 2.5rem 2rem;
            height: 100%;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.02);
            z-index: 1;
        }

        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: var(--primary-gradient);
            opacity: 0;
            z-index: 1;
            transition: opacity 0.4s ease;
            border-radius: 19px;
        }

        .product-card-content {
            position: relative;
            z-index: 2;
            transition: color 0.4s ease;
        }

        .product-card:hover {
            transform: translateY(-10px);
            border-color: transparent;
            box-shadow: 0 20px 40px rgba(124, 58, 237, 0.15);
        }

        .product-card:hover::before {
            opacity: 1;
        }

        .product-card:hover .product-card-content,
        .product-card:hover h3,
        .product-card:hover p,
        .product-card:hover .product-badge {
            color: #ffffff !important;
        }

        .product-icon-wrapper {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            background: rgba(124, 58, 237, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            transition: all 0.3s ease;
            font-size: 1.75rem;
            color: var(--accent-purple);
        }

        .product-card:hover .product-icon-wrapper {
            background: rgba(255, 255, 255, 0.2) !important;
            transform: scale(1.1) rotate(8deg);
            color: #ffffff !important;
        }

        .product-badge {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            background: rgba(124, 58, 237, 0.1);
            color: var(--accent-purple);
            padding: 0.25rem 0.75rem;
            border-radius: 30px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid rgba(124, 58, 237, 0.15);
            transition: all 0.3s ease;
            z-index: 3;
        }

        .product-card:hover .product-badge {
            background: rgba(255, 255, 255, 0.2) !important;
            border-color: rgba(255, 255, 255, 0.3) !important;
        }

        .product-card-arrow {
            position: absolute;
            bottom: 1.5rem;
            right: 1.5rem;
            font-size: 1.5rem;
            color: var(--accent-purple);
            opacity: 0;
            transform: translateX(-10px);
            transition: all 0.3s ease;
            z-index: 2;
        }

        .product-card:hover .product-card-arrow {
            opacity: 1;
            transform: translateX(0);
            color: #ffffff;
        }

        /* Features Section */
        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 2rem;
        }
        .feature-icon {
            font-size: 1.5rem;
            color: var(--accent-pink);
            background: rgba(219, 39, 119, 0.1);
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Footer */
        footer {
            border-top: 1px solid rgba(15, 23, 42, 0.05);
            padding: 4rem 0 2rem;
            background: #f1f5f9;
            color: var(--text-main);
        }
        
        .footer-logo {
            font-weight: 800;
            font-size: 1.5rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }

        /* Animations */
        .fade-in-up {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s cubic-bezier(0.165, 0.84, 0.44, 1) forwards;
        }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive design tweaks */
        @media (max-width: 991.98px) {
            .navbar-custom {
                background: #f8fafc; /* Solid background for mobile menu */
                padding: 0.75rem 0;
            }
            .navbar-collapse {
                margin-top: 1rem;
                padding-bottom: 1rem;
            }
        }

        @media (max-width: 767.98px) {
            .display-3 {
                font-size: 2.25rem !important;
                font-weight: 800;
            }
            .display-5 {
                font-size: 1.85rem !important;
            }
            .hero-section {
                padding: 7rem 0 4rem;
            }
            .product-card {
                padding: 2rem 1.5rem;
            }
        }
    </style>
</head>
<body>

    <!-- Ambient Glow BG -->
    <div class="ambient-glow glow-top-right"></div>
    <div class="ambient-glow glow-bottom-left"></div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top">
        <div class="container">
            <a class="navbar-brand navbar-brand-gradient" href="#">DigiDigi</a>
            <button class="navbar-toggler border-secondary-subtle" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-3 mt-3 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom active" href="#">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#layanan">Layanan</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link nav-link-custom" href="#keunggulan">Keunggulan</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-gradient btn-sm px-4" href="#kontak">Mulai Sekarang</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-75 py-5">
                <div class="col-lg-6 text-center text-lg-start fade-in-up">
                    <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-3 py-2 rounded-pill mb-3">
                        <i class="bi bi-rocket-takeoff-fill text-warning me-2"></i>Laravel 13 Installed Successfully
                    </span>
                    <h1 class="display-3 mb-3">Wujudkan Kehadiran <br class="d-none d-lg-inline"><span class="gradient-text">Digital Premium</span></h1>
                    <p class="lead text-muted mb-4 col-lg-10 ps-0">
                        Platform pembuatan Landing Page profesional, Portofolio CV Digital, Undangan Pernikahan, serta Undangan Ulang Tahun Online dengan desain premium & interaktif.
                    </p>
                    <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3">
                        <a href="#layanan" class="btn btn-gradient">Jelajahi Template</a>
                        <a href="#keunggulan" class="btn btn-outline-custom">Kenapa Kami?</a>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0 text-center fade-in-up delay-2 d-none d-lg-block">
                    <div class="position-relative d-inline-block">
                        <div class="bg-gradient p-1 rounded-4 shadow-lg" style="background: var(--primary-gradient);">
                            <div class="bg-dark rounded-4 p-4 text-start border border-secondary border-opacity-25" style="width: 480px; max-width: 100%;">
                                <div class="d-flex gap-2 mb-3">
                                    <span class="bg-danger rounded-circle d-inline-block" style="width: 12px; height: 12px;"></span>
                                    <span class="bg-warning rounded-circle d-inline-block" style="width: 12px; height: 12px;"></span>
                                    <span class="bg-success rounded-circle d-inline-block" style="width: 12px; height: 12px;"></span>
                                </div>
                                <code class="text-info fs-6">laravel_project_installed.sh</code>
                                <pre class="text-white-50 mt-2 mb-0" style="font-family: monospace; font-size: 0.85rem;">
$ php artisan --version
<span class="text-success">Laravel Framework 13.17.0</span>

$ php artisan route:list
<span class="text-warning">GET|HEAD   / ................. welcome</span>

$ npm run dev
<span class="text-danger">Info: Vite skipped. Utilizing native Bootstrap CDN.</span>

$ status
<span class="text-cyan">Ready to build Landing Pages, CVs, & Invitations!</span>
                                </pre>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Services Section -->
    <section id="layanan" class="py-5 my-5">
        <div class="container">
            <div class="text-center mb-5 fade-in-up">
                <h2 class="display-5 mb-3">Layanan Digital Kreatif Kami</h2>
                <p class="text-muted col-lg-6 mx-auto">Kami menyediakan solusi pembuatan berbagai macam platform digital yang didesain secara estetis dan fungsional.</p>
            </div>
            
            <div class="row g-4">
                <!-- Card 1 -->
                <div class="col-md-6 col-lg-3 fade-in-up delay-1">
                    <a href="/portfolio-olive" class="text-decoration-none text-dark d-block h-100">
                        <div class="product-card">
                            <span class="product-badge">Populer</span>
                            <div class="product-card-content">
                                <div class="product-icon-wrapper">
                                    <i class="bi bi-window-fullscreen"></i>
                                </div>
                                <h3>Landing Page</h3>
                                <p class="text-muted fs-6 mt-3">Desain landing page modern berkecepatan tinggi untuk tingkatkan konversi bisnis dan startup Anda.</p>
                            </div>
                            <div class="product-card-arrow">
                                <i class="bi bi-arrow-right-short"></i>
                            </div>
                        </div>
                    </a>
                </div>
                
                <!-- Card 2 -->
                <div class="col-md-6 col-lg-3 fade-in-up delay-2">
                    <a href="/portfolio-demo" class="text-decoration-none text-dark d-block h-100">
                        <div class="product-card">
                            <div class="product-card-content">
                                <div class="product-icon-wrapper" style="color: var(--accent-pink);">
                                    <i class="bi bi-file-earmark-person"></i>
                                </div>
                                <h3>CV Digital</h3>
                                <p class="text-muted fs-6 mt-3">Portofolio & resume digital interaktif menarik untuk menunjukkan keahlian profesional Anda secara global.</p>
                            </div>
                            <div class="product-card-arrow">
                                <i class="bi bi-arrow-right-short"></i>
                            </div>
                        </div>
                    </a>
                </div>
                
                <!-- Card 3 -->
                <div class="col-md-6 col-lg-3 fade-in-up delay-3">
                    <div class="product-card">
                        <div class="product-card-content">
                            <div class="product-icon-wrapper" style="color: var(--accent-blue);">
                                <i class="bi bi-heart-fill"></i>
                            </div>
                            <h3>Undangan Nikah</h3>
                            <p class="text-muted fs-6 mt-3">Undangan pernikahan online berfitur lengkap (RSVP, Musik, Peta Lokasi, Galeri Foto, & Buku Tamu).</p>
                        </div>
                        <div class="product-card-arrow">
                            <i class="bi bi-arrow-right-short"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Card 4 -->
                <div class="col-md-6 col-lg-3 fade-in-up delay-4">
                    <div class="product-card">
                        <div class="product-card-content">
                            <div class="product-icon-wrapper" style="color: #10b981;">
                                <i class="bi bi-balloon-fill"></i>
                            </div>
                            <h3>Undangan Ultah</h3>
                            <p class="text-muted fs-6 mt-3">Undangan ulang tahun online ceria dengan tema interaktif, sistem RSVP mudah, dan hitung mundur.</p>
                        </div>
                        <div class="product-card-arrow">
                            <i class="bi bi-arrow-right-short"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Us Section -->
    <section id="keunggulan" class="py-5 my-5 bg-secondary bg-opacity-10 border-y border-secondary border-opacity-10">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0 fade-in-up">
                    <h2 class="display-5 mb-4">Kenapa Memilih Layanan <span class="gradient-text">DigiDigi</span>?</h2>
                    <p class="text-muted mb-4">
                        Kami fokus pada pembuatan produk digital yang tidak hanya indah secara visual, tetapi juga dioptimalkan secara teknis untuk kinerja terbaik.
                    </p>
                    <a href="#kontak" class="btn btn-gradient">Konsultasikan Desain</a>
                </div>
                <div class="col-lg-6 offset-lg-1">
                    <div class="row g-4">
                        <div class="col-sm-6 fade-in-up delay-1">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <i class="bi bi-lightning-charge-fill"></i>
                                </div>
                                <div>
                                    <h5>Sangat Cepat</h5>
                                    <p class="text-muted small mb-0">Kode bersih menghasilkan performa loading yang instan di semua perangkat.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 fade-in-up delay-2">
                            <div class="feature-item">
                                <div class="feature-icon" style="color: var(--accent-purple); background: rgba(124, 58, 237, 0.1);">
                                    <i class="bi bi-phone-fill"></i>
                                </div>
                                <div>
                                    <h5>Responsive Layout</h5>
                                    <p class="text-muted small mb-0">Tampilan sempurna di layar HP, tablet, maupun komputer desktop.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 fade-in-up delay-3">
                            <div class="feature-item">
                                <div class="feature-icon" style="color: var(--accent-blue); background: rgba(37, 99, 235, 0.1);">
                                    <i class="bi bi-palette-fill"></i>
                                </div>
                                <div>
                                    <h5>Custom Kustomisasi</h5>
                                    <p class="text-muted small mb-0">Desain template yang dapat dipersonalisasi sesuai kebutuhan unik Anda.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 fade-in-up delay-4">
                            <div class="feature-item">
                                <div class="feature-icon" style="color: #10b981; background: rgba(16, 185, 129, 0.1);">
                                    <i class="bi bi-wallet2"></i>
                                </div>
                                <div>
                                    <h5>Harga Bersahabat</h5>
                                    <p class="text-muted small mb-0">Layanan premium dengan harga ekonomis yang cocok untuk UMKM & perorangan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="kontak">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-lg-5">
                    <a href="#" class="footer-logo mb-3 d-inline-block">DigiDigi</a>
                    <p class="text-muted col-lg-10 mb-4">
                        Penyedia layanan pembuatan landing page, portofolio digital, undangan pernikahan dan ulang tahun online berbasis Laravel 13 & Bootstrap 5.
                    </p>
                    <div class="d-flex gap-3 fs-5">
                        <a href="#" class="text-muted hover:text-dark text-decoration-none"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-muted hover:text-dark text-decoration-none"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-muted hover:text-dark text-decoration-none"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="text-muted hover:text-dark text-decoration-none"><i class="bi bi-github"></i></a>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 offset-lg-1">
                    <h5 class="mb-3 text-dark">Layanan</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="#" class="text-muted text-decoration-none hover:text-dark">Landing Page Bisnis</a></li>
                        <li><a href="#" class="text-muted text-decoration-none hover:text-dark">CV Digital Menarik</a></li>
                        <li><a href="#" class="text-muted text-decoration-none hover:text-dark">Undangan Pernikahan</a></li>
                        <li><a href="#" class="text-muted text-decoration-none hover:text-dark">Undangan Ulang Tahun</a></li>
                    </ul>
                </div>
                <div class="col-md-6 col-lg-3">
                    <h5 class="mb-3 text-dark">Mulai Project</h5>
                    <p class="text-muted small mb-3">Punya rencana membuat platform digital? Hubungi kami sekarang juga.</p>
                    <a href="mailto:hello@digidigi.com" class="btn btn-outline-custom btn-sm w-100">
                        <i class="bi bi-envelope-fill me-2"></i>hello@digidigi.com
                    </a>
                </div>
            </div>
            
            <div class="row pt-4 border-top border-secondary border-opacity-10 align-items-center">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    <p class="text-muted small mb-0">&copy; 2026 DigiDigi. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="text-muted small mb-0">Powered by Laravel v13.17.0 & Bootstrap v5.3.3</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
