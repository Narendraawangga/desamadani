<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleAccessControlTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_main_admin_bps_admin_and_six_village_operators(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', [
            'email' => 'admin@desamadani.go.id',
            'role' => 'admin',
        ]);
        $this->assertDatabaseHas('users', [
            'email' => 'admin.bps@descan.bps.go.id',
            'role' => 'admin_bps',
        ]);

        $this->assertSame(6, User::where('role', 'operator_desa')->count());
        foreach (['KAMISI', 'KOROHA', 'MALA-MALA', 'LAPOLU', 'TANGGEAWO', 'MATTIRO BULU'] as $desa) {
            $this->assertDatabaseHas('users', [
                'role' => 'operator_desa',
                'desa' => $desa,
            ]);
        }
    }

    public function test_main_admin_redirects_to_admin_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->postJson('/login', [
            'login' => 'admin@desamadani.go.id',
            'password' => 'bps7408',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.role', 'admin')
            ->assertJsonPath('redirect', url('/admin'));

        $this->get('/admin')->assertOk();
    }

    public function test_admin_bps_redirects_to_descan_bps_and_not_main_admin(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->postJson('/login', [
            'login' => 'admin.bps@descan.bps.go.id',
            'password' => 'BpsKolut2026!',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.role', 'admin_bps')
            ->assertJsonPath('redirect', url('/descan/bps'));

        $this->get('/admin')->assertRedirect('/descan/bps');
        $this->get('/descan/bps')->assertOk();
    }

    public function test_village_operator_can_only_access_their_own_village(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->postJson('/login', [
            'login' => 'admin.kamisi@descan.bps.go.id',
            'password' => 'Kamisi2026!',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.role', 'operator_desa')
            ->assertJsonPath('user.desa_slug', 'kamisi')
            ->assertJsonPath('redirect', url('/descan/admin?desa=kamisi&tab=profile'));

        $this->get('/admin')->assertRedirect('/descan/admin?desa=kamisi&tab=profile');
        $this->get('/descan/bps')->assertRedirect('/descan/operator?desa=kamisi');
        $this->get('/descan/admin?desa=lapolu')->assertRedirect('/descan/admin?desa=kamisi&tab=profile');
        $this->get('/descan/admin?desa=kamisi&tab=profile')->assertOk()
            ->assertSee('window.LOCKED_ADMIN_DESA = "kamisi"', false)
            ->assertSee('1. Profile Desa', false)
            ->assertSee('Desa Kamisi', false)
            ->assertSee('Ganti dari Galeri', false)
            ->assertSee('uploadDescanAdminImage', false)
            ->assertDontSee('MASTER ADMIN BPS', false)
            ->assertDontSee('Portal Desa Madani (133 Desa)', false);
        $this->get('/descan/menu?desa=lapolu')->assertRedirect('/descan/operator?desa=kamisi');
        $this->get('/descan/operator?desa=kamisi')->assertOk()
            ->assertSee('window.LOCKED_DESCAN_VILLAGE = "kamisi"', false);

        // Operator Desa Kamisi cannot edit Desa Lapolu public content
        $this->postJson('/api/descan/content/save', [
            'desa_key' => 'lapolu',
            'section' => 'profile',
            'payload' => ['title' => 'Attempted Hack'],
        ])->assertForbidden();
    }

    public function test_descan_admin_page_contains_six_menus_and_output_submenus(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->postJson('/login', [
            'login' => 'admin.bps@descan.bps.go.id',
            'password' => 'BpsKolut2026!',
        ])->assertOk();

        $this->get('/descan/admin')->assertOk()
            ->assertSee('1. Profile Desa', false)
            ->assertSee('2. Galeri Kegiatan', false)
            ->assertSee('3. Mikrolearning', false)
            ->assertSee('4. Pretest &amp; Post-test', false)
            ->assertSee('5. Buku Pedoman', false)
            ->assertSee('6. Output Desa', false)
            ->assertSee('1. Profil Desa', false)
            ->assertSee('2. Monografi Desa', false)
            ->assertSee('3. Tabel Statistik Sektoral', false)
            ->assertSee('4. Publikasi Statistik Makro', false)
            ->assertSee('5. Leaflet Infografis', false)
            ->assertSee('7. Pengguna Desa', false);
    }

    public function test_master_admin_can_manage_village_users_and_operator_cannot(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Operator desa must be forbidden from managing village users
        $this->postJson('/login', [
            'login' => 'admin.kamisi@descan.bps.go.id',
            'password' => 'Kamisi2026!',
        ])->assertOk();

        $this->getJson('/api/descan/users')->assertForbidden();
        $this->postJson('/api/descan/users/save', [
            'name' => 'Unauthorized',
            'email' => 'unauth@descan.bps.go.id',
            'password' => 'Secret123',
            'kecamatan' => 'KODEOHA',
            'desa' => 'KAMISI',
        ])->assertForbidden();

        $this->post('/logout');

        // Master Admin BPS can list, create, update, and delete village operator users
        $this->postJson('/login', [
            'login' => 'admin.bps@descan.bps.go.id',
            'password' => 'BpsKolut2026!',
        ])->assertOk();

        $this->getJson('/api/descan/users')->assertOk()
            ->assertJsonPath('success', true);

        $createRes = $this->postJson('/api/descan/users/save', [
            'name' => 'Operator Cadangan Kamisi',
            'email' => 'cadangan.kamisi@descan.bps.go.id',
            'password' => 'KamisiBaru2026!',
            'kecamatan' => 'KODEOHA',
            'desa' => 'KAMISI',
            'phone' => '081234567890',
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.email', 'cadangan.kamisi@descan.bps.go.id');

        $createdId = $createRes->json('user.id');

        $this->postJson('/api/descan/users/save', [
            'id' => $createdId,
            'name' => 'Operator Cadangan Updated',
            'email' => 'cadangan.kamisi@descan.bps.go.id',
            'kecamatan' => 'KODEOHA',
            'desa' => 'KAMISI',
        ])->assertOk()
            ->assertJsonPath('user.name', 'Operator Cadangan Updated');

        $this->deleteJson("/api/descan/users/{$createdId}")
            ->assertOk()
            ->assertJsonPath('success', true);
    }
}