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
            ->assertSee('id="view-dashboard"', false)
            ->assertSee('id="profilSectionHero"', false)
            ->assertSee('id="profilHeroDesaTitle"', false)
            ->assertSee('id="profilSectionPotensi"', false)
            ->assertSee('Destinasi &amp; Keunggulan Desa', false)
            ->assertSee('id="profilSectionStatistik"', false)
            ->assertSee('id="profilGenderAgeDonutCanvas"', false)
            ->assertSee('id="profilJobEduBarCanvas"', false)
            ->assertSee('id="profilSectionFooter"', false)
            ->assertSee('loadDescanProfilFromBackend', false)
            ->assertSee('/api/descan/profil/', false)
            ->assertSee('id="view-galeri"', false)
            ->assertSee('id="galeriFeaturedHeadline"', false)
            ->assertSee('id="galeriLatestNewsSidebar"', false)
            ->assertSee('id="galeriNewsModal"', false)
            ->assertSee('openGaleriNewsDetail', false)
            ->assertSee('data-header-menu="output"', false)
            ->assertSee('Output', false)
            ->assertSee('id="view-output"', false)
            ->assertSee('id="outputSectionFooter"', false)
            ->assertSee('id="view-video"', false)
            ->assertSee('id="videoSectionFooter"', false)
            ->assertDontSee('Tambah Liputan Kegiatan', false)
            ->assertDontSee('id="headerVillageShortBadge"', false)
            ->assertDontSee('id="dashboardAnalitikDetailWrap"', false)
            ->assertDontSee('Ruang Kerja Aktif • Hijau Pegunungan');
    }
}
