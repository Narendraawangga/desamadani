            <!-- =================================================================
                 TAB 1: DASHBOARD MONITORING KELENGKAPAN DATA INPUT PODES
                 ================================================================= -->
            <div id="tabContentOverview">
                @php
                    $comp = $podesCompleteness ?? [
                        'total_modules' => 12,
                        'total_tables' => 0,
                        'filled_tables' => 0,
                        'complete_tables' => 0,
                        'total_cells' => 0,
                        'filled_cells' => 0,
                        'overall_pct' => 0.0,
                        'by_module' => [],
                        'incomplete_tables' => [],
                    ];
                @endphp

                <!-- Header Ringkas Solid (Tanpa Efek Glass / Gradien Gelap) -->
                <div class="bg-white border rounded-4 p-4 mb-4 shadow-2xs">
                    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 pb-3 mb-3 border-bottom">
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 10.5px;">
                                    Monitoring Input PODES
                                </span>
                                <span class="badge bg-light text-secondary border rounded-pill px-2.5 py-1 fw-semibold font-mono-num" id="overviewTahunBasisData" style="font-size: 10.5px;">
                                    {{ $podesPeriode ?? config('podes.periode_label', 'PODES 2024–2025') }}
                                </span>
                            </div>
                            <h4 class="fw-black text-dark mb-1">
                                Kelengkapan Data Survei: <span class="text-success font-mono-num" id="overviewHeroPct">{{ number_format($comp['overall_pct'], 1, ',', '.') }}%</span>
                            </h4>
                            <p class="text-muted small mb-0">
                                Progres pengisian pada <strong id="overviewHeroModCount">{{ $comp['total_modules'] }} modul</strong> (<span id="overviewHeroTableCount">{{ $comp['total_tables'] }}</span> tabel) melalui menu <strong>Input PODES</strong>.
                            </p>
                        </div>
                        <div class="flex-shrink-0">
                            <button type="button" onclick="switchAdminTab('podes')" class="btn btn-emerald rounded-pill px-4 py-2 fw-bold d-inline-flex align-items-center gap-2" style="font-size: 13px;">
                                <i class="bi bi-file-earmark-spreadsheet"></i>
                                <span>Lanjut Input PODES</span>
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between gap-3 mb-1.5 small">
                        <span class="text-muted fw-semibold">Progres Pengisian Sel Data</span>
                        <span class="font-mono-num text-dark fw-bold">
                            <span id="overviewHeroFilledCells">{{ number_format($comp['filled_cells'], 0, ',', '.') }}</span> / <span id="overviewHeroTotalCells">{{ number_format($comp['total_cells'], 0, ',', '.') }}</span> sel
                        </span>
                    </div>
                    <div class="w-100 rounded-pill overflow-hidden" style="height: 10px; background-color: #e2e8f0;">
                        <div id="overviewHeroProgressBar" class="h-100 rounded-pill" style="width: {{ min(100, $comp['overall_pct']) }}%; background-color: #059669;"></div>
                    </div>
                </div>

                <!-- 4 KPI Metric Cards: Kelengkapan Input PODES -->
                <div class="row g-3 mb-4">
                    <div class="col-6 col-xl-3">
                        <div class="bg-white border rounded-4 p-3.5 h-100 shadow-2xs">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Persentase Terisi</span>
                                <div class="rounded-3 bg-success-subtle text-success p-2">
                                    <i class="bi bi-pie-chart-fill fs-5"></i>
                                </div>
                            </div>
                            <h3 class="fw-black mb-1 text-success font-mono-num" id="overviewKpiPct">{{ number_format($comp['overall_pct'], 1, ',', '.') }}%</h3>
                            <small class="text-muted">Total kelengkapan seluruh modul</small>
                        </div>
                    </div>

                    <div class="col-6 col-xl-3">
                        <div class="bg-white border rounded-4 p-3.5 h-100 shadow-2xs">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Sel Data Terisi</span>
                                <div class="rounded-3 bg-primary-subtle text-primary p-2">
                                    <i class="bi bi-check2-square fs-5"></i>
                                </div>
                            </div>
                            <h3 class="fw-black mb-1 text-dark font-mono-num" id="overviewKpiFilledCells">{{ number_format($comp['filled_cells'], 0, ',', '.') }}</h3>
                            <small class="text-muted">Dari <strong id="overviewKpiTotalCells">{{ number_format($comp['total_cells'], 0, ',', '.') }}</strong> sel tersedia</small>
                        </div>
                    </div>

                    <div class="col-6 col-xl-3">
                        <div class="bg-white border rounded-4 p-3.5 h-100 shadow-2xs">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Tabel Sudah Terisi</span>
                                <div class="rounded-3 bg-info-subtle text-info p-2">
                                    <i class="bi bi-table fs-5"></i>
                                </div>
                            </div>
                            <h3 class="fw-black mb-1 text-info font-mono-num"><span id="overviewKpiFilledTables">{{ $comp['filled_tables'] }}</span> <span class="fs-6 fw-semibold text-muted">/ <span id="overviewKpiTotalTables">{{ $comp['total_tables'] }}</span></span></h3>
                            <small class="text-muted">Tabel aktif di <span id="overviewKpiTotalModules">{{ $comp['total_modules'] }}</span> modul</small>
                        </div>
                    </div>

                    <div class="col-6 col-xl-3">
                        <div class="bg-white border rounded-4 p-3.5 h-100 shadow-2xs">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-uppercase text-muted fw-bold" style="font-size: 10px; letter-spacing: 0.5px;">Tabel Lengkap (&ge; 90%)</span>
                                <div class="rounded-3 bg-warning-subtle text-warning p-2">
                                    <i class="bi bi-patch-check-fill fs-5"></i>
                                </div>
                            </div>
                            <h3 class="fw-black mb-1 text-warning font-mono-num"><span id="overviewKpiCompleteTables">{{ $comp['complete_tables'] }}</span> <span class="fs-6 fw-semibold text-muted">Tabel</span></h3>
                            <small class="text-muted">Siap verifikasi &amp; publikasi</small>
                        </div>
                    </div>
                </div>

                <!-- Progres Kelengkapan per Modul PODES + Daftar Tabel Belum Lengkap -->
                <div class="row g-3">
                    <!-- Kiri (7): Progres Kelengkapan 12 Modul PODES dalam Grid 2 Kolom -->
                    <div class="col-xl-7">
                        <div class="bg-white border rounded-4 p-3.5 p-md-4 h-100 shadow-2xs">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom">
                                <div>
                                    <h6 class="fw-bold mb-0.5 text-dark">Kelengkapan Data per Modul PODES</h6>
                                    <small class="text-muted">Persentase sel terisi pada masing-masing modul survei</small>
                                </div>
                                <button type="button" onclick="switchAdminTab('podes')" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold" style="font-size: 11.5px;">
                                    Buka Input PODES
                                </button>
                            </div>

                            <div class="row g-2.5" id="overviewModuleGrid">
                                @foreach($comp['by_module'] as $mod)
                                    @php
                                        $barColor = $mod['pct'] >= 80 ? '#059669' : ($mod['pct'] >= 40 ? '#d97706' : '#dc2626');
                                    @endphp
                                    <div class="col-md-6">
                                        <div class="p-2.5 rounded-3 bg-light border h-100">
                                            <div class="d-flex align-items-center justify-content-between gap-2 mb-1.5">
                                                <div class="text-truncate">
                                                    <span class="fw-bold text-dark" style="font-size: 12px;" title="{{ $mod['label'] }}">{{ $mod['label'] }}</span>
                                                    <span class="text-muted ms-1" style="font-size: 10.5px;">({{ $mod['table_count'] }})</span>
                                                </div>
                                                <span class="fw-black font-mono-num flex-shrink-0" style="font-size: 11.5px; color: {{ $barColor }};">
                                                    {{ number_format($mod['pct'], 1, ',', '.') }}%
                                                </span>
                                            </div>
                                            <div class="w-100 rounded-pill overflow-hidden mb-1" style="height: 6px; background-color: #e2e8f0;">
                                                <div class="h-100 rounded-pill" style="width: {{ min(100, $mod['pct']) }}%; background-color: {{ $barColor }};"></div>
                                            </div>
                                            <div class="text-muted font-mono-num" style="font-size: 10.5px;">
                                                {{ number_format($mod['filled_cells'], 0, ',', '.') }} / {{ number_format($mod['total_cells'], 0, ',', '.') }} sel
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Kanan (5): Tabel dengan Kelengkapan Terendah / Belum 100% -->
                    <div class="col-xl-5">
                        <div class="bg-white border rounded-4 p-3.5 p-md-4 h-100 shadow-2xs d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom">
                                    <div>
                                        <h6 class="fw-bold mb-0.5 text-dark">Tabel Perlu Dilengkapi</h6>
                                        <small class="text-muted">Prioritas tabel dengan pengisian di bawah 100%</small>
                                    </div>
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill font-mono-num" style="font-size: 11px;">
                                        <span id="overviewIncompleteCount">{{ count($comp['incomplete_tables']) }}</span> Tabel
                                    </span>
                                </div>

                                <div class="d-flex flex-column gap-2" id="overviewIncompleteList" style="max-height: 460px; overflow-y: auto;">
                                    @forelse($comp['incomplete_tables'] as $tbl)
                                        <div class="p-2.5 rounded-3 bg-light border d-flex align-items-center justify-content-between gap-2">
                                            <div class="overflow-hidden">
                                                <div class="fw-bold text-dark text-truncate" style="font-size: 12px;" title="{{ $tbl['title'] }}">
                                                    {{ $tbl['sheet'] }} &bull; {{ $tbl['title'] }}
                                                </div>
                                                <div class="text-muted text-truncate" style="font-size: 10.5px;">
                                                    {{ $tbl['module_label'] }} &bull; {{ number_format($tbl['filled_cells'], 0, ',', '.') }}/{{ number_format($tbl['total_cells'], 0, ',', '.') }} sel
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                                <span class="badge bg-white text-dark border font-mono-num" style="font-size: 11px;">{{ number_format($tbl['pct'], 1, ',', '.') }}%</span>
                                                <button type="button" onclick="switchAdminTab('podes')" class="btn btn-sm btn-outline-success rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 10.5px;">Input</button>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="p-4 text-center text-success fw-bold small bg-success-subtle rounded-3">
                                            <i class="bi bi-check-circle-fill fs-4 d-block mb-1"></i>
                                            Seluruh tabel PODES sudah 100% terisi!
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
