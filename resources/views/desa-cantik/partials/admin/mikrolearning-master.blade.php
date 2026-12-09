                <!-- ROLE A: MASTER ADMIN BPS (PEMBUAT SOAL PRETEST, VIDEO, & MATERI) -->
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#EFF6FF] text-[#1A75BB] font-extrabold text-[10px] uppercase tracking-wider mb-1">
                                <i class="bi bi-shield-lock-fill"></i> Master Admin BPS Builder
                            </div>
                            <h3 class="text-lg font-black text-slate-900">3. Pengelolaan Microlearning Terpadu</h3>
                            <p class="text-xs text-slate-500">Susun <strong>Soal Pretest (Pilihan Ganda)</strong>, <strong>Video Materi</strong>, dan <strong>Materi Pembelajaran</strong> untuk dikerjakan &amp; dipelajari oleh Admin Desa.</p>
                        </div>
                        <button type="button" id="btnSaveUnifiedMikrolearning" onclick="saveAdminUnifiedMikrolearning()" class="px-5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold text-xs cursor-pointer inline-flex items-center gap-2 shadow-xs">
                            <i class="bi bi-check2-circle"></i>
                            <span>Simpan Semua Pengaturan Microlearning</span>
                        </button>
                    </div>

                    <!-- 4 Sub-Tab Kelola Modul BPS -->
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="switchBpsMikroSubTab('pretest')" id="bpsMikroTabBtn-pretest" class="bps-mikro-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#1A75BB] text-white cursor-pointer">
                            1. Daftar Test &amp; Soal (Pilihan Ganda)
                        </button>
                        <button type="button" onclick="switchBpsMikroSubTab('video')" id="bpsMikroTabBtn-video" class="bps-mikro-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer">
                            2. Video Materi
                        </button>
                        <button type="button" onclick="switchBpsMikroSubTab('materi')" id="bpsMikroTabBtn-materi" class="bps-mikro-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer">
                            3. Materi &amp; Buku Pedoman
                        </button>
                        <button type="button" onclick="switchBpsMikroSubTab('rekap')" id="bpsMikroTabBtn-rekap" class="bps-mikro-sub-btn px-4 py-2 rounded-xl text-xs font-bold bg-[#F1F6FA] text-slate-700 border border-[#BFDBFE] cursor-pointer">
                            Progres Admin Desa
                        </button>
                    </div>

                    <!-- SUB-TAB 1: BUILDER MULTI-TEST & SOAL PILIHAN GANDA -->
                    <div id="bpsMikroSubPanel-pretest" class="space-y-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2 p-3.5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE]">
                            <div id="bpsTestsSelectorBar" class="flex flex-wrap items-center gap-2"></div>
                            <div class="flex items-center gap-2">
                                <button type="button" id="btnRemoveActiveMikroTest" onclick="removeBpsMikroTest()" class="hidden px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold cursor-pointer inline-flex items-center gap-1">
                                    <i class="bi bi-trash"></i>
                                    <span>Hapus Test Ini</span>
                                </button>
                                <button type="button" id="btnAddMikroTest" onclick="addBpsMikroTest()" class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5">
                                    <i class="bi bi-plus-circle"></i>
                                    <span>Tambah Test Baru</span>
                                </button>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 p-4 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE]">
                            <div class="md:col-span-2">
                                <label class="block font-bold text-slate-700 mb-1">Judul Test / Evaluasi</label>
                                <input type="text" id="admPreTitle" oninput="syncActiveBpsTestMeta()" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white font-semibold" value="Evaluasi Pretest Kompetensi Agen Statistik Desa Cantik 2026">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Jenis / Label Test</label>
                                <input type="text" id="admPreCategory" oninput="syncActiveBpsTestMeta()" placeholder="Pretest / Post-test / Kuis" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white font-semibold" value="Pretest">
                            </div>
                            <div>
                                <label class="block font-bold text-slate-700 mb-1">Nilai Minimal Lulus (KKM)</label>
                                <input type="number" id="admPrePassing" min="0" max="100" oninput="syncActiveBpsTestMeta()" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white font-semibold" value="70">
                            </div>
                            <div class="md:col-span-4">
                                <label class="block font-bold text-slate-700 mb-1">Instruksi Pengerjaan untuk Admin Desa</label>
                                <textarea id="admPreDesc" rows="2" oninput="syncActiveBpsTestMeta()" class="w-full px-3.5 py-2 rounded-xl border border-slate-300 bg-white font-medium">Kerjakan soal Pretest pilihan ganda terlebih dahulu untuk membuka akses ke Video Materi dan Materi Pembelajaran.</textarea>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900">Daftar Soal Pilihan Ganda (A, B, C, D)</h4>
                                <p class="text-[11px] text-slate-500">Tambahkan atau ubah soal pilihan ganda beserta kunci jawabannya untuk test yang sedang dipilih.</p>
                            </div>
                            <button type="button" id="btnAddPretestQuestion" onclick="addBpsPretestQuestion()" class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5">
                                <i class="bi bi-plus-circle"></i>
                                <span>Tambah Soal Pilihan Ganda</span>
                            </button>
                        </div>

                        <div id="bpsQuestionsList" class="space-y-3"></div>
                    </div>

                    <!-- SUB-TAB 2: BUILDER VIDEO MATERI -->
                    <div id="bpsMikroSubPanel-video" class="hidden space-y-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900">Daftar Video Materi Pembelajaran</h4>
                                <p class="text-[11px] text-slate-500">Masukkan judul, tautan video YouTube/MP4, dan ringkasan materi video (video diputar penuh tanpa batas waktu).</p>
                            </div>
                            <button type="button" id="btnAddMikroVideo" onclick="addBpsMikroVideo()" class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5">
                                <i class="bi bi-plus-circle"></i>
                                <span>Tambah Video Materi</span>
                            </button>
                        </div>

                        <div id="bpsVideosList" class="space-y-3"></div>

                        <div class="p-3.5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-slate-700">Pemutar Preview Video Microlearning</span>
                                <button type="button" onclick="stopDescanVideoPlayer('admMikroVideoPlayerBox')" class="px-2.5 py-1 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold cursor-pointer">Stop</button>
                            </div>
                            <div id="admMikroVideoPlayerBox" class="w-full max-w-5xl mx-auto aspect-video rounded-2xl overflow-hidden border border-[#BFDBFE] bg-slate-900 flex items-center justify-center text-slate-400 text-xs font-semibold">
                                <p>Klik tombol <strong class="text-white">Putar</strong> pada salah satu video di atas untuk melihat preview.</p>
                            </div>
                        </div>
                    </div>

                    <!-- SUB-TAB 3: BUILDER MATERI & BUKU PEDOMAN -->
                    <div id="bpsMikroSubPanel-materi" class="hidden space-y-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900">Daftar Materi Bacaan &amp; Buku Pedoman</h4>
                                <p class="text-[11px] text-slate-500">Buat ringkasan materi teks dan unggah dokumen PDF/Word/PPT/Excel agar dipelajari Admin Desa.</p>
                            </div>
                            <button type="button" id="btnAddMikroMateri" onclick="addBpsMikroMateri()" class="px-3.5 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5">
                                <i class="bi bi-plus-circle"></i>
                                <span>Tambah Materi</span>
                            </button>
                        </div>

                        <div id="bpsMaterialsList" class="space-y-3"></div>
                    </div>

                    <!-- SUB-TAB 4: REKAP PROGRES ADMIN DESA -->
                    <div id="bpsMikroSubPanel-rekap" class="hidden space-y-4 text-xs">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <h4 class="text-sm font-extrabold text-slate-900">Rekap Pengerjaan Pretest, Video, &amp; Materi oleh Admin Desa</h4>
                                <p class="text-[11px] text-slate-500">Pantau kelulusan pretest, penyelesaian video, dan pemahaman materi tiap desa binaan.</p>
                            </div>
                            <button type="button" onclick="loadAdminPublicContent(activeAdminEditorDesa)" class="px-3.5 py-1.5 rounded-xl bg-[#F1F6FA] border border-[#BFDBFE] text-[#1A75BB] font-bold cursor-pointer inline-flex items-center gap-1">
                                <i class="bi bi-arrow-clockwise"></i><span>Segarkan Data</span>
                            </button>
                        </div>
                        <div class="overflow-x-auto border border-slate-200 rounded-2xl">
                            <table class="w-full text-left border-collapse">
                                <thead class="bg-[#F1F6FA] text-slate-700 uppercase text-[10px]">
                                    <tr>
                                        <th class="p-3">Desa Binaan</th>
                                        <th class="p-3 text-center">Tahap 1: Nilai Pretest</th>
                                        <th class="p-3 text-center">Tahap 2: Video Materi</th>
                                        <th class="p-3 text-center">Tahap 3: Materi</th>
                                        <th class="p-3 text-center">Status Modul</th>
                                    </tr>
                                </thead>
                                <tbody id="bpsLearningProgressBody" class="divide-y divide-slate-100"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
