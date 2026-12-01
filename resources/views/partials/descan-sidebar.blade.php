<!-- ===== FLOATING PILL DOCK SIDEBAR (DESAIN WEB GALERI HIJAU PEGUNUNGAN) ===== -->
<div id="dcBackdrop" onclick="toggleDcSidebar()" class="hidden fixed inset-0 bg-black/40 backdrop-blur-2xs z-40 lg:hidden"></div>

<aside id="dcSidebar" class="fixed left-3 sm:left-4 top-4 bottom-4 z-50 w-[72px] bg-white/95 backdrop-blur-xl rounded-[36px] border border-slate-200/90 shadow-[0_10px_35px_rgba(0,0,0,0.06)] flex flex-col items-center justify-between py-4 transition-transform duration-300">
    
    <!-- TOP: Active Home / Beranda Squircle Button -->
    <div class="flex flex-col items-center gap-2">
        <button type="button" onclick="switchNavMenu('dashboard')" id="nav-dashboard" 
            class="nav-tab active w-12 h-12 rounded-2xl bg-[#1b4332] text-white flex items-center justify-center text-lg shadow-md hover:bg-[#163a2c] transition-all cursor-pointer group relative" 
            title="Beranda Desa">
            <i class="bi bi-house-door-fill text-lg"></i>
            <!-- Floating Tooltip -->
            <span class="pointer-events-none absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-[11px] font-bold rounded-lg opacity-0 group-hover:opacity-100 transition whitespace-nowrap z-50 shadow-lg">
                Beranda Desa
            </span>
        </button>
    </div>

    <!-- MIDDLE: Stack of Sleek Modern Outline & Filled Icons -->
    <div class="flex flex-col items-center gap-2.5 my-auto">
        <!-- 1. Profil & Monografi Desa -->
        <button type="button" onclick="switchNavMenu('tentang')" id="nav-tentang" 
            class="nav-tab w-11 h-11 rounded-2xl text-slate-500 hover:text-[#1b4332] hover:bg-[#E8F5E9] flex items-center justify-center text-lg transition-all cursor-pointer group relative" 
            title="Profil &amp; Monografi Desa">
            <i class="bi bi-compass"></i>
            <span class="pointer-events-none absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-[11px] font-bold rounded-lg opacity-0 group-hover:opacity-100 transition whitespace-nowrap z-50 shadow-lg">
                Profil Desa
            </span>
        </button>

        <!-- 2. Galeri Foto Desa -->
        <button type="button" onclick="switchNavMenu('galeri')" id="nav-galeri" 
            class="nav-tab w-11 h-11 rounded-2xl text-slate-500 hover:text-[#1b4332] hover:bg-[#E8F5E9] flex items-center justify-center text-lg transition-all cursor-pointer group relative" 
            title="Galeri Foto Desa">
            <i class="bi bi-images"></i>
            <span class="pointer-events-none absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-[11px] font-bold rounded-lg opacity-0 group-hover:opacity-100 transition whitespace-nowrap z-50 shadow-lg">
                Galeri Foto
            </span>
        </button>

        <!-- 3. Data & PODES / Statistik -->
        <button type="button" onclick="switchNavMenu('podes')" id="nav-podes" 
            class="nav-tab w-11 h-11 rounded-2xl text-slate-500 hover:text-[#1b4332] hover:bg-[#E8F5E9] flex items-center justify-center text-lg transition-all cursor-pointer group relative" 
            title="Data PODES &amp; Statistik Sektoral">
            <i class="bi bi-bar-chart-line"></i>
            <span class="pointer-events-none absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-[11px] font-bold rounded-lg opacity-0 group-hover:opacity-100 transition whitespace-nowrap z-50 shadow-lg">
                Data &amp; PODES
            </span>
        </button>

        <!-- 4. Output & Dokumen Desa -->
        <button type="button" onclick="switchNavMenu('output')" id="nav-output" 
            class="nav-tab w-11 h-11 rounded-2xl text-slate-500 hover:text-[#1b4332] hover:bg-[#E8F5E9] flex items-center justify-center text-lg transition-all cursor-pointer group relative" 
            title="Output &amp; Dokumen Desa">
            <i class="bi bi-file-earmark-text"></i>
            <span class="pointer-events-none absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-[11px] font-bold rounded-lg opacity-0 group-hover:opacity-100 transition whitespace-nowrap z-50 shadow-lg">
                Output Desa
            </span>
        </button>

        <!-- 5. Lembar LKE & Evaluasi -->
        <button type="button" onclick="switchNavMenu('lke')" id="nav-lke" 
            class="nav-tab w-11 h-11 rounded-2xl text-slate-500 hover:text-[#1b4332] hover:bg-[#E8F5E9] flex items-center justify-center text-lg transition-all cursor-pointer group relative" 
            title="Lembar Evaluasi LKE">
            <i class="bi bi-clipboard2-check"></i>
            <span class="pointer-events-none absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-[11px] font-bold rounded-lg opacity-0 group-hover:opacity-100 transition whitespace-nowrap z-50 shadow-lg">
                Lembar LKE
            </span>
        </button>

        <!-- 6. Video Mikrolearning -->
        <button type="button" onclick="switchNavMenu('video')" id="nav-video" 
            class="nav-tab w-11 h-11 rounded-2xl text-slate-500 hover:text-[#1b4332] hover:bg-[#E8F5E9] flex items-center justify-center text-lg transition-all cursor-pointer group relative" 
            title="Video Mikrolearning &amp; Edukasi">
            <i class="bi bi-play-circle"></i>
            <span class="pointer-events-none absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-[11px] font-bold rounded-lg opacity-0 group-hover:opacity-100 transition whitespace-nowrap z-50 shadow-lg">
                Video Edukasi
            </span>
        </button>

        <!-- 7. Pengaturan & Ganti Desa -->
        <button type="button" onclick="openModalDesaPicker()" id="nav-settings" 
            class="nav-tab w-11 h-11 rounded-2xl text-slate-500 hover:text-[#1b4332] hover:bg-[#E8F5E9] flex items-center justify-center text-lg transition-all cursor-pointer group relative" 
            title="Ganti Desa &amp; Pengaturan">
            <i class="bi bi-gear"></i>
            <span class="pointer-events-none absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-[11px] font-bold rounded-lg opacity-0 group-hover:opacity-100 transition whitespace-nowrap z-50 shadow-lg">
                Pilih Desa
            </span>
        </button>
    </div>

    <!-- BOTTOM: Divider & Circular User/Village Avatar Badge (Image 2 style) -->
    <div class="flex flex-col items-center gap-2 pt-2 border-t border-slate-200/80 w-full px-2">
        <div class="relative group cursor-pointer" onclick="openModalDesaPicker()" title="Status Desa Binaan: Aktif">
            <div id="dockAvatarBadge" class="w-10 h-10 rounded-full bg-[#1b4332] text-white flex items-center justify-center text-xs font-black ring-2 ring-emerald-100 shadow-sm transition hover:scale-105">
                RP
            </div>
            <span class="absolute bottom-0 right-0 w-3 h-3 rounded-full bg-emerald-500 ring-2 ring-white"></span>
            <span class="pointer-events-none absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-[11px] font-bold rounded-lg opacity-0 group-hover:opacity-100 transition whitespace-nowrap z-50 shadow-lg">
                Desa Binaan Aktif
            </span>
        </div>

        <a href="/descan" onclick="exitToDescanDashboard(event)" 
            class="w-9 h-9 rounded-xl text-slate-400 hover:text-[#1b4332] hover:bg-[#E8F5E9] flex items-center justify-center text-sm transition-all group relative cursor-pointer" 
            title="Kembali ke Beranda 6 Desa">
            <i class="bi bi-grid-3x3-gap"></i>
            <span class="pointer-events-none absolute left-full ml-3 px-2.5 py-1 bg-slate-900 text-white text-[11px] font-bold rounded-lg opacity-0 group-hover:opacity-100 transition whitespace-nowrap z-50 shadow-lg">
                Kembali ke 6 Desa
            </span>
        </a>
    </div>

</aside>
