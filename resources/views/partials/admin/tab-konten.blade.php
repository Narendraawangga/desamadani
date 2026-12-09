                <div id="tabContentGaleri" style="display: none;">
                    <!-- SUB-TAB SWITCHER: SECTION BERANDA (/portal) vs GALERI (/descan) -->
                    <div class="bento-card p-2.5 mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <div class="d-flex flex-wrap align-items-center gap-2">
                            <button type="button" id="btnSubTabShowcase" onclick="switchLayoutSubTab('showcase')" class="btn btn-sm btn-emerald rounded-pill px-3.5 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 12px;">
                                <i class="bi bi-layout-text-window-reverse"></i>
                                <span>Section Beranda (/portal)</span>
                                <span class="badge bg-white text-success rounded-pill font-mono-num" id="subTabShowcaseBadge" style="font-size: 10px;">{{ count($portalShowcaseList ?? []) }}</span>
                            </button>
                            <button type="button" id="btnSubTabGaleri" onclick="switchLayoutSubTab('galeri')" class="btn btn-sm btn-light border rounded-pill px-3.5 py-1.5 fw-semibold text-secondary d-inline-flex align-items-center gap-1.5" style="font-size: 12px;">
                                <i class="bi bi-images"></i>
                                <span>Galeri Desa Cantik (/descan)</span>
                                <span class="badge bg-secondary-subtle text-secondary rounded-pill font-mono-num" id="subTabGaleriBadge" style="font-size: 10px;">{{ count($descanGaleriList ?? []) }}</span>
                            </button>
                        </div>
                        <small class="text-muted px-2 d-none d-md-inline" style="font-size: 11px;">
                            Pilih bagian tampilan yang ingin ditambah, diubah, atau dihapus.
                        </small>
                    </div>

                    <!-- =================================================================
                         SUB-PANEL 1: SECTION BERANDA (/portal) - ZIG-ZAG SHOWCASE
                         ================================================================= -->
                    <div id="subPanelShowcase">
                        <!-- VIEW 1: DIREKTORI SECTION BERANDA -->
                        <div id="showcaseDirectoryView">
                            <div class="bento-card p-3 p-md-4 mb-3">
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                    <div class="min-w-0">
                                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                            <h5 class="fw-bold mb-0 text-dark">Section Cerita Wilayah — Beranda (/portal)</h5>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 font-mono-num" style="font-size: 11px;">
                                                <span id="showcaseHeaderCount">{{ count($portalShowcaseList ?? []) }}</span> Section
                                            </span>
                                        </div>
                                        <small class="text-muted d-block">
                                            Tambah, edit, atau hapus item foto &amp; cerita desa yang tampil zig-zag pada halaman utama <code>/portal</code>.
                                        </small>
                                    </div>

                                    <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                                        <a href="/portal" target="_blank" class="btn btn-sm btn-light border rounded-pill px-3 d-inline-flex align-items-center gap-1.5 text-secondary fw-semibold text-nowrap" style="height: 36px; font-size: 12px;">
                                            <i class="bi bi-box-arrow-up-right text-success"></i>
                                            <span>Lihat /portal</span>
                                        </a>
                                        <button type="button" onclick="resetPortalShowcaseData()" id="btnResetPortalShowcase" class="btn btn-sm btn-light border rounded-pill px-3 d-inline-flex align-items-center gap-1.5 text-danger fw-semibold text-nowrap" style="height: 36px; font-size: 12px;">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                            <span>Reset Default</span>
                                        </button>
                                        <button type="button" onclick="openNewShowcaseEditor()" class="btn btn-sm btn-emerald rounded-pill px-3.5 d-inline-flex align-items-center gap-1.5 fw-bold text-nowrap" style="height: 36px; font-size: 12px;">
                                            <i class="bi bi-plus-circle-fill"></i>
                                            <span>Tambah Section</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Grid Kartu Section Beranda -->
                            <div id="showcaseGridContainer" class="row g-3">
                                @foreach(($portalShowcaseList ?? []) as $sIdx => $sc)
                                    <div class="col-12 col-sm-6 col-xl-4 showcase-card-col" data-id="{{ $sc['id'] ?? '' }}">
                                        <div class="bento-card overflow-hidden h-100 d-flex flex-column">
                                            <div class="position-relative" style="aspect-ratio: 16/9; background: #0f172a;">
                                                <img src="{{ $sc['img'] ?? '/images/jadesta/danau_biru_walasiho.jpg' }}"
                                                     alt="{{ $sc['title'] ?? '' }}"
                                                     class="w-full h-full w-100 h-100 object-fit-cover"
                                                     onerror="this.src='/images/jadesta/danau_biru_walasiho.jpg'">
                                                <div class="position-absolute top-0 start-0 end-0 p-2.5 d-flex align-items-center justify-content-between gap-2">
                                                    <span class="badge bg-dark bg-opacity-75 text-white border border-white border-opacity-25 rounded-pill font-mono-num" style="font-size: 10px;">
                                                        Baris #{{ $sIdx + 1 }} · {{ ($sIdx % 2 === 0) ? 'Foto Kiri' : 'Foto Kanan' }}
                                                    </span>
                                                    @if(!empty($sc['watermark']))
                                                        <span class="badge bg-success text-white rounded-pill fw-bold text-truncate" style="font-size: 9.5px; max-width: 48%;">
                                                            {{ $sc['watermark'] }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between gap-2.5 bg-white">
                                                <div>
                                                    @if(!empty($sc['badge']))
                                                        <div class="text-uppercase fw-bold text-primary mb-1" style="font-size: 10px; letter-spacing: 0.4px;">{{ $sc['badge'] }}</div>
                                                    @endif
                                                    <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $sc['title'] ?? '' }}">{{ $sc['title'] ?? '-' }}</h6>
                                                    <p class="text-muted mb-0" style="font-size: 11.5px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $sc['desc'] ?? '' }}</p>
                                                </div>
                                                <div class="pt-2 border-top d-flex align-items-center gap-2">
                                                    <button type="button" onclick="editShowcaseById('{{ $sc['id'] ?? '' }}')" class="btn btn-sm btn-outline-success flex-grow-1 rounded-pill fw-bold py-1 d-flex align-items-center justify-content-center gap-1" style="font-size: 11.5px;">
                                                        <i class="bi bi-pencil-square"></i>
                                                        <span>Edit</span>
                                                    </button>
                                                    <button type="button" onclick="deleteShowcaseById('{{ $sc['id'] ?? '' }}')" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-2.5 py-1 d-flex align-items-center justify-content-center" style="font-size: 11.5px;" title="Hapus Section">
                                                        <i class="bi bi-trash3"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div id="showcaseEmptyState" class="bento-card p-5 text-center mt-3" style="display: {{ empty($portalShowcaseList) ? 'block' : 'none' }};">
                                <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                                    <i class="bi bi-layout-text-window-reverse fs-5"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-1">Belum Ada Item Section Beranda</h6>
                                <p class="text-muted small mb-3">Tambahkan section baru atau kembalikan ke 5 item bawaan.</p>
                                <button type="button" onclick="openNewShowcaseEditor()" class="btn btn-sm btn-emerald rounded-pill px-3.5 fw-bold">
                                    <i class="bi bi-plus-circle me-1"></i>Tambah Section
                                </button>
                            </div>
                        </div>

                        <!-- VIEW 2: EDITOR 2-KOLOM TAMBAH / EDIT SECTION BERANDA -->
                        <div id="showcaseEditorView" style="display: none;">
                            <div class="bento-card p-3 p-md-4 mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                                <div class="d-flex align-items-center gap-2.5">
                                    <button type="button" onclick="closeShowcaseEditor()" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold d-flex align-items-center gap-1.5">
                                        <i class="bi bi-arrow-left"></i>
                                        <span>Kembali</span>
                                    </button>
                                    <div>
                                        <h6 class="fw-bold mb-0 text-dark" id="showcaseEditorTitle">Tambah Section Beranda</h6>
                                        <small class="text-muted" style="font-size: 11px;">Perubahan langsung tersimpan ke halaman Beranda <code>/portal</code></small>
                                    </div>
                                </div>
                                <button type="button" onclick="closeShowcaseEditor()" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold" style="font-size: 12px;">
                                    Batal
                                </button>
                            </div>

                            <form id="formPortalShowcase" onsubmit="savePortalShowcaseData(event)" enctype="multipart/form-data">
                                <input type="hidden" id="editShowcaseId" value="">
                                <div class="row g-3">
                                    <div class="col-lg-7">
                                        <div class="bento-card p-3 p-md-4">
                                            <div class="row g-3">
                                                <div class="col-12">
                                                    <label class="form-label small fw-bold mb-1">Judul Section / Nama Desa <span class="text-danger">*</span></label>
                                                    <input type="text" id="editShowcaseTitle" class="form-control form-control-sm rounded-3" placeholder="Contoh: Desa Walasiho (Danau Biru)" required oninput="updateShowcaseLivePreview()">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold mb-1">Watermark Teks Latar</label>
                                                    <input type="text" id="editShowcaseWatermark" class="form-control form-control-sm rounded-3" placeholder="Contoh: Kecamatan Wawo" oninput="updateShowcaseLivePreview()">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold mb-1">Label Kecil (Opsional)</label>
                                                    <input type="text" id="editShowcaseBadge" class="form-control form-control-sm rounded-3" placeholder="Contoh: Ibukota Kabupaten" oninput="updateShowcaseLivePreview()">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label small fw-bold mb-1">Nuansa Glow Latar</label>
                                                    <select id="editShowcaseGlow" class="form-select form-select-sm rounded-3" onchange="updateShowcaseLivePreview()">
                                                        <option value="emerald">Emerald (Hijau)</option>
                                                        <option value="blue">Blue (Biru)</option>
                                                        <option value="teal">Teal (Toska)</option>
                                                        <option value="amber">Amber (Kuning Hangat)</option>
                                                        <option value="cyan">Cyan (Biru Langit)</option>
                                                    </select>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label small fw-bold mb-1">Deskripsi Singkat <span class="text-danger">*</span></label>
                                                    <textarea id="editShowcaseDesc" rows="3" class="form-control form-control-sm rounded-3" placeholder="Tuliskan deskripsi singkat potensi desa/wilayah..." required oninput="updateShowcaseLivePreview()"></textarea>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label small fw-bold mb-1">Unggah Foto Baru (JPG/PNG/WEBP, maks 4 MB)</label>
                                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                                        <label for="editShowcaseImgFile" class="btn btn-sm btn-outline-success rounded-pill px-3 fw-semibold mb-0" style="cursor: pointer;">
                                                            <i class="bi bi-cloud-arrow-up me-1"></i>Pilih File Foto
                                                        </label>
                                                        <input type="file" id="editShowcaseImgFile" accept=".jpg,.jpeg,.png,.webp" class="d-none" onchange="onShowcaseFileSelected(this)">
                                                        <span id="editShowcaseFileLabel" class="small text-muted">Belum ada berkas foto dipilih</span>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label small fw-bold mb-1">Atau URL / Path Gambar</label>
                                                    <input type="text" id="editShowcaseImgUrl" class="form-control form-control-sm rounded-3 font-mono-num" placeholder="/images/jadesta/danau_biru_walasiho.jpg" oninput="updateShowcaseLivePreview()">
                                                </div>
                                                <div class="col-12 pt-2 d-flex justify-content-end gap-2">
                                                    <button type="button" onclick="closeShowcaseEditor()" class="btn btn-sm btn-light border rounded-pill px-3.5 fw-semibold">Batal</button>
                                                    <button type="submit" id="btnSaveShowcase" class="btn btn-sm btn-emerald rounded-pill px-4 fw-bold">
                                                        <i class="bi bi-check2-circle me-1"></i>Simpan Section
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-5">
                                        <div class="bento-card p-3 p-md-4 h-100">
                                            <div class="small fw-bold text-uppercase text-muted mb-2" style="font-size: 11px;">Pratinjau Section Beranda</div>
                                            <div class="border rounded-4 overflow-hidden bg-white p-3">
                                                <div class="rounded-4 overflow-hidden mb-3" style="aspect-ratio: 4/3; background: #0f172a;">
                                                    <img id="showcasePreviewImg" src="/images/jadesta/danau_biru_walasiho.jpg" alt="Preview" class="w-100 h-100 object-fit-cover">
                                                </div>
                                                <div class="position-relative">
                                                    <div id="showcasePreviewWatermark" class="text-muted fst-italic" style="font-size: 12px; opacity: 0.7;">Kecamatan Wawo</div>
                                                    <h5 id="showcasePreviewTitle" class="fw-black text-dark mb-1 text-uppercase">Desa Walasiho (Danau Biru)</h5>
                                                    <span id="showcasePreviewBadge" class="badge bg-primary-subtle text-primary rounded-pill mb-2" style="display: none; font-size: 10px;"></span>
                                                    <p id="showcasePreviewDesc" class="text-muted small mb-0">Deskripsi singkat potensi desa akan tampil di sini.</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- =================================================================
                         SUB-PANEL 2: GALERI DESA CANTIK (/descan)
                         ================================================================= -->
                    <div id="subPanelGaleri" style="display: none;">
                    <!-- VIEW 1: DIREKTORI KARTU GALERI -->
                    <div id="galeriDirectoryView">
                        <div class="bento-card p-3 p-md-4 mb-3">
                            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 pb-3 mb-3 border-bottom">
                                <div class="min-w-0">
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <h5 class="fw-bold mb-0 text-dark">Manajemen Galeri Desa Cantik (/descan)</h5>
                                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 font-mono-num" style="font-size: 11px;">
                                            <span id="galeriHeaderCount">{{ count($descanGaleriList ?? []) }}</span> Foto
                                        </span>
                                    </div>
                                    <small class="text-muted d-block">
                                        Tambah, ubah, edit, atau hapus foto dokumentasi yang tampil di menu <strong>Galeri</strong> pada halaman <code>/descan</code>.
                                    </small>
                                </div>

                                <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                                    <a href="/descan" target="_blank" class="btn btn-sm btn-light border rounded-pill px-3 d-inline-flex align-items-center gap-1.5 text-secondary fw-semibold text-nowrap" style="height: 36px; font-size: 12px;">
                                        <i class="bi bi-box-arrow-up-right text-success"></i>
                                        <span>Lihat /descan</span>
                                    </a>
                                    <button type="button" onclick="resetDescanGaleriData()" id="btnResetDescanGaleri" class="btn btn-sm btn-light border rounded-pill px-3 d-inline-flex align-items-center gap-1.5 text-danger fw-semibold text-nowrap" style="height: 36px; font-size: 12px;">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                        <span>Reset Default</span>
                                    </button>
                                    <button type="button" onclick="openNewGaleriEditor()" class="btn btn-sm btn-emerald rounded-pill px-3.5 d-inline-flex align-items-center gap-1.5 fw-bold text-nowrap" style="height: 36px; font-size: 12px;">
                                        <i class="bi bi-plus-circle-fill"></i>
                                        <span>Tambah Foto Galeri</span>
                                    </button>
                                </div>
                            </div>

                            <!-- Pencarian & Filter Kategori -->
                            <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-between gap-2.5">
                                <div class="search-pill-box d-flex align-items-center px-3 gap-2" style="width: 100%; max-width: 340px;">
                                    <i class="bi bi-search text-muted flex-shrink-0" style="font-size: 13px;"></i>
                                    <input type="text" id="inputSearchGaleri" onkeyup="filterGaleriCards()" placeholder="Cari judul, desa, atau deskripsi..." class="form-control form-control-sm border-0 bg-transparent shadow-none p-0 text-dark" style="font-size: 12.5px;">
                                </div>
                                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                    <span class="text-muted small fw-semibold d-none d-md-inline" style="font-size: 11.5px;">Kategori:</span>
                                    <select id="filterGaleriCategory" onchange="filterGaleriCards()" class="form-select form-select-sm rounded-pill fw-semibold" style="width: auto; min-width: 190px; font-size: 12px;">
                                        <option value="all">Semua Kategori</option>
                                        <option value="pembinaan">Pembinaan BPS</option>
                                        <option value="potensi">Potensi &amp; Kakao</option>
                                        <option value="bahari">Pesona Bahari &amp; Alam</option>
                                        <option value="pelayanan">Pelayanan Desa</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Grid Kartu Galeri -->
                        <div id="galeriGridContainer" class="row g-3">
                            @foreach(($descanGaleriList ?? []) as $g)
                                @php
                                    $gCat = $g['cat'] ?? 'pembinaan';
                                    $gCatLabel = \App\Http\Controllers\AdminController::DESCAN_GALERI_CATEGORIES[$gCat] ?? 'Pembinaan BPS';
                                @endphp
                                <div class="col-12 col-sm-6 col-xl-4 col-xxl-3 galeri-card-col"
                                     data-id="{{ $g['id'] ?? '' }}"
                                     data-cat="{{ $gCat }}"
                                     data-search="{{ strtolower(($g['title'] ?? '') . ' ' . ($g['desc'] ?? '') . ' ' . ($g['desa'] ?? '') . ' ' . ($g['badge'] ?? '')) }}">
                                    <div class="bento-card overflow-hidden h-100 d-flex flex-column">
                                        <div class="position-relative" style="aspect-ratio: 16/9; background: #0f172a;">
                                            <img src="{{ $g['img'] ?? '/images/desa-cantik-hero.jpg' }}"
                                                 alt="{{ $g['title'] ?? '' }}"
                                                 class="w-100 h-100 object-fit-cover"
                                                 onerror="this.src='/images/desa-cantik-hero.jpg'">
                                            <div class="position-absolute top-0 start-0 end-0 p-2.5 d-flex align-items-center justify-content-between gap-2">
                                                <span class="badge bg-dark bg-opacity-75 text-white border border-white border-opacity-25 rounded-pill text-truncate" style="font-size: 10px; max-width: 55%;">
                                                    <i class="bi bi-geo-alt-fill text-emerald-300 me-1"></i>{{ $g['desa'] ?? '-' }}
                                                </span>
                                                <span class="badge bg-success text-white rounded-pill fw-bold text-truncate" style="font-size: 9.5px; max-width: 42%;">
                                                    {{ $g['badge'] ?? $gCatLabel }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between gap-2.5 bg-white">
                                            <div>
                                                <div class="text-uppercase fw-bold text-success mb-1" style="font-size: 10px; letter-spacing: 0.5px;">{{ $gCatLabel }}</div>
                                                <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $g['title'] ?? '' }}">{{ $g['title'] ?? '-' }}</h6>
                                                <p class="text-muted mb-0" style="font-size: 11.5px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">{{ $g['desc'] ?? '' }}</p>
                                            </div>
                                            <div class="pt-2 border-top d-flex align-items-center gap-2">
                                                <button type="button" onclick="editGaleriById('{{ $g['id'] ?? '' }}')" class="btn btn-sm btn-outline-success flex-grow-1 rounded-pill fw-bold py-1 d-flex align-items-center justify-content-center gap-1" style="font-size: 11.5px;">
                                                    <i class="bi bi-pencil-square"></i>
                                                    <span>Edit</span>
                                                </button>
                                                <button type="button" onclick="deleteGaleriById('{{ $g['id'] ?? '' }}')" class="btn btn-sm btn-outline-danger rounded-pill fw-bold px-2.5 py-1 d-flex align-items-center justify-content-center" style="font-size: 11.5px;" title="Hapus Foto">
                                                    <i class="bi bi-trash3"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div id="galeriEmptyState" class="bento-card p-5 text-center mt-3" style="display: none;">
                            <div class="rounded-circle bg-success-subtle text-success d-inline-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                                <i class="bi bi-images fs-5"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-1">Belum Ada Foto Galeri yang Sesuai</h6>
                            <p class="text-muted small mb-3">Ubah kata kunci pencarian atau tambahkan foto dokumentasi baru.</p>
                            <button type="button" onclick="openNewGaleriEditor()" class="btn btn-sm btn-emerald rounded-pill px-3.5 fw-bold">
                                <i class="bi bi-plus-circle me-1"></i>Tambah Foto Galeri
                            </button>
                        </div>
                    </div>

                    <!-- VIEW 2: EDITOR 2-KOLOM TAMBAH / EDIT FOTO GALERI -->
                    <div id="galeriEditorView" style="display: none;">
                        <div class="bento-card p-3 p-md-4 mb-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2.5">
                                <button type="button" onclick="closeGaleriEditor()" class="btn btn-sm btn-light border rounded-pill px-3 fw-semibold d-flex align-items-center gap-1.5">
                                    <i class="bi bi-arrow-left"></i>
                                    <span>Kembali</span>
                                </button>
                                <div class="ps-2 border-start">
                                    <h6 class="fw-bold mb-0" id="galeriEditorTitle">Tambah Foto Galeri</h6>
                                    <small class="text-muted" style="font-size: 11px;">Perubahan langsung tersinkron ke modal Galeri halaman <code>/descan</code></small>
                                </div>
                            </div>
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1.5 fw-semibold" style="font-size: 11px;">
                                <i class="bi bi-broadcast me-1"></i>Sinkron Real-Time
                            </span>
                        </div>

                        <form id="formGaleriEditor" onsubmit="saveGaleriEditorData(event)" enctype="multipart/form-data">
                            <input type="hidden" id="editGaleriId" value="">
                            <div class="row g-3 align-items-stretch">
                                <!-- Kolom Kiri: Live Preview Kartu + Upload/Picker Foto -->
                                <div class="col-lg-4">
                                    <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                                        <div>
                                            <div class="d-flex align-items-center justify-content-between mb-3">
                                                <span class="text-uppercase fw-bold text-muted" style="font-size: 10.5px; letter-spacing: 0.7px;">Live Preview Kartu</span>
                                                <span class="badge bg-light text-secondary border font-mono-num" style="font-size: 10px;">/descan #galeri</span>
                                            </div>

                                            <div class="border rounded-4 overflow-hidden bg-white shadow-sm">
                                                <div class="position-relative" style="aspect-ratio: 16/9; background: #0f172a;">
                                                    <img id="galeriPreviewImg" src="/images/desa-cantik-hero.jpg" alt="Preview Foto Galeri" class="w-100 h-100 object-fit-cover" onerror="this.src='/images/desa-cantik-hero.jpg'">
                                                    <div class="position-absolute top-0 start-0 end-0 p-2.5 d-flex align-items-center justify-content-between gap-2">
                                                        <span class="badge bg-dark bg-opacity-75 text-white rounded-pill text-truncate" style="font-size: 10px; max-width: 55%;" id="galeriPreviewDesa">Desa Kamisi</span>
                                                        <span class="badge bg-success text-white rounded-pill fw-bold text-truncate" style="font-size: 9.5px; max-width: 42%;" id="galeriPreviewBadge">Pembinaan BPS</span>
                                                    </div>
                                                </div>
                                                <div class="p-3">
                                                    <div class="text-uppercase fw-bold text-success mb-1" style="font-size: 10px;" id="galeriPreviewCat">Pembinaan BPS</div>
                                                    <div class="fw-bold text-dark text-truncate" style="font-size: 13px;" id="galeriPreviewTitle">Judul Foto Dokumentasi</div>
                                                    <div class="text-muted mt-1" style="font-size: 11px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" id="galeriPreviewDesc">Deskripsi singkat kegiatan atau potensi desa...</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-3 pt-3 border-top">
                                            <input type="file" id="editGaleriImgFile" accept="image/jpeg,image/png,image/webp" onchange="previewGaleriPhotoFile(this)" class="d-none">
                                            <label for="editGaleriImgFile" class="btn btn-sm btn-outline-success w-100 rounded-pill fw-bold py-2 d-flex align-items-center justify-content-center gap-2 mb-2" style="cursor: pointer;">
                                                <i class="bi bi-cloud-arrow-up-fill"></i>
                                                <span>Upload Foto Baru (Max 4 MB)</span>
                                            </label>
                                            <div class="text-center text-muted font-mono-num mb-2 text-truncate" style="font-size: 10.5px;" id="editGaleriFileLabel">Belum ada berkas foto dipilih</div>

                                            <div class="mb-2">
                                                <select id="editGaleriImgPicker" onchange="selectGaleriPickerPhoto(this.value)" class="form-select form-select-sm rounded-pill">
                                                    <option value="">Atau pilih foto aset server...</option>
                                                    @foreach(($descanGaleriImagePicker ?? []) as $imgPath)
                                                        <option value="{{ $imgPath }}">{{ ltrim(str_replace('/images/', '', $imgPath), '/') }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <label class="form-label fw-semibold mb-1" style="font-size: 11px;">Atau Path / URL Gambar Manual</label>
                                            <input type="text" id="editGaleriImgUrl" oninput="updateGaleriLivePreview()" class="form-control form-control-sm font-mono-num" placeholder="https://... atau /images/descan/galeri/...">
                                        </div>
                                    </div>
                                </div>

                                <!-- Kolom Kanan: Form Detail Galeri -->
                                <div class="col-lg-8">
                                    <div class="bento-card p-4 h-100 d-flex flex-column justify-content-between">
                                        <div class="small">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Judul Foto Dokumentasi <span class="text-danger">*</span></label>
                                                <input type="text" id="editGaleriTitle" oninput="updateGaleriLivePreview()" required maxlength="160" class="form-control fw-bold" placeholder="Contoh: Bimbingan Teknis Agen Statistik Desa Kamisi">
                                            </div>

                                            <div class="row g-3 mb-3">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Kategori Galeri <span class="text-danger">*</span></label>
                                                    <select id="editGaleriCat" onchange="onGaleriCategoryChange()" class="form-select fw-bold" required>
                                                        <option value="pembinaan">Pembinaan BPS</option>
                                                        <option value="potensi">Potensi &amp; Kakao</option>
                                                        <option value="bahari">Pesona Bahari &amp; Alam</option>
                                                        <option value="pelayanan">Pelayanan Desa</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Label Badge Kartu</label>
                                                    <input type="text" id="editGaleriBadge" oninput="updateGaleriLivePreview()" maxlength="60" class="form-control" placeholder="Contoh: Pembinaan BPS / Potensi Kakao">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Desa / Kecamatan / Lokasi <span class="text-danger">*</span></label>
                                                <input type="text" id="editGaleriDesa" list="descanDesaPresets" oninput="updateGaleriLivePreview()" required maxlength="100" class="form-control fw-semibold" placeholder="Contoh: Desa Kamisi atau Kec. Kodeoha">
                                                <datalist id="descanDesaPresets">
                                                    <option value="Desa Kamisi"></option>
                                                    <option value="Desa Koroha"></option>
                                                    <option value="Kel. Mala-Mala"></option>
                                                    <option value="Desa Lapolu"></option>
                                                    <option value="Desa Tanggeawo"></option>
                                                    <option value="Desa Mattiro Bulu"></option>
                                                    <option value="Kec. Kodeoha"></option>
                                                    <option value="Kec. Tiwu"></option>
                                                    <option value="Kab. Kolaka Utara"></option>
                                                </datalist>
                                            </div>

                                            <div class="mb-2">
                                                <label class="form-label fw-bold">Deskripsi Singkat <span class="text-danger">*</span></label>
                                                <textarea id="editGaleriDesc" oninput="updateGaleriLivePreview()" rows="4" required maxlength="600" class="form-control" placeholder="Tuliskan penjelasan ringkas mengenai kegiatan pembinaan, potensi desa, atau pelayanan pada foto ini..."></textarea>
                                            </div>
                                        </div>

                                        <div class="pt-3 mt-4 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                                            <small class="text-muted">Pastikan judul, lokasi, dan foto sudah sesuai sebelum menyimpan.</small>
                                            <div class="d-flex align-items-center gap-2">
                                                <button type="button" onclick="closeGaleriEditor()" class="btn btn-sm btn-light border rounded-pill px-3.5 py-1.5 fw-semibold">Batal</button>
                                                <button type="submit" id="btnSaveGaleriEditor" class="btn btn-sm btn-emerald rounded-pill px-4 py-1.5 fw-bold">
                                                    <i class="bi bi-check2-circle me-1"></i>Simpan Foto Galeri
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    </div>
                </div>
