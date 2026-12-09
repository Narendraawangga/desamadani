        <section id="masterTabContent-dashboard" class="space-y-6">
            <div class="bg-white rounded-3xl p-5 sm:p-6 border border-[#BFDBFE] shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#EFF6FF] text-[#1A75BB] font-extrabold text-[10px] uppercase tracking-wider mb-1">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>Monitoring Real-Time Database</span>
                    </div>
                    <h2 class="text-lg sm:text-xl font-black text-slate-900 tracking-tight">
                        {{ $isVillageOperator ? ('Dashboard Monitoring ' . $activeDesaInfo['nama']) : 'Dashboard Monitoring Pembinaan Desa Cantik' }}
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        {{ $isVillageOperator
                            ? 'Pantau capaian microlearning (Pretest, Video, Materi) serta kelengkapan data publik desa Anda secara langsung.'
                            : 'Pantau progres microlearning admin desa, kelengkapan data 6 desa binaan, agen statistik, dan akun operator secara terpusat.' }}
                    </p>
                </div>
            </div>

            <!-- 4 KPI Cards Monitoring -->
            @if(!$isVillageOperator)
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Desa Binaan Aktif</span>
                        <span class="w-8 h-8 rounded-xl bg-[#EFF6FF] text-[#1A75BB] flex items-center justify-center"><i class="bi bi-houses-fill"></i></span>
                    </div>
                    <div class="text-2xl font-black text-slate-900 font-mono">{{ $totDesa }} Desa</div>
                    <div class="text-[11px] text-slate-500">Kec. Kodeoha &amp; Tiwu • {{ number_format($totPop, 0, ',', '.') }} Jiwa</div>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Tuntas Microlearning</span>
                        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center"><i class="bi bi-mortarboard-fill"></i></span>
                    </div>
                    <div class="text-2xl font-black text-emerald-700 font-mono"><span id="monKpiMikroDone">0</span> / {{ $totDesa }} Desa</div>
                    <div id="monKpiMikroHint" class="text-[11px] text-slate-500">Menghitung progres database...</div>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Agen Statistik Resmi</span>
                        <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center"><i class="bi bi-award-fill"></i></span>
                    </div>
                    <div class="text-2xl font-black text-slate-900 font-mono">{{ $totAgen }} Agen</div>
                    <div class="text-[11px] text-slate-500">4 Agen per desa • {{ $totIKM }} IKM terdata</div>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Akun Operator Desa</span>
                        <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center"><i class="bi bi-people-fill"></i></span>
                    </div>
                    <div class="text-2xl font-black text-slate-900 font-mono"><span id="monKpiUserCount">0</span> Akun</div>
                    <div class="text-[11px] text-slate-500">Terdaftar di database pengguna desa</div>
                </div>
            </div>

            <!-- Monitoring Progres Microlearning 6 Desa -->
            <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3.5">
                    <div>
                        <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                            <i class="bi bi-bar-chart-line-fill text-[#1A75BB]"></i>
                            <span>Monitoring Progres Microlearning Admin Desa (Database Live)</span>
                        </h3>
                        <p class="text-xs text-slate-500">Rekap nilai Pretest, status menonton Video Materi, dan penyelesaian Materi oleh operator masing-masing desa.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <button type="button" onclick="switchDescanMasterTab('lke')" class="px-3.5 py-2 rounded-xl bg-[#005596] hover:bg-[#003366] text-white font-bold text-xs cursor-pointer inline-flex items-center gap-1.5">
                            <i class="bi bi-clipboard2-check-fill"></i><span>Baca / Edit LKE Desa</span>
                        </button>
                        <button type="button" onclick="switchDescanMasterTab('mikrolearning'); if(typeof switchBpsMikroSubTab === 'function') switchBpsMikroSubTab('rekap');" class="px-3.5 py-2 rounded-xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-[#1A75BB] font-bold text-xs cursor-pointer">
                            Kelola Microlearning &rarr;
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-[#BFDBFE]">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F1F6FA] text-slate-700 font-extrabold uppercase text-[10px] tracking-wider">
                            <tr>
                                <th class="p-3">Desa Binaan</th>
                                <th class="p-3 text-center">Tahap 1: Pretest</th>
                                <th class="p-3 text-center">Tahap 2: Video</th>
                                <th class="p-3 text-center">Tahap 3: Materi</th>
                                <th class="p-3">Progres</th>
                                <th class="p-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody id="monMikroProgressBody" class="divide-y divide-slate-100 bg-white">
                            <tr><td colspan="6" class="p-5 text-center text-slate-400">Memuat data progres microlearning...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Monitoring Wilayah 6 Desa Binaan & Quick Action -->
            <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3.5">
                    <div>
                        <h3 class="text-base font-black text-slate-900 flex items-center gap-2">
                            <i class="bi bi-buildings-fill text-[#1A75BB]"></i>
                            <span>Monitoring Data Wilayah &amp; Akses Cepat 6 Desa Binaan</span>
                        </h3>
                        <p class="text-xs text-slate-500">Pilih desa untuk langsung membuka editor konten publik atau memantau portal desa.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="switchDescanMasterTab('desa')" class="px-3.5 py-2 rounded-xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-slate-700 font-bold text-xs cursor-pointer">
                            Kartu Supervisi 6 Desa
                        </button>
                        <button type="button" onclick="switchDescanMasterTab('users')" class="px-3.5 py-2 rounded-xl bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-slate-700 font-bold text-xs cursor-pointer">
                            Kelola Pengguna Desa
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto rounded-2xl border border-[#BFDBFE]">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F1F6FA] text-slate-700 font-extrabold uppercase text-[10px] tracking-wider">
                            <tr>
                                <th class="p-3">Desa / Kelurahan</th>
                                <th class="p-3">Kecamatan</th>
                                <th class="p-3 text-right">Penduduk / KK</th>
                                <th class="p-3 text-right">IKM</th>
                                <th class="p-3 text-center">Agen</th>
                                <th class="p-3 text-right">Aksi Monitoring</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @foreach($desaList as $d)
                            <tr class="hover:bg-[#F0F7FF]">
                                <td class="p-3 font-bold text-slate-900">{{ $d['nama'] }}</td>
                                <td class="p-3 text-slate-600">{{ $d['kecamatan'] }}</td>
                                <td class="p-3 text-right font-mono">{{ number_format($d['penduduk'], 0, ',', '.') }} / {{ $d['kk'] }} KK</td>
                                <td class="p-3 text-right font-mono font-bold text-amber-700">{{ $d['imk'] }} Unit</td>
                                <td class="p-3 text-center"><span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1A75BB] font-bold">{{ $d['agenCount'] }} Agen</span></td>
                                <td class="p-3 text-right space-x-1 whitespace-nowrap">
                                    <button type="button" onclick="openDesaEditorFromMonitor('{{ $d['slug'] }}', 'profile')" class="px-2.5 py-1 rounded-lg bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-[#1A75BB] font-bold cursor-pointer">Profile</button>
                                    <button type="button" onclick="openDesaEditorFromMonitor('{{ $d['slug'] }}', 'galeri')" class="px-2.5 py-1 rounded-lg bg-[#F1F6FA] hover:bg-[#EFF6FF] border border-[#BFDBFE] text-[#1A75BB] font-bold cursor-pointer">Galeri</button>
                                    <a href="/descan/menu?desa={{ $d['slug'] }}" target="_blank" class="inline-block px-2.5 py-1 rounded-lg bg-[#1A75BB] hover:bg-[#125488] text-white font-bold">Portal Publik</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @else
            <!-- DASHBOARD MONITORING KHUSUS ADMIN DESA -->
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Wilayah Aktif</span>
                        <span class="w-8 h-8 rounded-xl bg-[#EFF6FF] text-[#1A75BB] flex items-center justify-center"><i class="bi bi-geo-alt-fill"></i></span>
                    </div>
                    <div class="text-xl font-black text-slate-900">{{ $activeDesaInfo['nama'] }}</div>
                    <div class="text-[11px] text-slate-500">Kec. {{ $activeDesaInfo['kecamatan'] }} • {{ $activeDesaInfo['tahapan'] }}</div>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Populasi &amp; IKM</span>
                        <span class="w-8 h-8 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center"><i class="bi bi-people-fill"></i></span>
                    </div>
                    <div class="text-xl font-black text-slate-900 font-mono">{{ number_format($activeDesaInfo['penduduk'], 0, ',', '.') }} Jiwa</div>
                    <div class="text-[11px] text-slate-500">{{ $activeDesaInfo['kk'] }} KK • {{ $activeDesaInfo['imk'] }} Unit IKM</div>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Progres Microlearning</span>
                        <span class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center"><i class="bi bi-mortarboard-fill"></i></span>
                    </div>
                    <div id="monDesaMikroStage" class="text-xl font-black text-emerald-700 font-mono">0 / 3 Tahap</div>
                    <div id="monDesaPretestScore" class="text-[11px] text-slate-500">Skor Pretest: Belum dikerjakan</div>
                </div>

                <div class="bg-white rounded-2xl p-5 border border-[#BFDBFE] shadow-2xs space-y-1.5">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Konten Publik Desa</span>
                        <span class="w-8 h-8 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center"><i class="bi bi-folder-check"></i></span>
                    </div>
                    <div id="monDesaContentStats" class="text-xl font-black text-slate-900 font-mono">Memuat...</div>
                    <div class="text-[11px] text-slate-500">Berita galeri &amp; dokumen output aktif</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-base font-black text-slate-900">Monitoring Alur Microlearning Desa</h3>
                        <button type="button" onclick="switchDescanMasterTab('mikrolearning')" class="px-3.5 py-1.5 rounded-xl bg-[#1A75BB] text-white font-bold text-xs cursor-pointer">
                            Buka Microlearning &rarr;
                        </button>
                    </div>
                    <div id="monDesaLearningStepsList" class="space-y-3 text-xs">
                        <div class="p-3.5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] text-slate-500">Memuat progres belajar desa...</div>
                    </div>
                </div>

                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                        <h3 class="text-base font-black text-slate-900">Monitoring LKE &amp; Microlearning Agent Desa</h3>
                        <span id="monDesaLkeStatusBadge" class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
                            Belum Diisi
                        </span>
                    </div>
                    <div class="space-y-3 text-xs">
                        <!-- Ringkasan Skor LKE -->
                        <div class="p-4 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <div class="font-black text-slate-900 flex items-center gap-1.5">
                                    <i class="bi bi-clipboard2-check-fill text-[#005596]"></i>
                                    <span>Lembar Kerja Evaluasi (LKE)</span>
                                </div>
                                <span id="monDesaLkeTotalText" class="font-black text-[#005596] font-mono">0 / 80 (0%)</span>
                            </div>
                            <div class="w-full h-2 rounded-full bg-white border border-slate-200 overflow-hidden">
                                <div id="monDesaLkeProgressBar" class="h-full bg-[#005596] transition-all duration-300" style="width: 0%"></div>
                            </div>
                            <div class="grid grid-cols-2 gap-2 pt-1 text-[11px]">
                                <div class="p-2.5 rounded-xl bg-white border border-slate-200 flex items-center justify-between">
                                    <span class="text-slate-500 font-semibold">Mandiri Desa (Blok III)</span>
                                    <strong id="monDesaLkeBlok3" class="text-slate-900 font-mono">0 / 55</strong>
                                </div>
                                <div class="p-2.5 rounded-xl bg-white border border-slate-200 flex items-center justify-between">
                                    <span class="text-slate-500 font-semibold">Pembinaan BPS (Blok IV)</span>
                                    <strong id="monDesaLkeBlok4" class="text-slate-900 font-mono">0 / 25</strong>
                                </div>
                            </div>
                        </div>

                        <!-- Ringkasan Microlearning -->
                        <div class="p-4 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-2">
                            <div class="flex items-center justify-between gap-2">
                                <div class="font-black text-slate-900 flex items-center gap-1.5">
                                    <i class="bi bi-mortarboard-fill text-[#1A75BB]"></i>
                                    <span>Capaian Microlearning Agent</span>
                                </div>
                                <span id="monDesaMikroPctText" class="font-black text-emerald-700 font-mono">0 / 3 Tahap</span>
                            </div>
                            <div id="monDesaMikroSummaryText" class="text-[11px] text-slate-600">
                                Memantau progres Pretest, Video Materi, dan Buku Pedoman oleh Agent Desa.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </section>

        <!-- ===================================================================== -->
        <!-- TAB 1: SUPERVISI 6 DESA BINAAN (BENTO GRID 6 DESA DENGAN ONE-CLICK LOGIN) -->
        <!-- ===================================================================== -->
