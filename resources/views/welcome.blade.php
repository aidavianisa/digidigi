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
            --bg-color: #f7fafc;
            --card-bg: rgba(255, 255, 255, 0.65);
            --card-border: rgba(255, 255, 255, 0.5);
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #db2777 100%);
            --accent-purple: #7c3aed;
            --accent-pink: #db2777;
            --accent-blue: #2563eb;
            --text-main: #090d1f;
            --text-muted: #4e5d78;
            
            /* Float timing offsets */
            --float-time-1: 7s;
            --float-time-2: 9s;
            --float-time-3: 11s;
            --float-time-4: 13s;
        }

        html, body {
            overflow-x: hidden;
            width: 100%;
            scroll-behavior: smooth;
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
            letter-spacing: -0.02em;
        }

        /* --- Ambient Background Glow & Floating Elements --- */
        .ambient-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
            z-index: -2;
        }

        .ambient-glow {
            position: absolute;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.65;
            mix-blend-mode: multiply;
        }

        .glow-top-right {
            width: 700px;
            height: 700px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.12) 0%, rgba(219, 39, 119, 0.05) 50%, transparent 100%);
            top: -250px;
            right: -150px;
            animation: driftGlow1 22s ease-in-out infinite alternate;
        }

        .glow-bottom-left {
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(37, 99, 235, 0.08) 0%, rgba(124, 58, 237, 0.03) 60%, transparent 100%);
            bottom: -200px;
            left: -150px;
            animation: driftGlow2 28s ease-in-out infinite alternate;
        }

        .glow-mid {
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(219, 39, 119, 0.07) 0%, rgba(236, 72, 153, 0.02) 50%, transparent 100%);
            top: 45%;
            left: 30%;
            animation: driftGlow3 25s ease-in-out infinite alternate;
        }

        @keyframes driftGlow1 {
            0% { transform: translate3d(0, 0, 0) scale(1); }
            100% { transform: translate3d(80px, 120px, 0) scale(1.15); }
        }
        @keyframes driftGlow2 {
            0% { transform: translate3d(0, 0, 0) scale(1.1); }
            100% { transform: translate3d(-100px, -60px, 0) scale(0.9); }
        }
        @keyframes driftGlow3 {
            0% { transform: translate3d(0, 0, 0) scale(0.95); }
            100% { transform: translate3d(70px, -50px, 0) scale(1.05); }
        }

        /* Abstract Glassmorphic Floating Objects */
        .float-obj-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }

        .floating-object {
            position: absolute;
            background: rgba(255, 255, 255, 0.35);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.45);
            box-shadow: 0 15px 35px rgba(9, 13, 31, 0.04);
            pointer-events: none;
        }

        .floater-1 {
            width: 70px;
            height: 70px;
            border-radius: 20px;
            top: 18%;
            left: 6%;
            animation: floatObj1 var(--float-time-1) ease-in-out infinite alternate;
        }
        .floater-2 {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            top: 75%;
            right: 8%;
            animation: floatObj2 var(--float-time-2) ease-in-out infinite alternate;
        }
        .floater-3 {
            width: 90px;
            height: 45px;
            border-radius: 40px;
            top: 50%;
            left: 45%;
            animation: floatObj3 var(--float-time-3) ease-in-out infinite alternate;
        }
        .floater-4 {
            width: 55px;
            height: 55px;
            border-radius: 16px;
            top: 85%;
            left: 15%;
            animation: floatObj1 var(--float-time-4) ease-in-out infinite alternate-reverse;
        }

        @keyframes floatObj1 {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(-25px) rotate(45deg); }
        }
        @keyframes floatObj2 {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(20px) rotate(-60deg); }
        }
        @keyframes floatObj3 {
            0% { transform: translateY(0) rotate(0deg); }
            100% { transform: translateY(-18px) rotate(90deg); }
        }

        /* --- Glassmorphism navbar --- */
        .navbar-custom {
            background: rgba(246, 250, 252, 0.65);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(9, 13, 31, 0.04);
            padding: 1.25rem 0;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .navbar-scrolled {
            padding: 0.85rem 0;
            background: rgba(246, 250, 252, 0.85);
            border-bottom-color: rgba(9, 13, 31, 0.08);
            box-shadow: 0 10px 30px rgba(9, 13, 31, 0.03);
        }

        /* Logo Monochrome to Gradient on Hover */
        .navbar-brand-gradient {
            background: none;
            -webkit-text-fill-color: var(--text-main);
            color: var(--text-main);
            font-size: 1.85rem;
            font-weight: 800;
            letter-spacing: -0.8px;
            transition: all 0.4s ease;
        }

        .navbar-brand-gradient:hover {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link-custom {
            color: var(--text-muted);
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .nav-link-custom:hover, .nav-link-custom.active {
            color: var(--text-main);
        }

        /* --- Hero Section --- */
        .hero-section {
            padding: 12rem 0 9rem;
            position: relative;
        }

        .hero-floating-box {
            animation: floatAutoHero 6s ease-in-out infinite alternate;
        }

        @keyframes floatAutoHero {
            0% { transform: translateY(0); }
            100% { transform: translateY(-12px); }
        }

        /* Hero Badge Monochrome to Color on Hero Hover */
        .hero-badge {
            background: rgba(9, 13, 31, 0.04);
            color: var(--text-muted);
            border: 1px solid rgba(9, 13, 31, 0.08);
            transition: all 0.4s ease;
        }
        .hero-badge i {
            color: var(--text-muted);
            transition: color 0.4s ease;
        }
        .hero-section:hover .hero-badge {
            background: rgba(255, 193, 7, 0.08);
            color: #b98600;
            border-color: rgba(255, 193, 7, 0.2);
        }
        .hero-section:hover .hero-badge i {
            color: #ffc107;
        }

        /* Gradient Text Monochrome to Gradient on Section Hover */
        .gradient-text {
            color: var(--text-main);
            background: none;
            -webkit-text-fill-color: var(--text-main);
            transition: all 0.5s ease;
        }

        .hero-section:hover .gradient-text,
        .feature-grid-section:hover .gradient-text,
        .gradient-text:hover {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-size: 200% auto;
            animation: shine 4s linear infinite;
        }

        @keyframes shine {
            to { background-position: 200% center; }
        }

        /* Buttons Monochrome (Black) to Gradient on Hover */
        .btn-gradient {
            background: var(--text-main);
            color: #fff;
            border: none;
            font-weight: 600;
            padding: 0.9rem 2.2rem;
            border-radius: 50px;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 10px 25px rgba(9, 13, 31, 0.08);
            text-decoration: none;
        }
        .btn-gradient:hover {
            background: var(--primary-gradient);
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(124, 58, 237, 0.4);
            color: #fff;
        }

        .btn-outline-custom {
            background: transparent;
            color: var(--text-main);
            border: 1px solid rgba(9, 13, 31, 0.12);
            font-weight: 600;
            padding: 0.9rem 2.2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .btn-outline-custom:hover {
            background: rgba(9, 13, 31, 0.03);
            border-color: var(--text-main);
            color: var(--text-main);
        }

        /* --- Premium Transparent Terminal --- */
        .terminal-container {
            perspective: 1200px;
        }

        .terminal-mockup {
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            padding: 2.25rem;
            text-align: left;
            box-shadow: 0 35px 70px -15px rgba(9, 13, 31, 0.25);
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            transform-style: preserve-3d;
            animation: floatAutoTerminal 8s ease-in-out infinite alternate-reverse;
        }

        .hero-section:hover .terminal-mockup {
            border-color: rgba(124, 58, 237, 0.25);
            box-shadow: 0 35px 70px -15px rgba(9, 13, 31, 0.3), 0 0 60px rgba(124, 58, 237, 0.15);
        }

        @keyframes floatAutoTerminal {
            0% { transform: translateY(0) rotateX(1deg) rotateY(-1deg); }
            100% { transform: translateY(-16px) rotateX(-1deg) rotateY(2deg); }
        }

        /* --- Product Cards & Monochrome Style before hover --- */
        .product-card {
            background: var(--card-bg);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 2.75rem 2.25rem;
            height: 100%;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 35px -10px rgba(9, 13, 31, 0.04), 0 1px 3px rgba(9, 13, 31, 0.02);
            z-index: 1;
        }

        .product-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at top right, rgba(9, 13, 31, 0.02), transparent 70%);
            z-index: 0;
            transition: all 0.5s ease;
        }

        .product-card-content {
            position: relative;
            z-index: 2;
        }

        /* Default Monochrome Icon Wrapper (Black/Grey) */
        .product-icon-wrapper {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            background: rgba(9, 13, 31, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.75rem;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            font-size: 1.85rem;
            color: var(--text-main); /* Black */
        }

        /* Default Monochrome Badge (Black/Grey) */
        .product-badge {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            background: rgba(9, 13, 31, 0.05);
            color: var(--text-muted);
            padding: 0.3rem 0.85rem;
            border-radius: 30px;
            font-size: 0.72rem;
            font-weight: 600;
            border: 1px solid rgba(9, 13, 31, 0.08);
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 3;
        }

        .product-card-arrow {
            position: absolute;
            bottom: 1.75rem;
            right: 2.25rem;
            font-size: 1.65rem;
            color: var(--text-main);
            opacity: 0;
            transform: translateX(-10px);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 2;
        }

        /* Base Hover Transition */
        .product-card:hover {
            transform: translateY(-12px) scale(1.01) translate3d(0, 0, 0);
            background: rgba(255, 255, 255, 0.85);
        }

        /* Specific Hover Transitions - POPPING INTO COLOR */
        
        /* Card 1: Landing Page (Purple Theme) */
        .product-card-landing:hover {
            border-color: rgba(124, 58, 237, 0.22);
            box-shadow: 0 35px 70px -15px rgba(124, 58, 237, 0.12), 0 15px 35px -10px rgba(9, 13, 31, 0.05);
        }
        .product-card-landing:hover::before {
            background: radial-gradient(circle at top right, rgba(124, 58, 237, 0.05), transparent 70%);
        }
        .product-card-landing:hover h3 {
            color: var(--accent-purple);
        }
        .product-card-landing:hover .product-icon-wrapper {
            background: rgba(124, 58, 237, 0.1);
            transform: scale(1.1) rotate(6deg);
            color: var(--accent-purple);
        }
        .product-card-landing:hover .product-badge {
            background: rgba(124, 58, 237, 0.1);
            color: var(--accent-purple);
            border-color: rgba(124, 58, 237, 0.15);
        }
        .product-card-landing:hover .product-card-arrow {
            opacity: 1;
            transform: translateX(0);
            color: var(--accent-purple);
        }

        /* Card 2: CV Digital (Pink Theme) */
        .product-card-cv:hover {
            border-color: rgba(219, 39, 119, 0.22);
            box-shadow: 0 35px 70px -15px rgba(219, 39, 119, 0.12), 0 15px 35px -10px rgba(9, 13, 31, 0.05);
        }
        .product-card-cv:hover::before {
            background: radial-gradient(circle at top right, rgba(219, 39, 119, 0.05), transparent 70%);
        }
        .product-card-cv:hover h3 {
            color: var(--accent-pink);
        }
        .product-card-cv:hover .product-icon-wrapper {
            background: rgba(219, 39, 119, 0.1);
            transform: scale(1.1) rotate(6deg);
            color: var(--accent-pink);
        }
        .product-card-cv:hover .product-badge {
            background: rgba(219, 39, 119, 0.1);
            color: var(--accent-pink);
            border-color: rgba(219, 39, 119, 0.15);
        }
        .product-card-cv:hover .product-card-arrow {
            opacity: 1;
            transform: translateX(0);
            color: var(--accent-pink);
        }

        /* Card 3: Undangan Nikah (Blue Theme) */
        .product-card-nikah:hover {
            border-color: rgba(37, 99, 235, 0.22);
            box-shadow: 0 35px 70px -15px rgba(37, 99, 235, 0.12), 0 15px 35px -10px rgba(9, 13, 31, 0.05);
        }
        .product-card-nikah:hover::before {
            background: radial-gradient(circle at top right, rgba(37, 99, 235, 0.05), transparent 70%);
        }
        .product-card-nikah:hover h3 {
            color: var(--accent-blue);
        }
        .product-card-nikah:hover .product-icon-wrapper {
            background: rgba(37, 99, 235, 0.1);
            transform: scale(1.1) rotate(6deg);
            color: var(--accent-blue);
        }
        .product-card-nikah:hover .product-badge {
            background: rgba(37, 99, 235, 0.1);
            color: var(--accent-blue);
            border-color: rgba(37, 99, 235, 0.15);
        }
        .product-card-nikah:hover .product-card-arrow {
            opacity: 1;
            transform: translateX(0);
            color: var(--accent-blue);
        }

        /* Card 4: Undangan Ultah (Green Theme) */
        .product-card-ultah:hover {
            border-color: rgba(16, 185, 129, 0.22);
            box-shadow: 0 35px 70px -15px rgba(16, 185, 129, 0.12), 0 15px 35px -10px rgba(9, 13, 31, 0.05);
        }
        .product-card-ultah:hover::before {
            background: radial-gradient(circle at top right, rgba(16, 185, 129, 0.05), transparent 70%);
        }
        .product-card-ultah:hover h3 {
            color: #10b981;
        }
        .product-card-ultah:hover .product-icon-wrapper {
            background: rgba(16, 185, 129, 0.1);
            transform: scale(1.1) rotate(6deg);
            color: #10b981;
        }
        .product-card-ultah:hover .product-badge {
            background: rgba(16, 185, 129, 0.1);
            color: #10b981;
            border-color: rgba(16, 185, 129, 0.15);
        }
        .product-card-ultah:hover .product-card-arrow {
            opacity: 1;
            transform: translateX(0);
            color: #10b981;
        }

        /* --- Features Section --- */
        .feature-grid-section {
            padding: 8rem 0;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 1.25rem;
            margin-bottom: 2.25rem;
            background: rgba(255, 255, 255, 0.3);
            border: 1px solid rgba(9, 13, 31, 0.06);
            padding: 1.5rem;
            border-radius: 20px;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Default Monochrome Icon (Black/Grey) */
        .feature-icon {
            font-size: 1.65rem;
            color: var(--text-main);
            background: rgba(9, 13, 31, 0.05);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .feature-item:hover {
            background: rgba(255, 255, 255, 0.7);
            transform: translateY(-5px);
        }

        .feature-item:hover .feature-icon {
            transform: scale(1.1);
        }

        /* Specific Hover Transitions - POPPING INTO COLOR */
        
        /* Item 1: Sangat Cepat (Pink) */
        .feature-item-cepat:hover {
            border-color: rgba(219, 39, 119, 0.2);
            box-shadow: 0 15px 30px rgba(219, 39, 119, 0.05);
        }
        .feature-item-cepat:hover .feature-icon {
            color: var(--accent-pink);
            background: rgba(219, 39, 119, 0.1);
        }

        /* Item 2: Responsive Layout (Purple) */
        .feature-item-layout:hover {
            border-color: rgba(124, 58, 237, 0.2);
            box-shadow: 0 15px 30px rgba(124, 58, 237, 0.05);
        }
        .feature-item-layout:hover .feature-icon {
            color: var(--accent-purple);
            background: rgba(124, 58, 237, 0.1);
        }

        /* Item 3: Custom Kustomisasi (Blue) */
        .feature-item-custom:hover {
            border-color: rgba(37, 99, 235, 0.2);
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.05);
        }
        .feature-item-custom:hover .feature-icon {
            color: var(--accent-blue);
            background: rgba(37, 99, 235, 0.1);
        }

        /* Item 4: Harga Bersahabat (Green) */
        .feature-item-harga:hover {
            border-color: rgba(16, 185, 129, 0.2);
            box-shadow: 0 15px 30px rgba(16, 185, 129, 0.05);
        }
        .feature-item-harga:hover .feature-icon {
            color: #10b981;
            background: rgba(16, 185, 129, 0.1);
        }

        /* --- Footer --- */
        footer {
            border-top: 1px solid rgba(9, 13, 31, 0.05);
            padding: 7rem 0 3rem;
            background: #f1f5f9;
            color: var(--text-main);
            position: relative;
        }
        
        /* Logo monochrome to color on hover */
        .footer-logo {
            font-weight: 800;
            font-size: 1.65rem;
            color: var(--text-main);
            -webkit-text-fill-color: var(--text-main);
            background: none;
            text-decoration: none;
            letter-spacing: -0.8px;
            transition: all 0.4s ease;
        }

        .footer-logo:hover {
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* --- Custom Scroll animations --- */
        .scroll-animate {
            opacity: 0;
            transform: translateY(35px);
            transition: opacity 1.2s cubic-bezier(0.16, 1, 0.3, 1), transform 1.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .scroll-animate.in-view {
            opacity: 1;
            transform: translateY(0);
        }

        .delay-100 { transition-delay: 0.1s; }
        .delay-200 { transition-delay: 0.2s; }
        .delay-300 { transition-delay: 0.3s; }
        .delay-400 { transition-delay: 0.4s; }

        /* Responsive design tweaks */
        @media (max-width: 991.98px) {
            .navbar-custom {
                background: #f6fafc;
                padding: 0.75rem 0;
            }
            .navbar-collapse {
                margin-top: 1rem;
                padding-bottom: 1rem;
            }
            .hero-section {
                padding: 10rem 0 5rem;
            }
            .feature-grid-section {
                padding: 5rem 0;
            }
        }

        @media (max-width: 767.98px) {
            .display-3 {
                font-size: 2.5rem !important;
                font-weight: 800;
            }
            .display-5 {
                font-size: 1.95rem !important;
            }
            .product-card {
                padding: 2.25rem 1.75rem;
            }
            .floating-object {
                display: none; /* Hide shapes on mobile for performance */
            }
        }
    </style>
</head>
<body>

    <!-- Ambient Glow BG -->
    <div class="ambient-container">
        <div class="ambient-glow glow-top-right"></div>
        <div class="ambient-glow glow-bottom-left"></div>
        <div class="ambient-glow glow-mid"></div>
    </div>

    <!-- Decorative Float Objects -->
    <div class="float-obj-container">
        <div class="floating-object floater-1"></div>
        <div class="floating-object floater-2"></div>
        <div class="floating-object floater-3"></div>
        <div class="floating-object floater-4"></div>
    </div>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top" id="mainNav">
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
                <div class="col-lg-6 text-center text-lg-start hero-floating-box parallax-layer-medium">
                    <span class="badge hero-badge px-3 py-2 rounded-pill mb-3 hero-animate">
                        <i class="bi bi-rocket-takeoff-fill me-2"></i>Laravel 13 Installed Successfully
                    </span>
                    <h1 class="display-3 mb-3 hero-animate">Wujudkan Kehadiran <br class="d-none d-lg-inline"><span class="gradient-text">Digital Premium</span></h1>
                    <p class="lead text-muted mb-4 col-lg-10 ps-0 hero-animate">
                        Platform pembuatan Landing Page profesional, Portofolio CV Digital, Undangan Pernikahan, serta Undangan Ulang Tahun Online dengan desain premium & interaktif.
                    </p>
                    <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3 hero-animate">
                        <a href="#layanan" class="btn btn-gradient">Jelajahi Template</a>
                        <a href="#keunggulan" class="btn btn-outline-custom">Kenapa Kami?</a>
                    </div>
                </div>
                <div class="col-lg-6 mt-5 mt-lg-0 text-center d-none d-lg-block terminal-container parallax-layer-light">
                    <div class="position-relative d-inline-block terminal-mockup terminal-mockup-tilt">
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
    </header>

    <!-- Services Section -->
    <section id="layanan" class="py-5 my-5">
        <div class="container">
            <div class="text-center mb-5 scroll-animate">
                <h2 class="display-5 mb-3">Layanan Digital Kreatif Kami</h2>
                <p class="text-muted col-lg-6 mx-auto">Kami menyediakan solusi pembuatan berbagai macam platform digital yang didesain secara estetis dan fungsional.</p>
            </div>
            
            <div class="row g-4">
                <!-- Card 1 -->
                <div class="col-md-6 col-lg-3 scroll-animate delay-100">
                    <a href="/portfolio-olive" class="text-decoration-none text-dark d-block h-100">
                        <div class="product-card product-card-landing">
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
                <div class="col-md-6 col-lg-3 scroll-animate delay-200">
                    <a href="/portfolio-demo" class="text-decoration-none text-dark d-block h-100">
                        <div class="product-card product-card-cv">
                            <div class="product-card-content">
                                <div class="product-icon-wrapper">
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
                <div class="col-md-6 col-lg-3 scroll-animate delay-300">
                    <a href="/undangan-nikah" class="text-decoration-none text-dark d-block h-100">
                        <div class="product-card product-card-nikah">
                            <div class="product-card-content">
                                <div class="product-icon-wrapper">
                                    <i class="bi bi-heart-fill"></i>
                                </div>
                                <h3>Undangan Nikah</h3>
                                <p class="text-muted fs-6 mt-3">Undangan pernikahan online berfitur lengkap (RSVP, Musik, Peta Lokasi, Galeri Foto, & Buku Tamu).</p>
                            </div>
                            <div class="product-card-arrow">
                                <i class="bi bi-arrow-right-short"></i>
                            </div>
                        </div>
                    </a>
                </div>
                
                <!-- Card 4 -->
                <div class="col-md-6 col-lg-3 scroll-animate delay-400">
                    <div class="product-card product-card-ultah">
                        <div class="product-card-content">
                            <div class="product-icon-wrapper">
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
    <section id="keunggulan" class="feature-grid-section bg-secondary bg-opacity-10 border-y border-secondary border-opacity-10">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5 mb-5 mb-lg-0 scroll-animate">
                    <h2 class="display-5 mb-4">Kenapa Memilih Layanan <span class="gradient-text">DigiDigi</span>?</h2>
                    <p class="text-muted mb-4">
                        Kami fokus pada pembuatan produk digital yang tidak hanya indah secara visual, tetapi juga dioptimalkan secara teknis untuk kinerja terbaik.
                    </p>
                    <a href="#kontak" class="btn btn-gradient">Konsultasikan Desain</a>
                </div>
                <div class="col-lg-6 offset-lg-1">
                    <div class="row g-4">
                        <div class="col-sm-6 scroll-animate delay-100">
                            <div class="feature-item feature-item-cepat">
                                <div class="feature-icon">
                                    <i class="bi bi-lightning-charge-fill"></i>
                                </div>
                                <div>
                                    <h5>Sangat Cepat</h5>
                                    <p class="text-muted small mb-0">Kode bersih menghasilkan performa loading yang instan di semua perangkat.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 scroll-animate delay-200">
                            <div class="feature-item feature-item-layout">
                                <div class="feature-icon">
                                    <i class="bi bi-phone-fill"></i>
                                </div>
                                <div>
                                    <h5>Responsive Layout</h5>
                                    <p class="text-muted small mb-0">Tampilan sempurna di layar HP, tablet, maupun komputer desktop.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 scroll-animate delay-300">
                            <div class="feature-item feature-item-custom">
                                <div class="feature-icon">
                                    <i class="bi bi-palette-fill"></i>
                                </div>
                                <div>
                                    <h5>Custom Kustomisasi</h5>
                                    <p class="text-muted small mb-0">Desain template yang dapat dipersonalisasi sesuai kebutuhan unik Anda.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 scroll-animate delay-400">
                            <div class="feature-item feature-item-harga">
                                <div class="feature-icon">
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
                <div class="col-lg-5 scroll-animate">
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
                <div class="col-md-4 col-lg-3 offset-lg-1 scroll-animate delay-100">
                    <h5 class="mb-3 text-dark">Layanan</h5>
                    <ul class="list-unstyled d-flex flex-column gap-2">
                        <li><a href="#" class="text-muted text-decoration-none hover:text-dark">Landing Page Bisnis</a></li>
                        <li><a href="#" class="text-muted text-decoration-none hover:text-dark">CV Digital Menarik</a></li>
                        <li><a href="#" class="text-muted text-decoration-none hover:text-dark">Undangan Pernikahan</a></li>
                        <li><a href="#" class="text-muted text-decoration-none hover:text-dark">Undangan Ulang Tahun</a></li>
                    </ul>
                </div>
                <div class="col-md-6 col-lg-3 scroll-animate delay-200">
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

    <!-- GSAP for Smooth Parallax & Floating Interaction -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Navbar scroll styling
            window.addEventListener('scroll', () => {
                const nav = document.getElementById('mainNav');
                if (window.scrollY > 40) {
                    nav.classList.add('navbar-scrolled');
                } else {
                    nav.classList.remove('navbar-scrolled');
                }
            });

            // Hero Mousemove Parallax & 3D Tilt Effect
            const hero = document.querySelector('.hero-section');
            if (hero) {
                hero.addEventListener('mousemove', (e) => {
                    const { clientX, clientY } = e;
                    const rect = hero.getBoundingClientRect();
                    
                    // Coordinates relative to center of the Hero section, range [-1, 1]
                    const x = (clientX - rect.left - rect.width / 2) / (rect.width / 2);
                    const y = (clientY - rect.top - rect.height / 2) / (rect.height / 2);

                    // Move text elements in opposite direction
                    gsap.to('.parallax-layer-medium', {
                        x: x * -25,
                        y: y * -25,
                        duration: 0.8,
                        ease: 'power2.out',
                        overwrite: 'auto'
                    });

                    // Move terminal wrapper in opposite direction (slower/faster for depth)
                    gsap.to('.parallax-layer-light', {
                        x: x * 15,
                        y: y * 15,
                        duration: 0.8,
                        ease: 'power2.out',
                        overwrite: 'auto'
                    });

                    // Interactive 3D Tilt for terminal mockup
                    gsap.to('.terminal-mockup-tilt', {
                        rotateX: y * -8,
                        rotateY: x * 8,
                        z: 15,
                        duration: 0.8,
                        ease: 'power2.out',
                        overwrite: 'auto'
                    });
                });

                // Reset position smoothly when mouse leaves
                hero.addEventListener('mouseleave', () => {
                    gsap.to(['.parallax-layer-medium', '.parallax-layer-light'], {
                        x: 0,
                        y: 0,
                        duration: 1.2,
                        ease: 'power3.out'
                    });
                    gsap.to('.terminal-mockup-tilt', {
                        rotateX: 0,
                        rotateY: 0,
                        z: 0,
                        duration: 1.2,
                        ease: 'power3.out'
                    });
                });
            }

            // Soft entry animation for Hero elements
            gsap.from('.hero-animate', {
                y: 30,
                opacity: 0,
                duration: 1,
                stagger: 0.12,
                ease: 'power3.out'
            });

            // Smooth Scroll Entrance Animation Observer (scroll-animate class)
            const observerOptions = {
                threshold: 0.12,
                rootMargin: '0px 0px -40px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('in-view');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.scroll-animate').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
</body>
</html>
