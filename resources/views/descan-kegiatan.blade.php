<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Pembinaan — Desa Cantik (DESCAN) Kolaka Utara</title>
    <link rel="icon" type="image/png" href="/images/logo-descan.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .nav-link {
            position: relative;
            padding: 7px 14px;
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            border-radius: 9999px;
            transition: all 0.22s ease;
        }
        .nav-link:hover { color: #1A75BB; background: #EFF6FF; }
        .nav-link.active { color: #1A75BB; background: #DBEAFE; }
        .nav-link-portal {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            font-size: 12.5px;
            font-weight: 700;
            color: #334155;
            border-radius: 9999px;
            transition: all 0.2s ease;
        }
        .nav-link-portal:hover { color: #1A75BB; background: #EFF6FF; }
        .btn-nav-login {
            padding: 8px 18px;
            border-radius: 9999px;
            background: #125488;
            color: #ffffff;
            font-size: 12.5px;
            font-weight: 800;
            transition: all 0.2s ease;
        }
        .btn-nav-login:hover { background: #1A75BB; }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased min-h-screen flex flex-col">

    <!-- Floating Pill Navbar -->
    <header class="fixed top-3 sm:top-4 left-0 right-0 z-50 px-3 sm:px-6 pointer-events-none">
        <div class="max-w-4xl mx-auto pointer-events-auto">
            <div class="bg-white/95 backdrop-blur-xl border border-slate-200/80 shadow-lg shadow-slate-900/5 rounded-full px-3.5 sm:px-5 py-2 flex items-center justify-between gap-3">
                <a href="/descan" class="flex items-center gap-2.5 shrink-0">
                    <img src="/images/logo-descan.png" alt="Logo Desa Cantik" class="h-8 w-auto object-contain">
                    <span class="font-extrabold text-sm sm:text-base text-slate-900 tracking-tight">Descan</span>
                </a>

                <nav class="hidden md:flex items-center gap-1 shrink-0">
                    <a href="/descan#beranda" class="nav-link"><span>Beranda</span></a>
                    <a href="/descan#desa" class="nav-link"><span>Desa Binaan</span></a>
                    <a href="/descan/galeri" class="nav-link active"><span>Galeri</span></a>
                    <a href="/descan#data" class="nav-link"><span>Tentang</span></a>
                </nav>

                <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                    <a href="/portal" class="hidden md:inline-flex nav-link-portal" title="Kembali ke Portal Madani">
                        <i class="bi bi-arrow-left text-xs text-[#1A75BB]"></i>
                        <span>Portal Madani</span>
                    </a>
                    <a href="/descan/login" class="btn-nav-login"><span>Login</span></a>
                    <button type="button" onclick="toggleMobileGaleriNav()" class="md:hidden w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center text-lg transition cursor-pointer" aria-label="Toggle Navigation">
                        <i class="bi bi-list" id="mobileGaleriNavIcon"></i>
                    </button>
                </div>
            </div>

            <div id="mobileGaleriDropdown" class="hidden md:hidden mt-2 p-3 bg-white/95 backdrop-blur-xl border border-slate-200 rounded-2xl shadow-xl space-y-1">
                <a href="/descan#beranda" class="block px-4 py-2.5 rounded-xl text-slate-800 hover:text-[#1A75BB] hover:bg-[#EFF6FF] font-semibold text-xs transition">Beranda</a>
                <a href="/descan#desa" class="block px-4 py-2.5 rounded-xl text-slate-800 hover:text-[#1A75BB] hover:bg-[#EFF6FF] font-semibold text-xs transition">Desa Binaan</a>
                <a href="/descan/galeri" class="block px-4 py-2.5 rounded-xl text-[#1A75BB] bg-[#EFF6FF] font-bold text-xs transition">Galeri</a>
                <a href="/descan#data" class="block px-4 py-2.5 rounded-xl text-slate-800 hover:text-[#1A75BB] hover:bg-[#EFF6FF] font-semibold text-xs transition">Tentang</a>
                <div class="border-t border-slate-100 pt-1.5 mt-1 space-y-1.5">
                    <a href="/portal" class="block px-4 py-2.5 rounded-xl text-slate-700 hover:text-[#1A75BB] hover:bg-[#EFF6FF] font-semibold text-xs transition flex items-center justify-between">
                        <span>Portal Madani</span>
                        <i class="bi bi-arrow-left text-xs text-[#1A75BB]"></i>
                    </a>
                    <a href="/descan/login" class="w-full text-center block px-4 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold text-xs transition shadow-xs">Login</a>
                </div>
            </div>
        </div>
    </header>

    <main class="flex-1 w-full max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 pt-24 sm:pt-28 pb-20 flex flex-col justify-center">

        <!-- Symmetrical Arched Masonry Gallery + Centered Arch Title -->
        <section class="relative w-full">
            <div id="galeriCollageGrid" class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-3 sm:gap-3.5 items-start">
                <!-- Populated by renderGaleriCollage() -->
            </div>

            <!-- Centered Title Block tucked neatly inside the middle arch -->
            <div class="relative z-20 text-center max-w-xl mx-auto mt-8 lg:-mt-32 px-4 pointer-events-auto">
                <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full bg-white text-slate-700 text-[11px] font-bold border border-slate-200/90 shadow-xs">
                    Galeri Pembinaan
                </span>
                <h1 class="text-2xl sm:text-3xl lg:text-[34px] font-black text-slate-900 tracking-tight leading-snug mt-3.5">
                    Dokumentasi Kegiatan Desa Cantik
                    <span class="block text-slate-400 font-extrabold">BPS Kabupaten Kolaka Utara</span>
                </h1>
            </div>
        </section>

        <!-- Additional Photos Grid (automatically shown if Admin adds > 14 photos) -->
        <section id="galeriExtraSection" class="hidden mt-14 pt-10 border-t border-slate-100">
            <div id="galeriExtraGrid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4"></div>
        </section>

    </main>

    <!-- Footer -->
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

    <!-- Lightbox & Detail Modal -->
    <div id="galeriReaderModal" class="fixed inset-0 z-[100] hidden items-center justify-center p-4 sm:p-6 bg-slate-950/65 backdrop-blur-sm" onclick="if (event.target === this) closeGaleriModal()">
        <div class="relative w-full max-w-2xl bg-white rounded-3xl border border-slate-200 shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
            <button type="button" onclick="closeGaleriModal()" class="absolute top-4 right-4 z-20 w-9 h-9 rounded-full bg-white/90 hover:bg-[#1A75BB] text-slate-700 hover:text-white shadow-md flex items-center justify-center transition cursor-pointer" aria-label="Tutup Galeri">
                <i class="bi bi-x-lg text-sm"></i>
            </button>

            <div class="w-full aspect-[16/9] bg-slate-100 shrink-0 overflow-hidden">
                <img id="modalGaleriImg" src="" alt="" class="w-full h-full object-cover">
            </div>

            <div class="p-6 sm:p-8 overflow-y-auto space-y-4">
                <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                    <span id="modalGaleriBadge" class="px-2.5 py-1 rounded-full bg-[#EFF6FF] text-[#1A75BB] border border-[#BFDBFE]"></span>
                    <span id="modalGaleriDesa" class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700"></span>
                    <span id="modalGaleriDate" class="text-slate-400 font-semibold ml-auto"></span>
                </div>
                <h2 id="modalGaleriTitle" class="text-xl sm:text-2xl font-black text-slate-900 leading-snug"></h2>
                <p id="modalGaleriDesc" class="text-sm text-slate-600 leading-relaxed whitespace-pre-line"></p>
            </div>
        </div>
    </div>

    <script>
        const GALERI_ITEMS = @json($items);

        function toggleMobileGaleriNav() {
            const dropdown = document.getElementById('mobileGaleriDropdown');
            const icon = document.getElementById('mobileGaleriNavIcon');
            if (!dropdown) return;
            const isHidden = dropdown.classList.contains('hidden');
            dropdown.classList.toggle('hidden', !isHidden);
            if (icon) {
                icon.classList.toggle('bi-list', !isHidden);
                icon.classList.toggle('bi-x-lg', isHidden);
            }
        }

        function formatGaleriDate(raw) {
            if (!raw) return 'Program DESCAN 2025/2026';
            const d = new Date(raw);
            if (isNaN(d.getTime())) return String(raw);
            return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
        }

        function createPhotoCard(item, heightClass) {
            return `
                <button type="button" onclick="openGaleriModal('${item.id}')" class="group relative w-full ${heightClass} rounded-2xl overflow-hidden bg-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 cursor-pointer block text-left">
                    <img src="${item.img}" alt="${item.title}" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" onerror="this.onerror=null; this.src='/images/desa-cantik-hero.jpg';">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-slate-950/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-3">
                        <div class="text-white">
                            <span class="text-[9.5px] font-bold uppercase tracking-wider text-sky-200 block">${item.desa}</span>
                            <span class="text-xs font-extrabold leading-tight line-clamp-2">${item.title}</span>
                        </div>
                    </div>
                </button>
            `;
        }

        function renderGaleriCollage() {
            const container = document.getElementById('galeriCollageGrid');
            const extraSection = document.getElementById('galeriExtraSection');
            const extraGrid = document.getElementById('galeriExtraGrid');
            const pool = Array.isArray(GALERI_ITEMS) ? GALERI_ITEMS : [];
            if (!pool.length) {
                container.innerHTML = '';
                if (extraSection) extraSection.classList.add('hidden');
                return;
            }

            let cursor = 0;
            const nextItem = () => pool[(cursor++) % pool.length];

            // Symmetrical 8-column arched masonry layout matching reference (14 fixed proportional slots)
            const columns = [
                { wrap: 'flex flex-col gap-3 sm:gap-3.5 lg:mt-16', heights: ['h-40 sm:h-44', 'h-40 sm:h-44'] },
                { wrap: 'flex flex-col gap-3 sm:gap-3.5 lg:mt-6', heights: ['h-28 sm:h-32', 'h-28 sm:h-32', 'h-28 sm:h-32'] },
                { wrap: 'flex flex-col gap-3 sm:gap-3.5 lg:mt-14', heights: ['h-60 sm:h-72'] },
                { wrap: 'flex flex-col gap-3 sm:gap-3.5 lg:mt-0', heights: ['h-52 sm:h-64'] },
                { wrap: 'flex flex-col gap-3 sm:gap-3.5 lg:mt-0', heights: ['h-52 sm:h-64'] },
                { wrap: 'flex flex-col gap-3 sm:gap-3.5 lg:mt-14', heights: ['h-60 sm:h-72'] },
                { wrap: 'flex flex-col gap-3 sm:gap-3.5 lg:mt-6', heights: ['h-28 sm:h-32', 'h-28 sm:h-32', 'h-28 sm:h-32'] },
                { wrap: 'flex flex-col gap-3 sm:gap-3.5 lg:mt-16', heights: ['h-40 sm:h-44', 'h-40 sm:h-44'] }
            ];

            container.innerHTML = columns.map(col => `
                <div class="${col.wrap}">
                    ${col.heights.map(h => createPhotoCard(nextItem(), h)).join('')}
                </div>
            `).join('');

            // Automatically render any additional photos beyond 14 in a clean balanced grid
            if (extraSection && extraGrid) {
                if (pool.length > 14) {
                    const extras = pool.slice(14);
                    extraGrid.innerHTML = extras.map(item => createPhotoCard(item, 'aspect-[4/3]')).join('');
                    extraSection.classList.remove('hidden');
                } else {
                    extraGrid.innerHTML = '';
                    extraSection.classList.add('hidden');
                }
            }
        }

        function openGaleriModal(id) {
            const item = GALERI_ITEMS.find(x => String(x.id) === String(id));
            const modal = document.getElementById('galeriReaderModal');
            if (!item || !modal) return;

            document.getElementById('modalGaleriImg').src = item.img;
            document.getElementById('modalGaleriImg').alt = item.title;
            document.getElementById('modalGaleriBadge').textContent = item.badge;
            document.getElementById('modalGaleriDesa').textContent = item.desa;
            document.getElementById('modalGaleriDate').textContent = formatGaleriDate(item.updated_at);
            document.getElementById('modalGaleriTitle').textContent = item.title;
            document.getElementById('modalGaleriDesc').textContent = item.desc || 'Dokumentasi resmi kegiatan pembinaan Desa Cinta Statistik (DESCAN) BPS Kabupaten Kolaka Utara.';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function closeGaleriModal() {
            const modal = document.getElementById('galeriReaderModal');
            if (!modal) return;
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeGaleriModal();
        });

        document.addEventListener('DOMContentLoaded', renderGaleriCollage);
    </script>
</body>
</html>
