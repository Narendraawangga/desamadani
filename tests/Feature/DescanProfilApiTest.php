<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DescanProfilApiTest extends TestCase
{
    use RefreshDatabase;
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

    public function test_per_village_profile_leaders_and_map_coordinates_are_isolated(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $master = \App\Models\User::where('email', 'admin.bps@descan.bps.go.id')->firstOrFail();

        $this->actingAs($master)->postJson('/api/descan/content/save', [
            'desa_key' => 'kamisi',
            'section' => 'profile',
            'payload' => [
                'bupati_name' => 'Drs. H. Nur Rahman Umar, M.H',
                'wabup_name' => 'H. Jumarding, S.E',
                'kades_name' => 'M. Habil Az-zikri. S',
                'office_lat' => -3.4151,
                'office_lng' => 120.9982,
            ],
        ])->assertOk()->assertJsonPath('success', true);

        $this->getJson('/api/descan/profil/kamisi')
            ->assertOk()
            ->assertJsonPath('village.bupati_name', 'Drs. H. Nur Rahman Umar, M.H')
            ->assertJsonPath('village.kades_name', 'M. Habil Az-zikri. S')
            ->assertJsonPath('village.office_lat', -3.4151)
            ->assertJsonPath('village.office_lng', 120.9982);

        $this->getJson('/api/descan/profil/koroha')
            ->assertOk()
            ->assertJsonPath('village.kades_name', '');

        $this->get('/descan/menu?desa=kamisi&menu=tentang')
            ->assertOk()
            ->assertSee('DESA KAMISI', false);

        $this->get('/descan/menu?desa=koroha&menu=tentang')
            ->assertOk()
            ->assertSee('DESA KOROHA', false);
    }

    public function test_section_visibility_toggles_are_persisted_and_returned_per_village(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $lapoluAdmin = \App\Models\User::where('email', 'admin.lapolu@descan.bps.go.id')->firstOrFail();

        $this->actingAs($lapoluAdmin)
            ->get('/descan/admin?desa=lapolu&tab=profile')
            ->assertOk()
            ->assertDontSee('id="admProfShowHero"', false)
            ->assertDontSee('id="admProfShowAbout"', false)
            ->assertDontSee('id="admProfShowMap"', false)
            ->assertDontSee('id="admProfShowVideo"', false);

        $this->actingAs($lapoluAdmin)->postJson('/api/descan/content/save', [
            'desa_key' => 'lapolu',
            'section' => 'profile',
            'payload' => [
                'section_visibility' => [
                    'hero' => true,
                    'about' => false,
                    'map' => false,
                    'video' => false,
                    'footer' => true,
                ],
            ],
        ])->assertOk()->assertJsonPath('success', true);

        $this->getJson('/api/descan/profil/lapolu')
            ->assertOk()
            ->assertJsonPath('village.section_visibility.hero', true)
            ->assertJsonPath('village.section_visibility.about', false)
            ->assertJsonPath('village.section_visibility.map', false)
            ->assertJsonPath('village.section_visibility.video', false)
            ->assertJsonPath('village.section_visibility.footer', true);
    }
}
