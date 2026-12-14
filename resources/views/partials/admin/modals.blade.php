    <!-- =========================================================================
         BOOTSTRAP MODAL: SINKRONISASI 11 SPREADSHEET PODES
         ========================================================================= -->
    <div class="modal fade" id="modalSyncSpreadsheet" tabindex="-1" aria-labelledby="modalSyncSpreadsheetLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-bottom py-3 px-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-3 bg-success bg-opacity-10 text-success p-2">
                            <i class="bi bi-file-earmark-spreadsheet fs-5"></i>
                        </div>
                        <div>
                            <h6 class="modal-title fw-bold" id="modalSyncSpreadsheetLabel">Sinkronisasi Spreadsheet PODES ({{ count($podesCatalog) }} File)</h6>
                            <small class="text-muted font-mono-num" style="font-size: 11px;">Folder master: storage/app/podes_raw/</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="small text-muted mb-3">
                        Sistem mendeteksi <strong>{{ count($podesCatalog) }} File Excel PODES 2025</strong> yang telah diekstrak. Tekan tombol di bawah untuk menyinkronkan ulang seluruh data tabel ke database.
                    </p>

                    <div class="border rounded-3 p-2 bg-light overflow-y-auto" style="max-height: 250px;">
                        @foreach($podesCatalog as $cat)
                            <div class="d-flex align-items-center justify-content-between p-2 bg-white rounded-3 border mb-1 small">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="bi bi-file-earmark-excel-fill text-success fs-6"></i>
                                    <span class="fw-bold text-dark">{{ $cat['file'] }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-1">
                                    <span class="badge bg-light text-muted border font-mono-num">{{ count($cat['tables'] ?? []) }} Tabel</span>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle font-mono-num">{{ count($cat['monitoring'] ?? []) }} Var</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer border-top py-2 px-4 d-flex justify-content-between align-items-center">
                    <button type="button" onclick="if (syncModal) syncModal.hide(); openUploadExcelModal();" class="btn btn-sm btn-light border border-success-subtle text-success fw-bold rounded-pill px-3 d-inline-flex align-items-center gap-1.5">
                        <i class="bi bi-file-earmark-arrow-up"></i>
                        <span>Masukkan File Excel</span>
                    </button>
                    <div class="d-flex align-items-center gap-2">
                        <button type="button" class="btn btn-sm btn-light border rounded-pill px-3" data-bs-dismiss="modal">Tutup</button>
                        <form method="POST" action="/admin/podes/sync">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-emerald rounded-pill px-4">
                                <i class="bi bi-arrow-repeat me-1"></i>Sinkronkan Ulang Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         BOOTSTRAP MODAL: MASUKKAN / PREVIEW & PILIH KOLOM EXCEL PODES (.xlsx)
         ========================================================================= -->
    <div class="modal fade" id="modalUploadExcel" tabindex="-1" aria-labelledby="modalUploadExcelLabel" aria-hidden="true">
        <div id="modalUploadExcelDialog" class="modal-dialog modal-dialog-centered modal-upload-excel-dialog">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header border-bottom py-2.5 px-3 px-md-4">
                    <div class="d-flex align-items-center gap-2.5 min-w-0">
                        <div class="rounded-3 bg-success bg-opacity-10 text-success p-2 flex-shrink-0">
                            <i class="bi bi-file-earmark-spreadsheet fs-5"></i>
                        </div>
                        <div class="min-w-0">
                            <h6 class="modal-title fw-bold mb-0 text-truncate" id="modalUploadExcelLabel">Masukkan File Excel PODES (.xlsx)</h6>
                            <small class="text-muted font-mono-num d-none d-sm-block" style="font-size: 11px;">Baca isi dokumen Excel terlebih dahulu &rarr; Pilih kolom yang akan diinput ke data PODES</small>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2 flex-shrink-0 ms-2">
                        <button type="button" id="btnToggleUploadExcelFullscreen" onclick="toggleUploadExcelFullscreen()" class="btn btn-xs btn-light border rounded-pill px-2.5 py-1 fw-semibold d-none d-lg-inline-flex align-items-center gap-1" style="font-size: 11.5px;" title="Perbesar / Kecilkan Tampilan Modal">
                            <i class="bi bi-arrows-fullscreen"></i>
                            <span>Layar Penuh</span>
                        </button>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <form id="formUploadPodesExcel" method="POST" action="/admin/podes/upload-excel" enctype="multipart/form-data" onsubmit="submitImportSelectedExcelColumns(event)">
                    @csrf
                    <div class="modal-body p-3 px-md-4">
                        <div id="uploadExcelFeedback" class="alert d-none small py-2 px-3 rounded-3 mb-2" role="alert"></div>

                        <!-- STEP 1: Pilih File Excel -->
                        <div class="p-2.5 px-3 rounded-3 border bg-light mb-2.5">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-8">
                                    <label for="podesExcelFileInput" class="form-label small fw-bold text-dark mb-1" style="font-size: 12px;">
                                        1. Pilih Dokumen Excel (.xlsx) <span class="text-danger">*</span>
                                    </label>
                                    <input type="file" id="podesExcelFileInput" name="excel_file" accept=".xlsx,.xls" onchange="onExcelFileSelected(this)" class="form-control form-control-sm">
                                </div>
                                <div class="col-md-4 d-flex align-items-end justify-content-md-end pt-md-3">
                                    <button type="button" id="btnPreviewUploadExcel" onclick="previewUploadedExcelFile()" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-bold w-100 w-md-auto d-inline-flex align-items-center justify-content-center gap-1.5">
                                        <i class="bi bi-eye"></i>
                                        <span>Baca &amp; Tampilkan Isi Excel</span>
                                    </button>
                                </div>
                            </div>
                            <div id="selectedExcelFileMeta" class="small text-muted mt-1.5 mb-0" style="font-size: 11.5px;">
                                Pilih file .xlsx untuk membaca isi sheet, kolom, dan keseluruhan datanya secara otomatis.
                            </div>
                            <div class="mt-2 pt-2 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <span class="text-muted fw-semibold" style="font-size: 11px;">
                                    <i class="bi bi-file-earmark-excel text-success me-1"></i>Template Tiap File (.xlsx):
                                </span>
                                <div class="d-flex flex-wrap align-items-center gap-1.5 flex-grow-1 justify-content-md-end">
                                    <select id="templatePodesModuleSelect" aria-label="Pilih Template File PODES" class="form-select form-select-sm rounded-3" style="max-width: 310px; font-size: 11.5px;">
                                        @foreach($podesCatalog as $catItem)
                                            <option value="{{ $catItem['file'] }}">{{ $catItem['file'] }} ({{ count($catItem['tables'] ?? []) }} sheet)</option>
                                        @endforeach
                                    </select>
                                    <button type="button" id="btnDownloadExcelTemplate" onclick="downloadPodesTemplate()" class="btn btn-sm btn-white border border-success-subtle rounded-pill px-2.5 py-1 text-success fw-bold d-inline-flex align-items-center gap-1 text-nowrap" style="font-size: 11.5px; background: #ffffff;">
                                        <i class="bi bi-download"></i>
                                        <span>Unduh Template</span>
                                    </button>
                                    @if(!$admin->isOperatorDesa() && !$admin->isAdminBps())
                                        <button type="button" id="btnOpenManageTemplatesFromUpload" onclick="openManagePodesTemplatesModal()" class="btn btn-sm btn-white border border-primary-subtle rounded-pill px-2.5 py-1 text-primary fw-bold d-inline-flex align-items-center gap-1 text-nowrap" style="font-size: 11.5px; background: #ffffff;" title="Upload / Ganti Template Excel Tiap File">
                                            <i class="bi bi-cloud-arrow-up"></i>
                                            <span>Upload / Atur Template</span>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- STEP 2: Preview Data & Pilih Kolom (Muncul setelah file berhasil dibaca) -->
                        <div id="excelPreviewWorkspace" class="d-none">
                            <!-- Target Mapping Controls -->
                            <div class="row g-2 mb-2.5 p-2 px-3 rounded-3 border bg-white shadow-2xs align-items-end">
                                <div class="col-6 col-md-3">
                                    <label for="previewExcelSheetSelect" class="form-label fw-bold text-dark mb-1" style="font-size: 11px;">
                                        Sheet Dokumen Excel
                                    </label>
                                    <select id="previewExcelSheetSelect" onchange="onPreviewSheetChanged(this.value)" class="form-select form-select-sm rounded-3"></select>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="importKeyColSelect" class="form-label fw-bold text-dark mb-1" style="font-size: 11px;">
                                        Kolom Kunci (Nama Desa)
                                    </label>
                                    <select id="importKeyColSelect" onchange="renderExcelPreviewTable()" class="form-select form-select-sm rounded-3"></select>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="importTargetModuleSelect" class="form-label fw-bold text-dark mb-1" style="font-size: 11px;">
                                        Target Klaster / Modul PODES
                                    </label>
                                    <select id="importTargetModuleSelect" onchange="onImportTargetModuleChanged()" class="form-select form-select-sm rounded-3"></select>
                                </div>
                                <div class="col-6 col-md-3">
                                    <label for="importTargetTableSelect" class="form-label fw-bold text-dark mb-1" style="font-size: 11px;">
                                        Target Sub-Tabel Tujuan
                                    </label>
                                    <select id="importTargetTableSelect" onchange="onImportTargetTableChanged()" class="form-select form-select-sm rounded-3"></select>
                                </div>
                            </div>

                            <!-- Toolbar Mode Tampilan untuk Layar Kecil -->
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                <div class="btn-group btn-group-sm rounded-pill p-0.5 bg-light border" role="group" aria-label="Mode tampilan preview Excel">
                                    <button type="button" id="btnExcelLayoutSplit" onclick="setExcelPreviewLayoutMode('split')" class="btn btn-sm btn-emerald rounded-pill px-2.5 py-1 fw-semibold" style="font-size: 11px;">
                                        <i class="bi bi-layout-split me-1"></i>Pisah
                                    </button>
                                    <button type="button" id="btnExcelLayoutTable" onclick="setExcelPreviewLayoutMode('table')" class="btn btn-sm btn-light border-0 rounded-pill px-2.5 py-1 fw-semibold text-secondary" style="font-size: 11px;">
                                        <i class="bi bi-table me-1"></i>Fokus Tabel (Lebar Penuh)
                                    </button>
                                    <button type="button" id="btnExcelLayoutCols" onclick="setExcelPreviewLayoutMode('cols')" class="btn btn-sm btn-light border-0 rounded-pill px-2.5 py-1 fw-semibold text-secondary" style="font-size: 11px;">
                                        <i class="bi bi-ui-checks me-1"></i>Pilih Kolom
                                    </button>
                                </div>
                                <small class="text-muted d-none d-sm-inline" style="font-size: 11px;">
                                    Tip layar kecil: klik <strong>Fokus Tabel</strong> atau <strong>Layar Penuh</strong> untuk memperluas tabel Excel.
                                </small>
                            </div>

                            <!-- Split Side-by-Side: Kiri Checklist Kolom, Kanan Preview Keseluruhan Data Excel -->
                            <div class="row g-2.5 align-items-stretch">
                                <!-- Kiri: Checklist Pilih Kolom -->
                                <div id="excelChecklistColumnPane" class="col-lg-4">
                                    <div class="p-2.5 px-3 rounded-3 border bg-white h-100 d-flex flex-column">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2 pb-2 border-bottom">
                                            <div>
                                                <span class="fw-bold text-dark small">2. Pilih Kolom yang Mau Diinput</span>
                                                <span id="excelColumnsCountBadge" class="badge bg-success-subtle text-success border border-success-subtle rounded-pill ms-1" style="font-size: 10.5px;">0 dipilih</span>
                                            </div>
                                            <div class="d-flex align-items-center gap-1">
                                                <button type="button" onclick="toggleAllPreviewColumns(true)" class="btn btn-xs btn-light border rounded-pill px-2 py-0.5 fw-semibold" style="font-size: 11px;">Pilih Semua</button>
                                                <button type="button" onclick="toggleAllPreviewColumns(false)" class="btn btn-xs btn-light border rounded-pill px-2 py-0.5 fw-semibold" style="font-size: 11px;">Kosongkan</button>
                                            </div>
                                        </div>
                                        <div id="excelColumnsChecklist" class="row g-2 flex-grow-1 excel-pane-scroll" style="align-content: flex-start;"></div>
                                    </div>
                                </div>

                                <!-- Kanan: Preview Keseluruhan Isi Data Excel -->
                                <div id="excelPreviewTablePane" class="col-lg-8">
                                    <div class="rounded-3 border bg-white overflow-hidden h-100 d-flex flex-column">
                                        <div class="px-3 py-2 bg-light border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2">
                                            <div class="small fw-bold text-dark min-w-0">
                                                <i class="bi bi-table text-success me-1"></i>
                                                <span>3. Isi Keseluruhan Data Excel</span>
                                                <span id="excelPreviewTitleBadge" class="text-muted fw-normal ms-1 d-block d-sm-inline" style="font-size: 11px;"></span>
                                            </div>
                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                <input type="text" id="previewExcelRowSearch" oninput="renderExcelPreviewTable()" placeholder="Cari baris / nama desa..." class="form-control form-control-sm rounded-pill px-2.5 py-0.5" style="width: 170px; font-size: 11px;">
                                                <span id="excelPreviewRowsSummary" class="badge bg-white text-secondary border rounded-pill font-mono-num" style="font-size: 10.5px;">0 baris</span>
                                            </div>
                                        </div>
                                        <div class="table-responsive flex-grow-1 excel-pane-scroll">
                                            <table class="table table-sm table-bordered table-hover align-middle mb-0" style="font-size: 11.5px;">
                                                <thead id="excelPreviewTableHead" class="table-light sticky-top"></thead>
                                                <tbody id="excelPreviewTableBody"></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top py-2.5 px-3 px-md-4 bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <small class="text-muted d-none d-sm-inline" style="font-size: 11px;">
                            <i class="bi bi-info-circle me-1"></i>Kolom berwarna hijau pada preview akan diinput sesuai nama desa.
                        </small>
                        <div class="d-flex align-items-center gap-2 ms-auto">
                            <button type="button" class="btn btn-sm btn-light border rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" id="btnSubmitUploadExcel" disabled class="btn btn-sm btn-emerald rounded-pill px-4 fw-bold d-inline-flex align-items-center gap-1.5">
                                <i class="bi bi-check2-circle"></i>
                                <span>Input Kolom Terpilih</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         BOOTSTRAP MODAL: KELOLA & UPLOAD TEMPLATE TIAP FILE PODES (.xlsx)
         ========================================================================= -->
    <div class="modal fade" id="modalManagePodesTemplates" tabindex="-1" aria-labelledby="modalManagePodesTemplatesLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header border-bottom py-3 px-4 bg-white">
                    <div class="d-flex align-items-center gap-2.5">
                        <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-2">
                            <i class="bi bi-folder-check fs-5"></i>
                        </div>
                        <div>
                            <h6 class="modal-title fw-bold mb-0" id="modalManagePodesTemplatesLabel">Kelola &amp; Upload Template Excel Tiap File PODES</h6>
                            <small class="text-muted" style="font-size: 11px;">Unggah template (.xlsx/.xls) khusus untuk masing-masing klaster/file agar siap diunduh operator.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 p-md-4">
                    <div id="manageTemplatesFeedback" class="alert d-none small py-2 px-3 rounded-3 mb-3" role="alert"></div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="input-group input-group-sm" style="max-width: 320px;">
                            <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" id="manageTemplatesSearchInput" oninput="renderManagePodesTemplatesTable()" placeholder="Cari nama file klaster..." class="form-control border-start-0">
                        </div>
                        <span id="manageTemplatesCustomBadge" class="badge bg-light text-secondary border rounded-pill px-3 py-1.5 font-mono-num" style="font-size: 11px;">
                            Memuat daftar file...
                        </span>
                    </div>

                    <div class="table-responsive border rounded-3">
                        <table class="table table-hover align-middle table-sm mb-0" style="font-size: 12px;">
                            <thead class="table-light text-uppercase text-secondary" style="font-size: 10.5px; letter-spacing: 0.04em;">
                                <tr>
                                    <th class="py-2.5 px-3 text-center" style="width: 48px;">No</th>
                                    <th class="py-2.5 px-3">File / Klaster PODES</th>
                                    <th class="py-2.5 px-3">Status Template Saat Ini</th>
                                    <th class="py-2.5 px-3 text-end" style="min-width: 280px;">Aksi Template</th>
                                </tr>
                            </thead>
                            <tbody id="manageTemplatesTableBody">
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">Memuat daftar 12 file PODES...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer border-top py-2.5 px-4 bg-light d-flex justify-content-between align-items-center">
                    <small class="text-muted" style="font-size: 11px;">
                        <i class="bi bi-info-circle me-1"></i>Jika belum ada template khusus yang diunggah, sistem otomatis menyediakan template bawaan dari master skema tabel.
                    </small>
                    <button type="button" class="btn btn-sm btn-light border rounded-pill px-3.5 fw-semibold" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         BOOTSTRAP MODAL: EDIT PROFIL DESA
         ========================================================================= -->
    <div class="modal fade" id="modalEditDesa" tabindex="-1" aria-labelledby="modalEditDesaTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header border-bottom py-3 px-4 bg-white">
                    <div class="d-flex align-items-center gap-2.5">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-success-subtle text-success" style="width: 34px; height: 34px;">
                            <i class="bi bi-houses-fill fs-6"></i>
                        </span>
                        <div>
                            <h6 class="modal-title fw-bold mb-0 text-dark" id="modalEditDesaTitle">Tambah Desa Baru</h6>
                            <small class="text-muted" style="font-size: 11px;">Tambahkan desa/kelurahan baru ke daftar wilayah. Data PODES diisi pada formulir di bawah.</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form onsubmit="saveDesaModalData(event)">
                    <div class="modal-body p-4 small">
                        <div class="row g-3 mb-3">
                            <div class="col-md-7">
                                <label class="form-label fw-bold">Nama Desa / Kelurahan <span class="text-danger">*</span></label>
                                <input type="text" id="editModalNamaDesa" class="form-control bg-light fw-bold rounded-3" placeholder="Contoh: Desa Pitulua" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-bold">Kecamatan <span class="text-danger">*</span></label>
                                <select id="editModalNamaKec" class="form-select fw-bold rounded-3">
                                    @foreach($kecamatanList as $k)
                                        <option value="{{ $k['nama'] }}">{{ $k['nama'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Latitude <span class="text-muted fw-normal font-mono-num">(Lintang - Opsional)</span></label>
                                <input type="number" step="any" id="editModalLat" class="form-control font-mono-num rounded-3" placeholder="-3.5291">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Longitude <span class="text-muted fw-normal font-mono-num">(Bujur - Opsional)</span></label>
                                <input type="number" step="any" id="editModalLng" class="form-control font-mono-num rounded-3" placeholder="120.9855">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light py-3 px-4 d-flex justify-content-between">
                        <small class="text-muted">Perubahan otomatis tersinkron ke Portal Desa Madani.</small>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-sm btn-light border rounded-pill px-3.5 py-1.5 fw-semibold" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" id="btnSaveDesaModal" class="btn btn-sm btn-emerald rounded-pill px-4 py-1.5 fw-bold">
                                <i class="bi bi-check2-circle me-1"></i>Simpan Desa
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         BOOTSTRAP MODAL: TAMBAH ADMIN BARU
         ========================================================================= -->
    <div class="modal fade" id="modalNewUser" tabindex="-1" aria-labelledby="modalNewUserLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg">
                <div class="modal-header border-bottom py-3 px-4">
                    <h6 class="modal-title fw-bold" id="modalNewUserLabel">Tambah Akun Pengguna</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="/admin/users">
                    @csrf
                    <div class="modal-body p-4 small">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Lengkap</label>
                            <input type="text" name="name" required placeholder="Contoh: Ahmad Fauzan" class="form-control form-control-sm fw-bold">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Peran / Role Akun</label>
                            <select name="role" id="newUserRoleSelect" onchange="toggleNewUserWilayahFields(this.value)" class="form-select form-select-sm fw-bold">
                                <option value="admin">Admin Desa Madani (BPS)</option>
                                <option value="admin_bps">Admin Desa Cantik (BPS)</option>
                                <option value="operator_desa">Operator Desa</option>
                                <option value="agent_desa">Agen Statistik Desa</option>
                            </select>
                        </div>
                        <div id="newUserWilayahGroup" class="row g-2 mb-3 d-none">
                            <div class="col-6">
                                <label class="form-label fw-bold">Kecamatan</label>
                                <select name="kecamatan" id="newUserKecSelect" onchange="populateNewUserDesaOptions(this.value)" class="form-select form-select-sm fw-semibold">
                                    <option value="">-- Pilih Kecamatan --</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label fw-bold">Desa / Kelurahan</label>
                                <select name="desa" id="newUserDesaSelect" class="form-select form-select-sm fw-semibold">
                                    <option value="">-- Pilih Desa --</option>
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Alamat Email BPS / Gmail</label>
                            <input type="email" name="email" required placeholder="nama@bps.go.id" class="form-control form-control-sm fw-bold">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nomor Telepon / HP <span class="text-muted fw-normal">(Opsional)</span></label>
                            <input type="text" name="phone" maxlength="30" placeholder="08xxxxxxxxxx" class="form-control form-control-sm fw-semibold">
                        </div>
                        <div class="mb-1">
                            <label class="form-label fw-bold">Kata Sandi (Password)</label>
                            <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter" class="form-control form-control-sm fw-bold">
                        </div>
                    </div>
                    <div class="modal-footer border-top py-2 px-4">
                        <button type="button" class="btn btn-sm btn-light border rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-sm btn-emerald rounded-pill px-4">Simpan Pengguna</button>
                    </div>
                </form>
                <script>
                    function toggleNewUserWilayahFields(role) {
                        const grp = document.getElementById('newUserWilayahGroup');
                        const kecSel = document.getElementById('newUserKecSelect');
                        const desaSel = document.getElementById('newUserDesaSelect');
                        if (!grp) return;
                        const needWilayah = (role === 'operator_desa' || role === 'agent_desa');
                        grp.classList.toggle('d-none', !needWilayah);
                        if (kecSel) kecSel.required = needWilayah;
                        if (desaSel) desaSel.required = needWilayah;

                        if (needWilayah && kecSel && kecSel.options.length <= 1 && Array.isArray(window.KECAMATAN_DATA || KECAMATAN_DATA)) {
                            const list = window.KECAMATAN_DATA || KECAMATAN_DATA || [];
                            list.forEach(k => {
                                const opt = document.createElement('option');
                                opt.value = k.nama || '';
                                opt.textContent = k.nama || '';
                                kecSel.appendChild(opt);
                            });
                        }
                    }
                    function populateNewUserDesaOptions(kecNama) {
                        const desaSel = document.getElementById('newUserDesaSelect');
                        if (!desaSel) return;
                        desaSel.innerHTML = '<option value="">-- Pilih Desa --</option>';
                        const list = (typeof KECAMATAN_DATA !== 'undefined' && Array.isArray(KECAMATAN_DATA)) ? KECAMATAN_DATA : [];
                        const found = list.find(k => String(k.nama || '').toLowerCase() === String(kecNama || '').toLowerCase());
                        if (!found) return;
                        const desas = found.desaList || found.desa_list || [];
                        desas.forEach(d => {
                            const opt = document.createElement('option');
                            opt.value = d.nama || '';
                            opt.textContent = d.nama || '';
                            desaSel.appendChild(opt);
                        });
                    }
                </script>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         BOOTSTRAP MODAL: TAMBAH SEKTOR / KLASTER PODES BARU (SEDERHANA)
         ========================================================================= -->
    <div class="modal fade" id="modalAddPodesSector" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header border-bottom py-3 px-4 bg-white">
                    <div>
                        <h6 class="modal-title fw-bold mb-0 text-dark">Tambah Sektor Baru</h6>
                        <small class="text-muted" style="font-size: 11px;">Otomatis tampil di Admin &amp; Portal Analisis Desa Madani</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form onsubmit="submitAddPodesSector(event)">
                    <div class="modal-body p-4 small space-y-3">
                        <div class="mb-3">
                            <label class="form-label fw-bold mb-1">Nama Sektor <span class="text-danger">*</span></label>
                            <input type="text" id="newSectorName" class="form-control form-control-sm rounded-3 py-2 px-3 fw-semibold" placeholder="Contoh: Pariwisata &amp; Budaya" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold mb-1">Nama Tabel / Indikator <span class="text-danger">*</span></label>
                            <input type="text" id="newSectorTableTitle" class="form-control form-control-sm rounded-3 py-2 px-3 fw-semibold" placeholder="Contoh: Jumlah Objek Wisata &amp; Pengunjung" required>
                        </div>
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-1.5">
                                <label class="form-label fw-bold mb-0">Kolom Data <span class="text-danger">*</span></label>
                                <button type="button" onclick="addSectorColumnRow()" class="btn btn-sm btn-outline-success rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 11px;">
                                    + Kolom
                                </button>
                            </div>
                            <div id="newSectorColumnsList" class="d-flex flex-column gap-2"></div>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light py-2.5 px-4">
                        <button type="button" class="btn btn-sm btn-light border rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSubmitAddSector" class="btn btn-sm btn-emerald rounded-pill px-4 fw-bold">
                            <i class="bi bi-check2-circle me-1"></i>Simpan Sektor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         BOOTSTRAP MODAL: TAMBAH SUB-TABEL BARU PADA SEKTOR AKTIF
         ========================================================================= -->
    <div class="modal fade" id="modalAddPodesSubTable" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header border-bottom py-3 px-4 bg-white">
                    <div>
                        <h6 class="modal-title fw-bold mb-0 text-dark">Tambah Sub-Tabel Baru</h6>
                        <small class="text-muted" id="addSubTableTargetSubtitle" style="font-size: 11px;">Klaster aktif</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form onsubmit="submitAddPodesSubTable(event)">
                    <div class="modal-body p-4 small">
                        <div class="mb-3">
                            <label class="form-label fw-bold mb-1">Judul Sub-Tabel / Indikator <span class="text-danger">*</span></label>
                            <input type="text" id="newSubTableTitle" class="form-control form-control-sm rounded-3 py-2 px-3 fw-semibold" placeholder="Contoh: Keberadaan Objek Wisata Desa" required>
                        </div>
                        <div>
                            <div class="d-flex align-items-center justify-content-between mb-1.5">
                                <label class="form-label fw-bold mb-0">Kolom Data <span class="text-danger">*</span></label>
                                <button type="button" onclick="addSubTableColumnRow()" class="btn btn-sm btn-outline-success rounded-pill px-2.5 py-0.5 fw-bold" style="font-size: 11px;">
                                    + Kolom
                                </button>
                            </div>
                            <div id="newSubTableColumnsList" class="d-flex flex-column gap-2"></div>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light py-2.5 px-4">
                        <button type="button" class="btn btn-sm btn-light border rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSubmitAddSubTable" class="btn btn-sm btn-emerald rounded-pill px-4 fw-bold">
                            <i class="bi bi-check2-circle me-1"></i>Simpan Sub-Tabel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- =========================================================================
         BOOTSTRAP MODAL: TAMBAH KOLOM PADA TABEL AKTIF
         ========================================================================= -->
    <div class="modal fade" id="modalAddPodesColumn" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 440px;">
            <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
                <div class="modal-header border-bottom py-3 px-4 bg-white">
                    <div>
                        <h6 class="modal-title fw-bold mb-0 text-dark" id="addColModalTitle">Tambah Kolom Tabel</h6>
                        <small class="text-muted" id="addColTargetSubtitle" style="font-size: 11px;">Tabel aktif</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form onsubmit="submitAddPodesColumn(event)">
                    <input type="hidden" id="editColKeyTarget" value="">
                    <div class="modal-body p-4 small">
                        <div class="mb-3">
                            <label class="form-label fw-bold mb-1">Nama Kolom <span class="text-danger">*</span></label>
                            <input type="text" id="newColumnLabel" class="form-control form-control-sm rounded-3 py-2 px-3 fw-semibold" placeholder="Contoh: Jumlah Homestay (Unit) / Status Jalan" required>
                        </div>
                        <div class="row g-2.5">
                            <div class="col" id="newColumnTypeWrap">
                                <label class="form-label fw-bold mb-1">Jenis Kolom</label>
                                <select id="newColumnType" onchange="onNewColumnTypeChange(this.value)" class="form-select form-select-sm rounded-3 py-2 px-2.5 fw-semibold">
                                    <option value="number">Angka Bulat</option>
                                    <option value="decimal">Desimal</option>
                                    <option value="percent">Persentase (%)</option>
                                    <option value="text">Teks / Kategori</option>
                                </select>
                            </div>
                            <div class="col-7" id="newColumnDefaultWrap">
                                <label class="form-label fw-bold mb-1">Nilai Awal (Default)</label>
                                <input type="text" id="newColumnDefault" class="form-control form-control-sm rounded-3 py-2 px-3 font-mono-num" value="0" placeholder="0">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light py-2.5 px-4">
                        <button type="button" class="btn btn-sm btn-light border rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" id="btnSubmitAddColumn" class="btn btn-sm btn-emerald rounded-pill px-4 fw-bold">
                            <i class="bi bi-check2-circle me-1"></i>Tambah Kolom
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
