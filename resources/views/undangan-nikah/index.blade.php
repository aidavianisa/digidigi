<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Undangan Pernikahan - Sabila & Hafidz</title>
    
    <!-- Google Fonts (Optimized: requested only essential weights to speed up load time) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Cormorant+Garamond:wght@400;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --bg-ivory: #faf8f5;
            --text-dark: #2c2a29;
            --text-muted: #6e6a68;
            --accent-gold: #c5a880;
            --accent-gold-light: #e8ded1;
            --card-shadow: 0 15px 35px rgba(44, 42, 41, 0.05);
            --card-shadow-hover: 0 25px 50px rgba(44, 42, 41, 0.15);
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-ivory);
            color: var(--text-dark);
            overflow-x: hidden;
            position: relative;
        }

        h1, h2, h3, h4, h5 {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        p {
            line-height: 1.6;
        }

        /* --- Ambient Falling Flower Petals --- */
        .ambient-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            pointer-events: none;
            z-index: -1;
            overflow: hidden;
        }

        /* Falling & swaying floral petals */
        .petal {
            position: absolute;
            background: linear-gradient(135deg, #e8ded1 0%, #c5a880 100%);
            border-radius: 150% 0 150% 150%;
            opacity: 0;
            pointer-events: none;
            z-index: 1;
            transform-origin: left top;
            animation: fadePetal 18s linear infinite;
        }

        @keyframes fadePetal {
            0% {
                transform: translateY(-10vh) translateX(0) rotate(0deg) rotateY(0deg) scale(0.6);
                opacity: 0;
            }
            10% { opacity: 0.7; }
            90% { opacity: 0.7; }
            100% {
                transform: translateY(105vh) translateX(150px) rotate(540deg) rotateY(360deg) scale(1);
                opacity: 0;
            }
        }

        /* --- Music Controller --- */
        .music-controller {
            position: fixed;
            bottom: 6.5rem;
            right: 1.5rem;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(197, 168, 128, 0.3);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .music-controller.playing i {
            animation: spin 3s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* --- Cover/Hero Section (Overlay) --- */
        #cover-section {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-color: var(--bg-ivory);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            transition: transform 1.2s cubic-bezier(0.85, 0, 0.15, 1);
            overflow: hidden;
        }

        #cover-section.unlocked {
            transform: translateY(-100vh);
        }

        .cover-title-label {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.15rem;
            text-transform: uppercase;
            letter-spacing: 0.25em;
            color: var(--accent-gold);
            margin-bottom: 1.5rem;
        }

        .cover-names {
            font-family: 'Alex Brush', cursive;
            font-size: 4rem;
            margin-bottom: 2rem;
            color: var(--text-dark);
            transition: font-size 0.3s ease;
        }

        /* 3-Column Photo Grid on Cover */
        .cover-photo-grid {
            width: 280px;
            height: 250px;
            display: flex;
            gap: 12px;
            margin-bottom: 2.5rem;
            transition: all 0.3s ease;
        }

        .cover-photo-col {
            flex: 1;
            border-radius: 60px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 10px 25px rgba(44, 42, 41, 0.08);
            transition: transform 0.3s ease;
        }

        .cover-photo-col img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: sepia(0.1) brightness(0.95);
        }

        .cover-date-overlay {
            position: absolute;
            bottom: 1.5rem;
            left: 0;
            width: 100%;
            text-align: center;
            font-family: 'Cormorant Garamond', serif;
            font-size: 2rem;
            font-weight: 700;
            color: #ffffff;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
            z-index: 2;
        }

        .cover-photo-col::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.4) 0%, transparent 60%);
            z-index: 1;
        }

        .btn-open-invitation {
            background-color: var(--text-dark);
            color: var(--bg-ivory);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            border: none;
            padding: 1rem 2.2rem;
            border-radius: 50px;
            box-shadow: 0 8px 20px rgba(44, 42, 41, 0.15);
            transition: all 0.3s ease;
        }

        .btn-open-invitation:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(44, 42, 41, 0.25);
            background-color: var(--accent-gold);
        }

        /* --- Main Content Section --- */
        #main-content {
            opacity: 0;
            transition: opacity 1.5s ease;
            width: 100%;
            margin: 0 auto;
            padding-bottom: 7rem;
            background: #ffffff;
            min-height: 100vh;
        }

        #main-content.visible {
            opacity: 1;
        }

        .section-padding {
            padding: 6rem 0;
            text-align: center;
        }

        .section-title {
            font-size: 2.5rem;
            color: var(--text-dark);
            margin-bottom: 2.5rem;
            position: relative;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 50px;
            height: 1px;
            background-color: var(--accent-gold);
            margin: 0.85rem auto 0;
        }

        /* --- Content Cards with Bobbing Animation & Glow Outline --- */
        .content-card {
            background: #ffffff;
            border-radius: 30px;
            padding: 2.75rem 2rem;
            border: 1px solid rgba(197, 168, 128, 0.18);
            box-shadow: var(--card-shadow);
            transition: all 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            transform-style: preserve-3d;
            overflow: hidden;
            height: 100%;
        }

        /* Gold gradient outline trace on card hover */
        .content-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border-radius: 30px;
            border: 2px solid transparent;
            background: linear-gradient(135deg, #c5a880, #e8ded1, #c5a880) border-box;
            -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: destination-out;
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.6s ease;
            pointer-events: none;
        }

        .content-card:hover {
            box-shadow: var(--card-shadow-hover);
            transform: translateY(-12px) scale(1.02);
            border-color: transparent;
        }

        .content-card:hover::after {
            opacity: 1;
        }

        /* Konstan Floating Bobbing Animation */
        .floating-card-1 {
            animation: bobCard 5s ease-in-out infinite alternate;
        }
        .floating-card-2 {
            animation: bobCard 6s ease-in-out infinite alternate -1.5s;
        }
        .floating-card-3 {
            animation: bobCard 5.5s ease-in-out infinite alternate -3s;
        }

        @keyframes bobCard {
            0% { transform: translateY(0px); }
            100% { transform: translateY(-8px); }
        }

        /* --- Scroll Entrance Animations --- */
        .scroll-reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 1.2s cubic-bezier(0.16, 1, 0.3, 1), transform 1.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .scroll-reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* --- Header / Intro --- */
        .save-the-date-heading {
            font-family: 'Alex Brush', cursive;
            font-size: 3rem;
            color: var(--accent-gold);
            margin-bottom: 1rem;
        }

        .main-names {
            font-family: 'Cormorant Garamond', serif;
            font-size: 3.5rem;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 1.5rem;
        }

        .countdown-container {
            display: flex;
            justify-content: center;
            gap: 16px;
            margin-top: 2.5rem;
        }

        .countdown-item {
            background: var(--accent-gold-light);
            width: 75px;
            height: 75px;
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            box-shadow: 0 4px 12px rgba(197, 168, 128, 0.12);
            transition: transform 0.3s ease;
            animation: pulseBox 3s ease-in-out infinite alternate;
        }

        .countdown-item:nth-child(even) {
            animation-delay: -1.5s;
        }

        @keyframes pulseBox {
            0% { transform: scale(1); }
            100% { transform: scale(1.05); }
        }

        .countdown-val {
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--text-dark);
            line-height: 1.1;
        }

        .countdown-label {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
        }

        /* --- Mempelai Profiles --- */
        .profile-img-frame {
            width: 150px;
            height: 190px;
            border-radius: 75px;
            overflow: hidden;
            margin: 0 auto 1.75rem;
            border: 2px solid var(--accent-gold-light);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            transition: transform 0.5s ease;
        }

        .content-card:hover .profile-img-frame {
            transform: scale(1.05) translateY(-5px);
        }

        .profile-img-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .mempelai-name {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .parent-info {
            font-size: 0.9rem;
            color: var(--text-muted);
            font-style: italic;
        }

        .ampersand-divider {
            font-family: 'Alex Brush', cursive;
            font-size: 3.5rem;
            color: var(--accent-gold);
            margin: 0;
        }

        /* --- Event details --- */
        .event-time {
            font-size: 1.55rem;
            font-weight: 600;
            color: var(--accent-gold);
            margin: 1rem 0 0.5rem;
        }

        .event-address {
            font-size: 0.92rem;
            color: var(--text-muted);
            margin-bottom: 1.75rem;
        }

        .btn-map {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: transparent;
            color: var(--text-dark);
            border: 1px solid var(--accent-gold);
            font-size: 0.78rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-weight: 600;
            padding: 0.75rem 1.75rem;
            border-radius: 30px;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .btn-map:hover {
            background-color: var(--accent-gold-light);
            border-color: var(--accent-gold);
            color: var(--text-dark);
        }

        /* Beating Heart Icon */
        .bi-heart-fill {
            display: inline-block;
            animation: heartbeat 1.3s infinite;
            color: var(--accent-pink);
        }

        @keyframes heartbeat {
            0% { transform: scale(1); }
            14% { transform: scale(1.25); }
            28% { transform: scale(1); }
            42% { transform: scale(1.25); }
            70% { transform: scale(1); }
        }

        /* Mini Calendar */
        .calendar-wrapper {
            margin: 0 auto;
            max-width: 320px;
            background: #ffffff;
            border: 1px solid rgba(197, 168, 128, 0.15);
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.01);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .calendar-month {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.35rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            margin-bottom: 1.25rem;
            color: var(--text-dark);
        }

        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 10px;
            font-size: 0.85rem;
        }

        .cal-day-name {
            font-weight: 600;
            color: var(--accent-gold);
            text-transform: uppercase;
            font-size: 0.72rem;
        }

        .cal-date {
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            border-radius: 50%;
            color: var(--text-muted);
            transition: all 0.3s ease;
        }

        .cal-date.active-wedding {
            background-color: var(--accent-gold);
            color: #ffffff;
            font-weight: 700;
            position: relative;
            box-shadow: 0 4px 10px rgba(197, 168, 128, 0.4);
            animation: heartbeat 1.5s infinite;
        }

        .cal-date.active-wedding::after {
            content: '♥';
            position: absolute;
            font-size: 0.65rem;
            bottom: -6px;
            color: var(--accent-gold);
            text-shadow: 0 0 2px #fff;
        }

        /* Dress Code colors */
        .dresscode-palette {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 1.75rem;
        }

        .dresscode-circle {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.08), 0 2px 8px rgba(0,0,0,0.03);
            position: relative;
            transition: transform 0.3s ease;
        }

        .dresscode-circle:hover {
            transform: scale(1.2);
        }

        .dresscode-circle::after {
            content: '';
            position: absolute;
            top: -3px;
            left: -3px;
            right: -3px;
            bottom: -3px;
            border-radius: 50%;
            border: 1px solid rgba(197, 168, 128, 0.15);
        }

        /* --- Story / Timeline --- */
        .timeline {
            position: relative;
            padding-left: 2.5rem;
            margin: 2rem 0;
            text-align: left;
        }

        .timeline::after {
            content: '';
            position: absolute;
            top: 0;
            left: 5px;
            width: 1px;
            height: 100%;
            background-color: var(--accent-gold-light);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 2.5rem;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -37px;
            top: 6px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background-color: var(--accent-gold);
            border: 2px solid #ffffff;
            z-index: 2;
            box-shadow: 0 0 0 4px var(--accent-gold-light);
        }

        .timeline-year {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.65rem;
            font-weight: 700;
            color: var(--accent-gold);
            margin-bottom: 0.25rem;
            line-height: 1.1;
        }

        .timeline-desc {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        /* --- Gift / Tanda Kasih --- */
        .bank-card {
            background: #ffffff;
            border-radius: 24px;
            padding: 1.75rem;
            border: 1px solid rgba(197, 168, 128, 0.15);
            margin-bottom: 1.25rem;
            text-align: center;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .bank-card:hover {
            border-color: var(--accent-gold);
            transform: translateY(-5px);
            box-shadow: var(--card-shadow);
        }

        .bank-name {
            font-family: 'Cormorant Garamond', serif;
            font-weight: 700;
            font-size: 1.55rem;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }

        .bank-number {
            font-family: monospace;
            font-size: 1.25rem;
            letter-spacing: 0.05em;
            color: var(--text-dark);
            margin: 0.75rem 0;
        }

        .bank-holder {
            font-size: 0.82rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .btn-copy {
            background-color: var(--accent-gold-light);
            border: none;
            color: var(--text-dark);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.55rem 1.25rem;
            border-radius: 20px;
            margin-top: 1rem;
            transition: all 0.2s ease;
            width: fit-content;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-copy:hover {
            background-color: var(--accent-gold);
            color: #ffffff;
            transform: scale(1.05);
        }

        /* Toast notification for copy */
        .copy-toast {
            position: fixed;
            bottom: 6.5rem;
            left: 50%;
            transform: translateX(-50%) translateY(30px);
            background: rgba(44, 42, 41, 0.9);
            color: #ffffff;
            padding: 0.6rem 1.5rem;
            border-radius: 30px;
            font-size: 0.78rem;
            z-index: 10000;
            opacity: 0;
            pointer-events: none;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .copy-toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        /* --- RSVP Form --- */
        .rsvp-form label {
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
            display: block;
            text-align: left;
            font-weight: 600;
        }

        .rsvp-form input, .rsvp-form select, .rsvp-form textarea {
            border: 1px solid rgba(197, 168, 128, 0.3);
            border-radius: 14px;
            padding: 0.85rem;
            font-size: 0.92rem;
            background-color: var(--bg-ivory);
            width: 100%;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
        }

        .rsvp-form input:focus, .rsvp-form select:focus, .rsvp-form textarea:focus {
            outline: none;
            border-color: var(--accent-gold);
            box-shadow: 0 0 10px rgba(197, 168, 128, 0.15);
            background-color: #ffffff;
        }

        .btn-rsvp-submit {
            width: 100%;
            background-color: var(--text-dark);
            color: var(--bg-ivory);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            border: none;
            padding: 1rem;
            border-radius: 14px;
            transition: all 0.3s ease;
        }

        .btn-rsvp-submit:hover {
            background-color: var(--accent-gold);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(197, 168, 128, 0.25);
        }

        /* --- Bottom Navigation --- */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100%;
            max-width: 500px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-top: 1px solid rgba(197, 168, 128, 0.15);
            display: flex;
            justify-content: space-around;
            padding: 0.65rem 0;
            box-shadow: 0 -5px 25px rgba(0, 0, 0, 0.03);
            z-index: 998;
            border-radius: 20px 20px 0 0;
        }

        .bottom-nav-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-decoration: none;
            color: var(--text-muted);
            font-size: 0.62rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: color 0.3s ease;
        }

        .bottom-nav-link i {
            font-size: 1.15rem;
            margin-bottom: 2px;
            transition: transform 0.3s ease;
        }

        .bottom-nav-link:hover i, .bottom-nav-link.active i {
            transform: scale(1.15);
        }

        .bottom-nav-link.active, .bottom-nav-link:hover {
            color: var(--accent-gold);
        }

        /* --- Responsive / Multi-device Styles --- */
        @media (min-width: 768px) {
            .cover-photo-grid {
                width: 420px;
                height: 380px;
                gap: 20px;
            }
            .cover-names {
                font-size: 5.5rem;
            }
            .cover-title-label {
                font-size: 1.35rem;
            }
            .main-names {
                font-size: 5rem;
            }
            .save-the-date-heading {
                font-size: 4rem;
            }
            .section-padding {
                padding: 8rem 0;
            }
            .ampersand-divider {
                transform: rotate(0);
                margin: 0;
            }
            .ampersand-col {
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100%;
            }
        }

        /* --- Custom CSS for Parallax and floating card offsets --- */
        .tilt-card {
            transition: transform 0.1s ease-out;
            will-change: transform;
        }
    </style>
</head>
<body>

    <!-- Ambient Floating Background (Sakura/Floral falling petals) -->
    <div class="ambient-bg" id="ambient-container">
        <!-- Floating circular elements created dynamically in JS -->
    </div>

    <!-- Background Music Player (Preload set to none to speed up initial page load) -->
    <audio id="wedding-music" loop preload="none">
        <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
    </audio>

    <!-- Music Control Floating Button -->
    <div class="music-controller" id="musicBtn">
        <i class="bi bi-disc fs-5 text-dark"></i>
    </div>

    <!-- Cover / Hero Overlay -->
    <section id="cover-section">
        <span class="cover-title-label">The Wedding of</span>
        <h1 class="cover-names">Sabila & Hafidz</h1>
        
        <!-- 3-Column Photo Grid with date overlay (Optimized Unsplash image requests with lower quality/width for instant loading) -->
        <div class="cover-photo-grid">
            <div class="cover-photo-col">
                <img src="https://images.unsplash.com/photo-1519225495810-7517c319b53b?q=40&w=200&auto=format&fit=crop" alt="Wedding Detail">
                <div class="cover-date-overlay">20</div>
            </div>
            <div class="cover-photo-col" style="transform: translateY(-15px);">
                <img src="https://images.unsplash.com/photo-1519741497674-611481863552?q=40&w=200&auto=format&fit=crop" alt="Wedding Field">
                <div class="cover-date-overlay">10</div>
            </div>
            <div class="cover-photo-col">
                <img src="https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?q=40&w=200&auto=format&fit=crop" alt="Wedding Embrace">
                <div class="cover-date-overlay">26</div>
            </div>
        </div>

        <p class="text-muted small mb-4 text-uppercase tracking-wider">Minggu, 20 Oktober 2026</p>
        <button class="btn-open-invitation" id="openBtn">
            <i class="bi bi-envelope-open me-2"></i>Buka Undangan
        </button>
    </section>

    <!-- Main Invitation Content Container -->
    <div id="main-content">
        
        <!-- Intro Section -->
        <section class="section-padding text-center" id="home">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-10 col-lg-8 scroll-reveal">
                        <div class="save-the-date-heading">Save The Date</div>
                        <div class="main-names">Sabila & Hafidz</div>
                        <p class="text-muted px-4 fs-5 mb-4">
                            Tuhan membuat segala sesuatu indah pada waktunya. Kami dengan hormat mengundang Anda untuk merayakan ikatan suci pernikahan kami.
                        </p>
                    </div>
                </div>

                <!-- Countdown Timer -->
                <div class="row justify-content-center scroll-reveal delay-100">
                    <div class="col-12">
                        <div class="countdown-container">
                            <div class="countdown-item">
                                <span class="countdown-val" id="days">00</span>
                                <span class="countdown-label">Hari</span>
                            </div>
                            <div class="countdown-item">
                                <span class="countdown-val" id="hours">00</span>
                                <span class="countdown-label">Jam</span>
                            </div>
                            <div class="countdown-item">
                                <span class="countdown-val" id="mins">00</span>
                                <span class="countdown-label">Menit</span>
                            </div>
                            <div class="countdown-item">
                                <span class="countdown-val" id="secs">00</span>
                                <span class="countdown-label">Detik</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Profile Section -->
        <section class="section-padding bg-light bg-opacity-40" id="mempelai">
            <div class="container">
                <div class="row justify-content-center scroll-reveal mb-5">
                    <div class="col-md-10 col-lg-8">
                        <h2 class="section-title">Mempelai</h2>
                        <p class="text-muted small">Dengan memohon rahmat Allah SWT, kami bermaksud menyelenggarakan pernikahan:</p>
                    </div>
                </div>

                <div class="row g-4 justify-content-center align-items-center">
                    <!-- Bride Profile Card (Optimized Unsplash Image) -->
                    <div class="col-md-5 scroll-reveal">
                        <div class="content-card tilt-card floating-card-1">
                            <div class="profile-img-frame">
                                <img src="https://images.unsplash.com/photo-1549417229-aa67d3263c09?q=40&w=200&auto=format&fit=crop" alt="Sabila Lucia Maharani">
                            </div>
                            <h3 class="mempelai-name">Sabila Lucia Maharani</h3>
                            <p class="text-muted fs-6 mb-3">Sabila / Lucia</p>
                            <p class="parent-info">
                                Putri dari Bapak Ahmad Maharani<br>dan Ibu Siti Aminah
                            </p>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="col-md-2 text-center ampersand-col scroll-reveal">
                        <div class="ampersand-divider">&</div>
                    </div>

                    <!-- Groom Profile Card (Optimized Unsplash Image) -->
                    <div class="col-md-5 scroll-reveal">
                        <div class="content-card tilt-card floating-card-2">
                            <div class="profile-img-frame">
                                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=40&w=200&auto=format&fit=crop" alt="Hafidz Nathanael Pratama">
                            </div>
                            <h3 class="mempelai-name">Hafidz Nathanael Pratama</h3>
                            <p class="text-muted fs-6 mb-3">Hafidz</p>
                            <p class="parent-info">
                                Putra dari Bapak Bambang Pratama<br>dan Ibu Dewi Kartika
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Acara / Event Details Section -->
        <section class="section-padding" id="acara">
            <div class="container">
                <div class="row justify-content-center scroll-reveal mb-5">
                    <div class="col-md-10 col-lg-8">
                        <h2 class="section-title">Acara Pernikahan</h2>
                        <p class="text-muted small">Dengan kebahagiaan mendalam, rangkaian acara suci kami akan diselenggarakan pada:</p>
                    </div>
                </div>

                <div class="row g-4 justify-content-center">
                    <!-- Akad Nikah Card -->
                    <div class="col-md-6 col-lg-5 scroll-reveal">
                        <div class="content-card tilt-card floating-card-3">
                            <div class="fs-4 mb-2 text-warning"><i class="bi bi-journal-bookmark-fill text-warning"></i></div>
                            <h3>Akad Nikah</h3>
                            <div class="event-time">08.00 WIB - Selesai</div>
                            <p class="mb-1 fw-semibold">Gedung Serbaguna Bahagia</p>
                            <p class="event-address">Jl. Bahagia Selalu No. 45, Surabaya</p>
                            <a href="https://maps.google.com" target="_blank" class="btn-map">
                                <i class="bi bi-geo-alt-fill"></i> Lihat Lokasi
                            </a>
                        </div>
                    </div>

                    <!-- Resepsi Card -->
                    <div class="col-md-6 col-lg-5 scroll-reveal">
                        <div class="content-card tilt-card floating-card-1">
                            <div class="fs-4 mb-2"><i class="bi bi-heart-fill text-danger"></i></div>
                            <h3>Resepsi Pernikahan</h3>
                            <div class="event-time">11.00 - 14.00 WIB</div>
                            <p class="mb-1 fw-semibold">Gedung Serbaguna Bahagia</p>
                            <p class="event-address">Jl. Bahagia Selalu No. 45, Surabaya</p>
                            <a href="https://maps.google.com" target="_blank" class="btn-map">
                                <i class="bi bi-geo-alt-fill"></i> Lihat Lokasi
                            </a>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mt-4 justify-content-center align-items-stretch">
                    <!-- Custom Mini Calendar -->
                    <div class="col-md-6 col-lg-5 scroll-reveal">
                        <div class="calendar-wrapper">
                            <div class="calendar-month">Oktober 2026</div>
                            <div class="calendar-grid">
                                <!-- Days of Week -->
                                <span class="cal-day-name">Sen</span>
                                <span class="cal-day-name">Sel</span>
                                <span class="cal-day-name">Rab</span>
                                <span class="cal-day-name">Kam</span>
                                <span class="cal-day-name">Jum</span>
                                <span class="cal-day-name">Sab</span>
                                <span class="cal-day-name">Min</span>
                                
                                <!-- Calendar Dates Grid -->
                                <span class="cal-date empty"></span>
                                <span class="cal-date empty"></span>
                                <span class="cal-date empty"></span>
                                <span class="cal-date">1</span>
                                <span class="cal-date">2</span>
                                <span class="cal-date">3</span>
                                <span class="cal-date text-danger">4</span> <!-- Sunday -->
                                
                                <span class="cal-date">5</span>
                                <span class="cal-date">6</span>
                                <span class="cal-date">7</span>
                                <span class="cal-date">8</span>
                                <span class="cal-date">9</span>
                                <span class="cal-date">10</span>
                                <span class="cal-date text-danger">11</span> <!-- Sunday -->
                                
                                <span class="cal-date">12</span>
                                <span class="cal-date">13</span>
                                <span class="cal-date">14</span>
                                <span class="cal-date">15</span>
                                <span class="cal-date">16</span>
                                <span class="cal-date">17</span>
                                <span class="cal-date text-danger">18</span> <!-- Sunday -->
                                
                                <span class="cal-date">19</span>
                                <!-- Highlighted Wedding Date (20) -->
                                <span class="cal-date active-wedding">20</span>
                                <span class="cal-date">21</span>
                                <span class="cal-date">22</span>
                                <span class="cal-date">23</span>
                                <span class="cal-date">24</span>
                                <span class="cal-date text-danger">25</span> <!-- Sunday -->
                                
                                <span class="cal-date">26</span>
                                <span class="cal-date">27</span>
                                <span class="cal-date">28</span>
                                <span class="cal-date">29</span>
                                <span class="cal-date">30</span>
                                <span class="cal-date">31</span>
                                <span class="cal-date empty"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Dress Code (Aesthetic earth tone palettes) -->
                    <div class="col-md-6 col-lg-5 scroll-reveal">
                        <div class="content-card tilt-card floating-card-2 d-flex flex-column justify-content-center">
                            <h3 class="fs-4 mb-2">Dress Code</h3>
                            <p class="text-muted small px-3">Demi kenyamanan & keindahan visual bersama, para tamu undangan diharapkan mengenakan pakaian dengan warna bertema *Earth Tone*:</p>
                            <div class="dresscode-palette">
                                <div class="dresscode-circle" style="background-color: #e6d7cb;" title="Nude"></div>
                                <div class="dresscode-circle" style="background-color: #d5c4b4;" title="Light Beige"></div>
                                <div class="dresscode-circle" style="background-color: #c1ac9e;" title="Beige"></div>
                                <div class="dresscode-circle" style="background-color: #a48f82;" title="Taupe"></div>
                                <div class="dresscode-circle" style="background-color: #836f62;" title="Earth Brown"></div>
                                <div class="dresscode-circle" style="background-color: #57463d;" title="Terracotta"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Love Story Timeline Section -->
        <section class="section-padding bg-light bg-opacity-40" id="kisah">
            <div class="container">
                <div class="row justify-content-center scroll-reveal mb-5">
                    <div class="col-md-10 col-lg-8">
                        <h2 class="section-title">Kisah Cinta Kami</h2>
                        <p class="text-muted small">Bagaimana takdir mempertemukan dan menyatukan kami dalam ikatan suci:</p>
                    </div>
                </div>

                <div class="row justify-content-center scroll-reveal">
                    <div class="col-md-10 col-lg-8">
                        <div class="content-card tilt-card floating-card-2">
                            <div class="timeline">
                                <!-- Timeline item 1 -->
                                <div class="timeline-item">
                                    <div class="timeline-year">2021</div>
                                    <div class="fw-semibold text-dark small mb-1">Pertama Kali Bertemu</div>
                                    <p class="timeline-desc">Takdir mempertemukan kami di sebuah kedai kopi kecil di Surabaya. Percakapan santai yang tidak disengaja berubah menjadi awal dari persahabatan yang erat.</p>
                                </div>
                                
                                <!-- Timeline item 2 -->
                                <div class="timeline-item">
                                    <div class="timeline-year">2023</div>
                                    <div class="fw-semibold text-dark small mb-1">Komitmen Bersama</div>
                                    <p class="timeline-desc">Setelah dua tahun berbagi cerita, duka, dan tawa, kami memutuskan untuk saling berkomitmen membangun masa depan bersama menuju jenjang pernikahan.</p>
                                </div>
                                
                                <!-- Timeline item 3 -->
                                <div class="timeline-item">
                                    <div class="timeline-year">2026</div>
                                    <div class="fw-semibold text-dark small mb-1">Pernikahan Suci</div>
                                    <p class="timeline-desc">Kini, kami mengikat janji suci kami di hadapan Tuhan, keluarga, dan sahabat tercinta untuk melangkah bersama sebagai suami dan istri.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tanda Kasih / Gifts Section -->
        <section class="section-padding" id="tanda-kasih">
            <div class="container">
                <div class="row justify-content-center scroll-reveal mb-5">
                    <div class="col-md-10 col-lg-8">
                        <h2 class="section-title">Tanda Kasih</h2>
                        <p class="text-muted small px-3">Doa restu Anda adalah karunia terindah bagi kami. Namun, apabila Anda ingin memberikan tanda kasih secara digital, Anda dapat mentransfer ke rekening di bawah ini:</p>
                    </div>
                </div>

                <div class="row g-4 justify-content-center">
                    <!-- Bank Account 1 -->
                    <div class="col-md-5 scroll-reveal">
                        <div class="bank-card tilt-card floating-card-3">
                            <div class="fs-3 text-secondary mb-3"><i class="bi bi-credit-card-2-front-fill text-muted"></i></div>
                            <div class="bank-name">BCA</div>
                            <div class="bank-number" id="no-rek-1">1234567890</div>
                            <div class="bank-holder">a.n. Sabila Lucia Maharani</div>
                            <button class="btn-copy" onclick="copyAccountNumber('no-rek-1')">
                                <i class="bi bi-copy me-1"></i> Salin Rekening
                            </button>
                        </div>
                    </div>
                    
                    <!-- Bank Account 2 -->
                    <div class="col-md-5 scroll-reveal">
                        <div class="bank-card tilt-card floating-card-1">
                            <div class="fs-3 text-secondary mb-3"><i class="bi bi-credit-card-2-front-fill text-muted"></i></div>
                            <div class="bank-name">Mandiri</div>
                            <div class="bank-number" id="no-rek-2">0987654321</div>
                            <div class="bank-holder">a.n. Hafidz Nathanael Pratama</div>
                            <button class="btn-copy" onclick="copyAccountNumber('no-rek-2')">
                                <i class="bi bi-copy me-1"></i> Salin Rekening
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- RSVP Form Section -->
        <section class="section-padding bg-light bg-opacity-40" id="rsvp">
            <div class="container">
                <div class="row justify-content-center scroll-reveal mb-5">
                    <div class="col-md-10 col-lg-8">
                        <h2 class="section-title">Konfirmasi RSVP</h2>
                        <p class="text-muted small px-3">Silakan isi formulir di bawah ini untuk konfirmasi kehadiran Anda demi kenyamanan penyediaan katering & tempat:</p>
                    </div>
                </div>

                <div class="row justify-content-center scroll-reveal">
                    <div class="col-md-8 col-lg-6">
                        <div class="content-card rsvp-form-container tilt-card floating-card-1">
                            <!-- RSVP Form -->
                            <form id="rsvpForm" onsubmit="handleRSVPSubmit(event)">
                                <div class="mb-3">
                                    <label for="rsvpName">Nama Tamu</label>
                                    <input type="text" id="rsvpName" placeholder="Masukkan nama lengkap" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="rsvpGuests">Jumlah Tamu</label>
                                    <select id="rsvpGuests">
                                        <option value="1">1 Orang</option>
                                        <option value="2">2 Orang</option>
                                        <option value="3">3 Orang</option>
                                        <option value="4">4 Orang</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="rsvpStatus">Konfirmasi Kehadiran</label>
                                    <select id="rsvpStatus" required>
                                        <option value="hadir">Ya, Saya Akan Hadir</option>
                                        <option value="tidak-hadir">Maaf, Saya Tidak Bisa Hadir</option>
                                    </select>
                                </div>
                                
                                <div class="mb-4">
                                    <label for="rsvpMessage">Ucapan & Doa Restu</label>
                                    <textarea id="rsvpMessage" rows="3" placeholder="Tuliskan ucapan selamat dan doa untuk mempelai" required></textarea>
                                </div>
                                
                                <button type="submit" class="btn-rsvp-submit">
                                    <i class="bi bi-send-fill me-1"></i> Kirim Konfirmasi
                                </button>
                            </form>

                            <!-- Success Message Block (Smoothly revealed via JS) -->
                            <div id="rsvpSuccessMessage" class="text-center py-4 d-none">
                                <div class="fs-1 text-success mb-3"><i class="bi bi-patch-check-fill text-success"></i></div>
                                <h3 class="mb-2">Terima Kasih!</h3>
                                <p class="text-muted small px-3" id="rsvpSuccessText"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Closing / Outro -->
        <section class="section-padding text-center">
            <div class="container">
                <div class="row justify-content-center scroll-reveal">
                    <div class="col-md-10 col-lg-8">
                        <p class="text-muted small mb-4">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Anda berkenan hadir.</p>
                        <p class="text-uppercase tracking-wider small fw-semibold text-muted">Kami yang berbahagia,</p>
                        <div class="cover-names" style="font-size: 3rem; margin-top: 1rem; margin-bottom: 0;">Sabila & Hafidz</div>
                    </div>
                </div>
            </div>
        </section>
        
    </div>

    <!-- Bottom Sticky Navigation Bar -->
    <nav class="bottom-nav">
        <a href="#home" class="bottom-nav-link active">
            <i class="bi bi-house-heart"></i>
            <span>Home</span>
        </a>
        <a href="#mempelai" class="bottom-nav-link">
            <i class="bi bi-people"></i>
            <span>Mempelai</span>
        </a>
        <a href="#acara" class="bottom-nav-link">
            <i class="bi bi-calendar-event"></i>
            <span>Acara</span>
        </a>
        <a href="#kisah" class="bottom-nav-link">
            <i class="bi bi-journal-text"></i>
            <span>Kisah</span>
        </a>
        <a href="#rsvp" class="bottom-nav-link">
            <i class="bi bi-envelope-check"></i>
            <span>RSVP</span>
        </a>
    </nav>

    <!-- Clipboard Toast Notification -->
    <div class="copy-toast" id="toast">No Rekening Berhasil Disalin!</div>

    <!-- GSAP for Smooth Parallax & Floating Interaction -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const music = document.getElementById('wedding-music');
            const musicBtn = document.getElementById('musicBtn');
            let isMusicPlaying = false;

            // Toggle play/pause music
            musicBtn.addEventListener('click', () => {
                if (isMusicPlaying) {
                    music.pause();
                    musicBtn.classList.remove('playing');
                    isMusicPlaying = false;
                } else {
                    music.play().then(() => {
                        musicBtn.classList.add('playing');
                        isMusicPlaying = true;
                    }).catch(err => console.log("Music play blocked by browser:", err));
                }
            });

            // "Buka Undangan" Button Action (Starts dynamic petal generation & GSAP stagger transitions)
            const openBtn = document.getElementById('openBtn');
            const coverSection = document.getElementById('cover-section');
            const mainContent = document.getElementById('main-content');

            openBtn.addEventListener('click', () => {
                // 1. DYNAMIC PETALS GENERATION (Optimized: only run after Buka Undangan to save CPU load at start)
                generateAmbientPetals();

                // 2. GSAP Entrance Timeline
                const tl = gsap.timeline({
                    onComplete: () => {
                        coverSection.style.display = 'none';
                    }
                });

                // Scale down and fade out cover photos
                tl.to('.cover-photo-col', {
                    scale: 0.9,
                    opacity: 0,
                    duration: 0.8,
                    stagger: 0.1,
                    ease: 'power2.inOut'
                });

                tl.to('.cover-names, .cover-title-label, .btn-open-invitation, #cover-section p', {
                    y: -30,
                    opacity: 0,
                    duration: 0.6,
                    stagger: 0.05,
                    ease: 'power2.in'
                }, '-=0.6');

                // Slide cover section up
                tl.to(coverSection, {
                    y: '-100%',
                    duration: 1.2,
                    ease: 'power4.inOut'
                }, '-=0.3');

                // Reveal main content
                tl.to(mainContent, {
                    opacity: 1,
                    duration: 0.1
                }, '-=1');

                // Stagger animate first section intro
                tl.from('#home .scroll-reveal', {
                    y: 60,
                    opacity: 0,
                    duration: 1.4,
                    stagger: 0.25,
                    ease: 'power4.out'
                }, '-=0.8');

                // Enable body scrolling
                document.body.style.overflowY = 'auto';

                // Play music (trigger lazy loading of MP3 only now)
                music.play().then(() => {
                    musicBtn.classList.add('playing');
                    isMusicPlaying = true;
                }).catch(err => {
                    console.log("Autoplay blocked by browser policy. Direct activation needed.", err);
                });
            });

            // Prevent scroll before opening invitation
            document.body.style.overflowY = 'hidden';

            // --- Optimized Ambient Leaves Generation ---
            function generateAmbientPetals() {
                const ambient = document.getElementById('ambient-container');
                const particleCount = 18;
                
                for (let i = 0; i < particleCount; i++) {
                    const petal = document.createElement('div');
                    petal.classList.add('petal');
                    
                    // Random position, sizes, delay, and speed
                    const size = Math.random() * 20 + 10; // 10px to 30px
                    petal.style.width = `${size}px`;
                    petal.style.height = `${size}px`;
                    petal.style.left = `${Math.random() * 95}vw`;
                    petal.style.animationDelay = `${Math.random() * 18}s`;
                    petal.style.animationDuration = `${Math.random() * 12 + 12}s`; // 12s to 24s
                    
                    // Random color shade (nude-gold spectrum)
                    const rot = Math.random() * 360;
                    petal.style.transform = `rotate(${rot}deg)`;
                    
                    ambient.appendChild(petal);
                }
            }

            // --- Countdown Timer ---
            const weddingDate = new Date('Oct 20, 2026 08:00:00').getTime();
            
            const runCountdown = () => {
                const now = new Date().getTime();
                const distance = weddingDate - now;

                if (distance < 0) {
                    clearInterval(countdownTimer);
                    document.getElementById('days').innerText = '00';
                    document.getElementById('hours').innerText = '00';
                    document.getElementById('mins').innerText = '00';
                    document.getElementById('secs').innerText = '00';
                    return;
                }

                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const mins = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const secs = Math.floor((distance % (1000 * 60)) / 1000);

                document.getElementById('days').innerText = String(days).padStart(2, '0');
                document.getElementById('hours').innerText = String(hours).padStart(2, '0');
                document.getElementById('mins').innerText = String(mins).padStart(2, '0');
                document.getElementById('secs').innerText = String(secs).padStart(2, '0');
            };

            const countdownTimer = setInterval(runCountdown, 1000);
            runCountdown(); // Run immediately

            // --- Intersection Observer for Scroll Reveal ---
            const revealOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, revealOptions);

            document.querySelectorAll('.scroll-reveal').forEach(el => {
                revealObserver.observe(el);
            });

            // --- Interactive Parallax Tilt Effect ---
            // Activates on mouse move on desktop devices
            if (window.innerWidth > 991) {
                document.addEventListener('mousemove', (e) => {
                    const cards = document.querySelectorAll('.tilt-card');
                    const { clientX, clientY } = e;
                    
                    cards.forEach(card => {
                        const rect = card.getBoundingClientRect();
                        const cardX = rect.left + rect.width / 2;
                        const cardY = rect.top + rect.height / 2;
                        
                        // Calculate coordinates relative to screen dimensions
                        const x = (clientX - cardX) / (window.innerWidth / 2);
                        const y = (clientY - cardY) / (window.innerHeight / 2);
                        
                        // Mild 3D tilt calculation
                        gsap.to(card, {
                            rotateX: y * -12,
                            rotateY: x * 12,
                            z: 5,
                            duration: 0.6,
                            ease: 'power1.out',
                            overwrite: 'auto'
                        });
                    });
                });

                // Reset cards on mouse leave
                document.addEventListener('mouseleave', () => {
                    const cards = document.querySelectorAll('.tilt-card');
                    cards.forEach(card => {
                        gsap.to(card, {
                            rotateX: 0,
                            rotateY: 0,
                            z: 0,
                            duration: 1,
                            ease: 'power2.out'
                        });
                    });
                });
            }

            // --- Bottom Navigation Active Link Observer ---
            const navLinks = document.querySelectorAll('.bottom-nav-link');
            const sections = document.querySelectorAll('section[id]');

            const highlightNavigation = () => {
                let scrollPosition = window.scrollY + 200;

                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.offsetHeight;
                    const sectionId = section.getAttribute('id');

                    if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                        navLinks.forEach(link => {
                            link.classList.remove('active');
                            if (link.getAttribute('href') === `#${sectionId}`) {
                                link.classList.add('active');
                            }
                        });
                    }
                });
            };

            window.addEventListener('scroll', highlightNavigation);
        });

        // --- Copy Bank Account Utility ---
        function copyAccountNumber(elementId) {
            const numText = document.getElementById(elementId).innerText;
            navigator.clipboard.writeText(numText).then(() => {
                const toast = document.getElementById('toast');
                toast.classList.add('show');
                
                setTimeout(() => {
                    toast.classList.remove('show');
                }, 2500);
            }).catch(err => {
                console.error("Gagal menyalin nomor rekening: ", err);
            });
        }

        // --- RSVP Submit Animation & Success Card Reveal ---
        function handleRSVPSubmit(event) {
            event.preventDefault();
            const name = document.getElementById('rsvpName').value;
            const guests = document.getElementById('rsvpGuests').value;
            const status = document.getElementById('rsvpStatus').value;
            const message = document.getElementById('rsvpMessage').value;

            // Forms block and success container elements
            const form = document.getElementById('rsvpForm');
            const successMsg = document.getElementById('rsvpSuccessMessage');
            const successText = document.getElementById('rsvpSuccessText');

            successText.innerHTML = `Konfirmasi kehadiran untuk <strong>${name}</strong> (${status === 'hadir' ? 'Hadir' : 'Tidak Hadir'} - ${guests} orang) berhasil dikirim.<br><br>Doa restu Anda: <em>"${message}"</em>`;

            // Transition from form to success message smoothly
            gsap.to(form, {
                opacity: 0,
                y: -20,
                duration: 0.5,
                onComplete: () => {
                    form.classList.add('d-none');
                    successMsg.classList.remove('d-none');
                    gsap.fromTo(successMsg, {
                        opacity: 0,
                        y: 20
                    }, {
                        opacity: 1,
                        y: 0,
                        duration: 0.6,
                        ease: 'power3.out'
                    });
                }
            });
        }
    </script>
</body>
</html>
