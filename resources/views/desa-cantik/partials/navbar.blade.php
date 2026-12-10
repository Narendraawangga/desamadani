    <div id="desaTopHeaderWrapper" class="w-full text-white transition-all duration-300 px-3 sm:px-6 pt-3">
        <header id="unifiedDescanHeader" class="max-w-7xl mx-auto rounded-2xl bg-[#132a1e]/95 backdrop-blur-md border border-emerald-900/50 shadow-lg">
            <div class="px-4 sm:px-6 h-16 sm:h-[70px] flex items-center justify-between gap-3">

                <!-- Logo Daerah, Descan & BPS -->
                <a href="/descan" onclick="exitToDescanDashboard(event)" class="flex items-center gap-3 group shrink-0">
                    <div class="h-10 px-2.5 rounded-xl bg-white/95 border border-white/80 flex items-center justify-center gap-2 shadow-xs">
                        <img src="/images/logo_kolaka_utara.png" alt="Logo Kolaka Utara" class="h-7 w-auto object-contain">
                        <img src="/images/logo-descan.png" alt="Logo Descan" class="h-7 w-auto object-contain">
                        <img src="/images/logo_bps.png" alt="Logo BPS" class="h-7 w-auto object-contain">
                    </div>
                    <div class="leading-tight hidden sm:block">
                        <span class="block font-sans text-sm sm:text-base font-extrabold tracking-tight text-white group-hover:text-amber-300 transition" id="profilNavDesaBrand">{{ $initialDesaTitle ?? 'DESA KAMISI' }}</span>
                        <span class="block text-[10px] font-medium text-emerald-200/90 tracking-wider uppercase">Desa Cantik • Kolaka Utara</span>
                    </div>
                </a>

                <!-- Center 3 Main Nav Menus: Profile Desa, Galeri & Produk (Hover Dropdown: Publikasi, Tabel, Infografis) -->
                <nav class="flex items-center gap-1.5 sm:gap-2.5 text-xs sm:text-sm font-bold text-white">
                    <button type="button" onclick="switchNavMenu('dashboard')" data-header-menu="dashboard" class="header-menu-pill px-3 sm:px-4 py-1.5 rounded-full bg-white/15 border border-white/25 text-amber-300 shadow-2xs transition cursor-pointer whitespace-nowrap">
                        Profile Desa
                    </button>
                    <button type="button" onclick="switchNavMenu('galeri')" data-header-menu="galeri" class="header-menu-pill px-3 sm:px-4 py-1.5 rounded-full text-white/90 hover:text-amber-300 hover:bg-white/10 transition cursor-pointer whitespace-nowrap">
                        Galeri
                    </button>
                    <div class="relative group" onmouseenter="openProdukHeaderDropdown(true)" onmouseleave="openProdukHeaderDropdown(false)">
                        <button type="button" onclick="toggleProdukHeaderDropdown(event)" data-header-menu="output" class="header-menu-pill px-3 sm:px-4 py-1.5 rounded-full text-white/90 hover:text-amber-300 hover:bg-white/10 transition cursor-pointer whitespace-nowrap inline-flex items-center gap-1.5">
                            <span>Produk</span>
                            <i class="bi bi-chevron-down text-[10px] opacity-80"></i>
                        </button>
                        <div id="produkHeaderDropdown" class="hidden group-hover:block absolute left-0 top-full pt-2 z-[70] min-w-[215px]">
                            <div class="rounded-2xl bg-[#0b1f16]/95 backdrop-blur-md border border-white/20 shadow-2xl p-2 space-y-1 text-left">
                                <button type="button" onclick="switchNavMenu('produk', 'publikasi'); openProdukHeaderDropdown(false);" class="w-full text-left px-3.5 py-2.5 rounded-xl text-xs font-bold text-white/90 hover:bg-white/15 hover:text-amber-300 transition flex items-center gap-2.5 cursor-pointer">
                                    <i class="bi bi-journal-bookmark-fill text-emerald-300"></i>
                                    <div>
                                        <div class="leading-tight">Publikasi</div>
                                        <div class="text-[10px] font-normal text-emerald-100/70">Monografi &amp; Laporan</div>
                                    </div>
                                </button>
                                <button type="button" onclick="switchNavMenu('produk', 'tabel'); openProdukHeaderDropdown(false);" class="w-full text-left px-3.5 py-2.5 rounded-xl text-xs font-bold text-white/90 hover:bg-white/15 hover:text-amber-300 transition flex items-center gap-2.5 cursor-pointer">
                                    <i class="bi bi-table text-emerald-300"></i>
                                    <div>
                                        <div class="leading-tight">Tabel</div>
                                        <div class="text-[10px] font-normal text-emerald-100/70">Data Per Dusun Desa</div>
                                    </div>
                                </button>
                                <button type="button" onclick="switchNavMenu('produk', 'infografis'); openProdukHeaderDropdown(false);" class="w-full text-left px-3.5 py-2.5 rounded-xl text-xs font-bold text-white/90 hover:bg-white/15 hover:text-amber-300 transition flex items-center gap-2.5 cursor-pointer">
                                    <i class="bi bi-file-earmark-richtext-fill text-amber-300"></i>
                                    <div>
                                        <div class="leading-tight">Infografis</div>
                                        <div class="text-[10px] font-normal text-emerald-100/70">Leaflet &amp; Visual Data</div>
                                    </div>
                                </button>
                            </div>
                        </div>
                    </div>
                </nav>

            </div>
        </header>
    </div>
