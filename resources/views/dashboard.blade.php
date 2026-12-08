@php
    $curPage = (int) ($activePage ?? request('page', 1));
    if ($curPage < 1 || $curPage > 5) $curPage = 1;
    $curSub = $activeSub ?? request('sub', (request()->is('portal/publikasi*') ? 'publikasi' : 'madani'));

    $liveKecamatanList = \App\Http\Controllers\AdminController::getEnrichedKecamatanList();
    $liveKecamatanCount = count($liveKecamatanList) > 0 ? count($liveKecamatanList) : 15;
    $portalAggregate = \App\Http\Controllers\AdminController::getPortalAggregateSummary($liveKecamatanList);
    $aggActive = $portalAggregate['active'] ?? [];
    $liveKecamatanPayload = [];
    foreach ($liveKecamatanList as $lk) {
        $desaArr = $lk['desaList'] ?? $lk['desa_list'] ?? [];
        $liveKecamatanPayload[] = [
            'kode' => $lk['kode'] ?? '',
            'nama' => $lk['nama'] ?? '',
            'base_key' => $lk['base_key'] ?? ($lk['nama'] ?? ''),
            'aliases' => $lk['aliases'] ?? [],
            'foto' => $lk['foto'] ?? '/images/jadesta/kebun_kakao_totallang.jpg',
            'tag' => $lk['tag'] ?? '',
            'ipd' => (float) ($lk['ipd'] ?? 70),
            'status_ipd' => $lk['status_ipd'] ?? 'Maju',
            'potensi_utama' => $lk['potensi_utama'] ?? '',
            'komoditas' => $lk['komoditas'] ?? '',
            'komoditas_dominan' => $lk['komoditas_dominan'] ?? '',
            'produk_unggulan' => $lk['produk_unggulan'] ?? '',
            'produk_unggulan_desa_count' => (int) ($lk['produk_unggulan_desa_count'] ?? 0),
            'penduduk_l' => (int) ($lk['penduduk_l'] ?? 0),
            'penduduk_p' => (int) ($lk['penduduk_p'] ?? 0),
            'penduduk_total' => (int) ($lk['penduduk_total'] ?? 0),
            'imk' => (int) ($lk['imk'] ?? 0),
            'bumdes' => (int) ($lk['bumdes'] ?? 0),
            'total_sekolah' => (int) ($lk['total_sekolah'] ?? 0),
            'total_faskes' => (int) ($lk['total_faskes'] ?? 0),
            'pln_kk' => (int) ($lk['pln_kk'] ?? 0),
            'odtw' => $lk['odtw'] ?? '',
            'lat' => isset($lk['lat']) ? (float) $lk['lat'] : null,
            'lng' => isset($lk['lng']) ? (float) $lk['lng'] : null,
            'desa_count' => $lk['desa_count'] ?? count($desaArr),
            'desaList' => $desaArr,
        ];
    }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Desa Madani Kabupaten Kolaka Utara - Portal Satu Data & Analitik PODES 2025</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Cinzel:wght@400;500;600;700&family=Montserrat:wght@700;800;900&family=Oswald:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    
    <!-- Local Batangas Display Font -->
    <style>
        .font-handwriting {
            font-family: 'Caveat', cursive, sans-serif;
        }
                .sec-title__tagline {
            font-size: 13px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #0D6E5B;
            display: inline-block;
        }
        .sec-title__title {
            font-size: 2.25rem;
            line-height: 1.15;
            font-weight: 800;
            color: #0D6E5B;
            letter-spacing: -0.02em;
        }
        .feathered-organic-mask-1 {
            -webkit-mask-image: radial-gradient(ellipse 82% 76% at 50% 50%, #000 42%, rgba(0,0,0,0.85) 62%, rgba(0,0,0,0.3) 80%, transparent 100%);
            mask-image: radial-gradient(ellipse 82% 76% at 50% 50%, #000 42%, rgba(0,0,0,0.85) 62%, rgba(0,0,0,0.3) 80%, transparent 100%);
            border-radius: 46% 54% 65% 35% / 44% 42% 58% 56%;
        }
        .feathered-organic-mask-2 {
            -webkit-mask-image: radial-gradient(ellipse 82% 76% at 50% 50%, #000 42%, rgba(0,0,0,0.85) 62%, rgba(0,0,0,0.3) 80%, transparent 100%);
            mask-image: radial-gradient(ellipse 82% 76% at 50% 50%, #000 42%, rgba(0,0,0,0.85) 62%, rgba(0,0,0,0.3) 80%, transparent 100%);
            border-radius: 56% 44% 42% 58% / 54% 62% 38% 46%;
        }
        .feathered-organic-mask-3 {
            -webkit-mask-image: radial-gradient(ellipse 82% 76% at 50% 50%, #000 42%, rgba(0,0,0,0.85) 62%, rgba(0,0,0,0.3) 80%, transparent 100%);
            mask-image: radial-gradient(ellipse 82% 76% at 50% 50%, #000 42%, rgba(0,0,0,0.85) 62%, rgba(0,0,0,0.3) 80%, transparent 100%);
            border-radius: 44% 56% 58% 42% / 42% 54% 46% 58%;
        }
        .feathered-organic-mask-4 {
            -webkit-mask-image: radial-gradient(ellipse 82% 76% at 50% 50%, #000 42%, rgba(0,0,0,0.85) 62%, rgba(0,0,0,0.3) 80%, transparent 100%);
            mask-image: radial-gradient(ellipse 82% 76% at 50% 50%, #000 42%, rgba(0,0,0,0.85) 62%, rgba(0,0,0,0.3) 80%, transparent 100%);
            border-radius: 52% 48% 44% 56% / 58% 44% 56% 42%;
        }
        .font-condensed {
            font-family: 'Oswald', 'Plus Jakarta Sans', sans-serif;
            letter-spacing: 0.02em;
        }
        @font-face {
            font-family: 'Batangas';
            src: url('/fonts/batangas/Batangas-Bold.otf') format('opentype'),
                 url('/fonts/batangas/Batangas-Bold.ttf') format('truetype');
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'Batangas';
            src: url('/fonts/batangas/Batangas-Bold.otf') format('opentype'),
                 url('/fonts/batangas/Batangas-Bold.ttf') format('truetype');
            font-weight: 600;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'Batangas';
            src: url('/fonts/batangas/Batangas-Bold.otf') format('opentype'),
                 url('/fonts/batangas/Batangas-Bold.ttf') format('truetype');
            font-weight: 700;
            font-style: normal;
            font-display: swap;
        }
        @font-face {
            font-family: 'Batangas';
            src: url('/fonts/batangas/Batangas-Bold.otf') format('opentype'),
                 url('/fonts/batangas/Batangas-Bold.ttf') format('truetype');
            font-weight: 800;
            font-style: normal;
            font-display: swap;
        }
    </style>

    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        pine: {
                            charcoal: '#1D241E', // Main text & titles
                            moss: '#5E6B61',     // Secondary text / subtitles
                            mountain: '#3B4D3B', // Primary brand, buttons, active tabs
                            olive: '#566B53',    // Hover & secondary accents
                            mist: '#8A9B86',     // Subtle accents & inactive dots
                            badge: '#E6ECE6',    // Badge background
                            border: '#DCE3DD',   // Divider & borders
                        }
                    },
                    fontFamily: {
                        cinzel: ['"Cinzel"', 'serif'],
                        batangas: ['"Batangas"', 'sans-serif'],
                        cormorant: ['"Batangas"', 'sans-serif'],
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'ui-monospace', 'monospace']
                    }
                }
            }
        }
    </script>

    <!-- Local Leaflet CSS & JS with CDN fallback -->
    <link rel="stylesheet" href="/vendor/leaflet/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="/vendor/leaflet/leaflet.js"></script>
    <script>
        if (typeof L === 'undefined') {
            document.write('<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"><\/script>');
        }
    </script>

    <!-- Chart.js with CDN fallback -->
    <script src="/vendor/chart.umd.min.js"></script>
    <script>
        if (typeof Chart === 'undefined') {
            document.write('<script src="https://cdn.jsdelivr.net/npm/chart.js"><\/script>');
        }
    </script>

    <!-- EMBEDDED GEOJSON DATA -->
    <script>
        window.KOLAKA_UTARA_GEOJSON = {!! file_get_contents(public_path('data/kolaka_utara_kecamatan.geojson')) !!};
        window.KOLUT_DESA_GEOJSON = {!! file_get_contents(public_path('data/kolut_desa_polygons.json')) !!};
    </script>
    <script src="/data/kolut_kecamatan_polygons.js"></script>
    <script src="/data/kolut_desa_polygons.js"></script>

    <!-- PODES 2025 DATABASE, DESA PRESISI ENGINE & PODES EXPLORER -->
    <script>
        window.LIVE_KECAMATAN_MASTER = @json($liveKecamatanPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        window.PORTAL_AGGREGATE_ACTIVE = @json($aggActive, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        window.PODES_PORTAL_CATALOG = @json(file_exists(database_path('data/podes_portal_catalog.json')) ? json_decode(file_get_contents(database_path('data/podes_portal_catalog.json')), true) : [], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    </script>
    <script src="/data/podes_kolut_complete_2025.js?v=20261123_03"></script>
    <script src="/js/desa_presisi_engine.js?v=20261202_01"></script>
    <script src="/js/podes_explorer.js?v=20261201_01"></script>

    <style>
        .leaflet-control-attribution {
            display: none !important;
        }
        html {
            overflow-x: clip;
            max-width: 100vw;
            width: 100%;
            box-sizing: border-box;
            scroll-behavior: smooth;
            scroll-padding-top: 80px;
        }

        body {
            overflow-x: clip;
            max-width: 100vw;
            width: 100%;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: #F8FAF8;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }

        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        .leaflet-container {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f9;
            border-radius: 1rem;
            width: 100%;
            height: 100%;
        }

        .custom-tooltip {
            background: rgba(15, 23, 42, 0.95) !important;
            border: 1px solid rgba(255, 255, 255, 0.2) !important;
            color: #ffffff !important;
            font-size: 12px !important;
            font-weight: 500 !important;
            padding: 8px 12px !important;
            border-radius: 8px !important;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4) !important;
        }

        .portal-nav-link.active {
            color: #3B4D3B !important;
            font-weight: 800 !important;
        }
        .portal-nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 50%;
            transform: translateX(-50%);
            width: 32px;
            height: 2px;
            background-color: #3B4D3B;
            border-radius: 9999px;
        }

        .portal-page {
            display: none;
            animation: fadeIn 0.25s ease-in-out;
        }

        .portal-page.active {
            display: block !important;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(4px); }
            to { opacity: 1; transform: translateY(0); }
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    
        .no-scrollbar::-webkit-scrollbar {
            display: none !important;
        }
        .no-scrollbar {
            -ms-overflow-style: none !important;
            scrollbar-width: none !important;
        }
    
    
        .font-editorial {
            font-family: 'Playfair Display', Didot, 'Bodoni MT', Georgia, serif;
            letter-spacing: 0.04em;
        }
    
    
        /* Typography: Cinzel (Header & Brand), Batangas (Secondary Display Titles), Plus Jakarta Sans (UI & Body) */
        .font-cinzel {
            font-family: 'Cinzel', serif !important;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .font-brand {
            font-family: 'Cinzel', serif !important;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        .font-batangas {
            font-family: 'Batangas', sans-serif !important;
            letter-spacing: 0.02em;
        }
        .font-cormorant {
            font-family: 'Batangas', sans-serif !important;
            letter-spacing: 0.02em;
        }
        .font-editorial {
            font-family: 'Batangas', sans-serif !important;
            letter-spacing: 0.02em;
        }
        .eyebrow-label {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            background-color: #E6ECE6;
            color: #3B4D3B;
            border: 1px solid #DCE3DD;
            border-radius: 9999px;
            padding: 0.25rem 0.75rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .portal-nav-link.active {
            color: #3B4D3B !important;
            font-weight: 800 !important;
        }
        .portal-nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 50%;
            transform: translateX(-50%);
            width: 32px;
            height: 2px;
            background-color: #3B4D3B;
            border-radius: 9999px;
        }


        /* ========================================================================= */
        /* 3D BOOK SHOWROOM & PEDESTAL STAGE (SNAZZY SPOTLIGHT DESIGN)                */
        /* ========================================================================= */
        
        /* ========================================================================= */
        /* PUBLIKASI BUKU GRID - BERSIH TANPA BACKGROUND WARNA & FULL WIDTH          */
        /* ========================================================================= */
        .bps-catalog-canvas {
            position: relative;
            background: transparent;
            border-radius: 0;
            padding: 1rem 0;
            overflow: visible;
            border: none;
            box-shadow: none;
            width: 100%;
        }

        /* Hilangkan Background Segitiga Sudut & Pita Belakang Buku */
        .bps-catalog-corner-wedge,
        .bps-row-ribbon-bar {
            display: none !important;
        }

        /* Book Card */
        .bps-catalog-card {
            transition: transform 0.25s cubic-bezier(0.2, 0, 0.2, 1);
        }

        .bps-catalog-card:hover {
            transform: translateY(-4px);
        }

        /* Realistic Standing 3D Book Cover */
        .bps-grid-book-wrapper {
            position: relative;
            perspective: 600px;
        }

        .bps-grid-book-cover {
            box-shadow: -8px 14px 22px -3px rgba(0, 0, 0, 0.38), -2px 0 5px rgba(0, 0, 0, 0.24);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            transform: rotateY(-6deg) rotateX(2deg);
            transform-style: preserve-3d;
        }

        .bps-grid-book-wrapper:hover .bps-grid-book-cover {
            transform: rotateY(0deg) rotateX(0deg) scale(1.04);
            box-shadow: -12px 20px 28px -3px rgba(0, 0, 0, 0.48), -3px 0 8px rgba(0, 0, 0, 0.32);
        }

        /* Book Thickness Page Lines on Right */
        .bps-grid-book-pages {
            position: absolute;
            top: 3px;
            right: -7px;
            width: 7px;
            height: calc(100% - 6px);
            background: repeating-linear-gradient(to bottom, #ffffff 0px, #e2e8f0 1.5px, #ffffff 3px);
            border-radius: 0 3px 3px 0;
            box-shadow: 2px 2px 4px rgba(0,0,0,0.22);
            pointer-events: none;
        }

        .bps-stage-container {
            perspective: 1400px;
            width: 100%;
            position: relative;
            user-select: none;
            touch-action: pan-y;
            overflow: hidden;
            background: #ffffff;
            border-radius: 1.5rem;
            border: 1px solid rgba(59, 77, 59, 0.18);
            box-shadow: 0 4px 20px -5px rgba(0, 0, 0, 0.05);
            min-height: 580px;
        }

        /* Dual Spotlight Beams (Hidden on white clean background) */
        .bps-spotlight-left,
        .bps-spotlight-right {
            display: none;
        }

        /* Center Stage Floor Glow & Podium Base (Soft & Light Green) */
        .bps-stage-floor-glow {
            position: absolute;
            bottom: 35px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 1100px;
            height: 130px;
            background: radial-gradient(ellipse at center, rgba(59, 77, 59, 0.15) 0%, rgba(16, 185, 129, 0.08) 45%, transparent 75%);
            filter: blur(16px);
            pointer-events: none;
            z-index: 3;
        }

        .bps-podium-platform-base {
            position: absolute;
            bottom: 22px;
            left: 50%;
            transform: translateX(-50%) rotateX(68deg);
            width: 360px;
            height: 120px;
            border-radius: 50%;
            background: radial-gradient(ellipse at center, rgba(240, 253, 244, 0.95) 0%, rgba(209, 250, 229, 0.6) 50%, rgba(167, 243, 208, 0.25) 100%);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.05), 0 0 25px rgba(59, 77, 59, 0.18);
            border: 2px solid rgba(167, 243, 208, 0.9);
            pointer-events: none;
            z-index: 4;
        }

        @media (min-width: 1024px) {
            .bps-podium-platform-base {
                width: 540px;
                height: 140px;
                bottom: 24px;
            }
        }

        @media (max-width: 640px) {
            .bps-podium-platform-base {
                width: 250px;
                height: 90px;
                bottom: 18px;
            }
        }

        /* 3D Track for Books (Full height & spacious) */
        .bps-books-track {
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            height: 560px;
            transform-style: preserve-3d;
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
            z-index: 10;
        }

        @media (max-width: 640px) {
            .bps-books-track {
                height: 420px;
            }
        }

        /* 3D Book Item */
        .bps-book-3d-item {
            position: absolute;
            width: 220px;
            height: 320px;
            transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1), 
                        opacity 0.65s ease, 
                        filter 0.65s ease;
            transform-style: preserve-3d;
            cursor: pointer;
            will-change: transform, opacity;
        }

        @media (max-width: 640px) {
            .bps-book-3d-item {
                width: 175px;
                height: 255px;
            }
        }

        .bps-book-volume {
            position: relative;
            width: 100%;
            height: 100%;
            transform-style: preserve-3d;
            transition: transform 0.4s ease;
        }

        .bps-book-3d-item:hover .bps-book-volume {
            transform: translateY(-8px) scale(1.02);
        }

        /* Book Front Cover */
        .bps-book-cover {
            position: absolute;
            inset: 0;
            border-radius: 6px 14px 14px 6px;
            overflow: hidden;
            transform: translateZ(16px);
            box-shadow: 0 20px 40px -8px rgba(0, 0, 0, 0.7), 0 0 0 1px rgba(255, 255, 255, 0.18) inset;
            backface-visibility: hidden;
        }

        .bps-book-cover::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(115deg, rgba(255,255,255,0.32) 0%, rgba(255,255,255,0.06) 28%, transparent 60%);
            pointer-events: none;
        }

        /* Book Spine */
        .bps-book-spine {
            position: absolute;
            top: 0;
            left: 0;
            width: 32px;
            height: 100%;
            border-radius: 6px 0 0 6px;
            transform: rotateY(-90deg) translateX(-16px);
            transform-origin: left center;
            box-shadow: inset -2px 0 6px rgba(0, 0, 0, 0.45), inset 2px 0 4px rgba(255, 255, 255, 0.18);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            padding: 12px 2px;
        }

        .bps-book-spine-text {
            writing-mode: vertical-rl;
            transform: rotate(180deg);
            font-size: 9px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.95);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-height: 200px;
        }

        /* Book Pages Edge */
        .bps-book-pages-right {
            position: absolute;
            top: 4px;
            bottom: 4px;
            right: 0;
            width: 30px;
            transform: rotateY(90deg) translateX(15px);
            transform-origin: right center;
            background: repeating-linear-gradient(
                0deg,
                #f8fafc 0px,
                #f8fafc 2px,
                #cbd5e1 3px,
                #94a3b8 4px
            );
            border-radius: 0 4px 4px 0;
            box-shadow: inset 0 0 4px rgba(0, 0, 0, 0.25);
        }

        .bps-book-pages-top {
            position: absolute;
            top: 0;
            left: 4px;
            right: 4px;
            height: 30px;
            transform: rotateX(90deg) translateY(-15px);
            transform-origin: top center;
            background: repeating-linear-gradient(
                90deg,
                #f8fafc 0px,
                #f8fafc 2px,
                #cbd5e1 3px,
                #94a3b8 4px
            );
            box-shadow: inset 0 0 4px rgba(0, 0, 0, 0.25);
        }

        /* Individual Book Pedestal */
        .bps-book-pedestal {
            position: absolute;
            bottom: -32px;
            left: 50%;
            transform: translateX(-50%) rotateX(68deg);
            width: 230px;
            height: 85px;
            border-radius: 50%;
            background: radial-gradient(ellipse at center, rgba(0, 0, 0, 0.12) 0%, rgba(0, 0, 0, 0.04) 60%, transparent 100%);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.06);
            pointer-events: none;
            transition: all 0.65s cubic-bezier(0.22, 1, 0.36, 1);
        }

        @media (max-width: 640px) {
            .bps-book-pedestal {
                width: 180px;
                height: 70px;
                bottom: -24px;
            }
        }

        /* Active Spotlight Center Book */
        .bps-book-3d-item.active {
            transform: translateX(0px) translateZ(80px) rotateY(0deg) scale(1.08) !important;
            z-index: 50;
            opacity: 1 !important;
            filter: drop-shadow(0 20px 30px rgba(0, 0, 0, 0.22)) !important;
            cursor: default;
        }

        .bps-book-3d-item.active .bps-book-pedestal {
            background: radial-gradient(ellipse at center, rgba(16, 185, 129, 0.35) 0%, rgba(16, 185, 129, 0.15) 50%, transparent 100%);
            box-shadow: 0 12px 28px rgba(16, 185, 129, 0.25);
        }

        /* 3D Side Positions */
        .bps-book-3d-item.pos-right-1 {
            transform: translateX(200px) translateZ(-20px) rotateY(-24deg) scale(0.9) !important;
            z-index: 40;
            opacity: 0.94;
            filter: brightness(0.96) drop-shadow(0 12px 20px rgba(0, 0, 0, 0.14)) !important;
        }
        .bps-book-3d-item.pos-left-1 {
            transform: translateX(-200px) translateZ(-20px) rotateY(24deg) scale(0.9) !important;
            z-index: 40;
            opacity: 0.94;
            filter: brightness(0.96) drop-shadow(0 12px 20px rgba(0, 0, 0, 0.14)) !important;
        }
        .bps-book-3d-item.pos-right-2 {
            transform: translateX(360px) translateZ(-110px) rotateY(-38deg) scale(0.76) !important;
            z-index: 30;
            opacity: 0.88;
            filter: brightness(0.92) drop-shadow(0 8px 16px rgba(0, 0, 0, 0.1)) !important;
        }
        .bps-book-3d-item.pos-left-2 {
            transform: translateX(-360px) translateZ(-110px) rotateY(38deg) scale(0.76) !important;
            z-index: 30;
            opacity: 0.88;
            filter: brightness(0.92) drop-shadow(0 8px 16px rgba(0, 0, 0, 0.1)) !important;
        }
        .bps-book-3d-item.pos-hidden {
            transform: translateX(0px) translateZ(-240px) scale(0.5) !important;
            z-index: 10;
            opacity: 0;
            pointer-events: none;
        }

        /* Tampilan Luas & Penuh di Layar Laptop / Desktop */
        @media (min-width: 1024px) {
            .bps-book-3d-item.pos-right-1 {
                transform: translateX(270px) translateZ(-15px) rotateY(-24deg) scale(0.92) !important;
            }
            .bps-book-3d-item.pos-left-1 {
                transform: translateX(-270px) translateZ(-15px) rotateY(24deg) scale(0.92) !important;
            }
            .bps-book-3d-item.pos-right-2 {
                transform: translateX(500px) translateZ(-100px) rotateY(-36deg) scale(0.8) !important;
            }
            .bps-book-3d-item.pos-left-2 {
                transform: translateX(-500px) translateZ(-100px) rotateY(36deg) scale(0.8) !important;
            }
        }

        @media (min-width: 1440px) {
            .bps-book-3d-item.pos-right-1 {
                transform: translateX(320px) translateZ(-10px) rotateY(-24deg) scale(0.95) !important;
            }
            .bps-book-3d-item.pos-left-1 {
                transform: translateX(-320px) translateZ(-10px) rotateY(24deg) scale(0.95) !important;
            }
            .bps-book-3d-item.pos-right-2 {
                transform: translateX(600px) translateZ(-80px) rotateY(-35deg) scale(0.84) !important;
            }
            .bps-book-3d-item.pos-left-2 {
                transform: translateX(-600px) translateZ(-80px) rotateY(35deg) scale(0.84) !important;
            }
        }

        @media (max-width: 640px) {
            .bps-book-3d-item.pos-right-1 {
                transform: translateX(110px) translateZ(-15px) rotateY(-22deg) scale(0.82) !important;
            }
            .bps-book-3d-item.pos-left-1 {
                transform: translateX(-110px) translateZ(-15px) rotateY(22deg) scale(0.82) !important;
            }
            .bps-book-3d-item.pos-right-2 {
                transform: translateX(200px) translateZ(-90px) rotateY(-34deg) scale(0.66) !important;
                opacity: 0.45;
            }
            .bps-book-3d-item.pos-left-2 {
                transform: translateX(-200px) translateZ(-90px) rotateY(34deg) scale(0.66) !important;
                opacity: 0.45;
            }
        }

        /* Header Transparent to White Smooth Scroll Transition */
        #mainPortalHeader {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            width: 100% !important;
            z-index: 9999 !important;
            background-color: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(12px) !important;
            -webkit-backdrop-filter: blur(12px) !important;
            border-bottom: 1px solid #DCE3DD !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05) !important;
            transition: background-color 0.2s ease-in-out, border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        }
        #mainPortalHeader.scrolled {
            background-color: #ffffff !important;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08) !important;
        }
        #mobileNavMenu {
            background-color: rgba(255, 255, 255, 0.95);
            border-top: 1px solid #DCE3DD;
            transition: background-color 0.2s ease-in-out, border-color 0.2s ease-in-out;
        }
        #mobileNavMenu.scrolled {
            background-color: #ffffff !important;
            border-top: 1px solid #DCE3DD !important;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.05) !important;
        }
        #headerSpacer {
            height: 50px;
            width: 100%;
            flex-shrink: 0;
        }
        @media (max-width: 767px) {
            #headerSpacer {
                height: 90px;
            }
        }

    </style>
</head>

<body class="bg-[#F8FAF8] text-slate-800 antialiased min-h-screen flex flex-col selection:bg-emerald-100 selection:text-emerald-900">

    <!-- TOP NAVIGATION BAR (IDENTIK & ELEGAN DENGAN DUA LOGO RESMI - FIXED ELEVASI TINGGI DI ATAS MAP & KONTEN) -->
    <header id="mainPortalHeader" class="fixed top-0 left-0 right-0 z-[9999] text-slate-800 border-b min-h-[50px] flex flex-col justify-center w-full max-w-full">
        <div class="w-full px-4 lg:px-8 py-1.5 sm:py-2 flex items-center justify-between gap-4 max-w-[1720px] mx-auto">
            
            <!-- Sisi Kiri: Identitas Resmi Desa Madani & Logo Pemkab + BPS (Mengarahkan ke Login Admin) -->
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ Auth::check() ? url('/admin') : url('/login') }}" class="flex items-center gap-2.5 group text-left cursor-pointer focus:outline-none transition-transform hover:scale-[1.01] active:scale-[0.99]" title="{{ Auth::check() ? 'Buka Dashboard Admin (' . Auth::user()->name . ')' : 'Masuk ke Portal Login Administrator' }}">
                    <div class="flex items-center gap-2 shrink-0">
                        <img src="/images/logo_kolaka_utara.png" alt="Pemkab Kolaka Utara" class="h-7 w-auto object-contain">
                        <div class="h-4 w-[1px] bg-[#DCE3DD]"></div>
                        <img src="/images/logo_bps.png" alt="BPS Kolut" class="h-6 w-auto object-contain">
                    </div>
                    <div class="text-base sm:text-lg font-bold text-[#1D241E] leading-none whitespace-nowrap font-cinzel tracking-[0.05em]">
                        DESA <span class="text-[#3B4D3B]">MADANI</span>
                        <span class="hidden sm:inline font-sans text-[11px] font-semibold text-[#5E6B61] ml-2 pl-2 border-l border-[#DCE3DD] tracking-[0.2em] uppercase">Kolaka Utara</span>
                        @if(Auth::check())
                            <span class="ml-2 px-1.5 py-0.5 rounded text-[10px] bg-emerald-100 text-emerald-800 font-sans font-bold border border-emerald-300">ADMIN</span>
                        @endif
                    </div>
                </a>
            </div>

            <!-- Sisi Kanan: Menu Navigasi Merapat ke Kanan + Bahasa + Tombol Login -->
            <div class="flex items-center gap-3 sm:gap-4 lg:gap-6 shrink-0">
                <nav class="hidden md:flex items-center gap-4 lg:gap-6 text-xs font-bold text-slate-600 whitespace-nowrap shrink-0">
                    <a href="/portal" id="navLinkPage1" onclick="window.onNavClick(event, 1, '/portal')" class="portal-nav-link hover:text-[#3B4D3B] transition py-1 relative {{ $curPage === 1 ? 'active' : '' }}">
                        Beranda
                    </a>
                    <a href="/portal/peta" id="navLinkPage3" onclick="window.onNavClick(event, 3, '/portal/peta')" class="portal-nav-link hover:text-[#3B4D3B] transition py-1 relative {{ $curPage === 3 ? 'active' : '' }}">
                        Portal Data
                    </a>
                    <a href="/descan" class="portal-nav-link hover:text-[#3B4D3B] transition py-1 relative">
                        Desa Cantik (DESCAN)
                    </a>
                </nav>

                <div class="flex items-center gap-2.5 shrink-0">
                    <div class="flex items-center bg-white/80 rounded-full p-0.5 text-xs font-bold border border-[#DCE3DD] shrink-0 shadow-2xs">
                        <button type="button" id="btnLangID" onclick="window.setPortalLanguage('id')" class="px-2 py-0.5 rounded-full bg-[#3B4D3B] text-white shadow-2xs transition-all cursor-pointer font-bold text-[11px]">ID</button>
                        <button type="button" id="btnLangEN" onclick="window.setPortalLanguage('en')" class="px-2 py-0.5 rounded-full text-slate-600 hover:text-[#0b2545] transition-all cursor-pointer font-bold text-[11px]">EN</button>
                    </div>

                    <a href="{{ url('/login') }}" id="portalNavLoginBtn" class="inline-flex items-center justify-center px-4 py-1.5 rounded-full bg-[#15803d] hover:bg-[#166534] text-white font-bold text-xs shadow-sm hover:shadow transition-all whitespace-nowrap shrink-0 cursor-pointer">
                        <span>{{ Auth::check() ? 'Dashboard' : 'Login' }}</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Mobile Horizontal Scroll Menu -->
        <div id="mobileNavMenu" class="flex md:hidden overflow-x-auto px-4 py-2 gap-2 border-t no-scrollbar text-xs font-bold text-slate-600 w-full">
            <a href="/portal" onclick="window.onNavClick(event, 1, '/portal')" id="mNav1" class="whitespace-nowrap px-3 py-1 rounded-full {{ $curPage === 1 ? 'bg-[#3B4D3B] text-white' : 'bg-white/80 border border-[#DCE3DD] hover:bg-slate-100' }}">Beranda</a>
            <a href="/portal/peta" onclick="window.onNavClick(event, 3, '/portal/peta')" id="mNav3" class="whitespace-nowrap px-3 py-1 rounded-full {{ $curPage === 3 ? 'bg-[#3B4D3B] text-white' : 'bg-white/80 border border-[#DCE3DD] hover:bg-slate-100' }}">Portal Data</a>
            <a href="/descan" class="whitespace-nowrap px-3 py-1 rounded-full bg-white/80 border border-[#DCE3DD] hover:bg-slate-100">Desa Cantik (DESCAN)</a>
        </div>
    </header>

    <!-- Header Spacer to maintain exact page layout flow with fixed navbar -->
    <div id="headerSpacer" class="w-full shrink-0 h-[90px] md:h-[50px]"></div>
    <script>
        (function () {
            function syncHeaderSpacer() {
                var h = document.getElementById('mainPortalHeader');
                var s = document.getElementById('headerSpacer');
                if (h && s) s.style.height = h.offsetHeight + 'px';
            }
            syncHeaderSpacer();
            window.addEventListener('resize', syncHeaderSpacer);
            document.addEventListener('DOMContentLoaded', syncHeaderSpacer);
        })();
    </script>
    <div id="portal-content-top"></div>

    <!-- MAIN PAGES CONTAINER (PISAH 5 HALAMAN) -->
    <main class="flex-1 w-full">

        <!-- ========================================================================= -->
        <!-- HALAMAN 1: BERANDA / OPENING (KPI RIIL 2025 + PETA SVG INTERAKTIF KOLUT) -->
        <!-- ========================================================================= -->
        <section id="portalPage1" class="portal-page {{ $curPage === 1 ? 'active' : '' }} w-full">
    <section id="heroVideoSection" class="relative w-full min-h-[calc(100vh-50px)] overflow-hidden flex flex-col justify-between select-none bg-slate-950">
        
        <!-- Static Hero Photo (Ending Frame Masjid Agung Kolaka Utara) -->
        <div id="videoParallaxLayer" class="absolute inset-0 w-full h-full overflow-hidden parallax-layer">
            <img
                id="kolutHeroPhoto"
                src="/images/jadesta/hero-kolaka-utara.jpg"
                alt="Masjid Agung Kolaka Utara"
                class="absolute inset-0 w-full h-full object-cover z-0 transition-transform duration-1000 ease-out">
            
            <!-- Subtle Left-Weighted Scrim (Keeps sunset sky & landmark bright and clear) -->
            <div id="videoBackdropOverlay" class="absolute inset-0 bg-gradient-to-r from-black/50 via-black/15 to-transparent z-10 opacity-100 transition-opacity duration-1000 pointer-events-none"></div>
        </div>

        <!-- Elegant Left-Aligned Editorial Hero Card -->
        <div id="heroCardWrapper" class="relative z-30 w-full max-w-7xl mx-auto px-4 sm:px-8 my-auto transition-all duration-700 ease-out">
            <div id="heroCard" class="max-w-3xl flex flex-col items-start text-left space-y-4 sm:space-y-5 pointer-events-auto">
                <div class="space-y-2.5 select-none">
                    <h1 id="heroTitle" style="font-family: 'Montserrat', 'Plus Jakarta Sans', sans-serif;" class="text-4xl sm:text-6xl lg:text-[72px] xl:text-[80px] font-black text-white tracking-tight uppercase leading-[1.03] drop-shadow-[0_4px_24px_rgba(0,0,0,0.65)]">
                        DESA
                        <span class="block text-[#e6c28b]">MADANI</span>
                    </h1>
                    <p class="text-base sm:text-xl font-semibold text-white/95 tracking-wide drop-shadow-sm">
                        Kabupaten Kolaka Utara
                    </p>
                    <p class="pt-2.5 text-[11px] sm:text-xs font-semibold uppercase tracking-[0.22em] text-white/80 drop-shadow-sm">
                        SULAWESI TENGGARA INDONESIA
                    </p>
                </div>
            </div>
        </div>

        <!-- Bottom Spacer -->
        <div id="videoBottomHud" class="relative z-30 w-full pb-6 sm:pb-8 px-4 sm:px-8"></div>

        <!-- Seamless Soft Gradient Transition uniting hero section into bottom section (#F7F7F5) -->
        <div class="absolute -bottom-1 left-0 right-0 h-24 sm:h-32 bg-gradient-to-t from-[#F7F7F5] via-[#F7F7F5]/50 to-transparent pointer-events-none z-20"></div>

    </section>

    <!-- SECTION 1.5: DESA MADANI OVERVIEW & GATEWAY TO WEB UTAMA -->
    <section id="tentang" class="py-16 sm:py-24 bg-[#F7F7F5] border-b border-[#5A6B65]/20 scroll-mt-6 relative overflow-hidden">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                
                <!-- SISI KIRI: TEKS PENJELASAN EDITORIAL DENGAN AKSEN DASH #0D6E5B -->
                <div class="lg:col-span-5 space-y-6">
                    
                    <!-- Short horizontal accent dash above title (Aturan 2 & 3) -->
                    <div class="w-10 h-1 bg-[#0D6E5B] rounded-full"></div>

                    <div class="space-y-3">
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-extrabold uppercase tracking-widest text-[#0D6E5B]">Portal Satu Data Desa</span>
                        </div>

                        <h2 class="text-3xl sm:text-4xl lg:text-[40px] xl:text-[44px] font-black text-[#0D6E5B] tracking-tight leading-[1.15]">
                            <span class="lg:whitespace-nowrap">Membangun <span class="whitespace-nowrap">Kolaka Utara</span></span> <br>
                            <span class="text-slate-800 font-extrabold">Dari Desa Madani</span>
                        </h2>
                    </div>

                    <div class="space-y-3">
                        <p class="text-[#5A6B65] text-sm sm:text-base leading-relaxed font-normal">
                            Program <b>DESA MADANI</b> (<b>Desa dengan Manajemen Data Akurat, Dinamis dan Terintegrasi</b>) memperkuat pembinaan Desa Cinta Statistik di Kabupaten Kolaka Utara melalui sinergi BPS dan pemangku kepentingan untuk perencanaan pembangunan.
                        </p>
                        <p class="text-[#5A6B65] text-sm sm:text-base leading-relaxed font-normal">
                            Menghadirkan Portal Satu Data Desa yang sejalan dengan Asta Cita ke-6 untuk pembangunan yang dimulai dari desa dan dari bawah untuk pemerataan ekonomi dan pemberantasan kemiskinan.
                        </p>
                    </div>

                </div>

                <!-- SISI KANAN: PETA VEKTOR ILUSTRATIF (STYLING MIKE KUS: STIPPLE HALFTONE, KONSENTRIS PIN, PILL LABELS) -->
                <div class="lg:col-span-7">
                    <div class="relative w-full rounded-3xl p-3 sm:p-5 transition-all duration-300">
                        
                        <svg viewBox="0 0 460 580" class="w-full h-auto max-h-[620px] filter drop-shadow-xs" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <!-- Editorial Halftone Stipple Pattern for Coastal Waters (Aturan 4) -->
                                <pattern id="editorialStipple" width="12" height="12" patternUnits="userSpaceOnUse">
                                    <circle cx="3" cy="3" r="1.1" fill="#0D6E5B" opacity="0.32"/>
                                    <circle cx="9" cy="9" r="1.3" fill="#0D6E5B" opacity="0.25"/>
                                    <circle cx="9" cy="2" r="0.8" fill="#148972" opacity="0.22"/>
                                    <circle cx="2" cy="8" r="0.9" fill="#0D6E5B" opacity="0.28"/>
                                </pattern>
                                <!-- Subtle gradient for coastal wash -->
                                <linearGradient id="coastalGlow" x1="0%" y1="0%" x2="100%" y2="0%">
                                    <stop offset="0%" stop-color="#0D6E5B" stop-opacity="0.10"/>
                                    <stop offset="65%" stop-color="#0D6E5B" stop-opacity="0.03"/>
                                    <stop offset="100%" stop-color="#0D6E5B" stop-opacity="0"/>
                                </linearGradient>
                            </defs>

                            <!-- Coastal Waters Shading (Teluk Bone) with Halftone Stipple Pattern -->
                            <path d="M 20 70 C 55 120 75 200 70 300 C 65 400 50 480 80 550 L 155 550 C 135 480 125 400 130 300 C 135 200 125 120 20 70 Z" fill="url(#coastalGlow)"/>
                            <path d="M 30 80 C 65 130 85 210 80 310 C 75 410 60 490 90 540 L 145 540 C 125 470 115 390 120 290 C 125 190 115 110 30 80 Z" fill="url(#editorialStipple)"/>

                            <!-- Thin Depth Contour Lines along Coastal Edge -->
                            <path d="M 45 90 C 75 140 95 220 90 320 C 85 410 70 480 95 530" fill="none" stroke="#0D6E5B" stroke-width="0.8" stroke-dasharray="3,4" opacity="0.35"/>
                            <path d="M 60 100 C 88 150 105 230 102 330 C 98 420 85 485 105 525" fill="none" stroke="#0D6E5B" stroke-width="0.7" stroke-dasharray="2,3" opacity="0.25"/>

                            <!-- Nautical Geographical Label: TELUK BONE -->
                            <text x="35" y="270" font-family="'Plus Jakarta Sans', sans-serif" font-size="11" font-weight="700" letter-spacing="3" fill="#5A6B65" opacity="0.6" transform="rotate(-90 35 270)">TELUK BONE</text>

                            <!-- Distance / Corridor Indicator (<--- 110 km --->) -->
                            <g opacity="0.55">
                                <line x1="395" y1="110" x2="395" y2="480" stroke="#5A6B65" stroke-width="0.8" stroke-dasharray="3,3"/>
                                <path d="M 392 115 L 395 110 L 398 115" fill="none" stroke="#5A6B65" stroke-width="0.8"/>
                                <path d="M 392 475 L 395 480 L 398 475" fill="none" stroke="#5A6B65" stroke-width="0.8"/>
                                <text x="406" y="300" font-family="'Plus Jakarta Sans', sans-serif" font-size="9" font-weight="600" fill="#5A6B65" transform="rotate(90 406 300)">110 km Panjang Wilayah</text>
                            </g>

                            <!-- 15 Kecamatan Projected SVG Polygons (#5A6B65 thin border) -->
                            <g id="illustrativeKecGroup">

      <path id="svgMapKec_Lasusua" d="M 84.4 401.5 L 167.3 417.0 L 212.2 414.1 L 229.2 423.1 L 178.5 448.4 L 109.8 471.5 L 104.4 469.9 L 109.1 478.0 L 105.4 486.3 L 95.8 483.1 L 89.2 469.6 L 70.5 459.6 L 66.5 453.9 L 73.9 455.1 L 54.3 434.6 L 49.6 418.1 L 47.5 404.0 L 84.4 401.5 Z" 
            fill="#ffffff" fill-opacity="0.94" 
            stroke="#5A6B65" stroke-width="1.15" stroke-linejoin="round"
            class="transition-all duration-300 hover:fill-[#d2efe7] hover:stroke-[#0D6E5B] cursor-pointer"
            onclick="window.onNavClick(event, 3, '/portal/peta')"
            data-kec="Lasusua">
        <title>Kecamatan Lasusua (Klik untuk buka di WebGIS)</title>
      </path>

      <path id="svgMapKec_Pakue" d="M 179.7 256.7 L 255.5 296.2 L 241.6 309.7 L 235.2 308.0 L 233.5 323.6 L 210.2 320.4 L 156.3 293.2 L 147.2 300.1 L 137.5 285.1 L 144.9 281.9 L 151.4 264.3 L 163.7 257.9 L 174.1 262.0 L 179.7 256.7 Z" 
            fill="#ffffff" fill-opacity="0.94" 
            stroke="#5A6B65" stroke-width="1.15" stroke-linejoin="round"
            class="transition-all duration-300 hover:fill-[#d2efe7] hover:stroke-[#0D6E5B] cursor-pointer"
            onclick="window.onNavClick(event, 3, '/portal/peta')"
            data-kec="Pakue">
        <title>Kecamatan Pakue (Klik untuk buka di WebGIS)</title>
      </path>

      <path id="svgMapKec_BatuPutih" d="M 160.1 168.0 L 159.4 167.7 L 159.5 167.2 L 160.3 167.6 L 160.1 168.0 Z M 167.1 162.9 L 167.3 162.9 L 167.4 163.1 L 167.2 163.0 L 167.1 162.9 Z M 179.1 145.0 L 178.6 144.8 L 178.6 144.6 L 179.1 144.8 L 179.1 145.0 Z M 173.4 140.7 L 173.1 141.6 L 172.4 141.5 L 172.2 141.2 L 173.4 140.7 Z M 173.6 131.0 L 173.3 130.8 L 173.5 130.5 L 173.8 130.7 L 173.6 131.0 Z M 173.0 130.1 L 172.8 130.0 L 172.8 129.9 L 173.0 130.0 L 173.0 130.1 Z M 173.3 128.8 L 186.7 140.2 L 201.6 141.3 L 198.3 167.5 L 212.5 170.0 L 211.6 177.9 L 221.4 178.0 L 214.4 189.0 L 218.5 191.8 L 270.4 198.9 L 282.7 209.2 L 341.5 232.5 L 415.0 237.6 L 413.9 259.8 L 328.4 248.5 L 225.1 211.4 L 168.9 198.0 L 169.4 183.1 L 161.0 178.5 L 159.8 170.9 L 167.9 163.5 L 173.2 171.1 L 178.8 168.7 L 180.5 156.1 L 189.6 159.7 L 190.8 149.5 L 179.0 150.4 L 182.5 141.4 L 174.5 142.4 L 175.5 131.7 L 173.3 128.8 Z" 
            fill="#ffffff" fill-opacity="0.94" 
            stroke="#5A6B65" stroke-width="1.15" stroke-linejoin="round"
            class="transition-all duration-300 hover:fill-[#d2efe7] hover:stroke-[#0D6E5B] cursor-pointer"
            onclick="window.onNavClick(event, 3, '/portal/peta')"
            data-kec="Batu Putih">
        <title>Kecamatan Batu Putih (Klik untuk buka di WebGIS)</title>
      </path>

      <path id="svgMapKec_RanteAngin" d="M 238.7 440.5 L 248.6 448.4 L 223.5 456.5 L 216.1 466.6 L 205.9 469.5 L 178.8 491.2 L 168.7 490.4 L 162.7 504.5 L 144.7 517.4 L 123.1 498.0 L 141.2 480.5 L 163.5 478.4 L 231.6 439.5 L 238.7 440.5 Z" 
            fill="#ffffff" fill-opacity="0.94" 
            stroke="#5A6B65" stroke-width="1.15" stroke-linejoin="round"
            class="transition-all duration-300 hover:fill-[#d2efe7] hover:stroke-[#0D6E5B] cursor-pointer"
            onclick="window.onNavClick(event, 3, '/portal/peta')"
            data-kec="Rante Angin">
        <title>Kecamatan Rante Angin (Klik untuk buka di WebGIS)</title>
      </path>

      <path id="svgMapKec_Kodeoha" d="M 96.6 329.9 L 101.5 335.1 L 98.5 340.4 L 107.2 345.7 L 225.6 396.6 L 211.6 403.9 L 106.4 382.4 L 64.4 357.7 L 96.6 329.9 Z" 
            fill="#ffffff" fill-opacity="0.94" 
            stroke="#5A6B65" stroke-width="1.15" stroke-linejoin="round"
            class="transition-all duration-300 hover:fill-[#d2efe7] hover:stroke-[#0D6E5B] cursor-pointer"
            onclick="window.onNavClick(event, 3, '/portal/peta')"
            data-kec="Kodeoha">
        <title>Kecamatan Kodeoha (Klik untuk buka di WebGIS)</title>
      </path>

      <path id="svgMapKec_Ngapa" d="M 157.0 294.3 L 210.2 320.4 L 233.5 323.6 L 229.6 326.7 L 233.9 332.8 L 223.1 346.7 L 218.4 347.0 L 219.3 359.9 L 211.1 371.2 L 231.9 384.4 L 226.2 395.3 L 177.4 378.8 L 144.3 361.8 L 142.4 347.8 L 120.8 321.6 L 136.7 303.9 L 153.5 307.1 L 153.7 302.9 L 146.5 300.7 L 157.0 294.3 Z" 
            fill="#ffffff" fill-opacity="0.94" 
            stroke="#5A6B65" stroke-width="1.15" stroke-linejoin="round"
            class="transition-all duration-300 hover:fill-[#d2efe7] hover:stroke-[#0D6E5B] cursor-pointer"
            onclick="window.onNavClick(event, 3, '/portal/peta')"
            data-kec="Ngapa">
        <title>Kecamatan Ngapa (Klik untuk buka di WebGIS)</title>
      </path>

      <path id="svgMapKec_Wawo" d="M 246.8 448.5 L 284.2 473.7 L 295.1 502.8 L 217.6 530.8 L 198.0 550.0 L 185.7 533.5 L 144.7 517.4 L 162.7 504.5 L 168.7 490.4 L 178.8 491.2 L 205.9 469.5 L 216.1 466.6 L 223.5 456.5 L 246.8 448.5 Z" 
            fill="#ffffff" fill-opacity="0.94" 
            stroke="#5A6B65" stroke-width="1.15" stroke-linejoin="round"
            class="transition-all duration-300 hover:fill-[#d2efe7] hover:stroke-[#0D6E5B] cursor-pointer"
            onclick="window.onNavClick(event, 3, '/portal/peta')"
            data-kec="Wawo">
        <title>Kecamatan Wawo (Klik untuk buka di WebGIS)</title>
      </path>

      <path id="svgMapKec_Lambai" d="M 233.8 438.5 L 164.5 477.9 L 141.2 480.5 L 122.9 497.7 L 105.4 486.3 L 109.1 478.0 L 104.4 469.9 L 109.8 471.5 L 178.5 448.4 L 228.9 424.0 L 233.8 438.5 Z" 
            fill="#ffffff" fill-opacity="0.94" 
            stroke="#5A6B65" stroke-width="1.15" stroke-linejoin="round"
            class="transition-all duration-300 hover:fill-[#d2efe7] hover:stroke-[#0D6E5B] cursor-pointer"
            onclick="window.onNavClick(event, 3, '/portal/peta')"
            data-kec="Lambai">
        <title>Kecamatan Lambai (Klik untuk buka di WebGIS)</title>
      </path>

      <path id="svgMapKec_Watunohu" d="M 139.8 283.7 L 140.0 290.3 L 153.5 307.1 L 136.7 303.9 L 121.1 321.7 L 117.3 317.6 L 104.6 319.1 L 103.5 307.5 L 113.8 292.6 L 139.8 283.7 Z" 
            fill="#ffffff" fill-opacity="0.94" 
            stroke="#5A6B65" stroke-width="1.15" stroke-linejoin="round"
            class="transition-all duration-300 hover:fill-[#d2efe7] hover:stroke-[#0D6E5B] cursor-pointer"
            onclick="window.onNavClick(event, 3, '/portal/peta')"
            data-kec="Watunohu">
        <title>Kecamatan Watunohu (Klik untuk buka di WebGIS)</title>
      </path>

      <path id="svgMapKec_PakueTengah" d="M 195.2 220.9 L 256.0 245.1 L 312.2 272.5 L 280.3 273.0 L 274.4 287.4 L 255.5 296.2 L 183.1 257.2 L 170.8 255.9 L 170.3 223.1 L 195.2 220.9 Z" 
            fill="#ffffff" fill-opacity="0.94" 
            stroke="#5A6B65" stroke-width="1.15" stroke-linejoin="round"
            class="transition-all duration-300 hover:fill-[#d2efe7] hover:stroke-[#0D6E5B] cursor-pointer"
            onclick="window.onNavClick(event, 3, '/portal/peta')"
            data-kec="Pakue Tengah">
        <title>Kecamatan Pakue Tengah (Klik untuk buka di WebGIS)</title>
      </path>

      <path id="svgMapKec_PakueUtara" d="M 183.2 199.2 L 308.6 243.5 L 350.7 253.5 L 413.9 259.8 L 410.4 298.6 L 378.3 284.2 L 350.1 284.3 L 322.7 276.8 L 196.1 220.9 L 170.3 223.1 L 160.7 207.5 L 168.9 198.0 L 183.2 199.2 Z" 
            fill="#ffffff" fill-opacity="0.94" 
            stroke="#5A6B65" stroke-width="1.15" stroke-linejoin="round"
            class="transition-all duration-300 hover:fill-[#d2efe7] hover:stroke-[#0D6E5B] cursor-pointer"
            onclick="window.onNavClick(event, 3, '/portal/peta')"
            data-kec="Pakue Utara">
        <title>Kecamatan Pakue Utara (Klik untuk buka di WebGIS)</title>
      </path>

      <path id="svgMapKec_Porehu" d="M 269.7 82.2 L 277.7 81.6 L 280.8 90.7 L 290.3 93.9 L 294.6 101.4 L 323.9 112.0 L 325.6 121.4 L 345.2 137.4 L 365.2 144.6 L 370.7 157.5 L 365.1 178.8 L 380.9 192.9 L 382.7 203.4 L 398.1 210.0 L 401.3 227.8 L 415.0 237.6 L 341.5 232.5 L 282.7 209.2 L 270.4 198.9 L 214.4 189.0 L 222.4 179.4 L 211.2 177.6 L 211.2 169.3 L 198.3 167.5 L 201.6 141.3 L 230.4 143.5 L 236.3 141.3 L 231.7 132.5 L 246.7 134.5 L 268.1 74.5 L 269.7 82.2 Z" 
            fill="#ffffff" fill-opacity="0.94" 
            stroke="#5A6B65" stroke-width="1.15" stroke-linejoin="round"
            class="transition-all duration-300 hover:fill-[#d2efe7] hover:stroke-[#0D6E5B] cursor-pointer"
            onclick="window.onNavClick(event, 3, '/portal/peta')"
            data-kec="Porehu">
        <title>Kecamatan Porehu (Klik untuk buka di WebGIS)</title>
      </path>

      <path id="svgMapKec_Katoi" d="M 64.6 358.2 L 106.4 382.4 L 211.6 403.9 L 212.2 414.1 L 177.8 417.9 L 85.8 401.4 L 47.5 404.0 L 45.0 380.7 L 64.3 367.0 L 64.6 358.2 Z" 
            fill="#ffffff" fill-opacity="0.94" 
            stroke="#5A6B65" stroke-width="1.15" stroke-linejoin="round"
            class="transition-all duration-300 hover:fill-[#d2efe7] hover:stroke-[#0D6E5B] cursor-pointer"
            onclick="window.onNavClick(event, 3, '/portal/peta')"
            data-kec="Katoi">
        <title>Kecamatan Katoi (Klik untuk buka di WebGIS)</title>
      </path>

      <path id="svgMapKec_Tiwu" d="M 116.8 317.6 L 142.4 347.8 L 144.3 361.8 L 98.5 340.4 L 101.5 335.1 L 96.5 329.6 L 103.8 328.0 L 105.8 318.6 L 116.8 317.6 Z" 
            fill="#ffffff" fill-opacity="0.94" 
            stroke="#5A6B65" stroke-width="1.15" stroke-linejoin="round"
            class="transition-all duration-300 hover:fill-[#d2efe7] hover:stroke-[#0D6E5B] cursor-pointer"
            onclick="window.onNavClick(event, 3, '/portal/peta')"
            data-kec="Tiwu">
        <title>Kecamatan Tiwu (Klik untuk buka di WebGIS)</title>
      </path>

      <path id="svgMapKec_Tolala" d="M 180.8 132.8 L 180.6 132.8 L 180.6 132.7 L 180.7 132.7 L 180.8 132.8 Z M 177.1 130.6 L 176.6 130.4 L 176.8 130.1 L 177.2 130.4 L 177.1 130.6 Z M 177.1 128.6 L 176.8 128.6 L 177.4 128.4 L 177.5 128.5 L 177.1 128.6 Z M 174.2 128.1 L 174.2 128.0 L 174.2 127.9 L 174.3 128.1 L 174.2 128.1 Z M 110.6 49.9 L 104.2 52.3 L 102.5 50.2 L 108.8 48.3 L 110.6 49.9 Z M 195.7 37.1 L 216.0 41.8 L 230.7 51.1 L 238.4 69.3 L 252.3 66.8 L 261.6 74.9 L 268.1 74.5 L 246.7 134.5 L 231.7 132.5 L 236.3 141.3 L 230.4 143.5 L 186.7 140.2 L 180.6 136.9 L 173.9 129.6 L 184.3 136.3 L 190.2 110.3 L 182.4 101.4 L 183.4 95.5 L 178.5 96.9 L 179.6 74.6 L 171.8 75.8 L 173.2 85.8 L 161.5 79.2 L 155.8 48.4 L 149.3 70.8 L 142.2 64.6 L 126.2 66.1 L 138.2 79.8 L 125.3 67.0 L 128.3 59.6 L 145.5 53.4 L 152.3 40.0 L 175.8 37.3 L 184.9 30.0 L 195.7 37.1 Z" 
            fill="#ffffff" fill-opacity="0.94" 
            stroke="#5A6B65" stroke-width="1.15" stroke-linejoin="round"
            class="transition-all duration-300 hover:fill-[#d2efe7] hover:stroke-[#0D6E5B] cursor-pointer"
            onclick="window.onNavClick(event, 3, '/portal/peta')"
            data-kec="Tolala">
        <title>Kecamatan Tolala (Klik untuk buka di WebGIS)</title>
      </path>
                            </g>

                            <!-- Nautical Direction Compass (U) -->
                            <g transform="translate(415, 60)" opacity="0.7">
                                <circle cx="0" cy="0" r="14" fill="#ffffff" stroke="#5A6B65" stroke-width="0.8"/>
                                <path d="M 0 -11 L 3.5 0 L 0 11 L -3.5 0 Z" fill="#0D6E5B"/>
                                <path d="M 0 -11 L -3.5 0 L 0 0 Z" fill="#148972"/>
                                <text x="0" y="-14" font-family="'Plus Jakarta Sans', sans-serif" font-size="8" font-weight="800" fill="#0D6E5B" text-anchor="middle">U</text>
                            </g>
                        </svg>

                        <!-- Subtle Map Caption -->
                        <div class="mt-3 flex items-center justify-end text-[11px] text-[#5A6B65] px-2">
                            <span class="font-mono text-[10px] text-[#5A6B65]/70">Podes BPS 2025</span>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

        <!-- SECTION 2: 5 PILAR KEMANDIRIAN DESA MADANI (EDITORIAL NATURE/WATERCOLOR STYLE) -->
    <section id="pilar" class="py-20 bg-[#F7F7F5] border-y border-[#5A6B65]/15 scroll-mt-20 relative overflow-hidden">
        <!-- Parallax Ambient Watercolor Blotches -->
        <div data-parallax-speed="0.12" class="parallax-float absolute -bottom-20 right-0 w-96 h-96 bg-[#0D6E5B]/8 rounded-full blur-3xl pointer-events-none"></div>
        <div data-parallax-speed="-0.12" class="parallax-float absolute -top-20 left-0 w-80 h-80 bg-teal-100/40 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-12 relative z-10">
            <!-- Section Title: Data Utama PODES -->
            <div class="text-center max-w-4xl mx-auto space-y-3">
                <div class="w-8 h-1 bg-[#0D6E5B] rounded-full mx-auto mb-2"></div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#0D6E5B] tracking-tight scroll-anim delay-75">
                    Data Utama Potensi Desa Kabupaten Kolaka Utara Tahun 2025
                </h2>
                <p class="text-[#5A6B65] text-sm sm:text-base leading-relaxed scroll-anim delay-150">
                    Indikator utama Potensi Desa meliputi wilayah administrasi, kependudukan, ekonomi rakyat, layanan dasar, dan elektrifikasi desa.
                </p>
            </div>

            <!-- 5 Primary PODES Data Cards Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-5 pilar-cards-grid">
                <!-- 01: Wilayah Administrasi -->
                <div class="scroll-anim delay-75 h-full">
                    <div class="pilar-card-col h-full flex flex-col">
                        <a href="/portal/peta" onclick="window.onNavClick(event, 3, '/portal/peta')" data-parallax-speed="-0.03" class="parallax-float pilar-card-inner bg-[#FDFDFB] hover:bg-white rounded-3xl p-6 border border-[#5A6B65]/20 hover:border-[#0D6E5B] shadow-[0_4px_20px_rgba(13,110,91,0.04)] hover:shadow-[0_12px_30px_rgba(13,110,91,0.1)] transition-all duration-300 group h-full flex flex-col justify-between relative overflow-hidden cursor-pointer">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-2xl font-black text-[#0D6E5B]/40 group-hover:text-[#0D6E5B] transition-colors">01</span>
                                    <div class="w-11 h-11 rounded-full bg-[#0D6E5B]/10 text-[#0D6E5B] flex items-center justify-center group-hover:bg-[#0D6E5B] group-hover:text-white transition-all duration-300 shadow-2xs">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/><circle cx="12" cy="10" r="2" fill="currentColor"/></svg>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#5A6B65]">Wilayah Administrasi</div>
                                    <h3 class="font-extrabold text-[#0D6E5B] text-xl sm:text-2xl group-hover:text-[#095244] transition mt-1">
                                        {{ number_format((int) ($aggActive['total_desa'] ?? 133), 0, ',', '.') }} Desa/Kel
                                    </h3>
                                    <div class="w-8 h-0.5 bg-[#0D6E5B]/40 group-hover:w-14 transition-all duration-300 my-2.5"></div>
                                    <p class="text-xs text-[#5A6B65] leading-relaxed">
                                        Tersebar di {{ (int) ($aggActive['total_kecamatan'] ?? 15) }} kecamatan resmi di Kabupaten Kolaka Utara.
                                    </p>
                                </div>
                            </div>
                            <div class="pt-4 mt-4 border-t border-[#5A6B65]/10 flex items-center justify-between">
                                <span class="inline-flex items-center text-[10px] font-bold text-[#0D6E5B] bg-[#0D6E5B]/8 px-2.5 py-1 rounded-full">
                                    Cakupan Wilayah
                                </span>
                                <span class="text-[10px] font-semibold text-[#0D6E5B]/70 group-hover:text-[#0D6E5B] flex items-center gap-1 transition">
                                    <span>Detail</span>
                                    <svg class="w-3 h-3 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </span>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- 02: Kependudukan -->
                <div class="scroll-anim delay-150 h-full">
                    <div class="pilar-card-col h-full flex flex-col">
                        <a href="/portal/peta" onclick="window.onNavClick(event, 3, '/portal/peta')" data-parallax-speed="0.03" class="parallax-float pilar-card-inner bg-[#FDFDFB] hover:bg-white rounded-3xl p-6 border border-[#5A6B65]/20 hover:border-[#0D6E5B] shadow-[0_4px_20px_rgba(13,110,91,0.04)] hover:shadow-[0_12px_30px_rgba(13,110,91,0.1)] transition-all duration-300 group h-full flex flex-col justify-between relative overflow-hidden cursor-pointer">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-2xl font-black text-[#0D6E5B]/40 group-hover:text-[#0D6E5B] transition-colors">02</span>
                                    <div class="w-11 h-11 rounded-full bg-[#0D6E5B]/10 text-[#0D6E5B] flex items-center justify-center group-hover:bg-[#0D6E5B] group-hover:text-white transition-all duration-300 shadow-2xs">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#5A6B65]">Jumlah Penduduk</div>
                                    <h3 class="font-extrabold text-[#0D6E5B] text-xl sm:text-2xl group-hover:text-[#095244] transition mt-1">
                                        {{ number_format((int) ($aggActive['total_penduduk'] ?? 0), 0, ',', '.') }} Jiwa
                                    </h3>
                                    <div class="w-8 h-0.5 bg-[#0D6E5B]/40 group-hover:w-14 transition-all duration-300 my-2.5"></div>
                                    <p class="text-xs text-[#5A6B65] leading-relaxed">
                                        Laki-laki {{ number_format((int) ($aggActive['total_penduduk_l'] ?? 0), 0, ',', '.') }} &amp; Perempuan {{ number_format((int) ($aggActive['total_penduduk_p'] ?? 0), 0, ',', '.') }} jiwa (Rasio {{ $aggActive['rasio_jenis_kelamin'] ?? 100 }}).
                                    </p>
                                </div>
                            </div>
                            <div class="pt-4 mt-4 border-t border-[#5A6B65]/10 flex items-center justify-between">
                                <span class="inline-flex items-center text-[10px] font-bold text-[#0D6E5B] bg-[#0D6E5B]/8 px-2.5 py-1 rounded-full">
                                    Demografi PODES
                                </span>
                                <span class="text-[10px] font-semibold text-[#0D6E5B]/70 group-hover:text-[#0D6E5B] flex items-center gap-1 transition">
                                    <span>Detail</span>
                                    <svg class="w-3 h-3 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </span>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- 03: Ekonomi & IMK -->
                <div class="scroll-anim delay-225 h-full">
                    <div class="pilar-card-col h-full flex flex-col">
                        <a href="/portal/peta" onclick="window.onNavClick(event, 3, '/portal/peta')" data-parallax-speed="-0.04" class="parallax-float pilar-card-inner bg-[#FDFDFB] hover:bg-white rounded-3xl p-6 border border-[#5A6B65]/20 hover:border-[#0D6E5B] shadow-[0_4px_20px_rgba(13,110,91,0.04)] hover:shadow-[0_12px_30px_rgba(13,110,91,0.1)] transition-all duration-300 group h-full flex flex-col justify-between relative overflow-hidden cursor-pointer">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-2xl font-black text-[#0D6E5B]/40 group-hover:text-[#0D6E5B] transition-colors">03</span>
                                    <div class="w-11 h-11 rounded-full bg-[#0D6E5B]/10 text-[#0D6E5B] flex items-center justify-center group-hover:bg-[#0D6E5B] group-hover:text-white transition-all duration-300 shadow-2xs">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#5A6B65]">Ekonomi &amp; Industri</div>
                                    <h3 class="font-extrabold text-[#0D6E5B] text-xl sm:text-2xl group-hover:text-[#095244] transition mt-1">
                                        {{ number_format((int) ($aggActive['total_imk'] ?? 0), 0, ',', '.') }} Unit IMK
                                    </h3>
                                    <div class="w-8 h-0.5 bg-[#0D6E5B]/40 group-hover:w-14 transition-all duration-300 my-2.5"></div>
                                    <p class="text-xs text-[#5A6B65] leading-relaxed">
                                        Didukung {{ number_format((int) ($aggActive['total_bumdes'] ?? 0), 0, ',', '.') }} unit usaha BUMDes aktif penggerak ekonomi desa.
                                    </p>
                                </div>
                            </div>
                            <div class="pt-4 mt-4 border-t border-[#5A6B65]/10 flex items-center justify-between">
                                <span class="inline-flex items-center text-[10px] font-bold text-[#0D6E5B] bg-[#0D6E5B]/8 px-2.5 py-1 rounded-full">
                                    Ekonomi Desa
                                </span>
                                <span class="text-[10px] font-semibold text-[#0D6E5B]/70 group-hover:text-[#0D6E5B] flex items-center gap-1 transition">
                                    <span>Detail</span>
                                    <svg class="w-3 h-3 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </span>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- 04: Pendidikan & Kesehatan -->
                <div class="scroll-anim delay-300 h-full">
                    <div class="pilar-card-col h-full flex flex-col">
                        <a href="/portal/peta" onclick="window.onNavClick(event, 3, '/portal/peta')" data-parallax-speed="0.02" class="parallax-float pilar-card-inner bg-[#FDFDFB] hover:bg-white rounded-3xl p-6 border border-[#5A6B65]/20 hover:border-[#0D6E5B] shadow-[0_4px_20px_rgba(13,110,91,0.04)] hover:shadow-[0_12px_30px_rgba(13,110,91,0.1)] transition-all duration-300 group h-full flex flex-col justify-between relative overflow-hidden cursor-pointer">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-2xl font-black text-[#0D6E5B]/40 group-hover:text-[#0D6E5B] transition-colors">04</span>
                                    <div class="w-11 h-11 rounded-full bg-[#0D6E5B]/10 text-[#0D6E5B] flex items-center justify-center group-hover:bg-[#0D6E5B] group-hover:text-white transition-all duration-300 shadow-2xs">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#5A6B65]">Pendidikan &amp; Kesehatan</div>
                                    <h3 class="font-extrabold text-[#0D6E5B] text-xl sm:text-2xl group-hover:text-[#095244] transition mt-1">
                                        {{ number_format((int) ($aggActive['total_sekolah'] ?? 0), 0, ',', '.') }} Sekolah
                                    </h3>
                                    <div class="w-8 h-0.5 bg-[#0D6E5B]/40 group-hover:w-14 transition-all duration-300 my-2.5"></div>
                                    <p class="text-xs text-[#5A6B65] leading-relaxed">
                                        Serta {{ number_format((int) ($aggActive['total_faskes'] ?? 0), 0, ',', '.') }} fasilitas kesehatan aktif di seluruh kecamatan.
                                    </p>
                                </div>
                            </div>
                            <div class="pt-4 mt-4 border-t border-[#5A6B65]/10 flex items-center justify-between">
                                <span class="inline-flex items-center text-[10px] font-bold text-[#0D6E5B] bg-[#0D6E5B]/8 px-2.5 py-1 rounded-full">
                                    Layanan Dasar
                                </span>
                                <span class="text-[10px] font-semibold text-[#0D6E5B]/70 group-hover:text-[#0D6E5B] flex items-center gap-1 transition">
                                    <span>Detail</span>
                                    <svg class="w-3 h-3 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </span>
                            </div>
                        </a>
                    </div>
                </div>

                <!-- 05: Elektrifikasi PLN -->
                <div class="scroll-anim delay-375 h-full">
                    <div class="pilar-card-col h-full flex flex-col">
                        <a href="/portal/peta" onclick="window.onNavClick(event, 3, '/portal/peta')" data-parallax-speed="-0.03" class="parallax-float pilar-card-inner bg-[#FDFDFB] hover:bg-white rounded-3xl p-6 border border-[#5A6B65]/20 hover:border-[#0D6E5B] shadow-[0_4px_20px_rgba(13,110,91,0.04)] hover:shadow-[0_12px_30px_rgba(13,110,91,0.1)] transition-all duration-300 group h-full flex flex-col justify-between relative overflow-hidden cursor-pointer">
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="font-mono text-2xl font-black text-[#0D6E5B]/40 group-hover:text-[#0D6E5B] transition-colors">05</span>
                                    <div class="w-11 h-11 rounded-full bg-[#0D6E5B]/10 text-[#0D6E5B] flex items-center justify-center group-hover:bg-[#0D6E5B] group-hover:text-white transition-all duration-300 shadow-2xs">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                    </div>
                                </div>
                                <div>
                                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#5A6B65]">Elektrifikasi PLN</div>
                                    <h3 class="font-extrabold text-[#0D6E5B] text-xl sm:text-2xl group-hover:text-[#095244] transition mt-1">
                                        {{ number_format((float) ($aggActive['rasio_listrik'] ?? 0), 2, ',', '.') }}%
                                    </h3>
                                    <div class="w-8 h-0.5 bg-[#0D6E5B]/40 group-hover:w-14 transition-all duration-300 my-2.5"></div>
                                    <p class="text-xs text-[#5A6B65] leading-relaxed">
                                        Mencakup {{ number_format((int) ($aggActive['total_pln_kk'] ?? 0), 0, ',', '.') }} keluarga pelanggan listrik PLN.
                                    </p>
                                </div>
                            </div>
                            <div class="pt-4 mt-4 border-t border-[#5A6B65]/10 flex items-center justify-between">
                                <span class="inline-flex items-center text-[10px] font-bold text-[#0D6E5B] bg-[#0D6E5B]/8 px-2.5 py-1 rounded-full">
                                    Infrastruktur Energi
                                </span>
                                <span class="text-[10px] font-semibold text-[#0D6E5B]/70 group-hover:text-[#0D6E5B] flex items-center gap-1 transition">
                                    <span>Detail</span>
                                    <svg class="w-3 h-3 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                                </span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </section>

    <!-- SECTION 3: SOROTAN DESA UNGGULAN KOLAKA UTARA (EDITORIAL NATURE TRAVEL FRAMING) -->
    <section id="potensi" class="py-24 bg-white scroll-mt-20 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-8 space-y-16 sm:space-y-24 relative z-10">
            <!-- Editorial Header -->
            <div class="flex flex-wrap items-end justify-between gap-6 border-b border-slate-200/80 pb-8">
                <div class="space-y-2 max-w-2xl">
                    <div class="w-10 h-1 bg-[#0D6E5B] rounded-full mb-1"></div>
                    <h2 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight font-heading scroll-anim delay-75">
                        Potensi Desa se-Kabupaten Kolaka Utara
                    </h2>
                    <p class="text-slate-500 text-xs sm:text-sm leading-relaxed scroll-anim delay-150">
                        Eksplorasi potensi unggulan desa dengan karakteristik lanskap alam, pantai, dan sentra komoditas unggulan daerah.
                    </p>
                </div>
            </div>

            <!-- Vertical Storytelling with Organic Zig-Zag Flow & Route Trail -->
            <div class="relative">
                <!-- Garis Jalur Rute (Curved SVG Line) Berkelanjutan dari Item 1 hingga 5 (Selatan ke Utara) di Desktop -->
                <svg class="hidden lg:block absolute inset-0 w-full h-full pointer-events-none z-0" 
                     viewBox="0 0 1000 1000" 
                     preserveAspectRatio="none" 
                     fill="none">
                    <!-- Curved Path Berwarna Abu-Abu Tua -->
                    <path d="M 680 95 
                             C 680 195, 320 195, 320 295 
                             C 320 395, 680 395, 680 495 
                             C 680 595, 320 595, 320 695 
                             C 320 795, 680 795, 680 895" 
                          stroke="#475569" 
                          stroke-width="1.75" 
                          stroke-dasharray="5 5" 
                          stroke-linecap="round" 
                          opacity="0.65" />
                    
                    <!-- Titik Merah Kecil (Waypoint Dots pada Jalur SVG) -->
                    <circle cx="680" cy="95" r="4.5" fill="#e11d48" stroke="#ffffff" stroke-width="2" />
                    <circle cx="320" cy="295" r="4.5" fill="#e11d48" stroke="#ffffff" stroke-width="2" />
                    <circle cx="680" cy="495" r="4.5" fill="#e11d48" stroke="#ffffff" stroke-width="2" />
                    <circle cx="320" cy="695" r="4.5" fill="#e11d48" stroke="#ffffff" stroke-width="2" />
                    <circle cx="680" cy="895" r="4.5" fill="#e11d48" stroke="#ffffff" stroke-width="2" />
                </svg>

                <!-- Mobile Vertical Route Line -->
                <div class="lg:hidden absolute left-4 sm:left-6 top-8 bottom-8 w-0.5 border-l-2 border-dashed border-slate-300 pointer-events-none z-0"></div>

                <!-- 5 Baris Storytelling Vertikal Rute Selatan ke Utara (Selang-Seling Zig-Zag) -->
                <div class="relative z-10 space-y-24 sm:space-y-32 lg:space-y-36">

                    <!-- ==========================================
                         BARIS 1 (GANJIL): FOTO KIRI, TEKS KANAN
                         DESA WALASIHO (DANAU BIRU) - SELATAN
                         ========================================== -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-center">
                        <!-- Foto Organik (Feathered Edge Masking) - Kolom Kiri -->
                        <div class="lg:col-span-6 order-1 scroll-anim">
                            <div class="relative flex items-center justify-center">
                                <!-- Ambient Watercolor Glow (Behind Photo) -->
                                <div class="absolute inset-4 bg-emerald-100/40 rounded-full blur-3xl pointer-events-none -z-10"></div>
                                <!-- Organic Masked Photo (No card border/shadow) -->
                                <div class="relative w-full max-w-lg mx-auto aspect-[4/3] overflow-hidden feathered-organic-mask-1 group">
                                    <img src="/images/jadesta/danau_biru_walasiho.jpg" 
                                         alt="Desa Walasiho (Danau Biru)" 
                                         class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 ease-out"
                                         loading="lazy">
                                </div>
                            </div>
                        </div>

                        <!-- Teks Informasi - Kolom Kanan -->
                        <div class="lg:col-span-6 order-2 space-y-4 scroll-anim delay-75 pl-6 lg:pl-0">
                            <!-- Waypoint Dot (Titik Merah Kecil) -->
                            <div class="inline-flex items-center gap-2.5 px-3.5 py-1 rounded-full bg-slate-100/90 border border-slate-200/80 text-slate-700 text-xs font-bold uppercase tracking-wider">
                                <span class="relative flex h-2.5 w-2.5 flex-shrink-0">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-600 ring-2 ring-white"></span>
                                </span>
                                <span>Waypoint 01 • Kec. Wawo</span>
                            </div>

                            <!-- Tipografi & Aksen Watermark Handwriting Dekoratif -->
                            <div class="relative pt-3 sm:pt-5 pb-1">
                                <span class="absolute -top-3 sm:-top-4 left-0 select-none pointer-events-none font-handwriting text-5xl sm:text-6xl lg:text-7xl text-slate-300/35 tracking-wider whitespace-nowrap z-0 -rotate-2">
                                    Kecamatan Wawo
                                </span>
                                <h3 class="relative z-10 font-condensed text-2xl sm:text-3xl lg:text-4xl font-black uppercase tracking-tight text-slate-900 leading-tight">
                                    Desa Walasiho (Danau Biru)
                                </h3>
                            </div>

                            <!-- Deskripsi Desa -->
                            <p class="text-slate-600 text-sm sm:text-base leading-relaxed pt-1">
                                Danau alami air jernih biru toska, tebing karst megah, hutan lindung tropis, dan perkebunan kakao rakyat.
                            </p>

                            <!-- Tombol Link Bergaris Bawah -->
                            <div class="pt-3">
                                <a href="/portal#sectionPeta" 
                                   class="group/link inline-flex items-center gap-2 text-xs sm:text-sm font-black tracking-widest text-[#0D6E5B] uppercase underline underline-offset-8 decoration-2 decoration-[#0D6E5B] hover:text-[#095244] hover:decoration-[#095244] transition-all">
                                    <span>LIHAT DI PETA</span>
                                    <svg class="w-4 h-4 transform group-hover/link:translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- ==========================================
                         BARIS 2 (GENAP): TEKS KIRI, FOTO KANAN
                         KELURAHAN LASUSUA
                         ========================================== -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-center">
                        <!-- Teks Informasi - Kolom Kiri -->
                        <div class="lg:col-span-6 order-2 lg:order-1 space-y-4 scroll-anim pl-6 lg:pl-0">
                            <!-- Waypoint Dot (Titik Merah Kecil) -->
                            <div class="inline-flex items-center gap-2.5 px-3.5 py-1 rounded-full bg-slate-100/90 border border-slate-200/80 text-slate-700 text-xs font-bold uppercase tracking-wider">
                                <span class="relative flex h-2.5 w-2.5 flex-shrink-0">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-600 ring-2 ring-white"></span>
                                </span>
                                <span>Rute 02 • Kec. Lasusua</span>
                            </div>

                            <!-- Tipografi & Aksen Watermark Handwriting Dekoratif -->
                            <div class="relative pt-3 sm:pt-5 pb-1">
                                <span class="absolute -top-3 sm:-top-4 left-0 select-none pointer-events-none font-handwriting text-5xl sm:text-6xl lg:text-7xl text-slate-300/35 tracking-wider whitespace-nowrap z-0 -rotate-2">
                                    Ibukota Kabupaten
                                </span>
                                <h3 class="relative z-10 font-condensed text-2xl sm:text-3xl lg:text-4xl font-black uppercase tracking-tight text-slate-900 leading-tight">
                                    Kelurahan Lasusua
                                </h3>
                            </div>

                            <!-- Status Desa -->
                            <div class="flex items-center gap-3 pt-1 flex-wrap">
                                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-blue-50 border border-blue-200 text-blue-800 text-xs font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                    <span>Ibukota Kabupaten</span>
                                </span>
                            </div>

                            <!-- Deskripsi Desa -->
                            <p class="text-slate-600 text-sm sm:text-base leading-relaxed pt-1">
                                Pusat perkantoran Pemkab, layanan RSUD Djafar Harun, perbankan, sentra kuliner olahan cokelat, dan perdagangan.
                            </p>

                            <!-- Tombol Link Bergaris Bawah -->
                            <div class="pt-3">
                                <a href="/portal#sectionPeta" 
                                   class="group/link inline-flex items-center gap-2 text-xs sm:text-sm font-black tracking-widest text-[#0D6E5B] uppercase underline underline-offset-8 decoration-2 decoration-[#0D6E5B] hover:text-[#095244] hover:decoration-[#095244] transition-all">
                                    <span>LIHAT DI PETA</span>
                                    <svg class="w-4 h-4 transform group-hover/link:translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>
                        </div>

                        <!-- Foto Organik (Feathered Edge Masking) - Kolom Kanan -->
                        <div class="lg:col-span-6 order-1 lg:order-2 scroll-anim delay-75">
                            <div class="relative flex items-center justify-center">
                                <!-- Ambient Watercolor Glow (Behind Photo) -->
                                <div class="absolute inset-4 bg-blue-100/40 rounded-full blur-3xl pointer-events-none -z-10"></div>
                                <!-- Organic Masked Photo (No card border/shadow) -->
                                <div class="relative w-full max-w-lg mx-auto aspect-[4/3] overflow-hidden feathered-organic-mask-2 group">
                                    <img src="/images/jadesta/kelurahan_lasusua.jpg" 
                                         alt="Kelurahan Lasusua" 
                                         class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 ease-out"
                                         loading="lazy">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ==========================================
                         BARIS 3 (GANJIL): FOTO KIRI, TEKS KANAN
                         DESA PITULUA (PANTAI BEROVA)
                         ========================================== -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-center">
                        <!-- Foto Organik (Feathered Edge Masking) - Kolom Kiri -->
                        <div class="lg:col-span-6 order-1 scroll-anim">
                            <div class="relative flex items-center justify-center">
                                <!-- Ambient Watercolor Glow (Behind Photo) -->
                                <div class="absolute inset-4 bg-teal-100/40 rounded-full blur-3xl pointer-events-none -z-10"></div>
                                <!-- Organic Masked Photo (No card border/shadow) -->
                                <div class="relative w-full max-w-lg mx-auto aspect-[4/3] overflow-hidden feathered-organic-mask-3 group">
                                    <img src="/images/jadesta/pantai_berova_pitulua.webp" 
                                         alt="Desa Pitulua (Pantai Berova)" 
                                         class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 ease-out"
                                         loading="lazy">
                                </div>
                            </div>
                        </div>

                        <!-- Teks Informasi - Kolom Kanan -->
                        <div class="lg:col-span-6 order-2 space-y-4 scroll-anim delay-75 pl-6 lg:pl-0">
                            <!-- Waypoint Dot (Titik Merah Kecil) -->
                            <div class="inline-flex items-center gap-2.5 px-3.5 py-1 rounded-full bg-slate-100/90 border border-slate-200/80 text-slate-700 text-xs font-bold uppercase tracking-wider">
                                <span class="relative flex h-2.5 w-2.5 flex-shrink-0">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-600 ring-2 ring-white"></span>
                                </span>
                                <span>Rute 03 • Kec. Lasusua</span>
                            </div>

                            <!-- Tipografi & Aksen Watermark Handwriting Dekoratif -->
                            <div class="relative pt-3 sm:pt-5 pb-1">
                                <span class="absolute -top-3 sm:-top-4 left-0 select-none pointer-events-none font-handwriting text-5xl sm:text-6xl lg:text-7xl text-slate-300/35 tracking-wider whitespace-nowrap z-0 -rotate-2">
                                    Kecamatan Lasusua
                                </span>
                                <h3 class="relative z-10 font-condensed text-2xl sm:text-3xl lg:text-4xl font-black uppercase tracking-tight text-slate-900 leading-tight">
                                    Desa Pitulua (Pantai Berova)
                                </h3>
                            </div>

                            <!-- Status Desa -->
                            <div class="flex items-center gap-3 pt-1 flex-wrap">
                                <span class="inline-flex items-center gap-1.5 px-3 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    <span>Desa Mandiri</span>
                                </span>
                            </div>

                            <!-- Deskripsi Desa -->
                            <p class="text-slate-600 text-sm sm:text-base leading-relaxed pt-1">
                                Sentra Wisata Bahari Pantai Berova, BUMDes pengelola tiket &amp; kios kuliner, perikanan tangkap, dan perkebunan kakao.
                            </p>

                            <!-- Tombol Link Bergaris Bawah -->
                            <div class="pt-3">
                                <a href="/portal#sectionPeta" 
                                   class="group/link inline-flex items-center gap-2 text-xs sm:text-sm font-black tracking-widest text-[#0D6E5B] uppercase underline underline-offset-8 decoration-2 decoration-[#0D6E5B] hover:text-[#095244] hover:decoration-[#095244] transition-all">
                                    <span>LIHAT DI PETA</span>
                                    <svg class="w-4 h-4 transform group-hover/link:translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- ==========================================
                         BARIS 4 (GENAP): TEKS KIRI, FOTO KANAN
                         KELURAHAN MALA-MALA (AYAM TIUP-TIUP) - KODEOHA
                         ========================================== -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-center">
                        <!-- Teks Informasi - Kolom Kiri -->
                        <div class="lg:col-span-6 order-2 lg:order-1 space-y-4 scroll-anim pl-6 lg:pl-0">
                            <!-- Waypoint Dot (Titik Merah Kecil) -->
                            <div class="inline-flex items-center gap-2.5 px-3.5 py-1 rounded-full bg-slate-100/90 border border-slate-200/80 text-slate-700 text-xs font-bold uppercase tracking-wider">
                                <span class="relative flex h-2.5 w-2.5 flex-shrink-0">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-600 ring-2 ring-white"></span>
                                </span>
                                <span>Rute 04 • Kec. Kodeoha</span>
                            </div>

                            <!-- Tipografi & Aksen Watermark Handwriting Dekoratif -->
                            <div class="relative pt-3 sm:pt-5 pb-1">
                                <span class="absolute -top-3 sm:-top-4 left-0 select-none pointer-events-none font-handwriting text-5xl sm:text-6xl lg:text-7xl text-slate-300/35 tracking-wider whitespace-nowrap z-0 -rotate-2">
                                    Kecamatan Kodeoha
                                </span>
                                <h3 class="relative z-10 font-condensed text-2xl sm:text-3xl lg:text-4xl font-black uppercase tracking-tight text-slate-900 leading-tight">
                                    Kelurahan Mala-Mala (Ayam Tiup-Tiup)
                                </h3>
                            </div>

                            <!-- Deskripsi Desa -->
                            <p class="text-slate-600 text-sm sm:text-base leading-relaxed pt-1">
                                Destinasi kuliner populer Ayam Bakar Tiup-Tiup (RM Rauk Bambu) di jalur lintas Trans-Sulawesi, sentra perkebunan kakao, dan pesisir Teluk Bone.
                            </p>

                            <!-- Tombol Link Bergaris Bawah -->
                            <div class="pt-3">
                                <a href="/portal#sectionPeta" 
                                   class="group/link inline-flex items-center gap-2 text-xs sm:text-sm font-black tracking-widest text-[#0D6E5B] uppercase underline underline-offset-8 decoration-2 decoration-[#0D6E5B] hover:text-[#095244] hover:decoration-[#095244] transition-all">
                                    <span>LIHAT DI PETA</span>
                                    <svg class="w-4 h-4 transform group-hover/link:translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>
                        </div>

                        <!-- Foto Organik (Feathered Edge Masking) - Kolom Kanan -->
                        <div class="lg:col-span-6 order-1 lg:order-2 scroll-anim delay-75">
                            <div class="relative flex items-center justify-center">
                                <!-- Ambient Watercolor Glow (Behind Photo) -->
                                <div class="absolute inset-4 bg-amber-100/40 rounded-full blur-3xl pointer-events-none -z-10"></div>
                                <!-- Organic Masked Photo (No card border/shadow) -->
                                <div class="relative w-full max-w-lg mx-auto aspect-[4/3] overflow-hidden feathered-organic-mask-4 group">
                                    <img src="/images/jadesta/ayam_tiup_kodeoha.jpg" 
                                         alt="Kelurahan Mala-Mala (Ayam Tiup-Tiup)" 
                                         class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 ease-out"
                                         loading="lazy">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ==========================================
                         BARIS 5 (GANJIL): FOTO KIRI, TEKS KANAN
                         DESA TINUNA (AIR TERJUN PELANGI) - POREHU (UTARA)
                         ========================================== -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-center">
                        <!-- Foto Organik (Feathered Edge Masking) - Kolom Kiri -->
                        <div class="lg:col-span-6 order-1 scroll-anim">
                            <div class="relative flex items-center justify-center">
                                <!-- Ambient Watercolor Glow (Behind Photo) -->
                                <div class="absolute inset-4 bg-cyan-100/40 rounded-full blur-3xl pointer-events-none -z-10"></div>
                                <!-- Organic Masked Photo (No card border/shadow) -->
                                <div class="relative w-full max-w-lg mx-auto aspect-[4/3] overflow-hidden feathered-organic-mask-1 group">
                                    <img src="/images/jadesta/air_terjun_pelangi_porehu.jpg" 
                                         alt="Desa Tinuna (Air Terjun Pelangi)" 
                                         class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 ease-out"
                                         loading="lazy">
                                </div>
                            </div>
                        </div>

                        <!-- Teks Informasi - Kolom Kanan -->
                        <div class="lg:col-span-6 order-2 space-y-4 scroll-anim delay-75 pl-6 lg:pl-0">
                            <!-- Waypoint Dot (Titik Merah Kecil) -->
                            <div class="inline-flex items-center gap-2.5 px-3.5 py-1 rounded-full bg-slate-100/90 border border-slate-200/80 text-slate-700 text-xs font-bold uppercase tracking-wider">
                                <span class="relative flex h-2.5 w-2.5 flex-shrink-0">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-rose-600 ring-2 ring-white"></span>
                                </span>
                                <span>Rute 05 • Kec. Porehu</span>
                            </div>

                            <!-- Tipografi & Aksen Watermark Handwriting Dekoratif -->
                            <div class="relative pt-3 sm:pt-5 pb-1">
                                <span class="absolute -top-3 sm:-top-4 left-0 select-none pointer-events-none font-handwriting text-5xl sm:text-6xl lg:text-7xl text-slate-300/35 tracking-wider whitespace-nowrap z-0 -rotate-2">
                                    Kecamatan Porehu
                                </span>
                                <h3 class="relative z-10 font-condensed text-2xl sm:text-3xl lg:text-4xl font-black uppercase tracking-tight text-slate-900 leading-tight">
                                    Desa Tinuna (Air Terjun Pelangi)
                                </h3>
                            </div>

                            <!-- Deskripsi Desa -->
                            <p class="text-slate-600 text-sm sm:text-base leading-relaxed pt-1">
                                Pesona Air Terjun Pelangi (Air Terjun Tinuna) bertingkat di tengah hutan tropis asri, ekowisata pegunungan, dan sentra cengkeh-kakao.
                            </p>

                            <!-- Tombol Link Bergaris Bawah -->
                            <div class="pt-3">
                                <a href="/portal#sectionPeta" 
                                   class="group/link inline-flex items-center gap-2 text-xs sm:text-sm font-black tracking-widest text-[#0D6E5B] uppercase underline underline-offset-8 decoration-2 decoration-[#0D6E5B] hover:text-[#095244] hover:decoration-[#095244] transition-all">
                                    <span>LIHAT DI PETA</span>
                                    <svg class="w-4 h-4 transform group-hover/link:translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
<!-- SECTION 5: GATEWAY CALL-TO-ACTION (AKSES KE WEB UTAMA DESA MADANI) -->
    <section class="py-16 bg-gradient-to-b from-white via-[#eef3f8] to-[#dbe6f0] text-slate-900 relative overflow-hidden">
        <!-- Parallax Ambient Blobs -->
        <div data-parallax-speed="0.2" class="parallax-float absolute -top-24 -left-24 w-96 h-96 bg-white/60 rounded-full blur-3xl pointer-events-none"></div>
        <div data-parallax-speed="-0.16" class="parallax-float absolute -bottom-24 -right-24 w-96 h-96 bg-sky-200/35 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-8 relative z-10 text-center space-y-6">
            <h2 class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tight max-w-3xl mx-auto leading-tight font-heading scroll-anim delay-75">
                Siap Menjelajahi Seluruh Potensi Desa Madani Kolaka Utara?
            </h2>

            <p class="text-slate-600 text-sm sm:text-base max-w-2xl mx-auto leading-relaxed scroll-anim delay-150">
                Kunjungi Web Utama untuk melihat Peta Interaktif WebGIS 15 Kecamatan, analisis 5 dimensi karakteristik kemandirian desa (Diagram Radar), statistik Podes BPS 2024–2025, dan kelola master data desa.
            </p>

            <div class="flex items-center justify-center gap-4 flex-wrap pt-4 scroll-anim delay-225">
                <a href="/portal/peta" onclick="window.onNavClick(event, 3, '/portal/peta')" class="px-8 py-3.5 rounded-full bg-[#15803d] hover:bg-[#166534] text-white font-black text-sm shadow-xl transition transform hover:-translate-y-1 flex items-center gap-2.5">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    <span>Portal Data</span>
                </a>
            </div>
        </div>
    </section>

        </section>

        <!-- ========================================================================= -->
        <!-- HALAMAN 2: RINGKASAN & EKSPLORASI 133 DESA (TWO-STAGE EXPLORATION) -->
        <!-- ========================================================================= -->

        <!-- ========================================================================= -->
        <!-- HALAMAN 3: PETA TEMATIK INTERAKTIF (LEAFLET 15 KECAMATAN + 6 LAPISAN DATA)-->
        <!-- ========================================================================= -->
        <section id="portalPage3" class="portal-page {{ $curPage === 3 ? 'active' : '' }} w-full pt-4 sm:pt-6 pb-12">
            <div class="max-w-[1720px] mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

                <!-- TOP BAR GAYA DATA DESA PRESISI: TAB PETA | ANALISIS + TOGGLE PETA & ANALISIS -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <div class="flex-1 grid grid-cols-2 bg-white rounded-2xl p-1.5 border border-[#DCE3DD] shadow-xs">
                        <button type="button" id="presisiModeBtn-peta" onclick="window.setPresisiViewMode('peta')" class="py-2.5 px-4 rounded-xl bg-[#3B4D3B] text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition cursor-pointer shadow-xs">
                            <i class="bi bi-map-fill"></i>
                            <span>Peta</span>
                        </button>
                        <button type="button" id="presisiModeBtn-analisis" onclick="window.setPresisiViewMode('analisis')" class="py-2.5 px-4 rounded-xl text-slate-600 hover:text-[#1D241E] hover:bg-slate-50 font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition cursor-pointer">
                            <i class="bi bi-bar-chart-line-fill"></i>
                            <span>Analisis</span>
                        </button>
                    </div>

                    <label for="presisiSplitToggle" class="bg-white rounded-2xl px-4 py-2.5 border border-[#DCE3DD] shadow-xs flex items-center justify-between sm:justify-center gap-3 cursor-pointer shrink-0 select-none">
                        <span class="text-xs font-bold text-slate-700">Peta &amp; Analisis</span>
                        <span class="relative inline-flex items-center">
                            <input type="checkbox" id="presisiSplitToggle" onchange="window.togglePresisiSplitMode(this.checked)" class="sr-only peer">
                            <span class="w-10 h-5 bg-slate-200 rounded-full peer peer-checked:bg-[#3B4D3B] transition-colors after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:after:translate-x-5 shadow-inner"></span>
                        </span>
                    </label>
                </div>

                <!-- MAIN WORKSPACE: LEFT FILTER SIDEBAR (3 COLS) + RIGHT INTERACTIVE MAP (9 COLS) -->
                <div id="presisiMainWorkspaceGrid" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">

                    <!-- LEFT FILTER SIDEBAR (GAYA DESA PRESISI) -->
                    <aside class="lg:col-span-3 flex flex-col gap-4">
                        <div class="bg-white rounded-3xl p-5 border border-[#DCE3DD] shadow-xs space-y-4">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <div>
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#3B4D3B] block">Filter Wilayah</span>
                                    <h3 id="presisiScopeBadge" class="text-sm font-black text-[#1D241E]">Kabupaten Kolaka Utara</h3>
                                </div>
                                <button type="button" onclick="window.PresisiEngine && window.PresisiEngine.resetFilter()" class="text-[11px] font-bold text-[#3B4D3B] hover:underline cursor-pointer">Reset</button>
                            </div>

                            <div class="space-y-3 text-xs">
                                <div>
                                    <label class="block font-bold text-slate-600 mb-1">Kabupaten/Kota</label>
                                    <select disabled class="w-full px-3 py-2.5 rounded-xl border border-slate-200 bg-slate-50 font-semibold text-slate-700 cursor-not-allowed">
                                        <option selected>Kabupaten Kolaka Utara</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="presisiSelectKecamatan" class="block font-bold text-slate-600 mb-1">Kecamatan</label>
                                    <select id="presisiSelectKecamatan" onchange="window.PresisiEngine && window.PresisiEngine.onKecamatanChange(this.value)" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3B4D3B]/20 focus:border-[#3B4D3B] cursor-pointer">
                                        <option value="ALL">Semua {{ $liveKecamatanCount }} Kecamatan</option>
                                        @foreach($liveKecamatanPayload as $kFilter)
                                            <option value="{{ $kFilter['nama'] }}">{{ $kFilter['nama'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="presisiSelectDesa" class="block font-bold text-slate-600 mb-1">Desa / Kelurahan</label>
                                    <select id="presisiSelectDesa" onchange="window.PresisiEngine && window.PresisiEngine.onDesaChange(this.value)" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#3B4D3B]/20 focus:border-[#3B4D3B] cursor-pointer">
                                        <option value="ALL">Semua Desa</option>
                                    </select>
                                </div>
                            </div>

                            <!-- TINGKAT ADMINISTRATIF -->
                            <div class="pt-1 space-y-2">
                                <span class="block text-xs font-bold text-slate-600">Tingkat Administratif</span>
                                <div class="grid grid-cols-3 gap-1.5 text-[11px] font-bold">
                                    <button type="button" id="btnAdminLevelKab" onclick="window.PresisiEngine && window.PresisiEngine.setAdminLevel('kabupaten')" class="py-2 px-2 rounded-xl bg-[#3B4D3B] text-white transition cursor-pointer">Kabupaten</button>
                                    <button type="button" id="btnAdminLevelKec" onclick="window.PresisiEngine && window.PresisiEngine.setAdminLevel('kecamatan')" class="py-2 px-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 transition cursor-pointer">Kecamatan</button>
                                    <button type="button" id="btnAdminLevelDesa" onclick="window.PresisiEngine && window.PresisiEngine.setAdminLevel('desa')" class="py-2 px-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 transition cursor-pointer">Desa</button>
                                </div>
                            </div>
                        </div>

                        <!-- RINGKASAN EKSEKUTIF (GAYA DATA DESA PRESISI + JUMLAH UMKM) -->
                        <div class="bg-white rounded-3xl p-5 border border-[#DCE3DD] shadow-xs space-y-3">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-slate-600">Ringkasan Eksekutif</span>
                                    <span id="presisiAnalisisTitle" class="text-[11px] font-extrabold text-[#3B4D3B] truncate max-w-[150px]">Kabupaten Kolaka Utara</span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-0.5">Tahun Pengambilan: 2025</p>
                            </div>
                            <div class="space-y-2 text-xs">
                                <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white">
                                    <span class="text-slate-600 font-medium">Dusun</span>
                                    <span class="font-extrabold text-slate-900 tabular-nums">: <span id="execDusunVal">439</span></span>
                                </div>
                                <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white">
                                    <span class="text-slate-600 font-medium">Jumlah Keluarga</span>
                                    <span class="font-extrabold text-slate-900 tabular-nums">: <span id="execKeluargaVal">38.077 keluarga</span></span>
                                </div>
                                <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white">
                                    <span class="text-slate-600 font-medium">Jumlah Penduduk</span>
                                    <span class="font-extrabold text-slate-900 tabular-nums">: <span id="execPendudukVal">142.692 jiwa</span></span>
                                </div>
                                <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white">
                                    <span class="text-slate-600 font-medium">Kepadatan Penduduk</span>
                                    <span class="font-extrabold text-slate-900 tabular-nums">: <span id="execKepadatanVal">48,8 jiwa/km²</span></span>
                                </div>
                                <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white">
                                    <span class="text-slate-600 font-medium">Luas Wilayah</span>
                                    <span class="font-extrabold text-slate-900 tabular-nums">: <span id="execLuasVal">2.924,5 km²</span></span>
                                </div>
                            </div>
                        </div>
                    </aside>

                    <!-- RIGHT MAP CANVAS (9 COLS, BERSIH PENUH GAYA DATA DESA PRESISI) -->
                    <div class="lg:col-span-9 flex flex-col">
                        <div class="flex-1 bg-white rounded-3xl p-2.5 sm:p-3 border border-[#DCE3DD] shadow-xs relative overflow-hidden">
                            <div class="w-full h-full min-h-[580px] lg:min-h-[640px] rounded-2xl overflow-hidden relative">
                                <div id="mapPresisi" class="w-full h-full min-h-[580px] lg:min-h-[640px]"></div>

                                <div class="absolute top-3.5 left-3.5 z-[500] bg-white/95 backdrop-blur-md px-3.5 py-2 rounded-xl shadow-md border border-slate-200/80 text-xs flex items-center gap-2">
                                    <i class="bi bi-layers-fill text-[#3B4D3B]"></i>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-400 uppercase block leading-none">Unit Analisis</span>
                                        <span id="presisiMapMetricIndicator" class="font-extrabold text-slate-800">Kepadatan Penduduk</span>
                                    </div>
                                </div>

                                <div id="presisiDensityLegend" class="absolute bottom-3.5 left-3.5 z-[500] bg-white/95 backdrop-blur-md px-3 py-2.5 rounded-xl shadow-md border border-slate-200/80 text-[11px] text-slate-700 pointer-events-auto">
                                    <div class="font-extrabold text-slate-800 text-[10px] uppercase tracking-wider mb-1.5">Kepadatan (Jiwa/km²)</div>
                                    <div class="space-y-1">
                                        <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-xs shrink-0 border border-black/10" style="background:#064e3b"></span><span>≥ 300 (Sangat Padat)</span></div>
                                        <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-xs shrink-0 border border-black/10" style="background:#047857"></span><span>150 – 299 (Padat)</span></div>
                                        <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-xs shrink-0 border border-black/10" style="background:#10b981"></span><span>75 – 149 (Cukup Padat)</span></div>
                                        <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-xs shrink-0 border border-black/10" style="background:#34d399"></span><span>35 – 74 (Sedang)</span></div>
                                        <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-xs shrink-0 border border-black/10" style="background:#6ee7b7"></span><span>15 – 34 (Rendah)</span></div>
                                        <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-xs shrink-0 border border-black/10" style="background:#d1fae5"></span><span>&lt; 15 (Sangat Rendah)</span></div>
                                    </div>
                                </div>

                                <div id="presisiDensityHoverTooltip" class="hidden absolute z-[650] pointer-events-none bg-white/95 backdrop-blur-md rounded-xl shadow-xl border border-slate-200/90 px-3.5 py-2.5 text-xs text-slate-800 min-w-[205px] max-w-[250px] transition-opacity duration-75"></div>

                                <button type="button" onclick="window.PresisiEngine.resetMapView()" class="absolute top-3.5 right-3.5 z-[500] w-9 h-9 rounded-xl bg-white/95 hover:bg-white shadow-md border border-slate-200/80 text-slate-700 flex items-center justify-center transition cursor-pointer" title="Reset Sudut Peta">
                                    <i class="bi bi-compass text-base"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========================================================================= -->
                <!-- PUSAT ANALISIS & INTELIJEN WILAYAH (OTOMASI & GRAFIK INTERAKTIF DUA ARAH) -->
                <!-- ========================================================================= -->
                <div id="presisiAutomatedAnalysisSection" class="hidden bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-sm space-y-5">
                    <!-- Top Bar: Clean Title & Reset Scope -->
                    <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-100">
                        <h3 id="autoAnalysisSectionTitle" class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                            Analisis Komparatif Desa
                        </h3>
                        <button type="button" 
                                id="btnResetDesaScope" 
                                onclick="window.PresisiEngine.resetDesaSelection()" 
                                class="hidden px-3.5 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                            <i class="bi bi-arrow-counterclockwise"></i>
                            <span>Tinjau Semua Desa</span>
                        </button>
                    </div>

                    <!-- 1 COMPACT BAR: 3 DROPDOWN SEJAJAR (TOPIK -> SUB-TABEL -> RINCIAN) -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 bg-slate-50/80 p-3.5 sm:p-4 rounded-2xl border border-slate-200/80">
                        <div>
                            <label for="portalPodesModuleSelect" class="text-[10px] font-extrabold text-slate-500 uppercase tracking-wider block mb-1">
                                1. Topik Data PODES
                            </label>
                            <select id="portalPodesModuleSelect" 
                                    onchange="window.PresisiEngine.onModuleChange(this.value)" 
                                    class="w-full text-xs font-bold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2 focus:ring-2 focus:ring-[#3B4D3B]/20 focus:border-[#3B4D3B] cursor-pointer">
                            </select>
                        </div>

                        <div>
                            <label for="portalPodesSheetSelect" class="text-[10px] font-extrabold text-slate-500 uppercase tracking-wider block mb-1">
                                2. Tabel Data (<span id="portalSheetCountBadge" class="text-emerald-700">0</span>)
                            </label>
                            <select id="portalPodesSheetSelect" 
                                    onchange="window.PresisiEngine.selectAnalysisSheet(document.getElementById('portalPodesModuleSelect').value, this.value)" 
                                    class="w-full text-xs font-bold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2 focus:ring-2 focus:ring-[#3B4D3B]/20 focus:border-[#3B4D3B] cursor-pointer">
                            </select>
                            <div id="portalPodesSheetPillsContainer" class="hidden"></div>
                        </div>

                        <div id="portalPodesSubColWrap">
                            <label for="portalPodesSubColSelect" class="text-[10px] font-extrabold text-slate-500 uppercase tracking-wider block mb-1">
                                3. Rincian Indikator (<span id="portalSubColCountBadge" class="text-emerald-700">0</span>)
                            </label>
                            <select id="portalPodesSubColSelect" 
                                    onchange="window.PresisiEngine.selectAnalysisSubColumn(this.value)" 
                                    class="w-full text-xs font-bold text-slate-800 bg-white border border-slate-300 rounded-xl px-3 py-2 focus:ring-2 focus:ring-[#3B4D3B]/20 focus:border-[#3B4D3B] cursor-pointer">
                            </select>
                        </div>
                    </div>

                    <!-- 4 CLEAN KPI METRIC CARDS -->
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="bg-slate-50/90 rounded-2xl p-4 border border-slate-200/80">
                            <span id="autoKpiLabel1" class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Total Capaian</span>
                            <div class="flex items-baseline gap-1.5 mt-1">
                                <span id="autoKpiVal1" class="text-2xl font-black text-slate-900 tabular-nums">0</span>
                                <span id="autoKpiUnit1" class="text-xs font-semibold text-slate-500 truncate">Unit</span>
                            </div>
                            <span id="autoKpiSub1" class="text-[11px] text-emerald-800 font-medium mt-0.5 block truncate">-</span>
                        </div>

                        <div class="bg-slate-50/90 rounded-2xl p-4 border border-slate-200/80">
                            <span id="autoKpiLabel2" class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Rata-Rata / Desa</span>
                            <div class="flex items-baseline gap-1.5 mt-1">
                                <span id="autoKpiVal2" class="text-2xl font-black text-slate-900 tabular-nums">0</span>
                                <span id="autoKpiUnit2" class="text-xs font-semibold text-slate-500 truncate">Unit</span>
                            </div>
                            <span id="autoKpiSub2" class="text-[11px] text-slate-500 font-medium mt-0.5 block truncate">-</span>
                        </div>

                        <div class="bg-slate-50/90 rounded-2xl p-4 border border-slate-200/80">
                            <span id="autoKpiLabel3" class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Tertinggi</span>
                            <div class="flex items-baseline gap-1.5 mt-1">
                                <span id="autoKpiVal3" class="text-2xl font-black text-emerald-700 tabular-nums">-</span>
                                <span id="autoKpiUnit3" class="text-xs font-semibold text-slate-500 truncate">-</span>
                            </div>
                            <span id="autoKpiSub3" class="text-[11px] text-emerald-700 font-bold mt-0.5 block truncate">-</span>
                        </div>

                        <div class="bg-slate-50/90 rounded-2xl p-4 border border-slate-200/80">
                            <span id="autoKpiLabel4" class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Terendah</span>
                            <div class="flex items-baseline gap-1.5 mt-1">
                                <span id="autoKpiVal4" class="text-2xl font-black text-amber-600 tabular-nums">-</span>
                                <span id="autoKpiUnit4" class="text-xs font-semibold text-slate-500 truncate">-</span>
                            </div>
                            <span id="autoKpiSub4" class="text-[11px] text-slate-600 font-medium mt-0.5 block truncate">-</span>
                        </div>
                    </div>

                    <!-- MAIN 2-COLUMN BALANCED DASHBOARD: CHART (8 COLS) + DAFTAR DESA & INSIGHT (4 COLS) -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                        <!-- Left (8 Cols): Unified Chart Card with Bar / Donut Switcher -->
                        <div class="lg:col-span-8 bg-slate-50/60 rounded-2xl p-5 border border-slate-200/90 flex flex-col justify-between">
                            <div class="flex items-center justify-between pb-3 border-b border-slate-200/70 mb-3 flex-wrap gap-2">
                                <h4 id="autoChartBarTitle" class="text-sm font-extrabold text-slate-800">
                                    Perbandingan Capaian Antar-Desa
                                </h4>
                                <div class="inline-flex rounded-xl bg-white p-1 border border-slate-200 text-[11px] font-bold">
                                    <button type="button" id="btnChartModeBar" onclick="window.switchAnalisisChartTab('bar')" class="px-3 py-1 rounded-lg bg-[#3B4D3B] text-white transition cursor-pointer">Batang</button>
                                    <button type="button" id="btnChartModeDonut" onclick="window.switchAnalisisChartTab('donut')" class="px-3 py-1 rounded-lg text-slate-600 hover:text-slate-900 transition cursor-pointer">Proporsi</button>
                                </div>
                            </div>

                            <div id="analisisChartBarPane" class="space-y-3">
                                <div class="relative w-full h-[330px] sm:h-[370px]">
                                    <canvas id="autoAnalysisBarCanvas"></canvas>
                                </div>
                                <div class="flex items-center justify-between pt-2 border-t border-slate-200/70 text-[11px] text-slate-500">
                                    <div class="flex items-center gap-3">
                                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-md bg-[#3B4D3B]"></span><span>Desa Terpilih</span></span>
                                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-md bg-emerald-200"></span><span>Desa Lainnya</span></span>
                                    </div>
                                    <span id="autoChartFootnote" class="italic">Sumber: PODES BPS 2025</span>
                                </div>
                            </div>

                            <div id="analisisChartDonutPane" class="hidden space-y-3">
                                <h4 id="autoChartDonutTitle" class="text-xs font-bold text-slate-500 uppercase tracking-wider">Porsi Kontribusi Wilayah</h4>
                                <div class="relative w-full h-[260px] flex items-center justify-center">
                                    <canvas id="autoAnalysisDonutCanvas"></canvas>
                                </div>
                                <div id="autoChartDonutLegend" class="text-[11px] text-slate-600 grid grid-cols-1 sm:grid-cols-2 gap-1.5 pt-2 border-t border-slate-200/70"></div>
                            </div>
                        </div>

                        <!-- Right (4 Cols): Daftar Desa & Ringkasan Insight -->
                        <!-- Right (4 Cols): Daftar Desa (Sejajar Penuh dengan Grafik) -->
                        <div class="lg:col-span-4 flex flex-col">
                            <div class="bg-slate-50/70 rounded-2xl p-4 sm:p-5 border border-slate-200/90 flex-1 h-full flex flex-col space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <h4 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Daftar Desa</h4>
                                    <span id="badgeJumlahDesaWilayah" class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200/80">133 Wilayah</span>
                                </div>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    </span>
                                    <input type="text" id="presisiVillageSearchInput" oninput="window.PresisiEngine.onVillageSearch(this.value)" placeholder="Cari desa..." class="w-full pl-9 pr-8 py-1.5 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                                    <button type="button" id="presisiVillageSearchClear" onclick="window.PresisiEngine.clearVillageSearch()" class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-700 hidden cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                                <div id="presisiQuickVillageList" class="space-y-2 max-h-[380px] overflow-y-auto pr-1 text-xs scrollbar-thin scrollbar-thumb-slate-200 flex-1"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Selected Village Mini Detail Bar (Only shown when a specific village is selected) -->
                    <div id="autoAnalysisDesaDetailBar" class="hidden p-4 rounded-2xl bg-gradient-to-r from-emerald-50 via-teal-50 to-slate-50 border border-emerald-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#3B4D3B] text-white flex items-center justify-center text-lg shrink-0 shadow-xs">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span id="autoDesaBarName" class="font-black text-sm text-slate-900">Desa Watumotaha</span>
                                    <span id="autoDesaBarStatus" class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-200 text-emerald-900">DESA</span>
                                </div>
                                <div class="text-[11px] text-slate-500 mt-0.5 flex items-center gap-2 flex-wrap">
                                    <span id="autoDesaBarPop">350 Jiwa</span>
                                    <span>•</span>
                                    <span id="autoDesaBarKomoditas">Kakao</span>
                                    <span>•</span>
                                    <span id="autoDesaBarKades">Kepala Desa Aktif</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="window.PresisiEngine.zoomToSelectedVillage()" class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-slate-700 font-bold border border-slate-200 transition shadow-2xs flex items-center gap-1.5 cursor-pointer">
                                <i class="bi bi-crosshair"></i>
                                <span>Fokus di Peta</span>
                            </button>
                            <a href="#presisiSection3DetailTable" class="px-3.5 py-1.5 rounded-xl bg-[#3B4D3B] hover:bg-[#566B53] text-white font-bold transition shadow-2xs flex items-center gap-1.5 cursor-pointer">
                                <span>Lihat Seluruh Tabel</span>
                                <i class="bi bi-arrow-down"></i>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- SECTION 3: TABEL RINCIAN DATA LENGKAP SESUAI SHEET AKTIF -->
                <div id="presisiSection3DetailTable" class="hidden bg-white rounded-3xl p-5 sm:p-7 border border-slate-200/90 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="w-7 h-7 rounded-lg bg-[#3B4D3B] text-white flex items-center justify-center text-xs shrink-0">
                                    <i class="bi bi-table"></i>
                                </span>
                                <h4 id="presisiDetailTableTitle" class="text-sm font-extrabold text-slate-900">
                                    Tabel Rincian Data Lengkap
                                </h4>
                                <span id="presisiDetailTableCount" class="text-[10px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200/80">
                                    0 Baris
                                </span>
                            </div>

                            <div class="flex items-center gap-2 flex-wrap">
                                <div class="relative w-full sm:w-60">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                    </span>
                                    <input type="text" id="presisiDetailTableSearch" oninput="window.PresisiEngine.renderDetailSheetTable()" placeholder="Filter baris tabel..." class="w-full pl-9 pr-3 py-1.5 text-xs bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3B4D3B]/20 focus:border-[#3B4D3B]">
                                </div>
                                <button type="button" onclick="window.PresisiEngine.exportDetailTableCsv()" class="px-3.5 py-1.5 rounded-xl bg-white hover:bg-slate-100 text-[#3B4D3B] border border-slate-300 text-xs font-bold transition flex items-center gap-1.5 cursor-pointer shrink-0">
                                    <i class="bi bi-download"></i>
                                    <span>CSV</span>
                                </button>
                            </div>
                        </div>

                        <div class="overflow-x-auto overflow-y-auto max-h-[420px] rounded-2xl border border-slate-200 bg-white shadow-2xs">
                            <table class="w-full text-left border-collapse">
                                <thead id="presisiDetailThead" class="sticky top-0 z-10 bg-slate-100 text-slate-700 text-[11px] font-extrabold uppercase tracking-wider">
                                    <tr>
                                        <th class="px-3 py-2.5 border-b border-slate-200">No</th>
                                        <th class="px-3 py-2.5 border-b border-slate-200">Wilayah / Kategori</th>
                                    </tr>
                                </thead>
                                <tbody id="presisiDetailTbody" class="divide-y divide-slate-100 text-xs text-slate-700">
                                    <tr><td colspan="2" class="px-4 py-6 text-center text-slate-400">Memuat rincian tabel...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
            </div>
        </section>

        <!-- ========================================================================= -->
        <!-- HALAMAN 5: TENTANG DESA MADANI & KATALOG PUBLIKASI BPS RESMI              -->
        <!-- ========================================================================= -->
        <section id="portalPage5" class="portal-page {{ $curPage === 5 ? 'active' : '' }} w-full py-6 sm:py-8">
            <div class="w-full px-2 sm:px-6 lg:px-10 space-y-6">
                
                <!-- Indikator Halaman Aktif: Sudut Kiri Atas (Tentang Desa Madani) -->
                <div class="flex items-center justify-start w-full">
                    <div id="subPillMadani" class="{{ $curSub === 'madani' ? '' : 'hidden' }} inline-flex items-center gap-2.5 px-5 py-2.5 mb-2 rounded-2xl bg-[#3B4D3B] text-white text-xs sm:text-sm font-black shadow-xs border border-emerald-900/20 shrink-0">
                        <i class="bi bi-bank2 text-base"></i>
                        <span>Tentang Desa Madani</span>
                    </div>
                </div>

                <!-- ===================================================================== -->
                <!-- SUB-VIEW 1: TENTANG MADANI (SELUK-BELUK APA ITU DESA MADANI)           -->
                <!-- ===================================================================== -->
                <div id="subViewMadani" class="w-full max-w-[1920px] mx-auto {{ $curSub === 'madani' ? '' : 'hidden' }} space-y-8 sm:space-y-10 animate-in fade-in duration-300">
                    
                    <!-- ===================================================================== -->
                    <!-- 1. HERO BANNER: SELUK BELUK DESA MADANI (ESTETIK & ELEGAN PINE GREEN)  -->
                    <!-- ===================================================================== -->
                    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-[#173824] via-[#204a32] to-[#142e1f] text-white p-6 sm:p-10 lg:p-12 shadow-lg border border-emerald-500/20 w-full">
                        <!-- Decorative Subtle Radial Ambient Glow -->
                        <div class="absolute -top-24 left-1/2 -translate-x-1/2 w-96 h-96 bg-emerald-400/10 rounded-full blur-3xl pointer-events-none"></div>
                        <div class="absolute -bottom-24 left-1/4 w-80 h-80 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>
                        <div class="absolute top-0 right-0 w-full h-full opacity-5 pointer-events-none" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 24px 24px;"></div>

                        <div class="relative z-10 max-w-5xl mx-auto text-center flex flex-col items-center">
                            <div class="inline-flex items-center justify-center gap-2.5 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-emerald-200 text-xs font-black tracking-widest uppercase mb-4 shadow-xs mx-auto">
                                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                <span>PROFIL &amp; FONDASI SATU DATA DESA</span>
                            </div>
                            
                            <h2 class="text-3xl sm:text-5xl font-black tracking-tight text-white leading-tight text-center">
                                Seluk-Beluk Apa Itu <span class="text-emerald-300">Desa Madani</span>
                            </h2>
                            
                            <p class="text-emerald-100/90 text-xs sm:text-sm md:text-base mt-3 leading-relaxed font-normal text-center max-w-3xl mx-auto">
                                Mengenal filosofi, arsitektur data, dan komitmen strategis transformasi digital <strong>127 Desa &amp; 6 Kelurahan di 15 Kecamatan</strong> Kabupaten Kolaka Utara menuju kemandirian berbasis data presisi (<em>by name, by address, by coordinate</em>).
                            </p>

                            <!-- Key Metric Stats Strip (Palet Harmonis Bersih Tanpa Warna Pelangi) -->
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 mt-8 pt-6 border-t border-white/15 w-full max-w-4xl mx-auto">
                                <div class="bg-white/10 backdrop-blur-xs rounded-2xl p-4 border border-white/10 text-center flex flex-col items-center justify-center transition-all hover:bg-white/15">
                                    <div class="text-2xl sm:text-3xl font-black text-white text-center">133</div>
                                    <div class="text-[11px] font-bold text-emerald-200 uppercase tracking-wider mt-1 text-center">Desa &amp; Kelurahan</div>
                                </div>
                                <div class="bg-white/10 backdrop-blur-xs rounded-2xl p-4 border border-white/10 text-center flex flex-col items-center justify-center transition-all hover:bg-white/15">
                                    <div class="text-2xl sm:text-3xl font-black text-white text-center">15</div>
                                    <div class="text-[11px] font-bold text-emerald-200 uppercase tracking-wider mt-1 text-center">Kecamatan Kolut</div>
                                </div>
                                <div class="bg-white/10 backdrop-blur-xs rounded-2xl p-4 border border-white/10 text-center flex flex-col items-center justify-center transition-all hover:bg-white/15">
                                    <div class="text-2xl sm:text-3xl font-black text-white text-center">100%</div>
                                    <div class="text-[11px] font-bold text-emerald-200 uppercase tracking-wider mt-1 text-center">Satu Data SDI</div>
                                </div>
                                <div class="bg-white/10 backdrop-blur-xs rounded-2xl p-4 border border-white/10 text-center flex flex-col items-center justify-center transition-all hover:bg-white/15">
                                    <div class="text-2xl sm:text-3xl font-black text-white text-center">PODES</div>
                                    <div class="text-[11px] font-bold text-emerald-200 uppercase tracking-wider mt-1 text-center">Sensus BPS 2025</div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- ===================================================================== -->
                    <!-- 2. MAKNA & AKRONIM DESA M-A-D-A-N-I (DESAIN ELEGAN PINE & SLATE)       -->
                    <!-- ===================================================================== -->
                    <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/90 shadow-2xs space-y-6 w-full">
                        <div class="max-w-3xl">
                            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-50 text-[#3B4D3B] text-xs font-black uppercase tracking-wider mb-2 border border-emerald-200/80">
                                <i class="bi bi-lightbulb-fill text-xs"></i>
                                <span>Filosofi Nama &amp; Singkatan</span>
                            </div>
                            <h3 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                                Apa Arti dan Kepanjangan <span class="text-[#3B4D3B]">"MADANI"</span>?
                            </h3>
                            <p class="text-slate-600 text-xs sm:text-sm mt-1.5 leading-relaxed">
                                <strong>Desa Madani</strong> bukan sekadar portal statistik, melainkan akronim dari 6 pilar gerakan perubahan tata kelola desa di Kabupaten Kolaka Utara:
                            </p>
                        </div>

                        <!-- 6 Huruf MADANI Grid (Palet Terpadu Pine & White) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                            <!-- M: Maju -->
                            <div class="group p-5 rounded-2xl bg-white border border-slate-200/90 hover:border-[#3B4D3B] hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="w-10 h-10 rounded-2xl bg-[#3B4D3B] text-white font-black text-xl flex items-center justify-center shadow-2xs group-hover:scale-105 transition-transform">
                                            M
                                        </span>
                                        <span class="text-[11px] font-black uppercase text-[#3B4D3B] tracking-wider bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200/60 inline-flex items-center gap-1.5">
                                            <i class="bi bi-cpu-fill text-xs"></i>
                                            <span>Pilar 1</span>
                                        </span>
                                    </div>
                                    <h4 class="font-black text-base text-slate-900">Maju (Modern Governance)</h4>
                                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                        Pemanfaatan teknologi sistem informasi desa (SID) dan WebGIS untuk memodernisasi pelayanan administrasi warga secara cepat dan transparan.
                                    </p>
                                </div>
                            </div>

                            <!-- A: Akuntabel -->
                            <div class="group p-5 rounded-2xl bg-white border border-slate-200/90 hover:border-[#3B4D3B] hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="w-10 h-10 rounded-2xl bg-[#3B4D3B] text-white font-black text-xl flex items-center justify-center shadow-2xs group-hover:scale-105 transition-transform">
                                            A
                                        </span>
                                        <span class="text-[11px] font-black uppercase text-[#3B4D3B] tracking-wider bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200/60 inline-flex items-center gap-1.5">
                                            <i class="bi bi-shield-check text-xs"></i>
                                            <span>Pilar 2</span>
                                        </span>
                                    </div>
                                    <h4 class="font-black text-base text-slate-900">Akuntabel (Transparency)</h4>
                                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                        Pengelolaan anggaran APBDes dan alokasi bantuan sosial yang dapat dipertanggungjawabkan kepada masyarakat melalui infografis terbuka.
                                    </p>
                                </div>
                            </div>

                            <!-- D: Data-Driven -->
                            <div class="group p-5 rounded-2xl bg-white border border-slate-200/90 hover:border-[#3B4D3B] hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="w-10 h-10 rounded-2xl bg-[#3B4D3B] text-white font-black text-xl flex items-center justify-center shadow-2xs group-hover:scale-105 transition-transform">
                                            D
                                        </span>
                                        <span class="text-[11px] font-black uppercase text-[#3B4D3B] tracking-wider bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200/60 inline-flex items-center gap-1.5">
                                            <i class="bi bi-database-fill text-xs"></i>
                                            <span>Pilar 3</span>
                                        </span>
                                    </div>
                                    <h4 class="font-black text-base text-slate-900">Data-Driven (Statistik Riil)</h4>
                                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                        Setiap musrenbangdes dan keputusan pembangunan berlandaskan data survei &amp; sensus riil PODES BPS, bukan berdasarkan perkiraan semata.
                                    </p>
                                </div>
                            </div>

                            <!-- A: Amanah -->
                            <div class="group p-5 rounded-2xl bg-white border border-slate-200/90 hover:border-[#3B4D3B] hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="w-10 h-10 rounded-2xl bg-[#3B4D3B] text-white font-black text-xl flex items-center justify-center shadow-2xs group-hover:scale-105 transition-transform">
                                            A
                                        </span>
                                        <span class="text-[11px] font-black uppercase text-[#3B4D3B] tracking-wider bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200/60 inline-flex items-center gap-1.5">
                                            <i class="bi bi-patch-check-fill text-xs"></i>
                                            <span>Pilar 4</span>
                                        </span>
                                    </div>
                                    <h4 class="font-black text-base text-slate-900">Amanah (Integrity &amp; Trust)</h4>
                                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                        Menjunjung tinggi kepercayaan warga desa dengan pelayanan publik aparatur yang jujur, inklusif, dan bebas dari diskriminasi.
                                    </p>
                                </div>
                            </div>

                            <!-- N: Nyata -->
                            <div class="group p-5 rounded-2xl bg-white border border-slate-200/90 hover:border-[#3B4D3B] hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="w-10 h-10 rounded-2xl bg-[#3B4D3B] text-white font-black text-xl flex items-center justify-center shadow-2xs group-hover:scale-105 transition-transform">
                                            N
                                        </span>
                                        <span class="text-[11px] font-black uppercase text-[#3B4D3B] tracking-wider bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200/60 inline-flex items-center gap-1.5">
                                            <i class="bi bi-bullseye text-xs"></i>
                                            <span>Pilar 5</span>
                                        </span>
                                    </div>
                                    <h4 class="font-black text-base text-slate-900">Nyata (Impactful Results)</h4>
                                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                        Dampak program dapat dirasakan langsung oleh masyarakat dalam pengentasan kemiskinan, penurunan stunting, dan peningkatan ekonomi kakao.
                                    </p>
                                </div>
                            </div>

                            <!-- I: Integrasi -->
                            <div class="group p-5 rounded-2xl bg-white border border-slate-200/90 hover:border-[#3B4D3B] hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="w-10 h-10 rounded-2xl bg-[#3B4D3B] text-white font-black text-xl flex items-center justify-center shadow-2xs group-hover:scale-105 transition-transform">
                                            I
                                        </span>
                                        <span class="text-[11px] font-black uppercase text-[#3B4D3B] tracking-wider bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200/60 inline-flex items-center gap-1.5">
                                            <i class="bi bi-diagram-3-fill text-xs"></i>
                                            <span>Pilar 6</span>
                                        </span>
                                    </div>
                                    <h4 class="font-black text-base text-slate-900">Integrasi (Satu Data SDI)</h4>
                                    <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                                        Keterpaduan antar-instansi: data desa terhubung langsung dengan Satu Data Indonesia BPS, Bappeda, dan DPMD Kolaka Utara.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!-- ===================================================================== -->
                    <!-- 3. VISI, MISI & 4 AGENDA TRANSFORMASI (LAYOUT SPLIT ELEGAN)           -->
                    <!-- ===================================================================== -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 sm:gap-8 items-stretch w-full">
                        
                        <!-- Kolom Kiri: Visi Resmi Desa Madani (40%) -->
                        <div class="lg:col-span-5 bg-gradient-to-br from-[#173824] via-[#204a32] to-[#142e1f] rounded-3xl p-6 sm:p-8 text-white flex flex-col justify-between shadow-sm relative overflow-hidden border border-emerald-500/20">
                            <!-- Background Subtle Watermark Quote -->
                            <i class="bi bi-quote text-8xl text-white/5 absolute -bottom-3 -right-2 pointer-events-none select-none"></i>
                            
                            <div class="relative z-10">
                                <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-black uppercase tracking-wider border border-emerald-400/30 mb-4">
                                    <i class="bi bi-compass-fill text-xs text-amber-300"></i>
                                    <span>Visi Besar 2025–2030</span>
                                </div>
                                
                                <h3 class="text-xl sm:text-2xl font-black leading-snug tracking-tight text-white">
                                    "Terwujudnya Tata Kelola Desa Mandiri, Berdaulat Data, dan Berdaya Saing Melalui Ekosistem Statistik Presisi Kabupaten Kolaka Utara."
                                </h3>

                                <div class="my-6 h-px bg-gradient-to-r from-emerald-400/40 via-emerald-200/20 to-transparent"></div>

                                <p class="text-emerald-100/90 text-xs sm:text-sm leading-relaxed">
                                    Memastikan tidak ada lagi desa di Kolaka Utara yang tertinggal dalam perencanaan pembangunan karena ketiadaan data riil atau ketidaktepatan sasaran bantuan sosial.
                                </p>
                            </div>

                            <div class="pt-6 border-t border-white/10 flex items-center justify-between text-xs text-emerald-200/90 relative z-10">
                                <span>Kolaborasi BPS &amp; Pemkab</span>
                                <span class="font-extrabold text-emerald-300">#DesaMadani2025</span>
                            </div>
                        </div>

                        <!-- Kolom Kanan: 4 Agenda Utama Transformasi (60%) -->
                        <div class="lg:col-span-7 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-2xs flex flex-col justify-between space-y-6">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#3B4D3B] inline-block"></span>
                                    <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Arah Kebijakan</span>
                                </div>
                                <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">4 Agenda Utama Transformasi Desa</h3>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <!-- Agenda 1 -->
                                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/80 hover:border-[#3B4D3B] hover:bg-emerald-50/20 transition-all flex flex-col justify-between">
                                    <div>
                                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-[#3B4D3B] font-black text-xs flex items-center justify-center mb-2.5">
                                            01
                                        </div>
                                        <h4 class="font-extrabold text-sm text-slate-900">Digitalisasi SID &amp; Monografi</h4>
                                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                            Modernisasi basis data profil desa dari buku register manual ke sistem basis data digital terverifikasi.
                                        </p>
                                    </div>
                                </div>

                                <!-- Agenda 2 -->
                                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/80 hover:border-[#3B4D3B] hover:bg-emerald-50/20 transition-all flex flex-col justify-between">
                                    <div>
                                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-[#3B4D3B] font-black text-xs flex items-center justify-center mb-2.5">
                                            02
                                        </div>
                                        <h4 class="font-extrabold text-sm text-slate-900">Transparansi &amp; Akuntabilitas APBDes</h4>
                                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                            Penyajian visual alokasi dana desa dan realisasi proyek infrastruktur secara terbuka kepada seluruh warga.
                                        </p>
                                    </div>
                                </div>

                                <!-- Agenda 3 -->
                                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/80 hover:border-[#3B4D3B] hover:bg-emerald-50/20 transition-all flex flex-col justify-between">
                                    <div>
                                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-[#3B4D3B] font-black text-xs flex items-center justify-center mb-2.5">
                                            03
                                        </div>
                                        <h4 class="font-extrabold text-sm text-slate-900">Peningkatan Kapasitas SDM Aparat</h4>
                                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                            Pelatihan Agen Statistik Desa (DESCAN) dalam pengumpulan, pengolahan, dan analisis data sektoral.
                                        </p>
                                    </div>
                                </div>

                                <!-- Agenda 4 -->
                                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/80 hover:border-[#3B4D3B] hover:bg-emerald-50/20 transition-all flex flex-col justify-between">
                                    <div>
                                        <div class="w-8 h-8 rounded-xl bg-emerald-100 text-[#3B4D3B] font-black text-xs flex items-center justify-center mb-2.5">
                                            04
                                        </div>
                                        <h4 class="font-extrabold text-sm text-slate-900">Interoperabilitas Satu Data (SDI)</h4>
                                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                            Konektivitas format data lintas OPD kabupaten, provinsi, hingga pusat tanpa tumpang tindih data.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>


                    <!-- ===================================================================== -->
                    <!-- 4. 4 PILAR KOLABORASI STRATEGIS & CALL TO ACTION                      -->
                    <!-- ===================================================================== -->
                    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#173824] via-[#204a32] to-[#142e1f] p-6 sm:p-10 text-white shadow-lg border border-emerald-500/20 w-full">
                        <div class="relative z-10 space-y-6">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-white/15">
                                <div>
                                    <span class="px-3.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-black uppercase tracking-wider border border-emerald-400/30 inline-flex items-center gap-1.5">
                                        <i class="bi bi-people-fill text-xs"></i>
                                        <span>Kemitraan Multipihak</span>
                                    </span>
                                    <h3 class="text-2xl sm:text-3xl font-black tracking-tight mt-2 text-white">
                                        Sinergi Kolaborasi Penyelenggara Desa Madani
                                    </h3>
                                    <p class="text-emerald-100/90 text-xs sm:text-sm mt-1 max-w-2xl leading-relaxed">
                                        Keberhasilan ekosistem Desa Madani ditopang oleh 4 pilar lembaga strategis di Kabupaten Kolaka Utara:
                                    </p>
                                </div>
                            </div>

                            <!-- 4 Pilar Lembaga Grid (Bootstrap Icons & Glassmorphism) -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
                                <!-- Pilar 1: BPS Kolut -->
                                <div class="bg-white/10 backdrop-blur-xs p-5 rounded-2xl border border-white/15 hover:bg-white/15 transition-all">
                                    <div class="w-10 h-10 rounded-xl bg-white/10 text-emerald-300 font-black text-lg flex items-center justify-center mb-3 shadow-xs">
                                        <i class="bi bi-bar-chart-line-fill text-lg"></i>
                                    </div>
                                    <h4 class="font-extrabold text-sm text-white">BPS Kab. Kolaka Utara</h4>
                                    <p class="text-[11px] text-emerald-100/80 mt-1 leading-relaxed">
                                        Pembina data statistik sektoral, penyedia metodologi sensus, serta penjamin kualitas metadata Satu Data.
                                    </p>
                                </div>

                                <!-- Pilar 2: Pemkab Kolut -->
                                <div class="bg-white/10 backdrop-blur-xs p-5 rounded-2xl border border-white/15 hover:bg-white/15 transition-all">
                                    <div class="w-10 h-10 rounded-xl bg-white/10 text-emerald-300 font-black text-lg flex items-center justify-center mb-3 shadow-xs">
                                        <i class="bi bi-bank2 text-lg"></i>
                                    </div>
                                    <h4 class="font-extrabold text-sm text-white">Pemerintah Kabupaten</h4>
                                    <p class="text-[11px] text-emerald-100/80 mt-1 leading-relaxed">
                                        Regulator kebijakan daerah dan pengarah integrasi Satu Data Kolaka Utara lintas instansi &amp; OPD.
                                    </p>
                                </div>

                                <!-- Pilar 3: DPMD Kolut -->
                                <div class="bg-white/10 backdrop-blur-xs p-5 rounded-2xl border border-white/15 hover:bg-white/15 transition-all">
                                    <div class="w-10 h-10 rounded-xl bg-white/10 text-emerald-300 font-black text-lg flex items-center justify-center mb-3 shadow-xs">
                                        <i class="bi bi-diagram-3-fill text-lg"></i>
                                    </div>
                                    <h4 class="font-extrabold text-sm text-white">Dinas PMD Kolaka Utara</h4>
                                    <p class="text-[11px] text-emerald-100/80 mt-1 leading-relaxed">
                                        Pendamping teknis tata kelola aparatur desa, adopsi SID, dan implementasi SISKEUDES berbasis data.
                                    </p>
                                </div>

                                <!-- Pilar 4: 133 Desa & Kelurahan -->
                                <div class="bg-white/10 backdrop-blur-xs p-5 rounded-2xl border border-white/15 hover:bg-white/15 transition-all">
                                    <div class="w-10 h-10 rounded-xl bg-white/10 text-emerald-300 font-black text-lg flex items-center justify-center mb-3 shadow-xs">
                                        <i class="bi bi-houses-fill text-lg"></i>
                                    </div>
                                    <h4 class="font-extrabold text-sm text-white">133 Desa &amp; Kelurahan</h4>
                                    <p class="text-[11px] text-emerald-100/80 mt-1 leading-relaxed">
                                        Produsen data di garis terdepan melalui Agen Statistik Desa (DESCAN) dan perangkat desa yang berdaya.
                                    </p>
                                </div>
                            </div>

                            <!-- Action Quick Buttons -->
                            <div class="pt-2 flex flex-wrap items-center gap-3">
                                <a href="/descan" class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 font-bold text-xs sm:text-sm transition-all flex items-center gap-2 cursor-pointer">
                                    <i class="bi bi-stars text-amber-300"></i>
                                    <span>Buka Desa Cantik (DESCAN)</span>
                                </a>
                                <a href="/portal/peta" onclick="window.onNavClick(event, 3, '/portal/peta')" class="px-5 py-2.5 rounded-xl bg-emerald-800/80 hover:bg-emerald-800 text-white border border-emerald-400/30 font-bold text-xs sm:text-sm transition-all flex items-center gap-2 cursor-pointer">
                                    <i class="bi bi-bar-chart-fill text-emerald-300"></i>
                                    <span>Data Agregat 15 Kecamatan</span>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- ===================================================================== -->
                <div id="subViewPublikasi" class="w-full max-w-[1920px] mx-auto {{ $curSub === 'publikasi' ? '' : 'hidden' }} space-y-6 animate-in fade-in duration-200">
                    
                    <!-- Header Kontrol Publikasi: Sudut Kiri Atas (Publikasi & Buku BPS) & Sudut Kanan Atas (3 Menu Kontrol) -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pb-4 border-b border-slate-100 relative z-30 w-full">
                        
                        <!-- Sudut Kiri Atas: Indikator / Badge Publikasi & Buku BPS -->
                        <div id="subPillPublikasi" class="{{ $curSub === 'publikasi' ? '' : 'hidden' }} inline-flex items-center gap-2.5 px-5 py-2.5 rounded-2xl bg-[#3B4D3B] text-white text-xs sm:text-sm font-black shadow-xs border border-emerald-900/20 shrink-0">
                            <i class="bi bi-journal-bookmark-fill text-base"></i>
                            <span>Publikasi &amp; Buku BPS</span>
                        </div>

                        <!-- Sudut Kanan Atas: 3 Menu Kontrol (Filter, Model Grid, Panggung 3D) -->
                        <div class="flex flex-wrap items-center justify-start sm:justify-end gap-2.5 w-full sm:w-auto">
                            
                            <!-- Kontrol 1: Filter Dropdown -->
                            <div class="relative inline-block text-left" id="bpsFilterDropdownWrapper">
                                <button type="button" id="btnBpsFilterDropdown" onclick="window.toggleBpsFilterDropdown(event)" class="px-4 py-2.5 rounded-2xl bg-white hover:bg-slate-50 text-slate-800 border border-slate-300 font-bold text-xs sm:text-sm shadow-xs transition-all flex items-center gap-2 cursor-pointer hover:border-emerald-500">
                                    <i class="bi bi-funnel-fill text-[#3B4D3B]"></i>
                                    <span id="labelActiveFilter">Filter: Semua Publikasi</span>
                                    <i class="bi bi-chevron-down text-slate-400 text-xs transition-transform duration-200" id="iconFilterDropdownArrow"></i>
                                </button>

                                <!-- Dropdown Menu Popover -->
                                <div id="menuBpsFilterDropdown" class="hidden absolute right-0 top-full mt-2 w-72 sm:w-80 bg-white rounded-2xl shadow-xl border border-slate-200 p-2 z-50 text-left">
                                    <div class="text-[10px] font-black uppercase tracking-wider text-slate-400 px-3 py-1.5 border-b border-slate-100 flex items-center justify-between">
                                        <span>Kategori Publikasi &amp; Data</span>
                                        <span>PILIH</span>
                                    </div>
                                    <div class="max-h-64 overflow-y-auto space-y-1 py-1.5 text-xs">
                                        <button type="button" onclick="window.applyBpsFilter('all', 'Semua Publikasi (12)')" class="bps-filter-opt w-full text-left px-3 py-2 rounded-xl font-bold hover:bg-emerald-50 hover:text-emerald-900 transition flex items-center justify-between text-slate-800">
                                            <span class="flex items-center gap-2"><i class="bi bi-collection-fill text-emerald-700"></i> Semua Publikasi (12 Koleksi)</span>
                                            <span class="text-[10px] bg-slate-100 px-2 py-0.5 rounded-full font-mono">12</span>
                                        </button>
                                        <button type="button" onclick="window.applyBpsFilter('kuda', 'Buku Tahunan Pokok (KDA)')" class="bps-filter-opt w-full text-left px-3 py-2 rounded-xl font-bold hover:bg-emerald-50 hover:text-emerald-900 transition flex items-center justify-between text-slate-700">
                                            <span class="flex items-center gap-2"><i class="bi bi-bar-chart-line-fill text-emerald-700"></i> Buku Tahunan Pokok (KDA)</span>
                                            <span class="text-[10px] bg-emerald-50 text-emerald-800 px-2 py-0.5 rounded-full font-mono">486 Hal</span>
                                        </button>
                                        <button type="button" onclick="window.applyBpsFilter('statda', 'Analisis Makro & PDRB')" class="bps-filter-opt w-full text-left px-3 py-2 rounded-xl font-bold hover:bg-emerald-50 hover:text-emerald-900 transition flex items-center justify-between text-slate-700">
                                            <span class="flex items-center gap-2"><i class="bi bi-graph-up-arrow text-blue-700"></i> Analisis Makro &amp; PDRB</span>
                                            <span class="text-[10px] bg-blue-50 text-blue-800 px-2 py-0.5 rounded-full font-mono">2 Buku</span>
                                        </button>
                                        <button type="button" onclick="window.applyBpsFilter('podes', 'Potensi Desa (PODES)')" class="bps-filter-opt w-full text-left px-3 py-2 rounded-xl font-bold hover:bg-emerald-50 hover:text-emerald-900 transition flex items-center justify-between text-slate-700">
                                            <span class="flex items-center gap-2"><i class="bi bi-buildings-fill text-amber-700"></i> Potensi Desa (PODES 2025)</span>
                                            <span class="text-[10px] bg-amber-50 text-amber-900 px-2 py-0.5 rounded-full font-mono">133 Desa</span>
                                        </button>
                                        <button type="button" onclick="window.applyBpsFilter('kesra', 'Sosial & Kesejahteraan')" class="bps-filter-opt w-full text-left px-3 py-2 rounded-xl font-bold hover:bg-emerald-50 hover:text-emerald-900 transition flex items-center justify-between text-slate-700">
                                            <span class="flex items-center gap-2"><i class="bi bi-people-fill text-rose-700"></i> Kesejahteraan &amp; Naker</span>
                                            <span class="text-[10px] bg-rose-50 text-rose-800 px-2 py-0.5 rounded-full font-mono">2 Buku</span>
                                        </button>
                                        <button type="button" onclick="window.applyBpsFilter('descan', 'Pedoman Desa Cantik')" class="bps-filter-opt w-full text-left px-3 py-2 rounded-xl font-bold hover:bg-emerald-50 hover:text-emerald-900 transition flex items-center justify-between text-slate-700">
                                            <span class="flex items-center gap-2"><i class="bi bi-patch-check-fill text-teal-700"></i> Pedoman Desa Cantik (SDI)</span>
                                            <span class="text-[10px] bg-teal-50 text-teal-800 px-2 py-0.5 rounded-full font-mono">Resmi</span>
                                        </button>
                                        <button type="button" onclick="window.applyBpsFilter('kda-kec', 'Seri 15 Kecamatan')" class="bps-filter-opt w-full text-left px-3 py-2 rounded-xl font-bold hover:bg-emerald-50 hover:text-emerald-900 transition flex items-center justify-between text-slate-700">
                                            <span class="flex items-center gap-2"><i class="bi bi-geo-alt-fill text-purple-700"></i> Seri Kecamatan Dalam Angka</span>
                                            <span class="text-[10px] bg-purple-50 text-purple-800 px-2 py-0.5 rounded-full font-mono">Wilayah</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Kontrol 2 & 3: Model Grid & Panggung 3D Toggle -->
                            <div class="flex items-center p-1 bg-slate-100 rounded-2xl border border-slate-200 shadow-2xs">
                                <button type="button" id="btnViewModeGrid" onclick="window.toggleBpsViewMode('grid')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all text-slate-600 hover:text-slate-900 cursor-pointer flex items-center gap-1.5" title="Tampilkan Mode Katalog Buku">
                                    <i class="bi bi-grid-3x3-gap-fill text-sm"></i>
                                    <span>Model Grid</span>
                                </button>
                                <button type="button" id="btnViewMode3D" onclick="window.toggleBpsViewMode('3d')" class="px-4 py-2 rounded-xl text-xs sm:text-sm font-black transition-all bg-[#3B4D3B] text-white shadow-xs cursor-pointer flex items-center gap-1.5" title="Tampilkan Mode Panggung 3D">
                                    <i class="bi bi-badge-3d-fill text-sm"></i>
                                    <span>Panggung 3D</span>
                                </button>
                            </div>

                        </div>
                    </div>

                    <div id="bpsCatalogueGridSection" class="space-y-6 hidden">
                        
                        <!-- Canvas Utama Katalog Buku -->
                        <div class="bps-catalog-canvas">
                            
                            <!-- Header Banner Publikasi Buku -->
                            <div class="relative z-10 text-center pt-2 pb-6">
                                <h2 class="text-3xl sm:text-5xl font-black text-slate-900 tracking-tight font-serif uppercase inline-block">
                                    PUBLIKASI BUKU
                                </h2>
                            </div>

                            <!-- 4 Baris Buku Berpita Hijau Melintang (Total 12 Buku) -->
                            <div class="space-y-4 relative z-10" id="bpsCatalogBooksContainer">
                                
                            <!-- Row 1 (3 Buku dengan Pita Hijau Diagonal) -->
                            <div class="relative py-4 my-2">
                                <!-- Pita Hijau Diagonal Berlari Melintang di Belakang Buku -->
                                
                                <!-- Grid 3 Kolom untuk Baris Ini -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 relative z-10 w-full items-center">
                                    
                                    <div class="bps-catalog-card relative flex items-center justify-start gap-3 sm:gap-5 p-2 transition-all duration-300 w-fit mx-auto sm:mx-0 sm:justify-self-start lg:justify-self-start" data-bps-cat="kuda">
                                        <!-- Realistic 3D Standing Book Cover -->
                                        <div class="bps-grid-book-wrapper relative shrink-0 cursor-pointer" onclick="window.openBpsBookModal('kuda')" title="Klik untuk Buka Detail Bab">
                                            <!-- Numbered Circle Badge (seperti pada sudut atas foto referensi) -->
                                            <div class="absolute -top-3 -right-3 z-30 w-8 h-8 rounded-full bg-white border-2 border-[#1c402e] text-[#1c402e] font-black text-sm flex items-center justify-center shadow-lg">
                                                1
                                            </div>

                                            <!-- 3D Book Cover Volume -->
                                            <div class="bps-grid-book-cover w-[114px] h-[158px] sm:w-[130px] sm:h-[180px] rounded-r-md rounded-l-xs bg-gradient-to-br from-[#0d2238] via-[#16385c] to-[#2563eb] p-3 text-white flex flex-col justify-between relative border-y border-r border-white/20 select-none">
                                                <!-- Spine shadow crease -->
                                                <div class="absolute inset-y-0 left-0 w-3 bg-gradient-to-r from-black/45 via-black/20 to-transparent pointer-events-none rounded-l-xs"></div>
                                                <!-- Gloss reflection -->
                                                <div class="absolute inset-0 bg-gradient-to-br from-white/20 via-transparent to-transparent pointer-events-none"></div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] font-black uppercase tracking-wider text-blue-300 border-b border-white/20 pb-1">
                                                    <span>BPS KOLUT</span>
                                                    <i class="bi bi-bar-chart-fill text-xs text-blue-300"></i>
                                                </div>

                                                <div class="relative z-10 my-auto py-1">
                                                    <h4 class="text-xs sm:text-[13px] font-black leading-tight text-white drop-shadow-sm line-clamp-3">Kabupaten Kolaka Utara Dalam Angka 2025</h4>
                                                    <p class="text-[9px] text-white/75 mt-0.5 line-clamp-1">Data Pokok Makro & Wilayah 15 Kecamatan</p>
                                                </div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] text-white/80 border-t border-white/20 pt-1 font-mono">
                                                    <span>1102001.7408</span>
                                                </div>

                                                <!-- Book Pages Thickness on Right -->
                                                <div class="bps-grid-book-pages"></div>
                                            </div>
                                        </div>

                                        <!-- Badges / Tags on the Right Side (Sesuai Posisi Pita & Stiker pada Foto) -->
                                        <div class="flex flex-col items-start gap-2 z-20 flex-1 min-w-0">
                                            <!-- Upper Green Ribbon Tag (Sesuai Pita Hijau) -->
                                            <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#153823] text-[#86efac] border border-emerald-400/40 text-[10px] sm:text-[11px] font-black tracking-wider uppercase shadow-md">
                                                <i class="bi bi-patch-check-fill text-emerald-400"></i> <span>RESMI BPS • 2025</span>
                                            </div>

                                            <!-- Lower Discount-Style Sticker (Kotak Putih Tilted dengan Drop Shadow) -->
                                            <div class="inline-block bg-white text-slate-900 border border-slate-300 font-black text-xs sm:text-sm px-2.5 py-1 rounded-xs shadow-md transform -rotate-2">
                                                GRATIS • 486 HAL
                                            </div>

                                            <!-- Quick Action Buttons -->
                                            <div class="flex items-center gap-1.5 pt-0.5">
                                                <button type="button" onclick="window.openBpsBookModal('kuda')" class="px-2.5 py-1 rounded-lg bg-[#3B4D3B] hover:bg-[#566B53] text-white text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105 active:scale-95" title="Buka Detail">
                                                    <i class="bi bi-info-circle text-xs"></i>
                                                    <span>Detail</span>
                                                </button>
                                                <a href="https://kolutkab.bps.go.id" target="_blank" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105" title="Unduh Dokumen PDF">
                                                    <i class="bi bi-file-earmark-pdf-fill text-xs"></i>
                                                    <span>PDF</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bps-catalog-card relative flex items-center justify-start gap-3 sm:gap-5 p-2 transition-all duration-300 w-fit mx-auto sm:mx-0 sm:justify-self-end lg:justify-self-center" data-bps-cat="statda">
                                        <!-- Realistic 3D Standing Book Cover -->
                                        <div class="bps-grid-book-wrapper relative shrink-0 cursor-pointer" onclick="window.openBpsBookModal('statda')" title="Klik untuk Buka Detail Bab">
                                            <!-- Numbered Circle Badge (seperti pada sudut atas foto referensi) -->
                                            <div class="absolute -top-3 -right-3 z-30 w-8 h-8 rounded-full bg-white border-2 border-[#1c402e] text-[#1c402e] font-black text-sm flex items-center justify-center shadow-lg">
                                                2
                                            </div>

                                            <!-- 3D Book Cover Volume -->
                                            <div class="bps-grid-book-cover w-[114px] h-[158px] sm:w-[130px] sm:h-[180px] rounded-r-md rounded-l-xs bg-gradient-to-br from-[#123826] via-[#1a4f36] to-[#10b981] p-3 text-white flex flex-col justify-between relative border-y border-r border-white/20 select-none">
                                                <!-- Spine shadow crease -->
                                                <div class="absolute inset-y-0 left-0 w-3 bg-gradient-to-r from-black/45 via-black/20 to-transparent pointer-events-none rounded-l-xs"></div>
                                                <!-- Gloss reflection -->
                                                <div class="absolute inset-0 bg-gradient-to-br from-white/20 via-transparent to-transparent pointer-events-none"></div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] font-black uppercase tracking-wider text-emerald-300 border-b border-white/20 pb-1">
                                                    <span>BPS KOLUT</span>
                                                    <i class="bi bi-graph-up text-xs text-emerald-300"></i>
                                                </div>

                                                <div class="relative z-10 my-auto py-1">
                                                    <h4 class="text-xs sm:text-[13px] font-black leading-tight text-white drop-shadow-sm line-clamp-3">Statistik Daerah Kabupaten Kolaka Utara 2025</h4>
                                                    <p class="text-[9px] text-white/75 mt-0.5 line-clamp-1">Analisis Ringkas & Indikator Pembangunan</p>
                                                </div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] text-white/80 border-t border-white/20 pt-1 font-mono">
                                                    <span>1101002.7408</span>
                                                </div>

                                                <!-- Book Pages Thickness on Right -->
                                                <div class="bps-grid-book-pages"></div>
                                            </div>
                                        </div>

                                        <!-- Badges / Tags on the Right Side (Sesuai Posisi Pita & Stiker pada Foto) -->
                                        <div class="flex flex-col items-start gap-2 z-20 flex-1 min-w-0">
                                            <!-- Upper Green Ribbon Tag (Sesuai Pita Hijau) -->
                                            <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#153823] text-[#86efac] border border-emerald-400/40 text-[10px] sm:text-[11px] font-black tracking-wider uppercase shadow-md">
                                                <i class="bi bi-graph-up-arrow text-emerald-400"></i> <span>ANALISIS MAKRO</span>
                                            </div>

                                            <!-- Lower Discount-Style Sticker (Kotak Putih Tilted dengan Drop Shadow) -->
                                            <div class="inline-block bg-white text-slate-900 border border-slate-300 font-black text-xs sm:text-sm px-2.5 py-1 rounded-xs shadow-md transform -rotate-2">
                                                GRATIS • 58 HAL
                                            </div>

                                            <!-- Quick Action Buttons -->
                                            <div class="flex items-center gap-1.5 pt-0.5">
                                                <button type="button" onclick="window.openBpsBookModal('statda')" class="px-2.5 py-1 rounded-lg bg-[#3B4D3B] hover:bg-[#566B53] text-white text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105 active:scale-95" title="Buka Detail">
                                                    <i class="bi bi-info-circle text-xs"></i>
                                                    <span>Detail</span>
                                                </button>
                                                <a href="https://kolutkab.bps.go.id" target="_blank" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105" title="Unduh Dokumen PDF">
                                                    <i class="bi bi-file-earmark-pdf-fill text-xs"></i>
                                                    <span>PDF</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bps-catalog-card relative flex items-center justify-start gap-3 sm:gap-5 p-2 transition-all duration-300 w-fit mx-auto sm:mx-0 sm:justify-self-start lg:justify-self-end" data-bps-cat="podes">
                                        <!-- Realistic 3D Standing Book Cover -->
                                        <div class="bps-grid-book-wrapper relative shrink-0 cursor-pointer" onclick="window.openBpsBookModal('podes')" title="Klik untuk Buka Detail Bab">
                                            <!-- Numbered Circle Badge (seperti pada sudut atas foto referensi) -->
                                            <div class="absolute -top-3 -right-3 z-30 w-8 h-8 rounded-full bg-white border-2 border-[#1c402e] text-[#1c402e] font-black text-sm flex items-center justify-center shadow-lg">
                                                3
                                            </div>

                                            <!-- 3D Book Cover Volume -->
                                            <div class="bps-grid-book-cover w-[114px] h-[158px] sm:w-[130px] sm:h-[180px] rounded-r-md rounded-l-xs bg-gradient-to-br from-[#422909] via-[#6e430f] to-[#d97706] p-3 text-white flex flex-col justify-between relative border-y border-r border-white/20 select-none">
                                                <!-- Spine shadow crease -->
                                                <div class="absolute inset-y-0 left-0 w-3 bg-gradient-to-r from-black/45 via-black/20 to-transparent pointer-events-none rounded-l-xs"></div>
                                                <!-- Gloss reflection -->
                                                <div class="absolute inset-0 bg-gradient-to-br from-white/20 via-transparent to-transparent pointer-events-none"></div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] font-black uppercase tracking-wider text-amber-300 border-b border-white/20 pb-1">
                                                    <span>BPS KOLUT</span>
                                                    <i class="bi bi-buildings-fill text-xs text-amber-300"></i>
                                                </div>

                                                <div class="relative z-10 my-auto py-1">
                                                    <h4 class="text-xs sm:text-[13px] font-black leading-tight text-white drop-shadow-sm line-clamp-3">Indikator Potensi Desa Kolaka Utara 2025</h4>
                                                    <p class="text-[9px] text-white/75 mt-0.5 line-clamp-1">Hasil Sensus Sarana 127 Desa & 6 Kelurahan</p>
                                                </div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] text-white/80 border-t border-white/20 pt-1 font-mono">
                                                    <span>1104003.7408</span>
                                                </div>

                                                <!-- Book Pages Thickness on Right -->
                                                <div class="bps-grid-book-pages"></div>
                                            </div>
                                        </div>

                                        <!-- Badges / Tags on the Right Side (Sesuai Posisi Pita & Stiker pada Foto) -->
                                        <div class="flex flex-col items-start gap-2 z-20 flex-1 min-w-0">
                                            <!-- Upper Green Ribbon Tag (Sesuai Pita Hijau) -->
                                            <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#153823] text-[#86efac] border border-emerald-400/40 text-[10px] sm:text-[11px] font-black tracking-wider uppercase shadow-md">
                                                <i class="bi bi-buildings text-emerald-400"></i> <span>SENSUS PODES</span>
                                            </div>

                                            <!-- Lower Discount-Style Sticker (Kotak Putih Tilted dengan Drop Shadow) -->
                                            <div class="inline-block bg-white text-slate-900 border border-slate-300 font-black text-xs sm:text-sm px-2.5 py-1 rounded-xs shadow-md transform -rotate-2">
                                                GRATIS • 312 HAL
                                            </div>

                                            <!-- Quick Action Buttons -->
                                            <div class="flex items-center gap-1.5 pt-0.5">
                                                <button type="button" onclick="window.openBpsBookModal('podes')" class="px-2.5 py-1 rounded-lg bg-[#3B4D3B] hover:bg-[#566B53] text-white text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105 active:scale-95" title="Buka Detail">
                                                    <i class="bi bi-info-circle text-xs"></i>
                                                    <span>Detail</span>
                                                </button>
                                                <a href="https://kolutkab.bps.go.id" target="_blank" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105" title="Unduh Dokumen PDF">
                                                    <i class="bi bi-file-earmark-pdf-fill text-xs"></i>
                                                    <span>PDF</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Row 2 (3 Buku dengan Pita Hijau Diagonal) -->
                            <div class="relative py-4 my-2">
                                <!-- Pita Hijau Diagonal Berlari Melintang di Belakang Buku -->
                                
                                <!-- Grid 3 Kolom untuk Baris Ini -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 relative z-10 w-full items-center">
                                    
                                    <div class="bps-catalog-card relative flex items-center justify-start gap-3 sm:gap-5 p-2 transition-all duration-300 w-fit mx-auto sm:mx-0 sm:justify-self-end lg:justify-self-start" data-bps-cat="kesra">
                                        <!-- Realistic 3D Standing Book Cover -->
                                        <div class="bps-grid-book-wrapper relative shrink-0 cursor-pointer" onclick="window.openBpsBookModal('kesra')" title="Klik untuk Buka Detail Bab">
                                            <!-- Numbered Circle Badge (seperti pada sudut atas foto referensi) -->
                                            <div class="absolute -top-3 -right-3 z-30 w-8 h-8 rounded-full bg-white border-2 border-[#1c402e] text-[#1c402e] font-black text-sm flex items-center justify-center shadow-lg">
                                                4
                                            </div>

                                            <!-- 3D Book Cover Volume -->
                                            <div class="bps-grid-book-cover w-[114px] h-[158px] sm:w-[130px] sm:h-[180px] rounded-r-md rounded-l-xs bg-gradient-to-br from-[#380c1d] via-[#631430] to-[#e11d48] p-3 text-white flex flex-col justify-between relative border-y border-r border-white/20 select-none">
                                                <!-- Spine shadow crease -->
                                                <div class="absolute inset-y-0 left-0 w-3 bg-gradient-to-r from-black/45 via-black/20 to-transparent pointer-events-none rounded-l-xs"></div>
                                                <!-- Gloss reflection -->
                                                <div class="absolute inset-0 bg-gradient-to-br from-white/20 via-transparent to-transparent pointer-events-none"></div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] font-black uppercase tracking-wider text-rose-300 border-b border-white/20 pb-1">
                                                    <span>BPS KOLUT</span>
                                                    <i class="bi bi-people-fill text-xs text-rose-300"></i>
                                                </div>

                                                <div class="relative z-10 my-auto py-1">
                                                    <h4 class="text-xs sm:text-[13px] font-black leading-tight text-white drop-shadow-sm line-clamp-3">Indikator Kesejahteraan Rakyat Kolut 2025</h4>
                                                    <p class="text-[9px] text-white/75 mt-0.5 line-clamp-1">Konsumsi Rumah Tangga, Kesehatan & Sosial</p>
                                                </div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] text-white/80 border-t border-white/20 pt-1 font-mono">
                                                    <span>1103002.7408</span>
                                                </div>

                                                <!-- Book Pages Thickness on Right -->
                                                <div class="bps-grid-book-pages"></div>
                                            </div>
                                        </div>

                                        <!-- Badges / Tags on the Right Side (Sesuai Posisi Pita & Stiker pada Foto) -->
                                        <div class="flex flex-col items-start gap-2 z-20 flex-1 min-w-0">
                                            <!-- Upper Green Ribbon Tag (Sesuai Pita Hijau) -->
                                            <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#153823] text-[#86efac] border border-emerald-400/40 text-[10px] sm:text-[11px] font-black tracking-wider uppercase shadow-md">
                                                <i class="bi bi-people text-emerald-400"></i> <span>SUSENAS 2025</span>
                                            </div>

                                            <!-- Lower Discount-Style Sticker (Kotak Putih Tilted dengan Drop Shadow) -->
                                            <div class="inline-block bg-white text-slate-900 border border-slate-300 font-black text-xs sm:text-sm px-2.5 py-1 rounded-xs shadow-md transform -rotate-2">
                                                GRATIS • 124 HAL
                                            </div>

                                            <!-- Quick Action Buttons -->
                                            <div class="flex items-center gap-1.5 pt-0.5">
                                                <button type="button" onclick="window.openBpsBookModal('kesra')" class="px-2.5 py-1 rounded-lg bg-[#3B4D3B] hover:bg-[#566B53] text-white text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105 active:scale-95" title="Buka Detail">
                                                    <i class="bi bi-info-circle text-xs"></i>
                                                    <span>Detail</span>
                                                </button>
                                                <a href="https://kolutkab.bps.go.id" target="_blank" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105" title="Unduh Dokumen PDF">
                                                    <i class="bi bi-file-earmark-pdf-fill text-xs"></i>
                                                    <span>PDF</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bps-catalog-card relative flex items-center justify-start gap-3 sm:gap-5 p-2 transition-all duration-300 w-fit mx-auto sm:mx-0 sm:justify-self-start lg:justify-self-center" data-bps-cat="descan">
                                        <!-- Realistic 3D Standing Book Cover -->
                                        <div class="bps-grid-book-wrapper relative shrink-0 cursor-pointer" onclick="window.openBpsBookModal('descan')" title="Klik untuk Buka Detail Bab">
                                            <!-- Numbered Circle Badge (seperti pada sudut atas foto referensi) -->
                                            <div class="absolute -top-3 -right-3 z-30 w-8 h-8 rounded-full bg-white border-2 border-[#1c402e] text-[#1c402e] font-black text-sm flex items-center justify-center shadow-lg">
                                                5
                                            </div>

                                            <!-- 3D Book Cover Volume -->
                                            <div class="bps-grid-book-cover w-[114px] h-[158px] sm:w-[130px] sm:h-[180px] rounded-r-md rounded-l-xs bg-gradient-to-br from-[#143322] via-[#204a33] to-[#059669] p-3 text-white flex flex-col justify-between relative border-y border-r border-white/20 select-none">
                                                <!-- Spine shadow crease -->
                                                <div class="absolute inset-y-0 left-0 w-3 bg-gradient-to-r from-black/45 via-black/20 to-transparent pointer-events-none rounded-l-xs"></div>
                                                <!-- Gloss reflection -->
                                                <div class="absolute inset-0 bg-gradient-to-br from-white/20 via-transparent to-transparent pointer-events-none"></div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] font-black uppercase tracking-wider text-emerald-300 border-b border-white/20 pb-1">
                                                    <span>BPS KOLUT</span>
                                                    <i class="bi bi-award-fill text-xs text-teal-300"></i>
                                                </div>

                                                <div class="relative z-10 my-auto py-1">
                                                    <h4 class="text-xs sm:text-[13px] font-black leading-tight text-white drop-shadow-sm line-clamp-3">Panduan Teknis Pembinaan Desa Cantik</h4>
                                                    <p class="text-[9px] text-white/75 mt-0.5 line-clamp-1">Standar Metadata Statistik Sektoral Desa</p>
                                                </div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] text-white/80 border-t border-white/20 pt-1 font-mono">
                                                    <span>1109001.7408</span>
                                                </div>

                                                <!-- Book Pages Thickness on Right -->
                                                <div class="bps-grid-book-pages"></div>
                                            </div>
                                        </div>

                                        <!-- Badges / Tags on the Right Side (Sesuai Posisi Pita & Stiker pada Foto) -->
                                        <div class="flex flex-col items-start gap-2 z-20 flex-1 min-w-0">
                                            <!-- Upper Green Ribbon Tag (Sesuai Pita Hijau) -->
                                            <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#153823] text-[#86efac] border border-emerald-400/40 text-[10px] sm:text-[11px] font-black tracking-wider uppercase shadow-md">
                                                <i class="bi bi-star-fill text-emerald-400"></i> <span>PEDOMAN SDI</span>
                                            </div>

                                            <!-- Lower Discount-Style Sticker (Kotak Putih Tilted dengan Drop Shadow) -->
                                            <div class="inline-block bg-white text-slate-900 border border-slate-300 font-black text-xs sm:text-sm px-2.5 py-1 rounded-xs shadow-md transform -rotate-2">
                                                GRATIS • 96 HAL
                                            </div>

                                            <!-- Quick Action Buttons -->
                                            <div class="flex items-center gap-1.5 pt-0.5">
                                                <button type="button" onclick="window.openBpsBookModal('descan')" class="px-2.5 py-1 rounded-lg bg-[#3B4D3B] hover:bg-[#566B53] text-white text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105 active:scale-95" title="Buka Detail">
                                                    <i class="bi bi-info-circle text-xs"></i>
                                                    <span>Detail</span>
                                                </button>
                                                <a href="https://kolutkab.bps.go.id" target="_blank" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105" title="Unduh Dokumen PDF">
                                                    <i class="bi bi-file-earmark-pdf-fill text-xs"></i>
                                                    <span>PDF</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bps-catalog-card relative flex items-center justify-start gap-3 sm:gap-5 p-2 transition-all duration-300 w-fit mx-auto sm:mx-0 sm:justify-self-end lg:justify-self-end" data-bps-cat="kda-kec">
                                        <!-- Realistic 3D Standing Book Cover -->
                                        <div class="bps-grid-book-wrapper relative shrink-0 cursor-pointer" onclick="window.openBpsBookModal('kda-lasusua')" title="Klik untuk Buka Detail Bab">
                                            <!-- Numbered Circle Badge (seperti pada sudut atas foto referensi) -->
                                            <div class="absolute -top-3 -right-3 z-30 w-8 h-8 rounded-full bg-white border-2 border-[#1c402e] text-[#1c402e] font-black text-sm flex items-center justify-center shadow-lg">
                                                6
                                            </div>

                                            <!-- 3D Book Cover Volume -->
                                            <div class="bps-grid-book-cover w-[114px] h-[158px] sm:w-[130px] sm:h-[180px] rounded-r-md rounded-l-xs bg-gradient-to-br from-[#281145] via-[#431b70] to-[#7c3aed] p-3 text-white flex flex-col justify-between relative border-y border-r border-white/20 select-none">
                                                <!-- Spine shadow crease -->
                                                <div class="absolute inset-y-0 left-0 w-3 bg-gradient-to-r from-black/45 via-black/20 to-transparent pointer-events-none rounded-l-xs"></div>
                                                <!-- Gloss reflection -->
                                                <div class="absolute inset-0 bg-gradient-to-br from-white/20 via-transparent to-transparent pointer-events-none"></div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] font-black uppercase tracking-wider text-purple-300 border-b border-white/20 pb-1">
                                                    <span>BPS KOLUT</span>
                                                    <i class="bi bi-geo-alt-fill text-xs text-purple-300"></i>
                                                </div>

                                                <div class="relative z-10 my-auto py-1">
                                                    <h4 class="text-xs sm:text-[13px] font-black leading-tight text-white drop-shadow-sm line-clamp-3">Kecamatan Lasusua Dalam Angka 2024</h4>
                                                    <p class="text-[9px] text-white/75 mt-0.5 line-clamp-1">Profil Statistik Pusat Ibukota Kabupaten</p>
                                                </div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] text-white/80 border-t border-white/20 pt-1 font-mono">
                                                    <span>1102002.7408.010</span>
                                                </div>

                                                <!-- Book Pages Thickness on Right -->
                                                <div class="bps-grid-book-pages"></div>
                                            </div>
                                        </div>

                                        <!-- Badges / Tags on the Right Side (Sesuai Posisi Pita & Stiker pada Foto) -->
                                        <div class="flex flex-col items-start gap-2 z-20 flex-1 min-w-0">
                                            <!-- Upper Green Ribbon Tag (Sesuai Pita Hijau) -->
                                            <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#153823] text-[#86efac] border border-emerald-400/40 text-[10px] sm:text-[11px] font-black tracking-wider uppercase shadow-md">
                                                <i class="bi bi-geo-alt-fill text-emerald-400"></i> <span>IBUKOTA KAB.</span>
                                            </div>

                                            <!-- Lower Discount-Style Sticker (Kotak Putih Tilted dengan Drop Shadow) -->
                                            <div class="inline-block bg-white text-slate-900 border border-slate-300 font-black text-xs sm:text-sm px-2.5 py-1 rounded-xs shadow-md transform -rotate-2">
                                                GRATIS • 128 HAL
                                            </div>

                                            <!-- Quick Action Buttons -->
                                            <div class="flex items-center gap-1.5 pt-0.5">
                                                <button type="button" onclick="window.openBpsBookModal('kda-lasusua')" class="px-2.5 py-1 rounded-lg bg-[#3B4D3B] hover:bg-[#566B53] text-white text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105 active:scale-95" title="Buka Detail">
                                                    <i class="bi bi-info-circle text-xs"></i>
                                                    <span>Detail</span>
                                                </button>
                                                <a href="https://kolutkab.bps.go.id" target="_blank" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105" title="Unduh Dokumen PDF">
                                                    <i class="bi bi-file-earmark-pdf-fill text-xs"></i>
                                                    <span>PDF</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Row 3 (3 Buku dengan Pita Hijau Diagonal) -->
                            <div class="relative py-4 my-2">
                                <!-- Pita Hijau Diagonal Berlari Melintang di Belakang Buku -->
                                
                                <!-- Grid 3 Kolom untuk Baris Ini -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 relative z-10 w-full items-center">
                                    
                                    <div class="bps-catalog-card relative flex items-center justify-start gap-3 sm:gap-5 p-2 transition-all duration-300 w-fit mx-auto sm:mx-0 sm:justify-self-start lg:justify-self-start" data-bps-cat="kda-kec">
                                        <!-- Realistic 3D Standing Book Cover -->
                                        <div class="bps-grid-book-wrapper relative shrink-0 cursor-pointer" onclick="window.openBpsBookModal('kda-pakue')" title="Klik untuk Buka Detail Bab">
                                            <!-- Numbered Circle Badge (seperti pada sudut atas foto referensi) -->
                                            <div class="absolute -top-3 -right-3 z-30 w-8 h-8 rounded-full bg-white border-2 border-[#1c402e] text-[#1c402e] font-black text-sm flex items-center justify-center shadow-lg">
                                                7
                                            </div>

                                            <!-- 3D Book Cover Volume -->
                                            <div class="bps-grid-book-cover w-[114px] h-[158px] sm:w-[130px] sm:h-[180px] rounded-r-md rounded-l-xs bg-gradient-to-br from-[#192b3d] via-[#233f5c] to-[#0284c7] p-3 text-white flex flex-col justify-between relative border-y border-r border-white/20 select-none">
                                                <!-- Spine shadow crease -->
                                                <div class="absolute inset-y-0 left-0 w-3 bg-gradient-to-r from-black/45 via-black/20 to-transparent pointer-events-none rounded-l-xs"></div>
                                                <!-- Gloss reflection -->
                                                <div class="absolute inset-0 bg-gradient-to-br from-white/20 via-transparent to-transparent pointer-events-none"></div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] font-black uppercase tracking-wider text-sky-300 border-b border-white/20 pb-1">
                                                    <span>BPS KOLUT</span>
                                                    <i class="bi bi-water text-xs text-sky-300"></i>
                                                </div>

                                                <div class="relative z-10 my-auto py-1">
                                                    <h4 class="text-xs sm:text-[13px] font-black leading-tight text-white drop-shadow-sm line-clamp-3">Kecamatan Pakue Dalam Angka 2024</h4>
                                                    <p class="text-[9px] text-white/75 mt-0.5 line-clamp-1">Statistik Wilayah Utara & Perkebunan Kakao</p>
                                                </div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] text-white/80 border-t border-white/20 pt-1 font-mono">
                                                    <span>1102002.7408.020</span>
                                                </div>

                                                <!-- Book Pages Thickness on Right -->
                                                <div class="bps-grid-book-pages"></div>
                                            </div>
                                        </div>

                                        <!-- Badges / Tags on the Right Side (Sesuai Posisi Pita & Stiker pada Foto) -->
                                        <div class="flex flex-col items-start gap-2 z-20 flex-1 min-w-0">
                                            <!-- Upper Green Ribbon Tag (Sesuai Pita Hijau) -->
                                            <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#153823] text-[#86efac] border border-emerald-400/40 text-[10px] sm:text-[11px] font-black tracking-wider uppercase shadow-md">
                                                <i class="bi bi-compass text-emerald-400"></i> <span>WILAYAH UTARA</span>
                                            </div>

                                            <!-- Lower Discount-Style Sticker (Kotak Putih Tilted dengan Drop Shadow) -->
                                            <div class="inline-block bg-white text-slate-900 border border-slate-300 font-black text-xs sm:text-sm px-2.5 py-1 rounded-xs shadow-md transform -rotate-2">
                                                GRATIS • 108 HAL
                                            </div>

                                            <!-- Quick Action Buttons -->
                                            <div class="flex items-center gap-1.5 pt-0.5">
                                                <button type="button" onclick="window.openBpsBookModal('kda-pakue')" class="px-2.5 py-1 rounded-lg bg-[#3B4D3B] hover:bg-[#566B53] text-white text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105 active:scale-95" title="Buka Detail">
                                                    <i class="bi bi-info-circle text-xs"></i>
                                                    <span>Detail</span>
                                                </button>
                                                <a href="https://kolutkab.bps.go.id" target="_blank" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105" title="Unduh Dokumen PDF">
                                                    <i class="bi bi-file-earmark-pdf-fill text-xs"></i>
                                                    <span>PDF</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bps-catalog-card relative flex items-center justify-start gap-3 sm:gap-5 p-2 transition-all duration-300 w-fit mx-auto sm:mx-0 sm:justify-self-end lg:justify-self-center" data-bps-cat="kda-kec">
                                        <!-- Realistic 3D Standing Book Cover -->
                                        <div class="bps-grid-book-wrapper relative shrink-0 cursor-pointer" onclick="window.openBpsBookModal('kda-batuputih')" title="Klik untuk Buka Detail Bab">
                                            <!-- Numbered Circle Badge (seperti pada sudut atas foto referensi) -->
                                            <div class="absolute -top-3 -right-3 z-30 w-8 h-8 rounded-full bg-white border-2 border-[#1c402e] text-[#1c402e] font-black text-sm flex items-center justify-center shadow-lg">
                                                8
                                            </div>

                                            <!-- 3D Book Cover Volume -->
                                            <div class="bps-grid-book-cover w-[114px] h-[158px] sm:w-[130px] sm:h-[180px] rounded-r-md rounded-l-xs bg-gradient-to-br from-[#16332e] via-[#1c4f46] to-[#0d9488] p-3 text-white flex flex-col justify-between relative border-y border-r border-white/20 select-none">
                                                <!-- Spine shadow crease -->
                                                <div class="absolute inset-y-0 left-0 w-3 bg-gradient-to-r from-black/45 via-black/20 to-transparent pointer-events-none rounded-l-xs"></div>
                                                <!-- Gloss reflection -->
                                                <div class="absolute inset-0 bg-gradient-to-br from-white/20 via-transparent to-transparent pointer-events-none"></div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] font-black uppercase tracking-wider text-teal-300 border-b border-white/20 pb-1">
                                                    <span>BPS KOLUT</span>
                                                    <i class="bi bi-compass-fill text-xs text-teal-300"></i>
                                                </div>

                                                <div class="relative z-10 my-auto py-1">
                                                    <h4 class="text-xs sm:text-[13px] font-black leading-tight text-white drop-shadow-sm line-clamp-3">Kecamatan Batu Putih Dalam Angka 2024</h4>
                                                    <p class="text-[9px] text-white/75 mt-0.5 line-clamp-1">Statistik Pesisir Pantai & Hasil Bumi</p>
                                                </div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] text-white/80 border-t border-white/20 pt-1 font-mono">
                                                    <span>1102002.7408.030</span>
                                                </div>

                                                <!-- Book Pages Thickness on Right -->
                                                <div class="bps-grid-book-pages"></div>
                                            </div>
                                        </div>

                                        <!-- Badges / Tags on the Right Side (Sesuai Posisi Pita & Stiker pada Foto) -->
                                        <div class="flex flex-col items-start gap-2 z-20 flex-1 min-w-0">
                                            <!-- Upper Green Ribbon Tag (Sesuai Pita Hijau) -->
                                            <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#153823] text-[#86efac] border border-emerald-400/40 text-[10px] sm:text-[11px] font-black tracking-wider uppercase shadow-md">
                                                <i class="bi bi-tsunami text-emerald-400"></i> <span>PESISIR BONE</span>
                                            </div>

                                            <!-- Lower Discount-Style Sticker (Kotak Putih Tilted dengan Drop Shadow) -->
                                            <div class="inline-block bg-white text-slate-900 border border-slate-300 font-black text-xs sm:text-sm px-2.5 py-1 rounded-xs shadow-md transform -rotate-2">
                                                GRATIS • 102 HAL
                                            </div>

                                            <!-- Quick Action Buttons -->
                                            <div class="flex items-center gap-1.5 pt-0.5">
                                                <button type="button" onclick="window.openBpsBookModal('kda-batuputih')" class="px-2.5 py-1 rounded-lg bg-[#3B4D3B] hover:bg-[#566B53] text-white text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105 active:scale-95" title="Buka Detail">
                                                    <i class="bi bi-info-circle text-xs"></i>
                                                    <span>Detail</span>
                                                </button>
                                                <a href="https://kolutkab.bps.go.id" target="_blank" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105" title="Unduh Dokumen PDF">
                                                    <i class="bi bi-file-earmark-pdf-fill text-xs"></i>
                                                    <span>PDF</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bps-catalog-card relative flex items-center justify-start gap-3 sm:gap-5 p-2 transition-all duration-300 w-fit mx-auto sm:mx-0 sm:justify-self-start lg:justify-self-end" data-bps-cat="kda-kec">
                                        <!-- Realistic 3D Standing Book Cover -->
                                        <div class="bps-grid-book-wrapper relative shrink-0 cursor-pointer" onclick="window.openBpsBookModal('kda-ranteangin')" title="Klik untuk Buka Detail Bab">
                                            <!-- Numbered Circle Badge (seperti pada sudut atas foto referensi) -->
                                            <div class="absolute -top-3 -right-3 z-30 w-8 h-8 rounded-full bg-white border-2 border-[#1c402e] text-[#1c402e] font-black text-sm flex items-center justify-center shadow-lg">
                                                9
                                            </div>

                                            <!-- 3D Book Cover Volume -->
                                            <div class="bps-grid-book-cover w-[114px] h-[158px] sm:w-[130px] sm:h-[180px] rounded-r-md rounded-l-xs bg-gradient-to-br from-[#381f0f] via-[#542d13] to-[#b45309] p-3 text-white flex flex-col justify-between relative border-y border-r border-white/20 select-none">
                                                <!-- Spine shadow crease -->
                                                <div class="absolute inset-y-0 left-0 w-3 bg-gradient-to-r from-black/45 via-black/20 to-transparent pointer-events-none rounded-l-xs"></div>
                                                <!-- Gloss reflection -->
                                                <div class="absolute inset-0 bg-gradient-to-br from-white/20 via-transparent to-transparent pointer-events-none"></div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] font-black uppercase tracking-wider text-amber-300 border-b border-white/20 pb-1">
                                                    <span>BPS KOLUT</span>
                                                    <i class="bi bi-tree-fill text-xs text-amber-300"></i>
                                                </div>

                                                <div class="relative z-10 my-auto py-1">
                                                    <h4 class="text-xs sm:text-[13px] font-black leading-tight text-white drop-shadow-sm line-clamp-3">Kecamatan Rante Angin Dalam Angka 2024</h4>
                                                    <p class="text-[9px] text-white/75 mt-0.5 line-clamp-1">Sentra Pertanian Kakao & Komoditas Rakyat</p>
                                                </div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] text-white/80 border-t border-white/20 pt-1 font-mono">
                                                    <span>1102002.7408.040</span>
                                                </div>

                                                <!-- Book Pages Thickness on Right -->
                                                <div class="bps-grid-book-pages"></div>
                                            </div>
                                        </div>

                                        <!-- Badges / Tags on the Right Side (Sesuai Posisi Pita & Stiker pada Foto) -->
                                        <div class="flex flex-col items-start gap-2 z-20 flex-1 min-w-0">
                                            <!-- Upper Green Ribbon Tag (Sesuai Pita Hijau) -->
                                            <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#153823] text-[#86efac] border border-emerald-400/40 text-[10px] sm:text-[11px] font-black tracking-wider uppercase shadow-md">
                                                <i class="bi bi-flower2 text-emerald-400"></i> <span>SENTRA KAKAO</span>
                                            </div>

                                            <!-- Lower Discount-Style Sticker (Kotak Putih Tilted dengan Drop Shadow) -->
                                            <div class="inline-block bg-white text-slate-900 border border-slate-300 font-black text-xs sm:text-sm px-2.5 py-1 rounded-xs shadow-md transform -rotate-2">
                                                GRATIS • 98 HAL
                                            </div>

                                            <!-- Quick Action Buttons -->
                                            <div class="flex items-center gap-1.5 pt-0.5">
                                                <button type="button" onclick="window.openBpsBookModal('kda-ranteangin')" class="px-2.5 py-1 rounded-lg bg-[#3B4D3B] hover:bg-[#566B53] text-white text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105 active:scale-95" title="Buka Detail">
                                                    <i class="bi bi-info-circle text-xs"></i>
                                                    <span>Detail</span>
                                                </button>
                                                <a href="https://kolutkab.bps.go.id" target="_blank" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105" title="Unduh Dokumen PDF">
                                                    <i class="bi bi-file-earmark-pdf-fill text-xs"></i>
                                                    <span>PDF</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Row 4 (3 Buku dengan Pita Hijau Diagonal) -->
                            <div class="relative py-4 my-2">
                                <!-- Pita Hijau Diagonal Berlari Melintang di Belakang Buku -->
                                
                                <!-- Grid 3 Kolom untuk Baris Ini -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8 relative z-10 w-full items-center">
                                    
                                    <div class="bps-catalog-card relative flex items-center justify-start gap-3 sm:gap-5 p-2 transition-all duration-300 w-fit mx-auto sm:mx-0 sm:justify-self-end lg:justify-self-start" data-bps-cat="kda-kec">
                                        <!-- Realistic 3D Standing Book Cover -->
                                        <div class="bps-grid-book-wrapper relative shrink-0 cursor-pointer" onclick="window.openBpsBookModal('kda-kodeoha')" title="Klik untuk Buka Detail Bab">
                                            <!-- Numbered Circle Badge (seperti pada sudut atas foto referensi) -->
                                            <div class="absolute -top-3 -right-3 z-30 w-8 h-8 rounded-full bg-white border-2 border-[#1c402e] text-[#1c402e] font-black text-sm flex items-center justify-center shadow-lg">
                                                10
                                            </div>

                                            <!-- 3D Book Cover Volume -->
                                            <div class="bps-grid-book-cover w-[114px] h-[158px] sm:w-[130px] sm:h-[180px] rounded-r-md rounded-l-xs bg-gradient-to-br from-[#1b3320] via-[#264d2f] to-[#16a34a] p-3 text-white flex flex-col justify-between relative border-y border-r border-white/20 select-none">
                                                <!-- Spine shadow crease -->
                                                <div class="absolute inset-y-0 left-0 w-3 bg-gradient-to-r from-black/45 via-black/20 to-transparent pointer-events-none rounded-l-xs"></div>
                                                <!-- Gloss reflection -->
                                                <div class="absolute inset-0 bg-gradient-to-br from-white/20 via-transparent to-transparent pointer-events-none"></div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] font-black uppercase tracking-wider text-green-300 border-b border-white/20 pb-1">
                                                    <span>BPS KOLUT</span>
                                                    <i class="bi bi-flower1 text-xs text-green-300"></i>
                                                </div>

                                                <div class="relative z-10 my-auto py-1">
                                                    <h4 class="text-xs sm:text-[13px] font-black leading-tight text-white drop-shadow-sm line-clamp-3">Kecamatan Kodeoha Dalam Angka 2024</h4>
                                                    <p class="text-[9px] text-white/75 mt-0.5 line-clamp-1">Sentra Agribisnis, Kelapa & Nelayan</p>
                                                </div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] text-white/80 border-t border-white/20 pt-1 font-mono">
                                                    <span>1102002.7408.050</span>
                                                </div>

                                                <!-- Book Pages Thickness on Right -->
                                                <div class="bps-grid-book-pages"></div>
                                            </div>
                                        </div>

                                        <!-- Badges / Tags on the Right Side (Sesuai Posisi Pita & Stiker pada Foto) -->
                                        <div class="flex flex-col items-start gap-2 z-20 flex-1 min-w-0">
                                            <!-- Upper Green Ribbon Tag (Sesuai Pita Hijau) -->
                                            <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#153823] text-[#86efac] border border-emerald-400/40 text-[10px] sm:text-[11px] font-black tracking-wider uppercase shadow-md">
                                                <i class="bi bi-briefcase text-emerald-400"></i> <span>AGRIBISNIS</span>
                                            </div>

                                            <!-- Lower Discount-Style Sticker (Kotak Putih Tilted dengan Drop Shadow) -->
                                            <div class="inline-block bg-white text-slate-900 border border-slate-300 font-black text-xs sm:text-sm px-2.5 py-1 rounded-xs shadow-md transform -rotate-2">
                                                GRATIS • 114 HAL
                                            </div>

                                            <!-- Quick Action Buttons -->
                                            <div class="flex items-center gap-1.5 pt-0.5">
                                                <button type="button" onclick="window.openBpsBookModal('kda-kodeoha')" class="px-2.5 py-1 rounded-lg bg-[#3B4D3B] hover:bg-[#566B53] text-white text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105 active:scale-95" title="Buka Detail">
                                                    <i class="bi bi-info-circle text-xs"></i>
                                                    <span>Detail</span>
                                                </button>
                                                <a href="https://kolutkab.bps.go.id" target="_blank" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105" title="Unduh Dokumen PDF">
                                                    <i class="bi bi-file-earmark-pdf-fill text-xs"></i>
                                                    <span>PDF</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bps-catalog-card relative flex items-center justify-start gap-3 sm:gap-5 p-2 transition-all duration-300 w-fit mx-auto sm:mx-0 sm:justify-self-start lg:justify-self-center" data-bps-cat="statda">
                                        <!-- Realistic 3D Standing Book Cover -->
                                        <div class="bps-grid-book-wrapper relative shrink-0 cursor-pointer" onclick="window.openBpsBookModal('pdrb-kolut')" title="Klik untuk Buka Detail Bab">
                                            <!-- Numbered Circle Badge (seperti pada sudut atas foto referensi) -->
                                            <div class="absolute -top-3 -right-3 z-30 w-8 h-8 rounded-full bg-white border-2 border-[#1c402e] text-[#1c402e] font-black text-sm flex items-center justify-center shadow-lg">
                                                11
                                            </div>

                                            <!-- 3D Book Cover Volume -->
                                            <div class="bps-grid-book-cover w-[114px] h-[158px] sm:w-[130px] sm:h-[180px] rounded-r-md rounded-l-xs bg-gradient-to-br from-[#122833] via-[#173b4d] to-[#0891b2] p-3 text-white flex flex-col justify-between relative border-y border-r border-white/20 select-none">
                                                <!-- Spine shadow crease -->
                                                <div class="absolute inset-y-0 left-0 w-3 bg-gradient-to-r from-black/45 via-black/20 to-transparent pointer-events-none rounded-l-xs"></div>
                                                <!-- Gloss reflection -->
                                                <div class="absolute inset-0 bg-gradient-to-br from-white/20 via-transparent to-transparent pointer-events-none"></div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] font-black uppercase tracking-wider text-cyan-300 border-b border-white/20 pb-1">
                                                    <span>BPS KOLUT</span>
                                                    <i class="bi bi-cash-stack text-xs text-cyan-300"></i>
                                                </div>

                                                <div class="relative z-10 my-auto py-1">
                                                    <h4 class="text-xs sm:text-[13px] font-black leading-tight text-white drop-shadow-sm line-clamp-3">PDRB Kolaka Utara Menurut Lapangan Usaha</h4>
                                                    <p class="text-[9px] text-white/75 mt-0.5 line-clamp-1">Tinjauan Nilai Tambah & Pertumbuhan Ekonomi</p>
                                                </div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] text-white/80 border-t border-white/20 pt-1 font-mono">
                                                    <span>1105001.7408</span>
                                                </div>

                                                <!-- Book Pages Thickness on Right -->
                                                <div class="bps-grid-book-pages"></div>
                                            </div>
                                        </div>

                                        <!-- Badges / Tags on the Right Side (Sesuai Posisi Pita & Stiker pada Foto) -->
                                        <div class="flex flex-col items-start gap-2 z-20 flex-1 min-w-0">
                                            <!-- Upper Green Ribbon Tag (Sesuai Pita Hijau) -->
                                            <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#153823] text-[#86efac] border border-emerald-400/40 text-[10px] sm:text-[11px] font-black tracking-wider uppercase shadow-md">
                                                <i class="bi bi-currency-dollar text-emerald-400"></i> <span>PRODUK DOMESTIK</span>
                                            </div>

                                            <!-- Lower Discount-Style Sticker (Kotak Putih Tilted dengan Drop Shadow) -->
                                            <div class="inline-block bg-white text-slate-900 border border-slate-300 font-black text-xs sm:text-sm px-2.5 py-1 rounded-xs shadow-md transform -rotate-2">
                                                GRATIS • 156 HAL
                                            </div>

                                            <!-- Quick Action Buttons -->
                                            <div class="flex items-center gap-1.5 pt-0.5">
                                                <button type="button" onclick="window.openBpsBookModal('pdrb-kolut')" class="px-2.5 py-1 rounded-lg bg-[#3B4D3B] hover:bg-[#566B53] text-white text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105 active:scale-95" title="Buka Detail">
                                                    <i class="bi bi-info-circle text-xs"></i>
                                                    <span>Detail</span>
                                                </button>
                                                <a href="https://kolutkab.bps.go.id" target="_blank" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105" title="Unduh Dokumen PDF">
                                                    <i class="bi bi-file-earmark-pdf-fill text-xs"></i>
                                                    <span>PDF</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="bps-catalog-card relative flex items-center justify-start gap-3 sm:gap-5 p-2 transition-all duration-300 w-fit mx-auto sm:mx-0 sm:justify-self-end lg:justify-self-end" data-bps-cat="kesra">
                                        <!-- Realistic 3D Standing Book Cover -->
                                        <div class="bps-grid-book-wrapper relative shrink-0 cursor-pointer" onclick="window.openBpsBookModal('naker-kolut')" title="Klik untuk Buka Detail Bab">
                                            <!-- Numbered Circle Badge (seperti pada sudut atas foto referensi) -->
                                            <div class="absolute -top-3 -right-3 z-30 w-8 h-8 rounded-full bg-white border-2 border-[#1c402e] text-[#1c402e] font-black text-sm flex items-center justify-center shadow-lg">
                                                12
                                            </div>

                                            <!-- 3D Book Cover Volume -->
                                            <div class="bps-grid-book-cover w-[114px] h-[158px] sm:w-[130px] sm:h-[180px] rounded-r-md rounded-l-xs bg-gradient-to-br from-[#261333] via-[#3d1a54] to-[#9333ea] p-3 text-white flex flex-col justify-between relative border-y border-r border-white/20 select-none">
                                                <!-- Spine shadow crease -->
                                                <div class="absolute inset-y-0 left-0 w-3 bg-gradient-to-r from-black/45 via-black/20 to-transparent pointer-events-none rounded-l-xs"></div>
                                                <!-- Gloss reflection -->
                                                <div class="absolute inset-0 bg-gradient-to-br from-white/20 via-transparent to-transparent pointer-events-none"></div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] font-black uppercase tracking-wider text-purple-300 border-b border-white/20 pb-1">
                                                    <span>BPS KOLUT</span>
                                                    <i class="bi bi-person-badge-fill text-xs text-purple-300"></i>
                                                </div>

                                                <div class="relative z-10 my-auto py-1">
                                                    <h4 class="text-xs sm:text-[13px] font-black leading-tight text-white drop-shadow-sm line-clamp-3">Profil Ketenagakerjaan & Kemiskinan 2024</h4>
                                                    <p class="text-[9px] text-white/75 mt-0.5 line-clamp-1">Indikator Sakernas, Pengangguran & Garis Kemiskinan</p>
                                                </div>

                                                <div class="relative z-10 flex items-center justify-between text-[8px] text-white/80 border-t border-white/20 pt-1 font-mono">
                                                    <span>1107001.7408</span>
                                                </div>

                                                <!-- Book Pages Thickness on Right -->
                                                <div class="bps-grid-book-pages"></div>
                                            </div>
                                        </div>

                                        <!-- Badges / Tags on the Right Side (Sesuai Posisi Pita & Stiker pada Foto) -->
                                        <div class="flex flex-col items-start gap-2 z-20 flex-1 min-w-0">
                                            <!-- Upper Green Ribbon Tag (Sesuai Pita Hijau) -->
                                            <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded bg-[#153823] text-[#86efac] border border-emerald-400/40 text-[10px] sm:text-[11px] font-black tracking-wider uppercase shadow-md">
                                                <i class="bi bi-person-check text-emerald-400"></i> <span>SAKERNAS RESMI</span>
                                            </div>

                                            <!-- Lower Discount-Style Sticker (Kotak Putih Tilted dengan Drop Shadow) -->
                                            <div class="inline-block bg-white text-slate-900 border border-slate-300 font-black text-xs sm:text-sm px-2.5 py-1 rounded-xs shadow-md transform -rotate-2">
                                                GRATIS • 92 HAL
                                            </div>

                                            <!-- Quick Action Buttons -->
                                            <div class="flex items-center gap-1.5 pt-0.5">
                                                <button type="button" onclick="window.openBpsBookModal('naker-kolut')" class="px-2.5 py-1 rounded-lg bg-[#3B4D3B] hover:bg-[#566B53] text-white text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105 active:scale-95" title="Buka Detail">
                                                    <i class="bi bi-info-circle text-xs"></i>
                                                    <span>Detail</span>
                                                </button>
                                                <a href="https://kolutkab.bps.go.id" target="_blank" class="px-2 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 text-[10px] sm:text-xs font-bold shadow-xs transition flex items-center gap-1 cursor-pointer hover:scale-105" title="Unduh Dokumen PDF">
                                                    <i class="bi bi-file-earmark-pdf-fill text-xs"></i>
                                                    <span>PDF</span>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            </div>

                            <!-- Catatan Footer Katalog (Persis seperti catatan di bagian bawah foto referensi) -->
                            <div class="mt-10 pt-6 border-t border-slate-200/90 relative z-20 flex flex-col md:flex-row items-start md:items-center justify-between gap-4 bg-white/80 backdrop-blur-xs p-4 sm:p-5 rounded-2xl border border-slate-200 shadow-2xs">
                                <div class="space-y-1.5 text-xs font-semibold text-slate-700">
                                    <div class="flex items-center gap-2 text-emerald-900 font-bold">
                                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-600 inline-block shrink-0"></span>
                                        <span>Layanan Statistik Terpadu (PST): BPS Kabupaten Kolaka Utara (pst7408@bps.go.id)</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-slate-600">
                                        <span class="w-2.5 h-2.5 rounded-full bg-slate-400 inline-block shrink-0"></span>
                                        <span>Lokasi Kantor: Kompleks Perkantoran Pemkab Kolaka Utara, Lasusua, Sulawesi Tenggara.</span>
                                    </div>
                                </div>
                                <div class="shrink-0 self-start md:self-auto">
                                    <span class="px-3.5 py-1.5 rounded-full bg-emerald-100 text-emerald-900 font-extrabold text-[11px] inline-flex items-center gap-1.5 border border-emerald-300 shadow-2xs">
                                        <i class="bi bi-check-circle-fill text-emerald-600"></i> <span>100% AKSES TERBUKA &amp; GRATIS</span>
                                    </span>
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- 1. PANGGUNG 3D BUKU SPOTLIGHT SHOWROOM (SEPERTI MODEL PADA FOTO)     -->
                    <!-- ===================================================================== -->
                    <div id="bpsStageShowcaseSection" class="space-y-6">
                        
                        <!-- Panggung 3D Container (Responsive Desktop & Mobile) -->
                        <div id="bpsStageContainer" class="bps-stage-container py-8 sm:py-12 px-4 relative overflow-hidden" 
                             onmouseenter="window.handleBpsStageHover(true)" 
                             onmouseleave="window.handleBpsStageHover(false)"
                             onmousedown="window.handleBpsStageDragStart(event)"
                             ontouchstart="window.handleBpsStageTouchStart(event)"
                             ontouchend="window.handleBpsStageTouchEnd(event)">
                            
                            <!-- Studio Spotlights Beam -->
                            <div class="bps-spotlight-left"></div>
                            <div class="bps-spotlight-right"></div>
                            
                            <!-- Center Ambient Glow & Podium Base Platform -->
                            <div class="bps-stage-floor-glow"></div>
                            <div class="bps-podium-platform-base"></div>

                            <!-- Left & Right Arrow Buttons (Green Pine Theme) -->
                            <button type="button" onclick="window.rotateBpsStage(-1)" class="absolute left-3 sm:left-6 top-1/2 -translate-y-1/2 z-30 w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-white hover:bg-emerald-50 border border-emerald-900/20 text-[#3B4D3B] hover:text-[#204a32] hover:border-[#3B4D3B] flex items-center justify-center transition-all hover:scale-110 shadow-md cursor-pointer" title="Buku Sebelumnya"><i class="bi bi-chevron-left text-lg"></i></button>
                            <button type="button" onclick="window.rotateBpsStage(1)" class="absolute right-3 sm:right-6 top-1/2 -translate-y-1/2 z-30 w-10 h-10 sm:w-12 sm:h-12 rounded-2xl bg-white hover:bg-emerald-50 border border-emerald-900/20 text-[#3B4D3B] hover:text-[#204a32] hover:border-[#3B4D3B] flex items-center justify-center transition-all hover:scale-110 shadow-md cursor-pointer" title="Buku Berikutnya"><i class="bi bi-chevron-right text-lg"></i></button>

                            <!-- Track Berisi 6 Buku 3D -->
                            <div id="bpsBooksTrack" class="bps-books-track relative w-full">

                                <!-- BUKU 0: KOLAKA UTARA DALAM ANGKA 2025/2026 -->
                                <div class="bps-book-3d-item active" id="bpsBook3D-0" onclick="window.handleBpsBookClick(event, 0, 'kuda')">
                                    <div class="bps-book-pedestal"></div>
                                    <div class="bps-book-volume">
                                        <!-- Spine -->
                                        <div class="bps-book-spine bg-gradient-to-b from-[#0b2545] via-[#103b6b] to-[#07172b] border-r border-blue-400/30">
                                            <span class="text-[8px] font-black text-amber-400">BPS</span>
                                            <span class="bps-book-spine-text">Kolaka Utara Dalam Angka 2025/2026</span>
                                            <span class="text-[7px] text-blue-200">2026</span>
                                        </div>
                                        <!-- Cover -->
                                        <div class="bps-book-cover bg-gradient-to-br from-[#0b2545] via-[#103b6b] to-[#1e588f] text-white p-4 sm:p-5 flex flex-col justify-between">
                                            <div class="flex items-center justify-between border-b border-white/20 pb-2">
                                                <span class="text-[9px] font-extrabold tracking-widest text-emerald-300 uppercase">BPS KOLUT</span>
                                                <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[8px] font-black">2025/2026</span>
                                            </div>
                                            <div class="my-auto py-2">
                                                <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-base mb-2 shadow-inner"><i class="bi bi-bar-chart-fill text-white"></i></div>
                                                <div class="text-[10px] text-blue-200 font-bold uppercase tracking-wider">Kompilasi Tahunan</div>
                                                <h4 class="text-sm sm:text-base font-black leading-tight mt-0.5 text-white">Kabupaten Kolaka Utara Dalam Angka</h4>
                                                <p class="text-[9px] text-blue-100/80 mt-1 line-clamp-2">Sensus &amp; data makro 15 kecamatan terlengkap.</p>
                                            </div>
                                            <div class="flex items-center justify-between text-[8px] text-blue-200 border-t border-white/20 pt-2">
                                                <span>1102001.7408</span>
                                                <span class="font-extrabold text-emerald-300">486 Halaman</span>
                                            </div>
                                        </div>
                                        <div class="bps-book-pages-right"></div>
                                        <div class="bps-book-pages-top"></div>
                                    </div>
                                </div>

                                <!-- BUKU 1: STATISTIK DAERAH KOLAKA UTARA 2025 -->
                                <div class="bps-book-3d-item pos-right-1" id="bpsBook3D-1" onclick="window.handleBpsBookClick(event, 1, 'statda')">
                                    <div class="bps-book-pedestal"></div>
                                    <div class="bps-book-volume">
                                        <!-- Spine -->
                                        <div class="bps-book-spine bg-gradient-to-b from-[#0f2e22] via-[#1e4a37] to-[#0a1e16] border-r border-emerald-400/30">
                                            <span class="text-[8px] font-black text-emerald-400">BPS</span>
                                            <span class="bps-book-spine-text">Statistik Daerah Kolaka Utara 2025</span>
                                            <span class="text-[7px] text-emerald-200">2025</span>
                                        </div>
                                        <!-- Cover -->
                                        <div class="bps-book-cover bg-gradient-to-br from-[#0f2e22] via-[#1e4a37] to-[#115e43] text-white p-4 sm:p-5 flex flex-col justify-between">
                                            <div class="flex items-center justify-between border-b border-white/20 pb-2">
                                                <span class="text-[9px] font-extrabold tracking-widest text-teal-300 uppercase">BPS KOLUT</span>
                                                <span class="px-2 py-0.5 rounded-full bg-teal-500/20 text-teal-300 text-[8px] font-black">MAKRO</span>
                                            </div>
                                            <div class="my-auto py-2">
                                                <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-base mb-2 shadow-inner"><i class="bi bi-graph-up text-white"></i></div>
                                                <div class="text-[10px] text-teal-200 font-bold uppercase tracking-wider">Laporan Analitis</div>
                                                <h4 class="text-sm sm:text-base font-black leading-tight mt-0.5 text-white">Statistik Daerah Kolaka Utara 2025</h4>
                                                <p class="text-[9px] text-emerald-100/80 mt-1 line-clamp-2">Analisis deskriptif makroekonomi &amp; IPM daerah.</p>
                                            </div>
                                            <div class="flex items-center justify-between text-[8px] text-emerald-200 border-t border-white/20 pt-2">
                                                <span>1101002.7408</span>
                                                <span class="font-extrabold text-teal-300">58 Halaman</span>
                                            </div>
                                        </div>
                                        <div class="bps-book-pages-right"></div>
                                        <div class="bps-book-pages-top"></div>
                                    </div>
                                </div>

                                <!-- BUKU 2: INDIKATOR POTENSI DESA (PODES) 2025 -->
                                <div class="bps-book-3d-item pos-right-2" id="bpsBook3D-2" onclick="window.handleBpsBookClick(event, 2, 'podes')">
                                    <div class="bps-book-pedestal"></div>
                                    <div class="bps-book-volume">
                                        <!-- Spine -->
                                        <div class="bps-book-spine bg-gradient-to-b from-[#45260a] via-[#6d3e12] to-[#291605] border-r border-amber-400/30">
                                            <span class="text-[8px] font-black text-amber-300">BPS</span>
                                            <span class="bps-book-spine-text">Indikator Potensi Desa PODES 2025</span>
                                            <span class="text-[7px] text-amber-200">PODES</span>
                                        </div>
                                        <!-- Cover -->
                                        <div class="bps-book-cover bg-gradient-to-br from-[#45260a] via-[#6d3e12] to-[#925519] text-white p-4 sm:p-5 flex flex-col justify-between">
                                            <div class="flex items-center justify-between border-b border-white/20 pb-2">
                                                <span class="text-[9px] font-extrabold tracking-widest text-amber-300 uppercase">PODES 2025</span>
                                                <span class="px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-300 text-[8px] font-black">133 DESA</span>
                                            </div>
                                            <div class="my-auto py-2">
                                                <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-base mb-2 shadow-inner"><i class="bi bi-buildings-fill text-white"></i></div>
                                                <div class="text-[10px] text-amber-200 font-bold uppercase tracking-wider">Hasil Sensus Lengkap</div>
                                                <h4 class="text-sm sm:text-base font-black leading-tight mt-0.5 text-white">Potensi Desa (PODES) Kolaka Utara 2025</h4>
                                                <p class="text-[9px] text-amber-100/80 mt-1 line-clamp-2">Ketersediaan sarana, infrastruktur &amp; ekonomi desa.</p>
                                            </div>
                                            <div class="flex items-center justify-between text-[8px] text-amber-200 border-t border-white/20 pt-2">
                                                <span>1104003.7408</span>
                                                <span class="font-extrabold text-amber-300">312 Halaman</span>
                                            </div>
                                        </div>
                                        <div class="bps-book-pages-right"></div>
                                        <div class="bps-book-pages-top"></div>
                                    </div>
                                </div>

                                <!-- BUKU 3: INDIKATOR KESEJAHTERAAN RAKYAT 2025 -->
                                <div class="bps-book-3d-item pos-hidden" id="bpsBook3D-3" onclick="window.handleBpsBookClick(event, 3, 'kesra')">
                                    <div class="bps-book-pedestal"></div>
                                    <div class="bps-book-volume">
                                        <!-- Spine -->
                                        <div class="bps-book-spine bg-gradient-to-b from-[#3e0e1e] via-[#6b1431] to-[#250812] border-r border-rose-400/30">
                                            <span class="text-[8px] font-black text-rose-300">BPS</span>
                                            <span class="bps-book-spine-text">Indikator Kesra Kolaka Utara 2025</span>
                                            <span class="text-[7px] text-rose-200">KESRA</span>
                                        </div>
                                        <!-- Cover -->
                                        <div class="bps-book-cover bg-gradient-to-br from-[#3e0e1e] via-[#6b1431] to-[#881337] text-white p-4 sm:p-5 flex flex-col justify-between">
                                            <div class="flex items-center justify-between border-b border-white/20 pb-2">
                                                <span class="text-[9px] font-extrabold tracking-widest text-rose-300 uppercase">SUSENAS 2025</span>
                                                <span class="px-2 py-0.5 rounded-full bg-rose-500/20 text-rose-300 text-[8px] font-black">SOSIAL</span>
                                            </div>
                                            <div class="my-auto py-2">
                                                <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-base mb-2 shadow-inner"><i class="bi bi-people-fill text-white"></i></div>
                                                <div class="text-[10px] text-rose-200 font-bold uppercase tracking-wider">Kesejahteraan Rakyat</div>
                                                <h4 class="text-sm sm:text-base font-black leading-tight mt-0.5 text-white">Indikator Kesejahteraan Kolaka Utara 2025</h4>
                                                <p class="text-[9px] text-rose-100/80 mt-1 line-clamp-2">Pola konsumsi, sanitasi &amp; kualitas hidup.</p>
                                            </div>
                                            <div class="flex items-center justify-between text-[8px] text-rose-200 border-t border-white/20 pt-2">
                                                <span>1103002.7408</span>
                                                <span class="font-extrabold text-rose-300">124 Halaman</span>
                                            </div>
                                        </div>
                                        <div class="bps-book-pages-right"></div>
                                        <div class="bps-book-pages-top"></div>
                                    </div>
                                </div>

                                <!-- BUKU 4: BUKU PANDUAN TEKNIS DESA CANTIK -->
                                <div class="bps-book-3d-item pos-left-2" id="bpsBook3D-4" onclick="window.handleBpsBookClick(event, 4, 'descan')">
                                    <div class="bps-book-pedestal"></div>
                                    <div class="bps-book-volume">
                                        <!-- Spine -->
                                        <div class="bps-book-spine bg-gradient-to-b from-[#0d2a1d] via-[#1a4a35] to-[#071911] border-r border-emerald-400/30">
                                            <span class="text-[8px] font-black text-emerald-300">BPS</span>
                                            <span class="bps-book-spine-text">Panduan Teknis Desa Cantik 2025</span>
                                            <span class="text-[7px] text-emerald-200">DESCAN</span>
                                        </div>
                                        <!-- Cover -->
                                        <div class="bps-book-cover bg-gradient-to-br from-[#0d2a1d] via-[#1a4a35] to-[#256f50] text-white p-4 sm:p-5 flex flex-col justify-between">
                                            <div class="flex items-center justify-between border-b border-white/20 pb-2">
                                                <span class="text-[9px] font-extrabold tracking-widest text-emerald-300 uppercase">DESA CANTIK</span>
                                                <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[8px] font-black">PEDOMAN</span>
                                            </div>
                                            <div class="my-auto py-2">
                                                <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-base mb-2 shadow-inner"><i class="bi bi-patch-check-fill text-white"></i></div>
                                                <div class="text-[10px] text-emerald-200 font-bold uppercase tracking-wider">Pedoman Pembinaan</div>
                                                <h4 class="text-sm sm:text-base font-black leading-tight mt-0.5 text-white">Panduan Teknis Desa Cantik (DESCAN)</h4>
                                                <p class="text-[9px] text-emerald-100/80 mt-1 line-clamp-2">Kerangka kerja agen statistik tingkat desa.</p>
                                            </div>
                                            <div class="flex items-center justify-between text-[8px] text-emerald-200 border-t border-white/20 pt-2">
                                                <span>1109001.7408</span>
                                                <span class="font-extrabold text-emerald-300">96 Halaman</span>
                                            </div>
                                        </div>
                                        <div class="bps-book-pages-right"></div>
                                        <div class="bps-book-pages-top"></div>
                                    </div>
                                </div>

                                <!-- BUKU 5: SERI KECAMATAN DALAM ANGKA (15 JILID) -->
                                <div class="bps-book-3d-item pos-left-1" id="bpsBook3D-5" onclick="window.handleBpsBookClick(event, 5, 'kda-kec')">
                                    <div class="bps-book-pedestal"></div>
                                    <div class="bps-book-volume">
                                        <!-- Spine -->
                                        <div class="bps-book-spine bg-gradient-to-b from-[#24103a] via-[#3e1b64] to-[#140822] border-r border-purple-400/30">
                                            <span class="text-[8px] font-black text-purple-300">BPS</span>
                                            <span class="bps-book-spine-text">Seri Kecamatan Dalam Angka 2025</span>
                                            <span class="text-[7px] text-purple-200">15 JILID</span>
                                        </div>
                                        <!-- Cover -->
                                        <div class="bps-book-cover bg-gradient-to-br from-[#24103a] via-[#3e1b64] to-[#581c87] text-white p-4 sm:p-5 flex flex-col justify-between">
                                            <div class="flex items-center justify-between border-b border-white/20 pb-2">
                                                <span class="text-[9px] font-extrabold tracking-widest text-purple-300 uppercase">15 KECAMATAN</span>
                                                <span class="px-2 py-0.5 rounded-full bg-purple-500/20 text-purple-300 text-[8px] font-black">SERIAL</span>
                                            </div>
                                            <div class="my-auto py-2">
                                                <div class="w-9 h-9 rounded-xl bg-white/10 flex items-center justify-center text-base mb-2 shadow-inner"><i class="bi bi-map-fill text-white"></i></div>
                                                <div class="text-[10px] text-purple-200 font-bold uppercase tracking-wider">Statistik Kewilayahan</div>
                                                <h4 class="text-sm sm:text-base font-black leading-tight mt-0.5 text-white">Kecamatan Dalam Angka 2025 (15 Jilid)</h4>
                                                <p class="text-[9px] text-purple-100/80 mt-1 line-clamp-2">Detail statistik spesifik per kecamatan &amp; dusun.</p>
                                            </div>
                                            <div class="flex items-center justify-between text-[8px] text-purple-200 border-t border-white/20 pt-2">
                                                <span>1102002.7408</span>
                                                <span class="font-extrabold text-purple-300">15 Jilid Buku</span>
                                            </div>
                                        </div>
                                        <div class="bps-book-pages-right"></div>
                                        <div class="bps-book-pages-top"></div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- ===================================================================== -->
                        <!-- SPOTLIGHT INSPECTOR PANEL (DI BAWAH PANGGUNG 3D)                       -->
                        <!-- ===================================================================== -->
                        <div id="bpsBookInspectorCard" class="bg-white rounded-3xl p-6 sm:p-8 border border-emerald-900/15 shadow-sm transition-all duration-300">
                            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                                <div class="space-y-3 max-w-3xl">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span id="inspectorBadge" class="px-3 py-1 rounded-full bg-emerald-50 text-[#3B4D3B] border border-emerald-200/80 text-[10px] font-black uppercase tracking-wider">
                                            Buku Tahunan Pokok
                                        </span>
                                        <span id="inspectorReleaseDate" class="text-xs font-bold text-[#3B4D3B] bg-emerald-50/80 px-2.5 py-0.5 rounded-full border border-emerald-200/60">
                                            Rilis: 28 Februari 2025
                                        </span>
                                        <span id="inspectorPages" class="text-xs font-bold text-[#3B4D3B] bg-emerald-50/80 px-2.5 py-0.5 rounded-full border border-emerald-200/60">
                                            486 Halaman
                                        </span>
                                    </div>
                                    <h3 id="inspectorTitle" class="text-xl sm:text-2xl font-black text-slate-900 leading-tight">
                                        Kabupaten Kolaka Utara Dalam Angka 2025
                                    </h3>
                                    <p id="inspectorDesc" class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                                        Publikasi tahunan komprehensif yang menyajikan data statistik makro dan sektoral wilayah Kabupaten Kolaka Utara. Meliputi keadaan geografi dan iklim, pemerintahan daerah, kependudukan dan ketenagakerjaan, sosial dan kesejahteraan rakyat, pertanian tanaman pangan dan perkebunan kakao, perindustrian dan energi, perdagangan, serta Produk Domestik Regional Bruto (PDRB).
                                    </p>
                                    <div class="flex items-center gap-4 text-xs font-semibold text-slate-500 pt-1">
                                        <div><span class="text-slate-400">No. Katalog:</span> <strong id="inspectorPubNo" class="text-slate-700 font-mono">1102001.7408</strong></div>
                                        <div>•</div>
                                        <div><span class="text-slate-400">Standar:</span> <strong id="inspectorIssn" class="text-slate-700 font-mono">ISSN: 0215-6032</strong></div>
                                    </div>
                                </div>

                                <!-- Action Buttons & Step Dots -->
                                <div class="flex flex-col sm:flex-row lg:flex-col items-stretch lg:items-end justify-between gap-4 shrink-0">
                                    <div class="flex items-center gap-2.5">
                                        <button type="button" onclick="window.openBpsBookModal(window.bpsStageBooks[window.bpsStageCurrentIdx].key)" class="flex-1 sm:flex-none px-5 py-3 rounded-2xl bg-[#3B4D3B] hover:bg-[#566B53] text-white font-extrabold text-xs shadow-sm transition flex items-center justify-center gap-2 cursor-pointer hover:scale-105 active:scale-95">
                                            <i class="bi bi-book-half text-sm"></i>
                                            <span>Buka Detail &amp; Bab</span>
                                        </button>
                                        <a id="inspectorDownloadBtn" href="https://kolutkab.bps.go.id" target="_blank" class="flex-1 sm:flex-none px-4 py-3 rounded-2xl bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 font-bold text-xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                                            <i class="bi bi-file-earmark-pdf-fill text-sm"></i>
                                            <span>Unduh PDF</span>
                                        </a>
                                    </div>

                                    <!-- 6 Step Dots Navigation -->
                                    <div class="flex items-center gap-2 justify-center lg:justify-end pt-1" id="bpsStageDots">
                                        <!-- Rendered dynamically via JS -->
                                    </div>
                                </div>
                            </div>
                        </div>
</div>

                    </div>

                    </div>

                <!-- Bottom Navigation Button for Page 5 -->
                <div class="flex items-center justify-end pt-6 border-t border-slate-200">
                    <a href="/portal" onclick="window.onNavClick(event, 1, '/portal')" class="px-6 py-2.5 rounded-xl bg-[#3B4D3B] hover:bg-[#566B53] text-white font-bold text-xs sm:text-sm shadow-sm transition-all flex items-center gap-2 cursor-pointer">
                        <span>Kembali ke Halaman 1: Beranda</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                    </a>
                </div>
            </div>
        </section>

        <!-- ============================================================== -->
        <!-- MODAL PRATINJAU BUKU RESMI BPS KOLAKA UTARA                    -->
        <!-- ============================================================== -->
        <div id="bpsBookPreviewModal" class="fixed inset-0 z-50 hidden items-center justify-center p-3 sm:p-6 bg-slate-950/80 backdrop-blur-sm overflow-y-auto">
            <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden my-6 flex flex-col max-h-[90vh] animate-in fade-in zoom-in duration-200">
                <div id="bpsBookModalHeader" class="bg-gradient-to-r from-[#173824] via-[#204a32] to-[#142e1f] text-white p-5 sm:p-6 flex items-center justify-between shrink-0 border-b border-emerald-500/20">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-xl shrink-0"><i class="bi bi-journal-bookmark-fill text-xl"></i></div>
                        <div>
                            <span id="bpsBookModalBadge" class="text-[10px] font-black uppercase tracking-wider text-emerald-300">PUBLIKASI RESMI BPS</span>
                            <h3 id="bpsBookModalTitle" class="text-base sm:text-lg font-black leading-tight text-white mt-0.5">Judul Buku</h3>
                        </div>
                    </div>
                    <button type="button" onclick="window.closeBpsBookModal()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-sm font-bold transition cursor-pointer" title="Tutup Modal"><i class="bi bi-x-lg text-xs"></i></button>
                </div>
                <div class="p-6 space-y-4 overflow-y-auto flex-1 text-slate-700 text-xs sm:text-sm">
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 p-3 bg-slate-50 rounded-2xl border border-slate-200 text-[11px]">
                        <div><span class="text-slate-400 block font-bold">Katalog BPS</span><b id="bpsBookModalKatalog">-</b></div>
                        <div><span class="text-slate-400 block font-bold">No. Publikasi</span><b id="bpsBookModalPubNo">-</b></div>
                        <div><span class="text-slate-400 block font-bold">Rilis</span><b id="bpsBookModalRilis">-</b></div>
                        <div><span class="text-slate-400 block font-bold">Halaman</span><b id="bpsBookModalHal">-</b></div>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-sm text-slate-900 mb-1">Ringkasan Eksekutif</h4>
                        <p id="bpsBookModalDesc" class="leading-relaxed text-slate-600">Deskripsi ringkasan buku.</p>
                    </div>
                    <div>
                        <h4 class="font-extrabold text-sm text-slate-900 mb-2">Struktur Konten &amp; Bab Utama</h4>
                        <ul id="bpsBookModalChapters" class="space-y-1.5 text-xs text-slate-600 list-disc list-inside bg-emerald-50/50 p-4 rounded-2xl border border-emerald-100">
                            <!-- Populated via JS -->
                        </ul>
                    </div>
                </div>
                <div class="p-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between gap-3 shrink-0">
                    <span class="text-[11px] text-slate-500 font-medium hidden sm:inline">BPS Kabupaten Kolaka Utara © 2026</span>
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <button type="button" onclick="window.closeBpsBookModal()" class="flex-1 sm:flex-none px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold text-xs transition cursor-pointer">
                            Tutup
                        </button>
                        <a id="bpsBookModalDownloadBtn" href="https://kolutkab.bps.go.id" target="_blank" class="flex-1 sm:flex-none px-5 py-2 rounded-xl bg-[#3B4D3B] hover:bg-[#566B53] text-white font-bold text-xs shadow-sm transition flex items-center justify-center gap-1.5 cursor-pointer"><i class="bi bi-file-earmark-pdf-fill text-sm"></i> <span>Unduh / Akses Resmi</span></a>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <!-- FOOTER RESMI -->
    <footer class="bg-white border-t border-slate-200 py-8 text-xs text-slate-500">
        <div class="max-w-[1720px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <span class="font-extrabold text-slate-700">Desa Madani Kolaka Utara</span>
                <span>•</span>
                <span>Portal Satu Data Desa © 2026</span>
            </div>
            <div>
                Kolaborasi antara Pemerintah Daerah Kabupaten Kolaka Utara dan BPS Kabupaten Kolaka Utara
            </div>
        </div>
    </footer>

    <!-- FLOATING NALADANI AI BUTTON -->
    <button onclick="window.togglePusatBantuan()" id="btnFloatingHelp" title="Naladani — Asisten Data &amp; Informasi Desa Madani" class="fixed bottom-6 right-6 z-[9990] bg-[#3B4D3B] hover:bg-[#566B53] text-white pl-3 pr-4 py-2.5 rounded-2xl shadow-xl flex items-center gap-2 font-bold text-xs transition-all hover:scale-105 cursor-pointer">
        <img src="/images/ai_mascot_bps.png" alt="Naladani" class="w-6 h-6 object-contain">
        <span>Tanya Naladani</span>
    </button>

    <!-- MODAL NALADANI (DOCKED DI ATAS TOMBOL DENGAN GENIE TRANSITION) -->
    <style>
        .simadan-genie-panel {
            transform-origin: calc(100% - 36px) calc(100% + 26px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translate(16px, 34px) scale(0.08, 0.03) skewX(-12deg);
            transition: transform 360ms cubic-bezier(0.55, 0, 0.85, 0.2), opacity 220ms ease, visibility 360ms;
            will-change: transform, opacity;
        }
        .simadan-genie-panel[data-open="true"] {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translate(0, 0) scale(1, 1) skewX(0deg);
            transition: transform 420ms cubic-bezier(0.22, 1.24, 0.36, 1), opacity 240ms ease, visibility 0ms;
        }
    </style>
    <div id="modalPusatBantuan" data-open="false" class="simadan-genie-panel fixed bottom-20 right-4 sm:right-6 z-[10000] w-[calc(100vw-2rem)] sm:w-[410px] max-h-[76vh] bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col">
            <!-- Header -->
            <div class="px-5 py-4 bg-gradient-to-r from-[#2D3E2D] via-[#3B4D3B] to-[#2D3E2D] text-white flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <img src="/images/ai_mascot_bps.png" alt="Logo AI Desa Madani" class="w-11 h-11 object-contain shrink-0">
                    <div>
                        <h3 class="font-extrabold text-sm sm:text-base leading-tight tracking-tight">Naladani</h3>
                        <p class="text-[11px] text-emerald-100/85">Asisten Data &amp; Informasi Desa Madani</p>
                    </div>
                </div>
                <button type="button" onclick="window.togglePusatBantuan()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition cursor-pointer" aria-label="Tutup Pusat Bantuan">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Tab Switcher -->
            <div class="px-5 pt-3 pb-2 border-b border-slate-200 bg-slate-50/70 flex items-center gap-2 shrink-0">
                <button type="button" id="tabHelpAiBtn" onclick="window.switchPusatBantuanTab('ai')" class="px-3.5 py-1.5 rounded-xl bg-[#3B4D3B] text-white text-xs font-bold transition cursor-pointer">
                    Tanya AI Data
                </button>
                <button type="button" id="tabHelpGuideBtn" onclick="window.switchPusatBantuanTab('guide')" class="px-3.5 py-1.5 rounded-xl bg-white text-slate-600 hover:bg-slate-100 border border-slate-200 text-xs font-bold transition cursor-pointer">
                    Kontak &amp; Panduan
                </button>
            </div>

            <!-- Tab 1: Tanya AI Data -->
            <div id="tabHelpAiPane" class="flex-1 flex flex-col min-h-0">
                <!-- Quick Prompts -->
                <div class="px-5 py-2.5 border-b border-slate-100 bg-white flex items-center gap-1.5 overflow-x-auto scrollbar-none shrink-0">
                    <button type="button" onclick="window.askPusatBantuanPreset('Berapa jumlah penduduk Desa Sulaho?')" class="px-2.5 py-1 rounded-full bg-emerald-50 hover:bg-emerald-100 text-[#3B4D3B] border border-emerald-200/80 text-[10.5px] font-bold whitespace-nowrap cursor-pointer transition">Penduduk Sulaho</button>
                    <button type="button" onclick="window.askPusatBantuanPreset('Desa mana di Lasusua yang punya SMA?')" class="px-2.5 py-1 rounded-full bg-emerald-50 hover:bg-emerald-100 text-[#3B4D3B] border border-emerald-200/80 text-[10.5px] font-bold whitespace-nowrap cursor-pointer transition">SMA di Lasusua</button>
                    <button type="button" onclick="window.askPusatBantuanPreset('Berapa luas wilayah dan jumlah dusun Kecamatan Wawo?')" class="px-2.5 py-1 rounded-full bg-emerald-50 hover:bg-emerald-100 text-[#3B4D3B] border border-emerald-200/80 text-[10.5px] font-bold whitespace-nowrap cursor-pointer transition">Luas &amp; Dusun Wawo</button>
                    <button type="button" onclick="window.askPusatBantuanPreset('Bagaimana alur pretest dan sertifikat DESCAN?')" class="px-2.5 py-1 rounded-full bg-emerald-50 hover:bg-emerald-100 text-[#3B4D3B] border border-emerald-200/80 text-[10.5px] font-bold whitespace-nowrap cursor-pointer transition">Alur DESCAN</button>
                </div>

                <!-- Messages Container -->
                <div id="pusatBantuanChatList" class="flex-1 overflow-y-auto p-4 sm:p-5 space-y-3 bg-slate-50/50 text-xs">
                    <div class="flex items-start gap-2.5">
                        <img src="/images/ai_mascot_bps.png" alt="AI" class="w-8 h-8 object-contain shrink-0 mt-0.5">
                        <div class="bg-white border border-slate-200/90 rounded-2xl rounded-tl-sm px-3.5 py-2.5 text-slate-700 shadow-2xs max-w-[88%] leading-relaxed">
                            Halo! Saya <strong>Naladani</strong> (Asisten Data &amp; Informasi Desa Madani) Kabupaten Kolaka Utara. Tanyakan apa saja tentang data <strong>12 sektor PODES 2025</strong> (penduduk, pendidikan, kesehatan, ekonomi, infrastruktur, bencana, dusun, luas wilayah) atau panduan <strong>DESCAN</strong>.
                        </div>
                    </div>
                </div>

                <!-- Chat Input -->
                <form onsubmit="window.submitPusatBantuanAi(event)" class="p-3.5 sm:p-4 bg-white border-t border-slate-200 flex items-center gap-2 shrink-0">
                    <input type="text" id="pusatBantuanAiInput" maxlength="500" placeholder="Tulis pertanyaan (mis. jumlah UMKM di Porehu)..." class="flex-1 px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#3B4D3B]/20 focus:border-[#3B4D3B]">
                    <button type="submit" id="pusatBantuanAiSendBtn" class="px-4 py-2.5 rounded-xl bg-[#3B4D3B] hover:bg-[#566B53] text-white font-bold text-xs transition flex items-center gap-1.5 cursor-pointer shrink-0">
                        <span>Kirim</span>
                        <i class="bi bi-send-fill text-[11px]"></i>
                    </button>
                </form>
            </div>

            <!-- Tab 2: Kontak & Panduan -->
            <div id="tabHelpGuidePane" class="hidden p-5 sm:p-6 space-y-3 text-xs text-slate-600 overflow-y-auto">
                <p>Silakan hubungi tim sekretariat Satu Data BPS Kolaka Utara jika Anda membutuhkan asistensi pengisian kuesioner atau integrasi dataset desa:</p>
                <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200 space-y-1.5">
                    <div class="flex justify-between"><span class="font-semibold text-slate-700">Email:</span><span>bps7408@bps.go.id</span></div>
                    <div class="flex justify-between"><span class="font-semibold text-slate-700">Alamat:</span><span>Lasusua, Kab. Kolaka Utara</span></div>
                    <div class="flex justify-between"><span class="font-semibold text-slate-700">Layanan:</span><span>Senin - Jumat (08.00 - 16.00 WITA)</span></div>
                </div>
                <div class="pt-2">
                    <button type="button" onclick="window.togglePusatBantuan()" class="w-full py-2.5 rounded-xl bg-[#3B4D3B] text-white font-bold text-xs hover:bg-[#566B53] transition-all cursor-pointer">Tutup</button>
                </div>
            </div>
    </div>

    <script>
    (function () {
        window.switchPusatBantuanTab = function (tab) {
            const aiBtn = document.getElementById('tabHelpAiBtn');
            const guideBtn = document.getElementById('tabHelpGuideBtn');
            const aiPane = document.getElementById('tabHelpAiPane');
            const guidePane = document.getElementById('tabHelpGuidePane');
            const activeCls = 'px-3.5 py-1.5 rounded-xl bg-[#3B4D3B] text-white text-xs font-bold transition cursor-pointer';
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
                row.innerHTML = `<div class="bg-[#3B4D3B] text-white rounded-2xl rounded-tr-sm px-3.5 py-2.5 max-w-[85%] shadow-2xs leading-relaxed">${escapeHelpHtml(text)}</div>`;
            } else {
                row.className = 'flex items-start gap-2.5';
                const badge = metaLabel ? `<div class="mt-2 pt-1.5 border-t border-slate-100 text-[10px] font-bold text-emerald-700">${escapeHelpHtml(metaLabel)}</div>` : '';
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
            const loadingRow = appendHelpMessage('ai', 'Mencari data terbaru...');
            if (sendBtn) sendBtn.disabled = true;

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch('/api/pusat-bantuan/ask', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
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
    })();
    </script>

    <!-- MODAL 15 KECAMATAN -->
    <div id="modalKecamatanList" class="fixed inset-0 z-[10000] bg-black/40 backdrop-blur-xs hidden items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-xl w-full p-6 shadow-2xl border border-slate-200 relative">
            <button onclick="window.toggleKecamatanModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 p-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-[#3B4D3B] flex items-center justify-center font-bold text-lg"><i class="bi bi-map-fill"></i></div>
                <div>
                    <h3 class="font-extrabold text-base text-slate-900">Daftar {{ $liveKecamatanCount }} Kecamatan Kolaka Utara</h3>
                    <p class="text-xs text-slate-500">Pilih kecamatan untuk langsung menuju data spasial atau agregat</p>
                </div>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2 text-xs">
                @php
                    $kecList = count($liveKecamatanPayload) > 0
                        ? array_values(array_filter(array_map(static fn (array $item): string => (string) ($item['nama'] ?? ''), $liveKecamatanPayload)))
                        : ['Tolala', 'Porehu', 'Batu Putih', 'Pakue Utara', 'Pakue Tengah', 'Pakue', 'Watunohu', 'Tiwu', 'Ngapa', 'Kodeoha', 'Katoi', 'Lasusua', 'Lambai', 'Rante Angin', 'Wawo'];
                @endphp
                @foreach($kecList as $kItem)
                    <button onclick="window.selectKecamatanFromModal('{{ $kItem }}')" class="p-2.5 rounded-xl bg-slate-50 hover:bg-emerald-50 hover:text-[#3B4D3B] border border-slate-200 text-left font-bold transition flex items-center justify-between">
                        <span>{{ $kItem }}</span>
                        <span class="text-[10px] text-slate-400">→</span>
                    </button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- JAVASCRIPT MASTER: PAGE SWITCHER & APP LOGIC -->
    <script>
    // 1. Metadata for SVG Hover & Click
    window.SVG_KEC_META = {"svg-kec-lasusua": {"nama": "Lasusua", "kode": "74.08.01", "pop": 26729, "imk": 237, "pln": 8463, "desa": 12, "sekolah": 54, "faskes": 41, "bumdes": 13, "potensi": "Pusat Perdagangan, Jasa, Perikanan Tangkap & Wisata Bahari", "komoditas": "Kakao, Ikan Cakalang, Kuliner Bahari, Olahan Cokelat"}, "svg-kec-pakue": {"nama": "Pakue", "kode": "74.08.02", "pop": 10757, "imk": 86, "pln": 2927, "desa": 11, "sekolah": 24, "faskes": 15, "bumdes": 9, "potensi": "Budidaya Tambak Udang & Bandeng, Perkebunan Kakao", "komoditas": "Udang Windu, Ikan Bandeng, Kakao, Kelapa Kopra"}, "svg-kec-batuputih": {"nama": "Batu Putih", "kode": "74.08.03", "pop": 9229, "imk": 226, "pln": 2379, "desa": 11, "sekolah": 27, "faskes": 20, "bumdes": 12, "potensi": "Perikanan Tangkap, Perkebunan Kelapa & Potensi Bahari", "komoditas": "Ikan Karang, Kelapa Dalam, Kakao, Cengkeh"}, "svg-kec-ranteangin": {"nama": "Rante Angin", "kode": "74.08.04", "pop": 6161, "imk": 39, "pln": 1673, "desa": 7, "sekolah": 16, "faskes": 11, "bumdes": 4, "potensi": "Perkebunan Kakao Rakyat & Padi Sawah Irigasi", "komoditas": "Biji Kakao, Beras Sawah, Ternak Sapi"}, "svg-kec-kodeoha": {"nama": "Kodeoha", "kode": "74.08.05", "pop": 11592, "imk": 234, "pln": 2960, "desa": 12, "sekolah": 30, "faskes": 15, "bumdes": 17, "potensi": "Sentra Utama Kakao Fermentasi & Perikanan Pesisir", "komoditas": "Kakao Super, Padi Sawah, Rumput Laut, Udang"}, "svg-kec-ngapa": {"nama": "Ngapa", "kode": "74.08.06", "pop": 17256, "imk": 502, "pln": 3353, "desa": 12, "sekolah": 25, "faskes": 21, "bumdes": 13, "potensi": "Lumbung Pangan (Padi/Jagung) & Perkebunan Kakao", "komoditas": "Beras Organik, Jagung Hibrida, Kakao, Peternakan"}, "svg-kec-wawo": {"nama": "Wawo", "kode": "74.08.07", "pop": 7188, "imk": 25, "pln": 1883, "desa": 7, "sekolah": 17, "faskes": 10, "bumdes": 9, "potensi": "Agrowisata Danau Biru & Perkebunan Cengkeh/Kopi", "komoditas": "Cengkeh, Kopi Robusta, Kakao, Pariwisata Alam"}, "svg-kec-lambai": {"nama": "Lambai", "kode": "74.08.08", "pop": 7195, "imk": 107, "pln": 1936, "desa": 7, "sekolah": 18, "faskes": 11, "bumdes": 7, "potensi": "Perkebunan Cengkeh, Minyak Nilam & Kakao", "komoditas": "Minyak Nilam, Bunga Cengkeh Kering, Kakao"}, "svg-kec-watunohu": {"nama": "Watunohu", "kode": "74.08.09", "pop": 7279, "imk": 64, "pln": 2107, "desa": 8, "sekolah": 18, "faskes": 11, "bumdes": 8, "potensi": "Hortikultura Sayur-Buah & Perkebunan Kakao", "komoditas": "Sayuran Dataran, Pisang, Kakao, Ternak Kambing"}, "svg-kec-pakuetengah": {"nama": "Pakue Tengah", "kode": "74.08.10", "pop": 7738, "imk": 49, "pln": 2089, "desa": 10, "sekolah": 27, "faskes": 14, "bumdes": 7, "potensi": "Pariwisata Bahari Pasir Putih & Perkebunan Kakao", "komoditas": "Kelapa, Kakao, Ikan Tongkol/Tenggiri"}, "svg-kec-pakueutara": {"nama": "Pakue Utara", "kode": "74.08.11", "pop": 8402, "imk": 257, "pln": 2212, "desa": 9, "sekolah": 22, "faskes": 16, "bumdes": 14, "potensi": "Perikanan Tangkap & Kelapa Kopra", "komoditas": "Ikan Layang, Kopra Putih, Kakao"}, "svg-kec-porehu": {"nama": "Porehu", "kode": "74.08.12", "pop": 6822, "imk": 1440, "pln": 1615, "desa": 8, "sekolah": 22, "faskes": 11, "bumdes": 8, "potensi": "Perkebunan Cengkeh, Kopi & Wisata Alam Air Terjun", "komoditas": "Cengkeh Grade A, Kopi Organik, Madu Hutan"}, "svg-kec-katoi": {"nama": "Katoi", "kode": "74.08.13", "pop": 7408, "imk": 71, "pln": 1877, "desa": 6, "sekolah": 17, "faskes": 11, "bumdes": 11, "potensi": "Kampung Nelayan Pesisir & Sentra Kakao", "komoditas": "Ikan Teri, Kakao, Olahan Ikan Asin, Kelapa"}, "svg-kec-tiwu": {"nama": "Tiwu", "kode": "74.08.14", "pop": 4849, "imk": 194, "pln": 1449, "desa": 7, "sekolah": 15, "faskes": 7, "bumdes": 8, "potensi": "Perkebunan Kakao, Kelapa & Rumput Laut", "komoditas": "Kakao, Rumput Laut Eucheuma, Kelapa"}, "svg-kec-tolala": {"nama": "Tolala", "kode": "74.08.15", "pop": 4087, "imk": 91, "pln": 1154, "desa": 6, "sekolah": 15, "faskes": 9, "bumdes": 6, "potensi": "Perikanan Bahari Teluk Bone & Hasil Hutan", "komoditas": "Ikan Tuna/Cakalang, Madu Lebah Liar, Kakao"}};

    // Sync live Kecamatan names/metadata into SVG map & metadata
    if (Array.isArray(window.LIVE_KECAMATAN_MASTER)) {
        const collapseKecName = (s) => String(s || '').trim().toUpperCase().replace(/[\s_-]+/g, '');
        Object.keys(window.SVG_KEC_META).forEach((svgId) => {
            const meta = window.SVG_KEC_META[svgId];
            const matchedLive = window.LIVE_KECAMATAN_MASTER.find((lk) => {
                const candidates = [lk.nama, lk.base_key, ...(Array.isArray(lk.aliases) ? lk.aliases : [])].filter(Boolean).map(collapseKecName);
                return (lk.kode && meta.kode && String(lk.kode).trim() === String(meta.kode).trim()) || candidates.includes(collapseKecName(meta.nama));
            });
            if (matchedLive && matchedLive.nama) {
                meta.nama = matchedLive.nama;
                if (matchedLive.potensi_utama) meta.potensi = matchedLive.potensi_utama;
                if (matchedLive.komoditas) meta.komoditas = matchedLive.komoditas;
                const svgGroup = document.getElementById(svgId);
                if (svgGroup) {
                    svgGroup.setAttribute('data-kec', matchedLive.nama);
                    const textEl = svgGroup.querySelector('text');
                    if (textEl) textEl.textContent = matchedLive.nama;
                    const titleEl = svgGroup.querySelector('title');
                    if (titleEl) titleEl.textContent = `Kecamatan ${matchedLive.nama} (Klik untuk eksplorasi di WebGIS)`;
                }
            }
        });
    }
    window.CURRENT_PORTAL_PAGE = {{ $curPage }};

    // 2. SVG Map Hover Handler
    window.onSvgKecHover = function(kecId) {
        const meta = window.SVG_KEC_META[kecId];
        if (!meta) return;
        const elBadge = document.getElementById('svgKecFloatingText');
        if (elBadge) {
            elBadge.innerHTML = `<strong class="text-slate-900 font-extrabold">Kecamatan ${meta.nama}</strong> • <span class="text-[#3B4D3B] font-bold">${Number(meta.pop || 0).toLocaleString('id-ID')} Jiwa</span> • <span class="text-amber-600 font-bold">${meta.imk || 0} IMK</span> • <span class="text-slate-500">${meta.desa || '-'} Desa/Kel</span>`;
        }
        const elNama = document.getElementById('svgKecNama');
        const elKode = document.getElementById('svgKecKode');
        const elPop = document.getElementById('svgKecPop');
        const elPln = document.getElementById('svgKecPln');
        const elImk = document.getElementById('svgKecImk');
        const elDesa = document.getElementById('svgKecDesaCount');
        const elPotensi = document.getElementById('svgKecPotensi');

        if (elNama) elNama.innerText = 'Kecamatan ' + meta.nama;
        if (elKode) elKode.innerText = 'KODE: ' + (meta.kode || '-');
        if (elPop) elPop.innerText = Number(meta.pop || 0).toLocaleString('id-ID') + ' Jiwa';
        if (elPln) elPln.innerText = Number(meta.pln || 0).toLocaleString('id-ID') + ' KK';
        if (elImk) elImk.innerText = Number(meta.imk || 0).toLocaleString('id-ID') + ' Unit';
        if (elDesa) elDesa.innerText = (meta.desa || '-') + ' Desa/Kel';
        if (elPotensi) elPotensi.innerText = meta.potensi || '-';
    };

    window.onSvgKecLeave = function() {
        const elBadge = document.getElementById('svgKecFloatingText');
        if (elBadge) {
            elBadge.innerHTML = 'Klik salah satu kecamatan untuk buka di Peta WebGIS';
        }
    };

    // 3. SVG Map Click Handler
    window.onSvgKecClick = function(kecId) {
        const meta = window.SVG_KEC_META[kecId];
        if (!meta) return;
        window.switchPortalPage(3, '/portal/peta');
        setTimeout(function() {
            if (window.PresisiEngine && typeof window.PresisiEngine.selectKecamatan === 'function') {
                window.PresisiEngine.selectKecamatan(meta.nama);
            }
        }, 200);
    };

    // 4. Client-side Navigation Handler
    window.onNavClick = function(event, pageNum, url, subTab) {
        if (event && event.preventDefault) event.preventDefault();
        window.switchPortalPage(pageNum, url, subTab);
    };

    // 5. 5-Page Switcher with Instant Toggle & History State
    window.switchPortalPage = function(pageNum, newUrl, subTab) {
        pageNum = parseInt(pageNum) || 1;
        if (pageNum < 1) pageNum = 1;
        if (pageNum > 5) pageNum = 5;
        if (pageNum === 4) {
            window.location.href = "/descan";
            return;
        }
        window.CURRENT_PORTAL_PAGE = pageNum;

        // Toggle active class on page sections
        for (let i = 1; i <= 5; i++) {
            const p = document.getElementById('portalPage' + i);
            const navLink = document.getElementById('navLinkPage' + i);
            const mNav = document.getElementById('mNav' + i);

            if (p) {
                if (i === pageNum) {
                    p.classList.add('active');
                } else {
                    p.classList.remove('active');
                }
            }

            if (navLink) {
                if (i === pageNum) {
                    navLink.className = 'portal-nav-link hover:text-[#3B4D3B] transition py-1 relative active';
                } else {
                    navLink.className = 'portal-nav-link hover:text-[#3B4D3B] transition py-1 relative';
                }
            }

            if (mNav) {
                if (i === pageNum) {
                    mNav.className = 'whitespace-nowrap px-3 py-1 rounded-full bg-[#3B4D3B] text-white';
                } else {
                    mNav.className = 'whitespace-nowrap px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200';
                }
            }
        }

        // Subtab handling for Page 5 (Madani vs Publikasi)
        if (pageNum === 5) {
            let targetSub = subTab;
            if (!targetSub && newUrl) {
                targetSub = newUrl.includes('publikasi') ? 'publikasi' : 'madani';
            }
            if (!targetSub) {
                const path = window.location.pathname.toLowerCase();
                targetSub = path.includes('publikasi') ? 'publikasi' : 'madani';
            }
            window.switchTentangTab(targetSub, false);
        }

        // Update browser URL without full reload
        const defaultUrls = ['', '/portal', '/portal/peta', '/portal/peta', '/portal/desa-cantik', '/portal/tentang'];
        let targetUrl = newUrl;
        if (!targetUrl) {
            if (pageNum === 5) {
                targetUrl = (subTab === 'publikasi') ? '/portal/publikasi' : '/portal/tentang';
            } else {
                targetUrl = defaultUrls[pageNum];
            }
        }
        if (history.pushState) {
            history.pushState({ page: pageNum, sub: subTab || 'madani' }, '', targetUrl);
        }

        // Scroll window to top
        window.scrollTo({ top: 0, behavior: 'smooth' });

        // Special Initializations per Page

        if (pageNum === 2) {
            setTimeout(function() {
                if (typeof window.initExplorer === 'function') {
                    window.initExplorer();
                }
                if (typeof window.triggerSummaryCountUp === 'function') {
                    window.triggerSummaryCountUp();
                }
            }, 60);
        } else if (pageNum === 3) {
            setTimeout(function() {
                if (window.PresisiEngine) {
                    if (typeof window.PresisiEngine.init === 'function') window.PresisiEngine.init();
                    if (typeof window.PresisiEngine.invalidateMapSize === 'function') window.PresisiEngine.invalidateMapSize();
                }
            }, 150);
        }

        };

    // Subtab switcher inside Page 5 (Madani vs Publikasi)
    window.switchTentangTab = function(tabKey, pushHistory = true) {
        tabKey = (tabKey === 'publikasi') ? 'publikasi' : 'madani';
        const subMadani = document.getElementById('subViewMadani');
        const subPublikasi = document.getElementById('subViewPublikasi');
        const pillMadani = document.getElementById('subPillMadani');
        const pillPublikasi = document.getElementById('subPillPublikasi');
        const mNav5 = document.getElementById('mNav5');
        const mNav5Pub = document.getElementById('mNav5Publikasi');

        if (tabKey === 'publikasi') {
            if (subMadani) subMadani.classList.add('hidden');
            if (subPublikasi) subPublikasi.classList.remove('hidden');
            if (pillMadani) pillMadani.classList.add('hidden');
            if (pillPublikasi) pillPublikasi.classList.remove('hidden');
            if (mNav5) mNav5.className = 'whitespace-nowrap px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200';
            if (mNav5Pub) mNav5Pub.className = 'whitespace-nowrap px-3 py-1 rounded-full bg-[#3B4D3B] text-white';
            if (pushHistory && history.pushState && window.CURRENT_PORTAL_PAGE === 5) {
                history.pushState({ page: 5, sub: 'publikasi' }, '', '/portal/publikasi');
            }
        } else {
            // Default: 'madani'
            if (subMadani) subMadani.classList.remove('hidden');
            if (subPublikasi) subPublikasi.classList.add('hidden');
            if (pillMadani) pillMadani.classList.remove('hidden');
            if (pillPublikasi) pillPublikasi.classList.add('hidden');
            if (mNav5) mNav5.className = 'whitespace-nowrap px-3 py-1 rounded-full bg-[#3B4D3B] text-white';
            if (mNav5Pub) mNav5Pub.className = 'whitespace-nowrap px-3 py-1 rounded-full bg-slate-100 hover:bg-slate-200';
            if (pushHistory && history.pushState && window.CURRENT_PORTAL_PAGE === 5) {
                history.pushState({ page: 5, sub: 'madani' }, '', '/portal/tentang');
            }
        }
    };

    // 5b. BPS Publications Catalog Modal & Filter
    window.bpsBooksDatabase = undefined;

    
    // =========================================================================
    // 5c. 3D BOOK STAGE AUTOMATION ENGINE (SNAZZY SPOTLIGHT STAGE SHOWROOM)
    // =========================================================================
    window.bpsStageBooks = [
        { 
            key: 'kuda', 
            title: 'Kabupaten Kolaka Utara Dalam Angka 2025/2026', 
            badge: 'Publikasi Utama BPS', 
            badgeColor: 'bg-emerald-50 text-[#3B4D3B] border border-emerald-200/80', 
            releaseDate: 'Rilis: 28 Feb 2025', 
            pages: '486 Halaman', 
            pubNo: '1102001.7408', 
            issn: 'ISSN: 0215-6032', 
            category: 'kuda', 
            desc: 'Publikasi tahunan komprehensif yang menyajikan data statistik makro dan sektoral wilayah Kabupaten Kolaka Utara. Meliputi keadaan geografi dan iklim, pemerintahan daerah, perkembangan kependudukan dan ketenagakerjaan, sosial dan kesejahteraan rakyat, pertanian tanaman pangan dan perkebunan kakao, perindustrian dan energi, perdagangan, serta Produk Domestik Regional Bruto (PDRB).', 
            link: 'https://kolutkab.bps.go.id' 
        },
        { 
            key: 'statda', 
            title: 'Statistik Daerah Kabupaten Kolaka Utara 2025', 
            badge: 'Analisis Makro Daerah', 
            badgeColor: 'bg-emerald-50 text-[#3B4D3B] border border-emerald-200/80', 
            releaseDate: 'Rilis: 15 Nov 2025', 
            pages: '58 Halaman', 
            pubNo: '1101002.7408', 
            issn: 'ISSN: 2338-7610', 
            category: 'statda', 
            desc: 'Analisis deskriptif indikator-indikator terpilih yang menggambarkan kondisi pembangunan daerah Kabupaten Kolaka Utara secara visual melalui infografis, narasi ringkas, dan tabel komparasi antar-waktu. Sangat berguna bagi para perencana dan pemangku kebijakan publik daerah.', 
            link: 'https://kolutkab.bps.go.id' 
        },
        { 
            key: 'podes', 
            title: 'Potensi Desa (PODES) Kabupaten Kolaka Utara 2025', 
            badge: 'Hasil Sensus Lengkap', 
            badgeColor: 'bg-emerald-50 text-[#3B4D3B] border border-emerald-200/80', 
            releaseDate: 'Rilis: 20 Jan 2025', 
            pages: '312 Halaman', 
            pubNo: '1104003.7408', 
            issn: 'ISBN: 978-602-5819-21-4', 
            category: 'podes', 
            desc: 'Buku rujukan utama fondasi data portal Desa Madani. Memuat hasil pendataan sensus potensi 127 Desa dan 6 Kelurahan di 15 Kecamatan Kabupaten Kolaka Utara. Mencakup ketersediaan fasilitas sosial ekonomi, infrastruktur dasar, aksesibilitas jalan, sanitasi, potensi kebencanaan, dan tata kelola aparatur desa.', 
            link: 'https://kolutkab.bps.go.id' 
        },
        { 
            key: 'kesra', 
            title: 'Indikator Kesejahteraan Rakyat Kolaka Utara 2025', 
            badge: 'Kesejahteraan Sosial (SUSENAS)', 
            badgeColor: 'bg-emerald-50 text-[#3B4D3B] border border-emerald-200/80', 
            releaseDate: 'Rilis: 10 Des 2025', 
            pages: '124 Halaman', 
            pubNo: '1103002.7408', 
            issn: 'ISSN: 2477-183X', 
            category: 'kesra', 
            desc: 'Potret komprehensif derajat kesehatan, angka partisipasi sekolah (APM/APK), ketenagakerjaan, pola pengeluaran konsumsi pangan/non-pangan, serta kelayakan hunian penduduk Kolaka Utara bersumber dari Survei Sosial Ekonomi Nasional (SUSENAS).', 
            link: 'https://kolutkab.bps.go.id' 
        },
        { 
            key: 'descan', 
            title: 'Panduan Teknis Pembinaan Desa Cantik (DESCAN)', 
            badge: 'Pedoman Teknis BPS', 
            badgeColor: 'bg-emerald-50 text-[#3B4D3B] border border-emerald-200/80', 
            releaseDate: 'Rilis: 15 Mei 2025', 
            pages: '96 Halaman', 
            pubNo: '1109001.7408', 
            issn: 'Pedoman Pembinaan BPS', 
            category: 'descan', 
            desc: 'Petunjuk teknis resmi bagi agen statistik desa dan operator sistem dalam pengumpulan, validasi, pengolahan, dan penyajian data statistik sektoral desa berstandar Satu Data Indonesia (SDI).', 
            link: 'https://kolutkab.bps.go.id' 
        },
        { 
            key: 'kda-kec', 
            title: 'Kecamatan Dalam Angka 2025 (15 Jilid Kompilasi)', 
            badge: 'Statistik 15 Kewilayahan', 
            badgeColor: 'bg-emerald-50 text-[#3B4D3B] border border-emerald-200/80', 
            releaseDate: 'Rilis: 26 Sep 2025', 
            pages: '15 Jilid Buku', 
            pubNo: '1102002.7408', 
            issn: 'ISSN: 2615-112X', 
            category: 'kda-kec', 
            desc: 'Serial lengkap 15 jilid data mikro kewilayahan untuk Kecamatan Lasusua, Kodeoha, Tiwu, Ngapa, Wawo, Lambai, Ranteangin, Pakue, Pakue Tengah, Pakue Utara, Batu Putih, Porehu, Tolala, Katoi, dan Watunohu.', 
            link: 'https://kolutkab.bps.go.id' 
        }
    ];

    window.bpsStageCurrentIdx = 0;
    window.bpsStageAutoplayTimer = null;
    window.isBpsStageHovered = false;
    window.isBpsStageDragging = false;
    window.bpsStageStartX = 0;
    window.isBpsStageAutoplayActive = true;

    // Render 3D Stage Cards & Inspector Info
    window.updateBpsStageBooks = function() {
        const total = window.bpsStageBooks.length;
        const current = window.bpsStageCurrentIdx;

        for (let i = 0; i < total; i++) {
            const el = document.getElementById('bpsBook3D-' + i);
            if (!el) continue;

            el.classList.remove('active', 'pos-right-1', 'pos-left-1', 'pos-right-2', 'pos-left-2', 'pos-hidden');
            let diff = i - current;

            // Handle circular wrapping for 6 items
            if (diff > total / 2) diff -= total;
            if (diff < -total / 2) diff += total;

            if (diff === 0) {
                el.classList.add('active');
            } else if (diff === 1) {
                el.classList.add('pos-right-1');
            } else if (diff === -1) {
                el.classList.add('pos-left-1');
            } else if (diff === 2) {
                el.classList.add('pos-right-2');
            } else if (diff === -2) {
                el.classList.add('pos-left-2');
            } else {
                el.classList.add('pos-hidden');
            }
        }

        // Update Inspector Card
        const book = window.bpsStageBooks[current];
        if (book) {
            const bBadge = document.getElementById('inspectorBadge');
            const bRel = document.getElementById('inspectorReleaseDate');
            const bPages = document.getElementById('inspectorPages');
            const bTitle = document.getElementById('inspectorTitle');
            const bDesc = document.getElementById('inspectorDesc');
            const bPubNo = document.getElementById('inspectorPubNo');
            const bIssn = document.getElementById('inspectorIssn');
            const bDl = document.getElementById('inspectorDownloadBtn');

            if (bBadge) {
                bBadge.innerText = book.badge;
                bBadge.className = 'px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider ' + book.badgeColor;
            }
            if (bRel) bRel.innerText = book.releaseDate;
            if (bPages) bPages.innerText = book.pages;
            if (bTitle) bTitle.innerText = book.title;
            if (bDesc) bDesc.innerText = book.desc;
            if (bPubNo) bPubNo.innerText = book.pubNo;
            if (bIssn) bIssn.innerText = book.issn;
            if (bDl) bDl.href = book.link;
        }

        // Update Dots Indicator
        const dotsContainer = document.getElementById('bpsStageDots');
        if (dotsContainer) {
            dotsContainer.innerHTML = window.bpsStageBooks.map((b, i) => `
                <button type="button" onclick="window.goToBpsStage(${i})" 
                        class="h-2.5 rounded-full transition-all duration-300 cursor-pointer ${i === current ? 'w-8 bg-[#3B4D3B]' : 'w-2.5 bg-slate-300 hover:bg-slate-400'}" 
                        title="${b.title}">
                </button>
            `).join('');
        }
    };

    // Rotate 3D Stage (+1 forward / -1 backward)
    window.rotateBpsStage = function(direction) {
        const total = window.bpsStageBooks.length;
        window.bpsStageCurrentIdx = (window.bpsStageCurrentIdx + direction + total) % total;
        window.updateBpsStageBooks();
    };

    window.goToBpsStage = function(index) {
        window.bpsStageCurrentIdx = index;
        window.updateBpsStageBooks();
    };

    // Autoplay Controls ("model automation di nama desa cantik")
    window.startBpsStageAutoplay = function() {
        window.stopBpsStageAutoplay();
        if (!window.isBpsStageAutoplayActive) return;
        window.bpsStageAutoplayTimer = setInterval(() => {
            if (!window.isBpsStageHovered && !window.isBpsStageDragging && window.isBpsStageAutoplayActive) {
                window.rotateBpsStage(1);
            }
        }, 3800);
    };

    window.stopBpsStageAutoplay = function() {
        if (window.bpsStageAutoplayTimer) {
            clearInterval(window.bpsStageAutoplayTimer);
            window.bpsStageAutoplayTimer = null;
        }
    };

    window.toggleBpsStageAutoplay = function() {
        window.isBpsStageAutoplayActive = !window.isBpsStageAutoplayActive;
        const icon = document.getElementById('iconStageMotion');
        const text = document.getElementById('textStageMotion');

        if (window.isBpsStageAutoplayActive) {
            if (icon) icon.innerText = '⏸️';
            if (text) text.innerText = 'Jeda Gerak';
            window.startBpsStageAutoplay();
        } else {
            if (icon) icon.innerText = '▶️';
            if (text) text.innerText = 'Putar Otomatis';
            window.stopBpsStageAutoplay();
        }
    };

    window.handleBpsStageHover = function(isHover) {
        window.isBpsStageHovered = isHover;
        if (isHover) {
            window.stopBpsStageAutoplay();
        } else if (window.isBpsStageAutoplayActive) {
            window.startBpsStageAutoplay();
        }
    };

    // Drag gestures for desktop mouse
    window.handleBpsStageDragStart = function(e) {
        window.isBpsStageDragging = true;
        window.bpsStageStartX = e.clientX;
        const handleDragEnd = function(upEvt) {
            if (!window.isBpsStageDragging) return;
            window.isBpsStageDragging = false;
            document.removeEventListener('mouseup', handleDragEnd);
            const deltaX = upEvt.clientX - window.bpsStageStartX;
            if (deltaX < -40) {
                window.rotateBpsStage(1);
            } else if (deltaX > 40) {
                window.rotateBpsStage(-1);
            }
        };
        document.addEventListener('mouseup', handleDragEnd);
    };

    // Touch gestures for mobile HP
    window.handleBpsStageTouchStart = function(e) {
        if (e.touches.length > 0) {
            window.bpsStageStartX = e.touches[0].clientX;
            window.isBpsStageDragging = true;
        }
    };

    window.handleBpsStageTouchEnd = function(e) {
        if (!window.isBpsStageDragging) return;
        window.isBpsStageDragging = false;
        if (e.changedTouches.length > 0) {
            const deltaX = e.changedTouches[0].clientX - window.bpsStageStartX;
            if (deltaX < -35) {
                window.rotateBpsStage(1);
            } else if (deltaX > 35) {
                window.rotateBpsStage(-1);
            }
        }
    };

    // Click on book: if active, open detail modal; if side book, bring to center
    window.handleBpsBookClick = function(event, index, key) {
        if (index === window.bpsStageCurrentIdx) {
            window.openBpsBookModal(key);
        } else {
            window.goToBpsStage(index);
        }
    };

    // View Mode Toggle (3D Stage vs Grid View)
    // Filter Dropdown Handlers
    window.toggleBpsFilterDropdown = function(event) {
        if (event) event.stopPropagation();
        const menu = document.getElementById('menuBpsFilterDropdown');
        const arrow = document.getElementById('iconFilterDropdownArrow');
        if (menu) {
            const isHidden = menu.classList.contains('hidden');
            if (isHidden) {
                menu.classList.remove('hidden');
                if (arrow) arrow.style.transform = 'rotate(180deg)';
            } else {
                menu.classList.add('hidden');
                if (arrow) arrow.style.transform = 'rotate(0deg)';
            }
        }
    };

    window.applyBpsFilter = function(category, label) {
        const labelEl = document.getElementById('labelActiveFilter');
        if (labelEl) labelEl.innerText = 'Filter: ' + label;

        const menu = document.getElementById('menuBpsFilterDropdown');
        const arrow = document.getElementById('iconFilterDropdownArrow');
        if (menu) menu.classList.add('hidden');
        if (arrow) arrow.style.transform = 'rotate(0deg)';

        // 1. Filter in Model Grid (Katalog Buku)
        const gridCards = document.querySelectorAll('.bps-catalog-card');
        gridCards.forEach(card => {
            const cardCat = card.getAttribute('data-bps-cat');
            if (category === 'all' || cardCat === category || (category === 'kda-kec' && cardCat && cardCat.startsWith('kda'))) {
                card.style.opacity = '1';
                card.style.transform = 'scale(1)';
                card.style.filter = 'none';
            } else {
                card.style.opacity = '0.35';
                card.style.transform = 'scale(0.96)';
                card.style.filter = 'grayscale(60%)';
            }
        });

        // 2. Also navigate 3D Stage to matching book
        if (window.bpsStageBooks) {
            const targetIdx = window.bpsStageBooks.findIndex(b => b.category === category || (category === 'kda-kec' && b.category === 'kda-kec'));
            if (targetIdx !== -1) {
                window.goToBpsStage(targetIdx);
            }
        }
    };

    // Close filter dropdown on outside click
    document.addEventListener('click', function(e) {
        const wrapper = document.getElementById('bpsFilterDropdownWrapper');
        const menu = document.getElementById('menuBpsFilterDropdown');
        const arrow = document.getElementById('iconFilterDropdownArrow');
        if (wrapper && menu && !wrapper.contains(e.target)) {
            menu.classList.add('hidden');
            if (arrow) arrow.style.transform = 'rotate(0deg)';
        }
    });

    window.toggleBpsViewMode = function(mode) {
        const stageSection = document.getElementById('bpsStageShowcaseSection');
        const gridSection = document.getElementById('bpsCatalogueGridSection');
        const btn3D = document.getElementById('btnViewMode3D');
        const btnGrid = document.getElementById('btnViewModeGrid');

        if (mode === '3d') {
            if (stageSection) stageSection.classList.remove('hidden');
            if (gridSection) gridSection.classList.add('hidden');
            
            if (btn3D) {
                btn3D.className = 'px-4 py-2 rounded-xl text-xs sm:text-sm font-black transition-all bg-[#3B4D3B] text-white shadow-xs cursor-pointer flex items-center gap-1.5';
            }
            if (btnGrid) {
                btnGrid.className = 'px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all text-slate-600 hover:text-slate-900 cursor-pointer flex items-center gap-1.5';
            }

            window.updateBpsStageBooks();
            window.isBpsStageAutoplayActive = true;
            window.startBpsStageAutoplay();
        } else {
            // Default: 'grid'
            if (stageSection) stageSection.classList.add('hidden');
            if (gridSection) gridSection.classList.remove('hidden');
            
            if (btnGrid) {
                btnGrid.className = 'px-4 py-2 rounded-xl text-xs sm:text-sm font-black transition-all bg-[#3B4D3B] text-white shadow-xs cursor-pointer flex items-center gap-1.5';
            }
            if (btn3D) {
                btn3D.className = 'px-4 py-2 rounded-xl text-xs sm:text-sm font-bold transition-all text-slate-600 hover:text-slate-900 cursor-pointer flex items-center gap-1.5';
            }

            window.stopBpsStageAutoplay();
        }
    };

    window.openBpsBookModal = function(bookKey) {
        let book = (window.bpsBooksDatabase && window.bpsBooksDatabase[bookKey]) || null;
        if (!book && window.bpsStageBooks) {
            const found = window.bpsStageBooks.find(b => b.key === bookKey);
            if (found) {
                book = {
                    title: found.title,
                    badge: found.badge,
                    badgeColor: found.badgeColor || 'bg-emerald-50 text-[#3B4D3B] border border-emerald-200/80',
                    pubNumber: found.pubNo,
                    issn: found.issn,
                    pages: found.pages,
                    date: found.releaseDate,
                    desc: found.desc,
                    coverGradient: 'from-[#173824] via-[#204a32] to-[#142e1f]',
                    link: found.link,
                    chapters: [
                        'Bab 1: Keadaan Geografi, Wilayah & Iklim',
                        'Bab 2: Pemerintahan & Tata Kelola Daerah',
                        'Bab 3: Kependudukan & Ketenagakerjaan',
                        'Bab 4: Sosial & Kesejahteraan Rakyat',
                        'Bab 5: Perekonomian & Pertanian Kakao',
                        'Bab 6: PDRB & Indikator Makro'
                    ]
                };
            }
        }
        if (!book) return;
        const modal = document.getElementById('bpsBookPreviewModal');
        if (!modal) return;

        const cover = document.getElementById('bpsBookModalCover');
        const badge = document.getElementById('bpsBookModalBadge');
        const title = document.getElementById('bpsBookModalTitle');
        const pub = document.getElementById('bpsBookModalPubNumber');
        const issn = document.getElementById('bpsBookModalIssn');
        const pages = document.getElementById('bpsBookModalPages');
        const date = document.getElementById('bpsBookModalDate');
        const desc = document.getElementById('bpsBookModalDesc');
        const chList = document.getElementById('bpsBookModalChapters');
        const dlBtn = document.getElementById('bpsBookModalDownloadBtn');

        if (cover) cover.className = `w-full sm:w-48 h-60 rounded-2xl bg-gradient-to-br ${book.coverGradient} p-5 text-white flex flex-col justify-between shadow-md shrink-0`;
        if (badge) {
            badge.innerText = book.badge;
            badge.className = `px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider ${book.badgeColor}`;
        }
        if (title) title.innerText = book.title;
        if (pub) pub.innerText = book.pubNumber;
        if (issn) issn.innerText = book.issn;
        if (pages) pages.innerText = book.pages;
        if (date) date.innerText = book.date;
        if (desc) desc.innerText = book.desc;

        if (chList) {
            chList.innerHTML = '';
            book.chapters.forEach(ch => {
                const li = document.createElement('li');
                li.innerText = ch;
                chList.appendChild(li);
            });
        }

        if (dlBtn) {
            dlBtn.href = book.link;
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    };

    window.closeBpsBookModal = function() {
        const modal = document.getElementById('bpsBookPreviewModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    };

    window.filterBpsBooks = function(category, btn) {
        const buttons = document.querySelectorAll('.bps-book-filter-btn');
        buttons.forEach(b => {
            b.className = 'bps-book-filter-btn px-4 py-2 rounded-xl text-xs font-bold transition-all bg-white text-slate-600 hover:bg-slate-100 border border-slate-200 cursor-pointer';
        });
        if (btn) {
            btn.className = 'bps-book-filter-btn px-4 py-2 rounded-xl text-xs font-extrabold transition-all bg-[#3B4D3B] text-white shadow-xs cursor-pointer active';
        }

        // Rotate 3D stage directly to that book
        const bookIdx = window.bpsStageBooks.findIndex(b => b.key === category || b.category === category);
        if (bookIdx !== -1) {
            window.goToBpsStage(bookIdx);
        } else if (category === 'all') {
            window.goToBpsStage(0);
        }
    };

    // Handle Browser Back / Forward buttons
    window.addEventListener('popstate', function(e) {
        const path = window.location.pathname.toLowerCase();
        if (path.includes('agregat') || path.includes('ringkasan')) window.switchPortalPage(2);
        else if (path.includes('peta') || path.includes('spasial')) window.switchPortalPage(3);
        else if (path.includes("desa-cantik")) { window.location.href = "/descan"; return; }
        else if (path.includes('publikasi')) window.switchPortalPage(5, '/portal/publikasi', 'publikasi');
        else if (path.includes('tentang')) window.switchPortalPage(5, '/portal/tentang', 'madani');
        else window.switchPortalPage(1);
    });

    // 6. Desa Cantik Tab Switcher (Page 4)
    window.switchDesaCantikTab = function(slug) {
        document.querySelectorAll('.desacan-detail-card').forEach(card => {
            card.style.display = 'none';
        });
        document.querySelectorAll('.desacan-tab-btn').forEach(btn => {
            btn.className = 'desacan-tab-btn px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm transition-all duration-200 flex items-center gap-2 bg-white text-slate-700 hover:bg-emerald-50 border border-slate-200';
            const dot = btn.querySelector('span');
            if (dot) dot.className = 'w-2 h-2 rounded-full bg-slate-400';
        });

        const targetCard = document.getElementById('card-desacan-' + slug);
        const targetBtn = document.getElementById('tab-desacan-' + slug);

        if (targetCard) targetCard.style.display = 'block';
        if (targetBtn) {
            targetBtn.className = 'desacan-tab-btn px-4 py-2.5 rounded-xl font-bold text-xs sm:text-sm transition-all duration-200 flex items-center gap-2 bg-[#3B4D3B] text-white shadow-sm';
            const dot = targetBtn.querySelector('span');
            if (dot) dot.className = 'w-2 h-2 rounded-full bg-emerald-300';
        }
    };

    // 7. Modals: SI-MADAN Genie Panel & 15 Kecamatan
    window.togglePusatBantuan = function() {
        const modal = document.getElementById('modalPusatBantuan');
        if (!modal) return;
        const isOpen = modal.getAttribute('data-open') === 'true';
        modal.setAttribute('data-open', isOpen ? 'false' : 'true');
        if (!isOpen) {
            setTimeout(function() {
                const inp = document.getElementById('pusatBantuanAiInput');
                if (inp) inp.focus();
            }, 260);
        }
    };

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('modalPusatBantuan');
            if (modal && modal.getAttribute('data-open') === 'true') {
                modal.setAttribute('data-open', 'false');
            }
        }
    });

    window.toggleKecamatanModal = function() {
        const modal = document.getElementById('modalKecamatanList');
        if (modal) modal.classList.toggle('hidden');
    };

    window.selectKecamatanFromModal = function(namaKec) {
        window.toggleKecamatanModal();
        window.switchPortalPage(3, '/portal/peta');
        setTimeout(function() {
            if (window.PresisiEngine && typeof window.PresisiEngine.selectKecamatan === 'function') {
                window.PresisiEngine.selectKecamatan(namaKec);
            }
        }, 200);
    };

        // 8. Language Switcher ID/EN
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

    // 9. Sticky Header Smooth Scroll Transition (Transparent at Top, Solid White when Scrolled)
    window.handlePortalHeaderScroll = function() {
        const header = document.getElementById('mainPortalHeader');
        const mNav = document.getElementById('mobileNavMenu');
        const scrollPos = window.pageYOffset || document.documentElement.scrollTop || window.scrollY || (document.body ? document.body.scrollTop : 0) || 0;
        const isScrolled = scrollPos > 10;
        if (header) {
            header.classList.toggle('scrolled', isScrolled);
        }
        if (mNav) {
            mNav.classList.toggle('scrolled', isScrolled);
        }
    };

    window.addEventListener('scroll', window.handlePortalHeaderScroll, { passive: true });
    document.addEventListener('scroll', window.handlePortalHeaderScroll, { passive: true });
    window.handlePortalHeaderScroll();


        function enterWebsiteWithParallax() {
            const target = document.getElementById('tentang');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

    // Auto-detect page on initial load
    document.addEventListener('DOMContentLoaded', function() {
        window.handlePortalHeaderScroll();

        const path = window.location.pathname.toLowerCase();
        const hash = window.location.hash.toLowerCase();
        
        let pNum = {{ $curPage }};
        let sTab = '{{ $curSub }}';
        if (path.includes('agregat') || path.includes('ringkasan') || hash.includes('agregat')) {
            pNum = 2;
        } else if (path.includes('peta') || path.includes('spasial') || hash.includes('peta')) {
            pNum = 3;
        } else if (path.includes("desa-cantik") || hash.includes("desacantik")) {
            window.location.href = "/descan";
            return;
        } else if (path.includes('publikasi') || hash.includes('publikasi')) {
            pNum = 5;
            sTab = 'publikasi';
        } else if (path.includes('tentang') || hash.includes('tentang')) {
            pNum = 5;
            sTab = 'madani';
        }
        
        window.switchPortalPage(pNum, null, sTab);
        
        // Initialize 3D Book Stage Showcase
        if (typeof window.updateBpsStageBooks === 'function') {
            window.updateBpsStageBooks();
            window.startBpsStageAutoplay();
        }
    });
    </script>
    <script>
        window._presisiViewMode = 'peta';

        window.setPresisiViewMode = function(mode) {
            window._presisiViewMode = mode;
            const mapGrid = document.getElementById('presisiMainWorkspaceGrid');
            const analisisSec = document.getElementById('presisiAutomatedAnalysisSection');
            const detailSec = document.getElementById('presisiSection3DetailTable');
            const btnPeta = document.getElementById('presisiModeBtn-peta');
            const btnAnalisis = document.getElementById('presisiModeBtn-analisis');
            const splitToggle = document.getElementById('presisiSplitToggle');

            if (splitToggle) {
                splitToggle.checked = (mode === 'split');
            }

            if (mode === 'peta') {
                if (mapGrid) mapGrid.classList.remove('hidden');
                if (analisisSec) analisisSec.classList.add('hidden');
                if (detailSec) detailSec.classList.add('hidden');
            } else if (mode === 'analisis') {
                if (mapGrid) mapGrid.classList.add('hidden');
                if (analisisSec) analisisSec.classList.remove('hidden');
                if (detailSec) detailSec.classList.remove('hidden');
            } else if (mode === 'split') {
                if (mapGrid) mapGrid.classList.remove('hidden');
                if (analisisSec) analisisSec.classList.remove('hidden');
                if (detailSec) detailSec.classList.remove('hidden');
            }

            const activeCls = 'py-2.5 px-4 rounded-xl bg-[#3B4D3B] text-white font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition cursor-pointer shadow-xs';
            const idleCls = 'py-2.5 px-4 rounded-xl text-slate-600 hover:text-[#1D241E] hover:bg-slate-50 font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition cursor-pointer';
            if (btnPeta) btnPeta.className = (mode === 'peta' || mode === 'split') ? activeCls : idleCls;
            if (btnAnalisis) btnAnalisis.className = (mode === 'analisis' || mode === 'split') ? activeCls : idleCls;

            if ((mode === 'peta' || mode === 'split') && window.PresisiEngine && typeof window.PresisiEngine.invalidateSize === 'function') {
                setTimeout(() => window.PresisiEngine.invalidateSize(), 120);
            }
        };

        window.togglePresisiSplitMode = function(isChecked) {
            window.setPresisiViewMode(isChecked ? 'split' : 'peta');
        };

        window.switchAnalisisChartTab = function(tab) {
            const barPane = document.getElementById('analisisChartBarPane');
            const donutPane = document.getElementById('analisisChartDonutPane');
            const btnBar = document.getElementById('btnChartModeBar');
            const btnDonut = document.getElementById('btnChartModeDonut');
            const activeCls = 'px-3 py-1 rounded-lg bg-[#3B4D3B] text-white transition cursor-pointer';
            const idleCls = 'px-3 py-1 rounded-lg text-slate-600 hover:text-slate-900 transition cursor-pointer';

            if (tab === 'donut') {
                if (barPane) barPane.classList.add('hidden');
                if (donutPane) donutPane.classList.remove('hidden');
                if (btnBar) btnBar.className = idleCls;
                if (btnDonut) btnDonut.className = activeCls;
            } else {
                if (donutPane) donutPane.classList.add('hidden');
                if (barPane) barPane.classList.remove('hidden');
                if (btnBar) btnBar.className = activeCls;
                if (btnDonut) btnDonut.className = idleCls;
            }
        };
    </script>
    @include('partials.descan_brush_transition')
</body>
</html>
