            <div id="masterTabContent-output" class="hidden space-y-6">
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#EFF6FF] text-[#156EB6] font-extrabold text-[10px] uppercase tracking-wider mb-1">
                                <i class="bi bi-database-check"></i> Dapat Diinput oleh Master Admin BPS &amp; Admin Desa
                            </div>
                            <h3 class="text-lg font-black text-slate-900">4. Produk Desa (Publikasi, Tabel &amp; Infografis)</h3>
                            <p class="text-xs text-slate-500">Kelola <strong>Publikasi</strong>, input langsung <strong>Tabel Data Per Dusun</strong> per desa, dan unggah <strong>Infografis</strong> agar tampil di dropdown menu <strong>Produk</strong>.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if(!$isVillageOperator)
                            <select id="admOutputDesaSwitch" onchange="onAdminOutputScopeChanged(this.value)" class="px-3 py-1.5 rounded-xl border border-[#BFDBFE] bg-[#F1F6FA] text-xs font-bold text-[#125488]">
                                <option value="__global__">Semua 6 Desa (Terbitan Master Admin BPS)</option>
                                <option value="kamisi">Desa Kamisi (Kodeoha)</option>
                                <option value="koroha">Desa Koroha (Kodeoha)</option>
                                <option value="malamala">Kelurahan Mala-Mala (Kodeoha)</option>
                                <option value="lapolu">Desa Lapolu (Tiwu)</option>
                                <option value="tanggeawo">Desa Tanggeawo (Tiwu)</option>
                                <option value="mattirobulu">Desa Mattiro Bulu (Tiwu)</option>
                            </select>
                            @endif
                            <span id="admOutputDesaBadge" class="px-3 py-1 rounded-full bg-[#EFF6FF] text-[#1A75BB] font-bold text-xs">Desa Kamisi</span>
                        </div>
                    </div>

                    <!-- 3 Sub-Menu Pills inside Produk -->
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="selectAdminOutputSub('publikasi')" id="outSubBtn-publikasi" class="out-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#1A75BB] text-white cursor-pointer inline-flex items-center gap-1.5">
                            <i class="bi bi-journal-bookmark-fill"></i>
                            <span>1. Publikasi</span>
                        </button>
                        <button type="button" onclick="selectAdminOutputSub('tabel')" id="outSubBtn-tabel" class="out-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer inline-flex items-center gap-1.5">
                            <i class="bi bi-table"></i>
                            <span>2. Tabel (Data Per Dusun)</span>
                        </button>
                        <button type="button" onclick="selectAdminOutputSub('infografis')" id="outSubBtn-infografis" class="out-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer inline-flex items-center gap-1.5">
                            <i class="bi bi-file-earmark-richtext-fill"></i>
                            <span>3. Infografis</span>
                        </button>
                    </div>

                    <!-- SUB-PANEL 1: PUBLIKASI -->
                    <div id="admProdukSubPanel-publikasi" class="space-y-4 text-xs">
                        <form onsubmit="saveAdminProdukPublikasiForm(event)" class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-[#F1F6FA] p-5 rounded-2xl border border-[#BFDBFE]">
                            <input type="hidden" id="admPubEditIdx" value="">
                            <div class="md:col-span-2 flex items-center justify-between">
                                <span id="admPubFormModeLabel" class="font-extrabold text-[#156EB6]">Tambah Dokumen Publikasi Baru</span>
                                <button type="button" id="admPubCancelEditBtn" onclick="resetAdminProdukPublikasiForm()" class="hidden px-3 py-1 rounded-lg bg-white border border-slate-300 text-slate-700 font-bold cursor-pointer">Batal Edit</button>
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Judul Publikasi</label>
                                <input type="text" id="admPubTitle" required placeholder="Contoh: Monografi Desa Kamisi 2026" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Kategori</label>
                                    <select id="admPubCategory" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                        <option value="Monografi Desa">Monografi Desa</option>
                                        <option value="Statistik Makro">Statistik Makro</option>
                                        <option value="Buku Pedoman">Buku Pedoman</option>
                                        <option value="Berita Resmi Statistik">Berita Resmi Statistik</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Tahun / Edisi</label>
                                    <input type="text" id="admPubYear" value="2026" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block font-bold text-slate-700 mb-1">File Dokumen Publikasi (PDF / Word)</label>
                                <div class="flex flex-wrap items-center gap-2">
                                    <input type="hidden" id="admPubFileUrl">
                                    <div id="admPubFileStatus" class="flex-1 min-w-[220px] px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-500 font-medium">Belum ada file dipilih</div>
                                    <label class="px-3.5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shrink-0 transition">
                                        <i class="bi bi-cloud-upload-fill"></i>
                                        <span>Unggah File PDF/Dokumen</span>
                                        <input type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx" class="hidden" onchange="uploadDescanProdukAsset(this, 'admPubFileUrl')">
                                    </label>
                                </div>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block font-bold text-slate-700 mb-1">Ringkasan Publikasi</label>
                                <textarea id="admPubSummary" rows="2" placeholder="Ringkasan isi publikasi atau indikator utama..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-medium"></textarea>
                            </div>
                            <div class="md:col-span-2 flex justify-end">
                                <button type="submit" id="admPubSubmitBtn" class="px-6 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow cursor-pointer">
                                    + Simpan Publikasi ke Database
                                </button>
                            </div>
                        </form>
                        <div id="admProdukPublikasiList" class="grid grid-cols-1 md:grid-cols-2 gap-3"></div>
                    </div>

                    <!-- SUB-PANEL 2: TABEL (DATA PER DUSUN DINAMIS + LAMPIRAN FILE) -->
                    <div id="admProdukSubPanel-tabel" class="hidden space-y-5 text-xs">
                        <div class="space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h5 class="font-extrabold text-slate-800 text-sm">Daftar Tabel Data Per Dusun Tersimpan</h5>
                                    <p class="text-[11px] text-slate-500">Klik <strong>+ Tambah Tabel Baru</strong> untuk membuat tabel baru, atau klik <strong>Edit</strong> pada salah satu kartu untuk mengubahnya tanpa menimpa data lain.</p>
                                </div>
                                <button type="button" onclick="openAdminDusunCreateForm()" class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow-xs cursor-pointer inline-flex items-center gap-1.5">
                                    <i class="bi bi-plus-circle-fill"></i><span>+ Tambah Tabel Baru</span>
                                </button>
                            </div>
                            <div id="admProdukDusunTablesList" class="grid grid-cols-1 md:grid-cols-2 gap-3"></div>
                        </div>

                        <form id="admDusunFormCard" onsubmit="saveAdminDusunTableForm(event)" class="hidden bg-[#F1F6FA] p-5 rounded-2xl border-2 border-[#BFDBFE] space-y-4">
                            <input type="hidden" id="admDusunEditIdx" value="">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span id="admDusunFormModeLabel" class="text-sm font-black text-[#156EB6]">Tambah Tabel Data Per Dusun Baru</span>
                                    <p class="text-[11px] text-slate-600 mt-0.5">Buat judul tabel, atur nama/jumlah kolom Dusun, isi data tiap kategori baris, dan total dihitung otomatis untuk tampilan publik <strong>Produk &rarr; Tabel</strong>.</p>
                                </div>
                                <button type="button" id="admDusunCancelEditBtn" onclick="resetAdminDusunTableForm()" class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 font-bold cursor-pointer">Tutup / Batal</button>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-3">
                                <div class="lg:col-span-2">
                                    <label class="block font-bold text-slate-700 mb-1">Judul Lengkap Tabel (Header)</label>
                                    <input type="text" id="admDusunTitle" required placeholder="Contoh: Jumlah Penduduk yang Bekerja Berdasarkan Jenis Pekerjaan di Desa Kamisi, 2026" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Judul Singkat (Dropdown)</label>
                                    <input type="text" id="admDusunShortTitle" placeholder="Contoh: Penduduk Menurut Pekerjaan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div class="grid grid-cols-2 gap-2">
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Kolom Kategori</label>
                                        <input type="text" id="admDusunRowHeader" oninput="renderAdminDusunBuilderMatrix()" value="Jenis Pekerjaan" placeholder="Jenis Pekerjaan" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Tahun</label>
                                        <input type="text" id="admDusunYear" value="2026" placeholder="2026" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                    </div>
                                </div>
                            </div>

                            <!-- Pengaturan Kolom Dusun -->
                            <div class="bg-white p-3.5 rounded-xl border border-[#BFDBFE] space-y-2.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-extrabold text-slate-800">Daftar Kolom Dusun</span>
                                    <button type="button" onclick="addAdminDusunColumn()" class="px-3 py-1.5 rounded-lg bg-[#EFF6FF] hover:bg-[#DBEAFE] text-[#1A75BB] border border-[#BFDBFE] font-bold cursor-pointer inline-flex items-center gap-1">
                                        <i class="bi bi-plus-circle"></i><span>+ Tambah Dusun</span>
                                    </button>
                                </div>
                                <div id="admDusunColumnsContainer" class="flex flex-wrap gap-2"></div>
                            </div>

                            <!-- Tabel Matriks Input Per Dusun -->
                            <div class="space-y-2.5">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <span class="font-extrabold text-slate-800">Isian Data Per Dusun &amp; Kalkulasi Total Otomatis</span>
                                    <button type="button" onclick="addAdminDusunRow()" class="px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 font-bold cursor-pointer inline-flex items-center gap-1">
                                        <i class="bi bi-plus-lg"></i><span>+ Tambah Baris Kategori</span>
                                    </button>
                                </div>
                                <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
                                    <table class="w-full text-left text-xs border-collapse">
                                        <thead id="admDusunMatrixHead" class="bg-[#156EB6] text-white text-[11px] font-bold"></thead>
                                        <tbody id="admDusunMatrixBody" class="divide-y divide-slate-100"></tbody>
                                        <tfoot id="admDusunMatrixFoot" class="bg-[#EFF6FF] font-extrabold text-slate-900 border-t-2 border-[#BFDBFE]"></tfoot>
                                    </table>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-end gap-2 pt-1">
                                <button type="button" onclick="downloadAdminDusunDraftExcel()" class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-emerald-800 border border-emerald-300 font-bold cursor-pointer inline-flex items-center gap-1.5">
                                    <i class="bi bi-file-earmark-excel"></i><span>Download Excel (.xlsx)</span>
                                </button>
                                <button type="submit" id="admDusunSubmitBtn" class="px-6 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow cursor-pointer inline-flex items-center gap-1.5">
                                    <i class="bi bi-save"></i><span>+ Simpan Tabel Data Per Dusun</span>
                                </button>
                            </div>
                        </form>

                        <div class="bg-[#FAFCFF] p-4 rounded-2xl border border-[#BFDBFE] space-y-3">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <h5 class="font-extrabold text-slate-800">Baca Dokumen Excel (.xlsx / .csv) &amp; Pilih Kolom</h5>
                                    <p class="text-[11px] text-slate-500">Unggah template Anda sendiri lewat <strong>Unggah Template</strong>, unduh lewat <strong>Download Template</strong>, atau unggah Excel terisi lewat <strong>Baca File Excel</strong> untuk memilih/mengurangi kolom sebelum masuk ke tabel.</p>
                                    <div id="admDusunTemplateStatusPill" class="mt-1.5 text-[11px] font-semibold text-slate-600">Template aktif: Bawaan Sistem</div>
                                </div>
                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    <label class="px-3.5 py-2 rounded-xl bg-white hover:bg-[#EFF6FF] text-[#1A75BB] border border-[#BFDBFE] font-bold cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                                        <i class="bi bi-cloud-arrow-up"></i>
                                        <span>Unggah Template</span>
                                        <input type="file" accept=".xlsx,.xls,.csv" class="hidden" onchange="uploadDescanDusunTemplateFile(this)">
                                    </label>
                                    <button type="button" onclick="downloadDescanDusunTemplateExcel()" class="px-3.5 py-2 rounded-xl bg-white hover:bg-[#EFF6FF] text-[#1A75BB] border border-[#BFDBFE] font-bold cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                                        <i class="bi bi-download"></i>
                                        <span>Download Template (.xlsx)</span>
                                    </button>
                                    <label class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                                        <i class="bi bi-file-earmark-spreadsheet"></i>
                                        <span>Baca File Excel (.xlsx / .csv)</span>
                                        <input type="file" accept=".xlsx,.csv" class="hidden" onchange="uploadAndPreviewDescanExcel(this)">
                                    </label>
                                </div>
                            </div>

                            <div id="admDusunExcelReaderBox" class="hidden bg-white p-4 rounded-2xl border border-[#BFDBFE] space-y-4">
                                <div class="flex flex-wrap items-center justify-between gap-3 pb-3 border-b border-slate-100">
                                    <div>
                                        <span class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#156EB6] text-[10px] font-extrabold uppercase">Pratinjau Dokumen</span>
                                        <div id="admDusunExcelFilename" class="font-black text-slate-900 text-sm mt-1">Dokumen.xlsx</div>
                                    </div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <select id="admDusunExcelSheetSelect" onchange="switchDescanExcelPreviewSheet()" class="px-3 py-1.5 rounded-xl border border-slate-300 bg-slate-50 font-bold text-slate-800"></select>
                                        <button type="button" onclick="closeDescanExcelReader()" class="px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold cursor-pointer">Tutup</button>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3 items-end">
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Kolom Kategori (Baris)</label>
                                        <select id="admDusunExcelKeyCol" onchange="renderDescanExcelColumnCheckboxes(); renderDescanExcelPreviewTable();" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold"></select>
                                    </div>
                                    <div class="md:col-span-2 flex flex-wrap items-center justify-between gap-2 pb-1">
                                        <label class="inline-flex items-center gap-2 font-semibold text-slate-700 cursor-pointer">
                                            <input type="checkbox" id="admDusunExcelSkipTotalRow" checked onchange="renderDescanExcelPreviewTable()" class="rounded border-slate-300 text-[#1A75BB]">
                                            <span>Abaikan baris "Total / Jumlah" dari Excel (total dihitung ulang otomatis)</span>
                                        </label>
                                        <div class="flex items-center gap-1.5">
                                            <button type="button" onclick="toggleAllDescanExcelCols(true)" class="px-2.5 py-1 rounded-lg bg-[#EFF6FF] text-[#1A75BB] font-bold cursor-pointer">Pilih Semua</button>
                                            <button type="button" onclick="toggleAllDescanExcelCols(false)" class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-600 font-bold cursor-pointer">Hapus Centang</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-1.5">
                                    <div class="font-bold text-slate-700">Pilih Kolom Nilai yang Akan Diambil (hapus centang untuk mengurangi kolom):</div>
                                    <div id="admDusunExcelColCheckboxes" class="flex flex-wrap gap-2"></div>
                                </div>

                                <div class="overflow-x-auto rounded-xl border border-slate-200 max-h-72 overflow-y-auto">
                                    <table class="w-full text-left text-xs border-collapse">
                                        <thead id="admDusunExcelPreviewHead" class="bg-slate-800 text-white text-[11px] font-bold sticky top-0"></thead>
                                        <tbody id="admDusunExcelPreviewBody" class="divide-y divide-slate-100"></tbody>
                                    </table>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-2 pt-1">
                                    <span id="admDusunExcelPreviewInfo" class="text-[11px] text-slate-500 font-semibold"></span>
                                    <button type="button" onclick="applyDescanExcelPreviewToBuilder()" class="px-5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow cursor-pointer inline-flex items-center gap-1.5">
                                        <i class="bi bi-check2-circle"></i><span>Terapkan Kolom Terpilih ke Editor Tabel</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SUB-PANEL 3: INFOGRAFIS -->
                    <div id="admProdukSubPanel-infografis" class="hidden space-y-4 text-xs">
                        <form onsubmit="saveAdminProdukInfografisForm(event)" class="bg-[#F1F6FA] p-5 rounded-2xl border border-[#BFDBFE] space-y-4">
                            <input type="hidden" id="admInfoEditIdx" value="">
                            <div class="flex items-center justify-between">
                                <span id="admInfoFormModeLabel" class="font-extrabold text-[#156EB6]">Tambah Infografis Baru</span>
                                <button type="button" id="admInfoCancelEditBtn" onclick="resetAdminProdukInfografisForm()" class="hidden px-3 py-1 rounded-lg bg-white border border-slate-300 text-slate-700 font-bold cursor-pointer">Batal Edit</button>
                            </div>
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                                <!-- Kolom Kiri: Semua Input Tersusun Rapat -->
                                <div class="lg:col-span-7 space-y-3.5">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block font-bold text-slate-700 mb-1">Judul Infografis</label>
                                            <input type="text" id="admInfoTitle" required placeholder="Contoh: Leaflet Infografis Profil Desa Kamisi 2026" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                        </div>
                                        <div>
                                            <label class="block font-bold text-slate-700 mb-1">Kategori Infografis</label>
                                            <select id="admInfoCategory" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                                <option value="Leaflet Lipat Tiga">Leaflet Lipat Tiga</option>
                                                <option value="Infografis Demografi">Infografis Demografi</option>
                                                <option value="Infografis Potensi Desa">Infografis Potensi Desa</option>
                                                <option value="Infografis PODES">Infografis PODES</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="space-y-1.5">
                                        <label class="block font-bold text-slate-700">File Infografis (Gambar PNG/JPG/WEBP atau PDF)</label>
                                        <p class="text-[11px] text-slate-500">Pilih 1 file saja berupa gambar (PNG/JPG/WEBP) atau dokumen PDF.</p>
                                        <div class="flex flex-wrap items-center gap-2 pt-0.5">
                                            <input type="hidden" id="admInfoImgUrl">
                                            <input type="hidden" id="admInfoFileUrl">
                                            <div id="admInfoUnifiedStatus" class="flex-1 min-w-[160px] px-3.5 py-2.5 rounded-xl border border-slate-200 bg-white text-slate-500 font-medium truncate">Belum ada file dipilih</div>
                                            <button type="button" id="admInfoClearBtn" onclick="clearInfografisUpload()" class="hidden px-2.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold cursor-pointer shrink-0">Hapus</button>
                                            <label class="px-4 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shrink-0">
                                                <i class="bi bi-cloud-upload-fill"></i><span>Unggah Gambar / PDF</span>
                                                <input type="file" id="admInfoUnifiedFileInput" accept=".png,.jpg,.jpeg,.webp,.pdf,image/*,application/pdf" class="hidden" onchange="uploadInfografisUnifiedAsset(this)">
                                            </label>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Deskripsi Infografis</label>
                                        <textarea id="admInfoSummary" rows="2" placeholder="Penjelasan singkat isi infografis..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-medium"></textarea>
                                    </div>
                                </div>

                                <!-- Kolom Kanan: Pratinjau A4 Sejajar -->
                                <div class="lg:col-span-5 rounded-xl border border-[#BFDBFE] bg-white flex flex-col items-center justify-center p-4 gap-2">
                                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Pratinjau A4</span>
                                    <div class="aspect-[210/297] h-60 rounded-lg overflow-hidden border border-slate-200 bg-slate-50 flex items-center justify-center p-1.5 shadow-2xs">
                                        <img id="admInfoImgPreview" src="/images/desa/kamisi.jpg" alt="Preview Infografis" class="w-full h-full object-contain rounded">
                                        <iframe id="admInfoPdfPreview" src="about:blank" title="Pratinjau PDF Infografis" class="hidden w-full h-full border-0 rounded bg-white"></iframe>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-end pt-1">
                                <button type="submit" id="admInfoSubmitBtn" class="px-6 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow cursor-pointer">
                                    + Simpan Infografis ke Database
                                </button>
                            </div>
                        </form>
                        <div id="admProdukInfografisList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"></div>
                    </div>
                </div>
            </div>
