<div id="masterTabContent-lke" class="hidden space-y-5" x-data="descanLkeApp()" x-init="initLke()">
    <!-- Header Ringkas Khusus Agent Desa (Master Admin BPS langsung menggunakan bar Monitoring di bawah) -->
    <div x-show="!isMasterBps" class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-2xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="space-y-0.5">
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                    Lembar Kerja Evaluasi (LKE) — Blok I s.d. Blok V
                </h2>
                <p class="text-xs text-slate-500">
                    Pengisian mandiri desa beserta tautan file bukti dukung per indikator.
                </p>
            </div>
            <button type="button" @click="createNewLke()"
                class="px-3.5 py-2 rounded-xl bg-sky-50 hover:bg-sky-100 text-[#1A75BB] border border-sky-200 text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5 shadow-2xs shrink-0 self-start sm:self-auto">
                <i data-lucide="rotate-ccw" class="w-3.5 h-3.5"></i>
                <span>Reset Isian</span>
            </button>
        </div>
    </div>

    <!-- Tabel Monitoring & CRUD Jawaban LKE Semua Agent Desa (3 Agent per Desa) -->
    <div x-show="isMasterBps" class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Lembar Kerja Evaluasi (LKE) — Monitoring Jawaban Semua Agent Desa</h3>
                <p class="text-[11px] text-slate-500">Pilih desa lalu klik <strong>Buka / Edit</strong> pada baris Agent untuk melihat atau mengedit jawaban LKE masing-masing agent.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <select x-model="agentFilterDesa" @change="showCrudTable = true; selectedAgentId = null; selectedAgentLabel = '';" class="px-3 py-1.5 rounded-lg bg-white border border-slate-300 text-xs font-bold text-slate-700 cursor-pointer">
                    <option value="all">Semua Desa</option>
                    <template x-for="v in villageOptions" :key="v.slug">
                        <option :value="v.slug" x-text="v.name"></option>
                    </template>
                </select>
                <button type="button" @click="loadLkeRecords()" :disabled="loadingRecords"
                    class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5" :class="loadingRecords ? 'animate-spin' : ''"></i>
                    <span>Muat Ulang</span>
                </button>
                <button type="button" @click="openQuestionEditor()"
                    class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-100 text-slate-800 border border-slate-300 text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5 text-[#1A75BB]"></i>
                    <span>Edit Soal &amp; Jawaban</span>
                </button>
                <button type="button" @click="showCrudTable = !showCrudTable"
                    class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-bold transition cursor-pointer">
                    <span x-text="showCrudTable ? 'Sembunyikan' : 'Tampilkan'"></span>
                </button>
            </div>
        </div>
        <div x-show="selectedAgentId" class="px-5 py-2.5 bg-sky-50 border-b border-sky-200 flex flex-wrap items-center justify-between gap-2 text-xs">
            <div class="font-bold text-[#125488]">
                Sedang membuka jawaban LKE milik: <span class="underline" x-text="selectedAgentLabel"></span> (<span x-text="identity.desa"></span>)
            </div>
            <button type="button" @click="selectedAgentId = null; selectedAgentLabel = ''; showCrudTable = true; switchLkeVillage(desaKey);" class="px-3 py-1.5 rounded-lg bg-white hover:bg-sky-100 border border-sky-300 text-[#1A75BB] font-bold text-[11px] cursor-pointer">
                &larr; Kembali ke Daftar Agent
            </button>
        </div>
        <div x-show="showCrudTable" class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                        <th class="px-4 py-3">Agent Desa</th>
                        <th class="px-4 py-3">Desa / Kelurahan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-center">Nominasi (1a)</th>
                        <th class="px-4 py-3 text-center">Link Dokumen</th>
                        <th class="px-4 py-3">Terakhir Disimpan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="row in filteredAgentLkeRecords" :key="row.agent_id">
                        <tr :class="Number(selectedAgentId) === Number(row.agent_id) ? 'bg-sky-50/70' : 'hover:bg-slate-50/80'" class="transition">
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900 flex items-center gap-1.5">
                                    <span x-text="row.agent_name"></span>
                                    <span x-show="Number(selectedAgentId) === Number(row.agent_id)" class="px-1.5 py-0.5 rounded bg-[#1A75BB] text-white text-[10px] font-bold">Dibuka</span>
                                </div>
                                <div class="text-[11px] font-mono text-slate-500" x-text="row.agent_email"></div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-800" x-text="row.desa"></div>
                                <div class="text-[11px] text-slate-500" x-text="'Kec. ' + row.kecamatan"></div>
                            </td>
                            <td class="px-4 py-3">
                                <span x-show="!row.has_saved" class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">Belum Diisi</span>
                                <span x-show="row.has_saved && row.status !== 'final'" class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">Draft</span>
                                <span x-show="row.has_saved && row.status === 'final'" class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">Final / Terkirim</span>
                            </td>
                            <td class="px-4 py-3 text-center font-bold text-slate-700" x-text="row.nominasi || '-'"></td>
                            <td class="px-4 py-3 text-center font-extrabold text-[#1A75BB] tabular-nums" x-text="row.has_saved ? (row.uploaded_count + ' file') : '-'"></td>
                            <td class="px-4 py-3 text-slate-500" x-text="row.saved_at_label"></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" @click="openAgentLkeRecord(row)"
                                        class="px-2.5 py-1.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-[#1A75BB] border border-sky-200 font-bold text-[11px] transition cursor-pointer inline-flex items-center gap-1">
                                        <i data-lucide="eye" class="w-3 h-3"></i>
                                        <span x-text="row.has_saved ? 'Buka / Edit' : 'Isi Baru'"></span>
                                    </button>
                                    <button type="button" x-show="row.has_saved" @click="deleteAgentLkeRecord(row)"
                                        class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px] transition cursor-pointer inline-flex items-center gap-1">
                                        <i data-lucide="trash-2" class="w-3 h-3"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="filteredAgentLkeRecords.length === 0">
                        <td colspan="7" class="px-4 py-6 text-center text-slate-500">Belum ada data Agent Desa pada filter ini.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Form LKE Blok I-V (Untuk Master Admin BPS, hanya tampil saat Agent dibuka agar tampilan bersih) -->
    <div x-show="!isMasterBps || selectedAgentId" class="space-y-5">
    <!-- Sticky KPI Dashboard (Ringkasan Pengisian Tanpa Skor) -->
    <div class="sticky top-2 z-30 bg-[#F1F5F9]/95 backdrop-blur-md py-2 rounded-2xl space-y-2.5">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
            <!-- KPI 1: Mode Pengajuan -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-2xs flex items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Status Nominasi (1a)</div>
                    <div class="mt-1 flex items-baseline gap-1.5">
                        <span class="text-lg sm:text-xl font-black text-slate-900" x-text="form.b2_1a === 1 ? 'Diajukan (Ya)' : 'Tidak Diajukan'">Tidak Diajukan</span>
                    </div>
                    <div class="text-[10px] font-semibold text-slate-500 mt-1" x-text="form.b2_1a === 1 ? 'Menampilkan seluruh indikator Blok II–V' : 'Hanya menampilkan indikator wajib non-nominasi'"></div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-[#1A75BB] flex items-center justify-center shrink-0">
                    <i data-lucide="trophy" class="w-5 h-5"></i>
                </div>
            </div>

            <!-- KPI 2: Kelengkapan Bukti Dukung -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-2xs flex items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Kelengkapan Link Dokumen</div>
                    <div class="mt-1 flex items-baseline gap-1.5">
                        <span class="text-2xl font-black text-slate-900 tabular-nums" x-text="evidenceStats.uploaded">0</span>
                        <span class="text-xs font-bold text-slate-400" x-text="'/ ' + evidenceStats.required + ' soal (min. 1 link/soal)'">/ 0 soal</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-100 rounded-full mt-2 overflow-hidden">
                        <div class="h-full bg-[#1A75BB] transition-all duration-300" :style="`width: ${evidenceStats.required > 0 ? Math.min(100, Math.round((evidenceStats.uploaded / evidenceStats.required) * 100)) : 0}%`"></div>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-[#1A75BB] flex items-center justify-center shrink-0">
                    <i data-lucide="folder-check" class="w-5 h-5"></i>
                </div>
            </div>

            <!-- KPI 3: Status Pengisian LKE -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-2xs flex items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Status Pengisian LKE</div>
                    <div class="mt-1 flex items-baseline gap-1.5">
                        <span class="text-lg sm:text-xl font-black text-slate-900" x-text="form.status === 'final' ? 'Final / Terkirim' : 'Draft Tersimpan'">Draft Tersimpan</span>
                    </div>
                    <div class="text-[10px] font-semibold text-slate-500 mt-1">Format pernyataan &amp; bukti dukung link file</div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-[#155A91] flex items-center justify-center shrink-0">
                    <i data-lucide="file-check-2" class="w-5 h-5"></i>
                </div>
            </div>
        </div>

        <!-- Sticky Navigation Stepper (Scroll ke Blok) -->
        <div class="bg-white rounded-2xl p-2 border border-slate-200 shadow-2xs flex flex-wrap items-center gap-1.5 overflow-x-auto">
            <template x-for="tab in blockTabs" :key="tab.id">
                <button type="button" @click="scrollToBlock(tab.id)"
                    :class="activeBlock === tab.id ? 'bg-[#1A75BB] text-white shadow-xs' : 'bg-slate-50 hover:bg-sky-50 text-slate-700 border border-slate-200'"
                    class="px-3.5 py-2 rounded-xl text-xs font-extrabold transition cursor-pointer inline-flex items-center gap-1.5 whitespace-nowrap">
                    <span x-text="tab.label"></span>
                </button>
            </template>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- BLOK I. IDENTITAS DESA/KELURAHAN (Auto-filled / Read-Only)            -->
    <!-- ===================================================================== -->
    <div id="lke-blok1" class="scroll-mt-36 bg-white rounded-3xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="bg-slate-50 border-b border-slate-200 text-slate-900 px-6 py-3.5 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <i data-lucide="map-pin" class="w-5 h-5 text-[#1A75BB]"></i>
                <h3 class="text-sm sm:text-base font-black tracking-wide uppercase">Blok I. Identitas Desa/Kelurahan</h3>
            </div>
            <span class="px-3 py-1 rounded-full bg-white border border-slate-200 text-slate-600 text-[11px] font-semibold">Auto-filled • Terkunci Sesi</span>
        </div>
        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 text-xs">
            <div class="p-3.5 rounded-2xl bg-[#F1F5F9] border border-slate-200">
                <div class="text-[10px] font-bold uppercase text-slate-400">Provinsi</div>
                <div class="font-extrabold text-slate-900 mt-1" x-text="identity.provinsi">Sulawesi Tenggara</div>
            </div>
            <div class="p-3.5 rounded-2xl bg-[#F1F5F9] border border-slate-200">
                <div class="text-[10px] font-bold uppercase text-slate-400">Kabupaten / Kota</div>
                <div class="font-extrabold text-slate-900 mt-1" x-text="identity.kabupaten">Kabupaten Kolaka Utara</div>
            </div>
            <div class="p-3.5 rounded-2xl bg-[#F1F5F9] border border-slate-200">
                <div class="text-[10px] font-bold uppercase text-slate-400">Kecamatan</div>
                <div class="font-extrabold text-slate-900 mt-1" x-text="identity.kecamatan">Kodeoha</div>
            </div>
            <div class="p-3.5 rounded-2xl bg-[#F1F5F9] border border-slate-200">
                <div class="text-[10px] font-bold uppercase text-slate-400">Desa / Kelurahan</div>
                <div class="font-extrabold text-[#1A75BB] mt-1" x-text="identity.desa">Desa Kamisi</div>
            </div>
            <div class="p-3.5 rounded-2xl bg-[#F1F5F9] border border-slate-200 flex flex-col justify-between">
                <div class="text-[10px] font-bold uppercase text-slate-400">Klasifikasi Wilayah</div>
                <div class="mt-1">
                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-white text-slate-700 border border-slate-300 font-black text-[11px]" x-text="identity.klasifikasi">Perdesaan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- BLOK II. PENGAJUAN NOMINASI DESA CANTIK TERBAIK                       -->
    <!-- ===================================================================== -->
    <div id="lke-blok2" class="scroll-mt-36 bg-white rounded-3xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="bg-slate-50 border-b border-slate-200 text-slate-900 px-6 py-3.5 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <i data-lucide="trophy" class="w-5 h-5 text-[#1A75BB]"></i>
                <h3 class="text-sm sm:text-base font-black tracking-wide uppercase">Blok II. Pengajuan Nominasi Desa Cantik Terbaik</h3>
            </div>
            <span class="px-3 py-1 rounded-full bg-white border border-slate-200 text-slate-600 text-[11px] font-semibold">Logika Kondisional</span>
        </div>
        <div class="p-6 space-y-5 text-xs">
            <!-- 1a -->
            <div class="p-4 rounded-2xl bg-[#F1F5F9] border border-slate-200 space-y-3">
                <div class="font-extrabold text-slate-900 text-sm">
                    1a. Apakah Desa/Kelurahan akan diajukan dalam penilaian nominasi Desa Cantik terbaik?
                </div>
                <div class="flex flex-wrap gap-3">
                    <label class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border bg-white cursor-pointer font-bold"
                        :class="form.b2_1a === 1 ? 'border-[#1A75BB] ring-2 ring-[#1A75BB]/20 text-[#1A75BB]' : 'border-slate-200 text-slate-700'">
                        <input type="radio" name="lke_b2_1a" :value="1" x-model.number="form.b2_1a" @change="syncNominasiRows()" class="accent-[#1A75BB]">
                        <span>Ya</span>
                    </label>
                    <label class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border bg-white cursor-pointer font-bold"
                        :class="form.b2_1a === 0 ? 'border-slate-700 ring-2 ring-slate-300 text-slate-900' : 'border-slate-200 text-slate-700'">
                        <input type="radio" name="lke_b2_1a" :value="0" x-model.number="form.b2_1a" class="accent-slate-700">
                        <span>Tidak</span>
                    </label>
                </div>
            </div>

            <!-- 2a, 2b, 2c (Conditional) -->
            <div x-show="form.b2_1a === 1" x-transition class="space-y-4 p-4 rounded-2xl border border-sky-200 bg-sky-50/40">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-bold text-slate-800 mb-1.5">2a. Jumlah desa/kelurahan dari Kab/Kota yang diajukan (min. 1)</label>
                        <input type="number" min="1" max="50" x-model.number="form.b2_2a" @input="syncNominasiRows()"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-bold text-slate-900 focus:outline-none focus:border-[#1A75BB]">
                    </div>
                    <div>
                        <label class="block font-bold text-slate-800 mb-1.5">2c. Ranking desa di Kab/Kota (1 s.d. <span x-text="form.b2_2a || 1"></span>)</label>
                        <input type="number" min="1" :max="form.b2_2a || 1" x-model.number="form.b2_2c"
                            :class="b2RankInvalid ? 'border-rose-500 ring-2 ring-rose-200 bg-rose-50' : 'border-slate-300 bg-white'"
                            class="w-full px-3.5 py-2.5 rounded-xl border font-bold text-slate-900 focus:outline-none">
                        <p x-show="b2RankInvalid" class="text-[11px] font-bold text-rose-600 mt-1">
                            Ranking harus berada di antara 1 sampai <span x-text="form.b2_2a || 1"></span>.
                        </p>
                    </div>
                </div>

                <div>
                    <label class="block font-bold text-slate-800 mb-2">2b. Daftar Desa/Kelurahan yang Diajukan</label>
                    <div class="space-y-2">
                        <template x-for="(rowName, idx) in form.b2_2b" :key="idx">
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-800 border border-slate-200 font-bold flex items-center justify-center shrink-0" x-text="idx + 1"></span>
                                <input type="text" x-model="form.b2_2b[idx]" :readonly="idx === 0"
                                    :class="idx === 0 ? 'bg-slate-100 text-slate-700 font-bold cursor-not-allowed' : 'bg-white text-slate-900'"
                                    :placeholder="idx === 0 ? identity.desa : 'Masukkan nama desa nominasi ke-' + (idx + 1)"
                                    class="flex-1 px-3.5 py-2 rounded-xl border border-slate-300 text-xs">
                                <span x-show="idx === 0" class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold shrink-0">Desa Sesi Login</span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- BLOK III. CAKUPAN PENILAIAN MANDIRI DESA/KELURAHAN                    -->
    <!-- ===================================================================== -->
    <div id="lke-blok3" class="scroll-mt-36 space-y-5">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="bg-slate-50 border-b border-slate-200 text-slate-900 px-6 py-3.5 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm sm:text-base font-black tracking-wide uppercase">Blok III. Cakupan Penilaian Mandiri Desa/Kelurahan</h3>
                    <p class="text-[11px] text-slate-500">Dapat diisi oleh Agent Desa (pernyataan &amp; tautan file bukti dukung).</p>
                </div>
                <span class="px-3 py-1 rounded-full text-[11px] font-black"
                    :class="canEditBlok3 ? 'bg-[#1A75BB] text-white' : 'bg-slate-200 text-slate-700'"
                    x-text="canEditBlok3 ? 'Editable (Agent Desa)' : 'Read-Only (Mode BPS)'"></span>
            </div>

            <fieldset :disabled="!canEditBlok3" class="p-5 sm:p-6 space-y-6 text-xs disabled:opacity-80">
                <!-- ASPEK I (Hanya untuk Nominasi Ya = 1) -->
                <div x-show="form.b2_1a === 1" x-transition class="space-y-4">
                    <div class="px-4 py-2.5 rounded-xl bg-slate-100 border-l-4 border-[#1A75BB] text-slate-800 font-bold text-xs sm:text-sm flex items-center justify-between">
                        <span>Aspek I: Tata Kelola Desa Cantik</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-slate-600 text-[11px]">3a – 4b</span>
                    </div>

                    <template x-for="indKey in ['b3_3a', 'b3_4a', 'b3_4b'].filter(k => !isIndicatorDeleted(k))" :key="indKey">
                        <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3">
                            <div class="font-extrabold text-slate-900" x-text="statementDocMap[indKey].statement"></div>
                            <div class="space-y-2 pt-1">
                                <div class="text-[11px] font-bold text-slate-700">Dokumen yang diminta &amp; Link File <span class="font-normal text-slate-500">(masukkan link file langsung, bukan link folder Google Drive)</span>:</div>
                                <template x-for="doc in statementDocMap[indKey].docs" :key="doc.key">
                                    <div class="p-2.5 rounded-xl bg-white border border-slate-200 space-y-1.5">
                                        <div class="text-[11px] font-bold text-slate-800" x-text="doc.label"></div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <input type="url" x-model="form.evidenceLinks[doc.key]" :disabled="!canEditBlok3"
                                                placeholder="Tempel link FILE dokumen (bukan link folder Drive)"
                                                class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 font-mono text-[11px]">
                                            <a x-show="form.evidenceLinks[doc.key]" :href="form.evidenceLinks[doc.key]" target="_blank" rel="noopener"
                                                class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                            <button type="button" x-show="form.evidenceLinks[doc.key]" @click="form.evidenceLinks[doc.key] = ''"
                                                class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                                        </div>
                                        <p x-show="isDriveFolderUrl(form.evidenceLinks[doc.key])" class="text-[11px] font-bold text-rose-600">
                                            Link yang dimasukkan terdeteksi sebagai folder Google Drive. Harap masukkan link file langsung, bukan folder Drive.
                                        </p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- ASPEK II -->
                <div class="space-y-4">
                    <div class="px-4 py-2.5 rounded-xl bg-slate-100 border-l-4 border-[#1A75BB] text-slate-800 font-bold text-xs sm:text-sm flex items-center justify-between">
                        <span>Aspek II: Kapasitas Statistik</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-slate-600 text-[11px]" x-text="form.b2_1a === 1 ? '5a – 9a' : '5a, 6a, 6b, 9a'">5a – 9a</span>
                    </div>

                    <!-- 5a -->
                    <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3">
                        <div class="font-extrabold text-slate-900" x-text="statementDocMap.b3_5a.statement"></div>
                        <div class="space-y-2 pt-1">
                            <div class="text-[11px] font-bold text-slate-700">Dokumen yang diminta &amp; Link File <span class="font-normal text-slate-500">(masukkan link file langsung, bukan link folder Google Drive)</span>:</div>
                            <template x-for="doc in statementDocMap.b3_5a.docs" :key="doc.key">
                                <div class="p-2.5 rounded-xl bg-white border border-slate-200 space-y-1.5">
                                    <div class="text-[11px] font-bold text-slate-800" x-text="doc.label"></div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <input type="url" x-model="form.evidenceLinks[doc.key]" :disabled="!canEditBlok3"
                                            placeholder="Tempel link FILE dokumen (bukan link folder Drive)"
                                            class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 font-mono text-[11px]">
                                        <a x-show="form.evidenceLinks[doc.key]" :href="form.evidenceLinks[doc.key]" target="_blank" rel="noopener"
                                            class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                        <button type="button" x-show="form.evidenceLinks[doc.key]" @click="form.evidenceLinks[doc.key] = ''"
                                            class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                                    </div>
                                    <p x-show="isDriveFolderUrl(form.evidenceLinks[doc.key])" class="text-[11px] font-bold text-rose-600">
                                        Link yang dimasukkan terdeteksi sebagai folder Google Drive. Harap masukkan link file langsung, bukan folder Drive.
                                    </p>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- 6a & 6b -->
                    <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3">
                        <div>
                            <div class="font-extrabold text-slate-900" x-text="statementDocMap.b3_6a.statement"></div>
                            <a href="http://s.bps.go.id/Kuesioner-IdentifikasiDescan2026" target="_blank" rel="noopener" class="text-[11px] font-bold text-[#1A75BB] hover:underline inline-flex items-center gap-1 mt-0.5">
                                <span>Template Kuesioner Identifikasi 2026</span>
                                <i data-lucide="external-link" class="w-3 h-3"></i>
                            </a>
                        </div>
                        <div class="space-y-2 pt-1">
                            <div class="text-[11px] font-bold text-slate-700">Dokumen yang diminta &amp; Link File <span class="font-normal text-slate-500">(masukkan link file langsung, bukan link folder Google Drive)</span>:</div>
                            <template x-for="doc in statementDocMap.b3_6a.docs" :key="doc.key">
                                <div class="p-2.5 rounded-xl bg-white border border-slate-200 space-y-1.5">
                                    <div class="text-[11px] font-bold text-slate-800" x-text="doc.label"></div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <input type="url" x-model="form.evidenceLinks[doc.key]" :disabled="!canEditBlok3"
                                            placeholder="Tempel link FILE dokumen (bukan link folder Drive)"
                                            class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 font-mono text-[11px]">
                                        <a x-show="form.evidenceLinks[doc.key]" :href="form.evidenceLinks[doc.key]" target="_blank" rel="noopener"
                                            class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                        <button type="button" x-show="form.evidenceLinks[doc.key]" @click="form.evidenceLinks[doc.key] = ''"
                                            class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                                    </div>
                                    <p x-show="isDriveFolderUrl(form.evidenceLinks[doc.key])" class="text-[11px] font-bold text-rose-600">
                                        Link yang dimasukkan terdeteksi sebagai folder Google Drive. Harap masukkan link file langsung, bukan folder Drive.
                                    </p>
                                </div>
                            </template>
                        </div>
                        <div class="pt-2 border-t border-slate-200/80 space-y-2">
                            <label class="block font-bold text-slate-800">6b. Kegiatan yang dilaksanakan pada Program Desa Cantik di Desa/Kelurahan sesuai hasil identifikasi kebutuhan (rincian 1001b pada kuesioner identifikasi kebutuhan).</label>
                            <textarea rows="2" x-model="form.b3_6b" :disabled="!canEditBlok3"
                                placeholder="Contoh: Pendataan Profil UMKM & Kesejahteraan Warga Dusun I–III"
                                class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white disabled:bg-slate-200 text-xs"></textarea>
                            <div class="p-2.5 rounded-xl bg-white border border-slate-200 space-y-1.5">
                                <div class="text-[11px] font-bold text-rose-700">Dokumen yang diminta: Kuesioner Identifikasi yang sudah terisi <span class="font-normal text-slate-500">(masukkan link file langsung, bukan link folder Google Drive)</span></div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <input type="url" x-model="form.evidenceLinks['b3_6b_1']" :disabled="!canEditBlok3"
                                        placeholder="Tempel link FILE dokumen atau unggah file/screenshot"
                                        class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 font-mono text-[11px]">
                                    <label x-show="canEditBlok3"
                                        :class="{ 'opacity-60 pointer-events-none': uploadingEvidenceKey === 'b3_6b_1' }"
                                        class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] hover:bg-[#125488] text-white font-bold text-[11px] cursor-pointer inline-flex items-center gap-1 shrink-0 transition">
                                        <i class="bi bi-cloud-upload-fill"></i>
                                        <span x-text="uploadingEvidenceKey === 'b3_6b_1' ? 'Mengunggah...' : 'Unggah File / Screenshot'"></span>
                                        <input type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.png,.jpg,.jpeg,.webp,image/*" class="hidden" @change="uploadEvidenceFile($event, 'b3_6b_1')">
                                    </label>
                                    <a x-show="form.evidenceLinks['b3_6b_1']" :href="form.evidenceLinks['b3_6b_1']" target="_blank" rel="noopener"
                                        class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                    <button type="button" x-show="form.evidenceLinks['b3_6b_1']" @click="form.evidenceLinks['b3_6b_1'] = ''"
                                        class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                                </div>
                                <p x-show="isDriveFolderUrl(form.evidenceLinks['b3_6b_1'])" class="text-[11px] font-bold text-rose-600">
                                    Link yang dimasukkan terdeteksi sebagai folder Google Drive. Harap masukkan link file langsung, bukan folder Drive.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- 7a: Pengumpulan/Inventarisasi Data (6 Sub-item, hanya untuk Nominasi Ya = 1) -->
                    <div x-show="form.b2_1a === 1" x-transition class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3">
                        <div>
                            <div class="font-extrabold text-slate-900">7a. Desa/kelurahan melaksanakan pengumpulan/inventarisasi data lengkap sesuai kebutuhan desa/kelurahan.</div>
                            <div class="mt-1 px-3 py-1.5 rounded-lg bg-sky-50 border border-sky-200 text-[11px] text-[#155A91]">
                                <span class="font-bold">Hasil Identifikasi Kebutuhan (6b):</span>
                                <span class="italic" x-text="form.b3_6b ? ('“' + form.b3_6b + '”') : 'Belum diisi pada indikator 6b'"></span>
                            </div>
                        </div>
                        <div class="space-y-2.5">
                            <template x-for="sub in sub7aList" :key="sub.key">
                                <div class="p-3 rounded-xl border border-slate-200 bg-white space-y-2">
                                    <div class="font-bold text-slate-900" x-text="sub.label"></div>
                                    <div class="text-[11px] font-semibold text-slate-600">Link File Dokumen yang diminta <span class="font-normal text-slate-500">(masukkan link file langsung, bukan link folder Google Drive)</span>:</div>
                                    <div class="space-y-2">
                                        <template x-for="doc in sub.docs" :key="doc.key">
                                            <div class="p-2 rounded-lg bg-slate-50 border border-slate-200 space-y-1">
                                                <div class="text-[11px] font-bold text-slate-800" x-text="doc.label"></div>
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <input type="url" x-model="form.evidenceLinks[doc.key]" :disabled="!canEditBlok3"
                                                        placeholder="Tempel link FILE dokumen (bukan link folder Drive)"
                                                        class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 font-mono text-[11px]">
                                                    <a x-show="form.evidenceLinks[doc.key]" :href="form.evidenceLinks[doc.key]" target="_blank" rel="noopener"
                                                        class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                                    <button type="button" x-show="form.evidenceLinks[doc.key]" @click="form.evidenceLinks[doc.key] = ''"
                                                        class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                                                </div>
                                                <p x-show="isDriveFolderUrl(form.evidenceLinks[doc.key])" class="text-[11px] font-bold text-rose-600">
                                                    Link yang dimasukkan terdeteksi sebagai folder Google Drive. Harap masukkan link file langsung, bukan folder Drive.
                                                </p>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- 8a (Hanya untuk Nominasi Ya = 1) -->
                    <div x-show="form.b2_1a === 1" x-transition class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3">
                        <div class="font-extrabold text-slate-900" x-text="statementDocMap.b3_8a.statement"></div>
                        <div class="space-y-2 pt-1">
                            <div class="text-[11px] font-bold text-slate-700">Dokumen yang diminta &amp; Link File <span class="font-normal text-slate-500">(masukkan link file langsung, bukan link folder Google Drive)</span>:</div>
                            <template x-for="doc in statementDocMap.b3_8a.docs" :key="doc.key">
                                <div class="p-2.5 rounded-xl bg-white border border-slate-200 space-y-1.5">
                                    <div class="text-[11px] font-bold text-slate-800" x-text="doc.label"></div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <input type="url" x-model="form.evidenceLinks[doc.key]" :disabled="!canEditBlok3"
                                            placeholder="Tempel link FILE dokumen (bukan link folder Drive)"
                                            class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 font-mono text-[11px]">
                                        <a x-show="form.evidenceLinks[doc.key]" :href="form.evidenceLinks[doc.key]" target="_blank" rel="noopener"
                                            class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                        <button type="button" x-show="form.evidenceLinks[doc.key]" @click="form.evidenceLinks[doc.key] = ''"
                                            class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                                    </div>
                                    <p x-show="isDriveFolderUrl(form.evidenceLinks[doc.key])" class="text-[11px] font-bold text-rose-600">
                                        Link yang dimasukkan terdeteksi sebagai folder Google Drive. Harap masukkan link file langsung, bukan folder Drive.
                                    </p>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- 9a: Penyajian Data (6 Sub-item) -->
                    <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3">
                        <div>
                            <div class="font-extrabold text-slate-900">9a. Penyajian data untuk masyarakat luas oleh Agen Statistik Desa/Kelurahan.</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Unggah link file dokumen (PDF) untuk masing-masing media penyajian data di bawah ini.</div>
                        </div>
                        <div class="space-y-2.5">
                            <template x-for="sub in sub9aList" :key="'doc_' + sub.key">
                                <div class="p-3 rounded-xl border border-slate-200 bg-white space-y-2">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="font-bold text-slate-900" x-text="sub.label"></span>
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <template x-if="(sub.key === 'monografi' || sub.key === 'profil') && getTemplate9a(sub.key)?.url">
                                                <a :href="getTemplate9a(sub.key).url" :download="getTemplate9a(sub.key).name || ('template-' + sub.key + '-' + desaKey)" target="_blank" rel="noopener"
                                                    class="px-2.5 py-1 rounded-lg bg-[#EFF6FF] hover:bg-sky-100 text-[#1A75BB] border border-[#BFDBFE] font-bold text-[11px] inline-flex items-center gap-1 text-decoration-none transition">
                                                    <i class="bi bi-download"></i>
                                                    <span>Download Template</span>
                                                </a>
                                            </template>
                                            <template x-if="(sub.key === 'monografi' || sub.key === 'profil') && !getTemplate9a(sub.key)?.url">
                                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-400 border border-slate-200 font-semibold text-[11px] inline-flex items-center gap-1" title="Template belum diunggah oleh Master Admin BPS">
                                                    <i class="bi bi-download"></i>
                                                    <span>Download Template (Belum Ada)</span>
                                                </span>
                                            </template>
                                            <template x-if="(sub.key === 'monografi' || sub.key === 'profil') && getPublication9a(sub.key)?.url">
                                                <a :href="getPublication9a(sub.key).url" :download="getPublication9a(sub.key).name || ('publikasi-' + sub.key + '-' + desaKey)" target="_blank" rel="noopener"
                                                    class="px-2.5 py-1 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 font-bold text-[11px] inline-flex items-center gap-1 text-decoration-none transition">
                                                    <i class="bi bi-journal-arrow-down"></i>
                                                    <span>Download Publikasi</span>
                                                </a>
                                            </template>
                                            <template x-if="(sub.key === 'monografi' || sub.key === 'profil') && !getPublication9a(sub.key)?.url">
                                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-400 border border-slate-200 font-semibold text-[11px] inline-flex items-center gap-1" title="Publikasi belum diunggah oleh Master Admin BPS">
                                                    <i class="bi bi-journal-arrow-down"></i>
                                                    <span>Download Publikasi (Belum Ada)</span>
                                                </span>
                                            </template>
                                            <template x-if="sub.key === 'monografi' && getCoverGuide9a(sub.key)?.url">
                                                <a :href="getCoverGuide9a(sub.key).url" :download="getCoverGuide9a(sub.key).name || ('panduan-sampul-' + sub.key + '-' + desaKey)" target="_blank" rel="noopener"
                                                    class="px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-[11px] inline-flex items-center gap-1 text-decoration-none transition">
                                                    <i class="bi bi-file-earmark-richtext"></i>
                                                    <span>Download Panduan Edit Sampul</span>
                                                </a>
                                            </template>
                                            <template x-if="sub.key === 'monografi' && !getCoverGuide9a(sub.key)?.url">
                                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-400 border border-slate-200 font-semibold text-[11px] inline-flex items-center gap-1" title="Panduan mengubah sampul belum diunggah oleh Master Admin BPS">
                                                    <i class="bi bi-file-earmark-richtext"></i>
                                                    <span>Download Panduan Edit Sampul (Belum Ada)</span>
                                                </span>
                                            </template>
                                            <template x-if="(sub.key === 'monografi' || sub.key === 'profil') && isMasterBps">
                                                <span class="inline-flex items-center gap-1">
                                                    <label :class="{ 'opacity-60 pointer-events-none': uploading9aTemplateKey === (desaKey + ':' + sub.key) }"
                                                        class="px-2.5 py-1 rounded-lg bg-[#1A75BB] hover:bg-[#125488] text-white font-bold text-[11px] cursor-pointer inline-flex items-center gap-1 transition">
                                                        <i class="bi bi-cloud-upload-fill"></i>
                                                        <span x-text="uploading9aTemplateKey === (desaKey + ':' + sub.key) ? 'Mengunggah...' : (getTemplate9a(sub.key)?.url ? 'Ganti Template' : 'Upload Template')"></span>
                                                        <input type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.png,.jpg,.jpeg,.webp" class="hidden" @change="upload9aTemplate($event, sub.key, desaKey)">
                                                    </label>
                                                    <button type="button" x-show="getTemplate9a(sub.key)?.url" @click="remove9aTemplate(sub.key, desaKey)"
                                                        class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px] cursor-pointer">
                                                        Hapus
                                                    </button>
                                                    <label :class="{ 'opacity-60 pointer-events-none': uploading9aTemplateKey === ('pub:' + desaKey + ':' + sub.key) }"
                                                        class="px-2.5 py-1 rounded-lg bg-[#156EB6] hover:bg-[#0E4D84] text-white font-bold text-[11px] cursor-pointer inline-flex items-center gap-1 transition">
                                                        <i class="bi bi-cloud-upload-fill"></i>
                                                        <span x-text="uploading9aTemplateKey === ('pub:' + desaKey + ':' + sub.key) ? 'Mengunggah...' : (getPublication9a(sub.key)?.url ? 'Ganti Publikasi' : 'Upload Publikasi')"></span>
                                                        <input type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.png,.jpg,.jpeg,.webp" class="hidden" @change="upload9aPublication($event, sub.key, desaKey)">
                                                    </label>
                                                    <button type="button" x-show="getPublication9a(sub.key)?.url" @click="remove9aPublication(sub.key, desaKey)"
                                                        class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px] cursor-pointer">
                                                        Hapus Pub
                                                    </button>
                                                    <template x-if="sub.key === 'monografi'">
                                                        <span class="inline-flex items-center gap-1">
                                                            <label :class="{ 'opacity-60 pointer-events-none': uploading9aTemplateKey === ('cover:' + desaKey + ':' + sub.key) }"
                                                                class="px-2.5 py-1 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-bold text-[11px] cursor-pointer inline-flex items-center gap-1 transition">
                                                                <i class="bi bi-cloud-upload-fill"></i>
                                                                <span x-text="uploading9aTemplateKey === ('cover:' + desaKey + ':' + sub.key) ? 'Mengunggah...' : (getCoverGuide9a(sub.key)?.url ? 'Ganti Panduan Edit Sampul' : 'Upload Panduan Edit Sampul')"></span>
                                                                <input type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.png,.jpg,.jpeg,.webp" class="hidden" @change="upload9aCoverGuide($event, sub.key, desaKey)">
                                                            </label>
                                                            <button type="button" x-show="getCoverGuide9a(sub.key)?.url" @click="remove9aCoverGuide(sub.key, desaKey)"
                                                                class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px] cursor-pointer">
                                                                Hapus Panduan
                                                            </button>
                                                        </span>
                                                    </template>
                                                </span>
                                            </template>
                                            <span class="text-[11px] font-semibold text-slate-500" x-text="'Dokumen: ' + (sub.docLabel || 'PDF')"></span>
                                        </div>
                                    </div>
                                    <input x-show="sub.key === 'buku_lain'" type="text" x-model="form.b3_9a_other_title"
                                        placeholder="Tuliskan judul buku publikasi lainnya..."
                                        class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-slate-50 text-[11px]">
                                    <div class="space-y-1">
                                        <div class="text-[11px] font-semibold text-slate-600">Link File Dokumen <span class="font-normal text-slate-500">(link file langsung, bukan link folder Google Drive)</span></div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <input type="url" x-model="form.evidenceLinks['b3_9a_' + sub.key]" :disabled="!canEditBlok3"
                                                placeholder="Tempel link FILE dokumen (bukan link folder Drive)"
                                                class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 font-mono text-[11px]">
                                            <a x-show="form.evidenceLinks['b3_9a_' + sub.key]" :href="form.evidenceLinks['b3_9a_' + sub.key]" target="_blank" rel="noopener"
                                                class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                            <button type="button" x-show="form.evidenceLinks['b3_9a_' + sub.key]" @click="form.evidenceLinks['b3_9a_' + sub.key] = ''"
                                                class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                                        </div>
                                        <p x-show="isDriveFolderUrl(form.evidenceLinks['b3_9a_' + sub.key])" class="text-[11px] font-bold text-rose-600">
                                            Link yang dimasukkan terdeteksi sebagai folder Google Drive. Harap masukkan link file langsung, bukan folder Drive.
                                        </p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- ASPEK III (Hanya untuk Nominasi Ya = 1) -->
                <div x-show="form.b2_1a === 1" x-transition class="space-y-4">
                    <div class="px-4 py-2.5 rounded-xl bg-slate-100 border-l-4 border-[#1A75BB] text-slate-800 font-bold text-xs sm:text-sm flex items-center justify-between">
                        <span>Aspek III: Manajemen Data di Desa/Kelurahan</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-slate-600 text-[11px]">10a – 14a</span>
                    </div>

                    <template x-for="indKey in ['b3_10a', 'b3_11a', 'b3_11b', 'b3_12a', 'b3_12b', 'b3_13a', 'b3_14a1', 'b3_14a2'].filter(k => !isIndicatorDeleted(k))" :key="indKey">
                        <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3">
                            <div>
                                <div class="font-extrabold text-slate-900" x-text="statementDocMap[indKey].statement"></div>
                                <template x-if="statementDocMap[indKey].linkUrl">
                                    <a :href="statementDocMap[indKey].linkUrl" target="_blank" rel="noopener" class="text-[11px] font-bold text-[#1A75BB] hover:underline inline-flex items-center gap-1 mt-0.5">
                                        <span x-text="statementDocMap[indKey].linkLabel"></span>
                                        <i data-lucide="external-link" class="w-3 h-3"></i>
                                    </a>
                                </template>
                            </div>
                            <div class="space-y-2 pt-1">
                                <div class="text-[11px] font-bold text-slate-700">Dokumen yang diminta &amp; Link File <span class="font-normal text-slate-500">(masukkan link file langsung, bukan link folder Google Drive)</span>:</div>
                                <template x-for="doc in statementDocMap[indKey].docs" :key="doc.key">
                                    <div class="p-2.5 rounded-xl bg-white border border-slate-200 space-y-1.5">
                                        <div class="text-[11px] font-bold text-slate-800" x-text="doc.label"></div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <input type="url" x-model="form.evidenceLinks[doc.key]" :disabled="!canEditBlok3"
                                                placeholder="Tempel link FILE dokumen (bukan link folder Drive)"
                                                class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 font-mono text-[11px]">
                                            <a x-show="form.evidenceLinks[doc.key]" :href="form.evidenceLinks[doc.key]" target="_blank" rel="noopener"
                                                class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                            <button type="button" x-show="form.evidenceLinks[doc.key]" @click="form.evidenceLinks[doc.key] = ''"
                                                class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                                        </div>
                                        <p x-show="isDriveFolderUrl(form.evidenceLinks[doc.key])" class="text-[11px] font-bold text-rose-600">
                                            Link yang dimasukkan terdeteksi sebagai folder Google Drive. Harap masukkan link file langsung, bukan folder Drive.
                                        </p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                    <!-- Soal Tambahan Blok III (Dibuat oleh Master Admin BPS) -->
                    <template x-for="cq in customQuestions.filter(q => q.block === 'blok3')" :key="cq.id">
                        <div class="p-4 rounded-2xl border border-[#BFDBFE] bg-[#F1F6FA]/70 space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="font-extrabold text-slate-900" x-text="(cq.code ? (cq.code + '. ') : '') + cq.statement"></div>
                                <span class="px-2 py-0.5 rounded-full bg-sky-100 text-[#1A75BB] text-[10px] font-bold shrink-0">Soal Tambahan</span>
                            </div>
                            <div class="p-2.5 rounded-xl bg-white border border-slate-200 space-y-1.5">
                                <div class="text-[11px] font-bold text-slate-800" x-text="cq.doc_label || 'Dokumen Bukti Dukung'"></div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <input type="url" x-model="form.evidenceLinks[cq.doc_key]" :disabled="!canEditBlok3"
                                        placeholder="Tempel link FILE dokumen atau unggah file"
                                        class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 font-mono text-[11px]">
                                    <label x-show="canEditBlok3"
                                        :class="{ 'opacity-60 pointer-events-none': uploadingEvidenceKey === cq.doc_key }"
                                        class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] hover:bg-[#125488] text-white font-bold text-[11px] cursor-pointer inline-flex items-center gap-1 shrink-0 transition">
                                        <i class="bi bi-cloud-upload-fill"></i>
                                        <span x-text="uploadingEvidenceKey === cq.doc_key ? 'Mengunggah...' : 'Unggah File'"></span>
                                        <input type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.png,.jpg,.jpeg,.webp,image/*" class="hidden" @change="uploadEvidenceFile($event, cq.doc_key)">
                                    </label>
                                    <a x-show="form.evidenceLinks[cq.doc_key]" :href="form.evidenceLinks[cq.doc_key]" target="_blank" rel="noopener"
                                        class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                    <button type="button" x-show="form.evidenceLinks[cq.doc_key]" @click="form.evidenceLinks[cq.doc_key] = ''"
                                        class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                                </div>
                                <p x-show="isDriveFolderUrl(form.evidenceLinks[cq.doc_key])" class="text-[11px] font-bold text-rose-600">
                                    Link yang dimasukkan terdeteksi sebagai folder Google Drive. Harap masukkan link file langsung, bukan folder Drive.
                                </p>
                            </div>
                        </div>
                    </template>
                </div>
            </fieldset>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- BLOK IV. PENILAIAN MANDIRI BPS KABUPATEN/KOTA                         -->
    <!-- ===================================================================== -->
    <div id="lke-blok4" class="scroll-mt-36 space-y-5">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="bg-slate-50 border-b border-slate-200 text-slate-900 px-6 py-3.5 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm sm:text-base font-black tracking-wide uppercase">Blok IV. Penilaian Mandiri BPS Kabupaten/Kota</h3>
                    <p class="text-[11px] text-slate-500">Diisi Tim BPS Kabupaten (Read-Only bagi Agent Desa, kecuali Indikator 21).</p>
                </div>
                <span class="px-3 py-1 rounded-full text-[11px] font-black"
                    :class="canEditBlok4 ? 'bg-emerald-400 text-slate-950' : 'bg-slate-200 text-slate-700'"
                    x-text="canEditBlok4 ? 'Editable (Agent Desa & Tim BPS)' : 'Read-Only (Mode Lihat)'"></span>
            </div>

            <div class="p-5 sm:p-6 space-y-6 text-xs">
                <!-- 18a: Pelaksanaan Sosialisasi/Pencanangan Desa Cantik (Editable oleh Agent Desa & BPS) -->
                <div x-show="!isIndicatorDeleted('b4_18a')" class="space-y-4">
                    <div class="px-4 py-2.5 rounded-xl bg-slate-100 border-l-4 border-[#1A75BB] text-slate-800 font-bold text-xs sm:text-sm flex items-center justify-between">
                        <span>Aspek II: Pembinaan Desa Cantik</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-slate-600 text-[11px]">18a</span>
                    </div>
                    <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3">
                        <div class="font-extrabold text-slate-900" x-text="statementDocMap['b4_18a'].statement"></div>
                        <div class="space-y-2 pt-1">
                            <div class="text-[11px] font-bold text-slate-700">Dokumen yang diminta &amp; Link File <span class="font-normal text-slate-500">(masukkan link file langsung, bukan link folder Google Drive)</span>:</div>
                            <template x-for="doc in statementDocMap['b4_18a'].docs" :key="doc.key">
                                <div class="p-2.5 rounded-xl bg-white border border-slate-200 space-y-1.5">
                                    <div class="text-[11px] font-bold text-slate-800" x-text="doc.label"></div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <input type="url" x-model="form.evidenceLinks[doc.key]" :disabled="!canEditBlok3 && !canEditBlok4"
                                            placeholder="Tempel link FILE dokumen (bukan link folder Drive)"
                                            class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 font-mono text-[11px]">
                                        <a x-show="form.evidenceLinks[doc.key]" :href="form.evidenceLinks[doc.key]" target="_blank" rel="noopener"
                                            class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                        <button type="button" x-show="form.evidenceLinks[doc.key]" @click="form.evidenceLinks[doc.key] = ''"
                                            class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                                    </div>
                                    <p x-show="isDriveFolderUrl(form.evidenceLinks[doc.key])" class="text-[11px] font-bold text-rose-600">
                                        Link yang dimasukkan terdeteksi sebagai folder Google Drive. Harap masukkan link file langsung, bukan folder Drive.
                                    </p>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <fieldset :disabled="!canEditBlok4" class="space-y-6 disabled:opacity-75">
                    <!-- Aspek I BPS (Hanya untuk Nominasi Ya = 1) -->
                    <div x-show="form.b2_1a === 1" x-transition class="space-y-4">
                        <div class="px-4 py-2.5 rounded-xl bg-slate-100 border-l-4 border-[#1A75BB] text-slate-800 font-bold text-xs sm:text-sm flex items-center justify-between">
                            <span>Aspek I: Tata Kelola Desa Cantik di BPS Kab/Kota</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-slate-600 text-[11px]">15a – 17b</span>
                        </div>

                        <template x-for="indKey in ['b4_15a', 'b4_16a', 'b4_17a', 'b4_17b'].filter(k => !isIndicatorDeleted(k))" :key="indKey">
                            <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3">
                                <div class="font-extrabold text-slate-900" x-text="statementDocMap[indKey].statement"></div>
                                <div x-show="indKey === 'b4_16a'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-1.5">
                                    <template x-for="sub in sub16bList" :key="sub.key">
                                        <div class="px-3 py-2 rounded-lg border border-slate-200 bg-white font-semibold text-[11px] text-slate-700" x-text="sub.label"></div>
                                    </template>
                                </div>
                                <div class="space-y-2 pt-1">
                                    <div class="text-[11px] font-bold text-slate-700">Dokumen yang diminta &amp; Link File <span class="font-normal text-slate-500">(masukkan link file langsung, bukan link folder Google Drive)</span>:</div>
                                    <template x-for="doc in statementDocMap[indKey].docs" :key="doc.key">
                                        <div class="p-2.5 rounded-xl bg-white border border-slate-200 space-y-1.5">
                                            <div class="text-[11px] font-bold text-slate-800" x-text="doc.label"></div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <input type="url" x-model="form.evidenceLinks[doc.key]" :disabled="!canEditBlok4"
                                                    placeholder="Tempel link FILE dokumen (bukan link folder Drive)"
                                                    class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 font-mono text-[11px]">
                                                <a x-show="form.evidenceLinks[doc.key]" :href="form.evidenceLinks[doc.key]" target="_blank" rel="noopener"
                                                    class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                                <button type="button" x-show="form.evidenceLinks[doc.key]" @click="form.evidenceLinks[doc.key] = ''"
                                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                                            </div>
                                            <p x-show="isDriveFolderUrl(form.evidenceLinks[doc.key])" class="text-[11px] font-bold text-rose-600">
                                                Link yang dimasukkan terdeteksi sebagai folder Google Drive. Harap masukkan link file langsung, bukan folder Drive.
                                            </p>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- Aspek II & III BPS (19a, 19b, 20a1, 20a2, 20b - hanya untuk Nominasi Ya = 1) -->
                    <div x-show="form.b2_1a === 1" x-transition class="space-y-4">
                        <div class="px-4 py-2.5 rounded-xl bg-slate-100 border-l-4 border-[#1A75BB] text-slate-800 font-bold text-xs sm:text-sm flex items-center justify-between">
                            <span>Aspek II &amp; III: Pembinaan &amp; Pencapaian Tujuan</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-slate-600 text-[11px]">19a – 20b</span>
                        </div>
                        <div class="space-y-4">
                            <template x-for="indKey in ['b4_19a', 'b4_19b', 'b4_20a2', 'b4_20b'].filter(k => !isIndicatorDeleted(k))" :key="indKey">
                                <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3">
                                    <div class="font-extrabold text-slate-900" x-text="statementDocMap[indKey].statement"></div>
                                    <div x-show="form.b2_1a === 1 && indKey === 'b4_20a2'" class="pb-1">
                                        <label class="block text-[11px] font-bold text-slate-700 mb-1">20a1. Jumlah Perangkat Desa/Kelurahan sesuai dengan SOTK</label>
                                        <input type="number" min="0" x-model.number="form.b4_20a1" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-bold">
                                    </div>
                                    <div class="space-y-2 pt-1">
                                        <div class="text-[11px] font-bold text-slate-700">Dokumen yang diminta &amp; Link File <span class="font-normal text-slate-500">(masukkan link file langsung, bukan link folder Google Drive)</span>:</div>
                                        <template x-for="doc in statementDocMap[indKey].docs" :key="doc.key">
                                            <div class="p-2.5 rounded-xl bg-white border border-slate-200 space-y-1.5">
                                                <div class="text-[11px] font-bold text-slate-800" x-text="doc.label"></div>
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <input type="url" x-model="form.evidenceLinks[doc.key]" :disabled="!canEditBlok4"
                                                        placeholder="Tempel link FILE dokumen (bukan link folder Drive)"
                                                        class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 font-mono text-[11px]">
                                                    <a x-show="form.evidenceLinks[doc.key]" :href="form.evidenceLinks[doc.key]" target="_blank" rel="noopener"
                                                        class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                                    <button type="button" x-show="form.evidenceLinks[doc.key]" @click="form.evidenceLinks[doc.key] = ''"
                                                        class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                                                </div>
                                                <p x-show="isDriveFolderUrl(form.evidenceLinks[doc.key])" class="text-[11px] font-bold text-rose-600">
                                                    Link yang dimasukkan terdeteksi sebagai folder Google Drive. Harap masukkan link file langsung, bukan folder Drive.
                                                </p>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </fieldset>

                <!-- INDIKATOR 21: Sosialisasi DTSEN & Sensus Ekonomi (Always Editable by Agent Desa & BPS) -->
                <div class="p-5 rounded-2xl border border-slate-300 bg-slate-50/70 space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-800 text-white text-[10px] font-bold uppercase tracking-wider">
                                Wajib Diisi Oleh Semua Desa/Kelurahan
                            </span>
                            <h4 class="font-black text-slate-900 text-sm mt-1.5">21. Sosialisasi DTSEN dan Sensus Ekonomi (SE2026)</h4>
                        </div>
                    </div>
                    <div class="space-y-3">
                        <template x-for="subKey in ['b4_21a', 'b4_21b', 'b4_21c']" :key="subKey">
                            <div class="p-3.5 rounded-xl border border-slate-200 bg-white space-y-2.5">
                                <div class="font-bold text-slate-800" x-text="nonNominasi21Map[subKey].statement"></div>
                                <div class="space-y-2 pt-1">
                                    <div class="text-[11px] font-bold text-slate-700">Dokumen yang diminta &amp; Link File <span class="font-normal text-slate-500">(masukkan link file langsung, bukan link folder Google Drive)</span>:</div>
                                    <template x-for="doc in nonNominasi21Map[subKey].docs" :key="doc.key">
                                        <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-200 space-y-1">
                                            <div class="text-[11px] font-bold text-slate-800" x-text="doc.label"></div>
                                            <div class="flex flex-wrap items-center gap-2">
                                                <input type="url" x-model="form.evidenceLinks[doc.key]"
                                                    placeholder="Tempel link FILE dokumen (bukan link folder Drive)"
                                                    class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white font-mono text-[11px]">
                                                <a x-show="form.evidenceLinks[doc.key]" :href="form.evidenceLinks[doc.key]" target="_blank" rel="noopener"
                                                    class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                                <button type="button" x-show="form.evidenceLinks[doc.key]" @click="form.evidenceLinks[doc.key] = ''"
                                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                                            </div>
                                            <p x-show="isDriveFolderUrl(form.evidenceLinks[doc.key])" class="text-[11px] font-bold text-rose-600">
                                                Link yang dimasukkan terdeteksi sebagai folder Google Drive. Harap masukkan link file langsung, bukan folder Drive.
                                            </p>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                        <!-- Soal Tambahan Blok IV (Dibuat oleh Master Admin BPS) -->
                        <template x-for="cq in customQuestions.filter(q => q.block === 'blok4')" :key="cq.id">
                            <div class="p-4 rounded-2xl border border-[#BFDBFE] bg-[#F1F6FA]/70 space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="font-extrabold text-slate-900" x-text="(cq.code ? (cq.code + '. ') : '') + cq.statement"></div>
                                    <span class="px-2 py-0.5 rounded-full bg-sky-100 text-[#1A75BB] text-[10px] font-bold shrink-0">Soal Tambahan</span>
                                </div>
                                <div class="p-2.5 rounded-xl bg-white border border-slate-200 space-y-1.5">
                                    <div class="text-[11px] font-bold text-slate-800" x-text="cq.doc_label || 'Dokumen Bukti Dukung'"></div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <input type="url" x-model="form.evidenceLinks[cq.doc_key]" :disabled="!canEditBlok4"
                                            placeholder="Tempel link FILE dokumen atau unggah file"
                                            class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 font-mono text-[11px]">
                                        <label x-show="canEditBlok4"
                                            :class="{ 'opacity-60 pointer-events-none': uploadingEvidenceKey === cq.doc_key }"
                                            class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] hover:bg-[#125488] text-white font-bold text-[11px] cursor-pointer inline-flex items-center gap-1 shrink-0 transition">
                                            <i class="bi bi-cloud-upload-fill"></i>
                                            <span x-text="uploadingEvidenceKey === cq.doc_key ? 'Mengunggah...' : 'Unggah File'"></span>
                                            <input type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.png,.jpg,.jpeg,.webp,image/*" class="hidden" @change="uploadEvidenceFile($event, cq.doc_key)">
                                        </label>
                                        <a x-show="form.evidenceLinks[cq.doc_key]" :href="form.evidenceLinks[cq.doc_key]" target="_blank" rel="noopener"
                                            class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                        <button type="button" x-show="form.evidenceLinks[cq.doc_key]" @click="form.evidenceLinks[cq.doc_key] = ''"
                                            class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                                    </div>
                                    <p x-show="isDriveFolderUrl(form.evidenceLinks[cq.doc_key])" class="text-[11px] font-bold text-rose-600">
                                        Link yang dimasukkan terdeteksi sebagai folder Google Drive. Harap masukkan link file langsung, bukan folder Drive.
                                    </p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- BLOK V. LAPORAN AKHIR DESA CANTIK (Non-Skor / Kualitatif)             -->
    <!-- ===================================================================== -->
    <div id="lke-blok5" class="scroll-mt-36 bg-white rounded-3xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="bg-slate-50 border-b border-slate-200 text-slate-900 px-6 py-3.5 flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2.5">
                <i data-lucide="book-open-check" class="w-5 h-5 text-[#1A75BB]"></i>
                <h3 class="text-sm sm:text-base font-black tracking-wide uppercase">Blok V. Laporan Akhir Desa Cantik</h3>
            </div>
            <span class="px-3 py-1 rounded-full bg-white border border-slate-200 text-slate-600 text-[11px] font-semibold">Kualitatif • Non-Skor</span>
        </div>
        <div class="p-6 space-y-4 text-xs">
            <div>
                <label class="block font-extrabold text-slate-800 mb-1.5">22a. Deskripsi Singkat Kegiatan</label>
                <textarea rows="3" x-model="form.b5_22a" placeholder="Uraikan ringkasan pelaksanaan program Desa Cantik di desa/kelurahan..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-[#F1F5F9]/50 focus:bg-white"></textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block font-extrabold text-slate-800 mb-1.5">22b. Kendala Pelaksanaan</label>
                    <textarea rows="3" x-model="form.b5_22b" placeholder="Tuliskan kendala teknis/operasional yang ditemui..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-[#F1F5F9]/50 focus:bg-white"></textarea>
                </div>
                <div>
                    <label class="block font-extrabold text-slate-800 mb-1.5">22c. Solusi &amp; Tindak Lanjut</label>
                    <textarea rows="3" x-model="form.b5_22c" placeholder="Tuliskan solusi atau langkah perbaikan yang dilakukan..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-[#F1F5F9]/50 focus:bg-white"></textarea>
                </div>
            </div>
            <div class="p-4 rounded-2xl bg-[#F1F5F9] border border-slate-200 space-y-2">
                <label class="block font-extrabold text-slate-800">22d. Link File Laporan Akhir &amp; Bukti Dukung Desa Cantik</label>
                <div class="text-[11px] text-slate-600">Dokumen yang diminta: <strong>1. Laporan Akhir Desa Cantik (pdf)</strong> — pastikan yang diunggah adalah <strong>link file langsung</strong>, bukan link folder Google Drive.</div>
                <div class="flex flex-wrap items-center gap-2">
                    <input type="url" x-model="form.b5_22d_url" placeholder="Tempel link FILE laporan akhir (bukan link folder Drive)"
                        class="flex-1 min-w-[220px] px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-mono text-xs">
                    <a x-show="form.b5_22d_url" :href="form.b5_22d_url" target="_blank" rel="noopener"
                        class="px-3.5 py-2.5 rounded-xl bg-[#1A75BB] text-white font-bold text-xs text-decoration-none shrink-0">Buka Link</a>
                    <button type="button" x-show="form.b5_22d_url" @click="form.b5_22d_url = ''"
                        class="px-3 py-2.5 rounded-xl bg-rose-50 text-rose-700 font-bold text-xs cursor-pointer shrink-0">Hapus</button>
                </div>
                <p x-show="isDriveFolderUrl(form.b5_22d_url)" class="text-[11px] font-bold text-rose-600">
                    Link yang dimasukkan terdeteksi sebagai folder Google Drive. Harap masukkan link file langsung, bukan folder Drive.
                </p>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- STICKY BOTTOM ACTION BAR                                              -->
    <!-- ===================================================================== -->
    <div class="sticky bottom-3 z-30 bg-white text-slate-800 rounded-2xl p-3.5 sm:p-4 shadow-lg border border-slate-200 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-4 text-xs">
            <div>
                <span class="text-slate-500 font-semibold">Kelengkapan Bukti Dukung:</span>
                <strong class="text-base font-extrabold text-[#1A75BB] ml-1" x-text="evidenceStats.uploaded + ' / ' + evidenceStats.required + ' soal'">0 / 0 soal</strong>
            </div>
            <span x-show="saveMessage" class="px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200 text-slate-700 font-semibold" x-text="saveMessage"></span>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" x-show="currentVillageHasSaved" @click="deleteLkeRecord(desaKey, identity.desa)" :disabled="saving"
                class="px-3.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i><span>Hapus LKE</span>
            </button>
            <button type="button" @click="saveLke('draft')" :disabled="saving"
                class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 border border-slate-200 text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                <i data-lucide="save" class="w-3.5 h-3.5"></i><span>Simpan Draft</span>
            </button>
            <button type="button" @click="exportRekapCsv()"
                class="px-4 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                <i data-lucide="download" class="w-3.5 h-3.5"></i><span>Export Rekap Excel/CSV</span>
            </button>
            <button type="button" @click="saveLke('final')" :disabled="saving"
                class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                <i data-lucide="send" class="w-3.5 h-3.5"></i><span>Kirim / Finalisasi LKE</span>
            </button>
        </div>
    </div>
    </div>

    <!-- Modal Editor Soal & Jawaban LKE (Master Admin BPS) -->
    <div x-show="showQuestionEditor" x-cloak style="display: none;"
        class="fixed inset-0 z-[1060] bg-slate-900/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div @click.outside="showQuestionEditor = false"
            class="bg-white w-full max-w-3xl rounded-2xl border border-slate-200 shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Editor Soal &amp; Pilihan Jawaban LKE</h3>
                    <p class="text-xs text-slate-500">Ubah pertanyaan indikator, keterangan bukti dukung, serta label &amp; skor pilihan jawaban untuk seluruh desa.</p>
                </div>
                <button type="button" @click="showQuestionEditor = false"
                    class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-slate-800 flex items-center justify-center cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <div class="p-6 overflow-y-auto space-y-5 text-xs flex-1">
                <!-- Tambah Soal Baru -->
                <div class="p-4 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-3">
                    <div class="font-extrabold text-[#156EB6] text-xs uppercase tracking-wider">+ Tambah Soal / Indikator Baru</div>
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-2.5">
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Blok</label>
                            <select x-model="newCustomQ.block" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                <option value="blok3">Blok III (Desa)</option>
                                <option value="blok4">Blok IV (Pembinaan)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block font-bold text-slate-700 mb-1">Kode / Nomor</label>
                            <input type="text" x-model="newCustomQ.code" placeholder="Contoh: 14b / 21d" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block font-bold text-slate-700 mb-1">Dokumen Bukti Dukung yang Diminta</label>
                            <input type="text" x-model="newCustomQ.doc_label" placeholder="Contoh: 1. Berita Acara / Dokumentasi (pdf)" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white">
                        </div>
                        <div class="sm:col-span-4">
                            <label class="block font-bold text-slate-700 mb-1">Pernyataan / Pertanyaan Soal</label>
                            <div class="flex flex-wrap sm:flex-nowrap gap-2">
                                <input type="text" x-model="newCustomQ.statement" placeholder="Tuliskan pernyataan indikator baru..." class="flex-1 min-w-[200px] px-3 py-2 rounded-xl border border-slate-300 bg-white font-semibold">
                                <button type="button" @click="addCustomLkeQuestion()" :disabled="savingSchema"
                                    class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white font-bold cursor-pointer shrink-0 inline-flex items-center gap-1.5">
                                    <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                                    <span>Tambah Soal</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div x-show="customQuestions.length > 0" class="pt-2 border-t border-[#BFDBFE]/80 space-y-1.5">
                        <div class="font-bold text-slate-700">Daftar Soal Tambahan (<span x-text="customQuestions.length"></span>):</div>
                        <template x-for="(cq, cIdx) in customQuestions" :key="cq.id">
                            <div class="flex items-center justify-between gap-2 p-2.5 rounded-xl bg-white border border-slate-200">
                                <div class="min-w-0">
                                    <span class="px-1.5 py-0.5 rounded bg-sky-50 text-[#1A75BB] font-bold text-[10px] mr-1" x-text="cq.block.toUpperCase() + (cq.code ? (' • ' + cq.code) : '')"></span>
                                    <span class="font-bold text-slate-800" x-text="cq.statement"></span>
                                </div>
                                <button type="button" @click="removeCustomLkeQuestion(cIdx)" :disabled="savingSchema"
                                    class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                            </div>
                        </template>
                    </div>
                </div>

                <div>
                    <label class="block font-extrabold text-slate-800 mb-1.5">Pilih Indikator LKE Bawaan yang Akan Diedit / Dihapus</label>
                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-2">
                        <select x-model="editingIndicatorKey"
                            class="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-bold text-slate-800 focus:outline-none">
                            <template x-for="key in Object.keys(metaMap)" :key="key">
                                <option :value="key" x-text="(isIndicatorDeleted(key) ? '[Dihapus] ' : '') + metaMap[key].title"></option>
                            </template>
                        </select>
                        <button type="button" @click="toggleDeleteBuiltInIndicator(editingIndicatorKey)" :disabled="savingSchema"
                            :class="isIndicatorDeleted(editingIndicatorKey) ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-rose-50 text-rose-700 border-rose-200'"
                            class="px-3.5 py-2.5 rounded-xl border font-bold text-xs cursor-pointer shrink-0">
                            <span x-text="isIndicatorDeleted(editingIndicatorKey) ? 'Pulihkan Soal' : 'Hapus Soal'"></span>
                        </button>
                    </div>
                </div>

                <!-- Upload Template & Publikasi 9a per Desa (Hanya tampil jika soal 9a dipilih) -->
                <div x-show="editingIndicatorKey === 'b3_9a'" x-transition class="p-4 rounded-2xl bg-[#F1F6FA] border border-[#BFDBFE] space-y-3">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <div class="font-extrabold text-[#156EB6] text-xs uppercase tracking-wider">Template &amp; Publikasi Soal 9a per Desa (Monografi &amp; Profil)</div>
                            <div class="text-[11px] text-slate-500">Pilih desa lalu unggah file Template dan Publikasi agar Agent Desa dapat langsung mengunduhnya pada soal 9a.</div>
                        </div>
                        <select x-model="template9aTargetDesa" class="px-3 py-1.5 rounded-xl border border-slate-300 bg-white font-bold text-slate-800 text-xs cursor-pointer">
                            <template x-for="v in villageOptions" :key="'tpl9a_' + v.slug">
                                <option :value="v.slug" x-text="v.name"></option>
                            </template>
                        </select>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <template x-for="tplItem in [{ key: 'monografi', label: '1. Monografi Desa/Kelurahan' }, { key: 'profil', label: '2. Profil Desa/Kelurahan' }]" :key="tplItem.key">
                            <div class="p-3 rounded-xl bg-white border border-slate-200 space-y-2">
                                <div class="font-bold text-slate-900" x-text="tplItem.label"></div>
                                <div class="text-[11px] truncate"
                                    :class="getTemplate9a(tplItem.key, template9aTargetDesa)?.url ? 'text-emerald-700 font-semibold' : 'text-slate-400'"
                                    x-text="getTemplate9a(tplItem.key, template9aTargetDesa)?.url ? ('✓ ' + (getTemplate9a(tplItem.key, template9aTargetDesa).name || 'Template aktif')) : 'Belum ada template diunggah untuk desa ini'"></div>
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <label :class="{ 'opacity-60 pointer-events-none': uploading9aTemplateKey === (template9aTargetDesa + ':' + tplItem.key) }"
                                        class="px-3 py-1.5 rounded-lg bg-[#1A75BB] hover:bg-[#125488] text-white font-bold text-[11px] cursor-pointer inline-flex items-center gap-1 transition">
                                        <i class="bi bi-cloud-upload-fill"></i>
                                        <span x-text="uploading9aTemplateKey === (template9aTargetDesa + ':' + tplItem.key) ? 'Mengunggah...' : (getTemplate9a(tplItem.key, template9aTargetDesa)?.url ? 'Ganti Template' : 'Upload Template')"></span>
                                        <input type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.png,.jpg,.jpeg,.webp" class="hidden" @change="upload9aTemplate($event, tplItem.key, template9aTargetDesa)">
                                    </label>
                                    <a x-show="getTemplate9a(tplItem.key, template9aTargetDesa)?.url"
                                        :href="getTemplate9a(tplItem.key, template9aTargetDesa)?.url"
                                        :download="getTemplate9a(tplItem.key, template9aTargetDesa)?.name || ('template-' + tplItem.key)"
                                        target="_blank" rel="noopener"
                                        class="px-2.5 py-1.5 rounded-lg bg-[#EFF6FF] text-[#1A75BB] border border-[#BFDBFE] font-bold text-[11px] text-decoration-none">Download</a>
                                    <button type="button" x-show="getTemplate9a(tplItem.key, template9aTargetDesa)?.url"
                                        @click="remove9aTemplate(tplItem.key, template9aTargetDesa)"
                                        class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px] cursor-pointer">Hapus</button>
                                </div>
                                <div class="pt-2 border-t border-slate-100 space-y-1.5">
                                    <div class="text-[11px] truncate"
                                        :class="getPublication9a(tplItem.key, template9aTargetDesa)?.url ? 'text-emerald-700 font-semibold' : 'text-slate-400'"
                                        x-text="getPublication9a(tplItem.key, template9aTargetDesa)?.url ? ('✓ Publikasi: ' + (getPublication9a(tplItem.key, template9aTargetDesa).name || 'Publikasi aktif')) : 'Belum ada file publikasi diunggah untuk desa ini'"></div>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <label :class="{ 'opacity-60 pointer-events-none': uploading9aTemplateKey === ('pub:' + template9aTargetDesa + ':' + tplItem.key) }"
                                            class="px-3 py-1.5 rounded-lg bg-[#156EB6] hover:bg-[#0E4D84] text-white font-bold text-[11px] cursor-pointer inline-flex items-center gap-1 transition">
                                            <i class="bi bi-cloud-upload-fill"></i>
                                            <span x-text="uploading9aTemplateKey === ('pub:' + template9aTargetDesa + ':' + tplItem.key) ? 'Mengunggah...' : (getPublication9a(tplItem.key, template9aTargetDesa)?.url ? 'Ganti Publikasi' : 'Upload Publikasi')"></span>
                                            <input type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.png,.jpg,.jpeg,.webp" class="hidden" @change="upload9aPublication($event, tplItem.key, template9aTargetDesa)">
                                        </label>
                                        <a x-show="getPublication9a(tplItem.key, template9aTargetDesa)?.url"
                                            :href="getPublication9a(tplItem.key, template9aTargetDesa)?.url"
                                            :download="getPublication9a(tplItem.key, template9aTargetDesa)?.name || ('publikasi-' + tplItem.key)"
                                            target="_blank" rel="noopener"
                                            class="px-2.5 py-1.5 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold text-[11px] text-decoration-none">Download</a>
                                        <button type="button" x-show="getPublication9a(tplItem.key, template9aTargetDesa)?.url"
                                            @click="remove9aPublication(tplItem.key, template9aTargetDesa)"
                                            class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px] cursor-pointer">Hapus</button>
                                    </div>
                                </div>
                                <div x-show="tplItem.key === 'monografi'" class="pt-2 border-t border-slate-100 space-y-1.5">
                                    <div class="text-[11px] truncate"
                                        :class="getCoverGuide9a(tplItem.key, template9aTargetDesa)?.url ? 'text-amber-700 font-semibold' : 'text-slate-400'"
                                        x-text="getCoverGuide9a(tplItem.key, template9aTargetDesa)?.url ? ('✓ Panduan Sampul: ' + (getCoverGuide9a(tplItem.key, template9aTargetDesa).name || 'Panduan aktif')) : 'Belum ada panduan mengubah sampul untuk desa ini'"></div>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <label :class="{ 'opacity-60 pointer-events-none': uploading9aTemplateKey === ('cover:' + template9aTargetDesa + ':' + tplItem.key) }"
                                            class="px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white font-bold text-[11px] cursor-pointer inline-flex items-center gap-1 transition">
                                            <i class="bi bi-cloud-upload-fill"></i>
                                            <span x-text="uploading9aTemplateKey === ('cover:' + template9aTargetDesa + ':' + tplItem.key) ? 'Mengunggah...' : (getCoverGuide9a(tplItem.key, template9aTargetDesa)?.url ? 'Ganti Panduan Edit Sampul' : 'Upload Panduan Edit Sampul')"></span>
                                            <input type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.png,.jpg,.jpeg,.webp" class="hidden" @change="upload9aCoverGuide($event, tplItem.key, template9aTargetDesa)">
                                        </label>
                                        <a x-show="getCoverGuide9a(tplItem.key, template9aTargetDesa)?.url"
                                            :href="getCoverGuide9a(tplItem.key, template9aTargetDesa)?.url"
                                            :download="getCoverGuide9a(tplItem.key, template9aTargetDesa)?.name || ('panduan-sampul-' + tplItem.key)"
                                            target="_blank" rel="noopener"
                                            class="px-2.5 py-1.5 rounded-lg bg-amber-50 text-amber-800 border border-amber-200 font-bold text-[11px] text-decoration-none">Download</a>
                                        <button type="button" x-show="getCoverGuide9a(tplItem.key, template9aTargetDesa)?.url"
                                            @click="remove9aCoverGuide(tplItem.key, template9aTargetDesa)"
                                            class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px] cursor-pointer">Hapus</button>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <template x-if="metaMap[editingIndicatorKey]">
                    <div class="space-y-4 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <div>
                            <label class="block font-extrabold text-slate-800 mb-1.5">Judul / Pertanyaan Indikator</label>
                            <input type="text" x-model="metaMap[editingIndicatorKey].title"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-semibold text-slate-900">
                        </div>

                        <div x-show="typeof metaMap[editingIndicatorKey].evidenceHint !== 'undefined'">
                            <label class="block font-extrabold text-slate-800 mb-1.5">Keterangan Bukti Dukung</label>
                            <input type="text" x-model="metaMap[editingIndicatorKey].evidenceHint"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-slate-700">
                        </div>

                        <div x-show="Array.isArray(optionsMap[editingIndicatorKey])" class="space-y-2.5 pt-2 border-t border-slate-200">
                            <div class="flex items-center justify-between">
                                <label class="font-extrabold text-slate-800">Daftar Pilihan Jawaban &amp; Skor</label>
                                <button type="button" @click="addEditorOption()"
                                    class="px-2.5 py-1 rounded-lg bg-sky-50 hover:bg-sky-100 text-[#1A75BB] border border-sky-200 font-bold text-[11px] cursor-pointer inline-flex items-center gap-1">
                                    <i data-lucide="plus" class="w-3 h-3"></i>
                                    <span>Tambah Pilihan</span>
                                </button>
                            </div>

                            <div class="space-y-2">
                                <template x-for="(opt, idx) in (optionsMap[editingIndicatorKey] || [])" :key="idx">
                                    <div class="flex flex-wrap sm:flex-nowrap items-center gap-2 p-2.5 rounded-xl bg-white border border-slate-200">
                                        <div class="w-24 shrink-0">
                                            <label class="block text-[10px] font-bold text-slate-500 mb-0.5">Skor</label>
                                            <input type="number" x-model.number="opt.val"
                                                class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 font-bold text-slate-900 text-center">
                                        </div>
                                        <div class="flex-1 min-w-[180px]">
                                            <label class="block text-[10px] font-bold text-slate-500 mb-0.5">Teks Pilihan Jawaban</label>
                                            <input type="text" x-model="opt.label"
                                                class="w-full px-3 py-1.5 rounded-lg border border-slate-300 text-slate-800">
                                        </div>
                                        <button type="button" @click="removeEditorOption(idx)"
                                            :disabled="(optionsMap[editingIndicatorKey] || []).length <= 1"
                                            class="mt-4 px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 disabled:opacity-40 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">
                                            Hapus
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div x-show="!Array.isArray(optionsMap[editingIndicatorKey])" class="p-3 rounded-xl bg-white border border-slate-200 text-slate-500 text-[11px]">
                            Indikator ini menggunakan pilihan Ya (1) / Tidak (0) standar. Anda dapat mengubah teks pertanyaan di atas.
                        </div>
                    </div>
                </template>

                <div x-show="schemaMessage" class="px-3.5 py-2.5 rounded-xl bg-sky-50 border border-sky-200 text-[#1A75BB] font-bold" x-text="schemaMessage"></div>
            </div>

            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2">
                <button type="button" @click="resetLkeSchema()" :disabled="savingSchema"
                    class="px-3.5 py-2 rounded-xl bg-white hover:bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold transition cursor-pointer">
                    Reset Default BPS
                </button>
                <div class="flex items-center gap-2">
                    <button type="button" @click="showQuestionEditor = false"
                        class="px-4 py-2 rounded-xl bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-bold transition cursor-pointer">
                        Tutup
                    </button>
                    <button type="button" @click="saveLkeSchema()" :disabled="savingSchema"
                        class="px-4 py-2 rounded-xl bg-[#1A75BB] hover:bg-[#125488] text-white text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                        <i data-lucide="save" class="w-3.5 h-3.5"></i>
                        <span x-text="savingSchema ? 'Menyimpan...' : 'Simpan Soal & Jawaban'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function descanLkeApp() {
    return {
        simRole: window.LOCKED_ADMIN_DESA ? 'desa' : 'bps',
        isMasterBps: !window.LOCKED_ADMIN_DESA,
        isMasterEditAll: false,
        loadingVillage: false,
        loadingRecords: false,
        showCrudTable: true,
        lkeRecords: [],
        agentLkeRecords: [],
        villageOptions: [
            { slug: 'kamisi', name: 'Desa Kamisi' },
            { slug: 'koroha', name: 'Desa Koroha' },
            { slug: 'malamala', name: 'Kelurahan Mala-Mala' },
            { slug: 'lapolu', name: 'Desa Lapolu' },
            { slug: 'tanggeawo', name: 'Desa Tanggeawo' },
            { slug: 'mattirobulu', name: 'Desa Mattiro Bulu' }
        ],
        agentFilterDesa: 'kamisi',
        selectedAgentId: null,
        selectedAgentLabel: '',
        showQuestionEditor: false,
        editingIndicatorKey: 'b3_3a',
        savingSchema: false,
        schemaMessage: '',
        defaultMetaMap: null,
        defaultOptionsMap: null,
        customQuestions: [],
        deletedIndicators: [],
        templates9a: { monografi: null, profil: null },
        templates9aByVillage: {},
        publications9aByVillage: {},
        coverGuides9aByVillage: {},
        template9aTargetDesa: 'kamisi',
        uploading9aTemplateKey: '',
        getTemplate9a(subKey, targetDesa = null) {
            const dKey = String(targetDesa || this.desaKey || 'kamisi').toLowerCase();
            return this.templates9aByVillage?.[dKey]?.[subKey] || this.templates9a?.[subKey] || null;
        },
        getPublication9a(subKey, targetDesa = null) {
            const dKey = String(targetDesa || this.desaKey || 'kamisi').toLowerCase();
            return this.publications9aByVillage?.[dKey]?.[subKey] || null;
        },
        getCoverGuide9a(subKey, targetDesa = null) {
            const dKey = String(targetDesa || this.desaKey || 'kamisi').toLowerCase();
            return this.coverGuides9aByVillage?.[dKey]?.[subKey] || null;
        },
        newCustomQ: { block: 'blok3', code: '', statement: '', doc_label: '' },
        isIndicatorDeleted(key) {
            return Array.isArray(this.deletedIndicators) && this.deletedIndicators.includes(key);
        },
        activeBlock: 'blok1',
        scrollToBlock(id) {
            this.activeBlock = id;
            const el = document.getElementById('lke-' + id);
            if (el) el.scrollIntoView({ behavior: 'smooth', block: 'start' });
        },
        desaKey: window.LOCKED_ADMIN_DESA || 'kamisi',
        saving: false,
        saveMessage: '',
        blockTabs: [
            { id: 'blok1', label: 'Blok I. Identitas' },
            { id: 'blok2', label: 'Blok II. Nominasi' },
            { id: 'blok3', label: 'Blok III. Mandiri Desa' },
            { id: 'blok4', label: 'Blok IV. Pembinaan BPS' },
            { id: 'blok5', label: 'Blok V. Laporan Akhir' }
        ],
        sub7aList: [
            { key: 'kuesioner', label: '1. Kuesioner yang digunakan untuk pendataan', docs: [{ key: 'b3_7a_kuesioner_1', label: '1. Kuesioner Pendataan (pdf)' }] },
            { key: 'output', label: '2. Rancangan Output Statistik', docs: [{ key: 'b3_7a_output_1', label: '1. Rancangan output statistik yang akan dihasilkan (excel/pdf)' }] },
            { key: 'pedoman', label: '3. Buku Pedoman/Petunjuk Teknis', docs: [{ key: 'b3_7a_pedoman_1', label: '1. Buku pedoman pengumpulan data (pdf)' }] },
            { key: 'sop', label: '4. SOP Kegiatan', docs: [{ key: 'b3_7a_sop_1', label: '1. SOP Kegiatan pendataan di lapangan/kompilasi data sekunder (pdf)' }] },
            { key: 'pelatihan', label: '5. Pelatihan/Briefing Petugas', docs: [
                { key: 'b3_7a_pelatihan_1', label: '1. Undangan pelatihan/briefing pengumpulan data (pdf)' },
                { key: 'b3_7a_pelatihan_2', label: '2. Daftar hadir pelatihan/briefing (pdf)' },
                { key: 'b3_7a_pelatihan_3', label: '3. Notulensi pelatihan/briefing (pdf)' },
                { key: 'b3_7a_pelatihan_4', label: '4. Dokumentasi pelatihan/briefing (pdf)' },
                { key: 'b3_7a_pelatihan_5', label: '5. Materi pelatihan/briefing (pdf)' }
            ] },
            { key: 'data', label: '6. Data hasil pengumpulan (Hasil Entry/Hasil Kompilasi)', docs: [{ key: 'b3_7a_data_1', label: '1. Raw Data hasil pengumpulan/inventarisasi data yang belum diolah (pdf)' }] }
        ],
        statementDocMap: {
            b3_3a: {
                statement: '3a. Penunjukan Agen/Komunitas Statistik oleh Desa/Kelurahan untuk memastikan keberlanjutan penyelenggaraan kegiatan statistik di desa/kelurahan.',
                docs: [
                    { key: 'b3_3a_1', label: '1. Surat Keputusan/Surat Penunjukan Agen Statistik di desa/kelurahan (pdf)' },
                    { key: 'b3_3a_2', label: '2. Daftar hadir rapat kehadiran agen statistik (pdf)' },
                    { key: 'b3_3a_3', label: '3. Dokumentasi berupa Foto dan Video pada saat kegiatan-kegiatan Desa Cantik' }
                ]
            },
            b3_4a: {
                statement: '4a. Jumlah agen statistik di Desa/Kelurahan.',
                docs: [{ key: 'b3_4a_1', label: '1. Surat Keputusan/Surat Penunjukan Agen Statistik di desa/kelurahan' }]
            },
            b3_4b: {
                statement: '4b. Keterlibatan aparat Desa/Kelurahan (kaur/kasi/staf) sebagai agen statistik.',
                docs: [{ key: 'b3_4b_1', label: '1. Surat Keputusan/Surat Penunjukan Agen Statistik di desa/kelurahan' }]
            },
            b3_5a: {
                statement: '5a. Pembinaan literasi statistik kepada agen statistik, aparat desa, dan masyarakat.',
                docs: [
                    { key: 'b3_5a_1', label: '1. Undangan pembinaan terkait literasi statistik (pdf)' },
                    { key: 'b3_5a_2', label: '2. Notulen pembinaan terkait literasi statistik (pdf)' },
                    { key: 'b3_5a_3', label: '3. Dokumentasi (pdf)' },
                    { key: 'b3_5a_4', label: '4. Daftar hadir pembinaan terkait literasi statistik (pdf)' }
                ]
            },
            b3_6a: {
                statement: '6a. Identifikasi kebutuhan data desa/kelurahan dalam menyusun program/kegiatan.',
                docs: [
                    { key: 'b3_6a_1', label: '1. Undangan Pembinaan Identifikasi Kebutuhan Data (pdf)' },
                    { key: 'b3_6a_2', label: '2. Daftar Hadir Pembinaan Identifikasi Kebutuhan Data (pdf)' },
                    { key: 'b3_6a_3', label: '3. Notulen Pembinaan Identifikasi Kebutuhan Data (pdf)' },
                    { key: 'b3_6a_4', label: '4. Dokumentasi Pembinaan Identifikasi Kebutuhan Data (pdf)' },
                    { key: 'b3_6a_5', label: '5. Kuesioner Identifikasi Kebutuhan Desa yang Terisi (pdf)' }
                ]
            },
            b3_8a: {
                statement: '8a. Pengolahan data oleh agen statistik Desa/Kelurahan dalam bentuk tabel dan grafik.',
                docs: [{ key: 'b3_8a_1', label: '1. Hasil pengolahan berupa tabel/grafik minimal 2 tabel dan 3 jenis grafik yang berbeda (pdf)' }]
            },
            b3_10a: {
                statement: '10a. Ketersediaan ragam data Profil desa/kelurahan (Prodeskel) sesuai dengan Permendagri 12 Tahun 2007.',
                linkUrl: 'http://s.bps.go.id/List_Ragam_Data',
                linkLabel: 'Lampiran List Ragam Data Prodeskel',
                docs: [{ key: 'b3_10a_1', label: '1. Lampiran Monografi/profil desa yang berisi list variabel dan data-data variabel yang tersedia (pdf)' }]
            },
            b3_11a: {
                statement: '11a. Konsistensi isian data antar media publikasi di Desa/Kelurahan.',
                linkUrl: 'http://s.bps.go.id/PerbandinganKonsistensi',
                linkLabel: 'Contoh Perbandingan Konsistensi',
                docs: [{ key: 'b3_11a_1', label: '1. File yang berisi perbandingan konsistensi data dari beberapa media publikasi (pdf)' }]
            },
            b3_11b: {
                statement: '11b. Ketersediaan metadata statistik di Desa/Kelurahan.',
                docs: [{ key: 'b3_11b_1', label: '1. Dokumen metadata/standar data sesuai ketentuan dalam prinsip Satu Data Indonesia (SDI) (pdf)' }]
            },
            b3_12a: {
                statement: '12a. Pembukaan akses data desa/kelurahan untuk pihak luar dalam bentuk website/laporan/buku.',
                docs: [{ key: 'b3_12a_1', label: '1. Akses Data dalam bentuk website/laporan/buku (pdf) (memuat foto cetak, foto/tautan website, dan fitur download)' }]
            },
            b3_12b: {
                statement: '12b. Ketersediaan SOP atau prosedur permintaan data Desa/Kelurahan (disahkan oleh desa/kelurahan).',
                docs: [
                    { key: 'b3_12b_1', label: '1. SOP Permintaan data langsung ke kantor desa/kelurahan (pdf)' },
                    { key: 'b3_12b_2', label: '2. SOP Permintaan data melalui media sosial (pdf)' },
                    { key: 'b3_12b_3', label: '3. SOP Permintaan data melalui website (pdf)' }
                ]
            },
            b3_13a: {
                statement: '13a. Pemutakhiran (update) data di Desa/Kelurahan secara rutin.',
                docs: [
                    { key: 'b3_13a_1', label: '1. Instrument pemutakhiran (kuesioner/daftar pertanyaan/dummy table) (pdf/excel)' },
                    { key: 'b3_13a_2', label: '2. Foto/screenshot data desa/kelurahan minimal 3 series terakhir (bulanan/semesteran/tahunan) (pdf)' }
                ]
            },
            b3_14a1: {
                statement: '14a.1. Penyediaan data hasil identifikasi kebutuhan desa/kelurahan melalui kegiatan Desa Cantik.',
                docs: [
                    { key: 'b3_14a1_1', label: '1. Booklet/leaflet infografis (pdf)' },
                    { key: 'b3_14a1_2', label: '2. Buku Publikasi (pdf)' },
                    { key: 'b3_14a1_3', label: '3. Website desa/kelurahan yang menyajikan data (pdf)' }
                ]
            },
            b3_14a2: {
                statement: '14a.2. Pemanfaatan data hasil Desa Cantik untuk program pembangunan di Desa.',
                docs: [{ key: 'b3_14a2_1', label: '1. Implementasi program pemutakhiran/pemanfaatan data hasil desa cantik untuk pembangunan desa (pdf)' }]
            },
            b4_15a: {
                statement: '15a. Pembentukan tim Desa Cantik oleh BPS Kabupaten/Kota.',
                docs: [{ key: 'b4_15a_1', label: '1. SK Tim Desa Cantik BPS Kabupaten/Kota (pdf)' }]
            },
            b4_16a: {
                statement: '16a & 16b. Penyusunan rancangan kegiatan untuk program Desa Cantik di BPS Kabupaten/Kota (mencakup Waktu, Tahapan, Kegiatan, Metode, dan Rancangan Output).',
                docs: [{ key: 'b4_16a_1', label: '1. Rancangan kegiatan Desa Cantik BPS Kabupaten/Kota (pdf)' }]
            },
            b4_17a: {
                statement: '17a. Ketersediaan anggaran di BPS Kabupaten/Kota untuk pelaksanaan Desa Cantik di Desa/Kelurahan.',
                docs: [
                    { key: 'b4_17a_1', label: '1. Kuitansi pembayaran untuk kegiatan Desa Cantik (pdf)' },
                    { key: 'b4_17a_2', label: '2. Lembar realisasi anggaran atau laporan kegiatan (perjadin/rapat) terkait kegiatan Desa Cantik (pdf)' }
                ]
            },
            b4_17b: {
                statement: '17b. Ketersediaan anggaran yang bersumber dari Pihak Eksternal (Desa/Kelurahan/Kecamatan/Pemda/Swasta) untuk kegiatan Desa Cantik.',
                docs: [{ key: 'b4_17b_1', label: '1. Kuitansi pembayaran untuk kegiatan Desa Cantik/kegiatan statistik di desa yang terkait Program Desa Cantik (pdf)' }]
            },
            b4_18a: {
                statement: '18a. Pelaksanaan sosialisasi/pencanangan Desa Cantik oleh BPS Kabupaten/Kota bersama Desa/Kelurahan.',
                docs: [
                    { key: 'b4_18a_1', label: '1. Undangan Sosialisasi/Pencanangan Desa Cantik (pdf)' },
                    { key: 'b4_18a_2', label: '2. Daftar Hadir Sosialisasi/Pencanangan Desa Cantik' },
                    { key: 'b4_18a_3', label: '3. Notulen Sosialisasi/Pencanangan Desa Cantik (pdf)' },
                    { key: 'b4_18a_4', label: '4. Dokumentasi Sosialisasi/Pencanangan Desa Cantik (pdf)' }
                ]
            },
            b4_19a: {
                statement: '19a. Realisasi rancangan pembinaan oleh BPS Kabupaten/Kota untuk program Desa Cantik di Desa/Kelurahan.',
                docs: [
                    { key: 'b4_19a_1', label: '1. Dokumen rancangan pembinaan (pdf)' },
                    { key: 'b4_19a_2', label: '2. Realisasi Pembinaan (Daftar Hadir dan Notulen) (pdf)' }
                ]
            },
            b4_19b: {
                statement: '19b. Frekuensi pelaksanaan pembinaan kepada Desa/Kelurahan.',
                docs: [{ key: 'b4_19b_1', label: '1. Realisasi Pembinaan (Daftar Hadir dan Notulen) (pdf)' }]
            },
            b4_20a2: {
                statement: '20a. Kehadiran Aparat Desa/Kelurahan dalam kegiatan pembinaan peningkatan literasi penyelenggaraan kegiatan statistik.',
                docs: [
                    { key: 'b4_20a2_1', label: '1. Undangan pembinaan literasi statistik (pdf)' },
                    { key: 'b4_20a2_2', label: '2. Daftar hadir pembinaan literasi statistik (pdf)' },
                    { key: 'b4_20a2_3', label: '3. Notulen pembinaan literasi statistik (pdf)' },
                    { key: 'b4_20a2_4', label: '4. Dokumentasi pembinaan literasi statistik (pdf)' }
                ]
            },
            b4_20b: {
                statement: '20b. Penyampaian materi tentang Literasi Statistik (GSBPM).',
                docs: [
                    { key: 'b4_20b_1', label: '1. Undangan pembinaan literasi statistik (pdf)' },
                    { key: 'b4_20b_2', label: '2. Daftar hadir pembinaan literasi statistik (pdf)' },
                    { key: 'b4_20b_3', label: '3. Notulen pembinaan literasi statistik (pdf)' },
                    { key: 'b4_20b_4', label: '4. Dokumentasi pembinaan literasi statistik (pdf)' }
                ]
            }
        },
        sub9aList: [
            { key: 'monografi', label: '1. Monografi Desa/Kelurahan', docLabel: 'Monografi desa/kelurahan (pdf)' },
            { key: 'profil', label: '2. Profil Desa/Kelurahan', docLabel: 'Profil desa/kelurahan (pdf)' },
            { key: 'booklet', label: '3. Booklet / Leaflet Infografis', docLabel: 'Booklet/Leaflet infografis (PDF)' },
            { key: 'potensi2025', label: '4. Publikasi Menggunakan Data Potensi Desa 2025', docLabel: 'Publikasi Potensi Desa (pdf)' },
            { key: 'buku_lain', label: '5. Buku Publikasi Statistik Lainnya', docLabel: 'Publikasi statistik lainnya (pdf)' },
            { key: 'website', label: '6. Website Desa/Kelurahan yang Menyajikan Data Desa/Kelurahan', docLabel: 'Website desa/kelurahan (pdf)' }
        ],
        nonNominasi21Map: {
            b4_21a: {
                statement: '21a. Desa/kelurahan telah menerima materi terkait DTSEN dan Sensus Ekonomi dari BPS Kabupaten/Kota.',
                docs: [
                    { key: 'b4_21a_1', label: '1. Undangan kegiatan sosialisasi DTSEN (pdf)' },
                    { key: 'b4_21a_2', label: '2. Daftar hadir kegiatan sosialisasi DTSEN (pdf)' },
                    { key: 'b4_21a_3', label: '3. Notulensi kegiatan sosialisasi DTSEN (pdf)' },
                    { key: 'b4_21a_4', label: '4. Dokumentasi kegiatan sosialisasi DTSEN (pdf)' }
                ]
            },
            b4_21b: {
                statement: '21b. Agen Statistik telah memahami kegiatan pemutakhiran variabel sosial ekonomi pada Sensus Ekonomi.',
                docs: [
                    { key: 'b4_21b_1', label: '1. Undangan sosialisasi DTSEN & Sensus Ekonomi' },
                    { key: 'b4_21b_2', label: '2. Daftar hadir sosialisasi DTSEN & Sensus Ekonomi' },
                    { key: 'b4_21b_3', label: '3. Notulensi sosialisasi DTSEN & Sensus Ekonomi' },
                    { key: 'b4_21b_4', label: '4. Dokumentasi sosialisasi DTSEN & Sensus Ekonomi' }
                ]
            },
            b4_21c: {
                statement: '21c. Desa/kelurahan telah memberikan dukungan sosialisasi kegiatan Sensus Ekonomi di wilayah desa/kelurahannya.',
                docs: [
                    { key: 'b4_21c_1', label: '1. Foto dukungan SE (website desa/medsos/dokumentasi agen bersama Petugas SE)' }
                ]
            }
        },
        sub16bList: [
            { key: 'waktu', label: '1. Jadwal / Waktu' },
            { key: 'tahapan', label: '2. Tahapan Pembinaan' },
            { key: 'kegiatan', label: '3. Rincian Kegiatan' },
            { key: 'metode', label: '4. Metode Pembinaan' },
            { key: 'output', label: '5. Rancangan Output' }
        ],
        optionsMap: {
            b3_3a: [
                { val: 3, label: 'Sudah ada SK/Surat Tugas & aktif berjalan' },
                { val: 2, label: 'Sudah ditunjuk namun belum ada SK resmi' },
                { val: 1, label: 'Belum ada penunjukan agen statistik' }
            ],
            b3_4a: [
                { val: 2, label: '> 1 orang agen statistik' },
                { val: 1, label: '1 orang agen statistik' }
            ],
            b3_4b: [
                { val: 2, label: 'Ya, merupakan aparat desa' },
                { val: 1, label: 'Tidak / bukan aparat desa' }
            ],
            b3_5a: [
                { val: 3, label: 'Sudah & diikuti seluruh perangkat/agen' },
                { val: 2, label: 'Sudah, diikuti sebagian perangkat/agen' },
                { val: 1, label: 'Pernah sosialisasi singkat' },
                { val: 0, label: 'Belum pernah dilaksanakan' }
            ],
            b3_6a: [
                { val: 3, label: 'Dilakukan terstruktur memakai kuesioner resmi' },
                { val: 2, label: 'Dilakukan melalui rapat/musyawarah desa' },
                { val: 1, label: 'Identifikasi informal / catatan operator' },
                { val: 0, label: 'Belum dilakukan identifikasi kebutuhan data' }
            ],
            b3_8a: [
                { val: 3, label: 'Diolah lengkap menjadi tabel & grafik analisis' },
                { val: 2, label: 'Diolah menjadi tabel rekapitulasi dasar' },
                { val: 1, label: 'Rekapitulasi manual sederhana' },
                { val: 0, label: 'Belum dilakukan pengolahan data' }
            ],
            b3_10a: [
                { val: 4, label: 'Sangat lengkap (>75% ragam data Prodeskel)' },
                { val: 3, label: 'Lengkap (51–75% ragam data Prodeskel)' },
                { val: 2, label: 'Cukup (26–50% ragam data Prodeskel)' },
                { val: 1, label: 'Terbatas (≤25% ragam data Prodeskel)' }
            ],
            b3_11a: [
                { val: 3, label: 'Konsisten penuh di seluruh media publikasi' },
                { val: 2, label: 'Sebagian besar konsisten' },
                { val: 1, label: 'Masih ditemukan perbedaan antar media' },
                { val: 0, label: 'Belum dilakukan pengecekan konsistensi' }
            ],
            b3_11b: [
                { val: 3, label: 'Metadata lengkap sesuai standar SDI' },
                { val: 2, label: 'Metadata tersedia sebagian' },
                { val: 1, label: 'Catatan definisi sederhana' },
                { val: 0, label: 'Belum tersedia metadata statistik' }
            ],
            b3_12a: [
                { val: 3, label: 'Tersedia cetak, softfile, dan website publik' },
                { val: 2, label: 'Tersedia softfile dan cetak' },
                { val: 1, label: 'Hanya arsip cetak di kantor desa' },
                { val: 0, label: 'Belum tersedia akses data' }
            ],
            b3_12b: [
                { val: 3, label: 'Ada SOP & layanan langsung, medsos, serta website' },
                { val: 2, label: 'Ada SOP layanan langsung di kantor desa' },
                { val: 1, label: 'Layanan permintaan data tanpa SOP tertulis' },
                { val: 0, label: 'Belum ada layanan permintaan data' }
            ],
            b3_13a: [
                { val: 3, label: 'Dimutakhirkan rutin 3 series berturut-turut' },
                { val: 2, label: 'Dimutakhirkan 2 series terakhir' },
                { val: 1, label: 'Baru 1 series terakhir' },
                { val: 0, label: 'Belum dilakukan pemutakhiran rutin' }
            ],
            b3_14a2: [
                { val: 3, label: 'Sangat dimanfaatkan' },
                { val: 2, label: 'Dimanfaatkan' },
                { val: 1, label: 'Sebagian' },
                { val: 0, label: 'Belum' }
            ],
            b4_15a: [
                { val: 1, label: 'Sudah (SK Tim Desa Cantik)' },
                { val: 0, label: 'Belum' }
            ],
            b4_17a: [
                { val: 1, label: 'Ya, tersedia anggaran BPS Kab/Kota' },
                { val: 0, label: 'Tidak' }
            ],
            b4_17b: [
                { val: 1, label: 'Ya, ada dukungan pihak eksternal' },
                { val: 0, label: 'Tidak' }
            ],
            b4_18a: [
                { val: 3, label: 'Dihadiri Bupati / Pemda minimal Eselon II' },
                { val: 2, label: 'Dihadiri Camat / Forkopimcam' },
                { val: 1, label: 'Dihadiri Kepala Desa / Lurah' },
                { val: 0, label: 'Belum dilaksanakan sosialisasi/pencanangan' }
            ],
            b4_19a: [
                { val: 3, label: 'Realisasi 100% sesuai rancangan pembinaan' },
                { val: 2, label: 'Realisasi sebagian besar (>50%)' },
                { val: 1, label: 'Realisasi sebagian kecil (≤50%)' },
                { val: 0, label: 'Belum terealisasi' }
            ],
            b4_19b: [
                { val: 3, label: 'Frekuensi > 2 kali pembinaan' },
                { val: 2, label: '2 kali pembinaan' },
                { val: 1, label: '1 kali pembinaan' },
                { val: 0, label: 'Belum dilakukan pembinaan' }
            ],
            b4_20a2: [
                { val: 4, label: 'Kehadiran > 75% perangkat desa' },
                { val: 3, label: 'Kehadiran 51 – 75% perangkat desa' },
                { val: 2, label: 'Kehadiran 26 – 50% perangkat desa' },
                { val: 1, label: 'Kehadiran ≤ 25% perangkat desa' }
            ],
            b4_20b: [
                { val: 1, label: 'Ya, materi GSBPM disampaikan' },
                { val: 0, label: 'Tidak' }
            ]
        },
        metaMap: {
            b3_3a: { title: '3a. Pembentukan Agen/Komunitas Statistik Desa Cantik', evidenceHint: 'Bukti dukung: SK Kepala Desa / Surat Tugas Agen Statistik Desa (PDF).' },
            b3_4a: { title: '4a. Jumlah Agen Statistik Desa', evidenceHint: 'Bukti: SK/Daftar Nama Agen Statistik (PDF).' },
            b3_4b: { title: '4b. Keterlibatan Aparat Desa', evidenceHint: 'Bukti: SK Perangkat Desa / Surat Tugas (PDF).' },
            b3_5a: { title: '5a. Pembinaan Literasi Statistik Desa', evidenceHint: 'Bukti: Undangan, Daftar Hadir, Notulensi & Foto (PDF).' },
            b3_6a: { title: '6a. Identifikasi Kebutuhan Data Desa', evidenceHint: 'Bukti: Kuesioner / Berita Acara Identifikasi Kebutuhan Data (PDF).' },
            b3_8a: { title: '8a. Pengolahan Data Tabel & Grafik', evidenceHint: 'Bukti: File olahan tabulasi/grafik statistik desa (PDF).' },
            b3_9a: { title: '9a. Penyajian Data (Monografi & Profil Desa)', evidenceHint: 'Bukti: Monografi Desa, Profil Desa, Infografis, Publikasi Podes/Statistik (PDF).' },
            b3_10a: { title: '10a. Ketersediaan Ragam Data Prodeskel', linkUrl: 'http://s.bps.go.id/List_Ragam_Data', linkLabel: 'Daftar Ragam Data Prodeskel', evidenceHint: 'Bukti: Ekspor/Daftar Data Prodeskel (PDF).' },
            b3_11a: { title: '11a. Konsistensi Data Antar Media', linkUrl: 'http://s.bps.go.id/PerbandinganKonsistensi', linkLabel: 'Format Perbandingan Konsistensi', evidenceHint: 'Bukti: Matriks Perbandingan Konsistensi (PDF).' },
            b3_11b: { title: '11b. Ketersediaan Metadata Statistik SDI', evidenceHint: 'Bukti: Dokumen Metadata Statistik Desa (PDF).' },
            b3_12a: { title: '12a. Kemudahan Akses Data (Cetak/Softfile/Web)', evidenceHint: 'Bukti: Tangkapan Layar / Daftar Akses Data (PDF).' },
            b3_12b: { title: '12b. SOP Permintaan Data (Langsung/Medsos/Web)', evidenceHint: 'Bukti: Dokumen SOP Layanan Data Desa (PDF).' },
            b3_13a: { title: '13a. Pemutakhiran Data Rutin (3 Series Terakhir)', evidenceHint: 'Bukti: Log / Rekap Data 3 Series Terakhir (PDF).' },
            b3_14a2: { title: '14a.2. Pemanfaatan untuk program pembangunan desa', evidenceHint: 'Bukti: Dokumen Pemanfaatan Data Desa (PDF).' },
            b4_15a: { title: '15a. Pembentukan Tim Desa Cantik BPS Kab/Kota', evidenceHint: 'Bukti: SK Tim Pembina BPS (PDF).' },
            b4_17a: { title: '17a. Dukungan Anggaran di BPS Kab/Kota', evidenceHint: 'Bukti: DIPA / RKA Pembinaan (PDF).' },
            b4_17b: { title: '17b. Dukungan Anggaran Pihak Eksternal', evidenceHint: 'Bukti: MoU / Dukungan Eksternal (PDF).' },
            b4_18a: { title: '18a. Sosialisasi / Pencanangan Desa Cantik', evidenceHint: 'Bukti: Undangan, Daftar Hadir & Foto Pencanangan (PDF).' },
            b4_19a: { title: '19a. Realisasi Rancangan Pembinaan', evidenceHint: 'Bukti: Laporan Realisasi Pembinaan (PDF).' },
            b4_19b: { title: '19b. Frekuensi Pelaksanaan Pembinaan', evidenceHint: 'Bukti: Daftar Hadir / Berita Acara Pembinaan (PDF).' },
            b4_20a2: { title: '20a2. Persentase Kehadiran Aparat Desa', evidenceHint: 'Bukti: Rekap Daftar Hadir Perangkat Desa (PDF).' },
            b4_20b: { title: '20b. Penyampaian Materi Literasi Statistik GSBPM', evidenceHint: 'Bukti: Materi Paparan / Dokumentasi GSBPM (PDF).' },
            b4_21a: { title: '21a. Desa/Kelurahan telah menerima materi sosialisasi DTSEN & Sensus Ekonomi (SE2026)?' },
            b4_21b: { title: '21b. Agen statistik memahami pemutakhiran variabel sosial ekonomi Sensus Ekonomi?' },
            b4_21c: { title: '21c. Desa siap mendukung sosialisasi Sensus Ekonomi di wilayah desa/kelurahan?' }
        },
        form: {
            status: 'draft',
            b2_1a: 0,
            b2_2a: 1,
            b2_2b: ['Desa Kamisi'],
            b2_2c: 1,
            b3_6b: '',
            b3_7a: { kuesioner: 0, output: 0, pedoman: 0, sop: 0, pelatihan: 0, data: 0 },
            b3_9a: { monografi: 1, profil: 0, booklet: 0, potensi2025: 0, buku_lain: 0, website: 0 },
            b3_9a_other_title: '',
            b4_16b: { waktu: 0, tahapan: 0, kegiatan: 0, metode: 0, output: 0 },
            b4_20a1: 0,
            b5_22a: '',
            b5_22b: '',
            b5_22c: '',
            b5_22d_url: '',
            scores: {
                b3_3a: 1, b3_4a: 1, b3_4b: 1,
                b3_5a: 0, b3_6a: 0, b3_8a: 0,
                b3_10a: 1, b3_11a: 0, b3_11b: 0, b3_12a: 0, b3_12b: 0, b3_13a: 0,
                b3_14a1: 0, b3_14a2: 0,
                b4_15a: 0, b4_16a: 0, b4_17a: 0, b4_17b: 0,
                b4_18a: 0, b4_19a: 0, b4_19b: 0, b4_20a2: 1, b4_20b: 0,
                b4_21a: 0, b4_21b: 0, b4_21c: 0
            },
            evidences: {},
            evidenceLinks: {}
        },
        uploadingEvidenceKey: '',
        get identity() {
            const meta = (typeof DESCAN_VILLAGE_META !== 'undefined' && DESCAN_VILLAGE_META[this.desaKey])
                ? DESCAN_VILLAGE_META[this.desaKey]
                : { label: 'Desa Kamisi', kecamatan: 'KODEOHA' };
            const kecTitle = String(meta.kecamatan || 'Kodeoha').toLowerCase().replace(/\b\w/g, c => c.toUpperCase());
            return {
                provinsi: 'Sulawesi Tenggara',
                kabupaten: 'Kabupaten Kolaka Utara',
                kecamatan: kecTitle,
                desa: meta.label || 'Desa Kamisi',
                klasifikasi: this.desaKey === 'malamala' ? 'Perkotaan' : 'Perdesaan'
            };
        },
        get canEditBlok3() {
            return this.simRole === 'desa' || (this.isMasterBps && this.isMasterEditAll);
        },
        get canEditBlok4() {
            return this.simRole === 'desa' || this.simRole === 'bps' || (this.isMasterBps && this.isMasterEditAll);
        },
        get b2RankInvalid() {
            if (this.form.b2_1a !== 1) return false;
            const max = Math.max(1, Number(this.form.b2_2a) || 1);
            const r = Number(this.form.b2_2c) || 0;
            return r < 1 || r > max;
        },
        get blok3Score() {
            const s = this.form.scores;
            const sum = (Number(s.b3_3a) || 0)
                + (Number(s.b3_4a) || 0)
                + (Number(s.b3_4b) || 0)
                + (Number(s.b3_5a) || 0)
                + (Number(s.b3_6a) || 0)
                + this.sumSubItems(this.form.b3_7a)
                + (Number(s.b3_8a) || 0)
                + this.sumSubItems(this.form.b3_9a)
                + (Number(s.b3_10a) || 0)
                + (Number(s.b3_11a) || 0)
                + (Number(s.b3_11b) || 0)
                + (Number(s.b3_12a) || 0)
                + (Number(s.b3_12b) || 0)
                + (Number(s.b3_13a) || 0)
                + (Number(s.b3_14a1) || 0)
                + (Number(s.b3_14a1) === 1 ? (Number(s.b3_14a2) || 0) : 0);
            return Math.min(55, sum);
        },
        get blok4Score() {
            const s = this.form.scores;
            const sum = (Number(s.b4_15a) || 0)
                + (Number(s.b4_16a) || 0)
                + (Number(s.b4_16a) === 1 ? this.sumSubItems(this.form.b4_16b) : 0)
                + (Number(s.b4_17a) || 0)
                + (Number(s.b4_17b) || 0)
                + (Number(s.b4_18a) || 0)
                + (Number(s.b4_19a) || 0)
                + (Number(s.b4_19b) || 0)
                + (Number(s.b4_20a2) || 0)
                + (Number(s.b4_20b) || 0)
                + (Number(s.b4_21a) || 0)
                + (Number(s.b4_21b) || 0)
                + (Number(s.b4_21c) || 0);
            return Math.min(25, sum);
        },
        get totalScore() {
            return Math.min(80, this.blok3Score + this.blok4Score);
        },
        get totalPct() {
            return Math.min(100, Math.round((this.totalScore / 80) * 100));
        },
        hasAtLeastOneLink(keys) {
            if (!Array.isArray(keys)) return false;
            return keys.some(k => {
                if (k === 'b5_22d_url') {
                    return String(this.form.b5_22d_url || '').trim() !== '';
                }
                return this.form.evidenceLinks && String(this.form.evidenceLinks[k] || '').trim() !== '';
            });
        },
        getRequiredIndicatorGroups() {
            const docKeys = (docs) => Array.isArray(docs) ? docs.map(d => d.key).filter(Boolean) : [];
            const groups = [];
            const addStmt = (id, label, block, indKey, editable) => {
                groups.push({ id, label, block, keys: docKeys(this.statementDocMap[indKey]?.docs), editable });
            };
            if (this.form.b2_1a === 1) {
                addStmt('3a', '3a', 'blok3', 'b3_3a', this.canEditBlok3);
                addStmt('4a', '4a', 'blok3', 'b3_4a', this.canEditBlok3);
                addStmt('4b', '4b', 'blok3', 'b3_4b', this.canEditBlok3);
            }
            addStmt('5a', '5a', 'blok3', 'b3_5a', this.canEditBlok3);
            addStmt('6a', '6a', 'blok3', 'b3_6a', this.canEditBlok3);
            groups.push({ id: '6b', label: '6b', block: 'blok3', keys: ['b3_6b_1'], editable: this.canEditBlok3 });
            if (this.form.b2_1a === 1) {
                const keys7a = [];
                this.sub7aList.forEach(s => keys7a.push(...docKeys(s.docs)));
                groups.push({ id: '7a', label: '7a', block: 'blok3', keys: keys7a, editable: this.canEditBlok3 });
                addStmt('8a', '8a', 'blok3', 'b3_8a', this.canEditBlok3);
            }
            groups.push({ id: '9a', label: '9a', block: 'blok3', keys: this.sub9aList.map(s => 'b3_9a_' + s.key), editable: this.canEditBlok3 });
            if (this.form.b2_1a === 1) {
                ['b3_10a', 'b3_11a', 'b3_11b', 'b3_12a', 'b3_12b', 'b3_13a', 'b3_14a1', 'b3_14a2'].forEach(k => {
                    if (!this.isIndicatorDeleted(k)) addStmt(k.replace('b3_', ''), k.replace('b3_', ''), 'blok3', k, this.canEditBlok3);
                });
                ['b4_15a', 'b4_16a', 'b4_17a', 'b4_17b'].forEach(k => {
                    if (!this.isIndicatorDeleted(k)) addStmt(k.replace('b4_', ''), k.replace('b4_', ''), 'blok4', k, this.canEditBlok4);
                });
            }
            if (!this.isIndicatorDeleted('b4_18a')) {
                addStmt('18a', '18a', 'blok4', 'b4_18a', this.canEditBlok3 || this.canEditBlok4);
            }
            if (this.form.b2_1a === 1) {
                ['b4_19a', 'b4_19b', 'b4_20a2', 'b4_20b'].forEach(k => {
                    if (!this.isIndicatorDeleted(k)) addStmt(k.replace('b4_', ''), k.replace('b4_', ''), 'blok4', k, this.canEditBlok4);
                });
            }
            ['b4_21a', 'b4_21b', 'b4_21c'].forEach(k => {
                if (!this.isIndicatorDeleted(k)) {
                    groups.push({ id: k.replace('b4_', ''), label: k.replace('b4_', ''), block: 'blok4', keys: docKeys(this.nonNominasi21Map[k]?.docs), editable: true });
                }
            });
            (Array.isArray(this.customQuestions) ? this.customQuestions : []).forEach(cq => {
                groups.push({
                    id: cq.id,
                    label: cq.code || 'Soal Tambahan',
                    block: cq.block || 'blok3',
                    keys: [cq.doc_key],
                    editable: (cq.block === 'blok4') ? this.canEditBlok4 : this.canEditBlok3
                });
            });
            groups.push({ id: '22d', label: '22d (Laporan Akhir)', block: 'blok5', keys: ['b5_22d_url'], editable: true });
            return groups;
        },
        get evidenceStats() {
            const groups = this.getRequiredIndicatorGroups();
            const required = groups.length;
            let uploaded = 0;
            for (const g of groups) {
                if (this.hasAtLeastOneLink(g.keys)) {
                    uploaded++;
                }
            }
            return { required, uploaded };
        },
        get currentVillageHasSaved() {
            const found = this.lkeRecords.find(r => r.desa_key === this.desaKey);
            return Boolean(found && found.has_saved);
        },
        initLke() {
            if (!this.defaultMetaMap) {
                this.defaultMetaMap = JSON.parse(JSON.stringify(this.metaMap));
            }
            if (!this.defaultOptionsMap) {
                this.defaultOptionsMap = JSON.parse(JSON.stringify(this.optionsMap));
            }
            this.syncNominasiRows();
            this.loadLkeRecords();
            window.addEventListener('descan-lke-sync', (ev) => {
                const d = ev.detail || {};
                if (d.desaKey) this.desaKey = d.desaKey;
                if (typeof d.isMasterBps === 'boolean') this.isMasterBps = d.isMasterBps;
                if (d.lkeData && typeof d.lkeData === 'object') {
                    this.hydrateFromPayload(d.lkeData);
                } else {
                    this.resetFormDefaults();
                }
                this.loadLkeRecords();
                if (window.lucide) {
                    setTimeout(() => window.lucide.createIcons(), 30);
                }
            });
            if (window.lucide) {
                setTimeout(() => window.lucide.createIcons(), 50);
            }
        },
        async loadLkeRecords() {
            this.loadingRecords = true;
            try {
                const res = await fetch('/api/descan/content/' + encodeURIComponent(this.desaKey), {
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();
                if (res.ok && json.success && json.global && json.global.lke_schema) {
                    this.applyLkeSchema(json.global.lke_schema);
                }
                if (res.ok && json.success && Array.isArray(json.villages_meta) && json.villages_meta.length) {
                    this.villageOptions = json.villages_meta.map(v => ({
                        slug: v.slug || v.key,
                        name: v.name || v.label || v.slug
                    }));
                }
                const allVillages = (res.ok && json.success && json.all && json.all.villages) ? json.all.villages : {};
                if (this.isMasterBps && Array.isArray(json.agent_lke_records)) {
                    this.agentLkeRecords = json.agent_lke_records.map(r => {
                        const savedAt = r.saved_at ? new Date(r.saved_at) : null;
                        const savedAtLabel = (savedAt && !Number.isNaN(savedAt.getTime()))
                            ? savedAt.toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' })
                            : '-';
                        return { ...r, saved_at_label: savedAtLabel };
                    });
                }
                const metaSource = (typeof DESCAN_VILLAGE_META !== 'undefined') ? DESCAN_VILLAGE_META : {
                    kamisi: { kecamatan: 'KODEOHA', label: 'Desa Kamisi' },
                    koroha: { kecamatan: 'KODEOHA', label: 'Desa Koroha' },
                    malamala: { kecamatan: 'KODEOHA', label: 'Kelurahan Mala-Mala' },
                    lapolu: { kecamatan: 'TIWU', label: 'Desa Lapolu' },
                    tanggeawo: { kecamatan: 'TIWU', label: 'Desa Tanggeawo' },
                    mattirobulu: { kecamatan: 'TIWU', label: 'Desa Mattiro Bulu' }
                };
                const keys = this.isMasterBps ? Object.keys(metaSource) : [this.desaKey];
                this.lkeRecords = keys.map((k) => {
                    const m = metaSource[k] || { label: k, kecamatan: '-' };
                    const lke = (allVillages[k] && allVillages[k].lke && typeof allVillages[k].lke === 'object')
                        ? allVillages[k].lke
                        : null;
                    const summary = (lke && lke.summary_scores) ? lke.summary_scores : {};
                    const savedAt = lke && lke.saved_at ? new Date(lke.saved_at) : null;
                    const savedAtLabel = (savedAt && !Number.isNaN(savedAt.getTime()))
                        ? savedAt.toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' })
                        : '-';
                    return {
                        desa_key: k,
                        label: m.label || k,
                        kecamatan: String(m.kecamatan || '-').toLowerCase().replace(/\b\w/g, c => c.toUpperCase()),
                        has_saved: Boolean(lke),
                        status: lke ? (lke.status || 'draft') : 'empty',
                        blok3: Number(summary.blok3 ?? 0),
                        blok4: Number(summary.blok4 ?? 0),
                        total: Number(summary.total ?? 0),
                        percent: Number(summary.percent ?? 0),
                        saved_at_label: savedAtLabel
                    };
                });
                if (window.lucide) {
                    setTimeout(() => window.lucide.createIcons(), 30);
                }
            } catch (e) {
                // Keep existing list if network error occurs
            } finally {
                this.loadingRecords = false;
            }
        },
        createNewLke() {
            const label = this.identity.desa || this.desaKey;
            if (!confirm(`Buat / reset formulir LKE baru untuk ${label}? Pengisian yang belum disimpan akan dikembalikan ke nilai awal.`)) {
                return;
            }
            this.resetFormDefaults();
            if (this.isMasterBps) {
                this.isMasterEditAll = true;
                this.showCrudTable = false;
            }
            this.saveMessage = `Formulir LKE baru siap diisi untuk ${label}. Klik Simpan Draft untuk menyimpan ke database.`;
            this.scrollToBlock('blok1');
        },
        get filteredAgentLkeRecords() {
            if (!this.agentFilterDesa || this.agentFilterDesa === 'all') {
                return this.agentLkeRecords;
            }
            return this.agentLkeRecords.filter(r => r.desa_key === this.agentFilterDesa);
        },
        async openAgentLkeRecord(row) {
            if (!row) return;
            this.desaKey = row.desa_key;
            this.selectedAgentId = row.agent_id;
            this.selectedAgentLabel = row.agent_name || row.agent_email || ('Agent #' + row.agent_id);
            if (row.lke && typeof row.lke === 'object') {
                this.hydrateFromPayload(row.lke);
            } else {
                this.resetFormDefaults();
            }
            if (this.isMasterBps) {
                this.isMasterEditAll = true;
                this.showCrudTable = false;
            }
            this.scrollToBlock('blok1');
        },
        async deleteAgentLkeRecord(row) {
            if (!row) return;
            const label = `${row.agent_name || 'Agent'} (${row.desa || row.desa_key})`;
            if (!confirm(`Hapus permanen data LKE milik ${label} dari database?`)) {
                return;
            }
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch(`/api/descan/lke/${encodeURIComponent(row.desa_key)}?agent_id=${encodeURIComponent(row.agent_id)}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    }
                });
                const json = await res.json();
                if (res.ok && json.success) {
                    if (Number(this.selectedAgentId) === Number(row.agent_id)) {
                        this.resetFormDefaults();
                    }
                    await this.loadLkeRecords();
                    this.saveMessage = '✓ ' + (json.message || 'Data LKE agent berhasil dihapus.');
                    setTimeout(() => { this.saveMessage = ''; }, 3500);
                } else {
                    alert(json.message || 'Gagal menghapus data LKE agent.');
                }
            } catch (e) {
                alert('Koneksi terputus saat menghapus data LKE agent.');
            }
        },
        async openLkeRecord(targetKey, enableEdit = true) {
            await this.switchLkeVillage(targetKey);
            if (this.isMasterBps && enableEdit) {
                this.isMasterEditAll = true;
            }
            this.scrollToBlock('blok1');
        },
        async deleteLkeRecord(targetKey, label = '') {
            const villageName = label || targetKey;
            if (!confirm(`Hapus permanen data LKE tersimpan untuk ${villageName} dari database?`)) {
                return;
            }
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch('/api/descan/lke/' + encodeURIComponent(targetKey), {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    }
                });
                const json = await res.json();
                if (res.ok && json.success) {
                    if (targetKey === this.desaKey) {
                        this.resetFormDefaults();
                    }
                    await this.loadLkeRecords();
                    this.saveMessage = '✓ ' + (json.message || 'Data LKE berhasil dihapus.');
                    setTimeout(() => { this.saveMessage = ''; }, 3500);
                } else {
                    alert(json.message || 'Gagal menghapus data LKE.');
                }
            } catch (e) {
                alert('Koneksi terputus saat menghapus data LKE.');
            }
        },
        applyLkeSchema(schema) {
            if (!schema || typeof schema !== 'object') return;
            if (schema.metaMap && typeof schema.metaMap === 'object') {
                Object.keys(schema.metaMap).forEach((k) => {
                    if (this.metaMap[k] && typeof schema.metaMap[k] === 'object') {
                        this.metaMap[k] = { ...this.metaMap[k], ...schema.metaMap[k] };
                    }
                });
            }
            if (schema.optionsMap && typeof schema.optionsMap === 'object') {
                Object.keys(schema.optionsMap).forEach((k) => {
                    if (Array.isArray(schema.optionsMap[k]) && schema.optionsMap[k].length) {
                        this.optionsMap[k] = schema.optionsMap[k].map(opt => ({
                            val: Number(opt.val ?? 0),
                            label: String(opt.label ?? '')
                        }));
                    }
                });
            }
            this.customQuestions = Array.isArray(schema.customQuestions) ? schema.customQuestions : [];
            this.deletedIndicators = Array.isArray(schema.deletedIndicators) ? schema.deletedIndicators : [];
            this.templates9a = (schema.templates9a && typeof schema.templates9a === 'object')
                ? { monografi: schema.templates9a.monografi || null, profil: schema.templates9a.profil || null }
                : { monografi: null, profil: null };
            this.templates9aByVillage = (schema.templates9aByVillage && typeof schema.templates9aByVillage === 'object')
                ? schema.templates9aByVillage
                : {};
            this.publications9aByVillage = (schema.publications9aByVillage && typeof schema.publications9aByVillage === 'object')
                ? schema.publications9aByVillage
                : {};
            this.coverGuides9aByVillage = (schema.coverGuides9aByVillage && typeof schema.coverGuides9aByVillage === 'object')
                ? schema.coverGuides9aByVillage
                : {};
        },
        async upload9aCoverGuide(event, subKey, targetDesa = null) {
            const file = event?.target?.files?.[0];
            if (!file) return;
            const dKey = String(targetDesa || this.template9aTargetDesa || this.desaKey || 'kamisi').toLowerCase();
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const fd = new FormData();
            fd.append('produk_file', file);
            this.uploading9aTemplateKey = 'cover:' + dKey + ':' + subKey;
            try {
                const res = await fetch('/api/descan/produk/upload-file', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: fd
                });
                const json = await res.json();
                if (!res.ok || !json.success || !json.url) {
                    alert(json.message || 'Gagal mengunggah file panduan mengubah sampul.');
                    return;
                }
                if (!this.coverGuides9aByVillage || typeof this.coverGuides9aByVillage !== 'object') {
                    this.coverGuides9aByVillage = {};
                }
                if (!this.coverGuides9aByVillage[dKey] || typeof this.coverGuides9aByVillage[dKey] !== 'object') {
                    this.coverGuides9aByVillage[dKey] = { monografi: null, profil: null };
                }
                this.coverGuides9aByVillage[dKey][subKey] = {
                    url: json.url,
                    name: json.original_name || file.name || ('panduan-sampul-' + subKey + '-' + dKey)
                };
                await this.saveLkeSchema();
                alert('✓ Panduan Mengubah Sampul untuk desa ' + dKey.toUpperCase() + ' berhasil diunggah!');
            } catch (e) {
                alert('Terjadi kesalahan koneksi saat mengunggah panduan sampul.');
            } finally {
                this.uploading9aTemplateKey = '';
                if (event?.target) event.target.value = '';
            }
        },
        async remove9aCoverGuide(subKey, targetDesa = null) {
            if (!confirm('Hapus panduan mengubah sampul ini?')) return;
            const dKey = String(targetDesa || this.template9aTargetDesa || this.desaKey || 'kamisi').toLowerCase();
            if (this.coverGuides9aByVillage?.[dKey]) {
                this.coverGuides9aByVillage[dKey][subKey] = null;
            }
            await this.saveLkeSchema();
        },
        async upload9aPublication(event, subKey, targetDesa = null) {
            const file = event?.target?.files?.[0];
            if (!file) return;
            const dKey = String(targetDesa || this.template9aTargetDesa || this.desaKey || 'kamisi').toLowerCase();
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const fd = new FormData();
            fd.append('produk_file', file);
            this.uploading9aTemplateKey = 'pub:' + dKey + ':' + subKey;
            try {
                const res = await fetch('/api/descan/produk/upload-file', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: fd
                });
                const json = await res.json();
                if (!res.ok || !json.success || !json.url) {
                    alert(json.message || 'Gagal mengunggah file publikasi.');
                    return;
                }
                if (!this.publications9aByVillage || typeof this.publications9aByVillage !== 'object') {
                    this.publications9aByVillage = {};
                }
                if (!this.publications9aByVillage[dKey] || typeof this.publications9aByVillage[dKey] !== 'object') {
                    this.publications9aByVillage[dKey] = { monografi: null, profil: null };
                }
                this.publications9aByVillage[dKey][subKey] = {
                    url: json.url,
                    name: json.original_name || file.name || ('publikasi-' + subKey + '-' + dKey)
                };
                await this.saveLkeSchema();
                alert('✓ Publikasi ' + (subKey === 'monografi' ? 'Monografi' : 'Profil') + ' untuk desa ' + dKey.toUpperCase() + ' berhasil diunggah!');
            } catch (e) {
                alert('Terjadi kesalahan koneksi saat mengunggah publikasi.');
            } finally {
                this.uploading9aTemplateKey = '';
                if (event?.target) event.target.value = '';
            }
        },
        async remove9aPublication(subKey, targetDesa = null) {
            if (!confirm('Hapus file publikasi ini?')) return;
            const dKey = String(targetDesa || this.template9aTargetDesa || this.desaKey || 'kamisi').toLowerCase();
            if (this.publications9aByVillage?.[dKey]) {
                this.publications9aByVillage[dKey][subKey] = null;
            }
            await this.saveLkeSchema();
        },
        async upload9aTemplate(event, subKey, targetDesa = null) {
            const file = event?.target?.files?.[0];
            if (!file) return;
            const dKey = String(targetDesa || this.template9aTargetDesa || this.desaKey || 'kamisi').toLowerCase();
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const fd = new FormData();
            fd.append('produk_file', file);
            this.uploading9aTemplateKey = dKey + ':' + subKey;
            try {
                const res = await fetch('/api/descan/produk/upload-file', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: fd
                });
                const json = await res.json();
                if (!res.ok || !json.success || !json.url) {
                    alert(json.message || 'Gagal mengunggah file template.');
                    return;
                }
                if (!this.templates9aByVillage || typeof this.templates9aByVillage !== 'object') {
                    this.templates9aByVillage = {};
                }
                if (!this.templates9aByVillage[dKey] || typeof this.templates9aByVillage[dKey] !== 'object') {
                    this.templates9aByVillage[dKey] = { monografi: null, profil: null };
                }
                this.templates9aByVillage[dKey][subKey] = {
                    url: json.url,
                    name: json.original_name || file.name || ('template-' + subKey + '-' + dKey)
                };
                await this.saveLkeSchema();
                alert('✓ Template ' + (subKey === 'monografi' ? 'Monografi' : 'Profil') + ' untuk desa ' + dKey.toUpperCase() + ' berhasil diunggah!');
            } catch (e) {
                alert('Terjadi kesalahan koneksi saat mengunggah template.');
            } finally {
                this.uploading9aTemplateKey = '';
                if (event?.target) event.target.value = '';
            }
        },
        async remove9aTemplate(subKey, targetDesa = null) {
            if (!confirm('Hapus template ini?')) return;
            const dKey = String(targetDesa || this.template9aTargetDesa || this.desaKey || 'kamisi').toLowerCase();
            if (this.templates9aByVillage?.[dKey]) {
                this.templates9aByVillage[dKey][subKey] = null;
            }
            if (!this.templates9aByVillage?.[dKey] && this.templates9a) {
                this.templates9a[subKey] = null;
            }
            await this.saveLkeSchema();
        },
        async addCustomLkeQuestion() {
            const stmt = String(this.newCustomQ.statement || '').trim();
            if (!stmt) {
                alert('Pernyataan / pertanyaan soal wajib diisi.');
                return;
            }
            const id = 'custom_' + Date.now();
            this.customQuestions.push({
                id,
                block: this.newCustomQ.block === 'blok4' ? 'blok4' : 'blok3',
                code: String(this.newCustomQ.code || '').trim(),
                statement: stmt,
                doc_label: String(this.newCustomQ.doc_label || '').trim() || '1. Dokumen Bukti Dukung (pdf)',
                doc_key: id + '_doc1'
            });
            this.newCustomQ = { block: this.newCustomQ.block, code: '', statement: '', doc_label: '' };
            await this.saveLkeSchema();
        },
        async removeCustomLkeQuestion(idx) {
            if (!confirm('Hapus soal tambahan ini dari LKE?')) return;
            this.customQuestions.splice(idx, 1);
            await this.saveLkeSchema();
        },
        async toggleDeleteBuiltInIndicator(key) {
            if (!key) return;
            if (!Array.isArray(this.deletedIndicators)) this.deletedIndicators = [];
            const idx = this.deletedIndicators.indexOf(key);
            if (idx !== -1) {
                this.deletedIndicators.splice(idx, 1);
            } else {
                if (!confirm('Sembunyikan / hapus indikator ini dari LKE?')) return;
                this.deletedIndicators.push(key);
            }
            await this.saveLkeSchema();
        },
        openQuestionEditor() {
            this.schemaMessage = '';
            this.showQuestionEditor = true;
            if (window.lucide) {
                setTimeout(() => window.lucide.createIcons(), 30);
            }
        },
        addEditorOption() {
            const list = this.optionsMap[this.editingIndicatorKey];
            if (!Array.isArray(list)) return;
            list.push({ val: 0, label: 'Pilihan jawaban baru' });
        },
        removeEditorOption(idx) {
            const list = this.optionsMap[this.editingIndicatorKey];
            if (!Array.isArray(list) || list.length <= 1) return;
            list.splice(idx, 1);
        },
        async saveLkeSchema() {
            this.savingSchema = true;
            this.schemaMessage = '';
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch('/api/descan/content/save', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        desa_key: this.desaKey,
                        section: 'lke_schema',
                        payload: {
                            metaMap: JSON.parse(JSON.stringify(this.metaMap)),
                            optionsMap: JSON.parse(JSON.stringify(this.optionsMap)),
                            customQuestions: JSON.parse(JSON.stringify(this.customQuestions || [])),
                            deletedIndicators: JSON.parse(JSON.stringify(this.deletedIndicators || [])),
                            templates9a: JSON.parse(JSON.stringify(this.templates9a || { monografi: null, profil: null })),
                            templates9aByVillage: JSON.parse(JSON.stringify(this.templates9aByVillage || {})),
                            publications9aByVillage: JSON.parse(JSON.stringify(this.publications9aByVillage || {})),
                            coverGuides9aByVillage: JSON.parse(JSON.stringify(this.coverGuides9aByVillage || {})),
                            updated_at: new Date().toISOString()
                        }
                    })
                });
                const json = await res.json();
                if (res.ok && json.success) {
                    this.schemaMessage = '✓ Soal & pilihan jawaban LKE berhasil disimpan untuk seluruh desa.';
                    setTimeout(() => { this.schemaMessage = ''; }, 3500);
                } else {
                    alert(json.message || 'Gagal menyimpan perubahan soal & jawaban LKE.');
                }
            } catch (e) {
                alert('Koneksi terputus saat menyimpan soal LKE.');
            } finally {
                this.savingSchema = false;
            }
        },
        async resetLkeSchema() {
            if (!confirm('Kembalikan seluruh soal & pilihan jawaban LKE ke pengaturan bawaan BPS?')) {
                return;
            }
            if (this.defaultMetaMap) {
                this.metaMap = JSON.parse(JSON.stringify(this.defaultMetaMap));
            }
            if (this.defaultOptionsMap) {
                this.optionsMap = JSON.parse(JSON.stringify(this.defaultOptionsMap));
            }
            this.customQuestions = [];
            this.deletedIndicators = [];
            this.templates9a = { monografi: null, profil: null };
            this.templates9aByVillage = {};
            this.publications9aByVillage = {};
            this.coverGuides9aByVillage = {};
            await this.saveLkeSchema();
        },
        resetFormDefaults() {
            this.form.status = 'draft';
            this.form.b2_1a = 0;
            this.form.b2_2a = 1;
            this.form.b2_2b = [this.identity.desa];
            this.form.b2_2c = 1;
            this.form.b3_6b = '';
            this.form.b3_7a = { kuesioner: 0, output: 0, pedoman: 0, sop: 0, pelatihan: 0, data: 0 };
            this.form.b3_9a = { monografi: 1, profil: 0, booklet: 0, potensi2025: 0, buku_lain: 0, website: 0 };
            this.form.b3_9a_other_title = '';
            this.form.b4_16b = { waktu: 0, tahapan: 0, kegiatan: 0, metode: 0, output: 0 };
            this.form.b4_20a1 = 0;
            this.form.b5_22a = '';
            this.form.b5_22b = '';
            this.form.b5_22c = '';
            this.form.b5_22d_url = '';
            this.form.scores = {
                b3_3a: 1, b3_4a: 1, b3_4b: 1,
                b3_5a: 0, b3_6a: 0, b3_8a: 0,
                b3_10a: 1, b3_11a: 0, b3_11b: 0, b3_12a: 0, b3_12b: 0, b3_13a: 0,
                b3_14a1: 0, b3_14a2: 0,
                b4_15a: 0, b4_16a: 0, b4_17a: 0, b4_17b: 0,
                b4_18a: 0, b4_19a: 0, b4_19b: 0, b4_20a2: 1, b4_20b: 0,
                b4_21a: 0, b4_21b: 0, b4_21c: 0
            };
            this.form.evidences = {};
            this.form.evidenceLinks = {};
            this.syncNominasiRows();
        },
        async switchLkeVillage(targetKey) {
            this.desaKey = targetKey || 'kamisi';
            this.loadingVillage = true;
            this.saveMessage = 'Memuat LKE ' + this.identity.desa + '...';
            try {
                const res = await fetch('/api/descan/content/' + encodeURIComponent(this.desaKey), {
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();
                if (res.ok && json.success && json.village && json.village.lke) {
                    this.hydrateFromPayload(json.village.lke);
                } else {
                    this.resetFormDefaults();
                }
                this.saveMessage = 'Menampilkan LKE ' + this.identity.desa;
                setTimeout(() => { this.saveMessage = ''; }, 2000);
            } catch (e) {
                this.saveMessage = 'Gagal memuat data LKE desa.';
            } finally {
                this.loadingVillage = false;
            }
        },
        hydrateFromPayload(data) {
            if (!data || typeof data !== 'object') return;
            this.form.status = data.status || 'draft';
            this.form.b2_1a = Number(data.b2_1a ?? 0);
            this.form.b2_2a = Math.max(1, Number(data.b2_2a ?? 1));
            this.form.b2_2b = Array.isArray(data.b2_2b) && data.b2_2b.length ? data.b2_2b : [this.identity.desa];
            this.form.b2_2c = Number(data.b2_2c ?? 1);
            this.form.b3_6b = data.b3_6b || '';
            if (data.b3_7a) Object.assign(this.form.b3_7a, data.b3_7a);
            if (data.b3_9a) Object.assign(this.form.b3_9a, data.b3_9a);
            this.form.b3_9a_other_title = data.b3_9a_other_title || '';
            if (data.b4_16b) Object.assign(this.form.b4_16b, data.b4_16b);
            this.form.b4_20a1 = Number(data.b4_20a1 ?? 0);
            this.form.b5_22a = data.b5_22a || '';
            this.form.b5_22b = data.b5_22b || '';
            this.form.b5_22c = data.b5_22c || '';
            this.form.b5_22d_url = data.b5_22d_url || '';
            if (data.scores) Object.assign(this.form.scores, data.scores);
            this.form.evidences = (data.evidences && typeof data.evidences === 'object') ? { ...data.evidences } : {};
            this.form.evidenceLinks = (data.evidenceLinks && typeof data.evidenceLinks === 'object') ? { ...data.evidenceLinks } : {};
            this.syncNominasiRows();
        },
        sumSubItems(obj) {
            if (!obj || typeof obj !== 'object') return 0;
            return Object.values(obj).reduce((acc, v) => acc + (Number(v) === 1 ? 1 : 0), 0);
        },
        syncNominasiRows() {
            const count = Math.max(1, Math.min(50, Number(this.form.b2_2a) || 1));
            const rows = Array.isArray(this.form.b2_2b) ? [...this.form.b2_2b] : [];
            rows[0] = this.identity.desa;
            while (rows.length < count) rows.push('');
            if (rows.length > count) rows.length = count;
            this.form.b2_2b = rows;
        },
        evidenceLabel(key, scoreVal) {
            if ((Number(scoreVal) || 0) === 0) return 'Skor 0 — Tidak memerlukan bukti dukung';
            const ev = this.form.evidences && this.form.evidences[key];
            return ev ? ('✓ ' + (ev.name || 'PDF Terunggah')) : 'Belum ada file PDF diunggah';
        },
        async uploadEvidencePdf(event, key) {
            const file = event?.target?.files?.[0];
            if (!file) return;
            const fd = new FormData();
            fd.append('produk_file', file);
            fd.append('desa_key', this.desaKey);
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch('/api/descan/produk/upload-file', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: fd
                });
                const json = await res.json();
                if (res.ok && json.success) {
                    this.form.evidences[key] = { name: json.original_name || file.name, url: json.url };
                } else {
                    alert(json.message || 'Gagal mengunggah PDF bukti dukung.');
                }
            } catch (e) {
                alert('Koneksi terputus saat mengunggah PDF.');
            } finally {
                event.target.value = '';
            }
        },
        removeEvidence(key) {
            if (this.form.evidences && this.form.evidences[key]) {
                delete this.form.evidences[key];
                this.form.evidences = { ...this.form.evidences };
            }
        },
        async uploadEvidenceFile(event, key) {
            const file = event?.target?.files?.[0];
            if (!file) return;
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const fd = new FormData();
            fd.append('produk_file', file);
            this.uploadingEvidenceKey = key;
            try {
                const res = await fetch('/api/descan/produk/upload-file', {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: fd
                });
                const json = await res.json();
                if (!res.ok || !json.success || !json.url) {
                    alert(json.message || 'Gagal mengunggah file bukti dukung.');
                    return;
                }
                const fullUrl = json.url.startsWith('/') ? (window.location.origin + json.url) : json.url;
                if (!this.form.evidenceLinks || typeof this.form.evidenceLinks !== 'object') {
                    this.form.evidenceLinks = {};
                }
                this.form.evidenceLinks[key] = fullUrl;
            } catch (err) {
                alert('Terjadi kesalahan koneksi saat mengunggah file.');
            } finally {
                this.uploadingEvidenceKey = '';
                if (event?.target) event.target.value = '';
            }
        },
        isDriveFolderUrl(url) {
            return /drive\.google\.com\/drive\/folders\//i.test(String(url || '').trim());
        },
        async saveLke(status) {
            if (this.form.b2_1a === 1 && this.b2RankInvalid) {
                alert('Periksa Blok II (2c): Ranking harus antara 1 dan ' + (this.form.b2_2a || 1));
                this.activeBlock = 'blok2';
                return;
            }
            if (status === 'final') {
                const emptyFields = [];
                if (this.form.b2_1a === 1) {
                    if (!Number(this.form.b2_2a) || Number(this.form.b2_2a) < 1) {
                        emptyFields.push({ label: 'Blok II (2a: Jumlah desa nominasi)', block: 'blok2' });
                    }
                    const expectedRows = Math.max(1, Number(this.form.b2_2a) || 1);
                    const b2bList = Array.isArray(this.form.b2_2b) ? this.form.b2_2b.slice(0, expectedRows) : [];
                    if (b2bList.length < expectedRows || b2bList.some(v => String(v || '').trim() === '')) {
                        emptyFields.push({ label: 'Blok II (2b: Nama desa nominasi)', block: 'blok2' });
                    }
                    if (!Number(this.form.b2_2c) || Number(this.form.b2_2c) < 1) {
                        emptyFields.push({ label: 'Blok II (2c: Ranking)', block: 'blok2' });
                    }
                }
                if (this.canEditBlok3 && String(this.form.b3_6b || '').trim() === '') {
                    emptyFields.push({ label: 'Blok III (6b: Uraian kegiatan)', block: 'blok3' });
                }
                if (this.form.b2_1a === 1 && this.canEditBlok4 && (this.form.b4_20a1 === '' || this.form.b4_20a1 === null || this.form.b4_20a1 === undefined)) {
                    emptyFields.push({ label: 'Blok IV (20a1: Jumlah Perangkat Desa)', block: 'blok4' });
                }
                if (String(this.form.b5_22a || '').trim() === '') {
                    emptyFields.push({ label: 'Blok V (22a: Ringkasan pelaksanaan)', block: 'blok5' });
                }
                if (String(this.form.b5_22b || '').trim() === '') {
                    emptyFields.push({ label: 'Blok V (22b: Kendala)', block: 'blok5' });
                }
                if (String(this.form.b5_22c || '').trim() === '') {
                    emptyFields.push({ label: 'Blok V (22c: Solusi)', block: 'blok5' });
                }
                if (emptyFields.length > 0) {
                    alert('Tidak dapat mengirim LKE karena masih ada jawaban yang kosong: ' + emptyFields.map(f => f.label).join(', '));
                    this.scrollToBlock(emptyFields[0].block);
                    return;
                }
                const missing = this.getRequiredIndicatorGroups().filter(g => g.editable && !this.hasAtLeastOneLink(g.keys));
                if (missing.length > 0) {
                    alert('Setiap soal wajib diisi minimal 1 link file bukti dukung. Soal yang belum memiliki link: ' + missing.map(m => m.label).join(', '));
                    this.scrollToBlock(missing[0].block || 'blok3');
                    return;
                }
            }
            const hasFolderUrl = this.isDriveFolderUrl(this.form.b5_22d_url) ||
                Object.values(this.form.evidenceLinks || {}).some(u => this.isDriveFolderUrl(u));
            if (hasFolderUrl) {
                alert('Terdapat tautan folder Google Drive. Harap masukkan link FILE langsung, bukan link folder Drive.');
                return;
            }
            this.saving = true;
            this.saveMessage = '';
            this.form.status = status;
            const payload = {
                ...JSON.parse(JSON.stringify(this.form)),
                summary_scores: {
                    blok3: this.blok3Score,
                    blok4: this.blok4Score,
                    total: this.totalScore,
                    percent: this.totalPct
                },
                saved_at: new Date().toISOString()
            };
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch('/api/descan/content/save', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        desa_key: this.desaKey,
                        agent_id: this.isMasterBps ? this.selectedAgentId : null,
                        section: 'lke',
                        payload: payload
                    })
                });
                const json = await res.json();
                if (res.ok && json.success) {
                    await this.loadLkeRecords();
                    this.saveMessage = status === 'final' ? '✓ LKE Berhasil Difinalisasi!' : '✓ Draft LKE Tersimpan';
                    setTimeout(() => { this.saveMessage = ''; }, 3500);
                } else {
                    alert(json.message || 'Gagal menyimpan LKE ke database.');
                }
            } catch (e) {
                alert('Gagal terhubung ke server saat menyimpan LKE.');
            } finally {
                this.saving = false;
            }
        },
        exportRekapCsv() {
            const rows = [
                ['Desa/Kelurahan', this.identity.desa],
                ['Kecamatan', this.identity.kecamatan],
                ['Kabupaten', this.identity.kabupaten],
                ['Status LKE', this.form.status],
                ['Skor Blok III (Mandiri Desa)', this.blok3Score + ' / 55'],
                ['Skor Blok IV (Pembinaan BPS)', this.blok4Score + ' / 25'],
                ['Total Skor Akhir', this.totalScore + ' / 80 (' + this.totalPct + '%)'],
                ['Bukti Dukung Terunggah', this.evidenceStats.uploaded + ' / ' + this.evidenceStats.required],
                [],
                ['Indikator', 'Skor', 'Bukti Dukung']
            ];
            Object.entries(this.form.scores).forEach(([k, v]) => {
                const ev = this.form.evidenceLinks?.[k] || this.form.evidences?.[k]?.url || '-';
                rows.push([k, v, ev]);
            });
            const csv = rows.map(r => r.map(c => '"' + String(c ?? '').replace(/"/g, '""') + '"').join(',')).join('\n');
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const a = document.createElement('a');
            a.href = URL.createObjectURL(blob);
            a.download = `Rekap_LKE_${this.desaKey}_2026.csv`;
            a.click();
        }
    };
}
</script>
