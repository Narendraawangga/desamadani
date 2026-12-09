                        <div id="publicProdukPanel-publikasi" class="space-y-5">
                            <!-- Menu Filter Publikasi -->
                            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200/90 shadow-2xs">
                                <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                                    <div class="md:col-span-5 relative">
                                        <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                                        <input type="text" id="pubPublikasiSearchInput" oninput="renderPublicProdukViews()"
                                            placeholder="Cari judul atau ringkasan publikasi..."
                                            class="w-full pl-9 pr-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-[#1b4332] focus:outline-none text-xs text-slate-800 transition">
                                    </div>
                                    <div class="md:col-span-3">
                                        <select id="pubPublikasiCatFilter" onchange="renderPublicProdukViews()"
                                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-[#1b4332] focus:outline-none text-xs font-semibold text-slate-700 transition cursor-pointer">
                                            <option value="all">Semua Kategori</option>
                                        </select>
                                    </div>
                                    <div class="md:col-span-2">
                                        <select id="pubPublikasiYearFilter" onchange="renderPublicProdukViews()"
                                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-[#1b4332] focus:outline-none text-xs font-semibold text-slate-700 transition cursor-pointer">
                                            <option value="all">Semua Tahun</option>
                                        </select>
                                    </div>
                                    <div class="md:col-span-2">
                                        <button type="button" onclick="resetPublicPublikasiFilters()"
                                            class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer inline-flex items-center justify-center gap-1.5">
                                            <i class="bi bi-arrow-counterclockwise"></i><span>Reset</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Baris Ringkasan Jumlah & Toggle Grid/List View -->
                            <div class="flex flex-wrap items-center justify-between gap-3 px-1">
                                <div id="pubPublikasiCountText" class="text-xs sm:text-sm font-semibold text-slate-600">
                                    Menampilkan 0 Publikasi
                                </div>
                                <button type="button" id="pubPublikasiViewToggleBtn" onclick="togglePublicPublikasiViewMode()"
                                    class="px-4 py-2 rounded-xl bg-[#0077b6] hover:bg-[#005f92] text-white text-xs font-bold shadow-2xs transition cursor-pointer inline-flex items-center gap-2">
                                    <i class="bi bi-grid-3x3-gap-fill"></i><span>Grid View</span>
                                </button>
                            </div>

                            <!-- Daftar Publikasi Publik (List / Grid View) -->
                            <div id="publicProdukPublikasiList" class="space-y-4"></div>
                        </div>

                        <!-- PANEL 2: TABEL (DATA PER DUSUN DINAMIS) -->
