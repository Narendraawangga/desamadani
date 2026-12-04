<!-- ===== SLIDE-OVER NAVIGATION DRAWER (OPENED BY HEADER MENU BUTTON) ===== -->
<div id="dcBackdrop" onclick="toggleDcSidebar()" class="hidden fixed inset-0 bg-slate-950/35 backdrop-blur-xs z-50 transition-opacity"></div>

<aside id="dcSidebar" class="fixed right-0 top-0 bottom-0 z-[60] w-72 sm:w-80 bg-white border-l border-slate-200/80 shadow-2xl flex flex-col justify-between p-6 transition-transform duration-300 translate-x-full">
    <!-- Top Drawer Header -->
    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
        <div class="flex items-center gap-1.5 font-serif text-xl font-bold tracking-tight text-slate-950">
            <span>Descan</span><sup class="text-[10px] text-emerald-700 font-sans">&#10022;</sup>
        </div>
        <button type="button" onclick="toggleDcSidebar()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-700 flex items-center justify-center transition cursor-pointer" title="Tutup Menu">
            <i class="bi bi-x-lg text-xs"></i>
        </button>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 overflow-y-auto py-5 space-y-1.5">
        <div class="text-[10px] font-bold uppercase tracking-widest text-slate-400 px-3 pb-1">Menu Utama</div>

        <button type="button" onclick="switchNavMenu('dashboard'); toggleDcSidebar();" id="nav-dashboard"
            class="nav-tab active w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer text-left">
            <i class="bi bi-compass text-sm"></i>
            <span class="flex-1">Profile Desa</span>
            <span class="text-[10px] font-semibold opacity-70">Fokus</span>
        </button>

        <button type="button" onclick="switchNavMenu('berita'); toggleDcSidebar();" id="nav-galeri"
            class="nav-tab w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all cursor-pointer text-left">
            <i class="bi bi-newspaper text-sm"></i>
            <span class="flex-1">Berita</span>
        </button>

        <button type="button" onclick="switchNavMenu('podes'); toggleDcSidebar();" id="nav-podes"
            class="nav-tab w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all cursor-pointer text-left">
            <i class="bi bi-bar-chart-line text-sm"></i>
            <span class="flex-1">Data &amp; PODES</span>
        </button>

        <button type="button" onclick="switchNavMenu('produk', 'publikasi'); toggleDcSidebar();" id="nav-output"
            class="nav-tab w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all cursor-pointer text-left">
            <i class="bi bi-file-earmark-text text-sm"></i>
            <span class="flex-1">Produk</span>
        </button>
        <div class="pl-8 pr-2 space-y-1">
            <button type="button" onclick="switchNavMenu('produk', 'publikasi'); toggleDcSidebar();" class="w-full text-left px-3 py-1.5 rounded-lg text-[11px] font-semibold text-slate-600 hover:bg-slate-100 hover:text-emerald-800 transition cursor-pointer flex items-center gap-2">
                <i class="bi bi-journal-bookmark text-xs"></i><span>Publikasi</span>
            </button>
            <button type="button" onclick="switchNavMenu('produk', 'tabel'); toggleDcSidebar();" class="w-full text-left px-3 py-1.5 rounded-lg text-[11px] font-semibold text-slate-600 hover:bg-slate-100 hover:text-emerald-800 transition cursor-pointer flex items-center gap-2">
                <i class="bi bi-table text-xs"></i><span>Tabel (Data Per Dusun)</span>
            </button>
            <button type="button" onclick="switchNavMenu('produk', 'infografis'); toggleDcSidebar();" class="w-full text-left px-3 py-1.5 rounded-lg text-[11px] font-semibold text-slate-600 hover:bg-slate-100 hover:text-emerald-800 transition cursor-pointer flex items-center gap-2">
                <i class="bi bi-file-earmark-richtext text-xs"></i><span>Infografis</span>
            </button>
        </div>

        <button type="button" onclick="switchNavMenu('lke'); toggleDcSidebar();" id="nav-lke"
            class="nav-tab w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all cursor-pointer text-left">
            <i class="bi bi-clipboard2-check text-sm"></i>
            <span class="flex-1">Lembar LKE</span>
        </button>

        <button type="button" onclick="switchNavMenu('video'); toggleDcSidebar();" id="nav-video"
            class="nav-tab w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all cursor-pointer text-left">
            <i class="bi bi-play-circle text-sm"></i>
            <span class="flex-1">Mikro Learning</span>
        </button>

        <button type="button" onclick="switchNavMenu('buku'); toggleDcSidebar();" id="nav-buku"
            class="nav-tab w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-xs font-semibold transition-all cursor-pointer text-left">
            <i class="bi bi-journal-bookmark text-sm"></i>
            <span class="flex-1">Pedoman Data</span>
        </button>
    </div>

    <!-- Bottom Actions -->
    <div class="pt-4 border-t border-slate-100 space-y-2">
        <button type="button" onclick="openModalDesaPicker(); toggleDcSidebar();"
            class="w-full py-2.5 px-4 rounded-xl bg-slate-950 hover:bg-slate-800 text-white text-xs font-bold flex items-center justify-center gap-2 transition cursor-pointer">
            <i class="bi bi-arrow-left-right"></i>
            <span>Pilih Desa Binaan</span>
        </button>
        <a href="/descan" onclick="exitToDescanDashboard(event)"
            class="w-full py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold flex items-center justify-center gap-2 transition cursor-pointer">
            <i class="bi bi-grid-3x3-gap"></i>
            <span>Kembali ke 6 Desa</span>
        </a>
    </div>
</aside>
