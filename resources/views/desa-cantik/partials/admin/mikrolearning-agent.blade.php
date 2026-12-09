                <!-- ROLE B: ADMIN DESA (MENGERJAKAN PRETEST -> MENONTON VIDEO -> MEMPELAJARI MATERI) -->
                <div class="bg-white rounded-3xl p-6 border border-[#BFDBFE] shadow-2xs space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 font-extrabold text-[10px] uppercase tracking-wider mb-1">
                                <i class="bi bi-mortarboard-fill"></i> Modul Pembelajaran Admin Desa
                            </div>
                            <h3 class="text-lg font-black text-slate-900">3. Microlearning Desa Cantik</h3>
                            <p class="text-xs text-slate-500">Ikuti urutan belajar: <strong>1) Kerjakan Pretest</strong> &rarr; <strong>2) Tonton Video Materi</strong> &rarr; <strong>3) Pelajari Materi</strong>.</p>
                        </div>
                        <span id="desaMikroOverallBadge" class="px-3.5 py-1.5 rounded-full bg-amber-50 text-amber-800 border border-amber-200 font-extrabold text-xs">
                            Tahap 1: Kerjakan Pretest
                        </span>
                    </div>

                    <!-- 3-Step Sequential Stepper -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                        <button type="button" id="desaStepTab-pretest" onclick="switchDesaLearningStep('pretest')" class="p-3.5 rounded-2xl border-2 border-[#1A75BB] bg-[#EFF6FF] text-left cursor-pointer transition">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-black text-[#1A75BB]">Langkah 1: Pretest Pilihan Ganda</span>
                                <span id="desaStepBadge-pretest" class="px-2 py-0.5 rounded-full bg-[#1A75BB] text-white text-[10px] font-bold">Aktif</span>
                            </div>
                            <div class="text-[11px] text-slate-600">Kerjakan soal pilihan ganda dari Master Admin BPS terlebih dahulu.</div>
                        </button>

                        <button type="button" id="desaStepTab-video" onclick="switchDesaLearningStep('video')" class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50 text-left cursor-pointer transition">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-black text-slate-700">Langkah 2: Video Materi</span>
                                <span id="desaStepBadge-video" class="px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 text-[10px] font-bold"><i class="bi bi-lock-fill me-0.5"></i>Terkunci</span>
                            </div>
                            <div class="text-[11px] text-slate-500">Tonton video materi pembinaan statistik desa dari BPS.</div>
                        </button>

                        <button type="button" id="desaStepTab-materi" onclick="switchDesaLearningStep('materi')" class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50 text-left cursor-pointer transition">
                            <div class="flex items-center justify-between mb-1">
                                <span class="font-black text-slate-700">Langkah 3: Materi Pembelajaran</span>
                                <span id="desaStepBadge-materi" class="px-2 py-0.5 rounded-full bg-slate-200 text-slate-600 text-[10px] font-bold"><i class="bi bi-lock-fill me-0.5"></i>Terkunci</span>
                            </div>
                            <div class="text-[11px] text-slate-500">Pelajari bahan bacaan &amp; buku pedoman resmi dari Master Admin BPS.</div>
                        </button>
                    </div>

                    <!-- STEP 1 PANEL: ADMIN DESA TEST & EVALUASI (MENDUKUNG BANYAK TEST) -->
                    <div id="desaStepPanel-pretest" class="space-y-4 text-xs">
                        <div id="desaTestsSelectorBar" class="hidden flex flex-wrap items-center gap-2 p-3 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE]"></div>
                        <div class="p-4 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] flex flex-wrap items-center justify-between gap-2">
                            <div>
                                <div id="desaPretestCategoryBadge" class="inline-block text-[10px] font-extrabold uppercase tracking-wider text-[#1A75BB] mb-0.5">Pretest</div>
                                <h4 id="desaPretestHeaderTitle" class="font-black text-sm text-slate-900">Evaluasi Pretest Kompetensi Agen Statistik</h4>
                                <p id="desaPretestHeaderDesc" class="text-slate-600 mt-0.5"></p>
                            </div>
                            <span id="desaPretestPassingBadge" class="px-3 py-1 rounded-full bg-white border border-[#BFDBFE] text-[#1A75BB] font-bold">KKM: 70</span>
                        </div>

                        <div id="desaPretestResultCard" class="hidden p-4 rounded-2xl border space-y-2"></div>

                        <form id="desaPretestQuizForm" onsubmit="submitDesaPretestAnswers(event)" class="space-y-3">
                            <div id="desaPretestQuestionsContainer" class="space-y-3"></div>
                            <div class="flex flex-wrap items-center justify-between gap-2 pt-2">
                                <span id="desaPretestFooterHint" class="text-slate-500 text-[11px]">Jawab seluruh soal pilihan ganda lalu kirim jawaban untuk membuka Video Materi. Setelah dikirim, jawaban terkunci permanen.</span>
                                <div class="flex items-center gap-2">
                                    <span id="desaPretestLockedBadge" class="hidden px-4 py-2 rounded-xl bg-slate-100 text-slate-600 border border-slate-300 font-bold inline-flex items-center gap-1.5">
                                        <i class="bi bi-lock-fill"></i>
                                        <span>Jawaban Pretest Terkunci</span>
                                    </span>
                                    <button type="submit" id="btnSubmitDesaPretest" class="px-5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5">
                                        <i class="bi bi-send-check-fill"></i>
                                        <span>Selesai &amp; Kirim Jawaban Pretest</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- STEP 2 PANEL: ADMIN DESA VIDEO MATERI -->
                    <div id="desaStepPanel-video" class="hidden space-y-4 text-xs">
                        <div id="desaVideoLockedBanner" class="hidden p-6 rounded-2xl bg-amber-50 border border-amber-200 text-center space-y-2">
                            <div class="text-amber-700 font-black text-sm"><i class="bi bi-lock-fill me-1"></i>Video Materi Masih Terkunci</div>
                            <p class="text-amber-800">Silakan selesaikan <strong>Pretest Pilihan Ganda (Langkah 1)</strong> terlebih dahulu untuk menonton video materi.</p>
                            <button type="button" onclick="switchDesaLearningStep('pretest')" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold cursor-pointer">
                                &larr; Kerjakan Pretest Sekarang
                            </button>
                        </div>

                        <div id="desaVideoUnlockedArea" class="hidden space-y-4">
                            <div class="p-3.5 rounded-2xl bg-[#EFF6FF] border border-[#BFDBFE] flex flex-wrap items-center justify-between gap-3">
                                <div class="space-y-0.5">
                                    <div id="desaVideoProgressBadge" class="font-extrabold text-slate-900">Progres Menonton Video: 0 / 0 video selesai</div>
                                    <p id="desaVideoProgressHint" class="text-[11px] text-slate-600">Tonton seluruh video sampai selesai untuk membuka otomatis Langkah 3, atau klik tombol konfirmasi di samping.</p>
                                </div>
                                <button type="button" id="btnCompleteDesaVideo" onclick="submitDesaVideoWatched()" class="px-4 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5 shrink-0">
                                    <i class="bi bi-check2-circle"></i>
                                    <span>Tandai Sudah Menonton &amp; Lanjut ke Materi &rarr;</span>
                                </button>
                            </div>

                            <div id="desaVideoListContainer" class="grid grid-cols-1 md:grid-cols-2 gap-3"></div>

                            <div class="p-3.5 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-2">
                                <div class="flex items-center justify-between">
                                    <span id="desaActiveVideoTitle" class="font-bold text-slate-800">Pemutar Video Materi BPS</span>
                                    <button type="button" onclick="stopDescanVideoPlayer('desaVideoPlayerBox')" class="px-2.5 py-1 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold cursor-pointer">Stop</button>
                                </div>
                                <div id="desaVideoPlayerBox" class="w-full max-w-5xl mx-auto aspect-video rounded-2xl overflow-hidden border border-[#BFDBFE] bg-slate-900 flex items-center justify-center text-slate-400 text-xs font-semibold">
                                    <p>Klik <strong class="text-white">Tonton Video</strong> pada kartu materi video di atas.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- STEP 3 PANEL: ADMIN DESA MATERI PEMBELAJARAN -->
                    <div id="desaStepPanel-materi" class="hidden space-y-4 text-xs">
                        <div id="desaMateriLockedBanner" class="hidden p-6 rounded-2xl bg-amber-50 border border-amber-200 text-center space-y-2">
                            <div class="text-amber-700 font-black text-sm"><i class="bi bi-lock-fill me-1"></i>Materi Pembelajaran Masih Terkunci</div>
                            <p class="text-amber-800">Tonton dan selesaikan <strong>Video Materi (Langkah 2)</strong> terlebih dahulu untuk membuka materi pembelajaran.</p>
                            <button type="button" onclick="switchDesaLearningStep('video')" class="px-4 py-2 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold cursor-pointer">
                                &larr; Ke Langkah 2: Video Materi
                            </button>
                        </div>

                        <div id="desaMateriUnlockedArea" class="hidden space-y-4">
                            <div id="desaMaterialsContainer" class="space-y-3"></div>

                            <div class="flex justify-end">
                                <button type="button" id="btnCompleteDesaMateri" onclick="submitDesaMateriCompleted()" class="px-5 py-2.5 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer inline-flex items-center gap-1.5">
                                    <i class="bi bi-award-fill"></i>
                                    <span>Tandai Materi Telah Dipelajari (Selesai Modul)</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
