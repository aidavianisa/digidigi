<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Andri-Marie — Creative Portfolio</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        oliveDark: '#3c4a35',
                        oliveLight: '#556b2f',
                        creamSand: '#f5f4ee',
                        charcoal: '#1e251c',
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        outfit: ['Outfit', 'sans-serif'],
                        script: ['Caveat', 'cursive'],
                        signature: ['Sacramento', 'cursive'],
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@400;700&family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Sacramento&display=swap" rel="stylesheet">
    
    <!-- GSAP & ScrollTrigger -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <!-- Bootstrap Icons for Socials -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        html, body {
            overflow-x: hidden;
            width: 100%;
            scroll-behavior: smooth;
        }

        body {
            background-color: #f5f4ee;
            color: #1e251c;
        }

        /* Ambient Parallax background elements */
        .parallax-bg {
            position: absolute;
            z-index: 0;
            pointer-events: none;
        }

        /* Custom Cursor Ring Trailing Effect */
        .custom-cursor-ring {
            width: 40px;
            height: 40px;
            border: 2px solid rgba(60, 74, 53, 0.4);
            border-radius: 50%;
            position: fixed;
            transform: translate(-50%, -50%);
            pointer-events: none;
            z-index: 9999;
            opacity: 0;
            transition: transform 0.08s cubic-bezier(0.1, 0.8, 0.3, 1), width 0.3s, height 0.3s, border-color 0.3s, background-color 0.3s, opacity 0.2s;
        }

        /* Outline Typography for Repeating Text */
        .text-outline-white {
            color: transparent;
            -webkit-text-stroke: 1px rgba(255, 255, 255, 0.25);
        }

        .text-outline-olive {
            color: transparent;
            -webkit-text-stroke: 1px rgba(60, 74, 53, 0.25);
        }

        /* Image hover 3D tilt perspective */
        .tilt-container {
            perspective: 1000px;
        }
        
        .tilt-element {
            transition: transform 0.15s ease-out, box-shadow 0.3s ease;
            transform-style: preserve-3d;
        }

        /* Social media pulsing/pumping animation */
        @keyframes pumping {
            0% { transform: scale(1); }
            50% { transform: scale(1.12); }
            100% { transform: scale(1); }
        }
        .pulse-social {
            animation: pumping 3s ease-in-out infinite;
        }

        /* Floating keyframes for Strengths badges */
        @keyframes float-badge-odd {
            0% { transform: translateY(0px) translateZ(40px); }
            50% { transform: translateY(-6px) translateZ(40px); }
            100% { transform: translateY(0px) translateZ(40px); }
        }
        @keyframes float-badge-even {
            0% { transform: translateY(0px) translateZ(40px); }
            50% { transform: translateY(6px) translateZ(40px); }
            100% { transform: translateY(0px) translateZ(40px); }
        }
        
        /* Floating animations apply on desktop */
        @media (min-width: 1024px) {
            .float-odd {
                animation: float-badge-odd 4s ease-in-out infinite;
            }
            .float-even {
                animation: float-badge-even 4.6s ease-in-out infinite;
            }
        }

        /* Interactive Particle Background Canvas */
        #particleCanvas {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            pointer-events: none;
        }
    </style>
</head>
<body class="font-sans antialiased">

    <!-- Interactive Particle Background -->
    <canvas id="particleCanvas"></canvas>

    <!-- Custom Cursor Ring (accent following default cursor) -->
    <div class="custom-cursor-ring"></div>

    <!-- 1. Hero Section (Olive Green Background) -->
    <section class="relative bg-oliveDark text-creamSand py-20 px-6 md:px-12 lg:px-24 overflow-hidden z-10 min-h-screen flex flex-col justify-between">
        
        <!-- Header Nav inside Hero (Responsive) -->
        <div class="w-full flex flex-col md:flex-row justify-between items-center gap-4 z-20">
            <span class="font-signature text-4xl text-creamSand/90 hover:text-white transition-colors cursor-pointer interactive-element text-center md:text-left">
                Andri-Marie Buys
            </span>
            <div class="flex gap-6 text-sm font-semibold tracking-wider justify-center">
                <a href="#about" class="text-creamSand/70 hover:text-white transition-colors interactive-element">ABOUT</a>
                <a href="#skills" class="text-creamSand/70 hover:text-white transition-colors interactive-element">SKILLS</a>
                <a href="#experience" class="text-creamSand/70 hover:text-white transition-colors interactive-element">EXPERIENCE</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 items-center gap-12 mt-12 mb-16 relative z-10">
            <!-- Left Portrait layout (Responsive Center) -->
            <div class="hero-portrait-container lg:col-span-5 flex flex-col items-center lg:items-start tilt-container relative z-20">
                <div class="hero-portrait tilt-element relative bg-neutral-900/10 p-2 rounded-2xl shadow-xl hover:shadow-2xl hover:shadow-black/20 border border-white/5">
                    <!-- Portrait image -->
                    <img src="/images/portofolio/portofolio-olive/foto_1.webp" 
                         alt="Andri-Marie Buys Portrait" 
                         class="rounded-xl w-full object-cover aspect-[3/4] max-w-[360px] md:max-w-[400px]">
                    
                    <!-- Bio Badge below image (matching image_0.png) -->
                    <div class="absolute bottom-[-30px] left-4 right-4 bg-white text-oliveDark py-3 px-4 rounded-xl shadow-lg border border-black/5 transform translate-z-[40px]">
                        <p class="text-xs font-medium leading-relaxed m-0">
                            Hello! I love designing and doing illustrations! This is my passion.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right: Parallax repeating "PORTFOLIO" text (matching image_0.png) -->
            <div class="lg:col-span-7 flex flex-col justify-center py-10 select-none relative z-10">
                <!-- Repeating stacked texts sliding on scroll -->
                <div class="flex flex-col gap-1 tracking-tighter">
                    <div class="portfolio-row text-6xl md:text-8xl lg:text-[7.5rem] font-outfit font-extrabold uppercase text-white leading-none whitespace-nowrap">
                        PORTFOLIO &nbsp;&nbsp; PORTFOLIO
                    </div>
                    <div class="portfolio-row text-outline-white text-6xl md:text-8xl lg:text-[7.5rem] font-outfit font-extrabold uppercase leading-none whitespace-nowrap">
                        PORTFOLIO &nbsp;&nbsp; PORTFOLIO
                    </div>
                    <div class="portfolio-row text-outline-white text-6xl md:text-8xl lg:text-[7.5rem] font-outfit font-extrabold uppercase leading-none whitespace-nowrap">
                        PORTFOLIO &nbsp;&nbsp; PORTFOLIO
                    </div>
                    <div class="portfolio-row text-6xl md:text-8xl lg:text-[7.5rem] font-outfit font-extrabold uppercase text-white leading-none whitespace-nowrap">
                        PORTFOLIO &nbsp;&nbsp; PORTFOLIO
                    </div>
                    <div class="portfolio-row text-outline-white text-6xl md:text-8xl lg:text-[7.5rem] font-outfit font-extrabold uppercase leading-none whitespace-nowrap">
                        PORTFOLIO &nbsp;&nbsp; PORTFOLIO
                    </div>
                </div>

                <!-- Handles Box (matching image_0.png) -->
                <div class="mt-8 self-center lg:self-end bg-white text-oliveDark py-4 px-6 rounded-2xl shadow-xl max-w-xs border border-black/5 mr-0 lg:mr-4 animate-[pulse_4s_infinite] relative z-20">
                    <div class="flex flex-col gap-1 text-xs font-mono">
                        <div>IG : <span class="font-semibold text-oliveLight">@strepie_vir_strepie.kuns</span></div>
                        <div>BE : <span class="font-semibold text-oliveLight">@andri-mariebuys2</span></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Social Media Icons overlaying at the bottom (Responsive flex direction) -->
        <div class="w-full flex flex-col sm:flex-row gap-4 justify-between items-center border-t border-white/10 pt-6 text-center">
            <span class="text-xs text-creamSand/50 tracking-wider">PORTFOLIO EDITION &copy; 2026</span>
            <div class="flex gap-4">
                <a href="#" class="pulse-social w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-creamSand hover:bg-white hover:text-oliveDark transition-all interactive-element">
                    <i class="bi bi-instagram"></i>
                </a>
                <a href="#" class="pulse-social w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-creamSand hover:bg-white hover:text-oliveDark transition-all interactive-element" style="animation-delay: 0.3s">
                    <i class="bi bi-behance"></i>
                </a>
                <a href="#" class="pulse-social w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-creamSand hover:bg-white hover:text-oliveDark transition-all interactive-element" style="animation-delay: 0.6s">
                    <i class="bi bi-linkedin"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- 2. About Me Section (Cream Sand Background) -->
    <section id="about" class="reveal-section relative bg-creamSand text-oliveDark py-32 px-6 md:px-12 lg:px-24 overflow-hidden z-10">
        
        <!-- Subtle Parallax background blocks (green block floating) -->
        <div class="parallax-bg w-[150px] h-[300px] bg-oliveDark/5 rounded-full top-10 left-[-50px]"></div>

        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <!-- Text Details -->
                <div class="lg:col-span-7 flex flex-col items-start">
                    <h2 class="font-outfit text-5xl sm:text-7xl md:text-8xl font-black tracking-tight text-oliveDark leading-none mb-2">
                        HELLO,
                    </h2>
                    <span class="font-signature text-5xl md:text-6xl text-oliveLight mb-6">
                        Andri-Marie here!
                    </span>
                    <p class="text-charcoal/80 text-base md:text-lg font-light leading-relaxed max-w-xl">
                        Hello! I am now starting my Third Year as a Graphic Design student NWU. Relevant modules include; Typography, Branding, Visual Communication, Advertising, and applied Practice. I have also done Communication Studies and Illustration.
                    </p>
                </div>

                <!-- Right Portrait layout with contact badge (matching image_0.png) -->
                <div class="lg:col-span-5 flex justify-center lg:justify-end tilt-container">
                    <div class="tilt-element relative bg-oliveDark/10 p-2 rounded-2xl shadow-xl hover:shadow-2xl border border-black/5">
                        <img src="/images/portofolio/portofolio-olive/foto_2.webp" 
                             alt="Andri-Marie Standing Portrait" 
                             class="rounded-xl w-full object-cover aspect-[3/4] max-w-[280px] md:max-w-[320px]">
                        
                        <!-- Contact Badge (matching image_0.png layout) -->
                        <div class="absolute bottom-4 left-[-10px] sm:left-[-20px] bg-oliveDark text-creamSand py-3 px-4 rounded-xl shadow-lg border border-white/5 transform translate-z-[30px]" style="max-width: 240px;">
                            <h4 class="text-xs font-bold tracking-widest uppercase text-white/50 mb-2">CONTACT:</h4>
                            <p class="text-[10px] font-mono leading-tight text-creamSand/85 m-0 space-y-1">
                                <span>South Africa, Pretoria</span><br>
                                <span class="hover:text-white cursor-pointer interactive-element">strepiestrepie@gmail.com</span><br>
                                <span>+27 82 584 8437</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Personal Strengths & Skills (Olive Green Background) -->
    <section id="skills" class="reveal-section relative bg-oliveDark text-creamSand py-32 px-6 md:px-12 lg:px-24 overflow-hidden z-10 border-t border-white/5">
        <div class="max-w-6xl mx-auto">
            
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
                <!-- Left: Strengths with photo & overlay badges (matching image_0.png) -->
                <div class="lg:col-span-7 flex flex-col items-start tilt-container">
                    <h2 class="font-outfit text-4xl md:text-5xl font-extrabold mb-8 flex items-baseline gap-3">
                        PERSONAL <span class="font-signature text-3xl md:text-4xl text-creamSand/80">strengths</span>
                    </h2>

                    <div class="skills-portrait tilt-element relative bg-neutral-900/10 p-2 rounded-2xl shadow-xl w-full max-w-[420px]">
                        <img src="/images/portofolio/portofolio-olive/foto_3.webp" 
                             alt="Andri-Marie Smiling Portrait" 
                             class="rounded-xl w-full object-cover aspect-[4/3]">
                        
                        <!-- Stacked overlay white badges (matching image_0.png layout - responsive positioning) -->
                        <div class="relative lg:absolute lg:right-[-20px] lg:top-6 mt-6 lg:mt-0 flex flex-col gap-2 transform translate-z-[40px] w-full lg:max-w-[280px]">
                            <div class="strength-badge float-odd bg-white text-oliveDark py-2 px-4 rounded-lg shadow-md border border-black/5 text-xs font-semibold hover:scale-105 transition-transform cursor-default interactive-element w-fit lg:w-auto">
                                Creative and energetic
                            </div>
                            <div class="strength-badge float-even bg-white text-oliveDark py-2 px-4 rounded-lg shadow-md border border-black/5 text-xs font-semibold hover:scale-105 transition-transform cursor-default interactive-element w-fit lg:w-auto">
                                Strong communication skills
                            </div>
                            <div class="strength-badge float-odd bg-white text-oliveDark py-2 px-4 rounded-lg shadow-md border border-black/5 text-xs font-semibold hover:scale-105 transition-transform cursor-default interactive-element w-fit lg:w-auto">
                                Adaptable, eager to learn
                            </div>
                            <div class="strength-badge float-even bg-white text-oliveDark py-2 px-4 rounded-lg shadow-md border border-black/5 text-xs font-semibold hover:scale-105 transition-transform cursor-default interactive-element w-fit lg:w-auto">
                                Detail-oriented
                            </div>
                            <div class="strength-badge float-odd bg-white text-oliveDark py-2 px-4 rounded-lg shadow-md border border-black/5 text-xs font-semibold hover:scale-105 transition-transform cursor-default interactive-element w-fit lg:w-auto">
                                Works well independently and in teams
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Skills Card (matching image_0.png with interactive tilt and spotlight) -->
                <div class="lg:col-span-5 tilt-container">
                    <div class="skills-card tilt-element bg-white text-oliveDark rounded-3xl p-8 shadow-2xl border border-black/5 relative overflow-hidden">
                        <!-- Mouse spotlight gradient overlay -->
                        <div class="spotlight-overlay absolute inset-0 opacity-0 pointer-events-none transition-opacity duration-300" style="background: radial-gradient(circle 140px at var(--mouse-x, 0) var(--mouse-y, 0), rgba(85, 107, 47, 0.12), transparent);"></div>
                        
                        <h3 class="font-outfit text-3xl font-black tracking-tight mb-6 border-b border-oliveDark/10 pb-4 relative z-10">
                            SKILLS :
                        </h3>
                        <ul class="space-y-4 text-sm font-medium relative z-10">
                            <li class="skill-item flex items-center gap-3">
                                <span class="skill-check w-5 h-5 rounded-full bg-oliveDark/10 flex items-center justify-center text-oliveDark"><i class="bi bi-check-lg"></i></span>
                                <span class="skill-text">Graphic Design (Adobe Illustrator, Photoshop, InDesign)</span>
                            </li>
                            <li class="skill-item flex items-center gap-3">
                                <span class="skill-check w-5 h-5 rounded-full bg-oliveDark/10 flex items-center justify-center text-oliveDark"><i class="bi bi-check-lg"></i></span>
                                <span class="skill-text">Basic UX / Layout Design</span>
                            </li>
                            <li class="skill-item flex items-center gap-3">
                                <span class="skill-check w-5 h-5 rounded-full bg-oliveDark/10 flex items-center justify-center text-oliveDark"><i class="bi bi-check-lg"></i></span>
                                <span class="skill-text">Typography & Visual Hierarchy</span>
                            </li>
                            <li class="skill-item flex items-center gap-3">
                                <span class="skill-check w-5 h-5 rounded-full bg-oliveDark/10 flex items-center justify-center text-oliveDark"><i class="bi bi-check-lg"></i></span>
                                <span class="skill-text">Concept Development</span>
                            </li>
                            <li class="skill-item flex items-center gap-3">
                                <span class="skill-check w-5 h-5 rounded-full bg-oliveDark/10 flex items-center justify-center text-oliveDark"><i class="bi bi-check-lg"></i></span>
                                <span class="skill-text">Branding & Identity Design</span>
                            </li>
                            <li class="skill-item flex items-center gap-3">
                                <span class="skill-check w-5 h-5 rounded-full bg-oliveDark/10 flex items-center justify-center text-oliveDark"><i class="bi bi-check-lg"></i></span>
                                <span class="skill-text">Basic Copywriting</span>
                            </li>
                            <li class="skill-item flex items-center gap-3">
                                <span class="skill-check w-5 h-5 rounded-full bg-oliveDark/10 flex items-center justify-center text-oliveDark"><i class="bi bi-check-lg"></i></span>
                                <span class="skill-text">Time Management & Teamwork</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Experience Section (Cream Sand Background) -->
    <section id="experience" class="reveal-section relative bg-creamSand text-oliveDark py-32 px-6 md:px-12 lg:px-24 overflow-hidden z-10">
        
        <!-- Floating Parallax Block -->
        <div class="parallax-bg w-[200px] h-[200px] bg-oliveDark/5 rounded-full bottom-[-50px] right-[-50px]"></div>

        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <!-- Left: Repeating Experience header (matching image_0.png - responsive size) -->
                <div class="lg:col-span-4 flex flex-col justify-center overflow-hidden py-10 select-none">
                    <div class="flex flex-col gap-1 tracking-tighter">
                        <div class="experience-row text-4xl sm:text-5xl md:text-6xl font-outfit font-black uppercase text-oliveDark leading-none whitespace-nowrap">
                            EXPERIENCE
                        </div>
                        <div class="experience-row text-outline-olive text-4xl sm:text-5xl md:text-6xl font-outfit font-black uppercase leading-none whitespace-nowrap">
                            EXPERIENCE
                        </div>
                        <div class="experience-row text-4xl sm:text-5xl md:text-6xl font-outfit font-black uppercase text-oliveDark leading-none whitespace-nowrap">
                            EXPERIENCE
                        </div>
                        <div class="experience-row text-outline-olive text-4xl sm:text-5xl md:text-6xl font-outfit font-black uppercase leading-none whitespace-nowrap">
                            EXPERIENCE
                        </div>
                    </div>
                </div>

                <!-- Center: Experience Card (matching image_0.png) -->
                <div class="lg:col-span-5">
                    <div class="bg-oliveDark text-creamSand rounded-3xl p-6 lg:p-8 shadow-2xl border border-white/5">
                        <ul class="space-y-4 text-xs md:text-sm font-light">
                            <li class="flex items-start gap-3">
                                <span class="mt-1.5 w-1.5 h-1.5 bg-creamSand rounded-full flex-shrink-0"></span>
                                Designed posters, album covers, and brand concepts for academic briefs
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-1.5 w-1.5 h-1.5 bg-creamSand rounded-full flex-shrink-0"></span>
                                Developed conceptual and abstract design solutions
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-1.5 w-1.5 h-1.5 bg-creamSand rounded-full flex-shrink-0"></span>
                                Worked with positive/negative space and limited colour palettes
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-1.5 w-1.5 h-1.5 bg-creamSand rounded-full flex-shrink-0"></span>
                                I have a business where I illustrate commissions for people.
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-1.5 w-1.5 h-1.5 bg-creamSand rounded-full flex-shrink-0"></span>
                                Assisted with social media graphics, posters, or invitations
                            </li>
                            <li class="flex items-start gap-3">
                                <span class="mt-1.5 w-1.5 h-1.5 bg-creamSand rounded-full flex-shrink-0"></span>
                                Collaborated with clients to make things like posters, Album covers etc.
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Right: Portrait Image 4 (Responsive/Interactive) -->
                <div class="lg:col-span-3 flex justify-center tilt-container">
                    <div class="tilt-element relative bg-oliveDark/10 p-2 rounded-2xl shadow-xl hover:shadow-2xl border border-black/5 w-full max-w-[240px]">
                        <img src="/images/portofolio/portofolio-olive/foto_4.webp" 
                             alt="Andri-Marie Experience Portrait" 
                             class="rounded-xl w-full object-cover aspect-[3/4]">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-oliveDark text-creamSand py-12 px-6 md:px-12 text-center border-t border-white/10 z-10 relative">
        <div class="max-w-4xl mx-auto flex flex-col md:flex-row justify-between items-center gap-6">
            <span class="font-signature text-3xl text-creamSand/85">Andri-Marie Buys</span>
            <span class="text-xs text-creamSand/50">Designed in South Africa &bull; Powered by Laravel 13 & Bootstrap Icons</span>
            <div class="flex gap-6 text-xs font-semibold">
                <a href="#about" class="hover:underline interactive-element">ABOUT</a>
                <a href="#skills" class="hover:underline interactive-element">SKILLS</a>
                <a href="#experience" class="hover:underline interactive-element">EXPERIENCE</a>
            </div>
        </div>
    </footer>

    <!-- Scripts for animations and canvas particle simulation -->
    <script>
        // 1. Canvas Interactive Particle Background
        const canvas = document.getElementById('particleCanvas');
        const ctx = canvas.getContext('2d');
        
        let particles = [];
        let mouse = { x: null, y: null, radius: 100 };

        // Handle canvas sizing
        function resizeCanvas() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resizeCanvas);
        resizeCanvas();

        // Track cursor
        window.addEventListener('mousemove', (e) => {
            mouse.x = e.clientX;
            mouse.y = e.clientY;
        });
        window.addEventListener('mouseleave', () => {
            mouse.x = null;
            mouse.y = null;
        });

        // Particle Class
        class Particle {
            constructor() {
                this.x = Math.random() * canvas.width;
                this.y = Math.random() * canvas.height;
                this.size = Math.random() * 2 + 1; // 1px to 3px
                this.baseX = this.x;
                this.baseY = this.y;
                this.density = (Math.random() * 30) + 10;
                // Soft color depending on section background
                this.color = 'rgba(60, 74, 53, 0.15)'; // Olive Green color
            }

            draw() {
                ctx.fillStyle = this.color;
                ctx.beginPath();
                ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
                ctx.closePath();
                ctx.fill();
            }

            update() {
                // If mouse coordinates are valid
                if (mouse.x !== null && mouse.y !== null) {
                    let dx = mouse.x - this.x;
                    let dy = mouse.y - this.y;
                    let distance = Math.sqrt(dx * dx + dy * dy);
                    let forceDirectionX = dx / distance;
                    let forceDirectionY = dy / distance;
                    
                    // Repelling range
                    if (distance < mouse.radius) {
                        let force = (mouse.radius - distance) / mouse.radius;
                        let directionX = forceDirectionX * force * this.density * 0.8;
                        let directionY = forceDirectionY * force * this.density * 0.8;
                        
                        this.x -= directionX;
                        this.y -= directionY;
                    } else {
                        // Slowly drift back to base position
                        if (this.x !== this.baseX) {
                            let dxBase = this.x - this.baseX;
                            this.x -= dxBase / 20;
                        }
                        if (this.y !== this.baseY) {
                            let dyBase = this.y - this.baseY;
                            this.y -= dyBase / 20;
                        }
                    }
                } else {
                    // Slowly drift back to base
                    if (this.x !== this.baseX) {
                        let dxBase = this.x - this.baseX;
                        this.x -= dxBase / 20;
                    }
                    if (this.y !== this.baseY) {
                        let dyBase = this.y - this.baseY;
                        this.y -= dyBase / 20;
                    }
                }
            }
        }

        // Initialize particles
        function initParticles() {
            particles = [];
            const numberOfParticles = Math.min((canvas.width * canvas.height) / 15000, 100);
            for (let i = 0; i < numberOfParticles; i++) {
                particles.push(new Particle());
            }
        }
        initParticles();

        // Loop animation
        function animateParticles() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            for (let i = 0; i < particles.length; i++) {
                particles[i].draw();
                particles[i].update();
            }
            requestAnimationFrame(animateParticles);
        }
        animateParticles();

        // Re-init particles if resized
        window.addEventListener('resize', initParticles);

        // 2. Custom Cursor Ring trailing
        const isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0;
        
        if (!isTouchDevice) {
            const ring = document.querySelector('.custom-cursor-ring');
            ring.style.opacity = '1';
            
            let mouseX = 0, mouseY = 0;
            let ringX = 0, ringY = 0;

            document.addEventListener('mousemove', (e) => {
                mouseX = e.clientX;
                mouseY = e.clientY;
            });

            // Smooth trailing interpolation
            function animateCursor() {
                ringX += (mouseX - ringX) * 0.12;
                ringY += (mouseY - ringY) * 0.12;
                ring.style.left = ringX + 'px';
                ring.style.top = ringY + 'px';
                requestAnimationFrame(animateCursor);
            }
            animateCursor();

            // Hover reactions on interactive elements
            const interactives = document.querySelectorAll('.interactive-element, a, button');
            interactives.forEach(item => {
                item.addEventListener('mouseenter', () => {
                    ring.style.width = '65px';
                    ring.style.height = '65px';
                    ring.style.borderColor = 'rgba(85, 107, 47, 0.8)';
                    ring.style.backgroundColor = 'rgba(85, 107, 47, 0.08)';
                });
                item.addEventListener('mouseleave', () => {
                    ring.style.width = '40px';
                    ring.style.height = '40px';
                    ring.style.borderColor = 'rgba(60, 74, 53, 0.4)';
                    ring.style.backgroundColor = 'transparent';
                });
            });

            // 3. 3D Card/Photo Tilt Effect
            const tiltElements = document.querySelectorAll('.tilt-element');
            tiltElements.forEach(element => {
                element.addEventListener('mousemove', (e) => {
                    const rect = element.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    
                    const rotateY = ((x - centerX) / centerX) * 8; // max 8 deg
                    const rotateX = ((centerY - y) / centerY) * 8; // max 8 deg
                    
                    element.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.02)`;
                });
                
                element.addEventListener('mouseleave', () => {
                    element.style.transform = 'rotateX(0deg) rotateY(0deg) scale(1)';
                });
            });
        }

        // 4. GSAP animations (scroll-tied and section reveals)
        document.addEventListener('DOMContentLoaded', () => {
            gsap.registerPlugin(ScrollTrigger);

            // Staggered reveal for Hero text on load (Independent)
            gsap.from('.portfolio-row', {
                x: -120,
                opacity: 0,
                duration: 1.4,
                stagger: 0.12,
                ease: 'power4.out',
            });

            // Smooth reveal for Hero portrait on load (Independent)
            gsap.from('.hero-portrait-container', {
                y: 80,
                opacity: 0,
                duration: 1.2,
                ease: 'power3.out',
                delay: 0.4
            });

            // Scroll-tied Parallax for repeating "PORTFOLIO"
            gsap.utils.toArray('.portfolio-row').forEach((row, i) => {
                // Odd rows move left, even rows move right
                const direction = (i % 2 === 0) ? -150 : 150;
                gsap.to(row, {
                    x: direction,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: row,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: 1 // link speed to scroll scrub
                    }
                });
            });

            // Scroll-tied Parallax for repeating "EXPERIENCE"
            gsap.utils.toArray('.experience-row').forEach((row, i) => {
                const direction = (i % 2 === 0) ? -80 : 80;
                gsap.to(row, {
                    x: direction,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: row,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: 1
                    }
                });
            });

            // Parallax effect on green background blocks / decorative bubbles
            gsap.utils.toArray('.parallax-bg').forEach((bg) => {
                gsap.to(bg, {
                    y: -100,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: bg,
                        start: 'top bottom',
                        end: 'bottom top',
                        scrub: 1.5
                    }
                });
            });

            // Spotlight mouse move tracking on skills card
            const skillsCard = document.querySelector('.skills-card');
            const spotlight = document.querySelector('.spotlight-overlay');
            if (skillsCard && spotlight) {
                skillsCard.addEventListener('mousemove', (e) => {
                    const rect = skillsCard.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;
                    spotlight.style.setProperty('--mouse-x', `${x}px`);
                    spotlight.style.setProperty('--mouse-y', `${y}px`);
                    spotlight.style.opacity = '1';
                });
                skillsCard.addEventListener('mouseleave', () => {
                    spotlight.style.opacity = '0';
                });
            }

            // Custom high-end staggered reveal for the Skills Section
            const skillsTl = gsap.timeline({
                scrollTrigger: {
                    trigger: '#skills',
                    start: 'top 70%',
                    toggleActions: 'play none none none'
                }
            });

            skillsTl
                .from('#skills h2', {
                    y: 40,
                    opacity: 0,
                    duration: 0.8,
                    ease: 'power3.out'
                })
                .from('.skills-portrait', {
                    scale: 0.95,
                    opacity: 0,
                    duration: 1.0,
                    ease: 'power3.out'
                }, '-=0.5')
                .from('.strength-badge', {
                    x: 120,
                    rotation: 12,
                    opacity: 0,
                    duration: 1.2,
                    stagger: 0.12,
                    ease: 'back.out(1.5)',
                }, '-=0.8')
                .from('.skills-card', {
                    y: 50,
                    opacity: 0,
                    duration: 1.0,
                    ease: 'power3.out'
                }, '-=1.0')
                .from('.skill-item', {
                    x: -30,
                    opacity: 0,
                    duration: 0.8,
                    stagger: 0.08,
                    ease: 'power3.out'
                }, '-=0.6')
                .from('.skill-check', {
                    scale: 0,
                    duration: 0.6,
                    stagger: 0.08,
                    ease: 'back.out(2)'
                }, '-=0.8');

            // Reveal animations for remaining content sections (excl. skills)
            gsap.utils.toArray('.reveal-section:not(#skills)').forEach((section) => {
                gsap.from(section.querySelectorAll('h2, p, .tilt-container, .bg-white, .bg-oliveDark, .experience-row'), {
                    scrollTrigger: {
                        trigger: section,
                        start: 'top 80%',
                        toggleActions: 'play none none none'
                    },
                    y: 50,
                    opacity: 0,
                    duration: 1.2,
                    stagger: 0.08,
                    ease: 'power3.out'
                });
            });
        });
    </script>
</body>
</html>
