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
