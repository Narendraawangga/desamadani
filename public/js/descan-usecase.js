/**
 * DESCAN USE CASE WORKFLOW ENGINE (UC-01 s.d. UC-25)
 * Mengintegrasikan alur Publik, Admin Operator Desa (UC-07..16), dan Admin BPS (UC-17..25)
 * menggunakan localStorage sebagai penyimpanan sinkron antar halaman (/descan & /descan/menu).
 */
(function () {
    const STORE_KEY = 'descan_usecase_store_v1';

    const DEFAULT_STORE = {
        stages: [
            { id: 't1', nama: 'Tahap 1: Persiapan & SK Agen Statistik', komponen: 'SK Agen Statistik, Sosialisasi Desa', bobot: 20, status: 'Selesai' },
            { id: 't2', nama: 'Tahap 2: Pengumpulan Data & PODES', komponen: 'Survei Dusun, Dataset 44 Indikator PODES', bobot: 30, status: 'Selesai' },
            { id: 't3', nama: 'Tahap 3: Pengolahan & Penilaian Mandiri', komponen: 'Validasi SDI, Penilaian Mandiri Desa', bobot: 25, status: 'Aktif' },
            { id: 't4', nama: 'Tahap 4: Diseminasi Publikasi & Laporan', komponen: 'Monografi, Infografis, Laporan Akhir', bobot: 25, status: 'Berjalan' }
        ],
        evaluations: {
            kamisi: { desaName: 'Desa Kamisi', skor: 94, grade: 'A', catatan: 'Data PODES & publikasi infografis sangat lengkap.', status: 'Ditetapkan' },
            koroha: { desaName: 'Desa Koroha', skor: 78, grade: 'B', catatan: 'Perlu melengkapi dataset komoditas per dusun.', status: 'Menunggu Finalisasi' },
            malamala: { desaName: 'Kelurahan Mala-Mala', skor: 91, grade: 'A', catatan: 'Memenuhi standar Satu Data Indonesia.', status: 'Ditetapkan' },
            lapolu: { desaName: 'Desa Lapolu', skor: 88, grade: 'A', catatan: 'Klaster IKM terdokumentasi dengan baik.', status: 'Ditetapkan' },
            tanggeawo: { desaName: 'Desa Tanggeawo', skor: 84, grade: 'B+', catatan: 'Laporan monografi dalam tahap verifikasi akhir.', status: 'Ditetapkan' },
            mattirobulu: { desaName: 'Desa Mattiro Bulu', skor: 80, grade: 'B', catatan: 'Progres pengumpulan data berjalan baik.', status: 'Menunggu Finalisasi' }
        },
        submissions: [
            {
                id: 'sub-1',
                desaKey: 'kamisi',
                desaName: 'Desa Kamisi',
                ucType: 'UC-09',
                kategori: 'Output Tahapan',
                judul: 'Berita Acara & Output Tahap 2 Pengumpulan Data',
                ringkasan: 'Rekapitulasi pendataan 394 KK dan 14 IKM pesisir Desa Kamisi.',
                fileName: 'Output_Tahap2_Kamisi_2026.pdf',
                status: 'disetujui',
                catatanRevisi: '',
                createdAt: '2026-10-12'
            },
            {
                id: 'sub-2',
                desaKey: 'malamala',
                desaName: 'Kelurahan Mala-Mala',
                ucType: 'UC-12',
                kategori: 'Publikasi & Infografis',
                judul: 'Infografis Profil Kependudukan & Faskes Mala-Mala 2026',
                ringkasan: 'Publikasi tematik kependudukan 318 KK dan fasilitas pendidikan.',
                fileName: 'Infografis_MalaMala_2026.pdf',
                status: 'disetujui',
                catatanRevisi: '',
                createdAt: '2026-10-14'
            },
            {
                id: 'sub-3',
                desaKey: 'kamisi',
                desaName: 'Desa Kamisi',
                ucType: 'UC-11',
                kategori: 'Data & Dataset',
                judul: 'Dataset Sektoral PODES 44 Indikator Desa Kamisi',
                ringkasan: 'Pembaruan tabel Excel 3 periode indikator ekonomi dan sosial.',
                fileName: 'Dataset_PODES_Kamisi_2026.xlsx',
                status: 'dikembalikan',
                catatanRevisi: 'Mohon lengkapi 3 variabel sanitasi pada sheet 2 sebelum disetujui ke output publik.',
                createdAt: '2026-10-15'
            },
            {
                id: 'sub-4',
                desaKey: 'lapolu',
                desaName: 'Desa Lapolu',
                ucType: 'UC-10',
                kategori: 'Penilaian Mandiri',
                judul: 'Instrumen Penilaian Mandiri Desa Cantik 2026',
                ringkasan: 'Skor penilaian mandiri 88/100 mencakup tata kelola data dan SDI.',
                fileName: 'Penilaian_Mandiri_Lapolu.pdf',
                status: 'menunggu',
                catatanRevisi: '',
                createdAt: '2026-10-16'
            },
            {
                id: 'sub-5',
                desaKey: 'koroha',
                desaName: 'Desa Koroha',
                ucType: 'UC-13',
                kategori: 'Laporan & Dokumentasi',
                judul: 'Laporan Pelaksanaan Pembinaan Desa Cantik Semester II',
                ringkasan: 'Dokumentasi kegiatan pembinaan aparatur dan verifikasi lapangan.',
                fileName: 'Laporan_Descan_Koroha_2026.pdf',
                status: 'menunggu',
                catatanRevisi: '',
                createdAt: '2026-10-17'
            }
        ],
        videos: [
            { id: 'vid-1', judul: 'Pengenalan Satu Data Indonesia & Metadata Statistik Desa', durasi: '12:40', kategori: 'Tahap 1 • Persiapan', url: 'https://www.youtube.com/watch?v=dQw4w9WgXcQ' },
            { id: 'vid-2', judul: 'Tata Cara Pengisian & Validasi Instrumen PODES 44 Indikator', durasi: '18:15', kategori: 'Tahap 2 • Pengumpulan Data', url: 'https://www.youtube.com/watch?v=dQw4w9WgXcQ' }
        ],
        guidebooks: [
            { id: 'book-1', judul: 'Buku Pedoman Pembinaan Desa Cantik BPS 2026', ukuran: '4.2 MB', format: 'PDF', deskripsi: 'Panduan lengkap standar SDI, tahapan pembinaan, dan penilaian mandiri.' },
            { id: 'book-2', judul: 'Modul Teknis Pengolahan Tabel Excel & Infografis Desa', ukuran: '3.1 MB', format: 'PDF / XLSX', deskripsi: 'Template olah data Excel 3 periode dan panduan penyusunan publikasi desa.' }
        ]
    };

    function getStore() {
        try {
            const raw = localStorage.getItem(STORE_KEY);
            if (raw) {
                const parsed = JSON.parse(raw);
                return {
                    stages: parsed.stages || DEFAULT_STORE.stages,
                    evaluations: parsed.evaluations || DEFAULT_STORE.evaluations,
                    submissions: parsed.submissions || DEFAULT_STORE.submissions,
                    videos: parsed.videos || DEFAULT_STORE.videos,
                    guidebooks: parsed.guidebooks || DEFAULT_STORE.guidebooks
                };
            }
        } catch (e) {}
        return JSON.parse(JSON.stringify(DEFAULT_STORE));
    }

    function saveStore(store) {
        try {
            localStorage.setItem(STORE_KEY, JSON.stringify(store));
        } catch (e) {}
    }

    function getActiveDesaKey() {
        if (typeof window.currentVillageKey !== 'undefined' && window.currentVillageKey) {
            return window.currentVillageKey;
        }
        const auth = typeof window.getDescanAuth === 'function' ? window.getDescanAuth() : null;
        return (auth && auth.desaKey) ? auth.desaKey : 'kamisi';
    }

    function getActiveDesaName() {
        const key = getActiveDesaKey();
        if (typeof window.DESCAN_ACCOUNTS !== 'undefined' && window.DESCAN_ACCOUNTS[key]) {
            return window.DESCAN_ACCOUNTS[key].desaName;
        }
        return 'Desa Kamisi';
    }

    function escapeHtml(str) {
        return String(str || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function notify(msg) {
        if (typeof window.showToast === 'function') {
            window.showToast(msg);
        } else {
            alert(msg);
        }
    }

    function statusBadge(status) {
        if (status === 'disetujui') {
            return '<span class="px-2.5 py-0.5 rounded-full bg-[#e8ede4] text-[#4F5B45] border border-[#93A384]/50 text-[10px] font-black uppercase">Disetujui (Publik)</span>';
        }
        if (status === 'dikembalikan') {
            return '<span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 border border-amber-300 text-[10px] font-black uppercase">Dikembalikan (Revisi)</span>';
        }
        return '<span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 border border-slate-300 text-[10px] font-black uppercase">Menunggu Review BPS</span>';
    }

    function addSubmission(ucType, kategori, judul, ringkasan, fileName) {
        if (!judul || !judul.trim()) {
            notify('Harap isi judul pengajuan terlebih dahulu.');
            return false;
        }
        const store = getStore();
        store.submissions.unshift({
            id: 'sub-' + Date.now(),
            desaKey: getActiveDesaKey(),
            desaName: getActiveDesaName(),
            ucType: ucType,
            kategori: kategori,
            judul: judul.trim(),
            ringkasan: (ringkasan || '').trim() || 'Pengajuan resmi dari Admin Operator Desa.',
            fileName: (fileName || '').trim() || 'Dokumen_Desa_2026.pdf',
            status: 'menunggu',
            catatanRevisi: '',
            createdAt: new Date().toISOString().slice(0, 10)
        });
        saveStore(store);
        notify('Pengajuan berhasil dikirim ke Admin BPS untuk ditinjau (UC-18).');
        refreshAllUseCaseUI();
        return true;
    }

    function resubmitReturned(subId) {
        const store = getStore();
        const item = store.submissions.find(s => s.id === subId);
        if (!item) return;
        const newSummary = prompt('Perbarui ringkasan/perbaikan pengajuan untuk "' + item.judul + '" (UC-14):', item.ringkasan);
        if (newSummary === null) return;
        const newFile = prompt('Nama berkas revisi:', item.fileName);
        if (newFile === null) return;
        item.ringkasan = newSummary.trim() || item.ringkasan;
        item.fileName = newFile.trim() || item.fileName;
        item.status = 'menunggu';
        item.catatanRevisi = '';
        item.createdAt = new Date().toISOString().slice(0, 10);
        saveStore(store);
        notify('Pengajuan revisi berhasil dikirim ulang ke Admin BPS (UC-14).');
        refreshAllUseCaseUI();
    }

    function approveSubmission(subId) {
        const store = getStore();
        const item = store.submissions.find(s => s.id === subId);
        if (!item) return;
        item.status = 'disetujui';
        item.catatanRevisi = '';
        saveStore(store);
        notify('Pengajuan "' + item.judul + '" disetujui & otomatis tampil di Output Publik (UC-19).');
        refreshAllUseCaseUI();
    }

    function returnSubmission(subId) {
        const store = getStore();
        const item = store.submissions.find(s => s.id === subId);
        if (!item) return;
        const note = prompt('Masukkan catatan perbaikan untuk Admin Operator Desa (UC-20):', item.catatanRevisi || 'Mohon lengkapi metadata dan validasi angka sebelum diajukan ulang.');
        if (note === null) return;
        item.status = 'dikembalikan';
        item.catatanRevisi = note.trim() || 'Perlu perbaikan berkas sesuai standar SDI.';
        saveStore(store);
        notify('Pengajuan dikembalikan ke desa dengan catatan revisi (UC-20).');
        refreshAllUseCaseUI();
    }

    function renderOperatorSubmissionsInto(mountId, ucTypes, formConfig) {
        const mount = document.getElementById(mountId);
        if (!mount) return;
        const store = getStore();
        const desaKey = getActiveDesaKey();
        const items = store.submissions.filter(s => s.desaKey === desaKey && ucTypes.includes(s.ucType));
        const returnedCount = items.filter(s => s.status === 'dikembalikan').length;

        const formHtml = formConfig ? `
            <div class="bg-[#eff2ec] border border-[#93A384]/50 rounded-2xl p-4 sm:p-5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-wider text-[#4F5B45] bg-white px-2.5 py-0.5 rounded-full border border-[#93A384]/40">${escapeHtml(formConfig.badge)}</span>
                        <h4 class="text-sm sm:text-base font-black text-[#262626] mt-1">${escapeHtml(formConfig.title)}</h4>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5">
                    <input type="text" id="${mountId}_judul" placeholder="${escapeHtml(formConfig.placeholderJudul)}" class="px-3 py-2 rounded-xl border border-[#93A384]/50 bg-white text-xs text-[#262626] focus:outline-none focus:ring-2 focus:ring-[#4F5B45]/30">
                    <input type="text" id="${mountId}_file" placeholder="Nama berkas (mis. Output_2026.pdf)" class="px-3 py-2 rounded-xl border border-[#93A384]/50 bg-white text-xs text-[#262626] focus:outline-none focus:ring-2 focus:ring-[#4F5B45]/30">
                    <button type="button" onclick="window.DescanUseCase.submitFromMount('${mountId}', '${formConfig.ucType}', '${formConfig.kategori}')" class="px-4 py-2 rounded-xl bg-gradient-to-br from-[#4F5B45] to-[#262626] text-white text-xs font-bold hover:opacity-95 transition cursor-pointer flex items-center justify-center gap-1.5">
                        <i class="bi bi-send-check-fill"></i>
                        <span>${escapeHtml(formConfig.btnLabel)}</span>
                    </button>
                </div>
                <input type="text" id="${mountId}_ringkasan" placeholder="Catatan / ringkasan pengajuan..." class="w-full px-3 py-2 rounded-xl border border-[#93A384]/50 bg-white text-xs text-[#262626] focus:outline-none focus:ring-2 focus:ring-[#4F5B45]/30">
            </div>
        ` : '';

        const listHtml = items.length === 0
            ? '<div class="text-xs text-slate-500 py-3 text-center bg-slate-50 rounded-xl border border-slate-200">Belum ada pengajuan untuk bagian ini.</div>'
            : items.map(item => `
                <div class="p-3.5 rounded-2xl border ${item.status === 'dikembalikan' ? 'border-amber-300 bg-amber-50/70' : 'border-slate-200 bg-white'} flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-[10px] font-black px-2 py-0.5 rounded bg-[#262626] text-white">${escapeHtml(item.ucType)}</span>
                            ${statusBadge(item.status)}
                            <span class="text-[11px] text-slate-400 font-medium">${escapeHtml(item.createdAt)}</span>
                        </div>
                        <div class="text-xs sm:text-sm font-bold text-[#262626]">${escapeHtml(item.judul)}</div>
                        <div class="text-[11px] text-slate-600">${escapeHtml(item.ringkasan)} • <span class="font-mono text-[#4F5B45]">${escapeHtml(item.fileName)}</span></div>
                        ${item.status === 'dikembalikan' && item.catatanRevisi ? `<div class="text-[11px] font-semibold text-amber-800 bg-amber-100/80 px-2.5 py-1 rounded-lg border border-amber-200 mt-1"><i class="bi bi-exclamation-triangle-fill mr-1"></i>Catatan Admin BPS: ${escapeHtml(item.catatanRevisi)}</div>` : ''}
                    </div>
                    ${item.status === 'dikembalikan' ? `
                        <button type="button" onclick="window.DescanUseCase.resubmitReturned('${item.id}')" class="shrink-0 px-3.5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-black text-xs transition cursor-pointer flex items-center gap-1.5">
                            <i class="bi bi-arrow-repeat"></i>
                            <span>Perbaiki (UC-14)</span>
                        </button>
                    ` : ''}
                </div>
            `).join('');

        mount.innerHTML = `
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs space-y-4">
                ${formHtml}
                <div class="space-y-2.5">
                    <div class="flex items-center justify-between">
                        <h5 class="text-xs font-black uppercase tracking-wider text-[#262626]">Riwayat Pengajuan Desa (${items.length})</h5>
                        ${returnedCount > 0 ? `<span class="text-[11px] font-bold text-amber-700">${returnedCount} perlu diperbaiki (UC-14)</span>` : ''}
                    </div>
                    ${listHtml}
                </div>
            </div>
        `;
    }

    function submitFromMount(mountId, ucType, kategori) {
        const j = document.getElementById(mountId + '_judul')?.value || '';
        const f = document.getElementById(mountId + '_file')?.value || '';
        const r = document.getElementById(mountId + '_ringkasan')?.value || '';
        addSubmission(ucType, kategori, j, r, f);
    }

    function renderReturnedAlertBanner() {
        const mount = document.getElementById('ucReturnedAlertMount');
        if (!mount) return;
        const store = getStore();
        const desaKey = getActiveDesaKey();
        const returned = store.submissions.filter(s => s.desaKey === desaKey && s.status === 'dikembalikan');
        if (returned.length === 0) {
            mount.innerHTML = '';
            return;
        }
        mount.innerHTML = `
            <div class="bg-amber-50 border border-amber-300 rounded-2xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center shrink-0 font-black">
                        <i class="bi bi-arrow-repeat"></i>
                    </div>
                    <div>
                        <div class="text-xs font-black text-amber-900 uppercase tracking-wide">UC-14: ${returned.length} Pengajuan Dikembalikan oleh Admin BPS</div>
                        <p class="text-xs text-amber-800 mt-0.5">${escapeHtml(returned[0].judul)} — "${escapeHtml(returned[0].catatanRevisi)}"</p>
                    </div>
                </div>
                <button type="button" onclick="window.DescanUseCase.resubmitReturned('${returned[0].id}')" class="shrink-0 px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-black text-xs transition cursor-pointer">
                    Perbaiki Pengajuan
                </button>
            </div>
        `;
    }

    function renderAdminBpsPanel() {
        const mount = document.getElementById('adminBpsUseCaseMount');
        if (!mount) return;
        const store = getStore();
        const waiting = store.submissions.filter(s => s.status === 'menunggu').length;
        const approved = store.submissions.filter(s => s.status === 'disetujui').length;
        const returned = store.submissions.filter(s => s.status === 'dikembalikan').length;

        const evalRows = Object.entries(store.evaluations).map(([k, ev]) => `
            <tr class="border-b border-slate-100 text-xs">
                <td class="py-2.5 px-3 font-bold text-[#262626]">${escapeHtml(ev.desaName)}</td>
                <td class="py-2.5 px-3 font-black text-[#4F5B45]">${ev.skor}/100 (${escapeHtml(ev.grade)})</td>
                <td class="py-2.5 px-3 text-slate-600">${escapeHtml(ev.catatan)}</td>
                <td class="py-2.5 px-3"><span class="px-2 py-0.5 rounded-full bg-[#eff2ec] text-[#4F5B45] text-[10px] font-bold">${escapeHtml(ev.status)}</span></td>
                <td class="py-2.5 px-3 text-right">
                    <button type="button" onclick="window.DescanUseCase.editEvaluation('${k}')" class="px-2.5 py-1 rounded-lg bg-[#4F5B45] text-white text-[11px] font-bold hover:bg-[#262626] cursor-pointer">Nilai (UC-23)</button>
                </td>
            </tr>
        `).join('');

        const subRows = store.submissions.map(s => `
            <div class="p-4 rounded-2xl border border-slate-200 bg-white flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="px-2 py-0.5 rounded bg-[#262626] text-white text-[10px] font-black">${escapeHtml(s.ucType)}</span>
                        <span class="px-2 py-0.5 rounded bg-[#eff2ec] text-[#4F5B45] text-[10px] font-bold">${escapeHtml(s.desaName)}</span>
                        ${statusBadge(s.status)}
                    </div>
                    <div class="text-sm font-black text-[#262626]">${escapeHtml(s.judul)}</div>
                    <div class="text-xs text-slate-600">${escapeHtml(s.ringkasan)} • <span class="font-mono text-[#4F5B45]">${escapeHtml(s.fileName)}</span></div>
                    ${s.catatanRevisi ? `<div class="text-[11px] text-amber-800 font-semibold">Catatan: ${escapeHtml(s.catatanRevisi)}</div>` : ''}
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" onclick="window.DescanUseCase.approveSubmission('${s.id}')" class="px-3 py-1.5 rounded-xl bg-[#4F5B45] hover:bg-[#262626] text-white text-xs font-bold cursor-pointer flex items-center gap-1">
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Setujui (UC-19)</span>
                    </button>
                    <button type="button" onclick="window.DescanUseCase.returnSubmission('${s.id}')" class="px-3 py-1.5 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-900 text-xs font-bold cursor-pointer flex items-center gap-1">
                        <i class="bi bi-arrow-return-left"></i>
                        <span>Kembalikan (UC-20)</span>
                    </button>
                </div>
            </div>
        `).join('');

        const accounts = typeof window.DESCAN_ACCOUNTS !== 'undefined'
            ? Object.values(window.DESCAN_ACCOUNTS).filter((v, idx, arr) => !v.isAdminBps && arr.findIndex(x => x.desaKey === v.desaKey) === idx)
            : [];

        mount.innerHTML = `
            <div class="space-y-6">
                <!-- Banner Admin BPS -->
                <div class="bg-gradient-to-br from-[#262626] to-[#4F5B45] text-white rounded-3xl p-6 sm:p-8 shadow-xl relative overflow-hidden">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <span class="px-3 py-1 rounded-full bg-white/10 border border-white/20 text-[11px] font-black uppercase tracking-wider">Panel Admin BPS • UC-17 s.d. UC-25</span>
                            <h2 class="text-2xl sm:text-3xl font-black mt-2">Dashboard Monitoring &amp; Pembinaan Admin BPS</h2>
                            <p class="text-xs sm:text-sm text-[#e8ede4] mt-1">Tinjau, setujui ke Output Publik (UC-19), kembalikan pengajuan (UC-20), unggah materi pembinaan, dan tetapkan evaluasi desa.</p>
                        </div>
                        <div class="grid grid-cols-3 gap-2.5 text-center">
                            <div class="bg-white/10 rounded-2xl px-4 py-2.5 border border-white/15">
                                <div class="text-xl font-black">${waiting}</div>
                                <div class="text-[10px] text-[#e8ede4]">Menunggu (UC-18)</div>
                            </div>
                            <div class="bg-white/10 rounded-2xl px-4 py-2.5 border border-white/15">
                                <div class="text-xl font-black text-[#93A384]">${approved}</div>
                                <div class="text-[10px] text-[#e8ede4]">Disetujui (UC-19)</div>
                            </div>
                            <div class="bg-white/10 rounded-2xl px-4 py-2.5 border border-white/15">
                                <div class="text-xl font-black text-amber-300">${returned}</div>
                                <div class="text-[10px] text-[#e8ede4]">Dikembalikan (UC-20)</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- UC-18, UC-19, UC-20: Tinjau Pengajuan -->
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200 shadow-xs space-y-4">
                    <h3 class="text-base font-black text-[#262626] flex items-center gap-2">
                        <i class="bi bi-inboxes-fill text-[#4F5B45]"></i>
                        <span>UC-18 / UC-19 / UC-20: Tinjau Pengajuan Desa Binaan</span>
                    </h3>
                    <div class="space-y-3">${subRows}</div>
                </div>

                <!-- UC-21 & UC-22: Unggah Video Pembinaan & Buku Pedoman -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                    <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs space-y-3">
                        <h3 class="text-sm font-black text-[#262626]"><i class="bi bi-camera-video-fill text-[#4F5B45] mr-1.5"></i>UC-21: Unggah Video Pembinaan</h3>
                        <input type="text" id="bpsVideoTitle" placeholder="Judul video pembinaan..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" id="bpsVideoDurasi" placeholder="Durasi (mis. 15:00)" class="px-3 py-2 rounded-xl border border-slate-300 text-xs">
                            <input type="text" id="bpsVideoKat" placeholder="Tahap / Kategori" class="px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        </div>
                        <button type="button" onclick="window.DescanUseCase.addVideo()" class="w-full py-2 rounded-xl bg-[#4F5B45] hover:bg-[#262626] text-white text-xs font-bold cursor-pointer">Unggah Video ke LMS Desa (UC-15)</button>
                        <div class="text-[11px] text-slate-500">Total Video Pembinaan aktif: <b>${store.videos.length}</b></div>
                    </div>
                    <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-xs space-y-3">
                        <h3 class="text-sm font-black text-[#262626]"><i class="bi bi-journal-arrow-up text-[#4F5B45] mr-1.5"></i>UC-22: Unggah Buku Pedoman</h3>
                        <input type="text" id="bpsBookTitle" placeholder="Judul buku pedoman..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        <input type="text" id="bpsBookDesc" placeholder="Deskripsi singkat pedoman..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                        <button type="button" onclick="window.DescanUseCase.addGuidebook()" class="w-full py-2 rounded-xl bg-[#4F5B45] hover:bg-[#262626] text-white text-xs font-bold cursor-pointer">Unggah Pedoman ke Desa (UC-16)</button>
                        <div class="text-[11px] text-slate-500">Total Buku Pedoman aktif: <b>${store.guidebooks.length}</b></div>
                    </div>
                </div>

                <!-- UC-23 & UC-25: Nilai Evaluasi & Kelola Tahapan -->
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200 shadow-xs space-y-4 overflow-x-auto">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-base font-black text-[#262626]"><i class="bi bi-award-fill text-[#4F5B45] mr-1.5"></i>UC-23: Nilai &amp; Tetapkan Hasil Evaluasi 6 Desa</h3>
                        <button type="button" onclick="window.DescanUseCase.addStage()" class="px-3 py-1.5 rounded-xl bg-[#eff2ec] text-[#4F5B45] border border-[#93A384]/50 text-xs font-bold cursor-pointer">+ Tahapan/Komponen (UC-25)</button>
                    </div>
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-slate-200 text-[11px] uppercase text-slate-500">
                                <th class="py-2 px-3">Desa Binaan</th>
                                <th class="py-2 px-3">Skor &amp; Grade</th>
                                <th class="py-2 px-3">Catatan Evaluasi</th>
                                <th class="py-2 px-3">Status</th>
                                <th class="py-2 px-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>${evalRows}</tbody>
                    </table>
                    <div class="pt-3 border-t border-slate-100">
                        <div class="text-xs font-black text-[#262626] mb-2">UC-25: Daftar Tahapan &amp; Komponen Pembinaan (${store.stages.length})</div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                            ${store.stages.map(st => `
                                <div class="p-3 rounded-xl bg-[#eff2ec] border border-[#93A384]/40 text-xs">
                                    <div class="font-black text-[#262626]">${escapeHtml(st.nama)}</div>
                                    <div class="text-[11px] text-slate-600 mt-0.5">${escapeHtml(st.komponen)}</div>
                                    <div class="text-[10px] font-bold text-[#4F5B45] mt-1">Bobot: ${st.bobot}% • ${escapeHtml(st.status)}</div>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>

                <!-- UC-24: Kelola Akun & Desa Binaan -->
                <div class="bg-white rounded-3xl p-5 sm:p-6 border border-slate-200 shadow-xs space-y-3">
                    <h3 class="text-base font-black text-[#262626]"><i class="bi bi-people-fill text-[#4F5B45] mr-1.5"></i>UC-24: Kelola Akun &amp; Desa Binaan (${accounts.length} Desa)</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        ${accounts.map(a => `
                            <div class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="text-xs font-black text-[#262626] truncate">${escapeHtml(a.desaName)}</div>
                                    <div class="text-[11px] text-[#4F5B45] font-mono truncate">${escapeHtml(a.email)}</div>
                                    <div class="text-[10px] text-slate-500">${escapeHtml(a.kecamatan)}</div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-[#e8ede4] text-[#4F5B45] text-[10px] font-bold shrink-0">Aktif</span>
                            </div>
                        `).join('')}
                    </div>
                </div>
            </div>
        `;
    }

    function editEvaluation(desaKey) {
        const store = getStore();
        const ev = store.evaluations[desaKey];
        if (!ev) return;
        const skor = prompt('Masukkan skor evaluasi (0-100) untuk ' + ev.desaName + ' (UC-23):', String(ev.skor));
        if (skor === null) return;
        const num = Math.max(0, Math.min(100, parseInt(skor, 10) || ev.skor));
        const catatan = prompt('Catatan evaluasi:', ev.catatan);
        if (catatan === null) return;
        ev.skor = num;
        ev.grade = num >= 90 ? 'A' : (num >= 80 ? 'B+' : (num >= 70 ? 'B' : 'C'));
        ev.catatan = catatan.trim() || ev.catatan;
        ev.status = 'Ditetapkan';
        saveStore(store);
        notify('Hasil evaluasi ' + ev.desaName + ' ditetapkan (' + num + '/100).');
        refreshAllUseCaseUI();
    }

    function addVideo() {
        const judul = document.getElementById('bpsVideoTitle')?.value || '';
        const durasi = document.getElementById('bpsVideoDurasi')?.value || '10:00';
        const kat = document.getElementById('bpsVideoKat')?.value || 'Pembinaan Desa Cantik';
        if (!judul.trim()) return notify('Isi judul video terlebih dahulu.');
        const store = getStore();
        store.videos.unshift({ id: 'vid-' + Date.now(), judul: judul.trim(), durasi: durasi.trim(), kategori: kat.trim(), url: '#' });
        saveStore(store);
        notify('Video pembinaan berhasil diunggah (UC-21) & tampil di UC-15.');
        refreshAllUseCaseUI();
    }

    function addGuidebook() {
        const judul = document.getElementById('bpsBookTitle')?.value || '';
        const desc = document.getElementById('bpsBookDesc')?.value || 'Pedoman resmi Desa Cantik BPS Kolaka Utara.';
        if (!judul.trim()) return notify('Isi judul buku pedoman terlebih dahulu.');
        const store = getStore();
        store.guidebooks.unshift({ id: 'book-' + Date.now(), judul: judul.trim(), ukuran: '2.4 MB', format: 'PDF', deskripsi: desc.trim() });
        saveStore(store);
        notify('Buku pedoman berhasil diunggah (UC-22) & tampil di UC-16.');
        refreshAllUseCaseUI();
    }

    function addStage() {
        const nama = prompt('Nama Tahapan Baru (UC-25):', 'Tahap 5: Evaluasi Keberlanjutan');
        if (!nama) return;
        const komponen = prompt('Komponen penilaian:', 'Pemutakhiran rutin & replikasi');
        const store = getStore();
        store.stages.push({ id: 't-' + Date.now(), nama: nama.trim(), komponen: (komponen || '-').trim(), bobot: 10, status: 'Aktif' });
        saveStore(store);
        notify('Tahapan & komponen pembinaan berhasil ditambahkan (UC-25).');
        refreshAllUseCaseUI();
    }

    function renderApprovedPublicOutputs(mountId) {
        const mount = document.getElementById(mountId);
        if (!mount) return;
        const store = getStore();
        const approved = store.submissions.filter(s => s.status === 'disetujui');
        if (approved.length === 0) {
            mount.innerHTML = '';
            return;
        }
        mount.innerHTML = `
            <div class="mt-8 bg-[#eff2ec] border border-[#93A384]/50 rounded-3xl p-5 sm:p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-wider text-[#4F5B45] bg-white px-2.5 py-0.5 rounded-full border border-[#93A384]/40">Terintegrasi UC-19 → UC-03 s.d. UC-06</span>
                        <h3 class="text-base sm:text-lg font-black text-[#262626] mt-1">Output Publik Tervalidasi Admin BPS (${approved.length} Dokumen)</h3>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    ${approved.map(item => `
                        <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-2xs flex flex-col justify-between gap-3">
                            <div>
                                <div class="flex items-center justify-between gap-2 mb-1.5">
                                    <span class="px-2 py-0.5 rounded-full bg-[#e8ede4] text-[#4F5B45] text-[10px] font-black">${escapeHtml(item.desaName)}</span>
                                    <span class="text-[10px] text-slate-400 font-semibold">${escapeHtml(item.kategori)}</span>
                                </div>
                                <h4 class="text-xs sm:text-sm font-black text-[#262626]">${escapeHtml(item.judul)}</h4>
                                <p class="text-[11px] text-slate-600 mt-1">${escapeHtml(item.ringkasan)}</p>
                            </div>
                            <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                                <span class="font-mono text-[#4F5B45] truncate">${escapeHtml(item.fileName)}</span>
                                <span class="font-bold text-[#4F5B45] shrink-0">Disetujui BPS</span>
                            </div>
                        </div>
                    `).join('')}
                </div>
            </div>
        `;
    }

    function refreshAllUseCaseUI() {
        renderReturnedAlertBanner();
        renderOperatorSubmissionsInto('ucOutputMount', ['UC-09'], {
            badge: 'UC-09 • Admin Operator Desa',
            title: 'Unggah Output Tahapan Pembinaan',
            placeholderJudul: 'Judul output tahapan (mis. Output Tahap 3 Validasi SDI)',
            btnLabel: 'Unggah & Ajukan Output',
            ucType: 'UC-09',
            kategori: 'Output Tahapan'
        });
        renderOperatorSubmissionsInto('ucDatasetMount', ['UC-11'], {
            badge: 'UC-11 • Admin Operator Desa',
            title: 'Unggah Data & Dataset Desa',
            placeholderJudul: 'Judul dataset (mis. Dataset PODES 44 Indikator 2026)',
            btnLabel: 'Unggah & Ajukan Dataset',
            ucType: 'UC-11',
            kategori: 'Data & Dataset'
        });
        renderOperatorSubmissionsInto('ucPenilaianMount', ['UC-10'], {
            badge: 'UC-10 • Admin Operator Desa',
            title: 'Isi & Ajukan Penilaian Mandiri Desa',
            placeholderJudul: 'Judul penilaian mandiri (mis. Penilaian Mandiri Tahap 3)',
            btnLabel: 'Ajukan Penilaian Mandiri',
            ucType: 'UC-10',
            kategori: 'Penilaian Mandiri'
        });
        renderOperatorSubmissionsInto('ucPublikasiMount', ['UC-12', 'UC-13'], {
            badge: 'UC-12 & UC-13 • Admin Operator Desa',
            title: 'Susun & Ajukan Publikasi / Laporan Desa',
            placeholderJudul: 'Judul publikasi atau laporan desa...',
            btnLabel: 'Ajukan Publikasi / Laporan',
            ucType: 'UC-12',
            kategori: 'Publikasi & Laporan'
        });
        renderAdminBpsPanel();
        renderApprovedPublicOutputs('publicApprovedOutputsMount');

        // Toggle Admin BPS sidebar group visibility
        const isBps = typeof window.isBpsAdminSession === 'function' && window.isBpsAdminSession();
        const bpsGroup = document.getElementById('dcAdminBpsSidebarGroup');
        if (bpsGroup) {
            bpsGroup.classList.toggle('hidden', !isBps);
        }
    }

    window.DescanUseCase = {
        getStore,
        addSubmission,
        submitFromMount,
        resubmitReturned,
        approveSubmission,
        returnSubmission,
        editEvaluation,
        addVideo,
        addGuidebook,
        addStage,
        renderApprovedPublicOutputs,
        refreshAllUseCaseUI
    };

    document.addEventListener('DOMContentLoaded', function () {
        setTimeout(refreshAllUseCaseUI, 150);
    });
})();
