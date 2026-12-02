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
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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
                            blue: '#7A0C3C',
                            dark: '#5A1833',
                            navy: '#2B0917',
                            light: '#FFF1F2',
                        },
                        descan: {
                            wine: '#5A1833',
                            primary: '#7A0C3C',
                            rose: '#9F1239',
                            accent: '#BE185D',
                            blush: '#FDA4AF',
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
            background-color: #FFF9FA;
        }
        .font-cinzel {
            font-family: 'Cinzel', serif !important;
            letter-spacing: 0.04em;
        }
        .descan-sidebar {
            width: 280px;
            background: radial-gradient(circle at 12% 10%, #430F25 0%, #5A1833 58%, #2B0917 100%);
            color: #ffffff;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1045;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 28px rgba(90, 24, 51, 0.28);
            border-right: 1px solid rgba(253, 164, 175, 0.14);
        }
        .descan-main-wrapper {
            background-color: #FFF9FA;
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
            color: #f3d6df;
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
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
        }
        .sidebar-nav-btn.active {
            color: #ffffff !important;
            background: linear-gradient(135deg, rgba(122, 12, 60, 0.95) 0%, rgba(159, 18, 57, 0.95) 100%) !important;
            border-left: 3px solid #f1c40f !important;
            font-weight: 700;
            box-shadow: 0 4px 16px rgba(122, 12, 60, 0.35);
        }
        .sidebar-nav-btn .nav-ico {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            background: rgba(255, 255, 255, 0.08);
            color: #FDA4AF;
            flex-shrink: 0;
            transition: all 0.15s ease;
        }
        .sidebar-nav-btn.active .nav-ico {
            background: rgba(255, 255, 255, 0.2);
            color: #f1c40f;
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
            background: #FDA4AF;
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
<body class="text-slate-800 min-h-screen antialiased bg-[#FFF9FA]">

    <!-- Mobile Backdrop -->
    <div id="descanSidebarBackdrop" onclick="toggleDescanSidebar()" class="fixed inset-0 bg-[#2B0917]/75 z-40 hidden lg:hidden backdrop-blur-xs transition-opacity"></div>

    <!-- ========================================================================= -->
    <!-- 1. FIXED LEFT SIDEBAR: MASTER ADMIN DESA CANTIK BPS KOLAKA UTARA -->
    <!-- ========================================================================= -->
    <aside id="descanSidebar" class="descan-sidebar">
        
        <!-- Sidebar Brand Header -->
        <div class="px-4 py-3.5 border-b border-white/10 flex items-center justify-between">
            <a href="/descan/admin" class="flex items-center gap-2.5 text-decoration-none group" title="Master Admin Desa Cantik BPS">
                <div class="flex items-center gap-2 bg-white/10 backdrop-blur-md px-2 py-1 rounded-xl border border-white/15 shadow-sm">
                    <img src="/images/logo_kolaka_utara.png" alt="Pemkab Kolaka Utara" class="h-6 w-auto object-contain">
                    <div class="h-4 w-[1px] bg-white/20"></div>
                    <img src="/images/logo_bps.png" alt="BPS Kolut" class="h-6 w-auto object-contain">
                </div>
                <div>
                    <div class="font-cinzel font-black text-white text-[13px] tracking-wide leading-none flex items-center gap-1.5">
                        <span>DESA</span>
                        <span class="text-[#f1c40f]">CANTIK</span>
                    </div>
                    <div class="text-[9px] font-extrabold uppercase tracking-widest text-amber-300 mt-1 flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#f1c40f] animate-pulse"></span>
                        <span>MASTER ADMIN BPS</span>
                    </div>
                </div>
            </a>
            <!-- Mobile Close Button -->
            <button type="button" onclick="toggleDescanSidebar()" class="lg:hidden p-1.5 rounded-lg text-rose-200 hover:text-white hover:bg-white/10 transition" title="Tutup Menu">
                <i class="bi bi-x-lg text-base"></i>
            </button>
        </div>

        <!-- Admin Profile Card -->
        <div class="px-3.5 py-3 border-b border-white/10 bg-white/5">
            <div class="flex items-center gap-2.5">
                <div class="relative">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#7A0C3C] to-[#BE185D] flex items-center justify-center font-black text-white text-xs shadow-md border border-[#FDA4AF]/40">
                        BPS
                    </div>
                    <span class="absolute -bottom-0.5 -right-0.5 w-2.5 h-2.5 rounded-full bg-emerald-400 border-2 border-[#5A1833]"></span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-xs font-bold text-white truncate">Administrator BPS</div>
                    <div class="text-[10px] text-[#FDA4AF] font-mono truncate">admin@bps.go.id</div>
                </div>
            </div>
            <div class="mt-2 text-[10px] text-rose-100/90 bg-white/5 px-2.5 py-1 rounded-lg border border-white/10 flex items-center justify-between">
                <span>Pembina 6 Desa Binaan</span>
                <span class="text-emerald-300 font-bold">100% Aktif</span>
            </div>
        </div>

        <!-- Sidebar Navigation Menu (Scrollable) -->
        <div class="flex-1 overflow-y-auto no-scrollbar p-3 space-y-1">
            
            <div class="sidebar-section-label">Supervisi &amp; Pembina</div>

            <!-- Tab 1: Supervisi 6 Desa -->
            <button type="button" onclick="switchDescanMasterTab('desa')" id="masterTabBtn-desa" class="sidebar-nav-btn active">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-buildings"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">1. Supervisi 6 Desa</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">Bento profil &amp; status desa</div>
                    </div>
                </div>
                <span class="text-[9px] px-1.5 py-0.5 rounded-full bg-white/20 text-white font-extrabold shrink-0">6 Desa</span>
            </button>

            <!-- Tab 2: Verifikasi Data PODES 2025 -->
            <button type="button" onclick="switchDescanMasterTab('podes')" id="masterTabBtn-podes" class="sidebar-nav-btn">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-file-earmark-spreadsheet"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">2. Verifikasi Data PODES</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">Monografi &amp; 12 modul</div>
                    </div>
                </div>
                <span class="text-[9px] px-1.5 py-0.5 rounded-full bg-white/20 text-white font-extrabold shrink-0">12 Modul</span>
            </button>

            <!-- Tab 3: Manajemen 24 Agen & Sertifikat -->
            <button type="button" onclick="switchDescanMasterTab('agen')" id="masterTabBtn-agen" class="sidebar-nav-btn">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-award"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">3. Manajemen 24 Agen</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">Pre/post-test &amp; sertifikat</div>
                    </div>
                </div>
                <span class="text-[9px] px-1.5 py-0.5 rounded-full bg-[#f1c40f]/20 text-[#f1c40f] font-extrabold shrink-0">24 Agen</span>
            </button>

            <!-- Tab 4: Modul Video Microlearning -->
            <button type="button" onclick="switchDescanMasterTab('video')" id="masterTabBtn-video" class="sidebar-nav-btn">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-play-circle"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">4. Video Microlearning</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">4 seri modul pembinaan</div>
                    </div>
                </div>
                <span class="text-[9px] px-1.5 py-0.5 rounded-full bg-[#FDA4AF]/20 text-[#FDA4AF] font-extrabold shrink-0">4 Video</span>
            </button>

            <!-- Tab 5: Catatan Supervisi Lapangan -->
            <button type="button" onclick="switchDescanMasterTab('log')" id="masterTabBtn-log" class="sidebar-nav-btn">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-journal-check"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">5. Catatan Supervisi</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">Riwayat monitoring lapangan</div>
                    </div>
                </div>
                <span class="text-[9px] px-1.5 py-0.5 rounded-full bg-white/20 text-white font-extrabold shrink-0">Log</span>
            </button>

            <div class="sidebar-section-label pt-2">Ekosistem Portal Data</div>

            <!-- Portal Publik DESCAN -->
            <a href="/descan" target="_blank" class="sidebar-nav-btn text-decoration-none">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-box-arrow-up-right"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">Portal Publik DESCAN</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">Beranda publik 6 desa</div>
                    </div>
                </div>
                <i class="bi bi-arrow-up-right text-xs opacity-60"></i>
            </a>

            <!-- Portal Desa Madani (133 Desa) -->
            <a href="/admin" target="_blank" class="sidebar-nav-btn text-decoration-none">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-diagram-3-fill"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">Portal Desa Madani</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">133 desa se-Kolut</div>
                    </div>
                </div>
                <i class="bi bi-arrow-up-right text-xs opacity-60"></i>
            </a>

        </div>

        <!-- Sidebar Footer -->
        <div class="p-3 border-t border-white/10 bg-white/5 space-y-2">
            <button type="button" onclick="logoutMasterDescan()" class="w-full py-2 px-3 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 text-rose-300 hover:text-white border border-rose-500/30 text-xs font-bold transition flex items-center justify-center gap-2 cursor-pointer">
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar Akun BPS</span>
            </button>
            <div class="text-[10px] text-center text-slate-400 pt-0.5 font-medium">
                Badan Pusat Statistik Kab. Kolaka Utara © 2026
            </div>
        </div>
    </aside>

    <!-- ========================================================================= -->
    <!-- 2. MAIN CONTENT WRAPPER -->
    <!-- ========================================================================= -->
    <div id="descanMainWrapper" class="descan-main-wrapper">

        <!-- TOP STICKY HEADER BAR -->
        <header class="sticky top-0 z-30 bg-[#FFFCFA]/95 border-b border-[#E8CDD5] shadow-2xs backdrop-blur-md">
            <div class="px-4 sm:px-6 lg:px-8 py-2.5 sm:py-3 flex items-center justify-between">
                
                <!-- Sisi Kiri: Tombol Hamburger Mobile & Breadcrumbs -->
                <div class="flex items-center gap-3">
                    <button type="button" onclick="toggleDescanSidebar()" class="lg:hidden p-2 rounded-xl text-[#5A1833] hover:text-[#7A0C3C] hover:bg-[#FFF1F2] transition cursor-pointer" title="Buka Sidebar Menu">
                        <i class="bi bi-list text-xl"></i>
                    </button>

                    <div>
                        <div class="flex items-center gap-2 text-[11px] text-slate-500 font-semibold uppercase tracking-wider">
                            <span>Master Admin Desa Cantik</span>
                            <span>•</span>
                            <span id="breadcrumbCurrentTab" class="text-[#7A0C3C] font-bold">1. Supervisi 6 Desa Binaan</span>
                        </div>
                        <div class="text-sm sm:text-base font-black text-slate-900 tracking-tight leading-tight">
                            Badan Pusat Statistik Kabupaten Kolaka Utara
                        </div>
                    </div>
                </div>

                <!-- Sisi Kanan: Tautan Cepat & Profil Ringkas -->
                <div class="flex items-center gap-2 sm:gap-2.5">
                    <a href="/descan" target="_blank" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#F7F3EF] hover:bg-[#FFF1F2] border border-[#E8CDD5] text-[#5A1833] font-bold text-xs transition" title="Buka Portal Publik Desa Cantik">
                        <i class="bi bi-box-arrow-up-right text-xs text-[#7A0C3C]"></i>
                        <span>Portal DESCAN</span>
                    </a>

                    <a href="/admin" target="_blank" class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-[#FFF1F2] hover:bg-[#FCE7F3] border border-[#FDA4AF]/70 text-[#7A0C3C] font-bold text-xs transition" title="Buka Portal Eksekutif Desa Madani (133 Desa)">
                        <i class="bi bi-diagram-3-fill text-xs text-[#9F1239]"></i>
                        <span>Portal Desa Madani (133 Desa)</span>
                    </a>

                    <div class="flex items-center gap-2 pl-2 border-l border-[#E8CDD5] text-xs">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#5A1833] to-[#7A0C3C] text-white font-black flex items-center justify-center text-xs shadow-xs">
                            BPS
                        </div>
                        <div class="hidden xl:block text-left leading-tight">
                            <div class="font-bold text-slate-800 text-xs">Admin BPS Kolut</div>
                            <div class="text-[10px] text-[#7A0C3C] font-mono">admin@bps.go.id</div>
                        </div>
                        <button type="button" onclick="logoutMasterDescan()" class="p-2 rounded-xl text-slate-500 hover:text-[#7A0C3C] hover:bg-[#FFF1F2] transition cursor-pointer" title="Keluar">
                            <i class="bi bi-box-arrow-right text-sm"></i>
                        </button>
                    </div>
                </div>

            </div>
        </header>

        <!-- HERO KPI STRIP (PENGANTAR & 5 KARTU KPI) -->
        <section class="text-white p-4 sm:p-6 lg:p-7 border-b border-[#5A1833]/40 relative overflow-hidden bg-[#2B0917]">
            <img src="/images/desa-cantik-hero.jpg" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover opacity-35 scale-105 pointer-events-none select-none">
            <div class="absolute inset-0 bg-gradient-to-r from-[#2B0917]/95 via-[#5A1833]/88 to-[#7A0C3C]/85 pointer-events-none"></div>
            <div class="absolute inset-0 bg-[radial-gradient(#f1c40f_1px,transparent_1px)] [background-size:24px_24px] opacity-15 pointer-events-none"></div>

            <div class="relative z-10 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-[#38bdf8] border border-white/20 text-[11px] font-bold mb-1.5 backdrop-blur-md">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>PUSAT PEMBINAAN STATISTIK SEKTORAL KABUPATEN KOLAKA UTARA</span>
                        </div>
                        <h1 class="text-xl sm:text-2xl font-black text-white tracking-tight">
                            Dashboard Master Admin <span class="text-[#f1c40f]">Desa Cantik</span>
                        </h1>
                        <p class="text-xs text-rose-100/90 max-w-2xl leading-relaxed mt-0.5">
                            Pusat kendali resmi Badan Pusat Statistik (BPS) Kabupaten Kolaka Utara untuk memantau, membina, dan memvalidasi literasi data serta sertifikasi agen statistik 6 desa percontohan (Kecamatan Kodeoha &amp; Kecamatan Tiwu).
                        </p>
                    </div>

                    <!-- Shortcut Pills di Header -->
                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <button type="button" onclick="switchDescanMasterTab('desa')" class="px-3.5 py-1.5 rounded-full bg-[#f1c40f] hover:bg-amber-300 text-[#2B0917] font-black text-xs transition shadow-sm flex items-center gap-1.5 cursor-pointer">
                            <i class="bi bi-buildings"></i>
                            <span>6 Desa</span>
                        </button>
                        <button type="button" onclick="switchDescanMasterTab('agen')" class="px-3.5 py-1.5 rounded-full bg-[#7A0C3C] hover:bg-[#9F1239] border border-[#FDA4AF]/40 text-white font-bold text-xs transition shadow-sm flex items-center gap-1.5 cursor-pointer">
                            <i class="bi bi-award-fill text-[#f1c40f]"></i>
                            <span>24 Agen</span>
                        </button>
                        <button type="button" onclick="switchDescanMasterTab('video')" class="px-3.5 py-1.5 rounded-full bg-white/15 hover:bg-white/25 border border-white/25 text-white font-bold text-xs transition flex items-center gap-1.5 cursor-pointer backdrop-blur-md">
                            <i class="bi bi-play-circle-fill text-[#f1c40f]"></i>
                            <span>Video</span>
                        </button>
                    </div>
                </div>

                <!-- 5 KPI RINGKASAN RESMI BINAAN -->
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3 pt-1">
                    
                    <!-- 1. Desa Binaan -->
                    <div class="bg-white/10 backdrop-blur-md border border-[#FDA4AF]/25 rounded-xl p-3 shadow-sm hover:bg-white/15 transition">
                        <div class="flex items-center justify-between text-[#f1c40f] mb-0.5">
                            <span class="text-[9.5px] font-extrabold uppercase tracking-wider">Desa Binaan</span>
                            <i class="bi bi-houses-fill text-sm"></i>
                        </div>
                        <div class="text-xl sm:text-2xl font-black text-white font-mono">{{ $totDesa }} Desa</div>
                        <div class="text-[10px] text-rose-100/80">Kodeoha &amp; Tiwu</div>
                    </div>

                    <!-- 2. Penduduk Binaan -->
                    <div class="bg-white/10 backdrop-blur-md border border-[#FDA4AF]/25 rounded-xl p-3 shadow-sm hover:bg-white/15 transition">
                        <div class="flex items-center justify-between text-[#FDA4AF] mb-0.5">
                            <span class="text-[9.5px] font-extrabold uppercase tracking-wider">Populasi Binaan</span>
                            <i class="bi bi-people-fill text-sm"></i>
                        </div>
                        <div class="text-xl sm:text-2xl font-black text-white font-mono">{{ number_format($totPop, 0, ',', '.') }}</div>
                        <div class="text-[10px] text-rose-100/80">{{ number_format($totKK, 0, ',', '.') }} Kepala Keluarga</div>
                    </div>

                    <!-- 3. Total IKM Binaan -->
                    <div class="bg-white/10 backdrop-blur-md border border-[#FDA4AF]/25 rounded-xl p-3 shadow-sm hover:bg-white/15 transition">
                        <div class="flex items-center justify-between text-[#f1c40f] mb-0.5">
                            <span class="text-[9.5px] font-extrabold uppercase tracking-wider">Industri Kecil (IKM)</span>
                            <i class="bi bi-buildings-fill text-sm"></i>
                        </div>
                        <div class="text-xl sm:text-2xl font-black text-white font-mono">{{ $totIKM }} Unit</div>
                        <div class="text-[10px] text-rose-100/80">Kakao, Teri, Cengkeh, dsb.</div>
                    </div>

                    <!-- 4. Agen Terdaftar -->
                    <div class="bg-white/10 backdrop-blur-md border border-[#FDA4AF]/25 rounded-xl p-3 shadow-sm hover:bg-white/15 transition">
                        <div class="flex items-center justify-between text-[#38bdf8] mb-0.5">
                            <span class="text-[9.5px] font-extrabold uppercase tracking-wider">Agen Statistik</span>
                            <i class="bi bi-person-badge-fill text-sm"></i>
                        </div>
                        <div class="text-xl sm:text-2xl font-black text-white font-mono">{{ $totAgen }} Agen</div>
                        <div class="text-[10px] text-rose-100/80">4 Agen Tiap Desa Binaan</div>
                    </div>

                    <!-- 5. Status Evaluasi & Kelulusan -->
                    <div class="col-span-2 sm:col-span-1 bg-white/10 backdrop-blur-md border border-[#FDA4AF]/25 rounded-xl p-3 shadow-sm hover:bg-white/15 transition">
                        <div class="flex items-center justify-between text-emerald-300 mb-0.5">
                            <span class="text-[9.5px] font-extrabold uppercase tracking-wider">Tingkat Kelulusan</span>
                            <i class="bi bi-patch-check-fill text-sm"></i>
                        </div>
                        <div class="text-xl sm:text-2xl font-black text-white font-mono">100%</div>
                        <div class="text-[10px] text-emerald-300 font-semibold">Memenuhi Passing Grade</div>
                    </div>

                </div>
            </div>
        </section>

        <!-- KONTEN TAB UTAMA MASTER ADMIN BPS -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">

        <!-- ===================================================================== -->
        <!-- TAB 1: SUPERVISI 6 DESA BINAAN (BENTO GRID 6 DESA DENGAN ONE-CLICK LOGIN) -->
        <!-- ===================================================================== -->
        <section id="masterTabContent-desa" class="space-y-6">
            
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#FFFCFA] p-5 rounded-2xl border border-[#E8CDD5] shadow-xs">
                <div>
                    <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                        <i class="bi bi-buildings-fill text-[#7A0C3C]"></i>
                        <span>Daftar 6 Desa Binaan Prioritas Desa Cantik 2026</span>
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Klik <strong>"Buka Dashboard Desa"</strong> untuk langsung mengakses ruang kerja operasional desa binaan secara real-time sebagai Pembina BPS.
                    </p>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FFF1F2] text-[#7A0C3C] border border-[#FDA4AF]/70 font-bold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>6 Desa Terverifikasi BPS</span>
                    </span>
                </div>
            </div>

            <!-- Grid 6 Kartu Desa Binaan -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($desaList as $d)
                <div class="bg-[#FFFCFA] rounded-2xl border border-[#E8CDD5] hover:border-[#BE185D]/50 overflow-hidden shadow-sm hover:shadow-md transition-all flex flex-col justify-between group">
                    
                    <div>
                        <!-- Header Gambar Desa & Tag Kecamatan -->
                        <div class="relative h-44 overflow-hidden bg-[#2B0917]">
                            <img src="{{ $d['foto'] }}" onerror="this.src='/images/desa/kamisi.jpg'" alt="{{ $d['nama'] }}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#2B0917]/95 via-[#5A1833]/35 to-transparent flex flex-col justify-between p-4">
                                <div class="flex items-center justify-between">
                                    <span class="px-2.5 py-0.5 rounded-full bg-white/20 backdrop-blur-md text-white text-[10px] font-bold border border-white/30 uppercase tracking-wider">
                                        Kecamatan {{ $d['kecamatan'] }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-[#7A0C3C]/85 border border-[#FDA4AF]/40 backdrop-blur-md text-white text-[10px] font-extrabold shadow-xs">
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
                            <div class="text-xs text-slate-600 bg-[#FFF9FA] p-2.5 rounded-xl border border-[#E8CDD5]/70 flex items-start gap-2">
                                <i class="bi bi-star-fill text-amber-500 shrink-0 mt-0.5 text-xs"></i>
                                <span class="leading-relaxed"><strong>Potensi:</strong> {{ $d['komoditas'] }}</span>
                            </div>

                            <div class="grid grid-cols-3 gap-2 text-center text-xs">
                                <div class="p-2 rounded-xl bg-[#FFF9FA] border border-[#E8CDD5]/70">
                                    <div class="text-[10px] text-slate-400 font-bold uppercase">Penduduk</div>
                                    <div class="font-extrabold text-slate-800 text-sm font-mono mt-0.5">{{ number_format($d['penduduk'], 0, ',', '.') }}</div>
                                    <div class="text-[9px] text-slate-400">{{ $d['kk'] }} KK</div>
                                </div>
                                <div class="p-2 rounded-xl bg-[#FFF9FA] border border-[#E8CDD5]/70">
                                    <div class="text-[10px] text-slate-400 font-bold uppercase">IMK</div>
                                    <div class="font-extrabold text-amber-600 text-sm font-mono mt-0.5">{{ $d['imk'] }} Unit</div>
                                    <div class="text-[9px] text-slate-400">Usaha Mikro</div>
                                </div>
                                <div class="p-2 rounded-xl bg-[#FFF9FA] border border-[#E8CDD5]/70">
                                    <div class="text-[10px] text-slate-400 font-bold uppercase">Kemiskinan</div>
                                    <div class="font-extrabold text-[#7A0C3C] text-sm font-mono mt-0.5">{{ $d['kemiskinan'] }}</div>
                                    <div class="text-[9px] text-slate-400">{{ $d['stunting'] }}</div>
                                </div>
                            </div>

                            <!-- Progres Tahapan Pembinaan BPS -->
                            <div>
                                <div class="flex items-center justify-between text-xs font-semibold mb-1">
                                    <span class="text-slate-600">Progres Pembinaan BPS</span>
                                    <span class="text-[#7A0C3C] font-bold">{{ $d['progres'] }}%</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-[#FFF1F2] overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-[#5A1833] via-[#7A0C3C] to-[#BE185D] rounded-full" style="width: {{ $d['progres'] }}%;"></div>
                                </div>
                            </div>

                            <!-- Aparatur & Agen -->
                            <div class="flex items-center justify-between text-xs text-slate-500 pt-1 border-t border-[#E8CDD5]/60">
                                <div class="truncate max-w-[160px]" title="Kepala Desa: {{ $d['kades'] }}">
                                    <i class="bi bi-person-fill text-[#9F1239]"></i>
                                    <span class="font-medium">{{ $d['kades'] }}</span>
                                </div>
                                <div class="font-semibold text-[#7A0C3C]">
                                    {{ $d['agenCount'] }} Agen Terverifikasi
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi BPS (Supervisi & One-Click Impersonate) -->
                    <div class="p-4 pt-0 space-y-2">
                        <a href="/descan/menu?desa={{ $d['slug'] }}&menu=dashboard" class="w-full py-2.5 px-3 rounded-xl bg-gradient-to-r from-[#5A1833] to-[#7A0C3C] hover:from-[#7A0C3C] hover:to-[#9F1239] text-white font-bold text-xs transition flex items-center justify-center gap-2 shadow-sm cursor-pointer">
                            <span>Buka Dashboard Desa {{ $d['nama'] }}</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <a href="/descan/menu?desa={{ $d['slug'] }}&menu=profil" class="py-2 px-2.5 rounded-xl bg-[#F7F3EF] hover:bg-[#FFF1F2] border border-[#E8CDD5] text-[#5A1833] font-semibold text-center transition">
                                Monografi Data
                            </a>
                            <a href="/descan/menu?desa={{ $d['slug'] }}&menu=pretest" class="py-2 px-2.5 rounded-xl bg-[#F7F3EF] hover:bg-[#FFF1F2] border border-[#E8CDD5] text-[#5A1833] font-semibold text-center transition">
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
            
            <div class="bg-[#FFFCFA] p-6 rounded-2xl border border-[#E8CDD5] shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E8CDD5]/70">
                    <div>
                        <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                            <i class="bi bi-file-earmark-spreadsheet-fill text-[#7A0C3C]"></i>
                            <span>Rekapitulasi Data Potensi Desa (PODES 2025) - 6 Desa Binaan</span>
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Data sinkron dari 9 instrumen PODES 2025 BPS Kabupaten Kolaka Utara yang telah divalidasi oleh Tim Pembina BPS.
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-[#F7F3EF] hover:bg-[#FFF1F2] border border-[#E8CDD5] text-[#5A1833] font-bold text-xs transition flex items-center gap-1.5 cursor-pointer">
                            <i class="bi bi-printer"></i>
                            <span>Cetak Laporan</span>
                        </button>
                        <button type="button" onclick="alert('Data PODES 6 Desa Binaan berhasil diunduh dalam format resmi BPS.')" class="px-3.5 py-2 rounded-xl bg-[#5A1833] hover:bg-[#7A0C3C] text-white font-bold text-xs transition flex items-center gap-1.5 cursor-pointer shadow-xs">
                            <i class="bi bi-file-earmark-excel"></i>
                            <span>Ekspor Data</span>
                        </button>
                    </div>
                </div>

                <!-- Tabel Data Rekap PODES 6 Desa Binaan -->
                <div class="overflow-x-auto mt-4">
                    <table class="w-full text-left text-xs text-slate-700 border-collapse">
                        <thead>
                            <tr class="bg-[#FFF1F2]/75 text-[#5A1833] uppercase text-[10px] tracking-wider font-extrabold border-b border-[#E8CDD5]">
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
                        <tbody class="divide-y divide-[#E8CDD5]/50">
                            @foreach($desaList as $d)
                            <tr class="hover:bg-[#FFF9FA] transition">
                                <td class="p-3 font-bold text-slate-900">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full bg-[#7A0C3C]"></span>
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
                                    <span class="px-2.5 py-1 rounded-full bg-[#FFF1F2] text-[#7A0C3C] font-extrabold text-[10px] border border-[#FDA4AF]/70">
                                        ✓ Terverifikasi BPS
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-[#FFF1F2]/50 font-bold text-slate-900 border-t-2 border-[#E8CDD5]">
                                <td class="p-3 uppercase" colspan="2">Total 6 Desa Binaan</td>
                                <td class="p-3 text-right font-mono text-[#7A0C3C]">{{ number_format($totPop, 0, ',', '.') }} Jiwa</td>
                                <td class="p-3 text-right font-mono text-[#7A0C3C]">{{ number_format($totKK, 0, ',', '.') }} KK</td>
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
            
            <div class="bg-[#FFFCFA] p-6 rounded-2xl border border-[#E8CDD5] shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E8CDD5]/70">
                    <div>
                        <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                            <i class="bi bi-award-fill text-[#7A0C3C]"></i>
                            <span>Daftar 24 Agen Statistik Resmi 6 Desa Binaan</span>
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Aparatur dan pemuda desa yang telah melalui pembinaan literasi data, evaluasi pre-test/post-test, dan sertifikasi resmi BPS.
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <select id="filterAgenDesa" onchange="filterAgenByDesa(this.value)" class="py-2 px-3 rounded-xl border border-[#E8CDD5] bg-white text-xs font-bold text-[#5A1833] focus:outline-none focus:ring-2 focus:ring-[#7A0C3C]">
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
                            <tr class="bg-[#FFF1F2]/75 text-[#5A1833] uppercase text-[10px] tracking-wider font-extrabold border-b border-[#E8CDD5]">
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
            
            <div class="bg-[#FFFCFA] p-6 rounded-2xl border border-[#E8CDD5] shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E8CDD5]/70">
                    <div>
                        <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                            <i class="bi bi-play-circle-fill text-[#7A0C3C]"></i>
                            <span>Pusat Video Microlearning Pembinaan Statistik Sektoral</span>
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Kurikulum digital 4 seri resmi BPS Kabupaten Kolaka Utara untuk pembinaan Agen Statistik Desa Mandiri.
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-[#FFF1F2] text-[#7A0C3C] border border-[#FDA4AF]/70 text-xs font-bold w-fit">
                        4 Seri Modul Lengkap
                    </span>
                </div>

                <!-- Video Player & Playlist Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-6 items-start">
                    
                    <!-- Sisi Kiri: Video Player Utama -->
                    <div class="lg:col-span-8 bg-[#2B0917] rounded-2xl overflow-hidden shadow-xl border border-[#5A1833]">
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
                                <p id="masterVidCurrentDesc" class="text-xs text-rose-100/80 mt-1">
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
                    <div class="lg:col-span-4 bg-[#FFF9FA] p-4 rounded-2xl border border-[#E8CDD5] space-y-3">
                        <div class="flex items-center justify-between pb-2 border-b border-[#E8CDD5]/70">
                            <h4 class="font-bold text-xs text-[#5A1833] uppercase tracking-wider">Daftar Modul (Playlist)</h4>
                            <span class="text-[11px] font-semibold text-[#7A0C3C]">4 Seri Tersedia</span>
                        </div>

                        <div class="space-y-2">
                            <!-- Seri 1 -->
                            <div onclick="selectMasterVideo(0)" id="masterPlayItem-0" class="p-3 rounded-xl bg-[#FFF1F2] border-2 border-[#7A0C3C] text-slate-900 cursor-pointer transition shadow-2xs">
                                <div class="flex items-center justify-between text-[10px] font-bold text-[#7A0C3C]">
                                    <span>SERI 1 (SEDANG DIPUTAR)</span>
                                    <span>4 Menit</span>
                                </div>
                                <div class="font-bold text-xs mt-0.5">1. Profil &amp; Pengenalan Desa Cantik</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">BPS Kabupaten Kolaka Utara</div>
                            </div>

                            <!-- Seri 2 -->
                            <div onclick="selectMasterVideo(1)" id="masterPlayItem-1" class="p-3 rounded-xl bg-white border border-[#E8CDD5] hover:border-[#BE185D] text-slate-900 cursor-pointer transition shadow-2xs">
                                <div class="flex items-center justify-between text-[10px] font-bold text-slate-500">
                                    <span>SERI 2</span>
                                    <span>6 Menit</span>
                                </div>
                                <div class="font-bold text-xs mt-0.5">2. Konsep Dasar Statistik Sektoral</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">Standarisasi Metadata &amp; Variabel</div>
                            </div>

                            <!-- Seri 3 -->
                            <div onclick="selectMasterVideo(2)" id="masterPlayItem-2" class="p-3 rounded-xl bg-white border border-[#E8CDD5] hover:border-[#BE185D] text-slate-900 cursor-pointer transition shadow-2xs">
                                <div class="flex items-center justify-between text-[10px] font-bold text-slate-500">
                                    <span>SERI 3</span>
                                    <span>8 Menit</span>
                                </div>
                                <div class="font-bold text-xs mt-0.5">3. Tata Cara Pengisian Data PODES 2025</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">9 Instrumen Verifikasi Lapangan</div>
                            </div>

                            <!-- Seri 4 -->
                            <div onclick="selectMasterVideo(3)" id="masterPlayItem-3" class="p-3 rounded-xl bg-white border border-[#E8CDD5] hover:border-[#BE185D] text-slate-900 cursor-pointer transition shadow-2xs">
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
            
            <div class="bg-[#FFFCFA] p-6 rounded-2xl border border-[#E8CDD5] shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-[#E8CDD5]/70">
                    <div>
                        <h2 class="text-lg font-black text-slate-900 tracking-tight flex items-center gap-2">
                            <i class="bi bi-journal-check text-[#7A0C3C]"></i>
                            <span>Catatan &amp; Riwayat Pembinaan Lapangan BPS</span>
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Dokumentasi pelaksanaan bimbingan teknis statistik sektoral BPS Kabupaten Kolaka Utara ke desa binaan.
                        </p>
                    </div>
                    <button type="button" onclick="showNewLogModal()" class="px-3.5 py-2 rounded-xl bg-[#5A1833] hover:bg-[#7A0C3C] text-white font-bold text-xs transition flex items-center gap-1.5 cursor-pointer shadow-xs">
                        <i class="bi bi-plus-circle"></i>
                        <span>Tambah Catatan Supervisi</span>
                    </button>
                </div>

                <!-- Timeline Log Supervisi -->
                <div class="space-y-4 mt-6">
                    
                    <div class="p-4 rounded-2xl bg-[#FFF9FA] border border-[#E8CDD5] flex flex-col md:flex-row md:items-start justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[10px]">Desa Kamisi (Kodeoha)</span>
                                <span class="text-xs text-slate-400">• 24 November 2026</span>
                            </div>
                            <h4 class="font-bold text-sm text-slate-900">Bimbingan Teknis Standarisasi Metadata &amp; Validasi Data PODES</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Tim BPS melakukan asistensi tatap muka bersama 4 Agen Statistik Desa Kamisi. Seluruh 9 berkas PODES berhasil divalidasi dengan status 100% konsisten.
                            </p>
                            <div class="text-[11px] text-[#7A0C3C] font-semibold pt-1">
                                Tim Pembina BPS: Muh. Risal, S.St &amp; Tim Statistik Sosial BPS Kolaka Utara
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-xs shrink-0 self-start">
                            ✓ Terlaksana
                        </span>
                    </div>

                    <div class="p-4 rounded-2xl bg-[#FFF9FA] border border-[#E8CDD5] flex flex-col md:flex-row md:items-start justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-full bg-[#FFF1F2] text-[#7A0C3C] font-extrabold text-[10px]">Desa Lapolu (Tiwu)</span>
                                <span class="text-xs text-slate-400">• 20 November 2026</span>
                            </div>
                            <h4 class="font-bold text-sm text-slate-900">Verifikasi Lapangan Klaster 75 IKM &amp; Uji Coba Pengisian Web Desa</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Pendampingan langsung penginputan potensi industri kecil menengah dan data monografi spasial desa. Hasil evaluasi post-test agen mencapai rata-rata 86.
                            </p>
                            <div class="text-[11px] text-[#7A0C3C] font-semibold pt-1">
                                Tim Pembina BPS: Tim Neraca Wilayah &amp; Analisis Statistik BPS Kolut
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-xs shrink-0 self-start">
                            ✓ Terlaksana
                        </span>
                    </div>

                    <div class="p-4 rounded-2xl bg-[#FFF9FA] border border-[#E8CDD5] flex flex-col md:flex-row md:items-start justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 font-extrabold text-[10px]">Kelurahan Mala-Mala (Kodeoha)</span>
                                <span class="text-xs text-slate-400">• 17 November 2026</span>
                            </div>
                            <h4 class="font-bold text-sm text-slate-900">Uji Publik Data Sektoral &amp; Evaluasi Sertifikasi Agen Statistik</h4>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                Pemeriksaan kelengkapan registrasi desa dan uji pemahaman aparatur kelurahan. 4 Agen dinyatakan Kompeten dengan nilai rata-rata 95.
                            </p>
                            <div class="text-[11px] text-[#7A0C3C] font-semibold pt-1">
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

        </main>

        <!-- ========================================================================= -->
        <!-- FOOTER RESMI BPS KABUPATEN KOLAKA UTARA -->
        <!-- ========================================================================= -->
        <footer class="bg-[#FFFCFA] border-t border-[#E8CDD5] text-slate-500 text-xs py-5 px-4 sm:px-6 lg:px-8 mt-auto shadow-2xs">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3 text-center sm:text-left">
                <div>
                    © {{ date('Y') }} <strong>Badan Pusat Statistik Kabupaten Kolaka Utara</strong> • Program Desa Cinta Statistik (Desa Cantik).
                </div>
                <div class="flex items-center gap-3 text-[11px] font-semibold text-slate-500">
                    <a href="/descan" class="hover:text-[#7A0C3C] transition">Portal DESCAN</a>
                    <span>•</span>
                    <a href="/admin" class="hover:text-[#7A0C3C] transition">Desa Madani (133 Desa)</a>
                    <span>•</span>
                    <a href="https://kolutkab.bps.go.id" target="_blank" class="hover:text-[#7A0C3C] transition">Website BPS Kolut</a>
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
            'desa': '1. Supervisi 6 Desa Binaan',
            'podes': '2. Verifikasi Data Monografi & PODES',
            'agen': '3. Manajemen 24 Agen & Sertifikat',
            'video': '4. Modul Video Microlearning BPS',
            'log': '5. Catatan Supervisi Lapangan'
        };

        function switchDescanMasterTab(tabKey) {
            const tabs = ['desa', 'podes', 'agen', 'video', 'log'];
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

            const breadcrumbEl = document.getElementById('breadcrumbCurrentTab');
            if (breadcrumbEl && TAB_NAMES[tabKey]) {
                breadcrumbEl.textContent = TAB_NAMES[tabKey];
            }

            if (tabKey === 'agen') {
                renderAgenTable('all');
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
                <tr class="hover:bg-[#FFF9FA] transition">
                    <td class="p-3 text-slate-400 font-mono">${idx + 1}</td>
                    <td class="p-3">
                        <div class="font-bold text-slate-900">${a.nama}</div>
                    </td>
                    <td class="p-3">
                        <span class="font-semibold text-[#5A1833]">${a.desaName}</span>
                    </td>
                    <td class="p-3 text-slate-600">${a.peran}</td>
                    <td class="p-3 text-center font-mono font-bold text-slate-600">${a.pre}</td>
                    <td class="p-3 text-center font-mono font-black text-[#7A0C3C] bg-[#FFF1F2]/60">${a.post}</td>
                    <td class="p-3 text-center">
                        <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 font-extrabold text-[10px]">
                            ✓ ${a.status} (85+)
                        </span>
                    </td>
                    <td class="p-3 text-center font-mono text-[11px] text-slate-500">${a.noCert}</td>
                    <td class="p-3 text-center">
                        <button type="button" onclick="openSertifikatModal('${a.nama}', '${a.desaName}', '${a.noCert}')" class="px-2.5 py-1 rounded-lg bg-[#FFF1F2] hover:bg-[#FCE7F3] text-[#7A0C3C] border border-[#FDA4AF] font-bold text-[11px] transition cursor-pointer shadow-2xs">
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
                        item.className = 'p-3 rounded-xl bg-[#FFF1F2] border-2 border-[#7A0C3C] text-slate-900 cursor-pointer transition shadow-2xs';
                        const badge = item.querySelector('span');
                        if (badge) {
                            badge.textContent = `SERI ${i + 1} (SEDANG DIPUTAR)`;
                            badge.parentElement.className = 'flex items-center justify-between text-[10px] font-bold text-[#7A0C3C]';
                        }
                    } else {
                        item.className = 'p-3 rounded-xl bg-white border border-[#E8CDD5] hover:border-[#BE185D] text-slate-900 cursor-pointer transition shadow-2xs';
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

        function logoutMasterDescan() {
            if (confirm("Apakah Anda yakin ingin keluar dari Master Admin Desa Cantik?")) {
                if (typeof clearDescanAuth === 'function') {
                    clearDescanAuth();
                }
                window.location.href = "/descan/login";
            }
        }

        // Initial setup on DOM ready
        document.addEventListener('DOMContentLoaded', () => {
            renderAgenTable('all');

            const params = new URLSearchParams(window.location.search);
            const tabParam = params.get('tab');
            if (tabParam && ['desa', 'podes', 'agen', 'video', 'log'].includes(tabParam)) {
                switchDescanMasterTab(tabParam);
            }
        });
    </script>
</body>
</html>
