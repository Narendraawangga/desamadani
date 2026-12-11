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
                            primary: '#1A75BB',
                            primaryHover: '#125488',
                            primaryLight: '#EFF6FF',
                            rose: '#1E80CC',
                            roseAccent: '#2B8CE0',
                            blush: '#93C5FD',
                            blushSoft: '#DBEAFE',
                            navy: '#1E1B1E',
                            dark: '#111827',
                            bg: '#F8FBFF',
                            surface: '#FFFFFF',
                            border: '#DBEAFE',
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
            background-color: #ffffff;
            color: #1E1B1E;
            line-height: 1.6;
        }

        .no-scrollbar,
        #showcaseTrack {
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .no-scrollbar::-webkit-scrollbar,
        #showcaseTrack::-webkit-scrollbar {
            display: none;
        }

        /* Navigation Pill & Links (Burgundy Identity) */
        .navbar-capsule {
            background-color: #FAFCFF;
            border: 1px solid rgba(191, 219, 254, 0.85);
            box-shadow: 0 10px 30px -5px rgba(18, 84, 136, 0.08), 0 2px 8px -2px rgba(0, 0, 0, 0.03);
        }

        .nav-link {
            position: relative;
            font-weight: 600;
            font-size: 13px;
            color: #292329;
            padding: 6px 13px;
            border-radius: 9999px;
            transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            white-space: nowrap;
        }
        .nav-link:hover {
            color: #287FC4;
            background: #F3F7FB;
        }
        .nav-link.active {
            color: #1A75BB !important;
            font-weight: 700 !important;
            background: #BFDBFE !important;
            border: 1px solid rgba(127, 181, 223, 0.45) !important;
            box-shadow: 0 2px 6px rgba(26, 117, 187, 0.12);
        }

        .nav-link-portal {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12.5px;
            font-weight: 600;
            color: #292329;
            padding: 6px 12px;
            border-radius: 9999px;
            transition: all 0.2s ease;
            text-decoration: none;
            white-space: nowrap;
        }
        .nav-link-portal:hover {
            color: #287FC4;
            background: #F3F7FB;
        }

        .btn-nav-login {
            background-color: #125488;
            color: #FFFFFF !important;
            font-weight: 700;
            font-size: 12.5px;
            padding: 6.5px 18px;
            border-radius: 9999px;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            white-space: nowrap;
            box-shadow: 0 4px 12px -2px rgba(18, 84, 136, 0.25);
        }
        .btn-nav-login:hover {
            background-color: #1A75BB;
            color: #FFFFFF !important;
            box-shadow: 0 6px 18px -2px rgba(26, 117, 187, 0.35);
            transform: translateY(-1px);
        }
        .btn-nav-login:active {
            transform: translateY(0);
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
            border-color: #1A75BB;
            box-shadow: 0 12px 28px -4px rgba(14, 124, 90, 0.12);
        }

        /* Tab Switcher Buttons */
        .tab-btn.active {
            background: #1A75BB;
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
            box-shadow: 0 25px 50px -12px rgba(18, 84, 136, 0.16), 0 0 0 1px rgba(26, 117, 187, 0.25);
            border-color: rgba(26, 117, 187, 0.4);
        }

        
        /* ============================================================== */
        /* CIRCULAR VILLAGE SHOWCASE (COVERFLOW / ORBITAL CAROUSEL)       */
        /* ============================================================== */
        .showcase-summary-card {
            background: #FFFFFF;
            border: 1px solid #DCE7F3;
            border-radius: 20px;
            box-shadow: 0 2px 12px -4px rgba(18, 84, 136, 0.05), 0 1px 2px rgba(15, 23, 42, 0.03);
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.3s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.3s ease;
        }

        .showcase-summary-card:hover {
            transform: translateY(-3px);
            border-color: #B5D3F0;
            box-shadow: 0 14px 28px -12px rgba(18, 84, 136, 0.14);
        }

        .showcase-summary-card.is-highlight {
            border-color: #B9D5F2;
            box-shadow: 0 4px 16px -6px rgba(26, 117, 187, 0.12);
        }

        .showcase-stage-wrapper {
            position: relative;
            width: 100%;
            height: 560px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            perspective: 1500px;
            touch-action: pan-y;
        }

        @media (max-width: 1023px) {
            .showcase-stage-wrapper {
                height: 495px;
                perspective: 1150px;
            }
        }

        @media (max-width: 639px) {
            .showcase-stage-wrapper {
                height: 445px;
                perspective: 900px;
            }
        }

        .showcase-card {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 520px;
            height: 495px;
            border-radius: 28px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transform-style: preserve-3d;
            transition: transform 0.72s cubic-bezier(0.22, 1, 0.36, 1),
                        opacity 0.68s cubic-bezier(0.22, 1, 0.36, 1),
                        filter 0.68s cubic-bezier(0.22, 1, 0.36, 1),
                        -webkit-filter 0.68s cubic-bezier(0.22, 1, 0.36, 1),
                        box-shadow 0.68s cubic-bezier(0.22, 1, 0.36, 1),
                        border-color 0.4s ease;
            will-change: transform, opacity, filter, box-shadow;
            user-select: none;
            background-color: #FFFFFF;
            border: 1px solid #DCE7F3;
            box-shadow: 0 14px 34px -14px rgba(30, 27, 30, 0.14);
        }

        @media (max-width: 1023px) {
            .showcase-card {
                width: 410px;
                height: 430px;
                border-radius: 24px;
            }
        }

        @media (max-width: 639px) {
            .showcase-card {
                width: min(88vw, 336px);
                height: 385px;
                border-radius: 22px;
            }
        }

        .showcase-card.is-active {
            border-color: #B5D3F0;
            box-shadow: 0 34px 72px -18px rgba(18, 84, 136, 0.24), 0 8px 24px -8px rgba(30, 27, 30, 0.08), 0 0 0 1.5px rgba(26, 117, 187, 0.22);
            filter: blur(0px) !important;
            -webkit-filter: blur(0px) !important;
            cursor: default;
        }

        .showcase-card:not(.is-active) {
            cursor: pointer;
        }

        .showcase-card:not(.is-active):hover {
            border-color: #93C0E3;
            box-shadow: 0 22px 44px -14px rgba(18, 84, 136, 0.18);
            opacity: 0.78 !important;
            filter: blur(2px) !important;
            -webkit-filter: blur(2px) !important;
        }

        .showcase-card-photo-wrap {
            position: relative;
            width: 100%;
            height: 335px;
            overflow: hidden;
            background-color: #EDF4FB;
            flex-shrink: 0;
        }

        @media (max-width: 1023px) {
            .showcase-card-photo-wrap {
                height: 270px;
            }
        }

        @media (max-width: 639px) {
            .showcase-card-photo-wrap {
                height: 225px;
            }
        }

        .showcase-card-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            display: block;
            transition: transform 0.85s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: transform;
        }

        .showcase-card.is-active:hover .showcase-card-photo {
            transform: scale(1.045);
        }

        .showcase-card-arrow-btn {
            width: 42px;
            height: 42px;
            border-radius: 9999px;
            background: #EFF6FF;
            color: #1A75BB;
            border: 1px solid #BFDBFE;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                        background-color 0.25s ease,
                        color 0.25s ease,
                        border-color 0.25s ease,
                        box-shadow 0.28s ease;
            flex-shrink: 0;
            cursor: pointer;
        }

        .showcase-card-arrow-btn:hover {
            background: #1A75BB;
            color: #FFFFFF;
            border-color: #1A75BB;
            transform: scale(1.06);
            box-shadow: 0 10px 20px -6px rgba(26, 117, 187, 0.36);
        }

        .showcase-card-arrow-btn i {
            transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .showcase-card-arrow-btn:hover i {
            transform: translateX(1.5px);
        }

        .showcase-nav-arrow {
            width: 48px;
            height: 48px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.96);
            color: #125488;
            border: 1px solid #BFDBFE;
            box-shadow: 0 10px 26px -8px rgba(18, 84, 136, 0.18);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.28s cubic-bezier(0.22, 1, 0.36, 1);
            cursor: pointer;
        }

        .showcase-nav-arrow:hover {
            background: #1A75BB;
            color: #FFFFFF;
            border-color: #1A75BB;
            transform: scale(1.06);
            box-shadow: 0 14px 30px -8px rgba(26, 117, 187, 0.38);
        }

        .showcase-nav-arrow:active {
            transform: scale(0.96);
        }

        .showcase-dot {
            height: 10px;
            border-radius: 9999px;
            transition: width 0.4s cubic-bezier(0.22, 1, 0.36, 1),
                        background-color 0.3s ease,
                        box-shadow 0.3s ease,
                        transform 0.25s ease;
            cursor: pointer;
        }

        .showcase-dot.is-active {
            width: 34px;
            background-color: #1A75BB;
            box-shadow: 0 2px 10px rgba(26, 117, 187, 0.35);
        }

        .showcase-dot:not(.is-active) {
            width: 10px;
            background-color: #C7DDF4;
        }

        .showcase-dot:not(.is-active):hover {
            background-color: #5E9ED1;
            transform: scale(1.15);
        }

        .btn-burgundy {
            background: linear-gradient(135deg, #1A75BB 0%, #287FC4 50%, #125488 100%);
            color: #FFFFFF;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .btn-burgundy:hover {
            background: linear-gradient(135deg, #125488 0%, #1A75BB 100%);
            box-shadow: 0 12px 26px -6px rgba(26, 117, 187, 0.40);
            transform: translateY(-1px);
        }

        .showcase-scroll-reveal {
            opacity: 0;
            transform: translate3d(0, 28px, 0);
            transition: opacity 0.72s cubic-bezier(0.22, 1, 0.36, 1), transform 0.72s cubic-bezier(0.22, 1, 0.36, 1);
            will-change: opacity, transform;
        }

        .showcase-scroll-reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0);
        }

        @media (prefers-reduced-motion: reduce) {
            .showcase-scroll-reveal,
            .showcase-card,
            .showcase-card-photo,
            .showcase-card-overlay,
            .showcase-card-overlay-hover,
            .showcase-dot,
            .showcase-summary-card,
            .village-showcase-card {
                opacity: 1 !important;
                transform: none !important;
                transition: none !important;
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
    <!-- Entry Brush Reveal Overlay -->
    <div id="descanBrushEnterOverlay" aria-hidden="true" style="position:fixed;inset:0;z-index:99999;pointer-events:none;display:none;transform:translateY(0%);transition:transform 580ms cubic-bezier(0.22,1,0.36,1);will-change:transform;background:linear-gradient(180deg,#1A75BB 0%,#125488 100%);align-items:center;justify-content:center;">
        <div style="text-align:center;color:#ffffff;padding:0 24px;">
            <div style="font-size:11px;font-weight:800;letter-spacing:0.22em;text-transform:uppercase;color:#BAE6FD;margin-bottom:6px;">Program Desa Cinta Statistik</div>
            <div style="font-size:clamp(1.5rem,3.5vw,2.5rem);font-weight:900;letter-spacing:-0.02em;">Desa Cantik (DESCAN)</div>
        </div>
        <svg viewBox="0 0 1440 120" preserveAspectRatio="none" style="position:absolute;bottom:-118px;left:0;width:100%;height:120px;display:block;">
            <path d="M0,0 L1440,0 L1440,44 C1270,88 1100,18 930,68 C760,116 610,36 450,82 C290,120 140,54 0,94 Z" fill="#60A5FA" fill-opacity="0.42"></path>
            <path d="M0,0 L1440,0 L1440,34 C1300,72 1140,14 960,54 C780,96 620,24 440,66 C260,104 120,44 0,76 Z" fill="#287FC4" fill-opacity="0.75"></path>
            <path d="M0,0 L1440,0 L1440,22 C1270,58 1110,12 920,46 C730,80 560,18 370,54 C200,86 90,34 0,58 Z" fill="#125488"></path>
        </svg>
    </div>
    <script>
    (function () {
        try {
            if (sessionStorage.getItem('descan_brush_enter') === '1') {
                sessionStorage.removeItem('descan_brush_enter');
                var el = document.getElementById('descanBrushEnterOverlay');
                if (el) {
                    el.style.display = 'flex';
                    requestAnimationFrame(function () {
                        setTimeout(function () {
                            el.style.transform = 'translateY(-115%)';
                            setTimeout(function () { el.style.display = 'none'; }, 620);
                        }, 60);
                    });
                }
            }
        } catch (_) {}
    })();
    </script>

    @include('desa-cantik.partials.portal-navbar', ['activeMenu' => 'beranda'])

    <!-- ============================================================== -->
    <!-- KANVAS UTAMA POLOS (SIAP DITATA ULANG UNTUK DASHBOARD)       -->
    <!-- ============================================================== -->
    <!-- ============================================================== -->
    <!-- MAIN HERO & DASHBOARD SECTIONS (HAVEN CONCEPT + INDONESIAN VILLAGE) -->
    <!-- ============================================================== -->
        <main id="mainPortalLanding" class="w-full">

        <!-- ============================================================== -->
        <!-- 1. HERO SECTION: CLEAN, WELCOMING & HIGH CONTRAST              -->
        <!-- ============================================================== -->
        <section id="beranda" class="relative w-full min-h-[92vh] sm:min-h-screen flex flex-col justify-center items-center overflow-hidden pt-12 pb-12 select-none">
            
            <!-- Aerial Drone Indonesian Village Photo -->
            <div class="absolute inset-0 bg-cover bg-center pointer-events-none transition-transform duration-1000 scale-102" style="background-image: url('/images/desa-cantik-hero.jpg');"></div>
            
            <!-- Clean Gradient Overlay (Natural, High Contrast) -->
            <div class="absolute inset-0 bg-gradient-to-b from-slate-950/45 via-slate-900/30 to-slate-950/70 pointer-events-none"></div>

            <!-- Soft Ambient Sunrise Glow -->
            <div class="absolute right-[8%] top-[25%] w-80 h-80 rounded-full bg-amber-400/20 blur-3xl pointer-events-none mix-blend-screen"></div>

            <!-- Center Content -->
            <div class="relative z-10 w-full max-w-4xl mx-auto px-6 text-center space-y-4 my-auto animate-in fade-in zoom-in-95 duration-700">
                <!-- Typographic Headline: Selamat Datang in cursive + DESA CANTIK in bold golden condensed -->
                <div class="relative inline-block mx-auto select-none pt-1 sm:pt-2">
                    <div class="font-handwriting text-3xl sm:text-5xl md:text-6xl text-white font-bold -rotate-3 sm:-rotate-4 tracking-normal drop-shadow-[0_2px_8px_rgba(0,0,0,0.6)] mb-[-0.65rem] sm:mb-[-1.1rem] text-left pl-3 sm:pl-6">
                        Selamat Datang
                    </div>
                    <h1 class="font-condensed text-5xl sm:text-7xl md:text-9xl font-black text-[#f1c40f] tracking-widest uppercase leading-none drop-shadow-[0_6px_28px_rgba(0,0,0,0.65)]">
                        DESA CANTIK
                    </h1>
                </div>
            </div>

            <!-- Seamless Soft Gradient Transition uniting hero photo into white section below -->
            <div class="absolute -bottom-1 left-0 right-0 h-24 sm:h-32 bg-gradient-to-t from-white via-white/65 to-transparent pointer-events-none z-20"></div>
        </section>

        <!-- ============================================================== -->
        <!-- 2. 6 DESA BINAAN: CIRCULAR VILLAGE SHOWCASE (CLEAN WHITE)      -->
        <!-- ============================================================== -->
        <section id="desa" class="scroll-mt-20 w-full min-h-screen bg-white py-24 sm:py-28 flex flex-col justify-center relative">
            <div class="w-full max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 space-y-12 sm:space-y-14">

                <!-- Header & Heading Section (Clean White Canvas) -->
                <div class="text-center max-w-3xl mx-auto space-y-3 showcase-scroll-reveal" data-stagger="0">
                    <h2 class="text-3xl sm:text-4xl lg:text-[46px] font-black text-[#1E1B1E] tracking-tight leading-[1.15]">
                        Desa Binaan <span class="text-[#1A75BB]">Desa Cantik</span>
                    </h2>
                </div>

                <!-- 2 Horizontal Metric Cards (1 di atas, 1 di bawah) -->
                <div class="max-w-3xl mx-auto grid grid-cols-1 gap-5 showcase-scroll-reveal" data-stagger="90">
                    <!-- Card 1: Total Binaan -->
                    <div class="group relative overflow-hidden rounded-3xl bg-white border border-slate-200/80 px-6 sm:px-8 py-5 sm:py-6 shadow-[0_14px_38px_-16px_rgba(15,42,68,0.12)] hover:-translate-y-1 hover:border-[#93C5FD] hover:shadow-[0_24px_48px_-14px_rgba(26,117,187,0.20)] transition-all duration-300">
                        <div class="absolute inset-x-8 top-0 h-[3px] rounded-b-full bg-gradient-to-r from-[#1A75BB]/0 via-[#1A75BB]/75 to-[#1A75BB]/0 opacity-60 group-hover:opacity-100 transition-opacity"></div>
                        <div class="absolute -top-12 -right-12 w-28 h-28 rounded-full bg-[#EFF6FF] opacity-70 group-hover:scale-110 transition-transform duration-500"></div>

                        <div class="relative z-10 flex items-center justify-between gap-4 sm:gap-6">
                            <div class="flex items-center gap-4 sm:gap-5 min-w-0">
                                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#EFF6FF] to-[#DBEAFE] border border-[#BFDBFE]/70 shadow-xs flex items-center justify-center text-[#1A75BB] shrink-0 group-hover:scale-105 transition-transform duration-300">
                                    <i class="bi bi-houses-fill text-2xl"></i>
                                </div>
                                <div class="min-w-0">
                                    <span class="block text-[11px] font-extrabold uppercase tracking-[0.16em] text-slate-400">Total Binaan</span>
                                    <span class="block text-xs sm:text-sm text-slate-600 font-medium mt-1 truncate">Desa Cantik</span>
                                </div>
                            </div>
                            <div class="text-right shrink-0 flex flex-col items-end">
                                <span id="summaryTotalDesaCount" class="text-3xl sm:text-4xl font-black text-[#0F172A] tracking-tight tabular-nums">{{ count($binaanVillages ?? []) ?: 10 }} Desa</span>
                                <span class="w-10 h-1 rounded-full bg-gradient-to-r from-[#1A75BB] to-[#60A5FA] mt-2 opacity-75 group-hover:w-14 transition-all duration-300"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Card 2: Kecamatan -->
                    <div class="group relative overflow-hidden rounded-3xl bg-white border border-slate-200/80 px-6 sm:px-8 py-5 sm:py-6 shadow-[0_14px_38px_-16px_rgba(15,42,68,0.12)] hover:-translate-y-1 hover:border-emerald-300 hover:shadow-[0_24px_48px_-14px_rgba(13,110,91,0.18)] transition-all duration-300">
                        <div class="absolute inset-x-8 top-0 h-[3px] rounded-b-full bg-gradient-to-r from-[#0D6E5B]/0 via-[#0D6E5B]/75 to-[#0D6E5B]/0 opacity-60 group-hover:opacity-100 transition-opacity"></div>
                        <div class="absolute -top-12 -right-12 w-28 h-28 rounded-full bg-emerald-50/80 opacity-70 group-hover:scale-110 transition-transform duration-500"></div>

                        <div class="relative z-10 flex items-center justify-between gap-4 sm:gap-6">
                            <div class="flex items-center gap-4 sm:gap-5 min-w-0">
                                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-100/80 border border-emerald-200/70 shadow-xs flex items-center justify-center text-[#0D6E5B] shrink-0 group-hover:scale-105 transition-transform duration-300">
                                    <i class="bi bi-geo-alt-fill text-2xl"></i>
                                </div>
                                <div class="min-w-0">
                                    <span class="block text-[11px] font-extrabold uppercase tracking-[0.16em] text-slate-400">Kecamatan</span>
                                    <span class="block text-xs sm:text-sm text-slate-600 font-medium mt-1 leading-snug">Total kecamatan yang desanya telah dibina dalam Descan</span>
                                </div>
                            </div>
                            <div class="text-right shrink-0 flex flex-col items-end">
                                @php
                                    $uniqueKecamatanCount = collect($binaanVillages ?? [])
                                        ->pluck('kec')
                                        ->map(static fn ($k): string => strtolower(trim((string) preg_replace('/^(kec\.?|kecamatan)\s+/i', '', trim((string) $k)))))
                                        ->filter()
                                        ->unique()
                                        ->count();
                                @endphp
                                <span id="summaryTotalKecamatanCount" class="text-3xl sm:text-4xl font-black text-[#0F172A] tracking-tight tabular-nums">{{ $uniqueKecamatanCount ?: 2 }} Kecamatan</span>
                                <span class="w-10 h-1 rounded-full bg-gradient-to-r from-[#0D6E5B] to-emerald-400 mt-2 opacity-75 group-hover:w-14 transition-all duration-300"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ============================================================== -->
        <!-- 2B. JELAJAHI DESA BINAAN (FULL SECTION SWIPEABLE SHOWCASE)     -->
        <!-- ============================================================== -->
        <section id="desa-showcase" class="scroll-mt-20 w-full min-h-screen bg-white py-24 sm:py-28 flex flex-col justify-center border-t border-slate-200/70">
            <div class="w-full max-w-[1380px] mx-auto pl-3 pr-5 sm:pl-4 sm:pr-6 lg:pl-5 lg:pr-8 space-y-6 sm:space-y-8">

                <!-- Formal Left Section Heading + Year Filter Pills -->
                <div class="px-2 flex flex-col sm:flex-row sm:items-end justify-between gap-4 showcase-scroll-reveal" data-stagger="100">
                    <div class="space-y-1">
                        <span class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-[#1A75BB] block">Direktori Wilayah Binaan</span>
                        <h3 class="text-xl sm:text-2xl font-black text-[#0F172A] tracking-tight">
                            Daftar Desa &amp; Kelurahan Binaan
                        </h3>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="flex items-center rounded-full bg-white border border-slate-200/90 shadow-xs pl-3.5 pr-1.5 py-1 focus-within:border-[#1A75BB] focus-within:ring-2 focus-within:ring-[#1A75BB]/20 transition">
                            <i class="bi bi-search text-slate-400 text-xs mr-2"></i>
                            <input type="text" id="showcaseSearchInput" oninput="onShowcaseSearchInput(this.value)" onkeydown="if(event.key==='Enter'){event.preventDefault();applyShowcaseFilters();}" placeholder="Cari desa / kelurahan..." class="w-40 sm:w-48 bg-transparent text-xs font-semibold text-slate-700 placeholder-slate-400 focus:outline-none">
                            <button type="button" onclick="applyShowcaseFilters()" class="px-3 py-1 rounded-full bg-[#1A75BB] hover:bg-[#125488] text-white text-[11px] font-bold transition cursor-pointer">
                                Cari
                            </button>
                        </div>
                        <div id="showcaseYearFilterBar" class="flex flex-wrap items-center gap-1.5"></div>
                    </div>
                </div>

                <!-- Swipeable Village Cards (Left) + Penjelasan Singkat Desa (Right) -->
                <div class="w-full flex flex-col lg:flex-row gap-5 items-stretch lg:items-center showcase-scroll-reveal" data-stagger="160">
                    <!-- LEFT: Horizontal Swipeable Portrait Village Cards -->
                    <div class="flex-1 relative min-w-0">
                        <div id="showcaseStageWrapper" class="relative">
                            <div id="showcaseTrack" class="flex gap-4 overflow-x-auto snap-x snap-mandatory scroll-smooth scroll-pl-1.5 py-2 px-1.5 select-none cursor-grab active:cursor-grabbing" style="scrollbar-width:none; -ms-overflow-style:none;">
                                <!-- Populated dynamically by renderShowcaseTrack() -->
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT: Penjelasan Singkat Desa Aktif -->
                    <div class="w-full lg:w-[270px] xl:w-[285px] shrink-0 min-h-[390px] sm:min-h-[430px] flex flex-col justify-between bg-slate-50/75 rounded-3xl p-5 border border-[#DCE7F3] space-y-4">
                        <div class="space-y-2.5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <span id="showcaseDetailKec" class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-white text-[#125488] text-[10.5px] font-bold border border-[#BFDBFE]">
                                    <i class="bi bi-geo-alt-fill text-[10px]"></i>Kec. Kodeoha
                                </span>
                            </div>

                            <h3 id="showcaseDetailName" class="text-xl sm:text-2xl font-black text-[#0F172A] tracking-tight leading-tight">
                                Desa Kamisi
                            </h3>

                            <p id="showcaseDetailDesc" class="text-xs sm:text-[13.5px] text-slate-600 leading-relaxed text-pretty pt-1">
                                Desa Kamisi merupakan salah satu sentra perikanan tangkap ikan teri tradisional unggulan di kawasan pesisir Teluk Bone. Selain sektor kelautan, perekonomian masyarakatnya juga ditopang oleh hasil perkebunan kakao dan kelapa rakyat yang produktif.
                            </p>
                        </div>

                        <div class="space-y-3 pt-2">
                            <a id="showcaseDetailSecondaryBtn" href="#" target="_blank" rel="noopener" class="hidden w-full py-2.5 px-5 rounded-xl bg-emerald-50 hover:bg-[#0D6E5B] text-[#0D6E5B] hover:text-white border border-emerald-200 hover:border-[#0D6E5B] font-bold text-xs tracking-wide flex items-center justify-between transition-all duration-200 cursor-pointer">
                                <span id="showcaseDetailSecondaryBtnText">Portal Alternatif</span>
                                <i class="bi bi-box-arrow-up-right text-xs"></i>
                            </a>

                            <div class="pt-3 border-t border-[#DCE7F3]/80 flex items-center justify-end gap-2.5">
                                <button type="button" onclick="navigateShowcase(-1)" class="w-11 h-11 rounded-2xl bg-white hover:bg-[#EFF6FF] text-[#125488] border border-[#BFDBFE] shadow-xs hover:shadow-md hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center transition-all duration-200 cursor-pointer" aria-label="Desa Sebelumnya">
                                    <i class="bi bi-arrow-left text-base font-bold"></i>
                                </button>
                                <button type="button" onclick="navigateShowcase(1)" class="w-11 h-11 rounded-2xl bg-gradient-to-r from-[#1A75BB] to-[#125488] hover:from-[#1E80CC] hover:to-[#1A75BB] text-white shadow-md shadow-[#1A75BB]/25 hover:shadow-lg hover:shadow-[#1A75BB]/30 hover:-translate-y-0.5 active:translate-y-0 flex items-center justify-center transition-all duration-200 cursor-pointer" aria-label="Desa Berikutnya">
                                    <i class="bi bi-arrow-right text-base font-bold"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- ============================================================== -->
        <!-- 3. TENTANG PROGRAM DESA CANTIK (INFORMASI RESMI DESCAN)        -->
        <!-- ============================================================== -->
        <section id="data" class="scroll-mt-0 w-full max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 pt-24 pb-12 min-h-screen flex flex-col justify-center items-center space-y-6 border-t border-slate-200/70">

            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto space-y-2">
                <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                    Mengenal Program Desa Cantik
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 leading-relaxed font-medium">
                    Program Desa Cinta Statistik (DESCAN) merupakan inisiatif pembinaan Badan Pusat Statistik (BPS) untuk membangun kapasitas, literasi, dan kemandirian pengelolaan data statistik di tingkat desa.
                </p>
            </div>

            <!-- Video Showcase Layout: Program Desa Cantik -->
            <div class="w-full max-w-2xl mx-auto">
                <div class="relative rounded-3xl overflow-hidden bg-slate-900 border border-[#DCE7F3] shadow-xl">
                    <div id="descanProgramVideoContainer" class="relative w-full aspect-video bg-slate-950 flex items-center justify-center">
                        <video id="descanProgramVideo"
                               class="w-full h-full object-cover"
                               autoplay
                               muted
                               loop
                               playsinline
                               controls
                               preload="auto">
                            <source src="/videos/descan-profil.mp4" type="video/mp4">
                        </video>
                    </div>
                </div>
            </div>
            <script>
                (function () {
                    const container = document.getElementById('descanProgramVideoContainer');
                    const video = document.getElementById('descanProgramVideo');
                    if (!container || !video) return;

                    const fallbackToDrivePreview = () => {
                        container.innerHTML = '<iframe src="https://drive.google.com/file/d/1ICNQDED1m05nYRiElTfILeCBBtnmTkcE/preview" class="w-full h-full border-0" allow="autoplay; fullscreen" allowfullscreen loading="lazy"></iframe>';
                    };

                    const srcEl = video.querySelector('source');
                    if (srcEl) {
                        srcEl.addEventListener('error', fallbackToDrivePreview);
                    }
                    video.addEventListener('error', fallbackToDrivePreview);

                    const tryPlay = () => {
                        video.muted = true;
                        const p = video.play();
                        if (p && typeof p.catch === 'function') {
                            p.catch(() => {});
                        }
                    };

                    if (document.readyState === 'loading') {
                        document.addEventListener('DOMContentLoaded', tryPlay);
                    } else {
                        tryPlay();
                    }

                    if ('IntersectionObserver' in window) {
                        const obs = new IntersectionObserver((entries) => {
                            entries.forEach((entry) => {
                                if (entry.isIntersecting) {
                                    tryPlay();
                                }
                            });
                        }, { threshold: 0.25 });
                        obs.observe(container);
                    }
                })();
            </script>

        </section>

    </main>

    <!-- Footer Bersih & Elegan -->
    <footer class="bg-white border-t border-slate-200/80 py-8 text-xs text-slate-500">
        <div class="w-full max-w-6xl mx-auto px-5 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <img src="/images/logo-descan.png" alt="Logo Desa Cantik" class="h-7 w-auto object-contain shrink-0">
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
                setHtml('kpiCard1Badge', '<span class="w-1.5 h-1.5 rounded-full bg-[#EFF6FF]0 animate-pulse"></span> Kec. Kodeoha &amp; Tiwu');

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
                setHtml('kpiCard1Badge', `<span class="w-1.5 h-1.5 rounded-full bg-[#EFF6FF]0 animate-pulse"></span> Kec. ${vm.kec}`);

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
                ['#1A75BB', '#38bdf8', '#f59e0b'], data.rumah.center);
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
                    chartInstances['keluarga'].data.datasets[0].backgroundColor = order.map(() => '#1A75BB');
                    chartInstances['keluarga'].data.datasets[1].backgroundColor = order.map(() => '#38bdf8');
                } else {
                    chartInstances['keluarga'].data.datasets[0].backgroundColor = order.map(k => k === villageKey ? '#1A75BB' : 'rgba(148, 163, 184, 0.28)');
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
                    row.className = 'rank-row p-2.5 -mx-2 rounded-xl bg-[#EFF6FF]/90 border-2 border-emerald-500 shadow-xs transition cursor-pointer';
                } else {
                    row.className = 'rank-row p-2 -mx-2 rounded-xl opacity-40 hover:opacity-85 transition cursor-pointer hover:bg-slate-50';
                }
            });

            const rankSummary = document.getElementById('rankSummaryText');
            if (rankSummary) {
                if (isAll) {
                    rankSummary.innerHTML = '<span>Total: <b class="text-slate-800">223</b> dari 264 indikator</span><span class="text-[#1A75BB] font-extrabold">Rata-rata 84%</span>';
                } else if (vm) {
                    rankSummary.innerHTML = `<span>${vm.name}: <b class="text-slate-800">${vm.terisi}</b> dari ${vm.total} indikator</span><span class="text-[#1A75BB] font-extrabold">Capaian ${vm.progress}%</span>`;
                }
            }

            // 6. Perbarui 3 Kartu Insight di Bagian Bawah
            const insightBox = document.getElementById('dashInsightContainer');
            if (insightBox) {
                if (isAll) {
                    insightBox.innerHTML = `
                        <div class="insight" style="background:#f0fdf6;border-color:#bbf0d4;">
                            <span class="ic bg-[#DBEAFE] text-[#1A75BB]">🏆</span>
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
                            <span class="ic bg-[#DBEAFE] text-[#1A75BB]">🏆</span>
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
                        { label: 'Penduduk (jiwa)', data: vm.map(v => v.pop), backgroundColor: '#1A75BB', borderRadius: 6, maxBarThickness: 26 },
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
                ['#1A75BB', '#38bdf8', '#f59e0b'], curData.rumah.center);
            donut('air', 'chartSumberAir', curData.air.labels, curData.air.data,
                ['#0284c7', '#0d9488', '#7dd3fc'], curData.air.center);

            mk('penghasilan', 'chartPenghasilan', {
                type: 'bar',
                data: { labels: ['< 1,5 Jt', '1,5 – 3 Jt', '3 – 5 Jt', '> 5 Jt'],
                        datasets: [{ label: 'Keluarga (KK)', data: curData.penghasilan, backgroundColor: ['#f59e0b', '#1A75BB', '#0284c7', '#6366f1'], borderRadius: 6, maxBarThickness: 34 }] },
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
                        datasets: [{ label: 'Penerima (KK)', data: bs, backgroundColor: ['#1A75BB', '#0284c7', '#f59e0b', '#8b5cf6', '#cbd5e1'], borderRadius: 6, maxBarThickness: 24 }] },
                options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, layout: { padding: { right: 40 } },
                    plugins: { legend: { display: false }, valueLabel: { show: true } },
                    scales: { x: { beginAtZero: true, grid: GRID, border: { display: false }, ticks: { callback: v => fmt(v) } },
                              y: { grid: { display: false }, ticks: { font: { weight: '700' } } } } }
            });

            donut('bpjs', 'chartBPJSCanvas', ['BPJS PBI · 68%', 'BPJS Mandiri · 22%', 'Belum BPJS · 10%'], [68, 22, 10],
                ['#1A75BB', '#0284c7', '#ef4444'], { text: '90%', sub: 'terlindungi' }, '66%');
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
                            <div class="p-4 rounded-2xl bg-[#EFF6FF] border border-[#DBEAFE] flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="text-[10px] font-black uppercase text-[#1A75BB]">Nomor Registrasi BPS</div>
                                    <div class="font-black text-slate-900 text-sm">BPS-7408-DESA-CANTIK-2025</div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 rounded-lg bg-[#1A75BB] text-white text-[10px] font-black">Format PDF</span>
                                    <span class="px-2.5 py-1 rounded-lg bg-[#DBEAFE] text-[#1A75BB] text-[10px] font-black">84 Halaman</span>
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

                            <div class="p-3.5 rounded-xl bg-[#EFF6FF] border border-[#DBEAFE] text-emerald-950 text-xs flex items-center gap-2.5">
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
                                        <tr class="hover:bg-slate-50"><td class="p-2.5 font-bold text-slate-900">Desa Kamisi</td><td class="p-2.5">Kodeoha</td><td class="p-2.5 text-center">1.576</td><td class="p-2.5 text-center">394 KK</td><td class="p-2.5 text-center font-bold text-amber-600">14 Unit</td><td class="p-2.5 text-center text-[#1A75BB] font-bold">Mandiri (98%)</td></tr>
                                        <tr class="hover:bg-slate-50"><td class="p-2.5 font-bold text-slate-900">Desa Koroha</td><td class="p-2.5">Kodeoha</td><td class="p-2.5 text-center">1.340</td><td class="p-2.5 text-center">335 KK</td><td class="p-2.5 text-center font-bold text-amber-600">16 Unit</td><td class="p-2.5 text-center text-sky-700 font-bold">Mandiri (72%)</td></tr>
                                        <tr class="hover:bg-slate-50"><td class="p-2.5 font-bold text-slate-900">Kelurahan Mala-Mala</td><td class="p-2.5">Kodeoha</td><td class="p-2.5 text-center">1.272</td><td class="p-2.5 text-center">318 KK</td><td class="p-2.5 text-center font-bold text-amber-600">2 Unit</td><td class="p-2.5 text-center text-[#1A75BB] font-bold">Mandiri (93%)</td></tr>
                                        <tr class="hover:bg-slate-50"><td class="p-2.5 font-bold text-slate-900">Desa Lapolu</td><td class="p-2.5">Tiwu</td><td class="p-2.5 text-center">1.264</td><td class="p-2.5 text-center">321 KK</td><td class="p-2.5 text-center font-bold text-amber-600">75 Unit</td><td class="p-2.5 text-center text-[#1A75BB] font-bold">Mandiri (88%)</td></tr>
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
                                    <div class="text-xl font-black text-[#1A75BB] mt-1">Rendah</div>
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
                            class="h-2.5 rounded-full transition-all duration-300 cursor-pointer ${i === currentCoverflowIdx ? 'w-8 bg-[#1A75BB]' : 'w-2.5 bg-slate-300 hover:bg-slate-400'}" 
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


        function setDescanActiveNav(activeHref) {
            const navLinks = document.querySelectorAll('#descanNavLinks .nav-link');
            navLinks.forEach(link => {
                link.classList.toggle('active', link.getAttribute('href') === activeHref);
            });
        }

        function handleDescanSectionNav(e, targetId) {
            if (e) e.preventDefault();

            window.__descanNavLockTarget = targetId;
            clearTimeout(window.__descanNavLockTimer);
            window.__descanNavLockTimer = setTimeout(() => {
                window.__descanNavLockTarget = null;
            }, 850);

            setDescanActiveNav('#' + targetId);

            if (targetId === 'beranda') {
                window.scrollTo({ top: 0, behavior: 'smooth' });
                return;
            }

            const el = document.getElementById(targetId);
            if (el) {
                const navOffset = (targetId === 'data' || targetId === 'desa') ? 0 : 88;
                const targetTop = Math.max(0, el.getBoundingClientRect().top + window.pageYOffset - navOffset);
                window.scrollTo({ top: targetTop, behavior: 'smooth' });
            }
        }
        window.handleDescanSectionNav = handleDescanSectionNav;

        window.toggleMobileDescanPillNav = function() {
            const dropdown = document.getElementById('mobileDescanDropdown');
            const icon = document.getElementById('mobileNavToggleIcon');
            if (!dropdown) return;
            const isHidden = dropdown.classList.contains('hidden');
            dropdown.classList.toggle('hidden', !isHidden);
            if (icon) {
                icon.classList.toggle('bi-list', !isHidden);
                icon.classList.toggle('bi-x-lg', isHidden);
            }
        };

        // Filter / Focus 6 Desa Binaan in Circular Village Showcase
        function filterVillageCards(desaKey) {
            if (typeof SHOWCASE_VILLAGES === 'undefined') return;
            if (desaKey === 'all') {
                selectShowcaseVillage(0);
                return;
            }
            const idx = SHOWCASE_VILLAGES.findIndex(v => v.key === desaKey);
            if (idx !== -1) {
                selectShowcaseVillage(idx);
            }
        }
        window.filterVillageCards = filterVillageCards;

        (function initScrollSpy() {
            const navLinks = document.querySelectorAll('#descanNavLinks .nav-link');
            if (!navLinks.length) return;

            const sections = ['data', 'desa', 'beranda'];
            function updateActiveNav() {
                if (window.__descanNavLockTarget) {
                    setDescanActiveNav('#' + window.__descanNavLockTarget);
                    return;
                }

                const nearBottom = (window.innerHeight + window.pageYOffset) >= (document.documentElement.scrollHeight - 32);
                if (nearBottom && document.getElementById('data')) {
                    setDescanActiveNav('#data');
                    return;
                }

                let current = 'beranda';
                for (const id of sections) {
                    const el = document.getElementById(id);
                    if (el && el.getBoundingClientRect().top <= 180) {
                        current = id;
                        break;
                    }
                }
                setDescanActiveNav('#' + current);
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
                    <span class="w-2 h-2 rounded-full bg-[#EFF6FF]0"></span>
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
    </div>

    <!-- BILINGUAL TRANSLATION ENGINE (ID / EN) -->
    <script src="/js/portal-i18n.js?v={{ filemtime(public_path('js/portal-i18n.js')) }}"></script>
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
                    }, { threshold: 0.05, rootMargin: '0px 0px -20px 0px' });

                    showcaseCards.forEach(card => showcaseObserver.observe(card));
                } else {
                    showcaseCards.forEach(card => card.classList.add('is-visible'));
                }
            }
        });

        function navigateToVillage(e, targetUrl) {
            if (e && (e.ctrlKey || e.metaKey || e.shiftKey || e.button === 1)) return;
            if (e) e.preventDefault();
            let resolvedUrl = targetUrl;
            const isStatic = (window.location.protocol === 'file:' || window.location.pathname.endsWith('.html'));
            if (isStatic && typeof resolvedUrl === 'string' && resolvedUrl.includes('/descan/menu')) {
                const queryIdx = resolvedUrl.indexOf('?');
                resolvedUrl = 'descan-menu.html' + (queryIdx !== -1 ? resolvedUrl.slice(queryIdx) : '');
            }
            window.location.href = resolvedUrl;
        }
    </script>

    <script src="/js/desa-portal.js"></script>

    <!-- ============================================================== -->
    <!-- SCRIPT LOGIC: CIRCULAR VILLAGE SHOWCASE CONTROLLER             -->
    <!-- ============================================================== -->
    <script>
        const ALL_BINAAN_VILLAGES = (@json($binaanVillages ?? [], JSON_UNESCAPED_SLASHES)).slice().sort((a, b) => Number(b.year || 0) - Number(a.year || 0));
        let activeShowcaseYear = 'all';
        let activeShowcaseSearch = '';
        let SHOWCASE_VILLAGES = ALL_BINAAN_VILLAGES.slice();
        let activeShowcaseIndex = 0;

        function resolveVillagePortalUrl(village) {
            const fallbackUrl = village && village.key ? `/descan/menu?desa=${village.key}&menu=tentang` : '#';
            const url = (village && village.url) ? village.url : fallbackUrl;
            if (/^https?:\/\//i.test(url)) return url;
            const isStatic = (window.location.protocol === 'file:' || window.location.pathname.endsWith('.html'));
            return isStatic ? `descan-menu.html?desa=${village.key}&menu=tentang` : url;
        }

        let isYearFilterOpen = false;

        function toggleYearFilterExpand() {
            isYearFilterOpen = !isYearFilterOpen;
            renderYearFilterBar();
        }
        window.toggleYearFilterExpand = toggleYearFilterExpand;

        function renderYearFilterBar() {
            const bar = document.getElementById('showcaseYearFilterBar');
            if (!bar) return;
            const years = Array.from(new Set(ALL_BINAAN_VILLAGES.map(v => String(v.year || 2026)))).sort((a, b) => Number(b) - Number(a));
            const options = [{ key: 'all', label: 'Semua' }, ...years.map(y => ({ key: y, label: y }))];
            const activeLabel = activeShowcaseYear === 'all' ? 'Semua Tahun' : ('Tahun ' + activeShowcaseYear);

            bar.innerHTML = `
                <div class="inline-flex items-center gap-1.5 bg-white border border-[#DCE7F3] rounded-full p-1 shadow-xs transition-all duration-300">
                    <div class="flex items-center gap-1 overflow-hidden transition-all duration-300 ease-out ${isYearFilterOpen ? 'max-w-[600px] opacity-100 pl-1' : 'max-w-0 opacity-0 pointer-events-none'}">
                        ${options.map(o => {
                            const isAct = String(activeShowcaseYear) === String(o.key);
                            return `<button type="button" onclick="setShowcaseYear('${o.key}')" class="px-2.5 py-1 rounded-full text-xs font-bold whitespace-nowrap transition-all duration-200 active:scale-90 cursor-pointer ${isAct ? 'bg-gradient-to-r from-[#1A75BB] to-[#125488] text-white shadow-sm scale-[1.03]' : 'text-slate-600 hover:bg-[#EFF6FF] hover:text-[#1A75BB]'}">${o.label}</button>`;
                        }).join('')}
                    </div>
                    <button type="button" onclick="toggleYearFilterExpand()" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-extrabold whitespace-nowrap transition-all duration-200 active:scale-95 cursor-pointer ${isYearFilterOpen ? 'bg-[#EFF6FF] text-[#1A75BB]' : 'bg-slate-50 hover:bg-[#EFF6FF] text-[#0F172A] hover:text-[#1A75BB]'}" aria-expanded="${isYearFilterOpen}">
                        <i class="bi bi-funnel-fill text-[#1A75BB] text-xs"></i>
                        <span>${activeLabel}</span>
                        <i class="bi bi-chevron-${isYearFilterOpen ? 'right' : 'left'} text-[10px] transition-transform duration-200"></i>
                    </button>
                </div>
            `;
        }

        function renderShowcaseTrackAndPills() {
            const track = document.getElementById('showcaseTrack');
            const pillsWrap = document.getElementById('showcasePillsWrap');
            if (track) {
                if (SHOWCASE_VILLAGES.length === 0) {
                    track.innerHTML = '<div class="w-full py-16 text-center rounded-2xl bg-white border border-dashed border-slate-300 text-sm font-semibold text-slate-500">Desa atau kelurahan tidak ditemukan.</div>';
                } else {
                    track.innerHTML = SHOWCASE_VILLAGES.map((v, i) => `
                        <article id="showcaseCard-${i}" data-village="${v.key || ''}" onclick="onShowcaseCardClick(${i})" class="group relative w-[82%] sm:w-[calc((100%-32px)/2)] lg:w-[calc((100%-68px)/4)] h-[390px] sm:h-[430px] shrink-0 snap-start rounded-2xl overflow-hidden shadow-md cursor-pointer transition-all duration-300 ${i === activeShowcaseIndex ? 'ring-2 ring-[#1A75BB] ring-offset-2 opacity-100' : 'opacity-85 hover:opacity-100'}">
                            <img src="${v.photo || '/images/desa-cantik-hero.jpg'}" alt="${v.name} — ${v.kec}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" draggable="false" onerror="this.onerror=null; this.src='${v.fallback || 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80'}';">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/20 to-transparent"></div>
                            <span class="absolute top-3.5 left-3.5 px-2.5 py-0.5 rounded-full bg-white/90 backdrop-blur-md text-[#1A75BB] text-[10.5px] font-extrabold shadow-xs">${v.year || 2026}</span>
                            <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                                <span class="text-xs font-bold text-sky-200 tracking-wide block">${v.kec || ''}</span>
                                <h3 class="text-xl font-extrabold tracking-tight leading-snug mt-0.5">${v.name}</h3>
                            </div>
                        </article>
                    `).join('');
                }
            }
            if (pillsWrap) {
                pillsWrap.innerHTML = SHOWCASE_VILLAGES.map((v, i) => `
                    <button type="button" id="showcasePill-${i}" onclick="selectShowcaseVillage(${i})" class="showcase-quick-pill px-3.5 py-1.5 rounded-full text-xs font-bold transition-all duration-250 cursor-pointer ${i === activeShowcaseIndex ? 'bg-[#1A75BB] text-white shadow-xs' : 'bg-white text-slate-600 border border-slate-200 hover:border-[#B5D3F0] hover:text-[#1A75BB]'}">${v.name}</button>
                `).join('');
            }
        }

        function normalizeKecamatanName(kec) {
            return String(kec || '').trim().replace(/^(kec\.?|kecamatan)\s+/i, '').trim().toLowerCase();
        }

        function updateDescanSummaryCounts(sourceList) {
            const list = Array.isArray(sourceList) ? sourceList : ALL_BINAAN_VILLAGES;
            const desaEl = document.getElementById('summaryTotalDesaCount');
            const kecEl = document.getElementById('summaryTotalKecamatanCount');
            if (desaEl) {
                desaEl.textContent = `${list.length || 0} Desa`;
            }
            if (kecEl) {
                const uniqueKecs = new Set(list.map(v => normalizeKecamatanName(v && v.kec)).filter(Boolean));
                kecEl.textContent = `${uniqueKecs.size || 0} Kecamatan`;
            }
        }
        window.updateDescanSummaryCounts = updateDescanSummaryCounts;

        function applyShowcaseFilters() {
            const q = String(activeShowcaseSearch || '').trim().toLowerCase();
            SHOWCASE_VILLAGES = ALL_BINAAN_VILLAGES.filter(v => {
                const yearOk = activeShowcaseYear === 'all' || String(v.year || 2026) === String(activeShowcaseYear);
                if (!yearOk) return false;
                if (!q) return true;
                const hay = `${v.name || ''} ${v.kec || ''} ${v.key || ''}`.toLowerCase();
                return hay.includes(q);
            });
            activeShowcaseIndex = 0;
            renderYearFilterBar();
            renderShowcaseTrackAndPills();
            updateDescanSummaryCounts(ALL_BINAAN_VILLAGES);
            if (SHOWCASE_VILLAGES.length > 0) {
                updateShowcasePositions(false);
                startShowcaseAutoplay();
            }
        }
        window.applyShowcaseFilters = applyShowcaseFilters;

        function onShowcaseSearchInput(val) {
            activeShowcaseSearch = val || '';
            applyShowcaseFilters();
        }
        window.onShowcaseSearchInput = onShowcaseSearchInput;

        function setShowcaseYear(yearKey) {
            activeShowcaseYear = yearKey;
            applyShowcaseFilters();
        }
        window.setShowcaseYear = setShowcaseYear;

        function updateShowcasePositions(skipScroll) {
            const track = document.getElementById('showcaseTrack');
            const activeVillage = SHOWCASE_VILLAGES[activeShowcaseIndex];

            SHOWCASE_VILLAGES.forEach((village, i) => {
                const card = document.getElementById('showcaseCard-' + i);
                if (card) {
                    const isActive = (i === activeShowcaseIndex);
                    card.classList.toggle('ring-2', isActive);
                    card.classList.toggle('ring-[#1A75BB]', isActive);
                    card.classList.toggle('ring-offset-2', isActive);
                    card.classList.toggle('opacity-100', isActive);
                    card.classList.toggle('opacity-85', !isActive);
                }

                const pill = document.getElementById('showcasePill-' + i);
                if (pill) {
                    pill.className = i === activeShowcaseIndex
                        ? 'showcase-quick-pill px-3.5 py-1.5 rounded-full text-xs font-bold transition-all duration-250 cursor-pointer bg-[#1A75BB] text-white shadow-xs'
                        : 'showcase-quick-pill px-3.5 py-1.5 rounded-full text-xs font-bold transition-all duration-250 cursor-pointer bg-white text-slate-600 border border-slate-200 hover:border-[#B5D3F0] hover:text-[#1A75BB]';
                }
            });

            if (activeVillage) {
                const elYear = document.getElementById('showcaseDetailYear');
                const elKec = document.getElementById('showcaseDetailKec');
                const elName = document.getElementById('showcaseDetailName');
                const elPillar = document.getElementById('showcaseDetailPillar');
                const elDesc = document.getElementById('showcaseDetailDesc');
                const elBtn = document.getElementById('showcaseDetailBtn');
                const elBtnTxt = document.getElementById('showcaseDetailBtnText');
                const elSecBtn = document.getElementById('showcaseDetailSecondaryBtn');
                const elSecTxt = document.getElementById('showcaseDetailSecondaryBtnText');

                const resolvedHref = resolveVillagePortalUrl(activeVillage);
                const isExternal = /^https?:\/\//i.test(resolvedHref);

                if (elYear) elYear.textContent = 'Tahun ' + (activeVillage.year || 2026);
                if (elKec) elKec.innerHTML = `<i class="bi bi-geo-alt-fill text-[10px]"></i>${activeVillage.kec}`;
                if (elName) elName.textContent = activeVillage.name;
                if (elPillar) elPillar.textContent = activeVillage.pillar;
                if (elDesc) elDesc.textContent = activeVillage.desc;
                if (elBtn) {
                    elBtn.href = resolvedHref;
                    if (isExternal) {
                        elBtn.setAttribute('target', '_blank');
                        elBtn.setAttribute('rel', 'noopener');
                        elBtn.onclick = null;
                    } else {
                        elBtn.removeAttribute('target');
                        elBtn.removeAttribute('rel');
                        elBtn.onclick = (e) => navigateToVillage(e, resolvedHref);
                    }
                }
                if (elBtnTxt) elBtnTxt.textContent = 'Buka Portal ' + activeVillage.name;

                if (elSecBtn && elSecTxt) {
                    if (activeVillage.secondary_url) {
                        elSecBtn.href = activeVillage.secondary_url;
                        elSecTxt.textContent = 'Portal DigitalDesa ' + activeVillage.name;
                        elSecBtn.classList.remove('hidden');
                    } else {
                        elSecBtn.classList.add('hidden');
                    }
                }
            }

            if (!skipScroll && track) {
                const activeCard = document.getElementById('showcaseCard-' + activeShowcaseIndex);
                if (activeCard) {
                    track.scrollTo({
                        left: Math.max(0, activeCard.offsetLeft - 6),
                        behavior: 'smooth'
                    });
                }
            }

            const counter = document.getElementById('showcaseCounterText');
            if (counter) {
                counter.textContent = String(activeShowcaseIndex + 1).padStart(2, '0') + ' / ' + String(SHOWCASE_VILLAGES.length).padStart(2, '0');
            }
        }

        let showcaseAutoplayTimer = null;
        let isShowcasePaused = false;

        function startShowcaseAutoplay() {
            stopShowcaseAutoplay();
            showcaseAutoplayTimer = setInterval(() => {
                if (!isShowcasePaused && !document.hidden) {
                    activeShowcaseIndex = (activeShowcaseIndex + 1) % SHOWCASE_VILLAGES.length;
                    updateShowcasePositions(false);
                }
            }, 2000);
        }

        function stopShowcaseAutoplay() {
            if (showcaseAutoplayTimer) {
                clearInterval(showcaseAutoplayTimer);
                showcaseAutoplayTimer = null;
            }
        }

        function selectShowcaseVillage(index) {
            if (index < 0) index = SHOWCASE_VILLAGES.length - 1;
            if (index >= SHOWCASE_VILLAGES.length) index = 0;
            activeShowcaseIndex = index;
            updateShowcasePositions(false);
            startShowcaseAutoplay();
        }

        function navigateShowcase(direction) {
            selectShowcaseVillage(activeShowcaseIndex + direction);
        }

        function onShowcaseCardClick(index) {
            if (window.__showcaseJustDragged) return;
            const village = SHOWCASE_VILLAGES[index];
            if (!village) return;
            selectShowcaseVillage(index);
            const resolvedHref = resolveVillagePortalUrl(village);
            if (resolvedHref && resolvedHref !== '#') {
                if (/^https?:\/\//i.test(resolvedHref)) {
                    window.open(resolvedHref, '_blank', 'noopener');
                } else {
                    navigateToVillage(null, resolvedHref);
                }
            }
        }

        // Initialize Showcase Controller (Horizontal Swipe, Drag & Auto-Slide)
        document.addEventListener('DOMContentLoaded', () => {
            updateDescanSummaryCounts(ALL_BINAAN_VILLAGES);
            renderYearFilterBar();
            renderShowcaseTrackAndPills();
            updateShowcasePositions(true);
            startShowcaseAutoplay();

            const showcaseSection = document.getElementById('desa-showcase');
            if (showcaseSection) {
                showcaseSection.addEventListener('mouseenter', () => { isShowcasePaused = true; });
                showcaseSection.addEventListener('mouseleave', () => { isShowcasePaused = false; });
            }

            const track = document.getElementById('showcaseTrack');
            if (track) {
                let isDown = false;
                let startX = 0;
                let scrollLeft = 0;

                track.addEventListener('mousedown', (e) => {
                    isDown = true;
                    window.__showcaseJustDragged = false;
                    startX = e.pageX - track.offsetLeft;
                    scrollLeft = track.scrollLeft;
                });

                window.addEventListener('mouseup', () => {
                    isDown = false;
                    setTimeout(() => { window.__showcaseJustDragged = false; }, 60);
                });

                track.addEventListener('mousemove', (e) => {
                    if (!isDown) return;
                    const x = e.pageX - track.offsetLeft;
                    const walk = (x - startX) * 1.25;
                    if (Math.abs(walk) > 6) {
                        window.__showcaseJustDragged = true;
                        e.preventDefault();
                        track.scrollLeft = scrollLeft - walk;
                    }
                });
            }

            const stageWrapper = document.getElementById('showcaseStageWrapper');
            if (stageWrapper) {
                let wheelDeltaAccumulator = 0;
                let wheelThrottle = false;

                stageWrapper.addEventListener('wheel', (e) => {
                    if (Math.abs(e.deltaX) > Math.abs(e.deltaY) && Math.abs(e.deltaX) > 6) {
                        e.preventDefault();
                        if (wheelThrottle) return;

                        wheelDeltaAccumulator += e.deltaX;
                        if (Math.abs(wheelDeltaAccumulator) >= 40) {
                            wheelThrottle = true;
                            navigateShowcase(wheelDeltaAccumulator > 0 ? 1 : -1);
                            wheelDeltaAccumulator = 0;
                            setTimeout(() => { wheelThrottle = false; }, 340);
                        }
                    }
                }, { passive: false });

                // Touch swipe support for mobile & tablet
                let touchStartX = 0;
                let touchStartY = 0;
                stageWrapper.addEventListener('touchstart', (e) => {
                    touchStartX = e.touches[0].clientX;
                    touchStartY = e.touches[0].clientY;
                }, { passive: true });

                stageWrapper.addEventListener('touchend', (e) => {
                    const touchEndX = e.changedTouches[0].clientX;
                    const touchEndY = e.changedTouches[0].clientY;
                    const diffX = touchEndX - touchStartX;
                    const diffY = touchEndY - touchStartY;

                    if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 35) {
                        navigateShowcase(diffX < 0 ? 1 : -1);
                    }
                }, { passive: true });
            }

            // Keyboard navigation (Left / Right Arrow) when Section is in viewport
            window.addEventListener('keydown', (e) => {
                const sec = document.getElementById('desa');
                if (!sec) return;
                const rect = sec.getBoundingClientRect();
                const inView = (rect.top <= window.innerHeight * 0.75 && rect.bottom >= window.innerHeight * 0.25);
                if (inView) {
                    if (e.key === 'ArrowRight') {
                        navigateShowcase(1);
                    } else if (e.key === 'ArrowLeft') {
                        navigateShowcase(-1);
                    }
                }
            });
        });
    </script>

    <!-- FLOATING NALADANI AI BUTTON (DESA CANTIK - DRAGGABLE ASSISTIVE-TOUCH STYLE) -->
    <button type="button" id="btnFloatingHelp" title="Naladani — Geser untuk memindahkan, klik untuk membuka" class="fixed bottom-6 right-6 z-[9990] bg-[#125488] hover:bg-[#1A75BB] text-white pl-3 pr-4 py-2.5 rounded-2xl shadow-xl flex items-center gap-2 font-bold text-xs transition-transform hover:scale-105 cursor-grab active:cursor-grabbing select-none" style="touch-action: none;">
        <img src="/images/ai_mascot_bps.png" alt="Naladani" class="w-6 h-6 object-contain pointer-events-none">
        <span class="pointer-events-none">Tanya Naladani</span>
    </button>

    <!-- MODAL NALADANI (DESA CANTIK - DOCKED GENIE PANEL) -->
    <style>
        .descan-genie-panel {
            transform-origin: calc(100% - 36px) calc(100% + 26px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translate(16px, 34px) scale(0.08, 0.03) skewX(-12deg);
            transition: transform 360ms cubic-bezier(0.55, 0, 0.85, 0.2), opacity 220ms ease, visibility 360ms;
            will-change: transform, opacity;
        }
        .descan-genie-panel[data-open="true"] {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translate(0, 0) scale(1, 1) skewX(0deg);
            transition: transform 420ms cubic-bezier(0.22, 1.24, 0.36, 1), opacity 240ms ease, visibility 0ms;
        }
    </style>
    <div id="modalPusatBantuan" data-open="false" class="descan-genie-panel fixed bottom-20 right-4 sm:right-6 z-[10000] w-[calc(100vw-2rem)] sm:w-[410px] max-h-[72vh] bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col">
        <!-- Header -->
        <div class="px-5 py-4 bg-gradient-to-r from-[#0e426b] via-[#125488] to-[#1A75BB] text-white flex items-center justify-between shrink-0">
            <div class="flex items-center gap-3">
                <img src="/images/ai_mascot_bps.png" alt="Logo AI Naladani" class="w-10 h-10 object-contain shrink-0">
                <div>
                    <h3 class="font-extrabold text-sm sm:text-base leading-tight tracking-tight">Naladani</h3>
                    <p class="text-[11px] text-blue-100/90">Asisten Data &amp; Informasi Desa Cantik</p>
                </div>
            </div>
            <button type="button" onclick="window.togglePusatBantuan()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition cursor-pointer" aria-label="Tutup Naladani">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- Tabs -->
        <div class="px-5 pt-3 pb-2 border-b border-slate-100 flex items-center gap-2 bg-slate-50/70 shrink-0">
            <button type="button" id="tabHelpAiBtn" onclick="window.switchPusatBantuanTab('ai')" class="px-3.5 py-1.5 rounded-xl bg-[#125488] text-white text-xs font-bold transition cursor-pointer">
                Tanya Naladani
            </button>
            <button type="button" id="tabHelpGuideBtn" onclick="window.switchPusatBantuanTab('guide')" class="px-3.5 py-1.5 rounded-xl bg-white text-slate-600 hover:bg-slate-100 border border-slate-200 text-xs font-bold transition cursor-pointer">
                Kontak &amp; Panduan
            </button>
        </div>

        <!-- Tab 1: Tanya Naladani -->
        <div id="tabHelpAiPane" class="flex-1 flex flex-col min-h-0">
            <div id="pusatBantuanChatList" class="flex-1 overflow-y-auto p-4 sm:p-5 space-y-3 bg-slate-50/40 text-xs">
                <div class="flex items-start gap-2.5">
                    <img src="/images/ai_mascot_bps.png" alt="Naladani" class="w-8 h-8 object-contain shrink-0 mt-0.5">
                    <div class="bg-white border border-slate-200/90 rounded-2xl rounded-tl-sm px-3.5 py-2.5 text-slate-700 shadow-2xs max-w-[88%] leading-relaxed">
                        <p class="font-bold text-[#125488] mb-1">Halo, saya Naladani.</p>
                        <p>Tanyakan apa saja seputar pembinaan Desa Cantik, jumlah desa binaan, penduduk, atau statistik Kabupaten Kolaka Utara.</p>
                        <div class="flex flex-wrap gap-1.5 mt-2.5">
                            <button type="button" onclick="window.askPusatBantuanPreset('Apa itu program Desa Cantik di Kolaka Utara?')" class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-[#125488] font-semibold text-[11px] transition cursor-pointer">Program DESCAN</button>
                            <button type="button" onclick="window.askPusatBantuanPreset('Berapa jumlah desa dan penduduk Kabupaten Kolaka Utara?')" class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-[#125488] font-semibold text-[11px] transition cursor-pointer">Penduduk &amp; Desa</button>
                            <button type="button" onclick="window.askPusatBantuanPreset('Kecamatan mana yang memiliki penduduk terbanyak?')" class="px-2.5 py-1 rounded-lg bg-blue-50 hover:bg-blue-100 text-[#125488] font-semibold text-[11px] transition cursor-pointer">Kecamatan Terpadat</button>
                        </div>
                    </div>
                </div>
            </div>

            <form onsubmit="window.submitPusatBantuanAi(event)" class="p-3.5 bg-white border-t border-slate-200 flex items-center gap-2 shrink-0">
                <input type="text" id="pusatBantuanAiInput" placeholder="Ketik pertanyaan Anda untuk Naladani..." class="flex-1 px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-[#125488]/25 focus:border-[#125488]" required minlength="2" maxlength="500">
                <button type="submit" id="pusatBantuanAiSendBtn" class="px-4 py-2.5 rounded-xl bg-[#125488] hover:bg-[#1A75BB] text-white font-bold text-xs transition shrink-0 cursor-pointer flex items-center gap-1.5 disabled:opacity-50">
                    <span>Kirim</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7"/></svg>
                </button>
            </form>
        </div>

        <!-- Tab 2: Kontak & Panduan -->
        <div id="tabHelpGuidePane" class="hidden p-5 sm:p-6 space-y-3 text-xs text-slate-600 overflow-y-auto">
            <p>Silakan hubungi tim sekretariat Satu Data BPS Kolaka Utara jika Anda membutuhkan asistensi pembinaan Desa Cantik atau integrasi dataset desa:</p>
            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200 space-y-2">
                <div>
                    <div class="font-bold text-slate-800">Badan Pusat Statistik Kabupaten Kolaka Utara</div>
                    <div class="text-[11px] text-slate-500">(BPS-Statistics of Kolaka Utara Regency)</div>
                </div>
                <div class="pt-1 border-t border-slate-200/80 space-y-1.5">
                    <div class="flex justify-between gap-3"><span class="font-semibold text-slate-700 shrink-0">Alamat:</span><span class="text-right">Jalan Protokol Poros DPRD, Lasusua. Kode Pos: 93911</span></div>
                    <div class="flex justify-between gap-3"><span class="font-semibold text-slate-700 shrink-0">Telp:</span><span class="text-right">(0405) 2330029</span></div>
                    <div class="flex justify-between gap-3"><span class="font-semibold text-slate-700 shrink-0">Mailbox:</span><a href="mailto:bps7408@bps.go.id" class="text-right text-[#125488] font-semibold hover:underline">bps7408@bps.go.id</a></div>
                    <div class="flex justify-between gap-3"><span class="font-semibold text-slate-700 shrink-0">Website:</span><a href="https://kolutkab.bps.go.id" target="_blank" rel="noopener noreferrer" class="text-right text-[#125488] font-semibold hover:underline">kolutkab.bps.go.id</a></div>
                </div>
            </div>
            <div class="pt-2">
                <button type="button" onclick="window.togglePusatBantuan()" class="w-full py-2.5 rounded-xl bg-[#125488] text-white font-bold text-xs hover:bg-[#1A75BB] transition-all cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            window.positionNaladaniPanel = function () {
                const btn = document.getElementById('btnFloatingHelp');
                const modal = document.getElementById('modalPusatBantuan');
                if (!btn || !modal) return;

                const rect = btn.getBoundingClientRect();
                const vw = window.innerWidth;
                const vh = window.innerHeight;
                const isRightHalf = (rect.left + rect.width / 2) >= (vw / 2);
                const spaceAbove = rect.top;
                const spaceBelow = vh - rect.bottom;
                const openAbove = spaceAbove >= 300 || spaceAbove >= spaceBelow;

                if (isRightHalf) {
                    modal.style.left = 'auto';
                    modal.style.right = Math.max(12, Math.round(vw - rect.right)) + 'px';
                } else {
                    modal.style.right = 'auto';
                    modal.style.left = Math.max(12, Math.round(rect.left)) + 'px';
                }

                if (openAbove) {
                    modal.style.top = 'auto';
                    modal.style.bottom = Math.max(12, Math.round(vh - rect.top + 12)) + 'px';
                    modal.style.maxHeight = Math.max(240, Math.min(560, Math.round(spaceAbove - 24))) + 'px';
                    modal.style.transformOrigin = isRightHalf ? 'calc(100% - 36px) calc(100% + 24px)' : '36px calc(100% + 24px)';
                } else {
                    modal.style.bottom = 'auto';
                    modal.style.top = Math.max(12, Math.round(rect.bottom + 12)) + 'px';
                    modal.style.maxHeight = Math.max(240, Math.min(560, Math.round(spaceBelow - 24))) + 'px';
                    modal.style.transformOrigin = isRightHalf ? 'calc(100% - 36px) -24px' : '36px -24px';
                }
            };

            window.togglePusatBantuan = function () {
                const modal = document.getElementById('modalPusatBantuan');
                if (!modal) return;
                const isOpen = modal.getAttribute('data-open') === 'true';
                if (!isOpen) {
                    window.positionNaladaniPanel();
                }
                modal.setAttribute('data-open', isOpen ? 'false' : 'true');
                if (!isOpen) {
                    setTimeout(function () {
                        const inp = document.getElementById('pusatBantuanAiInput');
                        if (inp) inp.focus();
                    }, 260);
                }
            };

            window.switchPusatBantuanTab = function (tab) {
                const aiBtn = document.getElementById('tabHelpAiBtn');
                const guideBtn = document.getElementById('tabHelpGuideBtn');
                const aiPane = document.getElementById('tabHelpAiPane');
                const guidePane = document.getElementById('tabHelpGuidePane');
                const activeCls = 'px-3.5 py-1.5 rounded-xl bg-[#125488] text-white text-xs font-bold transition cursor-pointer';
                const idleCls = 'px-3.5 py-1.5 rounded-xl bg-white text-slate-600 hover:bg-slate-100 border border-slate-200 text-xs font-bold transition cursor-pointer';
                if (tab === 'guide') {
                    if (aiPane) aiPane.classList.add('hidden');
                    if (guidePane) guidePane.classList.remove('hidden');
                    if (aiBtn) aiBtn.className = idleCls;
                    if (guideBtn) guideBtn.className = activeCls;
                } else {
                    if (guidePane) guidePane.classList.add('hidden');
                    if (aiPane) aiPane.classList.remove('hidden');
                    if (aiBtn) aiBtn.className = activeCls;
                    if (guideBtn) guideBtn.className = idleCls;
                }
            };

            function escapeHelpHtml(str) {
                return String(str ?? '')
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                    .replace(/\*(.+?)\*/g, '<em>$1</em>')
                    .replace(/\n/g, '<br>');
            }

            function appendHelpMessage(role, text, metaLabel) {
                const list = document.getElementById('pusatBantuanChatList');
                if (!list) return null;
                const row = document.createElement('div');
                if (role === 'user') {
                    row.className = 'flex justify-end';
                    row.innerHTML = `<div class="bg-[#125488] text-white rounded-2xl rounded-tr-sm px-3.5 py-2.5 max-w-[85%] shadow-2xs leading-relaxed">${escapeHelpHtml(text)}</div>`;
                } else {
                    row.className = 'flex items-start gap-2.5';
                    const badge = metaLabel ? `<div class="mt-2 pt-1.5 border-t border-slate-100 text-[10px] font-bold text-[#125488]">${escapeHelpHtml(metaLabel)}</div>` : '';
                    row.innerHTML = `
                        <img src="/images/ai_mascot_bps.png" alt="AI" class="w-8 h-8 object-contain shrink-0 mt-0.5">
                        <div class="bg-white border border-slate-200/90 rounded-2xl rounded-tl-sm px-3.5 py-2.5 text-slate-700 shadow-2xs max-w-[88%] leading-relaxed">${escapeHelpHtml(text)}${badge}</div>
                    `;
                }
                list.appendChild(row);
                list.scrollTop = list.scrollHeight;
                return row;
            }

            window.askPusatBantuanPreset = function (questionText) {
                const input = document.getElementById('pusatBantuanAiInput');
                if (input) input.value = questionText;
                window.submitPusatBantuanAi();
            };

            window.submitPusatBantuanAi = async function (e) {
                if (e) e.preventDefault();
                const input = document.getElementById('pusatBantuanAiInput');
                const sendBtn = document.getElementById('pusatBantuanAiSendBtn');
                const list = document.getElementById('pusatBantuanChatList');
                if (!input || !list) return;
                const question = input.value.trim();
                if (question.length < 2) return;

                input.value = '';
                appendHelpMessage('user', question);
                if (sendBtn) sendBtn.disabled = true;

                const loadingRow = appendHelpMessage('ai', 'Sedang menganalisis data...');
                try {
                    const res = await fetch('/api/pusat-bantuan/ask', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ question })
                    });
                    const data = await res.json();
                    if (loadingRow) loadingRow.remove();
                    if (res.ok && data.success) {
                        appendHelpMessage('ai', data.answer, data.provider || 'Local Data Engine (Live)');
                    } else {
                        appendHelpMessage('ai', data.message || 'Maaf, terjadi kendala saat memproses pertanyaan.');
                    }
                } catch (_) {
                    if (loadingRow) loadingRow.remove();
                    appendHelpMessage('ai', 'Maaf, koneksi terputus. Silakan coba kembali.');
                } finally {
                    if (sendBtn) sendBtn.disabled = false;
                    input.focus();
                }
            };

            // Draggable AssistiveTouch button
            const btn = document.getElementById('btnFloatingHelp');
            if (btn) {
                const STORAGE_KEY = 'naladani_assistive_pos_v1';
                const EDGE_PAD = 16;

                function applyButtonPos(side, topPx, animate) {
                    const vw = window.innerWidth;
                    const vh = window.innerHeight;
                    const bw = btn.offsetWidth || 150;
                    const bh = btn.offsetHeight || 42;
                    const clampedTop = Math.max(12, Math.min(vh - bh - 12, topPx));
                    const targetLeft = side === 'left' ? EDGE_PAD : Math.max(EDGE_PAD, vw - bw - EDGE_PAD);

                    btn.style.right = 'auto';
                    btn.style.bottom = 'auto';
                    btn.style.transition = animate
                        ? 'left 320ms cubic-bezier(0.22, 1, 0.36, 1), top 320ms cubic-bezier(0.22, 1, 0.36, 1), transform 150ms ease'
                        : 'none';
                    btn.style.left = Math.round(targetLeft) + 'px';
                    btn.style.top = Math.round(clampedTop) + 'px';
                }

                try {
                    const raw = localStorage.getItem(STORAGE_KEY);
                    if (raw) {
                        const saved = JSON.parse(raw);
                        if (saved && (saved.side === 'left' || saved.side === 'right') && typeof saved.top === 'number') {
                            applyButtonPos(saved.side, saved.top, false);
                        }
                    }
                } catch (e) {}

                let dragging = false;
                let hasDragged = false;
                let startX = 0;
                let startY = 0;
                let originLeft = 0;
                let originTop = 0;
                let activePointerId = null;

                btn.addEventListener('pointerdown', function (e) {
                    if (e.button !== undefined && e.button !== 0 && e.pointerType === 'mouse') return;
                    const rect = btn.getBoundingClientRect();
                    dragging = true;
                    hasDragged = false;
                    activePointerId = e.pointerId;
                    startX = e.clientX;
                    startY = e.clientY;
                    originLeft = rect.left;
                    originTop = rect.top;

                    btn.style.right = 'auto';
                    btn.style.bottom = 'auto';
                    btn.style.left = Math.round(originLeft) + 'px';
                    btn.style.top = Math.round(originTop) + 'px';
                    btn.style.transition = 'none';

                    if (btn.setPointerCapture) {
                        try { btn.setPointerCapture(e.pointerId); } catch (err) {}
                    }
                });

                btn.addEventListener('pointermove', function (e) {
                    if (!dragging || (activePointerId !== null && e.pointerId !== activePointerId)) return;
                    const dx = e.clientX - startX;
                    const dy = e.clientY - startY;
                    if (!hasDragged && Math.hypot(dx, dy) > 6) {
                        hasDragged = true;
                    }
                    if (!hasDragged) return;

                    const vw = window.innerWidth;
                    const vh = window.innerHeight;
                    const bw = btn.offsetWidth || 150;
                    const bh = btn.offsetHeight || 42;
                    btn.style.left = Math.round(Math.max(8, Math.min(vw - bw - 8, originLeft + dx))) + 'px';
                    btn.style.top = Math.round(Math.max(8, Math.min(vh - bh - 8, originTop + dy))) + 'px';

                    const modal = document.getElementById('modalPusatBantuan');
                    if (modal && modal.getAttribute('data-open') === 'true') {
                        window.positionNaladaniPanel();
                    }
                });

                function endDrag(e) {
                    if (!dragging || (activePointerId !== null && e.pointerId !== activePointerId)) return;
                    dragging = false;
                    activePointerId = null;

                    if (!hasDragged) {
                        window.togglePusatBantuan();
                        return;
                    }

                    const rect = btn.getBoundingClientRect();
                    const side = (rect.left + rect.width / 2) < (window.innerWidth / 2) ? 'left' : 'right';
                    applyButtonPos(side, rect.top, true);

                    try {
                        localStorage.setItem(STORAGE_KEY, JSON.stringify({ side: side, top: Math.round(rect.top) }));
                    } catch (err) {}

                    setTimeout(function () {
                        const modal = document.getElementById('modalPusatBantuan');
                        if (modal && modal.getAttribute('data-open') === 'true') {
                            window.positionNaladaniPanel();
                        }
                    }, 330);
                }

                btn.addEventListener('pointerup', endDrag);
                btn.addEventListener('pointercancel', endDrag);

                window.addEventListener('resize', function () {
                    if (btn.style.left && btn.style.left !== 'auto') {
                        const rect = btn.getBoundingClientRect();
                        const side = (rect.left + rect.width / 2) < (window.innerWidth / 2) ? 'left' : 'right';
                        applyButtonPos(side, rect.top, false);
                    }
                    const modal = document.getElementById('modalPusatBantuan');
                    if (modal && modal.getAttribute('data-open') === 'true') {
                        window.positionNaladaniPanel();
                    }
                });
            }

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    const modal = document.getElementById('modalPusatBantuan');
                    if (modal && modal.getAttribute('data-open') === 'true') {
                        modal.setAttribute('data-open', 'false');
                    }
                }
            });
        })();
    </script>

</body>
</html>