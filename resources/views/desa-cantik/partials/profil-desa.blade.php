            <div id="view-dashboard" class="menu-view-container w-full bg-[#F8FAF9] text-slate-900 font-inter animate-in fade-in duration-300">



                    <!-- ========================================================= -->
                    <!-- A. HERO SECTION (PANORAMA FULL-WIDTH + NAVBAR TRANSPARAN) -->
                    <!-- ========================================================= -->
                    <section id="profilSectionHero" class="relative w-full min-h-screen pt-20 sm:pt-24 flex flex-col justify-between overflow-hidden bg-[#132a1e] text-white">
                        <!-- Full-width Scenic Panorama Photo (Clear without gradient overlay) -->
                        <img id="profilHeroPanoramaImg" src="/images/desa/{{ $initialDesaSlug ?? 'malamala' }}.jpg" alt="Panorama Desa" class="absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 scale-[1.01]">

                        <!-- Hero Main Content (Left/Center) -->
                        <div class="relative z-10 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 my-auto">
                            <div class="max-w-3xl space-y-5">
                                <!-- Location Typing Animation (Plain, No Pill/Glass Box) -->
                                <div class="inline-flex items-center gap-2 text-amber-200 text-xs sm:text-sm font-bold tracking-wide drop-shadow-[0_2px_6px_rgba(0,0,0,0.85)]">
                                    <i class="bi bi-geo-alt-fill text-amber-400 shrink-0"></i>
                                    <span id="profilHeroLocationBadge" data-no-i18n="1" class="inline-block">Kecamatan {{ $initialDesaKecamatan ?? 'Kodeoha' }}, Kabupaten Kolaka Utara</span><span class="inline-block w-[2px] h-4 bg-amber-300 animate-pulse align-middle" aria-hidden="true"></span>
                                </div>
                                <script>
                                    (function () {
                                        const el = document.getElementById('profilHeroLocationBadge');
                                        if (!el || el.dataset.typingInit === '1') return;
                                        el.dataset.typingInit = '1';

                                        let fullText = (el.textContent || '').trim() || 'Kecamatan Kodeoha, Kabupaten Kolaka Utara';
                                        let charIdx = 0;
                                        let isDeleting = false;
                                        let currentRendered = '';
                                        let timer = null;

                                        function tick() {
                                            const domNow = el.textContent;
                                            if (domNow !== currentRendered && domNow.trim() !== '' && domNow.trim() !== fullText) {
                                                fullText = domNow.trim();
                                                charIdx = 0;
                                                isDeleting = false;
                                            }

                                            if (!isDeleting) {
                                                charIdx = Math.min(fullText.length, charIdx + 1);
                                                currentRendered = fullText.slice(0, charIdx);
                                                el.textContent = currentRendered;
                                                if (charIdx >= fullText.length) {
                                                    isDeleting = true;
                                                    timer = setTimeout(tick, 1800);
                                                    return;
                                                }
                                                timer = setTimeout(tick, 55);
                                            } else {
                                                charIdx = Math.max(0, charIdx - 1);
                                                currentRendered = fullText.slice(0, charIdx);
                                                el.textContent = currentRendered;
                                                if (charIdx <= 0) {
                                                    isDeleting = false;
                                                    timer = setTimeout(tick, 450);
                                                    return;
                                                }
                                                timer = setTimeout(tick, 28);
                                            }
                                        }

                                        el.textContent = '';
                                        currentRendered = '';
                                        timer = setTimeout(tick, 250);
                                    })();
                                </script>

                                <!-- Large Bold Village Title -->
                                <h1 id="profilHeroDesaTitle" class="font-sans text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight uppercase leading-[1.06] text-white drop-shadow-[0_2px_10px_rgba(0,0,0,0.65)]">
                                    {{ $initialDesaTitle ?? 'KELURAHAN MALA-MALA' }}
                                </h1>
                            </div>
                        </div>
                    </section>

                    <section id="profilAboutSplitSection" class="min-h-screen flex items-center py-24">
                        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                            <div class="lg:col-span-6 space-y-4">
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-[#1b4332]">
                                    <span id="profilAboutTagline">Pimpinan Daerah &amp; Pemerintah Desa</span>
                                </span>
                                <h2 id="profilAboutHeading" class="font-sans text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">
                                    Pimpinan Daerah &amp; Kepala {{ ucwords(strtolower($initialDesaTitle ?? 'Desa Binaan')) }}
                                </h2>
                                <p id="profilAboutDesc" class="text-sm text-slate-600 leading-relaxed">
                                    Profil pimpinan Kabupaten Kolaka Utara bersama Kepala {{ ucwords(strtolower($initialDesaTitle ?? 'Desa')) }} dalam mendukung penyelenggaraan Program Desa Cinta Statistik (Desa Cantik) dan tata kelola data sektoral yang akurat.
                                </p>
                            </div>
                            <div class="lg:col-span-6">
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                                    <div class="bg-white rounded-2xl border border-slate-200 p-3 shadow-xs text-center space-y-2">
                                        <div class="h-36 rounded-xl bg-slate-50 border border-slate-100 overflow-hidden flex items-center justify-center">
                                            <img id="profilLeaderBupatiImg" src="" alt="Foto Bupati" class="hidden w-full h-full object-cover object-top">
                                            <div id="profilLeaderBupatiPlaceholder" class="text-slate-400 text-[11px] font-semibold px-2">Foto Bupati</div>
                                        </div>
                                        <div>
                                            <div class="text-[10px] font-bold uppercase tracking-wider text-[#1b4332]">Bupati</div>
                                            <div id="profilLeaderBupatiName" class="text-xs font-extrabold text-slate-900 leading-snug mt-0.5">Bupati Kolaka Utara</div>
                                        </div>
                                    </div>
                                    <div class="bg-white rounded-2xl border border-slate-200 p-3 shadow-xs text-center space-y-2">
                                        <div class="h-36 rounded-xl bg-slate-50 border border-slate-100 overflow-hidden flex items-center justify-center">
                                            <img id="profilLeaderWabupImg" src="" alt="Foto Wakil Bupati" class="hidden w-full h-full object-cover object-top">
                                            <div id="profilLeaderWabupPlaceholder" class="text-slate-400 text-[11px] font-semibold px-2">Foto Wakil Bupati</div>
                                        </div>
                                        <div>
                                            <div class="text-[10px] font-bold uppercase tracking-wider text-[#1b4332]">Wakil Bupati</div>
                                            <div id="profilLeaderWabupName" class="text-xs font-extrabold text-slate-900 leading-snug mt-0.5">Wakil Bupati</div>
                                        </div>
                                    </div>
                                    <div class="bg-white rounded-2xl border border-slate-200 p-3 shadow-xs text-center space-y-2">
                                        <div class="h-36 rounded-xl bg-slate-50 border border-slate-100 overflow-hidden flex items-center justify-center">
                                            <img id="profilLeaderKadesImg" src="" alt="Foto Kepala Desa" class="hidden w-full h-full object-cover object-top">
                                            <div id="profilLeaderKadesPlaceholder" class="text-slate-400 text-[11px] font-semibold px-2">Foto Kepala Desa</div>
                                        </div>
                                        <div>
                                            <div id="profilLeaderKadesRole" class="text-[10px] font-bold uppercase tracking-wider text-[#1b4332]">Kepala Desa</div>
                                            <div id="profilLeaderKadesName" class="text-xs font-extrabold text-slate-900 leading-snug mt-0.5">Kepala Desa</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        </div>
                    </section>

                    <!-- SOROTAN PRODUK DATA & INOVASI DESA -->
                    <section id="profilProdukSpotlightSection" class="min-h-screen flex items-center py-24">
                        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                            <div class="space-y-1.5">
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-[#1b4332]">
                                    <span>Produk Data &amp; Inovasi</span>
                                </span>
                                <h2 class="font-sans text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-tight">
                                    Produk Statistik &amp; Inovasi Desa
                                </h2>
                            </div>
                            <button type="button" onclick="switchNavMenu('produk', 'publikasi')"
                                class="self-start sm:self-auto px-4 py-2.5 rounded-full bg-[#1b4332] hover:bg-[#132a1e] text-white text-xs font-bold inline-flex items-center gap-2 transition cursor-pointer shrink-0">
                                <span>Lihat Semua Produk</span>
                                <i class="bi bi-arrow-right"></i>
                            </button>
                        </div>

                        <div id="profilProdukSpotlightGrid" class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <!-- Card 1: Publikasi -->
                            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between gap-4 hover:border-emerald-300 transition">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="w-10 h-10 rounded-xl bg-emerald-50 text-[#1b4332] border border-emerald-100 flex items-center justify-center text-lg">
                                            <i class="bi bi-journal-bookmark-fill"></i>
                                        </span>
                                        <span id="profilSpotPublikasiCount" class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold">Publikasi</span>
                                    </div>
                                    <div>
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#1b4332]">Publikasi Desa</div>
                                        <h3 id="profilSpotPublikasiTitle" class="text-base font-extrabold text-slate-900 mt-0.5 line-clamp-2">Monografi &amp; Publikasi Statistik</h3>
                                        <p id="profilSpotPublikasiDesc" class="text-xs text-slate-600 mt-1.5 leading-relaxed line-clamp-3">
                                            Dokumen profil statistik, monografi desa, dan ringkasan data sektoral resmi desa.
                                        </p>
                                    </div>
                                </div>
                                <button type="button" onclick="switchNavMenu('produk', 'publikasi')"
                                    class="w-full py-2.5 px-3.5 rounded-xl bg-slate-100 hover:bg-[#1b4332] hover:text-white text-slate-800 text-xs font-bold inline-flex items-center justify-between transition cursor-pointer">
                                    <span>Buka Publikasi</span>
                                    <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>

                            <!-- Card 2: Tabel Data Per Dusun -->
                            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between gap-4 hover:border-emerald-300 transition">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 border border-amber-100 flex items-center justify-center text-lg">
                                            <i class="bi bi-table"></i>
                                        </span>
                                        <span id="profilSpotTabelCount" class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold">Tabel Data</span>
                                    </div>
                                    <div>
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#1b4332]">Tabel Data Per Dusun</div>
                                        <h3 id="profilSpotTabelTitle" class="text-base font-extrabold text-slate-900 mt-0.5 line-clamp-2">Tabulasi Data Wilayah &amp; Penduduk</h3>
                                        <p id="profilSpotTabelDesc" class="text-xs text-slate-600 mt-1.5 leading-relaxed line-clamp-3">
                                            Rincian data terstandar tingkat dusun yang terintegrasi untuk kebutuhan perencanaan desa.
                                        </p>
                                    </div>
                                </div>
                                <button type="button" onclick="switchNavMenu('produk', 'tabel')"
                                    class="w-full py-2.5 px-3.5 rounded-xl bg-slate-100 hover:bg-[#1b4332] hover:text-white text-slate-800 text-xs font-bold inline-flex items-center justify-between transition cursor-pointer">
                                    <span>Lihat Tabel Data</span>
                                    <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>

                            <!-- Card 3: Infografis -->
                            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col justify-between gap-4 hover:border-emerald-300 transition">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="w-10 h-10 rounded-xl bg-blue-50 text-blue-700 border border-blue-100 flex items-center justify-center text-lg">
                                            <i class="bi bi-file-earmark-richtext-fill"></i>
                                        </span>
                                        <span id="profilSpotInfografisCount" class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 text-[11px] font-bold">Infografis</span>
                                    </div>
                                    <div>
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#1b4332]">Infografis Desa</div>
                                        <h3 id="profilSpotInfografisTitle" class="text-base font-extrabold text-slate-900 mt-0.5 line-clamp-2">Visualisasi Data &amp; Potensi</h3>
                                        <p id="profilSpotInfografisDesc" class="text-xs text-slate-600 mt-1.5 leading-relaxed line-clamp-3">
                                            Sajian visual ringkas mengenai kependudukan, potensi unggulan, dan capaian pembangunan desa.
                                        </p>
                                    </div>
                                </div>
                                <button type="button" onclick="switchNavMenu('produk', 'infografis')"
                                    class="w-full py-2.5 px-3.5 rounded-xl bg-slate-100 hover:bg-[#1b4332] hover:text-white text-slate-800 text-xs font-bold inline-flex items-center justify-between transition cursor-pointer">
                                    <span>Lihat Infografis</span>
                                    <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                        </div>
                    </section>
                    <!-- D. FOOTER                                                 -->
                    <!-- ========================================================= -->
                    <!-- VIDEO PROFIL DESA (DARI ADMIN) -->
                    <section id="publicProfileVideoSection" class="hidden min-h-screen flex items-center py-24">
                        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#1b4332]">Dokumentasi Video</span>
                                    <h3 id="publicProfileVideoTitle" class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5">Video Profil Desa</h3>
                                </div>
                            </div>
                            <div id="publicProfileVideoPlayerMount" class="w-full aspect-video rounded-2xl overflow-hidden bg-slate-950 border border-slate-200"></div>
                        </div>
                        </div>
                    </section>

                    <!-- PETA TITIK LOKASI KANTOR DESA -->
                    <section id="profilOfficeMapSection" class="min-h-screen flex items-center py-24">
                        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="bg-white rounded-3xl border border-slate-200 shadow-xs overflow-hidden">
                            <div class="p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-4 border-b border-slate-100">
                                <div class="space-y-1">
                                    <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-widest text-[#1b4332]">
                                        <i class="bi bi-geo-alt-fill text-amber-500"></i>
                                        <span>Peta Lokasi Kantor Desa</span>
                                    </span>
                                    <h3 id="profilOfficeMapHeading" class="text-lg sm:text-xl font-extrabold text-slate-900">Titik Lokasi Kantor Desa</h3>
                                    <p id="profilOfficeMapAddress" class="text-xs text-slate-500">Kantor Desa, Kabupaten Kolaka Utara</p>
                                </div>
                                <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                                    <span id="profilOfficeMapCoords" class="px-3 py-1.5 rounded-full bg-slate-100 text-slate-700 font-mono text-[11px] font-semibold">-3.4110, 121.0030</span>
                                    <a id="profilOfficeMapGmapsLink" href="https://www.google.com/maps?q=-3.411,121.003" target="_blank" rel="noopener"
                                        class="px-4 py-2 rounded-full bg-[#1b4332] hover:bg-[#132a1e] text-white text-xs font-bold inline-flex items-center gap-1.5 transition">
                                        <i class="bi bi-map"></i><span>Buka Google Maps</span>
                                    </a>
                                </div>
                            </div>
                            <div class="w-full h-72 sm:h-80 bg-slate-100">
                                <iframe id="profilOfficeLeafletMap" title="Peta Lokasi Kantor Desa"
                                    src="https://maps.google.com/maps?q=-3.411,121.003&hl=id&z=16&output=embed"
                                    class="w-full h-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                        </div>
                    </section>


                    @include('desa-cantik.partials.footer')

                    <div id="profilEditorialModal" class="hidden fixed inset-0 z-[100] bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4" onclick="if(event.target === this) closeProfilEditorialModal()">
                        <div class="bg-white border border-slate-200 rounded-3xl max-w-xl w-full p-6 sm:p-7 text-slate-900 shadow-2xl space-y-4">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <span id="profilModalTag" class="text-[10px] font-bold uppercase tracking-widest text-[#1b4332]">Sorotan Desa</span>
                                    <h4 id="profilModalTitle" class="font-sans text-xl sm:text-2xl font-extrabold text-slate-950 mt-1">Detail</h4>
                                </div>
                                <button type="button" onclick="closeProfilEditorialModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 flex items-center justify-center text-slate-700 cursor-pointer transition">
                                    <i class="bi bi-x-lg text-xs"></i>
                                </button>
                            </div>
                            <div id="profilModalBody" class="text-xs sm:text-sm text-slate-600 leading-relaxed space-y-4"></div>
                        </div>
                    </div>

                </div>


