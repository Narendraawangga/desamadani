                <div id="view-galeri" class="menu-view-container hidden w-full bg-[#F8FAF9] text-slate-900 font-inter animate-in fade-in duration-300">

                    <!-- PORTAL BERITA & GALERI KEGIATAN DESA -->
                    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-2 sm:pt-3 pb-8 space-y-5">

                        <!-- Pencarian Galeri -->
                        <div class="bg-white rounded-2xl p-3 sm:p-3.5 border border-slate-200/80 shadow-2xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="relative w-full sm:max-w-md">
                                <i class="bi bi-search absolute left-3.5 top-2.5 text-slate-400 text-xs"></i>
                                <input type="text" id="pageGaleriSearchInput" oninput="searchPageGaleriPhotos(this.value)" placeholder="Cari dokumentasi galeri..." class="w-full pl-9 pr-3.5 py-2 rounded-full border border-slate-200 bg-slate-50 text-xs font-medium text-slate-700 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1b4332] focus:bg-white transition">
                            </div>
                            <span id="pageGaleriCount" class="text-xs font-bold text-[#1b4332] bg-[#E8F5E9] px-3.5 py-2 rounded-full whitespace-nowrap self-start sm:self-auto">
                                0 Galeri
                            </span>
                        </div>

                        <!-- Clean Editorial Section Heading Row (No Second Header Box) -->
                        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-slate-200/80 pb-4">
                            <div class="space-y-1.5 max-w-2xl">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-[#1b4332]">
                                        <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                                        <span>Galeri &amp; Dokumentasi Kegiatan Desa</span>
                                    </span>
                                    <span id="pageGaleriKecBadge" class="px-2.5 py-0.5 rounded-full bg-[#E8F5E9] text-[#1b4332] text-[11px] font-bold">
                                        Kec. Kodeoha
                                    </span>
                                </div>
                                <h1 id="pageGaleriTitle" class="font-sans text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                                    Galeri Kegiatan Desa Kamisi
                                </h1>
                                <p id="pageGaleriSub" class="text-xs sm:text-sm text-slate-500 leading-relaxed">
                                    Dokumentasi kegiatan masyarakat, pembinaan Desa Cantik BPS, penguatan UMKM lokal, dan agenda pembangunan desa yang terintegrasi dengan Galeri DESCAN.
                                </p>
                            </div>
                            <a href="/descan/galeri" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-[#1b4332] hover:bg-[#132a1e] text-white text-xs font-bold shadow-xs transition shrink-0 text-decoration-none">
                                <i class="bi bi-images"></i>
                                <span>Lihat Galeri DESCAN</span>
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                        <!-- Grid Galeri Kegiatan Desa -->
                        <div class="space-y-4">
                            <div class="flex items-center justify-between">
                                <h3 class="font-sans text-lg sm:text-xl font-extrabold text-slate-900">Arsip Galeri &amp; Dokumentasi Desa</h3>
                                <span class="text-xs text-slate-500">Klik foto untuk melihat detail dokumentasi</span>
                            </div>
                            <div id="pageGaleriPhotosGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                                <!-- Populated via renderPageGaleriPhotos() -->
                            </div>
                        </div>

                    </section>

                    <!-- Footer Halaman Galeri -->
                    <footer id="galeriSectionFooter" class="w-full bg-[#132a1e] text-emerald-50/90 py-8 mt-6 border-t border-white/10">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
                            <span id="galeriFooterText" class="text-emerald-100/80">&copy; 2026 Portal Berita &amp; Galeri Kegiatan Desa • Program Desa Cantik Kolaka Utara</span>
                            <button type="button" onclick="switchNavMenu('dashboard')" class="font-bold text-amber-300 hover:text-amber-200 transition cursor-pointer">
                                Kembali ke Profile Desa &rarr;
                            </button>
                        </div>
                    </footer>

                    <!-- Modal Baca Liputan Berita Kegiatan Lengkap -->
                    <div id="galeriNewsModal" class="hidden fixed inset-0 z-[105] bg-slate-950/65 backdrop-blur-xs flex items-center justify-center p-4" onclick="if(event.target === this) closeGaleriNewsModal()">
                        <div class="bg-white border border-slate-200 rounded-3xl max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl">
                            <div class="relative h-64 sm:h-80 w-full bg-slate-100">
                                <img id="newsModalImg" src="" alt="Foto Berita" class="w-full h-full object-cover">
                                <button type="button" onclick="closeGaleriNewsModal()" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-slate-950/75 hover:bg-slate-950 text-white flex items-center justify-center cursor-pointer transition">
                                    <i class="bi bi-x-lg text-xs"></i>
                                </button>
                                <span id="newsModalBadge" class="absolute bottom-4 left-4 px-3 py-1 rounded-full bg-amber-500 text-slate-950 text-[11px] font-extrabold shadow">
                                    Berita Desa
                                </span>
                            </div>
                            <div class="p-6 sm:p-8 space-y-4">
                                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-500 font-semibold">
                                    <span class="inline-flex items-center gap-1 text-[#1b4332]">
                                        <i class="bi bi-geo-alt-fill"></i>
                                        <span id="newsModalDesa">Desa Kamisi</span>
                                    </span>
                                    <span>&bull;</span>
                                    <span class="inline-flex items-center gap-1">
                                        <i class="bi bi-calendar-event"></i>
                                        <span id="newsModalDate">2026</span>
                                    </span>
                                </div>
                                <h3 id="newsModalTitle" class="font-sans text-xl sm:text-2xl font-black text-slate-950 leading-snug">Judul Berita</h3>
                                <div id="newsModalBody" class="text-sm text-slate-600 leading-relaxed space-y-3"></div>
                                <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                                    <button type="button" id="newsModalLightboxBtn" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#E8F5E9] hover:bg-emerald-100 text-[#1b4332] text-xs font-bold transition cursor-pointer">
                                        <i class="bi bi-arrows-fullscreen"></i>
                                        <span>Lihat Foto Layar Penuh</span>
                                    </button>
                                    <button type="button" onclick="closeGaleriNewsModal()" class="px-4 py-2 rounded-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition cursor-pointer">
                                        Tutup Liputan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

