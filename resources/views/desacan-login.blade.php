<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Akun Resmi Desa - DESCAN BPS Kolaka Utara</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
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
                            blue: '#005ea6',
                            dark: '#0b2545',
                            navy: '#06182e',
                            light: '#e0f2fe',
                        },
                        descan: {
                            forest: '#183b28',
                            emerald: '#059669',
                            leaf: '#10b981',
                            amber: '#f59e0b',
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
            background: radial-gradient(circle at 20% 20%, #06182e 0%, #0b2545 50%, #031424 100%);
            min-height: 100vh;
        }
        .desa-pill-btn.active {
            background: #005ea6;
            color: #ffffff;
            font-weight: 800;
            border-color: #005ea6;
        }
    </style>
</head>
<body class="text-slate-800 flex flex-col justify-between p-4 sm:p-6 lg:p-8 min-h-screen selection:bg-amber-200 selection:text-amber-950">

    <!-- Ambient Glowing Blur Orbs -->
    <div class="pointer-events-none fixed -top-24 -left-24 w-96 h-96 bg-emerald-500/15 rounded-full blur-3xl"></div>
    <div class="pointer-events-none fixed -bottom-24 -right-24 w-96 h-96 bg-blue-500/15 rounded-full blur-3xl"></div>

    <!-- TOP HEADER BAR -->
    <header class="relative z-10 w-full max-w-5xl mx-auto flex items-center justify-between pb-4 sm:pb-6">
        <!-- Left: Logo Kolaka Utara bersampingan dengan Logo BPS Kolut -->
        <a href="/descan" class="flex items-center gap-3 group">
            <div class="flex items-center gap-2 bg-white/10 backdrop-blur-md px-2.5 py-1.5 rounded-2xl border border-white/20 shadow-lg group-hover:scale-105 transition">
                <img src="/images/logo_kolaka_utara.png" alt="Pemkab Kolaka Utara" class="h-9 w-auto object-contain drop-shadow" title="Pemerintah Kabupaten Kolaka Utara">
                <div class="h-6 w-[1.5px] bg-white/30"></div>
                <img src="/images/logo_bps.png" alt="BPS Kolut" class="h-8 w-auto object-contain drop-shadow" title="Badan Pusat Statistik Kolaka Utara">
            </div>
            <div>
                <div class="text-xl sm:text-2xl font-black tracking-widest text-white leading-none flex items-center gap-1.5">
                    <span>DESCAN</span>
                    <span class="text-[9px] px-1.5 py-0.5 rounded-full bg-emerald-500/30 text-emerald-300 font-extrabold border border-emerald-400/40">AUTH</span>
                </div>
                <div class="text-[9px] text-emerald-200/90 font-bold tracking-widest uppercase mt-0.5">
                    Desa Cantik • BPS Kolaka Utara
                </div>
            </div>
        </a>

        <div class="flex items-center gap-2 sm:gap-3">
            <div class="flex items-center bg-white/90 backdrop-blur-md rounded-full p-0.5 text-xs font-bold border border-white/30 shrink-0 shadow-md">
                <button type="button" id="btnLangID" onclick="window.setPortalLanguage('id')" class="px-2.5 py-1 rounded-full bg-[#3B4D3B] text-white shadow-2xs transition-all cursor-pointer font-bold text-[11px]">ID</button>
                <button type="button" id="btnLangEN" onclick="window.setPortalLanguage('en')" class="px-2.5 py-1 rounded-full text-slate-700 hover:text-[#0b2545] transition-all cursor-pointer font-bold text-[11px]">EN</button>
            </div>
            <a href="/descan" class="px-4 py-2 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-bold text-xs backdrop-blur-md transition flex items-center gap-2 shadow-sm hover:shadow-md">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span class="hidden sm:inline">Kembali ke 6 Desa</span>
                <span class="sm:hidden">6 Desa</span>
            </a>
        </div>
    </header>

    <!-- MAIN LOGIN CARD CONTAINER -->
    <main class="relative z-10 w-full max-w-5xl mx-auto my-auto py-2 sm:py-4">
        <div class="bg-white rounded-3xl shadow-2xl border border-white/20 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            
            <!-- LEFT PANEL: IDENTITAS KHUSUS DESA YANG SEDANG DI-LOGIN -->
            <div class="lg:col-span-5 bg-gradient-to-b from-slate-900 via-[#0b2545] to-slate-950 text-white p-6 sm:p-8 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-slate-800 relative overflow-hidden">
                
                <!-- Background ambient image blurred -->
                <div class="absolute inset-0 z-0 opacity-20 pointer-events-none">
                    <img id="sideDesaBgPhoto" src="/images/desa/kamisi.jpg" onerror="this.src='/images/desa/kamisi.jpg'" alt="Background Desa" class="w-full h-full object-cover">
                </div>

                <div class="relative z-10 space-y-4">
                    <div class="inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-amber-400 bg-amber-400/10 px-3 py-1 rounded-full border border-amber-400/20 shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Portal Login Resmi Desa Binaan (Kec. Kodeoha & Kec. Tiwu)</span>
                    </div>

                    <!-- Village Feature Landscape Photo Card -->
                    <div class="relative w-full h-44 sm:h-52 rounded-2xl overflow-hidden border-2 border-white/20 shadow-2xl group">
                        <img id="sideDesaHeroPhoto" src="/images/desa/kamisi.jpg" onerror="this.src='/images/desa/kamisi.jpg'" alt="Foto Desa" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/30 to-transparent flex flex-col justify-end p-4">
                            <span class="text-[10px] font-bold text-amber-300 uppercase tracking-widest" id="sideDesaKecamatanTag">Kec. Kodeoha • Kab. Kolaka Utara</span>
                            <h2 id="sideDesaHeroTitle" class="text-xl sm:text-2xl font-black text-white leading-tight">Desa Kamisi</h2>
                        </div>
                    </div>

                    <!-- Status pembinaan -->
                    <div class="flex items-center gap-2 text-xs">
                        <span id="sideDesaStatusBadge" class="px-2.5 py-1 rounded-full bg-emerald-500/20 text-emerald-300 font-extrabold text-[10px] border border-emerald-500/30">Terverifikasi BPS (Mandiri)</span>
                    </div>

                    <!-- Explanation text specifically for this village -->
                    <div class="pt-2">
                        <p id="sideDesaDesc" class="text-xs text-slate-300 leading-relaxed font-medium">
                            Pilot Utama Desa Cantik BPS Kolaka Utara. Terletak strategis di perbatasan Ibu Kota Lasusua, dengan sentra kakao rakyat dan perikanan terpadu.
                        </p>
                    </div>
                </div>

                <div class="relative z-10 pt-4 mt-4 border-t border-slate-800 text-[10px] text-slate-500 font-medium">
                    BPS Kolaka Utara 2026
                </div>
            </div>

            <!-- RIGHT PANEL: FORM LOGIN -->
            <div class="lg:col-span-7 flex flex-col bg-white">
                <div class="h-1.5 w-full bg-gradient-to-r from-emerald-500 via-[#005ea6] to-amber-500"></div>

                <div class="p-6 sm:p-10 flex-1 flex flex-col justify-center">
                    <div class="max-w-md w-full mx-auto">

                        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Masuk ke Dashboard Desa</h1>
                        <p class="text-sm text-slate-500 mt-1">Gunakan akun resmi desa binaan untuk melanjutkan.</p>

                        <form id="mainLoginForm" method="POST" action="{{ route('login.post') }}" onsubmit="handleMainLoginSubmit(event)" autocomplete="off" class="space-y-4 mt-7">
                            @csrf
                            <input type="hidden" name="source" value="descan">
                            <input type="hidden" name="redirect_to" value="/descan/admin">

                            <div id="loginErrorAlert" class="hidden p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs flex items-center gap-2.5">
                                <svg class="w-4 h-4 shrink-0 text-rose-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                                <span id="loginErrorText" class="font-medium">Email atau kata sandi tidak cocok.</span>
                            </div>

                            <!-- Email / Username -->
                            <div>
                                <label for="inpEmail" class="block text-xs font-bold text-slate-700 mb-1.5">Email / Username Akun</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-sm"><i class="bi bi-envelope-fill"></i></span>
                                    <input type="text" id="inpEmail" name="login" required autocomplete="off" placeholder="admin@bps.go.id atau admin.desa@descan.bps.go.id" class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 text-sm font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500">
                                </div>
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="inpPassword" class="block text-xs font-bold text-slate-700 mb-1.5">Kata Sandi</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 text-sm"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" id="inpPassword" name="password" required autocomplete="new-password" placeholder="Masukkan kata sandi" class="w-full pl-10 pr-12 py-3 rounded-xl border border-slate-300 text-sm font-medium text-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/40 focus:border-emerald-500">
                                    <button type="button" onclick="togglePassVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 text-sm cursor-pointer" title="Lihat/Sembunyikan Sandi"><i id="eyePassIcon" class="bi bi-eye"></i></button>
                                </div>
                            </div>

                            <button type="submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-[#0f6b4a] to-[#0a4d36] hover:from-[#0d5c40] hover:to-[#083b2a] text-white font-black text-sm shadow-lg hover:shadow-xl transition flex items-center justify-center gap-2 cursor-pointer">
                                <span id="btnSubmitText">Masuk ke Dashboard</span>
                                <i class="bi bi-arrow-right text-sm"></i>
                            </button>
                        </form>

                        <div class="flex items-center gap-3 my-5 text-[11px] text-slate-400 font-semibold">
                            <span class="flex-1 h-px bg-slate-200"></span>atau<span class="flex-1 h-px bg-slate-200"></span>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <button type="button" onclick="autoFillActiveCredentials()" class="py-2.5 rounded-xl bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 font-bold text-xs transition cursor-pointer flex items-center justify-center gap-1.5"><i class="bi bi-lightning-charge-fill text-amber-600 text-sm"></i><span>Isi Sandi Otomatis</span></button>
                            <button type="button" onclick="loginAsGuestViewer()" class="py-2.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-800 font-bold text-xs transition cursor-pointer flex items-center justify-center gap-1.5"><i class="bi bi-eye-fill text-emerald-600 text-sm"></i><span>Masuk sebagai Tamu</span></button>
                        </div>

                        <!-- Jalan Pintas Login Master Admin BPS (Pembina Desa Cantik) -->
                        <div class="mt-4 pt-3 border-t border-slate-100">
                            <button type="button" onclick="fillBpsAdminCredentials()" class="w-full py-2.5 px-3 rounded-xl bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-900 font-bold text-xs transition cursor-pointer flex items-center justify-center gap-2 shadow-2xs">
                                <i class="bi bi-shield-lock-fill text-blue-600"></i>
                                <span>Masuk sebagai Master Admin BPS (Pembina)</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="relative z-10 w-full max-w-5xl mx-auto text-center text-xs text-blue-200/80 pt-4">
        © 2024–2026 Badan Pusat Statistik Kabupaten Kolaka Utara • Program Desa Cantik (DESCAN)
    </footer>

    <!-- Toast Notification -->
    <div id="loginToast" class="fixed bottom-5 right-5 z-50 hidden px-4 py-2.5 rounded-2xl bg-slate-900 text-white text-xs font-bold shadow-2xl border border-slate-700 animate-bounce"></div>

    <!-- SCRIPT LOGIC -->
    <script>
        let currentSelectedDesa = 'kamisi';

        function selectLoginDesa(key) {
            key = (key || 'kamisi').toLowerCase();
            if (key === 'cijati' || key === 'kalukaluku') key = 'kamisi';
            if (key === 'sukamaju' || key === 'awo') key = 'koroha';
            if (key === 'mekarwangi' || key === 'mala-mala') key = 'malamala';
            if (key === 'tegalasri' || key === 'lametuna') key = 'lapolu';
            if (key === 'harapan' || key === 'sawangaoha') key = 'tanggeawo';
            if (key === 'lestari' || key === 'mattiro-bulu') key = 'mattirobulu';

            currentSelectedDesa = key;
            const acc = (typeof DESCAN_ACCOUNTS !== 'undefined' && DESCAN_ACCOUNTS[key]) ? DESCAN_ACCOUNTS[key] : DESCAN_ACCOUNTS['kamisi'];

            // Sinkronkan dropdown desa
            const selDesa = document.getElementById('selDesa');
            if (selDesa) selDesa.value = key;

            // Update Left Hero Panel specifically for this village
            const sideHeroPhoto = document.getElementById('sideDesaHeroPhoto');
            const sideBgPhoto = document.getElementById('sideDesaBgPhoto');
            const sideTitle = document.getElementById('sideDesaHeroTitle');
            const sideKec = document.getElementById('sideDesaKecamatanTag');
            const sideLembaga = document.getElementById('sideDesaLembaga');
            const sideDesc = document.getElementById('sideDesaDesc');
            const sideStatus = document.getElementById('sideDesaStatusBadge');

            if (sideHeroPhoto) sideHeroPhoto.src = acc.avatar;
            if (sideBgPhoto) sideBgPhoto.src = acc.avatar;
            if (sideTitle) sideTitle.textContent = acc.desaName;
            if (sideKec) sideKec.textContent = acc.kecamatan;
            if (sideLembaga) sideLembaga.textContent = acc.rep;
            if (sideDesc) sideDesc.textContent = acc.description;
            if (sideStatus) sideStatus.textContent = `Terverifikasi BPS (${acc.kategori || 'Mandiri'})`;

            // Update Right Context Card
            const nameEl = document.getElementById('activeDesaName');
            const repEl = document.getElementById('activeDesaRep');
            const wilEl = document.getElementById('activeDesaWilayah');
            const avEl = document.getElementById('activeDesaAvatar');
            const emailInp = document.getElementById('inpEmail');
            const passInp = document.getElementById('inpPassword');
            const errEl = document.getElementById('loginErrorAlert');
            const btnSubmitText = document.getElementById('btnSubmitText');
            const hintEmail = document.getElementById('hintCurrentEmail');

            if (nameEl) nameEl.textContent = acc.desaName;
            if (repEl) repEl.textContent = `${acc.rep} • ${acc.role}`;
            if (wilEl) wilEl.textContent = `${acc.kecamatan} • Program Desa Cantik`;
            if (avEl) avEl.src = acc.avatar;
            if (emailInp) emailInp.value = acc.email;
            if (passInp) passInp.value = '';
            if (errEl) errEl.classList.add('hidden');
            if (hintEmail) hintEmail.textContent = acc.email;

            const hintEl = document.getElementById('hintPasswordDisplay');
            if (hintEl) hintEl.textContent = `Sandi: ${acc.password}`;
        }

        function loginAsGuestViewer() {
            const acc = (typeof DESCAN_ACCOUNTS !== 'undefined' && DESCAN_ACCOUNTS[currentSelectedDesa]) ? DESCAN_ACCOUNTS[currentSelectedDesa] : DESCAN_ACCOUNTS['kamisi'];
            const session = {
                desaKey: currentSelectedDesa,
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
            window.location.href = `/descan/menu?desa=${currentSelectedDesa}&menu=dashboard`;
        }

        function autoFillActiveCredentials() {
            const acc = (typeof DESCAN_ACCOUNTS !== 'undefined' && DESCAN_ACCOUNTS[currentSelectedDesa]) ? DESCAN_ACCOUNTS[currentSelectedDesa] : null;
            if (acc) {
                const emailInp = document.getElementById('inpEmail');
                const passInp = document.getElementById('inpPassword');
                if (emailInp) emailInp.value = acc.email;
                if (passInp) passInp.value = acc.password;
                showLoginToast(`✓ Kredensial resmi ${acc.desaName} terisi otomatis!`);
            }
        }

        function fillBpsAdminCredentials() {
            selectLoginDesa('admin');
            const emailInp = document.getElementById('inpEmail');
            const passInp = document.getElementById('inpPassword');
            if (emailInp) emailInp.value = 'admin@bps.go.id';
            if (passInp) passInp.value = 'bps7408';
            showLoginToast('✓ Kredensial Master Admin BPS terisi otomatis!');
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

        async function handleMainLoginSubmit(e) {
            e.preventDefault();
            const form = document.getElementById('mainLoginForm');
            const emailInp = document.getElementById('inpEmail');
            const passInp = document.getElementById('inpPassword');
            const errBox = document.getElementById('loginErrorAlert');
            const errText = document.getElementById('loginErrorText');
            const submitBtn = form ? form.querySelector('button[type="submit"]') : null;

            const email = emailInp ? emailInp.value.trim() : '';
            const pass = passInp ? passInp.value : '';

            // Khusus Akun Administrator BPS: Autentikasi langsung ke server session Laravel
            if (email.toLowerCase() === 'admin@bps.go.id' || email.toLowerCase() === 'admin') {
                const csrfToken = form ? (form.querySelector('input[name="_token"]')?.value || '') : '';
                try {
                    if (submitBtn) submitBtn.disabled = true;
                    showLoginToast('✓ Memverifikasi kredensial Administrator BPS...');
                    const resp = await fetch("{{ route('login.post') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ login: email, password: pass, source: 'descan', redirect_to: '/descan/admin' })
                    });
                    const data = await resp.json();
                    if (resp.ok && data.success) {
                        const adminAcc = (typeof DESCAN_ACCOUNTS !== 'undefined' && DESCAN_ACCOUNTS.admin) ? DESCAN_ACCOUNTS.admin : { desaKey: 'admin', desaName: 'BPS Kabupaten Kolaka Utara', role: 'Pembina Utama Desa Cantik' };
                        setDescanAuth(adminAcc);
                        showLoginToast('✓ Login Berhasil! Mengalihkan ke Master Admin Desa Cantik BPS...');
                        setTimeout(() => {
                            window.location.href = data.redirect || '/descan/admin';
                        }, 500);
                        return;
                    } else {
                        if (submitBtn) submitBtn.disabled = false;
                        if (errBox && errText) {
                            errText.textContent = data.message || 'Email atau kata sandi administrator tidak cocok.';
                            errBox.classList.remove('hidden');
                        }
                        return;
                    }
                } catch(err) {
                    if (form) form.submit();
                    return;
                }
            }

            const result = validateDescanLogin(email, pass, currentSelectedDesa);

            if (!result.success) {
                if (result.mismatch && result.account) {
                    if (errBox && errText) {
                        errText.innerHTML = `Akun ini terdaftar sebagai <b>${result.account.desaName}</b>.<br><a href="javascript:void(0)" onclick="selectLoginDesa('${result.account.desaKey}'); autoFillActiveCredentials();" class="underline font-bold text-blue-700">Klik di sini untuk beralih ke ${result.account.desaName}</a>`;
                        errBox.classList.remove('hidden');
                    }
                } else {
                    if (errBox && errText) {
                        errText.textContent = result.message || 'Email atau kata sandi tidak cocok untuk desa ini.';
                        errBox.classList.remove('hidden');
                    }
                }
                return;
            }

            // Success! Session is already saved by validateDescanLogin in localStorage & sessionStorage
            if (errBox) errBox.classList.add('hidden');
            showLoginToast(`✓ Berhasil login sebagai ${result.account.desaName}! Mengarahkan ke dashboard...`);

            setTimeout(() => {
                if (result.account.desaKey === 'admin') {
                    window.location.href = `/descan/admin`;
                } else {
                    window.location.href = `/descan/menu?desa=${result.account.desaKey}&menu=dashboard`;
                }
            }, 700);
        }

        function showLoginToast(msg) {
            const toast = document.getElementById('loginToast');
            if (toast) {
                toast.textContent = msg;
                toast.classList.remove('hidden');
                setTimeout(() => toast.classList.add('hidden'), 3500);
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
            const desaParam = (params.get('desa') || 'kamisi').toLowerCase();
            selectLoginDesa(desaParam);

            // Pastikan password selalu kosong saat halaman dimuat
            const passInp = document.getElementById('inpPassword');
            if (passInp) passInp.value = '';

            try {
                const saved = localStorage.getItem('portal_lang');
                if (saved === 'en') {
                    window.setPortalLanguage('en');
                }
            } catch(e) {}
        });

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
</body>
</html>