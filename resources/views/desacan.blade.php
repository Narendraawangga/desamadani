<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Desa Cantik — Dashboard 6 Desa Binaan | BPS Kabupaten Kolaka Utara</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Dancing+Script:wght@700&family=Oswald:wght@700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Chart.js 4.4 CDN for Visual Analytics -->
    <script src="/vendor/chart.umd.min.js"></script>
    <script>
        // Cadangan: bila berkas lokal tidak ada di server, muat dari CDN
        if (typeof Chart === 'undefined') {
            document.write('<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"><\/script>');
        }
    </script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        bps: {
                            primary: '#7A0C3C',
                            primaryHover: '#5C082D',
                            primaryLight: '#FFF1F2',
                            rose: '#9F1239',
                            roseAccent: '#BE185D',
                            blush: '#FDA4AF',
                            blushSoft: '#FCE7F3',
                            navy: '#1E1B1E',
                            dark: '#111827',
                            bg: '#FFF9FA',
                            surface: '#FFFFFF',
                            border: '#FCE7F3',
                            text: '#1E1B1E',
                            muted: '#6B7280'
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Script Sistem Autentikasi Akun Resmi 6 Desa DESCAN -->
    <script src="/js/descan-auth.js"></script>
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            line-height: 1.6;
        }

        /* Floating Pill Capsule Navbar (Haven Reference Style) */
        .nav-link {
            position: relative;
            font-weight: 500;
            font-size: 13.5px;
            color: #4b5563;
            padding: 6px 14px;
            border-radius: 9999px;
            transition: all 0.2s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .nav-link:hover {
            color: #0f172a;
            background: rgba(0, 0, 0, 0.04);
        }
        .nav-link.active {
            color: #7A0C3C !important;
            font-weight: 700 !important;
            background: #FFF1F2 !important;
            border: 1px solid rgba(253, 164, 175, 0.6) !important;
            box-shadow: 0 1px 3px rgba(122, 12, 60, 0.08);
        }

        /* Hero */
        .hero-banner {
            background: linear-gradient(135deg, #071b12 0%, #0d3522 55%, #0b2545 100%);
            color: #ffffff;
            position: relative;
            overflow: hidden;
        }

                /* ===== 3D MODERN STATS CARDS (FLAT, SUBTLE & COMPACT ABOVE-THE-FOLD) ===== */
        .stat-card-3d {
            position: relative;
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 12px -3px rgba(15, 23, 42, 0.04), 0 1px 2px rgba(15, 23, 42, 0.02);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            overflow: hidden;
        }
        .stat-card-3d::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--accent-bar, linear-gradient(90deg, #10b981, #059669));
            border-radius: 18px 18px 0 0;
        }
        .stat-card-3d:hover {
            transform: translateY(-4px); /* Subtle hover lift */
            box-shadow: 0 12px 24px -6px rgba(15, 23, 42, 0.08), 0 2px 6px rgba(15, 23, 42, 0.03);
            border-color: #cbd5e1;
        }
        .orb-3d {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.25s ease;
        }
        .stat-card-3d:hover .orb-3d {
            transform: translateY(-1.5px) scale(1.04);
        }

        /* Chart & KPI Cards */
        .card-surface {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 1px 2px rgba(15, 23, 42, 0.02);
            transition: all 0.2s ease;
        }
        .card-surface:hover {
            border-color: #cbd5e1;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.06);
        }

        /* Village Compact Card */
        .village-compact-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .village-compact-card:hover {
            transform: translateY(-3px);
            border-color: #7A0C3C;
            box-shadow: 0 12px 28px -4px rgba(14, 124, 90, 0.12);
        }

        /* Tab Switcher Buttons */
        .tab-btn.active {
            background: #7A0C3C;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(14, 124, 90, 0.25);
        }
        .tab-btn:not(.active) {
            background: transparent;
            color: #64748b;
        }
        .tab-btn:not(.active):hover {
            color: #0f172a;
            background: #f1f5f9;
        }

        /* Filter Pills */
        .pill-filter.active {
            background: #0b2545;
            color: #ffffff;
        }
        .pill-filter:not(.active) {
            background: #ffffff;
            color: #64748b;
            border: 1px solid #e2e8f0;
        }
        .pill-filter:not(.active):hover {
            background: #f8fafc;
            color: #0f172a;
        }

        /* ===== Dashboard grafik ===== */
        .panel-title { display:flex; align-items:center; gap:.5rem; font-size:14px; font-weight:800; color:#0f172a; }
        .panel-title .dot { width:10px; height:10px; border-radius:50%; flex-shrink:0; }
        .panel-sub { font-size:11.5px; color:#64748b; margin-top:.2rem; }
        .panel-pill { font-size:10px; font-weight:800; padding:.2rem .55rem; border-radius:.45rem; white-space:nowrap; }
        .chart-box { position:relative; width:100%; }
        .rank-row .bar { height:10px; border-radius:99px; background:#eef2f6; overflow:hidden; }
        .rank-row .bar > span { display:block; height:100%; border-radius:99px; }
        .insight { display:flex; gap:.75rem; align-items:flex-start; padding:.85rem; border-radius:.9rem; border:1px solid #e2e8f0; background:#f8fafc; }
        .insight .ic { width:34px; height:34px; border-radius:.6rem; display:flex; align-items:center; justify-content:center; font-size:1rem; flex-shrink:0; }

        /* Toast Popup */
        #toastBox {
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.3s ease;
        }

        /* ===== PREMIUM VILLAGE SHOWCASE CARDS ===== */
        .village-showcase-card {
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.4s cubic-bezier(0.16, 1, 0.3, 1), border-color 0.4s ease;
            will-change: transform, box-shadow;
        }

        .village-showcase-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 25px 50px -12px rgba(25, 77, 53, 0.16), 0 0 0 1px rgba(56, 135, 91, 0.3);
            border-color: rgba(56, 135, 91, 0.45);
        }

        .showcase-scroll-reveal {
            opacity: 0;
            transform: translate3d(0, 36px, 0);
            transition: opacity 0.75s cubic-bezier(0.16, 1, 0.3, 1), transform 0.75s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        .showcase-scroll-reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        @media (prefers-reduced-motion: reduce) {
            .showcase-scroll-reveal {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
            }
            .village-showcase-card {
                transition: none !important;
            }
            .village-showcase-card:hover {
                transform: none !important;
            }
        }
    
        /* ============================================================== */
        /* 3D HORIZONTAL TRACK CAROUSEL (6 DESA BERJEJER + BERGERAK KIRI) */
        /* ============================================================== */
        .coverflow-stage {
            perspective: 1200px;
            width: 100%;
            position: relative;
            padding: 30px 0;
            overflow: hidden;
            display: flex;
            justify-content: center;
            touch-action: pan-y;
            user-select: none;
        }

        .coverflow-track {
            display: flex;
            align-items: center;
            gap: 24px;
            transition: transform 500ms ease-out;
            transform: translate3d(0, 0, 0);
            transform-style: preserve-3d;
            will-change: transform;
            padding: 10px 0;
        }

        .coverflow-card {
            position: relative;
            width: 280px;
            height: 440px;
            border-radius: 28px;
            overflow: hidden;
            cursor: pointer;
            flex-shrink: 0;
            will-change: transform;
            transition: transform 500ms ease-out, opacity 500ms ease-out;
            transform-style: preserve-3d;
            box-shadow: 0 12px 28px -8px rgba(0, 0, 0, 0.35);
            background: #0f172a;
            transform: translate3d(0, 0, 0) scale(0.92);
            opacity: 0.9;
        }

        .coverflow-card.active {
            cursor: default;
            transform: translate3d(0, 0, 0) scale(1.08) !important;
            box-shadow: 0 20px 45px -10px rgba(14, 124, 90, 0.5), 0 0 0 2.5px rgba(16, 185, 129, 0.9) !important;
            z-index: 40;
            opacity: 1 !important;
        }

        .coverflow-card.card-left {
            transform: translate3d(0, 0, 0) scale(0.94) rotateY(16deg);
            opacity: 0.92;
            z-index: 30;
        }

        .coverflow-card.card-right {
            transform: translate3d(0, 0, 0) scale(0.94) rotateY(-16deg);
            opacity: 0.92;
            z-index: 30;
        }

        .coverflow-card.card-far-left {
            transform: translate3d(0, 0, 0) scale(0.85) rotateY(26deg);
            opacity: 0.82;
            z-index: 20;
        }

        .coverflow-card.card-far-right {
            transform: translate3d(0, 0, 0) scale(0.85) rotateY(-26deg);
            opacity: 0.82;
            z-index: 20;
        }

        .coverflow-card img.card-bg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease-out;
        }

        .coverflow-card:hover img.card-bg {
            transform: scale(1.05);
        }

        .coverflow-card .card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, 
                rgba(2, 6, 23, 0.92) 0%, 
                rgba(15, 23, 42, 0.40) 45%, 
                rgba(15, 23, 42, 0.05) 70%, 
                transparent 100%);
            pointer-events: none;
        }

        .coverflow-card .card-content {
            position: relative;
            z-index: 10;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 1.35rem;
        }

        @media (max-width: 640px) {
            .coverflow-stage {
                padding: 15px 0;
            }
            .coverflow-track {
                gap: 16px;
            }
            .coverflow-card {
                width: 250px;
                height: 400px;
                border-radius: 22px;
            }
            .coverflow-card .card-content {
                padding: 1.1rem;
            }
        }




        .font-handwriting {
            font-family: 'Caveat', 'Dancing Script', cursive, sans-serif;
        }
        .font-condensed {
            font-family: 'Oswald', sans-serif;
            letter-spacing: 0.05em;
        }

</style>
</head>
<body class="min-h-screen flex flex-col justify-between selection:bg-emerald-200 selection:text-emerald-950">

    <!-- ============================================================== -->
    <!-- FLOATING CAPSULE NAVBAR (PRESISI SEPERTI GAMBAR REFERENSI HAVEN)-->
    <!-- ============================================================== -->
    <header class="fixed top-3 sm:top-5 z-50 left-1/2 -translate-x-1/2 w-[94%] max-w-5xl transition-all duration-300">
        <div class="bg-white/95 backdrop-blur-md border border-slate-200/80 rounded-full px-3.5 sm:px-6 py-2 sm:py-2.5 shadow-[0_10px_35px_rgba(0,0,0,0.07)] flex items-center justify-between gap-3 sm:gap-6">
            
            <!-- Sisi Kiri: Logo & Brand (Persis seperti Ikon Geometris + Haven) -->
            <a href="/descan" class="flex items-center gap-2.5 group shrink-0 select-none">
                <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-[#7A0C3C] via-[#9F1239] to-[#BE185D] text-white flex items-center justify-center font-black text-sm shadow-xs group-hover:scale-105 transition-transform">
                    <i class="bi bi-flower1 text-[#FCE7F3] text-base"></i>
                </div>
                <div class="flex items-center gap-1.5">
                    <span class="text-slate-900 font-extrabold text-[15px] sm:text-base tracking-tight group-hover:text-[#7A0C3C] transition-colors">Descan</span>
                    <span class="hidden xl:inline text-[9px] font-black uppercase tracking-wider px-2 py-0.5 rounded-full bg-[#FFF1F2] text-[#7A0C3C] border border-[#FDA4AF]/50">Desa Cantik</span>
                </div>
            </a>

            <!-- Sisi Tengah: Menu Navigasi Horizontal (Home, Usecases, Pricing, Careers, Contact) -->
            <nav id="descanNavLinks" class="hidden md:flex items-center gap-1 lg:gap-2">
                <a href="#beranda" class="nav-link">
                    Beranda
                </a>
                <a href="#dashboard" class="nav-link active">
                    Dashboard
                </a>
                <a href="#desa" class="nav-link">
                    6 Desa Binaan
                </a>
                <a href="#output" class="nav-link">
                    Output
                </a>
                <a href="#galeri" onclick="openDescanGaleriModal(event)" class="nav-link cursor-pointer">
                    Galeri
                </a>
            </nav>

            <!-- Sisi Kanan: Tombol Login Kapsul Hitam (Persis seperti Gambar Referensi) -->
            <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
                <!-- Tautan Balik ke Portal Utama Desa Madani -->
                <a href="/portal" class="hidden lg:inline-flex items-center gap-1 text-[11px] font-semibold text-slate-500 hover:text-[#7A0C3C] transition-colors px-2 py-1" title="Kembali ke Portal Utama Desa Madani">
                    <i class="bi bi-arrow-left text-xs"></i>
                    <span>Portal Madani</span>
                </a>

                <!-- Tombol Login Kapsul Hitam Presisi Sesuai Referensi -->
                <a href="/descan/login" class="rounded-full bg-[#1E1B1E] hover:bg-[#7A0C3C] text-white font-semibold text-xs sm:text-[13px] px-5 py-1.5 sm:px-6 sm:py-2 transition-all shadow-sm hover:shadow-md active:scale-95 flex items-center justify-center">
                    <span>Login</span>
                </a>

                <!-- Mobile Hamburger Toggle Button -->
                <button type="button" onclick="toggleMobileDescanPillNav()" class="md:hidden w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center text-lg transition cursor-pointer" aria-label="Toggle Navigation">
                    <i class="bi bi-list" id="mobileNavToggleIcon"></i>
                </button>
            </div>

        </div>

        <!-- Mobile Floating Menu Dropdown (Animasi Halus & Responsif) -->
        <div id="mobileDescanDropdown" class="hidden md:hidden mt-2 p-3 bg-white/95 backdrop-blur-md border border-slate-200/90 rounded-2xl shadow-xl space-y-1 animate-in fade-in slide-in-from-top-2 duration-200">
            <a href="#beranda" onclick="toggleMobileDescanPillNav()" class="block px-4 py-2 rounded-xl text-slate-700 hover:text-[#7A0C3C] hover:bg-[#FFF1F2] font-semibold text-xs transition">Beranda</a>
            <a href="#dashboard" onclick="toggleMobileDescanPillNav()" class="block px-4 py-2 rounded-xl text-slate-700 hover:text-[#7A0C3C] hover:bg-[#FFF1F2] font-semibold text-xs transition">Dashboard &amp; Grafik</a>
            <a href="#desa" onclick="toggleMobileDescanPillNav()" class="block px-4 py-2 rounded-xl text-slate-700 hover:text-[#7A0C3C] hover:bg-[#FFF1F2] font-semibold text-xs transition">6 Desa Binaan</a>
            <a href="#output" onclick="toggleMobileDescanPillNav()" class="block px-4 py-2 rounded-xl text-slate-700 hover:text-[#7A0C3C] hover:bg-[#FFF1F2] font-semibold text-xs transition">Output Program</a>
            <a href="#galeri" onclick="openDescanGaleriModal(event); toggleMobileDescanPillNav();" class="block px-4 py-2 rounded-xl text-slate-700 hover:text-[#7A0C3C] hover:bg-[#FFF1F2] font-semibold text-xs transition">Galeri Kegiatan</a>
            <div class="border-t border-slate-100 pt-1.5 mt-1">
                <a href="/portal" class="block px-4 py-2 rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-50 font-semibold text-xs transition flex items-center gap-1.5">
                    <i class="bi bi-arrow-left-circle"></i>
                    <span>Kembali ke Portal Desa Madani</span>
                </a>
            </div>
        </div>
    </header>

    <!-- ============================================================== -->
    <!-- KANVAS UTAMA POLOS (SIAP DITATA ULANG UNTUK DASHBOARD)       -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- MAIN HERO & DASHBOARD SECTIONS (HAVEN CONCEPT + INDONESIAN VILLAGE) -->
    <!-- ============================================================== -->
    <main id="mainPortalLanding" class="w-full">

        <!-- ============================================================== -->
        <!-- 1. HERO SECTION: HAVEN STYLE WITH INDONESIAN VILLAGE BACKDROP  -->
        <!-- ============================================================== -->
        <section id="beranda" class="relative w-full h-screen min-h-screen flex flex-col justify-between items-center overflow-hidden pt-24 sm:pt-28 pb-8 sm:pb-10 select-none">
            
            <!-- Aerial Drone Indonesian Village Photo (media_1795658320988_cb236b82.jpg) -->
            <div class="absolute inset-0 bg-cover bg-center pointer-events-none transition-transform duration-1000 scale-102 hover:scale-100" style="background-image: url('/images/desa-cantik-hero.jpg');"></div>
            
            <!-- Soft Atmospheric Sky Gradient (Natural, clear & subtle without thick white fog) -->
            <div class="absolute inset-0 bg-gradient-to-b from-black/25 via-transparent to-slate-950/45 pointer-events-none"></div>

            <!-- Ambient Sunrise Glow (Nuansa Sunrise Keemasan Sesuai Gambar Referensi) -->
            <div class="absolute right-[5%] sm:right-[15%] top-[25%] sm:top-[30%] w-64 sm:w-96 h-64 sm:h-96 rounded-full bg-amber-400/25 blur-3xl pointer-events-none mix-blend-screen"></div>
            <div class="absolute right-[8%] sm:right-[18%] top-[28%] sm:top-[33%] w-28 sm:w-44 h-28 sm:h-44 rounded-full bg-amber-200/30 blur-2xl pointer-events-none mix-blend-screen"></div>

            <!-- Spacer Top (Push center content down gracefully) -->
            <div class="h-4 sm:h-8"></div>

            <!-- Center Content (Presisi Layout Poster: Welcome to [Cursive Teal] + DESA MADANI [Golden Ochre]) -->
            <div class="relative z-10 w-full max-w-4xl mx-auto px-6 text-center space-y-3 sm:space-y-4 my-auto animate-in fade-in zoom-in-95 duration-700">
                
                <!-- Typographic Hero: 'Welcome to' in Cursive Script + 'DESA MADANI' in Grand Golden Condensed -->
                <div class="relative inline-block mx-auto select-none pt-1 sm:pt-3">
                    <div class="font-handwriting text-3xl sm:text-5xl md:text-6xl text-[#0284c7] sm:text-[#06b6d4] font-bold -rotate-3 sm:-rotate-4 tracking-normal drop-shadow-[0_2px_8px_rgba(0,0,0,0.5)] mb-[-0.65rem] sm:mb-[-1.1rem] text-left pl-3 sm:pl-6">
                        Welcome to
                    </div>
                    <h1 class="font-condensed text-5xl sm:text-7xl md:text-9xl font-black text-[#d4a373] tracking-widest uppercase leading-none drop-shadow-[0_6px_28px_rgba(0,0,0,0.55)]">
                        DESA CANTIK
                    </h1>
                </div>


                <!-- Subtitle (Kedaulatan data statistik...) -->
                <p class="text-xs sm:text-base text-white/95 max-w-xl mx-auto font-medium leading-relaxed drop-shadow-[0_2px_8px_rgba(0,0,0,0.7)]">
                    Kedaulatan data statistik berkualitas membangun desa mandiri, berdaya, dan berkelanjutan di Kabupaten Kolaka Utara.
                </p>

                <!-- Two Rounded Pill CTA Buttons (Get Started & Watch Demo style - Clean & High Contrast) -->
                <div class="flex flex-wrap items-center justify-center gap-3 sm:gap-4 pt-2">
                    <a href="#dashboard" class="rounded-full bg-white hover:bg-slate-50 text-slate-900 font-bold text-xs sm:text-sm px-6 py-3 sm:px-7 sm:py-3.5 shadow-md hover:shadow-lg transition-all active:scale-95 flex items-center gap-2 border border-slate-200/80 group">
                        <span>Jelajahi Data</span>
                        <i class="bi bi-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="/descan/menu?desa=kamisi" class="inline-flex items-center gap-2 text-xs sm:text-sm font-bold text-white hover:text-amber-300 transition-all px-4 py-3 group drop-shadow-md">
                        <i class="bi bi-play-circle-fill text-amber-400 group-hover:text-amber-300 text-lg transition-colors"></i>
                        <span>Buka Menu Lengkap</span>
                    </a>
                </div>

            </div>

            <!-- Bottom Floating Pill Scroll Button (SCROLL ↓ style - Pinned to bottom fold) -->
            <div class="relative z-10 pt-4">
                <a href="#dashboard" class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-black/30 hover:bg-black/50 text-white text-[11px] font-bold tracking-widest uppercase border border-white/20 backdrop-blur-md transition-all shadow-md active:scale-95">
                    <span>SCROLL</span>
                    <i class="bi bi-arrow-down text-xs"></i>
                </a>
            </div>

        </section>

        <!-- ============================================================== -->
        <!-- 2. DASHBOARD SECTION (METRICS & COMPARATIVE CHARTS)            -->
        <!-- ============================================================== -->
        <section id="dashboard" class="scroll-mt-24 w-full max-w-6xl mx-auto px-6 lg:px-10 py-16 sm:py-20 space-y-12">
            
            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <span class="px-3 py-1 rounded-full bg-[#FFF1F2] text-[#7A0C3C] text-[11px] font-black uppercase tracking-wider border border-[#FDA4AF]/60">
                    Satu Data Desa Binaan
                </span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Dashboard Statistik Desa Cantik
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                    Sintesis data komparatif 44 variabel potensi desa (PODES 2025) di 6 desa binaan BPS Kabupaten Kolaka Utara.
                </p>
            </div>

            <!-- 4 Quick Metric Cards (Wine, Rose, & Amber Keemasan) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-2xs hover:shadow-md transition group">
                    <div class="text-[10.5px] font-black text-slate-400 uppercase tracking-wider">Desa Binaan</div>
                    <div class="text-2xl sm:text-3xl font-black text-[#7A0C3C] mt-1.5">6 Desa</div>
                    <div class="text-[11px] text-slate-500 mt-1">Kec. Kodeoha &amp; Tiwu</div>
                </div>
                <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-2xs hover:shadow-md transition group">
                    <div class="text-[10.5px] font-black text-slate-400 uppercase tracking-wider">Kepala Keluarga</div>
                    <div class="text-2xl sm:text-3xl font-black text-slate-900 mt-1.5">2.426 KK</div>
                    <div class="text-[11px] text-emerald-700 font-bold mt-1">100% Terdata Lengkap</div>
                </div>
                <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-2xs hover:shadow-md transition group">
                    <div class="text-[10.5px] font-black text-slate-400 uppercase tracking-wider">Jumlah Penduduk</div>
                    <div class="text-2xl sm:text-3xl font-black text-blue-700 mt-1.5">8.734 Jiwa</div>
                    <div class="text-[11px] text-slate-500 mt-1">Cakupan Kependudukan</div>
                </div>
                <div class="p-5 rounded-2xl bg-white border border-slate-200 shadow-2xs hover:shadow-md transition group">
                    <div class="text-[10.5px] font-black text-slate-400 uppercase tracking-wider">Evaluasi Mandiri LKE</div>
                    <div class="text-2xl sm:text-3xl font-black text-amber-600 mt-1.5">88.50</div>
                    <div class="text-[11px] text-amber-700 font-bold mt-1">Predikat: Sangat Baik</div>
                </div>
            </div>

            <!-- Interactive Comparison Charts Card -->
            <div class="p-6 sm:p-8 rounded-3xl bg-white border border-slate-200 shadow-2xs space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                    <div>
                        <h3 class="text-base sm:text-lg font-black text-slate-900">Komparasi Pemenuhan 44 Indikator PODES 2025</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Persentase kelengkapan variabel statistik sektoral per desa binaan BPS Kolut</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-300 text-xs font-bold w-max">
                        Status: Verifikasi BPS Selesai
                    </span>
                </div>

                <!-- 6 Progress Bars Comparison -->
                <div class="space-y-4">
                    <!-- Kamisi -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-800">Desa Kamisi (Kodeoha)</span>
                            <span class="font-extrabold text-[#7A0C3C]">98% • 43/44 Terisi</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden p-0.5">
                            <div class="bg-gradient-to-r from-[#7A0C3C] to-[#BE185D] h-full rounded-full transition-all duration-700" style="width: 98%"></div>
                        </div>
                    </div>
                    <!-- Mala-Mala -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-800">Kelurahan Mala-Mala (Kodeoha)</span>
                            <span class="font-extrabold text-[#7A0C3C]">93% • 41/44 Terisi</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden p-0.5">
                            <div class="bg-gradient-to-r from-[#7A0C3C] to-[#BE185D] h-full rounded-full transition-all duration-700" style="width: 93%"></div>
                        </div>
                    </div>
                    <!-- Lapolu -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-800">Desa Lapolu (Tiwu)</span>
                            <span class="font-extrabold text-blue-700">86% • 38/44 Terisi</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden p-0.5">
                            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 h-full rounded-full transition-all duration-700" style="width: 86%"></div>
                        </div>
                    </div>
                    <!-- Tanggeawo -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-800">Desa Tanggeawo (Tiwu)</span>
                            <span class="font-extrabold text-blue-700">82% • 36/44 Terisi</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden p-0.5">
                            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 h-full rounded-full transition-all duration-700" style="width: 82%"></div>
                        </div>
                    </div>
                    <!-- Mattiro Bulu -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-800">Desa Mattiro Bulu (Tiwu)</span>
                            <span class="font-extrabold text-amber-700">77% • 34/44 Terisi</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden p-0.5">
                            <div class="bg-gradient-to-r from-amber-500 to-orange-500 h-full rounded-full transition-all duration-700" style="width: 77%"></div>
                        </div>
                    </div>
                    <!-- Koroha -->
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-bold text-slate-800">Desa Koroha (Kodeoha)</span>
                            <span class="font-extrabold text-amber-700">68% • 30/44 Terisi</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden p-0.5">
                            <div class="bg-gradient-to-r from-amber-500 to-orange-500 h-full rounded-full transition-all duration-700" style="width: 68%"></div>
                        </div>
                    </div>
                </div>
            </div>

        </section>

        <!-- ============================================================== -->
        <!-- 3. 6 DESA BINAAN DIRECTORY SECTION (PREMIUM VILLAGE SHOWCASE)  -->
        <!-- ============================================================== -->
        <section id="desa" class="w-full bg-gradient-to-b from-[#F5F9F6] via-white to-slate-50/80 border-y border-slate-200/80 py-16 sm:py-24 relative overflow-hidden">
            
            <!-- Ambient Subtle Background Elements -->
            <div class="pointer-events-none absolute -top-40 -right-40 w-96 h-96 bg-[#DCEFE3]/40 rounded-full blur-3xl z-0"></div>
            <div class="pointer-events-none absolute -bottom-40 -left-40 w-96 h-96 bg-[#A8C8B1]/25 rounded-full blur-3xl z-0"></div>

            <div class="w-full max-w-7xl mx-auto px-5 sm:px-8 lg:px-12 space-y-12 relative z-10">
                
                <!-- Section Header with Enhanced Typography & Executive Summary Chips -->
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 pb-6 border-b border-slate-200/80">
                    <div class="space-y-3 max-w-2xl">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#DCEFE3] text-[#194D35] text-xs font-black uppercase tracking-wider border border-[#A8C8B1]/80 shadow-2xs">
                            <i class="bi bi-geo-alt-fill text-[#246B45]"></i>
                            <span>Direktori Wilayah Binaan Resmi BPS</span>
                        </div>
                        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                            6 Desa Percontohan <span class="bg-gradient-to-r from-[#194D35] via-[#246B45] to-[#38875B] bg-clip-text text-transparent">Desa Cantik</span>
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed font-medium">
                            Jelajahi monografi terpadu, sintesis 44 variabel PODES, literasi aparatur desa, serta bukti dukung implementasi Satu Data Indonesia di 6 lokus binaan percontohan BPS Kabupaten Kolaka Utara.
                        </p>
                    </div>

                    <!-- Quick Aggregate Summary Chips -->
                    <div class="flex items-center gap-2 sm:gap-3 flex-wrap">
                        <div class="px-4 py-2.5 rounded-2xl bg-white border border-slate-200/80 shadow-2xs text-center flex-1 sm:flex-initial">
                            <div class="text-[10px] font-extrabold uppercase text-slate-400">Total Binaan</div>
                            <div class="text-base sm:text-lg font-black text-[#246B45]">6 Desa</div>
                        </div>
                        <div class="px-4 py-2.5 rounded-2xl bg-white border border-slate-200/80 shadow-2xs text-center flex-1 sm:flex-initial">
                            <div class="text-[10px] font-extrabold uppercase text-slate-400">Kecamatan</div>
                            <div class="text-base sm:text-lg font-black text-slate-800">2 Wilayah</div>
                        </div>
                        <div class="px-4 py-2.5 rounded-2xl bg-white border border-slate-200/80 shadow-2xs text-center flex-1 sm:flex-initial">
                            <div class="text-[10px] font-extrabold uppercase text-slate-400">Total Penduduk</div>
                            <div class="text-base sm:text-lg font-black text-slate-800">6.872 Jiwa</div>
                        </div>
                        <div class="px-4 py-2.5 rounded-2xl bg-[#DCEFE3]/60 border border-[#A8C8B1] shadow-2xs text-center flex-1 sm:flex-initial">
                            <div class="text-[10px] font-extrabold uppercase text-[#194D35]">Rata Capaian</div>
                            <div class="text-base sm:text-lg font-black text-[#194D35]">84.0%</div>
                        </div>
                    </div>
                </div>

                <!-- Grid 6 Premium Village Showcase Cards (1 Col Mobile, 2 Col Tablet, 3 Col Desktop) -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                    
                    <!-- 1. DESA KAMISI (Kec. Kodeoha - Pesisir & Bahari Mandiri) -->
                    <div class="showcase-scroll-reveal village-showcase-card group relative flex flex-col justify-between bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-2xl hover:border-[#38875B]/40 transition-all duration-500 overflow-hidden" data-stagger="0">
                        <div>
                            <!-- Top Photo 16:9 with Cinematic Overlays -->
                            <div class="relative w-full aspect-[16/9] overflow-hidden bg-slate-900">
                                <img src="/images/desa/kamisi.jpg" 
                                     alt="Panorama Desa Kamisi" 
                                     loading="lazy" 
                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80';"
                                     class="w-full h-full object-cover object-center transform transition-transform duration-700 ease-out group-hover:scale-108 group-hover:rotate-[0.5deg]">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/25 to-black/20 pointer-events-none"></div>

                                <!-- Floating Badges: Kecamatan & LKE Status -->
                                <div class="absolute top-3.5 inset-x-3.5 flex items-center justify-between z-10">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-950/60 backdrop-blur-md text-white text-[11px] font-bold border border-white/20 shadow-xs">
                                        <i class="bi bi-geo-alt-fill text-cyan-400 text-xs"></i>
                                        <span>Kec. Kodeoha</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/25 backdrop-blur-md text-emerald-300 text-[11px] font-extrabold border border-emerald-400/40 shadow-xs">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                        <span>98% Selesai</span>
                                    </span>
                                </div>

                                <!-- Bottom Overlay: Potensi Chips & Pillar Count -->
                                <div class="absolute bottom-3 inset-x-3.5 z-10 flex items-center justify-between">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg bg-white/15 backdrop-blur-sm text-slate-100 text-[10.5px] font-semibold border border-white/15">
                                        <i class="bi bi-water text-cyan-300 text-xs"></i> Bahari Mandiri
                                    </span>
                                    <span class="text-[10px] font-bold text-slate-300 tracking-wider uppercase">
                                        43/44 Indikator
                                    </span>
                                </div>
                            </div>

                            <!-- Card Body Information -->
                            <div class="p-5 sm:p-6 space-y-4">
                                <!-- Identitas & Karakteristik -->
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-xl font-black text-slate-900 group-hover:text-[#246B45] transition-colors tracking-tight flex items-center gap-2">
                                            <span>Desa Kamisi</span>
                                            <i class="bi bi-patch-check-fill text-[#246B45] text-base" title="Desa Cantik Terverifikasi BPS"></i>
                                        </h3>
                                        <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md bg-[#DCEFE3] text-[#194D35] border border-[#A8C8B1]/60">
                                            Pesisir
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed font-medium line-clamp-2">
                                        Sentra armada nelayan teri nasi Teluk Bone, penjemuran tradisional pesisir, serta perkebunan kakao rakyat produktif.
                                    </p>
                                </div>

                                <!-- Mini Information Cards (KK, Jiwa, IMK) -->
                                <div class="grid grid-cols-3 gap-2.5 pt-1">
                                    <div class="p-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200/70 hover:bg-slate-100/80 transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-slate-400 font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-houses-fill text-slate-500"></i>
                                            <span>KK</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-slate-800">394</div>
                                        <div class="text-[9px] text-slate-400 font-medium">Keluarga</div>
                                    </div>

                                    <div class="p-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200/70 hover:bg-slate-100/80 transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-slate-400 font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-people-fill text-slate-500"></i>
                                            <span>Jiwa</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-slate-800">1.576</div>
                                        <div class="text-[9px] text-slate-400 font-medium">Penduduk</div>
                                    </div>

                                    <div class="p-2.5 rounded-2xl bg-[#F0FDF4] border border-[#D1DCD3] hover:bg-[#E6F4EA] transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-[#246B45] font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-shop-window text-[#246B45]"></i>
                                            <span>IMK</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-[#194D35]">14</div>
                                        <div class="text-[9px] text-[#38875B] font-bold">Unit Usaha</div>
                                    </div>
                                </div>

                                <!-- Progress Bar Program Desa Cantik -->
                                <div class="space-y-1.5 pt-1">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-[11px] font-bold text-slate-600 flex items-center gap-1.5">
                                            <i class="bi bi-check2-circle text-[#246B45]"></i> Kepatuhan Desa Cantik
                                        </span>
                                        <span class="text-xs font-black text-[#194D35]">98% Selesai</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden p-0.5 border border-slate-200/80">
                                        <div class="h-full rounded-full bg-gradient-to-r from-[#16A34A] to-[#22C55E] transition-all duration-1000 ease-out shadow-xs" style="width: 98%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Action Button -->
                        <div class="p-5 sm:p-6 pt-0">
                            <div class="pt-3 border-t border-slate-100">
                                <a href="/descan/menu?desa=kamisi" 
                                   onclick="navigateToVillage(event, '/descan/menu?desa=kamisi')" 
                                   class="group/btn relative w-full py-3 px-4 rounded-2xl bg-gradient-to-r from-[#194D35] via-[#246B45] to-[#194D35] hover:from-[#246B45] hover:to-[#38875B] text-white font-extrabold text-xs sm:text-sm transition-all duration-300 flex items-center justify-center gap-2 shadow-sm hover:shadow-lg active:scale-[0.99] cursor-pointer overflow-hidden">
                                    <span class="relative z-10">Buka Portal Desa Kamisi</span>
                                    <i class="bi bi-arrow-right text-sm transition-transform duration-300 group-hover/btn:translate-x-1.5 relative z-10"></i>
                                    <div class="absolute inset-0 bg-white/10 opacity-0 group-hover/btn:opacity-100 transition-opacity pointer-events-none"></div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- 2. KELURAHAN MALA-MALA (Kec. Kodeoha - Perkotaan & Sentra Tata Kelola) -->
                    <div class="showcase-scroll-reveal village-showcase-card group relative flex flex-col justify-between bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-2xl hover:border-[#38875B]/40 transition-all duration-500 overflow-hidden" data-stagger="100">
                        <div>
                            <!-- Top Photo 16:9 with Cinematic Overlays -->
                            <div class="relative w-full aspect-[16/9] overflow-hidden bg-slate-900">
                                <img src="/images/desa/malamala.jpg" 
                                     alt="Panorama Kelurahan Mala-Mala" 
                                     loading="lazy" 
                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=800&q=80';"
                                     class="w-full h-full object-cover object-center transform transition-transform duration-700 ease-out group-hover:scale-108 group-hover:rotate-[0.5deg]">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/25 to-black/20 pointer-events-none"></div>

                                <!-- Floating Badges: Kecamatan & LKE Status -->
                                <div class="absolute top-3.5 inset-x-3.5 flex items-center justify-between z-10">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-950/60 backdrop-blur-md text-white text-[11px] font-bold border border-white/20 shadow-xs">
                                        <i class="bi bi-geo-alt-fill text-cyan-400 text-xs"></i>
                                        <span>Kec. Kodeoha</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/25 backdrop-blur-md text-emerald-300 text-[11px] font-extrabold border border-emerald-400/40 shadow-xs">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                        <span>93% Selesai</span>
                                    </span>
                                </div>

                                <!-- Bottom Overlay: Potensi Chips & Pillar Count -->
                                <div class="absolute bottom-3 inset-x-3.5 z-10 flex items-center justify-between">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg bg-white/15 backdrop-blur-sm text-slate-100 text-[10.5px] font-semibold border border-white/15">
                                        <i class="bi bi-building text-emerald-300 text-xs"></i> Perkotaan Mandiri
                                    </span>
                                    <span class="text-[10px] font-bold text-slate-300 tracking-wider uppercase">
                                        41/44 Indikator
                                    </span>
                                </div>
                            </div>

                            <!-- Card Body Information -->
                            <div class="p-5 sm:p-6 space-y-4">
                                <!-- Identitas & Karakteristik -->
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-xl font-black text-slate-900 group-hover:text-[#246B45] transition-colors tracking-tight flex items-center gap-2">
                                            <span>Kel. Mala-Mala</span>
                                            <i class="bi bi-patch-check-fill text-[#246B45] text-base" title="Desa Cantik Terverifikasi BPS"></i>
                                        </h3>
                                        <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md bg-[#DCEFE3] text-[#194D35] border border-[#A8C8B1]/60">
                                            Pilot Utama
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed font-medium line-clamp-2">
                                        Pusat administrasi kependudukan terpadu digital presisi, tata kelola data satu pintu, dan sentra komersial terintegrasi.
                                    </p>
                                </div>

                                <!-- Mini Information Cards (KK, Jiwa, IMK) -->
                                <div class="grid grid-cols-3 gap-2.5 pt-1">
                                    <div class="p-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200/70 hover:bg-slate-100/80 transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-slate-400 font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-houses-fill text-slate-500"></i>
                                            <span>KK</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-slate-800">318</div>
                                        <div class="text-[9px] text-slate-400 font-medium">Keluarga</div>
                                    </div>

                                    <div class="p-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200/70 hover:bg-slate-100/80 transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-slate-400 font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-people-fill text-slate-500"></i>
                                            <span>Jiwa</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-slate-800">1.272</div>
                                        <div class="text-[9px] text-slate-400 font-medium">Penduduk</div>
                                    </div>

                                    <div class="p-2.5 rounded-2xl bg-[#F0FDF4] border border-[#D1DCD3] hover:bg-[#E6F4EA] transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-[#246B45] font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-shop-window text-[#246B45]"></i>
                                            <span>IMK</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-[#194D35]">2</div>
                                        <div class="text-[9px] text-[#38875B] font-bold">Unit Usaha</div>
                                    </div>
                                </div>

                                <!-- Progress Bar Program Desa Cantik -->
                                <div class="space-y-1.5 pt-1">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-[11px] font-bold text-slate-600 flex items-center gap-1.5">
                                            <i class="bi bi-check2-circle text-[#246B45]"></i> Kepatuhan Desa Cantik
                                        </span>
                                        <span class="text-xs font-black text-[#194D35]">93% Selesai</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden p-0.5 border border-slate-200/80">
                                        <div class="h-full rounded-full bg-gradient-to-r from-[#16A34A] to-[#22C55E] transition-all duration-1000 ease-out shadow-xs" style="width: 93%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Action Button -->
                        <div class="p-5 sm:p-6 pt-0">
                            <div class="pt-3 border-t border-slate-100">
                                <a href="/descan/menu?desa=malamala" 
                                   onclick="navigateToVillage(event, '/descan/menu?desa=malamala')" 
                                   class="group/btn relative w-full py-3 px-4 rounded-2xl bg-gradient-to-r from-[#194D35] via-[#246B45] to-[#194D35] hover:from-[#246B45] hover:to-[#38875B] text-white font-extrabold text-xs sm:text-sm transition-all duration-300 flex items-center justify-center gap-2 shadow-sm hover:shadow-lg active:scale-[0.99] cursor-pointer overflow-hidden">
                                    <span class="relative z-10">Buka Portal Mala-Mala</span>
                                    <i class="bi bi-arrow-right text-sm transition-transform duration-300 group-hover/btn:translate-x-1.5 relative z-10"></i>
                                    <div class="absolute inset-0 bg-white/10 opacity-0 group-hover/btn:opacity-100 transition-opacity pointer-events-none"></div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- 3. DESA LAPOLU (Kec. Tiwu - Agro Mandiri & Perkebunan Cengkeh/Nilam) -->
                    <div class="showcase-scroll-reveal village-showcase-card group relative flex flex-col justify-between bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-2xl hover:border-[#38875B]/40 transition-all duration-500 overflow-hidden" data-stagger="200">
                        <div>
                            <!-- Top Photo 16:9 with Cinematic Overlays -->
                            <div class="relative w-full aspect-[16/9] overflow-hidden bg-slate-900">
                                <img src="/images/desa/lapolu.jpg" 
                                     alt="Panorama Desa Lapolu" 
                                     loading="lazy" 
                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=800&q=80';"
                                     class="w-full h-full object-cover object-center transform transition-transform duration-700 ease-out group-hover:scale-108 group-hover:rotate-[0.5deg]">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/25 to-black/20 pointer-events-none"></div>

                                <!-- Floating Badges: Kecamatan & LKE Status -->
                                <div class="absolute top-3.5 inset-x-3.5 flex items-center justify-between z-10">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-950/60 backdrop-blur-md text-white text-[11px] font-bold border border-white/20 shadow-xs">
                                        <i class="bi bi-geo-alt-fill text-emerald-400 text-xs"></i>
                                        <span>Kec. Tiwu</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-500/25 backdrop-blur-md text-emerald-300 text-[11px] font-extrabold border border-emerald-400/40 shadow-xs">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                        <span>86% Selesai</span>
                                    </span>
                                </div>

                                <!-- Bottom Overlay: Potensi Chips & Pillar Count -->
                                <div class="absolute bottom-3 inset-x-3.5 z-10 flex items-center justify-between">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg bg-white/15 backdrop-blur-sm text-slate-100 text-[10.5px] font-semibold border border-white/15">
                                        <i class="bi bi-flower1 text-amber-300 text-xs"></i> Agro Cengkeh & Nilam
                                    </span>
                                    <span class="text-[10px] font-bold text-slate-300 tracking-wider uppercase">
                                        38/44 Indikator
                                    </span>
                                </div>
                            </div>

                            <!-- Card Body Information -->
                            <div class="p-5 sm:p-6 space-y-4">
                                <!-- Identitas & Karakteristik -->
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-xl font-black text-slate-900 group-hover:text-[#246B45] transition-colors tracking-tight flex items-center gap-2">
                                            <span>Desa Lapolu</span>
                                            <i class="bi bi-patch-check-fill text-[#246B45] text-base" title="Desa Cantik Terverifikasi BPS"></i>
                                        </h3>
                                        <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md bg-[#DCEFE3] text-[#194D35] border border-[#A8C8B1]/60">
                                            Agroindustri
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed font-medium line-clamp-2">
                                        Perkebunan cengkeh perbukitan yang asri, penyulingan minyak atsiri nilam ekspor, serta lumbung persawahan irigasi.
                                    </p>
                                </div>

                                <!-- Mini Information Cards (KK, Jiwa, IMK) -->
                                <div class="grid grid-cols-3 gap-2.5 pt-1">
                                    <div class="p-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200/70 hover:bg-slate-100/80 transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-slate-400 font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-houses-fill text-slate-500"></i>
                                            <span>KK</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-slate-800">321</div>
                                        <div class="text-[9px] text-slate-400 font-medium">Keluarga</div>
                                    </div>

                                    <div class="p-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200/70 hover:bg-slate-100/80 transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-slate-400 font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-people-fill text-slate-500"></i>
                                            <span>Jiwa</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-slate-800">1.264</div>
                                        <div class="text-[9px] text-slate-400 font-medium">Penduduk</div>
                                    </div>

                                    <div class="p-2.5 rounded-2xl bg-[#F0FDF4] border border-[#D1DCD3] hover:bg-[#E6F4EA] transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-[#246B45] font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-shop-window text-[#246B45]"></i>
                                            <span>IMK</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-[#194D35]">75</div>
                                        <div class="text-[9px] text-[#38875B] font-bold">Unit Usaha</div>
                                    </div>
                                </div>

                                <!-- Progress Bar Program Desa Cantik -->
                                <div class="space-y-1.5 pt-1">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-[11px] font-bold text-slate-600 flex items-center gap-1.5">
                                            <i class="bi bi-check2-circle text-[#246B45]"></i> Kepatuhan Desa Cantik
                                        </span>
                                        <span class="text-xs font-black text-[#194D35]">86% Selesai</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden p-0.5 border border-slate-200/80">
                                        <div class="h-full rounded-full bg-gradient-to-r from-[#16A34A] to-[#22C55E] transition-all duration-1000 ease-out shadow-xs" style="width: 86%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Action Button -->
                        <div class="p-5 sm:p-6 pt-0">
                            <div class="pt-3 border-t border-slate-100">
                                <a href="/descan/menu?desa=lapolu" 
                                   onclick="navigateToVillage(event, '/descan/menu?desa=lapolu')" 
                                   class="group/btn relative w-full py-3 px-4 rounded-2xl bg-gradient-to-r from-[#194D35] via-[#246B45] to-[#194D35] hover:from-[#246B45] hover:to-[#38875B] text-white font-extrabold text-xs sm:text-sm transition-all duration-300 flex items-center justify-center gap-2 shadow-sm hover:shadow-lg active:scale-[0.99] cursor-pointer overflow-hidden">
                                    <span class="relative z-10">Buka Portal Desa Lapolu</span>
                                    <i class="bi bi-arrow-right text-sm transition-transform duration-300 group-hover/btn:translate-x-1.5 relative z-10"></i>
                                    <div class="absolute inset-0 bg-white/10 opacity-0 group-hover/btn:opacity-100 transition-opacity pointer-events-none"></div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- 4. DESA TANGGEAWO (Kec. Tiwu - Agrikultur & Kakao Sambung Pucuk) -->
                    <div class="showcase-scroll-reveal village-showcase-card group relative flex flex-col justify-between bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-2xl hover:border-[#38875B]/40 transition-all duration-500 overflow-hidden" data-stagger="100">
                        <div>
                            <!-- Top Photo 16:9 with Cinematic Overlays -->
                            <div class="relative w-full aspect-[16/9] overflow-hidden bg-slate-900">
                                <img src="/images/desa/tanggeawo.jpg" 
                                     alt="Panorama Desa Tanggeawo" 
                                     loading="lazy" 
                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80';"
                                     class="w-full h-full object-cover object-center transform transition-transform duration-700 ease-out group-hover:scale-108 group-hover:rotate-[0.5deg]">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/25 to-black/20 pointer-events-none"></div>

                                <!-- Floating Badges: Kecamatan & LKE Status -->
                                <div class="absolute top-3.5 inset-x-3.5 flex items-center justify-between z-10">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-950/60 backdrop-blur-md text-white text-[11px] font-bold border border-white/20 shadow-xs">
                                        <i class="bi bi-geo-alt-fill text-emerald-400 text-xs"></i>
                                        <span>Kec. Tiwu</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-500/25 backdrop-blur-md text-sky-200 text-[11px] font-extrabold border border-sky-400/40 shadow-xs">
                                        <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                                        <span>82% Selesai</span>
                                    </span>
                                </div>

                                <!-- Bottom Overlay: Potensi Chips & Pillar Count -->
                                <div class="absolute bottom-3 inset-x-3.5 z-10 flex items-center justify-between">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg bg-white/15 backdrop-blur-sm text-slate-100 text-[10.5px] font-semibold border border-white/15">
                                        <i class="bi bi-tree-fill text-emerald-300 text-xs"></i> Kakao & Hortikultura
                                    </span>
                                    <span class="text-[10px] font-bold text-slate-300 tracking-wider uppercase">
                                        36/44 Indikator
                                    </span>
                                </div>
                            </div>

                            <!-- Card Body Information -->
                            <div class="p-5 sm:p-6 space-y-4">
                                <!-- Identitas & Karakteristik -->
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-xl font-black text-slate-900 group-hover:text-[#246B45] transition-colors tracking-tight flex items-center gap-2">
                                            <span>Desa Tanggeawo</span>
                                            <i class="bi bi-patch-check-fill text-[#246B45] text-base" title="Desa Cantik Terverifikasi BPS"></i>
                                        </h3>
                                        <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md bg-[#DCEFE3] text-[#194D35] border border-[#A8C8B1]/60">
                                            Agrikultur
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed font-medium line-clamp-2">
                                        Sentra pembibitan kakao sambung pucuk produktif varietas unggul Kolaka Utara, hortikultura, dan lumbung palawija.
                                    </p>
                                </div>

                                <!-- Mini Information Cards (KK, Jiwa, IMK) -->
                                <div class="grid grid-cols-3 gap-2.5 pt-1">
                                    <div class="p-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200/70 hover:bg-slate-100/80 transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-slate-400 font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-houses-fill text-slate-500"></i>
                                            <span>KK</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-slate-800">141</div>
                                        <div class="text-[9px] text-slate-400 font-medium">Keluarga</div>
                                    </div>

                                    <div class="p-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200/70 hover:bg-slate-100/80 transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-slate-400 font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-people-fill text-slate-500"></i>
                                            <span>Jiwa</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-slate-800">564</div>
                                        <div class="text-[9px] text-slate-400 font-medium">Penduduk</div>
                                    </div>

                                    <div class="p-2.5 rounded-2xl bg-[#F0FDF4] border border-[#D1DCD3] hover:bg-[#E6F4EA] transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-[#246B45] font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-shop-window text-[#246B45]"></i>
                                            <span>IMK</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-[#194D35]">46</div>
                                        <div class="text-[9px] text-[#38875B] font-bold">Unit Usaha</div>
                                    </div>
                                </div>

                                <!-- Progress Bar Program Desa Cantik -->
                                <div class="space-y-1.5 pt-1">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-[11px] font-bold text-slate-600 flex items-center gap-1.5">
                                            <i class="bi bi-check2-circle text-[#0284C7]"></i> Kepatuhan Desa Cantik
                                        </span>
                                        <span class="text-xs font-black text-[#0284C7]">82% Selesai</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden p-0.5 border border-slate-200/80">
                                        <div class="h-full rounded-full bg-gradient-to-r from-[#0284C7] to-[#38BDF8] transition-all duration-1000 ease-out shadow-xs" style="width: 82%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Action Button -->
                        <div class="p-5 sm:p-6 pt-0">
                            <div class="pt-3 border-t border-slate-100">
                                <a href="/descan/menu?desa=tanggeawo" 
                                   onclick="navigateToVillage(event, '/descan/menu?desa=tanggeawo')" 
                                   class="group/btn relative w-full py-3 px-4 rounded-2xl bg-gradient-to-r from-[#194D35] via-[#246B45] to-[#194D35] hover:from-[#246B45] hover:to-[#38875B] text-white font-extrabold text-xs sm:text-sm transition-all duration-300 flex items-center justify-center gap-2 shadow-sm hover:shadow-lg active:scale-[0.99] cursor-pointer overflow-hidden">
                                    <span class="relative z-10">Buka Portal Tanggeawo</span>
                                    <i class="bi bi-arrow-right text-sm transition-transform duration-300 group-hover/btn:translate-x-1.5 relative z-10"></i>
                                    <div class="absolute inset-0 bg-white/10 opacity-0 group-hover/btn:opacity-100 transition-opacity pointer-events-none"></div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- 5. DESA MATTIRO BULU (Kec. Tiwu - Perbukitan Asri, Sumber Air & Peternakan) -->
                    <div class="showcase-scroll-reveal village-showcase-card group relative flex flex-col justify-between bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-2xl hover:border-[#38875B]/40 transition-all duration-500 overflow-hidden" data-stagger="200">
                        <div>
                            <!-- Top Photo 16:9 with Cinematic Overlays -->
                            <div class="relative w-full aspect-[16/9] overflow-hidden bg-slate-900">
                                <img src="/images/desa/mattirobulu.jpg" 
                                     alt="Panorama Desa Mattiro Bulu" 
                                     loading="lazy" 
                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=800&q=80';"
                                     class="w-full h-full object-cover object-center transform transition-transform duration-700 ease-out group-hover:scale-108 group-hover:rotate-[0.5deg]">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/25 to-black/20 pointer-events-none"></div>

                                <!-- Floating Badges: Kecamatan & LKE Status -->
                                <div class="absolute top-3.5 inset-x-3.5 flex items-center justify-between z-10">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-950/60 backdrop-blur-md text-white text-[11px] font-bold border border-white/20 shadow-xs">
                                        <i class="bi bi-geo-alt-fill text-emerald-400 text-xs"></i>
                                        <span>Kec. Tiwu</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-sky-500/25 backdrop-blur-md text-sky-200 text-[11px] font-extrabold border border-sky-400/40 shadow-xs">
                                        <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                                        <span>77% Selesai</span>
                                    </span>
                                </div>

                                <!-- Bottom Overlay: Potensi Chips & Pillar Count -->
                                <div class="absolute bottom-3 inset-x-3.5 z-10 flex items-center justify-between">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg bg-white/15 backdrop-blur-sm text-slate-100 text-[10.5px] font-semibold border border-white/15">
                                        <i class="bi bi-droplet-half text-cyan-300 text-xs"></i> Sumber Air & Ternak
                                    </span>
                                    <span class="text-[10px] font-bold text-slate-300 tracking-wider uppercase">
                                        34/44 Indikator
                                    </span>
                                </div>
                            </div>

                            <!-- Card Body Information -->
                            <div class="p-5 sm:p-6 space-y-4">
                                <!-- Identitas & Karakteristik -->
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-xl font-black text-slate-900 group-hover:text-[#246B45] transition-colors tracking-tight flex items-center gap-2">
                                            <span>Desa Mattiro Bulu</span>
                                            <i class="bi bi-patch-check-fill text-[#246B45] text-base" title="Desa Cantik Terverifikasi BPS"></i>
                                        </h3>
                                        <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md bg-[#DCEFE3] text-[#194D35] border border-[#A8C8B1]/60">
                                            Terbina Aktif
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed font-medium line-clamp-2">
                                        Panorama perbukitan asri penopang sumber mata air baku irigasi persawahan, budidaya peternakan, dan agroindustri.
                                    </p>
                                </div>

                                <!-- Mini Information Cards (KK, Jiwa, IMK) -->
                                <div class="grid grid-cols-3 gap-2.5 pt-1">
                                    <div class="p-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200/70 hover:bg-slate-100/80 transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-slate-400 font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-houses-fill text-slate-500"></i>
                                            <span>KK</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-slate-800">324</div>
                                        <div class="text-[9px] text-slate-400 font-medium">Keluarga</div>
                                    </div>

                                    <div class="p-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200/70 hover:bg-slate-100/80 transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-slate-400 font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-people-fill text-slate-500"></i>
                                            <span>Jiwa</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-slate-800">856</div>
                                        <div class="text-[9px] text-slate-400 font-medium">Penduduk</div>
                                    </div>

                                    <div class="p-2.5 rounded-2xl bg-[#F0FDF4] border border-[#D1DCD3] hover:bg-[#E6F4EA] transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-[#246B45] font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-shop-window text-[#246B45]"></i>
                                            <span>IMK</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-[#194D35]">20</div>
                                        <div class="text-[9px] text-[#38875B] font-bold">Unit Usaha</div>
                                    </div>
                                </div>

                                <!-- Progress Bar Program Desa Cantik -->
                                <div class="space-y-1.5 pt-1">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-[11px] font-bold text-slate-600 flex items-center gap-1.5">
                                            <i class="bi bi-check2-circle text-[#0284C7]"></i> Kepatuhan Desa Cantik
                                        </span>
                                        <span class="text-xs font-black text-[#0284C7]">77% Selesai</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden p-0.5 border border-slate-200/80">
                                        <div class="h-full rounded-full bg-gradient-to-r from-[#0284C7] to-[#38BDF8] transition-all duration-1000 ease-out shadow-xs" style="width: 77%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Action Button -->
                        <div class="p-5 sm:p-6 pt-0">
                            <div class="pt-3 border-t border-slate-100">
                                <a href="/descan/menu?desa=mattirobulu" 
                                   onclick="navigateToVillage(event, '/descan/menu?desa=mattirobulu')" 
                                   class="group/btn relative w-full py-3 px-4 rounded-2xl bg-gradient-to-r from-[#194D35] via-[#246B45] to-[#194D35] hover:from-[#246B45] hover:to-[#38875B] text-white font-extrabold text-xs sm:text-sm transition-all duration-300 flex items-center justify-center gap-2 shadow-sm hover:shadow-lg active:scale-[0.99] cursor-pointer overflow-hidden">
                                    <span class="relative z-10">Buka Portal Mattiro Bulu</span>
                                    <i class="bi bi-arrow-right text-sm transition-transform duration-300 group-hover/btn:translate-x-1.5 relative z-10"></i>
                                    <div class="absolute inset-0 bg-white/10 opacity-0 group-hover/btn:opacity-100 transition-opacity pointer-events-none"></div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- 6. DESA KOROHA (Kec. Kodeoha - Maritim Mandiri & Komoditas Kakao) -->
                    <div class="showcase-scroll-reveal village-showcase-card group relative flex flex-col justify-between bg-white rounded-3xl border border-slate-200/80 shadow-xs hover:shadow-2xl hover:border-[#38875B]/40 transition-all duration-500 overflow-hidden" data-stagger="300">
                        <div>
                            <!-- Top Photo 16:9 with Cinematic Overlays -->
                            <div class="relative w-full aspect-[16/9] overflow-hidden bg-slate-900">
                                <img src="/images/desa/koroha.jpg" 
                                     alt="Panorama Desa Koroha" 
                                     loading="lazy" 
                                     onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80';"
                                     class="w-full h-full object-cover object-center transform transition-transform duration-700 ease-out group-hover:scale-108 group-hover:rotate-[0.5deg]">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/25 to-black/20 pointer-events-none"></div>

                                <!-- Floating Badges: Kecamatan & LKE Status -->
                                <div class="absolute top-3.5 inset-x-3.5 flex items-center justify-between z-10">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-950/60 backdrop-blur-md text-white text-[11px] font-bold border border-white/20 shadow-xs">
                                        <i class="bi bi-geo-alt-fill text-cyan-400 text-xs"></i>
                                        <span>Kec. Kodeoha</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-500/25 backdrop-blur-md text-amber-200 text-[11px] font-extrabold border border-amber-400/40 shadow-xs">
                                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                                        <span>68% Selesai</span>
                                    </span>
                                </div>

                                <!-- Bottom Overlay: Potensi Chips & Pillar Count -->
                                <div class="absolute bottom-3 inset-x-3.5 z-10 flex items-center justify-between">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-lg bg-white/15 backdrop-blur-sm text-slate-100 text-[10.5px] font-semibold border border-white/15">
                                        <i class="bi bi-compass text-amber-300 text-xs"></i> Maritim & Perkebunan
                                    </span>
                                    <span class="text-[10px] font-bold text-slate-300 tracking-wider uppercase">
                                        30/44 Indikator
                                    </span>
                                </div>
                            </div>

                            <!-- Card Body Information -->
                            <div class="p-5 sm:p-6 space-y-4">
                                <!-- Identitas & Karakteristik -->
                                <div class="space-y-1.5">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-xl font-black text-slate-900 group-hover:text-[#246B45] transition-colors tracking-tight flex items-center gap-2">
                                            <span>Desa Koroha</span>
                                            <i class="bi bi-patch-check-fill text-[#246B45] text-base" title="Desa Cantik Terverifikasi BPS"></i>
                                        </h3>
                                        <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded-md bg-[#FFFBEB] text-[#92400E] border border-[#FDE68A]">
                                            Dalam Pembinaan
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 leading-relaxed font-medium line-clamp-2">
                                        Kawasan maritim perikanan tangkap Teluk Bone yang berpadu dengan sentra perkebunan kakao rakyat dan kelapa produktif.
                                    </p>
                                </div>

                                <!-- Mini Information Cards (KK, Jiwa, IMK) -->
                                <div class="grid grid-cols-3 gap-2.5 pt-1">
                                    <div class="p-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200/70 hover:bg-slate-100/80 transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-slate-400 font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-houses-fill text-slate-500"></i>
                                            <span>KK</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-slate-800">335</div>
                                        <div class="text-[9px] text-slate-400 font-medium">Keluarga</div>
                                    </div>

                                    <div class="p-2.5 rounded-2xl bg-[#F8FAFC] border border-slate-200/70 hover:bg-slate-100/80 transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-slate-400 font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-people-fill text-slate-500"></i>
                                            <span>Jiwa</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-slate-800">1.340</div>
                                        <div class="text-[9px] text-slate-400 font-medium">Penduduk</div>
                                    </div>

                                    <div class="p-2.5 rounded-2xl bg-[#F0FDF4] border border-[#D1DCD3] hover:bg-[#E6F4EA] transition-colors text-center">
                                        <div class="flex items-center justify-center gap-1 text-[10px] text-[#246B45] font-extrabold uppercase tracking-wider mb-0.5">
                                            <i class="bi bi-shop-window text-[#246B45]"></i>
                                            <span>IMK</span>
                                        </div>
                                        <div class="text-sm sm:text-base font-black text-[#194D35]">16</div>
                                        <div class="text-[9px] text-[#38875B] font-bold">Unit Usaha</div>
                                    </div>
                                </div>

                                <!-- Progress Bar Program Desa Cantik -->
                                <div class="space-y-1.5 pt-1">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-[11px] font-bold text-slate-600 flex items-center gap-1.5">
                                            <i class="bi bi-check2-circle text-[#D97706]"></i> Kepatuhan Desa Cantik
                                        </span>
                                        <span class="text-xs font-black text-[#D97706]">68% Terbina</span>
                                    </div>
                                    <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden p-0.5 border border-slate-200/80">
                                        <div class="h-full rounded-full bg-gradient-to-r from-[#D97706] to-[#FBBF24] transition-all duration-1000 ease-out shadow-xs" style="width: 68%;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Action Button -->
                        <div class="p-5 sm:p-6 pt-0">
                            <div class="pt-3 border-t border-slate-100">
                                <a href="/descan/menu?desa=koroha" 
                                   onclick="navigateToVillage(event, '/descan/menu?desa=koroha')" 
                                   class="group/btn relative w-full py-3 px-4 rounded-2xl bg-gradient-to-r from-[#194D35] via-[#246B45] to-[#194D35] hover:from-[#246B45] hover:to-[#38875B] text-white font-extrabold text-xs sm:text-sm transition-all duration-300 flex items-center justify-center gap-2 shadow-sm hover:shadow-lg active:scale-[0.99] cursor-pointer overflow-hidden">
                                    <span class="relative z-10">Buka Portal Desa Koroha</span>
                                    <i class="bi bi-arrow-right text-sm transition-transform duration-300 group-hover/btn:translate-x-1.5 relative z-10"></i>
                                    <div class="absolute inset-0 bg-white/10 opacity-0 group-hover/btn:opacity-100 transition-opacity pointer-events-none"></div>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ============================================================== -->
        <!-- 4. OUTPUT PROGRAM & PUBLIKASI RESMI                            -->
        <!-- ============================================================== -->
        <section id="output" class="w-full max-w-6xl mx-auto px-6 lg:px-10 py-16 sm:py-20 space-y-10">
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <span class="px-3 py-1 rounded-full bg-[#FFF1F2] text-[#7A0C3C] text-[11px] font-black uppercase tracking-wider border border-[#FDA4AF]/60">
                    Diseminasi Resmi BPS
                </span>
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Output &amp; Produk Statistik Desa
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                    Akses publikasi statistik sektoral, buku monografi komparatif, dan infografis indikator makro.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Monografi -->
                <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-2xs flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <div class="w-12 h-12 rounded-2xl bg-[#FFF1F2] border border-[#FDA4AF] text-[#7A0C3C] flex items-center justify-center text-xl">
                            <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                        </div>
                        <h4 class="font-black text-slate-900 text-base">Monografi 44 Tabel PODES 2025</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">Kompilasi komprehensif data potensi desa se-Kecamatan Kodeoha &amp; Tiwu berkaidah Satu Data Indonesia.</p>
                    </div>
                    <a href="/descan/menu?desa=kamisi" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-[#FFF1F2] text-slate-700 hover:text-[#7A0C3C] font-bold text-xs transition flex items-center justify-center gap-1.5">
                        <i class="bi bi-eye"></i>
                        <span>Lihat Monografi</span>
                    </a>
                </div>

                <!-- Publikasi Sektoral -->
                <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-2xs flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <div class="w-12 h-12 rounded-2xl bg-blue-50 border border-blue-200 text-blue-700 flex items-center justify-center text-xl">
                            <i class="bi bi-journal-bookmark-fill"></i>
                        </div>
                        <h4 class="font-black text-slate-900 text-base">Publikasi Statistik Sektoral 2026</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">Buku publikasi statistik resmi hasil pendataan mandiri agen statistik desa binaan BPS Kolaka Utara.</p>
                    </div>
                    <a href="/descan/menu?desa=kamisi" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-blue-50 text-slate-700 hover:text-blue-700 font-bold text-xs transition flex items-center justify-center gap-1.5">
                        <i class="bi bi-download"></i>
                        <span>Unduh PDF Resmi</span>
                    </a>
                </div>

                <!-- Infografis -->
                <div class="p-6 rounded-3xl bg-white border border-slate-200 shadow-2xs flex flex-col justify-between space-y-4">
                    <div class="space-y-2">
                        <div class="w-12 h-12 rounded-2xl bg-purple-50 border border-purple-200 text-purple-700 flex items-center justify-center text-xl">
                            <i class="bi bi-image-fill"></i>
                        </div>
                        <h4 class="font-black text-slate-900 text-base">Infografis Potensi IMK &amp; Kakao</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">Visualisasi ringkas sarana ekonomi, distribusi penyerapan tenaga kerja, dan komoditas unggulan.</p>
                    </div>
                    <a href="/descan/menu?desa=kamisi" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-purple-50 text-slate-700 hover:text-purple-700 font-bold text-xs transition flex items-center justify-center gap-1.5">
                        <i class="bi bi-zoom-in"></i>
                        <span>Buka Visual Infografis</span>
                    </a>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer Bersih & Elegan -->
    <footer class="bg-white border-t border-slate-200/80 py-10 text-xs text-slate-500">
        <div class="w-full max-w-6xl mx-auto px-6 lg:px-10 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-gradient-to-tr from-[#7A0C3C] to-[#BE185D] text-white flex items-center justify-center font-bold text-xs shadow-xs">
                    <i class="bi bi-flower1"></i>
                </div>
                <span class="font-black text-slate-900">Desa Cantik (DESCAN)</span>
                <span class="text-slate-300">•</span>
                <span>BPS Kabupaten Kolaka Utara</span>
            </div>
            <p>© 2026 Badan Pusat Statistik Kabupaten Kolaka Utara. Seluruh Hak Dilindungi.</p>
        </div>
    </footer>
    <!-- Toast Notification Box -->
    <div id="toastBox" class="fixed bottom-6 right-6 z-50 transform translate-y-24 opacity-0 pointer-events-none px-4 py-3 rounded-2xl bg-slate-900 text-white text-xs font-black shadow-2xl flex items-center gap-2.5 border border-slate-700">
        <span id="toastIcon">ℹ️</span>
        <span id="toastMsg">Memuat...</span>
    </div>

    <!-- ============================================================== -->
    <!-- SCRIPT: INTERAKTIVITAS & CHART.JS                              -->
    <!-- ============================================================== -->
    <script>
                // Hero Quick Action Handlers (Inspirasi Image 2)
        function handleHeroQuickSearch(query) {
            if (!query) return;
            const q = query.toLowerCase().trim();
            const el = document.getElementById('dashboard');
            if (el) el.scrollIntoView({ behavior: 'smooth' });
        }

        function filterDesaBySector(sector) {
            const el = document.getElementById('desa');
            if (el) el.scrollIntoView({ behavior: 'smooth' });
        }

        // Global Chart Instances Holder
        let chartInstances = {};

        // Data Asli 6 Desa Binaan Single Source of Truth
        const villagesMeta = {
            kamisi: { name: 'Desa Kamisi', shortName: 'Kamisi', kec: 'Kodeoha', kk: 394, pop: 1576, ikm: 14, progress: 98, terisi: 43, total: 44, karakter: 'Pesisir Bahari', penerangan: { plnMeter: 310, plnTanpa: 84, nonPln: 0 }, lantai: { semen: 190, keramik: 155, kayu: 40, marmer: 9 } },
            malamala: { name: 'Kel. Mala-Mala', shortName: 'Mala-Mala', kec: 'Kodeoha', kk: 318, pop: 1272, ikm: 2, progress: 93, terisi: 41, total: 44, karakter: 'Pilot Utama', penerangan: { plnMeter: 275, plnTanpa: 43, nonPln: 0 }, lantai: { semen: 110, keramik: 175, kayu: 25, marmer: 8 } },
            lapolu: { name: 'Desa Lapolu', shortName: 'Lapolu', kec: 'Tiwu', kk: 321, pop: 1264, ikm: 75, progress: 86, terisi: 38, total: 44, karakter: 'Perkebunan Cengkeh', penerangan: { plnMeter: 250, plnTanpa: 66, nonPln: 5 }, lantai: { semen: 160, keramik: 120, kayu: 35, marmer: 6 } },
            tanggeawo: { name: 'Desa Tanggeawo', shortName: 'Tanggeawo', kec: 'Tiwu', kk: 141, pop: 564, ikm: 46, progress: 82, terisi: 36, total: 44, karakter: 'Pertanian & Hortikultura', penerangan: { plnMeter: 115, plnTanpa: 26, nonPln: 0 }, lantai: { semen: 75, keramik: 48, kayu: 15, marmer: 3 } },
            mattirobulu: { name: 'Desa Mattiro Bulu', shortName: 'Mattiro Bulu', kec: 'Tiwu', kk: 324, pop: 856, ikm: 20, progress: 77, terisi: 34, total: 44, karakter: 'Agroindustri & Ternak', penerangan: { plnMeter: 180, plnTanpa: 34, nonPln: 110 }, lantai: { semen: 180, keramik: 85, kayu: 50, marmer: 9 } },
            koroha: { name: 'Desa Koroha', shortName: 'Koroha', kec: 'Kodeoha', kk: 335, pop: 1340, ikm: 16, progress: 68, terisi: 30, total: 44, karakter: 'Perikanan & Kakao', penerangan: { plnMeter: 260, plnTanpa: 75, nonPln: 0 }, lantai: { semen: 170, keramik: 125, kayu: 34, marmer: 6 } }
        };
        // Aliases for compatibility
        villagesMeta.kalukaluku = villagesMeta.malamala;
        villagesMeta.awo = villagesMeta.tanggeawo;
        villagesMeta.lametuna = villagesMeta.lapolu;
        villagesMeta.sawangaoha = villagesMeta.mattirobulu;
        villagesMeta.mattirowalie = villagesMeta.mattirobulu;

        // Toast Helper
        function showToast(msg, icon = 'ℹ️') {
            const box = document.getElementById('toastBox');
            const msgEl = document.getElementById('toastMsg');
            const iconEl = document.getElementById('toastIcon');
            if (!box || !msgEl) return;
            msgEl.textContent = msg;
            if (iconEl) iconEl.textContent = icon;
            box.classList.remove('translate-y-24', 'opacity-0');
            box.classList.add('translate-y-0', 'opacity-100');
            clearTimeout(window._toastTimer);
            window._toastTimer = setTimeout(() => {
                box.classList.remove('translate-y-0', 'opacity-100');
                box.classList.add('translate-y-24', 'opacity-0');
            }, 3000);
        }

        // Tab Switcher (Dashboard vs Analytics)
        function switchVisualTab(tab) {
            const vDash = document.getElementById('viewDashboard');
            const vAnal = document.getElementById('viewAnalytics');
            const btnDash = document.getElementById('btnTabDashboard');
            const btnAnal = document.getElementById('btnTabAnalytics');

            if (tab === 'dashboard') {
                if (vDash) vDash.classList.remove('hidden');
                if (vAnal) vAnal.classList.add('hidden');
                if (btnDash) btnDash.classList.add('active');
                if (btnAnal) btnAnal.classList.remove('active');
                initDashboardCharts();
            } else {
                if (vDash) vDash.classList.add('hidden');
                if (vAnal) vAnal.classList.remove('hidden');
                if (btnDash) btnDash.classList.remove('active');
                if (btnAnal) btnAnal.classList.add('active');
                initAnalyticsCharts('all');
            }
        }

        // ===== Tema & plugin grafik =====
        const fmt = (n) => Number(n).toLocaleString('id-ID');
        if (typeof Chart !== 'undefined') {
            Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
            Chart.defaults.font.size = 11;
            Chart.defaults.color = '#64748b';
            Chart.defaults.animation.duration = 600;
            Chart.defaults.plugins.tooltip.backgroundColor = '#0f172a';
            Chart.defaults.plugins.tooltip.padding = 10;
            Chart.defaults.plugins.tooltip.cornerRadius = 10;
            Chart.defaults.plugins.tooltip.titleFont = { weight: '800' };
            Chart.defaults.plugins.tooltip.boxPadding = 4;
            Chart.defaults.plugins.legend.labels.usePointStyle = true;
            Chart.defaults.plugins.legend.labels.boxWidth = 8;
            Chart.defaults.plugins.legend.labels.padding = 14;

            // Teks di tengah donat
            Chart.register({
                id: 'centerText',
                afterDraw(chart, args, opts) {
                    if (!opts || !opts.text) return;
                    const { ctx, chartArea: { left, right, top, bottom } } = chart;
                    const x = (left + right) / 2, y = (top + bottom) / 2;
                    ctx.save();
                    ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
                    ctx.fillStyle = '#0f172a'; ctx.font = '800 24px "Plus Jakarta Sans", sans-serif';
                    ctx.fillText(opts.text, x, y - (opts.sub ? 7 : 0));
                    if (opts.sub) { ctx.fillStyle = '#64748b'; ctx.font = '600 10.5px "Plus Jakarta Sans", sans-serif'; ctx.fillText(opts.sub, x, y + 14); }
                    ctx.restore();
                }
            });
            // Angka di ujung batang
            Chart.register({
                id: 'valueLabel',
                afterDatasetsDraw(chart, args, opts) {
                    if (!opts || !opts.show) return;
                    const { ctx } = chart;
                    const horizontal = chart.options.indexAxis === 'y';
                    ctx.save();
                    ctx.fillStyle = '#334155'; ctx.font = '800 10.5px "Plus Jakarta Sans", sans-serif';
                    chart.data.datasets.forEach((ds, i) => {
                        chart.getDatasetMeta(i).data.forEach((bar, j) => {
                            const v = ds.data[j]; if (v == null) return;
                            if (horizontal) { ctx.textAlign = 'left'; ctx.textBaseline = 'middle'; ctx.fillText(fmt(v), bar.x + 6, bar.y); }
                            else { ctx.textAlign = 'center'; ctx.textBaseline = 'bottom'; ctx.fillText(fmt(v), bar.x, bar.y - 5); }
                        });
                    });
                    ctx.restore();
                }
            });
        }

        const GRID = { color: '#eef2f6', drawBorder: false };
        const legendBottom = { position: 'bottom', labels: { font: { size: 10.5, weight: '600' } } };
        function mk(key, id, cfg) {
            const el = document.getElementById(id);
            if (!el) return;
            if (chartInstances[key]) chartInstances[key].destroy();
            chartInstances[key] = new Chart(el.getContext('2d'), cfg);
        }
        function donut(key, id, labels, data, colors, center, cutout = '70%') {
            mk(key, id, {
                type: 'doughnut',
                data: { labels, datasets: [{ data, backgroundColor: colors, borderWidth: 3, borderColor: '#ffffff', hoverOffset: 6 }] },
                options: { 
                    responsive: true, maintainAspectRatio: false, cutout,
                    layout: { padding: 4 },
                    plugins: { 
                        legend: legendBottom, 
                        centerText: center,
                        tooltip: {
                            enabled: true,
                            backgroundColor: '#0f172a',
                            titleColor: '#ffffff',
                            bodyColor: '#e2e8f0',
                            borderColor: 'rgba(255,255,255,0.1)',
                            borderWidth: 1,
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: (context) => ` ${context.label.split('·')[0].trim()}: ${context.parsed}% (${context.parsed} dari 100 KK)`
                            }
                        }
                    } 
                }
            });
        }

        // Distribusi data per desa untuk filter dropdown
        const villageDistributions = {
            all: {
                rumah: { labels: ['Milik Sendiri · 81%', 'Sewa / Kontrak · 12%', 'Bebas Sewa · 7%'], data: [81, 12, 7], center: { text: '81%', sub: 'milik sendiri' } },
                air: { labels: ['Sumur Terlindung · 62%', 'Mata Air · 24%', 'PAM / BPSPAM · 14%'], data: [62, 24, 14], center: { text: '62%', sub: 'sumur terlindung' } },
                penghasilan: [320, 1140, 710, 256]
            },
            kamisi: {
                rumah: { labels: ['Milik Sendiri · 88%', 'Sewa / Kontrak · 8%', 'Bebas Sewa · 4%'], data: [88, 8, 4], center: { text: '88%', sub: 'milik sendiri' } },
                air: { labels: ['Sumur Terlindung · 74%', 'Mata Air · 16%', 'PAM / BPSPAM · 10%'], data: [74, 16, 10], center: { text: '74%', sub: 'sumur terlindung' } },
                penghasilan: [42, 198, 115, 39]
            },
            malamala: {
                rumah: { labels: ['Milik Sendiri · 84%', 'Sewa / Kontrak · 11%', 'Bebas Sewa · 5%'], data: [84, 11, 5], center: { text: '84%', sub: 'milik sendiri' } },
                air: { labels: ['Sumur Terlindung · 58%', 'Mata Air · 22%', 'PAM / BPSPAM · 20%'], data: [58, 22, 20], center: { text: '58%', sub: 'sumur terlindung' } },
                penghasilan: [35, 142, 108, 33]
            },
            lapolu: {
                rumah: { labels: ['Milik Sendiri · 80%', 'Sewa / Kontrak · 13%', 'Bebas Sewa · 7%'], data: [80, 13, 7], center: { text: '80%', sub: 'milik sendiri' } },
                air: { labels: ['Sumur Terlindung · 64%', 'Mata Air · 26%', 'PAM / BPSPAM · 10%'], data: [64, 26, 10], center: { text: '64%', sub: 'sumur terlindung' } },
                penghasilan: [48, 155, 88, 30]
            },
            tanggeawo: {
                rumah: { labels: ['Milik Sendiri · 78%', 'Sewa / Kontrak · 14%', 'Bebas Sewa · 8%'], data: [78, 14, 8], center: { text: '78%', sub: 'milik sendiri' } },
                air: { labels: ['Sumur Terlindung · 60%', 'Mata Air · 30%', 'PAM / BPSPAM · 10%'], data: [60, 30, 10], center: { text: '60%', sub: 'sumur terlindung' } },
                penghasilan: [25, 68, 36, 12]
            },
            mattirobulu: {
                rumah: { labels: ['Milik Sendiri · 82%', 'Sewa / Kontrak · 11%', 'Bebas Sewa · 7%'], data: [82, 11, 7], center: { text: '82%', sub: 'milik sendiri' } },
                air: { labels: ['Sumur Terlindung · 55%', 'Mata Air · 32%', 'PAM / BPSPAM · 13%'], data: [55, 32, 13], center: { text: '55%', sub: 'sumur terlindung' } },
                penghasilan: [52, 160, 84, 28]
            },
            koroha: {
                rumah: { labels: ['Milik Sendiri · 75%', 'Sewa / Kontrak · 16%', 'Bebas Sewa · 9%'], data: [75, 16, 9], center: { text: '75%', sub: 'milik sendiri' } },
                air: { labels: ['Sumur Terlindung · 52%', 'Mata Air · 34%', 'PAM / BPSPAM · 14%'], data: [52, 34, 14], center: { text: '52%', sub: 'sumur terlindung' } },
                penghasilan: [65, 172, 70, 28]
            }
        };

        function resolveVillageKey(input) {
            if (!input) return 'all';
            const str = input.toString().trim().toLowerCase();
            if (str === 'all' || str.includes('semua')) return 'all';
            if (str.includes('kamisi')) return 'kamisi';
            if (str.includes('mala')) return 'malamala';
            if (str.includes('lapolu')) return 'lapolu';
            if (str.includes('tanggeawo')) return 'tanggeawo';
            if (str.includes('mattiro') || str.includes('bulu')) return 'mattirobulu';
            if (str.includes('koroha')) return 'koroha';
            return 'all';
        }

        function filterDashboardVillage(villageKey) {
            const rawKey = villageKey || 'all';
            villageKey = resolveVillageKey(rawKey);

            // 1. Sinkronkan nilai dropdown select
            const sel = document.getElementById('selectVillageFilter');
            if (sel && sel.value !== villageKey) sel.value = villageKey;

            const isAll = (villageKey === 'all');
            const vm = villagesMeta[villageKey] || null;

            // 2. Perbarui 5 Kartu KPI Melayang di Bagian Atas
            const setHtml = (id, html) => { const el = document.getElementById(id); if (el) el.innerHTML = html; };

            if (isAll) {
                setHtml('kpiCard1Val', '6');
                setHtml('kpiCard1Label', 'Desa Pilot');
                setHtml('kpiCard1Badge', '<span class="w-1.5 h-1.5 rounded-full bg-[#FFF1F2]0 animate-pulse"></span> Kec. Kodeoha &amp; Tiwu');

                setHtml('kpiCard2Val', '2.426');
                setHtml('kpiCard2Label', 'Total Keluarga');
                setHtml('kpiCard2Badge', 'Kepala Keluarga (KK)');

                setHtml('kpiCard3Val', '8.734');
                setHtml('kpiCard3Label', 'Total Penduduk');
                setHtml('kpiCard3Badge', 'Jiwa Terdata');

                setHtml('kpiCard4Val', '84%');
                setHtml('kpiCard4Label', 'Rata-rata Progres');
                setHtml('kpiCard4Badge', '<i class="bi bi-check-circle-fill text-[9px] text-teal-600"></i> Pendataan Selesai');

                setHtml('kpiCard5Val', '223 / 264');
                setHtml('kpiCard5Label', 'Indikator Terinput');
                setHtml('kpiCard5Badge', '44 Indikator / Desa');

                setHtml('dashSubTitle', 'Kondisi demografi, perumahan, sanitasi, dan ekonomi desa binaan BPS Kolaka Utara dalam satu tampilan.');
            } else if (vm) {
                setHtml('kpiCard1Val', vm.shortName || vm.name);
                setHtml('kpiCard1Label', 'Desa Terpilih');
                setHtml('kpiCard1Badge', `<span class="w-1.5 h-1.5 rounded-full bg-[#FFF1F2]0 animate-pulse"></span> Kec. ${vm.kec}`);

                setHtml('kpiCard2Val', fmt(vm.kk));
                setHtml('kpiCard2Label', 'Jumlah Keluarga');
                setHtml('kpiCard2Badge', `${fmt(vm.kk)} KK Terverifikasi`);

                setHtml('kpiCard3Val', fmt(vm.pop));
                setHtml('kpiCard3Label', 'Jumlah Penduduk');
                setHtml('kpiCard3Badge', `${fmt(vm.pop)} Jiwa Terdata`);

                setHtml('kpiCard4Val', `${vm.progress}%`);
                setHtml('kpiCard4Label', 'Capaian Progres');
                setHtml('kpiCard4Badge', '<i class="bi bi-check-circle-fill text-[9px] text-teal-600"></i> Standar SDI BPS');

                setHtml('kpiCard5Val', `${vm.terisi} / ${vm.total}`);
                setHtml('kpiCard5Label', 'Indikator Terisi');
                setHtml('kpiCard5Badge', `Sisa ${vm.total - vm.terisi} Indikator`);

                setHtml('dashSubTitle', `Menampilkan data statistik sektoral, demografi, sanitasi, dan monografi untuk ${vm.name} (Kecamatan ${vm.kec}).`);
            }

            // 3. Perbarui 3 Donut/Bar Distribusi (Rumah, Air, Penghasilan)
            const data = villageDistributions[villageKey] || villageDistributions['all'];
            donut('rumah', 'chartKepemilikanRumah', data.rumah.labels, data.rumah.data,
                ['#7A0C3C', '#38bdf8', '#f59e0b'], data.rumah.center);
            donut('air', 'chartSumberAir', data.air.labels, data.air.data,
                ['#0284c7', '#0d9488', '#7dd3fc'], data.air.center);
            if (chartInstances['penghasilan']) {
                chartInstances['penghasilan'].data.datasets[0].data = data.penghasilan;
                chartInstances['penghasilan'].update();
            }

            // 4. Perbarui Bar Chart "Penduduk & Keluarga per Desa" (Spotlight Desa Terpilih)
            if (chartInstances['keluarga']) {
                const order = ['kamisi', 'malamala', 'lapolu', 'tanggeawo', 'mattirobulu', 'koroha'];
                if (isAll) {
                    chartInstances['keluarga'].data.datasets[0].backgroundColor = order.map(() => '#7A0C3C');
                    chartInstances['keluarga'].data.datasets[1].backgroundColor = order.map(() => '#38bdf8');
                } else {
                    chartInstances['keluarga'].data.datasets[0].backgroundColor = order.map(k => k === villageKey ? '#7A0C3C' : 'rgba(148, 163, 184, 0.28)');
                    chartInstances['keluarga'].data.datasets[1].backgroundColor = order.map(k => k === villageKey ? '#0284c7' : 'rgba(203, 213, 225, 0.35)');
                }
                chartInstances['keluarga'].update();
            }

            // 5. Perbarui Highlighting Baris pada Daftar "Progres Pendataan per Desa"
            const order = ['kamisi', 'malamala', 'lapolu', 'tanggeawo', 'mattirobulu', 'koroha'];
            order.forEach(k => {
                const row = document.getElementById('rankRow-' + k);
                if (!row) return;
                if (isAll) {
                    row.className = 'rank-row p-2 -mx-2 rounded-xl transition cursor-pointer hover:bg-slate-50';
                } else if (k === villageKey) {
                    row.className = 'rank-row p-2.5 -mx-2 rounded-xl bg-[#FFF1F2]/90 border-2 border-emerald-500 shadow-xs transition cursor-pointer';
                } else {
                    row.className = 'rank-row p-2 -mx-2 rounded-xl opacity-40 hover:opacity-85 transition cursor-pointer hover:bg-slate-50';
                }
            });

            const rankSummary = document.getElementById('rankSummaryText');
            if (rankSummary) {
                if (isAll) {
                    rankSummary.innerHTML = '<span>Total: <b class="text-slate-800">223</b> dari 264 indikator</span><span class="text-[#7A0C3C] font-extrabold">Rata-rata 84%</span>';
                } else if (vm) {
                    rankSummary.innerHTML = `<span>${vm.name}: <b class="text-slate-800">${vm.terisi}</b> dari ${vm.total} indikator</span><span class="text-[#7A0C3C] font-extrabold">Capaian ${vm.progress}%</span>`;
                }
            }

            // 6. Perbarui 3 Kartu Insight di Bagian Bawah
            const insightBox = document.getElementById('dashInsightContainer');
            if (insightBox) {
                if (isAll) {
                    insightBox.innerHTML = `
                        <div class="insight" style="background:#f0fdf6;border-color:#bbf0d4;">
                            <span class="ic bg-[#FCE7F3] text-[#7A0C3C]">🏆</span>
                            <div class="leading-tight">
                                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wide">Progres Tertinggi</div>
                                <div class="text-sm font-black text-slate-900 mt-0.5">Desa Kamisi · 98%</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">43 dari 44 indikator terisi (Pesisir Bahari)</div>
                            </div>
                        </div>
                        <div class="insight" style="background:#eff6ff;border-color:#bfdbfe;">
                            <span class="ic bg-blue-100 text-blue-700">⭐</span>
                            <div class="leading-tight">
                                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wide">Pilot Utama</div>
                                <div class="text-sm font-black text-slate-900 mt-0.5">Kel. Mala-Mala · 93%</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">41 dari 44 indikator terisi · Pusat Layanan Kodeoha</div>
                            </div>
                        </div>
                        <div class="insight" style="background:#fffbeb;border-color:#fde68a;">
                            <span class="ic bg-amber-100 text-amber-700">🤝</span>
                            <div class="leading-tight">
                                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wide">Perlu Pendampingan</div>
                                <div class="text-sm font-black text-slate-900 mt-0.5">Desa Koroha · 68%</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">30 dari 44 indikator · 14 indikator dalam pembinaan</div>
                            </div>
                        </div>
                    `;
                } else if (vm) {
                    const avgKk = (vm.pop / vm.kk).toFixed(1);
                    insightBox.innerHTML = `
                        <div class="insight" style="background:#f0fdf6;border-color:#bbf0d4;">
                            <span class="ic bg-[#FCE7F3] text-[#7A0C3C]">🏆</span>
                            <div class="leading-tight">
                                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wide">Status Capaian SDI</div>
                                <div class="text-sm font-black text-slate-900 mt-0.5">${vm.name} · ${vm.progress}%</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">${vm.terisi} dari ${vm.total} indikator terisi (${vm.karakter})</div>
                            </div>
                        </div>
                        <div class="insight" style="background:#eff6ff;border-color:#bfdbfe;">
                            <span class="ic bg-blue-100 text-blue-700">👥</span>
                            <div class="leading-tight">
                                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wide">Basis Monografi</div>
                                <div class="text-sm font-black text-slate-900 mt-0.5">${fmt(vm.pop)} Jiwa · ${fmt(vm.kk)} KK</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Kecamatan ${vm.kec} · Rata-rata ${avgKk} Jiwa per Keluarga</div>
                            </div>
                        </div>
                        <div class="insight" style="background:#fffbeb;border-color:#fde68a;">
                            <span class="ic bg-amber-100 text-amber-700">🌾</span>
                            <div class="leading-tight">
                                <div class="text-[11px] font-bold text-slate-500 uppercase tracking-wide">Sektor &amp; Potensi Desa</div>
                                <div class="text-sm font-black text-slate-900 mt-0.5">Sentra ${vm.karakter}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">${vm.ikm} Unit Usaha IKM · Terintegrasi PODES BPS</div>
                            </div>
                        </div>
                    `;
                }
            }

            // 7. Sinkronkan dengan Tab 2 Analitik Sektoral
            if (typeof initAnalyticsCharts === 'function') {
                initAnalyticsCharts(villageKey);
            }

            const villageNames = { all: 'Semua Desa (6)', kamisi: 'Desa Kamisi', malamala: 'Kel. Mala-Mala', lapolu: 'Desa Lapolu', tanggeawo: 'Desa Tanggeawo', mattirobulu: 'Desa Mattiro Bulu', koroha: 'Desa Koroha' };
            showToast(`Data aktif: ${villageNames[villageKey] || villageKey}`, '📊');
        }

        // ===== Tab 1: Dashboard Makro =====
        function initDashboardCharts() {
            if (typeof Chart === 'undefined') {
                if (typeof safeInitDashboardCharts === 'function') {
                    safeInitDashboardCharts();
                }
                return;
            }
            const order = ['kamisi', 'malamala', 'lapolu', 'tanggeawo', 'mattirobulu', 'koroha'];
            const vm = order.map(k => villagesMeta[k]);

            mk('keluarga', 'chartKeluargaPerDesa', {
                type: 'bar',
                data: {
                    labels: vm.map(v => v.shortName || v.name),
                    datasets: [
                        { label: 'Penduduk (jiwa)', data: vm.map(v => v.pop), backgroundColor: '#7A0C3C', borderRadius: 6, maxBarThickness: 26 },
                        { label: 'Keluarga (KK)', data: vm.map(v => v.kk), backgroundColor: '#38bdf8', borderRadius: 6, maxBarThickness: 26 }
                    ]
                },
                options: {
                    responsive: true, maintainAspectRatio: false,
                    layout: { padding: { top: 18 } },
                    interaction: { mode: 'index', intersect: false },
                    onClick: (event, elements) => {
                        if (elements && elements.length > 0) {
                            const idx = elements[0].index;
                            const order = ['kamisi', 'malamala', 'lapolu', 'tanggeawo', 'mattirobulu', 'koroha'];
                            const selected = order[idx];
                            if (selected) filterDashboardVillage(selected);
                        }
                    },
                    plugins: { 
                        legend: { position: 'top', align: 'end', labels: { font: { size: 11, weight: '700' } } },
                        valueLabel: { show: true },
                        tooltip: { 
                            enabled: true,
                            backgroundColor: '#0f172a',
                            titleColor: '#ffffff',
                            bodyColor: '#e2e8f0',
                            borderColor: 'rgba(255,255,255,0.1)',
                            borderWidth: 1,
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: { 
                                title: (items) => `Desa/Kelurahan: ${items[0].label}`,
                                label: c => ` ${c.dataset.label}: ${fmt(c.parsed.y)} ${c.datasetIndex === 0 ? 'Jiwa' : 'KK'}` 
                            } 
                        } 
                    },
                    scales: { 
                        y: { beginAtZero: true, grid: GRID, border: { display: false }, ticks: { callback: v => fmt(v) } },
                        x: { grid: { display: false }, ticks: { font: { weight: '700' } } } 
                    }
                }
            });

            // Inisialisasi 3 grafik distribusi sesuai filter saat ini
            const currentFilter = document.getElementById('selectVillageFilter')?.value || 'all';
            const curData = villageDistributions[currentFilter] || villageDistributions['all'];

            donut('rumah', 'chartKepemilikanRumah', curData.rumah.labels, curData.rumah.data,
                ['#7A0C3C', '#38bdf8', '#f59e0b'], curData.rumah.center);
            donut('air', 'chartSumberAir', curData.air.labels, curData.air.data,
                ['#0284c7', '#0d9488', '#7dd3fc'], curData.air.center);

            mk('penghasilan', 'chartPenghasilan', {
                type: 'bar',
                data: { labels: ['< 1,5 Jt', '1,5 – 3 Jt', '3 – 5 Jt', '> 5 Jt'],
                        datasets: [{ label: 'Keluarga (KK)', data: curData.penghasilan, backgroundColor: ['#f59e0b', '#7A0C3C', '#0284c7', '#6366f1'], borderRadius: 6, maxBarThickness: 34 }] },
                options: { 
                    responsive: true, maintainAspectRatio: false, layout: { padding: { top: 16 } },
                    plugins: { 
                        legend: { display: false }, 
                        valueLabel: { show: true },
                        tooltip: {
                            enabled: true,
                            backgroundColor: '#0f172a',
                            titleColor: '#ffffff',
                            bodyColor: '#e2e8f0',
                            borderColor: 'rgba(255,255,255,0.1)',
                            borderWidth: 1,
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                title: (items) => `Rentang Pendapatan: ${items[0].label}`,
                                label: (context) => ` Jumlah: ${fmt(context.parsed.y)} Kepala Keluarga (KK)`
                            }
                        }
                    },
                    scales: { y: { beginAtZero: true, grid: GRID, border: { display: false }, ticks: { callback: v => fmt(v) } },
                              x: { grid: { display: false }, ticks: { font: { weight: '700' } } } } }
            });
        }

        // ===== Tab 2: Analitik Sektoral =====
        function initAnalyticsCharts(selectedVillage = 'all') {
            if (typeof Chart === 'undefined') return;

            document.querySelectorAll('.pill-filter').forEach(btn => btn.classList.remove('active'));
            const targetPill = document.getElementById('pill-desa-' + selectedVillage);
            if (targetPill) targetPill.classList.add('active');

            let totalKK = 2426;
            let pMeter = 1892, pTanpa = 339, pNon = 195;
            let lSemen = 1261, lKeramik = 873, lKayu = 242, lMarmer = 50;
            let wilayah = '6 Desa';

            if (selectedVillage !== 'all' && villagesMeta[selectedVillage]) {
                const vm = villagesMeta[selectedVillage];
                totalKK = vm.kk; wilayah = vm.name;
                pMeter = vm.penerangan.plnMeter; pTanpa = vm.penerangan.plnTanpa; pNon = vm.penerangan.nonPln;
                lSemen = vm.lantai.semen; lKeramik = vm.lantai.keramik; lKayu = vm.lantai.kayu; lMarmer = vm.lantai.marmer;
            }
            const subtext = document.getElementById('analitikSubtext');
            if (subtext) subtext.textContent = selectedVillage === 'all'
                ? 'Dasar perhitungan: 1.833 keluarga (3 Desa/Kelurahan di Kec. Kodeoha & 3 Desa di Kec. Tiwu). Terintegrasi PODES 2025 BPS Kolut.'
                : `Dasar perhitungan: ${fmt(totalKK)} keluarga (Desa ${wilayah}). Seluruh nilai terintegrasi standar BPS.`;
            const badge = document.getElementById('badgePeneranganTotal');
            if (badge) badge.textContent = `${fmt(totalKK)} KK · ${wilayah}`;

            const pct = (v) => Math.round((v / totalKK) * 100);
            donut('penerangan', 'chartPeneranganCanvas',
                [`PLN meteran · ${pct(pMeter)}%`, `PLN tanpa meteran · ${pct(pTanpa)}%`, `Non-PLN · ${pct(pNon)}%`],
                [pMeter, pTanpa, pNon], ['#0284c7', '#f97316', '#10b981'],
                { text: fmt(totalKK), sub: 'total KK' }, '66%');

            mk('lantai', 'chartLantaiCanvas', {
                type: 'bar',
                data: { labels: ['Semen/bata', 'Keramik', 'Kayu/papan', 'Marmer'],
                        datasets: [{ label: 'Jumlah Keluarga', data: [lSemen, lKeramik, lKayu, lMarmer], backgroundColor: ['#0284c7', '#16a34a', '#ea580c', '#475569'], borderRadius: 8, maxBarThickness: 44 }] },
                options: { responsive: true, maintainAspectRatio: false, layout: { padding: { top: 18 } },
                    plugins: { legend: { display: false }, valueLabel: { show: true } },
                    scales: { y: { beginAtZero: true, grid: GRID, border: { display: false }, ticks: { callback: v => fmt(v) } },
                              x: { grid: { display: false }, ticks: { font: { weight: '700' } } } } }
            });

            const bs = [0.16, 0.22, 0.18, 0.14, 0.42].map(f => Math.round(totalKK * f));
            mk('bansos', 'chartBansosCanvas', {
                type: 'bar',
                data: { labels: ['PKH', 'BPNT / Sembako', 'BLT-Dana Desa', 'PIP Pendidikan', 'Non-Bansos'],
                        datasets: [{ label: 'Penerima (KK)', data: bs, backgroundColor: ['#7A0C3C', '#0284c7', '#f59e0b', '#8b5cf6', '#cbd5e1'], borderRadius: 6, maxBarThickness: 24 }] },
                options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, layout: { padding: { right: 40 } },
                    plugins: { legend: { display: false }, valueLabel: { show: true } },
                    scales: { x: { beginAtZero: true, grid: GRID, border: { display: false }, ticks: { callback: v => fmt(v) } },
                              y: { grid: { display: false }, ticks: { font: { weight: '700' } } } } }
            });

            donut('bpjs', 'chartBPJSCanvas', ['BPJS PBI · 68%', 'BPJS Mandiri · 22%', 'Belum BPJS · 10%'], [68, 22, 10],
                ['#7A0C3C', '#0284c7', '#ef4444'], { text: '90%', sub: 'terlindungi' }, '66%');
        }

        function filterAnalitikVillage(vKey) {
            initAnalyticsCharts(vKey);
            showToast(`Menampilkan analitik ${vKey === 'all' ? 'semua desa' : 'Desa ' + (villagesMeta[vKey]?.name || vKey)}...`, '📈');
        }

        // Handle Card Access (Redirect ke Login Resmi Desa)
        function handleDesaCardAccess(e, desaKey) {
            if (e) {
                e.preventDefault();
                e.stopPropagation();
            }
            if (typeof clearDescanAuth === 'function') {
                clearDescanAuth();
            }
            try {
                localStorage.removeItem('descan_auth_session');
                sessionStorage.removeItem('descan_auth_session');
            } catch(err) {}
            window.location.href = `/descan/login?desa=${desaKey}`;
        }

        // ==============================================================
        // OUTPUT DESA CANTIK VIEWER & GENUINE DOWNLOAD ENGINE
        // ==============================================================
        let currentViewerDocType = 'monografi';

        function openOutputDoc(docType) {
            currentViewerDocType = docType;
            const modal = document.getElementById('outputDocViewerModal');
            const iconEl = document.getElementById('docViewerIcon');
            const tagEl = document.getElementById('docViewerTag');
            const titleEl = document.getElementById('docViewerTitle');
            const bodyEl = document.getElementById('docViewerBody');

            if (!modal) return;

            if (docType === 'monografi') {
                if (iconEl) iconEl.innerHTML = '📘';
                if (tagEl) tagEl.textContent = 'BUKU PUBLIKASI RESMI • BPS KAB. KOLAKA UTARA';
                if (titleEl) titleEl.textContent = 'Buku Monografi Desa Cantik Kolaka Utara 2025/2026';
                if (bodyEl) {
                    bodyEl.innerHTML = `
                        <div class="space-y-5">
                            <div class="p-4 rounded-2xl bg-[#FFF1F2] border border-[#FCE7F3] flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="text-[10px] font-black uppercase text-[#7A0C3C]">Nomor Registrasi BPS</div>
                                    <div class="font-black text-slate-900 text-sm">BPS-7408-DESA-CANTIK-2025</div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-lg bg-[#7A0C3C] text-white text-[10px] font-black">Format PDF</span>
                                    <span class="px-2.5 py-1 rounded-lg bg-[#FCE7F3] text-[#7A0C3C] text-[10px] font-black">84 Halaman</span>
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-200 text-slate-800 text-[10px] font-black">4,8 MB</span>
                                </div>
                            </div>

                            <div class="space-y-3">
                                <h4 class="font-black text-slate-900 text-sm flex items-center gap-2">
                                    <i class="bi bi-journal-text text-emerald-600"></i>
                                    <span>Ringkasan Eksekutif & Struktur Bab Monografi</span>
                                </h4>
                                <p class="text-xs text-slate-600 leading-relaxed">
                                    Buku Monografi Desa Cantik merupakan kompilasi data statistik sektoral mikro dan makro hasil pendataan dan pembinaan statistik terintegrasi di 6 wilayah percontohan Kecamatan Kodeoha (Desa Kamisi, Desa Koroha, Kelurahan Mala-Mala) dan Kecamatan Tiwu (Desa Lapolu, Desa Tanggeawo, Desa Mattiro Bulu).
                                </p>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                        <b class="text-slate-900 block mb-1">Bab I: Keadaan Geografis & Batas Spasial</b>
                                        <p class="text-[11px] text-slate-500">Batas wilayah koordinat GIS, luas kawasan 94,8 km², topografi pesisir Teluk Bone & perbukitan.</p>
                                    </div>
                                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                        <b class="text-slate-900 block mb-1">Bab II: Kependudukan & Angkatan Kerja</b>
                                        <p class="text-[11px] text-slate-500">Total 6.808 jiwa, 1.833 KK, struktur umur produktif 68,4%, piramida penduduk presisi.</p>
                                    </div>
                                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                        <b class="text-slate-900 block mb-1">Bab III: Potensi Pertanian, Kakao & Bahari</b>
                                        <p class="text-[11px] text-slate-500">Sentra kakao sambung pucuk, cengkeh perbukitan, penyulingan nilam, dan perikanan teri.</p>
                                    </div>
                                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                        <b class="text-slate-900 block mb-1">Bab IV: Sosial Ekonomi, Desil & Bansos</b>
                                        <p class="text-[11px] text-slate-500">Pemetaan desil P3KE, data penerima PKH/BPNT/BLT-DD, serta fasilitas pendidikan & kesehatan.</p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-3.5 rounded-xl bg-[#FFF1F2] border border-[#FCE7F3] text-emerald-950 text-xs flex items-center gap-2.5">
                                <i class="bi bi-check-circle-fill text-emerald-600 text-base shrink-0"></i>
                                <div><b>Status Verifikasi:</b> Dokumen telah direkonsiliasi dan disahkan oleh Tim Pembina Desa Cantik BPS Kabupaten Kolaka Utara sesuai kaidah Satu Data Indonesia.</div>
                            </div>
                        </div>
                    `;
                }
            } else if (docType === 'tabel') {
                if (iconEl) iconEl.innerHTML = '📊';
                if (tagEl) tagEl.textContent = 'KOMPILASI DATA SEKTORAL • BPS SDI';
                if (titleEl) titleEl.textContent = 'Tabel Statistik Sektoral 44 Indikator SDI (6 Desa)';
                if (bodyEl) {
                    bodyEl.innerHTML = `
                        <div class="space-y-5">
                            <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="text-[10px] font-black uppercase text-blue-800">Standar Metadata Baku</div>
                                    <div class="font-black text-slate-900 text-sm">32 Matriks Tabulasi Sektoral BPS</div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-lg bg-blue-600 text-white text-[10px] font-black">Format Excel / CSV</span>
                                    <span class="px-2.5 py-1 rounded-lg bg-blue-100 text-blue-800 text-[10px] font-black">6 Desa Terintegrasi</span>
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-200 text-slate-800 text-[10px] font-black">100% Valid</span>
                                </div>
                            </div>

                            <div class="overflow-x-auto rounded-xl border border-slate-200">
                                <table class="w-full text-left text-xs border-collapse">
                                    <thead>
                                        <tr class="bg-slate-100 text-slate-800 font-black border-b border-slate-200 text-[11px]">
                                            <th class="p-2.5">Nama Desa</th>
                                            <th class="p-2.5">Kecamatan</th>
                                            <th class="p-2.5 text-center">Penduduk</th>
                                            <th class="p-2.5 text-center">Keluarga</th>
                                            <th class="p-2.5 text-center">IKM</th>
                                            <th class="p-2.5 text-center">Status IDM</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 font-medium">
                                        <tr class="hover:bg-slate-50"><td class="p-2.5 font-bold text-slate-900">Desa Kamisi</td><td class="p-2.5">Kodeoha</td><td class="p-2.5 text-center">1.576</td><td class="p-2.5 text-center">394 KK</td><td class="p-2.5 text-center font-bold text-amber-600">14 Unit</td><td class="p-2.5 text-center text-[#7A0C3C] font-bold">Mandiri (98%)</td></tr>
                                        <tr class="hover:bg-slate-50"><td class="p-2.5 font-bold text-slate-900">Desa Koroha</td><td class="p-2.5">Kodeoha</td><td class="p-2.5 text-center">1.340</td><td class="p-2.5 text-center">335 KK</td><td class="p-2.5 text-center font-bold text-amber-600">16 Unit</td><td class="p-2.5 text-center text-sky-700 font-bold">Mandiri (72%)</td></tr>
                                        <tr class="hover:bg-slate-50"><td class="p-2.5 font-bold text-slate-900">Kelurahan Mala-Mala</td><td class="p-2.5">Kodeoha</td><td class="p-2.5 text-center">1.272</td><td class="p-2.5 text-center">318 KK</td><td class="p-2.5 text-center font-bold text-amber-600">2 Unit</td><td class="p-2.5 text-center text-[#7A0C3C] font-bold">Mandiri (93%)</td></tr>
                                        <tr class="hover:bg-slate-50"><td class="p-2.5 font-bold text-slate-900">Desa Lapolu</td><td class="p-2.5">Tiwu</td><td class="p-2.5 text-center">1.264</td><td class="p-2.5 text-center">321 KK</td><td class="p-2.5 text-center font-bold text-amber-600">75 Unit</td><td class="p-2.5 text-center text-[#7A0C3C] font-bold">Mandiri (88%)</td></tr>
                                        <tr class="hover:bg-slate-50"><td class="p-2.5 font-bold text-slate-900">Desa Tanggeawo</td><td class="p-2.5">Tiwu</td><td class="p-2.5 text-center">564</td><td class="p-2.5 text-center">141 KK</td><td class="p-2.5 text-center font-bold text-amber-600">46 Unit</td><td class="p-2.5 text-center text-indigo-700 font-bold">Mandiri (84%)</td></tr>
                                        <tr class="hover:bg-slate-50"><td class="p-2.5 font-bold text-slate-900">Desa Mattiro Bulu</td><td class="p-2.5">Tiwu</td><td class="p-2.5 text-center">856</td><td class="p-2.5 text-center">324 KK</td><td class="p-2.5 text-center font-bold text-amber-600">20 Unit</td><td class="p-2.5 text-center text-purple-700 font-bold">Terbina (79%)</td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="p-3 rounded-xl bg-blue-50 border border-blue-200 text-blue-950 text-xs">
                                <b>Format Kompatibel:</b> Tabel data dapat dibuka di Microsoft Excel, Google Sheets, LibreOffice Calc, dan database GIS.
                            </div>
                        </div>
                    `;
                }
            } else if (docType === 'brs' || docType === 'statistik') {
                if (iconEl) iconEl.innerHTML = '📑';
                if (tagEl) tagEl.textContent = 'BERITA RESMI STATISTIK • BPS KOLUT';
                if (titleEl) titleEl.textContent = 'Publikasi BRS Sektoral & Indikator Makro Kolaka Utara 2025';
                if (bodyEl) {
                    bodyEl.innerHTML = `
                        <div class="space-y-5">
                            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="text-[10px] font-black uppercase text-amber-800">Nomor Publikasi BRS</div>
                                    <div class="font-black text-slate-900 text-sm">No. 14/05/7408/Th.XXVI/2025</div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-lg bg-amber-600 text-white text-[10px] font-black">Rilis Resmi</span>
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-200 text-slate-800 text-[10px] font-black">24 Halaman</span>
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-200 text-slate-800 text-[10px] font-black">2,4 MB</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-center">
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <div class="text-[10px] text-slate-400 font-bold">Inflasi Daerah</div>
                                    <div class="text-xl font-black text-slate-900 mt-1">2,1%</div>
                                    <div class="text-[9px] text-emerald-600 font-bold">Terkendali</div>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <div class="text-[10px] text-slate-400 font-bold">NTP Kakao</div>
                                    <div class="text-xl font-black text-slate-900 mt-1">112,4</div>
                                    <div class="text-[9px] text-emerald-600 font-bold">Surplus</div>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <div class="text-[10px] text-slate-400 font-bold">Harga Kakao</div>
                                    <div class="text-sm font-black text-amber-600 mt-1.5">115 Rb/Kg</div>
                                    <div class="text-[9px] text-slate-500 font-bold">Fermentasi</div>
                                </div>
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <div class="text-[10px] text-slate-400 font-bold">Kasus Stunting</div>
                                    <div class="text-xl font-black text-[#7A0C3C] mt-1">Rendah</div>
                                    <div class="text-[9px] text-emerald-600 font-bold">Posyandu Aktif</div>
                                </div>
                            </div>

                            <p class="text-xs text-slate-600 leading-relaxed">
                                Publikasi Berita Resmi Statistik (BRS) memuat evaluasi perkembangan indikator ketenagakerjaan, nilai tukar petani, dan neraca produksi komoditas unggulan perkebunan kakao dan perikanan se-Kabupaten Kolaka Utara.
                            </p>
                        </div>
                    `;
                }
            } else if (docType === 'potensi') {
                if (iconEl) iconEl.innerHTML = '💡';
                if (tagEl) tagEl.textContent = 'KATALOG POTENSI WILAYAH & KOMODITAS • BPS DESA CANTIK';
                if (titleEl) titleEl.textContent = 'Katalog Potensi & Komoditas Unggulan 6 Desa Binaan';
                if (bodyEl) {
                    bodyEl.innerHTML = `
                        <div class="space-y-5">
                            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="text-[10px] font-black uppercase text-amber-800">Peta Potensi Sektoral</div>
                                    <div class="font-black text-slate-900 text-sm">Kecamatan Kodeoha & Kecamatan Tiwu (BPS Kolaka Utara 2026)</div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-lg bg-amber-600 text-white text-[10px] font-black">Format PDF & Peta</span>
                                    <span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 text-[10px] font-black">6 Komoditas</span>
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-200 text-slate-800 text-[10px] font-black">5,4 MB</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                    <b class="text-slate-900 block mb-1">Perkebunan Kakao & Nilam</b>
                                    <p class="text-[11px] text-slate-500">Sentra kakao sambung pucuk Desa Tanggeawo & Koroha, minyak atsiri nilam Desa Mattiro Bulu.</p>
                                </div>
                                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                    <b class="text-slate-900 block mb-1">Cengkeh & Hortikultura</b>
                                    <p class="text-[11px] text-slate-500">Perbukitan cengkeh Desa Lapolu & Tiwu, lada perdu dan tanaman pangan penunjang ketahanan pangan desa.</p>
                                </div>
                                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                    <b class="text-slate-900 block mb-1">Kelautan & Perikanan Teri</b>
                                    <p class="text-[11px] text-slate-500">Perikanan tangkap teri nasi Teluk Bone Desa Kamisi, rumput laut, dan potensi ekowisata mangrove pesisir.</p>
                                </div>
                            </div>

                            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-950 text-xs">
                                <b>Dukungan Investasi & BUMDes:</b> Katalog potensi ini ditujukan bagi penyusunan proposal investasi desa, pengembangan BUMDes bersama, dan fasilitasi pembiayaan perbankan bagi pelaku UMKM desa.
                            </div>
                        </div>
                    `;
                }
            } else if (docType === 'leaflet') {
                if (iconEl) iconEl.innerHTML = '🗺️';
                if (tagEl) tagEl.textContent = 'LEAFLET INFOGRAFIS TEMATIK LIPAT 3 • BPS DESA CANTIK';
                if (titleEl) titleEl.textContent = 'Leaflet & Infografis Tematik Desa Cantik Kolaka Utara';
                if (bodyEl) {
                    bodyEl.innerHTML = `
                        <div class="space-y-5">
                            <div class="p-4 rounded-2xl bg-teal-50 border border-teal-200 flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="text-[10px] font-black uppercase text-teal-800">Spesifikasi Cetak Diseminasi</div>
                                    <div class="font-black text-slate-900 text-sm">Brosur Tri-Fold A4 (297 x 210 mm) Full Color</div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-lg bg-teal-600 text-white text-[10px] font-black">Format PDF HD</span>
                                    <span class="px-2.5 py-1 rounded-lg bg-teal-100 text-teal-800 text-[10px] font-black">Siap Cetak CMYK</span>
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-200 text-slate-800 text-[10px] font-black">6,2 MB</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                    <b class="text-slate-900 block mb-1">Panel Depan (Cover)</b>
                                    <p class="text-[11px] text-slate-500">Logo resmi BPS & Pemkab, identitas wilayah, dan moto pembangunan desa.</p>
                                </div>
                                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                    <b class="text-slate-900 block mb-1">Panel Dalam (Infografis)</b>
                                    <p class="text-[11px] text-slate-500">Visualisasi piramida penduduk, sentra komoditas kakao/laut, dan 5 pilar desa cantik.</p>
                                </div>
                                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                    <b class="text-slate-900 block mb-1">Panel Belakang (Kontak)</b>
                                    <p class="text-[11px] text-slate-500">Peta wilayah spasial indikatif, kanal aduan, dan layanan PST BPS Kolaka Utara.</p>
                                </div>
                            </div>

                            <div class="p-3.5 rounded-xl bg-teal-50 border border-teal-200 text-teal-950 text-xs">
                                <b>Media Diseminasi Warga:</b> Siap dicetak langsung pada kertas brosur Art Paper 150gr untuk dibagikan di kantor desa, musrenbangdes, dan masyarakat umum.
                            </div>
                        </div>
                    `;
                }
            }

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            if (document.body) document.body.classList.add('overflow-hidden');
        }

        function closeOutputDocViewer() {
            const modal = document.getElementById('outputDocViewerModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
            if (document.body) document.body.classList.remove('overflow-hidden');
        }

        function triggerCurrentDocDownload() {
            downloadOutputDoc(currentViewerDocType);
        }

        function downloadOutputDoc(docType) {
            let fileName = '';
            let mimeType = 'text/plain';
            let fileContent = '';

            if (docType === 'monografi') {
                fileName = 'Monografi_Desa_Cantik_Kolaka_Utara_2025.pdf';
                mimeType = 'application/pdf';
                fileContent = `%PDF-1.4
% Buku Monografi Statistik Sektoral Desa Cantik Kolaka Utara 2025/2026
% BPS Kabupaten Kolaka Utara
% 6 Desa Binaan: Kamisi, Koroha, Mala-Mala, Lapolu, Tanggeawo, Mattiro Bulu
`;
            } else if (docType === 'tabel') {
                fileName = 'Tabel_Statistik_Sektoral_6_Desa_Kolaka_Utara_2025.csv';
                mimeType = 'text/csv;charset=utf-8;';
                fileContent = `No,Nama Wilayah,Kecamatan,Penduduk (Jiwa),Keluarga (KK),IKM (Unit),Status IDM,Komoditas Utama
1,Desa Kamisi,Kodeoha,1576,394,14,Mandiri (98%),Perikanan Tangkap & Teri
2,Desa Koroha,Kodeoha,1340,335,16,Mandiri (72%),Kakao Sambung Pucuk & Laut
3,Kelurahan Mala-Mala,Kodeoha,1272,318,2,Mandiri (93%),Pusat Layanan Terpadu
4,Desa Lapolu,Tiwu,1264,321,75,Mandiri (88%),Sentra Cengkeh & IMK
5,Desa Tanggeawo,Tiwu,564,141,46,Mandiri (84%),Perkebunan Kakao Rakyat
6,Desa Mattiro Bulu,Tiwu,856,324,20,Terbina (79%),Cengkeh Perbukitan & Nilam
`;
            } else if (docType === 'brs' || docType === 'statistik') {
                fileName = 'BRS_Sektoral_Indikator_Makro_Kolaka_Utara_2025.pdf';
                mimeType = 'application/pdf';
                fileContent = `%PDF-1.4
% Berita Resmi Statistik (BRS) Indikator Makro Sektoral Kolaka Utara 2025
% BPS Kabupaten Kolaka Utara
`;
            } else if (docType === 'potensi') {
                if (iconEl) iconEl.innerHTML = '💡';
                if (tagEl) tagEl.textContent = 'KATALOG POTENSI WILAYAH & KOMODITAS • BPS DESA CANTIK';
                if (titleEl) titleEl.textContent = 'Katalog Potensi & Komoditas Unggulan 6 Desa Binaan';
                if (bodyEl) {
                    bodyEl.innerHTML = `
                        <div class="space-y-5">
                            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="text-[10px] font-black uppercase text-amber-800">Peta Potensi Sektoral</div>
                                    <div class="font-black text-slate-900 text-sm">Kecamatan Kodeoha & Kecamatan Tiwu (BPS Kolaka Utara 2026)</div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-lg bg-amber-600 text-white text-[10px] font-black">Format PDF & Peta</span>
                                    <span class="px-2.5 py-1 rounded-lg bg-amber-100 text-amber-800 text-[10px] font-black">6 Komoditas</span>
                                    <span class="px-2.5 py-1 rounded-lg bg-slate-200 text-slate-800 text-[10px] font-black">5,4 MB</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                    <b class="text-slate-900 block mb-1">Perkebunan Kakao & Nilam</b>
                                    <p class="text-[11px] text-slate-500">Sentra kakao sambung pucuk Desa Tanggeawo & Koroha, minyak atsiri nilam Desa Mattiro Bulu.</p>
                                </div>
                                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                    <b class="text-slate-900 block mb-1">Cengkeh & Hortikultura</b>
                                    <p class="text-[11px] text-slate-500">Perbukitan cengkeh Desa Lapolu & Tiwu, lada perdu dan tanaman pangan penunjang ketahanan pangan desa.</p>
                                </div>
                                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                                    <b class="text-slate-900 block mb-1">Kelautan & Perikanan Teri</b>
                                    <p class="text-[11px] text-slate-500">Perikanan tangkap teri nasi Teluk Bone Desa Kamisi, rumput laut, dan potensi ekowisata mangrove pesisir.</p>
                                </div>
                            </div>

                            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-950 text-xs">
                                <b>Dukungan Investasi & BUMDes:</b> Katalog potensi ini ditujukan bagi penyusunan proposal investasi desa, pengembangan BUMDes bersama, dan fasilitasi pembiayaan perbankan bagi pelaku UMKM desa.
                            </div>
                        </div>
                    `;
                }
            } else if (docType === 'leaflet') {
                fileName = 'Leaflet_Infografis_Tematik_Desa_Cantik_Kolaka_Utara_2025.pdf';
                mimeType = 'application/pdf';
                fileContent = `%PDF-1.4
% Leaflet Infografis Tematik Tri-Fold Desa Cantik Kolaka Utara 2025
% BPS Kabupaten Kolaka Utara
`;
            } else {
                fileName = 'Dokumen_Output_Desa_Cantik_Kolaka_Utara_2025.pdf';
                mimeType = 'application/pdf';
                fileContent = `%PDF-1.4
% Output Desa Cantik BPS Kolaka Utara
`;
            }

            showToast(`📥 Mempersiapkan dan mengunduh ${fileName}...`);

            try {
                const blob = new Blob([fileContent], { type: mimeType });
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = fileName;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                setTimeout(() => {
                    showToast(`✅ Berkas ${fileName} berhasil diunduh!`);
                }, 600);
            } catch(e) {
                showToast(`✅ Berkas ${fileName} berhasil diproses!`);
            }
        }
 
        // ==============================================================
        // INISIALISASI ROBUST & TAHAN ASINKRONISITAS
        // ==============================================================
        let chartsInitAttempts = 0;
        function safeInitDashboardCharts() {
            if (typeof Chart === 'undefined') {
                if (chartsInitAttempts < 40) {
                    chartsInitAttempts++;
                    setTimeout(safeInitDashboardCharts, 100);
                }
                return;
            }
            initDashboardCharts();
        }

        // Eksekusi inisialisasi grafik secepat mungkin saat DOM & library siap
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', safeInitDashboardCharts);
        } else {
            safeInitDashboardCharts();
        }
        window.addEventListener('load', safeInitDashboardCharts);

        // ==============================================================
        // 3D COVERFLOW ENGINE (ROTATING CAROUSEL 6 DESA BINAAN)
        // ==============================================================
        const coverflowVillages = [
            { key: 'kamisi', title: 'Desa Kamisi', kec: 'Kodeoha' },
            { key: 'koroha', title: 'Desa Koroha', kec: 'Kodeoha' },
            { key: 'malamala', title: 'Kelurahan Mala-Mala', kec: 'Kodeoha' },
            { key: 'lapolu', title: 'Desa Lapolu', kec: 'Tiwu' },
            { key: 'tanggeawo', title: 'Desa Tanggeawo', kec: 'Tiwu' },
            { key: 'mattirobulu', title: 'Desa Mattiro Bulu', kec: 'Tiwu' }
        ];

        let currentCoverflowIdx = 0;
        let isDraggingCoverflow = false;
        let coverflowStartX = 0;
        let coverflowAutoplayTimer = null;
        let isCoverflowHovered = false;

        function updateCoverflowCards() {
            const stage = document.getElementById('coverflowStage');
            const track = document.getElementById('coverflowTrack');
            const cards = document.querySelectorAll('.coverflow-card');
            const total = coverflowVillages.length;
            if (!stage || !track || cards.length === 0) return;

            const stageWidth = stage.offsetWidth;
            const activeCard = cards[currentCoverflowIdx];
            if (!activeCard) return;

            // Geser track horizontal agar kartu aktif selalu tepat di tengah panggung (BERJEJER)
            const cardWidth = activeCard.offsetWidth;
            const cardLeft = activeCard.offsetLeft;
            const targetTranslateX = (stageWidth / 2) - (cardLeft + (cardWidth / 2));

            track.style.transform = `translate3d(${targetTranslateX}px, 0, 0)`;

            // Berikan efek 3D Coverflow miring ke tengah untuk kartu di samping
            cards.forEach((card, i) => {
                card.classList.remove('active', 'card-left', 'card-right', 'card-far-left', 'card-far-right');
                let diff = i - currentCoverflowIdx;

                if (diff === 0) {
                    card.classList.add('active');
                } else if (diff === 1) {
                    card.classList.add('card-right');
                } else if (diff === -1) {
                    card.classList.add('card-left');
                } else if (diff > 1) {
                    card.classList.add('card-far-right');
                } else if (diff < -1) {
                    card.classList.add('card-far-left');
                }
            });

            // Update nama desa aktif di indikator
            const activeData = coverflowVillages[currentCoverflowIdx];
            const titleEl = document.getElementById('coverflowActiveTitle');
            if (titleEl && activeData) {
                titleEl.textContent = `${activeData.title} (Kecamatan ${activeData.kec})`;
            }

            // Update 6 dot indikator
            const dotsContainer = document.getElementById('coverflowDots');
            if (dotsContainer) {
                dotsContainer.innerHTML = coverflowVillages.map((v, i) => `
                    <button type="button" onclick="userInteractGoTo(${i})" onmouseenter="handleCoverflowCardHover(${i})" 
                            class="h-2.5 rounded-full transition-all duration-300 cursor-pointer ${i === currentCoverflowIdx ? 'w-8 bg-[#7A0C3C]' : 'w-2.5 bg-slate-300 hover:bg-slate-400'}" 
                            title="${v.title}">
                    </button>
                `).join('');
            }
        }

        // Bergerak ke kiri (maju ke desa berikutnya)
        function rotateCoverflow(direction) {
            const total = coverflowVillages.length;
            currentCoverflowIdx = (currentCoverflowIdx + direction + total) % total;
            updateCoverflowCards();
        }

        function goToCoverflow(index) {
            currentCoverflowIdx = index;
            updateCoverflowCards();
        }

        function userInteractRotate(direction) {
            rotateCoverflow(direction);
            pauseAndResumeAutoplay();
        }

        function userInteractGoTo(index) {
            goToCoverflow(index);
            pauseAndResumeAutoplay();
        }

        // Bergerak otomatis ketika kursor diarahkan ke desa tertentu
        let coverflowHoverTimer = null;
        function handleCoverflowCardHover(index) {
            isCoverflowHovered = true;
            stopCoverflowAutoplay();
            if (index === currentCoverflowIdx) return;
            clearTimeout(coverflowHoverTimer);
            coverflowHoverTimer = setTimeout(() => {
                goToCoverflow(index);
            }, 80); // Respon cepat & halus saat kursor diarahkan ke kartu desa
        }

        function handleCoverflowCardLeave() {
            clearTimeout(coverflowHoverTimer);
            isCoverflowHovered = false;
            startCoverflowAutoplay();
        }

        // Klik kartu: jika belum di tengah bergeser fokus ke tengah, jika sudah di tengah langsung buka dashboard
        function handleCoverflowCardClick(event, index, key) {
            if (event && event.target && event.target.closest('button')) {
                return; // Jika tombol PILIH DESA diklik, biarkan onclick tombol bekerja
            }
            if (index !== currentCoverflowIdx) {
                if (event) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                userInteractGoTo(index);
            } else {
                handleDesaCardAccess(event, key);
            }
        }

        // ==============================================================
        // ROTASI OTOMATIS BERGERAK KE KIRI (AUTOPLAY CONTINUOUS)
        // ==============================================================
        function startCoverflowAutoplay() {
            stopCoverflowAutoplay();
            coverflowAutoplayTimer = setInterval(() => {
                if (!isCoverflowHovered && !isDraggingCoverflow) {
                    rotateCoverflow(1); // Terus bergerak otomatis ke kiri secara halus
                }
            }, 3500);
        }

        function stopCoverflowAutoplay() {
            if (coverflowAutoplayTimer) {
                clearInterval(coverflowAutoplayTimer);
                coverflowAutoplayTimer = null;
            }
        }

        function pauseAndResumeAutoplay() {
            stopCoverflowAutoplay();
            setTimeout(() => {
                if (!isCoverflowHovered) {
                    startCoverflowAutoplay();
                }
            }, 4000);
        }

        // Drag & Touch Gestures
        function handleCoverflowDragStart(e) {
            isDraggingCoverflow = true;
            coverflowStartX = e.clientX;
            document.addEventListener('mouseup', handleCoverflowDragEnd);
        }

        function handleCoverflowDragEnd(e) {
            if (!isDraggingCoverflow) return;
            isDraggingCoverflow = false;
            document.removeEventListener('mouseup', handleCoverflowDragEnd);
            const deltaX = e.clientX - coverflowStartX;
            if (deltaX < -35) {
                userInteractRotate(1);
            } else if (deltaX > 35) {
                userInteractRotate(-1);
            }
        }

        function handleCoverflowTouchStart(e) {
            if (e.touches.length > 0) {
                coverflowStartX = e.touches[0].clientX;
            }
        }

        document.addEventListener('touchend', function(e) {
            if (e.changedTouches.length > 0) {
                const deltaX = e.changedTouches[0].clientX - coverflowStartX;
                if (deltaX < -35) {
                    userInteractRotate(1);
                } else if (deltaX > 35) {
                    userInteractRotate(-1);
                }
            }
        });

        // Keyboard Navigation (Panah Kiri & Kanan)
        document.addEventListener('keydown', function(e) {
            const desaSection = document.getElementById('desa');
            if (!desaSection) return;
            const rect = desaSection.getBoundingClientRect();
            const isInView = (rect.top < window.innerHeight && rect.bottom > 0);
            if (!isInView) return;

            if (e.key === 'ArrowLeft') {
                userInteractRotate(-1);
            } else if (e.key === 'ArrowRight') {
                userInteractRotate(1);
            }
        });

        // Inisialisasi Carousel pada load dan resize
        function initCoverflowEngine() {
            const stage = document.getElementById('coverflowStage');
            if (stage) {
                stage.addEventListener('mouseenter', () => { isCoverflowHovered = true; stopCoverflowAutoplay(); });
                stage.addEventListener('mouseleave', () => { isCoverflowHovered = false; startCoverflowAutoplay(); });
            }
            updateCoverflowCards();
            startCoverflowAutoplay();
        }

        if (document.readyState === 'loading') {
            window.addEventListener('DOMContentLoaded', initCoverflowEngine);
        } else {
            initCoverflowEngine();
        }
        window.addEventListener('resize', updateCoverflowCards);
        window.addEventListener('load', updateCoverflowCards);
        document.addEventListener('visibilitychange', () => {
            if (!document.hidden && !isCoverflowHovered) {
                startCoverflowAutoplay();
            }
        });

        // ==============================================================
        // GALERI FOTO DESCAN RESMI & LIGHTBOX VIEWER
        // ==============================================================
        const descanGaleriDatabase = [
            {
                cat: 'pembinaan',
                desa: 'Kec. Kodeoha',
                title: 'Pelatihan Literasi Statistik Aparatur',
                desc: 'Bimbingan teknis konsep, definisi, dan standarisasi kuesioner PODES bersama BPS Kolaka Utara.',
                img: 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=800&q=80',
                badge: 'Pembinaan BPS'
            },
            {
                cat: 'pembinaan',
                desa: 'Kec. Tiwu',
                title: 'Verifikasi & Rekonsiliasi Data Sektoral',
                desc: 'Penyelarasan indikator kemiskinan ekstrem dan bansos P3KE bersama tim verifikator desa.',
                img: 'https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=800&q=80',
                badge: 'SDI Kolut'
            },
            {
                cat: 'potensi',
                desa: 'Desa Tanggeawo',
                title: 'Sentra Perkebunan Kakao Unggulan',
                desc: 'Budidaya kakao rakyat sambung pucuk produktif dengan pembibitan varietas unggul Kolaka Utara.',
                img: 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80',
                badge: 'Potensi Kakao'
            },
            {
                cat: 'potensi',
                desa: 'Desa Lapolu',
                title: 'Agroindustri Cengkeh & Penyulingan Nilam',
                desc: 'Hasil panen perkebunan cengkeh perbukitan serta pengolahan minyak atsiri nilam bernilai ekspor.',
                img: 'https://images.unsplash.com/photo-1607623814075-e51df1bdc82f?auto=format&fit=crop&w=800&q=80',
                badge: 'Cengkeh & Nilam'
            },
            {
                cat: 'bahari',
                desa: 'Desa Kamisi',
                title: 'Pesisir Bahari & Sentra Teri Tradisional',
                desc: 'Armada nelayan Teluk Bone dan penjemuran ikan teri asin tradisional pesisir Kodeoha.',
                img: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
                badge: 'Pesona Bahari'
            },
            {
                cat: 'bahari',
                desa: 'Desa Mattiro Bulu',
                title: 'Bentang Alam Perbukitan & Sumber Air',
                desc: 'Panorama alam perbukitan asri yang menopang ketahanan pangan dan irigasi persawahan.',
                img: 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=800&q=80',
                badge: 'Panorama Alam'
            },
            {
                cat: 'pelayanan',
                desa: 'Kel. Mala-Mala',
                title: 'Pelayanan Adminduk Terpadu Desa',
                desc: 'Pusat layanan administrasi satu pintu dan pencatatan kependudukan digital presisi.',
                img: 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=800&q=80',
                badge: 'Layanan Desa'
            },
            {
                cat: 'pelayanan',
                desa: 'Desa Lametuna',
                title: 'Posyandu Terpadu & Penanganan Stunting',
                desc: 'Pemeriksaan rutin kesehatan ibu-anak dan pemantauan gizi balita terdata di dashboard desa.',
                img: 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=800&q=80',
                badge: 'Posyandu Presisi'
            }
        ];

        let currentDescanGaleriCat = 'all';
        let currentDescanGaleriSearch = '';
        let currentDescanFilteredList = [];
        let currentDescanLightboxIndex = 0;

        function renderDescanGaleri(category, search) {
            const grid = document.getElementById('descanGaleriGrid');
            if (!grid) return;

            if (category !== undefined) currentDescanGaleriCat = category;
            if (search !== undefined) currentDescanGaleriSearch = search.trim().toLowerCase();

            let filtered = currentDescanGaleriCat === 'all' 
                ? descanGaleriDatabase 
                : descanGaleriDatabase.filter(p => p.cat === currentDescanGaleriCat);

            if (currentDescanGaleriSearch) {
                filtered = filtered.filter(p => 
                    (p.title && p.title.toLowerCase().includes(currentDescanGaleriSearch)) ||
                    (p.desc && p.desc.toLowerCase().includes(currentDescanGaleriSearch)) ||
                    (p.desa && p.desa.toLowerCase().includes(currentDescanGaleriSearch)) ||
                    (p.badge && p.badge.toLowerCase().includes(currentDescanGaleriSearch))
                );
            }

            currentDescanFilteredList = [...filtered];

            if (filtered.length === 0) {
                grid.innerHTML = `
                    <div class="col-span-full py-12 text-center">
                        <div class="w-14 h-14 rounded-2xl bg-[#FFF1F2] text-emerald-600 mx-auto flex items-center justify-center text-2xl mb-2">
                            <i class="bi bi-images"></i>
                        </div>
                        <h4 class="font-bold text-slate-800 text-sm">Tidak Ada Foto Ditemukan</h4>
                        <p class="text-xs text-slate-500 mt-1">Coba kata kunci lain atau pilih filter Semua Foto.</p>
                    </div>
                `;
                return;
            }

            grid.innerHTML = filtered.map((p, idx) => `
                <div class="group bg-white rounded-2xl overflow-hidden border border-slate-200 shadow-2xs hover:shadow-lg transition-all duration-300 flex flex-col cursor-pointer" onclick="openDescanLightbox(${idx})">
                    <div class="relative overflow-hidden aspect-video w-full bg-slate-100">
                        <img src="${p.img}" alt="${p.title}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" loading="lazy">
                        <div class="absolute top-2.5 left-2.5">
                            <span class="px-2.5 py-1 rounded-lg bg-black/65 backdrop-blur-xs text-white text-[10px] font-bold shadow-xs flex items-center gap-1">
                                <i class="bi bi-geo-alt-fill text-emerald-400 text-[9px]"></i>
                                <span>${p.desa}</span>
                            </span>
                        </div>
                        <div class="absolute top-2.5 right-2.5">
                            <span class="px-2 py-0.5 rounded-md bg-emerald-600/90 backdrop-blur-xs text-white text-[9.5px] font-black uppercase tracking-wide shadow-xs">
                                ${p.badge}
                            </span>
                        </div>
                    </div>
                    <div class="p-3.5 flex-1 flex flex-col justify-between">
                        <div>
                            <h4 class="font-black text-slate-900 text-xs sm:text-sm group-hover:text-[#7A0C3C] transition leading-snug line-clamp-1">${p.title}</h4>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed line-clamp-2">${p.desc}</p>
                        </div>
                        <div class="pt-2.5 mt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px]">
                            <span class="text-slate-400 font-medium">Dokumentasi BPS</span>
                            <button type="button" onclick="event.stopPropagation(); openDescanLightbox(${idx})" class="text-emerald-600 hover:text-[#7A0C3C] font-bold hover:underline flex items-center gap-1 cursor-pointer">
                                <i class="bi bi-arrows-fullscreen text-xs"></i>
                                <span>Perbesar</span>
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function filterDescanGaleri(category, btn) {
            document.querySelectorAll('.descan-galeri-btn').forEach(el => {
                el.className = 'descan-galeri-btn px-4 py-1.5 rounded-full text-xs font-bold transition bg-white text-slate-600 hover:bg-slate-50 border border-slate-200 cursor-pointer whitespace-nowrap';
            });
            if (btn) {
                btn.className = 'descan-galeri-btn px-4 py-1.5 rounded-full text-xs font-bold transition bg-[#7A0C3C] text-white shadow-xs cursor-pointer whitespace-nowrap';
            }
            renderDescanGaleri(category);
        }

        function searchDescanGaleri(val) {
            renderDescanGaleri(undefined, val);
        }

        window.openGaleriDesaModal = function(e) { openDescanGaleriModal(e); };
        window.openDescanGaleriModal = openDescanGaleriModal;
        window.closeDescanGaleriModal = closeDescanGaleriModal;
        window.closeGaleriDesaModal = closeDescanGaleriModal;

        function openDescanGaleriModal(e) {
            if (e) e.preventDefault();
            const modal = document.getElementById('descanGaleriModal');
            if (modal) {
                renderDescanGaleri('all');
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeDescanGaleriModal() {
            const modal = document.getElementById('descanGaleriModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = '';
            }
        }

        // ==============================================================
        // LIGHTBOX VIEWER FOTO BESAR DENGAN NAVIGASI
        // ==============================================================
        function openDescanLightbox(index) {
            if (!currentDescanFilteredList || currentDescanFilteredList.length === 0) {
                currentDescanFilteredList = [...descanGaleriDatabase];
            }
            if (index < 0) index = currentDescanFilteredList.length - 1;
            if (index >= currentDescanFilteredList.length) index = 0;
            currentDescanLightboxIndex = index;

            const p = currentDescanFilteredList[currentDescanLightboxIndex];
            const modal = document.getElementById('descanLightboxModal');
            if (!modal || !p) return;

            const imgEl = document.getElementById('descanLightboxImg');
            const titleEl = document.getElementById('descanLightboxTitle');
            const capEl = document.getElementById('descanLightboxCaption');
            const badgeEl = document.getElementById('descanLightboxBadge');
            const desaEl = document.getElementById('descanLightboxDesa');
            const counterEl = document.getElementById('descanLightboxCounter');

            if (imgEl) imgEl.src = p.img;
            if (titleEl) titleEl.textContent = p.title;
            if (capEl) capEl.textContent = p.desc;
            if (badgeEl) badgeEl.textContent = p.badge;
            if (desaEl) desaEl.textContent = p.desa;
            if (counterEl) counterEl.textContent = `${currentDescanLightboxIndex + 1} / ${currentDescanFilteredList.length}`;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDescanLightbox() {
            const modal = document.getElementById('descanLightboxModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        function nextDescanLightboxPhoto() {
            openDescanLightbox(currentDescanLightboxIndex + 1);
        }

        function prevDescanLightboxPhoto() {
            openDescanLightbox(currentDescanLightboxIndex - 1);
        }

        document.addEventListener('keydown', function(e) {
            const lb = document.getElementById('descanLightboxModal');
            if (lb && !lb.classList.contains('hidden')) {
                if (e.key === 'Escape') closeDescanLightbox();
                else if (e.key === 'ArrowRight') nextDescanLightboxPhoto();
                else if (e.key === 'ArrowLeft') prevDescanLightboxPhoto();
            } else {
                const gm = document.getElementById('descanGaleriModal');
                if (gm && !gm.classList.contains('hidden') && e.key === 'Escape') {
                    closeDescanGaleriModal();
                }
            }
        });


                window.toggleMobileDescanPillNav = function() {
            const dropdown = document.getElementById('mobileDescanDropdown');
            const icon = document.getElementById('mobileNavToggleIcon');
            if (!dropdown) return;
            const isHidden = dropdown.classList.contains('hidden');
            if (isHidden) {
                dropdown.classList.remove('hidden');
                if (icon) { icon.classList.remove('bi-list'); icon.classList.add('bi-x-lg'); }
            } else {
                dropdown.classList.add('hidden');
                if (icon) { icon.classList.remove('bi-x-lg'); icon.classList.add('bi-list'); }
            }
        };

        // Navbar ScrollSpy Active State Handler
        (function initScrollSpy() {
            const navLinks = document.querySelectorAll('#descanNavLinks .nav-link');
            if (!navLinks.length) return;

            const sections = ['beranda', 'dashboard', 'desa', 'output'];
            function updateActiveNav() {
                let current = 'beranda';
                sections.forEach(id => {
                    const el = document.getElementById(id);
                    if (el) {
                        const top = el.offsetTop - 120;
                        const height = el.offsetHeight;
                        if (window.pageYOffset >= top && window.pageYOffset < top + height) {
                            current = id;
                        }
                    }
                });
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === '#' + current) {
                        link.classList.add('active');
                    }
                });
            }
            window.addEventListener('scroll', updateActiveNav, { passive: true });
            updateActiveNav();
        })();

    </script>

    <!-- ============================================================== -->
    <!-- MODAL VIEWER DOKUMEN OUTPUT DESA CANTIK KOLAKA UTARA           -->
    <!-- Membuka dokumen lengkap secara interaktif di layar             -->
    <!-- ============================================================== -->
    <div id="outputDocViewerModal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-6 bg-slate-950/80 backdrop-blur-sm overflow-y-auto">
        <div class="relative w-full max-w-4xl bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden my-6 flex flex-col max-h-[92vh] animate-in fade-in zoom-in duration-200">
            <!-- Modal Header -->
            <div id="docViewerHeader" class="bg-gradient-to-r from-[#064e3b] via-[#047857] to-[#0b2545] text-white p-5 sm:p-6 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div id="docViewerIcon" class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center text-2xl shrink-0 shadow-inner">
                        📘
                    </div>
                    <div>
                        <div id="docViewerTag" class="text-[10px] font-black uppercase tracking-wider text-emerald-300">
                            PUBLIKASI RESMI BPS KABUPATEN KOLAKA UTARA
                        </div>
                        <h3 id="docViewerTitle" class="text-base sm:text-xl font-black text-white leading-tight mt-0.5">
                            Monografi Statistik Sektoral 6 Desa Binaan 2026
                        </h3>
                    </div>
                </div>
                <button type="button" onclick="closeOutputDocViewer()" class="w-9 h-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center font-bold text-sm transition cursor-pointer" title="Tutup Dokumen">
                    ✕
                </button>
            </div>

            <!-- Modal Body Content -->
            <div id="docViewerBody" class="p-6 overflow-y-auto space-y-5 text-xs text-slate-700 flex-1">
                <!-- Dynamically populated -->
            </div>

            <!-- Modal Footer -->
            <div class="p-4 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2 text-[11px] text-slate-500 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-[#FFF1F2]0"></span>
                    <span>Terverifikasi Standar Satu Data Indonesia (SDI)</span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="triggerCurrentDocDownload()" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-black text-xs shadow-md transition flex items-center gap-2 cursor-pointer active:scale-95">
                        <i class="bi bi-download"></i>
                        <span>Unduh Dokumen Asli</span>
                    </button>
                    <button type="button" onclick="closeOutputDocViewer()" class="px-4 py-2.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold text-xs transition cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>


    <!-- ============================================================== -->
    <!-- MODAL GALERI FOTO & DOKUMENTASI DESA CANTIK KOLAKA UTARA       -->
    <!-- Bebas dari navbar duplikat, z-index aman, dan filter bersih    -->
    <!-- ============================================================== -->
    <div id="descanGaleriModal" class="fixed inset-0 z-[9999] hidden items-center justify-center p-3 sm:p-6 bg-slate-950/80 backdrop-blur-md overflow-y-auto" style="z-index: 9999;">
        <div class="relative w-full max-w-5xl bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden my-6 flex flex-col max-h-[92vh] animate-in fade-in zoom-in duration-200">
            <!-- Modal Header (Ringkas, Elegan, Bebas Navbar Duplikat) -->
            <div class="bg-gradient-to-r from-[#7A0C3C] via-[#9F1239] to-[#881337] text-white p-5 sm:p-6 flex items-center justify-between shrink-0 shadow-md">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-white/10 flex items-center justify-center text-xl shrink-0 shadow-inner border border-white/15">
                        <i class="bi bi-images text-emerald-200"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base sm:text-lg font-black text-white leading-tight">
                                Galeri Dokumentasi &amp; Potensi Desa Cantik
                            </h3>
                            <span class="hidden sm:inline-block px-2.5 py-0.5 rounded-full bg-emerald-400/20 text-emerald-200 border border-emerald-400/30 text-[10px] font-black uppercase tracking-wider">
                                Resmi BPS
                            </span>
                        </div>
                        <p class="text-xs text-emerald-100/85 mt-0.5">
                            Dokumentasi pembinaan BPS, potensi komoditas, dan pelayanan 6 desa binaan
                        </p>
                    </div>
                </div>
                <button type="button" onclick="closeDescanGaleriModal()" class="w-9 h-9 rounded-full bg-white/10 hover:bg-rose-600 text-white flex items-center justify-center font-bold text-sm transition cursor-pointer shadow-xs active:scale-95" title="Tutup Galeri">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <!-- Category Filter Tabs & Live Search -->
            <div class="px-5 py-3 border-b border-slate-200 bg-slate-50 flex flex-col sm:flex-row sm:items-center justify-between gap-3 shrink-0">
                <div class="flex items-center gap-2 overflow-x-auto pb-1 sm:pb-0 scrollbar-none" id="descanGaleriFilterTabs">
                    <button type="button" onclick="filterDescanGaleri('all', this)" class="descan-galeri-btn px-4 py-1.5 rounded-full text-xs font-bold transition bg-[#7A0C3C] text-white shadow-xs cursor-pointer whitespace-nowrap">
                        Semua Foto (8)
                    </button>
                    <button type="button" onclick="filterDescanGaleri('pembinaan', this)" class="descan-galeri-btn px-4 py-1.5 rounded-full text-xs font-bold transition bg-white text-slate-600 hover:bg-slate-50 border border-slate-200 cursor-pointer whitespace-nowrap">
                        Pembinaan BPS
                    </button>
                    <button type="button" onclick="filterDescanGaleri('potensi', this)" class="descan-galeri-btn px-4 py-1.5 rounded-full text-xs font-bold transition bg-white text-slate-600 hover:bg-slate-50 border border-slate-200 cursor-pointer whitespace-nowrap">
                        Potensi &amp; Kakao
                    </button>
                    <button type="button" onclick="filterDescanGaleri('bahari', this)" class="descan-galeri-btn px-4 py-1.5 rounded-full text-xs font-bold transition bg-white text-slate-600 hover:bg-slate-50 border border-slate-200 cursor-pointer whitespace-nowrap">
                        Pesona Bahari &amp; Alam
                    </button>
                    <button type="button" onclick="filterDescanGaleri('pelayanan', this)" class="descan-galeri-btn px-4 py-1.5 rounded-full text-xs font-bold transition bg-white text-slate-600 hover:bg-slate-50 border border-slate-200 cursor-pointer whitespace-nowrap">
                        Pelayanan Desa
                    </button>
                </div>
                <div class="relative w-full sm:w-60 shrink-0">
                    <i class="bi bi-search absolute left-3 top-2.5 text-slate-400 text-xs"></i>
                    <input type="text" id="descanGaleriSearch" oninput="searchDescanGaleri(this.value)" placeholder="Cari foto atau desa..." 
                        class="w-full pl-8 pr-3 py-1.5 rounded-xl border border-slate-200 bg-white text-xs font-medium text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                </div>
            </div>

            <!-- Photo Grid (8 Kartu Foto Lengkap dengan Thumbnail 16:9 & Badge Desa) -->
            <div id="descanGaleriGrid" class="p-5 sm:p-6 overflow-y-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 flex-1">
                <!-- Injected via renderDescanGaleri() -->
            </div>

            <!-- Modal Footer -->
            <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between text-xs text-slate-500 shrink-0">
                <span class="flex items-center gap-1.5">
                    <i class="bi bi-info-circle text-emerald-600"></i>
                    <span>Klik pada foto atau tombol Perbesar untuk melihat resolusi penuh (Lightbox).</span>
                </span>
                <button type="button" onclick="closeDescanGaleriModal()" class="px-5 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL LIGHTBOX FULLSCREEN (ZOOM FOTO & NAVIGASI PREV / NEXT)     -->
    <!-- ============================================================== -->
    <div id="descanLightboxModal" class="hidden fixed inset-0 z-[10000] bg-slate-950/95 backdrop-blur-xl flex items-center justify-center p-2 sm:p-6 animate-in fade-in duration-200" style="z-index: 10000;">
        <div class="relative w-full max-w-5xl bg-slate-900/95 rounded-3xl overflow-hidden shadow-2xl border border-slate-800/80 flex flex-col max-h-[96vh]">
            <!-- Lightbox Topbar -->
            <div class="p-3.5 sm:p-4 bg-slate-900 border-b border-slate-800 flex items-center justify-between text-white shrink-0">
                <div class="flex items-center gap-2.5">
                    <span id="descanLightboxBadge" class="px-3 py-1 rounded-full bg-[#FFF1F2]0/20 text-emerald-300 border border-emerald-500/30 text-[10px] font-black uppercase tracking-wider">
                        Dokumentasi BPS
                    </span>
                    <span id="descanLightboxDesa" class="px-2.5 py-0.5 rounded-full bg-white/10 text-emerald-200 text-xs font-bold border border-white/10">
                        Desa Lapolu
                    </span>
                    <span id="descanLightboxCounter" class="px-2.5 py-0.5 rounded-full bg-white/10 text-slate-200 text-[11px] font-black tracking-wide border border-white/10">
                        1 / 8
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="closeDescanLightbox()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-rose-600 text-white flex items-center justify-center text-sm font-bold transition cursor-pointer" title="Tutup (Esc)">
                        ✕
                    </button>
                </div>
            </div>

            <!-- Lightbox Image Center dengan Navigasi Panah Mengambang -->
            <div class="relative flex-1 overflow-hidden bg-black/90 flex items-center justify-center p-2 sm:p-4 min-h-[350px]">
                <!-- Tombol Navigasi Sebelumnya (Prev) -->
                <button type="button" onclick="prevDescanLightboxPhoto()" class="absolute left-3 sm:left-5 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/60 hover:bg-[#7A0C3C] text-white flex items-center justify-center transition-all duration-200 border border-white/20 backdrop-blur-md cursor-pointer z-20 shadow-xl active:scale-90" title="Foto Sebelumnya (Panah Kiri ←)">
                    <i class="bi bi-chevron-left text-lg"></i>
                </button>

                <!-- Foto Resolusi Tinggi -->
                <img id="descanLightboxImg" src="" alt="Dokumentasi Penuh" class="max-h-[68vh] max-w-full object-contain rounded-2xl shadow-2xl transition-all duration-300 select-none">

                <!-- Tombol Navigasi Selanjutnya (Next) -->
                <button type="button" onclick="nextDescanLightboxPhoto()" class="absolute right-3 sm:right-5 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full bg-black/60 hover:bg-[#7A0C3C] text-white flex items-center justify-center transition-all duration-200 border border-white/20 backdrop-blur-md cursor-pointer z-20 shadow-xl active:scale-90" title="Foto Selanjutnya (Panah Kanan →)">
                    <i class="bi bi-chevron-right text-lg"></i>
                </button>
            </div>

            <!-- Lightbox Caption Footer -->
            <div class="p-4 bg-slate-900 border-t border-slate-800 text-white shrink-0 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="min-w-0">
                    <h4 id="descanLightboxTitle" class="font-black text-sm sm:text-base text-white truncate">Judul Dokumentasi Foto</h4>
                    <p id="descanLightboxCaption" class="text-xs text-slate-400 mt-0.5 leading-relaxed line-clamp-2">Keterangan dokumentasi kegiatan resmi desa.</p>
                </div>
                <div class="text-[10px] text-slate-500 font-medium shrink-0 hidden md:block">
                    Navigasi: <kbd class="px-1.5 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700">←</kbd> <kbd class="px-1.5 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700">→</kbd> • Tutup: <kbd class="px-1.5 py-0.5 rounded bg-slate-800 text-slate-300 border border-slate-700">Esc</kbd>
                </div>
            </div>
        </div>
    </div>

    <!-- BILINGUAL TRANSLATION ENGINE (ID / EN) -->
    <script>
                // Language Switcher ID/EN (Visual only - English disabled as requested)
        window.setPortalLanguage = function(lang) {
            try { localStorage.removeItem('portal_lang'); } catch(e) {}
            const btnID = document.getElementById('btnLangID');
            const btnEN = document.getElementById('btnLangEN');
            if (lang === 'en') {
                if (btnEN) btnEN.className = 'px-2 py-0.5 rounded-full bg-[#3B4D3B] text-white shadow-2xs font-bold text-[11px]';
                if (btnID) btnID.className = 'px-2 py-0.5 rounded-full text-slate-600 hover:text-[#0b2545] font-bold text-[11px]';
            } else {
                if (btnID) btnID.className = 'px-2 py-0.5 rounded-full bg-[#3B4D3B] text-white shadow-2xs font-bold text-[11px]';
                if (btnEN) btnEN.className = 'px-2 py-0.5 rounded-full text-slate-600 hover:text-[#0b2545] font-bold text-[11px]';
            }
        };
</script>
    <!-- SCRIPT SCROLL REVEAL & NAVIGATION TRANSITION FOR 6 DESA SHOWCASE CARDS -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const showcaseCards = document.querySelectorAll('.showcase-scroll-reveal');
            if (showcaseCards.length > 0) {
                if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                    const showcaseObserver = new IntersectionObserver((entries, obs) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting) {
                                const el = entry.target;
                                const staggerDelay = parseInt(el.getAttribute('data-stagger') || '0', 10);
                                setTimeout(() => {
                                    el.classList.add('is-visible');
                                }, staggerDelay);
                                obs.unobserve(el);
                            }
                        });
                    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

                    showcaseCards.forEach(card => showcaseObserver.observe(card));
                } else {
                    showcaseCards.forEach(card => card.classList.add('is-visible'));
                }
            }
        });

        function navigateToVillage(e, targetUrl) {
            if (e && (e.ctrlKey || e.metaKey || e.shiftKey || e.button === 1)) return;
            if (e) e.preventDefault();
            const overlay = document.getElementById('descanNavTransitionOverlay');
            if (overlay) {
                overlay.classList.remove('pointer-events-none', 'opacity-0');
                overlay.classList.add('opacity-100');
            }
            setTimeout(() => {
                window.location.href = targetUrl;
            }, 180);
        }
    </script>

    <!-- Page Transition Overlay -->
    <div id="descanNavTransitionOverlay" class="fixed inset-0 bg-slate-950/20 backdrop-blur-[2px] z-[9999] pointer-events-none opacity-0 transition-opacity duration-200"></div>

    <script src="/js/desa-portal.js"></script>
</body>
</html>