                    <footer id="profilSectionFooter" class="w-full bg-[#132a1e] text-emerald-50/90 py-10 sm:py-12">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6 border-b border-white/10">
                            <!-- Office Info -->
                            <div class="space-y-3 max-w-2xl">
                                <div class="flex flex-wrap items-center gap-3">
                                    <div class="px-2.5 py-1.5 rounded-xl bg-white/95 border border-white/80 flex items-center gap-2 shrink-0 shadow-xs">
                                        <img src="/images/logo_kolaka_utara.png" alt="Logo Kolaka Utara" class="h-8 w-auto object-contain">
                                        <img src="/images/logo-descan.png" alt="Logo Descan" class="h-8 w-auto object-contain">
                                        <img src="/images/logo_bps.png" alt="Logo BPS" class="h-8 w-auto object-contain">
                                    </div>
                                    <div>
                                        <h4 id="profilFooterDesaTitle" class="font-sans text-base font-extrabold text-white uppercase">{{ $initialDesaTitle ?? 'DESA KAMISI' }}</h4>
                                        <span class="text-[11px] text-emerald-300 font-medium">Desa Cantik BPS Kabupaten Kolaka Utara</span>
                                    </div>
                                </div>
                                <p id="profilFooterAddress" class="text-xs text-emerald-100/75 leading-relaxed">
                                    Kantor Desa/Kelurahan Pusat Pemerintahan Kecamatan Kodeoha, Kabupaten Kolaka Utara, Sulawesi Tenggara.
                                </p>
                            </div>
                        </div>

                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-emerald-200/70">
                            <span id="profilFooterCopyright">&copy; 2026 {{ ucwords(strtolower($initialDesaTitle ?? 'Desa Kamisi')) }} • Program Desa Cinta Statistik</span>
                            <span>BPS Kabupaten Kolaka Utara</span>
                        </div>
                    </footer>

