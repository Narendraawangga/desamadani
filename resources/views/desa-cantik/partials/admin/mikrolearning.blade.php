            <div id="masterTabContent-mikrolearning" class="hidden space-y-6">
                @if($isMasterBpsAdmin)
                @include('desa-cantik.partials.admin.mikrolearning-master')
                @elseif($isVillageOperator)
                @include('desa-cantik.partials.admin.mikrolearning-agent')
                @else
                <!-- NON-MASTER-ADMIN / GUEST: HANYA MASTER ADMIN BPS YANG DAPAT MEMBUAT & MENGEDIT MICROLEARNING -->
                <div class="bg-white rounded-3xl p-8 border border-[#BFDBFE] shadow-2xs text-center space-y-3">
                    <div class="w-12 h-12 rounded-2xl bg-[#EFF6FF] text-[#156EB6] mx-auto flex items-center justify-center text-xl border border-[#BFDBFE]">
                        <i class="bi bi-shield-lock-fill"></i>
                    </div>
                    <h3 class="text-base font-black text-slate-900">Akses Pembuatan &amp; Pengeditan Microlearning Terkunci</h3>
                    <p class="text-xs text-slate-500 max-w-lg mx-auto">
                        Menu pembuatan maupun pengeditan soal Pretest, Video Materi, dan Materi Pembelajaran hanya dapat diakses oleh role <strong>Master Admin BPS</strong>.
                    </p>
                    <div>
                        <a href="/descan/login" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold text-xs text-decoration-none">
                            <i class="bi bi-box-arrow-in-right"></i>
                            <span>Masuk sebagai Master Admin BPS</span>
                        </a>
                    </div>
                </div>
                @endif
            </div>

            <!-- =================================================================== -->
            <!-- EDITOR KONTEN HALAMAN PUBLIK: 4. PRODUK (PUBLIKASI, TABEL, INFOGRAFIS) -->
            <!-- =================================================================== -->
