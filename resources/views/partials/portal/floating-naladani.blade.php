    <!-- FLOATING NALADANI AI BUTTON (DRAGGABLE ASSISTIVE-TOUCH STYLE) -->
    <button type="button" id="btnFloatingHelp" title="Naladani — Geser untuk memindahkan, klik untuk membuka" class="fixed bottom-20 right-6 z-[9990] bg-[#3B4D3B] hover:bg-[#566B53] text-white pl-3 pr-4 py-2.5 rounded-2xl shadow-xl flex items-center gap-2 font-bold text-xs transition-transform hover:scale-105 cursor-grab active:cursor-grabbing select-none" style="touch-action: none;">
        <img src="/images/ai_mascot_bps.png" alt="Naladani" class="w-6 h-6 object-contain pointer-events-none">
        <span class="pointer-events-none">Tanya Naladani</span>
    </button>

    <!-- MODAL NALADANI (DOCKED DI ATAS TOMBOL DENGAN GENIE TRANSITION) -->
    <style>
        .simadan-genie-panel {
            transform-origin: calc(100% - 36px) calc(100% + 26px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translate(16px, 34px) scale(0.08, 0.03) skewX(-12deg);
            transition: transform 360ms cubic-bezier(0.55, 0, 0.85, 0.2), opacity 220ms ease, visibility 360ms;
            will-change: transform, opacity;
        }
        .simadan-genie-panel[data-open="true"] {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translate(0, 0) scale(1, 1) skewX(0deg);
            transition: transform 420ms cubic-bezier(0.22, 1.24, 0.36, 1), opacity 240ms ease, visibility 0ms;
        }
    </style>
    <div id="modalPusatBantuan" data-open="false" class="simadan-genie-panel fixed bottom-36 right-4 sm:right-6 z-[10000] w-[calc(100vw-2rem)] sm:w-[410px] max-h-[72vh] bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden flex flex-col">
            <!-- Header -->
            <div class="px-5 py-4 bg-gradient-to-r from-[#2D3E2D] via-[#3B4D3B] to-[#2D3E2D] text-white flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <img src="/images/ai_mascot_bps.png" alt="Logo AI Desa Madani" class="w-11 h-11 object-contain shrink-0">
                    <div>
                        <h3 class="font-extrabold text-sm sm:text-base leading-tight tracking-tight">Naladani</h3>
                        <p class="text-[11px] text-emerald-100/85">Asisten Data &amp; Informasi Desa Madani</p>
                    </div>
                </div>
                <button type="button" onclick="window.togglePusatBantuan()" class="w-8 h-8 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition cursor-pointer" aria-label="Tutup Pusat Bantuan">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- Tab Switcher -->
            <div class="px-5 pt-3 pb-2 border-b border-slate-200 bg-slate-50/70 flex items-center gap-2 shrink-0">
                <button type="button" id="tabHelpAiBtn" onclick="window.switchPusatBantuanTab('ai')" class="px-3.5 py-1.5 rounded-xl bg-[#3B4D3B] text-white text-xs font-bold transition cursor-pointer">
                    Tanya AI Data
                </button>
                <button type="button" id="tabHelpGuideBtn" onclick="window.switchPusatBantuanTab('guide')" class="px-3.5 py-1.5 rounded-xl bg-white text-slate-600 hover:bg-slate-100 border border-slate-200 text-xs font-bold transition cursor-pointer">
                    Kontak &amp; Panduan
                </button>
            </div>

            <!-- Tab 1: Tanya AI Data -->
            <div id="tabHelpAiPane" class="flex-1 flex flex-col min-h-0">
                <!-- Quick Prompts -->
                <div class="px-5 py-2.5 border-b border-slate-100 bg-white flex items-center gap-1.5 overflow-x-auto scrollbar-none shrink-0">
                    <button type="button" onclick="window.askPusatBantuanPreset('Berapa jumlah penduduk Desa Sulaho?')" class="px-2.5 py-1 rounded-full bg-emerald-50 hover:bg-emerald-100 text-[#3B4D3B] border border-emerald-200/80 text-[10.5px] font-bold whitespace-nowrap cursor-pointer transition">Penduduk Sulaho</button>
                    <button type="button" onclick="window.askPusatBantuanPreset('Desa mana di Lasusua yang punya SMA?')" class="px-2.5 py-1 rounded-full bg-emerald-50 hover:bg-emerald-100 text-[#3B4D3B] border border-emerald-200/80 text-[10.5px] font-bold whitespace-nowrap cursor-pointer transition">SMA di Lasusua</button>
                    <button type="button" onclick="window.askPusatBantuanPreset('Berapa luas wilayah dan jumlah dusun Kecamatan Wawo?')" class="px-2.5 py-1 rounded-full bg-emerald-50 hover:bg-emerald-100 text-[#3B4D3B] border border-emerald-200/80 text-[10.5px] font-bold whitespace-nowrap cursor-pointer transition">Luas &amp; Dusun Wawo</button>
                    <button type="button" onclick="window.askPusatBantuanPreset('Bagaimana alur pretest dan sertifikat DESCAN?')" class="px-2.5 py-1 rounded-full bg-emerald-50 hover:bg-emerald-100 text-[#3B4D3B] border border-emerald-200/80 text-[10.5px] font-bold whitespace-nowrap cursor-pointer transition">Alur DESCAN</button>
                </div>

                <!-- Messages Container -->
                <div id="pusatBantuanChatList" class="flex-1 overflow-y-auto p-4 sm:p-5 space-y-3 bg-slate-50/50 text-xs">
                    <div class="flex items-start gap-2.5">
                        <img src="/images/ai_mascot_bps.png" alt="AI" class="w-8 h-8 object-contain shrink-0 mt-0.5">
                        <div class="bg-white border border-slate-200/90 rounded-2xl rounded-tl-sm px-3.5 py-2.5 text-slate-700 shadow-2xs max-w-[88%] leading-relaxed">
                            Halo! Saya <strong>Naladani</strong> (Asisten Data &amp; Informasi Desa Madani) Kabupaten Kolaka Utara. Tanyakan apa saja tentang data <strong>12 sektor PODES 2025</strong> (penduduk, pendidikan, kesehatan, ekonomi, infrastruktur, bencana, dusun, luas wilayah) atau panduan <strong>DESCAN</strong>.
                        </div>
                    </div>
                </div>

                <!-- Chat Input -->
                <form onsubmit="window.submitPusatBantuanAi(event)" class="p-3.5 sm:p-4 bg-white border-t border-slate-200 flex items-center gap-2 shrink-0">
                    <input type="text" id="pusatBantuanAiInput" maxlength="500" placeholder="Tulis pertanyaan (mis. jumlah UMKM di Porehu)..." class="flex-1 px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-xs font-medium text-slate-800 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#3B4D3B]/20 focus:border-[#3B4D3B]">
                    <button type="submit" id="pusatBantuanAiSendBtn" class="px-4 py-2.5 rounded-xl bg-[#3B4D3B] hover:bg-[#566B53] text-white font-bold text-xs transition flex items-center gap-1.5 cursor-pointer shrink-0">
                        <span>Kirim</span>
                        <i class="bi bi-send-fill text-[11px]"></i>
                    </button>
                </form>
            </div>

            <!-- Tab 2: Kontak & Panduan -->
            <div id="tabHelpGuidePane" class="hidden p-5 sm:p-6 space-y-3 text-xs text-slate-600 overflow-y-auto">
                <p>Silakan hubungi tim sekretariat Satu Data BPS Kolaka Utara jika Anda membutuhkan asistensi pengisian kuesioner atau integrasi dataset desa:</p>
                <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200 space-y-2">
                    <div>
                        <div class="font-bold text-slate-800">Badan Pusat Statistik Kabupaten Kolaka Utara</div>
                        <div class="text-[11px] text-slate-500">(BPS-Statistics of Kolaka Utara Regency)</div>
                    </div>
                    <div class="pt-1 border-t border-slate-200/80 space-y-1.5">
                        <div class="flex justify-between gap-3"><span class="font-semibold text-slate-700 shrink-0">Alamat:</span><span class="text-right">Jalan Protokol Poros DPRD, Lasusua. Kode Pos: 93911</span></div>
                        <div class="flex justify-between gap-3"><span class="font-semibold text-slate-700 shrink-0">Telp:</span><span class="text-right">(0405) 2330029</span></div>
                        <div class="flex justify-between gap-3"><span class="font-semibold text-slate-700 shrink-0">Mailbox:</span><a href="mailto:bps7408@bps.go.id" class="text-right text-[#3B4D3B] font-semibold hover:underline">bps7408@bps.go.id</a></div>
                        <div class="flex justify-between gap-3"><span class="font-semibold text-slate-700 shrink-0">Website:</span><a href="https://kolutkab.bps.go.id" target="_blank" rel="noopener noreferrer" class="text-right text-[#3B4D3B] font-semibold hover:underline">kolutkab.bps.go.id</a></div>
                    </div>
                </div>
                <div class="pt-2">
                    <button type="button" onclick="window.togglePusatBantuan()" class="w-full py-2.5 rounded-xl bg-[#3B4D3B] text-white font-bold text-xs hover:bg-[#566B53] transition-all cursor-pointer">Tutup</button>
                </div>
            </div>
    </div>

    <script>
    (function () {
        window.switchPusatBantuanTab = function (tab) {
            const aiBtn = document.getElementById('tabHelpAiBtn');
            const guideBtn = document.getElementById('tabHelpGuideBtn');
            const aiPane = document.getElementById('tabHelpAiPane');
            const guidePane = document.getElementById('tabHelpGuidePane');
            const activeCls = 'px-3.5 py-1.5 rounded-xl bg-[#3B4D3B] text-white text-xs font-bold transition cursor-pointer';
            const idleCls = 'px-3.5 py-1.5 rounded-xl bg-white text-slate-600 hover:bg-slate-100 border border-slate-200 text-xs font-bold transition cursor-pointer';
            if (tab === 'guide') {
                if (aiPane) aiPane.classList.add('hidden');
                if (guidePane) guidePane.classList.remove('hidden');
                if (aiBtn) aiBtn.className = idleCls;
                if (guideBtn) guideBtn.className = activeCls;
            } else {
                if (guidePane) guidePane.classList.add('hidden');
                if (aiPane) aiPane.classList.remove('hidden');
                if (aiBtn) aiBtn.className = activeCls;
                if (guideBtn) guideBtn.className = idleCls;
            }
        };

        function escapeHelpHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
                .replace(/\*(.+?)\*/g, '<em>$1</em>')
                .replace(/\n/g, '<br>');
        }

        function appendHelpMessage(role, text, metaLabel) {
            const list = document.getElementById('pusatBantuanChatList');
            if (!list) return null;
            const row = document.createElement('div');
            if (role === 'user') {
                row.className = 'flex justify-end';
                row.innerHTML = `<div class="bg-[#3B4D3B] text-white rounded-2xl rounded-tr-sm px-3.5 py-2.5 max-w-[85%] shadow-2xs leading-relaxed">${escapeHelpHtml(text)}</div>`;
            } else {
                row.className = 'flex items-start gap-2.5';
                const badge = metaLabel ? `<div class="mt-2 pt-1.5 border-t border-slate-100 text-[10px] font-bold text-emerald-700">${escapeHelpHtml(metaLabel)}</div>` : '';
                row.innerHTML = `
                    <img src="/images/ai_mascot_bps.png" alt="AI" class="w-8 h-8 object-contain shrink-0 mt-0.5">
                    <div class="bg-white border border-slate-200/90 rounded-2xl rounded-tl-sm px-3.5 py-2.5 text-slate-700 shadow-2xs max-w-[88%] leading-relaxed">${escapeHelpHtml(text)}${badge}</div>
                `;
            }
            list.appendChild(row);
            list.scrollTop = list.scrollHeight;
            return row;
        }

        window.askPusatBantuanPreset = function (questionText) {
            const input = document.getElementById('pusatBantuanAiInput');
            if (input) input.value = questionText;
            window.submitPusatBantuanAi();
        };

        window.submitPusatBantuanAi = async function (e) {
            if (e) e.preventDefault();
            const input = document.getElementById('pusatBantuanAiInput');
            const sendBtn = document.getElementById('pusatBantuanAiSendBtn');
            const list = document.getElementById('pusatBantuanChatList');
            if (!input || !list) return;
            const question = input.value.trim();
            if (question.length < 2) return;

            input.value = '';
            appendHelpMessage('user', question);
            const loadingRow = appendHelpMessage('ai', 'Mencari data terbaru...');
            if (sendBtn) sendBtn.disabled = true;

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const res = await fetch('/api/pusat-bantuan/ask', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ question })
                });
                const data = await res.json();
                if (loadingRow) loadingRow.remove();
                if (res.ok && data.success) {
                    appendHelpMessage('ai', data.answer, data.provider || 'Local Data Engine (Live)');
                } else {
                    appendHelpMessage('ai', data.message || 'Maaf, terjadi kendala saat memproses pertanyaan.');
                }
            } catch (_) {
                if (loadingRow) loadingRow.remove();
                appendHelpMessage('ai', 'Maaf, koneksi terputus. Silakan coba kembali.');
            } finally {
                if (sendBtn) sendBtn.disabled = false;
                input.focus();
            }
        };
    })();
    </script>
