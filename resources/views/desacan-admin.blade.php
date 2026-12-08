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
    $isMasterBpsAdmin = $authAdminUser instanceof \App\Models\User && $authAdminUser->isAdminBps();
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
    <script src="https://unpkg.com/lucide@latest"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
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
                        <div class="leading-tight">Berita</div>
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
                        <div class="leading-tight">Produk</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">Publikasi, Tabel &amp; Infografis</div>
                    </div>
                </div>
            </button>

            <button type="button" onclick="switchDescanMasterTab('lke')" id="masterTabBtn-lke" class="sidebar-nav-btn">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-clipboard2-check-fill"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">LKE Desa Cantik</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">Evaluasi Blok I – Blok V</div>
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

            <!-- KELOLA DIREKTORI DESA BINAAN PER TAHUN (2024, 2025, 2026, dst.) -->
            <div class="bg-[#FAFCFF] rounded-2xl border border-[#BFDBFE] shadow-xs p-5 sm:p-6 space-y-5 mt-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-slate-200/80">
                    <div>
                        <h3 class="text-base sm:text-lg font-black text-slate-900 flex items-center gap-2">
                            <i class="bi bi-calendar2-week-fill text-[#1A75BB]"></i>
                            <span>Kelola Desa Binaan per Tahun (Halaman Publik /descan)</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Tambah, ubah, atau hapus daftar desa binaan berdasarkan tahun pembinaan (mis. 2024, 2025, 2026).
                        </p>
                    </div>
                    <div id="adminBinaanYearTabs" class="flex flex-wrap items-center gap-1.5"></div>
                </div>

                <!-- Form Tambah / Edit Desa Binaan -->
                <form onsubmit="submitAdminBinaanForm(event)" class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 space-y-3">
                    <input type="hidden" id="adminBinaanId" value="">
                    <div class="flex items-center justify-between">
                        <span id="adminBinaanFormTitle" class="text-xs font-extrabold uppercase tracking-wider text-[#1A75BB]">Tambah / Edit Desa Binaan</span>
                        <button type="button" onclick="resetAdminBinaanForm()" class="text-[11px] font-bold text-slate-500 hover:text-slate-800 cursor-pointer">Reset Form</button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
                        <div>
                            <label class="block font-bold text-slate-600 mb-1">Tahun Pembinaan *</label>
                            <input type="number" id="adminBinaanYear" required min="2020" max="2035" value="2026" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-600 mb-1">Nama Desa / Kelurahan *</label>
                            <input type="text" id="adminBinaanName" required placeholder="mis. Desa Woitombo" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-600 mb-1">Kecamatan *</label>
                            <input type="text" id="adminBinaanKec" required placeholder="mis. Kec. Lambai" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-600 mb-1">Pilar / Tagline</label>
                            <input type="text" id="adminBinaanPillar" placeholder="mis. Portal Digital Desa" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div class="lg:col-span-2">
                            <label class="block font-bold text-slate-600 mb-1">Link Portal Utama *</label>
                            <input type="text" id="adminBinaanUrl" required placeholder="https://www.woipedia.site/ atau /descan/menu?desa=..." class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-600 mb-1">Link Tambahan (Opsional)</label>
                            <input type="text" id="adminBinaanSecondaryUrl" placeholder="https://woitombo.digitaldesa.id/" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div>
                            <label class="block font-bold text-slate-600 mb-1">URL / Path Foto</label>
                            <input type="text" id="adminBinaanPhoto" placeholder="/images/desa/woitombo.jpg" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div class="sm:col-span-2 lg:col-span-4">
                            <label class="block font-bold text-slate-600 mb-1">Penjelasan Singkat Desa</label>
                            <textarea id="adminBinaanDesc" rows="2" placeholder="Deskripsi singkat desa binaan..." class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white"></textarea>
                        </div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-extrabold transition shadow-xs cursor-pointer">
                            Simpan Desa Binaan
                        </button>
                    </div>
                </form>

                <!-- Daftar Desa Binaan -->
                <div id="adminBinaanList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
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
                                    referrerpolicy="strict-origin-when-cross-origin"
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
                                    <span>Tonton Penuh</span>
                                </div>
                                <div class="font-bold text-xs mt-0.5">1. Profil &amp; Pengenalan Desa Cantik</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">BPS Kabupaten Kolaka Utara</div>
                            </div>

                            <!-- Seri 2 -->
                            <div onclick="selectMasterVideo(1)" id="masterPlayItem-1" class="p-3 rounded-xl bg-white border border-[#BFDBFE] hover:border-[#2563EB] text-slate-900 cursor-pointer transition shadow-2xs">
                                <div class="flex items-center justify-between text-[10px] font-bold text-slate-500">
                                    <span>SERI 2</span>
                                    <span>Tonton Penuh</span>
                                </div>
                                <div class="font-bold text-xs mt-0.5">2. Konsep Dasar Statistik Sektoral</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Standarisasi Metadata &amp; Variabel</div>
                            </div>

                            <!-- Seri 3 -->
                            <div onclick="selectMasterVideo(2)" id="masterPlayItem-2" class="p-3 rounded-xl bg-white border border-[#BFDBFE] hover:border-[#2563EB] text-slate-900 cursor-pointer transition shadow-2xs">
                                <div class="flex items-center justify-between text-[10px] font-bold text-slate-500">
                                    <span>SERI 3</span>
                                    <span>Tonton Penuh</span>
                                </div>
                                <div class="font-bold text-xs mt-0.5">3. Tata Cara Pengisian Data PODES 2025</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">9 Instrumen Verifikasi Lapangan</div>
                            </div>

                            <!-- Seri 4 -->
                            <div onclick="selectMasterVideo(3)" id="masterPlayItem-3" class="p-3 rounded-xl bg-white border border-[#BFDBFE] hover:border-[#2563EB] text-slate-900 cursor-pointer transition shadow-2xs">
                                <div class="flex items-center justify-between text-[10px] font-bold text-slate-500">
                                    <span>SERI 4</span>
                                    <span>Tonton Penuh</span>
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
                                    <div class="h-32 sm:h-36 rounded-xl overflow-hidden border border-[#BFDBFE] bg-white flex items-center justify-center p-1.5">
                                        <img id="admProfHeroImgPreview" src="/images/desa/kamisi.jpg" alt="Preview Hero" class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg">
                                    </div>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block font-bold text-slate-700 mb-1">Deskripsi Singkat Hero Desa</label>
                                    <textarea id="admProfIntro" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-medium"></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- BLOK A2: TENTANG DESA BINAAN -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4">
                            <div class="font-extrabold text-sm text-[#1A75BB] flex items-center gap-2">
                                <i class="bi bi-card-heading"></i>
                                <span>Section 1B: Tentang Desa Binaan (Foto &amp; Teks Terpisah dari Hero)</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Subjudul Bagian Tentang</label>
                                    <input type="text" id="admProfAboutTagline" placeholder="Tentang Desa Binaan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Judul Bagian Tentang</label>
                                    <input type="text" id="admProfAboutHeading" placeholder="Mengenal Lebih Dekat Desa ..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Badge Status DESCAN (di Foto)</label>
                                    <input type="text" id="admProfAboutStatus" placeholder="Mandiri" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div class="md:col-span-2 space-y-2">
                                    <label class="block font-bold text-slate-700">Foto Khusus Bagian Tentang Desa Binaan</label>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <input type="text" id="admProfAboutImg" oninput="document.getElementById('admProfAboutImgPreview').src = this.value || document.getElementById('admProfHeroImg')?.value || '/images/desa/kamisi.jpg'" placeholder="URL Foto Tentang Desa (terpisah dari Hero)" class="flex-1 min-w-[200px] px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-mono">
                                        <label class="px-3.5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shrink-0 transition">
                                            <i class="bi bi-images"></i>
                                            <span>Unggah Foto</span>
                                            <input type="file" accept="image/*" class="hidden" onchange="uploadDescanAdminImage(this, 'admProfAboutImg', 'admProfAboutImgPreview')">
                                        </label>
                                    </div>
                                </div>
                                <div class="h-32 sm:h-36 rounded-xl overflow-hidden border border-[#BFDBFE] bg-white flex items-center justify-center p-1.5">
                                    <img id="admProfAboutImgPreview" src="/images/desa/kamisi.jpg" alt="Preview Tentang Desa" class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg">
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block font-bold text-slate-700 mb-1">Deskripsi Tentang Desa Binaan (Terpisah dari Hero)</label>
                                    <textarea id="admProfAboutDesc" rows="2" placeholder="Tuliskan profil lengkap atau gambaran khusus desa binaan..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-medium"></textarea>
                                </div>
                                <!-- Foto & Nama Pimpinan (Bupati, Wakil Bupati, Kepala Desa) -->
                                <div class="md:col-span-3 pt-2 border-t border-[#BFDBFE]/70">
                                    <div class="font-bold text-slate-800 mb-2">Foto Pimpinan Daerah &amp; Kepala Desa (Tampil di Bagian Tentang Desa Binaan)</div>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                        <!-- 1. Bupati -->
                                        <div class="p-3 rounded-xl bg-white border border-slate-200 space-y-2">
                                            <div class="font-bold text-[#1A75BB] text-[11px] uppercase tracking-wider">1. Bupati</div>
                                            <div class="h-28 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center overflow-hidden p-1">
                                                <img id="admProfBupatiPhotoPreview" src="/images/desa/kamisi.jpg" alt="Foto Bupati" class="max-h-full max-w-full object-contain rounded">
                                            </div>
                                            <input type="text" id="admProfBupatiName" placeholder="Nama Bupati" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-semibold">
                                            <input type="hidden" id="admProfBupatiPhoto">
                                            <label class="w-full py-2 px-3 rounded-lg bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center justify-center gap-1.5 transition">
                                                <i class="bi bi-upload"></i><span>Unggah Foto Bupati</span>
                                                <input type="file" accept="image/*" class="hidden" onchange="uploadDescanAdminImage(this, 'admProfBupatiPhoto', 'admProfBupatiPhotoPreview')">
                                            </label>
                                        </div>
                                        <!-- 2. Wakil Bupati -->
                                        <div class="p-3 rounded-xl bg-white border border-slate-200 space-y-2">
                                            <div class="font-bold text-[#1A75BB] text-[11px] uppercase tracking-wider">2. Wakil Bupati</div>
                                            <div class="h-28 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center overflow-hidden p-1">
                                                <img id="admProfWabupPhotoPreview" src="/images/desa/kamisi.jpg" alt="Foto Wakil Bupati" class="max-h-full max-w-full object-contain rounded">
                                            </div>
                                            <input type="text" id="admProfWabupName" placeholder="Nama Wakil Bupati" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-semibold">
                                            <input type="hidden" id="admProfWabupPhoto">
                                            <label class="w-full py-2 px-3 rounded-lg bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center justify-center gap-1.5 transition">
                                                <i class="bi bi-upload"></i><span>Unggah Foto Wakil Bupati</span>
                                                <input type="file" accept="image/*" class="hidden" onchange="uploadDescanAdminImage(this, 'admProfWabupPhoto', 'admProfWabupPhotoPreview')">
                                            </label>
                                        </div>
                                        <!-- 3. Kepala Desa -->
                                        <div class="p-3 rounded-xl bg-white border border-slate-200 space-y-2">
                                            <div class="font-bold text-[#1b4332] text-[11px] uppercase tracking-wider">3. Kepala Desa</div>
                                            <div class="h-28 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center overflow-hidden p-1">
                                                <img id="admProfKadesPhotoPreview" src="/images/desa/kamisi.jpg" alt="Foto Kepala Desa" class="max-h-full max-w-full object-contain rounded">
                                            </div>
                                            <input type="text" id="admProfKadesName" placeholder="Nama Kepala Desa" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-semibold">
                                            <input type="hidden" id="admProfKadesPhoto">
                                            <label class="w-full py-2 px-3 rounded-lg bg-[#1b4332] hover:bg-[#132a1e] text-white font-bold cursor-pointer inline-flex items-center justify-center gap-1.5 transition">
                                                <i class="bi bi-upload"></i><span>Unggah Foto Kepala Desa</span>
                                                <input type="file" accept="image/*" class="hidden" onchange="uploadDescanAdminImage(this, 'admProfKadesPhoto', 'admProfKadesPhotoPreview')">
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <!-- Titik Lokasi Kantor Desa (Google Maps) -->
                                <div class="md:col-span-3 pt-3 border-t border-[#BFDBFE]/70 space-y-2.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="font-bold text-slate-800">Titik Lokasi Kantor Desa (Google Maps)</div>
                                        <a id="admProfOfficeMapsCheckLink" href="https://www.google.com/maps?q=-3.411,121.003" target="_blank" rel="noopener"
                                            class="text-[11px] font-bold text-[#1A75BB] hover:underline inline-flex items-center gap-1">
                                            <i class="bi bi-geo-alt-fill"></i><span>Cek Titik di Google Maps</span>
                                        </a>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Tempel Link Google Maps / Koordinat (Tekan Enter)</label>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <input type="text" id="admProfOfficeMapsPaste"
                                                oninput="parseAdminOfficeMapsInput(this.value)"
                                                onkeydown="if(event.key==='Enter'){ event.preventDefault(); parseAdminOfficeMapsInput(this.value); }"
                                                placeholder="Tempel link Google Maps (maps.app.goo.gl/...), DMS, atau -3.411, 121.003 lalu tekan Enter"
                                                class="flex-1 min-w-[220px] px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-mono text-xs">
                                            <button type="button" onclick="clearAdminOfficeMapsInput()"
                                                class="px-3.5 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold cursor-pointer inline-flex items-center gap-1.5 shrink-0 transition">
                                                <i class="bi bi-trash3"></i><span>Hapus</span>
                                            </button>
                                        </div>
                                        <p id="admProfOfficeMapsStatus" class="text-[11px] text-slate-500 mt-1"></p>
                                        <input type="hidden" id="admProfOfficeLat">
                                        <input type="hidden" id="admProfOfficeLng">
                                    </div>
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

                        <!-- BLOK C: KEUNGGULAN UTAMA DESA (MINIMAL 2, MAKSIMAL 4) -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="font-extrabold text-sm text-[#1A75BB] flex items-center gap-2">
                                    <i class="bi bi-stars"></i>
                                    <span id="admProfKeunggulanHeading">Section 2B: Keunggulan Utama Desa (4/4)</span>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[11px] font-semibold text-slate-500">Minimal 2, maksimal 4 keunggulan</span>
                                    <button type="button" id="btnAddAdminKeunggulan" onclick="addAdminKeunggulanItem()" class="px-3 py-1.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] disabled:bg-slate-300 disabled:text-slate-500 disabled:cursor-not-allowed text-white text-xs font-bold inline-flex items-center gap-1 cursor-pointer transition">
                                        <i class="bi bi-plus-circle"></i>
                                        <span>Tambah Keunggulan</span>
                                    </button>
                                </div>
                            </div>
                            <div id="admProfKeunggulanContainer" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
                        </div>

                        <!-- BLOK C2: DESKRIPSI KARTU UMKM & ALUR PEMBINAAN DESA CANTIK (01-04) -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4">
                            <div class="font-extrabold text-sm text-[#1A75BB] flex items-center gap-2">
                                <i class="bi bi-diagram-3-fill"></i>
                                <span>Section 2C: Deskripsi Kartu UMKM &amp; Alur Pembinaan (01–04)</span>
                            </div>
                            <div class="space-y-2">
                                <label class="block font-bold text-slate-700">Deskripsi 3 Kartu Potensi Ekonomi &amp; UMKM</label>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-500 block mb-1">Kartu 1: Komoditas Unggulan</span>
                                        <textarea id="admProfUmkmDesc0" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-[11px]"></textarea>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-500 block mb-1">Kartu 2: Industri Mikro &amp; Kecil</span>
                                        <textarea id="admProfUmkmDesc1" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-[11px]"></textarea>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-500 block mb-1">Kartu 3: Kelembagaan &amp; BUMDes</span>
                                        <textarea id="admProfUmkmDesc2" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-[11px]"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-3 border-t border-[#BFDBFE] space-y-3">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Subjudul Alur Pembinaan</label>
                                        <input type="text" id="admProfPembinaanTagline" placeholder="Tahapan Program" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Judul Alur Pembinaan</label>
                                        <input type="text" id="admProfPembinaanHeading" placeholder="Alur Pembinaan &amp; Satu Data Desa" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Keterangan Alur</label>
                                        <input type="text" id="admProfPembinaanSubtext" placeholder="Klik salah satu tahapan..." class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                                    </div>
                                </div>
                                <div id="admProfPembinaanStepsContainer" class="grid grid-cols-1 md:grid-cols-2 gap-3"></div>
                            </div>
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
                            <div class="pt-2 border-t border-[#BFDBFE] space-y-4">
                                <div>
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

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-2 border-t border-[#BFDBFE]">
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-500 block mb-1">Jumlah Penduduk Laki-laki (Grafik Jenis Kelamin)</span>
                                        <input type="number" id="admProfGenderMale" placeholder="Kosongkan untuk hitung otomatis" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-500 block mb-1">Jumlah Penduduk Perempuan (Grafik Jenis Kelamin)</span>
                                        <input type="number" id="admProfGenderFemale" placeholder="Kosongkan untuk hitung otomatis" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 pt-2 border-t border-[#BFDBFE]">
                                    <div class="space-y-2">
                                        <label class="block font-bold text-slate-700">Grafik Batang: Mata Pencaharian (%)</label>
                                        <div id="admProfJobsChartContainer" class="space-y-2"></div>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="block font-bold text-slate-700">Grafik Batang: Tingkat Pendidikan (Jumlah Warga)</label>
                                        <div id="admProfEduChartContainer" class="space-y-2"></div>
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
                            <div id="admProfVideoPlayerBox" class="w-full max-w-5xl mx-auto aspect-video rounded-2xl overflow-hidden border border-[#BFDBFE] bg-slate-900 flex items-center justify-center text-slate-400 text-xs font-semibold">
                                <div class="text-center px-4 space-y-1.5">
                                    <i class="bi bi-play-circle text-3xl text-white/50 block"></i>
                                    <p>Tempel link video di atas lalu klik <strong class="text-white">Putar Video</strong> untuk memutar langsung di halaman ini.</p>
                                </div>
                            </div>
                        </div>

                        <!-- BLOK F: BANNER CTA BAWAH & KONTAK FOOTER DESA -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4">
                            <div class="font-extrabold text-sm text-[#1A75BB] flex items-center gap-2">
                                <i class="bi bi-telephone-inbound-fill"></i>
                                <span>Section 5: Banner CTA Bawah &amp; Detail Kontak Footer Desa</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Tagline Banner CTA Bawah</label>
                                    <input type="text" id="admProfCtaTagline" placeholder="Satu Data Desa Cantik" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block font-bold text-slate-700 mb-1">Judul Banner CTA Bawah</label>
                                    <input type="text" id="admProfCtaTitle" placeholder="Siap Mengakses Monografi &amp; Output Statistik Desa?" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div class="md:col-span-2 space-y-2">
                                    <label class="block font-bold text-slate-700">Foto Latar Banner CTA Bawah (Terpisah dari Hero)</label>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <input type="text" id="admProfCtaImg" oninput="document.getElementById('admProfCtaImgPreview').src = this.value || document.getElementById('admProfHeroImg')?.value || '/images/desa/kamisi.jpg'" placeholder="URL Foto Banner CTA Bawah" class="flex-1 min-w-[200px] px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-mono">
                                        <label class="px-3.5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shrink-0 transition">
                                            <i class="bi bi-images"></i>
                                            <span>Unggah Foto</span>
                                            <input type="file" accept="image/*" class="hidden" onchange="uploadDescanAdminImage(this, 'admProfCtaImg', 'admProfCtaImgPreview')">
                                        </label>
                                    </div>
                                    <textarea id="admProfCtaDesc" rows="2" placeholder="Deskripsi banner ajakan bawah..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-medium"></textarea>
                                </div>
                                <div class="h-32 sm:h-36 rounded-xl overflow-hidden border border-[#BFDBFE] bg-white flex items-center justify-center p-1.5">
                                    <img id="admProfCtaImgPreview" src="/images/desa/kamisi.jpg" alt="Preview Banner CTA" class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg">
                                </div>
                            </div>
                            <div class="pt-3 border-t border-[#BFDBFE] grid grid-cols-1 gap-3">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Alamat Lengkap Kantor Desa (Footer)</label>
                                    <input type="text" id="admProfFooterAddress" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-medium">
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
                <!-- BLOK A: GALERI DOKUMENTASI & POTENSI DESA CANTIK (/descan - PER SUB JUDUL & DATABASE) -->
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#EFF6FF] text-[#156EB6] font-extrabold text-[10px] uppercase tracking-wider mb-1">
                                <i class="bi bi-database-check"></i> Terintegrasi Database &amp; Halaman Berita Publik
                            </div>
                            <h3 class="text-lg font-black text-slate-900">Upload Foto Berita Sesuai Sub Judul</h3>
                            <p class="text-xs text-slate-500">Pilih sub judul kategori (<strong>Pembinaan BPS</strong>, <strong>Potensi &amp; Kakao</strong>, <strong>Pesona Bahari &amp; Alam</strong>, <strong>Pelayanan Desa</strong>) lalu unggah gambar langsung ke database.</p>
                        </div>
                        <a href="/descan" target="_blank" class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-bold inline-flex items-center gap-1.5 shrink-0 transition">
                            <i class="bi bi-box-arrow-up-right"></i>
                            <span>Lihat Portal Berita</span>
                        </a>
                    </div>

                    <!-- Filter Sub Judul -->
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <button type="button" onclick="selectPortalGaleriSubjudul('all')" id="portalGalTabBtn-all" class="portal-gal-sub-btn px-3.5 py-2 rounded-xl font-bold bg-[#1A75BB] text-white cursor-pointer">
                            Semua Foto (<span id="portalGalCountAll">0</span>)
                        </button>
                        <button type="button" onclick="selectPortalGaleriSubjudul('pembinaan')" id="portalGalTabBtn-pembinaan" class="portal-gal-sub-btn px-3.5 py-2 rounded-xl font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer">
                            Pembinaan BPS (<span id="portalGalCount-pembinaan">0</span>)
                        </button>
                        <button type="button" onclick="selectPortalGaleriSubjudul('potensi')" id="portalGalTabBtn-potensi" class="portal-gal-sub-btn px-3.5 py-2 rounded-xl font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer">
                            Potensi &amp; Kakao (<span id="portalGalCount-potensi">0</span>)
                        </button>
                        <button type="button" onclick="selectPortalGaleriSubjudul('bahari')" id="portalGalTabBtn-bahari" class="portal-gal-sub-btn px-3.5 py-2 rounded-xl font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer">
                            Pesona Bahari &amp; Alam (<span id="portalGalCount-bahari">0</span>)
                        </button>
                        <button type="button" onclick="selectPortalGaleriSubjudul('pelayanan')" id="portalGalTabBtn-pelayanan" class="portal-gal-sub-btn px-3.5 py-2 rounded-xl font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer">
                            Pelayanan Desa (<span id="portalGalCount-pelayanan">0</span>)
                        </button>
                    </div>

                    <!-- Form Upload Gambar Sesuai Sub Judul -->
                    <form id="portalGaleriUploadForm" onsubmit="savePortalDescanGaleriForm(event)" class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs bg-[#F1F6FA] p-4 sm:p-5 rounded-2xl border border-[#BFDBFE]">
                        <input type="hidden" id="portalGalEditId" value="">
                        <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-2">
                            <span id="portalGalFormModeLabel" class="font-extrabold text-[#156EB6]">Upload Foto Baru ke Sub Judul: Pembinaan BPS</span>
                            <button type="button" id="portalGalCancelEditBtn" onclick="resetPortalDescanGaleriForm()" class="hidden px-3 py-1 rounded-lg bg-white border border-slate-300 text-slate-700 font-bold cursor-pointer">
                                Batal Edit
                            </button>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Sub Judul / Kategori</label>
                            <select id="portalGalCat" onchange="onPortalGalCatSelectChanged(this.value)" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold" required>
                                <option value="pembinaan">Pembinaan BPS</option>
                                <option value="potensi">Potensi &amp; Kakao</option>
                                <option value="bahari">Pesona Bahari &amp; Alam</option>
                                <option value="pelayanan">Pelayanan Desa</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Desa / Wilayah</label>
                            @if($isVillageOperator)
                                <input type="text" id="portalGalDesa" value="{{ $activeDesaInfo['nama'] }}" readonly class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-slate-100 font-semibold text-slate-700">
                                <input type="hidden" id="portalGalDesaKey" value="{{ $lockedDesaSlug }}">
                            @else
                                <select id="portalGalDesa" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold" required>
                                    <option value="Desa Kamisi">Desa Kamisi (Kodeoha)</option>
                                    <option value="Desa Koroha">Desa Koroha (Kodeoha)</option>
                                    <option value="Kel. Mala-Mala">Kel. Mala-Mala (Kodeoha)</option>
                                    <option value="Desa Lapolu">Desa Lapolu (Tiwu)</option>
                                    <option value="Desa Tanggeawo">Desa Tanggeawo (Tiwu)</option>
                                    <option value="Desa Mattiro Bulu">Desa Mattiro Bulu (Tiwu)</option>
                                    <option value="Kec. Kodeoha">Kec. Kodeoha</option>
                                    <option value="Kec. Tiwu">Kec. Tiwu</option>
                                    <option value="Kolaka Utara">Kab. Kolaka Utara</option>
                                </select>
                                <input type="hidden" id="portalGalDesaKey" value="">
                            @endif
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Judul Foto / Dokumentasi</label>
                            <input type="text" id="portalGalTitle" required placeholder="Contoh: Pelatihan Literasi Statistik Desa" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>

                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Label Badge (Opsional)</label>
                            <input type="text" id="portalGalBadge" placeholder="Otomatis mengikuti nama sub judul jika dikosongkan" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>

                        <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-3 items-center">
                            <div class="md:col-span-2 space-y-2">
                                <label class="block font-bold text-slate-700">Upload File Gambar atau Isi URL Foto</label>
                                <div class="flex flex-wrap items-center gap-2">
                                    <label class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shrink-0 transition">
                                        <i class="bi bi-cloud-arrow-up-fill"></i>
                                        <span>Upload Gambar dari Perangkat</span>
                                        <input type="file" id="portalGalImgFile" accept="image/*" class="hidden" onchange="previewPortalGaleriUploadFile(this)">
                                    </label>
                                    <span id="portalGalFileNameLabel" class="text-[11px] font-semibold text-slate-600">Belum ada file dipilih</span>
                                </div>
                                <input type="text" id="portalGalImgUrl" oninput="if(this.value.trim()) document.getElementById('portalGalImgPreview').src = this.value.trim()" placeholder="Atau tempel URL / path gambar (/images/desa/...)" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                            </div>
                            <div class="h-36 sm:h-40 rounded-xl overflow-hidden border border-[#BFDBFE] bg-white flex items-center justify-center p-1.5">
                                <img id="portalGalImgPreview" src="/images/desa/{{ $isVillageOperator ? $lockedDesaSlug : 'kamisi' }}.jpg" alt="Preview Upload" class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg">
                            </div>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block font-bold text-slate-700 mb-1">Deskripsi Singkat Foto</label>
                            <textarea id="portalGalDesc" rows="2" required placeholder="Jelaskan kegiatan atau potensi desa pada foto ini..." class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-medium"></textarea>
                        </div>

                        <div class="md:col-span-2 flex justify-end">
                            <button type="submit" id="portalGalSubmitBtn" class="px-5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shadow-xs">
                                <i class="bi bi-database-add"></i>
                                <span>Upload &amp; Simpan ke Database</span>
                            </button>
                        </div>
                    </form>

                    <!-- Grid Daftar Foto Tersimpan Sesuai Sub Judul -->
                    <div id="portalGaleriGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-xs">
                        <div class="col-span-full p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] text-center text-slate-500">Memuat foto galeri dari database...</div>
                    </div>
                </div>

                <!-- BLOK B: BERITA & KEGIATAN HALAMAN DESA -->
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-lg font-black text-slate-900">2. Editor Berita &amp; Kegiatan Desa</h3>
                            <p class="text-xs text-slate-500">Tambah atau hapus laporan/berita kegiatan yang tampil di halaman publik <strong>Berita</strong>.</p>
                        </div>
                        <span id="admGaleriDesaBadge" class="px-3 py-1 rounded-full bg-[#EFF6FF] text-[#1A75BB] font-bold text-xs">Desa Kamisi</span>
                    </div>

                    <!-- Pengaturan Tajuk Halaman Berita Publik -->
                    <form onsubmit="saveAdminGaleriHeader(event)" class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs bg-[#F1F6FA] p-4 rounded-2xl border border-[#BFDBFE]">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Judul Halaman Berita Publik</label>
                            <input type="text" id="admGalHeaderTitle" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div class="md:col-span-2 flex flex-col sm:flex-row gap-2 sm:items-end">
                            <div class="flex-1">
                                <label class="block font-bold text-slate-700 mb-1">Subjudul / Keterangan Halaman Berita</label>
                                <input type="text" id="admGalHeaderSub" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-medium">
                            </div>
                            <button type="submit" class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shrink-0 cursor-pointer">
                                Simpan Tajuk Berita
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
                            <div class="h-36 sm:h-40 rounded-xl overflow-hidden border border-[#BFDBFE] bg-white flex items-center justify-center p-1.5">
                                <img id="admGalImgPreview" src="/images/desa/kamisi.jpg" alt="Preview Kegiatan" class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg">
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
                @if($isMasterBpsAdmin)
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
                            1. Daftar Test &amp; Soal (Pilihan Ganda)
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

                    <!-- SUB-TAB 1: BUILDER MULTI-TEST & SOAL PILIHAN GANDA -->
                    <div id="bpsMikroSubPanel-pretest" class="space-y-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2 p-3.5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE]">
                            <div id="bpsTestsSelectorBar" class="flex flex-wrap items-center gap-2"></div>
                            <div class="flex items-center gap-2">
                                <button type="button" id="btnRemoveActiveMikroTest" onclick="removeBpsMikroTest()" class="hidden px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold cursor-pointer inline-flex items-center gap-1">
                                    <i class="bi bi-trash"></i>
                                    <span>Hapus Test Ini</span>
                                </button>
                                <button type="button" id="btnAddMikroTest" onclick="addBpsMikroTest()" class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5">
                                    <i class="bi bi-plus-circle"></i>
                                    <span>Tambah Test Baru</span>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 p-4 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE]">
                            <div class="md:col-span-2">
                                <label class="block font-bold text-slate-700 mb-1">Judul Test / Evaluasi</label>
                                <input type="text" id="admPreTitle" oninput="syncActiveBpsTestMeta()" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white font-semibold" value="Evaluasi Pretest Kompetensi Agen Statistik Desa Cantik 2026">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Jenis / Label Test</label>
                                <input type="text" id="admPreCategory" oninput="syncActiveBpsTestMeta()" placeholder="Pretest / Post-test / Kuis" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white font-semibold" value="Pretest">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nilai Minimal Lulus (KKM)</label>
                                <input type="number" id="admPrePassing" min="0" max="100" oninput="syncActiveBpsTestMeta()" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white font-semibold" value="70">
                            </div>
                            <div class="md:col-span-4">
                                <label class="block font-bold text-slate-700 mb-1">Instruksi Pengerjaan untuk Admin Desa</label>
                                <textarea id="admPreDesc" rows="2" oninput="syncActiveBpsTestMeta()" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white font-medium">Kerjakan soal Pretest pilihan ganda terlebih dahulu untuk membuka akses ke Video Materi dan Materi Pembelajaran.</textarea>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900">Daftar Soal Pilihan Ganda (A, B, C, D)</h4>
                                <p class="text-[11px] text-slate-500">Tambahkan atau ubah soal pilihan ganda beserta kunci jawabannya untuk test yang sedang dipilih.</p>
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
                                <p class="text-[11px] text-slate-500">Masukkan judul, tautan video YouTube/MP4, dan ringkasan materi video (video diputar penuh tanpa batas waktu).</p>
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
                            <div id="admMikroVideoPlayerBox" class="w-full max-w-5xl mx-auto aspect-video rounded-2xl overflow-hidden border border-[#BFDBFE] bg-slate-900 flex items-center justify-center text-slate-400 text-xs font-semibold">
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
                @elseif($isVillageOperator)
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

                    <!-- STEP 1 PANEL: ADMIN DESA TEST & EVALUASI (MENDUKUNG BANYAK TEST) -->
                    <div id="desaStepPanel-pretest" class="space-y-4 text-xs">
                        <div id="desaTestsSelectorBar" class="hidden flex flex-wrap items-center gap-2 p-3 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE]"></div>
                        <div class="p-4 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div id="desaPretestCategoryBadge" class="inline-block text-[10px] font-extrabold uppercase tracking-wider text-[#1A75BB] mb-0.5">Pretest</div>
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
                            <div class="p-3.5 rounded-2xl bg-[#EFF6FF] border border-[#BFDBFE] flex flex-wrap items-center justify-between gap-3">
                                <div class="space-y-0.5">
                                    <div id="desaVideoProgressBadge" class="font-extrabold text-slate-900">Progres Menonton Video: 0 / 0 video selesai</div>
                                    <p id="desaVideoProgressHint" class="text-[11px] text-slate-600">Tonton seluruh video sampai selesai untuk membuka otomatis Langkah 3, atau klik tombol konfirmasi di samping.</p>
                                </div>
                                <button type="button" id="btnCompleteDesaVideo" onclick="submitDesaVideoWatched()" class="px-4 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shrink-0">
                                    <i class="bi bi-check2-circle"></i>
                                    <span>Tandai Sudah Menonton &amp; Lanjut ke Materi &rarr;</span>
                                </button>
                            </div>

                            <div id="desaVideoListContainer" class="grid grid-cols-1 md:grid-cols-2 gap-3"></div>

                            <div class="p-3.5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-2">
                                <div class="flex items-center justify-between">
                                    <span id="desaActiveVideoTitle" class="font-bold text-slate-800">Pemutar Video Materi BPS</span>
                                    <button type="button" onclick="stopDescanVideoPlayer('desaVideoPlayerBox')" class="px-2.5 py-1 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold cursor-pointer">Stop</button>
                                </div>
                                <div id="desaVideoPlayerBox" class="w-full max-w-5xl mx-auto aspect-video rounded-2xl overflow-hidden border border-[#BFDBFE] bg-slate-900 flex items-center justify-center text-slate-400 text-xs font-semibold">
                                    <p>Klik <strong class="text-white">Tonton Video</strong> pada kartu materi video di atas.</p>
                                </div>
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
                @else
                <!-- NON-MASTER-ADMIN / GUEST: HANYA MASTER ADMIN BPS YANG DAPAT MEMBUAT & MENGEDIT MICROLEARNING -->
                <div class="bg-white rounded-3xl p-8 border border-[#BFDBFE] shadow-2xs text-center space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-[#EFF6FF] text-[#156EB6] mx-auto flex items-center justify-center text-xl border border-[#BFDBFE]">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h3 class="text-base font-black text-slate-900">Akses Pembuatan &amp; Pengeditan Microlearning Terkunci</h3>
                    <p class="text-xs text-slate-500 max-w-lg mx-auto">
                        Menu pembuatan maupun pengeditan soal Pretest, Video Materi, dan Materi Pembelajaran hanya dapat diakses oleh role <strong>Master Admin BPS</strong>.
                    </p>
                    <div>
                        <a href="/descan/login" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold text-xs text-decoration-none">
                            <i class="bi bi-box-arrow-in-right"></i>
                            <span>Masuk sebagai Master Admin BPS</span>
                        </a>
                    </div>
                </div>
                @endif
            </div>

            <!-- =================================================================== -->
            <!-- EDITOR KONTEN HALAMAN PUBLIK: 4. PRODUK (PUBLIKASI, TABEL, INFOGRAFIS) -->
            <!-- =================================================================== -->
            <div id="masterTabContent-output" class="hidden space-y-6">
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#EFF6FF] text-[#156EB6] font-extrabold text-[10px] uppercase tracking-wider mb-1">
                                <i class="bi bi-database-check"></i> Dapat Diinput oleh Master Admin BPS &amp; Admin Desa
                            </div>
                            <h3 class="text-lg font-black text-slate-900">4. Produk Desa (Publikasi, Tabel &amp; Infografis)</h3>
                            <p class="text-xs text-slate-500">Kelola <strong>Publikasi</strong>, input langsung <strong>Tabel Data Per Dusun</strong> per desa, dan unggah <strong>Infografis</strong> agar tampil di dropdown menu <strong>Produk</strong>.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if(!$isVillageOperator)
                            <select id="admOutputDesaSwitch" onchange="onAdminOutputScopeChanged(this.value)" class="px-3 py-1.5 rounded-xl border border-[#BFDBFE] bg-[#F1F6FA] text-xs font-bold text-[#125488]">
                                <option value="__global__">Semua 6 Desa (Terbitan Master Admin BPS)</option>
                                <option value="kamisi">Desa Kamisi (Kodeoha)</option>
                                <option value="koroha">Desa Koroha (Kodeoha)</option>
                                <option value="malamala">Kelurahan Mala-Mala (Kodeoha)</option>
                                <option value="lapolu">Desa Lapolu (Tiwu)</option>
                                <option value="tanggeawo">Desa Tanggeawo (Tiwu)</option>
                                <option value="mattirobulu">Desa Mattiro Bulu (Tiwu)</option>
                            </select>
                            @endif
                            <span id="admOutputDesaBadge" class="px-3 py-1 rounded-full bg-[#EFF6FF] text-[#1A75BB] font-bold text-xs">Desa Kamisi</span>
                        </div>
                    </div>

                    <!-- 3 Sub-Menu Pills inside Produk -->
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="selectAdminOutputSub('publikasi')" id="outSubBtn-publikasi" class="out-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#1A75BB] text-white cursor-pointer inline-flex items-center gap-1.5">
                            <i class="bi bi-journal-bookmark-fill"></i>
                            <span>1. Publikasi</span>
                        </button>
                        <button type="button" onclick="selectAdminOutputSub('tabel')" id="outSubBtn-tabel" class="out-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer inline-flex items-center gap-1.5">
                            <i class="bi bi-table"></i>
                            <span>2. Tabel (Data Per Dusun)</span>
                        </button>
                        <button type="button" onclick="selectAdminOutputSub('infografis')" id="outSubBtn-infografis" class="out-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer inline-flex items-center gap-1.5">
                            <i class="bi bi-file-earmark-richtext-fill"></i>
                            <span>3. Infografis</span>
                        </button>
                    </div>

                    <!-- SUB-PANEL 1: PUBLIKASI -->
                    <div id="admProdukSubPanel-publikasi" class="space-y-4 text-xs">
                        <form onsubmit="saveAdminProdukPublikasiForm(event)" class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-[#F1F6FA] p-5 rounded-2xl border border-[#BFDBFE]">
                            <input type="hidden" id="admPubEditIdx" value="">
                            <div class="md:col-span-2 flex items-center justify-between">
                                <span id="admPubFormModeLabel" class="font-extrabold text-[#156EB6]">Tambah Dokumen Publikasi Baru</span>
                                <button type="button" id="admPubCancelEditBtn" onclick="resetAdminProdukPublikasiForm()" class="hidden px-3 py-1 rounded-lg bg-white border border-slate-300 text-slate-700 font-bold cursor-pointer">Batal Edit</button>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Judul Publikasi</label>
                                <input type="text" id="admPubTitle" required placeholder="Contoh: Monografi Desa Kamisi 2026" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Kategori</label>
                                    <select id="admPubCategory" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                        <option value="Monografi Desa">Monografi Desa</option>
                                        <option value="Statistik Makro">Statistik Makro</option>
                                        <option value="Buku Pedoman">Buku Pedoman</option>
                                        <option value="Berita Resmi Statistik">Berita Resmi Statistik</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Tahun / Edisi</label>
                                    <input type="text" id="admPubYear" value="2026" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block font-bold text-slate-700 mb-1">File Dokumen Publikasi (PDF / Word)</label>
                                <div class="flex flex-wrap items-center gap-2">
                                    <input type="hidden" id="admPubFileUrl">
                                    <div id="admPubFileStatus" class="flex-1 min-w-[220px] px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-500 font-medium">Belum ada file dipilih</div>
                                    <label class="px-3.5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shrink-0 transition">
                                        <i class="bi bi-cloud-upload-fill"></i>
                                        <span>Unggah File PDF/Dokumen</span>
                                        <input type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx" class="hidden" onchange="uploadDescanProdukAsset(this, 'admPubFileUrl')">
                                    </label>
                                </div>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block font-bold text-slate-700 mb-1">Ringkasan Publikasi</label>
                                <textarea id="admPubSummary" rows="2" placeholder="Ringkasan isi publikasi atau indikator utama..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-medium"></textarea>
                            </div>
                            <div class="md:col-span-2 flex justify-end">
                                <button type="submit" id="admPubSubmitBtn" class="px-6 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow cursor-pointer">
                                    + Simpan Publikasi ke Database
                                </button>
                            </div>
                        </form>
                        <div id="admProdukPublikasiList" class="grid grid-cols-1 md:grid-cols-2 gap-3"></div>
                    </div>

                    <!-- SUB-PANEL 2: TABEL (DATA PER DUSUN DINAMIS + LAMPIRAN FILE) -->
                    <div id="admProdukSubPanel-tabel" class="hidden space-y-5 text-xs">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h5 class="font-extrabold text-slate-800 text-sm">Daftar Tabel Data Per Dusun Tersimpan</h5>
                                    <p class="text-[11px] text-slate-500">Klik <strong>+ Tambah Tabel Baru</strong> untuk membuat tabel baru, atau klik <strong>Edit</strong> pada salah satu kartu untuk mengubahnya tanpa menimpa data lain.</p>
                                </div>
                                <button type="button" onclick="openAdminDusunCreateForm()" class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow-xs cursor-pointer inline-flex items-center gap-1.5">
                                    <i class="bi bi-plus-circle-fill"></i><span>+ Tambah Tabel Baru</span>
                                </button>
                            </div>
                            <div id="admProdukDusunTablesList" class="grid grid-cols-1 md:grid-cols-2 gap-3"></div>
                        </div>

                        <form id="admDusunFormCard" onsubmit="saveAdminDusunTableForm(event)" class="hidden bg-[#F1F6FA] p-5 rounded-2xl border-2 border-[#BFDBFE] space-y-4">
                            <input type="hidden" id="admDusunEditIdx" value="">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span id="admDusunFormModeLabel" class="text-sm font-black text-[#156EB6]">Tambah Tabel Data Per Dusun Baru</span>
                                    <p class="text-[11px] text-slate-600 mt-0.5">Buat judul tabel, atur nama/jumlah kolom Dusun, isi data tiap kategori baris, dan total dihitung otomatis untuk tampilan publik <strong>Produk &rarr; Tabel</strong>.</p>
                                </div>
                                <button type="button" id="admDusunCancelEditBtn" onclick="resetAdminDusunTableForm()" class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-bold cursor-pointer">Tutup / Batal</button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                                <div class="lg:col-span-2">
                                    <label class="block font-bold text-slate-700 mb-1">Judul Lengkap Tabel (Header)</label>
                                    <input type="text" id="admDusunTitle" required placeholder="Contoh: Jumlah Penduduk yang Bekerja Berdasarkan Jenis Pekerjaan di Desa Kamisi, 2026" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Judul Singkat (Dropdown)</label>
                                    <input type="text" id="admDusunShortTitle" placeholder="Contoh: Penduduk Menurut Pekerjaan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Kolom Kategori</label>
                                        <input type="text" id="admDusunRowHeader" oninput="renderAdminDusunBuilderMatrix()" value="Jenis Pekerjaan" placeholder="Jenis Pekerjaan" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Tahun</label>
                                        <input type="text" id="admDusunYear" value="2026" placeholder="2026" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                    </div>
                                </div>
                            </div>

                            <!-- Pengaturan Kolom Dusun -->
                            <div class="bg-white p-3.5 rounded-xl border border-[#BFDBFE] space-y-2.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-extrabold text-slate-800">Daftar Kolom Dusun</span>
                                    <button type="button" onclick="addAdminDusunColumn()" class="px-3 py-1.5 rounded-lg bg-[#EFF6FF] hover:bg-[#DBEAFE] text-[#1A75BB] border border-[#BFDBFE] font-bold cursor-pointer inline-flex items-center gap-1">
                                        <i class="bi bi-plus-circle"></i><span>+ Tambah Dusun</span>
                                    </button>
                                </div>
                                <div id="admDusunColumnsContainer" class="flex flex-wrap gap-2"></div>
                            </div>

                            <!-- Tabel Matriks Input Per Dusun -->
                            <div class="space-y-2.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-extrabold text-slate-800">Isian Data Per Dusun &amp; Kalkulasi Total Otomatis</span>
                                    <button type="button" onclick="addAdminDusunRow()" class="px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 font-bold cursor-pointer inline-flex items-center gap-1">
                                        <i class="bi bi-plus-lg"></i><span>+ Tambah Baris Kategori</span>
                                    </button>
                                </div>
                                <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
                                    <table class="w-full text-left text-xs border-collapse">
                                        <thead id="admDusunMatrixHead" class="bg-[#156EB6] text-white text-[11px] font-bold"></thead>
                                        <tbody id="admDusunMatrixBody" class="divide-y divide-slate-100"></tbody>
                                        <tfoot id="admDusunMatrixFoot" class="bg-[#EFF6FF] font-extrabold text-slate-900 border-t-2 border-[#BFDBFE]"></tfoot>
                                    </table>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
                                <button type="button" onclick="downloadAdminDusunDraftExcel()" class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-emerald-800 border border-emerald-300 font-bold cursor-pointer inline-flex items-center gap-1.5">
                                    <i class="bi bi-file-earmark-excel"></i><span>Download Excel (.xlsx)</span>
                                </button>
                                <button type="submit" id="admDusunSubmitBtn" class="px-6 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow cursor-pointer inline-flex items-center gap-1.5">
                                    <i class="bi bi-save"></i><span>+ Simpan Tabel Data Per Dusun</span>
                                </button>
                            </div>
                        </form>

                        <div class="bg-[#FAFCFF] p-4 rounded-2xl border border-[#BFDBFE] space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h5 class="font-extrabold text-slate-800">Baca Dokumen Excel (.xlsx / .csv) &amp; Pilih Kolom</h5>
                                    <p class="text-[11px] text-slate-500">Unggah template Anda sendiri lewat <strong>Unggah Template</strong>, unduh lewat <strong>Download Template</strong>, atau unggah Excel terisi lewat <strong>Baca File Excel</strong> untuk memilih/mengurangi kolom sebelum masuk ke tabel.</p>
                                    <div id="admDusunTemplateStatusPill" class="mt-1.5 text-[11px] font-semibold text-slate-600">Template aktif: Bawaan Sistem</div>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    <label class="px-3.5 py-2 rounded-xl bg-white hover:bg-[#EFF6FF] text-[#1A75BB] border border-[#BFDBFE] font-bold cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                                        <i class="bi bi-cloud-arrow-up"></i>
                                        <span>Unggah Template</span>
                                        <input type="file" accept=".xlsx,.xls,.csv" class="hidden" onchange="uploadDescanDusunTemplateFile(this)">
                                    </label>
                                    <button type="button" onclick="downloadDescanDusunTemplateExcel()" class="px-3.5 py-2 rounded-xl bg-white hover:bg-[#EFF6FF] text-[#1A75BB] border border-[#BFDBFE] font-bold cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                                        <i class="bi bi-download"></i>
                                        <span>Download Template (.xlsx)</span>
                                    </button>
                                    <label class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                                        <i class="bi bi-file-earmark-spreadsheet"></i>
                                        <span>Baca File Excel (.xlsx / .csv)</span>
                                        <input type="file" accept=".xlsx,.csv" class="hidden" onchange="uploadAndPreviewDescanExcel(this)">
                                    </label>
                                </div>
                            </div>

                            <div id="admDusunExcelReaderBox" class="hidden bg-white p-4 rounded-2xl border border-[#BFDBFE] space-y-4">
                                <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-100">
                                    <div>
                                        <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#156EB6] text-[10px] font-extrabold uppercase">Pratinjau Dokumen</span>
                                        <div id="admDusunExcelFilename" class="font-black text-slate-900 text-sm mt-1">Dokumen.xlsx</div>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <select id="admDusunExcelSheetSelect" onchange="switchDescanExcelPreviewSheet()" class="px-3 py-1.5 rounded-xl border border-slate-300 bg-slate-50 font-bold text-slate-800"></select>
                                        <button type="button" onclick="closeDescanExcelReader()" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold cursor-pointer">Tutup</button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Kolom Kategori (Baris)</label>
                                        <select id="admDusunExcelKeyCol" onchange="renderDescanExcelColumnCheckboxes(); renderDescanExcelPreviewTable();" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold"></select>
                                    </div>
                                    <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-2 pb-1">
                                        <label class="inline-flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                                            <input type="checkbox" id="admDusunExcelSkipTotalRow" checked onchange="renderDescanExcelPreviewTable()" class="rounded border-slate-300 text-[#1A75BB]">
                                            <span>Abaikan baris "Total / Jumlah" dari Excel (total dihitung ulang otomatis)</span>
                                        </label>
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" onclick="toggleAllDescanExcelCols(true)" class="px-2.5 py-1 rounded-lg bg-[#EFF6FF] text-[#1A75BB] font-bold cursor-pointer">Pilih Semua</button>
                                            <button type="button" onclick="toggleAllDescanExcelCols(false)" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 font-bold cursor-pointer">Hapus Centang</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-1.5">
                                    <div class="font-bold text-slate-700">Pilih Kolom Nilai yang Akan Diambil (hapus centang untuk mengurangi kolom):</div>
                                    <div id="admDusunExcelColCheckboxes" class="flex flex-wrap gap-2"></div>
                                </div>

                                <div class="overflow-x-auto rounded-xl border border-slate-200 max-h-72 overflow-y-auto">
                                    <table class="w-full text-left text-xs border-collapse">
                                        <thead id="admDusunExcelPreviewHead" class="bg-slate-800 text-white text-[11px] font-bold sticky top-0"></thead>
                                        <tbody id="admDusunExcelPreviewBody" class="divide-y divide-slate-100"></tbody>
                                    </table>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                    <span id="admDusunExcelPreviewInfo" class="text-[11px] text-slate-500 font-semibold"></span>
                                    <button type="button" onclick="applyDescanExcelPreviewToBuilder()" class="px-5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow cursor-pointer inline-flex items-center gap-1.5">
                                        <i class="bi bi-check2-circle"></i><span>Terapkan Kolom Terpilih ke Editor Tabel</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SUB-PANEL 3: INFOGRAFIS -->
                    <div id="admProdukSubPanel-infografis" class="hidden space-y-4 text-xs">
                        <form onsubmit="saveAdminProdukInfografisForm(event)" class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-[#F1F6FA] p-5 rounded-2xl border border-[#BFDBFE]">
                            <input type="hidden" id="admInfoEditIdx" value="">
                            <div class="md:col-span-2 flex items-center justify-between">
                                <span id="admInfoFormModeLabel" class="font-extrabold text-[#156EB6]">Tambah Infografis Baru</span>
                                <button type="button" id="admInfoCancelEditBtn" onclick="resetAdminProdukInfografisForm()" class="hidden px-3 py-1 rounded-lg bg-white border border-slate-300 text-slate-700 font-bold cursor-pointer">Batal Edit</button>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Judul Infografis</label>
                                <input type="text" id="admInfoTitle" required placeholder="Contoh: Leaflet Infografis Profil Desa Kamisi 2026" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kategori Infografis</label>
                                <select id="admInfoCategory" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                    <option value="Leaflet Lipat Tiga">Leaflet Lipat Tiga</option>
                                    <option value="Infografis Demografi">Infografis Demografi</option>
                                    <option value="Infografis Potensi Desa">Infografis Potensi Desa</option>
                                    <option value="Infografis PODES">Infografis PODES</option>
                                </select>
                            </div>
                            <div class="space-y-2 flex flex-col justify-center">
                                <label class="block font-bold text-slate-700">File Infografis (Gambar PNG/JPG/WEBP atau PDF)</label>
                                <p class="text-[11px] text-slate-500">Pilih 1 file saja berupa gambar (PNG/JPG/WEBP) atau dokumen PDF.</p>
                                <div class="flex flex-wrap items-center gap-2 pt-1">
                                    <input type="hidden" id="admInfoImgUrl">
                                    <input type="hidden" id="admInfoFileUrl">
                                    <div id="admInfoUnifiedStatus" class="flex-1 min-w-[160px] px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-500 font-medium truncate">Belum ada file dipilih</div>
                                    <button type="button" id="admInfoClearBtn" onclick="clearInfografisUpload()" class="hidden px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold cursor-pointer shrink-0">Hapus</button>
                                    <label class="px-4 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shrink-0">
                                        <i class="bi bi-cloud-upload-fill"></i><span>Unggah Gambar / PDF</span>
                                        <input type="file" id="admInfoUnifiedFileInput" accept=".png,.jpg,.jpeg,.webp,.pdf,image/*,application/pdf" class="hidden" onchange="uploadInfografisUnifiedAsset(this)">
                                    </label>
                                </div>
                            </div>
                            <div class="rounded-xl border border-[#BFDBFE] bg-slate-50/70 flex items-center justify-center p-3">
                                <div class="aspect-[210/297] h-64 rounded-lg overflow-hidden border border-slate-200 bg-white flex items-center justify-center p-1.5 shadow-2xs">
                                    <img id="admInfoImgPreview" src="/images/desa/kamisi.jpg" alt="Preview Infografis" class="w-full h-full object-contain rounded">
                                    <iframe id="admInfoPdfPreview" src="about:blank" title="Pratinjau PDF Infografis" class="hidden w-full h-full border-0 rounded bg-white"></iframe>
                                </div>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block font-bold text-slate-700 mb-1">Deskripsi Infografis</label>
                                <textarea id="admInfoSummary" rows="2" placeholder="Penjelasan singkat isi infografis..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-medium"></textarea>
                            </div>
                            <div class="md:col-span-2 flex justify-end">
                                <button type="submit" id="admInfoSubmitBtn" class="px-6 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow cursor-pointer">
                                    + Simpan Infografis ke Database
                                </button>
                            </div>
                        </form>
                        <div id="admProdukInfografisList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
                    </div>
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

            @include('partials.descan-lke')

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
            'galeri': '2. Berita & Dokumentasi Desa',
            'berita': '2. Berita & Dokumentasi Desa',
            'mikrolearning': '3. Microlearning (Pretest, Video & Materi)',
            'output': '4. Produk Desa (Publikasi, Tabel & Infografis)',
            'produk': '4. Produk Desa (Publikasi, Tabel & Infografis)',
            'lke': '5. Lembar Kerja Evaluasi (LKE) Desa Cantik',
            'users': '6. Manajemen Pengguna Desa',
            'desa': 'Supervisi 6 Desa Binaan',
            'podes': 'Verifikasi Data Monografi & PODES',
            'agen': 'Manajemen 24 Agen & Sertifikat',
            'video': 'Modul Video Microlearning BPS',
            'log': 'Catatan Supervisi Lapangan'
        };

        function switchDescanMasterTab(tabKey) {
            if (tabKey === 'berita') {
                tabKey = 'galeri';
            }
            if (tabKey === 'produk' || tabKey === 'publikasi' || tabKey === 'tabel' || tabKey === 'infografis') {
                const sub = ['publikasi', 'tabel', 'infografis'].includes(tabKey) ? tabKey : null;
                tabKey = 'output';
                if (sub && typeof selectAdminOutputSub === 'function') {
                    setTimeout(() => selectAdminOutputSub(sub), 0);
                }
            }
            if (tabKey === 'pretest' || tabKey === 'buku') {
                const sub = tabKey === 'pretest' ? 'pretest' : 'materi';
                tabKey = 'mikrolearning';
                if (!window.LOCKED_ADMIN_DESA && typeof switchBpsMikroSubTab === 'function') {
                    setTimeout(() => switchBpsMikroSubTab(sub), 0);
                }
            }
            const tabs = ['dashboard', 'profile', 'galeri', 'mikrolearning', 'output', 'lke', 'users', 'desa', 'podes', 'agen', 'video', 'log'];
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
            if (tabKey === 'lke' && window.lucide) {
                setTimeout(() => window.lucide.createIcons(), 30);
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
                embedId: "RXV4X0cOIA0",
                duration: "6 Menit"
            },
            {
                tag: "Materi Seri 3",
                title: "Tata Cara Pengisian Data PODES 2025",
                desc: "Panduan teknis pengisian 9 instrumen potensi desa, validasi silang data kependudukan dan ekonomi mikro.",
                embedId: "RXV4X0cOIA0",
                duration: "8 Menit"
            },
            {
                tag: "Materi Seri 4",
                title: "Praktik Pengolahan Data Excel & Visualisasi",
                desc: "Penggunaan rumus agregasi statistik, pembuatan pivot table, dan perancangan grafik infografis desa.",
                embedId: "RXV4X0cOIA0",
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
        window.IS_MASTER_BPS_ADMIN = @json($isMasterBpsAdmin ?? false);
        let activeAdminEditorDesa = window.LOCKED_ADMIN_DESA || 'kamisi';
        let activeAdminOutputSub = 'publikasi';
        let adminPublicContentCache = { global: {}, village: {} };

        function syncAdminOfficeMapsLink() {
            const lat = parseFloat(document.getElementById('admProfOfficeLat')?.value || '');
            const lng = parseFloat(document.getElementById('admProfOfficeLng')?.value || '');
            const link = document.getElementById('admProfOfficeMapsCheckLink');
            if (link && Number.isFinite(lat) && Number.isFinite(lng)) {
                link.href = `https://www.google.com/maps?q=${lat},${lng}`;
            }
        }

        let _adminMapsResolveTimer = null;

        function setAdminOfficeMapsStatus(msg, isError) {
            const st = document.getElementById('admProfOfficeMapsStatus');
            if (!st) return;
            st.textContent = msg || '';
            st.className = 'text-[11px] mt-1 ' + (isError ? 'text-rose-600 font-semibold' : 'text-emerald-700 font-semibold');
        }

        function clearAdminOfficeMapsInput() {
            const pasteEl = document.getElementById('admProfOfficeMapsPaste');
            const latEl = document.getElementById('admProfOfficeLat');
            const lngEl = document.getElementById('admProfOfficeLng');
            if (pasteEl) pasteEl.value = '';
            if (latEl) latEl.value = '';
            if (lngEl) lngEl.value = '';
            setAdminOfficeMapsStatus('Titik lokasi kustom dihapus (akan memakai titik default desa).', false);
        }

        async function parseAdminOfficeMapsInput(raw) {
            const text = String(raw || '').trim();
            if (!text) {
                setAdminOfficeMapsStatus('', false);
                return;
            }
            const applyCoords = (lat, lng, note) => {
                const latEl = document.getElementById('admProfOfficeLat');
                const lngEl = document.getElementById('admProfOfficeLng');
                if (latEl) latEl.value = Number(lat).toFixed(6);
                if (lngEl) lngEl.value = Number(lng).toFixed(6);
                syncAdminOfficeMapsLink();
                setAdminOfficeMapsStatus(note || `✓ Koordinat terbaca: ${Number(lat).toFixed(6)}, ${Number(lng).toFixed(6)}`, false);
            };

            // 1. Google Maps !3dLAT!4dLNG (exact pin)
            const exactPin = text.match(/!3d(-?\d{1,2}\.\d+)!4d(-?\d{1,3}\.\d+)/);
            if (exactPin) {
                applyCoords(exactPin[1], exactPin[2]);
                return;
            }
            // 2. Decimal coordinates: @lat,lng or q=lat,lng or plain "lat, lng"
            const decMatch = text.match(/(-?\d{1,2}\.\d+)\s*,\s*(-?\d{1,3}\.\d+)/);
            if (decMatch) {
                applyCoords(decMatch[1], decMatch[2]);
                return;
            }
            // 3. DMS coordinates: e.g. 3°24'39.6"S 121°00'10.8"E
            const dmsRegex = /(\d{1,3})°\s*(\d{1,2})['′]\s*(\d{1,2}(?:\.\d+)?)["″]?\s*([NSns])\s*,?\s*(\d{1,3})°\s*(\d{1,2})['′]\s*(\d{1,2}(?:\.\d+)?)["″]?\s*([EWew])/;
            const dmsMatch = text.match(dmsRegex);
            if (dmsMatch) {
                let lat = parseFloat(dmsMatch[1]) + parseFloat(dmsMatch[2]) / 60 + parseFloat(dmsMatch[3]) / 3600;
                if (dmsMatch[4].toUpperCase() === 'S') lat = -lat;
                let lng = parseFloat(dmsMatch[5]) + parseFloat(dmsMatch[6]) / 60 + parseFloat(dmsMatch[7]) / 3600;
                if (dmsMatch[8].toUpperCase() === 'W') lng = -lng;
                applyCoords(lat, lng);
                return;
            }
            // 4. Short URL (maps.app.goo.gl / goo.gl/maps / google.com/maps)
            if (/^https?:\/\/(maps\.app\.goo\.gl|goo\.gl\/maps|(?:www\.|maps\.)?google\.(?:com|co\.id)\/maps)/i.test(text)) {
                setAdminOfficeMapsStatus('⏳ Mengambil koordinat dari tautan Google Maps...', false);
                clearTimeout(_adminMapsResolveTimer);
                _adminMapsResolveTimer = setTimeout(async () => {
                    try {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                        const res = await fetch('/admin/descan/resolve-maps-url', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf
                            },
                            body: JSON.stringify({ url: text })
                        });
                        const data = await res.json();
                        if (res.ok && data.success && Number.isFinite(Number(data.lat)) && Number.isFinite(Number(data.lng))) {
                            applyCoords(data.lat, data.lng);
                        } else {
                            setAdminOfficeMapsStatus(data.message || 'Koordinat tidak ditemukan pada tautan ini.', true);
                        }
                    } catch (e) {
                        setAdminOfficeMapsStatus('Gagal mengurai tautan Google Maps.', true);
                    }
                }, 250);
            }
        }

        const DESCAN_VILLAGE_META = {
            kamisi: { desa: 'KAMISI', kecamatan: 'KODEOHA', label: 'Desa Kamisi' },
            koroha: { desa: 'KOROHA', kecamatan: 'KODEOHA', label: 'Desa Koroha' },
            malamala: { desa: 'MALA-MALA', kecamatan: 'KODEOHA', label: 'Kelurahan Mala-Mala' },
            lapolu: { desa: 'LAPOLU', kecamatan: 'TIWU', label: 'Desa Lapolu' },
            tanggeawo: { desa: 'TANGGEAWO', kecamatan: 'TIWU', label: 'Desa Tanggeawo' },
            mattirobulu: { desa: 'MATTIRO BULU', kecamatan: 'TIWU', label: 'Desa Mattiro Bulu' }
        };

        const DEFAULT_OUTPUT_TEMPLATES = {
            monografi: { title: 'Monografi Desa', url: '/data/output/monografi___DESA___2026.pdf', desc: 'Buku komprehensif monografi statistik sektoral desa.' },
            statistik: { title: 'Publikasi Statistik & Indikator Makro', url: '/data/output/statistik___DESA___2026.pdf', desc: 'Publikasi analisis indikator makro pembangunan desa.' },
            leaflet: { title: 'Leaflet Infografis Tematik', url: '/data/output/leaflet___DESA___2026.pdf', desc: 'Brosur infografis visual lipat tiga format cetak HD.' }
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

                    setVal('admProfHeroPortalLabel', v.hero_portal_label || 'Portal Resmi Profil & Satu Data Desa Cantik 2026');
                    setVal('admProfHeroBadgeLabel', v.hero_badge_label || 'Pembinaan BPS');
                    setVal('admProfHeroBadgeValue', v.hero_badge_value || '4 Agen Statistik • Modul Lengkap');

                    setVal('admProfAboutTagline', v.about_tagline || 'Tentang Desa Binaan');
                    setVal('admProfAboutHeading', v.about_heading || ('Mengenal Lebih Dekat ' + (v.title || 'Desa Binaan')));
                    setVal('admProfAboutStatus', v.about_status || st.status || 'Mandiri');
                    setVal('admProfAboutImg', v.about_image || v.hero_image || `/images/desa/${activeAdminEditorDesa}.jpg`);
                    const aboutPrev = document.getElementById('admProfAboutImgPreview');
                    if (aboutPrev) aboutPrev.src = v.about_image || v.hero_image || `/images/desa/${activeAdminEditorDesa}.jpg`;
                    setVal('admProfAboutDesc', v.about_desc || v.intro || '');
                    setVal('admProfBupatiName', v.bupati_name || '');
                    setVal('admProfBupatiPhoto', v.bupati_photo || '');
                    const bupatiPrev = document.getElementById('admProfBupatiPhotoPreview');
                    if (bupatiPrev) bupatiPrev.src = v.bupati_photo || '/images/desa/kamisi.jpg';
                    setVal('admProfWabupName', v.wabup_name || '');
                    setVal('admProfWabupPhoto', v.wabup_photo || '');
                    const wabupPrev = document.getElementById('admProfWabupPhotoPreview');
                    if (wabupPrev) wabupPrev.src = v.wabup_photo || '/images/desa/kamisi.jpg';
                    setVal('admProfKadesName', v.kades_name || '');
                    setVal('admProfKadesPhoto', v.kades_photo || '');
                    const kadesPrev = document.getElementById('admProfKadesPhotoPreview');
                    if (kadesPrev) kadesPrev.src = v.kades_photo || '/images/desa/kamisi.jpg';
                    const latVal = v.office_lat ?? v.map?.lat ?? -3.411;
                    const lngVal = v.office_lng ?? v.map?.lng ?? 121.003;
                    setVal('admProfOfficeLat', latVal);
                    setVal('admProfOfficeLng', lngVal);
                    setVal('admProfOfficeMapsPaste', '');
                    if (typeof syncAdminOfficeMapsLink === 'function') syncAdminOfficeMapsLink();

                    setVal('admProfPembinaanTagline', v.pembinaan_tagline || 'Tahapan Program');
                    setVal('admProfPembinaanHeading', v.pembinaan_heading || 'Alur Pembinaan & Satu Data Desa');
                    setVal('admProfPembinaanSubtext', v.pembinaan_subtext || 'Klik salah satu tahapan untuk membuka modul pembinaan melalui portal atau sidebar menu.');

                    const umkmDescs = Array.isArray(v.umkm_descs) ? v.umkm_descs : [];
                    setVal('admProfUmkmDesc0', umkmDescs[0] || 'Produk perkebunan, pertanian, dan hasil kelautan bernilai ekonomi tinggi yang dikelola masyarakat.');
                    setVal('admProfUmkmDesc1', umkmDescs[1] || 'Usaha pengolahan pangan, hasil perkebunan, serta kerajinan kreatif rumah tangga warga desa.');
                    setVal('admProfUmkmDesc2', umkmDescs[2] || 'Penguatan pemasaran produk lokal serta kemudahan layanan usaha desa yang terintegrasi.');

                    setVal('admProfGenderMale', v.gender_male ?? '');
                    setVal('admProfGenderFemale', v.gender_female ?? '');

                    setVal('admProfCtaTagline', v.cta_tagline || 'Satu Data Desa Cantik');
                    setVal('admProfCtaTitle', v.cta_title || 'Siap Mengakses Monografi & Output Statistik Desa?');
                    setVal('admProfCtaDesc', v.cta_desc || 'Unduh dokumen monografi, tabel statistik sektoral, publikasi makro, dan buku pedoman desa binaan.');
                    setVal('admProfCtaImg', v.cta_image || v.hero_image || `/images/desa/${activeAdminEditorDesa}.jpg`);
                    const ctaPrev = document.getElementById('admProfCtaImgPreview');
                    if (ctaPrev) ctaPrev.src = v.cta_image || v.hero_image || `/images/desa/${activeAdminEditorDesa}.jpg`;

                    setVal('admProfFooterAddress', v.footer_address || `Kantor ${v.title || 'Desa'}, Kecamatan ${v.kecamatan || 'Kodeoha'}, Kabupaten Kolaka Utara, Sulawesi Tenggara.`);

                    adminPembinaanStepsState = Array.isArray(v.pembinaan_steps) && v.pembinaan_steps.length ? v.pembinaan_steps.slice(0, 4) : DESCAN_DEFAULT_PEMBINAAN_STEPS.map(x => ({ ...x }));
                    renderAdminPembinaanStepsEditor();

                    adminJobsChartState = Array.isArray(v.jobs_chart) && v.jobs_chart.length ? v.jobs_chart.map(x => ({ ...x })) : DESCAN_DEFAULT_JOBS_CHART.map(x => ({ ...x }));
                    renderAdminJobsChartEditor();

                    adminEduChartState = Array.isArray(v.education_chart) && v.education_chart.length ? v.education_chart.map(x => ({ ...x })) : DESCAN_DEFAULT_EDU_CHART.map(x => ({ ...x }));
                    renderAdminEduChartEditor();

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

                    // Prefill Keunggulan Utama Desa (min 2, max 4) from current output
                    adminKeunggulanState = Array.isArray(v.keunggulan) && v.keunggulan.length
                        ? v.keunggulan.slice(0, 4).map(item => ({ ...item }))
                        : [];
                    renderAdminKeunggulanEditor();
                }
                if (contRes.ok) {
                    const cJson = await contRes.json();
                    adminPublicContentCache = { global: cJson.global || {}, village: cJson.village || {} };
                    window.dispatchEvent(new CustomEvent('descan-lke-sync', {
                        detail: {
                            desaKey: activeAdminEditorDesa,
                            isMasterBps: !window.LOCKED_ADMIN_DESA,
                            lkeData: adminPublicContentCache.village?.lke || null
                        }
                    }));
                    adminLearningProgressCache = cJson.learning_progress || {};
                    adminAllLearningProgressCache = cJson.all_learning_progress || {};
                    renderAdminGaleriList();
                    const outSwitchEl = document.getElementById('admOutputDesaSwitch');
                    if (outSwitchEl) outSwitchEl.value = activeAdminOutputScope === '__global__' ? '__global__' : activeAdminEditorDesa;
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
                if (targetInputId === 'admInfoImgUrl') {
                    if (document.getElementById('admInfoFileUrl')?.value) {
                        alert('Anda sudah mengunggah File PDF. Hapus File PDF terlebih dahulu jika ingin mengganti dengan Gambar.');
                        return;
                    }
                }
                const targetEl = document.getElementById(targetInputId);
                if (targetEl) targetEl.value = data.url;
                const prevEl = document.getElementById(previewImgId);
                if (prevEl) prevEl.src = data.url;
                if (targetInputId === 'admInfoImgUrl') {
                    updateAdminProdukFileLabel('admInfoImgStatus', data.url, file.name, 'Belum ada gambar dipilih');
                    syncInfografisUploadMutualExclusion();
                }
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
            let url = String(rawUrl || '').trim();
            if (!url) return null;

            // Extract src attribute if admin pasted a full <iframe> embed snippet
            if (url.startsWith('<')) {
                const iframeSrcMatch = url.match(/src=["']([^"']+)["']/i);
                if (iframeSrcMatch && iframeSrcMatch[1]) {
                    url = iframeSrcMatch[1].trim();
                }
            }

            // Direct MP4 / WebM / Ogg or local /videos/ file (strip media time-range #t= fragments so full video plays)
            if (/\.(mp4|webm|ogg|mov)(\?.*)?(#.*)?$/i.test(url) || url.startsWith('/videos/')) {
                return { type: 'video', src: url.replace(/#t=[^#]*$/i, '') };
            }

            // YouTube (watch, youtu.be, shorts, live, embed, youtube-nocookie)
            const ytMatch = url.match(/(?:(?:youtube(?:-nocookie)?\.com)\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/);
            if (ytMatch && ytMatch[1]) {
                const originParam = (window.location && /^https?:\/\//i.test(window.location.origin))
                    ? `&origin=${encodeURIComponent(window.location.origin)}`
                    : '';
                return {
                    type: 'iframe',
                    src: `https://www.youtube.com/embed/${ytMatch[1]}?rel=0&playsinline=1&enablejsapi=1${originParam}`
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
                const vidEl = box.querySelector('video');
                if (vidEl && containerId === 'desaVideoPlayerBox') {
                    vidEl.addEventListener('ended', () => {
                        if (typeof activeDesaLearningVideoIdx === 'number' && activeDesaLearningVideoIdx >= 0) {
                            markDesaVideoItemCompleted(activeDesaLearningVideoIdx);
                        }
                    });
                }
                return;
            }
            let finalSrc = parsed.src;
            if (autoplay && finalSrc.includes('youtube.com/embed/') && !finalSrc.includes('autoplay=')) {
                finalSrc += (finalSrc.includes('?') ? '&' : '?') + 'autoplay=1';
            }
            const safeTitle = String(titleLabel || 'Pemutar Video DESCAN').replace(/"/g, '&quot;');
            box.innerHTML = `<iframe src="${finalSrc}" title="${safeTitle}" referrerpolicy="strict-origin-when-cross-origin" class="w-full h-full border-0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>`;
            const frameEl = box.querySelector('iframe');
            if (frameEl && containerId === 'desaVideoPlayerBox' && finalSrc.includes('youtube.com/embed/')) {
                frameEl.addEventListener('load', () => {
                    try {
                        frameEl.contentWindow?.postMessage(JSON.stringify({ event: 'listening' }), '*');
                    } catch (_) {}
                });
            }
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

        const DESCAN_ICON_OPTIONS = [
            { value: 'bi-tree-fill', label: 'Pohon / Kebun' },
            { value: 'bi-laptop', label: 'Laptop / Digital' },
            { value: 'bi-people-fill', label: 'Masyarakat / Sosial' },
            { value: 'bi-award-fill', label: 'Penghargaan / Prestasi' },
            { value: 'bi-stars', label: 'Bintang / Unggulan' },
            { value: 'bi-shop', label: 'Toko / UMKM' },
            { value: 'bi-water', label: 'Pantai / Bahari' },
            { value: 'bi-graph-up-arrow', label: 'Grafik / Ekonomi' },
            { value: 'bi-building-check', label: 'Gedung / Layanan' },
            { value: 'bi-patch-check-fill', label: 'Centang / Terverifikasi' },
            { value: 'bi-geo-alt-fill', label: 'Lokasi / Peta' },
            { value: 'bi-bar-chart-steps', label: 'Statistik Sektoral' },
            { value: 'bi-mortarboard-fill', label: 'Pendidikan / Pembinaan' }
        ];

        const DESCAN_DEFAULT_PEMBINAAN_STEPS = [
            { title: 'Pre-test Agen', desc: 'Pemetaan pemahaman awal aparatur dan agen statistik desa.' },
            { title: 'Video Mikrolearning', desc: 'Pembelajaran materi statistik sektoral & pengisian PODES.' },
            { title: 'Post-test & Sertifikat', desc: 'Evaluasi kelulusan agen statistik desa binaan BPS.' },
            { title: 'Publikasi & Output', desc: 'Akses monografi desa, tabel sektoral, BRS, dan leaflet resmi.' }
        ];
        const DESCAN_DEFAULT_JOBS_CHART = [
            { name: 'Pertanian & Kebun', pct: 42 },
            { name: 'Perikanan / Nelayan', pct: 24 },
            { name: 'UMKM & Dagang', pct: 18 },
            { name: 'Jasa & Aparatur', pct: 10 },
            { name: 'Lainnya', pct: 6 }
        ];
        const DESCAN_DEFAULT_EDU_CHART = [
            { label: 'Tidak Sekolah', val: 18 },
            { label: 'SD / Sederajat', val: 45 },
            { label: 'SMP / Sederajat', val: 62 },
            { label: 'SMA / Sederajat', val: 54 },
            { label: 'Perguruan Tinggi', val: 28 }
        ];

        let adminPembinaanStepsState = DESCAN_DEFAULT_PEMBINAAN_STEPS.map(x => ({ ...x }));
        let adminJobsChartState = DESCAN_DEFAULT_JOBS_CHART.map(x => ({ ...x }));
        let adminEduChartState = DESCAN_DEFAULT_EDU_CHART.map(x => ({ ...x }));

        function buildDescanIconSelectHtml(selectedIcon, idAttr, onInputAttr = '') {
            const opts = DESCAN_ICON_OPTIONS.map(opt => `<option value="${opt.value}" ${opt.value === selectedIcon ? 'selected' : ''}>${opt.label}</option>`).join('');
            return `<select id="${idAttr}" ${onInputAttr} class="w-full px-2 py-1.5 rounded-lg border border-slate-300 bg-white text-[11px] font-semibold">${opts}</select>`;
        }

        function renderAdminPembinaanStepsEditor() {
            const cont = document.getElementById('admProfPembinaanStepsContainer');
            if (!cont) return;
            cont.innerHTML = adminPembinaanStepsState.slice(0, 4).map((st, idx) => `
                <div class="p-3 rounded-xl bg-white border border-slate-200 space-y-2">
                    <div class="text-[10px] font-bold text-[#1A75BB] uppercase">Tahap 0${idx + 1}</div>
                    <input type="text" id="admPembinaanTitle${idx}" value="${escapeDescanHtml(st.title || '')}" oninput="adminPembinaanStepsState[${idx}].title = this.value" placeholder="Judul Tahap" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-bold">
                    <textarea id="admPembinaanDesc${idx}" rows="2" oninput="adminPembinaanStepsState[${idx}].desc = this.value" placeholder="Deskripsi singkat tahap..." class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-[11px]">${escapeDescanHtml(st.desc || '')}</textarea>
                </div>
            `).join('');
        }

        function renderAdminJobsChartEditor() {
            const cont = document.getElementById('admProfJobsChartContainer');
            if (!cont) return;
            cont.innerHTML = adminJobsChartState.map((j, idx) => `
                <div class="grid grid-cols-3 gap-2">
                    <input type="text" value="${escapeDescanHtml(j.name || '')}" oninput="adminJobsChartState[${idx}].name = this.value" placeholder="Jenis Pekerjaan" class="col-span-2 px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-[11px] font-semibold">
                    <input type="number" value="${Number(j.pct ?? 0)}" oninput="adminJobsChartState[${idx}].pct = Number(this.value || 0)" placeholder="%" class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-[11px] font-bold">
                </div>
            `).join('');
        }

        function renderAdminEduChartEditor() {
            const cont = document.getElementById('admProfEduChartContainer');
            if (!cont) return;
            cont.innerHTML = adminEduChartState.map((ed, idx) => `
                <div class="grid grid-cols-3 gap-2">
                    <input type="text" value="${escapeDescanHtml(ed.label || '')}" oninput="adminEduChartState[${idx}].label = this.value" placeholder="Jenjang" class="col-span-2 px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-[11px] font-semibold">
                    <input type="number" value="${Number(ed.val ?? 0)}" oninput="adminEduChartState[${idx}].val = Number(this.value || 0)" placeholder="Jumlah" class="px-2.5 py-1.5 rounded-lg border border-slate-300 bg-white text-[11px] font-bold">
                </div>
            `).join('');
        }

        let adminKeunggulanState = [];

        function syncAdminKeunggulanFromDom() {
            adminKeunggulanState = adminKeunggulanState.map((item, idx) => {
                const tagEl = document.getElementById('admKeungTag' + idx);
                if (!tagEl) return item;
                return {
                    ...item,
                    icon: document.getElementById('admKeungIcon' + idx)?.value || item.icon || 'bi-stars',
                    tag: tagEl.value || '',
                    title: document.getElementById('admKeungTitle' + idx)?.value || '',
                    desc: document.getElementById('admKeungDesc' + idx)?.value || ''
                };
            });
        }

        function addAdminKeunggulanItem() {
            syncAdminKeunggulanFromDom();
            if (adminKeunggulanState.length >= 4) {
                alert('Maksimal hanya dapat menambahkan 4 keunggulan utama desa.');
                return;
            }
            const defaultIcons = ['bi-tree-fill', 'bi-laptop', 'bi-people-fill', 'bi-award-fill'];
            adminKeunggulanState.push({
                icon: defaultIcons[adminKeunggulanState.length] || 'bi-stars',
                tag: '',
                title: '',
                desc: ''
            });
            renderAdminKeunggulanEditor();
        }

        function removeAdminKeunggulanItem(idx) {
            syncAdminKeunggulanFromDom();
            if (adminKeunggulanState.length <= 2) {
                alert('Minimal harus memiliki 2 keunggulan utama desa.');
                return;
            }
            adminKeunggulanState.splice(idx, 1);
            renderAdminKeunggulanEditor();
        }

        function renderAdminKeunggulanEditor() {
            const keungCont = document.getElementById('admProfKeunggulanContainer');
            if (!keungCont) return;
            adminKeunggulanState = adminKeunggulanState.slice(0, 4);
            const total = adminKeunggulanState.length;

            const headingEl = document.getElementById('admProfKeunggulanHeading');
            if (headingEl) {
                headingEl.textContent = `Section 2B: Keunggulan Utama Desa (${total}/4)`;
            }
            const addBtn = document.getElementById('btnAddAdminKeunggulan');
            if (addBtn) {
                addBtn.disabled = total >= 4;
                addBtn.title = total >= 4 ? 'Maksimal 4 keunggulan utama desa' : 'Tambah keunggulan baru (maksimal 4)';
            }

            const canDelete = total > 2;
            keungCont.innerHTML = adminKeunggulanState.map((k, idx) => `
                <div class="p-3.5 rounded-xl bg-white border border-slate-200 space-y-2">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[10px] font-bold text-[#1A75BB] uppercase">Keunggulan #${idx + 1}</span>
                        <button type="button" onclick="removeAdminKeunggulanItem(${idx})" ${canDelete ? '' : 'disabled'} title="${canDelete ? 'Hapus keunggulan ini' : 'Minimal harus ada 2 keunggulan'}" class="px-2 py-0.5 rounded-md ${canDelete ? 'bg-rose-50 hover:bg-rose-100 text-rose-700 border-rose-200 cursor-pointer' : 'bg-slate-100 text-slate-400 border-slate-200 cursor-not-allowed'} border text-[10px] font-bold">
                            Hapus
                        </button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-2">
                        ${buildDescanIconSelectHtml(k.icon || 'bi-stars', `admKeungIcon${idx}`)}
                        <input type="text" id="admKeungTag${idx}" value="${(k.tag || '').replace(/"/g, '&quot;')}" placeholder="Tag" class="px-2.5 py-1.5 rounded-lg border border-slate-300 text-[11px] font-bold">
                        <input type="text" id="admKeungTitle${idx}" value="${(k.title || '').replace(/"/g, '&quot;')}" placeholder="Judul Keunggulan" class="sm:col-span-2 px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs font-bold">
                    </div>
                    <textarea id="admKeungDesc${idx}" rows="2" placeholder="Deskripsi singkat keunggulan desa..." class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-[11px]">${k.desc || ''}</textarea>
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
            syncAdminKeunggulanFromDom();
            const keunggulan = adminKeunggulanState.slice(0, 4).map((item, idx) => {
                const defaultIcons = ['bi-tree-fill', 'bi-laptop', 'bi-people-fill', 'bi-award-fill'];
                return {
                    icon: (item.icon || '').trim() || defaultIcons[idx] || 'bi-stars',
                    tag: (item.tag || '').trim(),
                    title: (item.title || '').trim(),
                    desc: (item.desc || '').trim(),
                };
            }).filter(item => item.tag !== '' || item.title !== '' || item.desc !== '');
            const luasNum = String(document.getElementById('admProfLuas').value || '').replace(/\s*km(?:\^?2|²)\s*$/i, '').trim();
            const genderMaleVal = document.getElementById('admProfGenderMale')?.value.trim();
            const genderFemaleVal = document.getElementById('admProfGenderFemale')?.value.trim();
            return {
                title: document.getElementById('admProfTitle').value.trim(),
                kecamatan: document.getElementById('admProfKec').value.trim(),
                hero_image: document.getElementById('admProfHeroImg').value.trim(),
                intro: document.getElementById('admProfIntro').value.trim(),
                about_tagline: document.getElementById('admProfAboutTagline')?.value.trim() || '',
                about_heading: document.getElementById('admProfAboutHeading')?.value.trim() || '',
                about_status: document.getElementById('admProfAboutStatus')?.value.trim() || '',
                about_image: document.getElementById('admProfAboutImg')?.value.trim() || '',
                about_desc: document.getElementById('admProfAboutDesc')?.value.trim() || '',
                bupati_name: document.getElementById('admProfBupatiName')?.value.trim() || '',
                bupati_photo: document.getElementById('admProfBupatiPhoto')?.value.trim() || '',
                wabup_name: document.getElementById('admProfWabupName')?.value.trim() || '',
                wabup_photo: document.getElementById('admProfWabupPhoto')?.value.trim() || '',
                kades_name: document.getElementById('admProfKadesName')?.value.trim() || '',
                kades_photo: document.getElementById('admProfKadesPhoto')?.value.trim() || '',
                office_lat: parseFloat(document.getElementById('admProfOfficeLat')?.value || '') || null,
                office_lng: parseFloat(document.getElementById('admProfOfficeLng')?.value || '') || null,
                pembinaan_tagline: document.getElementById('admProfPembinaanTagline')?.value.trim() || '',
                pembinaan_heading: document.getElementById('admProfPembinaanHeading')?.value.trim() || '',
                pembinaan_subtext: document.getElementById('admProfPembinaanSubtext')?.value.trim() || '',
                pembinaan_steps: adminPembinaanStepsState.slice(0, 4).map(st => ({
                    title: (st.title || '').trim(),
                    desc: (st.desc || '').trim()
                })),
                umkm_descs: [0, 1, 2].map(idx => document.getElementById('admProfUmkmDesc' + idx)?.value.trim() || ''),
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
                gender_male: genderMaleVal !== '' ? parseInt(genderMaleVal, 10) : null,
                gender_female: genderFemaleVal !== '' ? parseInt(genderFemaleVal, 10) : null,
                jobs_chart: adminJobsChartState.filter(j => (j.name || '').trim() !== '').map(j => ({ name: j.name.trim(), pct: Number(j.pct || 0) })),
                education_chart: adminEduChartState.filter(ed => (ed.label || '').trim() !== '').map(ed => ({ label: ed.label.trim(), val: Number(ed.val || 0) })),
                has_tourism: effectiveHasTourism,
                featured_places: featuredPlaces,
                keunggulan: keunggulan,
                cta_tagline: document.getElementById('admProfCtaTagline')?.value.trim() || '',
                cta_title: document.getElementById('admProfCtaTitle')?.value.trim() || '',
                cta_desc: document.getElementById('admProfCtaDesc')?.value.trim() || '',
                cta_image: document.getElementById('admProfCtaImg')?.value.trim() || '',
                footer_address: document.getElementById('admProfFooterAddress')?.value.trim() || '',
                video_title: document.getElementById('admProfVideoTitle')?.value.trim() || '',
                video_url: document.getElementById('admProfVideoUrl')?.value.trim() || '',
            };
        }

        async function saveAdminProfileForm(e) {
            e.preventDefault();
            const payload = collectAdminProfileFormPayload();
            if (!Array.isArray(payload.keunggulan) || payload.keunggulan.length < 2) {
                alert('Minimal harus mengisi 2 keunggulan utama desa.');
                return;
            }
            if (payload.keunggulan.length > 4) {
                alert('Maksimal hanya dapat menambahkan 4 keunggulan utama desa.');
                return;
            }
            await postAdminPublicContent('profile', payload);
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
                        <img src="${item.img || '/images/desa/kamisi.jpg'}" class="w-24 h-20 rounded-xl object-contain shrink-0 bg-slate-50 border border-slate-200 p-0.5">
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

        const PORTAL_GALERI_SUBTITLES = {
            pembinaan: 'Pembinaan BPS',
            potensi: 'Potensi & Kakao',
            bahari: 'Pesona Bahari & Alam',
            pelayanan: 'Pelayanan Desa'
        };
        let portalGaleriItemsCache = [];
        let activePortalGaleriSub = 'all';

        function selectPortalGaleriSubjudul(subKey) {
            activePortalGaleriSub = subKey || 'all';
            ['all', 'pembinaan', 'potensi', 'bahari', 'pelayanan'].forEach(k => {
                const btn = document.getElementById('portalGalTabBtn-' + k);
                if (!btn) return;
                btn.className = k === activePortalGaleriSub
                    ? 'portal-gal-sub-btn px-3.5 py-2 rounded-xl font-bold bg-[#1A75BB] text-white cursor-pointer'
                    : 'portal-gal-sub-btn px-3.5 py-2 rounded-xl font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer';
            });

            if (activePortalGaleriSub !== 'all') {
                const catSel = document.getElementById('portalGalCat');
                if (catSel) catSel.value = activePortalGaleriSub;
                onPortalGalCatSelectChanged(activePortalGaleriSub);
            }
            renderPortalDescanGaleriGrid();
        }

        function onPortalGalCatSelectChanged(catVal) {
            const labelEl = document.getElementById('portalGalFormModeLabel');
            const editId = document.getElementById('portalGalEditId')?.value || '';
            if (labelEl && !editId) {
                labelEl.textContent = `Upload Foto Baru ke Sub Judul: ${PORTAL_GALERI_SUBTITLES[catVal] || catVal}`;
            }
        }

        function previewPortalGaleriUploadFile(input) {
            const file = input?.files?.[0];
            const label = document.getElementById('portalGalFileNameLabel');
            const prev = document.getElementById('portalGalImgPreview');
            if (!file) {
                if (label) label.textContent = 'Belum ada file dipilih';
                return;
            }
            if (label) label.textContent = file.name;
            const reader = new FileReader();
            reader.onload = (ev) => {
                if (prev && ev.target?.result) {
                    prev.src = ev.target.result;
                }
            };
            reader.readAsDataURL(file);
        }

        async function loadPortalDescanGaleriItems() {
            try {
                const res = await fetch('/api/descan/galeri', { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
                if (!res.ok) return;
                const data = await res.json();
                portalGaleriItemsCache = Array.isArray(data.items) ? data.items : [];
                renderPortalDescanGaleriGrid();
            } catch (e) {}
        }

        function renderPortalDescanGaleriGrid() {
            const grid = document.getElementById('portalGaleriGrid');
            if (!grid) return;

            const allCount = document.getElementById('portalGalCountAll');
            if (allCount) allCount.textContent = String(portalGaleriItemsCache.length);
            ['pembinaan', 'potensi', 'bahari', 'pelayanan'].forEach(k => {
                const el = document.getElementById('portalGalCount-' + k);
                if (el) el.textContent = String(portalGaleriItemsCache.filter(it => it.cat === k).length);
            });

            const filtered = activePortalGaleriSub === 'all'
                ? portalGaleriItemsCache
                : portalGaleriItemsCache.filter(it => it.cat === activePortalGaleriSub);

            if (!filtered.length) {
                grid.innerHTML = '<div class="col-span-full p-5 rounded-2xl bg-[#F1F6FA] border border-dashed border-[#BFDBFE] text-center text-slate-500">Belum ada foto di sub judul ini. Silakan upload foto menggunakan form di atas.</div>';
                return;
            }

            grid.innerHTML = filtered.map(item => {
                const subLabel = PORTAL_GALERI_SUBTITLES[item.cat] || item.cat;
                const lockedSlug = window.LOCKED_ADMIN_DESA || '';
                const canMutate = !lockedSlug || (item.desa_key && item.desa_key === lockedSlug);
                const safeId = escapeDescanHtml(item.id || '');
                return `
                    <div class="rounded-2xl border border-[#BFDBFE] bg-white overflow-hidden flex flex-col justify-between shadow-2xs">
                        <div>
                            <div class="relative h-44 bg-slate-50 flex items-center justify-center p-1.5">
                                <img src="${escapeDescanHtml(item.img || '/images/desa-cantik-hero.jpg')}" alt="${escapeDescanHtml(item.title || '')}" class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg">
                                <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-[#156EB6]/90 text-white text-[10px] font-bold">${escapeDescanHtml(item.desa || '')}</span>
                                <span class="absolute top-2.5 right-2.5 px-2.5 py-0.5 rounded-full bg-white/95 text-[#156EB6] text-[10px] font-extrabold border border-[#BFDBFE]">${escapeDescanHtml(subLabel)}</span>
                            </div>
                            <div class="p-3.5 space-y-1">
                                <h5 class="font-bold text-slate-900 line-clamp-1">${escapeDescanHtml(item.title || '')}</h5>
                                <p class="text-[11px] text-slate-500 line-clamp-2">${escapeDescanHtml(item.desc || '')}</p>
                            </div>
                        </div>
                        <div class="px-3.5 py-2.5 border-t border-slate-100 flex items-center justify-between gap-2 bg-[#FAFCFF]">
                            <span class="text-[10px] font-bold text-slate-400 truncate">${escapeDescanHtml(item.badge || subLabel)}</span>
                            ${canMutate
                                ? `<div class="flex items-center gap-1.5 shrink-0">
                                        <button type="button" onclick="editPortalDescanGaleriItem('${safeId}')" class="px-2.5 py-1 rounded-lg bg-[#EFF6FF] hover:bg-[#DBEAFE] text-[#1A75BB] font-bold cursor-pointer">Edit</button>
                                        <button type="button" onclick="deletePortalDescanGaleriItem('${safeId}')" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold cursor-pointer">Hapus</button>
                                   </div>`
                                : '<span class="text-[10px] text-slate-400 font-semibold">Milik Wilayah Lain</span>'
                            }
                        </div>
                    </div>
                `;
            }).join('');
        }

        function editPortalDescanGaleriItem(uid) {
            const item = portalGaleriItemsCache.find(it => String(it.id) === String(uid));
            if (!item) return;
            document.getElementById('portalGalEditId').value = item.id || '';
            document.getElementById('portalGalCat').value = item.cat || 'pembinaan';
            const desaEl = document.getElementById('portalGalDesa');
            if (desaEl && !window.LOCKED_ADMIN_DESA && item.desa) {
                desaEl.value = item.desa;
            }
            document.getElementById('portalGalTitle').value = item.title || '';
            document.getElementById('portalGalBadge').value = item.badge || '';
            document.getElementById('portalGalImgUrl').value = item.img || '';
            document.getElementById('portalGalDesc').value = item.desc || '';
            document.getElementById('portalGalImgPreview').src = item.img || '/images/desa-cantik-hero.jpg';
            document.getElementById('portalGalFormModeLabel').textContent = `Edit Foto: ${item.title}`;
            document.getElementById('portalGalCancelEditBtn').classList.remove('hidden');
            document.getElementById('portalGalSubmitBtn').innerHTML = '<i class="bi bi-check2-circle"></i><span>Simpan Perubahan ke Database</span>';
            document.getElementById('portalGalTitle').focus();
        }

        function resetPortalDescanGaleriForm() {
            document.getElementById('portalGalEditId').value = '';
            document.getElementById('portalGalTitle').value = '';
            document.getElementById('portalGalBadge').value = '';
            document.getElementById('portalGalImgUrl').value = '';
            document.getElementById('portalGalDesc').value = '';
            const fileInp = document.getElementById('portalGalImgFile');
            if (fileInp) fileInp.value = '';
            document.getElementById('portalGalFileNameLabel').textContent = 'Belum ada file dipilih';
            document.getElementById('portalGalImgPreview').src = `/images/desa/${window.LOCKED_ADMIN_DESA || 'kamisi'}.jpg`;
            document.getElementById('portalGalCancelEditBtn').classList.add('hidden');
            document.getElementById('portalGalSubmitBtn').innerHTML = '<i class="bi bi-database-add"></i><span>Upload &amp; Simpan ke Database</span>';
            onPortalGalCatSelectChanged(document.getElementById('portalGalCat')?.value || 'pembinaan');
        }

        async function savePortalDescanGaleriForm(e) {
            e.preventDefault();
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const formData = new FormData();
            const editId = document.getElementById('portalGalEditId')?.value.trim() || '';
            if (editId) formData.append('id', editId);
            formData.append('cat', document.getElementById('portalGalCat').value);
            formData.append('desa', document.getElementById('portalGalDesa').value);
            const desaKeyVal = window.LOCKED_ADMIN_DESA || document.getElementById('portalGalDesaKey')?.value || '';
            if (desaKeyVal) formData.append('desa_key', desaKeyVal);
            formData.append('title', document.getElementById('portalGalTitle').value.trim());
            formData.append('badge', document.getElementById('portalGalBadge').value.trim());
            formData.append('desc', document.getElementById('portalGalDesc').value.trim());
            formData.append('img', document.getElementById('portalGalImgUrl').value.trim());

            const fileInput = document.getElementById('portalGalImgFile');
            if (fileInput?.files?.[0]) {
                formData.append('img_file', fileInput.files[0]);
            }

            try {
                const res = await fetch('/api/descan/galeri/save', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: formData
                });
                if (handleDescanUnauthenticatedResponse(res)) return;
                const json = await res.json();
                if (!res.ok || !json.success) {
                    const firstErr = json.errors ? Object.values(json.errors)[0]?.[0] : null;
                    alert(firstErr || json.message || 'Gagal menyimpan foto galeri.');
                    return;
                }
                portalGaleriItemsCache = Array.isArray(json.items) ? json.items : portalGaleriItemsCache;
                resetPortalDescanGaleriForm();
                renderPortalDescanGaleriGrid();
                alert('✓ ' + (json.message || 'Foto galeri berhasil disimpan ke database!'));
            } catch (err) {
                alert('Terjadi kesalahan koneksi saat menyimpan foto galeri.');
            }
        }

        async function deletePortalDescanGaleriItem(uid) {
            if (!confirm('Hapus foto ini dari galeri database?')) return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch(`/api/descan/galeri/${encodeURIComponent(uid)}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    }
                });
                if (handleDescanUnauthenticatedResponse(res)) return;
                const json = await res.json();
                if (!res.ok || !json.success) {
                    alert(json.message || 'Gagal menghapus foto.');
                    return;
                }
                portalGaleriItemsCache = Array.isArray(json.items) ? json.items : [];
                renderPortalDescanGaleriGrid();
                alert('✓ ' + (json.message || 'Foto dihapus dari database!'));
            } catch (err) {
                alert('Terjadi kesalahan koneksi saat menghapus foto.');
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

        let adminBinaanCache = [];
        let activeAdminBinaanYear = 'all';

        async function loadAdminBinaanVillages() {
            try {
                const res = await fetch('/api/descan/binaan', { headers: { 'Accept': 'application/json' }, cache: 'no-store' });
                if (!res.ok) return;
                const data = await res.json();
                adminBinaanCache = Array.isArray(data.items) ? data.items : [];
                renderAdminBinaanManager();
            } catch (e) {}
        }

        function setAdminBinaanYear(yearKey) {
            activeAdminBinaanYear = yearKey;
            renderAdminBinaanManager();
        }

        function renderAdminBinaanManager() {
            const tabs = document.getElementById('adminBinaanYearTabs');
            const list = document.getElementById('adminBinaanList');
            if (!tabs || !list) return;

            const years = Array.from(new Set(adminBinaanCache.map(v => String(v.year || 2026)))).sort((a, b) => Number(b) - Number(a));
            const yearItems = [{ key: 'all', label: `Semua (${adminBinaanCache.length})` }, ...years.map(y => ({
                key: y,
                label: `${y} (${adminBinaanCache.filter(v => String(v.year || 2026) === y).length})`
            }))];

            tabs.innerHTML = yearItems.map(it => {
                const act = String(activeAdminBinaanYear) === String(it.key);
                return `<button type="button" onclick="setAdminBinaanYear('${it.key}')" class="px-3 py-1 rounded-full text-xs font-bold transition cursor-pointer ${act ? 'bg-[#1A75BB] text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:border-[#93C5FD]'}">${it.label}</button>`;
            }).join('');

            const filtered = activeAdminBinaanYear === 'all'
                ? adminBinaanCache
                : adminBinaanCache.filter(v => String(v.year || 2026) === String(activeAdminBinaanYear));

            if (!filtered.length) {
                list.innerHTML = '<div class="col-span-full p-5 rounded-2xl bg-white border border-dashed border-slate-300 text-center text-xs text-slate-500">Belum ada desa binaan pada tahun ini.</div>';
                return;
            }

            list.innerHTML = filtered.map(item => `
                <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-col justify-between gap-3 shadow-2xs">
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-0.5 rounded-full bg-[#1A75BB] text-white text-[10.5px] font-extrabold">Tahun ${escapeDescanHtml(String(item.year || 2026))}</span>
                            <span class="text-[11px] font-bold text-slate-500">${escapeDescanHtml(item.kec || '')}</span>
                        </div>
                        <h4 class="text-sm font-black text-slate-900">${escapeDescanHtml(item.name || '')}</h4>
                        <p class="text-[11px] text-slate-500 line-clamp-2">${escapeDescanHtml(item.desc || '')}</p>
                        <div class="text-[11px] text-[#1A75BB] font-semibold truncate">${escapeDescanHtml(item.url || '')}</div>
                        ${item.secondary_url ? `<div class="text-[11px] text-emerald-700 font-semibold truncate">${escapeDescanHtml(item.secondary_url)}</div>` : ''}
                    </div>
                    <div class="flex items-center gap-2 pt-2 border-t border-slate-100">
                        <button type="button" onclick="editAdminBinaanItem('${escapeDescanHtml(item.id || '')}')" class="flex-1 py-1.5 px-3 rounded-xl bg-slate-100 hover:bg-[#EFF6FF] text-[#125488] text-xs font-bold transition cursor-pointer">Edit</button>
                        <button type="button" onclick="deleteAdminBinaanItem('${escapeDescanHtml(item.id || '')}')" class="py-1.5 px-3 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition cursor-pointer">Hapus</button>
                    </div>
                </div>
            `).join('');
        }

        function resetAdminBinaanForm() {
            document.getElementById('adminBinaanId').value = '';
            document.getElementById('adminBinaanYear').value = '2026';
            document.getElementById('adminBinaanName').value = '';
            document.getElementById('adminBinaanKec').value = '';
            document.getElementById('adminBinaanPillar').value = '';
            document.getElementById('adminBinaanUrl').value = '';
            document.getElementById('adminBinaanSecondaryUrl').value = '';
            document.getElementById('adminBinaanPhoto').value = '';
            document.getElementById('adminBinaanDesc').value = '';
            document.getElementById('adminBinaanFormTitle').textContent = 'Tambah / Edit Desa Binaan';
        }

        function editAdminBinaanItem(id) {
            const item = adminBinaanCache.find(x => x.id === id);
            if (!item) return;
            document.getElementById('adminBinaanId').value = item.id || '';
            document.getElementById('adminBinaanYear').value = item.year || 2026;
            document.getElementById('adminBinaanName').value = item.name || '';
            document.getElementById('adminBinaanKec').value = item.kec || '';
            document.getElementById('adminBinaanPillar').value = item.pillar || '';
            document.getElementById('adminBinaanUrl').value = item.url || '';
            document.getElementById('adminBinaanSecondaryUrl').value = item.secondary_url || '';
            document.getElementById('adminBinaanPhoto').value = item.photo || '';
            document.getElementById('adminBinaanDesc').value = item.desc || '';
            document.getElementById('adminBinaanFormTitle').textContent = 'Mengedit: ' + (item.name || '');
            document.getElementById('adminBinaanName').focus();
        }

        async function submitAdminBinaanForm(e) {
            e.preventDefault();
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const payload = {
                id: document.getElementById('adminBinaanId').value.trim(),
                year: Number(document.getElementById('adminBinaanYear').value || 2026),
                name: document.getElementById('adminBinaanName').value.trim(),
                kec: document.getElementById('adminBinaanKec').value.trim(),
                pillar: document.getElementById('adminBinaanPillar').value.trim(),
                url: document.getElementById('adminBinaanUrl').value.trim(),
                secondary_url: document.getElementById('adminBinaanSecondaryUrl').value.trim(),
                photo: document.getElementById('adminBinaanPhoto').value.trim(),
                desc: document.getElementById('adminBinaanDesc').value.trim(),
            };
            try {
                const res = await fetch('/api/descan/binaan/save', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify(payload),
                });
                if (handleDescanUnauthenticatedResponse(res)) return;
                const json = await res.json();
                if (!res.ok || !json.success) {
                    alert(json.message || 'Gagal menyimpan desa binaan.');
                    return;
                }
                adminBinaanCache = Array.isArray(json.items) ? json.items : [];
                renderAdminBinaanManager();
                resetAdminBinaanForm();
                alert('✓ ' + (json.message || 'Desa binaan berhasil disimpan!'));
            } catch (err) {
                alert('Terjadi kesalahan koneksi saat menyimpan.');
            }
        }

        async function deleteAdminBinaanItem(id) {
            if (!confirm('Hapus desa binaan ini dari daftar tahunan?')) return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch(`/api/descan/binaan/${encodeURIComponent(id)}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                });
                if (handleDescanUnauthenticatedResponse(res)) return;
                const json = await res.json();
                if (!res.ok || !json.success) {
                    alert(json.message || 'Gagal menghapus desa binaan.');
                    return;
                }
                adminBinaanCache = Array.isArray(json.items) ? json.items : [];
                renderAdminBinaanManager();
                alert('✓ ' + (json.message || 'Desa binaan dihapus.'));
            } catch (err) {
                alert('Terjadi kesalahan koneksi saat menghapus.');
            }
        }

        document.addEventListener('DOMContentLoaded', loadAdminBinaanVillages);
        let bpsMikroState = {
            pretest_title: 'Evaluasi Pretest Kompetensi Agen Statistik Desa Cantik 2026',
            passing_grade: 70,
            pretest_desc: '',
            pretest_questions: [],
            tests: [],
            videos: [],
            materials: []
        };
        let activeBpsTestIndex = 0;
        let activeDesaTestId = null;

        function escapeDescanHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function ensureBpsTestsInitialized() {
            if (!Array.isArray(bpsMikroState.tests) || !bpsMikroState.tests.length) {
                bpsMikroState.tests = [{
                    id: 'test_1',
                    title: bpsMikroState.pretest_title || 'Evaluasi Pretest Kompetensi Agen Statistik Desa Cantik 2026',
                    category: 'Pretest',
                    passing_grade: Number(bpsMikroState.passing_grade ?? 70),
                    desc: bpsMikroState.pretest_desc || 'Kerjakan soal Pretest pilihan ganda terlebih dahulu untuk membuka akses ke Video Materi dan Materi Pembelajaran.',
                    questions: Array.isArray(bpsMikroState.pretest_questions) ? bpsMikroState.pretest_questions : []
                }];
            }
            if (activeBpsTestIndex < 0 || activeBpsTestIndex >= bpsMikroState.tests.length) {
                activeBpsTestIndex = 0;
            }
            return bpsMikroState.tests[activeBpsTestIndex];
        }

        function hydrateUnifiedMikrolearningUI() {
            const mod = (adminPublicContentCache.global && adminPublicContentCache.global.mikrolearning_module) || {};
            const legacyTitle = mod.pretest_title || 'Evaluasi Pretest Kompetensi Agen Statistik Desa Cantik 2026';
            const legacyPassing = Number(mod.passing_grade ?? 70);
            const legacyDesc = mod.pretest_desc || 'Kerjakan soal Pretest pilihan ganda terlebih dahulu untuk membuka akses ke Video Materi dan Materi Pembelajaran.';
            const legacyQuestions = Array.isArray(mod.pretest_questions) ? JSON.parse(JSON.stringify(mod.pretest_questions)) : [];
            const testsList = (Array.isArray(mod.tests) && mod.tests.length)
                ? JSON.parse(JSON.stringify(mod.tests))
                : [{
                    id: 'test_1',
                    title: legacyTitle,
                    category: 'Pretest',
                    passing_grade: legacyPassing,
                    desc: legacyDesc,
                    questions: legacyQuestions
                }];

            bpsMikroState = {
                pretest_title: testsList[0].title || legacyTitle,
                passing_grade: Number(testsList[0].passing_grade ?? legacyPassing),
                pretest_desc: testsList[0].desc || legacyDesc,
                pretest_questions: Array.isArray(testsList[0].questions) ? testsList[0].questions : legacyQuestions,
                tests: testsList,
                videos: Array.isArray(mod.videos) ? JSON.parse(JSON.stringify(mod.videos)) : [],
                materials: Array.isArray(mod.materials) ? JSON.parse(JSON.stringify(mod.materials)) : []
            };

            if (window.IS_MASTER_BPS_ADMIN) {
                renderBpsActiveTestEditor();
                renderBpsVideosList();
                renderBpsMaterialsList();
                renderBpsLearningProgressTable();
            } else if (window.LOCKED_ADMIN_DESA) {
                renderDesaUnifiedLearningWorkspace();
            }
        }

        function switchBpsActiveTest(idx) {
            syncActiveBpsTestMeta();
            activeBpsTestIndex = idx;
            renderBpsActiveTestEditor();
        }

        function syncActiveBpsTestMeta() {
            const activeTest = ensureBpsTestsInitialized();
            const tEl = document.getElementById('admPreTitle');
            const cEl = document.getElementById('admPreCategory');
            const pEl = document.getElementById('admPrePassing');
            const dEl = document.getElementById('admPreDesc');
            if (tEl) activeTest.title = tEl.value.trim();
            if (cEl) activeTest.category = cEl.value.trim() || 'Evaluasi';
            if (pEl) activeTest.passing_grade = parseInt(pEl.value || '70', 10);
            if (dEl) activeTest.desc = dEl.value.trim();

            if (activeBpsTestIndex === 0) {
                bpsMikroState.pretest_title = activeTest.title;
                bpsMikroState.passing_grade = activeTest.passing_grade;
                bpsMikroState.pretest_desc = activeTest.desc;
                bpsMikroState.pretest_questions = activeTest.questions;
            }
        }

        function renderBpsActiveTestEditor() {
            const activeTest = ensureBpsTestsInitialized();
            const bar = document.getElementById('bpsTestsSelectorBar');
            if (bar) {
                bar.innerHTML = bpsMikroState.tests.map((t, idx) => `
                    <button type="button" onclick="switchBpsActiveTest(${idx})" class="px-3 py-1.5 rounded-xl text-xs font-bold cursor-pointer transition ${idx === activeBpsTestIndex ? 'bg-[#1A75BB] text-white shadow-2xs' : 'bg-white text-slate-700 border border-[#BFDBFE] hover:bg-[#EFF6FF]'}">
                        Test #${idx + 1}: ${escapeDescanHtml(t.category || t.title || 'Test')} (${(t.questions || []).length} Soal)
                    </button>
                `).join('');
            }
            const removeBtn = document.getElementById('btnRemoveActiveMikroTest');
            if (removeBtn) {
                removeBtn.classList.toggle('hidden', bpsMikroState.tests.length <= 1);
            }

            const tEl = document.getElementById('admPreTitle');
            const cEl = document.getElementById('admPreCategory');
            const pEl = document.getElementById('admPrePassing');
            const dEl = document.getElementById('admPreDesc');
            if (tEl) tEl.value = activeTest.title || '';
            if (cEl) cEl.value = activeTest.category || (activeBpsTestIndex === 0 ? 'Pretest' : 'Post-test');
            if (pEl) pEl.value = Number(activeTest.passing_grade ?? 70);
            if (dEl) dEl.value = activeTest.desc || '';

            renderBpsQuestionsList();
        }

        function addBpsMikroTest() {
            syncActiveBpsTestMeta();
            const nextNum = bpsMikroState.tests.length + 1;
            bpsMikroState.tests.push({
                id: 'test_' + nextNum + '_' + Date.now(),
                title: `Evaluasi Test #${nextNum} Kompetensi Agen Statistik`,
                category: nextNum === 2 ? 'Post-test' : `Test #${nextNum}`,
                passing_grade: 75,
                desc: 'Kerjakan soal pilihan ganda ini untuk mengukur peningkatan pemahaman Anda.',
                questions: [{
                    id: 'q' + Date.now() + '_1',
                    question: '',
                    options: { A: '', B: '', C: '', D: '' },
                    correct: 'A',
                    explanation: ''
                }]
            });
            activeBpsTestIndex = bpsMikroState.tests.length - 1;
            renderBpsActiveTestEditor();
        }

        function removeBpsMikroTest() {
            if (bpsMikroState.tests.length <= 1) {
                alert('Minimal harus terdapat 1 test di dalam Microlearning.');
                return;
            }
            if (!confirm('Hapus test ini beserta seluruh soalnya? Jangan lupa klik Simpan Semua Pengaturan Microlearning.')) {
                return;
            }
            bpsMikroState.tests.splice(activeBpsTestIndex, 1);
            activeBpsTestIndex = Math.max(0, activeBpsTestIndex - 1);
            renderBpsActiveTestEditor();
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
            const activeTest = ensureBpsTestsInitialized();
            const qList = Array.isArray(activeTest.questions) ? activeTest.questions : [];
            if (!qList.length) {
                container.innerHTML = '<div class="p-4 rounded-2xl border border-dashed border-slate-300 text-center text-slate-400">Belum ada soal pada test ini. Klik <strong>Tambah Soal Pilihan Ganda</strong> di atas.</div>';
                return;
            }
            container.innerHTML = qList.map((q, idx) => {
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
                            <textarea rows="2" oninput="bpsMikroState.tests[${activeBpsTestIndex}].questions[${idx}].question = this.value" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">${escapeDescanHtml(q.question || '')}</textarea>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            ${['A', 'B', 'C', 'D'].map(letter => `
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Pilihan ${letter}</label>
                                    <input type="text" value="${escapeDescanHtml(opts[letter] || '')}" oninput="bpsMikroState.tests[${activeBpsTestIndex}].questions[${idx}].options = bpsMikroState.tests[${activeBpsTestIndex}].questions[${idx}].options || {}; bpsMikroState.tests[${activeBpsTestIndex}].questions[${idx}].options['${letter}'] = this.value" class="w-full px-3 py-1.5 rounded-xl border border-slate-300 bg-white">
                                </div>
                            `).join('')}
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Kunci Jawaban Benar</label>
                                <select onchange="bpsMikroState.tests[${activeBpsTestIndex}].questions[${idx}].correct = this.value" class="w-full px-3 py-1.5 rounded-xl border border-slate-300 bg-white font-bold text-emerald-700">
                                    ${['A', 'B', 'C', 'D'].map(letter => `<option value="${letter}" ${corr === letter ? 'selected' : ''}>Pilihan ${letter}</option>`).join('')}
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block font-bold text-slate-700 mb-1">Pembahasan Singkat (Opsional)</label>
                                <input type="text" value="${escapeDescanHtml(q.explanation || '')}" oninput="bpsMikroState.tests[${activeBpsTestIndex}].questions[${idx}].explanation = this.value" class="w-full px-3 py-1.5 rounded-xl border border-slate-300 bg-white" placeholder="Penjelasan jawaban benar untuk admin desa...">
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function addBpsPretestQuestion() {
            const activeTest = ensureBpsTestsInitialized();
            activeTest.questions = Array.isArray(activeTest.questions) ? activeTest.questions : [];
            const nextNum = activeTest.questions.length + 1;
            activeTest.questions.push({
                id: 'q' + Date.now() + '_' + nextNum,
                question: '',
                options: { A: '', B: '', C: '', D: '' },
                correct: 'A',
                explanation: ''
            });
            renderBpsActiveTestEditor();
        }

        function removeBpsPretestQuestion(idx) {
            const activeTest = ensureBpsTestsInitialized();
            if (Array.isArray(activeTest.questions)) {
                activeTest.questions.splice(idx, 1);
            }
            renderBpsActiveTestEditor();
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
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                        <div>
                            <label class="block font-bold mb-1">Judul Video</label>
                            <input type="text" value="${escapeDescanHtml(v.title || '')}" oninput="bpsMikroState.videos[${idx}].title = this.value" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div>
                            <label class="block font-bold mb-1">URL / Embed Video (YouTube/MP4)</label>
                            <input type="text" value="${escapeDescanHtml(v.url || '')}" oninput="bpsMikroState.videos[${idx}].url = this.value" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                            <p class="text-[10px] text-slate-500 mt-1">Diputar langsung di halaman. Untuk YouTube, pastikan video mengizinkan penyematan (embed).</p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block font-bold mb-1">Ringkasan Video</label>
                            <input type="text" value="${escapeDescanHtml(v.summary || '')}" oninput="bpsMikroState.videos[${idx}].summary = this.value" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function addBpsMikroVideo() {
            bpsMikroState.videos.push({ title: '', url: '', duration: '', summary: '' });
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
                                <input type="text" id="admMatUrl_${idx}" value="${escapeDescanHtml(m.file_url || '')}" oninput="bpsMikroState.materials[${idx}].file_url = this.value" class="flex-1 min-w-[200px] px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono" placeholder="Tautan atau nama file materi...">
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
            syncActiveBpsTestMeta();
            const firstTest = ensureBpsTestsInitialized();
            bpsMikroState.pretest_title = firstTest.title;
            bpsMikroState.passing_grade = firstTest.passing_grade;
            bpsMikroState.pretest_desc = firstTest.desc;
            bpsMikroState.pretest_questions = firstTest.questions;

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
            const testsList = ensureBpsTestsInitialized() ? (bpsMikroState.tests || []) : [];
            tbody.innerHTML = villages.map(v => {
                const p = adminAllLearningProgressCache[v.key] || {};
                const preDone = Boolean(p.pretest_completed_at);
                const vidDone = Boolean(p.video_completed_at);
                const matDone = Boolean(p.materi_completed_at);
                const testResults = p.test_results || {};
                let preBadge = '';
                if (testsList.length > 1) {
                    const chips = testsList.map((t, idx) => {
                        const tr = testResults[t.id] || (idx === 0 && preDone ? { score: p.pretest_score, passed: p.pretest_passed, completed_at: p.pretest_completed_at } : null);
                        if (tr && tr.completed_at) {
                            return `<span class="inline-block px-2 py-0.5 rounded-full ${tr.passed ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200'} border font-bold text-[10px] mr-1 mb-0.5">${escapeDescanHtml(t.category || ('Test #' + (idx + 1)))}: ${tr.score}</span>`;
                        }
                        return `<span class="inline-block px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10px] mr-1 mb-0.5">${escapeDescanHtml(t.category || ('Test #' + (idx + 1)))}: Belum</span>`;
                    }).join('');
                    preBadge = `<div class="flex flex-wrap justify-center">${chips}</div>`;
                } else {
                    preBadge = preDone
                        ? `<span class="px-2.5 py-1 rounded-full ${p.pretest_passed ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-800 border-amber-200'} border font-bold">Skor ${p.pretest_score}/100</span>`
                        : '<span class="text-slate-400">Belum Mengerjakan</span>';
                }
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

        function switchDesaActiveTest(testId) {
            activeDesaTestId = testId;
            renderDesaUnifiedLearningWorkspace();
        }

        function renderDesaUnifiedLearningWorkspace() {
            const p = adminLearningProgressCache || {};
            const preDone = Boolean(p.pretest_completed_at || p.unlocked_video);
            const vidDone = Boolean(p.video_completed_at || p.unlocked_materi);
            const matDone = Boolean(p.materi_completed_at);
            const testResults = p.test_results || {};
            const testsList = (Array.isArray(bpsMikroState.tests) && bpsMikroState.tests.length)
                ? bpsMikroState.tests
                : [{
                    id: 'test_1',
                    title: bpsMikroState.pretest_title,
                    category: 'Pretest',
                    passing_grade: bpsMikroState.passing_grade,
                    desc: bpsMikroState.pretest_desc,
                    questions: bpsMikroState.pretest_questions || []
                }];

            if (!activeDesaTestId || !testsList.some(t => t.id === activeDesaTestId)) {
                activeDesaTestId = testsList[0].id;
            }
            const activeTestIdx = Math.max(0, testsList.findIndex(t => t.id === activeDesaTestId));
            const activeTest = testsList[activeTestIdx];
            const isFirstTest = activeTestIdx === 0;
            const activeTestResult = testResults[activeTest.id] || (isFirstTest && p.pretest_completed_at ? {
                test_id: activeTest.id,
                score: p.pretest_score,
                correct: p.pretest_correct,
                total: p.pretest_total,
                passed: p.pretest_passed,
                answers: p.pretest_answers || {},
                review: p.pretest_review || [],
                completed_at: p.pretest_completed_at
            } : null);

            const testsSelectorBar = document.getElementById('desaTestsSelectorBar');
            if (testsSelectorBar) {
                if (testsList.length > 1) {
                    testsSelectorBar.classList.remove('hidden');
                    testsSelectorBar.innerHTML = testsList.map((t, idx) => {
                        const res = testResults[t.id] || (idx === 0 && p.pretest_completed_at ? { score: p.pretest_score, completed_at: p.pretest_completed_at } : null);
                        const isSelected = t.id === activeTest.id;
                        const doneTag = res && res.completed_at ? ` • ✓ ${res.score ?? 0}` : ' • Belum';
                        return `<button type="button" onclick="switchDesaActiveTest('${escapeDescanHtml(t.id)}')" class="px-3.5 py-2 rounded-xl text-xs font-bold cursor-pointer transition ${isSelected ? 'bg-[#1A75BB] text-white shadow-xs' : 'bg-white text-slate-700 border border-[#BFDBFE] hover:bg-[#EFF6FF]'}">
                            ${idx + 1}. ${escapeDescanHtml(t.category || t.title || ('Test #' + (idx + 1)))}${doneTag}
                        </button>`;
                    }).join('');
                } else {
                    testsSelectorBar.classList.add('hidden');
                    testsSelectorBar.innerHTML = '';
                }
            }

            const overallEl = document.getElementById('desaMikroOverallBadge');
            if (overallEl) {
                if (matDone) {
                    overallEl.className = 'px-3.5 py-1.5 rounded-full bg-emerald-600 text-white font-extrabold text-xs';
                    overallEl.textContent = '✓ Selesai 100% (Test, Video & Materi)';
                } else if (vidDone) {
                    overallEl.className = 'px-3.5 py-1.5 rounded-full bg-blue-50 text-blue-800 border border-blue-200 font-extrabold text-xs';
                    overallEl.textContent = 'Tahap 3: Pelajari Materi Pembelajaran';
                } else if (preDone) {
                    overallEl.className = 'px-3.5 py-1.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-extrabold text-xs';
                    overallEl.textContent = 'Tahap 2: Tonton Video Materi';
                } else {
                    overallEl.className = 'px-3.5 py-1.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 font-extrabold text-xs';
                    overallEl.textContent = 'Tahap 1: Kerjakan Test';
                }
            }

            const catEl = document.getElementById('desaPretestCategoryBadge');
            const titleEl = document.getElementById('desaPretestHeaderTitle');
            const descEl = document.getElementById('desaPretestHeaderDesc');
            const passEl = document.getElementById('desaPretestPassingBadge');
            if (catEl) catEl.textContent = `${activeTest.category || 'Test'} (#${activeTestIdx + 1} dari ${testsList.length})`;
            if (titleEl) titleEl.textContent = activeTest.title || 'Evaluasi Test';
            if (descEl) descEl.textContent = activeTest.desc || '';
            if (passEl) passEl.textContent = `Nilai Minimal: ${activeTest.passing_grade ?? 70}`;

            // Render active Test MCQs (lock answers permanently once that specific test is submitted)
            const pretestLocked = Boolean(activeTestResult && activeTestResult.completed_at);
            const reviewById = {};
            if (activeTestResult && Array.isArray(activeTestResult.review)) {
                activeTestResult.review.forEach(item => {
                    if (item && item.id) reviewById[item.id] = item;
                });
            }

            const qContainer = document.getElementById('desaPretestQuestionsContainer');
            const prevAnswers = (activeTestResult && activeTestResult.answers) ? activeTestResult.answers : {};
            const activeQuestions = Array.isArray(activeTest.questions) ? activeTest.questions : [];
            if (qContainer) {
                if (!activeQuestions.length) {
                    qContainer.innerHTML = '<div class="p-4 rounded-2xl border bg-slate-50 text-slate-500">Master Admin BPS belum menambahkan soal pada test ini.</div>';
                } else {
                    qContainer.innerHTML = activeQuestions.map((q, idx) => {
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

            // Show previous result if active test is already submitted
            const resCard = document.getElementById('desaPretestResultCard');
            if (resCard) {
                if (activeTestResult && activeTestResult.completed_at) {
                    resCard.classList.remove('hidden');
                    const passed = Boolean(activeTestResult.passed);
                    resCard.className = passed
                        ? 'p-4 rounded-2xl border bg-emerald-50 border-emerald-200 text-emerald-950 space-y-2'
                        : 'p-4 rounded-2xl border bg-amber-50 border-amber-200 text-amber-950 space-y-2';
                    const nextTest = testsList[activeTestIdx + 1] || null;
                    const nextTestDone = nextTest && Boolean((testResults[nextTest.id] || {}).completed_at);
                    const nextActionBtn = (nextTest && !nextTestDone)
                        ? `<button type="button" onclick="switchDesaActiveTest('${escapeDescanHtml(nextTest.id)}')" class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer">
                                Lanjut ke ${escapeDescanHtml(nextTest.category || ('Test #' + (activeTestIdx + 2)))} &rarr;
                           </button>`
                        : `<button type="button" onclick="switchDesaLearningStep('video')" class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer">
                                Lanjut ke Video Materi &rarr;
                           </button>`;
                    resCard.innerHTML = `
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div class="text-[10px] font-black uppercase tracking-wider">Hasil ${escapeDescanHtml(activeTest.category || activeTest.title || 'Test')} Anda</div>
                                <div class="text-base font-black">Skor: ${activeTestResult.score ?? 0} / 100 (${activeTestResult.correct ?? 0} dari ${activeTestResult.total ?? 0} benar)</div>
                            </div>
                            ${nextActionBtn}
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
            const watchedVideos = Array.isArray(p.watched_videos) ? p.watched_videos.map(Number) : [];
            const totalVideos = bpsMikroState.videos.length;
            const watchedCount = totalVideos > 0
                ? bpsMikroState.videos.filter((_, i) => watchedVideos.includes(i)).length
                : 0;
            const vidProgBadge = document.getElementById('desaVideoProgressBadge');
            const vidProgHint = document.getElementById('desaVideoProgressHint');
            const btnCompVid = document.getElementById('btnCompleteDesaVideo');
            if (vidProgBadge) {
                vidProgBadge.textContent = vidDone
                    ? `✓ Semua Video Selesai (${watchedCount} / ${totalVideos}) — Langkah 3 Terbuka`
                    : `Progres Menonton Video: ${watchedCount} / ${totalVideos} video selesai`;
            }
            if (vidProgHint) {
                vidProgHint.textContent = vidDone
                    ? 'Langkah 3: Materi Pembelajaran sudah terbuka! Anda dapat langsung membukanya sekarang.'
                    : 'Tonton tiap video hingga selesai agar otomatis tercatat, atau klik tombol konfirmasi di samping untuk membuka Langkah 3.';
            }
            if (btnCompVid) {
                btnCompVid.innerHTML = vidDone
                    ? '<i class="bi bi-arrow-right-circle-fill"></i><span>Buka Langkah 3: Materi Pembelajaran &rarr;</span>'
                    : '<i class="bi bi-check2-circle"></i><span>Tandai Sudah Menonton &amp; Lanjut ke Materi &rarr;</span>';
            }
            if (vidLocked && vidArea) {
                vidLocked.classList.toggle('hidden', preDone);
                vidArea.classList.toggle('hidden', !preDone);
            }
            if (vidList) {
                vidList.innerHTML = bpsMikroState.videos.map((v, idx) => {
                    const isWatched = watchedVideos.includes(idx) || vidDone;
                    return `
                    <div class="p-4 rounded-2xl bg-[#F1F6FA] border ${isWatched ? 'border-emerald-300' : 'border-[#BFDBFE]'} flex flex-col justify-between gap-3">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="px-2 py-0.5 rounded-full bg-white text-[#1A75BB] border border-[#BFDBFE] font-bold text-[10px]">Video #${idx + 1}</span>
                                ${isWatched
                                    ? '<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold"><i class="bi bi-check-circle-fill me-1"></i>Selesai Ditonton</span>'
                                    : '<span class="text-[10px] font-bold text-emerald-700"><i class="bi bi-play-circle me-1"></i>Tonton Penuh</span>'}
                            </div>
                            <h5 class="font-extrabold text-slate-900 text-xs">${escapeDescanHtml(v.title || '')}</h5>
                            ${v.summary ? `<p class="text-[11px] text-slate-600 mt-1">${escapeDescanHtml(v.summary)}</p>` : ''}
                        </div>
                        <button type="button" onclick="playDesaLearningVideo(${idx})" class="w-full py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center justify-center gap-1.5">
                            <i class="bi bi-play-circle-fill"></i><span>${isWatched ? 'Tonton Ulang Video' : 'Tonton Video'}</span>
                        </button>
                    </div>
                `;
                }).join('');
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

        let activeDesaLearningVideoIdx = null;

        function playDesaLearningVideo(idx) {
            const v = bpsMikroState.videos[idx];
            if (!v) return;
            activeDesaLearningVideoIdx = idx;
            const label = document.getElementById('desaActiveVideoTitle');
            if (label) label.textContent = v.title || 'Pemutar Video Materi BPS';
            playDescanVideoUrl(v.url, 'desaVideoPlayerBox', v.title || 'Video Materi');
        }

        async function markDesaVideoItemCompleted(idx) {
            const p = adminLearningProgressCache || {};
            const watched = Array.isArray(p.watched_videos) ? p.watched_videos.map(Number) : [];
            if (watched.includes(Number(idx)) && (Boolean(p.video_completed_at) || Boolean(p.unlocked_materi))) {
                return;
            }
            await submitDesaLearningAction('video_watched', { item_index: Number(idx) }, true);
        }

        window.addEventListener('message', (event) => {
            if (!event || !event.origin || !/youtube(-nocookie)?\.com$/i.test(event.origin)) return;
            try {
                const data = typeof event.data === 'string' ? JSON.parse(event.data) : event.data;
                if (data && data.event === 'infoDelivery' && data.info && data.info.playerState === 0) {
                    if (typeof activeDesaLearningVideoIdx === 'number' && activeDesaLearningVideoIdx >= 0) {
                        markDesaVideoItemCompleted(activeDesaLearningVideoIdx);
                    }
                }
            } catch (_) {}
        });

        async function submitDesaPretestAnswers(e) {
            e.preventDefault();
            const testsList = (Array.isArray(bpsMikroState.tests) && bpsMikroState.tests.length)
                ? bpsMikroState.tests
                : [{ id: 'test_1', questions: bpsMikroState.pretest_questions || [] }];
            const activeTest = testsList.find(t => t.id === activeDesaTestId) || testsList[0];
            const testResults = (adminLearningProgressCache && adminLearningProgressCache.test_results) || {};
            const isFirst = activeTest.id === testsList[0].id;
            const alreadyDone = Boolean((testResults[activeTest.id] || {}).completed_at)
                || (isFirst && Boolean(adminLearningProgressCache && adminLearningProgressCache.pretest_completed_at));
            if (alreadyDone) {
                alert('Jawaban test ini sudah dikirim dan dikunci. Anda tidak dapat mengubah jawaban lagi.');
                return;
            }
            const answers = {};
            (activeTest.questions || []).forEach((q, idx) => {
                const qKey = q.id || ('q' + (idx + 1));
                const checked = document.querySelector(`input[name="desa_pre_q_${qKey}"]:checked`);
                if (checked) answers[qKey] = checked.value;
            });

            await submitDesaLearningAction('pretest', { test_id: activeTest.id, answers });
        }

        async function submitDesaVideoWatched() {
            const p = adminLearningProgressCache || {};
            if (Boolean(p.unlocked_materi) || Boolean(p.video_completed_at)) {
                switchDesaLearningStep('materi');
                return;
            }
            await submitDesaLearningAction('video_watched', {});
            switchDesaLearningStep('materi');
        }

        async function submitDesaMateriCompleted() {
            await submitDesaLearningAction('materi_completed', {});
        }

        async function submitDesaLearningAction(action, extraPayload, silent = false) {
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
                    if (!silent) {
                        alert(json.message || 'Gagal menyimpan progres belajar.');
                    }
                    return;
                }
                adminLearningProgressCache = json.learning_progress || {};
                if (json.module) {
                    adminPublicContentCache.global = adminPublicContentCache.global || {};
                    adminPublicContentCache.global.mikrolearning_module = json.module;
                }
                hydrateUnifiedMikrolearningUI();
                renderDescanMonitoringDashboard();
                if (!silent) {
                    alert(json.message || 'Progres berhasil disimpan!');
                }
            } catch (err) {
                alert('Terjadi kesalahan koneksi saat menyimpan progres.');
            }
        }

        let activeAdminOutputScope = window.IS_MASTER_BPS_ADMIN ? '__global__' : (window.LOCKED_ADMIN_DESA || 'kamisi');
        let adminDusunTableDraft = {
            columns: ['Dusun 1', 'Dusun 2', 'Dusun 3', 'Dusun 4'],
            rows: [
                { label: 'Nelayan', values: [0, 0, 0, 0] },
                { label: 'Petani', values: [0, 0, 0, 0] },
                { label: 'Pedagang', values: [0, 0, 0, 0] },
                { label: 'ASN', values: [0, 0, 0, 0] }
            ]
        };

        function onAdminOutputScopeChanged(val) {
            activeAdminOutputScope = val || '__global__';
            if (val && val !== '__global__' && val !== activeAdminEditorDesa) {
                loadAdminPublicContent(val);
                return;
            }
            const outBadge = document.getElementById('admOutputDesaBadge');
            if (outBadge) {
                outBadge.textContent = activeAdminOutputScope === '__global__'
                    ? 'Semua 6 Desa (Master Admin BPS)'
                    : ((DESCAN_VILLAGE_META[activeAdminEditorDesa]?.label) || activeAdminEditorDesa.toUpperCase());
            }
            renderAdminProdukLists();
        }

        function getActiveProdukSaveSection() {
            return (!window.LOCKED_ADMIN_DESA && activeAdminOutputScope === '__global__')
                ? 'output_global'
                : 'output';
        }

        function selectAdminOutputSub(subKey) {
            if (!['publikasi', 'tabel', 'infografis'].includes(subKey)) {
                subKey = 'publikasi';
            }
            activeAdminOutputSub = subKey;
            document.querySelectorAll('.out-sub-btn').forEach(btn => {
                if (btn.id === 'outSubBtn-' + subKey) {
                    btn.className = 'out-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#1A75BB] text-white cursor-pointer inline-flex items-center gap-1.5';
                } else {
                    btn.className = 'out-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer inline-flex items-center gap-1.5';
                }
            });
            ['publikasi', 'tabel', 'infografis'].forEach(panelKey => {
                const panelEl = document.getElementById('admProdukSubPanel-' + panelKey);
                if (panelEl) panelEl.classList.toggle('hidden', panelKey !== subKey);
            });
            renderAdminProdukLists();
            if (subKey === 'tabel') {
                renderAdminDusunBuilderMatrix();
            }
        }

        function getAdminOutputState() {
            const useGlobal = getActiveProdukSaveSection() === 'output_global';
            const raw = useGlobal
                ? ((adminPublicContentCache.global && adminPublicContentCache.global.output_global) ? { ...adminPublicContentCache.global.output_global } : {})
                : ((adminPublicContentCache.village && adminPublicContentCache.village.output) ? { ...adminPublicContentCache.village.output } : {});
            if (!Array.isArray(raw.publikasi_items)) raw.publikasi_items = [];
            if (!Array.isArray(raw.tabel_items)) raw.tabel_items = [];
            if (!Array.isArray(raw.infografis_items)) raw.infografis_items = [];
            if (!Array.isArray(raw.dusun_tables)) raw.dusun_tables = [];
            return raw;
        }

        async function uploadDescanProdukAsset(inputEl, targetUrlId) {
            const file = inputEl?.files?.[0];
            if (!file) return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const fd = new FormData();
            fd.append('produk_file', file);
            try {
                const res = await fetch('/api/descan/produk/upload-file', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: fd
                });
                if (handleDescanUnauthenticatedResponse(res)) return;
                const json = await res.json();
                if (!res.ok || !json.success) {
                    alert(json.message || 'Gagal mengunggah file produk.');
                    return;
                }
                if (targetUrlId === 'admInfoFileUrl' && document.getElementById('admInfoImgUrl')?.value) {
                    alert('Anda sudah mengunggah Gambar. Hapus Gambar terlebih dahulu jika ingin mengganti dengan File PDF.');
                    return;
                }
                const targetInput = document.getElementById(targetUrlId);
                if (targetInput && json.url) targetInput.value = json.url;
                if (targetUrlId === 'admPubFileUrl') {
                    updateAdminProdukFileLabel('admPubFileStatus', json.url, json.original_name || file.name, 'Belum ada file dipilih');
                } else if (targetUrlId === 'admInfoFileUrl') {
                    updateAdminProdukFileLabel('admInfoFileStatus', json.url, json.original_name || file.name, 'Belum ada file PDF dipilih');
                    syncInfografisUploadMutualExclusion();
                }
                alert('✓ File berhasil diunggah!');
            } catch (err) {
                alert('Koneksi terputus saat mengunggah file produk.');
            } finally {
                inputEl.value = '';
            }
        }

        function renderAdminProdukLists() {
            const state = getAdminOutputState();
            const isOperator = Boolean(window.LOCKED_ADMIN_DESA);
            renderAdminDusunTemplateStatus();

            const pubListEl = document.getElementById('admProdukPublikasiList');
            if (pubListEl) {
                pubListEl.innerHTML = state.publikasi_items.length
                    ? state.publikasi_items.map((item, idx) => {
                        const isBpsAuth = (item.uploaded_by_role || '') === 'admin_bps';
                        const canEdit = !isOperator || !isBpsAuth;
                        const authorBadge = escapeDescanHtml(item.author_label || (isBpsAuth ? 'Master Admin BPS' : 'Admin Desa'));
                        return `
                        <div class="p-3.5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] flex items-start justify-between gap-3">
                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="px-2 py-0.5 rounded-full ${isBpsAuth ? 'bg-[#156EB6] text-white' : 'bg-emerald-600 text-white'} text-[10px] font-bold">${authorBadge}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-white text-[#156EB6] border border-[#BFDBFE] text-[10px] font-bold">${escapeDescanHtml(item.category || 'Publikasi')} • ${escapeDescanHtml(item.year || '2026')}</span>
                                </div>
                                <div class="font-bold text-slate-900 truncate">${escapeDescanHtml(item.title || '')}</div>
                                ${item.summary ? `<p class="text-[11px] text-slate-500 line-clamp-2">${escapeDescanHtml(item.summary)}</p>` : ''}
                                ${item.file_url ? `
                                    <div class="flex flex-wrap items-center gap-3 pt-1">
                                        <a href="${escapeDescanHtml(item.file_url)}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-[#1A75BB] hover:underline"><i class="bi bi-eye"></i> Buka</a>
                                        <a href="${escapeDescanHtml(item.file_url)}" download class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 hover:underline"><i class="bi bi-download"></i> Download</a>
                                    </div>
                                ` : ''}
                            </div>
                            ${canEdit ? `
                                <div class="flex flex-col gap-1 shrink-0">
                                    <button type="button" onclick="editAdminProdukPublikasi(${idx})" class="px-2.5 py-1 rounded-lg bg-white hover:bg-[#EFF6FF] text-[#1A75BB] border border-[#BFDBFE] font-bold cursor-pointer">Edit</button>
                                    <button type="button" onclick="deleteAdminProdukItem('publikasi_items', ${idx})" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold cursor-pointer">Hapus</button>
                                </div>
                            ` : '<span class="text-[10px] text-slate-400 font-semibold shrink-0">Milik BPS</span>'}
                        </div>
                    `;
                    }).join('')
                    : '<div class="col-span-full p-4 rounded-2xl border border-dashed border-slate-300 text-center text-slate-400">Belum ada publikasi ditambahkan pada cakupan ini.</div>';
            }

            const dusunListEl = document.getElementById('admProdukDusunTablesList');
            if (dusunListEl) {
                dusunListEl.innerHTML = state.dusun_tables.length
                    ? state.dusun_tables.map((tbl, idx) => {
                        const isBpsAuth = (tbl.uploaded_by_role || '') === 'admin_bps';
                        const canEdit = !isOperator || !isBpsAuth;
                        const authorBadge = escapeDescanHtml(tbl.author_label || (isBpsAuth ? 'Master Admin BPS' : 'Admin Desa'));
                        const colCnt = Array.isArray(tbl.dusun_columns) ? tbl.dusun_columns.length : 0;
                        const rowCnt = Array.isArray(tbl.rows) ? tbl.rows.length : 0;
                        const grandTot = (Array.isArray(tbl.rows) ? tbl.rows : []).reduce((acc, r) => acc + (Array.isArray(r.values) ? r.values.reduce((s, v) => s + Number(v || 0), 0) : 0), 0);
                        return `
                        <div class="p-3.5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] flex items-start justify-between gap-3">
                            <div class="min-w-0 space-y-1">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="px-2 py-0.5 rounded-full ${isBpsAuth ? 'bg-[#156EB6] text-white' : 'bg-emerald-600 text-white'} text-[10px] font-bold">${authorBadge}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-white text-[#156EB6] border border-[#BFDBFE] text-[10px] font-bold">${escapeDescanHtml(tbl.year || '2026')} • ${colCnt} Dusun • ${rowCnt} Baris</span>
                                </div>
                                <div class="font-bold text-slate-900 truncate">${escapeDescanHtml(tbl.title || '')}</div>
                                <div class="text-[11px] text-slate-500 truncate">Dropdown: ${escapeDescanHtml(tbl.short_title || tbl.title || '')} • Total: <strong>${grandTot.toLocaleString('id-ID')}</strong></div>
                                <div class="pt-1">
                                    <button type="button" onclick="downloadSavedDusunTableExcel(${idx})" class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 hover:underline cursor-pointer"><i class="bi bi-file-earmark-excel"></i> Download Excel (.xlsx)</button>
                                </div>
                            </div>
                            ${canEdit ? `
                                <div class="flex flex-col gap-1 shrink-0">
                                    <button type="button" onclick="editAdminDusunTable(${idx})" class="px-2.5 py-1 rounded-lg bg-white hover:bg-[#EFF6FF] text-[#1A75BB] border border-[#BFDBFE] font-bold cursor-pointer">Edit</button>
                                    <button type="button" onclick="deleteAdminProdukItem('dusun_tables', ${idx})" class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold cursor-pointer">Hapus</button>
                                </div>
                            ` : '<span class="text-[10px] text-slate-400 font-semibold shrink-0">Milik BPS</span>'}
                        </div>`;
                    }).join('')
                    : '<div class="col-span-full p-4 rounded-2xl border border-dashed border-slate-300 text-center text-slate-400">Belum ada tabel Data Per Dusun tersimpan di cakupan ini. Buat tabel baru di form di atas.</div>';
            }

            const infoListEl = document.getElementById('admProdukInfografisList');
            if (infoListEl) {
                infoListEl.innerHTML = state.infografis_items.length
                    ? state.infografis_items.map((item, idx) => {
                        const isBpsAuth = (item.uploaded_by_role || '') === 'admin_bps';
                        const canEdit = !isOperator || !isBpsAuth;
                        const authorBadge = escapeDescanHtml(item.author_label || (isBpsAuth ? 'Master Admin BPS' : 'Admin Desa'));
                        const dlUrl = item.file_url || item.image_url || '#';
                        const hasImage = Boolean(item.image_url) || /\.(png|jpe?g|webp|gif|svg)(\?.*)?$/i.test(dlUrl);
                        return `
                        <div class="rounded-2xl border border-[#BFDBFE] bg-white overflow-hidden flex flex-col justify-between shadow-2xs">
                            <div>
                                <div class="relative bg-slate-100/75 p-3.5 flex items-center justify-center border-b border-slate-100">
                                    <div class="aspect-[210/297] w-full max-w-[205px] bg-white rounded-xl overflow-hidden shadow-sm border border-slate-200/80 flex items-center justify-center">
                                        ${hasImage
                                            ? `<img src="${escapeDescanHtml(item.image_url || item.file_url)}" alt="${escapeDescanHtml(item.title || '')}" class="w-full h-full object-contain bg-white">`
                                            : `<iframe src="${escapeDescanHtml(dlUrl)}#page=1&view=FitH&toolbar=0&navpanes=0&scrollbar=0" title="${escapeDescanHtml(item.title || 'Infografis PDF')}" class="w-full h-full border-0 bg-white pointer-events-none" loading="lazy"></iframe>`}
                                    </div>
                                    <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full ${isBpsAuth ? 'bg-[#156EB6] text-white' : 'bg-emerald-600 text-white'} text-[10px] font-bold shadow-xs">${authorBadge}</span>
                                </div>
                                <div class="p-3.5 space-y-1">
                                    <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#156EB6] text-[10px] font-bold">${escapeDescanHtml(item.category || 'Infografis')}</span>
                                    <h5 class="font-bold text-slate-900 line-clamp-1">${escapeDescanHtml(item.title || '')}</h5>
                                    ${item.summary ? `<p class="text-[11px] text-slate-500 line-clamp-2">${escapeDescanHtml(item.summary)}</p>` : ''}
                                </div>
                            </div>
                            <div class="px-3.5 py-2.5 border-t border-slate-100 bg-[#FAFCFF] flex items-center justify-between gap-2">
                                <a href="${escapeDescanHtml(dlUrl)}" download class="text-[11px] font-bold text-emerald-700 hover:underline inline-flex items-center gap-1"><i class="bi bi-download"></i> Download</a>
                                ${canEdit ? `
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" onclick="editAdminProdukInfografis(${idx})" class="px-2.5 py-1 rounded-lg bg-[#EFF6FF] text-[#1A75BB] font-bold cursor-pointer">Edit</button>
                                        <button type="button" onclick="deleteAdminProdukItem('infografis_items', ${idx})" class="px-2.5 py-1 rounded-lg bg-rose-50 text-rose-700 font-bold cursor-pointer">Hapus</button>
                                    </div>
                                ` : '<span class="text-[10px] text-slate-400 font-semibold">Milik BPS</span>'}
                            </div>
                        </div>
                    `;
                    }).join('')
                    : '<div class="col-span-full p-4 rounded-2xl border border-dashed border-slate-300 text-center text-slate-400">Belum ada infografis ditambahkan pada cakupan ini.</div>';
            }
        }

        function updateAdminProdukFileLabel(statusId, urlVal, friendlyName, emptyText) {
            const el = document.getElementById(statusId);
            if (!el) return;
            if (!urlVal) {
                el.textContent = emptyText;
                el.className = 'flex-1 min-w-[180px] px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-500 font-medium truncate';
                return;
            }
            const label = friendlyName || 'File tersimpan';
            el.textContent = '✓ ' + label;
            el.className = 'flex-1 min-w-[180px] px-3.5 py-2.5 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 font-bold truncate';
        }

        function resetAdminProdukPublikasiForm() {
            document.getElementById('admPubEditIdx').value = '';
            document.getElementById('admPubTitle').value = '';
            document.getElementById('admPubCategory').value = 'Monografi Desa';
            document.getElementById('admPubYear').value = '2026';
            document.getElementById('admPubFileUrl').value = '';
            updateAdminProdukFileLabel('admPubFileStatus', '', '', 'Belum ada file dipilih');
            document.getElementById('admPubSummary').value = '';
            document.getElementById('admPubFormModeLabel').textContent = 'Tambah Dokumen Publikasi Baru';
            document.getElementById('admPubCancelEditBtn').classList.add('hidden');
            document.getElementById('admPubSubmitBtn').textContent = '+ Simpan Publikasi ke Database';
        }

        function editAdminProdukPublikasi(idx) {
            const item = getAdminOutputState().publikasi_items[idx];
            if (!item) return;
            document.getElementById('admPubEditIdx').value = String(idx);
            document.getElementById('admPubTitle').value = item.title || '';
            document.getElementById('admPubCategory').value = item.category || 'Monografi Desa';
            document.getElementById('admPubYear').value = item.year || '2026';
            document.getElementById('admPubFileUrl').value = item.file_url || '';
            updateAdminProdukFileLabel('admPubFileStatus', item.file_url || '', item.title || 'Dokumen tersimpan', 'Belum ada file dipilih');
            document.getElementById('admPubSummary').value = item.summary || '';
            document.getElementById('admPubFormModeLabel').textContent = 'Edit Publikasi #' + (idx + 1);
            document.getElementById('admPubCancelEditBtn').classList.remove('hidden');
            document.getElementById('admPubSubmitBtn').textContent = 'Simpan Perubahan Publikasi';
        }

        async function saveAdminProdukPublikasiForm(e) {
            e.preventDefault();
            const state = getAdminOutputState();
            const editIdxRaw = document.getElementById('admPubEditIdx').value;
            const entry = {
                id: 'pub_' + Date.now(),
                title: document.getElementById('admPubTitle').value.trim(),
                category: document.getElementById('admPubCategory').value,
                year: document.getElementById('admPubYear').value.trim() || '2026',
                file_url: document.getElementById('admPubFileUrl').value.trim(),
                summary: document.getElementById('admPubSummary').value.trim()
            };
            if (editIdxRaw !== '' && state.publikasi_items[parseInt(editIdxRaw, 10)]) {
                const prev = state.publikasi_items[parseInt(editIdxRaw, 10)];
                entry.id = prev.id || entry.id;
                entry.uploaded_by_role = prev.uploaded_by_role;
                entry.author_label = prev.author_label;
                state.publikasi_items[parseInt(editIdxRaw, 10)] = entry;
            } else {
                state.publikasi_items.unshift(entry);
            }
            if (await postAdminPublicContent(getActiveProdukSaveSection(), state)) {
                resetAdminProdukPublikasiForm();
                renderAdminProdukLists();
            }
        }

        async function uploadInfografisUnifiedAsset(inputEl) {
            const file = inputEl?.files?.[0];
            if (!file) return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const isPdf = /\.pdf$/i.test(file.name) || file.type === 'application/pdf';

            try {
                if (isPdf) {
                    const fd = new FormData();
                    fd.append('produk_file', file);
                    const res = await fetch('/api/descan/produk/upload-file', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: fd
                    });
                    if (handleDescanUnauthenticatedResponse(res)) return;
                    const json = await res.json();
                    if (!res.ok || !json.success || !json.url) {
                        alert(json.message || 'Gagal mengunggah file PDF.');
                        return;
                    }
                    document.getElementById('admInfoImgUrl').value = '';
                    document.getElementById('admInfoFileUrl').value = json.url;
                    syncInfografisUnifiedPreview('✓ PDF: ' + (json.original_name || file.name));
                    alert('✓ File PDF berhasil diunggah!');
                } else {
                    const fd = new FormData();
                    fd.append('image', file);
                    fd.append('desa_key', activeAdminEditorDesa || 'kamisi');
                    const res = await fetch('/api/descan/upload-image', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                        body: fd
                    });
                    if (handleDescanUnauthenticatedResponse(res)) return;
                    const data = await res.json();
                    if (!res.ok || !data.success || !data.url) {
                        alert(data.message || 'Gagal mengunggah gambar.');
                        return;
                    }
                    document.getElementById('admInfoFileUrl').value = '';
                    document.getElementById('admInfoImgUrl').value = data.url;
                    syncInfografisUnifiedPreview('✓ Gambar: ' + file.name);
                    alert('✓ Gambar berhasil diunggah!');
                }
            } catch (_) {
                alert('Terjadi kesalahan koneksi saat mengunggah file.');
            } finally {
                inputEl.value = '';
            }
        }

        function syncInfografisUnifiedPreview(customLabel = '') {
            const imgUrl = document.getElementById('admInfoImgUrl')?.value.trim() || '';
            const fileUrl = document.getElementById('admInfoFileUrl')?.value.trim() || '';
            const statusEl = document.getElementById('admInfoUnifiedStatus');
            const clearBtn = document.getElementById('admInfoClearBtn');
            const imgPrev = document.getElementById('admInfoImgPreview');
            const pdfPrev = document.getElementById('admInfoPdfPreview');

            const hasAny = Boolean(imgUrl || fileUrl);
            if (clearBtn) clearBtn.classList.toggle('hidden', !hasAny);

            if (fileUrl && !imgUrl) {
                if (imgPrev) imgPrev.classList.add('hidden');
                if (pdfPrev) {
                    pdfPrev.src = fileUrl + '#page=1&view=FitH&toolbar=0&navpanes=0&scrollbar=0';
                    pdfPrev.classList.remove('hidden');
                }
                if (statusEl) {
                    statusEl.textContent = customLabel || '✓ File PDF terpasang';
                    statusEl.className = 'flex-1 min-w-[160px] px-3.5 py-2.5 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 font-bold truncate';
                }
            } else if (imgUrl) {
                if (imgPrev) {
                    imgPrev.src = imgUrl;
                    imgPrev.classList.remove('hidden');
                }
                if (pdfPrev) {
                    pdfPrev.src = 'about:blank';
                    pdfPrev.classList.add('hidden');
                }
                if (statusEl) {
                    statusEl.textContent = customLabel || '✓ Gambar terpasang';
                    statusEl.className = 'flex-1 min-w-[160px] px-3.5 py-2.5 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 font-bold truncate';
                }
            } else {
                if (imgPrev) {
                    imgPrev.src = `/images/desa/${activeAdminEditorDesa}.jpg`;
                    imgPrev.classList.remove('hidden');
                }
                if (pdfPrev) {
                    pdfPrev.src = 'about:blank';
                    pdfPrev.classList.add('hidden');
                }
                if (statusEl) {
                    statusEl.textContent = 'Belum ada file dipilih';
                    statusEl.className = 'flex-1 min-w-[160px] px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-500 font-medium truncate';
                }
            }
        }

        function clearInfografisUpload() {
            const imgEl = document.getElementById('admInfoImgUrl');
            const fileEl = document.getElementById('admInfoFileUrl');
            if (imgEl) imgEl.value = '';
            if (fileEl) fileEl.value = '';
            syncInfografisUnifiedPreview('');
        }

        function resetAdminProdukInfografisForm() {
            document.getElementById('admInfoEditIdx').value = '';
            document.getElementById('admInfoTitle').value = '';
            document.getElementById('admInfoCategory').value = 'Leaflet Lipat Tiga';
            document.getElementById('admInfoImgUrl').value = '';
            document.getElementById('admInfoFileUrl').value = '';
            syncInfografisUnifiedPreview('');
            document.getElementById('admInfoSummary').value = '';
            document.getElementById('admInfoFormModeLabel').textContent = 'Tambah Infografis Baru';
            document.getElementById('admInfoCancelEditBtn').classList.add('hidden');
            document.getElementById('admInfoSubmitBtn').textContent = '+ Simpan Infografis ke Database';
        }

        function editAdminProdukInfografis(idx) {
            const item = getAdminOutputState().infografis_items[idx];
            if (!item) return;
            document.getElementById('admInfoEditIdx').value = String(idx);
            document.getElementById('admInfoTitle').value = item.title || '';
            document.getElementById('admInfoCategory').value = item.category || 'Leaflet Lipat Tiga';
            document.getElementById('admInfoImgUrl').value = item.image_url || '';
            document.getElementById('admInfoFileUrl').value = item.file_url || '';
            syncInfografisUnifiedPreview(item.file_url ? '✓ File PDF terpasang' : (item.image_url ? '✓ Gambar terpasang' : ''));
            document.getElementById('admInfoSummary').value = item.summary || '';
            document.getElementById('admInfoFormModeLabel').textContent = 'Edit Infografis #' + (idx + 1);
            document.getElementById('admInfoCancelEditBtn').classList.remove('hidden');
            document.getElementById('admInfoSubmitBtn').textContent = 'Simpan Perubahan Infografis';
        }

        async function saveAdminProdukInfografisForm(e) {
            e.preventDefault();
            const imgUrl = document.getElementById('admInfoImgUrl').value.trim();
            const fileUrl = document.getElementById('admInfoFileUrl').value.trim();
            if (!imgUrl && !fileUrl) {
                alert('Silakan unggah salah satu terlebih dahulu: Gambar (PNG/JPG) atau File PDF.');
                return;
            }
            if (imgUrl && fileUrl) {
                alert('Pilih salah satu saja: Gambar (PNG/JPG) atau File PDF, tidak bisa keduanya.');
                return;
            }
            const state = getAdminOutputState();
            const editIdxRaw = document.getElementById('admInfoEditIdx').value;
            const entry = {
                id: 'info_' + Date.now(),
                title: document.getElementById('admInfoTitle').value.trim(),
                category: document.getElementById('admInfoCategory').value,
                image_url: imgUrl,
                file_url: fileUrl,
                summary: document.getElementById('admInfoSummary').value.trim()
            };
            if (editIdxRaw !== '' && state.infografis_items[parseInt(editIdxRaw, 10)]) {
                const prev = state.infografis_items[parseInt(editIdxRaw, 10)];
                entry.id = prev.id || entry.id;
                entry.uploaded_by_role = prev.uploaded_by_role;
                entry.author_label = prev.author_label;
                state.infografis_items[parseInt(editIdxRaw, 10)] = entry;
            } else {
                state.infografis_items.unshift(entry);
            }
            if (await postAdminPublicContent(getActiveProdukSaveSection(), state)) {
                resetAdminProdukInfografisForm();
                renderAdminProdukLists();
            }
        }

        async function deleteAdminProdukItem(bucketKey, idx) {
            if (!confirm('Hapus item produk ini dari database?')) return;
            const state = getAdminOutputState();
            if (!Array.isArray(state[bucketKey])) return;
            state[bucketKey].splice(idx, 1);
            if (await postAdminPublicContent(getActiveProdukSaveSection(), state)) {
                renderAdminProdukLists();
            }
        }

        function renderAdminDusunBuilderMatrix() {
            const colsCont = document.getElementById('admDusunColumnsContainer');
            const headEl = document.getElementById('admDusunMatrixHead');
            const bodyEl = document.getElementById('admDusunMatrixBody');
            const footEl = document.getElementById('admDusunMatrixFoot');
            if (!colsCont || !headEl || !bodyEl || !footEl) return;

            const cols = adminDusunTableDraft.columns;
            const rows = adminDusunTableDraft.rows;
            const rowHeader = document.getElementById('admDusunRowHeader')?.value.trim() || 'Kategori';

            colsCont.innerHTML = cols.map((colName, cIdx) => `
                <div class="inline-flex items-center gap-1 px-2.5 py-1 rounded-xl bg-[#F1F6FA] border border-[#BFDBFE]">
                    <input type="text" value="${escapeDescanHtml(colName)}" oninput="adminDusunTableDraft.columns[${cIdx}] = this.value; syncDusunColumnHeaderLabel(${cIdx}, this.value)" class="w-24 bg-transparent text-xs font-bold text-slate-800 focus:outline-none">
                    ${cols.length > 1 ? `<button type="button" onclick="removeAdminDusunColumn(${cIdx})" class="text-rose-600 hover:text-rose-800 font-bold cursor-pointer px-1" title="Hapus kolom">&times;</button>` : ''}
                </div>
            `).join('');

            headEl.innerHTML = `<tr>
                <th class="p-3 min-w-[160px]">${escapeDescanHtml(rowHeader)}</th>
                ${cols.map((c, idx) => `<th id="admDusunTh-${idx}" class="p-3 min-w-[100px] text-center">${escapeDescanHtml(c || ('Dusun ' + (idx + 1)))}</th>`).join('')}
                <th class="p-3 text-center min-w-[85px] bg-[#125488]">Total</th>
                <th class="p-3 text-center w-14">Aksi</th>
            </tr>`;

            bodyEl.innerHTML = rows.map((row, rIdx) => {
                const rowSum = cols.reduce((s, _, cIdx) => s + Number(row.values?.[cIdx] ?? 0), 0);
                return `<tr>
                    <td class="p-2">
                        <input type="text" value="${escapeDescanHtml(row.label || '')}" oninput="adminDusunTableDraft.rows[${rIdx}].label = this.value" placeholder="Nama Kategori..." class="w-full px-2.5 py-1.5 rounded-lg border border-slate-200 font-semibold text-slate-800">
                    </td>
                    ${cols.map((_, cIdx) => `
                        <td class="p-2">
                            <input type="number" step="any" value="${Number(row.values?.[cIdx] ?? 0)}" oninput="updateAdminDusunCellValue(${rIdx}, ${cIdx}, this.value)" class="w-full px-2 py-1.5 rounded-lg border border-slate-200 text-center font-semibold text-slate-800">
                        </td>
                    `).join('')}
                    <td id="admDusunRowSum-${rIdx}" class="p-2 text-center font-extrabold text-slate-900 bg-slate-50">${rowSum.toLocaleString('id-ID')}</td>
                    <td class="p-2 text-center">
                        ${rows.length > 1 ? `<button type="button" onclick="removeAdminDusunRow(${rIdx})" class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold cursor-pointer">&times;</button>` : ''}
                    </td>
                </tr>`;
            }).join('');

            refreshAdminDusunTotalsDisplay();
        }

        function syncDusunColumnHeaderLabel(cIdx, val) {
            const th = document.getElementById('admDusunTh-' + cIdx);
            if (th) th.textContent = val || ('Dusun ' + (cIdx + 1));
        }

        function updateAdminDusunCellValue(rIdx, cIdx, val) {
            if (!adminDusunTableDraft.rows[rIdx]) return;
            if (!Array.isArray(adminDusunTableDraft.rows[rIdx].values)) {
                adminDusunTableDraft.rows[rIdx].values = [];
            }
            adminDusunTableDraft.rows[rIdx].values[cIdx] = val === '' ? 0 : Number(val);
            refreshAdminDusunTotalsDisplay();
        }

        function refreshAdminDusunTotalsDisplay() {
            const footEl = document.getElementById('admDusunMatrixFoot');
            if (!footEl) return;
            const cols = adminDusunTableDraft.columns;
            const rows = adminDusunTableDraft.rows;
            const colTotals = cols.map(() => 0);
            let grandTotal = 0;

            rows.forEach((row, rIdx) => {
                let rowSum = 0;
                cols.forEach((_, cIdx) => {
                    const num = Number(row.values?.[cIdx] ?? 0) || 0;
                    rowSum += num;
                    colTotals[cIdx] += num;
                });
                grandTotal += rowSum;
                const rowSumEl = document.getElementById('admDusunRowSum-' + rIdx);
                if (rowSumEl) rowSumEl.textContent = rowSum.toLocaleString('id-ID');
            });

            footEl.innerHTML = `<tr>
                <td class="p-3">Total</td>
                ${colTotals.map(t => `<td class="p-3 text-center">${t.toLocaleString('id-ID')}</td>`).join('')}
                <td class="p-3 text-center text-[#156EB6]">${grandTotal.toLocaleString('id-ID')}</td>
                <td></td>
            </tr>`;
        }

        function addAdminDusunColumn() {
            const nextNum = adminDusunTableDraft.columns.length + 1;
            adminDusunTableDraft.columns.push('Dusun ' + nextNum);
            adminDusunTableDraft.rows.forEach(r => {
                if (!Array.isArray(r.values)) r.values = [];
                r.values.push(0);
            });
            renderAdminDusunBuilderMatrix();
        }

        function removeAdminDusunColumn(cIdx) {
            if (adminDusunTableDraft.columns.length <= 1) return;
            adminDusunTableDraft.columns.splice(cIdx, 1);
            adminDusunTableDraft.rows.forEach(r => {
                if (Array.isArray(r.values)) r.values.splice(cIdx, 1);
            });
            renderAdminDusunBuilderMatrix();
        }

        function addAdminDusunRow() {
            adminDusunTableDraft.rows.push({
                label: 'Kategori ' + (adminDusunTableDraft.rows.length + 1),
                values: adminDusunTableDraft.columns.map(() => 0)
            });
            renderAdminDusunBuilderMatrix();
        }

        function removeAdminDusunRow(rIdx) {
            if (adminDusunTableDraft.rows.length <= 1) return;
            adminDusunTableDraft.rows.splice(rIdx, 1);
            renderAdminDusunBuilderMatrix();
        }

        function openAdminDusunCreateForm() {
            resetAdminDusunTableForm(true);
            const card = document.getElementById('admDusunFormCard');
            if (card) {
                card.classList.remove('hidden', 'border-amber-400', 'bg-amber-50/40');
                card.classList.add('border-[#BFDBFE]', 'bg-[#F1F6FA]');
                card.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        function resetAdminDusunTableForm(keepOpen = false) {
            document.getElementById('admDusunEditIdx').value = '';
            document.getElementById('admDusunTitle').value = '';
            document.getElementById('admDusunShortTitle').value = '';
            document.getElementById('admDusunRowHeader').value = 'Kategori';
            document.getElementById('admDusunYear').value = '2026';
            document.getElementById('admDusunFormModeLabel').textContent = 'Tambah Tabel Data Per Dusun Baru';
            document.getElementById('admDusunSubmitBtn').innerHTML = '<i class="bi bi-save"></i><span>+ Simpan Tabel Data Per Dusun</span>';
            adminDusunTableDraft = {
                columns: ['Dusun 1', 'Dusun 2', 'Dusun 3'],
                rows: [
                    { label: '', values: [0, 0, 0] }
                ]
            };
            renderAdminDusunBuilderMatrix();
            const card = document.getElementById('admDusunFormCard');
            if (card && !keepOpen) {
                card.classList.add('hidden');
            }
        }

        function editAdminDusunTable(idx) {
            const tbl = getAdminOutputState().dusun_tables[idx];
            if (!tbl) return;
            document.getElementById('admDusunEditIdx').value = String(idx);
            document.getElementById('admDusunTitle').value = tbl.title || '';
            document.getElementById('admDusunShortTitle').value = tbl.short_title || tbl.title || '';
            document.getElementById('admDusunRowHeader').value = tbl.row_header || 'Kategori';
            document.getElementById('admDusunYear').value = tbl.year || '2026';
            document.getElementById('admDusunFormModeLabel').textContent = 'Mode Edit Tabel: ' + (tbl.short_title || tbl.title || ('#' + (idx + 1)));
            document.getElementById('admDusunSubmitBtn').innerHTML = '<i class="bi bi-save"></i><span>Simpan Perubahan Tabel</span>';

            const cols = Array.isArray(tbl.dusun_columns) && tbl.dusun_columns.length ? [...tbl.dusun_columns] : ['Dusun 1', 'Dusun 2', 'Dusun 3'];
            const rows = (Array.isArray(tbl.rows) && tbl.rows.length)
                ? tbl.rows.map(r => ({
                    label: r.label || '',
                    values: cols.map((_, cIdx) => Number(r.values?.[cIdx] ?? 0))
                }))
                : [{ label: 'Kategori 1', values: cols.map(() => 0) }];

            adminDusunTableDraft = { columns: cols, rows };
            renderAdminDusunBuilderMatrix();
            const card = document.getElementById('admDusunFormCard');
            if (card) {
                card.classList.remove('hidden', 'border-[#BFDBFE]', 'bg-[#F1F6FA]');
                card.classList.add('border-amber-400', 'bg-amber-50/40');
                card.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        async function saveAdminDusunTableForm(e) {
            e.preventDefault();
            const state = getAdminOutputState();
            const editIdxRaw = document.getElementById('admDusunEditIdx').value;
            const title = document.getElementById('admDusunTitle').value.trim();
            if (!title) return;

            const entry = {
                id: 'dusun_tbl_' + Date.now(),
                title,
                short_title: document.getElementById('admDusunShortTitle').value.trim() || title,
                row_header: document.getElementById('admDusunRowHeader').value.trim() || 'Kategori',
                year: document.getElementById('admDusunYear').value.trim() || '2026',
                dusun_columns: adminDusunTableDraft.columns.map((c, i) => (c || '').trim() || ('Dusun ' + (i + 1))),
                rows: adminDusunTableDraft.rows
                    .filter(r => (r.label || '').trim() !== '')
                    .map(r => ({
                        label: r.label.trim(),
                        values: adminDusunTableDraft.columns.map((_, cIdx) => Number(r.values?.[cIdx] ?? 0) || 0)
                    }))
            };

            if (editIdxRaw !== '' && state.dusun_tables[parseInt(editIdxRaw, 10)]) {
                const prev = state.dusun_tables[parseInt(editIdxRaw, 10)];
                entry.id = prev.id || entry.id;
                entry.uploaded_by_role = prev.uploaded_by_role;
                entry.author_label = prev.author_label;
                state.dusun_tables[parseInt(editIdxRaw, 10)] = entry;
            } else {
                state.dusun_tables.unshift(entry);
            }

            if (await postAdminPublicContent(getActiveProdukSaveSection(), state)) {
                resetAdminDusunTableForm();
                renderAdminProdukLists();
            }
        }

        async function exportDusunTableObjectToExcel(tbl) {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch('/api/descan/dusun-table/export-excel', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        title: tbl.title || 'Tabel Data Per Dusun',
                        short_title: tbl.short_title || tbl.title || 'Tabel Data Per Dusun',
                        row_header: tbl.row_header || 'Kategori',
                        dusun_columns: Array.isArray(tbl.dusun_columns) ? tbl.dusun_columns : [],
                        rows: Array.isArray(tbl.rows) ? tbl.rows : []
                    })
                });
                if (!res.ok) {
                    alert('Gagal mengekspor tabel ke file Excel.');
                    return;
                }
                const blob = await res.blob();
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = ((tbl.short_title || tbl.title || 'data-per-dusun').toLowerCase().replace(/[^a-z0-9]+/g, '-')) + '.xlsx';
                document.body.appendChild(a);
                a.click();
                a.remove();
                URL.revokeObjectURL(url);
            } catch (_) {
                alert('Terjadi kesalahan koneksi saat mengunduh file Excel.');
            }
        }

        function downloadAdminDusunDraftExcel() {
            const title = document.getElementById('admDusunTitle').value.trim() || 'Pratinjau Data Per Dusun';
            exportDusunTableObjectToExcel({
                title,
                short_title: document.getElementById('admDusunShortTitle').value.trim() || title,
                row_header: document.getElementById('admDusunRowHeader').value.trim() || 'Kategori',
                dusun_columns: adminDusunTableDraft.columns,
                rows: adminDusunTableDraft.rows
            });
        }

        function downloadSavedDusunTableExcel(idx) {
            const tbl = getAdminOutputState().dusun_tables[idx];
            if (tbl) exportDusunTableObjectToExcel(tbl);
        }

        function renderAdminDusunTemplateStatus() {
            const pillEl = document.getElementById('admDusunTemplateStatusPill');
            if (!pillEl) return;
            const tpl = adminPublicContentCache?.global?.dusun_template;
            if (tpl && tpl.url) {
                pillEl.innerHTML = `<span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold"><i class="bi bi-check-circle-fill"></i> Template aktif: ${escapeDescanHtml(tpl.original_name || 'Template Excel')}</span> <button type="button" onclick="resetDescanDusunTemplateFile()" class="ml-1.5 text-[11px] font-bold text-rose-600 hover:underline cursor-pointer">Reset ke bawaan</button>`;
            } else {
                pillEl.textContent = 'Template aktif: Bawaan Sistem';
            }
        }

        async function uploadDescanDusunTemplateFile(inputEl) {
            const file = inputEl?.files?.[0];
            if (!file) return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const fd = new FormData();
            fd.append('template_file', file);
            try {
                const res = await fetch('/api/descan/dusun-table/upload-template', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: fd
                });
                if (handleDescanUnauthenticatedResponse(res)) return;
                const json = await res.json();
                if (!res.ok || !json.success) {
                    alert(json.message || 'Gagal mengunggah file template.');
                    return;
                }
                if (!adminPublicContentCache.global) adminPublicContentCache.global = {};
                adminPublicContentCache.global.dusun_template = json.template || null;
                renderAdminDusunTemplateStatus();
                alert('✓ ' + (json.message || 'Template berhasil diunggah!'));
            } catch (_) {
                alert('Terjadi kesalahan koneksi saat mengunggah template.');
            } finally {
                inputEl.value = '';
            }
        }

        async function resetDescanDusunTemplateFile() {
            if (!confirm('Kembalikan template ke format bawaan sistem?')) return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch('/api/descan/dusun-table/upload-template', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify({ reset: true })
                });
                if (handleDescanUnauthenticatedResponse(res)) return;
                const json = await res.json();
                if (res.ok && json.success) {
                    if (!adminPublicContentCache.global) adminPublicContentCache.global = {};
                    adminPublicContentCache.global.dusun_template = null;
                    renderAdminDusunTemplateStatus();
                }
            } catch (_) {}
        }

        function downloadDescanDusunTemplateExcel() {
            const customTpl = adminPublicContentCache?.global?.dusun_template;
            if (customTpl && customTpl.url) {
                const a = document.createElement('a');
                a.href = customTpl.url;
                a.download = customTpl.original_name || 'template-data-per-dusun.xlsx';
                document.body.appendChild(a);
                a.click();
                a.remove();
                return;
            }
            const desaKey = window.LOCKED_ADMIN_DESA || activeAdminEditorDesa || 'kamisi';
            const desaLabel = (DESCAN_VILLAGE_META[desaKey]?.label) || 'Desa Binaan';
            exportDusunTableObjectToExcel({
                title: `Jumlah Penduduk Menurut Jenis Pekerjaan di ${desaLabel}, 2026`,
                short_title: 'template-data-per-dusun',
                row_header: 'Jenis Pekerjaan',
                dusun_columns: ['Dusun 1', 'Dusun 2', 'Dusun 3', 'Dusun 4'],
                rows: [
                    { label: 'Nelayan', values: [0, 0, 0, 0] },
                    { label: 'Petani', values: [0, 0, 0, 0] },
                    { label: 'Pedagang', values: [0, 0, 0, 0] },
                    { label: 'ASN', values: [0, 0, 0, 0] }
                ]
            });
        }

        let admDusunExcelPreviewState = null;

        async function uploadAndPreviewDescanExcel(inputEl) {
            const file = inputEl?.files?.[0];
            if (!file) return;
            const fd = new FormData();
            fd.append('excel_file', file);
            await requestDescanExcelPreview(fd);
            inputEl.value = '';
        }

        async function previewUploadedDescanExcelByUrl(fileUrl) {
            if (!fileUrl) return;
            const fd = new FormData();
            fd.append('file_url', fileUrl);
            await requestDescanExcelPreview(fd);
        }

        async function switchDescanExcelPreviewSheet() {
            if (!admDusunExcelPreviewState?.upload_token) return;
            const sheet = document.getElementById('admDusunExcelSheetSelect')?.value || '';
            const fd = new FormData();
            fd.append('upload_token', admDusunExcelPreviewState.upload_token);
            fd.append('filename', admDusunExcelPreviewState.filename || 'Dokumen.xlsx');
            fd.append('sheet', sheet);
            await requestDescanExcelPreview(fd);
        }

        async function requestDescanExcelPreview(formData) {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch('/api/descan/dusun-table/preview-excel', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: formData
                });
                if (handleDescanUnauthenticatedResponse(res)) return;
                const json = await res.json();
                if (!res.ok || !json.success) {
                    alert(json.message || 'Gagal membaca dokumen Excel.');
                    return;
                }
                admDusunExcelPreviewState = json;
                renderDescanExcelReaderUI();
            } catch (_) {
                alert('Terjadi kesalahan koneksi saat membaca dokumen Excel.');
            }
        }

        function closeDescanExcelReader() {
            admDusunExcelPreviewState = null;
            document.getElementById('admDusunExcelReaderBox')?.classList.add('hidden');
        }

        function renderDescanExcelReaderUI() {
            const st = admDusunExcelPreviewState;
            const box = document.getElementById('admDusunExcelReaderBox');
            if (!st || !box) return;
            box.classList.remove('hidden');

            const fnEl = document.getElementById('admDusunExcelFilename');
            if (fnEl) fnEl.textContent = st.filename || 'Dokumen.xlsx';

            const sheetSel = document.getElementById('admDusunExcelSheetSelect');
            if (sheetSel) {
                const sheets = Array.isArray(st.sheets) ? st.sheets : [];
                sheetSel.innerHTML = sheets.map(s => `<option value="${escapeDescanHtml(s.name)}" ${s.name === st.selected_sheet ? 'selected' : ''}>Sheet: ${escapeDescanHtml(s.name)}</option>`).join('');
                sheetSel.classList.toggle('hidden', sheets.length <= 1);
            }

            const cols = Array.isArray(st.columns) ? st.columns : [];
            const keySel = document.getElementById('admDusunExcelKeyCol');
            if (keySel) {
                keySel.innerHTML = cols.map(c => `<option value="${escapeDescanHtml(c.col)}">${escapeDescanHtml(c.col + ' — ' + c.label)}</option>`).join('');
                if (cols.length) keySel.value = cols[0].col;
            }

            renderDescanExcelColumnCheckboxes();
            renderDescanExcelPreviewTable();
            box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        function renderDescanExcelColumnCheckboxes() {
            const cont = document.getElementById('admDusunExcelColCheckboxes');
            const keyCol = document.getElementById('admDusunExcelKeyCol')?.value || '';
            const cols = Array.isArray(admDusunExcelPreviewState?.columns) ? admDusunExcelPreviewState.columns : [];
            if (!cont) return;

            cont.innerHTML = cols.filter(c => c.col !== keyCol).map(c => {
                const isTotalCol = /^(total|jumlah)$/i.test(String(c.label || '').trim());
                return `
                <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border ${isTotalCol ? 'border-amber-200 bg-amber-50/70' : 'border-[#BFDBFE] bg-[#F1F6FA]'} cursor-pointer text-xs font-bold text-slate-800">
                    <input type="checkbox" class="adm-excel-col-check rounded border-slate-300 text-[#1A75BB]" value="${escapeDescanHtml(c.col)}" ${isTotalCol ? '' : 'checked'} onchange="renderDescanExcelPreviewTable()">
                    <span>${escapeDescanHtml(c.label || ('Kolom ' + c.col))}</span>
                    ${isTotalCol ? '<span class="text-[9px] font-extrabold text-amber-700">(auto total)</span>' : ''}
                </label>`;
            }).join('');
        }

        function toggleAllDescanExcelCols(checked) {
            document.querySelectorAll('.adm-excel-col-check').forEach(cb => {
                cb.checked = Boolean(checked);
            });
            renderDescanExcelPreviewTable();
        }

        function getSelectedDescanExcelCols() {
            const cols = Array.isArray(admDusunExcelPreviewState?.columns) ? admDusunExcelPreviewState.columns : [];
            const selectedSet = new Set(Array.from(document.querySelectorAll('.adm-excel-col-check:checked')).map(cb => cb.value));
            return cols.filter(c => selectedSet.has(c.col));
        }

        function renderDescanExcelPreviewTable() {
            const st = admDusunExcelPreviewState;
            const headEl = document.getElementById('admDusunExcelPreviewHead');
            const bodyEl = document.getElementById('admDusunExcelPreviewBody');
            const infoEl = document.getElementById('admDusunExcelPreviewInfo');
            if (!st || !headEl || !bodyEl) return;

            const keyCol = document.getElementById('admDusunExcelKeyCol')?.value || (st.columns?.[0]?.col || 'A');
            const keyMeta = (st.columns || []).find(c => c.col === keyCol) || { col: keyCol, label: 'Kategori' };
            const selectedCols = getSelectedDescanExcelCols();
            const skipTotal = Boolean(document.getElementById('admDusunExcelSkipTotalRow')?.checked);

            headEl.innerHTML = `<tr>
                <th class="p-2.5 whitespace-nowrap">${escapeDescanHtml(keyMeta.label || 'Kategori')}</th>
                ${selectedCols.map(c => `<th class="p-2.5 whitespace-nowrap text-center">${escapeDescanHtml(c.label)}</th>`).join('')}
            </tr>`;

            const rawRows = Array.isArray(st.preview_rows) ? st.preview_rows : [];
            const filteredRows = rawRows.filter(r => {
                const label = String(r.values?.[keyCol] ?? '').trim();
                if (!label) return false;
                if (skipTotal && /^(total|jumlah|grand\s*total)$/i.test(label)) return false;
                return true;
            });

            bodyEl.innerHTML = filteredRows.slice(0, 30).map(r => `
                <tr class="hover:bg-slate-50">
                    <td class="p-2.5 font-semibold text-slate-900 whitespace-nowrap">${escapeDescanHtml(r.values?.[keyCol] ?? '')}</td>
                    ${selectedCols.map(c => `<td class="p-2.5 text-center">${escapeDescanHtml(r.values?.[c.col] ?? '')}</td>`).join('')}
                </tr>
            `).join('') || '<tr><td colspan="10" class="p-4 text-center text-slate-400">Pilih minimal 1 kolom nilai di atas.</td></tr>';

            if (infoEl) {
                infoEl.textContent = `Menampilkan ${Math.min(30, filteredRows.length)} dari ${filteredRows.length} baris • ${selectedCols.length} kolom dipilih`;
            }
        }

        function applyDescanExcelPreviewToBuilder() {
            const st = admDusunExcelPreviewState;
            if (!st) return;
            const keyCol = document.getElementById('admDusunExcelKeyCol')?.value || (st.columns?.[0]?.col || 'A');
            const keyMeta = (st.columns || []).find(c => c.col === keyCol) || { col: keyCol, label: 'Kategori' };
            const selectedCols = getSelectedDescanExcelCols();
            if (!selectedCols.length) {
                alert('Pilih minimal 1 kolom nilai untuk diterapkan ke tabel.');
                return;
            }

            const skipTotal = Boolean(document.getElementById('admDusunExcelSkipTotalRow')?.checked);
            const rawRows = Array.isArray(st.preview_rows) ? st.preview_rows : [];
            const parsedRows = [];

            rawRows.forEach(r => {
                const label = String(r.values?.[keyCol] ?? '').trim();
                if (!label) return;
                if (skipTotal && /^(total|jumlah|grand\s*total)$/i.test(label)) return;
                const vals = selectedCols.map(c => {
                    const rawVal = String(r.values?.[c.col] ?? '').replace(/\s+/g, '').replace(/,/g, '');
                    const num = Number(rawVal);
                    return Number.isFinite(num) ? num : 0;
                });
                parsedRows.push({ label, values: vals });
            });

            if (!parsedRows.length) {
                alert('Tidak ada baris data yang valid dari kolom yang dipilih.');
                return;
            }

            const titleInput = document.getElementById('admDusunTitle');
            const shortInput = document.getElementById('admDusunShortTitle');
            const headerInput = document.getElementById('admDusunRowHeader');
            const cleanTitle = (st.title || '').trim() || (st.filename || 'Data Per Dusun').replace(/\.(xlsx|csv)$/i, '');
            if (titleInput && !titleInput.value.trim()) titleInput.value = cleanTitle;
            if (shortInput && !shortInput.value.trim()) shortInput.value = cleanTitle;
            if (headerInput) headerInput.value = keyMeta.label || 'Kategori';

            adminDusunTableDraft = {
                columns: selectedCols.map(c => c.label || ('Kolom ' + c.col)),
                rows: parsedRows
            };
            renderAdminDusunBuilderMatrix();
            closeDescanExcelReader();
            document.getElementById('admDusunMatrixHead')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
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
            loadPortalDescanGaleriItems();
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
