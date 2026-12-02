<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Akun Resmi Desa - DESCAN BPS Kolaka Utara</title>
    
    <!-- Google Fonts: Plus Jakarta Sans, Cinzel & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;600&display=swap" rel="stylesheet">
    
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
                            blue: '#005ea6',
                            dark: '#0b2545',
                            navy: '#06182e',
                            light: '#e0f2fe',
                        },
                        descan: {
                            burgundy: '#7A0C3C',
                            wine: '#5A1833',
                            rose: '#9F1239',
                            blush: '#FFF1F2',
                            gold: '#f1c40f',
                            sky: '#38bdf8',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Sistem Autentikasi Akun Resmi DESCAN -->
    <script src="/js/descan-auth.js"></script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at 20% 15%, #3f0e23 0%, #240915 45%, #111827 100%);
            min-height: 100vh;
            overflow-x: hidden;
        }
        .font-cinzel {
            font-family: 'Cinzel', serif !important;
            letter-spacing: 0.04em;
        }

        /* 1. Ambient Floating Aurora Orbs (Golden Sunrise & Burgundy Rose) */
        @keyframes floatOrbA {
            0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.2; }
            50% { transform: translate(36px, 28px) scale(1.12); opacity: 0.32; }
        }
        @keyframes floatOrbB {
            0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.16; }
            50% { transform: translate(-34px, -26px) scale(1.14); opacity: 0.26; }
        }
        .animate-orb-a { animation: floatOrbA 11s ease-in-out infinite; }
        .animate-orb-b { animation: floatOrbB 13s ease-in-out infinite; }

        /* 2. Staggered Entrance Animations */
        @keyframes fadeSlideUp {
            0% { opacity: 0; transform: translateY(18px) scale(0.985); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-card-in { animation: fadeSlideUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) 0.08s both; }
        .animate-footer-in { animation: fadeSlideUp 0.65s cubic-bezier(0.16, 1, 0.3, 1) 0.18s both; }

        /* 3. Top Accent Shimmer Bar (Burgundy -> Gold -> Rose) */
        @keyframes shimmerGradient {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        .animate-shimmer-bar {
            background: linear-gradient(90deg, #5A1833, #7A0C3C, #f1c40f, #BE185D, #5A1833);
            background-size: 220% 100%;
            animation: shimmerGradient 6s ease infinite;
        }

        /* 4. Ken Burns Cinematic Slow Zoom for Village Hero Photo */
        @keyframes kenBurnsSlow {
            0% { transform: scale(1) translate3d(0, 0, 0); }
            100% { transform: scale(1.09) translate3d(-1%, -1%, 0); }
        }
        .ken-burns-active {
            animation: kenBurnsSlow 5.2s ease-out forwards;
        }

        /* 5. Smooth Text & KPI Slide Swap */
        @keyframes captionSlideUp {
            0% { opacity: 0; transform: translateY(10px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .animate-caption-swap {
            animation: captionSlideUp 0.42s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* 6. Error Shake & Toast */
        @keyframes shakeError {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-6px); }
            40%, 80% { transform: translateX(6px); }
        }
        .animate-shake { animation: shakeError 0.42s cubic-bezier(0.36, 0.07, 0.19, 0.97); }

        @keyframes toastSlideUp {
            0% { opacity: 0; transform: translateY(16px) scale(0.95); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        .animate-toast-in { animation: toastSlideUp 0.28s cubic-bezier(0.16, 1, 0.3, 1) forwards; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body class="text-slate-800 flex flex-col justify-between p-4 sm:p-6 lg:p-8 min-h-screen selection:bg-amber-200 selection:text-amber-950 relative">

    <!-- Aerial Village Landscape Backdrop + Natural Warm Burgundy Scrim (Referensi /descan) -->
    <div class="pointer-events-none fixed inset-0 bg-cover bg-center scale-105 opacity-35" style="background-image: url('/images/desa-cantik-hero.jpg');"></div>
    <div class="pointer-events-none fixed inset-0 bg-gradient-to-b from-[#2b0918]/85 via-[#1e0b14]/75 to-[#0f172a]/92"></div>
    <div class="pointer-events-none fixed -top-28 -left-24 w-[28rem] h-[28rem] bg-[#BE185D]/20 rounded-full blur-3xl animate-orb-a"></div>
    <div class="pointer-events-none fixed -bottom-28 -right-24 w-[28rem] h-[28rem] bg-[#f1c40f]/15 rounded-full blur-3xl animate-orb-b"></div>

    <!-- MAIN LOGIN CARD CONTAINER -->
    <main class="relative z-10 w-full max-w-6xl mx-auto my-auto py-1 sm:py-2 animate-card-in">
        <div class="bg-white rounded-3xl shadow-[0_28px_80px_-15px_rgba(30,8,18,0.65)] border border-[#E8CDD5]/40 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            
            <!-- ===================================================================== -->
            <!-- LEFT PANEL: FULL-BLEED CINEMATIC SHOWCASE 6 DESA BINAAN (AUTO-SLIDE)  -->
            <!-- ===================================================================== -->
            <div class="lg:col-span-7 relative min-h-[440px] sm:min-h-[510px] lg:min-h-[590px] bg-slate-950 text-white flex flex-col justify-between overflow-hidden select-none">
                
                <!-- Dual-Layer Crossfade Photo Stage (Crisp & Prominent!) -->
                <div class="absolute inset-0 z-0 overflow-hidden bg-slate-950">
                    <img id="heroPhotoLayerA" src="/images/desa/kamisi.jpg" alt="Foto Desa Binaan" class="absolute inset-0 w-full h-full object-cover transition-opacity duration-700 opacity-100 ken-burns-active">
                    <img id="heroPhotoLayerB" src="/images/desa/koroha.jpg" alt="Foto Desa Binaan" class="absolute inset-0 w-full h-full object-cover transition-opacity duration-700 opacity-0">
                    <!-- Subtle warm edge gradient scrims so middle photo stays crisp & bright -->
                    <div class="absolute inset-0 bg-gradient-to-b from-slate-950/70 via-slate-900/10 to-slate-950/90 pointer-events-none"></div>
                    <div class="absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-[#240915] via-[#240915]/65 to-transparent pointer-events-none"></div>
                </div>

                <!-- TOP BAR: CLEAN PILL STATUS -->
                <div class="relative z-10 p-5 sm:p-6">
                    <div class="inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-[#f1c40f] bg-black/45 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-white/25 shadow-md">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span id="sideTopPortalTag">Portal Login Resmi Desa Binaan (Kec. Kodeoha &amp; Kec. Tiwu)</span>
                    </div>
                </div>

                <!-- BOTTOM OVERLAY: VILLAGE IDENTITY + MINI KPI -->
                <div class="relative z-10 p-5 sm:p-6">
                    
                    <!-- Animated Caption Block -->
                    <div id="sideCaptionBlock" class="space-y-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <span id="sideDesaKecamatanTag" class="px-2.5 py-0.5 rounded-full bg-[#f1c40f]/20 text-[#f1c40f] border border-[#f1c40f]/45 text-[10px] font-extrabold uppercase tracking-wider backdrop-blur-md">
                                Kec. Kodeoha • Kab. Kolaka Utara
                            </span>
                            <span id="sideDesaStatusBadge" class="px-2.5 py-0.5 rounded-full bg-[#7A0C3C]/70 text-[#FFF1F2] border border-[#FDA4AF]/45 text-[10px] font-extrabold backdrop-blur-md">
                                Terverifikasi BPS (Bahari Mandiri)
                            </span>
                        </div>

                        <div>
                            <h2 id="sideDesaHeroTitle" class="text-2xl sm:text-3xl font-black text-[#f1c40f] tracking-tight drop-shadow-md leading-tight">
                                Desa Kamisi
                            </h2>
                            <p id="sideDesaDesc" class="text-xs sm:text-[13px] text-white/95 leading-relaxed font-medium mt-1 max-w-xl drop-shadow">
                                Sentra Perikanan Tangkap Laut, Pengeringan Teri &amp; Kakao • 1.576 Penduduk, 394 KK, 14 IKM
                            </p>
                        </div>

                        <!-- 3 Glassmorphic Village Metrics -->
                        <div class="grid grid-cols-3 gap-2 sm:gap-2.5 max-w-lg pt-1">
                            <div class="bg-black/45 backdrop-blur-md border border-white/20 rounded-xl px-3 py-2 flex items-center gap-2">
                                <i class="bi bi-people-fill text-[#38bdf8] text-sm hidden sm:inline"></i>
                                <div>
                                    <div id="kpiLabel1" class="text-[9px] uppercase tracking-wider text-slate-300 font-bold">Penduduk</div>
                                    <div id="kpiVal1" class="text-xs sm:text-sm font-black text-white font-mono">1.576</div>
                                </div>
                            </div>
                            <div class="bg-black/45 backdrop-blur-md border border-white/20 rounded-xl px-3 py-2 flex items-center gap-2">
                                <i class="bi bi-house-heart-fill text-[#FDA4AF] text-sm hidden sm:inline"></i>
                                <div>
                                    <div id="kpiLabel2" class="text-[9px] uppercase tracking-wider text-slate-300 font-bold">Keluarga</div>
                                    <div id="kpiVal2" class="text-xs sm:text-sm font-black text-[#FDA4AF] font-mono">394 KK</div>
                                </div>
                            </div>
                            <div class="bg-black/45 backdrop-blur-md border border-white/20 rounded-xl px-3 py-2 flex items-center gap-2">
                                <i class="bi bi-graph-up-arrow text-[#f1c40f] text-sm hidden sm:inline"></i>
                                <div>
                                    <div id="kpiLabel3" class="text-[9px] uppercase tracking-wider text-slate-300 font-bold">Kemiskinan</div>
                                    <div id="kpiVal3" class="text-xs sm:text-sm font-black text-[#f1c40f] font-mono">3,1%</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ===================================================================== -->
            <!-- RIGHT PANEL: FORM LOGIN                                               -->
            <!-- ===================================================================== -->
            <div class="lg:col-span-5 flex flex-col bg-[#FFFCFA]">
                <!-- Animated Shimmer Gradient Top Line -->
                <div class="h-1.5 w-full animate-shimmer-bar"></div>

                <div class="p-6 sm:p-8 lg:p-10 flex-1 flex flex-col justify-center">
                    <div class="max-w-md w-full mx-auto">

                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FFF1F2] border border-[#FDA4AF]/70 text-[#7A0C3C] text-[11px] font-bold mb-4">
                            <i class="bi bi-flower1 text-[#9F1239]"></i>
                            <span id="txtUnifiedBadge">Portal Terpadu Master Admin BPS &amp; 6 Desa Binaan</span>
                        </div>

                        <div class="space-y-1">
                            <h1 id="formHeadingTitle" class="text-2xl font-black text-slate-900 tracking-tight">Masuk ke Portal DESCAN</h1>
                            <p id="formHeadingSubtitle" class="text-xs sm:text-sm text-slate-500">Gunakan akun Master Admin BPS atau akun resmi 6 desa binaan untuk melanjutkan.</p>
                        </div>

                        <form id="mainLoginForm" method="POST" action="{{ route('login.post') }}" onsubmit="handleMainLoginSubmit(event)" autocomplete="off" class="space-y-4 mt-6">
                            @csrf
                            <input type="hidden" name="source" value="descan">

                            <div id="loginErrorAlert" class="hidden p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2.5 shadow-2xs">
                                <svg class="w-4 h-4 shrink-0 text-rose-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                <span id="loginErrorText" class="font-medium">Email atau kata sandi tidak cocok.</span>
                            </div>

                            <!-- Email / Username -->
                            <div class="group">
                                <label for="inpEmail" id="lblEmail" class="block text-xs font-bold text-slate-700 mb-1.5">Email / Username Akun</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-[#7A0C3C] transition-colors text-sm"><i class="bi bi-envelope-fill"></i></span>
                                    <input type="text" id="inpEmail" name="login" required autocomplete="off" placeholder="admin@bps.go.id atau admin.desa@descan.bps.go.id" class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 bg-white text-sm font-medium text-slate-900 transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-[#7A0C3C]/15 focus:border-[#7A0C3C]">
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="group">
                                <label for="inpPassword" id="lblPassword" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-[#7A0C3C] transition-colors text-sm"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" id="inpPassword" name="password" required autocomplete="new-password" placeholder="Masukkan kata sandi" class="w-full pl-10 pr-12 py-3 rounded-xl border border-slate-300 bg-white text-sm font-medium text-slate-900 transition-all duration-200 focus:outline-none focus:ring-4 focus:ring-[#7A0C3C]/15 focus:border-[#7A0C3C]">
                                    <button type="button" onclick="togglePassVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-[#7A0C3C] text-sm cursor-pointer transition-colors" title="Lihat/Sembunyikan Sandi"><i id="eyePassIcon" class="bi bi-eye"></i></button>
                                </div>
                            </div>

                            <button type="submit" id="btnMainSubmit" class="group w-full py-3.5 rounded-xl bg-gradient-to-r from-[#5A1833] via-[#7A0C3C] to-[#9F1239] hover:from-[#7B2346] hover:to-[#BE185D] active:scale-[0.99] text-white font-black text-sm shadow-lg shadow-[#5A1833]/25 hover:shadow-xl hover:shadow-[#7A0C3C]/30 transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer disabled:opacity-75 disabled:cursor-wait">
                                <span id="btnSubmitSpinner" class="hidden w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                                <span id="btnSubmitText">Masuk ke Dashboard</span>
                                <i id="btnSubmitArrow" class="bi bi-arrow-right text-sm text-[#f1c40f] transition-transform duration-200 group-hover:translate-x-1"></i>
                            </button>
                        </form>

                        <div class="flex items-center gap-3 my-5 text-[11px] text-slate-400 font-semibold">
                            <span class="flex-1 h-px bg-[#E8CDD5]"></span><span id="txtOrLabel">atau</span><span class="flex-1 h-px bg-[#E8CDD5]"></span>
                        </div>

                        <div class="space-y-3">
                            <button type="button" onclick="loginAsGuestViewer()" id="btnGuestViewer" class="w-full py-2.5 px-3 rounded-xl bg-[#FFF1F2] hover:bg-[#FCE7F3] active:scale-[0.99] border border-[#FDA4AF]/70 text-[#7A0C3C] font-bold text-xs transition-all cursor-pointer flex items-center justify-center gap-2 shadow-2xs">
                                <i class="bi bi-eye-fill text-[#9F1239] text-sm"></i>
                                <span id="txtGuest">Masuk sebagai Tamu</span>
                            </button>

                            <div class="text-center pt-1">
                                <a href="/login" class="inline-flex items-center gap-1 text-[11px] font-semibold text-slate-400 hover:text-[#7A0C3C] transition-colors">
                                    <span>Admin 133 Desa Kabupaten?</span>
                                    <span class="underline">Login Portal Desa Madani</span>
                                    <i class="bi bi-chevron-right text-[10px]"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="relative z-10 w-full max-w-6xl mx-auto text-center text-xs text-rose-100/80 pt-3 animate-footer-in">
        © 2024–2026 Badan Pusat Statistik Kabupaten Kolaka Utara • Program Desa Cantik (DESCAN)
    </footer>

    <!-- Toast Notification (Smooth Slide-Up) -->
    <div id="loginToast" class="fixed bottom-5 right-5 z-50 hidden px-4 py-3 rounded-2xl bg-[#240915]/95 backdrop-blur-md text-white text-xs font-bold shadow-2xl border border-[#f1c40f]/40 flex items-center gap-2"></div>

    <!-- SCRIPT LOGIC -->
    <script>
        const VILLAGE_ORDER = ['kamisi', 'koroha', 'malamala', 'lapolu', 'tanggeawo', 'mattirobulu'];
        let currentShowcaseDesa = 'kamisi';
        let activeImgLayer = 'A';
        let autoSlideTimer = null;

        function normalizeDesaKey(key) {
            key = (key || 'kamisi').toLowerCase();
            if (key === 'cijati' || key === 'kalukaluku') return 'kamisi';
            if (key === 'sukamaju' || key === 'awo') return 'koroha';
            if (key === 'mekarwangi' || key === 'mala-mala') return 'malamala';
            if (key === 'tegalasri' || key === 'lametuna') return 'lapolu';
            if (key === 'harapan' || key === 'sawangaoha') return 'tanggeawo';
            if (key === 'lestari' || key === 'mattiro-bulu') return 'mattirobulu';
            return key;
        }

        function crossfadeHeroPhoto(imgUrl) {
            const layerA = document.getElementById('heroPhotoLayerA');
            const layerB = document.getElementById('heroPhotoLayerB');
            if (!layerA || !layerB) return;

            const incoming = activeImgLayer === 'A' ? layerB : layerA;
            const outgoing = activeImgLayer === 'A' ? layerA : layerB;

            incoming.src = imgUrl;
            incoming.classList.remove('ken-burns-active');
            void incoming.offsetWidth;
            incoming.classList.add('ken-burns-active');

            incoming.classList.remove('opacity-0');
            incoming.classList.add('opacity-100');
            outgoing.classList.remove('opacity-100');
            outgoing.classList.add('opacity-0');

            activeImgLayer = activeImgLayer === 'A' ? 'B' : 'A';
        }

        function triggerCaptionSwapAnimation() {
            const block = document.getElementById('sideCaptionBlock');
            if (!block) return;
            block.classList.remove('animate-caption-swap');
            void block.offsetWidth;
            block.classList.add('animate-caption-swap');
        }

        function triggerErrorShake() {
            const errBox = document.getElementById('loginErrorAlert');
            if (!errBox) return;
            errBox.classList.remove('animate-shake');
            void errBox.offsetWidth;
            errBox.classList.add('animate-shake');
        }

        function renderVillageShowcase(desaKey) {
            desaKey = normalizeDesaKey(desaKey);
            if (!VILLAGE_ORDER.includes(desaKey)) desaKey = 'kamisi';
            currentShowcaseDesa = desaKey;

            const acc = (typeof DESCAN_ACCOUNTS !== 'undefined' && DESCAN_ACCOUNTS[desaKey]) ? DESCAN_ACCOUNTS[desaKey] : DESCAN_ACCOUNTS['kamisi'];

            // 1. Crossfade & Ken Burns image
            crossfadeHeroPhoto(acc.avatar);

            // 2. Village labels & 3 KPIs
            const sideTitle = document.getElementById('sideDesaHeroTitle');
            const sideKec = document.getElementById('sideDesaKecamatanTag');
            const sideDesc = document.getElementById('sideDesaDesc');
            const sideStatus = document.getElementById('sideDesaStatusBadge');
            const kpiV1 = document.getElementById('kpiVal1');
            const kpiV2 = document.getElementById('kpiVal2');
            const kpiV3 = document.getElementById('kpiVal3');

            if (sideTitle) sideTitle.textContent = acc.desaName;
            if (sideKec) sideKec.textContent = acc.kecamatan;
            if (sideDesc) sideDesc.textContent = acc.description;
            if (sideStatus) sideStatus.textContent = `Terverifikasi BPS (${acc.kategori || 'Mandiri'})`;
            if (kpiV1) kpiV1.textContent = acc.penduduk || '-';
            if (kpiV2) kpiV2.textContent = (acc.kk || '-') + ' KK';
            if (kpiV3) kpiV3.textContent = acc.kemiskinan || '-';

            triggerCaptionSwapAnimation();
        }

        function restartAutoSlideTimer() {
            clearInterval(autoSlideTimer);
            autoSlideTimer = setInterval(() => {
                const curIdx = VILLAGE_ORDER.indexOf(currentShowcaseDesa);
                const nextIdx = (curIdx + 1) % VILLAGE_ORDER.length;
                const nextKey = VILLAGE_ORDER[nextIdx];
                renderVillageShowcase(nextKey);
            }, 4500);
        }

        function loginAsGuestViewer() {
            const targetDesa = currentShowcaseDesa || 'kamisi';
            const acc = (typeof DESCAN_ACCOUNTS !== 'undefined' && DESCAN_ACCOUNTS[targetDesa]) ? DESCAN_ACCOUNTS[targetDesa] : DESCAN_ACCOUNTS['kamisi'];
            const session = {
                desaKey: targetDesa,
                desaName: acc.desaName,
                rep: acc.rep,
                avatar: acc.avatar,
                email: acc.email,
                role: 'Peninjau Resmi BPS / Tamu',
                loginAt: new Date().toISOString()
            };
            try {
                localStorage.setItem('descan_auth_session', JSON.stringify(session));
                sessionStorage.setItem('descan_auth_session', JSON.stringify(session));
            } catch(e) {}
            window.location.href = `/descan/menu?desa=${targetDesa}&menu=dashboard`;
        }

        function togglePassVisibility() {
            const inp = document.getElementById('inpPassword');
            const eyeIcon = document.getElementById('eyePassIcon');
            if (inp) {
                if (inp.type === 'password') {
                    inp.type = 'text';
                    if (eyeIcon) eyeIcon.className = 'bi bi-eye-slash';
                } else {
                    inp.type = 'password';
                    if (eyeIcon) eyeIcon.className = 'bi bi-eye';
                }
            }
        }

        function setSubmitLoading(isLoading, labelText = null) {
            const submitBtn = document.getElementById('btnMainSubmit');
            const spinner = document.getElementById('btnSubmitSpinner');
            const arrow = document.getElementById('btnSubmitArrow');
            const btnText = document.getElementById('btnSubmitText');

            if (submitBtn) submitBtn.disabled = isLoading;
            if (spinner) spinner.classList.toggle('hidden', !isLoading);
            if (arrow) arrow.classList.toggle('hidden', isLoading);
            if (btnText && labelText) btnText.textContent = labelText;
        }

        async function syncLaravelSessionLogin(email, password) {
            if (window.location.protocol === 'file:') return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                await fetch("{{ route('login.post') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({ login: email, password: password, source: 'descan' })
                });
            } catch (err) {}
        }

        async function handleMainLoginSubmit(e) {
            e.preventDefault();
            const form = document.getElementById('mainLoginForm');
            const emailInp = document.getElementById('inpEmail');
            const passInp = document.getElementById('inpPassword');
            const errBox = document.getElementById('loginErrorAlert');
            const errText = document.getElementById('loginErrorText');

            const email = emailInp ? emailInp.value.trim() : '';
            const pass = passInp ? passInp.value : '';

            if (errBox) errBox.classList.add('hidden');

            // 1. Cek akun lokal DESCAN (@descan.bps.go.id) terlebih dahulu (selain admin@bps.go.id)
            if (email.toLowerCase() !== 'admin@bps.go.id' && email.toLowerCase() !== 'admin') {
                const localCheck = validateDescanLogin(email, pass, null);
                if (localCheck.success && localCheck.account && localCheck.account.desaKey !== 'admin') {
                    await syncLaravelSessionLogin(email, pass);
                    const isBpsLocal = !!localCheck.account.isBps || localCheck.account.desaKey === 'bps';
                    if (window.location.protocol !== 'file:') {
                        const csrfTokenLocal = form ? (form.querySelector('input[name="_token"]')?.value || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '') : '';
                        try {
                            await fetch("{{ route('login.post') }}", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'X-CSRF-TOKEN': csrfTokenLocal
                                },
                                body: JSON.stringify({ login: email, password: pass, source: 'descan' })
                            });
                        } catch (e) {}
                    }
                    setSubmitLoading(true, 'Berhasil! Membuka Panel Admin...');
                    showLoginToast(
                        isBpsLocal
                            ? '✓ Berhasil login sebagai Admin BPS! Membuka panel Admin DESCAN...'
                            : `✓ Berhasil login sebagai ${localCheck.account.desaName}! Membuka panel Admin desa...`
                    );
                    setTimeout(() => {
                        window.location.href = isBpsLocal
                            ? '/descan/admin'
                            : `/descan/admin?desa=${localCheck.account.desaKey}&tab=profile`;
                    }, 450);
                    return;
                }
            }

            // 2. Autentikasi ke server Laravel (Master Admin BPS & Akun Database 6 Desa Binaan)
            const csrfToken = form ? (form.querySelector('input[name="_token"]')?.value || document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '') : '';
            try {
                setSubmitLoading(true, 'Memverifikasi Kredensial...');
                const resp = await fetch("{{ route('login.post') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ login: email, password: pass, source: 'descan' })
                });
                const data = await resp.json();

                if (resp.ok && data.success) {
                    const userRole = data.user?.role || 'admin';
                    if (userRole === 'operator_desa' && data.user?.desa) {
                        const slug = normalizeDesaKey(data.user.desa_slug || data.user.desa.toLowerCase().replace(/[\s-]+/g, ''));
                        const desaAcc = (typeof DESCAN_ACCOUNTS !== 'undefined' && DESCAN_ACCOUNTS[slug])
                            ? { ...DESCAN_ACCOUNTS[slug], explicitLogin: true, isOperator: true, isBps: false }
                            : { desaKey: slug, desaName: data.user.name, role: 'Admin Operator Desa', isOperator: true, explicitLogin: true, email: data.user.email };
                        setDescanAuth(desaAcc);
                        setSubmitLoading(true, 'Berhasil! Membuka Dashboard...');
                        showLoginToast(`✓ Berhasil login sebagai ${desaAcc.desaName}!`);
                    } else if (userRole === 'admin_bps') {
                        const bpsAcc = (typeof DESCAN_ACCOUNTS !== 'undefined' && DESCAN_ACCOUNTS.bps)
                            ? { ...DESCAN_ACCOUNTS.bps, explicitLogin: true, isBps: true }
                            : { desaKey: 'bps', desaName: 'BPS Kabupaten Kolaka Utara', role: 'Admin BPS', isBps: true, explicitLogin: true };
                        setDescanAuth(bpsAcc);
                        setSubmitLoading(true, 'Berhasil! Mengalihkan...');
                        showLoginToast('✓ Login Berhasil! Membuka portal DESCAN BPS...');
                    } else {
                        const adminAcc = (typeof DESCAN_ACCOUNTS !== 'undefined' && DESCAN_ACCOUNTS.admin)
                            ? DESCAN_ACCOUNTS.admin
                            : { desaKey: 'admin', desaName: 'BPS Kabupaten Kolaka Utara', role: 'Pembina Utama Desa Cantik', isBps: true };
                        setDescanAuth(adminAcc);
                        setSubmitLoading(true, 'Berhasil! Mengalihkan...');
                        showLoginToast('✓ Login Berhasil! Mengalihkan ke Master Admin Desa Cantik BPS...');
                    }

                    setTimeout(() => {
                        window.location.href = data.redirect || '/descan/admin';
                    }, 500);
                    return;
                } else {
                    setSubmitLoading(false, 'Masuk ke Dashboard');
                    if (errBox && errText) {
                        errText.textContent = data.message || 'Email / username atau kata sandi tidak cocok.';
                        errBox.classList.remove('hidden');
                        triggerErrorShake();
                    }
                    return;
                }
            } catch (err) {
                if (form) form.submit();
            }
        }

        function showLoginToast(msg) {
            const toast = document.getElementById('loginToast');
            if (toast) {
                toast.textContent = msg;
                toast.classList.remove('hidden', 'animate-toast-in');
                void toast.offsetWidth;
                toast.classList.add('animate-toast-in');
                clearTimeout(window.__loginToastTimer);
                window.__loginToastTimer = setTimeout(() => toast.classList.add('hidden'), 3500);
            }
        }

        // Init on load
        document.addEventListener('DOMContentLoaded', () => {
            if (typeof clearDescanAuth === 'function') clearDescanAuth();
            try {
                localStorage.removeItem('descan_auth_session');
                sessionStorage.removeItem('descan_auth_session');
            } catch(e) {}

            const params = new URLSearchParams(window.location.search);
            const desaParam = normalizeDesaKey(params.get('desa') || 'kamisi');

            renderVillageShowcase(desaParam);
            restartAutoSlideTimer();

            // Pastikan input selalu bersih saat halaman dimuat
            const emailInp = document.getElementById('inpEmail');
            const passInp = document.getElementById('inpPassword');
            if (params.has('desa') && typeof DESCAN_ACCOUNTS !== 'undefined' && DESCAN_ACCOUNTS[desaParam]) {
                if (emailInp) emailInp.value = DESCAN_ACCOUNTS[desaParam].email;
            } else {
                if (emailInp) emailInp.value = '';
            }
            if (passInp) passInp.value = '';

            try {
                const saved = localStorage.getItem('portal_lang');
                if (saved === 'en') {
                    window.setPortalLanguage('en');
                }
            } catch(e) {}
        });

        // Language Switcher ID/EN
        window.setPortalLanguage = function(lang) {
            try { localStorage.setItem('portal_lang', lang); } catch(e) {}
            const btnID = document.getElementById('btnLangID');
            const btnEN = document.getElementById('btnLangEN');
            const txtBack = document.getElementById('txtBack6Desa');
            const txtBadge = document.getElementById('txtUnifiedBadge');
            const titleEl = document.getElementById('formHeadingTitle');
            const subEl = document.getElementById('formHeadingSubtitle');
            const lblEmail = document.getElementById('lblEmail');
            const lblPass = document.getElementById('lblPassword');
            const btnTxt = document.getElementById('btnSubmitText');
            const txtOr = document.getElementById('txtOrLabel');
            const txtGuest = document.getElementById('txtGuest');

            if (lang === 'en') {
                if (btnEN) btnEN.className = 'px-2.5 py-1 rounded-full bg-[#5A1833] text-white shadow-xs transition-all cursor-pointer font-bold text-[11px]';
                if (btnID) btnID.className = 'px-2.5 py-1 rounded-full text-slate-600 hover:text-[#7A0C3C] transition-all cursor-pointer font-bold text-[11px]';
                if (txtBack) txtBack.textContent = 'Back to 6 Villages';
                if (txtBadge) txtBadge.textContent = 'Unified Portal for BPS Master Admin & 6 Villages';
                if (titleEl) titleEl.textContent = 'Sign in to DESCAN Portal';
                if (subEl) subEl.textContent = 'Use your BPS Master Admin or 6 village official account to continue.';
                if (lblEmail) lblEmail.textContent = 'Account Email / Username';
                if (lblPass) lblPass.textContent = 'Password';
                if (btnTxt) btnTxt.textContent = 'Sign in to Dashboard';
                if (txtOr) txtOr.textContent = 'or';
                if (txtGuest) txtGuest.textContent = 'Enter as Guest';
            } else {
                if (btnID) btnID.className = 'px-2.5 py-1 rounded-full bg-[#5A1833] text-white shadow-xs transition-all cursor-pointer font-bold text-[11px]';
                if (btnEN) btnEN.className = 'px-2.5 py-1 rounded-full text-slate-600 hover:text-[#7A0C3C] transition-all cursor-pointer font-bold text-[11px]';
                if (txtBack) txtBack.textContent = 'Kembali ke 6 Desa';
                if (txtBadge) txtBadge.textContent = 'Portal Terpadu Master Admin BPS & 6 Desa Binaan';
                if (titleEl) titleEl.textContent = 'Masuk ke Portal DESCAN';
                if (subEl) subEl.textContent = 'Gunakan akun Master Admin BPS atau akun resmi 6 desa binaan untuk melanjutkan.';
                if (lblEmail) lblEmail.textContent = 'Email / Username Akun';
                if (lblPass) lblPass.textContent = 'Kata Sandi';
                if (btnTxt) btnTxt.textContent = 'Masuk ke Dashboard';
                if (txtOr) txtOr.textContent = 'atau';
                if (txtGuest) txtGuest.textContent = 'Masuk sebagai Tamu';
            }
        };
    </script>
</body>
</html>
