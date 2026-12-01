<?php

namespace Tests\Feature;

use App\Models\DesaCantikMonografi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDescanMonografiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_save_or_access_descan_api(): void
    {
        $response = $this->getJson('/admin/descan/data?slug=lapolu');
        $response->assertStatus(401);

        $postResponse = $this->postJson('/admin/descan/save', [
            'slug' => 'lapolu',
            'data' => ['nama_desa' => 'Desa Lapolu']
        ]);
        $postResponse->assertStatus(401);
    }

    public function test_authenticated_admin_can_save_and_retrieve_descan_monografi(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
        ]);

        $payload = [
            'nama_desa' => 'Desa Lapolu Baru',
            'kecamatan' => 'Tiwu',
            'status_wilayah' => 'Desa',
            'penduduk' => [
                'total' => 1250,
                'laki_laki' => 650,
                'perempuan' => 600,
                'sex_ratio' => '108.33',
                'kepadatan' => '82.5',
            ],
            'ekonomi' => [
                'imk' => 80,
                'subsektor' => 'Tanaman Perkebunan',
                'komoditas' => 'Cengkeh & Kakao',
                'minimarket' => 1,
                'akses_kur' => 'Ada',
            ],
            'lingkungan' => [
                'pln' => 350,
                'non_pln' => 0,
                'penerangan_jalan' => 'Ada, Sebagian Besar',
                'pencemaran' => 'Bebas Tercemar',
                'bentang_alam' => 'Daratan',
            ],
            'pemerintahan' => [
                'aparat' => 10,
                'bumdes' => '1 Unit',
                'siskeudes' => 'Aktif',
                'sid' => 'Aktif',
                'perdes' => 'Ada',
            ],
            'faskes_count' => 3,
            'sekolah_count' => 2,
            'pimpinan' => [
                'kades' => 'Kepala Desa Lapolu Baru',
                'sekdes' => 'Sekdes Lapolu Baru',
            ],
        ];

        $response = $this->actingAs($admin)->postJson('/admin/descan/save', [
            'slug' => 'lapolu',
            'data' => $payload,
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
        ]);

        $this->assertDatabaseHas('desa_cantik_monografis', [
            'slug' => 'lapolu',
            'nama_desa' => 'Desa Lapolu Baru',
        ]);

        $fetchResponse = $this->actingAs($admin)->getJson('/admin/descan/data?slug=lapolu');
        $fetchResponse->assertStatus(200);
        $fetchResponse->assertJsonPath('data.penduduk.total', 1250);
    }
}

