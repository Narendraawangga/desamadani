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
                        <span>{{ $isAgentDesaRole ? ('AGENT • ' . strtoupper($activeDesaInfo['nama'])) : ($isVillageOperator ? strtoupper($activeDesaInfo['nama']) : 'MASTER ADMIN BPS') }}</span>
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

            @if(!$isAgentDesaRole)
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
                        <div class="leading-tight">Galeri</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">Galeri &amp; dokumentasi desa</div>
                    </div>
                </div>
            </button>
            @endif

            @if(!$isVillageOperatorOnly)
            <button type="button" onclick="switchDescanMasterTab('mikrolearning')" id="masterTabBtn-mikrolearning" class="sidebar-nav-btn {{ $isAgentDesaRole ? 'active' : '' }}">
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
            @endif

            @if(!$isAgentDesaRole)
            <button type="button" onclick="switchDescanMasterTab('output')" id="masterTabBtn-output" class="sidebar-nav-btn">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-folder-check"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">Produk</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">Publikasi, Tabel &amp; Infografis</div>
                    </div>
                </div>
            </button>
            @endif

            @if(!$isVillageOperatorOnly)
            <button type="button" onclick="switchDescanMasterTab('lke')" id="masterTabBtn-lke" class="sidebar-nav-btn">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-clipboard2-check-fill"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">LKE Desa Cantik</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">Evaluasi Blok I – Blok V</div>
                    </div>
                </div>
            </button>
            @endif

            @if(!$isVillageOperator)
            <button type="button" onclick="switchDescanMasterTab('agent')" id="masterTabBtn-agent" class="sidebar-nav-btn">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="nav-ico"><i class="bi bi-person-badge-fill"></i></span>
                    <div class="truncate">
                        <div class="leading-tight">Manajemen Agent</div>
                        <div class="text-[10px] opacity-75 font-normal truncate">3 Agent per desa (18 akun)</div>
                    </div>
                </div>
            </button>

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
