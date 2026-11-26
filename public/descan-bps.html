<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Admin BPS - Pembinaan & Verifikasi Data Desa Cantik Kolaka Utara</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Chart.js CDN for Interactive Data Visualization -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
                        theme: {
                            forest: '#246B45',
                            primary: '#38875B',
                            deep: '#194D35',
                            mint: '#DCEFE3',
                            sage: '#A8C8B1',
                            bpsBg: '#F5F9F6',
                            bpsCard: '#FFFFFF',
                            bpsBorder: '#E1EAE3',
                            bpsText: '#24352B',
                            bpsMuted: '#6B7D71'
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Auth & Shared Repository DESCAN -->
    <script src="/js/descan-auth.js"></script>

    <style>
        :root {
            --bps-forest: #246B45;
            --bps-primary: #38875B;
            --bps-deep: #194D35;
            --bps-mint: #DCEFE3;
            --bps-sage: #A8C8B1;
            --bps-bg: #F5F9F6;
            --bps-card: #FFFFFF;
            --bps-border: #E1EAE3;
            --bps-text: #24352B;
            --bps-muted: #6B7D71;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #F5F9F6;
            color: #24352B;
            overflow-x: hidden;
        }
        .bps-card {
            background: #FFFFFF;
            border-radius: 1.25rem;
            border: 1px solid #E1EAE3;
            box-shadow: 0 4px 20px -2px rgba(25, 77, 53, 0.05);
            transition: all 0.2s ease;
        }
        .bps-card:hover {
            box-shadow: 0 8px 30px -4px rgba(25, 77, 53, 0.08);
            border-color: #A8C8B1;
        }
        
        /* Sidebar Navigation Item Styling (Executive Green Sidebar) */
        .sidebar-nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            padding: 0.75rem 0.9rem;
            border-radius: 0.85rem;
            font-size: 0.8125rem;
            font-weight: 700;
            color: #E1EAE3;
            background: transparent;
            border: 1px solid transparent;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            cursor: pointer;
            text-align: left;
        }
        .sidebar-nav-item:hover {
            background: rgba(220, 239, 227, 0.12);
            color: #FFFFFF;
            border-color: rgba(220, 239, 227, 0.2);
            transform: translateX(3px);
        }
        .sidebar-nav-item.active {
            background: #246B45;
            color: #FFFFFF !important;
            border-color: #38875B;
            box-shadow: 0 4px 14px rgba(25, 77, 53, 0.3);
        }
        .sidebar-nav-item.active .nav-icon {
            color: #DCEFE3 !important;
        }
        .sidebar-nav-item.active .nav-badge {
            background: #DCEFE3 !important;
            color: #194D35 !important;
            border-color: #A8C8B1 !important;
        }

        .badge-ice, .badge-mint {
            background: #DCEFE3;
            color: #194D35;
            border: 1px solid #A8C8B1;
        }
        .badge-rose {
            background: #FFF1F2;
            color: #9F1239;
            border: 1px solid #FECDD3;
        }
        .badge-amber {
            background: #FEF3C7;
            color: #92400E;
            border: 1px solid #FDE68A;
        }
        .badge-emerald {
            background: #DCEFE3;
            color: #194D35;
            border: 1px solid #A8C8B1;
        }

        /* Filter Tab Pills */
        .filter-pill {
            padding: 0.45rem 0.9rem;
            border-radius: 0.75rem;
            font-size: 0.75rem;
            font-weight: 700;
            transition: all 0.2s ease;
            cursor: pointer;
            border: 1px solid #E1EAE3;
            background: #FFFFFF;
            color: #6B7D71;
        }
        .filter-pill:hover {
            border-color: #A8C8B1;
            color: #246B45;
            background: #F5F9F6;
        }
        .filter-pill.active {
            background: #246B45;
            color: #FFFFFF;
            border-color: #246B45;
            box-shadow: 0 2px 8px rgba(36, 107, 69, 0.25);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-[#F8FAFC]">

    <!-- ============================================================== -->
    <!-- TOP NAVIGATION BAR (HANYA LOGO, TULISAN ADMIN BPS, & KELUAR)   -->
    <!-- ============================================================== -->
    <header class="sticky top-0 z-40 bg-white border-b border-[#E1EAE3] shadow-xs">
        <div class="w-full px-4 sm:px-6 lg:px-8 h-18 flex items-center justify-between gap-4">
            
            <!-- Left: Toggle Sidebar (Mobile) + Logo Pemkab & BPS + Tulisan Admin BPS -->
            <div class="flex items-center gap-3 sm:gap-4">
                <!-- Mobile Hamburger Toggle -->
                <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl bg-[#F5F9F6] hover:bg-[#DCEFE3] text-[#24352B] transition cursor-pointer" title="Buka Menu Sidebar">
                    <i class="bi bi-list text-xl"></i>
                </button>

                <!-- Logos & Title -->
                <a href="/descan" class="flex items-center gap-3 group" title="Kembali ke Beranda Desa Cantik">
                    <div class="flex items-center gap-2">
                        <img src="/images/logo_kolaka_utara.png" alt="Pemkab Kolaka Utara" class="h-9 w-auto object-contain drop-shadow-xs" title="Pemerintah Kabupaten Kolaka Utara">
                        <div class="h-7 w-[1.5px] bg-[#E1EAE3]"></div>
                        <img src="/images/logo_bps.png" alt="Logo BPS" class="h-9 w-auto object-contain drop-shadow-xs" title="Badan Pusat Statistik">
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-sm sm:text-base font-black tracking-tight text-[#194D35] uppercase">Admin BPS</span>
                            <span class="hidden sm:inline-flex px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-[#DCEFE3] text-[#194D35] border border-[#A8C8B1]">KAB. KOLAKA UTARA</span>
                        </div>
                        <p class="text-[11px] text-[#6B7D71] font-medium hidden sm:block">Pembina Statistik Sektoral Desa Cantik 2026</p>
                    </div>
                </a>
            </div>

            <!-- Right: Admin Status & Tombol Keluar (Logout) -->
            <div class="flex items-center gap-3">
                <div id="bpsHeaderSessionStatus" class="hidden md:flex items-center gap-2.5 px-3 py-1.5 rounded-xl bg-[#DCEFE3] border border-[#A8C8B1]">
                    <span class="w-2 h-2 rounded-full bg-[#38875B] animate-pulse"></span>
                    <span class="text-xs font-extrabold text-[#194D35]">Sesi Admin BPS Aktif</span>
                </div>

                <button type="button" onclick="logoutAdminBps()" class="px-3.5 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-black transition-all cursor-pointer flex items-center gap-2 shadow-2xs hover:shadow-xs" title="Keluar dari Portal Admin BPS">
                    <i class="bi bi-box-arrow-right text-sm"></i>
                    <span>Keluar</span>
                </button>
            </div>
        </div>
    </header>

    <!-- ============================================================== -->
    <!-- DEDICATED LOGIN GATE BPS (WAJIB MASUKKAN SANDI SEPERTI OPERATOR) -->
    <!-- ============================================================== -->
    <div id="bpsLoginGate" class="w-full max-w-md mx-auto px-4 py-8 sm:py-16 my-auto flex-1 flex flex-col justify-center animate-in fade-in duration-200">
        <div class="bg-white rounded-3xl shadow-2xl border border-[#E1EAE3] overflow-hidden">
            
            <!-- Header Banner -->
            <div class="bg-gradient-to-r from-[#194D35] via-[#246B45] to-[#38875B] text-white p-6 relative">
                <div class="flex items-center gap-2 text-[10px] font-black tracking-widest uppercase text-[#DCEFE3]">
                    <span class="w-2 h-2 rounded-full bg-[#A8C8B1] animate-pulse"></span>
                    <span>Autentikasi Sandi Pembina • BPS DESCAN</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-black text-white mt-1">
                    Login Akses Admin BPS
                </h2>
                <p class="text-xs text-[#E1EAE3] mt-1 leading-relaxed">
                    Masukkan email dan kata sandi resmi pembina BPS Kolaka Utara untuk membuka modul monitoring 6 desa, verifikasi output, dan unggah materi/video edukasi.
                </p>
            </div>

            <!-- Target Identity Card & Form -->
            <div class="p-6 space-y-4">
                <div class="p-4 rounded-2xl bg-[#F5F9F6] border border-[#E1EAE3] flex items-center gap-3.5">
                    <img src="/images/logo_bps.png" alt="Logo BPS" class="w-14 h-14 rounded-2xl object-contain p-1.5 bg-white border border-[#E1EAE3] shadow-xs shrink-0">
                    <div>
                        <div class="flex items-center gap-2">
                            <h3 class="text-base font-black text-[#24352B] leading-tight">BPS Kolaka Utara</h3>
                            <span class="px-2 py-0.5 rounded-md bg-[#DCEFE3] text-[#194D35] text-[10px] font-extrabold border border-[#A8C8B1]">Pembina Resmi</span>
                        </div>
                        <p class="text-xs font-semibold text-[#6B7D71] mt-0.5">
                            Badan Pusat Statistik Kab. Kolaka Utara
                        </p>
                        <p class="text-[10px] text-[#A8C8B1] font-medium">
                            Program Desa Cantik (DESCAN) 2026
                        </p>
                    </div>
                </div>

                <!-- Form Input Password -->
                <form id="bpsGateLoginForm" onsubmit="handleBpsGateLogin(event)" class="space-y-4" autocomplete="off">
                    <div id="bpsGateErrorAlert" class="hidden p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2.5">
                        <i class="bi bi-exclamation-triangle-fill text-rose-600 text-sm"></i>
                        <span id="bpsGateErrorText" class="font-semibold">Kata sandi Admin BPS salah.</span>
                    </div>

                    <!-- Email Input (readonly default) -->
                    <div>
                        <label for="gateInputBpsEmail" class="block text-xs font-bold text-[#24352B] mb-1">
                            Email Akun Resmi BPS
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#6B7D71] text-xs">
                                <i class="bi bi-envelope-fill"></i>
                            </span>
                            <input type="email" id="gateInputBpsEmail" value="admin.bps@descan.bps.go.id" required class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-[#E1EAE3] text-xs font-semibold text-[#24352B] bg-[#F5F9F6] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#38875B]/20 focus:border-[#38875B] transition">
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label for="gateInputBpsPassword" class="block text-xs font-bold text-[#24352B] mb-1">
                            Kata Sandi (Password) Admin BPS
                        </label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-[#6B7D71] text-xs">
                                <i class="bi bi-lock-fill"></i>
                            </span>
                            <input type="password" id="gateInputBpsPassword" required placeholder="Masukkan kata sandi Admin BPS" class="w-full pl-9 pr-10 py-2.5 rounded-xl border border-[#E1EAE3] text-xs font-semibold text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#38875B]/20 focus:border-[#38875B] transition bg-white">
                            <button type="button" onclick="toggleBpsPasswordVisibility('gateInputBpsPassword')" class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#6B7D71] hover:text-[#24352B] text-xs cursor-pointer" title="Lihat/Sembunyikan Sandi">
                                <i id="gateBpsEyeIcon" class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full py-3 rounded-xl bg-gradient-to-r from-[#246B45] via-[#38875B] to-[#246B45] hover:from-[#194D35] hover:to-[#246B45] text-white font-black text-xs shadow-md hover:shadow-lg transition flex items-center justify-center gap-2 transform active:scale-98 cursor-pointer">
                        <span>Buka Portal Admin BPS Sekarang</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                </form>

                <!-- Helper Actions -->
                <div class="pt-2 flex items-center justify-between text-xs border-t border-[#E1EAE3]">
                    <button type="button" onclick="autofillBpsGate()" class="text-[#246B45] hover:underline font-bold text-[11px] cursor-pointer flex items-center gap-1">
                        <i class="bi bi-lightning-charge-fill text-amber-500"></i>
                        <span>Isi Sandi Otomatis</span>
                    </button>
                    <a href="/descan" class="text-[#6B7D71] hover:text-[#246B45] font-bold text-[11px] transition">
                        ← Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MAIN WORKSPACE LAYOUT: SIDEBAR (KIRI) + KONTEN UTAMA (KANAN)    -->
    <!-- ============================================================== -->
    <div id="bpsWorkspace" class="flex-1 flex w-full">

        <!-- BACKDROP OVERLAY FOR MOBILE SIDEBAR -->
        <div id="sidebarBackdrop" onclick="toggleSidebar(false)" class="fixed inset-0 z-40 bg-slate-950/50 backdrop-blur-xs hidden lg:hidden transition-opacity"></div>

        <!-- ============================================================== -->
        <!-- SIDEBAR RESMI ADMIN BPS (DESKTOP & MOBILE DRAWER)              -->
        <!-- ============================================================== -->
        <aside id="bpsSidebar" class="fixed inset-y-0 left-0 z-50 w-72 bg-gradient-to-b from-[#194D35] via-[#1A4B36] to-[#143B2A] text-white border-r border-[#153F2B] flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-300 ease-in-out shadow-xl lg:shadow-none">
            
            <!-- Sidebar Top: User Info & Nav Menu Items -->
            <div class="p-5 space-y-6 overflow-y-auto">
                
                <!-- Close Button on Mobile Drawer -->
                <div class="lg:hidden flex items-center justify-between pb-3 border-b border-white/10">
                    <div class="flex items-center gap-2">
                        <img src="/images/logo_bps.png" alt="Logo BPS" class="h-6 w-auto">
                        <span class="text-xs font-black text-white">MENU ADMIN BPS</span>
                    </div>
                    <button type="button" onclick="toggleSidebar(false)" class="p-1.5 rounded-lg text-white/60 hover:text-white bg-white/10">
                        <i class="bi bi-x-lg text-xs"></i>
                    </button>
                </div>

                <!-- Admin Profile Card (Forest Glass) -->
                <div class="p-4 rounded-2xl bg-white/10 border border-white/15 backdrop-blur-md space-y-2">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-[#DCEFE3] border border-[#A8C8B1] flex items-center justify-center text-[#194D35] font-black text-base shadow-xs shrink-0">
                            BPS
                        </div>
                        <div class="min-w-0 flex-1">
                            <h4 class="text-xs font-black text-white truncate">Tim Pembina BPS Kolut</h4>
                            <p class="text-[10px] text-[#A8C8B1] font-semibold truncate">admin.bps@descan.bps.go.id</p>
                            <span class="inline-flex items-center gap-1 text-[9px] font-black text-[#194D35] bg-[#DCEFE3] px-2 py-0.5 rounded-full mt-1">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#38875B]"></span> Otoritas Pembina Data
                            </span>
                        </div>
                    </div>
                </div>

                <!-- GRUP 1: TUGAS UTAMA ADMIN BPS -->
                <div class="space-y-2">
                    <span class="text-[10px] font-black uppercase tracking-wider text-[#A8C8B1] px-2">Menu Utama Pembina</span>
                    
                    <!-- 0. Dashboard Utama Admin BPS (Pusat Monitoring Terpadu) -->
                    <button type="button" onclick="switchBpsTab('dashboard')" id="sideNavDashboard" class="sidebar-nav-item active group">
                        <div class="flex items-center gap-3 min-w-0">
                            <i class="bi bi-speedometer2 text-base text-[#DCEFE3] nav-icon transition-colors"></i>
                            <div class="truncate text-left">
                                <div class="truncate leading-tight font-extrabold text-white">Dashboard Utama</div>
                                <div class="text-[10px] text-[#A8C8B1] font-medium">Monitoring &amp; Statistik BPS</div>
                            </div>
                        </div>
                        <span class="nav-badge text-[9px] font-black text-[#194D35] bg-[#DCEFE3] border border-[#A8C8B1] px-2 py-0.5 rounded-md shrink-0">Pusat</span>
                    </button>

                    <!-- 1. Monitoring 6 Desa -->
                    <button type="button" onclick="switchBpsTab('monitoring')" id="sideNavMonitoring" class="sidebar-nav-item group">
                        <div class="flex items-center gap-3 min-w-0">
                            <i class="bi bi-graph-up-arrow text-base text-[#A8C8B1] group-hover:text-white nav-icon transition-colors"></i>
                            <div class="truncate text-left">
                                <div class="truncate leading-tight">1. Monitoring 6 Desa</div>
                                <div class="text-[10px] opacity-75 font-medium">LKE &amp; Status Binaan</div>
                            </div>
                        </div>
                        <span class="nav-badge text-[9px] font-black text-[#194D35] bg-[#DCEFE3] border border-[#A8C8B1] px-2 py-0.5 rounded-md shrink-0">Live</span>
                    </button>

                    <!-- 2. Verifikasi Output Desa -->
                    <button type="button" onclick="switchBpsTab('verifikasi')" id="sideNavVerifikasi" class="sidebar-nav-item group">
                        <div class="flex items-center gap-3 min-w-0">
                            <i class="bi bi-check2-circle text-base text-[#A8C8B1] group-hover:text-white nav-icon transition-colors"></i>
                            <div class="truncate text-left">
                                <div class="truncate leading-tight">2. Verifikasi Output Desa</div>
                                <div class="text-[10px] opacity-75 font-medium">Review, Tolak &amp; Publikasi</div>
                            </div>
                        </div>
                        <span class="nav-badge text-[9px] font-black text-amber-900 bg-amber-100 border border-amber-300 px-2 py-0.5 rounded-md shrink-0" id="sideBadgePendingOutputs">1 Menunggu</span>
                    </button>

                    <!-- 3. Upload Pembinaan -->
                    <button type="button" onclick="switchBpsTab('pembinaan')" id="sideNavPembinaan" class="sidebar-nav-item group">
                        <div class="flex items-center gap-3 min-w-0">
                            <i class="bi bi-cloud-arrow-up-fill text-base text-[#A8C8B1] group-hover:text-white nav-icon transition-colors"></i>
                            <div class="truncate text-left">
                                <div class="truncate leading-tight">3. Upload Pembinaan</div>
                                <div class="text-[10px] opacity-75 font-medium">Pedoman &amp; 5 Template</div>
                            </div>
                        </div>
                        <span class="nav-badge text-[9px] font-black text-[#194D35] bg-[#DCEFE3] border border-[#A8C8B1] px-2 py-0.5 rounded-md shrink-0" id="sideBadgeMaterials">5 Modul</span>
                    </button>

                    <!-- 4. Upload Video Edukasi -->
                    <button type="button" onclick="switchBpsTab('video')" id="sideNavVideo" class="sidebar-nav-item group">
                        <div class="flex items-center gap-3 min-w-0">
                            <i class="bi bi-camera-reels-fill text-base text-[#A8C8B1] group-hover:text-white nav-icon transition-colors"></i>
                            <div class="truncate text-left">
                                <div class="truncate leading-tight">4. Upload Video Edukasi</div>
                                <div class="text-[10px] opacity-75 font-medium">Mikrolearning Statistik</div>
                            </div>
                        </div>
                        <span class="nav-badge text-[9px] font-black text-[#194D35] bg-[#DCEFE3] border border-[#A8C8B1] px-2 py-0.5 rounded-md shrink-0" id="sideBadgeVideos">3 Video</span>
                    </button>
                </div>

            </div>

            <!-- Sidebar Bottom Footer -->
            <div class="p-4 border-t border-white/10 bg-black/10 text-center text-[10px] text-[#A8C8B1] space-y-1">
                <div class="font-extrabold text-white">BPS KABUPATEN KOLAKA UTARA</div>
                <div>Program Desa Cinta Statistik (DESCAN) 2026</div>
            </div>
        </aside>

        <!-- ============================================================== -->
        <!-- MAIN CONTENT AREA (KANAN)                                      -->
        <!-- ============================================================== -->
        <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 space-y-6 overflow-y-auto">
            
            <!-- BREADCRUMB & STATUS BAR -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-4 rounded-2xl border border-[#E1EAE3] shadow-2xs">
                <div class="flex items-center gap-2 text-xs">
                    <a href="/descan" class="text-slate-500 hover:text-[#246B45] font-medium">Desa Cantik</a>
                    <span class="text-slate-400">/</span>
                    <span class="text-[#246B45] font-extrabold">Portal Khusus Admin BPS</span>
                    <span class="text-slate-400">/</span>
                    <span id="activeSectionLabel" class="text-[#24352B] font-bold">Dashboard Utama Monitoring Desa Cantik</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="badge-ice text-xs font-bold px-3 py-1 rounded-full flex items-center gap-1.5">
                        <i class="bi bi-shield-check"></i>
                        <span>Otoritas Pembina: Badan Pusat Statistik</span>
                    </span>
                    <a href="/descan/output" target="_blank" class="text-xs font-bold text-[#246B45] hover:underline flex items-center gap-1">
                        <span>Lihat Output Publik</span>
                        <i class="bi bi-box-arrow-up-right text-[10px]"></i>
                    </a>
                </div>
            </div>

                        <!-- ============================================================== -->
            <!-- SECTION 0: DASHBOARD UTAMA ADMIN BPS (PUSAT MONITORING TERPADU)-->
            <!-- ============================================================== -->
            <section id="sectionDashboard" class="space-y-6">

                <!-- 1. EXECUTIVE WELCOME & RECAPITULATION HERO (GREEN & WHITE THEME) -->
                <div class="bps-card p-6 sm:p-8 bg-gradient-to-br from-[#ECFDF5]/90 via-white to-[#F2F8F5] border border-[#D4E2D8] relative overflow-hidden">
                    <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-gradient-to-br from-emerald-400/10 to-teal-600/10 rounded-full blur-3xl pointer-events-none"></div>
                    
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative z-10">
                        <div class="space-y-2 max-w-2xl">
                            <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#E6F4EA] border border-[#A7F3D0] text-[#064E3B] text-xs font-black shadow-2xs">
                                <span class="w-2 h-2 rounded-full bg-[#059669] animate-pulse"></span>
                                <span>PORTAL UTAMA TIM PEMBINA BPS • DESA CANTIK 2026</span>
                            </div>
                            <h2 class="text-2xl sm:text-3xl font-black text-[#24352B] tracking-tight leading-snug">
                                Dashboard Monitoring &amp; Evaluasi Desa Cantik
                            </h2>
                            <p class="text-xs sm:text-sm text-[#6B7D71] leading-relaxed font-medium">
                                Pusat kendali pengawasan statistik sektoral, pemantauan kepatuhan 44 indikator LKE, serta verifikasi luaran pembinaan untuk <strong>6 Desa Binaan BPS Kabupaten Kolaka Utara</strong>.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5">
                            <button type="button" onclick="switchBpsTab('verifikasi')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-gradient-to-r from-[#064E3B] to-[#059669] hover:from-[#0B3B2D] hover:to-[#047857] text-white text-xs font-extrabold shadow-sm hover:shadow-md transition cursor-pointer">
                                <i class="bi bi-shield-check text-sm"></i>
                                <span>Verifikasi Berkas (<span id="dashHeroPendingCnt">1 Menunggu</span>)</span>
                            </button>
                            <button type="button" onclick="scrollToSection('sectionMonitoringTableWrapper')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-[#F7FAF8] text-[#24352B] hover:text-[#064E3B] border border-[#D4E2D8] text-xs font-bold transition shadow-2xs cursor-pointer">
                                <i class="bi bi-table text-[#059669]"></i>
                                <span>Tabel 6 Desa</span>
                            </button>
                            <button type="button" onclick="refreshDashboardData()" class="p-2.5 rounded-xl bg-white hover:bg-[#F7FAF8] text-slate-500 hover:text-[#064E3B] border border-[#D4E2D8] text-xs font-bold transition shadow-2xs cursor-pointer" title="Perbarui Data Dashboard">
                                <i class="bi bi-arrow-clockwise text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- 2. SUMMARY STATISTIC CARDS (5 KARTU STATISTIK MENYATU GREEN & WHITE) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 sm:gap-4">
                    <!-- Card 1: Total Desa Binaan -->
                    <div class="bps-card p-5 bg-white border border-[#E1EBE4] hover:border-[#A7F3D0] hover:-translate-y-0.5 transition-all shadow-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-black uppercase tracking-wider text-slate-500">Desa Binaan</span>
                            <div class="w-10 h-10 rounded-xl bg-[#ECFDF5] text-[#059669] border border-[#A7F3D0]/60 flex items-center justify-center text-lg shadow-2xs">
                                <i class="bi bi-buildings-fill"></i>
                            </div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-black text-[#0B3B2D] mt-2">
                            <span id="kpiTotalDesa">6</span> <span class="text-xs font-bold text-slate-500">Desa</span>
                        </div>
                        <div class="flex items-center justify-between mt-2.5 pt-2.5 border-t border-[#F0F5F2] text-[10.5px]">
                            <span class="text-slate-500 font-medium">3 Kodeoha • 3 Tiwu</span>
                            <span class="font-extrabold text-[#059669]">100% Terbina</span>
                        </div>
                    </div>

                    <!-- Card 2: Status Pelaksanaan Kegiatan -->
                    <div class="bps-card p-5 bg-white border border-[#E1EBE4] hover:border-[#A7F3D0] hover:-translate-y-0.5 transition-all shadow-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-black uppercase tracking-wider text-slate-500">Pelaksanaan Kegiatan</span>
                            <div class="w-10 h-10 rounded-xl bg-[#ECFDF5] text-[#059669] border border-[#A7F3D0]/60 flex items-center justify-center text-lg shadow-2xs">
                                <i class="bi bi-calendar2-check-fill"></i>
                            </div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-black text-[#0B3B2D] mt-2">
                            <span id="kpiDesaAktif">5</span> <span class="text-xs font-bold text-slate-500">Aktif</span>
                        </div>
                        <div class="flex items-center justify-between mt-2.5 pt-2.5 border-t border-[#F0F5F2] text-[10.5px]">
                            <span class="text-slate-500 font-medium">1 Tahap Persiapan</span>
                            <span class="font-extrabold text-[#059669]">83.3% Berjalan</span>
                        </div>
                    </div>

                    <!-- Card 3: Total Kegiatan Terlaksana -->
                    <div class="bps-card p-5 bg-white border border-[#E1EBE4] hover:border-[#A7F3D0] hover:-translate-y-0.5 transition-all shadow-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-black uppercase tracking-wider text-slate-500">Kegiatan Terlaksana</span>
                            <div class="w-10 h-10 rounded-xl bg-[#ECFDF5] text-[#059669] border border-[#A7F3D0]/60 flex items-center justify-center text-lg shadow-2xs">
                                <i class="bi bi-mortarboard-fill"></i>
                            </div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-black text-[#0B3B2D] mt-2">
                            <span id="kpiTotalKegiatan">28</span> <span class="text-xs font-bold text-slate-500">Sesi</span>
                        </div>
                        <div class="flex items-center justify-between mt-2.5 pt-2.5 border-t border-[#F0F5F2] text-[10.5px]">
                            <span class="text-slate-500 font-medium">Bimtek &amp; Pencacahan</span>
                            <span class="font-extrabold text-[#059669]">~4.7 / Desa</span>
                        </div>
                    </div>

                    <!-- Card 4: Dokumen & Laporan -->
                    <div class="bps-card p-5 bg-white border border-[#E1EBE4] hover:border-[#A7F3D0] hover:-translate-y-0.5 transition-all shadow-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-black uppercase tracking-wider text-slate-500">Dokumen &amp; Laporan</span>
                            <div class="w-10 h-10 rounded-xl bg-[#ECFDF5] text-[#059669] border border-[#A7F3D0]/60 flex items-center justify-center text-lg shadow-2xs">
                                <i class="bi bi-file-earmark-bar-graph-fill"></i>
                            </div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-black text-[#0B3B2D] mt-2">
                            <span id="kpiTotalDokumen">42</span> <span class="text-xs font-bold text-slate-500">Berkas</span>
                        </div>
                        <div class="flex items-center justify-between mt-2.5 pt-2.5 border-t border-[#F0F5F2] text-[10.5px]">
                            <span class="text-slate-500 font-medium"><span id="kpiDokumenTerbit">8</span> Terbit Publik</span>
                            <span class="font-extrabold text-[#92400E] bg-[#FFFBEB] px-1.5 py-0.2 rounded border border-[#FDE68A]"><span id="kpiDokumenPending">1</span> Review</span>
                        </div>
                    </div>

                    <!-- Card 5: Rata-rata Capaian LKE -->
                    <div class="bps-card p-5 bg-white border border-[#E1EBE4] hover:border-[#A7F3D0] hover:-translate-y-0.5 transition-all shadow-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-black uppercase tracking-wider text-slate-500">Rata-rata LKE</span>
                            <div class="w-10 h-10 rounded-xl bg-[#ECFDF5] text-[#059669] border border-[#A7F3D0]/60 flex items-center justify-center text-lg shadow-2xs">
                                <i class="bi bi-award-fill"></i>
                            </div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-black text-[#0B3B2D] mt-2">
                            <span id="kpiRataRataLke">85.8</span>%
                        </div>
                        <div class="flex items-center justify-between mt-2.5 pt-2.5 border-t border-[#F0F5F2] text-[10.5px]">
                            <span class="text-slate-500 font-medium">44 Indikator BPS</span>
                            <span class="font-extrabold text-[#059669]">Kategori Mandiri</span>
                        </div>
                    </div>
                </div>

                <!-- 3. INTERACTIVE VISUALIZATION CHARTS (GREEN & WHITE PALETTE) -->
                <div class="bps-card p-5 sm:p-6 space-y-6 border border-[#E1EBE4]">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-[#E1EBE4]">
                        <div>
                            <h3 class="text-base font-extrabold text-[#24352B] flex items-center gap-2">
                                <i class="bi bi-bar-chart-line-fill text-[#059669]"></i>
                                <span>Visualisasi Data &amp; Perkembangan Program Desa Cantik</span>
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">Grafik analisis interaktif komparasi capaian LKE, status kemandirian, dan tren akumulasi pembinaan dalam palet warna hijau BPS harmonis.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-slate-500 font-semibold">Filter Wilayah:</span>
                            <select id="bpsChartFilterKec" onchange="updateBpsCharts(this.value)" class="px-3 py-1.5 rounded-xl border border-[#D4E2D8] bg-white text-xs font-bold text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] cursor-pointer">
                                <option value="all">Semua Kecamatan (6 Desa)</option>
                                <option value="kodeoha">Kecamatan Kodeoha (3 Desa)</option>
                                <option value="tiwu">Kecamatan Tiwu (3 Desa)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Row 1: Bar Chart (7 Cols) + Donut Chart (5 Cols) -->
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        <!-- Chart 1: Bar Chart LKE Score Comparison -->
                        <div class="lg:col-span-7 space-y-3">
                            <div class="flex items-center justify-between">
                                <h4 class="text-xs font-black text-[#24352B] uppercase tracking-wider flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#064E3B]"></span>
                                    <span>Perbandingan Capaian Indikator LKE Antar Desa (%)</span>
                                </h4>
                                <span class="text-[11px] font-bold text-[#059669] bg-[#ECFDF5] px-2 py-0.5 rounded-full border border-[#A7F3D0]">Target BPS: ≥ 80%</span>
                            </div>
                            <div class="p-3.5 rounded-2xl bg-[#F8FAF9] border border-[#E1EBE4]">
                                <div class="relative h-64 sm:h-72 w-full">
                                    <canvas id="chartBpsLkeComparison"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Chart 2: Donut Chart Distribution of Status -->
                        <div class="lg:col-span-5 space-y-3">
                            <div class="flex items-center justify-between">
                                <h4 class="text-xs font-black text-[#24352B] uppercase tracking-wider flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#059669]"></span>
                                    <span>Distribusi Kategori Pembinaan</span>
                                </h4>
                                <span class="text-[11px] font-bold text-slate-500">6 Desa Terdata</span>
                            </div>
                            <div class="p-3.5 rounded-2xl bg-[#F8FAF9] border border-[#E1EBE4] flex flex-col items-center justify-center">
                                <div class="relative h-52 sm:h-56 w-full max-w-[240px]">
                                    <canvas id="chartBpsCategoryDonut"></canvas>
                                </div>
                                <div id="bpsDonutLegendChips" class="grid grid-cols-3 gap-2 w-full pt-3 mt-2 border-t border-[#E1EBE4] text-center text-[10px]">
                                    <div class="p-1.5 rounded-lg bg-[#E6F4EA] text-[#064E3B] font-bold border border-[#A7F3D0]">
                                        <div class="font-black text-sm">2</div>
                                        <div>Mandiri Unggul</div>
                                    </div>
                                    <div class="p-1.5 rounded-lg bg-[#ECFDF5] text-[#065F46] font-bold border border-[#A7F3D0]">
                                        <div class="font-black text-sm">2</div>
                                        <div>Mandiri Maju</div>
                                    </div>
                                    <div class="p-1.5 rounded-lg bg-[#F0FDF4] text-[#166534] font-bold border border-[#BBF7D0]">
                                        <div class="font-black text-sm">2</div>
                                        <div>Pendampingan</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Composite Trend Line Chart (Akumulasi Kegiatan & Dokumen Bulanan) -->
                    <div class="space-y-3 pt-3 border-t border-[#E1EBE4]">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <h4 class="text-xs font-black text-[#24352B] uppercase tracking-wider flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#0B3B2D]"></span>
                                <span>Tren Akumulasi Kegiatan Pembinaan &amp; Pengumpulan Dokumen Sektoral</span>
                            </h4>
                            <div class="flex items-center gap-3 text-[11px] font-bold text-[#6B7D71]">
                                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-[#0B3B2D]"></span> Sesi Kegiatan</span>
                                <span class="inline-flex items-center gap-1"><span class="w-2.5 h-2.5 rounded-full bg-[#059669]"></span> Dokumen Output</span>
                            </div>
                        </div>
                        <div class="p-3.5 rounded-2xl bg-[#F8FAF9] border border-[#E1EBE4]">
                            <div class="relative h-56 sm:h-64 w-full">
                                <canvas id="chartBpsTimelineTrend"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4. MONITORING DESA BINAAN (TABEL REKAPITULASI GREEN & WHITE) -->
                <div id="sectionMonitoringTableWrapper" class="bps-card overflow-hidden border border-[#E1EBE4]">
                    <div class="px-6 py-5 bg-gradient-to-r from-[#ECFDF5]/60 via-white to-[#F2F8F5]/40 border-b border-[#E1EBE4] space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <h3 class="text-base font-extrabold text-[#24352B] flex items-center gap-2">
                                    <i class="bi bi-table text-[#059669]"></i>
                                    <span>Monitoring Seluruh Desa Binaan Desa Cantik</span>
                                    <span class="badge-forest text-[10px] font-black px-2.5 py-0.5 rounded-full">KOLUT 2026</span>
                                </h3>
                                <p class="text-xs text-slate-500 mt-0.5">Pemantauan status pembinaan, jumlah kegiatan, kelengkapan 7 pilar data, dan waktu update terakhir.</p>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-xs font-bold text-[#6B7D71] bg-white px-3 py-1.5 rounded-xl border border-[#D4E2D8]">
                                    Total: <strong id="bpsTableTotalCount" class="text-[#064E3B]">6</strong> Desa
                                </span>
                            </div>
                        </div>

                        <!-- Filter, Search, and Sort Toolbar -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-2.5 pt-1">
                            <!-- Search Input (5 Cols) -->
                            <div class="lg:col-span-5 relative">
                                <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                <input type="text" id="bpsTableSearch" oninput="filterBpsDashboardTable()" placeholder="Cari nama desa, kecamatan, atau status..." class="w-full pl-9 pr-4 py-2 rounded-xl border border-[#D4E2D8] bg-white text-xs font-semibold text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669]">
                            </div>

                            <!-- Filter Status (3 Cols) -->
                            <div class="lg:col-span-3">
                                <select id="bpsTableFilterStatus" onchange="filterBpsDashboardTable()" class="w-full px-3 py-2 rounded-xl border border-[#D4E2D8] bg-white text-xs font-bold text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] cursor-pointer">
                                    <option value="all">Semua Status Pembinaan</option>
                                    <option value="mandiri">Mandiri (Unggul &amp; Maju)</option>
                                    <option value="pratama">Mandiri Pratama</option>
                                    <option value="pendampingan">Tahap Pendampingan / Intensif</option>
                                </select>
                            </div>

                            <!-- Filter Wilayah (2 Cols) -->
                            <div class="lg:col-span-2">
                                <select id="bpsTableFilterKec" onchange="filterBpsDashboardTable()" class="w-full px-3 py-2 rounded-xl border border-[#D4E2D8] bg-white text-xs font-bold text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] cursor-pointer">
                                    <option value="all">Semua Wilayah</option>
                                    <option value="kodeoha">Kec. Kodeoha</option>
                                    <option value="tiwu">Kec. Tiwu</option>
                                </select>
                            </div>

                            <!-- Sort (2 Cols) -->
                            <div class="lg:col-span-2">
                                <select id="bpsTableSort" onchange="filterBpsDashboardTable()" class="w-full px-3 py-2 rounded-xl border border-[#D4E2D8] bg-white text-xs font-bold text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#059669]/20 focus:border-[#059669] cursor-pointer">
                                    <option value="score-desc">Skor Tertinggi</option>
                                    <option value="score-asc">Skor Terendah</option>
                                    <option value="name-asc">Nama Desa A-Z</option>
                                    <option value="activity-desc">Kegiatan Terbanyak</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Responsive Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#F0F5F2] text-[11px] font-black text-[#064E3B] uppercase tracking-wider border-b border-[#D4E2D8]">
                                    <th class="py-3 px-4">Desa / Kelurahan</th>
                                    <th class="py-3 px-4">Kecamatan</th>
                                    <th class="py-3 px-4">Status Pembinaan</th>
                                    <th class="py-3 px-4">Progres Kegiatan</th>
                                    <th class="py-3 px-4 text-center">Kegiatan</th>
                                    <th class="py-3 px-4">Kelengkapan Data</th>
                                    <th class="py-3 px-4">Pembaruan Terakhir</th>
                                    <th class="py-3 px-4 text-center">Aksi BPS</th>
                                </tr>
                            </thead>
                            <tbody id="bpsDashboardTableBody" class="divide-y divide-slate-100 text-xs">
                                <!-- Injected dynamically via JS -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 5. STATUS KELENGKAPAN DATA DESA (7 PILAR INDIKATOR SDI) -->
                <div class="bps-card p-5 sm:p-6 space-y-5 border border-[#E1EBE4]">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-[#E1EBE4]">
                        <div>
                            <h3 class="text-base font-extrabold text-[#24352B] flex items-center gap-2">
                                <i class="bi bi-check2-all text-[#059669]"></i>
                                <span>Status Kelengkapan Data Desa (7 Pilar SDI)</span>
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">Pemantauan kesiapan data Profil, Statistik Kependudukan, Potensi Desa, Komoditas, WebGIS, Galeri, dan Dokumen Pendukung.</p>
                        </div>
                        <div class="flex items-center gap-2 text-[11px] font-bold">
                            <span class="inline-flex items-center gap-1 text-[#065F46] bg-[#ECFDF5] px-2.5 py-1 rounded-lg border border-[#A7F3D0]">
                                <i class="bi bi-check-circle-fill"></i> Lengkap
                            </span>
                            <span class="inline-flex items-center gap-1 text-[#92400E] bg-[#FFFBEB] px-2.5 py-1 rounded-lg border border-[#FDE68A]">
                                <i class="bi bi-hourglass-split"></i> Belum Lengkap
                            </span>
                        </div>
                    </div>

                    <!-- 6-Village Data Readiness Cards Grid -->
                    <div id="bpsDataReadinessGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- Injected dynamically via JS -->
                    </div>
                </div>

                <!-- 6. AKTIVITAS TERBARU PROGRAM DESA CANTIK (MODERN TIMELINE) -->
                <div class="bps-card p-5 sm:p-6 space-y-5 border border-[#E1EBE4]">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-3 border-b border-[#E1EBE4]">
                        <div>
                            <h3 class="text-base font-extrabold text-[#24352B] flex items-center gap-2">
                                <i class="bi bi-clock-history text-[#059669]"></i>
                                <span>Aktivitas Terbaru Program Desa Cantik</span>
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">Riwayat pembaruan profil desa, penginputan statistik, pengunggahan dokumen, dan verifikasi pembinaan BPS.</p>
                        </div>
                        <div class="flex items-center gap-1.5 flex-wrap">
                            <button type="button" onclick="filterBpsActivities('all')" id="btnActFilterAll" class="filter-pill active">Semua</button>
                            <button type="button" onclick="filterBpsActivities('dokumen')" id="btnActFilterDokumen" class="filter-pill">Dokumen</button>
                            <button type="button" onclick="filterBpsActivities('kegiatan')" id="btnActFilterKegiatan" class="filter-pill">Kegiatan</button>
                            <button type="button" onclick="filterBpsActivities('statistik')" id="btnActFilterStatistik" class="filter-pill">Statistik</button>
                            <button type="button" onclick="filterBpsActivities('lke')" id="btnActFilterLke" class="filter-pill">LKE</button>
                        </div>
                    </div>

                    <!-- Timeline List Container -->
                    <div id="bpsActivityTimelineContainer" class="space-y-4 pt-2">
                        <!-- Injected dynamically via JS -->
                    </div>
                </div>

            </section>


            <!-- ============================================================== -->
            <!-- SECTION 1: MONITORING 6 DESA BINAAN                            -->
            <!-- ============================================================== -->
            <section id="sectionMonitoring" class="hidden space-y-6">
                
                <!-- Summary Metric Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- Card 1 -->
                    <div class="bps-card p-5 bg-white border border-[#E1EAE3]">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider">Desa Binaan</span>
                            <div class="w-9 h-9 rounded-xl bg-[#DCEFE3] text-[#194D35] flex items-center justify-center text-lg font-bold">
                                🏡
                            </div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-black text-[#24352B] mt-2">6 Desa</div>
                        <p class="text-[11px] text-slate-500 mt-1">Kec. Kodeoha (3) &amp; Kec. Tiwu (3)</p>
                    </div>

                    <!-- Card 2 -->
                    <div class="bps-card p-5 bg-white border border-[#E1EAE3]">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-[#6B7D71] uppercase tracking-wider">Rata-rata LKE</span>
                            <div class="w-9 h-9 rounded-xl bg-[#DCEFE3] text-[#194D35] flex items-center justify-center text-lg font-black">
                                %
                            </div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-black text-[#194D35] mt-2">85,7%</div>
                        <p class="text-[11px] text-slate-500 mt-1">Pemenuhan 44 Indikator Desa Cantik</p>
                    </div>

                    <!-- Card 3 -->
                    <div class="bps-card p-5 bg-white border border-[#E1EAE3] cursor-pointer" onclick="switchBpsTab('verifikasi')" title="Klik untuk Buka Panel Verifikasi">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-amber-800 uppercase tracking-wider">Perlu Ditinjau BPS</span>
                            <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center text-lg">
                                ⏳
                            </div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-black text-amber-900 mt-2" id="cntPendingOutputs">1 Dokumen</div>
                        <p class="text-[11px] text-amber-700 font-medium mt-1">Menunggu persetujuan / revisi BPS</p>
                    </div>

                    <!-- Card 4 -->
                    <div class="bps-card p-5 bg-white border border-[#E1EAE3]">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-[#6B7D71] uppercase tracking-wider">Output Terbit Publik</span>
                            <div class="w-9 h-9 rounded-xl bg-[#DCEFE3] text-[#194D35] flex items-center justify-center text-lg">
                                ✓
                            </div>
                        </div>
                        <div class="text-2xl sm:text-3xl font-black text-[#194D35] mt-2" id="cntApprovedOutputs">7 Dokumen</div>
                        <p class="text-[11px] text-emerald-700 mt-1">Tayang di dashboard publik Desa Cantik</p>
                    </div>
                </div>

                <!-- Table of 6 Binaan Villages -->
                <div class="bps-card overflow-hidden">
                    <div class="px-6 py-5 bg-[#F5F9F6] border-b border-[#E1EAE3] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h3 class="text-base font-extrabold text-[#24352B] flex items-center gap-2">
                                <span>Evaluasi &amp; Monitoring Pemenuhan 6 Desa Binaan</span>
                                <span class="badge-mint text-[10px] font-black px-2 py-0.5 rounded-full">REALTIME</span>
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">Tinjau kepatuhan LKE 44 indikator, progres output publikasi, dan verifikasi dokumen desa.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs text-slate-500">Filter Wilayah:</span>
                            <select id="filterKecamatanBps" onchange="filterMonitoringTable()" class="px-3 py-1.5 rounded-xl border border-[#E1EAE3] bg-white text-xs font-bold text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#38875B]/20 focus:border-[#38875B]">
                                <option value="all">Semua Kecamatan (6 Desa)</option>
                                <option value="kodeoha">Kecamatan Kodeoha (3 Desa)</option>
                                <option value="tiwu">Kecamatan Tiwu (3 Desa)</option>
                            </select>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#F5F9F6] text-[11px] font-black text-[#24352B] uppercase tracking-wider border-b border-[#E1EAE3]">
                                    <th class="py-3 px-4">Desa / Kelurahan</th>
                                    <th class="py-3 px-4">Kecamatan</th>
                                    <th class="py-3 px-4">Capaian LKE</th>
                                    <th class="py-3 px-4">Kategori Mandiri</th>
                                    <th class="py-3 px-4">Status Output</th>
                                    <th class="py-3 px-4">Status BPS</th>
                                    <th class="py-3 px-4 text-center">Aksi BPS</th>
                                </tr>
                            </thead>
                            <tbody id="monitoringTableBody" class="divide-y divide-slate-100 text-xs">
                                <!-- Injected by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tugas Teknis Tim BPS November Checklist (Berdasarkan Surat/Arahan Resmi BPS) -->
                <div class="bps-card p-6 bg-white border border-[#E1EAE3]">
                    <div class="flex items-start gap-4">
                        <div class="w-12 h-12 rounded-2xl bg-[#DCEFE3] text-[#194D35] flex items-center justify-center text-2xl shrink-0">
                            📋
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center justify-between gap-2 flex-wrap">
                                <h4 class="text-sm font-extrabold text-[#24352B]">Agenda Tugas Teknis Desa Madani &amp; Desa Cantik BPS (November 2026)</h4>
                                <span class="text-[10px] font-black text-[#194D35] bg-[#DCEFE3] border border-[#A8C8B1] px-2.5 py-0.5 rounded-full">PIC RESMI TIM TEKNIS</span>
                            </div>
                            <p class="text-xs text-[#6B7D71] mt-1 leading-relaxed">
                                Berdasarkan arahan koordinator teknis BPS Kolaka Utara, berikut penugasan penyusunan modul pembinaan:
                            </p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3 mt-4">
                                <div class="p-3 rounded-xl bg-[#F5F9F6] border border-[#E1EAE3] space-y-1">
                                    <span class="text-[10px] font-black text-[#194D35] bg-[#DCEFE3] px-2 py-0.5 rounded">Tugas 1</span>
                                    <div class="text-xs font-black text-[#24352B]">Pedoman Desa MADANI</div>
                                    <div class="text-[11px] text-[#6B7D71] font-semibold">Penanggung Jawab: <span class="text-[#246B45]">Hanifah</span></div>
                                </div>
                                <div class="p-3 rounded-xl bg-[#F5F9F6] border border-[#E1EAE3] space-y-1">
                                    <span class="text-[10px] font-black text-[#194D35] bg-[#DCEFE3] px-2 py-0.5 rounded">Tugas 2</span>
                                    <div class="text-xs font-black text-[#24352B]">5 Template Publikasi Desa</div>
                                    <div class="text-[11px] text-[#6B7D71] font-semibold">PIC: <span class="text-[#246B45]">Robbith, Asma, Aidil, Rini, Ilham</span></div>
                                </div>
                                <div class="p-3 rounded-xl bg-[#F5F9F6] border border-[#E1EAE3] space-y-1">
                                    <span class="text-[10px] font-black text-[#194D35] bg-[#DCEFE3] px-2 py-0.5 rounded">Tugas 3</span>
                                    <div class="text-xs font-black text-[#24352B]">Video Mikrolearning</div>
                                    <div class="text-[11px] text-[#6B7D71] font-semibold">Instruktur: <span class="text-[#246B45]">Devira &amp; Hakam</span></div>
                                </div>
                                <div class="p-3 rounded-xl bg-[#F5F9F6] border border-[#E1EAE3] space-y-1">
                                    <span class="text-[10px] font-black text-[#194D35] bg-[#DCEFE3] px-2 py-0.5 rounded">Tugas 4</span>
                                    <div class="text-xs font-black text-[#24352B]">Pre-test &amp; Post-test</div>
                                    <div class="text-[11px] text-[#6B7D71] font-semibold">Penyusun: <span class="text-[#246B45]">Seluruh Tim Teknis</span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </section>

            <!-- ============================================================== -->
            <!-- SECTION 2: VERIFIKASI & PERSETUJUAN OUTPUT DESA (CORE WORKFLOW) -->
            <!-- ============================================================== -->
            <section id="sectionVerifikasi" class="hidden space-y-6">
                
                <!-- Header Banner Verifikasi -->
                <div class="p-6 rounded-3xl bg-gradient-to-r from-[#194D35] via-[#246B45] to-[#153F2B] text-white shadow-md relative overflow-hidden">
                    <div class="relative z-10 space-y-2">
                        <div class="inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-wider text-[#DCEFE3] bg-white/10 px-3 py-1 rounded-full border border-white/15">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            <span>Alur Persetujuan &amp; Standarisasi Satu Data Indonesia</span>
                        </div>
                        <h2 class="text-xl sm:text-2xl font-black text-white tracking-tight">
                            Verifikasi &amp; Moderasi Output Program 6 Desa Binaan
                        </h2>
                        <p class="text-xs sm:text-sm text-[#E1EAE3] max-w-3xl leading-relaxed">
                            BPS sebagai Pembina Statistik Sektoral memiliki wewenang penuh untuk memeriksa dokumen yang diunggah desa. 
                            <strong>Data yang belum sesuai dikembalikan dengan catatan revisi</strong>, sedangkan <strong>data yang disetujui otomatis tampil di Dashboard Utama Publik</strong>.
                        </p>
                    </div>
                </div>

                <!-- Filter Status Tab Pills -->
                <div class="bps-card p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-2 flex-wrap" id="verifikasiFilterPills">
                        <button type="button" onclick="filterVerifikasiList('all')" id="pillVerifAll" class="filter-pill active">
                            Semua Dokumen (<span id="cntPillAll">9</span>)
                        </button>
                        <button type="button" onclick="filterVerifikasiList('pending')" id="pillVerifPending" class="filter-pill">
                            ⏳ Menunggu Verifikasi (<span id="cntPillPending">1</span>)
                        </button>
                        <button type="button" onclick="filterVerifikasiList('revision')" id="pillVerifRevision" class="filter-pill">
                            ↩️ Dikembalikan / Perlu Revisi (<span id="cntPillRevision">1</span>)
                        </button>
                        <button type="button" onclick="filterVerifikasiList('approved')" id="pillVerifApproved" class="filter-pill">
                            ✓ Terbit di Publik (<span id="cntPillApproved">7</span>)
                        </button>
                    </div>

                    <div class="text-xs text-slate-500 font-semibold flex items-center gap-1.5 self-end sm:self-auto">
                        <i class="bi bi-info-circle text-[#246B45]"></i>
                        <span>Persetujuan seketika mengubah visibilitas publik</span>
                    </div>
                </div>

                <!-- Output Verification Cards Container -->
                <div id="verifikasiListContainer" class="space-y-4">
                    <!-- Injected dynamically by JavaScript -->
                </div>

            </section>

            <!-- ============================================================== -->
            <!-- SECTION 3: UPLOAD & KELOLA MATERI PEMBINAAN                    -->
            <!-- ============================================================== -->
            <section id="sectionPembinaan" class="hidden space-y-6">
                
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    
                    <!-- Form Upload Materi Baru (lg:col-span-5) -->
                    <div class="lg:col-span-5 bps-card p-6 space-y-5">
                        <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                            <div class="w-10 h-10 rounded-xl bg-rose-100 text-[#246B45] flex items-center justify-center text-xl">
                                📤
                            </div>
                            <div>
                                <h3 class="text-base font-extrabold text-[#24352B]">Unggah Materi Pembinaan Baru</h3>
                                <p class="text-xs text-slate-500">Materi ini otomatis dapat dilihat &amp; diunduh oleh 6 Desa</p>
                            </div>
                        </div>

                        <form id="formUploadMateri" onsubmit="handleUploadMateri(event)" class="space-y-4">
                            <!-- Dropzone File Upload Buku Pedoman / Template -->
                            <div>
                                <label class="block text-xs font-bold text-[#24352B] mb-1">Unggah Berkas File Pedoman / Template <span class="text-rose-500">*</span></label>
                                
                                <input type="file" id="materiFileInput" accept=".pdf,.docx,.doc,.xlsx,.xls,.pptx,.zip" class="hidden" onchange="handleMateriFileSelected(this)">
                                
                                <div id="materiDropzone" onclick="document.getElementById('materiFileInput').click()" class="border-2 border-dashed border-[#A8C8B1] hover:border-[#246B45] bg-[#F5F9F6] hover:bg-[#DCEFE3]/40 rounded-2xl p-4 text-center cursor-pointer transition-all group">
                                    <div class="flex flex-col items-center justify-center space-y-1.5">
                                        <div class="w-10 h-10 rounded-xl bg-white border border-[#E1EAE3] text-[#246B45] flex items-center justify-center text-xl shadow-xs group-hover:scale-105 transition-transform">
                                            <i class="bi bi-cloud-arrow-up-fill"></i>
                                        </div>
                                        <div class="text-xs font-bold text-slate-800">
                                            <span class="text-[#246B45] font-extrabold">Klik untuk Pilih Berkas</span> atau seret file ke sini
                                        </div>
                                        <p class="text-[10px] text-slate-500">Mendukung format: PDF, Word (DOCX), Excel (XLSX), PPTX, atau ZIP (Maks. 50 MB)</p>
                                    </div>
                                </div>

                                <!-- File Selected Preview Box -->
                                <div id="materiFilePreviewBox" class="hidden mt-2 p-3 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between gap-3 text-xs">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-800 flex items-center justify-center text-base shrink-0 font-bold" id="materiFileIconPreview">
                                            📄
                                        </div>
                                        <div class="min-w-0 flex-1">
                                            <div class="font-extrabold text-[#24352B] truncate" id="materiFileNamePreview">nama_dokumen.pdf</div>
                                            <div class="text-[10px] text-emerald-700 font-semibold" id="materiFileSizePreview">3.4 MB • Siap Diunggah</div>
                                        </div>
                                    </div>
                                    <button type="button" onclick="clearMateriFile()" class="p-1 rounded-lg text-slate-400 hover:text-rose-600 bg-white border border-slate-200 hover:border-rose-200 cursor-pointer" title="Hapus Berkas">
                                        <i class="bi bi-x-lg text-xs"></i>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-[#24352B] mb-1">Judul Dokumen / Pedoman <span class="text-rose-500">*</span></label>
                                <input type="text" id="materiJudul" required placeholder="Contoh: Pedoman Teknis Desa MADANI 2026" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E1EAE3] text-xs font-medium text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#38875B]/20 focus:border-[#38875B]">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-[#24352B] mb-1">Kategori <span class="text-rose-500">*</span></label>
                                    <select id="materiKategori" required class="w-full px-3 py-2.5 rounded-xl border border-[#E1EAE3] text-xs font-medium text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#38875B]/20 focus:border-[#38875B]">
                                        <option value="Pedoman Resmi">Pedoman Resmi</option>
                                        <option value="Template Publikasi">Template Publikasi (Buku/Profil)</option>
                                        <option value="Template Infografis">Template Infografis / Leaflet</option>
                                        <option value="Instrumen Evaluasi">Instrumen Pre/Post Test</option>
                                        <option value="Regulasi &amp; Kebijakan">Regulasi &amp; Kebijakan Statistik</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-[#24352B] mb-1">Penyusun / PIC <span class="text-rose-500">*</span></label>
                                    <input type="text" id="materiAuthor" required placeholder="Contoh: Hanifah (Tim Teknis BPS)" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E1EAE3] text-xs font-medium text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#38875B]/20 focus:border-[#38875B]">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-[#24352B] mb-1">Ukuran / Keterangan Berkas</label>
                                <input type="text" id="materiSize" placeholder="Otomatis terhitung dari berkas" value="3.2 MB (PDF)" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E1EAE3] text-xs font-medium text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#38875B]/20 focus:border-[#38875B] bg-slate-50">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-[#24352B] mb-1">Ringkasan / Manfaat untuk Desa <span class="text-rose-500">*</span></label>
                                <textarea id="materiDesc" rows="3" required placeholder="Jelaskan secara singkat petunjuk dan kegunaan materi ini bagi operator desa..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#E1EAE3] text-xs font-medium text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#38875B]/20 focus:border-[#38875B]"></textarea>
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[#246B45] via-[#38875B] to-[#246B45] hover:from-[#194D35] hover:to-[#246B45] text-white font-extrabold text-xs shadow-md hover:shadow-lg transition-all cursor-pointer flex items-center justify-center gap-2">
                                    <i class="bi bi-cloud-arrow-up-fill text-sm"></i>
                                    <span>Unggah &amp; Publikasikan Berkas ke 6 Desa</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Daftar Materi Aktif yang Telah Diupload (lg:col-span-7) -->
                    <div class="lg:col-span-7 bps-card p-6 space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div>
                                <h3 class="text-base font-extrabold text-[#24352B]">Materi &amp; Template Pembinaan Aktif</h3>
                                <p class="text-xs text-slate-500">Materi resmi yang saat ini dapat diakses oleh aparatur 6 desa</p>
                            </div>
                            <span id="activeMaterialsCountBadge" class="badge-ice text-xs font-bold px-3 py-1 rounded-full">5 Materi</span>
                        </div>

                        <div id="materiListContainer" class="space-y-3">
                            <!-- Injected by JavaScript -->
                        </div>
                    </div>

                </div>

            </section>

            <!-- ============================================================== -->
            <!-- SECTION 4: UPLOAD & KELOLA VIDEO MIKROLEARNING                 -->
            <!-- ============================================================== -->
            <section id="sectionVideo" class="hidden space-y-6">
                
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                    
                    <!-- Form Upload Video Baru (lg:col-span-5) -->
                    <div class="lg:col-span-5 bps-card p-6 space-y-5">
                        <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                            <div class="w-10 h-10 rounded-xl bg-[#DCEFE3] text-[#194D35] flex items-center justify-center text-xl">
                                🎬
                            </div>
                            <div>
                                <h3 class="text-base font-extrabold text-[#24352B]">Unggah Video Mikrolearning Baru</h3>
                                <p class="text-xs text-slate-500">Video edukasi statistik untuk dipelajari operator desa</p>
                            </div>
                        </div>

                        <form id="formUploadVideo" onsubmit="handleUploadVideo(event)" class="space-y-4">
                            
                            <!-- Pilihan Sumber Video: Upload File Fisik MP4 vs Tautkan Link Embed YouTube -->
                            <div>
                                <label class="block text-xs font-bold text-[#24352B] mb-1.5">Metode Unggah Video:</label>
                                <div class="grid grid-cols-2 gap-2 p-1 rounded-xl bg-[#F5F9F6] border border-[#E1EAE3]">
                                    <button type="button" onclick="switchVideoSourceMode('file')" id="btnVideoModeFile" class="py-2 px-3 rounded-lg text-xs font-extrabold transition-all bg-[#246B45] text-white shadow-2xs">
                                        <i class="bi bi-upload mr-1"></i> Unggah File Video (MP4)
                                    </button>
                                    <button type="button" onclick="switchVideoSourceMode('url')" id="btnVideoModeUrl" class="py-2 px-3 rounded-lg text-xs font-bold text-[#6B7D71] hover:text-[#246B45] transition-all">
                                        <i class="bi bi-youtube mr-1"></i> Tautkan Link YouTube
                                    </button>
                                </div>
                            </div>

                            <!-- OPSI 1: Unggah File Video MP4 (Dropzone) -->
                            <div id="videoFileSection" class="space-y-2">
                                <input type="file" id="videoFileInput" accept="video/mp4,video/webm,video/ogg,video/quicktime" class="hidden" onchange="handleVideoFileSelected(this)">
                                
                                <div id="videoDropzone" onclick="document.getElementById('videoFileInput').click()" class="border-2 border-dashed border-[#A8C8B1] hover:border-[#246B45] bg-[#F5F9F6] hover:bg-[#DCEFE3]/40 rounded-2xl p-4 text-center cursor-pointer transition-all group">
                                    <div class="flex flex-col items-center justify-center space-y-1.5">
                                        <div class="w-10 h-10 rounded-xl bg-white border border-[#E1EAE3] text-[#246B45] flex items-center justify-center text-xl shadow-xs group-hover:scale-105 transition-transform">
                                            <i class="bi bi-film"></i>
                                        </div>
                                        <div class="text-xs font-bold text-slate-800">
                                            <span class="text-[#246B45] font-extrabold">Pilih Berkas Video MP4</span> atau seret video ke sini
                                        </div>
                                        <p class="text-[10px] text-slate-500">Mendukung format video: MP4, WebM, OGG (Maks. 200 MB)</p>
                                    </div>
                                </div>

                                <!-- Video File Preview Container -->
                                <div id="videoFilePreviewContainer" class="hidden p-3 rounded-xl bg-[#F5F9F6] border border-[#E1EAE3] space-y-2">
                                    <div class="flex items-center justify-between text-xs font-bold text-[#24352B]">
                                        <span class="truncate flex items-center gap-1.5">
                                            <i class="bi bi-check-circle-fill text-[#246B45]"></i>
                                            <span id="videoFileNameDisplay">video.mp4</span>
                                        </span>
                                        <span class="text-[10px] text-slate-500" id="videoFileSizeDisplay">18.5 MB</span>
                                    </div>
                                    <div class="aspect-video rounded-lg overflow-hidden bg-slate-950 border border-[#E1EAE3]">
                                        <video id="videoPreviewPlayer" class="w-full h-full object-contain" controls></video>
                                    </div>
                                </div>
                            </div>

                            <!-- OPSI 2: Link Embed YouTube (Hidden default jika mode file aktif) -->
                            <div id="videoUrlSection" class="hidden space-y-1">
                                <label class="block text-xs font-bold text-[#24352B] mb-1">Tautan URL Video (YouTube Embed / Cloud MP4) <span class="text-rose-500">*</span></label>
                                <input type="text" id="videoUrl" placeholder="https://www.youtube.com/embed/..." value="https://www.youtube.com/embed/RXV4X0cOIA0" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E1EAE3] text-xs font-medium text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#38875B]/20 focus:border-[#38875B]">
                                <span class="text-[10px] text-slate-400 block">Contoh: https://www.youtube.com/embed/RXV4X0cOIA0</span>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-[#24352B] mb-1">Judul Video Mikrolearning <span class="text-rose-500">*</span></label>
                                <input type="text" id="videoJudul" required placeholder="Contoh: Mikrolearning 04: Pengolahan Data PODES" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E1EAE3] text-xs font-medium text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#38875B]/20 focus:border-[#38875B]">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-bold text-[#24352B] mb-1">Instruktur / Mentor <span class="text-rose-500">*</span></label>
                                    <input type="text" id="videoCreator" required value="Devira &amp; Hakam (Instruktur BPS)" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E1EAE3] text-xs font-medium text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#38875B]/20 focus:border-[#38875B]">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-[#24352B] mb-1">Durasi Video <span class="text-rose-500">*</span></label>
                                    <input type="text" id="videoDuration" required placeholder="Contoh: 10:45" value="10:00" class="w-full px-3.5 py-2.5 rounded-xl border border-[#E1EAE3] text-xs font-medium text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#38875B]/20 focus:border-[#38875B]">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-[#24352B] mb-1">Deskripsi Singkat Pembelajaran <span class="text-rose-500">*</span></label>
                                <textarea id="videoDesc" rows="3" required placeholder="Jelaskan pokok bahasan yang diajarkan dalam video ini..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#E1EAE3] text-xs font-medium text-[#24352B] focus:outline-none focus:ring-2 focus:ring-[#38875B]/20 focus:border-[#38875B]"></textarea>
                            </div>

                            <div class="pt-2">
                                <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[#246B45] via-[#38875B] to-[#246B45] hover:from-[#194D35] hover:to-[#246B45] text-white font-extrabold text-xs shadow-md hover:shadow-lg transition-all cursor-pointer flex items-center justify-center gap-2">
                                    <i class="bi bi-play-circle-fill text-sm"></i>
                                    <span>Unggah &amp; Publikasikan Video ke Portal Desa</span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Koleksi Video Aktif (lg:col-span-7) -->
                    <div class="lg:col-span-7 bps-card p-6 space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div>
                                <h3 class="text-base font-extrabold text-[#24352B]">Daftar Video Mikrolearning Aktif</h3>
                                <p class="text-xs text-slate-500">Video yang saat ini ditonton oleh 6 desa sebelum pengerjaan post-test</p>
                            </div>
                            <span id="activeVideosCountBadge" class="badge-mint text-xs font-bold px-3 py-1 rounded-full">3 Video</span>
                        </div>

                        <div id="videoListContainer" class="space-y-4">
                            <!-- Injected by JavaScript -->
                        </div>
                    </div>

                </div>

            </section>

        </main>

    </div>

    <!-- ============================================================== -->
    <!-- MODAL DIALOG KEMBALIKAN UNTUK REVISI (CATATAN DARI BPS)         -->
    <!-- ============================================================== -->
    <div id="modalRejectOutput" class="fixed inset-0 z-50 hidden bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full overflow-hidden shadow-2xl border border-rose-300 animate-scaleUp">
            <div class="px-6 py-4 bg-gradient-to-r from-rose-50/70 via-white to-[#F5F9F6] border-b border-rose-200 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-rose-100 text-[#246B45] flex items-center justify-center font-bold text-lg">
                        ↩️
                    </div>
                    <div>
                        <h4 class="text-sm font-extrabold text-[#24352B]">Kembalikan Dokumen untuk Revisi</h4>
                        <p class="text-[11px] text-slate-500" id="rejectModalDesaTarget">Desa Binaan Kolaka Utara</p>
                    </div>
                </div>
                <button type="button" onclick="closeRejectModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer">
                    <i class="bi bi-x-lg text-xs"></i>
                </button>
            </div>
            
            <form id="formRejectOutput" onsubmit="submitRejectOutput(event)" class="p-6 space-y-4 text-xs">
                <input type="hidden" id="rejectOutputId" value="">

                <div>
                    <span class="text-slate-500 block text-[11px]">Judul Dokumen:</span>
                    <strong class="text-[#24352B] text-sm block" id="rejectDocTitle">-</strong>
                </div>

                <div>
                    <label class="block font-bold text-[#24352B] mb-1">Catatan Koreksi / Alasan Perbaikan dari Pembina BPS <span class="text-rose-500">*</span></label>
                    <textarea id="rejectNotes" rows="4" required placeholder="Contoh: Harap lengkapi tabel prevalensi stunting per dusun dan format metadata indikator sesuai pedoman BPS..." class="w-full px-3.5 py-2.5 rounded-xl border border-[#E1EAE3] text-xs font-semibold text-[#24352B] focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-600"></textarea>
                    <span class="text-[10.5px] text-slate-400 mt-1 block">Catatan ini akan langsung tampil di portal operator desa yang bersangkutan. Dokumen <strong>tidak akan dipublikasikan ke publik</strong> sampai desa mengirimkan perbaikan dan disetujui BPS.</span>
                </div>

                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeRejectModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#24352B] font-bold transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-rose-700 to-rose-900 hover:from-rose-800 hover:to-rose-950 text-white font-bold shadow-sm hover:shadow-md transition cursor-pointer flex items-center gap-1.5">
                        <i class="bi bi-send-fill text-xs"></i>
                        <span>Kirim Catatan &amp; Kembalikan Dokumen</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL DETAIL LENGKAP DESA BINAAN (ADMIN BPS EXCLUSIVE PREVIEW)  -->
    <!-- ============================================================== -->
    <div id="modalBpsVillageDetail" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
        <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl border border-[#E1EAE3] max-h-[90vh] flex flex-col animate-in fade-in zoom-in-95 duration-200">
            <!-- Modal Header -->
            <div class="px-6 py-5 bg-gradient-to-r from-[#F5F9F6] via-white to-[#DCEFE3]/40 border-b border-[#E1EAE3] flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-[#DCEFE3] text-[#194D35] flex items-center justify-center text-xl font-bold shadow-2xs">
                        🏡
                    </div>
                    <div>
                        <h4 class="text-base font-extrabold text-[#24352B]" id="detailModalVillageName">Desa Kamisi</h4>
                        <p class="text-xs text-slate-500 font-medium" id="detailModalVillageKec">Kecamatan Kodeoha • Binaan Resmi BPS Kolut</p>
                    </div>
                </div>
                <button type="button" onclick="closeBpsVillageDetail()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center transition cursor-pointer">
                    <i class="bi bi-x-lg text-xs"></i>
                </button>
            </div>

            <!-- Modal Body (Scrollable) -->
            <div class="p-6 space-y-5 overflow-y-auto text-xs flex-1">
                <!-- Status & Progress Overview Cards -->
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="p-3 rounded-2xl bg-[#F5F9F6] border border-[#E1EAE3]">
                        <span class="text-[10.5px] font-bold text-slate-500 block">Status Pembinaan</span>
                        <span class="text-xs font-black text-[#194D35] mt-0.5 block" id="detailModalStatus">Mandiri Unggul</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-emerald-50/70 border border-emerald-200">
                        <span class="text-[10.5px] font-bold text-slate-500 block">Skor LKE BPS</span>
                        <span class="text-base font-black text-[#194D35] mt-0.5 block" id="detailModalScore">98%</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-amber-50/70 border border-amber-200">
                        <span class="text-[10.5px] font-bold text-slate-500 block">Progres Kegiatan</span>
                        <span class="text-base font-black text-amber-800 mt-0.5 block" id="detailModalProgress">100%</span>
                    </div>
                    <div class="p-3 rounded-2xl bg-indigo-50/70 border border-indigo-200">
                        <span class="text-[10.5px] font-bold text-slate-500 block">Kelengkapan Data</span>
                        <span class="text-base font-black text-indigo-800 mt-0.5 block" id="detailModalDataReadiness">98%</span>
                    </div>
                </div>

                <!-- Tim Agen Statistik & Pembina BPS -->
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-2">
                    <h5 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="bi bi-people-fill text-[#246B45]"></i>
                        <span>Personel Pembinaan &amp; Pengelola Data</span>
                    </h5>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1 text-[11.5px]">
                        <div>
                            <span class="text-slate-400 block text-[10.5px]">Agen Statistik Desa:</span>
                            <span class="font-extrabold text-slate-800" id="detailModalAgen">Operator Database SDI Desa</span>
                        </div>
                        <div>
                            <span class="text-slate-400 block text-[10.5px]">Pembina Pendamping BPS:</span>
                            <span class="font-extrabold text-[#194D35]" id="detailModalPembina">Tim Fungsional Statistik BPS Kolut</span>
                        </div>
                    </div>
                </div>

                <!-- 7 Indikator Kelengkapan Data -->
                <div class="space-y-2.5">
                    <h5 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="bi bi-check2-circle text-emerald-600"></i>
                        <span>Status Kesiapan 7 Pilar Data Desa</span>
                    </h5>
                    <div id="detailModalPillarsGrid" class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        <!-- Populated by JS -->
                    </div>
                </div>

                <!-- Daftar 6 Tahapan Kegiatan Program -->
                <div class="space-y-2.5">
                    <h5 class="text-xs font-black text-slate-800 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="bi bi-list-check text-[#4F46E5]"></i>
                        <span>Tahapan Pelaksanaan Program Desa Cantik</span>
                    </h5>
                    <div id="detailModalActivitiesList" class="space-y-2">
                        <!-- Populated by JS -->
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3 shrink-0">
                <span class="text-[11px] text-slate-500 font-medium" id="detailModalFooterUpdate">Pembaruan terakhir: 25 Feb 2026</span>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="closeBpsVillageDetail()" class="px-4 py-2 rounded-xl bg-white border border-slate-200 hover:bg-slate-100 text-[#24352B] font-bold cursor-pointer">
                        Tutup
                    </button>
                    <a href="#" id="detailModalVisitLink" target="_blank" class="px-4 py-2 rounded-xl bg-[#246B45] hover:bg-[#194D35] text-white font-extrabold flex items-center gap-1.5 shadow-sm cursor-pointer">
                        <span>Buka Halaman Desa</span>
                        <i class="bi bi-box-arrow-up-right text-[10px]"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>


    <!-- MODAL REVIEW LKE DESA -->
    <div id="modalReviewLke" class="fixed inset-0 z-50 hidden bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-2xl w-full overflow-hidden shadow-2xl border border-[#E1EAE3] animate-scaleUp">
            <div class="px-6 py-4 bg-gradient-to-r from-[#F5F9F6] via-white to-[#DCEFE3]/40 border-b border-[#E1EAE3] flex items-center justify-between">
                <div>
                    <h4 class="text-base font-extrabold text-[#24352B]" id="modalLkeTitle">Evaluasi LKE Desa</h4>
                    <p class="text-xs text-slate-500" id="modalLkeSubtitle">Pemeriksaan 44 Indikator Desa Cantik</p>
                </div>
                <button type="button" onclick="closeLkeModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center cursor-pointer">
                    <i class="bi bi-x-lg text-xs"></i>
                </button>
            </div>
            <div class="p-6 space-y-4 text-xs">
                <div class="grid grid-cols-3 gap-3">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-500 block">Skor LKE Mandiri</span>
                        <span class="text-lg font-black text-[#246B45]" id="modalLkeScore">98%</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-500 block">Status Kategori</span>
                        <span class="text-xs font-bold text-[#194D35]" id="modalLkeCategory">Bahari Mandiri</span>
                    </div>
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                        <span class="text-[10px] text-slate-500 block">Verifikasi BPS</span>
                        <span class="text-xs font-bold text-[#246B45]">Terverifikasi Lengkap</span>
                    </div>
                </div>
                <div class="p-4 rounded-xl bg-[#DCEFE3]/60 border border-[#A8C8B1] text-[#194D35] leading-relaxed" id="modalLkeNotes">
                    Seluruh 44 indikator telah terpenuhi. Dokumen bukti dukung SK Tim Agen Statistik Desa, buku monografi, dan website desa telah terverifikasi oleh BPS Kabupaten Kolaka Utara.
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" onclick="closeLkeModal()" class="px-4 py-2 rounded-xl bg-slate-100 text-[#24352B] font-bold hover:bg-slate-200 cursor-pointer">Tutup</button>
                    <button type="button" onclick="approveLkeAlert()" class="px-4 py-2 rounded-xl bg-[#246B45] text-white font-bold hover:bg-[#194D35] cursor-pointer">✓ Tandai Disetujui Penuh</button>
                </div>
            </div>
        </div>
    </div>

    <!-- TOAST NOTIFICATION -->
    <div id="bpsToast" class="fixed bottom-6 right-6 z-50 hidden px-5 py-3 rounded-2xl bg-[#194D35] text-white text-xs font-bold shadow-2xl border border-[#38875B] animate-bounce"></div>

    <!-- JAVASCRIPT LOGIC -->
    <script>
        let activeVerifikasiFilter = 'all';

        // Check Auth BPS on Load (WAJIB SANDI BPS)
        document.addEventListener('DOMContentLoaded', () => {
            const isAuthed = checkBpsAuthOnLoad();
            if (isAuthed) {
                switchBpsTab('dashboard');
                renderBpsDashboard();
                renderMonitoringTable();
                renderVerifikasiOutputs();
                if (typeof renderBpsDashboard === 'function') renderBpsDashboard();
                renderMaterialsList();
                renderVideosList();
            }
        });

        function checkBpsAuthOnLoad() {
            const auth = typeof getDescanAuth === 'function' ? getDescanAuth() : null;
            const gate = document.getElementById('bpsLoginGate');
            const ws = document.getElementById('bpsWorkspace');
            const statusBadge = document.getElementById('bpsHeaderSessionStatus');

            if (!auth || !auth.isBps) {
                // Sesi belum login atau bukan BPS: Kunci halaman dan tampilkan gate sandi!
                if (gate) gate.classList.remove('hidden');
                if (ws) ws.classList.add('hidden');
                if (statusBadge) {
                    statusBadge.innerHTML = '<span class="w-2 h-2 rounded-full bg-amber-500"></span><span class="text-xs font-bold text-amber-800">Menunggu Sandi BPS</span>';
                    statusBadge.className = 'hidden md:flex items-center gap-2.5 px-3 py-1.5 rounded-xl bg-amber-50 border border-amber-200';
                }
                return false;
            }

            // Sudah terautentikasi resmi BPS: Buka workspace monitoring
            if (gate) gate.classList.add('hidden');
            if (ws) ws.classList.remove('hidden');
            if (statusBadge) {
                statusBadge.innerHTML = '<span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span><span class="text-xs font-extrabold text-emerald-800">Sesi Admin BPS Aktif</span>';
                statusBadge.className = 'hidden md:flex items-center gap-2.5 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200';
            }
            return true;
        }

        function handleBpsGateLogin(e) {
            e.preventDefault();
            const email = document.getElementById('gateInputBpsEmail').value.trim();
            const pass = document.getElementById('gateInputBpsPassword').value.trim();
            const errAlert = document.getElementById('bpsGateErrorAlert');
            const errText = document.getElementById('bpsGateErrorText');

            if (typeof validateDescanLogin !== 'function') {
                alert('Modul autentikasi belum siap.');
                return;
            }

            const res = validateDescanLogin(email, pass, 'bps');
            if (!res.success) {
                if (errAlert && errText) {
                    errText.textContent = res.message || 'Kata sandi Admin BPS salah. Silakan coba lagi.';
                    errAlert.classList.remove('hidden');
                }
                return;
            }

            setDescanAuth(res.account);
            if (errAlert) errAlert.classList.add('hidden');
            showBpsToast('✓ Berhasil masuk sebagai Admin BPS! Membuka portal...');
            setTimeout(() => {
                checkBpsAuthOnLoad();
                switchBpsTab('dashboard');
                renderBpsDashboard();
                renderMonitoringTable();
                renderVerifikasiOutputs();
                if (typeof renderBpsDashboard === 'function') renderBpsDashboard();
                renderMaterialsList();
                renderVideosList();
            }, 300);
        }

        function autofillBpsGate() {
            const pass = document.getElementById('gateInputBpsPassword');
            if (pass && typeof DESCAN_ACCOUNTS !== 'undefined' && DESCAN_ACCOUNTS.bps) {
                pass.value = DESCAN_ACCOUNTS.bps.password;
                showBpsToast('✓ Sandi resmi Admin BPS terisi otomatis!');
            }
        }

        function toggleBpsPasswordVisibility(fieldId) {
            const inp = document.getElementById(fieldId);
            const icon = document.getElementById('gateBpsEyeIcon');
            if (inp) {
                if (inp.type === 'password') {
                    inp.type = 'text';
                    if (icon) icon.className = 'bi bi-eye-slash';
                } else {
                    inp.type = 'password';
                    if (icon) icon.className = 'bi bi-eye';
                }
            }
        }

        // Mobile Sidebar Toggle
        function toggleSidebar(forceState) {
            const sidebar = document.getElementById('bpsSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (!sidebar || !backdrop) return;

            const isOpen = !sidebar.classList.contains('-translate-x-full');
            const targetState = typeof forceState === 'boolean' ? forceState : !isOpen;

            if (targetState) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        function logoutAdminBps() {
            clearDescanAuth();
            showBpsToast('✓ Berhasil keluar dari akun Admin BPS');
            setTimeout(() => {
                checkBpsAuthOnLoad();
                const pass = document.getElementById('gateInputBpsPassword');
                if (pass) pass.value = '';
            }, 400);
        }

        // ==============================================================
        // BPS DASHBOARD: DATA STORE & INTERACTIVE CONTROLLERS
        // ==============================================================
        let bpsCharts = {};
        let activeBpsActivityFilter = 'all';

        const BPS_DASHBOARD_DATA = {
            kpi: {
                totalDesa: 6,
                desaAktif: 5,
                desaPersiapan: 1,
                totalKegiatan: 28,
                totalDokumen: 42,
                dokumenTerbit: 8,
                dokumenPending: 1,
                rataRataLke: 85.8
            },
            villages: [
                {
                    key: 'kamisi',
                    name: 'Desa Kamisi',
                    kec: 'Kodeoha',
                    statusPembinaan: 'Mandiri Unggul',
                    statusClass: 'badge-mint text-[#194D35]',
                    statusKegiatan: 'Sudah Melaksanakan',
                    progresKegiatan: 100,
                    kegiatanSelesai: 6,
                    kegiatanTotal: 6,
                    kelengkapanData: 98,
                    skorLke: 98,
                    updateTerakhir: '25 Feb 2026, 14:20',
                    agen: 'Syamsul Bahri (Kades) & Tim Agen Kamisi',
                    pembina: 'Fungsional Statistik BPS Kec. Kodeoha',
                    kelengkapan: {
                        'Profil Desa': true,
                        'Demografi & Piramida': true,
                        'Potensi Wilayah': true,
                        'Komoditas & Usaha': true,
                        'Peta WebGIS': true,
                        'Galeri Dokumentasi': true,
                        'Dokumen Pendukung': true
                    },
                    kegiatanList: [
                        { nama: 'Bimtek Agen Statistik Desa', tanggal: '12 Jan 2026', status: 'Selesai' },
                        { nama: 'Sosialisasi & Identifikasi Variabel PODES', tanggal: '20 Jan 2026', status: 'Selesai' },
                        { nama: 'Pencacahan Lapangan Potensi Desa', tanggal: '02 Feb 2026', status: 'Selesai' },
                        { nama: 'Pengolahan & Tabulasi Data Statistik', tanggal: '10 Feb 2026', status: 'Selesai' },
                        { nama: 'Penyusunan Monografi & Leaflet Publik', tanggal: '18 Feb 2026', status: 'Selesai' },
                        { nama: 'Sidang Pleno Evaluasi Kepatuhan LKE', tanggal: '24 Feb 2026', status: 'Selesai' }
                    ]
                },
                {
                    key: 'koroha',
                    name: 'Desa Koroha',
                    kec: 'Kodeoha',
                    statusPembinaan: 'Pembinaan Intensif',
                    statusClass: 'badge-rose text-[#246B45]',
                    statusKegiatan: 'Sudah Melaksanakan',
                    progresKegiatan: 67,
                    kegiatanSelesai: 4,
                    kegiatanTotal: 6,
                    kelengkapanData: 74,
                    skorLke: 72,
                    updateTerakhir: '24 Feb 2026, 10:15',
                    agen: 'Ahmad Dahlan & Operator Data Koroha',
                    pembina: 'Seksi IPDS BPS Kolaka Utara',
                    kelengkapan: {
                        'Profil Desa': true,
                        'Demografi & Piramida': true,
                        'Potensi Wilayah': true,
                        'Komoditas & Usaha': true,
                        'Peta WebGIS': false,
                        'Galeri Dokumentasi': true,
                        'Dokumen Pendukung': false
                    },
                    kegiatanList: [
                        { nama: 'Bimtek Agen Statistik Desa', tanggal: '14 Jan 2026', status: 'Selesai' },
                        { nama: 'Sosialisasi & Identifikasi Variabel PODES', tanggal: '22 Jan 2026', status: 'Selesai' },
                        { nama: 'Pencacahan Lapangan Potensi Desa', tanggal: '05 Feb 2026', status: 'Selesai' },
                        { nama: 'Pengolahan & Tabulasi Data Statistik', tanggal: '15 Feb 2026', status: 'Selesai' },
                        { nama: 'Penyusunan Monografi & Infografis', tanggal: '25 Feb 2026', status: 'Dalam Proses' },
                        { nama: 'Sidang Pleno Evaluasi Kepatuhan LKE', tanggal: '02 Mar 2026', status: 'Dijadwalkan' }
                    ]
                },
                {
                    key: 'malamala',
                    name: 'Kelurahan Mala-Mala',
                    kec: 'Kodeoha',
                    statusPembinaan: 'Mandiri Maju',
                    statusClass: 'badge-emerald text-[#065F46]',
                    statusKegiatan: 'Sudah Melaksanakan',
                    progresKegiatan: 100,
                    kegiatanSelesai: 6,
                    kegiatanTotal: 6,
                    kelengkapanData: 94,
                    skorLke: 93,
                    updateTerakhir: '25 Feb 2026, 11:30',
                    agen: 'Lurah & Sekretariat SDI Kelurahan',
                    pembina: 'Tim Fungsional Statistik BPS Kolut',
                    kelengkapan: {
                        'Profil Desa': true,
                        'Demografi & Piramida': true,
                        'Potensi Wilayah': true,
                        'Komoditas & Usaha': true,
                        'Peta WebGIS': true,
                        'Galeri Dokumentasi': true,
                        'Dokumen Pendukung': true
                    },
                    kegiatanList: [
                        { nama: 'Bimtek Agen Statistik Desa', tanggal: '10 Jan 2026', status: 'Selesai' },
                        { nama: 'Sosialisasi & Identifikasi Variabel PODES', tanggal: '18 Jan 2026', status: 'Selesai' },
                        { nama: 'Pencacahan Lapangan Potensi Kelurahan', tanggal: '30 Jan 2026', status: 'Selesai' },
                        { nama: 'Pengolahan Data Sektoral Perkotaan', tanggal: '08 Feb 2026', status: 'Selesai' },
                        { nama: 'Publikasi Digital & Leaflet Kelurahan', tanggal: '16 Feb 2026', status: 'Selesai' },
                        { nama: 'Sidang Pleno Evaluasi Kepatuhan LKE', tanggal: '23 Feb 2026', status: 'Selesai' }
                    ]
                },
                {
                    key: 'lapolu',
                    name: 'Desa Lapolu',
                    kec: 'Tiwu',
                    statusPembinaan: 'Mandiri Pratama',
                    statusClass: 'badge-ice text-[#246B45]',
                    statusKegiatan: 'Sudah Melaksanakan',
                    progresKegiatan: 83,
                    kegiatanSelesai: 5,
                    kegiatanTotal: 6,
                    kelengkapanData: 89,
                    skorLke: 88,
                    updateTerakhir: '23 Feb 2026, 16:45',
                    agen: 'M. Yusuf & Tim Data Desa Lapolu',
                    pembina: 'Fungsional Statistik BPS Kec. Tiwu',
                    kelengkapan: {
                        'Profil Desa': true,
                        'Demografi & Piramida': true,
                        'Potensi Wilayah': true,
                        'Komoditas & Usaha': true,
                        'Peta WebGIS': true,
                        'Galeri Dokumentasi': true,
                        'Dokumen Pendukung': false
                    },
                    kegiatanList: [
                        { nama: 'Bimtek Agen Statistik Desa', tanggal: '15 Jan 2026', status: 'Selesai' },
                        { nama: 'Sosialisasi & Identifikasi Variabel PODES', tanggal: '24 Jan 2026', status: 'Selesai' },
                        { nama: 'Pencacahan Komoditas Pertanian Kakao', tanggal: '06 Feb 2026', status: 'Selesai' },
                        { nama: 'Pengolahan Data Statistik Sektoral', tanggal: '14 Feb 2026', status: 'Selesai' },
                        { nama: 'Penyusunan Monografi Desa Lapolu', tanggal: '20 Feb 2026', status: 'Selesai' },
                        { nama: 'Sidang Pleno Evaluasi Kepatuhan LKE', tanggal: '28 Feb 2026', status: 'Dalam Proses' }
                    ]
                },
                {
                    key: 'tanggeawo',
                    name: 'Desa Tanggeawo',
                    kec: 'Tiwu',
                    statusPembinaan: 'Tahap Penyempurnaan',
                    statusClass: 'badge-amber text-[#92400E]',
                    statusKegiatan: 'Sudah Melaksanakan',
                    progresKegiatan: 67,
                    kegiatanSelesai: 4,
                    kegiatanTotal: 6,
                    kelengkapanData: 82,
                    skorLke: 84,
                    updateTerakhir: '22 Feb 2026, 09:10',
                    agen: 'Kaur Perencanaan & Admin SDI Tanggeawo',
                    pembina: 'Tim Fungsional BPS Kolut',
                    kelengkapan: {
                        'Profil Desa': true,
                        'Demografi & Piramida': true,
                        'Potensi Wilayah': true,
                        'Komoditas & Usaha': true,
                        'Peta WebGIS': false,
                        'Galeri Dokumentasi': true,
                        'Dokumen Pendukung': true
                    },
                    kegiatanList: [
                        { nama: 'Bimtek Agen Statistik Desa', tanggal: '16 Jan 2026', status: 'Selesai' },
                        { nama: 'Sosialisasi & Identifikasi Variabel PODES', tanggal: '25 Jan 2026', status: 'Selesai' },
                        { nama: 'Pencacahan Lapangan Komoditas', tanggal: '08 Feb 2026', status: 'Selesai' },
                        { nama: 'Pengolahan Data Sektoral', tanggal: '17 Feb 2026', status: 'Selesai' },
                        { nama: 'Revisi Monografi Sesuai Catatan BPS', tanggal: '24 Feb 2026', status: 'Dalam Proses' },
                        { nama: 'Sidang Pleno Evaluasi Kepatuhan LKE', tanggal: '04 Mar 2026', status: 'Dijadwalkan' }
                    ]
                },
                {
                    key: 'mattirobulu',
                    name: 'Desa Mattiro Bulu',
                    kec: 'Tiwu',
                    statusPembinaan: 'Tahap Pendampingan',
                    statusClass: 'badge-amber text-[#24352B]',
                    statusKegiatan: 'Tahap Persiapan Evaluasi',
                    progresKegiatan: 50,
                    kegiatanSelesai: 3,
                    kegiatanTotal: 6,
                    kelengkapanData: 76,
                    skorLke: 79,
                    updateTerakhir: '20 Feb 2026, 13:00',
                    agen: 'Sekdes & Operator Data Mattiro Bulu',
                    pembina: 'Seksi Statistik Sosial BPS Kolut',
                    kelengkapan: {
                        'Profil Desa': true,
                        'Demografi & Piramida': true,
                        'Potensi Wilayah': true,
                        'Komoditas & Usaha': false,
                        'Peta WebGIS': true,
                        'Galeri Dokumentasi': false,
                        'Dokumen Pendukung': false
                    },
                    kegiatanList: [
                        { nama: 'Bimtek Agen Statistik Desa', tanggal: '18 Jan 2026', status: 'Selesai' },
                        { nama: 'Sosialisasi Program Desa Cantik', tanggal: '27 Jan 2026', status: 'Selesai' },
                        { nama: 'Pencacahan Lapangan Sektoral', tanggal: '11 Feb 2026', status: 'Selesai' },
                        { nama: 'Pengolahan & Pemetaan WebGIS Dusun', tanggal: '22 Feb 2026', status: 'Dalam Proses' },
                        { nama: 'Penyusunan Output Publikasi', tanggal: '28 Feb 2026', status: 'Dijadwalkan' },
                        { nama: 'Sidang Pleno Evaluasi Kepatuhan LKE', tanggal: '06 Mar 2026', status: 'Dijadwalkan' }
                    ]
                }
            ],
            aktivitas: [
                {
                    tipe: 'dokumen',
                    ikon: 'bi-file-earmark-check-fill text-emerald-600 bg-emerald-50 border border-emerald-200',
                    judul: 'Verifikasi Dokumen Output Disetujui',
                    deskripsi: 'BPS menyetujui publikasi Leaflet Tematik Potensi Maritim Desa Kamisi untuk tayang di portal publik Desa Cantik.',
                    waktu: 'Hari ini, 09:20 WITA',
                    aktor: 'Tim BPS Kolut',
                    desa: 'Desa Kamisi'
                },
                {
                    tipe: 'statistik',
                    ikon: 'bi-database-fill-up text-[#246B45] bg-[#F5F9F6] border border-[#E1EAE3]',
                    judul: 'Pembaruan Data Statistik Komoditas Desa',
                    deskripsi: 'Operator desa memperbarui estimasi panen kakao 190 Ha dan perikanan tangkap teri 35 ton/tahun.',
                    waktu: 'Kemarin, 14:45 WITA',
                    aktor: 'Operator Desa',
                    desa: 'Desa Koroha'
                },
                {
                    tipe: 'dokumen',
                    ikon: 'bi-file-earmark-arrow-up-fill text-amber-600 bg-amber-50 border border-amber-200',
                    judul: 'Pengunggahan Draf Monografi Revisi',
                    deskripsi: 'Operator Desa Tanggeawo mengunggah berkas revisi Buku Monografi Statistik sesuai arahan koreksi BPS.',
                    waktu: '24 Feb 2026, 16:10 WITA',
                    aktor: 'Operator Desa',
                    desa: 'Desa Tanggeawo'
                },
                {
                    tipe: 'kegiatan',
                    ikon: 'bi-people-fill text-purple-600 bg-purple-50 border border-purple-200',
                    judul: 'Bimtek Agen Statistik Desa Tatap Muka',
                    deskripsi: 'Pendampingan teknis standarisasi metadata SDI dan pengisian indikator PODES di kantor desa.',
                    waktu: '23 Feb 2026, 10:00 WITA',
                    aktor: 'Pembina BPS',
                    desa: 'Desa Lapolu'
                },
                {
                    tipe: 'lke',
                    ikon: 'bi-clipboard2-check-fill text-[#246B45] bg-[#DCEFE3] border border-[#A8C8B1]',
                    judul: 'Penilaian Kepatuhan LKE 44 Indikator',
                    deskripsi: 'Evaluasi berkala kepatuhan LKE Kelurahan Mala-Mala mencapai skor 93% (Kategori Mandiri Maju).',
                    waktu: '22 Feb 2026, 11:30 WITA',
                    aktor: 'Admin BPS',
                    desa: 'Kelurahan Mala-Mala'
                },
                {
                    tipe: 'statistik',
                    ikon: 'bi-geo-alt-fill text-teal-600 bg-teal-50 border border-teal-200',
                    judul: 'Sinkronisasi Batas Spasial WebGIS Dusun',
                    deskripsi: 'Integrasi titik koordinat fasilitas pendidikan, posyandu, dan batas SLS Dusun Desa Mattiro Bulu.',
                    waktu: '20 Feb 2026, 15:20 WITA',
                    aktor: 'Operator Desa',
                    desa: 'Desa Mattiro Bulu'
                }
            ]
        };

        // Smooth Counter Animation for Dashboard KPI numbers
        function animateBpsCounter(elementId, targetValue, duration = 800, decimals = 0) {
            const el = document.getElementById(elementId);
            if (!el) return;
            const start = 0;
            const startTime = performance.now();

            function updateCounter(now) {
                const elapsed = now - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const ease = 1 - Math.pow(1 - progress, 3);
                const current = start + (targetValue - start) * ease;
                
                el.textContent = decimals > 0 ? current.toFixed(decimals) : Math.round(current).toString();
                
                if (progress < 1) {
                    requestAnimationFrame(updateCounter);
                } else {
                    el.textContent = decimals > 0 ? targetValue.toFixed(decimals) : targetValue.toString();
                }
            }
            requestAnimationFrame(updateCounter);
        }

        function renderBpsDashboard() {
            // 1. Sync counts from village outputs repository
            const allOutputs = (typeof getVillageOutputs === 'function') ? getVillageOutputs() : [];
            const cntPending = allOutputs.filter(o => (o.status || '').toLowerCase().includes('menunggu')).length;
            const cntApproved = allOutputs.filter(o => (o.status || '').toLowerCase().includes('terverifikasi') || (o.status || '').toLowerCase().includes('setujui')).length;
            
            const heroPending = document.getElementById('dashHeroPendingCnt');
            if (heroPending) heroPending.textContent = `${cntPending} Menunggu`;

            const elPending = document.getElementById('kpiDokumenPending');
            const elApproved = document.getElementById('kpiDokumenTerbit');
            if (elPending) elPending.textContent = cntPending;
            if (elApproved) elApproved.textContent = cntApproved;

            // 2. Animate KPI numbers
            animateBpsCounter('kpiTotalDesa', BPS_DASHBOARD_DATA.kpi.totalDesa);
            animateBpsCounter('kpiDesaAktif', BPS_DASHBOARD_DATA.kpi.desaAktif);
            animateBpsCounter('kpiTotalKegiatan', BPS_DASHBOARD_DATA.kpi.totalKegiatan);
            animateBpsCounter('kpiTotalDokumen', allOutputs.length > 0 ? allOutputs.length + 32 : BPS_DASHBOARD_DATA.kpi.totalDokumen);
            animateBpsCounter('kpiRataRataLke', BPS_DASHBOARD_DATA.kpi.rataRataLke, 800, 1);

            // 3. Render Charts
            initOrUpdateBpsCharts('all');

            // 4. Render Table
            filterBpsDashboardTable();

            // 5. Render Data Readiness Matrix
            renderBpsDataReadiness();

            // 6. Render Activities Timeline
            renderBpsActivities();
        }

        function refreshDashboardData() {
            showBpsToast('↻ Memperbarui data statistik & grafik dashboard...');
            renderBpsDashboard();
        }

        function scrollToSection(id) {
            const el = document.getElementById(id);
            if (el) el.scrollIntoView({ behavior: 'smooth' });
        }

        // ==========================================
        // CHART CONTROLLERS (CHART.JS)
        // ==========================================
        function initOrUpdateBpsCharts(filterKec = 'all') {
            if (typeof Chart === 'undefined') return;

            Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
            Chart.defaults.font.size = 11;
            Chart.defaults.color = '#475569';

            const filteredVillages = filterKec === 'all' 
                ? BPS_DASHBOARD_DATA.villages 
                : BPS_DASHBOARD_DATA.villages.filter(v => v.kec.toLowerCase() === filterKec.toLowerCase());

            // 1. CHART 1: LKE Scores Comparison Bar Chart
            const canvasLke = document.getElementById('chartBpsLkeComparison');
            if (canvasLke) {
                if (bpsCharts.lke) bpsCharts.lke.destroy();

                const labels = filteredVillages.map(v => v.name.replace('Desa ', '').replace('Kelurahan ', 'Kel. '));
                const dataScores = filteredVillages.map(v => v.skorLke);
                
                // Color array: darker blue for high score, emerald for >=90, amber for <80
                const bgColors = dataScores.map(score => {
                    if (score >= 90) return '#194D35'; // Deep Forest Green
                    if (score >= 80) return '#246B45'; // Forest Green
                    return '#D97706'; // Amber Warning
                });

                bpsCharts.lke = new Chart(canvasLke, {
                    type: 'bar',
                    data: {
                        labels: labels,
                        datasets: [
                            {
                                label: 'Skor LKE Mandiri (%)',
                                data: dataScores,
                                backgroundColor: bgColors,
                                borderRadius: 8,
                                maxBarThickness: 38
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0F172A',
                                padding: 10,
                                cornerRadius: 8,
                                callbacks: {
                                    afterLabel: function(ctx) {
                                        const idx = ctx.dataIndex;
                                        const v = filteredVillages[idx];
                                        return `Kecamatan: ${v.kec}\nStatus: ${v.statusPembinaan}\nKelengkapan: ${v.kelengkapanData}%`;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false }
                            },
                            y: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    stepSize: 20,
                                    callback: v => v + '%'
                                },
                                grid: { color: '#F1F5F9' }
                            }
                        }
                    }
                });
            }

            // 2. CHART 2: Status Distribution Donut Chart
            const canvasDonut = document.getElementById('chartBpsCategoryDonut');
            if (canvasDonut) {
                if (bpsCharts.donut) bpsCharts.donut.destroy();

                const counts = {
                    'Mandiri Unggul': 0,
                    'Mandiri Maju/Pratama': 0,
                    'Tahap Pendampingan': 0
                };

                filteredVillages.forEach(v => {
                    if (v.skorLke >= 90) counts['Mandiri Unggul']++;
                    else if (v.skorLke >= 80) counts['Mandiri Maju/Pratama']++;
                    else counts['Tahap Pendampingan']++;
                });

                bpsCharts.donut = new Chart(canvasDonut, {
                    type: 'doughnut',
                    data: {
                        labels: ['Mandiri Unggul', 'Mandiri Maju/Pratama', 'Tahap Pendampingan'],
                        datasets: [
                            {
                                data: [counts['Mandiri Unggul'], counts['Mandiri Maju/Pratama'], counts['Tahap Pendampingan']],
                                backgroundColor: ['#194D35', '#246B45', '#38875B'],
                                borderWidth: 3,
                                borderColor: '#FFFFFF',
                                hoverOffset: 4
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0F172A',
                                padding: 10,
                                cornerRadius: 8
                            }
                        }
                    }
                });
            }

            // 3. CHART 3: Timeline Trend Composite Line Chart
            const canvasTrend = document.getElementById('chartBpsTimelineTrend');
            if (canvasTrend) {
                if (bpsCharts.trend) bpsCharts.trend.destroy();

                const quarters = ['Okt 2025', 'Nov 2025', 'Des 2025', 'Jan 2026', 'Feb 2026', 'Mar 2026 (Target)'];
                const dataKegiatan = [4, 9, 14, 21, 28, 36];
                const dataDokumen = [2, 6, 12, 24, 42, 54];

                bpsCharts.trend = new Chart(canvasTrend, {
                    type: 'line',
                    data: {
                        labels: quarters,
                        datasets: [
                            {
                                label: 'Akumulasi Sesi Kegiatan Terlaksana',
                                data: dataKegiatan,
                                borderColor: '#246B45',
                                backgroundColor: 'rgba(2, 132, 199, 0.08)',
                                fill: true,
                                tension: 0.35,
                                pointBackgroundColor: '#246B45',
                                pointBorderColor: '#FFFFFF',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6
                            },
                            {
                                label: 'Akumulasi Dokumen & Laporan Sektoral',
                                data: dataDokumen,
                                borderColor: '#059669',
                                backgroundColor: 'transparent',
                                borderDash: [4, 4],
                                tension: 0.35,
                                pointBackgroundColor: '#059669',
                                pointBorderColor: '#FFFFFF',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#0F172A',
                                padding: 10,
                                cornerRadius: 8
                            }
                        },
                        scales: {
                            x: { grid: { display: false } },
                            y: {
                                beginAtZero: true,
                                grid: { color: '#F1F5F9' }
                            }
                        }
                    }
                });
            }
        }

        function updateBpsCharts(filterVal) {
            initOrUpdateBpsCharts(filterVal);
        }

        // ==========================================
        // MONITORING TABLE: FILTER, SEARCH & SORT
        // ==========================================
        function filterBpsDashboardTable() {
            const searchVal = (document.getElementById('bpsTableSearch')?.value || '').toLowerCase().trim();
            const statusVal = document.getElementById('bpsTableFilterStatus')?.value || 'all';
            const kecVal = document.getElementById('bpsTableFilterKec')?.value || 'all';
            const sortVal = document.getElementById('bpsTableSort')?.value || 'score-desc';

            let items = [...BPS_DASHBOARD_DATA.villages];

            // 1. Search Filter
            if (searchVal) {
                items = items.filter(v => 
                    v.name.toLowerCase().includes(searchVal) || 
                    v.kec.toLowerCase().includes(searchVal) ||
                    v.statusPembinaan.toLowerCase().includes(searchVal)
                );
            }

            // 2. Status Filter
            if (statusVal === 'mandiri') {
                items = items.filter(v => v.skorLke >= 90);
            } else if (statusVal === 'pratama') {
                items = items.filter(v => v.skorLke >= 80 && v.skorLke < 90);
            } else if (statusVal === 'pendampingan') {
                items = items.filter(v => v.skorLke < 80);
            }

            // 3. Kecamatan Filter
            if (kecVal !== 'all') {
                items = items.filter(v => v.kec.toLowerCase() === kecVal.toLowerCase());
            }

            // 4. Sort
            if (sortVal === 'score-desc') {
                items.sort((a, b) => b.skorLke - a.skorLke);
            } else if (sortVal === 'score-asc') {
                items.sort((a, b) => a.skorLke - b.skorLke);
            } else if (sortVal === 'name-asc') {
                items.sort((a, b) => a.name.localeCompare(b.name));
            } else if (sortVal === 'activity-desc') {
                items.sort((a, b) => b.kegiatanSelesai - a.kegiatanSelesai);
            }

            // Update Count
            const cntEl = document.getElementById('bpsTableTotalCount');
            if (cntEl) cntEl.textContent = items.length;

            // Render Rows
            const tbody = document.getElementById('bpsDashboardTableBody');
            if (!tbody) return;

            if (items.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" class="py-10 text-center text-slate-500">
                            <i class="bi bi-search text-2xl block mb-2 text-slate-300"></i>
                            <div class="font-bold text-sm text-[#24352B]">Tidak ada desa binaan yang cocok</div>
                            <div class="text-xs text-slate-400 mt-1">Coba sesuaikan kata kunci pencarian atau reset filter.</div>
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = items.map((v, idx) => `
                <tr class="hover:bg-sky-50/40 transition">
                    <td class="py-3.5 px-4 font-black text-[#24352B]">
                        <div class="flex items-center gap-2.5">
                            <span class="w-6 h-6 rounded-lg bg-[#DCEFE3] text-[#194D35] border border-[#A8C8B1] flex items-center justify-center text-[10.5px] font-black">${idx + 1}</span>
                            <div>
                                <div class="font-extrabold text-[#24352B]">${v.name}</div>
                                <div class="text-[10px] text-slate-400 font-semibold">SK Penetapan: BPS-2026/04</div>
                            </div>
                        </div>
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="text-xs font-bold text-[#24352B]">Kec. ${v.kec}</span>
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-black ${v.statusClass} border border-current/20">
                            ${v.statusPembinaan}
                        </span>
                    </td>
                    <td class="py-3.5 px-4">
                        ${(() => {
                            let progColor = 'from-[#16A34A] to-[#22C55E]';
                            let progTxt = 'text-[#15803D]';
                            if (v.progresKegiatan < 70) {
                                progColor = 'from-[#D97706] to-[#FBBF24]';
                                progTxt = 'text-[#B45309]';
                            } else if (v.progresKegiatan < 85) {
                                progColor = 'from-[#0284C7] to-[#38BDF8]';
                                progTxt = 'text-[#0284C7]';
                            }
                            return `
                                <div class="w-36 space-y-1">
                                    <div class="flex justify-between text-[10px] font-bold">
                                        <span class="text-[#6B7D71]">${v.kegiatanSelesai} / ${v.kegiatanTotal} Sesi</span>
                                        <span class="${progTxt} font-black">${v.progresKegiatan}%</span>
                                    </div>
                                    <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                        <div class="h-full bg-gradient-to-r ${progColor} transition-all duration-700" style="width: ${v.progresKegiatan}%"></div>
                                    </div>
                                </div>
                            `;
                        })()}
                    </td>
                    <td class="py-3.5 px-4 text-center">
                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-800 font-black text-xs">
                            ${v.kegiatanSelesai} Sesi
                        </span>
                    </td>
                    <td class="py-3.5 px-4">
                        ${(() => {
                            let kColor = 'from-emerald-500 to-teal-500';
                            if (v.kelengkapanData < 70) kColor = 'from-amber-500 to-yellow-400';
                            else if (v.kelengkapanData < 85) kColor = 'from-sky-500 to-blue-500';
                            return `
                                <div class="flex items-center gap-2">
                                    <span class="font-black text-[#24352B]">${v.kelengkapanData}%</span>
                                    <div class="w-14 h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                        <div class="h-full bg-gradient-to-r ${kColor} transition-all duration-700" style="width: ${v.kelengkapanData}%"></div>
                                    </div>
                                </div>
                            `;
                        })()}
                    </td>
                    <td class="py-3.5 px-4 text-slate-500 text-[11px] font-medium">
                        ${v.updateTerakhir}
                    </td>
                    <td class="py-3.5 px-4 text-center">
                        <div class="inline-flex items-center gap-1.5">
                            <button type="button" onclick="openBpsVillageDetail('${v.key}')" class="px-2.5 py-1.5 rounded-xl bg-[#DCEFE3] hover:bg-[#A8C8B1] text-[#194D35] font-extrabold text-[11px] border border-[#A8C8B1] transition cursor-pointer flex items-center gap-1 shadow-2xs" title="Lihat detail lengkap desa">
                                <i class="bi bi-info-circle"></i>
                                <span>Detail</span>
                            </button>
                            <button type="button" onclick="openReviewModal('${v.key}')" class="px-2.5 py-1.5 rounded-xl bg-slate-50 hover:bg-slate-100 text-[#24352B] font-extrabold text-[11px] border border-slate-200 transition cursor-pointer" title="Periksa LKE">
                                LKE
                            </button>
                            <a href="/descan/desa/${v.key}" target="_blank" class="p-1.5 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-500 hover:text-[#24352B] border border-slate-200 transition" title="Buka Halaman Desa">
                                <i class="bi bi-box-arrow-up-right text-xs"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // ==========================================
        // DATA READINESS MATRIX (7 PILAR INDIKATOR)
        // ==========================================
        function renderBpsDataReadiness() {
            const container = document.getElementById('bpsDataReadinessGrid');
            if (!container) return;

            container.innerHTML = BPS_DASHBOARD_DATA.villages.map(v => {
                const pillars = Object.entries(v.kelengkapan);
                const completeCnt = pillars.filter(([_, ready]) => ready).length;
                const pct = Math.round((completeCnt / pillars.length) * 100);

                // Variasi warna visual harmonis & makna indikator (Hijau: Lengkap, Biru: Menengah, Amber: Perhatian)
                let tierBorderClass = 'border-slate-200/90 hover:border-[#246B45]/60';
                let tierBadgeClass = 'bg-[#ECFDF5] text-[#065F46] border-[#A7F3D0]';
                let tierStatusText = 'Data Lengkap';
                let progressGradient = 'from-[#16A34A] to-[#22C55E]';
                let pctTextClass = 'text-[#15803D]';
                let accentTop = 'bg-[#16A34A]';

                if (pct < 70) {
                    // Rendah / Butuh Perhatian (< 70%) - Aksen amber lembut
                    tierBorderClass = 'border-amber-200/80 hover:border-amber-400';
                    tierBadgeClass = 'bg-[#FFFBEB] text-[#92400E] border-[#FDE68A]';
                    tierStatusText = 'Butuh Perhatian';
                    progressGradient = 'from-[#D97706] to-[#FBBF24]';
                    pctTextClass = 'text-[#B45309]';
                    accentTop = 'bg-[#D97706]';
                } else if (pct < 85) {
                    // Menengah (70% - 84%) - Aksen biru modern
                    tierBorderClass = 'border-sky-200/80 hover:border-sky-400';
                    tierBadgeClass = 'bg-[#F0F9FF] text-[#0369A1] border-[#BAE6FD]';
                    tierStatusText = 'Progres Baik';
                    progressGradient = 'from-[#0284C7] to-[#38BDF8]';
                    pctTextClass = 'text-[#0284C7]';
                    accentTop = 'bg-[#0284C7]';
                } else {
                    // Tinggi / Lengkap (>= 85%) - Aksen hijau lembut / soft sage
                    tierBorderClass = 'border-[#D1DCD3] hover:border-[#16A34A]';
                    tierBadgeClass = 'bg-[#ECFDF5] text-[#065F46] border-[#A7F3D0]';
                    tierStatusText = 'Sangat Lengkap';
                    progressGradient = 'from-[#246B45] to-[#38875B]';
                    pctTextClass = 'text-[#15803D]';
                    accentTop = 'bg-[#246B45]';
                }

                return `
                    <div class="bg-white rounded-2xl p-4 sm:p-5 border ${tierBorderClass} shadow-2xs hover:shadow-md hover:-translate-y-1 transition-all duration-300 space-y-3.5 relative overflow-hidden group">
                        <!-- Top Accent Highlight -->
                        <div class="absolute top-0 left-0 right-0 h-1 ${accentTop} opacity-85 group-hover:opacity-100 transition-opacity"></div>

                        <!-- Card Header: Nama Desa, Status, Kecamatan, Skor LKE -->
                        <div class="flex items-start justify-between pb-3 border-b border-slate-100/90 pt-0.5">
                            <div class="min-w-0 pr-2">
                                <div class="flex items-center gap-1.5 flex-wrap">
                                    <h4 class="font-black text-sm text-[#24352B] truncate group-hover:text-[#246B45] transition-colors">${v.name}</h4>
                                    <span class="text-[9.5px] font-black px-2 py-0.5 rounded-full ${tierBadgeClass} border shrink-0">${tierStatusText}</span>
                                </div>
                                <div class="flex items-center gap-2 mt-1 text-[11px] text-slate-500 font-medium">
                                    <span>Kec. ${v.kec}</span>
                                    <span class="text-slate-300">•</span>
                                    <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded-md bg-slate-50 border border-slate-200 text-slate-700 font-bold text-[10px]">
                                        LKE: <strong class="text-[#246B45]">${v.skorLke}%</strong>
                                    </span>
                                </div>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="text-base font-black ${pctTextClass} tracking-tight">${pct}%</span>
                                <span class="text-[10px] text-slate-400 font-bold block">${completeCnt}/7 Pilar</span>
                            </div>
                        </div>

                        <!-- Progress Bar with Smooth Animated Fill -->
                        <div class="space-y-1">
                            <div class="flex items-center justify-between text-[10.5px] font-semibold text-slate-500">
                                <span>Kesiapan Pilar SDI</span>
                                <span class="font-bold text-slate-700">${completeCnt} dari 7 Selesai</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden p-0.5 border border-slate-200/60 shadow-inner">
                                <div class="h-full bg-gradient-to-r ${progressGradient} rounded-full transition-all duration-1000 ease-out" style="width: ${pct}%"></div>
                            </div>
                        </div>

                        <!-- 7 Pillars Checklist Grid -->
                        <div class="grid grid-cols-2 gap-1.5 text-[10.5px]">
                            ${pillars.map(([name, ready]) => `
                                <div class="p-1.5 px-2 rounded-xl flex items-center justify-between gap-1.5 border transition-all ${
                                    ready 
                                        ? 'bg-[#ECFDF5]/80 text-[#065F46] border-[#A7F3D0]/60 hover:bg-[#ECFDF5]' 
                                        : 'bg-[#F8FAFC] text-[#64748B] border-slate-200 hover:bg-slate-100/70'
                                }">
                                    <span class="truncate font-medium">${name}</span>
                                    <i class="bi ${ready ? 'bi-check-circle-fill text-[#10B981]' : 'bi-dash-circle text-slate-300'} shrink-0 text-xs"></i>
                                </div>
                            `).join('')}
                        </div>

                        <!-- Divider & Footer: Waktu Update & Tombol Rincian Pilar -->
                        <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[10.5px]">
                            <span class="text-slate-400 font-medium flex items-center gap-1">
                                <i class="bi bi-clock-history text-slate-400 text-xs"></i>
                                ${v.updateTerakhir.split(',')[0]}
                            </span>
                            <button type="button" onclick="openBpsVillageDetail('${v.key}')" class="text-[#246B45] hover:text-[#194D35] font-extrabold flex items-center gap-1 group/btn cursor-pointer py-1 px-2 rounded-lg hover:bg-[#DCEFE3]/50 transition">
                                <span>Rincian Pilar</span>
                                <i class="bi bi-arrow-right text-xs group-hover/btn:translate-x-0.5 transition-transform"></i>
                            </button>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // ==========================================
        // RECENT ACTIVITIES TIMELINE
        // ==========================================
        function filterBpsActivities(filter) {
            activeBpsActivityFilter = filter;
            ['all', 'dokumen', 'kegiatan', 'statistik', 'lke'].forEach(k => {
                const btn = document.getElementById('btnActFilter' + k.charAt(0).toUpperCase() + k.slice(1));
                if (btn) {
                    btn.className = (k === filter) ? 'filter-pill active' : 'filter-pill';
                }
            });
            renderBpsActivities();
        }

        function renderBpsActivities() {
            const container = document.getElementById('bpsActivityTimelineContainer');
            if (!container) return;

            const filtered = activeBpsActivityFilter === 'all'
                ? BPS_DASHBOARD_DATA.aktivitas
                : BPS_DASHBOARD_DATA.aktivitas.filter(a => a.tipe === activeBpsActivityFilter);

            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="p-8 text-center text-slate-400 text-xs">
                        Tidak ada aktivitas pada kategori ini.
                    </div>
                `;
                return;
            }

            container.innerHTML = filtered.map(item => `
                <div class="relative pl-7 group">
                    <!-- Left Timeline Bullet -->
                    <div class="absolute left-0 top-1 w-7 h-7 rounded-full flex items-center justify-center text-xs shadow-2xs ${item.ikon} group-hover:scale-110 transition-transform">
                        <i class="bi ${item.ikon.split(' ')[0]}"></i>
                    </div>

                    <div class="bps-card p-3.5 sm:p-4 border border-slate-200/80 hover:border-[#38875B] hover:shadow-xs transition space-y-1">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-[11px]">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-black text-[#24352B]">${item.judul}</span>
                                <span class="px-2 py-0.5 rounded-md bg-slate-100 text-[#24352B] font-bold text-[10px]">${item.desa}</span>
                                <span class="text-slate-400">• ${item.aktor}</span>
                            </div>
                            <span class="text-slate-400 font-medium text-[10px]">${item.waktu}</span>
                        </div>
                        <p class="text-xs text-[#6B7D71] leading-relaxed font-medium">
                            ${item.deskripsi}
                        </p>
                    </div>
                </div>
            `).join('');
        }

        // ==========================================
        // VILLAGE DETAIL MODAL CONTROLLER
        // ==========================================
        function openBpsVillageDetail(villageKey) {
            const v = BPS_DASHBOARD_DATA.villages.find(item => item.key === villageKey);
            if (!v) return;

            document.getElementById('detailModalVillageName').textContent = v.name;
            document.getElementById('detailModalVillageKec').textContent = `Kecamatan ${v.kec} • Binaan Resmi BPS Kolut`;
            document.getElementById('detailModalStatus').textContent = v.statusPembinaan;
            document.getElementById('detailModalScore').textContent = `${v.skorLke}%`;
            document.getElementById('detailModalProgress').textContent = `${v.progresKegiatan}%`;
            document.getElementById('detailModalDataReadiness').textContent = `${v.kelengkapanData}%`;
            document.getElementById('detailModalAgen').textContent = v.agen;
            document.getElementById('detailModalPembina').textContent = v.pembina;
            document.getElementById('detailModalFooterUpdate').textContent = `Pembaruan data terakhir: ${v.updateTerakhir}`;

            // Visit Link
            const link = document.getElementById('detailModalVisitLink');
            if (link) {
                link.href = (window.location.protocol === 'file:' || window.location.pathname.endsWith('.html')) 
                    ? `desacan-menu.html?desa=${v.key}` 
                    : `/descan/desa/${v.key}`;
            }

            // 7 Pillars Grid
            const pillarsContainer = document.getElementById('detailModalPillarsGrid');
            if (pillarsContainer) {
                pillarsContainer.innerHTML = Object.entries(v.kelengkapan).map(([pName, ready]) => `
                    <div class="p-2 rounded-xl flex items-center justify-between ${ready ? 'bg-emerald-50 text-emerald-900 border border-emerald-200' : 'bg-slate-50 text-slate-400 border border-slate-200'}">
                        <span class="font-bold truncate">${pName}</span>
                        <i class="bi ${ready ? 'bi-check-circle-fill text-emerald-600' : 'bi-x-circle text-slate-300'} text-xs"></i>
                    </div>
                `).join('');
            }

            // Activities List
            const actContainer = document.getElementById('detailModalActivitiesList');
            if (actContainer) {
                actContainer.innerHTML = v.kegiatanList.map((act, i) => `
                    <div class="p-2.5 rounded-xl bg-slate-50/80 border border-slate-200 flex items-center justify-between text-[11px]">
                        <div class="flex items-center gap-2">
                            <span class="w-5 h-5 rounded-md bg-white border border-slate-200 flex items-center justify-center font-bold text-[#6B7D71] text-[10px]">${i + 1}</span>
                            <span class="font-extrabold text-slate-800">${act.nama}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-slate-400 text-[10px]">${act.tanggal}</span>
                            <span class="px-2 py-0.5 rounded-full text-[9.5px] font-black ${act.status === 'Selesai' ? 'bg-emerald-100 text-emerald-800' : (act.status === 'Dalam Proses' ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-[#6B7D71]')}">
                                ${act.status}
                            </span>
                        </div>
                    </div>
                `).join('');
            }

            const modal = document.getElementById('modalBpsVillageDetail');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeBpsVillageDetail() {
            const modal = document.getElementById('modalBpsVillageDetail');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }


        // Tab Navigation via Sidebar
        function switchBpsTab(tab) {
            const secDashboard = document.getElementById('sectionDashboard');
            const secMonitoring = document.getElementById('sectionMonitoring');
            const secVerifikasi = document.getElementById('sectionVerifikasi');
            const secPembinaan = document.getElementById('sectionPembinaan');
            const secVideo = document.getElementById('sectionVideo');

            const sideDashboard = document.getElementById('sideNavDashboard');
            const sideMonitoring = document.getElementById('sideNavMonitoring');
            const sideVerifikasi = document.getElementById('sideNavVerifikasi');
            const sidePembinaan = document.getElementById('sideNavPembinaan');
            const sideVideo = document.getElementById('sideNavVideo');

            const labelEl = document.getElementById('activeSectionLabel');

            if (secDashboard) secDashboard.classList.add('hidden');
            if (secMonitoring) secMonitoring.classList.add('hidden');
            if (secVerifikasi) secVerifikasi.classList.add('hidden');
            if (secPembinaan) secPembinaan.classList.add('hidden');
            if (secVideo) secVideo.classList.add('hidden');

            [sideDashboard, sideMonitoring, sideVerifikasi, sidePembinaan, sideVideo].forEach(el => {
                if (el) el.classList.remove('active');
            });

            if (tab === 'dashboard') {
                if (secDashboard) secDashboard.classList.remove('hidden');
                if (sideDashboard) sideDashboard.classList.add('active');
                if (labelEl) labelEl.textContent = 'Dashboard Utama Monitoring Desa Cantik';
                renderBpsDashboard();
            } else if (tab === 'monitoring') {
                if (secMonitoring) secMonitoring.classList.remove('hidden');
                if (sideMonitoring) sideMonitoring.classList.add('active');
                if (labelEl) labelEl.textContent = '1. Live Monitoring 6 Desa';
            } else if (tab === 'verifikasi') {
                secVerifikasi.classList.remove('hidden');
                if (sideVerifikasi) sideVerifikasi.classList.add('active');
                if (labelEl) labelEl.textContent = '2. Verifikasi & Moderasi Output Desa';
                renderVerifikasiOutputs();
                if (typeof renderBpsDashboard === 'function') renderBpsDashboard();
            } else if (tab === 'pembinaan') {
                secPembinaan.classList.remove('hidden');
                if (sidePembinaan) sidePembinaan.classList.add('active');
                if (labelEl) labelEl.textContent = '3. Upload Pembinaan (Pedoman & Template)';
                renderMaterialsList();
            } else if (tab === 'video') {
                secVideo.classList.remove('hidden');
                if (sideVideo) sideVideo.classList.add('active');
                if (labelEl) labelEl.textContent = '4. Upload Video Edukasi Mikrolearning';
                renderVideosList();
            }

            if (window.innerWidth < 1024) {
                toggleSidebar(false);
            }
        }

        // ==========================================
        // SECTION 2: VERIFIKASI & PERSETUJUAN LOGIC
        // ==========================================
        function filterVerifikasiList(filter) {
            activeVerifikasiFilter = filter;
            ['all', 'pending', 'revision', 'approved'].forEach(k => {
                const btn = document.getElementById('pillVerif' + k.charAt(0).toUpperCase() + k.slice(1));
                if (btn) {
                    if (k === filter) {
                        btn.className = 'filter-pill active';
                    } else {
                        btn.className = 'filter-pill';
                    }
                }
            });
            renderVerifikasiOutputs();
                if (typeof renderBpsDashboard === 'function') renderBpsDashboard();
        }

        function renderVerifikasiOutputs() {
            const container = document.getElementById('verifikasiListContainer');
            if (!container) return;

            const allOutputs = (typeof getVillageOutputs === 'function') ? getVillageOutputs() : [];
            
            // Counts
            const cntPending = allOutputs.filter(o => (o.status || '').toLowerCase().includes('menunggu')).length;
            const cntRevision = allOutputs.filter(o => (o.status || '').toLowerCase().includes('revisi') || (o.status || '').toLowerCase().includes('kembali')).length;
            const cntApproved = allOutputs.filter(o => (o.status || '').toLowerCase().includes('terverifikasi') || (o.status || '').toLowerCase().includes('setujui')).length;

            // Update badges
            const bPending = document.getElementById('cntPendingOutputs');
            const bApproved = document.getElementById('cntApprovedOutputs');
            const sidePending = document.getElementById('sideBadgePendingOutputs');
            
            const pillAll = document.getElementById('cntPillAll');
            const pillPending = document.getElementById('cntPillPending');
            const pillRevision = document.getElementById('cntPillRevision');
            const pillApproved = document.getElementById('cntPillApproved');

            if (bPending) bPending.textContent = `${cntPending} Dokumen`;
            if (bApproved) bApproved.textContent = `${cntApproved} Dokumen`;
            if (sidePending) sidePending.textContent = `${cntPending} Menunggu`;

            if (pillAll) pillAll.textContent = allOutputs.length;
            if (pillPending) pillPending.textContent = cntPending;
            if (pillRevision) pillRevision.textContent = cntRevision;
            if (pillApproved) pillApproved.textContent = cntApproved;

            // Filter
            const filtered = allOutputs.filter(item => {
                const s = (item.status || '').toLowerCase();
                if (activeVerifikasiFilter === 'pending') {
                    return s.includes('menunggu');
                } else if (activeVerifikasiFilter === 'revision') {
                    return s.includes('revisi') || s.includes('kembali');
                } else if (activeVerifikasiFilter === 'approved') {
                    return s.includes('terverifikasi') || s.includes('setujui');
                }
                return true;
            });

            if (filtered.length === 0) {
                container.innerHTML = `
                    <div class="bps-card p-10 text-center space-y-2">
                        <span class="text-3xl block">📭</span>
                        <h4 class="text-sm font-extrabold text-slate-800">Tidak ada dokumen pada kategori ini</h4>
                        <p class="text-xs text-slate-500">Seluruh dokumen telah ditinjau atau belum ada pengajuan baru.</p>
                    </div>
                `;
                return;
            }

            container.innerHTML = filtered.map(item => {
                const s = (item.status || '').toLowerCase();
                const isPending = s.includes('menunggu');
                const isRevision = s.includes('revisi') || s.includes('kembali');
                const isApproved = s.includes('terverifikasi') || s.includes('setujui');

                let badgeHtml = '';
                let borderClass = 'border-[#E1EAE3]';
                let bgHeader = 'bg-slate-50';

                if (isPending) {
                    badgeHtml = '<span class="badge-amber text-[10px] font-black px-2.5 py-1 rounded-full flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span> Menunggu Verifikasi BPS</span>';
                    borderClass = 'border-amber-300';
                    bgHeader = 'bg-amber-50/50';
                } else if (isRevision) {
                    badgeHtml = '<span class="badge-rose text-[10px] font-black px-2.5 py-1 rounded-full flex items-center gap-1"><i class="bi bi-arrow-return-left"></i> Dikembalikan untuk Revisi</span>';
                    borderClass = 'border-rose-300';
                    bgHeader = 'bg-rose-50/50';
                } else {
                    badgeHtml = '<span class="badge-emerald text-[10px] font-black px-2.5 py-1 rounded-full flex items-center gap-1"><i class="bi bi-check-circle-fill"></i> Terbit di Publik</span>';
                    borderClass = 'border-emerald-200';
                    bgHeader = 'bg-emerald-50/40';
                }

                return `
                    <div class="bps-card p-5 border-2 ${borderClass} space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <span class="text-[10px] font-black uppercase text-[#194D35] bg-[#DCEFE3] border border-[#E1EAE3] px-2.5 py-0.5 rounded-md">
                                    ${item.category}
                                </span>
                                <span class="text-xs font-black text-[#24352B]">
                                    🏡 ${item.desaName} (${item.kecamatan || 'Kolaka Utara'})
                                </span>
                                <span class="text-[11px] text-slate-400 font-medium">
                                    • Diajukan: ${item.date || 'Feb 2026'}
                                </span>
                            </div>
                            <div>
                                ${badgeHtml}
                            </div>
                        </div>

                        <div>
                            <h3 class="text-sm sm:text-base font-black text-[#24352B] leading-snug">
                                ${item.title}
                            </h3>
                            <p class="text-xs text-[#6B7D71] mt-1.5 leading-relaxed font-medium">
                                ${item.summary || 'Dokumen luaran pembinaan statistik sektoral desa binaan.'}
                            </p>
                        </div>

                        ${isRevision && item.bpsNotes ? `
                            <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-xs text-rose-900 space-y-1">
                                <div class="font-extrabold flex items-center gap-1.5 text-[#246B45]">
                                    <i class="bi bi-exclamation-octagon-fill"></i>
                                    <span>Catatan Koreksi dari Pembina BPS (Dokumen Belum Tayang di Publik):</span>
                                </div>
                                <p class="text-xs leading-relaxed pl-5 font-semibold text-rose-800">
                                    "${item.bpsNotes}"
                                </p>
                            </div>
                        ` : ''}

                        ${isApproved ? `
                            <div class="p-2.5 rounded-xl bg-emerald-50/70 border border-emerald-200 text-[11px] text-emerald-800 flex items-center justify-between gap-2">
                                <span class="flex items-center gap-1.5 font-bold">
                                    <i class="bi bi-shield-check text-emerald-600"></i>
                                    <span>Dokumen ini telah memenuhi standar SDI &amp; dapat diakses oleh masyarakat umum di halaman publik Desa Cantik.</span>
                                </span>
                                <a href="/descan/output" target="_blank" class="font-extrabold text-[#246B45] hover:underline shrink-0">
                                    Buka di Dashboard Publik →
                                </a>
                            </div>
                        ` : ''}

                        <!-- Action Control Buttons for BPS -->
                        <div class="pt-2 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-2">
                                <a href="${item.downloadUrl || '#'}" download class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#24352B] text-xs font-bold transition flex items-center gap-1.5 cursor-pointer">
                                    <i class="bi bi-file-earmark-arrow-down"></i>
                                    <span>Unduh Berkas (${item.size || '2 MB'})</span>
                                </a>
                            </div>

                            <div class="flex items-center gap-2">
                                <!-- Tombol Kembalikan untuk Revisi -->
                                <button type="button" onclick="openRejectDialog('${item.id}', '${item.title.replace(/'/g, "\'")}', '${item.desaName.replace(/'/g, "\'")}')" class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-[#246B45] border border-rose-200 text-xs font-extrabold transition flex items-center gap-1.5 cursor-pointer shadow-2xs">
                                    <i class="bi bi-arrow-return-left"></i>
                                    <span>${isRevision ? 'Ubah Catatan Revisi' : 'Kembalikan untuk Revisi'}</span>
                                </button>

                                <!-- Tombol Setujui & Publikasikan -->
                                <button type="button" onclick="handleApproveOutput('${item.id}')" class="px-4 py-2 rounded-xl bg-gradient-to-r from-[#246B45] to-[#38875B] hover:from-[#194D35] hover:to-[#246B45] text-white text-xs font-black transition flex items-center gap-1.5 cursor-pointer shadow-sm hover:shadow-md">
                                    <i class="bi bi-check2-circle text-sm"></i>
                                    <span>${isApproved ? '✓ Disetujui (Terbit di Publik)' : '✓ Setujui & Publikasikan ke Publik'}</span>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            }).join('');
        }

        function handleApproveOutput(id) {
            if (!confirm('Apakah dokumen ini telah sesuai standar statistik dan siap dipublikasikan ke Dashboard Publik Desa Cantik?')) return;
            const res = approveVillageOutput(id, 'Tim Pembina BPS Kolut');
            if (res.success) {
                renderVerifikasiOutputs();
                if (typeof renderBpsDashboard === 'function') renderBpsDashboard();
                renderMonitoringTable();
                showBpsToast(`✓ Dokumen "${res.item.title}" disetujui & otomatis tampil di publik!`);
            } else {
                alert(res.message);
            }
        }

        function openRejectDialog(id, title, desaName) {
            document.getElementById('rejectOutputId').value = id;
            document.getElementById('rejectDocTitle').textContent = title;
            document.getElementById('rejectModalDesaTarget').textContent = `${desaName} • BPS Kolaka Utara`;
            
            // Check existing notes
            const all = getVillageOutputs();
            const found = all.find(o => o.id === id);
            document.getElementById('rejectNotes').value = (found && found.bpsNotes) ? found.bpsNotes : '';

            document.getElementById('modalRejectOutput').classList.remove('hidden');
        }

        function closeRejectModal() {
            document.getElementById('modalRejectOutput').classList.add('hidden');
        }

        function submitRejectOutput(e) {
            e.preventDefault();
            const id = document.getElementById('rejectOutputId').value;
            const notes = document.getElementById('rejectNotes').value.trim();

            if (!notes) {
                alert('Catatan koreksi / alasan perbaikan wajib diisi agar operator desa mengetahui bagian mana yang perlu diperbaiki.');
                return;
            }

            const res = rejectVillageOutput(id, notes, 'Tim Pembina BPS Kolut');
            if (res.success) {
                closeRejectModal();
                renderVerifikasiOutputs();
                if (typeof renderBpsDashboard === 'function') renderBpsDashboard();
                renderMonitoringTable();
                showBpsToast(`↩️ Dokumen dikembalikan ke ${res.item.desaName} dengan catatan revisi.`);
            } else {
                alert(res.message);
            }
        }

        // ==========================================
        // SECTION 1: MONITORING TABLE LOGIC
        // ==========================================
        const VILLAGES_DATA = [
            { key: 'kamisi', name: 'Desa Kamisi', kec: 'Kodeoha', score: '98%', cat: 'Bahari Mandiri', output: '2 Terbit', status: 'Terverifikasi' },
            { key: 'koroha', name: 'Desa Koroha', kec: 'Kodeoha', score: '72%', cat: 'Maritim Mandiri', output: '1 Terbit, 1 Pending', status: 'Verifikasi Sebagian' },
            { key: 'malamala', name: 'Kelurahan Mala-Mala', kec: 'Kodeoha', score: '93%', cat: 'Perkotaan Mandiri', output: '1 Terbit', status: 'Terverifikasi' },
            { key: 'lapolu', name: 'Desa Lapolu', kec: 'Tiwu', score: '88%', cat: 'Agro Mandiri', output: '1 Terbit', status: 'Terverifikasi' },
            { key: 'tanggeawo', name: 'Desa Tanggeawo', kec: 'Tiwu', score: '84%', cat: 'Agrikultur Mandiri', output: '1 Terbit, 1 Revisi', status: 'Perlu Revisi' },
            { key: 'mattirobulu', name: 'Desa Mattiro Bulu', kec: 'Tiwu', score: '79%', cat: 'Terbina Aktif', output: '1 Terbit', status: 'Terverifikasi' }
        ];

        function renderMonitoringTable(filterKec = 'all') {
            const tbody = document.getElementById('monitoringTableBody');
            if (!tbody) return;

            const filtered = filterKec === 'all' 
                ? VILLAGES_DATA 
                : VILLAGES_DATA.filter(v => v.kec.toLowerCase() === filterKec.toLowerCase());

            tbody.innerHTML = filtered.map((v, idx) => {
                const numScore = parseInt(v.score) || 0;
                let sColor = 'from-[#16A34A] to-[#22C55E]';
                let sTxt = 'text-[#15803D]';
                if (numScore < 70) {
                    sColor = 'from-[#D97706] to-[#FBBF24]';
                    sTxt = 'text-[#B45309]';
                } else if (numScore < 85) {
                    sColor = 'from-[#0284C7] to-[#38BDF8]';
                    sTxt = 'text-[#0284C7]';
                }

                return `
                <tr class="hover:bg-slate-50/80 transition">
                    <td class="py-3.5 px-4 font-black text-[#24352B]">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-[#DCEFE3] text-[#194D35] border border-[#A8C8B1] flex items-center justify-center text-[10px] font-black">${idx + 1}</span>
                            <span>${v.name}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-4 text-[#6B7D71] font-medium">Kec. ${v.kec}</td>
                    <td class="py-3.5 px-4">
                        <div class="flex items-center gap-2">
                            <span class="font-extrabold ${sTxt}">${v.score}</span>
                            <div class="w-16 h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full bg-gradient-to-r ${sColor} transition-all duration-700" style="width: ${v.score}"></div>
                            </div>
                        </div>
                    </td>
                    <td class="py-3.5 px-4">
                        <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-[#DCEFE3] text-[#194D35] border border-[#E1EAE3]">
                            ${v.cat}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-[#24352B] font-bold">${v.output}</td>
                    <td class="py-3.5 px-4">
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold ${v.status.includes('Revisi') ? 'text-rose-700' : (v.status.includes('Sebagian') ? 'text-amber-700' : 'text-emerald-700')}">
                            <i class="bi ${v.status.includes('Revisi') ? 'bi-exclamation-circle-fill text-rose-500' : (v.status.includes('Sebagian') ? 'bi-hourglass-split text-amber-500' : 'bi-patch-check-fill text-emerald-500')}"></i> 
                            ${v.status}
                        </span>
                    </td>
                    <td class="py-3.5 px-4 text-center">
                        <div class="inline-flex items-center gap-1.5">
                            <button type="button" onclick="switchBpsTab('verifikasi')" class="px-2.5 py-1 rounded-lg bg-[#DCEFE3] hover:bg-[#A8C8B1] text-[#194D35] font-bold text-[11px] border border-[#A8C8B1] transition cursor-pointer" title="Periksa berkas pengajuan desa">
                                Verifikasi Output
                            </button>
                            <button type="button" onclick="openReviewModal('${v.key}')" class="px-2.5 py-1 rounded-lg bg-slate-50 hover:bg-slate-100 text-[#24352B] font-bold text-[11px] border border-slate-200 transition cursor-pointer">
                                LKE
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function filterMonitoringTable() {
            const val = document.getElementById('filterKecamatanBps').value;
            renderMonitoringTable(val);
        }

        function openReviewModal(key) {
            const v = VILLAGES_DATA.find(item => item.key === key);
            if (!v) return;
            document.getElementById('modalLkeTitle').textContent = `Evaluasi LKE: ${v.name}`;
            document.getElementById('modalLkeSubtitle').textContent = `Kecamatan ${v.kec} • Skor Pemenuhan 44 Indikator`;
            document.getElementById('modalLkeScore').textContent = v.score;
            document.getElementById('modalLkeCategory').textContent = v.cat;
            document.getElementById('modalReviewLke').classList.remove('hidden');
        }

        function closeLkeModal() {
            document.getElementById('modalReviewLke').classList.add('hidden');
        }

        function approveLkeAlert() {
            closeLkeModal();
            showBpsToast('✓ Dokumen & LKE desa telah ditandai Disetujui Penuh oleh BPS!');
        }

        // ==========================================
        // SECTION 3: MATERI PEMBINAAN LOGIC
        // ==========================================
        function renderMaterialsList() {
            const container = document.getElementById('materiListContainer');
            if (!container) return;

            const materials = getBpsMaterials();
            const badge = document.getElementById('activeMaterialsCountBadge');
            const sideBadge = document.getElementById('sideBadgeMaterials');
            
            if (badge) badge.textContent = `${materials.length} Modul`;
            if (sideBadge) sideBadge.textContent = `${materials.length} Modul`;

            if (materials.length === 0) {
                container.innerHTML = '<p class="text-xs text-slate-400 py-4 text-center">Belum ada materi pembinaan yang diunggah.</p>';
                return;
            }

            container.innerHTML = materials.map(m => `
                <div class="p-4 rounded-2xl bg-white border border-[#E1EAE3] hover:border-[#38875B] shadow-2xs hover:shadow-xs transition flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#DCEFE3] text-[#194D35] flex items-center justify-center text-lg font-bold shrink-0">
                            ${m.kategori.includes('Template') ? '📑' : '📘'}
                        </div>
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-[10px] font-black text-[#246B45] bg-rose-50 px-2 py-0.5 rounded border border-rose-100">${m.kategori}</span>
                                <span class="text-[11px] text-slate-400 font-medium">${m.date || 'Feb 2026'} • ${m.fileSize || '3 MB'}</span>
                            </div>
                            <h4 class="text-xs font-black text-[#24352B] mt-1">${m.title}</h4>
                            <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">${m.description || ''}</p>
                            <span class="text-[10px] font-bold text-[#6B7D71] mt-1 block">PIC / Penulis: <strong class="text-slate-800">${m.author || 'Tim BPS'}</strong></span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 shrink-0 self-end sm:self-center">
                        <a href="${m.downloadUrl || '#'}" download class="px-3 py-1.5 rounded-xl bg-[#DCEFE3] hover:bg-[#A8C8B1] text-[#194D35] font-bold text-xs border border-[#A8C8B1] transition flex items-center gap-1 cursor-pointer">
                            <i class="bi bi-download"></i> Unduh
                        </a>
                        <button type="button" onclick="deleteMaterial('${m.id}')" class="px-2 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-[#246B45] font-bold text-xs border border-rose-200 transition cursor-pointer" title="Hapus materi">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            `).join('');
        }

        let uploadedMateriFileDataUrl = null;
        let uploadedMateriFileName = null;

        function handleMateriFileSelected(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                uploadedMateriFileName = file.name;
                
                // Format file size
                const sizeInMb = (file.size / (1024 * 1024)).toFixed(1);
                const sizeFormatted = `${sizeInMb} MB (${file.name.split('.').pop().toUpperCase()})`;
                
                document.getElementById('materiSize').value = sizeFormatted;
                
                // Auto-fill title if empty
                const judulInp = document.getElementById('materiJudul');
                if (judulInp && !judulInp.value) {
                    const cleanName = file.name.replace(/\.[^/.]+$/, "").replace(/[-_]/g, " ");
                    judulInp.value = cleanName.charAt(0).toUpperCase() + cleanName.slice(1);
                }

                // Show preview box
                document.getElementById('materiFileNamePreview').textContent = file.name;
                document.getElementById('materiFileSizePreview').textContent = `${sizeFormatted} • Berkas siap diunggah`;
                document.getElementById('materiFilePreviewBox').classList.remove('hidden');

                // Read file as Data URL
                const reader = new FileReader();
                reader.onload = function(e) {
                    uploadedMateriFileDataUrl = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        }

        function clearMateriFile() {
            uploadedMateriFileDataUrl = null;
            uploadedMateriFileName = null;
            const input = document.getElementById('materiFileInput');
            if (input) input.value = '';
            document.getElementById('materiFilePreviewBox').classList.add('hidden');
        }

        function handleUploadMateri(e) {
            e.preventDefault();
            const judul = document.getElementById('materiJudul').value.trim();
            const kategori = document.getElementById('materiKategori').value;
            const author = document.getElementById('materiAuthor').value.trim();
            const size = document.getElementById('materiSize').value.trim() || '3.2 MB (PDF)';
            const desc = document.getElementById('materiDesc').value.trim();

            if (!judul || !author) return;

            const materials = getBpsMaterials();
            const newMateri = {
                id: 'mat-' + Date.now(),
                title: judul,
                kategori: kategori,
                author: author,
                fileSize: size,
                fileName: uploadedMateriFileName || (judul + '.pdf'),
                date: new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }),
                downloadUrl: uploadedMateriFileDataUrl || '/data/pedoman_desa_madani_2026.pdf',
                description: desc
            };

            materials.unshift(newMateri);
            saveBpsMaterials(materials);

            document.getElementById('formUploadMateri').reset();
            clearMateriFile();
            renderMaterialsList();
            showBpsToast('✓ Berhasil mengunggah berkas pedoman pembinaan ke seluruh desa!');
        }

        function deleteMaterial(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus materi pembinaan ini?')) return;
            let materials = getBpsMaterials();
            materials = materials.filter(m => m.id !== id);
            saveBpsMaterials(materials);
            renderMaterialsList();
            showBpsToast('Materi pembinaan telah dihapus.');
        }

        // ==========================================
        // SECTION 4: VIDEO MIKROLEARNING LOGIC
        // ==========================================
        function renderVideosList() {
            const container = document.getElementById('videoListContainer');
            if (!container) return;

            const videos = getBpsVideos();
            const badge = document.getElementById('activeVideosCountBadge');
            const sideBadge = document.getElementById('sideBadgeVideos');
            
            if (badge) badge.textContent = `${videos.length} Video`;
            if (sideBadge) sideBadge.textContent = `${videos.length} Video`;

            if (videos.length === 0) {
                container.innerHTML = '<p class="text-xs text-slate-400 py-4 text-center">Belum ada video mikrolearning yang diunggah.</p>';
                return;
            }

            container.innerHTML = videos.map(v => `
                <div class="p-4 rounded-2xl bg-white border border-[#E1EAE3] hover:border-[#38875B] shadow-2xs hover:shadow-xs transition space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-rose-100 text-[#246B45] flex items-center justify-center text-xl shrink-0">
                                ▶
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-[10px] font-black text-[#194D35] bg-[#DCEFE3] px-2 py-0.5 rounded">Durasi: ${v.duration || '10 Menit'}</span>
                                    <span class="text-[11px] text-slate-400 font-medium">${v.date || 'Feb 2026'}</span>
                                </div>
                                <h4 class="text-xs font-black text-[#24352B] mt-1">${v.title}</h4>
                                <p class="text-[11px] text-slate-500 mt-0.5 leading-relaxed">${v.description || ''}</p>
                                <span class="text-[10px] font-bold text-[#6B7D71] mt-1 block">Instruktur: <strong class="text-slate-800">${v.creator || 'Devira & Hakam'}</strong></span>
                            </div>
                        </div>
                        <button type="button" onclick="deleteVideo('${v.id}')" class="px-2 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-[#246B45] font-bold text-xs border border-rose-200 transition cursor-pointer" title="Hapus video">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>

                    <!-- Video Preview Embed / Native Player -->
                    <div class="relative w-full aspect-video rounded-xl overflow-hidden bg-slate-900 border border-slate-200">
                        ${v.isUploaded || (v.url && (v.url.startsWith('blob:') || v.url.startsWith('data:') || v.url.endsWith('.mp4')))
                            ? `<video class="w-full h-full object-contain" controls src="${v.url}"></video>`
                            : `<iframe class="w-full h-full" src="${v.url}" title="${v.title}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>`}
                    </div>
                </div>
            `).join('');
        }

        let activeVideoSourceMode = 'file'; // 'file' or 'url'
        let uploadedVideoObjectUrl = null;
        let uploadedVideoFileName = null;

        function switchVideoSourceMode(mode) {
            activeVideoSourceMode = mode;
            const btnFile = document.getElementById('btnVideoModeFile');
            const btnUrl = document.getElementById('btnVideoModeUrl');
            const secFile = document.getElementById('videoFileSection');
            const secUrl = document.getElementById('videoUrlSection');

            if (mode === 'file') {
                btnFile.className = 'py-2 px-3 rounded-lg text-xs font-extrabold transition-all bg-[#246B45] text-white shadow-2xs';
                btnUrl.className = 'py-2 px-3 rounded-lg text-xs font-bold text-[#6B7D71] hover:text-[#246B45] transition-all';
                secFile.classList.remove('hidden');
                secUrl.classList.add('hidden');
            } else {
                btnUrl.className = 'py-2 px-3 rounded-lg text-xs font-extrabold transition-all bg-[#246B45] text-white shadow-2xs';
                btnFile.className = 'py-2 px-3 rounded-lg text-xs font-bold text-[#6B7D71] hover:text-[#246B45] transition-all';
                secUrl.classList.remove('hidden');
                secFile.classList.add('hidden');
            }
        }

        function handleVideoFileSelected(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                uploadedVideoFileName = file.name;
                uploadedVideoObjectUrl = URL.createObjectURL(file);

                const sizeInMb = (file.size / (1024 * 1024)).toFixed(1);
                document.getElementById('videoFileNameDisplay').textContent = file.name;
                document.getElementById('videoFileSizeDisplay').textContent = `${sizeInMb} MB`;

                const player = document.getElementById('videoPreviewPlayer');
                if (player) {
                    player.src = uploadedVideoObjectUrl;
                    player.onloadedmetadata = function() {
                        const mins = Math.floor(player.duration / 60);
                        const secs = Math.floor(player.duration % 60);
                        const durStr = `${mins}:${secs < 10 ? '0' : ''}${secs}`;
                        const durInp = document.getElementById('videoDuration');
                        if (durInp) durInp.value = durStr;
                    };
                }

                const judulInp = document.getElementById('videoJudul');
                if (judulInp && !judulInp.value) {
                    const cleanName = file.name.replace(/\.[^/.]+$/, "").replace(/[-_]/g, " ");
                    judulInp.value = cleanName.charAt(0).toUpperCase() + cleanName.slice(1);
                }

                document.getElementById('videoFilePreviewContainer').classList.remove('hidden');
            }
        }

        function handleUploadVideo(e) {
            e.preventDefault();
            const judul = document.getElementById('videoJudul').value.trim();
            const creator = document.getElementById('videoCreator').value.trim();
            const duration = document.getElementById('videoDuration').value.trim() || '10:00';
            const desc = document.getElementById('videoDesc').value.trim();

            let finalVideoUrl = '';
            let isFile = false;

            if (activeVideoSourceMode === 'file') {
                if (!uploadedVideoObjectUrl) {
                    alert('Harap pilih berkas video MP4 yang akan diunggah.');
                    return;
                }
                finalVideoUrl = uploadedVideoObjectUrl;
                isFile = true;
            } else {
                finalVideoUrl = document.getElementById('videoUrl').value.trim();
                if (!finalVideoUrl) {
                    alert('Harap masukkan tautan URL video YouTube.');
                    return;
                }
            }

            if (!judul) return;

            const videos = getBpsVideos();
            const newVideo = {
                id: 'vid-' + Date.now(),
                title: judul,
                creator: creator || 'Devira & Hakam (Instruktur BPS)',
                duration: duration,
                url: finalVideoUrl,
                isUploaded: isFile,
                fileName: uploadedVideoFileName,
                date: new Date().toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }),
                description: desc
            };

            videos.unshift(newVideo);
            saveBpsVideos(videos);

            document.getElementById('formUploadVideo').reset();
            document.getElementById('videoFilePreviewContainer').classList.add('hidden');
            uploadedVideoObjectUrl = null;
            uploadedVideoFileName = null;

            renderVideosList();
            showBpsToast('✓ Berhasil mengunggah berkas video mikrolearning ke portal desa!');
        }

        function deleteVideo(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus video mikrolearning ini?')) return;
            let videos = getBpsVideos();
            videos = videos.filter(v => v.id !== id);
            saveBpsVideos(videos);
            renderVideosList();
            showBpsToast('Video mikrolearning telah dihapus.');
        }

        function showBpsToast(msg) {
            const toast = document.getElementById('bpsToast');
            if (toast) {
                toast.textContent = msg;
                toast.classList.remove('hidden');
                setTimeout(() => toast.classList.add('hidden'), 3500);
            }
        }
    </script>
</body>
</html>
