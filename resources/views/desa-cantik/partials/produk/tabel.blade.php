                        <div id="publicProdukPanel-tabel" class="hidden space-y-6">
                            <div class="bg-white rounded-3xl p-5 sm:p-8 border border-slate-200/90 shadow-2xs space-y-6">
                                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                                    <div class="flex flex-col sm:flex-row sm:items-center gap-2.5 flex-1 min-w-0">
                                        <label for="pubDusunTableSelect" class="text-xs font-extrabold uppercase tracking-wider text-slate-500 shrink-0">Judul Data:</label>
                                        <div class="flex flex-wrap items-center gap-2.5 flex-1 min-w-0">
                                            <select id="pubDusunTableSelect" onchange="renderSelectedPublicDusunTable()" class="px-4 py-2.5 rounded-xl border border-slate-300 bg-slate-50/70 hover:bg-white text-xs sm:text-sm font-bold text-slate-800 w-full sm:w-auto sm:min-w-[280px] max-w-full sm:max-w-[420px] shadow-2xs focus:outline-none focus:ring-2 focus:ring-[#1b4332]/20 focus:border-[#1b4332] cursor-pointer transition"></select>
                                            <span id="pubDusunSourceBadge" class="px-2.5 py-1 rounded-full bg-[#E8F5E9] text-[#1b4332] border border-emerald-200 text-[11px] font-black shrink-0">Data Per Dusun</span>
                                        </div>
                                    </div>
                                    <button type="button" onclick="downloadSelectedPublicDusunTableExcel()" class="px-4 py-2.5 rounded-xl bg-[#1b4332] hover:bg-[#132a1e] text-white text-xs sm:text-sm font-bold transition shadow-xs inline-flex items-center justify-center gap-2 cursor-pointer shrink-0">
                                        <i class="bi bi-file-earmark-excel"></i>
                                        <span>Unduh Tabel (.xlsx)</span>
                                    </button>
                                </div>

                                <div class="space-y-4">
                                    <h2 id="pubDusunTableHeading" class="font-serif text-xl sm:text-2xl font-bold text-[#132a1e] text-center pb-3 border-b-2 border-[#1b4332]/25">
                                        Data Per Dusun Desa
                                    </h2>
                                    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white">
                                        <table class="w-full text-left border-collapse">
                                            <thead id="pubDusunTableHead" class="bg-[#132a1e] text-white text-xs font-bold"></thead>
                                            <tbody id="pubDusunTableBody" class="divide-y divide-slate-100 text-xs sm:text-sm text-slate-800"></tbody>
                                            <tfoot id="pubDusunTableFoot" class="bg-[#E8F5E9]/85 font-extrabold text-[#132a1e] border-t-2 border-[#1b4332]/20 text-xs sm:text-sm"></tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div id="publicProdukTabelFilesGrid" class="grid grid-cols-1 md:grid-cols-2 gap-4 empty:hidden"></div>
                        </div>

                        <!-- PANEL 3: INFOGRAFIS -->
