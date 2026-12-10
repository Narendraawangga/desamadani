            <!-- =================================================================
                 TAB 2: WORKSPACE INPUT & VALIDASI PODES (DESA MADANI - 3 LANGKAH RAPI)
                 ================================================================= -->
            <div id="tabContentPodes" style="display: none;">

                <!-- LANGKAH 1: PILIH WILAYAH, PERIODE & AKSI DATA MADANI -->
                <div class="bento-card p-4 mb-3" id="podesControlsSection">
                    <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3 pb-3 mb-3 border-bottom">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 10px;">LANGKAH 1</span>
                                <h6 class="fw-bold mb-0 text-dark">Pilih Wilayah &amp; Periode Data Madani</h6>
                            </div>
                            <small class="text-muted">Pilih kecamatan, desa, dan tahun basis data PODES sebelum mengisi atau mengubah tabel survei.</small>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <button type="button" onclick="openNewDesaModal()" class="btn btn-sm btn-emerald rounded-3 px-3 py-1.5 d-inline-flex align-items-center gap-1.5 shadow-2xs fw-bold text-nowrap" style="font-size: 12px;" title="Input Desa Baru">
                                <i class="bi bi-plus-lg"></i>
                                <span>Tambah Desa</span>
                            </button>
                        </div>
                    </div>

                    <div class="row g-3 align-items-end" id="navbarPodesControls">
                        @if($admin->isOperatorDesa())
                            <div class="col-12 col-md-8">
                                <label class="form-label text-muted fw-bold text-uppercase mb-1 d-block" style="font-size: 10.5px; letter-spacing: 0.04em;">Wilayah Tugas</label>
                                <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-primary-subtle text-primary border border-primary-subtle fw-bold" style="font-size: 12.5px;">
                                    <i class="bi bi-lock-fill"></i>
                                    <span class="text-truncate">Desa {{ $admin->desa }} (Kec. {{ $admin->kecamatan }})</span>
                                </div>
                                <select id="podesSelectKec" class="d-none"><option value="{{ strtoupper($admin->kecamatan) }}">{{ $admin->kecamatan }}</option></select>
                                <select id="podesSelectDesa" class="d-none"><option value="{{ strtoupper($admin->desa) }}">{{ $admin->desa }}</option></select>
                            </div>
                        @else
                            <div class="col-12 col-md-4">
                                <label for="podesSelectKec" class="form-label text-muted fw-bold text-uppercase mb-1 d-block" style="font-size: 10.5px; letter-spacing: 0.04em;">Kecamatan</label>
                                <select id="podesSelectKec" onchange="onPodesKecChange()" class="form-select form-select-sm rounded-3 border-secondary-subtle fw-bold text-dark py-2 px-3 shadow-2xs w-100" style="font-size: 12.5px; cursor: pointer; background-color: #ffffff;">
                                    @foreach($kecamatanList as $k)
                                        <option value="{{ strtoupper($k['nama']) }}" {{ strtoupper($k['nama']) == 'LASUSUA' ? 'selected' : '' }}>
                                            {{ $k['nama'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="podesSelectDesa" class="form-label text-muted fw-bold text-uppercase mb-1 d-block" style="font-size: 10.5px; letter-spacing: 0.04em;">Desa / Kelurahan</label>
                                <div class="d-flex align-items-center gap-1.5">
                                    <select id="podesSelectDesa" onchange="onPodesDesaChange()" class="form-select form-select-sm rounded-3 border-secondary-subtle fw-bold text-dark py-2 px-3 shadow-2xs flex-grow-1" style="font-size: 12.5px; cursor: pointer; background-color: #ffffff;">
                                        <!-- Populated via JS -->
                                    </select>
                                    <button type="button" onclick="navigatePodesDesa(-1)" class="btn btn-sm btn-light border rounded-3 px-2.5 py-2 text-secondary hover:text-dark shadow-2xs flex-shrink-0" title="Desa Sebelumnya" style="line-height: 1.1;">
                                        <i class="bi bi-chevron-left" style="font-size: 11px;"></i>
                                    </button>
                                    <button type="button" onclick="navigatePodesDesa(1)" class="btn btn-sm btn-light border rounded-3 px-2.5 py-2 text-secondary hover:text-dark shadow-2xs flex-shrink-0" title="Desa Berikutnya" style="line-height: 1.1;">
                                        <i class="bi bi-chevron-right" style="font-size: 11px;"></i>
                                    </button>
                                </div>
                            </div>
                        @endif

                        <div class="col-12 col-md-4">
                            <label for="podesSelectPeriode" class="form-label text-muted fw-bold text-uppercase mb-1 d-block" style="font-size: 10.5px; letter-spacing: 0.04em;">Tahun / Periode PODES</label>
                            <select id="podesSelectPeriode" onchange="onPodesPeriodChange(this)" aria-label="Pilih Tahun Periode PODES" title="Pilih Tahun / Periode PODES" class="form-select form-select-sm rounded-3 fw-bold font-mono shadow-2xs py-2 px-3 w-100" style="background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 12.5px; cursor: pointer;">
                                @foreach(($availablePodesPeriods ?? ['PODES 2024-2025', 'PODES 2025-2026', 'PODES 2026', 'PODES 2026-2027']) as $periodOpt)
                                    <option value="{{ $periodOpt }}" {{ ($podesPeriode ?? 'PODES 2024-2025') === $periodOpt ? 'selected' : '' }}>
                                        {{ $periodOpt }}
                                    </option>
                                @endforeach
                                <option value="__CUSTOM__">+ Tahun Lain...</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- EDITOR DATA NON-PODES (DUSUN & LUAS WILAYAH DESA / DUSUN / KECAMATAN) -->
                <div class="bento-card p-4 mb-3">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 pb-3 mb-3 border-bottom">
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-0.5">
                                <h6 class="fw-bold mb-0 text-dark" style="font-size: 13.5px;">Ubah Jumlah Dusun &amp; Luas Wilayah</h6>
                            </div>
                            <small class="text-muted">Disusun berurutan dari tingkat Kecamatan, Desa/Kelurahan, hingga Dusun.</small>
                        </div>
                        <button type="button" onclick="savePodesSummaryFields()" id="btnSavePodesSummary" class="btn btn-sm btn-emerald rounded-pill px-3.5 py-1.5 fw-bold shadow-2xs flex-shrink-0" style="font-size: 12px;">
                            <i class="bi bi-check2-circle me-1"></i>Simpan Dusun &amp; Luas
                        </button>
                    </div>
                    <!-- 1. TINGKAT KECAMATAN -->
                    <div class="p-3 rounded-3 bg-light border mb-3">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <span class="text-dark fw-bold text-uppercase" style="font-size: 10.5px; letter-spacing: 0.4px;">
                                <i class="bi bi-building me-1 text-primary"></i>1. Tingkat Kecamatan
                            </span>
                            <span id="sumKecLuasBadge" class="badge bg-white text-dark border rounded-pill px-2.5 py-0.5 font-mono-num" style="font-size: 10.5px;">
                                Total Kec: - km²
                            </span>
                        </div>
                        <div class="row g-2 align-items-center">
                            <div class="col-12 col-md-5 col-lg-4">
                                <label for="sumInputKecLuas" class="form-label text-muted fw-bold text-uppercase mb-1 d-block" style="font-size: 10px;">Luas Wilayah Kecamatan (km²)</label>
                                <input type="number" min="0" step="0.01" id="sumInputKecLuas" oninput="this.dataset.edited = 'true'" class="form-control form-control-sm bg-white rounded-3 fw-bold font-mono-num py-2 px-3" value="0">
                            </div>
                            <div class="col-12 col-md-7 col-lg-8">
                                <small class="text-muted d-block pt-md-3">Berlaku untuk seluruh kecamatan aktif yang dipilih pada Langkah 1.</small>
                            </div>
                        </div>
                    </div>

                    <!-- 2. TINGKAT DESA -->
                    <div class="p-3 rounded-3 bg-light border mb-3">
                        <div class="mb-2">
                            <span class="text-dark fw-bold text-uppercase" style="font-size: 10.5px; letter-spacing: 0.4px;">
                                <i class="bi bi-geo-alt-fill me-1 text-success"></i>2. Tingkat Desa / Kelurahan
                            </span>
                        </div>
                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="sumInputLuas" class="form-label text-muted fw-bold text-uppercase mb-1 d-block" style="font-size: 10px;">Luas Wilayah Desa (km²)</label>
                                <input type="number" min="0" step="0.01" id="sumInputLuas" class="form-control form-control-sm bg-white rounded-3 fw-bold font-mono-num py-2 px-3" value="0">
                            </div>
                            <div class="col-12 col-sm-6">
                                <label for="sumInputDusun" class="form-label text-muted fw-bold text-uppercase mb-1 d-block" style="font-size: 10px;">Jumlah Dusun</label>
                                <input type="number" min="0" max="100" id="sumInputDusun" oninput="renderDusunAreaInputs()" class="form-control form-control-sm bg-white rounded-3 fw-bold font-mono-num py-2 px-3" value="0">
                            </div>
                        </div>
                    </div>

                    <!-- 3. TINGKAT DUSUN (OPSIONAL) -->
                    <div id="sumDusunAreasWrapper" class="p-3 rounded-3 bg-light border" style="display: none;">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <span class="text-dark fw-bold text-uppercase" style="font-size: 10.5px; letter-spacing: 0.4px;">
                                <i class="bi bi-diagram-3 me-1 text-success"></i>3. Tingkat Dusun — Rincian Luas (km² · Opsional)
                            </span>
                            <small class="text-muted" style="font-size: 11px;">Mengisi luas dusun otomatis menjumlahkan Luas Wilayah Desa</small>
                        </div>
                        <div id="sumDusunAreasGrid" class="row g-2"></div>
                    </div>
                </div>

                <!-- LANGKAH 2: PILIH KLASTER PODES (6x2 Grid) -->
                <div class="bento-card p-4 mb-3">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 10px;">LANGKAH 2</span>
                            <span class="fw-bold text-dark" style="font-size: 13.5px;">
                                Pilih Klaster PODES <span class="text-muted fw-normal small">&middot; <span id="klasterModuleCountLabel">{{ count($podesCatalog ?? []) }}</span> Modul</span>
                            </span>
                        </div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 fw-semibold" style="font-size: 11px;" id="klasterFilledStatusSummary">
                                Terisi 4 dari 12 klaster
                            </span>
                            @if(!$admin->isOperatorDesa())
                                <button type="button" onclick="openAddPodesSectorModal()" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 11.5px;">
                                    <i class="bi bi-plus-lg"></i>
                                    <span>Tambah Sektor</span>
                                </button>
                                <button type="button" onclick="editCurrentPodesSector()" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 11.5px;" title="Edit Nama Sektor Aktif">
                                    <i class="bi bi-pencil-square"></i>
                                    <span>Edit Sektor</span>
                                </button>
                                <button type="button" onclick="deleteCurrentPodesSector()" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 11.5px;" title="Hapus Sektor Aktif">
                                    <i class="bi bi-trash3"></i>
                                    <span>Hapus Sektor</span>
                                </button>
                            @endif
                        </div>
                    </div>

                    <div class="klaster-grid-container" id="klasterGridContainer">
                        <!-- Populated dynamically via JS -->
                    </div>
                </div>

                <!-- LANGKAH 3: PILIH SUB-TABEL & FORMULIR INPUT DATA -->
                <div class="bento-card p-4">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-2 mb-3 pb-3 border-bottom">
                        <div class="d-flex align-items-center gap-2.5 overflow-hidden">
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-0.5 fw-bold flex-shrink-0" style="font-size: 10px;">LANGKAH 3</span>
                            <span class="badge text-white px-2.5 py-1 fw-bold font-mono-num rounded-2 shadow-2xs flex-shrink-0" style="background: #059669; font-size: 11px;" id="currentTableBadge">Tabel 1.1</span>
                            <span class="text-dark fw-bold text-truncate" style="font-size: 16px;" id="currentModuleBreadcrumb">Keterangan Umum Desa</span>
                        </div>
                        @if(!$admin->isOperatorDesa())
                            <div class="d-flex align-items-center gap-2 flex-wrap flex-shrink-0">
                                <button type="button" onclick="openAddPodesSubTableModal()" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 11.5px;">
                                    <i class="bi bi-plus-lg"></i>
                                    <span>Tambah Sub-Tabel</span>
                                </button>
                                <button type="button" onclick="editCurrentPodesSubTable()" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 11.5px;" title="Edit Judul Sub-Tabel Aktif">
                                    <i class="bi bi-pencil-square"></i>
                                    <span>Edit Sub-Tabel</span>
                                </button>
                                <button type="button" onclick="deleteCurrentPodesSubTable()" class="btn btn-sm btn-outline-danger rounded-pill px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 11.5px;" title="Hapus Sub-Tabel Aktif">
                                    <i class="bi bi-trash3"></i>
                                    <span>Hapus Sub-Tabel</span>
                                </button>
                                <button type="button" onclick="openAddPodesColumnModal()" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 11.5px;">
                                    <i class="bi bi-layout-three-columns"></i>
                                    <span>Tambah Kolom</span>
                                </button>
                            </div>
                        @endif
                    </div>

                    <!-- Sub-Table Dropdown Selector -->
                    <div class="p-3 rounded-3 bg-light border mb-3.5" id="subTableDropdownSection">
                        <label class="form-label text-muted fw-bold text-uppercase mb-1.5 d-block" style="font-size: 10.5px; letter-spacing: 0.04em;" id="subTableDropdownLabel">
                            Pilih Sub-Tabel (1 dari 5)
                        </label>
                        <select id="subTableSelectDropdown" onchange="onSubTableDropdownChange(this.value)" class="form-select rounded-3 border-secondary-subtle fw-semibold text-dark py-2 px-3 shadow-2xs" style="font-size: 13px; cursor: pointer; background-color: #ffffff;">
                            <!-- Populated via JS -->
                        </select>
                    </div>

                    <!-- Active Sub-Table Title -->
                    <h6 class="fw-bold text-dark mb-3 lh-base" style="font-size: 14px;" id="currentTableTitle">
                        Status Pemerintahan di Kabupaten Kolaka Utara, 2025
                    </h6>

                    <!-- PANEL FORMULIR DESA (FOCUS MODE) -->
                    <div id="panelWorkForm">
                                <div id="formLoadingSpinner" class="text-center py-5 text-muted" style="display: none;">
                                    <div class="spinner-border spinner-border-sm text-success mb-2" role="status"></div>
                                    <div class="small fw-semibold">Memuat variabel desa...</div>
                                </div>

                                <form id="podesDynamicForm" onsubmit="submitPodesForm(event)">
                                    <div class="list-group list-group-flush border rounded-3 overflow-hidden mb-4" id="formInputsContainer">
                                        <!-- Dynamic Inputs Rendered via JS as List -->
                                    </div>

                                    <div class="pt-4 border-top d-flex flex-wrap align-items-center justify-content-between gap-2 mt-4">
                                        <div class="d-flex align-items-center gap-2 text-secondary small" style="font-size: 11.5px;" id="formSaveStatusIndicator">
                                            <span class="rounded-circle bg-warning d-inline-block" style="width: 8px; height: 8px;"></span>
                                            <span id="formSaveStatusText">Belum disimpan · tersimpan terakhir 13:21</span>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <button type="button" onclick="navigatePodesSubtable(-1)" class="btn btn-sm btn-light border rounded-pill px-3 py-1.5 fw-semibold shadow-2xs" style="font-size: 12px;">
                                                <i class="bi bi-chevron-left me-1"></i>Sebelumnya
                                            </button>
                                            <button type="submit" class="btn btn-sm btn-emerald rounded-pill px-4 py-1.5 fw-bold shadow-2xs" style="font-size: 12px;">
                                                Simpan Perubahan
                                            </button>
                                            <button type="button" onclick="navigatePodesSubtable(1)" class="btn btn-sm btn-light border rounded-pill px-3 py-1.5 fw-semibold shadow-2xs" style="font-size: 12px;">
                                                Berikutnya<i class="bi bi-chevron-right ms-1"></i>
                                            </button>
                                        </div>
                                    </div>
                    </form>
                </div>

            </div>

        </div>

