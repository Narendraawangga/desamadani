@php
    $monografi = \App\Models\DesaCantikMonografi::getAllDesa();
    $desaList = [
        'kamisi' => [
            'slug' => 'kamisi',
            'nama' => 'Desa Kamisi',
            'kecamatan' => 'Kodeoha',
            'status' => 'Desa',
            'kategori' => 'Bahari Mandiri (Nilai 98%)',
            'kades' => 'Ahmad Faisal, S.Sos',
            'sekdes' => 'Rahman S., A.Md',
            'penduduk' => 1576,
            'kk' => 394,
            'kemiskinan' => '3,1%',
            'stunting' => '2 Balita',
            'imk' => 14,
            'komoditas' => 'Sentra Perikanan Teri & Kakao',
            'foto' => '/images/desa/kamisi.jpg',
            'progres' => 100,
            'tahapan' => 'Sertifikasi Terbit',
            'agenCount' => 4,
            'avgScore' => 92,
        ],
        'koroha' => [
            'slug' => 'koroha',
            'nama' => 'Desa Koroha',
            'kecamatan' => 'Kodeoha',
            'status' => 'Desa',
            'kategori' => 'Maritim Mandiri (Nilai 72%)',
            'kades' => 'Syahrir Bahar, S.P',
            'sekdes' => 'Ilham Jaya, S.Si',
            'penduduk' => 1340,
            'kk' => 335,
            'kemiskinan' => '4,2%',
            'stunting' => '3 Balita',
            'imk' => 16,
            'komoditas' => 'Kakao Sambung Pucuk & Cengkeh',
            'foto' => '/images/desa/koroha.jpg',
            'progres' => 95,
            'tahapan' => 'Evaluasi Post-test',
            'agenCount' => 4,
            'avgScore' => 88,
        ],
        'malamala' => [
            'slug' => 'malamala',
            'nama' => 'Kelurahan Mala-Mala',
            'kecamatan' => 'Kodeoha',
            'status' => 'Kelurahan',
            'kategori' => 'Perkotaan Mandiri (Nilai 93%)',
            'kades' => 'Lurah H. Masdar, S.IP',
            'sekdes' => 'Nurhayati, S.AP',
            'penduduk' => 1272,
            'kk' => 318,
            'kemiskinan' => '2,8%',
            'stunting' => '1 Balita',
            'imk' => 2,
            'komoditas' => 'Pusat Jasa, Administrasi & Puskesmas',
            'foto' => '/images/desa/malamala.jpg',
            'progres' => 100,
            'tahapan' => 'Sertifikasi Terbit',
            'agenCount' => 4,
            'avgScore' => 95,
        ],
        'lapolu' => [
            'slug' => 'lapolu',
            'nama' => 'Desa Lapolu',
            'kecamatan' => 'Tiwu',
            'status' => 'Desa',
            'kategori' => 'Agro Mandiri (Nilai 88%)',
            'kades' => 'Mansyur Basri',
            'sekdes' => 'Muh. Asdar, S.Kom',
            'penduduk' => 1264,
            'kk' => 321,
            'kemiskinan' => '3,5%',
            'stunting' => '2 Balita',
            'imk' => 75,
            'komoditas' => 'Klaster 75 IKM & Perkebunan Cengkeh',
            'foto' => '/images/desa/lapolu.jpg',
            'progres' => 90,
            'tahapan' => 'Evaluasi Post-test',
            'agenCount' => 4,
            'avgScore' => 86,
        ],
        'tanggeawo' => [
            'slug' => 'tanggeawo',
            'nama' => 'Desa Tanggeawo',
            'kecamatan' => 'Tiwu',
            'status' => 'Desa',
            'kategori' => 'Agrikultur Mandiri (Nilai 84%)',
            'kades' => 'Kisman Arsyad, S.E',
            'sekdes' => 'Firmansyah, S.Pd',
            'penduduk' => 1180,
            'kk' => 295,
            'kemiskinan' => '3,2%',
            'stunting' => '1 Balita',
            'imk' => 22,
            'komoditas' => 'Kakao, Rumput Laut & Kelapa',
            'foto' => '/images/desa/tanggeawo.jpg',
            'progres' => 90,
            'tahapan' => 'Evaluasi Post-test',
            'agenCount' => 4,
            'avgScore' => 84,
        ],
        'mattirobulu' => [
            'slug' => 'mattirobulu',
            'nama' => 'Desa Mattiro Bulu',
            'kecamatan' => 'Tiwu',
            'status' => 'Desa',
            'kategori' => 'Terbina Aktif (Nilai 79%)',
            'kades' => 'Rustam, S.Pd',
            'sekdes' => 'Andi Syarifuddin',
            'penduduk' => 1098,
            'kk' => 275,
            'kemiskinan' => '4,0%',
            'stunting' => '2 Balita',
            'imk' => 18,
            'komoditas' => 'Dataran Cengkeh & Minyak Nilam',
            'foto' => '/images/desa/mattirobulu.jpg',
            'progres' => 85,
            'tahapan' => 'Input PODES Selesai',
            'agenCount' => 4,
            'avgScore' => 82,
        ],
    ];

    $totDesa = count($desaList);
    $totPop = array_sum(array_column($desaList, 'penduduk'));
    $totKK = array_sum(array_column($desaList, 'kk'));
    $totIKM = array_sum(array_column($desaList, 'imk'));
    $totAgen = 24;

    $authAdminUser = \Illuminate\Support\Facades\Auth::user();
    $isVillageOperator = !empty($lockedDesaSlug ?? null) && isset($desaList[$lockedDesaSlug]);
    $activeDesaInfo = $isVillageOperator ? $desaList[$lockedDesaSlug] : null;
    $displayUserName = $authAdminUser?->name ?? ($isVillageOperator ? ('Operator ' . $activeDesaInfo['nama']) : 'Administrator BPS');
    $displayUserEmail = $authAdminUser?->email ?? ($isVillageOperator ? ("admin.{$lockedDesaSlug}@descan.bps.go.id") : 'admin.bps@descan.bps.go.id');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Master Admin Desa Cantik - BPS Kabupaten Kolaka Utara</title>

    <!-- Google Fonts: Plus Jakarta Sans, Cinzel & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">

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
                        cinzel: ['"Cinzel"', 'serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        bps: {
                            blue: '#1A75BB',
                            dark: '#125488',
                            navy: '#06182E',
                            light: '#EFF6FF',
                        },
                        descan: {
                            wine: '#125488',
                            primary: '#1A75BB',
                            rose: '#0284C7',
                            accent: '#2563EB',
                            blush: '#93C5FD',
                            gold: '#f1c40f',
                            emerald: '#059669',
                            leaf: '#10b981',
                            amber: '#f59e0b',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Script Autentikasi DESCAN -->
    <script src="/js/descan-auth.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F8FBFF;
        }
        .font-cinzel {
            font-family: 'Cinzel', serif !important;
            letter-spacing: 0.04em;
        }
        .descan-sidebar {
            width: 280px;
            background: #ffffff;
            color: #156EB6;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1045;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 24px rgba(14, 77, 132, 0.08);
            border-right: 1px solid #CFE2F5;
        }
        .descan-main-wrapper {
            background-color: #F6FAFE;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        @media (max-width: 1023.98px) {
            .descan-sidebar {
                transform: translateX(-100%);
            }
            .descan-sidebar.open {
                transform: translateX(0);
            }
            .descan-main-wrapper {
                margin-left: 0 !important;
            }
        }
        @media (min-width: 1024px) {
            .descan-main-wrapper {
                margin-left: 280px;
            }
        }
        .sidebar-nav-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 0.65rem 0.85rem;
            color: #156EB6;
            font-size: 0.8125rem;
            font-weight: 600;
            border-radius: 0.65rem;
            transition: all 0.15s ease-in-out;
            border-left: 3px solid transparent;
            text-align: left;
            cursor: pointer;
            background: transparent;
            border-top: none;
            border-right: none;
            border-bottom: none;
            margin-bottom: 0.2rem;
        }
        .sidebar-nav-btn:hover {
            color: #0E4D84;
            background-color: #EFF6FF;
        }
        .sidebar-nav-btn.active {
            color: #ffffff !important;
            background: linear-gradient(135deg, #156EB6 0%, #1E82D2 100%) !important;
            border-left: 4px solid #F58220 !important;
            font-weight: 700;
            box-shadow: 0 4px 16px rgba(21, 110, 182, 0.25);
        }
        .sidebar-nav-btn .nav-ico {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            background: #EFF6FF;
            color: #156EB6;
            flex-shrink: 0;
            transition: all 0.15s ease;
        }
        .sidebar-nav-btn.active .nav-ico {
            background: #ffffff;
            color: #156EB6;
        }
        .sidebar-section-label {
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #f1c40f;
            padding: 0.75rem 0.85rem 0.25rem 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .sidebar-section-label::before {
            content: "";
            width: 8px;
            height: 2px;
            border-radius: 99px;
            background: #93C5FD;
        }
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
    </style>
</head>
<body class="text-slate-800 min-h-screen antialiased bg-[#F8FBFF]">

    <!-- Mobile Backdrop -->
    <div id="descanSidebarBackdrop" onclick="toggleDescanSidebar()" class="fixed inset-0 bg-[#06182E]/75 z-40 hidden lg:hidden backdrop-blur-xs transition-opacity"></div>

    <!-- ========================================================================= -->
    <!-- 1. FIXED LEFT SIDEBAR: MASTER ADMIN DESA CANTIK BPS KOLAKA UTARA -->
    <!-- ========================================================================= -->
    <aside id="descanSidebar" class="descan-sidebar">
        <!-- Sidebar Brand Header -->
        <div class="px-4 py-3.5 border-b border-[#E2EEF9] flex items-center justify-between">
            <a href="/descan/admin" class="flex items-center gap-2.5 text-decoration-none group" title="Master Admin Desa Cantik BPS">
                <img src="/images/logo-descan.png" alt="Logo Desa Cantik" class="h-9 w-auto object-contain shrink-0">
                <div>
                    <div class="font-cinzel font-black text-[#156EB6] text-[13px] tracking-wide leading-none">
                        DESA CANTIK
                    </div>
                    <div class="text-[9px] font-extrabold uppercase tracking-widest text-[#156EB6]/85 mt-1 flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#156EB6] animate-pulse"></span>
                        <span>{{ $isVillageOperator ? strtoupper($activeDesaInfo['nama']) : 'MASTER ADMIN BPS' }}</span>
                    </div>
                </div>
            </a>
            <!-- Mobile Close Button -->
            <button type="button" onclick="toggleDescanSidebar()" class="lg:hidden p-1.5 rounded-lg text-[#156EB6] hover:text-[#0E4D84] hover:bg-[#EFF6FF] transition" title="Tutup Menu">
                <i class="bi bi-x-lg text-base"></i>
            </button>
        </div>

        <!-- Sidebar Navigation Menu (Scrollable) -->
        <div class="flex-1 overflow-y-auto no-scrollbar p-3 space-y-1">

            <button type="button" onclick="switchDescanMasterTab('dashboard')" id="masterTabBtn-dashboard" class="sidebar-nav-btn active">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-speedometer2"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">Dashboard</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">Monitoring progres &amp; desa</div>
                    </div>
                </div>
            </button>
            
            <button type="button" onclick="switchDescanMasterTab('profile')" id="masterTabBtn-profile" class="sidebar-nav-btn">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-compass-fill"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">Profile Desa</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">Hero, potensi &amp; KPI publik</div>
                    </div>
                </div>
            </button>

            <button type="button" onclick="switchDescanMasterTab('galeri')" id="masterTabBtn-galeri" class="sidebar-nav-btn">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-newspaper"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">Galeri Kegiatan</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">Berita &amp; dokumentasi desa</div>
                    </div>
                </div>
            </button>

            <button type="button" onclick="switchDescanMasterTab('mikrolearning')" id="masterTabBtn-mikrolearning" class="sidebar-nav-btn">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-mortarboard-fill"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">Microlearning</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">
                            {{ $isVillageOperator ? 'Pretest, Video & Materi' : 'Kelola Pretest, Video & Materi' }}
                        </div>
                    </div>
                </div>
            </button>

            <button type="button" onclick="switchDescanMasterTab('output')" id="masterTabBtn-output" class="sidebar-nav-btn">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-folder-check"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">Output Desa</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">Profil, Monografi, Tabel &amp; Leaflet</div>
                    </div>
                </div>
            </button>

            @if(!$isVillageOperator)
            <button type="button" onclick="switchDescanMasterTab('users')" id="masterTabBtn-users" class="sidebar-nav-btn">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-people-fill"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">Pengguna Desa</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">Akun operator &amp; reset sandi</div>
                    </div>
                </div>
            </button>
            @endif

        </div>

        <!-- Sidebar Footer -->
        <div class="p-3 border-t border-[#E2EEF9] bg-[#F8FBFF] space-y-2">
            <button type="button" onclick="logoutMasterDescan()" class="w-full py-2 px-3 rounded-xl bg-[#EFF6FF] hover:bg-[#156EB6] text-[#156EB6] hover:text-white border border-[#BFDBFE] hover:border-[#156EB6] text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer">
                <i class="bi bi-box-arrow-right"></i>
                <span>{{ $isVillageOperator ? ('Keluar Akun ' . $activeDesaInfo['nama']) : 'Keluar Akun BPS' }}</span>
            </button>
            <div class="text-[10px] text-center text-[#156EB6]/75 pt-0.5 font-medium">
                Badan Pusat Statistik Kab. Kolaka Utara © 2026
            </div>
        </div>
    </aside>

    <!-- ========================================================================= -->
    <!-- 2. MAIN CONTENT WRAPPER -->
    <!-- ========================================================================= -->
    <div id="descanMainWrapper" class="descan-main-wrapper">

        <!-- TOP STICKY HEADER BAR -->
        <header class="sticky top-0 z-30 bg-[#FAFCFF]/95 border-b border-[#CFE2F5] shadow-2xs backdrop-blur-md">
            <div class="px-4 sm:px-6 lg:px-8 py-2.5 sm:py-3 flex items-center justify-between">
                
                <!-- Sisi Kiri: Tombol Hamburger Mobile & Breadcrumbs -->
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleDescanSidebar()" class="lg:hidden p-2 rounded-xl text-[#0E4D84] hover:text-[#156EB6] hover:bg-[#EFF6FF] transition cursor-pointer" title="Buka Sidebar Menu">
                        <i class="bi bi-list text-xl"></i>
                    </button>

                    <div>
                        <div class="flex items-center gap-2 text-[11px] text-slate-500 font-semibold uppercase tracking-wider">
                            <span>{{ $isVillageOperator ? ('Panel Admin ' . $activeDesaInfo['nama']) : 'Master Admin Desa Cantik' }}</span>
                            <span class="text-[#F58220]">•</span>
                            <span id="breadcrumbCurrentTab" class="text-[#156EB6] font-bold">Dashboard Monitoring</span>
                        </div>
                        <div class="text-sm sm:text-base font-black text-slate-900 tracking-tight leading-tight">
                            {{ $isVillageOperator ? ($activeDesaInfo['nama'] . ' • Kecamatan ' . $activeDesaInfo['kecamatan']) : 'Badan Pusat Statistik Kabupaten Kolaka Utara' }}
                        </div>
                    </div>
                </div>

                <!-- Sisi Kanan: Profil Ringkas -->
                <div class="flex items-center gap-2 sm:gap-2.5">
                    <div class="flex items-center gap-2 text-xs">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#156EB6] to-[#0E4D84] ring-2 ring-[#65B32E]/40 text-white font-black flex items-center justify-center text-xs shadow-xs">
                            {{ $isVillageOperator ? strtoupper(substr($lockedDesaSlug, 0, 3)) : 'BPS' }}
                        </div>
                        <div class="hidden xl:block text-left leading-tight">
                            <div class="font-bold text-slate-800 text-xs">{{ $displayUserName }}</div>
                            <div class="text-[10px] text-[#156EB6] font-mono">{{ $displayUserEmail }}</div>
                        </div>
                        <button type="button" onclick="logoutMasterDescan()" class="p-2 rounded-xl text-slate-500 hover:text-[#F58220] hover:bg-[#FFF7ED] transition cursor-pointer" title="Keluar">
                            <i class="bi bi-box-arrow-right text-sm"></i>
                        </button>
                    </div>
                </div>

            </div>
        </header>

        @if(!$authAdminUser)
        <div class="px-4 sm:px-6 lg:px-8 py-2.5 bg-amber-50 border-b border-amber-200 text-amber-950 text-xs flex flex-wrap items-center justify-between gap-2">
            <div class="font-semibold">
                <i class="bi bi-exclamation-triangle-fill text-amber-600 me-1.5"></i>
                Sesi login server belum aktif. Silakan masuk ulang melalui halaman Login DESCAN agar dapat menyimpan atau mengunggah file.
            </div>
            <a href="/descan/login" class="px-3.5 py-1.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-[11px] text-decoration-none shrink-0">
                Login Sekarang &rarr;
            </a>
        </div>
        @endif

        <!-- HERO KPI STRIP (PENGANTAR & 5 KARTU KPI - HANYA DI OVERVIEW) -->
        <section id="descanHeroKpiStrip" class="hidden text-white p-4 sm:p-6 lg:p-7 border-b border-[#125488]/40 relative overflow-hidden bg-[#06182E]">
            <img src="/images/desa-cantik-hero.jpg" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover opacity-35 scale-105 pointer-events-none select-none">
            <div class="absolute inset-0 bg-gradient-to-r from-[#06182E]/95 via-[#125488]/88 to-[#1A75BB]/85 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#f1c40f_1px,transparent_1px)] [background-size:24px_24px] opacity-15 pointer-events-none"></div>

            <div class="relative z-10 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-[#38bdf8] border border-white/20 text-[11px] font-bold mb-1.5 backdrop-blur-md">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>{{ $isVillageOperator ? ('PANEL OPERATOR WILAYAH • KECAMATAN ' . strtoupper($activeDesaInfo['kecamatan'])) : 'PUSAT PEMBINAAN STATISTIK SEKTORAL KABUPATEN KOLAKA UTARA' }}</span>
                        </div>
                        <h1 class="text-xl sm:text-2xl font-black text-white tracking-tight">
                            @if($isVillageOperator)
                                Dashboard Admin <span class="text-[#f1c40f]">{{ $activeDesaInfo['nama'] }}</span>
                            @else
                                Dashboard Master Admin <span class="text-[#f1c40f]">Desa Cantik</span>
                            @endif
                        </h1>
                        <p class="text-xs text-blue-100/90 max-w-2xl leading-relaxed mt-0.5">
                            @if($isVillageOperator)
                                Ruang kerja pengelola {{ $activeDesaInfo['nama'] }} untuk memperbarui profil desa, galeri berita kegiatan, dan dokumen output publik secara langsung.
                            @else
                                Pusat kendali resmi Badan Pusat Statistik (BPS) Kabupaten Kolaka Utara untuk memantau, membina, dan memvalidasi literasi data serta sertifikasi agen statistik 6 desa percontohan (Kecamatan Kodeoha &amp; Kecamatan Tiwu).
                            @endif
                        </p>
                    </div>

                    <!-- Shortcut Pills di Header -->
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        @if($isVillageOperator)
                        <a href="/descan/menu?desa={{ $lockedDesaSlug }}" target="_blank" class="px-4 py-2 rounded-full bg-[#f1c40f] hover:bg-amber-300 text-[#06182E] font-black text-xs transition shadow-sm flex items-center gap-1.5">
                            <i class="bi bi-box-arrow-up-right"></i>
                            <span>Buka Halaman Publik {{ $activeDesaInfo['nama'] }}</span>
                        </a>
                        @else
                        <button type="button" onclick="switchDescanMasterTab('desa')" class="px-3.5 py-1.5 rounded-full bg-[#f1c40f] hover:bg-amber-300 text-[#06182E] font-black text-xs transition shadow-sm flex items-center gap-1.5 cursor-pointer">
                            <i class="bi bi-buildings"></i>
                            <span>6 Desa</span>
                        </button>
                        <button type="button" onclick="switchDescanMasterTab('agen')" class="px-3.5 py-1.5 rounded-full bg-[#1A75BB] hover:bg-[#0284C7] border border-[#93C5FD]/40 text-white font-bold text-xs transition shadow-sm flex items-center gap-1.5 cursor-pointer">
                            <i class="bi bi-award-fill text-[#f1c40f]"></i>
                            <span>24 Agen</span>
                        </button>
                        <button type="button" onclick="switchDescanMasterTab('video')" class="px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 border border-white/25 text-white font-bold text-xs transition flex items-center gap-1.5 cursor-pointer backdrop-blur-md">
                            <i class="bi bi-play-circle-fill text-[#f1c40f]"></i>
                            <span>Video</span>
                        </button>
                        @endif
                    </div>
                </div>

                <!-- 5 KPI RINGKASAN RESMI BINAAN -->
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 pt-1">
                    
                    <!-- 1. Desa Binaan -->
                    <div class="bg-white/10 backdrop-blur-md border border-[#93C5FD]/25 rounded-xl p-3 shadow-sm hover:bg-white/15 transition">
                        <div class="flex items-center justify-between text-[#f1c40f] mb-0.5">
                            <span class="text-[9.5px] font-extrabold uppercase tracking-wider">{{ $isVillageOperator ? 'Wilayah Aktif' : 'Desa Binaan' }}</span>
                            <i class="bi bi-houses-fill text-sm"></i>
                        </div>
                        <div class="text-xl sm:text-2xl font-black text-white font-mono">{{ $isVillageOperator ? $activeDesaInfo['nama'] : ($totDesa . ' Desa') }}</div>
                        <div class="text-[10px] text-blue-100/80">{{ $isVillageOperator ? ('Kec. ' . $activeDesaInfo['kecamatan']) : 'Kodeoha & Tiwu' }}</div>
                    </div>

                    <!-- 2. Penduduk Binaan -->
                    <div class="bg-white/10 backdrop-blur-md border border-[#93C5FD]/25 rounded-xl p-3 shadow-sm hover:bg-white/15 transition">
                        <div class="flex items-center justify-between text-[#93C5FD] mb-0.5">
                            <span class="text-[9.5px] font-extrabold uppercase tracking-wider">{{ $isVillageOperator ? 'Penduduk Desa' : 'Populasi Binaan' }}</span>
                            <i class="bi bi-people-fill text-sm"></i>
                        </div>
                        <div class="text-xl sm:text-2xl font-black text-white font-mono">{{ number_format($isVillageOperator ? $activeDesaInfo['penduduk'] : $totPop, 0, ',', '.') }}</div>
                        <div class="text-[10px] text-blue-100/80">{{ number_format($isVillageOperator ? $activeDesaInfo['kk'] : $totKK, 0, ',', '.') }} Kepala Keluarga</div>
                    </div>

                    <!-- 3. Total IKM Binaan -->
                    <div class="bg-white/10 backdrop-blur-md border border-[#93C5FD]/25 rounded-xl p-3 shadow-sm hover:bg-white/15 transition">
                        <div class="flex items-center justify-between text-[#f1c40f] mb-0.5">
                            <span class="text-[9.5px] font-extrabold uppercase tracking-wider">Industri Kecil (IKM)</span>
                            <i class="bi bi-buildings-fill text-sm"></i>
                        </div>
                        <div class="text-xl sm:text-2xl font-black text-white font-mono">{{ $isVillageOperator ? $activeDesaInfo['imk'] : $totIKM }} Unit</div>
                        <div class="text-[10px] text-blue-100/80">{{ $isVillageOperator ? $activeDesaInfo['komoditas'] : 'Kakao, Teri, Cengkeh, dsb.' }}</div>
                    </div>

                    <!-- 4. Agen Terdaftar -->
                    <div class="bg-white/10 backdrop-blur-md border border-[#93C5FD]/25 rounded-xl p-3 shadow-sm hover:bg-white/15 transition">
                        <div class="flex items-center justify-between text-[#38bdf8] mb-0.5">
                            <span class="text-[9.5px] font-extrabold uppercase tracking-wider">Agen Statistik</span>
                            <i class="bi bi-person-badge-fill text-sm"></i>
                        </div>
                        <div class="text-xl sm:text-2xl font-black text-white font-mono">{{ $isVillageOperator ? $activeDesaInfo['agenCount'] : $totAgen }} Agen</div>
                        <div class="text-[10px] text-blue-100/80">{{ $isVillageOperator ? 'Aktif di Wilayah Desa' : '4 Agen Tiap Desa Binaan' }}</div>
                    </div>

                    <!-- 5. Status Evaluasi & Kelulusan -->
                    <div class="col-span-2 sm:col-span-1 bg-white/10 backdrop-blur-md border border-[#93C5FD]/25 rounded-xl p-3 shadow-sm hover:bg-white/15 transition">
                        <div class="flex items-center justify-between text-emerald-300 mb-0.5">
                            <span class="text-[9.5px] font-extrabold uppercase tracking-wider">{{ $isVillageOperator ? 'Capaian Desa' : 'Tingkat Kelulusan' }}</span>
                            <i class="bi bi-patch-check-fill text-sm"></i>
                        </div>
                        <div class="text-xl sm:text-2xl font-black text-white font-mono">{{ $isVillageOperator ? ($activeDesaInfo['progres'] . '%') : '100%' }}</div>
                        <div class="text-[10px] text-emerald-300 font-semibold">{{ $isVillageOperator ? $activeDesaInfo['tahapan'] : 'Memenuhi Passing Grade' }}</div>
                    </div>

                </div>
            </div>
        </section>

        <!-- KONTEN TAB UTAMA PANEL ADMIN DESA CANTIK -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">

        <!-- ===================================================================== -->
        <!-- DASHBOARD MONITORING (BPS & ADMIN DESA)                            -->
        <!-- ===================================================================== -->
        <section id="masterTabContent-dashboard" class="space-y-6">
            <div class="bg-white rounded-3xl p-5 sm:p-6 border border-[#BFDBFE] shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#EFF6FF] text-[#1A75BB] font-extrabold text-[10px] uppercase tracking-wider mb-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Monitoring Real-Time Database</span>
                    </div>
                    <h2 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                        {{ $isVillageOperator ? ('Dashboard Monitoring ' . $activeDesaInfo['nama']) : 'Dashboard Monitoring Pembinaan Desa Cantik' }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $isVillageOperator
                            ? 'Pantau capaian microlearning (Pretest, Video, Materi) serta kelengkapan data publik desa Anda secara langsung.'
                            : 'Pantau progres microlearning admin desa, kelengkapan data 6 desa binaan, agen statistik, dan akun operator secara terpusat.' }}
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <span id="monLastUpdatedBadge" class="px-3 py-1.5 rounded-xl bg-[#F1F6FA] border border-[#BFDBFE] text-[11px] font-bold text-slate-600">
                        Siap memantau
                    </span>
                    <button type="button" onclick="refreshDescanMonitoringDashboard()" class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold text-xs cursor-pointer inline-flex items-center gap-1.5 shadow-xs transition">
                        <i class="bi bi-arrow-clockwise"></i>
                        <span>Muat Ulang Data</span>
                    </button>
                </div>
            </div>

            <!-- 4 KPI Cards Monitoring -->
            @if(!$isVillageOperator)
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Desa Binaan Aktif</span>
                        <span class="w-8 h-8 rounded-xl bg-[#EFF6FF] text-[#1A75BB] flex items-center justify-center"><i class="bi bi-houses-fill"></i></span>
                    </div>
                    <div class="text-2xl font-black text-slate-900 font-mono">{{ $totDesa }} Desa</div>
                    <div class="text-[11px] text-slate-500">Kec. Kodeoha &amp; Tiwu • {{ number_format($totPop, 0, ',', '.') }} Jiwa</div>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Tuntas Microlearning</span>
                        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center"><i class="bi bi-mortarboard-fill"></i></span>
                    </div>
                    <div class="text-2xl font-black text-emerald-700 font-mono"><span id="monKpiMikroDone">0</span> / {{ $totDesa }} Desa</div>
                    <div id="monKpiMikroHint" class="text-[11px] text-slate-500">Menghitung progres database...</div>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Agen Statistik Resmi</span>
                        <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center"><i class="bi bi-award-fill"></i></span>
                    </div>
                    <div class="text-2xl font-black text-slate-900 font-mono">{{ $totAgen }} Agen</div>
                    <div class="text-[11px] text-slate-500">4 Agen per desa • {{ $totIKM }} IKM terdata</div>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Akun Operator Desa</span>
                        <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center"><i class="bi bi-people-fill"></i></span>
                    </div>
                    <div class="text-2xl font-black text-slate-900 font-mono"><span id="monKpiUserCount">0</span> Akun</div>
                    <div class="text-[11px] text-slate-500">Terdaftar di database pengguna desa</div>
                </div>
            </div>

            <!-- Monitoring Progres Microlearning 6 Desa -->
            <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3.5">
                    <div>
                        <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                            <i class="bi bi-bar-chart-line-fill text-[#1A75BB]"></i>
                            <span>Monitoring Progres Microlearning Admin Desa (Database Live)</span>
                        </h3>
                        <p class="text-xs text-slate-500">Rekap nilai Pretest, status menonton Video Materi, dan penyelesaian Materi oleh operator masing-masing desa.</p>
                    </div>
                    <button type="button" onclick="switchDescanMasterTab('mikrolearning'); if(typeof switchBpsMikroSubTab === 'function') switchBpsMikroSubTab('rekap');" class="px-3.5 py-2 rounded-xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-[#1A75BB] font-bold text-xs cursor-pointer">
                        Kelola Microlearning &rarr;
                    </button>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-[#BFDBFE]">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F1F6FA] text-slate-700 font-extrabold uppercase text-[10px] tracking-wider">
                            <tr>
                                <th class="p-3">Desa Binaan</th>
                                <th class="p-3 text-center">Tahap 1: Pretest</th>
                                <th class="p-3 text-center">Tahap 2: Video</th>
                                <th class="p-3 text-center">Tahap 3: Materi</th>
                                <th class="p-3">Progres</th>
                                <th class="p-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody id="monMikroProgressBody" class="divide-y divide-slate-100 bg-white">
                            <tr><td colspan="6" class="p-5 text-center text-slate-400">Memuat data progres microlearning...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Monitoring Wilayah 6 Desa Binaan & Quick Action -->
            <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3.5">
                    <div>
                        <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                            <i class="bi bi-buildings-fill text-[#1A75BB]"></i>
                            <span>Monitoring Data Wilayah &amp; Akses Cepat 6 Desa Binaan</span>
                        </h3>
                        <p class="text-xs text-slate-500">Pilih desa untuk langsung membuka editor konten publik atau memantau portal desa.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="switchDescanMasterTab('desa')" class="px-3.5 py-2 rounded-xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-slate-700 font-bold text-xs cursor-pointer">
                            Kartu Supervisi 6 Desa
                        </button>
                        <button type="button" onclick="switchDescanMasterTab('users')" class="px-3.5 py-2 rounded-xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-slate-700 font-bold text-xs cursor-pointer">
                            Kelola Pengguna Desa
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-[#BFDBFE]">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F1F6FA] text-slate-700 font-extrabold uppercase text-[10px] tracking-wider">
                            <tr>
                                <th class="p-3">Desa / Kelurahan</th>
                                <th class="p-3">Kecamatan</th>
                                <th class="p-3 text-right">Penduduk / KK</th>
                                <th class="p-3 text-right">IKM</th>
                                <th class="p-3 text-center">Agen</th>
                                <th class="p-3 text-right">Aksi Monitoring</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($desaList as $d)
                            <tr class="hover:bg-[#F0F7FF]">
                                <td class="p-3 font-bold text-slate-900">{{ $d['nama'] }}</td>
                                <td class="p-3 text-slate-600">{{ $d['kecamatan'] }}</td>
                                <td class="p-3 text-right font-mono">{{ number_format($d['penduduk'], 0, ',', '.') }} / {{ $d['kk'] }} KK</td>
                                <td class="p-3 text-right font-mono font-bold text-amber-700">{{ $d['imk'] }} Unit</td>
                                <td class="p-3 text-center"><span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1A75BB] font-bold">{{ $d['agenCount'] }} Agen</span></td>
                                <td class="p-3 text-right space-x-1 whitespace-nowrap">
                                    <button type="button" onclick="openDesaEditorFromMonitor('{{ $d['slug'] }}', 'profile')" class="px-2.5 py-1 rounded-lg bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-[#1A75BB] font-bold cursor-pointer">Profile</button>
                                    <button type="button" onclick="openDesaEditorFromMonitor('{{ $d['slug'] }}', 'galeri')" class="px-2.5 py-1 rounded-lg bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-[#1A75BB] font-bold cursor-pointer">Galeri</button>
                                    <a href="/descan/menu?desa={{ $d['slug'] }}" target="_blank" class="inline-block px-2.5 py-1 rounded-lg bg-[#1A75BB] hover:bg-[#125488] text-white font-bold">Portal Publik</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @else
            <!-- DASHBOARD MONITORING KHUSUS ADMIN DESA -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Wilayah Aktif</span>
                        <span class="w-8 h-8 rounded-xl bg-[#EFF6FF] text-[#1A75BB] flex items-center justify-center"><i class="bi bi-geo-alt-fill"></i></span>
                    </div>
                    <div class="text-xl font-black text-slate-900">{{ $activeDesaInfo['nama'] }}</div>
                    <div class="text-[11px] text-slate-500">Kec. {{ $activeDesaInfo['kecamatan'] }} • {{ $activeDesaInfo['tahapan'] }}</div>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Populasi &amp; IKM</span>
                        <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center"><i class="bi bi-people-fill"></i></span>
                    </div>
                    <div class="text-xl font-black text-slate-900 font-mono">{{ number_format($activeDesaInfo['penduduk'], 0, ',', '.') }} Jiwa</div>
                    <div class="text-[11px] text-slate-500">{{ $activeDesaInfo['kk'] }} KK • {{ $activeDesaInfo['imk'] }} Unit IKM</div>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Progres Microlearning</span>
                        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center"><i class="bi bi-mortarboard-fill"></i></span>
                    </div>
                    <div id="monDesaMikroStage" class="text-xl font-black text-emerald-700 font-mono">0 / 3 Tahap</div>
                    <div id="monDesaPretestScore" class="text-[11px] text-slate-500">Skor Pretest: Belum dikerjakan</div>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Konten Publik Desa</span>
                        <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center"><i class="bi bi-folder-check"></i></span>
                    </div>
                    <div id="monDesaContentStats" class="text-xl font-black text-slate-900 font-mono">Memuat...</div>
                    <div class="text-[11px] text-slate-500">Berita galeri &amp; dokumen output aktif</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-base font-black text-slate-900">Monitoring Alur Microlearning Desa</h3>
                        <button type="button" onclick="switchDescanMasterTab('mikrolearning')" class="px-3.5 py-1.5 rounded-xl bg-[#1A75BB] text-white font-bold text-xs cursor-pointer">
                            Buka Microlearning &rarr;
                        </button>
                    </div>
                    <div id="monDesaLearningStepsList" class="space-y-3 text-xs">
                        <div class="p-3.5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] text-slate-500">Memuat progres belajar desa...</div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-base font-black text-slate-900">Akses Cepat Editor &amp; Portal Desa</h3>
                        <a href="/descan/menu?desa={{ $lockedDesaSlug }}" target="_blank" class="px-3.5 py-1.5 rounded-xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-[#1A75BB] font-bold text-xs">
                            Buka Portal Publik &nearr;
                        </a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        <button type="button" onclick="switchDescanMasterTab('profile')" class="p-4 rounded-2xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-left cursor-pointer transition">
                            <div class="font-black text-slate-900"><i class="bi bi-compass-fill text-[#1A75BB] me-1.5"></i>Profile Desa</div>
                            <div class="text-[11px] text-slate-500 mt-1">Perbarui potensi, hero, &amp; video profil desa.</div>
                        </button>
                        <button type="button" onclick="switchDescanMasterTab('galeri')" class="p-4 rounded-2xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-left cursor-pointer transition">
                            <div class="font-black text-slate-900"><i class="bi bi-newspaper text-[#1A75BB] me-1.5"></i>Galeri Kegiatan</div>
                            <div class="text-[11px] text-slate-500 mt-1">Unggah dokumentasi berita &amp; agenda desa.</div>
                        </button>
                        <button type="button" onclick="switchDescanMasterTab('mikrolearning')" class="p-4 rounded-2xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-left cursor-pointer transition">
                            <div class="font-black text-slate-900"><i class="bi bi-mortarboard-fill text-[#1A75BB] me-1.5"></i>Microlearning</div>
                            <div class="text-[11px] text-slate-500 mt-1">Kerjakan Pretest, tonton Video, pelajari Materi.</div>
                        </button>
                        <button type="button" onclick="switchDescanMasterTab('output')" class="p-4 rounded-2xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-left cursor-pointer transition">
                            <div class="font-black text-slate-900"><i class="bi bi-folder-check text-[#1A75BB] me-1.5"></i>Output Desa</div>
                            <div class="text-[11px] text-slate-500 mt-1">Kelola Profil, Monografi, Tabel &amp; Leaflet.</div>
                        </button>
                    </div>
                </div>
            </div>
            @endif
        </section>

        <!-- ===================================================================== -->
        <!-- TAB 1: SUPERVISI 6 DESA BINAAN (BENTO GRID 6 DESA DENGAN ONE-CLICK LOGIN) -->
        <!-- ===================================================================== -->
        <section id="masterTabContent-desa" class="hidden space-y-6">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#FAFCFF] p-5 rounded-2xl border border-[#BFDBFE] shadow-xs">
                <div>
                    <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                        <i class="bi bi-buildings-fill text-[#1A75BB]"></i>
                        <span>Daftar 6 Desa Binaan Prioritas Desa Cantik 2026</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Klik <strong>"Buka Dashboard Desa"</strong> untuk langsung mengakses ruang kerja operasional desa binaan secara real-time sebagai Pembina BPS.
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EFF6FF] text-[#1A75BB] border border-[#93C5FD]/70 font-bold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>6 Desa Terverifikasi BPS</span>
                    </span>
                </div>
            </div>

            <!-- Grid 6 Kartu Desa Binaan -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($desaList as $d)
                <div class="bg-[#FAFCFF] rounded-2xl border border-[#BFDBFE] hover:border-[#2563EB]/50 overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col justify-between group">
                    
                    <div>
                        <!-- Header Gambar Desa & Tag Kecamatan -->
                        <div class="relative h-44 overflow-hidden bg-[#06182E]">
                            <img src="{{ $d['foto'] }}" onerror="this.src='/images/desa/kamisi.jpg'" alt="{{ $d['nama'] }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#06182E]/95 via-[#125488]/35 to-transparent flex flex-col justify-between p-4">
                                <div class="flex items-center justify-between">
                                    <span class="px-2.5 py-0.5 rounded-full bg-white/20 backdrop-blur-md text-white text-[10px] font-bold border border-white/30 uppercase tracking-wider">
                                        Kecamatan {{ $d['kecamatan'] }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#1A75BB]/85 border border-[#93C5FD]/40 backdrop-blur-md text-white text-[10px] font-extrabold shadow-xs">
                                        {{ $d['tahapan'] }}
                                    </span>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-white tracking-tight leading-tight">
                                        {{ $d['nama'] }}
                                    </h3>
                                    <div class="text-[11px] text-[#f1c40f] font-semibold mt-0.5">
                                        {{ $d['kategori'] }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ringkasan Indikator Desa -->
                        <div class="p-4 space-y-3">
                            <div class="text-xs text-slate-600 bg-[#F8FBFF] p-2.5 rounded-xl border border-[#BFDBFE]/70 flex items-start gap-2">
                                <i class="bi bi-star-fill text-amber-500 shrink-0 mt-0.5 text-xs"></i>
                                <span class="leading-relaxed"><strong>Potensi:</strong> {{ $d['komoditas'] }}</span>
                            </div>

                            <div class="grid grid-cols-3 gap-2 text-center text-xs">
                                <div class="p-2 rounded-xl bg-[#F8FBFF] border border-[#BFDBFE]/70">
                                    <div class="text-[10px] text-slate-400 font-bold uppercase">Penduduk</div>
                                    <div class="font-extrabold text-slate-800 text-sm font-mono mt-0.5">{{ number_format($d['penduduk'], 0, ',', '.') }}</div>
                                    <div class="text-[9px] text-slate-400">{{ $d['kk'] }} KK</div>
                                </div>
                                <div class="p-2 rounded-xl bg-[#F8FBFF] border border-[#BFDBFE]/70">
                                    <div class="text-[10px] text-slate-400 font-bold uppercase">IMK</div>
                                    <div class="font-extrabold text-amber-600 text-sm font-mono mt-0.5">{{ $d['imk'] }} Unit</div>
                                    <div class="text-[9px] text-slate-400">Usaha Mikro</div>
                                </div>
                                <div class="p-2 rounded-xl bg-[#F8FBFF] border border-[#BFDBFE]/70">
                                    <div class="text-[10px] text-slate-400 font-bold uppercase">Kemiskinan</div>
                                    <div class="font-extrabold text-[#1A75BB] text-sm font-mono mt-0.5">{{ $d['kemiskinan'] }}</div>
                                    <div class="text-[9px] text-slate-400">{{ $d['stunting'] }}</div>
                                </div>
                            </div>

                            <!-- Progres Tahapan Pembinaan BPS -->
                            <div>
                                <div class="flex items-center justify-between text-xs font-semibold mb-1">
                                    <span class="text-slate-600">Progres Pembinaan BPS</span>
                                    <span class="text-[#1A75BB] font-bold">{{ $d['progres'] }}%</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-[#EFF6FF] overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-[#125488] via-[#1A75BB] to-[#2563EB] rounded-full" style="width: {{ $d['progres'] }}%;"></div>
                                </div>
                            </div>

                            <!-- Aparatur & Agen -->
                            <div class="flex items-center justify-between text-xs text-slate-500 pt-1 border-t border-[#BFDBFE]/60">
                                <div class="truncate max-w-[160px]" title="Kepala Desa: {{ $d['kades'] }}">
                                    <i class="bi bi-person-fill text-[#0284C7]"></i>
                                    <span class="font-medium">{{ $d['kades'] }}</span>
                                </div>
                                <div class="font-semibold text-[#1A75BB]">
                                    {{ $d['agenCount'] }} Agen Terverifikasi
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi BPS (Supervisi & One-Click Impersonate) -->
                    <div class="p-4 pt-0 space-y-2">
                        <a href="/descan/menu?desa={{ $d['slug'] }}&menu=dashboard" class="w-full py-2.5 px-3 rounded-xl bg-gradient-to-r from-[#125488] to-[#1A75BB] hover:from-[#1A75BB] hover:to-[#0284C7] text-white font-bold text-xs transition flex items-center justify-center gap-2 shadow-sm cursor-pointer">
                            <span>Buka Dashboard Desa {{ $d['nama'] }}</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <a href="/descan/menu?desa={{ $d['slug'] }}&menu=profil" class="py-2 px-2.5 rounded-xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-[#125488] font-semibold text-center transition">
                                Monografi Data
                            </a>
                            <a href="/descan/menu?desa={{ $d['slug'] }}&menu=pretest" class="py-2 px-2.5 rounded-xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-[#125488] font-semibold text-center transition">
                                Nilai Ujian ({{ $d['avgScore'] }})
                            </a>
                        </div>
                    </div>

                </div>
                @endforeach
            </div>

        </section>

        <!-- ===================================================================== -->
        <!-- TAB 2: VERIFIKASI & REKAP DATA PODES 2025 UNTUK 6 DESA BINAAN -->
        <!-- ===================================================================== -->
        <section id="masterTabContent-podes" class="space-y-6 hidden">
            
            <div class="bg-[#FAFCFF] p-6 rounded-2xl border border-[#BFDBFE] shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#BFDBFE]/70">
                    <div>
                        <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                            <i class="bi bi-file-earmark-spreadsheet-fill text-[#1A75BB]"></i>
                            <span>Rekapitulasi Data Potensi Desa (PODES 2025) - 6 Desa Binaan</span>
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Data sinkron dari 9 instrumen PODES 2025 BPS Kabupaten Kolaka Utara yang telah divalidasi oleh Tim Pembina BPS.
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-[#125488] font-bold text-xs transition flex items-center gap-1.5 cursor-pointer">
                            <i class="bi bi-printer"></i>
                            <span>Cetak Laporan</span>
                        </button>
                        <button type="button" onclick="alert('Data PODES 6 Desa Binaan berhasil diunduh dalam format resmi BPS.')" class="px-3.5 py-2 rounded-xl bg-[#125488] hover:bg-[#1A75BB] text-white font-bold text-xs transition flex items-center gap-1.5 cursor-pointer shadow-xs">
                            <i class="bi bi-file-earmark-excel"></i>
                            <span>Ekspor Data</span>
                        </button>
                    </div>
                </div>

                <!-- Tabel Data Rekap PODES 6 Desa Binaan -->
                <div class="overflow-x-auto mt-4">
                    <table class="w-full text-left text-xs text-slate-700 border-collapse">
                        <thead>
                            <tr class="bg-[#EFF6FF]/75 text-[#125488] uppercase text-[10px] tracking-wider font-extrabold border-b border-[#BFDBFE]">
                                <th class="p-3">Desa / Kelurahan</th>
                                <th class="p-3">Kecamatan</th>
                                <th class="p-3 text-right">Penduduk</th>
                                <th class="p-3 text-right">KK</th>
                                <th class="p-3 text-right">IMK</th>
                                <th class="p-3 text-right">Listrik PLN</th>
                                <th class="p-3">Komoditas Unggulan</th>
                                <th class="p-3 text-center">Status BUMDes</th>
                                <th class="p-3 text-center">Status Verifikasi BPS</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#BFDBFE]/50">
                            @foreach($desaList as $d)
                            <tr class="hover:bg-[#F8FBFF] transition">
                                <td class="p-3 font-bold text-slate-900">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-[#1A75BB]"></span>
                                        <span>{{ $d['nama'] }}</span>
                                    </div>
                                </td>
                                <td class="p-3 font-medium">{{ $d['kecamatan'] }}</td>
                                <td class="p-3 text-right font-mono font-bold">{{ number_format($d['penduduk'], 0, ',', '.') }} Jiwa</td>
                                <td class="p-3 text-right font-mono">{{ $d['kk'] }} KK</td>
                                <td class="p-3 text-right font-mono font-bold text-amber-600">{{ $d['imk'] }} Unit</td>
                                <td class="p-3 text-right font-mono text-emerald-700 font-bold">100% Tercover</td>
                                <td class="p-3 text-slate-600 truncate max-w-[180px]">{{ $d['komoditas'] }}</td>
                                <td class="p-3 text-center">
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[10px]">Aktif (1 Unit)</span>
                                </td>
                                <td class="p-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full bg-[#EFF6FF] text-[#1A75BB] font-extrabold text-[10px] border border-[#93C5FD]/70">
                                        ✓ Terverifikasi BPS
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-[#EFF6FF]/50 font-bold text-slate-900 border-t-2 border-[#BFDBFE]">
                                <td class="p-3 uppercase" colspan="2">Total 6 Desa Binaan</td>
                                <td class="p-3 text-right font-mono text-[#1A75BB]">{{ number_format($totPop, 0, ',', '.') }} Jiwa</td>
                                <td class="p-3 text-right font-mono text-[#1A75BB]">{{ number_format($totKK, 0, ',', '.') }} KK</td>
                                <td class="p-3 text-right font-mono text-amber-700">{{ $totIKM }} Unit</td>
                                <td class="p-3 text-right font-mono text-emerald-700">100%</td>
                                <td class="p-3" colspan="3">Status Pembinaan: Sangat Memuaskan (Level Mandiri)</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

            </div>

        </section>

        <!-- ===================================================================== -->
        <!-- TAB 3: MANAJEMEN 24 AGEN STATISTIK DESA & SERTIFIKASI BPS -->
        <!-- ===================================================================== -->
        <section id="masterTabContent-agen" class="space-y-6 hidden">
            
            <div class="bg-[#FAFCFF] p-6 rounded-2xl border border-[#BFDBFE] shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#BFDBFE]/70">
                    <div>
                        <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                            <i class="bi bi-award-fill text-[#1A75BB]"></i>
                            <span>Daftar 24 Agen Statistik Resmi 6 Desa Binaan</span>
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Aparatur dan pemuda desa yang telah melalui pembinaan literasi data, evaluasi pre-test/post-test, dan sertifikasi resmi BPS.
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <select id="filterAgenDesa" onchange="filterAgenByDesa(this.value)" class="py-2 px-3 rounded-xl border border-[#BFDBFE] bg-white text-xs font-bold text-[#125488] focus:outline-none focus:ring-2 focus:ring-[#1A75BB]">
                            <option value="all">Semua Desa (24 Agen)</option>
                            <option value="kamisi">Desa Kamisi (4)</option>
                            <option value="koroha">Desa Koroha (4)</option>
                            <option value="malamala">Kel. Mala-Mala (4)</option>
                            <option value="lapolu">Desa Lapolu (4)</option>
                            <option value="tanggeawo">Desa Tanggeawo (4)</option>
                            <option value="mattirobulu">Desa Mattiro Bulu (4)</option>
                        </select>
                    </div>
                </div>

                <!-- Tabel Agen Statistik -->
                <div class="overflow-x-auto mt-4">
                    <table class="w-full text-left text-xs text-slate-700 border-collapse">
                        <thead>
                            <tr class="bg-[#EFF6FF]/75 text-[#125488] uppercase text-[10px] tracking-wider font-extrabold border-b border-[#BFDBFE]">
                                <th class="p-3">No</th>
                                <th class="p-3">Nama Agen Statistik</th>
                                <th class="p-3">Desa Binaan</th>
                                <th class="p-3">Jabatan / Peran di Desa</th>
                                <th class="p-3 text-center">Pre-test</th>
                                <th class="p-3 text-center">Post-test</th>
                                <th class="p-3 text-center">Status Kelulusan</th>
                                <th class="p-3 text-center">Nomor Sertifikat</th>
                                <th class="p-3 text-center">Aksi BPS</th>
                            </tr>
                        </thead>
                        <tbody id="agenTableBody" class="divide-y divide-slate-100">
                            <!-- Injeksi JS renderAgenTable() -->
                        </tbody>
                    </table>
                </div>

            </div>

        </section>

        <!-- ===================================================================== -->
        <!-- TAB 4: MODUL VIDEO MICROLEARNING RESMI BPS KABUPATEN KOLAKA UTARA -->
        <!-- ===================================================================== -->
        <section id="masterTabContent-video" class="space-y-6 hidden">
            
            <div class="bg-[#FAFCFF] p-6 rounded-2xl border border-[#BFDBFE] shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#BFDBFE]/70">
                    <div>
                        <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                            <i class="bi bi-play-circle-fill text-[#1A75BB]"></i>
                            <span>Pusat Video Microlearning Pembinaan Statistik Sektoral</span>
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Kurikulum digital 4 seri resmi BPS Kabupaten Kolaka Utara untuk pembinaan Agen Statistik Desa Mandiri.
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-[#EFF6FF] text-[#1A75BB] border border-[#93C5FD]/70 text-xs font-bold w-fit">
                        4 Seri Modul Lengkap
                    </span>
                </div>

                <!-- Video Player & Playlist Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-6 items-start">
                    
                    <!-- Sisi Kiri: Video Player Utama -->
                    <div class="lg:col-span-8 bg-[#06182E] rounded-2xl overflow-hidden shadow-xl border border-[#125488]">
                        <div class="relative w-full aspect-video bg-black">
                            <iframe id="masterVideoIframe" 
                                    class="w-full h-full" 
                                    src="https://www.youtube.com/embed/RXV4X0cOIA0?enablejsapi=1&rel=0" 
                                    title="Video Microlearning Desa Cantik BPS Kolaka Utara" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                    allowfullscreen>
                            </iframe>
                        </div>
                        <div class="p-4 sm:p-5 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span id="masterVidCurrentTag" class="text-[10px] font-extrabold text-[#f1c40f] uppercase tracking-widest">Materi Seri 1</span>
                                <h3 id="masterVidCurrentTitle" class="text-lg font-bold text-white leading-tight mt-0.5">
                                    Profil &amp; Pengenalan Desa Cantik BPS Kolaka Utara
                                </h3>
                                <p id="masterVidCurrentDesc" class="text-xs text-blue-100/80 mt-1">
                                    Pengantar filosofi Satu Data Indonesia (SDI), urgensi literasi statistik bagi aparatur desa, dan roadmap pembinaan.
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" onclick="toggleMasterVideoSound()" id="btnMasterVidSound" class="px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs transition flex items-center gap-1.5 cursor-pointer">
                                    <i class="bi bi-volume-up-fill text-sm"></i>
                                    <span id="textMasterVidSound">Suara Aktif</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Sisi Kanan: Playlist 4 Seri -->
                    <div class="lg:col-span-4 bg-[#F8FBFF] p-4 rounded-2xl border border-[#BFDBFE] space-y-3">
                        <div class="flex items-center justify-between pb-2 border-b border-[#BFDBFE]/70">
                            <h4 class="font-bold text-xs text-[#125488] uppercase tracking-wider">Daftar Modul (Playlist)</h4>
                            <span class="text-[11px] font-semibold text-[#1A75BB]">4 Seri Tersedia</span>
                        </div>

                        <div class="space-y-2">
                            <!-- Seri 1 -->
                            <div onclick="selectMasterVideo(0)" id="masterPlayItem-0" class="p-3 rounded-xl bg-[#EFF6FF] border-2 border-[#1A75BB] text-slate-900 cursor-pointer transition shadow-2xs">
                                <div class="flex items-center justify-between text-[10px] font-bold text-[#1A75BB]">
                                    <span>SERI 1 (SEDANG DIPUTAR)</span>
                                    <span>4 Menit</span>
                                </div>
                                <div class="font-bold text-xs mt-0.5">1. Profil &amp; Pengenalan Desa Cantik</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">BPS Kabupaten Kolaka Utara</div>
                            </div>

                            <!-- Seri 2 -->
                            <div onclick="selectMasterVideo(1)" id="masterPlayItem-1" class="p-3 rounded-xl bg-white border border-[#BFDBFE] hover:border-[#2563EB] text-slate-900 cursor-pointer transition shadow-2xs">
                                <div class="flex items-center justify-between text-[10px] font-bold text-slate-500">
                                    <span>SERI 2</span>
                                    <span>6 Menit</span>
                                </div>
                                <div class="font-bold text-xs mt-0.5">2. Konsep Dasar Statistik Sektoral</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Standarisasi Metadata &amp; Variabel</div>
                            </div>

                            <!-- Seri 3 -->
                            <div onclick="selectMasterVideo(2)" id="masterPlayItem-2" class="p-3 rounded-xl bg-white border border-[#BFDBFE] hover:border-[#2563EB] text-slate-900 cursor-pointer transition shadow-2xs">
                                <div class="flex items-center justify-between text-[10px] font-bold text-slate-500">
                                    <span>SERI 3</span>
                                    <span>8 Menit</span>
                                </div>
                                <div class="font-bold text-xs mt-0.5">3. Tata Cara Pengisian Data PODES 2025</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">9 Instrumen Verifikasi Lapangan</div>
                            </div>

                            <!-- Seri 4 -->
                            <div onclick="selectMasterVideo(3)" id="masterPlayItem-3" class="p-3 rounded-xl bg-white border border-[#BFDBFE] hover:border-[#2563EB] text-slate-900 cursor-pointer transition shadow-2xs">
                                <div class="flex items-center justify-between text-[10px] font-bold text-slate-500">
                                    <span>SERI 4</span>
                                    <span>7 Menit</span>
                                </div>
                                <div class="font-bold text-xs mt-0.5">4. Praktik Pengolahan Excel &amp; Grafik</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Rumus Analitik &amp; Visualisasi</div>
                            </div>
                        </div>

                        <!-- Info Sertifikasi -->
                        <div class="mt-4 p-3 bg-amber-50 rounded-xl border border-amber-200 text-xs text-amber-900 space-y-1">
                            <div class="font-bold flex items-center gap-1.5">
                                <i class="bi bi-info-circle-fill text-amber-600"></i>
                                <span>Syarat Kelulusan Agen BPS</span>
                            </div>
                            <p class="text-[11px] leading-relaxed text-amber-800">
                                Agen statistik diwajibkan menyelesaikan 4 seri video ini sebelum menuntaskan evaluasi Post-Test dengan passing grade minimal 70.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <!-- ===================================================================== -->
        <!-- TAB 5: CATATAN SUPERVISI & PEMBINAAN LAPANGAN BPS -->
        <!-- ===================================================================== -->
        <section id="masterTabContent-log" class="space-y-6 hidden">
            
            <div class="bg-[#FAFCFF] p-6 rounded-2xl border border-[#BFDBFE] shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#BFDBFE]/70">
                    <div>
                        <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                            <i class="bi bi-journal-check text-[#1A75BB]"></i>
                            <span>Catatan &amp; Riwayat Pembinaan Lapangan BPS</span>
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Dokumentasi pelaksanaan bimbingan teknis statistik sektoral BPS Kabupaten Kolaka Utara ke desa binaan.
                        </p>
                    </div>
                    <button type="button" onclick="showNewLogModal()" class="px-3.5 py-2 rounded-xl bg-[#125488] hover:bg-[#1A75BB] text-white font-bold text-xs transition flex items-center gap-1.5 cursor-pointer shadow-xs">
                        <i class="bi bi-plus-circle"></i>
                        <span>Tambah Catatan Supervisi</span>
                    </button>
                </div>

                <!-- Timeline Log Supervisi -->
                <div class="space-y-4 mt-6">
                    
                    <div class="p-4 rounded-2xl bg-[#F8FBFF] border border-[#BFDBFE] flex flex-col md:flex-row md:items-start justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[10px]">Desa Kamisi (Kodeoha)</span>
                                <span class="text-xs text-slate-400">• 24 November 2026</span>
                            </div>
                            <h4 class="font-bold text-sm text-slate-900">Bimbingan Teknis Standarisasi Metadata &amp; Validasi Data PODES</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Tim BPS melakukan asistensi tatap muka bersama 4 Agen Statistik Desa Kamisi. Seluruh 9 berkas PODES berhasil divalidasi dengan status 100% konsisten.
                            </p>
                            <div class="text-[11px] text-[#1A75BB] font-semibold pt-1">
                                Tim Pembina BPS: Muh. Risal, S.St &amp; Tim Statistik Sosial BPS Kolaka Utara
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-xs shrink-0 self-start">
                            ✓ Terlaksana
                        </span>
                    </div>

                    <div class="p-4 rounded-2xl bg-[#F8FBFF] border border-[#BFDBFE] flex flex-col md:flex-row md:items-start justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1A75BB] font-extrabold text-[10px]">Desa Lapolu (Tiwu)</span>
                                <span class="text-xs text-slate-400">• 20 November 2026</span>
                            </div>
                            <h4 class="font-bold text-sm text-slate-900">Verifikasi Lapangan Klaster 75 IKM &amp; Uji Coba Pengisian Web Desa</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Pendampingan langsung penginputan potensi industri kecil menengah dan data monografi spasial desa. Hasil evaluasi post-test agen mencapai rata-rata 86.
                            </p>
                            <div class="text-[11px] text-[#1A75BB] font-semibold pt-1">
                                Tim Pembina BPS: Tim Neraca Wilayah &amp; Analisis Statistik BPS Kolut
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-xs shrink-0 self-start">
                            ✓ Terlaksana
                        </span>
                    </div>

                    <div class="p-4 rounded-2xl bg-[#F8FBFF] border border-[#BFDBFE] flex flex-col md:flex-row md:items-start justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-extrabold text-[10px]">Kelurahan Mala-Mala (Kodeoha)</span>
                                <span class="text-xs text-slate-400">• 17 November 2026</span>
                            </div>
                            <h4 class="font-bold text-sm text-slate-900">Uji Publik Data Sektoral &amp; Evaluasi Sertifikasi Agen Statistik</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Pemeriksaan kelengkapan registrasi desa dan uji pemahaman aparatur kelurahan. 4 Agen dinyatakan Kompeten dengan nilai rata-rata 95.
                            </p>
                            <div class="text-[11px] text-[#1A75BB] font-semibold pt-1">
                                Tim Pembina BPS: Kepala BPS Kab. Kolaka Utara &amp; Koordinator Statistik Sektoral
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-xs shrink-0 self-start">
                            ✓ Terlaksana
                        </span>
                    </div>

                </div>

            </div>

        </section>

            <!-- =================================================================== -->
            <!-- EDITOR KONTEN HALAMAN PUBLIK: 1. PROFILE                            -->
            <!-- =================================================================== -->
            <div id="masterTabContent-profile" class="space-y-6">
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-lg font-black text-slate-900">1. Editor Profile Desa (Sinkron Halaman Publik)</h3>
                            <p class="text-xs text-slate-500">Perubahan di sini langsung tampil di halaman publik <strong>Profile Desa</strong>.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <select id="adminEditorDesaSelect" onchange="onAdminEditorDesaChanged(this.value)" class="px-3.5 py-2 rounded-xl border border-[#BFDBFE] bg-[#F1F6FA] text-xs font-bold text-slate-800">
                                <option value="kamisi">Desa Kamisi (Kodeoha)</option>
                                <option value="koroha">Desa Koroha (Kodeoha)</option>
                                <option value="malamala">Kelurahan Mala-Mala (Kodeoha)</option>
                                <option value="lapolu">Desa Lapolu (Tiwu)</option>
                                <option value="tanggeawo">Desa Tanggeawo (Tiwu)</option>
                                <option value="mattirobulu">Desa Mattiro Bulu (Tiwu)</option>
                            </select>
                            <a id="btnPreviewPublicProfile" href="/descan/menu?desa=kamisi&menu=dashboard" target="_blank" class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-bold flex items-center gap-1.5">
                                <i class="bi bi-box-arrow-up-right"></i><span>Lihat Publik</span>
                            </a>
                        </div>
                    </div>

                    <form onsubmit="saveAdminProfileForm(event)" class="space-y-6 text-xs">
                        <!-- BLOK A: HERO PANORAMA & IDENTITAS -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4">
                            <div class="font-extrabold text-sm text-[#1A75BB] flex items-center gap-2">
                                <i class="bi bi-image-fill"></i>
                                <span>Section 1: Hero Panorama &amp; Identitas Desa</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Nama Desa / Kelurahan</label>
                                    <input type="text" id="admProfTitle" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Kecamatan</label>
                                    <input type="text" id="admProfKec" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-3 items-center">
                                    <div class="md:col-span-2 space-y-2">
                                        <label class="block font-bold text-slate-700">Foto Panorama Hero (Tampil di Publik Sekarang)</label>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <input type="text" id="admProfHeroImg" oninput="document.getElementById('admProfHeroImgPreview').src = this.value || '/images/desa/kamisi.jpg'" class="flex-1 min-w-[200px] px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-mono">
                                            <label class="px-3.5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shrink-0 transition">
                                                <i class="bi bi-images"></i>
                                                <span>Ganti dari Galeri</span>
                                                <input type="file" accept="image/*" class="hidden" onchange="uploadDescanAdminImage(this, 'admProfHeroImg', 'admProfHeroImgPreview')">
                                            </label>
                                        </div>
                                    </div>
                                    <div class="h-24 rounded-xl overflow-hidden border border-slate-300 bg-slate-200">
                                        <img id="admProfHeroImgPreview" src="/images/desa/kamisi.jpg" alt="Preview Hero" class="w-full h-full object-cover">
                                    </div>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block font-bold text-slate-700 mb-1">Deskripsi Singkat Hero Desa</label>
                                    <textarea id="admProfIntro" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-medium"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- BLOK B: DESTINASI WISATA & IKON DESA (OPSIONAL PER DESA) -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="font-extrabold text-sm text-[#1A75BB] flex items-center gap-2">
                                    <i class="bi bi-compass-fill"></i>
                                    <span>Section 2A: Destinasi Wisata &amp; Ikon Desa (Opsional)</span>
                                </div>
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span id="admProfTourismSaveStatus" class="hidden px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold"></span>
                                    <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white border border-[#BFDBFE] text-xs font-bold text-slate-700 cursor-pointer select-none">
                                        <input type="checkbox" id="admProfHasTourism" checked onchange="toggleAdminTourismSection(this.checked, true)" class="w-4 h-4 accent-[#1A75BB] rounded">
                                        <span>Desa ini memiliki destinasi wisata</span>
                                    </label>
                                    <button type="button" id="btnAddAdminTourismPlace" onclick="addAdminTourismPlace()" class="px-3 py-1.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold text-xs cursor-pointer inline-flex items-center gap-1 transition">
                                        <i class="bi bi-plus-circle"></i>
                                        <span>Tambah Destinasi</span>
                                    </button>
                                </div>
                            </div>
                            <div id="admProfNoTourismBanner" class="hidden p-4 rounded-xl bg-white border border-dashed border-[#BFDBFE] text-slate-600 text-xs flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="font-bold text-slate-800"><i class="bi bi-info-circle-fill text-[#1A75BB] me-1.5"></i>Mode Desa Non-Wisata Aktif</div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Saat disimpan, bagian <strong>Destinasi Wisata</strong> tidak akan ditampilkan di halaman publik desa ini (hanya tampil Keunggulan Desa &amp; Potensi Ekonomi/UMKM).</p>
                                </div>
                            </div>
                            <div id="admProfPlacesContainer" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
                        </div>

                        <!-- BLOK C: 4 KEUNGGULAN UTAMA DESA -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4">
                            <div class="font-extrabold text-sm text-[#1A75BB] flex items-center gap-2">
                                <i class="bi bi-stars"></i>
                                <span>Section 2B: 4 Keunggulan Utama Desa</span>
                            </div>
                            <div id="admProfKeunggulanContainer" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
                        </div>

                        <!-- BLOK D: DATA UTAMA, UMKM & GRAFIK USIA -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4">
                            <div class="font-extrabold text-sm text-[#1A75BB] flex items-center gap-2">
                                <i class="bi bi-bar-chart-fill"></i>
                                <span>Section 3: Data Utama, UMKM &amp; Komposisi Usia</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Total Penduduk (Jiwa)</label>
                                    <input type="number" id="admProfPenduduk" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Jumlah Kepala Keluarga (KK)</label>
                                    <input type="number" id="admProfKk" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Luas Wilayah</label>
                                    <div class="flex items-stretch rounded-xl border border-slate-300 bg-white overflow-hidden focus-within:ring-2 focus-within:ring-[#1A75BB]/20 focus-within:border-[#1A75BB]">
                                        <input type="text" id="admProfLuas" inputmode="decimal" placeholder="14.80" class="w-full px-3.5 py-2.5 bg-transparent font-semibold focus:outline-none">
                                        <span class="px-3.5 flex items-center justify-center bg-[#F1F6FA] border-l border-slate-300 text-xs font-extrabold text-slate-700 select-none shrink-0">km<sup>2</sup></span>
                                    </div>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Jumlah Dusun</label>
                                    <input type="number" id="admProfDusun" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Jumlah RT</label>
                                    <input type="number" id="admProfRt" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Topografi Wilayah</label>
                                    <input type="text" id="admProfTopografi" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Komoditas Unggulan</label>
                                    <input type="text" id="admProfKomoditas" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Unit IKM / UMKM</label>
                                    <input type="number" id="admProfIkm" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Jumlah BUMDes</label>
                                    <input type="number" id="admProfBumdes" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                            </div>
                            <div class="pt-2 border-t border-[#BFDBFE]">
                                <label class="block font-bold text-slate-700 mb-2">Komposisi Kelompok Usia Grafik Donut (%)</label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-500 block mb-1">Anak (0–14) %</span>
                                        <input type="number" id="admProfUsia0" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-500 block mb-1">Produktif (15–49) %</span>
                                        <input type="number" id="admProfUsia1" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-500 block mb-1">Pra-Lansia (50–64) %</span>
                                        <input type="number" id="admProfUsia2" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-500 block mb-1">Lansia (65+) %</span>
                                        <input type="number" id="admProfUsia3" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- BLOK E: VIDEO PROFIL / DOKUMENTASI DESA -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="font-extrabold text-sm text-[#1A75BB] flex items-center gap-2">
                                    <i class="bi bi-play-btn-fill"></i>
                                    <span>Section 4: Video Profil &amp; Dokumentasi Desa (Putar dari Link)</span>
                                </div>
                                <span class="text-[11px] text-slate-500 font-semibold">Mendukung link YouTube, Shorts, Google Drive, Vimeo, atau MP4 langsung</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Judul Video</label>
                                    <input type="text" id="admProfVideoTitle" placeholder="Contoh: Video Profil Desa Kamisi" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block font-bold text-slate-700 mb-1">Link / URL Video</label>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <input type="text" id="admProfVideoUrl" onkeydown="if(event.key==='Enter'){event.preventDefault();playAdminProfileVideo();}" placeholder="Tempel link video (https://www.youtube.com/watch?v=... / youtu.be/... / .mp4)" class="flex-1 min-w-[220px] px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-mono">
                                        <button type="button" onclick="playAdminProfileVideo()" class="px-4 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold inline-flex items-center gap-1.5 cursor-pointer shrink-0 transition">
                                            <i class="bi bi-play-fill text-sm"></i>
                                            <span>Putar Video</span>
                                        </button>
                                        <button type="button" onclick="stopDescanVideoPlayer('admProfVideoPlayerBox')" class="px-3.5 py-2.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold inline-flex items-center gap-1 cursor-pointer shrink-0 transition">
                                            <i class="bi bi-stop-fill"></i>
                                            <span>Stop</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div id="admProfVideoPlayerBox" class="w-full max-w-3xl aspect-video rounded-2xl overflow-hidden border border-[#BFDBFE] bg-slate-900 flex items-center justify-center text-slate-400 text-xs font-semibold">
                                <div class="text-center px-4 space-y-1.5">
                                    <i class="bi bi-play-circle text-3xl text-white/50 block"></i>
                                    <p>Tempel link video di atas lalu klik <strong class="text-white">Putar Video</strong> untuk memutar langsung di halaman ini.</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="px-6 py-3 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow cursor-pointer">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan Profile ke Halaman Publik
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- =================================================================== -->
            <!-- EDITOR KONTEN HALAMAN PUBLIK: 2. GALERI KEGIATAN                    -->
            <!-- =================================================================== -->
            <div id="masterTabContent-galeri" class="hidden space-y-6">
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-lg font-black text-slate-900">2. Editor Galeri &amp; Berita Kegiatan Desa</h3>
                            <p class="text-xs text-slate-500">Tambah atau hapus laporan/berita kegiatan yang tampil di halaman publik <strong>Galeri</strong>.</p>
                        </div>
                        <span id="admGaleriDesaBadge" class="px-3 py-1 rounded-full bg-[#EFF6FF] text-[#1A75BB] font-bold text-xs">Desa Kamisi</span>
                    </div>

                    <!-- Pengaturan Tajuk Halaman Galeri Publik -->
                    <form onsubmit="saveAdminGaleriHeader(event)" class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs bg-[#F1F6FA] p-4 rounded-2xl border border-[#BFDBFE]">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Judul Halaman Galeri Publik</label>
                            <input type="text" id="admGalHeaderTitle" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div class="md:col-span-2 flex flex-col sm:flex-row gap-2 sm:items-end">
                            <div class="flex-1">
                                <label class="block font-bold text-slate-700 mb-1">Subjudul / Keterangan Halaman Galeri</label>
                                <input type="text" id="admGalHeaderSub" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-medium">
                            </div>
                            <button type="submit" class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shrink-0 cursor-pointer">
                                Simpan Tajuk Galeri
                            </button>
                        </div>
                    </form>

                    <!-- Form Tambah / Edit Berita & Kegiatan -->
                    <form onsubmit="addAdminGaleriItem(event)" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs bg-[#F1F6FA] p-4 rounded-2xl border border-[#BFDBFE]">
                        <input type="hidden" id="admGalEditIdx" value="">
                        <div class="md:col-span-2 flex items-center justify-between">
                            <span id="admGalFormModeLabel" class="font-extrabold text-[#1A75BB]">Tambah Berita / Kegiatan Baru</span>
                            <button type="button" id="admGalCancelEditBtn" onclick="cancelEditAdminGaleri()" class="hidden px-3 py-1 rounded-lg bg-white border border-slate-300 text-slate-700 font-bold cursor-pointer">Batal Edit</button>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Judul Berita / Kegiatan</label>
                            <input type="text" id="admGalTitle" required class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kategori</label>
                                <select id="admGalCat" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                    <option value="pembinaan">Pembinaan &amp; Pelatihan</option>
                                    <option value="potensi">Ekonomi &amp; UMKM</option>
                                    <option value="alam">Alam &amp; Lingkungan</option>
                                    <option value="pelayanan">Pelayanan Warga</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Tanggal</label>
                                <input type="text" id="admGalDate" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold" value="Desember 2026">
                            </div>
                        </div>
                        <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-3 items-center">
                            <div class="md:col-span-2 space-y-1.5">
                                <label class="block font-bold text-slate-700">Gambar / Foto Kegiatan</label>
                                <div class="flex flex-wrap items-center gap-2">
                                    <input type="text" id="admGalImg" oninput="document.getElementById('admGalImgPreview').src = this.value || '/images/desa/kamisi.jpg'" class="flex-1 min-w-[200px] px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold" value="/images/desa/kamisi.jpg">
                                    <label class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shrink-0 transition">
                                        <i class="bi bi-images"></i>
                                        <span>Pilih dari Galeri</span>
                                        <input type="file" accept="image/*" class="hidden" onchange="uploadDescanAdminImage(this, 'admGalImg', 'admGalImgPreview')">
                                    </label>
                                </div>
                            </div>
                            <div class="h-20 rounded-xl overflow-hidden border border-slate-300 bg-slate-200">
                                <img id="admGalImgPreview" src="/images/desa/kamisi.jpg" alt="Preview Kegiatan" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Label Badge</label>
                            <input type="text" id="admGalBadge" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold" value="Laporan Kegiatan">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 mb-1">Isi Ringkas Berita / Liputan</label>
                            <textarea id="admGalCaption" rows="2" required class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-medium"></textarea>
                        </div>
                        <div class="md:col-span-2 flex justify-end">
                            <button type="submit" id="admGalSubmitBtn" class="px-5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer">
                                + Terbitkan ke Halaman Galeri Publik
                            </button>
                        </div>
                    </form>

                    <div class="space-y-2">
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-extrabold text-slate-800">Daftar Berita &amp; Kegiatan yang Tampil di Halaman Publik Sekarang</span>
                            <span class="text-slate-500">Item #1 otomatis menjadi <strong>Berita Utama</strong></span>
                        </div>
                        <div id="admGaleriList" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs"></div>
                    </div>
                </div>
            </div>

            <!-- =================================================================== -->
            <!-- 3. MIKROLEARNING TERPADU (PRETEST -> VIDEO -> MATERI)               -->
            <!-- =================================================================== -->
            <div id="masterTabContent-mikrolearning" class="hidden space-y-6">
                @if(!$isVillageOperator)
                <!-- ROLE A: MASTER ADMIN BPS (PEMBUAT SOAL PRETEST, VIDEO, & MATERI) -->
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#EFF6FF] text-[#1A75BB] font-extrabold text-[10px] uppercase tracking-wider mb-1">
                                <i class="bi bi-shield-lock-fill"></i> Master Admin BPS Builder
                            </div>
                            <h3 class="text-lg font-black text-slate-900">3. Pengelolaan Microlearning Terpadu</h3>
                            <p class="text-xs text-slate-500">Susun <strong>Soal Pretest (Pilihan Ganda)</strong>, <strong>Video Materi</strong>, dan <strong>Materi Pembelajaran</strong> untuk dikerjakan &amp; dipelajari oleh Admin Desa.</p>
                        </div>
                        <button type="button" id="btnSaveUnifiedMikrolearning" onclick="saveAdminUnifiedMikrolearning()" class="px-5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold text-xs cursor-pointer inline-flex items-center gap-2 shadow-xs">
                            <i class="bi bi-check2-circle"></i>
                            <span>Simpan Semua Pengaturan Microlearning</span>
                        </button>
                    </div>

                    <!-- 4 Sub-Tab Kelola Modul BPS -->
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="switchBpsMikroSubTab('pretest')" id="bpsMikroTabBtn-pretest" class="bps-mikro-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#1A75BB] text-white cursor-pointer">
                            1. Soal Pretest (Pilihan Ganda)
                        </button>
                        <button type="button" onclick="switchBpsMikroSubTab('video')" id="bpsMikroTabBtn-video" class="bps-mikro-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer">
                            2. Video Materi
                        </button>
                        <button type="button" onclick="switchBpsMikroSubTab('materi')" id="bpsMikroTabBtn-materi" class="bps-mikro-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer">
                            3. Materi &amp; Buku Pedoman
                        </button>
                        <button type="button" onclick="switchBpsMikroSubTab('rekap')" id="bpsMikroTabBtn-rekap" class="bps-mikro-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer">
                            Progres Admin Desa
                        </button>
                    </div>

                    <!-- SUB-TAB 1: BUILDER SOAL PRETEST PILIHAN GANDA -->
                    <div id="bpsMikroSubPanel-pretest" class="space-y-4 text-xs">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 p-4 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE]">
                            <div class="md:col-span-2">
                                <label class="block font-bold text-slate-700 mb-1">Judul Evaluasi Pretest</label>
                                <input type="text" id="admPreTitle" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white font-semibold" value="Evaluasi Pretest Kompetensi Agen Statistik Desa Cantik 2026">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nilai Minimal Lulus (Passing Grade)</label>
                                <input type="number" id="admPrePassing" min="0" max="100" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white font-semibold" value="70">
                            </div>
                            <div class="md:col-span-3">
                                <label class="block font-bold text-slate-700 mb-1">Instruksi Pengerjaan untuk Admin Desa</label>
                                <textarea id="admPreDesc" rows="2" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white font-medium">Kerjakan soal Pretest pilihan ganda terlebih dahulu untuk membuka akses ke Video Materi dan Materi Pembelajaran.</textarea>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900">Daftar Soal Pilihan Ganda (A, B, C, D)</h4>
                                <p class="text-[11px] text-slate-500">Tambahkan atau ubah soal pilihan ganda beserta kunci jawabannya.</p>
                            </div>
                            <button type="button" id="btnAddPretestQuestion" onclick="addBpsPretestQuestion()" class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5">
                                <i class="bi bi-plus-circle"></i>
                                <span>Tambah Soal Pilihan Ganda</span>
                            </button>
                        </div>

                        <div id="bpsQuestionsList" class="space-y-3"></div>
                    </div>

                    <!-- SUB-TAB 2: BUILDER VIDEO MATERI -->
                    <div id="bpsMikroSubPanel-video" class="hidden space-y-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900">Daftar Video Materi Pembelajaran</h4>
                                <p class="text-[11px] text-slate-500">Masukkan judul, tautan video YouTube/MP4, durasi, dan ringkasan materi video.</p>
                            </div>
                            <button type="button" id="btnAddMikroVideo" onclick="addBpsMikroVideo()" class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5">
                                <i class="bi bi-plus-circle"></i>
                                <span>Tambah Video Materi</span>
                            </button>
                        </div>

                        <div id="bpsVideosList" class="space-y-3"></div>

                        <div class="p-3.5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-slate-700">Pemutar Preview Video Microlearning</span>
                                <button type="button" onclick="stopDescanVideoPlayer('admMikroVideoPlayerBox')" class="px-2.5 py-1 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold cursor-pointer">Stop</button>
                            </div>
                            <div id="admMikroVideoPlayerBox" class="w-full max-w-3xl aspect-video rounded-2xl overflow-hidden border border-[#BFDBFE] bg-slate-900 flex items-center justify-center text-slate-400 text-xs font-semibold">
                                <p>Klik tombol <strong class="text-white">Putar</strong> pada salah satu video di atas untuk melihat preview.</p>
                            </div>
                        </div>
                    </div>

                    <!-- SUB-TAB 3: BUILDER MATERI & BUKU PEDOMAN -->
                    <div id="bpsMikroSubPanel-materi" class="hidden space-y-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900">Daftar Materi Bacaan &amp; Buku Pedoman</h4>
                                <p class="text-[11px] text-slate-500">Buat ringkasan materi teks dan unggah dokumen PDF/Word/PPT/Excel agar dipelajari Admin Desa.</p>
                            </div>
                            <button type="button" id="btnAddMikroMateri" onclick="addBpsMikroMateri()" class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5">
                                <i class="bi bi-plus-circle"></i>
                                <span>Tambah Materi</span>
                            </button>
                        </div>

                        <div id="bpsMaterialsList" class="space-y-3"></div>
                    </div>

                    <!-- SUB-TAB 4: REKAP PROGRES ADMIN DESA -->
                    <div id="bpsMikroSubPanel-rekap" class="hidden space-y-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900">Rekap Pengerjaan Pretest, Video, &amp; Materi oleh Admin Desa</h4>
                                <p class="text-[11px] text-slate-500">Pantau kelulusan pretest, penyelesaian video, dan pemahaman materi tiap desa binaan.</p>
                            </div>
                            <button type="button" onclick="loadAdminPublicContent(activeAdminEditorDesa)" class="px-3.5 py-1.5 rounded-xl bg-[#F1F6FA] border border-[#BFDBFE] text-[#1A75BB] font-bold cursor-pointer inline-flex items-center gap-1">
                                <i class="bi bi-arrow-clockwise"></i><span>Segarkan Data</span>
                            </button>
                        </div>
                        <div class="overflow-x-auto border border-slate-200 rounded-2xl">
                            <table class="w-full text-left border-collapse">
                                <thead class="bg-[#F1F6FA] text-slate-700 uppercase text-[10px]">
                                    <tr>
                                        <th class="p-3">Desa Binaan</th>
                                        <th class="p-3 text-center">Tahap 1: Nilai Pretest</th>
                                        <th class="p-3 text-center">Tahap 2: Video Materi</th>
                                        <th class="p-3 text-center">Tahap 3: Materi</th>
                                        <th class="p-3 text-center">Status Modul</th>
                                    </tr>
                                </thead>
                                <tbody id="bpsLearningProgressBody" class="divide-y divide-slate-100"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @else
                <!-- ROLE B: ADMIN DESA (MENGERJAKAN PRETEST -> MENONTON VIDEO -> MEMPELAJARI MATERI) -->
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-extrabold text-[10px] uppercase tracking-wider mb-1">
                                <i class="bi bi-mortarboard-fill"></i> Modul Pembelajaran Admin Desa
                            </div>
                            <h3 class="text-lg font-black text-slate-900">3. Microlearning Desa Cantik</h3>
                            <p class="text-xs text-slate-500">Ikuti urutan belajar: <strong>1) Kerjakan Pretest</strong> &rarr; <strong>2) Tonton Video Materi</strong> &rarr; <strong>3) Pelajari Materi</strong>.</p>
                        </div>
                        <span id="desaMikroOverallBadge" class="px-3.5 py-1.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 font-extrabold text-xs">
                            Tahap 1: Kerjakan Pretest
                        </span>
                    </div>

                    <!-- 3-Step Sequential Stepper -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                        <button type="button" id="desaStepTab-pretest" onclick="switchDesaLearningStep('pretest')" class="p-3.5 rounded-2xl border-2 border-[#1A75BB] bg-[#EFF6FF] text-left cursor-pointer transition">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-black text-[#1A75BB]">Langkah 1: Pretest Pilihan Ganda</span>
                                <span id="desaStepBadge-pretest" class="px-2 py-0.5 rounded-full bg-[#1A75BB] text-white text-[10px] font-bold">Aktif</span>
                            </div>
                            <div class="text-[11px] text-slate-600">Kerjakan soal pilihan ganda dari Master Admin BPS terlebih dahulu.</div>
                        </button>

                        <button type="button" id="desaStepTab-video" onclick="switchDesaLearningStep('video')" class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50 text-left cursor-pointer transition">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-black text-slate-700">Langkah 2: Video Materi</span>
                                <span id="desaStepBadge-video" class="px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 text-[10px] font-bold"><i class="bi bi-lock-fill me-0.5"></i>Terkunci</span>
                            </div>
                            <div class="text-[11px] text-slate-500">Tonton video materi pembinaan statistik desa dari BPS.</div>
                        </button>

                        <button type="button" id="desaStepTab-materi" onclick="switchDesaLearningStep('materi')" class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50 text-left cursor-pointer transition">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-black text-slate-700">Langkah 3: Materi Pembelajaran</span>
                                <span id="desaStepBadge-materi" class="px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 text-[10px] font-bold"><i class="bi bi-lock-fill me-0.5"></i>Terkunci</span>
                            </div>
                            <div class="text-[11px] text-slate-500">Pelajari bahan bacaan &amp; buku pedoman resmi dari Master Admin BPS.</div>
                        </button>
                    </div>

                    <!-- STEP 1 PANEL: ADMIN DESA PRETEST -->
                    <div id="desaStepPanel-pretest" class="space-y-4 text-xs">
                        <div class="p-4 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h4 id="desaPretestHeaderTitle" class="font-black text-sm text-slate-900">Evaluasi Pretest Kompetensi Agen Statistik</h4>
                                <p id="desaPretestHeaderDesc" class="text-slate-600 mt-0.5"></p>
                            </div>
                            <span id="desaPretestPassingBadge" class="px-3 py-1 rounded-full bg-white border border-[#BFDBFE] text-[#1A75BB] font-bold">KKM: 70</span>
                        </div>

                        <div id="desaPretestResultCard" class="hidden p-4 rounded-2xl border space-y-2"></div>

                        <form id="desaPretestQuizForm" onsubmit="submitDesaPretestAnswers(event)" class="space-y-3">
                            <div id="desaPretestQuestionsContainer" class="space-y-3"></div>
                            <div class="flex flex-wrap items-center justify-between gap-2 pt-2">
                                <span id="desaPretestFooterHint" class="text-slate-500 text-[11px]">Jawab seluruh soal pilihan ganda lalu kirim jawaban untuk membuka Video Materi. Setelah dikirim, jawaban terkunci permanen.</span>
                                <div class="flex items-center gap-2">
                                    <span id="desaPretestLockedBadge" class="hidden px-4 py-2 rounded-xl bg-slate-100 text-slate-600 border border-slate-300 font-bold inline-flex items-center gap-1.5">
                                        <i class="bi bi-lock-fill"></i>
                                        <span>Jawaban Pretest Terkunci</span>
                                    </span>
                                    <button type="submit" id="btnSubmitDesaPretest" class="px-5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5">
                                        <i class="bi bi-send-check-fill"></i>
                                        <span>Selesai &amp; Kirim Jawaban Pretest</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- STEP 2 PANEL: ADMIN DESA VIDEO MATERI -->
                    <div id="desaStepPanel-video" class="hidden space-y-4 text-xs">
                        <div id="desaVideoLockedBanner" class="hidden p-6 rounded-2xl bg-amber-50 border border-amber-200 text-center space-y-2">
                            <div class="text-amber-700 font-black text-sm"><i class="bi bi-lock-fill me-1"></i>Video Materi Masih Terkunci</div>
                            <p class="text-amber-800">Silakan selesaikan <strong>Pretest Pilihan Ganda (Langkah 1)</strong> terlebih dahulu untuk menonton video materi.</p>
                            <button type="button" onclick="switchDesaLearningStep('pretest')" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold cursor-pointer">
                                &larr; Kerjakan Pretest Sekarang
                            </button>
                        </div>

                        <div id="desaVideoUnlockedArea" class="hidden space-y-4">
                            <div id="desaVideoListContainer" class="grid grid-cols-1 md:grid-cols-2 gap-3"></div>

                            <div class="p-3.5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-2">
                                <div class="flex items-center justify-between">
                                    <span id="desaActiveVideoTitle" class="font-bold text-slate-800">Pemutar Video Materi BPS</span>
                                    <button type="button" onclick="stopDescanVideoPlayer('desaVideoPlayerBox')" class="px-2.5 py-1 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold cursor-pointer">Stop</button>
                                </div>
                                <div id="desaVideoPlayerBox" class="w-full max-w-4xl aspect-video rounded-2xl overflow-hidden border border-[#BFDBFE] bg-slate-900 flex items-center justify-center text-slate-400 text-xs font-semibold">
                                    <p>Klik <strong class="text-white">Tonton Video</strong> pada kartu materi video di atas.</p>
                                </div>
                            </div>

                            <div class="flex justify-end">
                                <button type="button" id="btnCompleteDesaVideo" onclick="submitDesaVideoWatched()" class="px-5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5">
                                    <i class="bi bi-check2-circle"></i>
                                    <span>Tandai Sudah Menonton Video &amp; Lanjut ke Materi &rarr;</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 3 PANEL: ADMIN DESA MATERI PEMBELAJARAN -->
                    <div id="desaStepPanel-materi" class="hidden space-y-4 text-xs">
                        <div id="desaMateriLockedBanner" class="hidden p-6 rounded-2xl bg-amber-50 border border-amber-200 text-center space-y-2">
                            <div class="text-amber-700 font-black text-sm"><i class="bi bi-lock-fill me-1"></i>Materi Pembelajaran Masih Terkunci</div>
                            <p class="text-amber-800">Tonton dan selesaikan <strong>Video Materi (Langkah 2)</strong> terlebih dahulu untuk membuka materi pembelajaran.</p>
                            <button type="button" onclick="switchDesaLearningStep('video')" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold cursor-pointer">
                                &larr; Ke Langkah 2: Video Materi
                            </button>
                        </div>

                        <div id="desaMateriUnlockedArea" class="hidden space-y-4">
                            <div id="desaMaterialsContainer" class="space-y-3"></div>

                            <div class="flex justify-end">
                                <button type="button" id="btnCompleteDesaMateri" onclick="submitDesaMateriCompleted()" class="px-5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5">
                                    <i class="bi bi-award-fill"></i>
                                    <span>Tandai Materi Telah Dipelajari (Selesai Modul)</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- =================================================================== -->
            <!-- EDITOR KONTEN HALAMAN PUBLIK: 4. OUTPUT (5 SUB-MENU LENGKAP)        -->
            <!-- =================================================================== -->
            <div id="masterTabContent-output" class="hidden space-y-6">
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-lg font-black text-slate-900">4. Editor Output Desa (5 Sub-Menu Publik)</h3>
                            <p class="text-xs text-slate-500">Di dalam menu <strong>Output</strong> terdapat 5 dokumen luaran: <strong>Profil Desa, Monografi Desa, Tabel Statistik Sektoral, Publikasi Statistik &amp; Indikator Makro, dan Leaflet Infografis</strong>.</p>
                        </div>
                        <span id="admOutputDesaBadge" class="px-3 py-1 rounded-full bg-[#EFF6FF] text-[#1A75BB] font-bold text-xs">Desa Kamisi</span>
                    </div>

                    <!-- 5 Sub-Menu Pills inside Output -->
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="selectAdminOutputSub('profil')" id="outSubBtn-profil" class="out-sub-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-[#1A75BB] text-white cursor-pointer">1. Profil Desa</button>
                        <button type="button" onclick="selectAdminOutputSub('monografi')" id="outSubBtn-monografi" class="out-sub-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer">2. Monografi Desa</button>
                        <button type="button" onclick="selectAdminOutputSub('tabel')" id="outSubBtn-tabel" class="out-sub-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer">3. Tabel Statistik Sektoral</button>
                        <button type="button" onclick="selectAdminOutputSub('statistik')" id="outSubBtn-statistik" class="out-sub-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer">4. Publikasi Statistik Makro</button>
                        <button type="button" onclick="selectAdminOutputSub('leaflet')" id="outSubBtn-leaflet" class="out-sub-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer">5. Leaflet Infografis</button>
                    </div>

                    <form onsubmit="saveAdminOutputSubForm(event)" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs bg-[#F1F6FA] p-5 rounded-2xl border border-[#BFDBFE]">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Judul Dokumen Output</label>
                            <input type="text" id="admOutTitle" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold" placeholder="Monografi Desa Kamisi 2026">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Tautan Unduhan / File URL</label>
                            <input type="text" id="admOutUrl" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-mono" placeholder="/data/output/monografi_kamisi_2026.pdf">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 mb-1">Deskripsi Dokumen</label>
                            <textarea id="admOutDesc" rows="3" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-medium"></textarea>
                        </div>
                        <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-2 pt-1">
                            <button type="button" onclick="switchDescanMasterTab('podes')" class="px-4 py-2 rounded-xl bg-white border border-[#BFDBFE] text-slate-700 font-bold hover:bg-slate-50 cursor-pointer">
                                Kelola Data Tabel Monografi PODES &rarr;
                            </button>
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow cursor-pointer">
                                Simpan Output Ini ke Halaman Publik
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if(!$isVillageOperator)
            <!-- =================================================================== -->
            <!-- MASTER ADMIN: 7. MANAJEMEN PENGGUNA DESA (OPERATOR DESCAN)          -->
            <!-- =================================================================== -->
            <div id="masterTabContent-users" class="hidden space-y-6">
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-lg font-black text-slate-900">5. Manajemen Pengguna Desa (Operator DESCAN)</h3>
                            <p class="text-xs text-slate-500">Tambah akun operator desa baru, ubah profil/email, reset kata sandi, atau hapus akun desa binaan.</p>
                        </div>
                        <button type="button" onclick="loadDescanVillageUsers()" class="px-3.5 py-2 rounded-xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-xs font-bold text-[#1A75BB] cursor-pointer inline-flex items-center gap-1.5">
                            <i class="bi bi-arrow-clockwise"></i>
                            <span>Muat Ulang</span>
                        </button>
                    </div>

                    <form onsubmit="saveDescanVillageUserForm(event)" class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4 text-xs">
                        <input type="hidden" id="admUsrId" value="">
                        <div class="flex items-center justify-between">
                            <span id="admUsrFormTitle" class="font-extrabold text-sm text-[#1A75BB]">Tambah Akun Operator Desa Baru</span>
                            <button type="button" onclick="resetDescanVillageUserForm()" class="px-3 py-1 rounded-lg bg-white border border-slate-300 text-slate-600 font-bold hover:bg-slate-50 cursor-pointer">
                                Reset Form
                            </button>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Desa / Kelurahan Binaan</label>
                                <select id="admUsrDesa" onchange="onAdminUserDesaChanged(this)" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold" required>
                                    <option value="KAMISI" data-kec="KODEOHA" data-slug="kamisi">Desa Kamisi (Kodeoha)</option>
                                    <option value="KOROHA" data-kec="KODEOHA" data-slug="koroha">Desa Koroha (Kodeoha)</option>
                                    <option value="MALA-MALA" data-kec="KODEOHA" data-slug="malamala">Kelurahan Mala-Mala (Kodeoha)</option>
                                    <option value="LAPOLU" data-kec="TIWU" data-slug="lapolu">Desa Lapolu (Tiwu)</option>
                                    <option value="TANGGEAWO" data-kec="TIWU" data-slug="tanggeawo">Desa Tanggeawo (Tiwu)</option>
                                    <option value="MATTIRO BULU" data-kec="TIWU" data-slug="mattirobulu">Desa Mattiro Bulu (Tiwu)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kecamatan</label>
                                <input type="text" id="admUsrKecamatan" value="KODEOHA" readonly class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-slate-100 font-semibold text-slate-600">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nama Operator Desa</label>
                                <input type="text" id="admUsrName" placeholder="Contoh: Operator Desa Kamisi" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold" required>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Email Login</label>
                                <input type="email" id="admUsrEmail" placeholder="admin.kamisi@descan.bps.go.id" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono" required>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Password <span id="admUsrPassHint" class="text-[10px] font-normal text-slate-500">(min. 6 karakter)</span></label>
                                <input type="password" id="admUsrPassword" placeholder="Masukkan password..." class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">No. HP / WhatsApp (Opsional)</label>
                                <input type="text" id="admUsrPhone" placeholder="0812xxxxxxxx" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" id="admUsrSubmitBtn" class="px-5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow cursor-pointer inline-flex items-center gap-1.5">
                                <i class="bi bi-person-plus-fill"></i>
                                <span>Simpan Akun Desa</span>
                            </button>
                        </div>
                    </form>

                    <div class="space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h4 class="font-bold text-sm text-slate-800">Daftar Akun Operator Desa</h4>
                            <input type="text" id="admUsrSearch" oninput="renderDescanVillageUsersTable()" placeholder="Cari nama, email, atau desa..." class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs w-full sm:w-64">
                        </div>
                        <div class="overflow-x-auto rounded-2xl border border-[#BFDBFE]">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-[#F1F6FA] text-slate-700 font-extrabold uppercase text-[10px] tracking-wider">
                                    <tr>
                                        <th class="px-4 py-3">Nama Operator</th>
                                        <th class="px-4 py-3">Email Login</th>
                                        <th class="px-4 py-3">Desa / Kelurahan</th>
                                        <th class="px-4 py-3">Kecamatan</th>
                                        <th class="px-4 py-3 text-right">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="descanVillageUsersBody" class="divide-y divide-slate-100 bg-white">
                                    <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Memuat daftar pengguna desa...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        </main>

        <!-- ========================================================================= -->
        <!-- FOOTER RESMI BPS KABUPATEN KOLAKA UTARA -->
        <!-- ========================================================================= -->
        <footer class="bg-[#FAFCFF] border-t border-[#BFDBFE] text-slate-500 text-xs py-5 px-4 sm:px-6 lg:px-8 mt-auto shadow-2xs">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
                <div>
                    © {{ date('Y') }} <strong>Badan Pusat Statistik Kabupaten Kolaka Utara</strong> • Program Desa Cinta Statistik (Desa Cantik).
                </div>
                <div class="flex items-center gap-3 text-[11px] font-semibold text-slate-500">
                    <a href="/descan" class="hover:text-[#1A75BB] transition">Portal DESCAN</a>
                    <span>•</span>
                    <a href="/admin" class="hover:text-[#1A75BB] transition">Desa Madani (133 Desa)</a>
                    <span>•</span>
                    <a href="https://kolutkab.bps.go.id" target="_blank" class="hover:text-[#1A75BB] transition">Website BPS Kolut</a>
                </div>
            </div>
        </footer>

    </div> <!-- /descanMainWrapper -->

    <!-- ========================================================================= -->
    <!-- 5. MODAL CETAK SERTIFIKAT RESMI BPS KABUPATEN KOLAKA UTARA -->
    <!-- ========================================================================= -->

    <!-- ========================================================================= -->
    <!-- JAVASCRIPT LOGIC MASTER ADMIN DESA CANTIK BPS -->
    <!-- ========================================================================= -->
    <script>
        // Data 24 Agen Statistik Desa Binaan (4 per desa)
        const MASTER_AGEN_LIST = [
            // Kamisi
            { no: 1, nama: "Muh. Akbar Santoso, S.Kom", desa: "kamisi", desaName: "Desa Kamisi", peran: "Operator SID & IT Desa", pre: 72, post: 94, status: "Lulus", noCert: "DESCAN-KOLUT/2026/001" },
            { no: 2, nama: "Siti Rahmawati, S.Pd", desa: "kamisi", desaName: "Desa Kamisi", peran: "Kader Posyandu & Data Sosial", pre: 68, post: 92, status: "Lulus", noCert: "DESCAN-KOLUT/2026/002" },
            { no: 3, nama: "Andi Firmansyah", desa: "kamisi", desaName: "Desa Kamisi", peran: "Pengelola BUMDes Maritim", pre: 65, post: 90, status: "Lulus", noCert: "DESCAN-KOLUT/2026/003" },
            { no: 4, nama: "Nurfadilah, A.Md", desa: "kamisi", desaName: "Desa Kamisi", peran: "Kaur Perencanaan Desa", pre: 75, post: 92, status: "Lulus", noCert: "DESCAN-KOLUT/2026/004" },

            // Koroha
            { no: 5, nama: "Baharuddin, S.P", desa: "koroha", desaName: "Desa Koroha", peran: "Ketua Kelompok Tani Kakao", pre: 64, post: 88, status: "Lulus", noCert: "DESCAN-KOLUT/2026/005" },
            { no: 6, nama: "Dewi Astuti", desa: "koroha", desaName: "Desa Koroha", peran: "Operator Registrasi Desa", pre: 70, post: 90, status: "Lulus", noCert: "DESCAN-KOLUT/2026/006" },
            { no: 7, nama: "Irfan Jaya", desa: "koroha", desaName: "Desa Koroha", peran: "Karang Taruna Maritim", pre: 62, post: 86, status: "Lulus", noCert: "DESCAN-KOLUT/2026/007" },
            { no: 8, nama: "Wahyu Hidayat, S.E", desa: "koroha", desaName: "Desa Koroha", peran: "Kaur Keuangan & Siskeudes", pre: 74, post: 88, status: "Lulus", noCert: "DESCAN-KOLUT/2026/008" },

            // Mala-Mala
            { no: 9, nama: "Indra Pratama, S.STP", desa: "malamala", desaName: "Kel. Mala-Mala", peran: "Staf Pemerintahan Kelurahan", pre: 80, post: 96, status: "Lulus", noCert: "DESCAN-KOLUT/2026/009" },
            { no: 10, nama: "Hj. Mardiana, S.Kep", desa: "malamala", desaName: "Kel. Mala-Mala", peran: "Tenaga Kesehatan Puskesmas", pre: 75, post: 95, status: "Lulus", noCert: "DESCAN-KOLUT/2026/010" },
            { no: 11, nama: "Faisal Tanjung, S.IP", desa: "malamala", desaName: "Kel. Mala-Mala", peran: "Operator Satu Data Kelurahan", pre: 78, post: 94, status: "Lulus", noCert: "DESCAN-KOLUT/2026/011" },
            { no: 12, nama: "Rahmatia, S.Sos", desa: "malamala", desaName: "Kel. Mala-Mala", peran: "Kader PKK & Kesejahteraan", pre: 70, post: 95, status: "Lulus", noCert: "DESCAN-KOLUT/2026/012" },

            // Lapolu
            { no: 13, nama: "M. Yusuf, S.Kel", desa: "lapolu", desaName: "Desa Lapolu", peran: "Penggerak Klaster 75 IKM", pre: 65, post: 88, status: "Lulus", noCert: "DESCAN-KOLUT/2026/013" },
            { no: 14, nama: "Sri Wahyuni, A.Md.Keb", desa: "lapolu", desaName: "Desa Lapolu", peran: "Bidan Desa & Data Stunting", pre: 70, post: 86, status: "Lulus", noCert: "DESCAN-KOLUT/2026/014" },
            { no: 15, nama: "Arman Maulana", desa: "lapolu", desaName: "Desa Lapolu", peran: "Operator SID & Komunikasi", pre: 68, post: 85, status: "Lulus", noCert: "DESCAN-KOLUT/2026/015" },
            { no: 16, nama: "Rustam Efendi", desa: "lapolu", desaName: "Desa Lapolu", peran: "Kaur Umum & Pendataan", pre: 60, post: 85, status: "Lulus", noCert: "DESCAN-KOLUT/2026/016" },

            // Tanggeawo
            { no: 17, nama: "Supardi, S.Pd", desa: "tanggeawo", desaName: "Desa Tanggeawo", peran: "Guru & Literasi Statistik", pre: 65, post: 85, status: "Lulus", noCert: "DESCAN-KOLUT/2026/017" },
            { no: 18, nama: "Haslinda, S.M", desa: "tanggeawo", desaName: "Desa Tanggeawo", peran: "Pengelola Sentra Rumput Laut", pre: 62, post: 84, status: "Lulus", noCert: "DESCAN-KOLUT/2026/018" },
            { no: 19, nama: "Zulkifli", desa: "tanggeawo", desaName: "Desa Tanggeawo", peran: "Operator Web & Informasi", pre: 68, post: 84, status: "Lulus", noCert: "DESCAN-KOLUT/2026/019" },
            { no: 20, nama: "Anita Lestari", desa: "tanggeawo", desaName: "Desa Tanggeawo", peran: "Kader Posyandu Lansia", pre: 64, post: 83, status: "Lulus", noCert: "DESCAN-KOLUT/2026/020" },

            // Mattiro Bulu
            { no: 21, nama: "Hasanuddin, S.Ag", desa: "mattirobulu", desaName: "Desa Mattiro Bulu", peran: "Tokoh Pemuda & Cengkeh", pre: 60, post: 82, status: "Lulus", noCert: "DESCAN-KOLUT/2026/021" },
            { no: 22, nama: "Fitriani, S.P", desa: "mattirobulu", desaName: "Desa Mattiro Bulu", peran: "Penyuluh Pertanian Nilam", pre: 65, post: 83, status: "Lulus", noCert: "DESCAN-KOLUT/2026/022" },
            { no: 23, nama: "Lukman Hakim", desa: "mattirobulu", desaName: "Desa Mattiro Bulu", peran: "Operator Data Desa", pre: 62, post: 82, status: "Lulus", noCert: "DESCAN-KOLUT/2026/023" },
            { no: 24, nama: "Nur Aisyah, S.Pd", desa: "mattirobulu", desaName: "Desa Mattiro Bulu", peran: "Kaur Pemerintahan Desa", pre: 66, post: 81, status: "Lulus", noCert: "DESCAN-KOLUT/2026/024" },
        ];

        // 1. Tab Switching Functionality
        const TAB_NAMES = {
            'dashboard': 'Dashboard Monitoring',
            'profile': '1. Profile Desa (Halaman Publik)',
            'galeri': '2. Galeri Kegiatan Desa',
            'mikrolearning': '3. Microlearning (Pretest, Video & Materi)',
            'output': '4. Output Desa (Profil, Monografi, Tabel, Statistik, Leaflet)',
            'users': '5. Manajemen Pengguna Desa',
            'desa': 'Supervisi 6 Desa Binaan',
            'podes': 'Verifikasi Data Monografi & PODES',
            'agen': 'Manajemen 24 Agen & Sertifikat',
            'video': 'Modul Video Microlearning BPS',
            'log': 'Catatan Supervisi Lapangan'
        };

        function switchDescanMasterTab(tabKey) {
            if (tabKey === 'pretest' || tabKey === 'buku') {
                const sub = tabKey === 'pretest' ? 'pretest' : 'materi';
                tabKey = 'mikrolearning';
                if (!window.LOCKED_ADMIN_DESA && typeof switchBpsMikroSubTab === 'function') {
                    setTimeout(() => switchBpsMikroSubTab(sub), 0);
                }
            }
            const tabs = ['dashboard', 'profile', 'galeri', 'mikrolearning', 'output', 'users', 'desa', 'podes', 'agen', 'video', 'log'];
            tabs.forEach(t => {
                const btn = document.getElementById('masterTabBtn-' + t);
                const content = document.getElementById('masterTabContent-' + t);
                if (btn) btn.classList.remove('active');
                if (content) content.classList.add('hidden');
            });

            const activeBtn = document.getElementById('masterTabBtn-' + tabKey);
            const activeContent = document.getElementById('masterTabContent-' + tabKey);
            if (activeBtn) activeBtn.classList.add('active');
            if (activeContent) activeContent.classList.remove('hidden');

            const heroStrip = document.getElementById('descanHeroKpiStrip');
            if (heroStrip) {
                heroStrip.classList.toggle('hidden', tabKey !== 'desa');
            }

            const breadcrumbEl = document.getElementById('breadcrumbCurrentTab');
            if (breadcrumbEl && TAB_NAMES[tabKey]) {
                breadcrumbEl.textContent = TAB_NAMES[tabKey];
            }

            if (tabKey === 'dashboard') {
                renderDescanMonitoringDashboard();
            }
            if (tabKey === 'agen') {
                renderAgenTable('all');
            }
            if (tabKey === 'users') {
                loadDescanVillageUsers();
            }

            // Close mobile sidebar if open
            const sidebar = document.getElementById('descanSidebar');
            const backdrop = document.getElementById('descanSidebarBackdrop');
            if (sidebar && sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
                if (backdrop) backdrop.classList.add('hidden');
            }
        }

        // Toggle Mobile Sidebar Drawer
        function toggleDescanSidebar() {
            const sidebar = document.getElementById('descanSidebar');
            const backdrop = document.getElementById('descanSidebarBackdrop');
            if (!sidebar) return;
            const isOpen = sidebar.classList.toggle('open');
            if (backdrop) {
                if (isOpen) backdrop.classList.remove('hidden');
                else backdrop.classList.add('hidden');
            }
        }

        // 2. Render Agen Table
        function renderAgenTable(filterDesa = 'all') {
            const tbody = document.getElementById('agenTableBody');
            if (!tbody) return;

            const filtered = filterDesa === 'all' 
                ? MASTER_AGEN_LIST 
                : MASTER_AGEN_LIST.filter(a => a.desa === filterDesa);

            tbody.innerHTML = filtered.map((a, idx) => `
                <tr class="hover:bg-[#F8FBFF] transition">
                    <td class="p-3 text-slate-400 font-mono">${idx + 1}</td>
                    <td class="p-3">
                        <div class="font-bold text-slate-900">${a.nama}</div>
                    </td>
                    <td class="p-3">
                        <span class="font-semibold text-[#125488]">${a.desaName}</span>
                    </td>
                    <td class="p-3 text-slate-600">${a.peran}</td>
                    <td class="p-3 text-center font-mono font-bold text-slate-600">${a.pre}</td>
                    <td class="p-3 text-center font-mono font-black text-[#1A75BB] bg-[#EFF6FF]/60">${a.post}</td>
                    <td class="p-3 text-center">
                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[10px]">
                            ✓ ${a.status} (85+)
                        </span>
                    </td>
                    <td class="p-3 text-center font-mono text-[11px] text-slate-500">${a.noCert}</td>
                    <td class="p-3 text-center">
                        <button type="button" onclick="openSertifikatModal('${a.nama}', '${a.desaName}', '${a.noCert}')" class="px-2.5 py-1 rounded-lg bg-[#EFF6FF] hover:bg-[#DBEAFE] text-[#1A75BB] border border-[#93C5FD] font-bold text-[11px] transition cursor-pointer shadow-2xs">
                            <i class="bi bi-printer-fill me-1"></i> Piagam
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        function filterAgenByDesa(val) {
            renderAgenTable(val);
        }

        // 3. Modal Sertifikat
        function openSertifikatModal(nama, desa, noCert) {
            const modal = document.getElementById('modalSertifikatBPS');
            const elNama = document.getElementById('certNamaAgen');
            const elDesa = document.getElementById('certDesaAgen');
            const elNo = document.getElementById('certNomor');

            if (elNama) elNama.textContent = nama;
            if (elDesa) elDesa.textContent = desa + ' • BPS Kabupaten Kolaka Utara';
            if (elNo) elNo.textContent = 'No: ' + noCert;
            if (modal) modal.classList.remove('hidden');
        }

        function closeSertifikatModal() {
            const modal = document.getElementById('modalSertifikatBPS');
            if (modal) modal.classList.add('hidden');
        }

        // 4. Video Microlearning Playlist Logic
        const MASTER_MICRO_VIDEOS = [
            {
                tag: "Materi Seri 1",
                title: "Profil & Pengenalan Desa Cantik BPS Kolaka Utara",
                desc: "Pengantar filosofi Satu Data Indonesia (SDI), urgensi literasi statistik bagi aparatur desa, dan roadmap pembinaan.",
                embedId: "RXV4X0cOIA0",
                duration: "4 Menit"
            },
            {
                tag: "Materi Seri 2",
                title: "Konsep Dasar Statistik Sektoral",
                desc: "Prinsip Satu Data Indonesia (SDI), metadata statistik sektoral, dan kodefikasi data baku BPS.",
                embedId: "tVzS4sM0uG4",
                duration: "6 Menit"
            },
            {
                tag: "Materi Seri 3",
                title: "Tata Cara Pengisian Data PODES 2025",
                desc: "Panduan teknis pengisian 9 instrumen potensi desa, validasi silang data kependudukan dan ekonomi mikro.",
                embedId: "2nF2Q3g8bNo",
                duration: "8 Menit"
            },
            {
                tag: "Materi Seri 4",
                title: "Praktik Pengolahan Data Excel & Visualisasi",
                desc: "Penggunaan rumus agregasi statistik, pembuatan pivot table, dan perancangan grafik infografis desa.",
                embedId: "dQw4w9WgXcQ",
                duration: "7 Menit"
            }
        ];

        let isMasterVidMuted = false;

        function selectMasterVideo(idx) {
            const vid = MASTER_MICRO_VIDEOS[idx];
            if (!vid) return;

            const iframe = document.getElementById('masterVideoIframe');
            const tag = document.getElementById('masterVidCurrentTag');
            const title = document.getElementById('masterVidCurrentTitle');
            const desc = document.getElementById('masterVidCurrentDesc');

            if (iframe) iframe.src = `https://www.youtube.com/embed/${vid.embedId}?autoplay=1&enablejsapi=1&rel=0`;
            if (tag) tag.textContent = vid.tag;
            if (title) title.textContent = vid.title;
            if (desc) desc.textContent = vid.desc;

            // Highlight Active Playlist Item
            for (let i = 0; i < 4; i++) {
                const item = document.getElementById('masterPlayItem-' + i);
                if (item) {
                    if (i === idx) {
                        item.className = 'p-3 rounded-xl bg-[#EFF6FF] border-2 border-[#1A75BB] text-slate-900 cursor-pointer transition shadow-2xs';
                        const badge = item.querySelector('span');
                        if (badge) {
                            badge.textContent = `SERI ${i + 1} (SEDANG DIPUTAR)`;
                            badge.parentElement.className = 'flex items-center justify-between text-[10px] font-bold text-[#1A75BB]';
                        }
                    } else {
                        item.className = 'p-3 rounded-xl bg-white border border-[#BFDBFE] hover:border-[#2563EB] text-slate-900 cursor-pointer transition shadow-2xs';
                        const badge = item.querySelector('span');
                        if (badge) {
                            badge.textContent = `SERI ${i + 1}`;
                            badge.parentElement.className = 'flex items-center justify-between text-[10px] font-bold text-slate-500';
                        }
                    }
                }
            }
        }

        function toggleMasterVideoSound() {
            const iframe = document.getElementById('masterVideoIframe');
            const textEl = document.getElementById('textMasterVidSound');
            if (!iframe) return;

            isMasterVidMuted = !isMasterVidMuted;
            try {
                if (isMasterVidMuted) {
                    iframe.contentWindow.postMessage('{"event":"command","func":"mute","args":""}', '*');
                    if (textEl) textEl.textContent = 'Mute';
                } else {
                    iframe.contentWindow.postMessage('{"event":"command","func":"unMute","args":""}', '*');
                    iframe.contentWindow.postMessage('{"event":"command","func":"setVolume","args":[100]}', '*');
                    if (textEl) textEl.textContent = 'Suara Aktif';
                }
            } catch (e) { }
        }

        function showNewLogModal() {
            const desa = prompt("Pilih Desa Kunjungan (Kamisi, Koroha, Mala-Mala, Lapolu, Tanggeawo, Mattiro Bulu):", "Desa Kamisi");
            if (!desa) return;
            const agenda = prompt("Masukkan Agenda Pembinaan BPS:", "Bimbingan Teknis Standarisasi Metadata Statistik");
            if (agenda) {
                alert(`✓ Catatan supervisi untuk ${desa} berhasil ditambahkan ke log resmi BPS!`);
            }
        }

        async function logoutMasterDescan() {
            if (confirm("Apakah Anda yakin ingin keluar dari Panel Admin Desa Cantik?")) {
                if (typeof clearDescanAuth === 'function') {
                    clearDescanAuth();
                }
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                try {
                    await fetch('/logout', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
                    });
                } catch (e) {}
                window.location.href = "/descan/login";
            }
        }

        window.LOCKED_ADMIN_DESA = @json($lockedDesaSlug ?? null);
        let activeAdminEditorDesa = window.LOCKED_ADMIN_DESA || 'kamisi';
        let activeAdminOutputSub = 'profil';
        let adminPublicContentCache = { global: {}, village: {} };

        const DEFAULT_OUTPUT_TEMPLATES = {
            profil: { title: 'Ringkasan Profil Desa', url: '/descan/menu?desa=__DESA__&menu=dashboard', desc: 'Dokumen ringkasan identitas wilayah, destinasi andalan, keunggulan, dan statistik inti desa.' },
            monografi: { title: 'Monografi Desa', url: '/data/output/monografi___DESA___2026.pdf', desc: 'Buku komprehensif monografi statistik sektoral desa mencakup demografi, komoditas, dan infrastruktur.' },
            tabel: { title: 'Tabel Statistik Sektoral', url: '/data/output/tabel___DESA___2026.xlsx', desc: 'Kompilasi 32 matriks tabulasi data sektoral per dusun dengan kode referensi baku.' },
            statistik: { title: 'Publikasi Statistik & Indikator Makro', url: '/data/output/statistik___DESA___2026.pdf', desc: 'Publikasi analisis indikator makro pembangunan desa, kemiskinan, stunting, dan ketenagakerjaan.' },
            leaflet: { title: 'Leaflet Infografis Tematik', url: '/data/output/leaflet___DESA___2026.pdf', desc: 'Brosur infografis visual lipat tiga format cetak HD untuk sosialisasi potensi desa.' }
        };

        async function loadAdminPublicContent(desaKey) {
            activeAdminEditorDesa = window.LOCKED_ADMIN_DESA || desaKey || 'kamisi';
            const sel = document.getElementById('adminEditorDesaSelect');
            if (sel) {
                sel.value = activeAdminEditorDesa;
                if (window.LOCKED_ADMIN_DESA) {
                    Array.from(sel.options).forEach(opt => {
                        opt.hidden = opt.value !== window.LOCKED_ADMIN_DESA;
                        opt.disabled = opt.value !== window.LOCKED_ADMIN_DESA;
                    });
                }
            }
            const prevLink = document.getElementById('btnPreviewPublicProfile');
            if (prevLink) prevLink.href = `/descan/menu?desa=${activeAdminEditorDesa}&menu=dashboard`;

            const galBadge = document.getElementById('admGaleriDesaBadge');
            const outBadge = document.getElementById('admOutputDesaBadge');
            const desaLabel = sel?.options[sel.selectedIndex]?.text || activeAdminEditorDesa.toUpperCase();
            if (galBadge) galBadge.textContent = desaLabel;
            if (outBadge) outBadge.textContent = desaLabel;

            try {
                const [profRes, contRes] = await Promise.all([
                    fetch(`/api/descan/profil/${encodeURIComponent(activeAdminEditorDesa)}`, { headers: { 'Accept': 'application/json' } }),
                    fetch(`/api/descan/content/${encodeURIComponent(activeAdminEditorDesa)}`, { headers: { 'Accept': 'application/json' } })
                ]);
                if (profRes.ok) {
                    const pJson = await profRes.json();
                    const v = pJson.village || {};
                    const st = v.stats || {};
                    const setVal = (id, val) => { const el = document.getElementById(id); if (el && val !== undefined && val !== null) el.value = val; };
                    setVal('admProfTitle', v.title || '');
                    setVal('admProfKec', v.kecamatan || '');
                    setVal('admProfIntro', v.intro || '');
                    setVal('admProfHeroImg', v.hero_image || `/images/desa/${activeAdminEditorDesa}.jpg`);
                    const heroPrev = document.getElementById('admProfHeroImgPreview');
                    if (heroPrev) heroPrev.src = v.hero_image || `/images/desa/${activeAdminEditorDesa}.jpg`;

                    setVal('admProfPenduduk', st.penduduk || '');
                    setVal('admProfKk', st.kk || '');
                    setVal('admProfLuas', String(st.luas || '').replace(/\s*km(?:\^?2|²)\s*$/i, '').trim());
                    setVal('admProfDusun', st.dusun || 3);
                    setVal('admProfRt', st.rt || 8);
                    setVal('admProfKomoditas', st.komoditas || '');
                    setVal('admProfTopografi', st.topografi || '');
                    setVal('admProfIkm', st.ikm ?? 0);
                    setVal('admProfBumdes', st.bumdes ?? 1);

                    const usia = Array.isArray(v.usia_chart) && v.usia_chart.length === 4 ? v.usia_chart : [26, 48, 17, 9];
                    usia.forEach((val, idx) => setVal('admProfUsia' + idx, val));

                    // Prefill Destinasi Wisata & Ikon Desa (bisa 0 / non-wisata atau 1-4 destinasi)
                    const hasTourism = v.has_tourism !== false && Array.isArray(v.featured_places) && v.featured_places.length > 0;
                    adminTourismDefaultHero = v.hero_image || `/images/desa/${activeAdminEditorDesa}.jpg`;
                    adminTourismPlacesState = Array.isArray(v.featured_places)
                        ? v.featured_places.slice(0, 4).map(item => ({ ...item }))
                        : [];
                    const tourismToggle = document.getElementById('admProfHasTourism');
                    if (tourismToggle) tourismToggle.checked = hasTourism;
                    toggleAdminTourismSection(hasTourism);

                    // Prefill 4 Keunggulan Utama Desa from current output
                    const keungCont = document.getElementById('admProfKeunggulanContainer');
                    if (keungCont && Array.isArray(v.keunggulan)) {
                        keungCont.innerHTML = v.keunggulan.slice(0, 4).map((k, idx) => `
                            <div class="p-3.5 rounded-xl bg-white border border-slate-200 space-y-2">
                                <div class="grid grid-cols-3 gap-2">
                                    <input type="text" id="admKeungTag${idx}" value="${(k.tag || '').replace(/"/g, '&quot;')}" placeholder="Tag" class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-[11px] font-bold">
                                    <input type="text" id="admKeungTitle${idx}" value="${(k.title || '').replace(/"/g, '&quot;')}" placeholder="Judul Keunggulan" class="col-span-2 px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-bold">
                                </div>
                                <textarea id="admKeungDesc${idx}" rows="2" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-[11px]">${k.desc || ''}</textarea>
                            </div>
                        `).join('');
                    }
                }
                if (contRes.ok) {
                    const cJson = await contRes.json();
                    adminPublicContentCache = { global: cJson.global || {}, village: cJson.village || {} };
                    adminLearningProgressCache = cJson.learning_progress || {};
                    adminAllLearningProgressCache = cJson.all_learning_progress || {};
                    renderAdminGaleriList();
                    selectAdminOutputSub(activeAdminOutputSub);
                    hydrateUnifiedMikrolearningUI();
                    renderDescanMonitoringDashboard();

                    const vSavedProf = adminPublicContentCache.village.profile || {};
                    const vidTitleEl = document.getElementById('admProfVideoTitle');
                    const vidUrlEl = document.getElementById('admProfVideoUrl');
                    if (vidTitleEl) vidTitleEl.value = vSavedProf.video_title || '';
                    if (vidUrlEl) vidUrlEl.value = vSavedProf.video_url || '';
                    if (vSavedProf.video_url) {
                        playDescanVideoUrl(vSavedProf.video_url, 'admProfVideoPlayerBox', vSavedProf.video_title || 'Video Profil Desa', false);
                    } else {
                        stopDescanVideoPlayer('admProfVideoPlayerBox');
                    }
                }
            } catch (e) {}
        }

        async function uploadDescanAdminImage(fileInput, targetInputId, previewImgId) {
            const file = fileInput?.files?.[0];
            if (!file) return;

            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const formData = new FormData();
            formData.append('image', file);
            formData.append('desa_key', activeAdminEditorDesa || 'kamisi');

            try {
                const res = await fetch('/api/descan/upload-image', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: formData
                });
                if (handleDescanUnauthenticatedResponse(res)) return;
                const data = await res.json();
                if (!res.ok || !data.success || !data.url) {
                    alert(data.message || 'Gagal mengunggah gambar.');
                    return;
                }
                const targetEl = document.getElementById(targetInputId);
                if (targetEl) targetEl.value = data.url;
                const prevEl = document.getElementById(previewImgId);
                if (prevEl) prevEl.src = data.url;
            } catch (err) {
                alert('Terjadi kesalahan saat mengunggah gambar.');
            } finally {
                fileInput.value = '';
            }
        }

        function onAdminEditorDesaChanged(key) {
            loadAdminPublicContent(key);
        }

        function handleDescanUnauthenticatedResponse(res) {
            if (res && (res.status === 401 || res.status === 419)) {
                alert('Sesi login Anda belum aktif atau sudah habis. Anda akan diarahkan ke halaman login DESCAN.');
                window.location.href = '/descan/login';
                return true;
            }
            return false;
        }

        async function postAdminPublicContent(section, payload, silent = false) {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch('/api/descan/content/save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                },
                body: JSON.stringify({
                    desa_key: activeAdminEditorDesa,
                    section,
                    payload
                })
            });
            if (handleDescanUnauthenticatedResponse(res)) return false;
            const data = await res.json();
            if (!res.ok || !data.success) {
                alert(data.message || 'Gagal menyimpan perubahan. Pastikan Anda sudah login.');
                return false;
            }
            adminPublicContentCache = { global: data.global || {}, village: data.village || {} };
            if (section === 'mikrolearning_module' && typeof hydrateUnifiedMikrolearningUI === 'function') {
                hydrateUnifiedMikrolearningUI();
            }
            if (!silent) {
                alert('✓ ' + (data.message || 'Berhasil disimpan ke halaman publik!'));
            }
            return true;
        }

        function parseDescanVideoLink(rawUrl) {
            const url = String(rawUrl || '').trim();
            if (!url) return null;

            // Direct MP4 / WebM / Ogg or local /videos/ file
            if (/\.(mp4|webm|ogg|mov)(\?.*)?$/i.test(url) || url.startsWith('/videos/')) {
                return { type: 'video', src: url };
            }

            // YouTube (watch, youtu.be, shorts, live, embed)
            const ytMatch = url.match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/);
            if (ytMatch && ytMatch[1]) {
                return {
                    type: 'iframe',
                    src: `https://www.youtube.com/embed/${ytMatch[1]}?rel=0&enablejsapi=1`
                };
            }

            // Google Drive file link -> preview iframe
            const gdMatch = url.match(/drive\.google\.com\/(?:file\/d\/|open\?id=)([A-Za-z0-9_-]+)/);
            if (gdMatch && gdMatch[1]) {
                return {
                    type: 'iframe',
                    src: `https://drive.google.com/file/d/${gdMatch[1]}/preview`
                };
            }

            // Vimeo
            const vmMatch = url.match(/vimeo\.com\/(?:video\/)?(\d+)/);
            if (vmMatch && vmMatch[1]) {
                return {
                    type: 'iframe',
                    src: `https://player.vimeo.com/video/${vmMatch[1]}`
                };
            }

            if (/^(https?:\/\/|\/)/i.test(url)) {
                return { type: 'iframe', src: url };
            }
            return null;
        }

        function playDescanVideoUrl(rawUrl, containerId, titleLabel, autoplay = true) {
            const box = document.getElementById(containerId);
            if (!box) return;
            const parsed = parseDescanVideoLink(rawUrl);
            if (!parsed) {
                alert('Masukkan link video yang valid terlebih dahulu (contoh: https://www.youtube.com/watch?v=... atau link .mp4).');
                return;
            }
            if (parsed.type === 'video') {
                box.innerHTML = `<video src="${parsed.src}" controls ${autoplay ? 'autoplay' : ''} playsinline class="w-full h-full object-contain bg-black"></video>`;
                return;
            }
            let finalSrc = parsed.src;
            if (autoplay && finalSrc.includes('youtube.com/embed/') && !finalSrc.includes('autoplay=')) {
                finalSrc += (finalSrc.includes('?') ? '&' : '?') + 'autoplay=1';
            }
            const safeTitle = String(titleLabel || 'Pemutar Video DESCAN').replace(/"/g, '&quot;');
            box.innerHTML = `<iframe src="${finalSrc}" title="${safeTitle}" class="w-full h-full border-0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>`;
        }

        function stopDescanVideoPlayer(containerId) {
            const box = document.getElementById(containerId);
            if (!box) return;
            box.innerHTML = `
                <div class="text-center px-4 space-y-1.5">
                    <i class="bi bi-play-circle text-3xl text-white/50 block"></i>
                    <p>Tempel link video di atas lalu klik <strong class="text-white">Putar Video</strong> untuk memutar langsung di halaman ini.</p>
                </div>
            `;
        }

        function playAdminProfileVideo() {
            const url = document.getElementById('admProfVideoUrl')?.value || '';
            const title = document.getElementById('admProfVideoTitle')?.value || 'Video Profil Desa';
            playDescanVideoUrl(url, 'admProfVideoPlayerBox', title, true);
        }

        let adminTourismPlacesState = [];
        let adminTourismDefaultHero = '/images/desa/kamisi.jpg';

        function syncAdminTourismPlacesFromDom() {
            adminTourismPlacesState = adminTourismPlacesState.map((item, idx) => {
                const titleEl = document.getElementById('admPlaceTitle' + idx);
                if (!titleEl) return item;
                return {
                    title: titleEl.value.trim(),
                    subtitle: document.getElementById('admPlaceSub' + idx)?.value.trim() || '',
                    metric: document.getElementById('admPlaceMetric' + idx)?.value.trim() || '',
                    image: document.getElementById('admPlaceImg' + idx)?.value.trim() || '',
                    description: document.getElementById('admPlaceDesc' + idx)?.value.trim() || '',
                };
            });
        }

        async function toggleAdminTourismSection(enabled, persistChanges = false) {
            const container = document.getElementById('admProfPlacesContainer');
            const banner = document.getElementById('admProfNoTourismBanner');
            const addBtn = document.getElementById('btnAddAdminTourismPlace');
            if (enabled) {
                if (banner) banner.classList.add('hidden');
                if (container) container.classList.remove('hidden');
                if (addBtn) addBtn.classList.remove('hidden');
                if (!adminTourismPlacesState.length) {
                    adminTourismPlacesState.push({
                        title: 'Potensi / Ikon Unggulan Desa',
                        subtitle: document.getElementById('admProfKec')?.value.trim() || 'Kolaka Utara',
                        metric: 'Ikon Desa',
                        image: document.getElementById('admProfHeroImg')?.value.trim() || adminTourismDefaultHero,
                        description: '',
                    });
                }
                renderAdminTourismPlacesEditor();
            } else {
                syncAdminTourismPlacesFromDom();
                if (banner) banner.classList.remove('hidden');
                if (container) container.classList.add('hidden');
                if (addBtn) addBtn.classList.add('hidden');
            }
            if (persistChanges) {
                await saveAdminTourismChangeSilently();
            }
        }

        function addAdminTourismPlace() {
            const toggle = document.getElementById('admProfHasTourism');
            if (toggle && !toggle.checked) {
                toggle.checked = true;
            }
            syncAdminTourismPlacesFromDom();
            if (adminTourismPlacesState.length >= 4) {
                alert('Maksimal 4 destinasi wisata / ikon desa.');
                return;
            }
            adminTourismPlacesState.push({
                title: '',
                subtitle: document.getElementById('admProfKec')?.value.trim() || '',
                metric: 'Destinasi Desa',
                image: document.getElementById('admProfHeroImg')?.value.trim() || adminTourismDefaultHero,
                description: '',
            });
            toggleAdminTourismSection(true, false);
        }

        async function removeAdminTourismPlace(idx) {
            if (!confirm('Hapus destinasi ini dari profil desa? Perubahan akan langsung disimpan ke database.')) {
                return;
            }
            syncAdminTourismPlacesFromDom();
            adminTourismPlacesState.splice(idx, 1);
            if (!adminTourismPlacesState.length) {
                const toggle = document.getElementById('admProfHasTourism');
                if (toggle) toggle.checked = false;
                await toggleAdminTourismSection(false, true);
                return;
            }
            renderAdminTourismPlacesEditor();
            await saveAdminTourismChangeSilently();
        }

        async function saveAdminTourismChangeSilently() {
            const statusEl = document.getElementById('admProfTourismSaveStatus');
            if (statusEl) {
                statusEl.className = 'px-2.5 py-1 rounded-lg bg-[#EFF6FF] text-[#1A75BB] border border-[#BFDBFE] text-[11px] font-bold';
                statusEl.textContent = 'Menyimpan ke database...';
            }
            const ok = await postAdminPublicContent('profile', collectAdminProfileFormPayload(), true);
            if (statusEl) {
                if (ok) {
                    statusEl.className = 'px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold';
                    statusEl.textContent = '✓ Tersimpan di database';
                } else {
                    statusEl.className = 'px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-bold';
                    statusEl.textContent = 'Gagal menyimpan';
                }
            }
        }

        function renderAdminTourismPlacesEditor() {
            const placesCont = document.getElementById('admProfPlacesContainer');
            if (!placesCont) return;
            placesCont.innerHTML = adminTourismPlacesState.slice(0, 4).map((p, idx) => `
                <div class="p-3.5 rounded-xl bg-white border border-slate-200 space-y-2.5">
                    <div class="flex items-center gap-3">
                        <img id="admPlacePreview${idx}" src="${p.image || adminTourismDefaultHero}" class="w-16 h-12 rounded-lg object-cover shrink-0 bg-slate-100 border border-slate-200">
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[10px] font-bold text-[#1A75BB] uppercase">Destinasi #${idx + 1}</span>
                                <button type="button" onclick="removeAdminTourismPlace(${idx})" class="px-2 py-0.5 rounded-md bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-[10px] font-bold cursor-pointer">
                                    Hapus
                                </button>
                            </div>
                            <input type="text" id="admPlaceTitle${idx}" value="${(p.title || '').replace(/"/g, '&quot;')}" placeholder="Nama destinasi atau ikon desa" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-bold text-xs mt-1">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" id="admPlaceSub${idx}" value="${(p.subtitle || '').replace(/"/g, '&quot;')}" placeholder="Subjudul / lokasi" class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-[11px] font-semibold">
                        <input type="text" id="admPlaceMetric${idx}" value="${(p.metric || '').replace(/"/g, '&quot;')}" placeholder="Badge Metric" class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-[11px] font-semibold">
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="text" id="admPlaceImg${idx}" value="${(p.image || '').replace(/"/g, '&quot;')}" oninput="document.getElementById('admPlacePreview${idx}').src = this.value" placeholder="URL Gambar" class="flex-1 px-2.5 py-1.5 rounded-lg border border-slate-300 text-[11px] font-mono">
                        <label class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] hover:bg-[#125488] text-white text-[11px] font-bold cursor-pointer inline-flex items-center gap-1 shrink-0 transition">
                            <i class="bi bi-images"></i>
                            <span>Ganti Foto</span>
                            <input type="file" accept="image/*" class="hidden" onchange="uploadDescanAdminImage(this, 'admPlaceImg${idx}', 'admPlacePreview${idx}')">
                        </label>
                    </div>
                    <textarea id="admPlaceDesc${idx}" rows="2" placeholder="Deskripsi singkat destinasi..." class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-[11px]">${p.description || ''}</textarea>
                </div>
            `).join('');
        }

        function collectAdminProfileFormPayload() {
            const hasTourismChecked = Boolean(document.getElementById('admProfHasTourism')?.checked);
            if (hasTourismChecked) {
                syncAdminTourismPlacesFromDom();
            }
            const featuredPlaces = hasTourismChecked
                ? adminTourismPlacesState
                    .map(p => ({
                        title: (p.title || '').trim(),
                        subtitle: (p.subtitle || '').trim(),
                        metric: (p.metric || '').trim(),
                        image: (p.image || '').trim(),
                        description: (p.description || '').trim(),
                    }))
                    .filter(p => p.title !== '' || p.subtitle !== '' || p.description !== '')
                : [];
            const effectiveHasTourism = hasTourismChecked && featuredPlaces.length > 0;
            const keunggulan = [0, 1, 2, 3].map(idx => ({
                tag: document.getElementById('admKeungTag' + idx)?.value.trim() || '',
                title: document.getElementById('admKeungTitle' + idx)?.value.trim() || '',
                desc: document.getElementById('admKeungDesc' + idx)?.value.trim() || '',
            }));
            const luasNum = String(document.getElementById('admProfLuas').value || '').replace(/\s*km(?:\^?2|²)\s*$/i, '').trim();
            return {
                title: document.getElementById('admProfTitle').value.trim(),
                kecamatan: document.getElementById('admProfKec').value.trim(),
                hero_image: document.getElementById('admProfHeroImg').value.trim(),
                intro: document.getElementById('admProfIntro').value.trim(),
                penduduk: parseInt(document.getElementById('admProfPenduduk').value || '0', 10),
                kk: parseInt(document.getElementById('admProfKk').value || '0', 10),
                luas: luasNum ? `${luasNum} km²` : '',
                dusun: parseInt(document.getElementById('admProfDusun').value || '3', 10),
                rt: parseInt(document.getElementById('admProfRt').value || '8', 10),
                komoditas: document.getElementById('admProfKomoditas').value.trim(),
                topografi: document.getElementById('admProfTopografi').value.trim(),
                ikm: parseInt(document.getElementById('admProfIkm').value || '0', 10),
                bumdes: parseInt(document.getElementById('admProfBumdes').value || '1', 10),
                usia_chart: [0, 1, 2, 3].map(idx => parseInt(document.getElementById('admProfUsia' + idx)?.value || '0', 10)),
                has_tourism: effectiveHasTourism,
                featured_places: featuredPlaces,
                keunggulan: keunggulan,
                video_title: document.getElementById('admProfVideoTitle')?.value.trim() || '',
                video_url: document.getElementById('admProfVideoUrl')?.value.trim() || '',
            };
        }

        async function saveAdminProfileForm(e) {
            e.preventDefault();
            await postAdminPublicContent('profile', collectAdminProfileFormPayload());
        }

        const ADMIN_DEFAULT_GALERI_BY_VILLAGE = {
            kamisi: [
                { id: 'kamisi_1', cat: 'alam', title: 'Pesisir Bahari & Perahu Tradisional Nelayan Kamisi', caption: 'Aktivitas armada kapal nelayan Dusun Kamisi Bahari di sepanjang perairan Teluk Bone.', img: 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80', badge: 'Pesona Bahari', date: 'September 2025' },
                { id: 'kamisi_2', cat: 'potensi', title: 'Sentra Pengeringan Ikan Teri Tradisional Kamisi', caption: 'Penjemuran teri asin higienis di para-para bambu pesisir oleh kelompok nelayan Dusun II Kamisi.', img: 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=800&q=80', badge: 'Produk Unggulan', date: 'Oktober 2025' },
                { id: 'kamisi_3', cat: 'pembinaan', title: 'Bimtek Pengisian Kuesioner PODES & Standar SDI BPS', caption: 'Pelatihan aparatur Desa Kamisi dalam standarisasi metadata statistik sektoral di Balai Desa Kamisi.', img: 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=800&q=80', badge: 'Pembinaan BPS', date: 'Agustus 2025' },
                { id: 'kamisi_4', cat: 'potensi', title: 'Perkebunan Kakao Sambung Pucuk Dusun III Kamisi', caption: 'Pengembangan kloning kakao produktif terintegrasi seluas 190 Ha untuk peningkatan panen petani.', img: 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80', badge: 'Perkebunan Rakyat', date: 'Juli 2025' },
                { id: 'kamisi_5', cat: 'pelayanan', title: 'Posyandu Terpadu Dahlia & Pengukuran Stunting Balita', caption: 'Pemeriksaan rutin kesehatan ibu dan balita dengan pencatatan digital terintegrasi sistem desa.', img: 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=800&q=80', badge: 'Layanan Kesehatan', date: 'November 2025' },
                { id: 'kamisi_6', cat: 'alam', title: 'Konservasi Sabuk Hijau Mangrove Pesisir Kamisi', caption: 'Zona perlindungan pesisir dan habitat biota laut muara Teluk Bone yang dijaga swadaya warga.', img: 'https://images.unsplash.com/photo-1534447677768-be436bb09401?auto=format&fit=crop&w=800&q=80', badge: 'Lingkungan Hidup', date: 'Juni 2025' },
                { id: 'kamisi_7', cat: 'pelayanan', title: 'Pelayanan Adminduk Presisi di Kantor Desa Kamisi', caption: 'Pelayanan pembuatan surat keterangan, mutasi domisili, dan verifikasi DTKS terpadu warga Kamisi.', img: 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=800&q=80', badge: 'Tata Kelola Desa', date: 'Mei 2025' },
                { id: 'kamisi_8', cat: 'potensi', title: 'Gudang Pengolahan & Pengemasan Teri Siap Pasarkan', caption: 'Klaster UMKM pengemasan hasil olahan perikanan Kamisi yang menembus pasar kabupaten dan provinsi.', img: 'https://images.unsplash.com/photo-1589923188900-85dae523342b?auto=format&fit=crop&w=800&q=80', badge: 'UMKM Mandiri', date: 'Oktober 2025' }
            ]
        };

        function getAdminGaleriState() {
            const raw = adminPublicContentCache.village.galeri;
            const sel = document.getElementById('adminEditorDesaSelect');
            const desaName = sel?.options[sel.selectedIndex]?.text?.split(' (')[0] || ('Desa ' + activeAdminEditorDesa);
            const defaultHeader = {
                title: `Kabar & Kegiatan ${desaName}`,
                subtitle: `Liputan dokumentasi kegiatan masyarakat, pembinaan Desa Cantik BPS, penguatan UMKM lokal, dan agenda pembangunan di ${desaName}.`
            };
            const fallbackItems = ADMIN_DEFAULT_GALERI_BY_VILLAGE[activeAdminEditorDesa] || [
                { id: activeAdminEditorDesa + '_1', cat: 'pembinaan', title: `Pembinaan Desa Cantik BPS di ${desaName}`, caption: `Asistensi penyusunan data statistik sektoral dan monografi bersama aparatur ${desaName}.`, img: `/images/desa/${activeAdminEditorDesa}.jpg`, badge: 'Pembinaan BPS', date: '2026' }
            ];
            if (Array.isArray(raw)) {
                return { header: defaultHeader, items: [...raw, ...fallbackItems] };
            }
            if (raw && typeof raw === 'object') {
                return {
                    header: {
                        title: raw.header?.title || defaultHeader.title,
                        subtitle: raw.header?.subtitle || defaultHeader.subtitle
                    },
                    items: Array.isArray(raw.items) ? [...raw.items] : [...fallbackItems]
                };
            }
            return { header: defaultHeader, items: [...fallbackItems] };
        }

        function renderAdminGaleriList() {
            const el = document.getElementById('admGaleriList');
            if (!el) return;
            const state = getAdminGaleriState();
            const hTitle = document.getElementById('admGalHeaderTitle');
            const hSub = document.getElementById('admGalHeaderSub');
            if (hTitle) hTitle.value = state.header.title;
            if (hSub) hSub.value = state.header.subtitle;

            const items = state.items;
            if (items.length === 0) {
                el.innerHTML = '<div class="col-span-full p-4 rounded-2xl bg-slate-50 border border-dashed border-slate-300 text-center text-slate-500">Belum ada berita kegiatan. Gunakan form di atas untuk menambahkan.</div>';
                return;
            }
            el.innerHTML = items.map((item, idx) => `
                <div class="p-4 rounded-2xl border border-[#BFDBFE] bg-white flex flex-col justify-between gap-3">
                    <div class="flex items-start gap-3 min-w-0">
                        <img src="${item.img || '/images/desa/kamisi.jpg'}" class="w-20 h-16 rounded-xl object-cover shrink-0 bg-slate-100 border border-slate-200">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-1.5 mb-0.5">
                                ${idx === 0 ? '<span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[9px] font-black uppercase">Berita Utama</span>' : (idx <= 3 ? '<span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[9px] font-bold uppercase">Agenda Terbaru</span>' : '')}
                                <span class="text-[10px] font-bold text-[#1A75BB] uppercase">${item.badge || 'Kegiatan'} • ${item.date || '2026'}</span>
                            </div>
                            <h5 class="font-bold text-slate-900 line-clamp-1">${item.title}</h5>
                            <p class="text-[11px] text-slate-500 line-clamp-2">${item.caption || ''}</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-end gap-1.5 pt-2 border-t border-slate-100">
                        ${idx > 0 ? `<button type="button" onclick="promoteAdminGaleriItem(${idx})" class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold cursor-pointer">Jadikan Utama</button>` : ''}
                        <button type="button" onclick="editAdminGaleriItem(${idx})" class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold cursor-pointer">Edit</button>
                        <button type="button" onclick="deleteAdminGaleriItem(${idx})" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold cursor-pointer">Hapus</button>
                    </div>
                </div>
            `).join('');
        }

        async function saveAdminGaleriHeader(e) {
            e.preventDefault();
            const state = getAdminGaleriState();
            state.header = {
                title: document.getElementById('admGalHeaderTitle').value.trim(),
                subtitle: document.getElementById('admGalHeaderSub').value.trim()
            };
            await postAdminPublicContent('galeri', state);
        }

        function editAdminGaleriItem(idx) {
            const state = getAdminGaleriState();
            const item = state.items[idx];
            if (!item) return;
            document.getElementById('admGalEditIdx').value = String(idx);
            document.getElementById('admGalTitle').value = item.title || '';
            document.getElementById('admGalCat').value = item.cat || 'pembinaan';
            document.getElementById('admGalDate').value = item.date || '';
            document.getElementById('admGalImg').value = item.img || '';
            document.getElementById('admGalImgPreview').src = item.img || `/images/desa/${activeAdminEditorDesa}.jpg`;
            document.getElementById('admGalBadge').value = item.badge || '';
            document.getElementById('admGalCaption').value = item.caption || '';
            document.getElementById('admGalFormModeLabel').textContent = `Edit Berita #${idx + 1}`;
            document.getElementById('admGalCancelEditBtn').classList.remove('hidden');
            document.getElementById('admGalSubmitBtn').textContent = 'Simpan Perubahan Berita';
            document.getElementById('admGalTitle').focus();
        }

        function cancelEditAdminGaleri() {
            document.getElementById('admGalEditIdx').value = '';
            document.getElementById('admGalTitle').value = '';
            document.getElementById('admGalCaption').value = '';
            document.getElementById('admGalFormModeLabel').textContent = 'Tambah Berita / Kegiatan Baru';
            document.getElementById('admGalCancelEditBtn').classList.add('hidden');
            document.getElementById('admGalSubmitBtn').textContent = '+ Terbitkan ke Halaman Galeri Publik';
        }

        async function addAdminGaleriItem(e) {
            e.preventDefault();
            const state = getAdminGaleriState();
            const editIdxRaw = document.getElementById('admGalEditIdx').value;
            const entry = {
                id: 'adm_' + Date.now(),
                title: document.getElementById('admGalTitle').value.trim(),
                cat: document.getElementById('admGalCat').value,
                date: document.getElementById('admGalDate').value.trim(),
                img: document.getElementById('admGalImg').value.trim() || `/images/desa/${activeAdminEditorDesa}.jpg`,
                badge: document.getElementById('admGalBadge').value.trim() || 'Laporan Kegiatan',
                caption: document.getElementById('admGalCaption').value.trim(),
            };
            if (editIdxRaw !== '' && state.items[parseInt(editIdxRaw, 10)]) {
                entry.id = state.items[parseInt(editIdxRaw, 10)].id || entry.id;
                state.items[parseInt(editIdxRaw, 10)] = entry;
            } else {
                state.items.unshift(entry);
            }
            if (await postAdminPublicContent('galeri', state)) {
                cancelEditAdminGaleri();
                renderAdminGaleriList();
            }
        }

        async function promoteAdminGaleriItem(idx) {
            const state = getAdminGaleriState();
            if (idx <= 0 || idx >= state.items.length) return;
            const [picked] = state.items.splice(idx, 1);
            state.items.unshift(picked);
            if (await postAdminPublicContent('galeri', state)) {
                renderAdminGaleriList();
            }
        }

        async function deleteAdminGaleriItem(idx) {
            if (!confirm('Hapus berita kegiatan ini dari halaman Galeri publik?')) return;
            const state = getAdminGaleriState();
            state.items.splice(idx, 1);
            if (await postAdminPublicContent('galeri', state)) {
                renderAdminGaleriList();
            }
        }

        let adminLearningProgressCache = {};
        let adminAllLearningProgressCache = {};
        let bpsMikroState = {
            pretest_title: 'Evaluasi Pretest Kompetensi Agen Statistik Desa Cantik 2026',
            passing_grade: 70,
            pretest_desc: '',
            pretest_questions: [],
            videos: [],
            materials: []
        };

        function escapeDescanHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function hydrateUnifiedMikrolearningUI() {
            const mod = (adminPublicContentCache.global && adminPublicContentCache.global.mikrolearning_module) || {};
            bpsMikroState = {
                pretest_title: mod.pretest_title || 'Evaluasi Pretest Kompetensi Agen Statistik Desa Cantik 2026',
                passing_grade: Number(mod.passing_grade ?? 70),
                pretest_desc: mod.pretest_desc || 'Kerjakan soal Pretest pilihan ganda terlebih dahulu untuk membuka akses ke Video Materi dan Materi Pembelajaran.',
                pretest_questions: Array.isArray(mod.pretest_questions) ? JSON.parse(JSON.stringify(mod.pretest_questions)) : [],
                videos: Array.isArray(mod.videos) ? JSON.parse(JSON.stringify(mod.videos)) : [],
                materials: Array.isArray(mod.materials) ? JSON.parse(JSON.stringify(mod.materials)) : []
            };

            if (!window.LOCKED_ADMIN_DESA) {
                const tEl = document.getElementById('admPreTitle');
                const pEl = document.getElementById('admPrePassing');
                const dEl = document.getElementById('admPreDesc');
                if (tEl) tEl.value = bpsMikroState.pretest_title;
                if (pEl) pEl.value = bpsMikroState.passing_grade;
                if (dEl) dEl.value = bpsMikroState.pretest_desc;

                renderBpsQuestionsList();
                renderBpsVideosList();
                renderBpsMaterialsList();
                renderBpsLearningProgressTable();
            } else {
                renderDesaUnifiedLearningWorkspace();
            }
        }

        function switchBpsMikroSubTab(subKey) {
            ['pretest', 'video', 'materi', 'rekap'].forEach(k => {
                const btn = document.getElementById('bpsMikroTabBtn-' + k);
                const panel = document.getElementById('bpsMikroSubPanel-' + k);
                const active = k === subKey;
                if (panel) panel.classList.toggle('hidden', !active);
                if (btn) {
                    btn.className = active
                        ? 'bps-mikro-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#1A75BB] text-white cursor-pointer'
                        : 'bps-mikro-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer';
                }
            });
        }

        function renderBpsQuestionsList() {
            const container = document.getElementById('bpsQuestionsList');
            if (!container) return;
            if (!bpsMikroState.pretest_questions.length) {
                container.innerHTML = '<div class="p-4 rounded-2xl border border-dashed border-slate-300 text-center text-slate-400">Belum ada soal pretest. Klik <strong>Tambah Soal Pilihan Ganda</strong> di atas.</div>';
                return;
            }
            container.innerHTML = bpsMikroState.pretest_questions.map((q, idx) => {
                const opts = q.options || {};
                const corr = (q.correct || 'A').toUpperCase();
                return `
                    <div class="p-4 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded-full bg-[#1A75BB] text-white font-black text-[11px]">Soal #${idx + 1}</span>
                            <button type="button" onclick="removeBpsPretestQuestion(${idx})" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold cursor-pointer">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Pertanyaan Pilihan Ganda</label>
                            <textarea rows="2" oninput="bpsMikroState.pretest_questions[${idx}].question = this.value" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">${escapeDescanHtml(q.question || '')}</textarea>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            ${['A', 'B', 'C', 'D'].map(letter => `
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Pilihan ${letter}</label>
                                    <input type="text" value="${escapeDescanHtml(opts[letter] || '')}" oninput="bpsMikroState.pretest_questions[${idx}].options = bpsMikroState.pretest_questions[${idx}].options || {}; bpsMikroState.pretest_questions[${idx}].options['${letter}'] = this.value" class="w-full px-3 py-1.5 rounded-xl border border-slate-300 bg-white">
                                </div>
                            `).join('')}
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kunci Jawaban Benar</label>
                                <select onchange="bpsMikroState.pretest_questions[${idx}].correct = this.value" class="w-full px-3 py-1.5 rounded-xl border border-slate-300 bg-white font-bold text-emerald-700">
                                    ${['A', 'B', 'C', 'D'].map(letter => `<option value="${letter}" ${corr === letter ? 'selected' : ''}>Pilihan ${letter}</option>`).join('')}
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block font-bold text-slate-700 mb-1">Pembahasan Singkat (Opsional)</label>
                                <input type="text" value="${escapeDescanHtml(q.explanation || '')}" oninput="bpsMikroState.pretest_questions[${idx}].explanation = this.value" class="w-full px-3 py-1.5 rounded-xl border border-slate-300 bg-white" placeholder="Penjelasan jawaban benar untuk admin desa...">
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function addBpsPretestQuestion() {
            const nextNum = bpsMikroState.pretest_questions.length + 1;
            bpsMikroState.pretest_questions.push({
                id: 'q' + Date.now() + '_' + nextNum,
                question: '',
                options: { A: '', B: '', C: '', D: '' },
                correct: 'A',
                explanation: ''
            });
            renderBpsQuestionsList();
        }

        function removeBpsPretestQuestion(idx) {
            bpsMikroState.pretest_questions.splice(idx, 1);
            renderBpsQuestionsList();
        }

        function renderBpsVideosList() {
            const container = document.getElementById('bpsVideosList');
            if (!container) return;
            if (!bpsMikroState.videos.length) {
                container.innerHTML = '<div class="p-4 rounded-2xl border border-dashed border-slate-300 text-center text-slate-400">Belum ada video materi. Klik <strong>Tambah Video Materi</strong>.</div>';
                return;
            }
            container.innerHTML = bpsMikroState.videos.map((v, idx) => `
                <div class="p-4 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-1 rounded-full bg-[#125488] text-white font-black text-[11px]">Video #${idx + 1}</span>
                        <div class="flex items-center gap-1.5">
                            <button type="button" onclick="playDescanVideoUrl(bpsMikroState.videos[${idx}].url, 'admMikroVideoPlayerBox', bpsMikroState.videos[${idx}].title)" class="px-2.5 py-1 rounded-lg bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1">
                                <i class="bi bi-play-fill"></i> Putar
                            </button>
                            <button type="button" onclick="removeBpsMikroVideo(${idx})" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold cursor-pointer">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5">
                        <div>
                            <label class="block font-bold mb-1">Judul Video</label>
                            <input type="text" value="${escapeDescanHtml(v.title || '')}" oninput="bpsMikroState.videos[${idx}].title = this.value" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div>
                            <label class="block font-bold mb-1">URL / Embed Video (YouTube/MP4)</label>
                            <input type="text" value="${escapeDescanHtml(v.url || '')}" oninput="bpsMikroState.videos[${idx}].url = this.value" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                        </div>
                        <div>
                            <label class="block font-bold mb-1">Durasi</label>
                            <input type="text" value="${escapeDescanHtml(v.duration || '5 Menit')}" oninput="bpsMikroState.videos[${idx}].duration = this.value" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div class="md:col-span-3">
                            <label class="block font-bold mb-1">Ringkasan Video</label>
                            <input type="text" value="${escapeDescanHtml(v.summary || '')}" oninput="bpsMikroState.videos[${idx}].summary = this.value" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function addBpsMikroVideo() {
            bpsMikroState.videos.push({ title: '', url: '', duration: '5 Menit', summary: '' });
            renderBpsVideosList();
        }

        function removeBpsMikroVideo(idx) {
            bpsMikroState.videos.splice(idx, 1);
            renderBpsVideosList();
        }

        function renderBpsMaterialsList() {
            const container = document.getElementById('bpsMaterialsList');
            if (!container) return;
            if (!bpsMikroState.materials.length) {
                container.innerHTML = '<div class="p-4 rounded-2xl border border-dashed border-slate-300 text-center text-slate-400">Belum ada materi pembelajaran. Klik <strong>Tambah Materi</strong>.</div>';
                return;
            }
            container.innerHTML = bpsMikroState.materials.map((m, idx) => `
                <div class="p-4 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-1 rounded-full bg-amber-600 text-white font-black text-[11px]">Materi #${idx + 1}</span>
                        <button type="button" onclick="removeBpsMikroMateri(${idx})" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold cursor-pointer">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                        <div>
                            <label class="block font-bold mb-1">Judul Materi / Pedoman</label>
                            <input type="text" value="${escapeDescanHtml(m.title || '')}" oninput="bpsMikroState.materials[${idx}].title = this.value" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div>
                            <label class="block font-bold mb-1">Kategori / Topik</label>
                            <input type="text" value="${escapeDescanHtml(m.category || 'Materi Pembelajaran')}" oninput="bpsMikroState.materials[${idx}].category = this.value" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold mb-1">Ringkasan Singkat</label>
                            <input type="text" value="${escapeDescanHtml(m.summary || '')}" oninput="bpsMikroState.materials[${idx}].summary = this.value" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold mb-1">Isi Materi Bacaan Lengkap</label>
                            <textarea rows="3" oninput="bpsMikroState.materials[${idx}].content = this.value" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">${escapeDescanHtml(m.content || '')}</textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold mb-1">Tautan Unduhan / Unggah Dokumen (PDF, Word, PPT, Excel)</label>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="text" id="admMatUrl_${idx}" value="${escapeDescanHtml(m.file_url || '')}" oninput="bpsMikroState.materials[${idx}].file_url = this.value" class="flex-1 min-w-[200px] px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono" placeholder="/uploads/descan_materials/...">
                                <input type="file" id="admMatFile_${idx}" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx" class="hidden" onchange="uploadBpsMaterialDocument(this, ${idx})">
                                <button type="button" onclick="document.getElementById('admMatFile_${idx}')?.click()" class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 font-bold cursor-pointer inline-flex items-center gap-1">
                                    <i class="bi bi-upload"></i><span>Unggah File Materi</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function addBpsMikroMateri() {
            bpsMikroState.materials.push({ title: '', category: 'Materi Pembinaan', summary: '', content: '', file_url: '' });
            renderBpsMaterialsList();
        }

        function removeBpsMikroMateri(idx) {
            bpsMikroState.materials.splice(idx, 1);
            renderBpsMaterialsList();
        }

        async function uploadBpsMaterialDocument(fileInput, idx) {
            const file = fileInput?.files?.[0];
            if (!file) return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const fd = new FormData();
            fd.append('material_file', file);
            fd.append('title', (bpsMikroState.materials[idx]?.title || '').trim());
            try {
                const res = await fetch('/api/descan/learning/upload-material', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: fd
                });
                if (handleDescanUnauthenticatedResponse(res)) return;
                const json = await res.json();
                if (!res.ok || !json.success || !json.url) {
                    alert(json?.errors?.material_file?.[0] || json?.message || 'Gagal mengunggah file materi.');
                    return;
                }
                bpsMikroState.materials[idx].file_url = json.url;
                const urlEl = document.getElementById(`admMatUrl_${idx}`);
                if (urlEl) urlEl.value = json.url;
                alert(`Dokumen "${json.original_name}" berhasil diunggah dan masuk ke database! Klik Simpan Semua Pengaturan Microlearning untuk menautkannya ke daftar materi.`);
            } catch (err) {
                alert('Terjadi kesalahan jaringan saat mengunggah dokumen materi.');
            } finally {
                fileInput.value = '';
            }
        }

        async function saveAdminUnifiedMikrolearning() {
            bpsMikroState.pretest_title = (document.getElementById('admPreTitle')?.value || '').trim();
            bpsMikroState.passing_grade = parseInt(document.getElementById('admPrePassing')?.value || '70', 10);
            bpsMikroState.pretest_desc = (document.getElementById('admPreDesc')?.value || '').trim();

            await postAdminPublicContent('mikrolearning_module', bpsMikroState);
        }

        function renderBpsLearningProgressTable() {
            const tbody = document.getElementById('bpsLearningProgressBody');
            if (!tbody) return;
            const villages = [
                { key: 'kamisi', name: 'Desa Kamisi (Kodeoha)' },
                { key: 'koroha', name: 'Desa Koroha (Kodeoha)' },
                { key: 'malamala', name: 'Kelurahan Mala-Mala (Kodeoha)' },
                { key: 'lapolu', name: 'Desa Lapolu (Tiwu)' },
                { key: 'tanggeawo', name: 'Desa Tanggeawo (Tiwu)' },
                { key: 'mattirobulu', name: 'Desa Mattiro Bulu (Tiwu)' }
            ];
            tbody.innerHTML = villages.map(v => {
                const p = adminAllLearningProgressCache[v.key] || {};
                const preDone = Boolean(p.pretest_completed_at);
                const vidDone = Boolean(p.video_completed_at);
                const matDone = Boolean(p.materi_completed_at);
                const preBadge = preDone
                    ? `<span class="px-2.5 py-1 rounded-full ${p.pretest_passed ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200'} border font-bold">Skor ${p.pretest_score}/100</span>`
                    : '<span class="text-slate-400">Belum Mengerjakan</span>';
                const vidBadge = vidDone
                    ? '<span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold">Sudah Ditonton</span>'
                    : '<span class="text-slate-400">Belum</span>';
                const matBadge = matDone
                    ? '<span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold">Selesai Dipelajari</span>'
                    : '<span class="text-slate-400">Belum</span>';
                const overall = matDone
                    ? '<span class="px-2.5 py-1 rounded-full bg-emerald-600 text-white font-extrabold">Tuntas 100%</span>'
                    : (vidDone ? '<span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-bold">2/3 Tahap</span>'
                    : (preDone ? '<span class="px-2 py-0.5 rounded-full bg-blue-100 text-blue-800 font-bold">1/3 Tahap</span>'
                    : '<span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-bold">0/3 Tahap</span>'));
                return `<tr class="hover:bg-[#F0F7FF]">
                    <td class="p-3 font-bold text-slate-900">${escapeDescanHtml(v.name)}</td>
                    <td class="p-3 text-center">${preBadge}</td>
                    <td class="p-3 text-center">${vidBadge}</td>
                    <td class="p-3 text-center">${matBadge}</td>
                    <td class="p-3 text-center">${overall}</td>
                </tr>`;
            }).join('');
        }

        // === ADMIN DESA: ALUR KERJA 1. PRETEST -> 2. VIDEO -> 3. MATERI ===
        let activeDesaLearningStep = 'pretest';

        function renderDesaUnifiedLearningWorkspace() {
            const p = adminLearningProgressCache || {};
            const preDone = Boolean(p.pretest_completed_at || p.unlocked_video);
            const vidDone = Boolean(p.video_completed_at || p.unlocked_materi);
            const matDone = Boolean(p.materi_completed_at);

            const overallEl = document.getElementById('desaMikroOverallBadge');
            if (overallEl) {
                if (matDone) {
                    overallEl.className = 'px-3.5 py-1.5 rounded-full bg-emerald-600 text-white font-extrabold text-xs';
                    overallEl.textContent = '✓ Selesai 100% (Pretest, Video & Materi)';
                } else if (vidDone) {
                    overallEl.className = 'px-3.5 py-1.5 rounded-full bg-blue-50 text-blue-800 border border-blue-200 font-extrabold text-xs';
                    overallEl.textContent = 'Tahap 3: Pelajari Materi Pembelajaran';
                } else if (preDone) {
                    overallEl.className = 'px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-extrabold text-xs';
                    overallEl.textContent = 'Tahap 2: Tonton Video Materi';
                } else {
                    overallEl.className = 'px-3.5 py-1.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 font-extrabold text-xs';
                    overallEl.textContent = 'Tahap 1: Kerjakan Pretest';
                }
            }

            const titleEl = document.getElementById('desaPretestHeaderTitle');
            const descEl = document.getElementById('desaPretestHeaderDesc');
            const passEl = document.getElementById('desaPretestPassingBadge');
            if (titleEl) titleEl.textContent = bpsMikroState.pretest_title;
            if (descEl) descEl.textContent = bpsMikroState.pretest_desc;
            if (passEl) passEl.textContent = `Nilai Minimal: ${bpsMikroState.passing_grade}`;

            // Render Step 1 Pretest MCQs (lock answers permanently once submitted)
            const pretestLocked = Boolean(p.pretest_completed_at);
            const reviewById = {};
            if (Array.isArray(p.pretest_review)) {
                p.pretest_review.forEach(item => {
                    if (item && item.id) reviewById[item.id] = item;
                });
            }

            const qContainer = document.getElementById('desaPretestQuestionsContainer');
            const prevAnswers = p.pretest_answers || {};
            if (qContainer) {
                if (!bpsMikroState.pretest_questions.length) {
                    qContainer.innerHTML = '<div class="p-4 rounded-2xl border bg-slate-50 text-slate-500">Master Admin BPS belum menambahkan soal pretest.</div>';
                } else {
                    qContainer.innerHTML = bpsMikroState.pretest_questions.map((q, idx) => {
                        const qKey = q.id || ('q' + (idx + 1));
                        const opts = q.options || {};
                        const savedAns = (prevAnswers[qKey] || '').toUpperCase();
                        const rev = reviewById[qKey] || null;
                        let questionStatusPill = '';
                        if (pretestLocked) {
                            if (rev && rev.is_correct) {
                                questionStatusPill = '<span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">✓ Benar</span>';
                            } else if (rev) {
                                questionStatusPill = `<span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold">Jawaban Anda: ${escapeDescanHtml(rev.selected || '-')} • Kunci: ${escapeDescanHtml(rev.correct || '-')}</span>`;
                            } else {
                                questionStatusPill = '<span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold"><i class="bi bi-lock-fill me-1"></i>Terkunci</span>';
                            }
                        }
                        return `
                            <div class="p-4 rounded-2xl bg-white border border-[#BFDBFE] space-y-2.5 shadow-2xs">
                                <div class="flex flex-wrap items-start justify-between gap-2">
                                    <div class="font-bold text-slate-900">${idx + 1}. ${escapeDescanHtml(q.question || '')}</div>
                                    ${questionStatusPill}
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    ${['A', 'B', 'C', 'D'].map(letter => {
                                        const isSelected = savedAns === letter;
                                        const labelClasses = pretestLocked
                                            ? (isSelected
                                                ? 'flex items-start gap-2 p-2.5 rounded-xl border-2 border-[#1A75BB] bg-[#EFF6FF] cursor-not-allowed opacity-95'
                                                : 'flex items-start gap-2 p-2.5 rounded-xl border border-slate-200 bg-slate-50/60 cursor-not-allowed opacity-70')
                                            : 'flex items-start gap-2 p-2.5 rounded-xl border border-slate-200 hover:border-[#1A75BB] hover:bg-[#F0F7FF] cursor-pointer transition';
                                        return `
                                            <label class="${labelClasses}">
                                                <input type="radio" name="desa_pre_q_${escapeDescanHtml(qKey)}" value="${letter}" ${isSelected ? 'checked' : ''} ${pretestLocked ? 'disabled' : 'required'} class="mt-0.5 accent-[#1A75BB]">
                                                <span><strong class="text-[#1A75BB]">${letter}.</strong> ${escapeDescanHtml(opts[letter] || '')}</span>
                                            </label>
                                        `;
                                    }).join('')}
                                </div>
                                ${pretestLocked && rev && rev.explanation ? `<div class="p-2.5 rounded-xl bg-[#F1F6FA] border border-[#BFDBFE] text-[11px] text-slate-600"><strong>Pembahasan:</strong> ${escapeDescanHtml(rev.explanation)}</div>` : ''}
                            </div>
                        `;
                    }).join('');
                }
            }

            const submitPreBtn = document.getElementById('btnSubmitDesaPretest');
            const lockedPreBadge = document.getElementById('desaPretestLockedBadge');
            const footerPreHint = document.getElementById('desaPretestFooterHint');
            if (submitPreBtn) {
                submitPreBtn.disabled = pretestLocked;
                submitPreBtn.classList.toggle('hidden', pretestLocked);
            }
            if (lockedPreBadge) {
                lockedPreBadge.classList.toggle('hidden', !pretestLocked);
            }
            if (footerPreHint) {
                footerPreHint.textContent = pretestLocked
                    ? 'Jawaban Pretest sudah dikirim dan dikunci permanen. Jawaban tidak dapat diubah kembali.'
                    : 'Jawab seluruh soal pilihan ganda lalu kirim jawaban untuk membuka Video Materi. Setelah dikirim, jawaban terkunci permanen.';
            }

            // Show previous Pretest result if already taken
            const resCard = document.getElementById('desaPretestResultCard');
            if (resCard) {
                if (p.pretest_completed_at) {
                    resCard.classList.remove('hidden');
                    const passed = Boolean(p.pretest_passed);
                    resCard.className = passed
                        ? 'p-4 rounded-2xl border bg-emerald-50 border-emerald-200 text-emerald-950 space-y-2'
                        : 'p-4 rounded-2xl border bg-amber-50 border-amber-200 text-amber-950 space-y-2';
                    resCard.innerHTML = `
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div class="text-[10px] font-black uppercase tracking-wider">Hasil Pretest Anda</div>
                                <div class="text-base font-black">Skor: ${p.pretest_score ?? 0} / 100 (${p.pretest_correct ?? 0} dari ${p.pretest_total ?? 0} benar)</div>
                            </div>
                            <button type="button" onclick="switchDesaLearningStep('video')" class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer">
                                Lanjut ke Video Materi &rarr;
                            </button>
                        </div>
                    `;
                } else {
                    resCard.classList.add('hidden');
                }
            }

            // Render Step 2 Videos
            const vidLocked = document.getElementById('desaVideoLockedBanner');
            const vidArea = document.getElementById('desaVideoUnlockedArea');
            const vidList = document.getElementById('desaVideoListContainer');
            if (vidLocked && vidArea) {
                vidLocked.classList.toggle('hidden', preDone);
                vidArea.classList.toggle('hidden', !preDone);
            }
            if (vidList) {
                vidList.innerHTML = bpsMikroState.videos.map((v, idx) => `
                    <div class="p-4 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] flex flex-col justify-between gap-3">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="px-2 py-0.5 rounded-full bg-white text-[#1A75BB] border border-[#BFDBFE] font-bold text-[10px]">Video #${idx + 1}</span>
                                <span class="text-[10px] font-bold text-slate-500"><i class="bi bi-clock me-1"></i>${escapeDescanHtml(v.duration || '')}</span>
                            </div>
                            <h5 class="font-extrabold text-slate-900 text-xs">${escapeDescanHtml(v.title || '')}</h5>
                            ${v.summary ? `<p class="text-[11px] text-slate-600 mt-1">${escapeDescanHtml(v.summary)}</p>` : ''}
                        </div>
                        <button type="button" onclick="playDesaLearningVideo(${idx})" class="w-full py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center justify-center gap-1.5">
                            <i class="bi bi-play-circle-fill"></i><span>Tonton Video</span>
                        </button>
                    </div>
                `).join('');
            }

            // Render Step 3 Materials
            const matLocked = document.getElementById('desaMateriLockedBanner');
            const matArea = document.getElementById('desaMateriUnlockedArea');
            const matContainer = document.getElementById('desaMaterialsContainer');
            if (matLocked && matArea) {
                matLocked.classList.toggle('hidden', vidDone);
                matArea.classList.toggle('hidden', !vidDone);
            }
            if (matContainer) {
                matContainer.innerHTML = bpsMikroState.materials.map((m, idx) => `
                    <div class="p-4 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-2.5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-white text-[#1A75BB] border border-[#BFDBFE] font-bold text-[10px]">${escapeDescanHtml(m.category || 'Materi')}</span>
                            ${m.file_url ? `<a href="${escapeDescanHtml(m.file_url)}" target="_blank" class="px-3 py-1 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold text-[11px] inline-flex items-center gap-1 text-decoration-none"><i class="bi bi-file-earmark-arrow-down"></i>Baca / Unduh Lampiran</a>` : ''}
                        </div>
                        <h5 class="font-black text-slate-900 text-sm">${idx + 1}. ${escapeDescanHtml(m.title || '')}</h5>
                        ${m.summary ? `<p class="text-slate-600 font-semibold">${escapeDescanHtml(m.summary)}</p>` : ''}
                        ${m.content ? `<div class="p-3 rounded-xl bg-white border border-slate-200 text-slate-700 whitespace-pre-line leading-relaxed">${escapeDescanHtml(m.content)}</div>` : ''}
                    </div>
                `).join('');
            }

            // Update Stepper Badges
            const setStepBadge = (step, unlocked, done) => {
                const badge = document.getElementById('desaStepBadge-' + step);
                if (!badge) return;
                if (done) {
                    badge.className = 'px-2 py-0.5 rounded-full bg-emerald-600 text-white text-[10px] font-bold';
                    badge.innerHTML = '✓ Selesai';
                } else if (unlocked) {
                    badge.className = 'px-2 py-0.5 rounded-full bg-[#1A75BB] text-white text-[10px] font-bold';
                    badge.textContent = 'Terbuka';
                } else {
                    badge.className = 'px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 text-[10px] font-bold';
                    badge.innerHTML = '<i class="bi bi-lock-fill me-0.5"></i>Terkunci';
                }
            };
            setStepBadge('pretest', true, preDone);
            setStepBadge('video', preDone, vidDone);
            setStepBadge('materi', vidDone, matDone);

            switchDesaLearningStep(activeDesaLearningStep);
        }

        function switchDesaLearningStep(step) {
            activeDesaLearningStep = step;
            ['pretest', 'video', 'materi'].forEach(s => {
                const tab = document.getElementById('desaStepTab-' + s);
                const panel = document.getElementById('desaStepPanel-' + s);
                const active = s === step;
                if (panel) panel.classList.toggle('hidden', !active);
                if (tab) {
                    tab.className = active
                        ? 'p-3.5 rounded-2xl border-2 border-[#1A75BB] bg-[#EFF6FF] text-left cursor-pointer transition'
                        : 'p-3.5 rounded-2xl border border-slate-200 bg-slate-50 text-left cursor-pointer transition';
                }
            });
        }

        function playDesaLearningVideo(idx) {
            const v = bpsMikroState.videos[idx];
            if (!v) return;
            const label = document.getElementById('desaActiveVideoTitle');
            if (label) label.textContent = v.title || 'Pemutar Video Materi BPS';
            playDescanVideoUrl(v.url, 'desaVideoPlayerBox', v.title || 'Video Materi');
        }

        async function submitDesaPretestAnswers(e) {
            e.preventDefault();
            if (adminLearningProgressCache && adminLearningProgressCache.pretest_completed_at) {
                alert('Jawaban Pretest sudah dikirim dan dikunci. Anda tidak dapat mengubah jawaban lagi.');
                return;
            }
            const answers = {};
            bpsMikroState.pretest_questions.forEach((q, idx) => {
                const qKey = q.id || ('q' + (idx + 1));
                const checked = document.querySelector(`input[name="desa_pre_q_${qKey}"]:checked`);
                if (checked) answers[qKey] = checked.value;
            });

            await submitDesaLearningAction('pretest', { answers });
        }

        async function submitDesaVideoWatched() {
            await submitDesaLearningAction('video_watched', {});
            switchDesaLearningStep('materi');
        }

        async function submitDesaMateriCompleted() {
            await submitDesaLearningAction('materi_completed', {});
        }

        async function submitDesaLearningAction(action, extraPayload) {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch('/api/descan/learning/submit', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        action,
                        desa_key: window.LOCKED_ADMIN_DESA || activeAdminEditorDesa || 'kamisi',
                        ...extraPayload
                    })
                });
                if (handleDescanUnauthenticatedResponse(res)) return;
                const json = await res.json();
                if (!res.ok || !json.success) {
                    alert(json.message || 'Gagal menyimpan progres belajar.');
                    return;
                }
                adminLearningProgressCache = json.learning_progress || {};
                if (json.module) {
                    adminPublicContentCache.global = adminPublicContentCache.global || {};
                    adminPublicContentCache.global.mikrolearning_module = json.module;
                }
                hydrateUnifiedMikrolearningUI();
                renderDescanMonitoringDashboard();
                alert(json.message || 'Progres berhasil disimpan!');
            } catch (err) {
                alert('Terjadi kesalahan koneksi saat menyimpan progres.');
            }
        }

        function selectAdminOutputSub(subKey) {
            activeAdminOutputSub = subKey;
            document.querySelectorAll('.out-sub-btn').forEach(btn => {
                if (btn.id === 'outSubBtn-' + subKey) {
                    btn.className = 'out-sub-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-[#1A75BB] text-white cursor-pointer';
                } else {
                    btn.className = 'out-sub-btn px-3.5 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer';
                }
            });
            const savedOut = (adminPublicContentCache.village.output && adminPublicContentCache.village.output[subKey]) || {};
            const def = DEFAULT_OUTPUT_TEMPLATES[subKey] || DEFAULT_OUTPUT_TEMPLATES.monografi;
            document.getElementById('admOutTitle').value = savedOut.title || def.title;
            document.getElementById('admOutUrl').value = savedOut.url || def.url.replace(/__DESA__/g, activeAdminEditorDesa);
            document.getElementById('admOutDesc').value = savedOut.desc || def.desc;
        }

        async function saveAdminOutputSubForm(e) {
            e.preventDefault();
            const currentOut = { ...(adminPublicContentCache.village.output || {}) };
            currentOut[activeAdminOutputSub] = {
                title: document.getElementById('admOutTitle').value.trim(),
                url: document.getElementById('admOutUrl').value.trim(),
                desc: document.getElementById('admOutDesc').value.trim(),
            };
            await postAdminPublicContent('output', currentOut);
        }

        // =========================================================================
        // 7. MANAJEMEN PENGGUNA DESA
        // =========================================================================
        let descanVillageUsersCache = [];

        function onAdminUserDesaChanged(selectEl) {
            const opt = selectEl?.options[selectEl.selectedIndex];
            const kec = opt?.getAttribute('data-kec') || 'KODEOHA';
            const slug = opt?.getAttribute('data-slug') || 'kamisi';
            const kecInput = document.getElementById('admUsrKecamatan');
            if (kecInput) kecInput.value = kec;

            // Suggest default email/name only when creating a new user
            if (!document.getElementById('admUsrId')?.value) {
                const emailEl = document.getElementById('admUsrEmail');
                const nameEl = document.getElementById('admUsrName');
                if (emailEl && !emailEl.dataset.userEdited) {
                    emailEl.value = `admin.${slug}@descan.bps.go.id`;
                }
                if (nameEl && !nameEl.dataset.userEdited) {
                    nameEl.value = `Operator ${opt?.text?.split(' (')[0] || slug}`;
                }
            }
        }

        function resetDescanVillageUserForm() {
            const idEl = document.getElementById('admUsrId');
            if (idEl) idEl.value = '';
            const titleEl = document.getElementById('admUsrFormTitle');
            if (titleEl) titleEl.textContent = 'Tambah Akun Operator Desa Baru';
            const passHint = document.getElementById('admUsrPassHint');
            if (passHint) passHint.textContent = '(min. 6 karakter)';
            const nameEl = document.getElementById('admUsrName');
            const emailEl = document.getElementById('admUsrEmail');
            const passEl = document.getElementById('admUsrPassword');
            const phoneEl = document.getElementById('admUsrPhone');
            if (nameEl) { nameEl.value = ''; delete nameEl.dataset.userEdited; }
            if (emailEl) { emailEl.value = ''; delete emailEl.dataset.userEdited; }
            if (passEl) passEl.value = '';
            if (phoneEl) phoneEl.value = '';
            const desaEl = document.getElementById('admUsrDesa');
            if (desaEl) onAdminUserDesaChanged(desaEl);
        }

        async function loadDescanVillageUsers() {
            if (window.LOCKED_ADMIN_DESA) return;
            const tbody = document.getElementById('descanVillageUsersBody');
            try {
                const res = await fetch('/api/descan/users', { headers: { 'Accept': 'application/json' } });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    if (tbody) tbody.innerHTML = `<tr><td colspan="5" class="px-4 py-6 text-center text-rose-600 font-semibold">${json.message || 'Gagal memuat daftar pengguna desa.'}</td></tr>`;
                    return;
                }
                descanVillageUsersCache = Array.isArray(json.users) ? json.users : [];
                const badge = document.getElementById('descanUsersCountBadge');
                if (badge) badge.textContent = `${descanVillageUsersCache.length} Akun`;
                renderDescanVillageUsersTable();
            } catch (e) {
                if (tbody) tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-rose-600 font-semibold">Terjadi kesalahan koneksi saat memuat pengguna desa.</td></tr>';
            }
        }

        function renderDescanVillageUsersTable() {
            const kpiUserEl = document.getElementById('monKpiUserCount');
            if (kpiUserEl) kpiUserEl.textContent = String(descanVillageUsersCache.length);
            const tbody = document.getElementById('descanVillageUsersBody');
            if (!tbody) return;
            const q = (document.getElementById('admUsrSearch')?.value || '').trim().toLowerCase();
            const list = descanVillageUsersCache.filter(u =>
                !q ||
                (u.name || '').toLowerCase().includes(q) ||
                (u.email || '').toLowerCase().includes(q) ||
                (u.desa || '').toLowerCase().includes(q) ||
                (u.kecamatan || '').toLowerCase().includes(q)
            );
            if (!list.length) {
                tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Belum ada akun operator desa yang cocok.</td></tr>';
                return;
            }
            tbody.innerHTML = list.map(u => `
                <tr class="hover:bg-[#F0F7FF] transition">
                    <td class="px-4 py-3 font-bold text-slate-900">
                        <div>${u.name || '-'}</div>
                        ${u.phone ? `<div class="text-[10px] font-normal text-slate-500">${u.phone}</div>` : ''}
                    </td>
                    <td class="px-4 py-3 font-mono text-slate-700">${u.email || '-'}</td>
                    <td class="px-4 py-3">
                        <span class="px-2.5 py-1 rounded-full bg-[#EFF6FF] text-[#1A75BB] font-bold text-[11px]">${u.desa || '-'}</span>
                    </td>
                    <td class="px-4 py-3 text-slate-600 font-semibold">${u.kecamatan || '-'}</td>
                    <td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap">
                        <button type="button" onclick="editDescanVillageUser(${u.id})" class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold cursor-pointer">
                            Edit / Sandi
                        </button>
                        <button type="button" onclick="deleteDescanVillageUser(${u.id}, '${String(u.name || '').replace(/'/g, "\\'")}')" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold cursor-pointer">
                            Hapus
                        </button>
                    </td>
                </tr>
            `).join('');
        }

        function editDescanVillageUser(userId) {
            const u = descanVillageUsersCache.find(item => Number(item.id) === Number(userId));
            if (!u) return;
            document.getElementById('admUsrId').value = u.id;
            document.getElementById('admUsrFormTitle').textContent = `Edit Akun: ${u.name}`;
            document.getElementById('admUsrPassHint').textContent = '(kosongkan jika tidak ingin ubah password)';
            document.getElementById('admUsrDesa').value = (u.desa || 'KAMISI').toUpperCase();
            document.getElementById('admUsrKecamatan').value = (u.kecamatan || 'KODEOHA').toUpperCase();
            const nameEl = document.getElementById('admUsrName');
            const emailEl = document.getElementById('admUsrEmail');
            nameEl.value = u.name || '';
            emailEl.value = u.email || '';
            nameEl.dataset.userEdited = '1';
            emailEl.dataset.userEdited = '1';
            document.getElementById('admUsrPassword').value = '';
            document.getElementById('admUsrPhone').value = u.phone || '';
            document.getElementById('masterTabContent-users')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        async function saveDescanVillageUserForm(e) {
            e.preventDefault();
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const payload = {
                id: document.getElementById('admUsrId').value || null,
                desa: document.getElementById('admUsrDesa').value,
                kecamatan: document.getElementById('admUsrKecamatan').value,
                name: document.getElementById('admUsrName').value.trim(),
                email: document.getElementById('admUsrEmail').value.trim(),
                password: document.getElementById('admUsrPassword').value,
                phone: document.getElementById('admUsrPhone').value.trim(),
            };
            try {
                const res = await fetch('/api/descan/users/save', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify(payload)
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    const firstErr = json.errors ? Object.values(json.errors)[0]?.[0] : null;
                    alert(firstErr || json.message || 'Gagal menyimpan akun pengguna desa.');
                    return;
                }
                alert(json.message || 'Akun pengguna desa berhasil disimpan!');
                resetDescanVillageUserForm();
                await loadDescanVillageUsers();
            } catch (err) {
                alert('Terjadi kesalahan saat menyimpan akun pengguna desa.');
            }
        }

        async function deleteDescanVillageUser(userId, userName) {
            if (!confirm(`Hapus akun operator desa "${userName}"?`)) return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch(`/api/descan/users/${userId}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    }
                });
                const json = await res.json();
                if (!res.ok || !json.success) {
                    alert(json.message || 'Gagal menghapus akun.');
                    return;
                }
                await loadDescanVillageUsers();
            } catch (err) {
                alert('Terjadi kesalahan saat menghapus akun pengguna desa.');
            }
        }

        function renderDescanMonitoringDashboard() {
            const updatedBadge = document.getElementById('monLastUpdatedBadge');
            if (updatedBadge) {
                const now = new Date();
                updatedBadge.textContent = 'Sinkron: ' + now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            }

            if (!window.LOCKED_ADMIN_DESA) {
                const kpiUserEl = document.getElementById('monKpiUserCount');
                if (kpiUserEl) kpiUserEl.textContent = String(descanVillageUsersCache.length || 0);

                const villages = [
                    { key: 'kamisi', name: 'Desa Kamisi', kec: 'Kodeoha' },
                    { key: 'koroha', name: 'Desa Koroha', kec: 'Kodeoha' },
                    { key: 'malamala', name: 'Kelurahan Mala-Mala', kec: 'Kodeoha' },
                    { key: 'lapolu', name: 'Desa Lapolu', kec: 'Tiwu' },
                    { key: 'tanggeawo', name: 'Desa Tanggeawo', kec: 'Tiwu' },
                    { key: 'mattirobulu', name: 'Desa Mattiro Bulu', kec: 'Tiwu' }
                ];

                let completedCount = 0;
                const tbody = document.getElementById('monMikroProgressBody');
                if (tbody) {
                    tbody.innerHTML = villages.map(v => {
                        const p = adminAllLearningProgressCache[v.key] || {};
                        const preDone = Boolean(p.pretest_completed_at);
                        const vidDone = Boolean(p.video_completed_at);
                        const matDone = Boolean(p.materi_completed_at);
                        const pct = matDone ? 100 : (vidDone ? 67 : (preDone ? 33 : 0));
                        if (matDone) completedCount++;

                        const preBadge = preDone
                            ? `<span class="px-2 py-0.5 rounded-full ${p.pretest_passed ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200'} border font-bold">Skor ${p.pretest_score ?? 0}</span>`
                            : '<span class="text-slate-400">Belum</span>';
                        const vidBadge = vidDone
                            ? '<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold">Selesai</span>'
                            : '<span class="text-slate-400">Terkunci / Belum</span>';
                        const matBadge = matDone
                            ? '<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold">Selesai</span>'
                            : '<span class="text-slate-400">Terkunci / Belum</span>';
                        const statusPill = matDone
                            ? '<span class="px-2.5 py-1 rounded-full bg-emerald-600 text-white font-extrabold">Tuntas 100%</span>'
                            : (pct > 0
                                ? `<span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 font-bold">${pct}%</span>`
                                : '<span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 font-bold">Belum Mulai</span>');

                        return `<tr class="hover:bg-[#F0F7FF]">
                            <td class="p-3">
                                <div class="font-bold text-slate-900">${escapeDescanHtml(v.name)}</div>
                                <div class="text-[10px] text-slate-500">Kec. ${escapeDescanHtml(v.kec)}</div>
                            </td>
                            <td class="p-3 text-center">${preBadge}</td>
                            <td class="p-3 text-center">${vidBadge}</td>
                            <td class="p-3 text-center">${matBadge}</td>
                            <td class="p-3 w-36">
                                <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full ${pct === 100 ? 'bg-emerald-600' : 'bg-[#1A75BB]'}" style="width: ${pct}%"></div>
                                </div>
                            </td>
                            <td class="p-3 text-right">${statusPill}</td>
                        </tr>`;
                    }).join('');
                }

                const doneEl = document.getElementById('monKpiMikroDone');
                const hintEl = document.getElementById('monKpiMikroHint');
                if (doneEl) doneEl.textContent = String(completedCount);
                if (hintEl) {
                    const pctAll = Math.round((completedCount / villages.length) * 100);
                    hintEl.textContent = `${pctAll}% desa menyelesaikan 3 tahap microlearning`;
                }
            } else {
                const p = adminLearningProgressCache || {};
                const preDone = Boolean(p.pretest_completed_at || p.unlocked_video);
                const vidDone = Boolean(p.video_completed_at || p.unlocked_materi);
                const matDone = Boolean(p.materi_completed_at);
                const doneStages = (preDone ? 1 : 0) + (vidDone ? 1 : 0) + (matDone ? 1 : 0);

                const stageEl = document.getElementById('monDesaMikroStage');
                const scoreEl = document.getElementById('monDesaPretestScore');
                if (stageEl) stageEl.textContent = `${doneStages} / 3 Tahap`;
                if (scoreEl) {
                    scoreEl.textContent = preDone
                        ? `Skor Pretest: ${p.pretest_score ?? 0} / 100 (${p.pretest_passed ? 'Lulus KKM' : 'Perlu Penguatan'})`
                        : 'Skor Pretest: Belum dikerjakan';
                }

                const galeriCount = Array.isArray(adminPublicContentCache?.village?.galeri?.items)
                    ? adminPublicContentCache.village.galeri.items.length
                    : 0;
                const outputKeys = Object.keys(adminPublicContentCache?.village?.output || {}).length;
                const contentEl = document.getElementById('monDesaContentStats');
                if (contentEl) {
                    contentEl.textContent = `${galeriCount} Berita • ${outputKeys} Output`;
                }

                const stepsEl = document.getElementById('monDesaLearningStepsList');
                if (stepsEl) {
                    const items = [
                        { label: '1. Pretest Pilihan Ganda', done: preDone, detail: preDone ? `Skor ${p.pretest_score ?? 0}/100` : 'Wajib dikerjakan terlebih dahulu' },
                        { label: '2. Video Materi Pembelajaran', done: vidDone, detail: vidDone ? 'Sudah ditonton' : (preDone ? 'Terbuka - siap ditonton' : 'Terkunci hingga Pretest selesai') },
                        { label: '3. Materi & Buku Pedoman', done: matDone, detail: matDone ? 'Selesai dipelajari' : (vidDone ? 'Terbuka - siap dipelajari' : 'Terkunci hingga Video selesai') }
                    ];
                    stepsEl.innerHTML = items.map(it => `
                        <div class="p-3.5 rounded-2xl border ${it.done ? 'bg-emerald-50/70 border-emerald-200' : 'bg-[#F1F6FA] border-[#BFDBFE]'} flex items-center justify-between gap-3">
                            <div>
                                <div class="font-bold text-slate-900">${escapeDescanHtml(it.label)}</div>
                                <div class="text-[11px] text-slate-600">${escapeDescanHtml(it.detail)}</div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold ${it.done ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 border border-slate-200'}">
                                ${it.done ? '✓ Selesai' : 'Menunggu'}
                            </span>
                        </div>
                    `).join('');
                }
            }
        }

        async function refreshDescanMonitoringDashboard() {
            await loadAdminPublicContent(window.LOCKED_ADMIN_DESA || activeAdminEditorDesa || 'kamisi');
            if (!window.LOCKED_ADMIN_DESA) {
                await loadDescanVillageUsers();
            }
            renderDescanMonitoringDashboard();
        }

        function openDesaEditorFromMonitor(desaSlug, tabKey) {
            const sel = document.getElementById('adminEditorDesaSelect');
            if (sel) {
                sel.value = desaSlug;
            }
            loadAdminPublicContent(desaSlug);
            switchDescanMasterTab(tabKey || 'profile');
        }

        // Initial setup on DOM ready
        document.addEventListener('DOMContentLoaded', () => {
            renderAgenTable('all');
            loadAdminPublicContent(window.LOCKED_ADMIN_DESA || 'kamisi');
            if (!window.LOCKED_ADMIN_DESA) {
                loadDescanVillageUsers();
            }

            const params = new URLSearchParams(window.location.search);
            const tabParam = params.get('tab');
            if (window.LOCKED_ADMIN_DESA) {
                const supBtn = document.getElementById('masterTabBtn-desa');
                if (supBtn) supBtn.classList.add('hidden');
            }
            if (tabParam && TAB_NAMES[tabParam]) {
                switchDescanMasterTab(tabParam);
            } else {
                switchDescanMasterTab('dashboard');
            }
        });
    </script>
</body>
</html>
