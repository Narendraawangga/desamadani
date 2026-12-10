            <div id="masterTabContent-profile" class="space-y-6">
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                        <div>
                            <h3 class="text-lg font-black text-slate-900">1. Editor Profile Desa (Sinkron Halaman Publik)</h3>
                            <p class="text-xs text-slate-500">Perubahan di sini langsung tampil di halaman publik <strong>Profile Desa</strong>.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <select id="adminEditorDesaSelect" onchange="onAdminEditorDesaChanged(this.value)" class="px-3.5 py-2 rounded-xl border border-[#BFDBFE] bg-[#F1F6FA] text-xs font-bold text-slate-800">
                                <option value="kamisi">Desa Kamisi (Kodeoha)</option>
                                <option value="koroha">Desa Koroha (Kodeoha)</option>
                                <option value="malamala">Kelurahan Mala-Mala (Kodeoha)</option>
                                <option value="lapolu">Desa Lapolu (Tiwu)</option>
                                <option value="tanggeawo">Desa Tanggeawo (Tiwu)</option>
                                <option value="mattirobulu">Desa Mattiro Bulu (Tiwu)</option>
                            </select>
                            <a id="btnPreviewPublicProfile" href="/descan/menu?desa=kamisi&menu=dashboard" target="_blank" class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-bold flex items-center gap-1.5">
                                <i class="bi bi-box-arrow-up-right"></i><span>Lihat Publik</span>
                            </a>
                        </div>
                    </div>

                    <form onsubmit="saveAdminProfileForm(event)" class="space-y-6 text-xs">
                        <!-- BLOK A: HERO PANORAMA & IDENTITAS -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="font-extrabold text-sm text-[#1A75BB] flex items-center gap-2">
                                    <i class="bi bi-image-fill"></i>
                                    <span>Section 1: Hero Panorama &amp; Identitas Desa</span>
                                </div>
                                <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white border border-[#BFDBFE] text-xs font-bold text-slate-700 cursor-pointer select-none">
                                    <span>Tampilkan di Beranda</span>
                                    <input type="checkbox" id="admProfShowHero" checked onchange="toggleAdminSectionVisibility(this)" class="w-4 h-4 accent-[#1A75BB] cursor-pointer">
                                    <span data-vis-badge class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1A75BB] text-[10px] font-black">ON</span>
                                </label>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Nama Desa / Kelurahan</label>
                                    <input type="text" id="admProfTitle" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Kecamatan</label>
                                    <input type="text" id="admProfKec" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div class="md:col-span-2 grid grid-cols-1 md:grid-cols-3 gap-3 items-center">
                                    <div class="md:col-span-2 space-y-2">
                                        <label class="block font-bold text-slate-700">Foto Panorama Hero (Tampil di Publik Sekarang)</label>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <input type="text" id="admProfHeroImg" oninput="document.getElementById('admProfHeroImgPreview').src = this.value || '/images/desa/kamisi.jpg'" class="flex-1 min-w-[200px] px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-mono">
                                            <label class="px-3.5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shrink-0 transition">
                                                <i class="bi bi-images"></i>
                                                <span>Ganti dari Galeri</span>
                                                <input type="file" accept="image/*" class="hidden" onchange="uploadDescanAdminImage(this, 'admProfHeroImg', 'admProfHeroImgPreview')">
                                            </label>
                                        </div>
                                    </div>
                                    <div class="h-32 sm:h-36 rounded-xl overflow-hidden border border-[#BFDBFE] bg-white flex items-center justify-center p-1.5">
                                        <img id="admProfHeroImgPreview" src="/images/desa/kamisi.jpg" alt="Preview Hero" class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg">
                                    </div>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block font-bold text-slate-700 mb-1">Deskripsi Singkat Hero Desa</label>
                                    <textarea id="admProfIntro" rows="2" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-medium"></textarea>
                                </div>
                            </div>
                            <div class="pt-3 border-t border-[#BFDBFE] flex flex-wrap items-center justify-between gap-2">
                                <span id="admProfSec1HeroStatus" class="text-[11px] font-semibold text-slate-500">Simpan nama, foto hero, &amp; deskripsi ke database.</span>
                                <button type="button" onclick="saveAdminProfileSection('admProfSec1HeroStatus', this)"
                                    class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                                    <i class="bi bi-check2-circle"></i><span>Simpan</span>
                                </button>
                            </div>
                        </div>

                        <!-- BLOK A2: TENTANG DESA BINAAN -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="font-extrabold text-sm text-[#1A75BB] flex items-center gap-2">
                                    <i class="bi bi-card-heading"></i>
                                    <span>Section 1B: Tentang Desa Binaan (Foto &amp; Teks Terpisah dari Hero)</span>
                                </div>
                                <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white border border-[#BFDBFE] text-xs font-bold text-slate-700 cursor-pointer select-none">
                                    <span>Tampilkan di Beranda</span>
                                    <input type="checkbox" id="admProfShowAbout" checked onchange="toggleAdminSectionVisibility(this)" class="w-4 h-4 accent-[#1A75BB] cursor-pointer">
                                    <span data-vis-badge class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1A75BB] text-[10px] font-black">ON</span>
                                </label>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Subjudul Bagian Tentang</label>
                                    <input type="text" id="admProfAboutTagline" placeholder="Tentang Desa Binaan" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Judul Bagian Tentang</label>
                                    <input type="text" id="admProfAboutHeading" placeholder="Mengenal Lebih Dekat Desa ..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Badge Status DESCAN (di Foto)</label>
                                    <input type="text" id="admProfAboutStatus" placeholder="Mandiri" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div class="md:col-span-2 space-y-2">
                                    <label class="block font-bold text-slate-700">Foto Khusus Bagian Tentang Desa Binaan</label>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <input type="text" id="admProfAboutImg" oninput="document.getElementById('admProfAboutImgPreview').src = this.value || document.getElementById('admProfHeroImg')?.value || '/images/desa/kamisi.jpg'" placeholder="URL Foto Tentang Desa (terpisah dari Hero)" class="flex-1 min-w-[200px] px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-mono">
                                        <label class="px-3.5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shrink-0 transition">
                                            <i class="bi bi-images"></i>
                                            <span>Unggah Foto</span>
                                            <input type="file" accept="image/*" class="hidden" onchange="uploadDescanAdminImage(this, 'admProfAboutImg', 'admProfAboutImgPreview')">
                                        </label>
                                    </div>
                                </div>
                                <div class="h-32 sm:h-36 rounded-xl overflow-hidden border border-[#BFDBFE] bg-white flex items-center justify-center p-1.5">
                                    <img id="admProfAboutImgPreview" src="/images/desa/kamisi.jpg" alt="Preview Tentang Desa" class="max-w-full max-h-full w-auto h-auto object-contain rounded-lg">
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block font-bold text-slate-700 mb-1">Deskripsi Tentang Desa Binaan (Terpisah dari Hero)</label>
                                    <textarea id="admProfAboutDesc" rows="2" placeholder="Tuliskan profil lengkap atau gambaran khusus desa binaan..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-medium"></textarea>
                                </div>
                                <!-- Foto & Nama Pimpinan (Bupati, Wakil Bupati, Kepala Desa) -->
                                <div class="md:col-span-3 pt-2 border-t border-[#BFDBFE]/70">
                                    <div class="font-bold text-slate-800 mb-2">Foto Pimpinan Daerah &amp; Kepala Desa (Tampil di Bagian Tentang Desa Binaan)</div>
                                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                        <!-- 1. Bupati -->
                                        <div class="p-3 rounded-xl bg-white border border-slate-200 space-y-2">
                                            <div class="font-bold text-[#1A75BB] text-[11px] uppercase tracking-wider">1. Bupati</div>
                                            <div class="h-28 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center overflow-hidden p-1">
                                                <img id="admProfBupatiPhotoPreview" src="/images/desa/kamisi.jpg" alt="Foto Bupati" class="max-h-full max-w-full object-contain rounded">
                                            </div>
                                            <input type="text" id="admProfBupatiName" placeholder="Nama Bupati" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-semibold">
                                            <input type="hidden" id="admProfBupatiPhoto">
                                            <label class="w-full py-2 px-3 rounded-lg bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center justify-center gap-1.5 transition">
                                                <i class="bi bi-upload"></i><span>Unggah Foto Bupati</span>
                                                <input type="file" accept="image/*" class="hidden" onchange="uploadDescanAdminImage(this, 'admProfBupatiPhoto', 'admProfBupatiPhotoPreview')">
                                            </label>
                                        </div>
                                        <!-- 2. Wakil Bupati -->
                                        <div class="p-3 rounded-xl bg-white border border-slate-200 space-y-2">
                                            <div class="font-bold text-[#1A75BB] text-[11px] uppercase tracking-wider">2. Wakil Bupati</div>
                                            <div class="h-28 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center overflow-hidden p-1">
                                                <img id="admProfWabupPhotoPreview" src="/images/desa/kamisi.jpg" alt="Foto Wakil Bupati" class="max-h-full max-w-full object-contain rounded">
                                            </div>
                                            <input type="text" id="admProfWabupName" placeholder="Nama Wakil Bupati" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-semibold">
                                            <input type="hidden" id="admProfWabupPhoto">
                                            <label class="w-full py-2 px-3 rounded-lg bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center justify-center gap-1.5 transition">
                                                <i class="bi bi-upload"></i><span>Unggah Foto Wakil Bupati</span>
                                                <input type="file" accept="image/*" class="hidden" onchange="uploadDescanAdminImage(this, 'admProfWabupPhoto', 'admProfWabupPhotoPreview')">
                                            </label>
                                        </div>
                                        <!-- 3. Kepala Desa -->
                                        <div class="p-3 rounded-xl bg-white border border-slate-200 space-y-2">
                                            <div class="font-bold text-[#1b4332] text-[11px] uppercase tracking-wider">3. Kepala Desa</div>
                                            <div class="h-28 rounded-lg bg-slate-50 border border-slate-200 flex items-center justify-center overflow-hidden p-1">
                                                <img id="admProfKadesPhotoPreview" src="/images/desa/kamisi.jpg" alt="Foto Kepala Desa" class="max-h-full max-w-full object-contain rounded">
                                            </div>
                                            <input type="text" id="admProfKadesName" placeholder="Nama Kepala Desa" class="w-full px-3 py-2 rounded-lg border border-slate-300 bg-white font-semibold">
                                            <input type="hidden" id="admProfKadesPhoto">
                                            <label class="w-full py-2 px-3 rounded-lg bg-[#1b4332] hover:bg-[#132a1e] text-white font-bold cursor-pointer inline-flex items-center justify-center gap-1.5 transition">
                                                <i class="bi bi-upload"></i><span>Unggah Foto Kepala Desa</span>
                                                <input type="file" accept="image/*" class="hidden" onchange="uploadDescanAdminImage(this, 'admProfKadesPhoto', 'admProfKadesPhotoPreview')">
                                            </label>
                                        </div>
                                    </div>
                                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2">
                                        <span id="admProfLeadersStatus" class="text-[11px] font-semibold text-slate-500">Setelah mengunggah foto dan mengisi nama, klik tombol Perbarui untuk langsung menyimpan.</span>
                                        <button type="button" id="btnSaveAdminProfileLeaders" onclick="saveAdminProfileLeaders()"
                                            class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                                            <i class="bi bi-check2-circle"></i>
                                            <span>Perbarui Foto &amp; Nama Pimpinan</span>
                                        </button>
                                    </div>
                                </div>
                                <!-- Titik Lokasi Kantor Desa (Google Maps) -->
                                <div class="md:col-span-3 pt-3 border-t border-[#BFDBFE]/70 space-y-2.5">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="font-bold text-slate-800">Titik Lokasi Kantor Desa (Google Maps)</div>
                                        <div class="flex flex-wrap items-center gap-2.5">
                                            <label class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white border border-[#BFDBFE] text-[11px] font-bold text-slate-700 cursor-pointer select-none">
                                                <span>Tampilkan Peta</span>
                                                <input type="checkbox" id="admProfShowMap" checked onchange="toggleAdminSectionVisibility(this)" class="w-3.5 h-3.5 accent-[#1A75BB] cursor-pointer">
                                                <span data-vis-badge class="px-1.5 py-0.5 rounded-full bg-[#EFF6FF] text-[#1A75BB] text-[10px] font-black">ON</span>
                                            </label>
                                            <a id="admProfOfficeMapsCheckLink" href="https://www.google.com/maps?q=-3.411,121.003" target="_blank" rel="noopener"
                                                class="text-[11px] font-bold text-[#1A75BB] hover:underline inline-flex items-center gap-1">
                                                <i class="bi bi-geo-alt-fill"></i><span>Cek Titik di Google Maps</span>
                                            </a>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Tempel Link Google Maps / Koordinat (Tekan Enter)</label>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <input type="text" id="admProfOfficeMapsPaste"
                                                oninput="parseAdminOfficeMapsInput(this.value)"
                                                onkeydown="if(event.key==='Enter'){ event.preventDefault(); parseAdminOfficeMapsInput(this.value); }"
                                                placeholder="Tempel link Google Maps (maps.app.goo.gl/...), DMS, atau -3.411, 121.003 lalu tekan Enter"
                                                class="flex-1 min-w-[220px] px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-mono text-xs">
                                            <button type="button" onclick="clearAdminOfficeMapsInput()"
                                                class="px-3.5 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold cursor-pointer inline-flex items-center gap-1.5 shrink-0 transition">
                                                <i class="bi bi-trash3"></i><span>Hapus</span>
                                            </button>
                                        </div>
                                        <p id="admProfOfficeMapsStatus" class="text-[11px] text-slate-500 mt-1"></p>
                                        <input type="hidden" id="admProfOfficeLat">
                                        <input type="hidden" id="admProfOfficeLng">
                                    </div>
                                </div>
                            </div>
                            <div class="pt-3 border-t border-[#BFDBFE] flex flex-wrap items-center justify-between gap-2">
                                <span id="admProfSec1Status" class="text-[11px] font-semibold text-slate-500">Semua teks, foto, &amp; lokasi di Section 1B tersimpan di database.</span>
                                <button type="button" onclick="saveAdminProfileSection('admProfSec1Status', this)"
                                    class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                                    <i class="bi bi-check2-circle"></i><span>Simpan Section 1B</span>
                                </button>
                            </div>
                        </div>

                        <!-- BLOK B: DESTINASI WISATA & IKON DESA (OPSIONAL PER DESA) -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="font-extrabold text-sm text-[#1A75BB] flex items-center gap-2">
                                    <i class="bi bi-compass-fill"></i>
                                    <span>Section 2A: Destinasi Wisata &amp; Ikon Desa (Opsional)</span>
                                </div>
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span id="admProfTourismSaveStatus" class="hidden px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold"></span>
                                    <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white border border-[#BFDBFE] text-xs font-bold text-slate-700 cursor-pointer select-none">
                                        <input type="checkbox" id="admProfHasTourism" checked onchange="toggleAdminTourismSection(this.checked, true)" class="w-4 h-4 accent-[#1A75BB] rounded">
                                        <span>Desa ini memiliki destinasi wisata</span>
                                    </label>
                                    <button type="button" id="btnAddAdminTourismPlace" onclick="addAdminTourismPlace()" class="px-3 py-1.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold text-xs cursor-pointer inline-flex items-center gap-1 transition">
                                        <i class="bi bi-plus-circle"></i>
                                        <span>Tambah Destinasi</span>
                                    </button>
                                </div>
                            </div>
                            <div id="admProfNoTourismBanner" class="hidden p-4 rounded-xl bg-white border border-dashed border-[#BFDBFE] text-slate-600 text-xs flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <div class="font-bold text-slate-800"><i class="bi bi-info-circle-fill text-[#1A75BB] me-1.5"></i>Mode Desa Non-Wisata Aktif</div>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Saat disimpan, bagian <strong>Destinasi Wisata</strong> tidak akan ditampilkan di halaman publik desa ini (hanya tampil Keunggulan Desa &amp; Potensi Ekonomi/UMKM).</p>
                                </div>
                            </div>
                            <div id="admProfPlacesContainer" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
                            <div class="pt-3 border-t border-[#BFDBFE] flex flex-wrap items-center justify-between gap-2">
                                <span id="admProfSec2aStatus" class="text-[11px] font-semibold text-slate-500">Simpan perubahan destinasi wisata &amp; foto ke database.</span>
                                <button type="button" onclick="saveAdminProfileSection('admProfSec2aStatus', this)"
                                    class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                                    <i class="bi bi-check2-circle"></i><span>Simpan Section 2A</span>
                                </button>
                            </div>
                        </div>

                        <!-- BLOK C: KEUNGGULAN UTAMA DESA (MINIMAL 2, MAKSIMAL 4) -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="font-extrabold text-sm text-[#1A75BB] flex items-center gap-2">
                                    <i class="bi bi-stars"></i>
                                    <span id="admProfKeunggulanHeading">Section 2B: Keunggulan Utama Desa (4/4)</span>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white border border-[#BFDBFE] text-xs font-bold text-slate-700 cursor-pointer select-none">
                                        <span>Tampilkan di Beranda</span>
                                        <input type="checkbox" id="admProfShowKeunggulan" checked onchange="toggleAdminSectionVisibility(this)" class="w-4 h-4 accent-[#1A75BB] cursor-pointer">
                                        <span data-vis-badge class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1A75BB] text-[10px] font-black">ON</span>
                                    </label>
                                    <span class="text-[11px] font-semibold text-slate-500">Minimal 2, maksimal 4 keunggulan</span>
                                    <button type="button" id="btnAddAdminKeunggulan" onclick="addAdminKeunggulanItem()" class="px-3 py-1.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] disabled:bg-slate-300 disabled:text-slate-500 disabled:cursor-not-allowed text-white text-xs font-bold inline-flex items-center gap-1 cursor-pointer transition">
                                        <i class="bi bi-plus-circle"></i>
                                        <span>Tambah Keunggulan</span>
                                    </button>
                                </div>
                            </div>
                            <div id="admProfKeunggulanContainer" class="grid grid-cols-1 md:grid-cols-2 gap-4"></div>
                            <div class="pt-3 border-t border-[#BFDBFE] flex flex-wrap items-center justify-between gap-2">
                                <span id="admProfSec2bStatus" class="text-[11px] font-semibold text-slate-500">Simpan perubahan keunggulan desa ke database.</span>
                                <button type="button" onclick="saveAdminProfileSection('admProfSec2bStatus', this)"
                                    class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                                    <i class="bi bi-check2-circle"></i><span>Simpan Section 2B</span>
                                </button>
                            </div>
                        </div>

                        <!-- BLOK C2: DESKRIPSI KARTU UMKM & ALUR PEMBINAAN DESA CANTIK (01-04) -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="font-extrabold text-sm text-[#1A75BB] flex items-center gap-2">
                                    <i class="bi bi-diagram-3-fill"></i>
                                    <span>Section 2C: Deskripsi Kartu UMKM &amp; Alur Pembinaan (01–04)</span>
                                </div>
                                <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white border border-[#BFDBFE] text-xs font-bold text-slate-700 cursor-pointer select-none">
                                    <span>Tampilkan di Beranda</span>
                                    <input type="checkbox" id="admProfShowUmkm" checked onchange="toggleAdminSectionVisibility(this)" class="w-4 h-4 accent-[#1A75BB] cursor-pointer">
                                    <span data-vis-badge class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1A75BB] text-[10px] font-black">ON</span>
                                </label>
                            </div>
                            <div class="space-y-2">
                                <label class="block font-bold text-slate-700">Deskripsi 3 Kartu Potensi Ekonomi &amp; UMKM</label>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-500 block mb-1">Kartu 1: Komoditas Unggulan</span>
                                        <textarea id="admProfUmkmDesc0" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-[11px]"></textarea>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-500 block mb-1">Kartu 2: Industri Mikro &amp; Kecil</span>
                                        <textarea id="admProfUmkmDesc1" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-[11px]"></textarea>
                                    </div>
                                    <div>
                                        <span class="text-[10px] font-bold text-slate-500 block mb-1">Kartu 3: Kelembagaan &amp; BUMDes</span>
                                        <textarea id="admProfUmkmDesc2" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white text-[11px]"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="pt-3 border-t border-[#BFDBFE] space-y-3">
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Subjudul Alur Pembinaan</label>
                                        <input type="text" id="admProfPembinaanTagline" placeholder="Tahapan Program" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Judul Alur Pembinaan</label>
                                        <input type="text" id="admProfPembinaanHeading" placeholder="Alur Pembinaan &amp; Satu Data Desa" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Keterangan Alur</label>
                                        <input type="text" id="admProfPembinaanSubtext" placeholder="Klik salah satu tahapan..." class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                                    </div>
                                </div>
                                <div id="admProfPembinaanStepsContainer" class="grid grid-cols-1 md:grid-cols-2 gap-3"></div>
                            </div>
                            <div class="pt-3 border-t border-[#BFDBFE] flex flex-wrap items-center justify-between gap-2">
                                <span id="admProfSec2cStatus" class="text-[11px] font-semibold text-slate-500">Simpan perubahan UMKM &amp; alur pembinaan ke database.</span>
                                <button type="button" onclick="saveAdminProfileSection('admProfSec2cStatus', this)"
                                    class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                                    <i class="bi bi-check2-circle"></i><span>Simpan Section 2C</span>
                                </button>
                            </div>
                        </div>


                        <!-- BLOK E: VIDEO PROFIL / DOKUMENTASI DESA -->
                        <div class="p-4 sm:p-5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="font-extrabold text-sm text-[#1A75BB] flex items-center gap-2">
                                    <i class="bi bi-play-btn-fill"></i>
                                    <span>Section 4: Video Profil &amp; Dokumentasi Desa (Putar dari Link)</span>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-[11px] text-slate-500 font-semibold">Mendukung link YouTube, Shorts, Google Drive, Vimeo, atau MP4 langsung</span>
                                    <label class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white border border-[#BFDBFE] text-xs font-bold text-slate-700 cursor-pointer select-none">
                                        <span>Tampilkan di Beranda</span>
                                        <input type="checkbox" id="admProfShowVideo" checked onchange="toggleAdminSectionVisibility(this)" class="w-4 h-4 accent-[#1A75BB] cursor-pointer">
                                        <span data-vis-badge class="px-2 py-0.5 rounded-full bg-[#EFF6FF] text-[#1A75BB] text-[10px] font-black">ON</span>
                                    </label>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                <div>
                                    <label class="block font-bold text-slate-700 mb-1">Judul Video</label>
                                    <input type="text" id="admProfVideoTitle" placeholder="Contoh: Video Profil Desa Kamisi" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block font-bold text-slate-700 mb-1">Link / URL Video</label>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <input type="text" id="admProfVideoUrl" onkeydown="if(event.key==='Enter'){event.preventDefault();playAdminProfileVideo();}" placeholder="Tempel link video (https://www.youtube.com/watch?v=... / youtu.be/... / .mp4)" class="flex-1 min-w-[220px] px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-mono">
                                        <button type="button" onclick="playAdminProfileVideo()" class="px-4 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold inline-flex items-center gap-1.5 cursor-pointer shrink-0 transition">
                                            <i class="bi bi-play-fill text-sm"></i>
                                            <span>Putar Video</span>
                                        </button>
                                        <button type="button" onclick="stopDescanVideoPlayer('admProfVideoPlayerBox')" class="px-3.5 py-2.5 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold inline-flex items-center gap-1 cursor-pointer shrink-0 transition">
                                            <i class="bi bi-stop-fill"></i>
                                            <span>Stop</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div id="admProfVideoPlayerBox" class="w-full max-w-5xl mx-auto aspect-video rounded-2xl overflow-hidden border border-[#BFDBFE] bg-slate-900 flex items-center justify-center text-slate-400 text-xs font-semibold">
                                <div class="text-center px-4 space-y-1.5">
                                    <i class="bi bi-play-circle text-3xl text-white/50 block"></i>
                                    <p>Tempel link video di atas lalu klik <strong class="text-white">Putar Video</strong> untuk memutar langsung di halaman ini.</p>
                                </div>
                            </div>
                            <div class="pt-3 border-t border-[#BFDBFE] flex flex-wrap items-center justify-between gap-2">
                                <span id="admProfSec4Status" class="text-[11px] font-semibold text-slate-500">Simpan judul &amp; link video profil ke database.</span>
                                <button type="button" onclick="saveAdminProfileSection('admProfSec4Status', this)"
                                    class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                                    <i class="bi bi-check2-circle"></i><span>Simpan Section 4</span>
                                </button>
                            </div>
                        </div>

                        <div class="flex justify-end pt-2">
                            <button type="submit" class="px-6 py-3 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold shadow cursor-pointer">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan Profile ke Halaman Publik
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- =================================================================== -->
            <!-- EDITOR KONTEN HALAMAN PUBLIK: 2. GALERI KEGIATAN                    -->
            <!-- =================================================================== -->
