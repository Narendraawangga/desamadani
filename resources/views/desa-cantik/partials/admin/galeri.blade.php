            <div id="masterTabContent-galeri" class="hidden space-y-6">
                <!-- BLOK A: GALERI DOKUMENTASI & POTENSI DESA CANTIK (/descan - PER SUB JUDUL & DATABASE) -->
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#EFF6FF] text-[#156EB6] font-extrabold text-[10px] uppercase tracking-wider mb-1">
                                <i class="bi bi-database-check"></i> Terintegrasi Database &amp; Halaman Galeri Publik
                            </div>
                            <h3 class="text-lg font-black text-slate-900">Upload Foto Galeri Sesuai Sub Judul</h3>
                            <p class="text-xs text-slate-500">Pilih sub judul kategori (<strong>Pembinaan BPS</strong>, <strong>Potensi &amp; Kakao</strong>, <strong>Pesona Bahari &amp; Alam</strong>, <strong>Pelayanan Desa</strong>) lalu unggah gambar langsung ke database.</p>
                        </div>
                        <a href="/descan" target="_blank" class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-bold inline-flex items-center gap-1.5 shrink-0 transition">
                            <i class="bi bi-box-arrow-up-right"></i>
                            <span>Lihat Portal Galeri</span>
                        </a>
                    </div>

                    <!-- Form Upload Gambar Sesuai Sub Judul -->
                    <form id="portalGaleriUploadForm" onsubmit="savePortalDescanGaleriForm(event)" class="grid grid-cols-1 lg:grid-cols-12 gap-4 text-xs bg-[#F1F6FA] p-4 rounded-2xl border border-[#BFDBFE]">
                        <input type="hidden" id="portalGalEditId" value="">
                        <input type="hidden" id="portalGalCat" value="pembinaan">

                        <div class="lg:col-span-12 flex flex-wrap items-center justify-between gap-2 pb-1 border-b border-[#BFDBFE]/60">
                            <span id="portalGalFormModeLabel" class="font-extrabold text-[#156EB6]">Upload Foto Baru ke Sub Judul: Pembinaan BPS</span>
                            <button type="button" id="portalGalCancelEditBtn" onclick="resetPortalDescanGaleriForm()" class="hidden px-3 py-1 rounded-lg bg-white border border-slate-300 text-slate-700 font-bold cursor-pointer">
                                Batal Edit
                            </button>
                        </div>

                        <!-- Kolom Kiri: Semua Input -->
                        <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Desa / Wilayah</label>
                                @if($isVillageOperator)
                                    <input type="text" id="portalGalDesa" value="{{ $activeDesaInfo['nama'] }}" readonly class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-slate-100 font-semibold text-slate-700">
                                    <input type="hidden" id="portalGalDesaKey" value="{{ $lockedDesaSlug }}">
                                @else
                                    <select id="portalGalDesa" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold" required>
                                        <option value="Desa Kamisi">Desa Kamisi (Kodeoha)</option>
                                        <option value="Desa Koroha">Desa Koroha (Kodeoha)</option>
                                        <option value="Kel. Mala-Mala">Kel. Mala-Mala (Kodeoha)</option>
                                        <option value="Desa Lapolu">Desa Lapolu (Tiwu)</option>
                                        <option value="Desa Tanggeawo">Desa Tanggeawo (Tiwu)</option>
                                        <option value="Desa Mattiro Bulu">Desa Mattiro Bulu (Tiwu)</option>
                                        <option value="Kec. Kodeoha">Kec. Kodeoha</option>
                                        <option value="Kec. Tiwu">Kec. Tiwu</option>
                                        <option value="Kolaka Utara">Kab. Kolaka Utara</option>
                                    </select>
                                    <input type="hidden" id="portalGalDesaKey" value="">
                                @endif
                            </div>

                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Label Badge (Opsional)</label>
                                <input type="text" id="portalGalBadge" placeholder="Otomatis mengikuti sub judul" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-bold text-slate-700 mb-1">Judul Foto / Dokumentasi</label>
                                <input type="text" id="portalGalTitle" required placeholder="Contoh: Pelatihan Literasi Statistik Desa" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                            </div>

                            <div class="sm:col-span-2 space-y-1.5">
                                <div class="flex items-center justify-between gap-2">
                                    <label class="block font-bold text-slate-700">URL / Path Foto (atau Upload dari Tombol di Samping)</label>
                                    <span id="portalGalFileNameLabel" class="text-[11px] font-semibold text-slate-600">Belum ada file dipilih</span>
                                </div>
                                <input type="text" id="portalGalImgUrl" oninput="if(this.value.trim()) document.getElementById('portalGalImgPreview').src = this.value.trim()" placeholder="Tempel URL / path gambar (/images/desa/...)" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-mono">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block font-bold text-slate-700 mb-1">Deskripsi Singkat Foto</label>
                                <textarea id="portalGalDesc" rows="2" required placeholder="Jelaskan kegiatan atau potensi desa pada foto ini..." class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-medium"></textarea>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Preview Foto & Tombol Upload + Simpan -->
                        <div class="lg:col-span-4 flex flex-col justify-between gap-3">
                            <div class="flex-1 min-h-[180px] rounded-xl overflow-hidden border border-[#BFDBFE] bg-white flex flex-col items-center justify-center p-2">
                                <img id="portalGalImgPreview" src="/images/desa/{{ $isVillageOperator ? $lockedDesaSlug : 'kamisi' }}.jpg" alt="Preview Upload" class="max-w-full max-h-48 w-auto h-auto object-contain rounded-lg">
                            </div>
                            <div class="flex flex-wrap items-center justify-end gap-2">
                                <label class="px-3.5 py-2 rounded-xl bg-white hover:bg-sky-50 text-[#1A75BB] border border-[#1A75BB] font-bold cursor-pointer inline-flex items-center justify-center gap-1.5 shrink-0 transition">
                                    <i class="bi bi-cloud-arrow-up-fill"></i>
                                    <span>Upload Gambar</span>
                                    <input type="file" id="portalGalImgFile" accept="image/*" class="hidden" onchange="previewPortalGaleriUploadFile(this)">
                                </label>
                                <button type="submit" id="portalGalSubmitBtn" class="px-5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center justify-center gap-1.5 shadow-xs shrink-0 transition">
                                    <i class="bi bi-check2-circle"></i>
                                    <span>Simpan</span>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Grid Daftar Foto Tersimpan Sesuai Sub Judul -->
                    <div id="portalGaleriGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 text-xs">
                        <div class="col-span-full p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] text-center text-slate-500">Memuat foto galeri dari database...</div>
                    </div>
                </div>
            </div>

            <!-- =================================================================== -->
            <!-- 3. MIKROLEARNING TERPADU (PRETEST -> VIDEO -> MATERI)               -->
            <!-- =================================================================== -->
