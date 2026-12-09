            <div id="view-dashboard" class="menu-view-container w-full bg-[#F8FAF9] text-slate-900 font-inter animate-in fade-in duration-300">



                    <!-- ========================================================= -->
                    <!-- A. HERO SECTION (PANORAMA FULL-WIDTH + NAVBAR TRANSPARAN) -->
                    <!-- ========================================================= -->
                    <section id="profilSectionHero" class="relative w-full min-h-[540px] sm:min-h-[610px] pt-20 sm:pt-24 flex flex-col justify-between overflow-hidden bg-[#132a1e] text-white">
                        <!-- Full-width Scenic Panorama Photo (Clear without gradient overlay) -->
                        <img id="profilHeroPanoramaImg" src="/images/desa/{{ $initialDesaSlug ?? 'malamala' }}.jpg" alt="Panorama Desa" class="absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 scale-[1.01]">

                        <!-- Hero Main Content (Left/Center) -->
                        <div class="relative z-10 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 my-auto">
                            <div class="max-w-3xl space-y-5">
                                <!-- Location Badge -->
                                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900/60 border border-amber-400/50 backdrop-blur-md text-amber-200 text-xs font-semibold tracking-wide shadow-sm">
                                    <i class="bi bi-geo-alt-fill text-amber-400"></i>
                                    <span id="profilHeroLocationBadge">Kecamatan {{ $initialDesaKecamatan ?? 'Kodeoha' }}, Kabupaten Kolaka Utara</span>
                                </div>

                                <!-- Large Bold Village Title -->
                                <h1 id="profilHeroDesaTitle" class="font-sans text-4xl sm:text-5xl lg:text-6xl font-black tracking-tight uppercase leading-[1.06] text-white drop-shadow-[0_2px_10px_rgba(0,0,0,0.65)]">
                                    {{ $initialDesaTitle ?? 'KELURAHAN MALA-MALA' }}
                                </h1>
                            </div>
                        </div>

                        <!-- Bottom Village Dots Only -->
                        <div class="relative z-10 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pb-6 flex items-end justify-end gap-4 text-xs text-emerald-100/80">
                            <div id="profilHeroSlideDots" class="flex items-center gap-1.5"></div>
                        </div>
                    </section>

                    <section id="profilAboutSplitSection" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-12 sm:pt-16">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                            <div class="lg:col-span-6 space-y-4">
                                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-[#1b4332]">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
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
                    </section>
                    <!-- D. FOOTER                                                 -->
                    <!-- ========================================================= -->
                    <!-- VIDEO PROFIL DESA (DARI ADMIN) -->
                    <section id="publicProfileVideoSection" class="hidden max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-14">
                        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-xs space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-widest text-[#1b4332]">Dokumentasi Video</span>
                                    <h3 id="publicProfileVideoTitle" class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-0.5">Video Profil Desa</h3>
                                </div>
                            </div>
                            <div id="publicProfileVideoPlayerMount" class="w-full aspect-video rounded-2xl overflow-hidden bg-slate-950 border border-slate-200"></div>
                        </div>
                    </section>

                    <!-- PETA TITIK LOKASI KANTOR DESA -->
                    <section id="profilOfficeMapSection" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-16">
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


