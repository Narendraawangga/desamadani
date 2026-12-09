<div id="masterTabContent-lke" class="hidden space-y-5" x-data="descanLkeApp()" x-init="initLke()">
    <!-- Top Header & Role Simulator -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-2xs">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">
                    Evaluasi Pembinaan Desa Cantik BPS 2026
                </div>
                <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                    Lembar Kerja Evaluasi (LKE) — Blok I s.d. Blok V
                </h2>
                <p class="text-xs text-slate-500 max-w-2xl">
                    Pengisian mandiri desa &amp; penilaian pembinaan BPS Kabupaten/Kota beserta tautan Google Drive bukti dukung per indikator.
                </p>
            </div>

            <!-- Kontrol Master Admin BPS: Pilih Desa untuk Baca & Tombol Edit LKE -->
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <div x-show="isMasterBps" class="flex flex-wrap items-center gap-2 bg-slate-50 p-2 rounded-xl border border-slate-200">
                    <div class="flex items-center gap-2">
                        <span class="text-[11px] font-bold text-slate-600 px-1">Desa:</span>
                        <select x-model="desaKey" @change="switchLkeVillage(desaKey)"
                            class="px-3 py-1.5 rounded-lg bg-white text-slate-800 text-xs font-bold border border-slate-300 focus:outline-none cursor-pointer">
                            <option value="kamisi">Desa Kamisi</option>
                            <option value="koroha">Desa Koroha</option>
                            <option value="malamala">Kelurahan Mala-Mala</option>
                            <option value="lapolu">Desa Lapolu</option>
                            <option value="tanggeawo">Desa Tanggeawo</option>
                            <option value="mattirobulu">Desa Mattiro Bulu</option>
                        </select>
                    </div>
                    <button type="button" @click="isMasterEditAll = !isMasterEditAll"
                        :class="isMasterEditAll ? 'bg-[#1A75BB] text-white' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-100'"
                        class="px-3.5 py-1.5 rounded-lg text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                        <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                        <span x-text="isMasterEditAll ? 'Mode Edit Aktif (Kunci Blok III)' : 'Edit LKE'">Edit LKE</span>
                    </button>
                </div>
                <button type="button" @click="createNewLke()"
                    class="px-3.5 py-2 rounded-xl bg-sky-50 hover:bg-sky-100 text-[#1A75BB] border border-sky-200 text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                    <i data-lucide="plus-circle" class="w-3.5 h-3.5"></i>
                    <span>Buat / Reset LKE</span>
                </button>
                <button type="button" x-show="isMasterBps" @click="openQuestionEditor()"
                    class="px-3.5 py-2 rounded-xl bg-white hover:bg-slate-100 text-slate-800 border border-slate-300 text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5 shadow-2xs">
                    <i data-lucide="sliders-horizontal" class="w-3.5 h-3.5 text-[#1A75BB]"></i>
                    <span>Edit Soal &amp; Jawaban</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Tabel CRUD Daftar Data LKE Desa Cantik -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-2xs overflow-hidden">
        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900">Daftar Data LKE Desa Cantik (CRUD)</h3>
                <p class="text-[11px] text-slate-500">Kelola data evaluasi: buat baru/reset form, lihat &amp; ubah pengisian per desa, atau hapus data LKE tersimpan.</p>
            </div>
            <div class="flex items-center gap-2">
                <button type="button" @click="loadLkeRecords()" :disabled="loadingRecords"
                    class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-bold transition cursor-pointer inline-flex items-center gap-1.5">
                    <i data-lucide="refresh-cw" class="w-3.5 h-3.5" :class="loadingRecords ? 'animate-spin' : ''"></i>
                    <span>Muat Ulang</span>
                </button>
                <button type="button" @click="showCrudTable = !showCrudTable"
                    class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-bold transition cursor-pointer">
                    <span x-text="showCrudTable ? 'Sembunyikan' : 'Tampilkan'"></span>
                </button>
            </div>
        </div>
        <div x-show="showCrudTable" class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200 text-[11px] font-extrabold uppercase tracking-wider text-slate-500">
                        <th class="px-4 py-3">Desa / Kelurahan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-center">Blok III</th>
                        <th class="px-4 py-3 text-center">Blok IV</th>
                        <th class="px-4 py-3 text-center">Total Skor</th>
                        <th class="px-4 py-3">Terakhir Disimpan</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <template x-for="row in lkeRecords" :key="row.desa_key">
                        <tr :class="row.desa_key === desaKey ? 'bg-sky-50/60' : 'hover:bg-slate-50/80'" class="transition">
                            <td class="px-4 py-3">
                                <div class="font-bold text-slate-900 flex items-center gap-1.5">
                                    <span x-text="row.label"></span>
                                    <span x-show="row.desa_key === desaKey" class="px-1.5 py-0.5 rounded bg-[#1A75BB] text-white text-[10px] font-bold">Aktif</span>
                                </div>
                                <div class="text-[11px] text-slate-500" x-text="'Kec. ' + row.kecamatan"></div>
                            </td>
                            <td class="px-4 py-3">
                                <span x-show="!row.has_saved" class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">Belum Diisi</span>
                                <span x-show="row.has_saved && row.status !== 'final'" class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">Draft</span>
                                <span x-show="row.has_saved && row.status === 'final'" class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold">Final / Terkirim</span>
                            </td>
                            <td class="px-4 py-3 text-center font-bold text-slate-800 tabular-nums" x-text="row.has_saved ? (row.blok3 + ' / 55') : '-'"></td>
                            <td class="px-4 py-3 text-center font-bold text-slate-800 tabular-nums" x-text="row.has_saved ? (row.blok4 + ' / 25') : '-'"></td>
                            <td class="px-4 py-3 text-center font-extrabold text-[#1A75BB] tabular-nums" x-text="row.has_saved ? (row.total + ' / 80 (' + row.percent + '%)') : '-'"></td>
                            <td class="px-4 py-3 text-slate-500" x-text="row.saved_at_label"></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button type="button" @click="openLkeRecord(row.desa_key, true)"
                                        class="px-2.5 py-1.5 rounded-lg bg-sky-50 hover:bg-sky-100 text-[#1A75BB] border border-sky-200 font-bold text-[11px] transition cursor-pointer inline-flex items-center gap-1">
                                        <i data-lucide="pencil" class="w-3 h-3"></i>
                                        <span x-text="row.has_saved ? 'Edit' : 'Isi Baru'"></span>
                                    </button>
                                    <button type="button" x-show="row.has_saved" @click="deleteLkeRecord(row.desa_key, row.label)"
                                        class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-[11px] transition cursor-pointer inline-flex items-center gap-1">
                                        <i data-lucide="trash-2" class="w-3 h-3"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </template>
                    <tr x-show="lkeRecords.length === 0">
                        <td colspan="7" class="px-4 py-6 text-center text-slate-500">Memuat daftar data LKE desa...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Sticky KPI Dashboard (4 Kartu) -->
    <div class="sticky top-2 z-30 bg-[#F1F5F9]/95 backdrop-blur-md py-2 rounded-2xl space-y-2.5">
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-3">
            <!-- KPI 1: Skor Mandiri Desa (Blok III) -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-2xs flex items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Skor Mandiri Desa (Blok III)</div>
                    <div class="mt-1 flex items-baseline gap-1.5">
                        <span class="text-2xl font-black text-slate-900 tabular-nums" x-text="blok3Score">0</span>
                        <span class="text-xs font-bold text-slate-400">/ 55 poin</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-100 rounded-full mt-2 overflow-hidden">
                        <div class="h-full bg-[#1A75BB] transition-all duration-300" :style="`width: ${Math.min(100, Math.round((blok3Score / 55) * 100))}%`"></div>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-[#1A75BB] flex items-center justify-center shrink-0">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>
            </div>

            <!-- KPI 2: Skor Pembinaan BPS (Blok IV) -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-2xs flex items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Skor Pembinaan BPS (Blok IV)</div>
                    <div class="mt-1 flex items-baseline gap-1.5">
                        <span class="text-2xl font-black text-slate-900 tabular-nums" x-text="blok4Score">0</span>
                        <span class="text-xs font-bold text-slate-400">/ 25 poin</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-100 rounded-full mt-2 overflow-hidden">
                        <div class="h-full bg-[#155A91] transition-all duration-300" :style="`width: ${Math.min(100, Math.round((blok4Score / 25) * 100))}%`"></div>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-[#155A91] flex items-center justify-center shrink-0">
                    <i data-lucide="award" class="w-5 h-5"></i>
                </div>
            </div>

            <!-- KPI 3: Total Skor Akhir LKE -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-2xs flex items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Skor Akhir LKE</div>
                    <div class="mt-1 flex items-baseline gap-1.5">
                        <span class="text-2xl font-black text-slate-900 tabular-nums" x-text="totalScore">0</span>
                        <span class="text-xs font-bold text-slate-400">/ 80</span>
                        <span class="ml-1 px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[10px] font-black" x-text="totalPct + '%'">0%</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-100 rounded-full mt-2 overflow-hidden">
                        <div class="h-full bg-[#1A75BB] transition-all duration-300" :style="`width: ${totalPct}%`"></div>
                    </div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-[#1A75BB] flex items-center justify-center shrink-0">
                    <i data-lucide="bar-chart-3" class="w-5 h-5"></i>
                </div>
            </div>

            <!-- KPI 4: Kelengkapan Bukti Dukung -->
            <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-2xs flex items-center justify-between gap-3">
                <div>
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Kelengkapan Bukti Dukung</div>
                    <div class="mt-1 flex items-baseline gap-1.5">
                        <span class="text-2xl font-black text-slate-900 tabular-nums" x-text="evidenceStats.uploaded">0</span>
                        <span class="text-xs font-bold text-slate-400" x-text="'/ ' + evidenceStats.required + ' indikator'">/ 0 indikator</span>
                    </div>
                    <div class="text-[10px] font-semibold text-slate-500 mt-1" x-text="'Status: ' + (form.status === 'final' ? 'Final / Terkirim' : 'Draft Tersimpan')"></div>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-100 text-[#1A75BB] flex items-center justify-center shrink-0">
                    <i data-lucide="folder-check" class="w-5 h-5"></i>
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
    <!-- BLOK III. CAKUPAN PENILAIAN MANDIRI DESA/KELURAHAN (Max 55)           -->
    <!-- ===================================================================== -->
    <div id="lke-blok3" class="scroll-mt-36 space-y-5">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="bg-slate-50 border-b border-slate-200 text-slate-900 px-6 py-3.5 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm sm:text-base font-black tracking-wide uppercase">Blok III. Cakupan Penilaian Mandiri Desa/Kelurahan</h3>
                    <p class="text-[11px] text-slate-500">Dapat diisi oleh Agent Desa (Total maksimal 55 poin).</p>
                </div>
                <span class="px-3 py-1 rounded-full text-[11px] font-black"
                    :class="canEditBlok3 ? 'bg-[#1A75BB] text-slate-950' : 'bg-white/20 text-white'"
                    x-text="canEditBlok3 ? 'Editable (Agent Desa)' : 'Read-Only (Mode BPS)'"></span>
            </div>

            <fieldset :disabled="!canEditBlok3" class="p-5 sm:p-6 space-y-6 text-xs disabled:opacity-80">
                <!-- ASPEK I -->
                <div class="space-y-4">
                    <div class="px-4 py-2.5 rounded-xl bg-slate-100 border-l-4 border-[#1A75BB] text-slate-800 font-bold text-xs sm:text-sm flex items-center justify-between">
                        <span>Aspek I: Tata Kelola Desa Cantik</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-slate-600 text-[11px]">3a – 4b</span>
                    </div>

                    <!-- 3a -->
                    <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <div class="font-extrabold text-slate-900" x-text="metaMap.b3_3a.title"></div>
                                <div class="text-[11px] text-slate-500 mt-0.5" x-text="metaMap.b3_3a.evidenceHint"></div>
                            </div>
                            
                        </div>
                        <div class="space-y-1.5">
                            <template x-for="opt in optionsMap.b3_3a" :key="opt.val">
                                <label class="flex items-start gap-2 p-3 rounded-xl border bg-white cursor-pointer"
                                    :class="form.scores.b3_3a === opt.val ? 'border-[#1A75BB] ring-2 ring-[#1A75BB]/15' : 'border-slate-200'">
                                    <input type="radio" name="lke_b3_3a" :value="opt.val" x-model.number="form.scores.b3_3a" class="mt-0.5 accent-[#1A75BB]">
                                    <div>
                                        <div class="font-bold text-slate-900" x-text="opt.label"></div>
                                        
                                    </div>
                                </label>
                            </template>
                        </div>
<div class="pt-2 border-t border-slate-200/80 space-y-1.5">
                            <div class="text-[11px] font-semibold text-slate-600">Link Google Drive Bukti Dukung</div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="url" x-model="form.evidenceLinks['b3_3a']"
                                    :disabled="(form.scores.b3_3a) === 0 || !canEditBlok3"
                                    :placeholder="(form.scores.b3_3a) === 0 ? 'Tidak memerlukan bukti dukung (Skor 0)' : 'Tempel link Google Drive (https://drive.google.com/...)'"
                                    class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 disabled:text-slate-500 font-mono text-[11px]">
                                <a x-show="form.evidenceLinks['b3_3a'] && (form.scores.b3_3a) > 0" :href="form.evidenceLinks['b3_3a']" target="_blank" rel="noopener"
                                    class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                <button type="button" x-show="form.evidenceLinks['b3_3a']" @click="form.evidenceLinks['b3_3a'] = ''"
                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                            </div>
                        </div>
                    </div>

                    <!-- 4a & 4b -->
                    <div class="space-y-4">
                        <template x-for="indKey in ['b3_4a', 'b3_4b']" :key="indKey">
                            <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3 flex flex-col justify-between">
                                <div class="space-y-3">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <div class="font-extrabold text-slate-900" x-text="metaMap[indKey].title"></div>
                                            <div class="text-[11px] text-slate-500 mt-0.5" x-text="metaMap[indKey].evidenceHint"></div>
                                        </div>
                                        
                                    </div>
                                    <div class="space-y-1.5">
                                        <template x-for="opt in optionsMap[indKey]" :key="opt.val">
                                            <label class="flex items-center justify-between gap-2 p-2.5 rounded-xl border bg-white cursor-pointer"
                                                :class="form.scores[indKey] === opt.val ? 'border-[#1A75BB] ring-2 ring-[#1A75BB]/15' : 'border-slate-200'">
                                                <span class="inline-flex items-center gap-2 font-semibold text-slate-800">
                                                    <input type="radio" :name="'lke_' + indKey" :value="opt.val" x-model.number="form.scores[indKey]" class="accent-[#1A75BB]">
                                                    <span x-text="opt.label"></span>
                                                </span>
                                                
                                            </label>
                                        </template>
                                    </div>
                                </div>
<div class="pt-2 border-t border-slate-200/80 space-y-1.5">
                            <div class="text-[11px] font-semibold text-slate-600">Link Google Drive Bukti Dukung</div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="url" x-model="form.evidenceLinks[indKey]"
                                    :disabled="(form.scores[indKey]) === 0 || !canEditBlok3"
                                    :placeholder="(form.scores[indKey]) === 0 ? 'Tidak memerlukan bukti dukung (Skor 0)' : 'Tempel link Google Drive (https://drive.google.com/...)'"
                                    class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 disabled:text-slate-500 font-mono text-[11px]">
                                <a x-show="form.evidenceLinks[indKey] && (form.scores[indKey]) > 0" :href="form.evidenceLinks[indKey]" target="_blank" rel="noopener"
                                    class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                <button type="button" x-show="form.evidenceLinks[indKey]" @click="form.evidenceLinks[indKey] = ''"
                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                            </div>
                        </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- ASPEK II -->
                <div class="space-y-4">
                    <div class="px-4 py-2.5 rounded-xl bg-slate-100 border-l-4 border-[#1A75BB] text-slate-800 font-bold text-xs sm:text-sm flex items-center justify-between">
                        <span>Aspek II: Kapasitas Statistik</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-slate-600 text-[11px]">5a – 9a</span>
                    </div>

                    <!-- 5a & 6a + 6b -->
                    <div class="space-y-4">
                        <!-- 5a -->
                        <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3 flex flex-col justify-between">
                            <div class="space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <div class="font-extrabold text-slate-900" x-text="metaMap.b3_5a.title"></div>
                                        <div class="text-[11px] text-slate-500 mt-0.5" x-text="metaMap.b3_5a.evidenceHint"></div>
                                    </div>
                                    
                                </div>
                                <div class="space-y-1.5">
                                    <template x-for="opt in optionsMap.b3_5a" :key="opt.val">
                                        <label class="flex items-center justify-between gap-2 p-2.5 rounded-xl border bg-white cursor-pointer"
                                            :class="form.scores.b3_5a === opt.val ? 'border-[#1A75BB] ring-2 ring-[#1A75BB]/15' : 'border-slate-200'">
                                            <span class="inline-flex items-center gap-2 font-semibold text-slate-800">
                                                <input type="radio" name="lke_b3_5a" :value="opt.val" x-model.number="form.scores.b3_5a" class="accent-[#1A75BB]">
                                                <span x-text="opt.label"></span>
                                            </span>
                                            
                                        </label>
                                    </template>
                                </div>
                            </div>
<div class="pt-2 border-t border-slate-200/80 space-y-1.5">
                            <div class="text-[11px] font-semibold text-slate-600">Link Google Drive Bukti Dukung</div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="url" x-model="form.evidenceLinks['b3_5a']"
                                    :disabled="(form.scores.b3_5a) === 0 || !canEditBlok3"
                                    :placeholder="(form.scores.b3_5a) === 0 ? 'Tidak memerlukan bukti dukung (Skor 0)' : 'Tempel link Google Drive (https://drive.google.com/...)'"
                                    class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 disabled:text-slate-500 font-mono text-[11px]">
                                <a x-show="form.evidenceLinks['b3_5a'] && (form.scores.b3_5a) > 0" :href="form.evidenceLinks['b3_5a']" target="_blank" rel="noopener"
                                    class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                <button type="button" x-show="form.evidenceLinks['b3_5a']" @click="form.evidenceLinks['b3_5a'] = ''"
                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                            </div>
                        </div>
                        </div>

                        <!-- 6a & 6b -->
                        <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3 flex flex-col justify-between">
                            <div class="space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <div class="font-extrabold text-slate-900" x-text="metaMap.b3_6a.title"></div>
                                        <a href="http://s.bps.go.id/Kuesioner-IdentifikasiDescan2026" target="_blank" rel="noopener" class="text-[11px] font-bold text-[#1A75BB] hover:underline inline-flex items-center gap-1 mt-0.5">
                                            <span>Template Kuesioner Identifikasi 2026</span>
                                            <i data-lucide="external-link" class="w-3 h-3"></i>
                                        </a>
                                    </div>
                                    
                                </div>
                                <div class="space-y-1.5">
                                    <template x-for="opt in optionsMap.b3_6a" :key="opt.val">
                                        <label class="flex items-center justify-between gap-2 p-2.5 rounded-xl border bg-white cursor-pointer"
                                            :class="form.scores.b3_6a === opt.val ? 'border-[#1A75BB] ring-2 ring-[#1A75BB]/15' : 'border-slate-200'">
                                            <span class="inline-flex items-center gap-2 font-semibold text-slate-800">
                                                <input type="radio" name="lke_b3_6a" :value="opt.val" x-model.number="form.scores.b3_6a" class="accent-[#1A75BB]">
                                                <span x-text="opt.label"></span>
                                            </span>
                                            
                                        </label>
                                    </template>
                                </div>
                                <!-- 6b -->
                                <div class="pt-1">
                                    <label class="block font-bold text-slate-800 mb-1">6b. Nama Kegiatan Hasil Identifikasi (aktif jika 6a &gt; 0)</label>
                                    <textarea rows="2" x-model="form.b3_6b" :disabled="(form.scores.b3_6a ?? 0) <= 0 || !canEditBlok3"
                                        placeholder="Contoh: Pendataan Profil UMKM & Kesejahteraan Warga Dusun I–III"
                                        class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white disabled:bg-slate-200 text-xs"></textarea>
                                </div>
                            </div>
<div class="pt-2 border-t border-slate-200/80 space-y-1.5">
                            <div class="text-[11px] font-semibold text-slate-600">Link Google Drive Bukti Dukung</div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="url" x-model="form.evidenceLinks['b3_6a']"
                                    :disabled="(form.scores.b3_6a) === 0 || !canEditBlok3"
                                    :placeholder="(form.scores.b3_6a) === 0 ? 'Tidak memerlukan bukti dukung (Skor 0)' : 'Tempel link Google Drive (https://drive.google.com/...)'"
                                    class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 disabled:text-slate-500 font-mono text-[11px]">
                                <a x-show="form.evidenceLinks['b3_6a'] && (form.scores.b3_6a) > 0" :href="form.evidenceLinks['b3_6a']" target="_blank" rel="noopener"
                                    class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                <button type="button" x-show="form.evidenceLinks['b3_6a']" @click="form.evidenceLinks['b3_6a'] = ''"
                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                            </div>
                        </div>
                        </div>
                    </div>

                    <!-- 7a: Pengumpulan Data (6 Sub-item) -->
                    <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3">
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <div>
                                <div class="font-extrabold text-slate-900">7a. Pelaksanaan Pengumpulan Data </div>
                                <div class="mt-1 px-3 py-1.5 rounded-lg bg-sky-50 border border-sky-200 text-[11px] text-[#155A91]">
                                    <span class="font-bold">Kegiatan rujukan (6b):</span>
                                    <span class="italic" x-text="form.b3_6b ? ('“' + form.b3_6b + '”') : 'Belum diisi pada indikator 6b'"></span>
                                </div>
                            </div>
                            
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5">
                            <template x-for="sub in sub7aList" :key="sub.key">
                                <div class="p-3 rounded-xl border border-slate-200 bg-white flex items-center justify-between gap-2">
                                    <span class="font-semibold text-slate-800" x-text="sub.label"></span>
                                    <div class="inline-flex rounded-lg bg-slate-100 p-0.5 gap-0.5 shrink-0">
                                        <button type="button" @click="form.b3_7a[sub.key] = 1" :class="form.b3_7a[sub.key] === 1 ? 'bg-[#1A75BB] text-white' : 'text-slate-600'" class="px-2.5 py-1 rounded-md text-[10px] font-bold cursor-pointer">Ya</button>
                                        <button type="button" @click="form.b3_7a[sub.key] = 0" :class="form.b3_7a[sub.key] === 0 ? 'bg-slate-700 text-white' : 'text-slate-600'" class="px-2.5 py-1 rounded-md text-[10px] font-bold cursor-pointer">Tidak</button>
                                    </div>
                                </div>
                            </template>
                        </div>
<div class="pt-2 border-t border-slate-200/80 space-y-1.5">
                            <div class="text-[11px] font-semibold text-slate-600">Link Google Drive Bukti Dukung</div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="url" x-model="form.evidenceLinks['b3_7a']"
                                    :disabled="(sumSubItems(form.b3_7a)) === 0 || !canEditBlok3"
                                    :placeholder="(sumSubItems(form.b3_7a)) === 0 ? 'Tidak memerlukan bukti dukung (Skor 0)' : 'Tempel link Google Drive (https://drive.google.com/...)'"
                                    class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 disabled:text-slate-500 font-mono text-[11px]">
                                <a x-show="form.evidenceLinks['b3_7a'] && (sumSubItems(form.b3_7a)) > 0" :href="form.evidenceLinks['b3_7a']" target="_blank" rel="noopener"
                                    class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                <button type="button" x-show="form.evidenceLinks['b3_7a']" @click="form.evidenceLinks['b3_7a'] = ''"
                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                            </div>
                        </div>
                    </div>

                    <!-- 8a & 9a -->
                    <div class="space-y-4">
                        <!-- 8a -->
                        <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3 flex flex-col justify-between">
                            <div class="space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <div class="font-extrabold text-slate-900" x-text="metaMap.b3_8a.title"></div>
                                        <div class="text-[11px] text-slate-500 mt-0.5" x-text="metaMap.b3_8a.evidenceHint"></div>
                                    </div>
                                    
                                </div>
                                <div class="space-y-1.5">
                                    <template x-for="opt in optionsMap.b3_8a" :key="opt.val">
                                        <label class="flex items-center justify-between gap-2 p-2.5 rounded-xl border bg-white cursor-pointer"
                                            :class="form.scores.b3_8a === opt.val ? 'border-[#1A75BB] ring-2 ring-[#1A75BB]/15' : 'border-slate-200'">
                                            <span class="inline-flex items-center gap-2 font-semibold text-slate-800">
                                                <input type="radio" name="lke_b3_8a" :value="opt.val" x-model.number="form.scores.b3_8a" class="accent-[#1A75BB]">
                                                <span x-text="opt.label"></span>
                                            </span>
                                            
                                        </label>
                                    </template>
                                </div>
                            </div>
<div class="pt-2 border-t border-slate-200/80 space-y-1.5">
                            <div class="text-[11px] font-semibold text-slate-600">Link Google Drive Bukti Dukung</div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="url" x-model="form.evidenceLinks['b3_8a']"
                                    :disabled="(form.scores.b3_8a) === 0 || !canEditBlok3"
                                    :placeholder="(form.scores.b3_8a) === 0 ? 'Tidak memerlukan bukti dukung (Skor 0)' : 'Tempel link Google Drive (https://drive.google.com/...)'"
                                    class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 disabled:text-slate-500 font-mono text-[11px]">
                                <a x-show="form.evidenceLinks['b3_8a'] && (form.scores.b3_8a) > 0" :href="form.evidenceLinks['b3_8a']" target="_blank" rel="noopener"
                                    class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                <button type="button" x-show="form.evidenceLinks['b3_8a']" @click="form.evidenceLinks['b3_8a'] = ''"
                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                            </div>
                        </div>
                        </div>

                        <!-- 9a: Penyajian Data (6 Sub-item + min 1 validation) -->
                        <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3 flex flex-col justify-between">
                            <div class="space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <div class="font-extrabold text-slate-900">9a. Media Penyajian Data Desa (6 Sub-Item)</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">Minimal 1 item wajib dipilih Ya.</div>
                                    </div>
                                    
                                </div>
                                <div x-show="sumSubItems(form.b3_9a) === 0" class="p-2.5 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-[11px] font-bold">
                                    ⚠ Peringatan: Belum ada item penyajian data yang dipilih Ya (minimal 1 harus Ya).
                                </div>
                                <div class="space-y-1.5">
                                    <template x-for="sub in sub9aList" :key="sub.key">
                                        <div class="p-2.5 rounded-xl border border-slate-200 bg-white space-y-1.5">
                                            <div class="flex items-center justify-between gap-2">
                                                <span class="font-semibold text-slate-800" x-text="sub.label"></span>
                                                <div class="inline-flex rounded-lg bg-slate-100 p-0.5 gap-0.5 shrink-0">
                                                    <button type="button" @click="form.b3_9a[sub.key] = 1" :class="form.b3_9a[sub.key] === 1 ? 'bg-[#1A75BB] text-white' : 'text-slate-600'" class="px-2.5 py-1 rounded-md text-[10px] font-bold cursor-pointer">Ya</button>
                                                    <button type="button" @click="form.b3_9a[sub.key] = 0" :class="form.b3_9a[sub.key] === 0 ? 'bg-slate-700 text-white' : 'text-slate-600'" class="px-2.5 py-1 rounded-md text-[10px] font-bold cursor-pointer">Tidak</button>
                                                </div>
                                            </div>
                                            <input x-show="sub.key === 'buku_lain' && form.b3_9a.buku_lain === 1" type="text" x-model="form.b3_9a_other_title"
                                                placeholder="Tuliskan judul buku publikasi lainnya..."
                                                class="w-full px-3 py-1.5 rounded-lg border border-slate-300 bg-slate-50 text-[11px]">
                                        </div>
                                    </template>
                                </div>
                            </div>
<div class="pt-2 border-t border-slate-200/80 space-y-1.5">
                            <div class="text-[11px] font-semibold text-slate-600">Link Google Drive Bukti Dukung</div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="url" x-model="form.evidenceLinks['b3_9a']"
                                    :disabled="(sumSubItems(form.b3_9a)) === 0 || !canEditBlok3"
                                    :placeholder="(sumSubItems(form.b3_9a)) === 0 ? 'Tidak memerlukan bukti dukung (Skor 0)' : 'Tempel link Google Drive (https://drive.google.com/...)'"
                                    class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 disabled:text-slate-500 font-mono text-[11px]">
                                <a x-show="form.evidenceLinks['b3_9a'] && (sumSubItems(form.b3_9a)) > 0" :href="form.evidenceLinks['b3_9a']" target="_blank" rel="noopener"
                                    class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                <button type="button" x-show="form.evidenceLinks['b3_9a']" @click="form.evidenceLinks['b3_9a'] = ''"
                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                            </div>
                        </div>
                        </div>
                    </div>
                </div>

                <!-- ASPEK III -->
                <div class="space-y-4">
                    <div class="px-4 py-2.5 rounded-xl bg-slate-100 border-l-4 border-[#1A75BB] text-slate-800 font-bold text-xs sm:text-sm flex items-center justify-between">
                        <span>Aspek III: Manajemen Data di Desa/Kelurahan</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-slate-600 text-[11px]">10a – 14a</span>
                    </div>

                    <div class="space-y-4">
                        <template x-for="indKey in ['b3_10a', 'b3_11a', 'b3_11b', 'b3_12a', 'b3_12b', 'b3_13a']" :key="indKey">
                            <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3 flex flex-col justify-between">
                                <div class="space-y-3">
                                    <div class="flex items-start justify-between gap-2">
                                        <div>
                                            <div class="font-extrabold text-slate-900" x-text="metaMap[indKey].title"></div>
                                            <template x-if="metaMap[indKey].linkUrl">
                                                <a :href="metaMap[indKey].linkUrl" target="_blank" rel="noopener" class="text-[11px] font-bold text-[#1A75BB] hover:underline inline-flex items-center gap-1 mt-0.5">
                                                    <span x-text="metaMap[indKey].linkLabel"></span>
                                                    <i data-lucide="external-link" class="w-3 h-3"></i>
                                                </a>
                                            </template>
                                            <div x-show="!metaMap[indKey].linkUrl" class="text-[11px] text-slate-500 mt-0.5" x-text="metaMap[indKey].evidenceHint"></div>
                                        </div>
                                        
                                    </div>
                                    <div class="space-y-1.5">
                                        <template x-for="opt in optionsMap[indKey]" :key="opt.val">
                                            <label class="flex items-center justify-between gap-2 p-2.5 rounded-xl border bg-white cursor-pointer"
                                                :class="form.scores[indKey] === opt.val ? 'border-[#1A75BB] ring-2 ring-[#1A75BB]/15' : 'border-slate-200'">
                                                <span class="inline-flex items-center gap-2 font-semibold text-slate-800">
                                                    <input type="radio" :name="'lke_' + indKey" :value="opt.val" x-model.number="form.scores[indKey]" class="accent-[#1A75BB]">
                                                    <span x-text="opt.label"></span>
                                                </span>
                                                
                                            </label>
                                        </template>
                                    </div>
                                </div>
<div class="pt-2 border-t border-slate-200/80 space-y-1.5">
                            <div class="text-[11px] font-semibold text-slate-600">Link Google Drive Bukti Dukung</div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="url" x-model="form.evidenceLinks[indKey]"
                                    :disabled="(form.scores[indKey]) === 0 || !canEditBlok3"
                                    :placeholder="(form.scores[indKey]) === 0 ? 'Tidak memerlukan bukti dukung (Skor 0)' : 'Tempel link Google Drive (https://drive.google.com/...)'"
                                    class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 disabled:text-slate-500 font-mono text-[11px]">
                                <a x-show="form.evidenceLinks[indKey] && (form.scores[indKey]) > 0" :href="form.evidenceLinks[indKey]" target="_blank" rel="noopener"
                                    class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                <button type="button" x-show="form.evidenceLinks[indKey]" @click="form.evidenceLinks[indKey] = ''"
                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                            </div>
                        </div>
                            </div>
                        </template>
                    </div>

                    <!-- 14a Conditional -->
                    <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-4">
                        <div class="space-y-4">
                            <div>
                                <div class="font-extrabold text-slate-900 mb-2">14a.1. Data hasil identifikasi dapat disediakan melalui Desa Cantik?</div>
                                <div class="flex gap-2">
                                    <label class="flex-1 flex items-center justify-between p-2.5 rounded-xl border bg-white cursor-pointer"
                                        :class="form.scores.b3_14a1 === 1 ? 'border-[#1A75BB] ring-2 ring-[#1A75BB]/15' : 'border-slate-200'">
                                        <span class="inline-flex items-center gap-2 font-bold"><input type="radio" name="lke_b3_14a1" :value="1" x-model.number="form.scores.b3_14a1" class="accent-[#1A75BB]"> Ya</span>
                                        
                                    </label>
                                    <label class="flex-1 flex items-center justify-between p-2.5 rounded-xl border bg-white cursor-pointer"
                                        :class="form.scores.b3_14a1 === 0 ? 'border-slate-700 ring-2 ring-slate-300' : 'border-slate-200'">
                                        <span class="inline-flex items-center gap-2 font-bold"><input type="radio" name="lke_b3_14a1" :value="0" x-model.number="form.scores.b3_14a1" @change="form.scores.b3_14a2 = 0" class="accent-slate-700"> Tidak</span>
                                        
                                    </label>
                                </div>
                            </div>
                            <div :class="form.scores.b3_14a1 === 0 ? 'opacity-50 pointer-events-none' : ''">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-extrabold text-slate-900" x-text="metaMap.b3_14a2.title"></span>
                                    
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-4 gap-1.5">
                                    <template x-for="opt in optionsMap.b3_14a2" :key="opt.val">
                                        <label class="flex items-center justify-center gap-1.5 p-2 rounded-xl border bg-white cursor-pointer font-bold"
                                            :class="(form.scores.b3_14a1 === 0 ? 0 : form.scores.b3_14a2) === opt.val ? 'border-[#1A75BB] text-[#1A75BB]' : 'border-slate-200 text-slate-700'">
                                            <input type="radio" name="lke_b3_14a2" :value="opt.val" x-model.number="form.scores.b3_14a2" :disabled="form.scores.b3_14a1 === 0" class="accent-[#1A75BB]">
                                            <span x-text="opt.label"></span>
                                        </label>
                                    </template>
                                </div>
                            </div>
                        </div>
<div class="pt-2 border-t border-slate-200/80 space-y-1.5">
                            <div class="text-[11px] font-semibold text-slate-600">Link Google Drive Bukti Dukung</div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="url" x-model="form.evidenceLinks['b3_14a']"
                                    :disabled="((form.scores.b3_14a1 ?? 0) + (form.scores.b3_14a1 === 1 ? (form.scores.b3_14a2 ?? 0) : 0)) === 0 || !canEditBlok3"
                                    :placeholder="((form.scores.b3_14a1 ?? 0) + (form.scores.b3_14a1 === 1 ? (form.scores.b3_14a2 ?? 0) : 0)) === 0 ? 'Tidak memerlukan bukti dukung (Skor 0)' : 'Tempel link Google Drive (https://drive.google.com/...)'"
                                    class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 disabled:text-slate-500 font-mono text-[11px]">
                                <a x-show="form.evidenceLinks['b3_14a'] && ((form.scores.b3_14a1 ?? 0) + (form.scores.b3_14a1 === 1 ? (form.scores.b3_14a2 ?? 0) : 0)) > 0" :href="form.evidenceLinks['b3_14a']" target="_blank" rel="noopener"
                                    class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                <button type="button" x-show="form.evidenceLinks['b3_14a']" @click="form.evidenceLinks['b3_14a'] = ''"
                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                            </div>
                        </div>
                    </div>
                </div>
            </fieldset>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- BLOK IV. PENILAIAN MANDIRI BPS KABUPATEN/KOTA (Max 25)                 -->
    <!-- ===================================================================== -->
    <div id="lke-blok4" class="scroll-mt-36 space-y-5">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-2xs overflow-hidden">
            <div class="bg-slate-50 border-b border-slate-200 text-slate-900 px-6 py-3.5 flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h3 class="text-sm sm:text-base font-black tracking-wide uppercase">Blok IV. Penilaian Mandiri BPS Kabupaten/Kota</h3>
                    <p class="text-[11px] text-slate-500">Diisi Tim BPS Kabupaten (Read-Only bagi Agent Desa, kecuali Indikator 21).</p>
                </div>
                <span class="px-3 py-1 rounded-full text-[11px] font-black"
                    :class="canEditBlok4 ? 'bg-emerald-400 text-slate-950' : 'bg-white/20 text-white'"
                    x-text="canEditBlok4 ? 'Editable (Tim BPS Kab)' : 'Read-Only (Kecuali Indikator 21)'"></span>
            </div>

            <div class="p-5 sm:p-6 space-y-6 text-xs">
                <fieldset :disabled="!canEditBlok4" class="space-y-6 disabled:opacity-75">
                    <!-- Aspek I BPS -->
                    <div class="space-y-4">
                        <div class="px-4 py-2.5 rounded-xl bg-slate-100 border-l-4 border-[#1A75BB] text-slate-800 font-bold text-xs sm:text-sm flex items-center justify-between">
                            <span>Aspek I: Tata Kelola Desa Cantik di BPS Kab/Kota</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-slate-600 text-[11px]">15a – 17b</span>
                        </div>

                        <div class="space-y-4">
                            <template x-for="indKey in ['b4_15a', 'b4_17a', 'b4_17b']" :key="indKey">
                                <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3 flex flex-col justify-between">
                                    <div class="space-y-2.5">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="font-extrabold text-slate-900" x-text="metaMap[indKey].title"></div>
                                            
                                        </div>
                                        <div class="flex gap-2">
                                            <template x-for="opt in optionsMap[indKey]" :key="opt.val">
                                                <label class="flex-1 flex items-center justify-between p-2.5 rounded-xl border bg-white cursor-pointer"
                                                    :class="form.scores[indKey] === opt.val ? 'border-[#1A75BB] ring-2 ring-[#1A75BB]/15' : 'border-slate-200'">
                                                    <span class="inline-flex items-center gap-1.5 font-bold"><input type="radio" :name="'lke_' + indKey" :value="opt.val" x-model.number="form.scores[indKey]" class="accent-[#1A75BB]"> <span x-text="opt.label"></span></span>
                                                    
                                                </label>
                                            </template>
                                        </div>
                                    </div>
<div class="pt-2 border-t border-slate-200/80 space-y-1.5">
                            <div class="text-[11px] font-semibold text-slate-600">Link Google Drive Bukti Dukung</div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="url" x-model="form.evidenceLinks[indKey]"
                                    :disabled="(form.scores[indKey]) === 0 || !canEditBlok4"
                                    :placeholder="(form.scores[indKey]) === 0 ? 'Tidak memerlukan bukti dukung (Skor 0)' : 'Tempel link Google Drive (https://drive.google.com/...)'"
                                    class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 disabled:text-slate-500 font-mono text-[11px]">
                                <a x-show="form.evidenceLinks[indKey] && (form.scores[indKey]) > 0" :href="form.evidenceLinks[indKey]" target="_blank" rel="noopener"
                                    class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                <button type="button" x-show="form.evidenceLinks[indKey]" @click="form.evidenceLinks[indKey] = ''"
                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                            </div>
                        </div>
                                </div>
                            </template>

                            <!-- 16a & 16b -->
                            <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="font-extrabold text-slate-900">16a &amp; 16b. Rancangan Kegiatan Pembinaan</div>
                                    
                                </div>
                                <div class="flex gap-2">
                                    <label class="flex-1 flex items-center justify-between p-2.5 rounded-xl border bg-white cursor-pointer" :class="form.scores.b4_16a === 1 ? 'border-[#1A75BB]' : 'border-slate-200'">
                                        <span class="inline-flex items-center gap-1.5 font-bold"><input type="radio" name="lke_b4_16a" :value="1" x-model.number="form.scores.b4_16a" class="accent-[#1A75BB]"> Ya</span>
                                        
                                    </label>
                                    <label class="flex-1 flex items-center justify-between p-2.5 rounded-xl border bg-white cursor-pointer" :class="form.scores.b4_16a === 0 ? 'border-slate-700' : 'border-slate-200'">
                                        <span class="inline-flex items-center gap-1.5 font-bold"><input type="radio" name="lke_b4_16a" :value="0" x-model.number="form.scores.b4_16a" class="accent-slate-700"> Tidak</span>
                                        
                                    </label>
                                </div>
                                <div :class="form.scores.b4_16a === 0 ? 'opacity-50 pointer-events-none' : ''" class="grid grid-cols-1 sm:grid-cols-2 gap-1.5 pt-1">
                                    <template x-for="sub in sub16bList" :key="sub.key">
                                        <div class="p-2 rounded-lg border border-slate-200 bg-white flex items-center justify-between gap-2">
                                            <span class="font-semibold text-[11px]" x-text="sub.label"></span>
                                            <div class="inline-flex rounded bg-slate-100 p-0.5 gap-0.5">
                                                <button type="button" @click="form.b4_16b[sub.key] = 1" :class="form.b4_16b[sub.key] === 1 ? 'bg-[#1A75BB] text-white' : 'text-slate-600'" class="px-2 py-0.5 rounded text-[10px] font-bold cursor-pointer">Ya</button>
                                                <button type="button" @click="form.b4_16b[sub.key] = 0" :class="form.b4_16b[sub.key] === 0 ? 'bg-slate-700 text-white' : 'text-slate-600'" class="px-2 py-0.5 rounded text-[10px] font-bold cursor-pointer">Tdk</button>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Aspek II & III BPS (18a, 19a, 19b, 20a1, 20a2, 20b) -->
                    <div class="space-y-4">
                        <div class="px-4 py-2.5 rounded-xl bg-slate-100 border-l-4 border-[#1A75BB] text-slate-800 font-bold text-xs sm:text-sm flex items-center justify-between">
                            <span>Aspek II &amp; III: Pembinaan &amp; Pencapaian Tujuan</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-white border border-slate-200 text-slate-600 text-[11px]">18a – 20b</span>
                        </div>
                        <div class="space-y-4">
                            <template x-for="indKey in ['b4_18a', 'b4_19a', 'b4_19b', 'b4_20a2', 'b4_20b']" :key="indKey">
                                <div class="p-4 rounded-2xl border border-slate-200 bg-[#F1F5F9]/60 space-y-3 flex flex-col justify-between">
                                    <div class="space-y-2.5">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="font-extrabold text-slate-900" x-text="metaMap[indKey].title"></div>
                                            
                                        </div>
                                        <div x-show="indKey === 'b4_20a2'" class="pb-1">
                                            <label class="block text-[11px] font-bold text-slate-700 mb-1">20a1. Jumlah Perangkat Desa sesuai SOTK (Non-Skor)</label>
                                            <input type="number" min="0" x-model.number="form.b4_20a1" class="w-full px-3 py-2 rounded-xl border border-slate-300 bg-white font-bold">
                                        </div>
                                        <div class="space-y-1.5">
                                            <template x-for="opt in optionsMap[indKey]" :key="opt.val">
                                                <label class="flex items-center justify-between gap-2 p-2 rounded-xl border bg-white cursor-pointer"
                                                    :class="form.scores[indKey] === opt.val ? 'border-[#1A75BB] ring-2 ring-[#1A75BB]/15' : 'border-slate-200'">
                                                    <span class="inline-flex items-center gap-2 font-semibold text-slate-800">
                                                        <input type="radio" :name="'lke_' + indKey" :value="opt.val" x-model.number="form.scores[indKey]" class="accent-[#1A75BB]">
                                                        <span x-text="opt.label"></span>
                                                    </span>
                                                    
                                                </label>
                                            </template>
                                        </div>
                                    </div>
<div class="pt-2 border-t border-slate-200/80 space-y-1.5">
                            <div class="text-[11px] font-semibold text-slate-600">Link Google Drive Bukti Dukung</div>
                            <div class="flex flex-wrap items-center gap-2">
                                <input type="url" x-model="form.evidenceLinks[indKey]"
                                    :disabled="(form.scores[indKey]) === 0 || !canEditBlok4"
                                    :placeholder="(form.scores[indKey]) === 0 ? 'Tidak memerlukan bukti dukung (Skor 0)' : 'Tempel link Google Drive (https://drive.google.com/...)'"
                                    class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg border border-slate-300 bg-white disabled:bg-slate-200 disabled:text-slate-500 font-mono text-[11px]">
                                <a x-show="form.evidenceLinks[indKey] && (form.scores[indKey]) > 0" :href="form.evidenceLinks[indKey]" target="_blank" rel="noopener"
                                    class="px-2.5 py-1.5 rounded-lg bg-[#1A75BB] text-white font-bold text-[11px] text-decoration-none shrink-0">Buka</a>
                                <button type="button" x-show="form.evidenceLinks[indKey]" @click="form.evidenceLinks[indKey] = ''"
                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 text-rose-700 font-bold text-[11px] cursor-pointer shrink-0">Hapus</button>
                            </div>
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
                            <div class="p-3.5 rounded-xl border border-slate-200 bg-white space-y-2.5 flex flex-col justify-between">
                                <div class="font-bold text-slate-800" x-text="metaMap[subKey].title"></div>
                                <div class="flex gap-2">
                                    <label class="flex-1 flex items-center justify-between p-2 rounded-lg border cursor-pointer" :class="form.scores[subKey] === 1 ? 'border-[#1A75BB] bg-sky-50' : 'border-slate-200'">
                                        <span class="font-bold"><input type="radio" :name="'lke_' + subKey" :value="1" x-model.number="form.scores[subKey]" class="accent-[#1A75BB]"> Ya</span>
                                        
                                    </label>
                                    <label class="flex-1 flex items-center justify-between p-2 rounded-lg border cursor-pointer" :class="form.scores[subKey] === 0 ? 'border-slate-700 bg-slate-50' : 'border-slate-200'">
                                        <span class="font-bold"><input type="radio" :name="'lke_' + subKey" :value="0" x-model.number="form.scores[subKey]" class="accent-slate-700"> Tidak</span>
                                        
                                    </label>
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
                <label class="block font-extrabold text-slate-800">22d. Link Google Drive Laporan Akhir &amp; Bukti Dukung Desa Cantik</label>
                <div class="flex flex-wrap items-center gap-2">
                    <input type="url" x-model="form.b5_22d_url" placeholder="Tempel link Google Drive laporan akhir (https://drive.google.com/...)"
                        class="flex-1 min-w-[220px] px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-mono text-xs">
                    <a x-show="form.b5_22d_url" :href="form.b5_22d_url" target="_blank" rel="noopener"
                        class="px-3.5 py-2.5 rounded-xl bg-[#1A75BB] text-white font-bold text-xs text-decoration-none shrink-0">Buka Link</a>
                    <button type="button" x-show="form.b5_22d_url" @click="form.b5_22d_url = ''"
                        class="px-3 py-2.5 rounded-xl bg-rose-50 text-rose-700 font-bold text-xs cursor-pointer shrink-0">Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ===================================================================== -->
    <!-- STICKY BOTTOM ACTION BAR                                              -->
    <!-- ===================================================================== -->
    <div class="sticky bottom-3 z-30 bg-white text-slate-800 rounded-2xl p-3.5 sm:p-4 shadow-lg border border-slate-200 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-4 text-xs">
            <div>
                <span class="text-slate-500 font-semibold">Total Skor Akhir:</span>
                <strong class="text-base font-extrabold text-[#1A75BB] ml-1" x-text="totalScore + ' / 80 (' + totalPct + '%)'">0 / 80 (0%)</strong>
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
                <div>
                    <label class="block font-extrabold text-slate-800 mb-1.5">Pilih Indikator LKE yang Akan Diedit</label>
                    <select x-model="editingIndicatorKey"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white font-bold text-slate-800 focus:outline-none">
                        <template x-for="key in Object.keys(metaMap)" :key="key">
                            <option :value="key" x-text="metaMap[key].title"></option>
                        </template>
                    </select>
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
        showQuestionEditor: false,
        editingIndicatorKey: 'b3_3a',
        savingSchema: false,
        schemaMessage: '',
        defaultMetaMap: null,
        defaultOptionsMap: null,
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
            { key: 'kuesioner', label: '1. Kuesioner' },
            { key: 'output', label: '2. Rancangan Output' },
            { key: 'pedoman', label: '3. Buku Pedoman' },
            { key: 'sop', label: '4. SOP Pengumpulan' },
            { key: 'pelatihan', label: '5. Pelatihan Petugas' },
            { key: 'data', label: '6. Data Hasil Pengumpulan' }
        ],
        sub9aList: [
            { key: 'monografi', label: '1. Monografi Desa' },
            { key: 'profil', label: '2. Profil Desa' },
            { key: 'booklet', label: '3. Booklet / Infografis' },
            { key: 'potensi2025', label: '4. Publikasi Potensi Desa 2025' },
            { key: 'buku_lain', label: '5. Buku Publikasi Lainnya' },
            { key: 'website', label: '6. Website Desa' }
        ],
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
            return this.simRole === 'bps' || (this.isMasterBps && this.isMasterEditAll);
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
        get evidenceStats() {
            const s = this.form.scores;
            const scored = [
                ['b3_3a', s.b3_3a], ['b3_4a', s.b3_4a], ['b3_4b', s.b3_4b],
                ['b3_5a', s.b3_5a], ['b3_6a', s.b3_6a], ['b3_7a', this.sumSubItems(this.form.b3_7a)],
                ['b3_8a', s.b3_8a], ['b3_9a', this.sumSubItems(this.form.b3_9a)], ['b3_10a', s.b3_10a],
                ['b3_11a', s.b3_11a], ['b3_11b', s.b3_11b], ['b3_12a', s.b3_12a],
                ['b3_12b', s.b3_12b], ['b3_13a', s.b3_13a],
                ['b3_14a', (Number(s.b3_14a1) || 0) + (Number(s.b3_14a1) === 1 ? (Number(s.b3_14a2) || 0) : 0)],
                ['b4_15a', s.b4_15a], ['b4_17a', s.b4_17a], ['b4_17b', s.b4_17b],
                ['b4_18a', s.b4_18a], ['b4_19a', s.b4_19a], ['b4_19b', s.b4_19b],
                ['b4_20a2', s.b4_20a2], ['b4_20b', s.b4_20b]
            ];
            let required = 0;
            let uploaded = 0;
            for (const [key, val] of scored) {
                if ((Number(val) || 0) > 0) {
                    required++;
                    const hasLink = this.form.evidenceLinks && String(this.form.evidenceLinks[key] || '').trim() !== '';
                    const hasLegacy = this.form.evidences && this.form.evidences[key];
                    if (hasLink || hasLegacy) {
                        uploaded++;
                    }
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
                const allVillages = (res.ok && json.success && json.all && json.all.villages) ? json.all.villages : {};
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
            }
            this.saveMessage = `Formulir LKE baru siap diisi untuk ${label}. Klik Simpan Draft untuk menyimpan ke database.`;
            this.scrollToBlock('blok1');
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
        async saveLke(status) {
            if (this.b2RankInvalid) {
                alert('Periksa Blok II (2c): Ranking harus antara 1 dan ' + (this.form.b2_2a || 1));
                this.activeBlock = 'blok2';
                return;
            }
            if (status === 'final' && this.sumSubItems(this.form.b3_9a) === 0) {
                alert('Periksa Blok III (9a): Minimal 1 media penyajian data harus dipilih Ya.');
                this.activeBlock = 'blok3';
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
