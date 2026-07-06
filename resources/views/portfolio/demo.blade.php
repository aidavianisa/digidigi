<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alexander Pierce — Creative Portfolio</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        darkBg: '#080808',
                        accentIndigo: '#6366f1',
                        accentPink: '#ec4899',
                        accentEmerald: '#10b981',
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        outfit: ['Outfit', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- GSAP & ScrollTrigger -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

    <!-- Remix Icons -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #080808;
        }
        ::-webkit-scrollbar-thumb {
            background: #1f1f1f;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #2d2d2d;
        }

        body {
            background-color: #080808;
            color: #f8fafc;
            overflow-x: hidden;
        }

        /* Default browser cursor is visible. The custom ring acts as a trailing effect. */

        /* Ambient Blobs */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(140px);
            opacity: 0.12;
            pointer-events: none;
            z-index: 0;
        }

        /* Custom Cursor */
        .custom-cursor {
            width: 8px;
            height: 8px;
            background-color: #ffffff;
            border-radius: 50%;
            position: fixed;
            transform: translate(-50%, -50%);
            pointer-events: none;
            z-index: 9999;
            opacity: 0;
            transition: width 0.2s, height 0.2s, background-color 0.2s, opacity 0.2s;
        }
        
        .custom-cursor-ring {
            width: 40px;
            height: 40px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            position: fixed;
            transform: translate(-50%, -50%);
            pointer-events: none;
            z-index: 9998;
            opacity: 0;
            /* Smooth trailing effect */
            transition: transform 0.08s cubic-bezier(0.1, 0.8, 0.3, 1), width 0.3s, height 0.3s, border-color 0.3s, opacity 0.2s;
        }

        /* Floating Nav Glassmorphism */
        .glass-nav {
            background: rgba(13, 13, 13, 0.6);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        /* Card Perspective Setup */
        .tilt-card-container {
            perspective: 1000px;
        }
        .tilt-card {
            transition: transform 0.15s ease-out;
            transform-style: preserve-3d;
        }

        /* Text Reveal Wrapper */
        .reveal-word {
            display: inline-block;
            overflow: hidden;
            vertical-align: bottom;
        }
        .reveal-char {
            display: inline-block;
            transform: translateY(100%);
        }
    </style>
</head>
<body class="font-sans antialiased">

    <!-- Custom Cursor element (Trailing Ring) -->
    <div class="custom-cursor-ring"></div>

    <!-- Ambient Glowing Blobs -->
    <div class="blob w-[500px] h-[500px] bg-accentIndigo top-[-10%] left-[-10%] animate-[pulse_10s_infinite]"></div>
    <div class="blob w-[600px] h-[600px] bg-accentPink top-[40%] right-[-10%] animate-[pulse_12s_infinite]"></div>
    <div class="blob w-[400px] h-[400px] bg-accentEmerald bottom-[-10%] left-[20%] animate-[pulse_8s_infinite]"></div>

    <!-- Pinned Floating Header (Minimal Top Bar) -->
    <header class="fixed top-0 left-0 w-full z-40 px-6 py-6 md:px-12 flex justify-between items-center mix-blend-difference">
        <a href="#" class="font-outfit font-bold text-xl tracking-tight text-white uppercase interactive-card">AP.</a>
        <div class="text-sm font-medium text-neutral-400 tracking-wider">AVAILABLE FOR PROJECTS</div>
    </header>

    <!-- Hero Section -->
    <section class="min-vh-100 min-h-screen flex flex-col justify-center px-6 md:px-12 lg:px-24 pt-32 pb-20 relative z-10">
        <div class="max-w-5xl">
            <span class="inline-block text-accentIndigo font-semibold text-xs tracking-[0.3em] uppercase mb-6 animate-[pulse_3s_infinite]">
                CREATIVE ENGINEER & FRONTEND DESIGNER
            </span>
            <h1 class="font-outfit font-extrabold text-5xl md:text-7xl lg:text-8xl tracking-tight text-white leading-[1.05] mb-8">
                <span class="split-text block">BUILDING DIGITAL</span>
                <span class="split-text block text-transparent bg-clip-text bg-gradient-to-r from-accentIndigo via-accentPink to-accentEmerald">ARTISTRY THROUGH</span>
                <span class="split-text block">PIXEL & CODE.</span>
            </h1>
            <p class="text-neutral-400 text-lg md:text-xl max-w-2xl font-light leading-relaxed mb-12 translate-y-8 opacity-0 hero-subtext">
                Creating high-end landing pages, interactive digital resumes, and memorable experiences with minimalist design and performance-focused code.
            </p>
            <div class="flex flex-wrap gap-6 translate-y-8 opacity-0 hero-ctas">
                <a href="#works" class="px-8 py-4 bg-white text-darkBg font-semibold text-sm rounded-full interactive-card transition-all hover:scale-105 duration-300">
                    Explore Works
                </a>
                <a href="#contact" class="px-8 py-4 border border-white/20 hover:border-white/60 text-white font-semibold text-sm rounded-full interactive-card transition-all duration-300">
                    Get in Touch
                </a>
            </div>
        </div>
    </section>

    <!-- Works / Projects Section -->
    <section id="works" class="py-32 px-6 md:px-12 lg:px-24 relative z-10 border-t border-white/5">
        <div class="max-w-6xl mx-auto">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-20 gap-6">
                <div>
                    <span class="text-neutral-500 text-xs tracking-widest uppercase block mb-3">01 / PROJECTS</span>
                    <h2 class="font-outfit text-4xl md:text-5xl text-white font-bold">Featured Creations</h2>
                </div>
                <p class="text-neutral-400 max-w-sm font-light text-sm leading-relaxed">
                    A curated selection of interactive templates, custom resumes, and landing page designs built for modern brands.
                </p>
            </div>

            <!-- Projects Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-16">
                <!-- Project 1 -->
                <div class="tilt-card-container">
                    <div class="tilt-card interactive-card bg-neutral-900/30 border border-white/5 rounded-3xl p-6 lg:p-8 hover:border-white/10 hover:shadow-2xl hover:shadow-accentIndigo/5 transition-all">
                        <div class="aspect-video bg-neutral-800 rounded-2xl overflow-hidden mb-6 relative group">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-60 z-10"></div>
                            <!-- Mockup visual representation -->
                            <div class="absolute inset-0 flex items-center justify-center p-8 z-20">
                                <div class="w-full h-full bg-darkBg/90 border border-white/10 rounded-xl p-4 transform translate-y-6 group-hover:translate-y-2 transition-transform duration-500 shadow-2xl relative overflow-hidden">
                                    <div class="flex gap-1.5 mb-3 border-b border-white/5 pb-2">
                                        <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                        <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
                                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                    </div>
                                    <h4 class="text-xs text-white/40 font-mono mb-2">landing_page_concept.html</h4>
                                    <div class="space-y-2">
                                        <div class="h-4 bg-accentIndigo/20 rounded-md w-3/4"></div>
                                        <div class="h-2 bg-white/5 rounded-md w-full"></div>
                                        <div class="h-2 bg-white/5 rounded-md w-5/6"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="text-xs text-accentIndigo font-semibold tracking-wider uppercase">LANDING PAGE</span>
                                <h3 class="font-outfit text-2xl text-white font-bold mt-1">Nova SaaS Portal</h3>
                                <p class="text-neutral-400 text-sm font-light mt-2">Ultra-responsive, high-converting product showcase for modern technology platforms.</p>
                            </div>
                            <span class="w-12 h-12 rounded-full border border-white/10 flex items-center justify-center text-white group-hover:bg-white group-hover:text-darkBg transition-all">
                                <i class="ri-arrow-right-up-line text-lg"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Project 2 -->
                <div class="tilt-card-container">
                    <div class="tilt-card interactive-card bg-neutral-900/30 border border-white/5 rounded-3xl p-6 lg:p-8 hover:border-white/10 hover:shadow-2xl hover:shadow-accentPink/5 transition-all md:translate-y-8">
                        <div class="aspect-video bg-neutral-800 rounded-2xl overflow-hidden mb-6 relative group">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-60 z-10"></div>
                            <div class="absolute inset-0 flex items-center justify-center p-8 z-20">
                                <div class="w-full h-full bg-darkBg/90 border border-white/10 rounded-xl p-4 transform translate-y-6 group-hover:translate-y-2 transition-transform duration-500 shadow-2xl relative overflow-hidden">
                                    <div class="flex items-center gap-3 mb-4">
                                        <div class="w-10 h-10 rounded-full bg-accentPink/20 flex items-center justify-center text-accentPink font-bold text-xs">JD</div>
                                        <div>
                                            <div class="h-3 bg-white/80 rounded w-16 mb-1"></div>
                                            <div class="h-2 bg-white/30 rounded w-24"></div>
                                        </div>
                                    </div>
                                    <div class="space-y-1.5 border-t border-white/5 pt-3">
                                        <div class="h-1.5 bg-white/5 rounded w-full"></div>
                                        <div class="h-1.5 bg-white/5 rounded w-5/6"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="text-xs text-accentPink font-semibold tracking-wider uppercase">DIGITAL CV</span>
                                <h3 class="font-outfit text-2xl text-white font-bold mt-1">Elysian Resume</h3>
                                <p class="text-neutral-400 text-sm font-light mt-2">Premium interactive resume layout tailored for digital artists, designers, and programmers.</p>
                            </div>
                            <span class="w-12 h-12 rounded-full border border-white/10 flex items-center justify-center text-white group-hover:bg-white group-hover:text-darkBg transition-all">
                                <i class="ri-arrow-right-up-line text-lg"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Project 3 -->
                <div class="tilt-card-container">
                    <div class="tilt-card interactive-card bg-neutral-900/30 border border-white/5 rounded-3xl p-6 lg:p-8 hover:border-white/10 hover:shadow-2xl hover:shadow-accentEmerald/5 transition-all">
                        <div class="aspect-video bg-neutral-800 rounded-2xl overflow-hidden mb-6 relative group">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-60 z-10"></div>
                            <div class="absolute inset-0 flex items-center justify-center p-8 z-20">
                                <div class="w-full h-full bg-darkBg/90 border border-white/10 rounded-xl p-4 transform translate-y-6 group-hover:translate-y-2 transition-transform duration-500 shadow-2xl relative overflow-hidden flex flex-col justify-center items-center text-center">
                                    <i class="ri-heart-2-line text-2xl text-accentEmerald mb-2"></i>
                                    <div class="h-3 bg-white/80 rounded w-28 mb-2"></div>
                                    <div class="h-1.5 bg-white/30 rounded w-16"></div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="text-xs text-accentEmerald font-semibold tracking-wider uppercase">WEDDING INVITATION</span>
                                <h3 class="font-outfit text-2xl text-white font-bold mt-1">Aura Wedding Invitation</h3>
                                <p class="text-neutral-400 text-sm font-light mt-2">Elegant digital invitation complete with RSVP manager, timeline map, and custom soundtrack.</p>
                            </div>
                            <span class="w-12 h-12 rounded-full border border-white/10 flex items-center justify-center text-white group-hover:bg-white group-hover:text-darkBg transition-all">
                                <i class="ri-arrow-right-up-line text-lg"></i>
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Project 4 -->
                <div class="tilt-card-container">
                    <div class="tilt-card interactive-card bg-neutral-900/30 border border-white/5 rounded-3xl p-6 lg:p-8 hover:border-white/10 hover:shadow-2xl hover:shadow-accentIndigo/5 transition-all md:translate-y-8">
                        <div class="aspect-video bg-neutral-800 rounded-2xl overflow-hidden mb-6 relative group">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-60 z-10"></div>
                            <div class="absolute inset-0 flex items-center justify-center p-8 z-20">
                                <div class="w-full h-full bg-darkBg/90 border border-white/10 rounded-xl p-4 transform translate-y-6 group-hover:translate-y-2 transition-transform duration-500 shadow-2xl relative overflow-hidden flex flex-col justify-center items-center text-center">
                                    <i class="ri-cake-2-line text-2xl text-accentIndigo mb-2 animate-bounce"></i>
                                    <div class="h-3 bg-white/80 rounded w-36 mb-2"></div>
                                    <div class="h-1.5 bg-white/30 rounded w-20"></div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-between items-start">
                            <div>
                                <span class="text-xs text-accentIndigo font-semibold tracking-wider uppercase">EVENT INVITATION</span>
                                <h3 class="font-outfit text-2xl text-white font-bold mt-1">Vibe Birthday E-Invite</h3>
                                <p class="text-neutral-400 text-sm font-light mt-2">Energetic, colorful invitation with animated countdown timer and simple RSVP.</p>
                            </div>
                            <span class="w-12 h-12 rounded-full border border-white/10 flex items-center justify-center text-white group-hover:bg-white group-hover:text-darkBg transition-all">
                                <i class="ri-arrow-right-up-line text-lg"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About / Philosophy Section -->
    <section id="about" class="py-32 px-6 md:px-12 lg:px-24 relative z-10 border-t border-white/5 bg-neutral-900/10">
        <div class="max-w-6xl mx-auto">
            <span class="text-neutral-500 text-xs tracking-widest uppercase block mb-3">02 / CORE PHILOSOPHY</span>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 mt-6">
                <div class="lg:col-span-5">
                    <h2 class="font-outfit text-4xl md:text-5xl text-white font-bold leading-tight">
                        Fusing Design Aesthetics with Pure Performance.
                    </h2>
                </div>
                <div class="lg:col-span-7 space-y-6 text-neutral-400 font-light text-base md:text-lg leading-relaxed">
                    <p>
                        I believe that websites shouldn't just present information—they should trigger emotion. By marrying minimalist design with responsive layouts and fluid, purposeful animations, I build digital assets that users love to interact with.
                    </p>
                    <p>
                        Every line of code is written with speed and elegance in mind. Skipping heavy framework bundles where possible, I utilize native technologies like Vanilla JS, GSAP, and light stylesheets to ensure load times remain near-instantaneous.
                    </p>
                    
                    <!-- Tech stack list -->
                    <div class="pt-8 border-t border-white/5 flex flex-wrap gap-3">
                        <span class="px-4 py-2 bg-white/5 rounded-full text-xs font-medium text-white">Laravel 13</span>
                        <span class="px-4 py-2 bg-white/5 rounded-full text-xs font-medium text-white">Tailwind CSS</span>
                        <span class="px-4 py-2 bg-white/5 rounded-full text-xs font-medium text-white">GSAP & ScrollTrigger</span>
                        <span class="px-4 py-2 bg-white/5 rounded-full text-xs font-medium text-white">Vanilla JavaScript</span>
                        <span class="px-4 py-2 bg-white/5 rounded-full text-xs font-medium text-white">UI/UX Prototyping</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact & Footer Section -->
    <section id="contact" class="py-32 px-6 md:px-12 lg:px-24 relative z-10 border-t border-white/5">
        <div class="max-w-5xl mx-auto text-center">
            <span class="text-neutral-500 text-xs tracking-widest uppercase block mb-6">03 / CONTACT ME</span>
            <h2 class="font-outfit text-5xl md:text-7xl lg:text-8xl text-white font-bold leading-none mb-12">
                Let's make something <span class="gradient-text text-transparent bg-clip-text bg-gradient-to-r from-accentIndigo to-accentPink">extraordinary</span>.
            </h2>
            
            <a href="mailto:hello@alexander.com" class="inline-flex items-center gap-4 px-10 py-6 bg-white text-darkBg font-bold text-lg rounded-full interactive-card hover:bg-neutral-200 transition-all mb-16">
                <span>Start a Project</span>
                <i class="ri-arrow-right-line text-xl"></i>
            </a>

            <!-- Foot note -->
            <div class="flex flex-col md:flex-row justify-between items-center pt-16 border-t border-white/5 gap-6">
                <span class="font-outfit font-bold text-lg tracking-tight text-white uppercase">AP.</span>
                <div class="flex gap-8 text-neutral-400 text-sm">
                    <a href="#" class="hover:text-white transition-colors interactive-card">LinkedIn</a>
                    <a href="#" class="hover:text-white transition-colors interactive-card">GitHub</a>
                    <a href="#" class="hover:text-white transition-colors interactive-card">Dribbble</a>
                </div>
                <span class="text-neutral-500 text-xs font-light">© 2026 Alexander Pierce. All rights reserved.</span>
            </div>
        </div>
    </section>

    <!-- Floating Navigation Bar (Futuristic Glass Dock) -->
    <div class="fixed bottom-6 left-1/2 transform -translate-x-1/2 z-50">
        <nav class="glass-nav rounded-full px-6 py-3 flex items-center gap-6 shadow-2xl">
            <a href="#" class="nav-item-custom w-10 h-10 rounded-full flex items-center justify-center text-white hover:bg-white/10 transition-all" title="Home">
                <i class="ri-home-5-line text-lg"></i>
            </a>
            <a href="#works" class="nav-item-custom w-10 h-10 rounded-full flex items-center justify-center text-neutral-400 hover:text-white hover:bg-white/10 transition-all" title="Works">
                <i class="ri-grid-line text-lg"></i>
            </a>
            <a href="#about" class="nav-item-custom w-10 h-10 rounded-full flex items-center justify-center text-neutral-400 hover:text-white hover:bg-white/10 transition-all" title="About">
                <i class="ri-user-line text-lg"></i>
            </a>
            <a href="#contact" class="nav-item-custom w-10 h-10 rounded-full flex items-center justify-center text-neutral-400 hover:text-white hover:bg-white/10 transition-all" title="Contact">
                <i class="ri-mail-line text-lg"></i>
            </a>
        </nav>
    </div>

    <!-- Scripting animations and interaction logic -->
    <script>
        // Check if cursor animations should run (desktop only)
        const isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0;
        
        if (!isTouchDevice) {
            const ring = document.querySelector('.custom-cursor-ring');
            
            // Show cursor only on desktop hover devices
            ring.style.opacity = '1';
            
            let mouseX = 0, mouseY = 0;
            let ringX = 0, ringY = 0;

            document.addEventListener('mousemove', (e) => {
                mouseX = e.clientX;
                mouseY = e.clientY;
            });

            // Ring smooth trailing interpolation
            function animateCursor() {
                ringX += (mouseX - ringX) * 0.12;
                ringY += (mouseY - ringY) * 0.12;
                ring.style.left = ringX + 'px';
                ring.style.top = ringY + 'px';
                requestAnimationFrame(animateCursor);
            }
            animateCursor();

            // Hover reactions
            const interactives = document.querySelectorAll('.interactive-card, a, button, nav a');
            interactives.forEach(item => {
                item.addEventListener('mouseenter', () => {
                    ring.style.width = '60px';
                    ring.style.height = '60px';
                    ring.style.borderColor = 'rgba(99, 102, 241, 0.6)';
                    ring.style.backgroundColor = 'rgba(99, 102, 241, 0.05)';
                });
                item.addEventListener('mouseleave', () => {
                    ring.style.width = '40px';
                    ring.style.height = '40px';
                    ring.style.borderColor = 'rgba(255, 255, 255, 0.3)';
                    ring.style.backgroundColor = 'transparent';
                });
            });

            // Card 3D Tilt Effect
            const cards = document.querySelectorAll('.tilt-card');
            cards.forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left; //x position within the element
                    const y = e.clientY - rect.top;  //y position within the element
                    
                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;
                    
                    // Calculate rotations
                    const rotateY = ((x - centerX) / centerX) * 8; // max 8 deg
                    const rotateX = ((centerY - y) / centerY) * 8; // max 8 deg
                    
                    card.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
                });
                
                card.style.transformStyle = 'preserve-3d';
                
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'rotateX(0deg) rotateY(0deg)';
                });
            });
        }

        // Initialize GSAP Animations
        document.addEventListener('DOMContentLoaded', () => {
            gsap.registerPlugin(ScrollTrigger);

            // Split-text setup
            const splitTexts = document.querySelectorAll('.split-text');
            splitTexts.forEach(textEl => {
                const text = textEl.textContent.trim();
                const words = text.split(/\s+/);
                textEl.innerHTML = words.map(word => {
                    return `<span class="reveal-word"><span class="reveal-char inline-block">${word}</span></span>`;
                }).join('&nbsp;');
            });

            // Hero entrance animation timeline
            const heroTl = gsap.timeline();
            
            heroTl.to('.reveal-char', {
                y: '0%',
                duration: 1.2,
                stagger: 0.08,
                ease: 'power4.out',
                delay: 0.2
            });

            heroTl.to('.hero-subtext', {
                y: 0,
                opacity: 1,
                duration: 1,
                ease: 'power3.out'
            }, '-=0.6');

            heroTl.to('.hero-ctas', {
                y: 0,
                opacity: 1,
                duration: 1,
                ease: 'power3.out'
            }, '-=0.8');

            // Scroll trigger for Works cards
            gsap.from('.tilt-card-container', {
                scrollTrigger: {
                    trigger: '#works',
                    start: 'top 75%',
                    end: 'bottom bottom',
                    toggleActions: 'play none none none'
                },
                y: 60,
                opacity: 0,
                duration: 1.2,
                stagger: 0.2,
                ease: 'power3.out'
            });

            // Scroll trigger for About Section
            gsap.from('#about h2, #about p, #about .pt-8', {
                scrollTrigger: {
                    trigger: '#about',
                    start: 'top 80%',
                    toggleActions: 'play none none none'
                },
                y: 40,
                opacity: 0,
                duration: 1,
                stagger: 0.15,
                ease: 'power3.out'
            });
        });
    </script>
</body>
</html>
