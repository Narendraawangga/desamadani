<?php

namespace Tests\Feature;

use Tests\TestCase;

class DescanProfilApiTest extends TestCase
{
    public function test_descan_profil_api_returns_all_six_villages(): void
    {
        $response = $this->getJson('/api/descan/profil');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('source', 'podes-backend-live')
            ->assertJsonStructure([
                'success',
                'source',
                'synced_at',
                'villages' => [
                    'kamisi',
                    'malamala',
                    'lapolu',
                    'tanggeawo',
                    'mattirobulu',
                    'koroha',
                ],
            ]);
    }

    public function test_descan_profil_api_returns_backend_integrated_malamala_record(): void
    {
        $response = $this->getJson('/api/descan/profil/malamala');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('village.key', 'malamala')
            ->assertJsonPath('village.title', 'Kelurahan Mala-Mala')
            ->assertJsonPath('village.stats.penduduk', 1272)
            ->assertJsonPath('village.stats.ikm', 2)
            ->assertJsonCount(3, 'village.summary_columns')
            ->assertJsonCount(4, 'village.featured_places')
            ->assertJsonCount(2, 'village.explore_showcase.previews');
    }

    public function test_descan_profil_api_returns_not_found_for_unknown_village(): void
    {
        $response = $this->getJson('/api/descan/profil/tidakada');

        $response->assertNotFound()
            ->assertJsonPath('success', false);
    }

    public function test_descan_menu_tentang_view_renders_editorial_profil_desa(): void
    {
        $response = $this->get('/descan/menu?desa=malamala&menu=tentang');

        $response->assertOk()
            ->assertSee('id="unifiedDescanHeader"', false)
            ->assertSee('/images/logo-descan.png', false)
            ->assertSee('/images/logo_bps.png', false)
            ->assertSee('id="view-dashboard"', false)
            ->assertSee('id="profilSectionHero"', false)
            ->assertSee('id="profilHeroDesaTitle"', false)
            ->assertDontSee('id="profilSectionPotensi"', false)
            ->assertDontSee('Destinasi &amp; Keunggulan Desa', false)
            ->assertDontSee('id="profilSectionStatistik"', false)
            ->assertDontSee('id="profilGenderAgeDonutCanvas"', false)
            ->assertDontSee('id="profilJobEduBarCanvas"', false)
            ->assertSee('id="profilSectionFooter"', false)
            ->assertSee('id="profilOfficeMapSection"', false)
            ->assertSee('id="profilOfficeLeafletMap"', false)
            ->assertSee('loadDescanProfilFromBackend', false)
            ->assertSee('/api/descan/profil/', false)
            ->assertSee('id="view-galeri"', false)
            ->assertSee('id="galeriFeaturedHeadline"', false)
            ->assertSee('id="galeriLatestNewsSidebar"', false)
            ->assertSee('id="galeriNewsModal"', false)
            ->assertSee('openGaleriNewsDetail', false)
            ->assertSee('data-header-menu="galeri"', false)
            ->assertSee('>Berita<', false)
            ->assertSee('data-header-menu="output"', false)
            ->assertSee('id="produkHeaderDropdown"', false)
            ->assertSee('function switchDashTab(', false)
            ->assertSee("document.getElementById('view-' + menuKey)", false)
            ->assertSee('Produk', false)
            ->assertSee('Publikasi', false)
            ->assertSee('Tabel', false)
            ->assertSee('Infografis', false)
            ->assertDontSee('id="pubProdukFilterGroup-publikasi"', false)
            ->assertSee('id="pubPublikasiSearchInput"', false)
            ->assertSee('id="pubPublikasiCatFilter"', false)
            ->assertSee('id="pubPublikasiYearFilter"', false)
            ->assertSee('id="pubPublikasiViewToggleBtn"', false)
            ->assertSee('id="pubPublikasiCountText"', false)
            ->assertSee('id="publicProdukPublikasiList"', false)
            ->assertDontSee('id="pubProdukFilterGroup-infografis"', false)
            ->assertSee('id="pubDusunTableSelect"', false)
            ->assertSee('id="pubDusunTableHeading"', false)
            ->assertSee('Unduh Tabel', false)
            ->assertDontSee('id="discoverVillageSelect"', false)
            ->assertDontSee('title="Buka Sidebar Menu Lengkap"', false)
            ->assertDontSee('id="profilHeroDescText"', false)
            ->assertDontSee('Data Tabel PODES Desa', false)
            ->assertSee('id="view-output"', false)
            ->assertSee('id="outputSectionFooter"', false)
            ->assertSee('id="view-video"', false)
            ->assertSee('id="videoSectionFooter"', false)
            ->assertDontSee('Jelajahi Profil', false)
            ->assertDontSee('<span>Lihat Data</span>', false)
            ->assertDontSee('4 Agen Statistik • Modul Lengkap', false)
            ->assertDontSee('id="profilHeroPortalLabel"', false)
            ->assertDontSee('id="profilQuickHighlightsStrip"', false)
            ->assertDontSee('Kontak Kantor Desa', false)
            ->assertDontSee('Tautan &amp; Media Sosial', false)
            ->assertDontSee('Tambah Liputan Kegiatan', false)
            ->assertDontSee('id="headerVillageShortBadge"', false)
            ->assertDontSee('id="dashboardAnalitikDetailWrap"', false)
            ->assertDontSee('Ruang Kerja Aktif • Hijau Pegunungan');
    }
}
