<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/login');
    }

    public function test_authenticated_admin_can_access_admin_dashboard(): void
    {
        $admin = User::create([
            'name' => 'Administrator Desa Cantik',
            'email' => 'admin@bps.go.id',
            'password' => Hash::make('bps7408'),
        ]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Portal Eksekutif Admin');
        $response->assertSee('Desa Cantik');
        $response->assertSee('Ringkasan Eksekutif');
        $response->assertSee('Master Data Desa');
        $response->assertSee('Administrator Desa Cantik');
    }

    public function test_admin_can_create_new_user(): void
    {
        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@bps.go.id',
            'password' => Hash::make('bps7408'),
        ]);

        $response = $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Operator Baru',
            'email' => 'operator@bps.go.id',
            'password' => 'operator123',
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('users', [
            'name' => 'Operator Baru',
            'email' => 'operator@bps.go.id',
        ]);
    }

    public function test_guest_cannot_set_podes_period(): void
    {
        $response = $this->postJson('/admin/podes/set-periode', [
            'period' => 'PODES 2026-2027',
        ]);

        $response->assertStatus(401);
    }

    public function test_admin_can_set_podes_period(): void
    {
        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@bps.go.id',
            'password' => Hash::make('bps7408'),
        ]);

        $response = $this->actingAs($admin)->postJson('/admin/podes/set-periode', [
            'period' => 'PODES 2026-2027',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'active_period' => 'PODES 2026-2027',
        ]);

        $dashboardResponse = $this->actingAs($admin)->get('/admin');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('PODES 2026-2027');
    }

    public function test_admin_dashboard_does_not_display_status_kemandirian_capsule(): void
    {
        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@bps.go.id',
            'password' => Hash::make('bps7408'),
        ]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertDontSee('btnDesaStatusMandiri');
        $response->assertDontSee('btnDesaStatusMaju');
        $response->assertDontSee('btnDesaStatusBerkembang');
        $response->assertSee('Master Data Potensi Desa');
    }

    public function test_admin_dashboard_displays_education_and_health_kpi_cards(): void
    {
        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@bps.go.id',
            'password' => Hash::make('bps7408'),
        ]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Sarana Pendidikan');
        $response->assertSee('Fasilitas Kesehatan');
        $response->assertSee('overviewTotalSekolahKpi');
        $response->assertSee('overviewTotalFaskesKpi');
    }

    public function test_madani_portal_logo_links_to_madani_login(): void
    {
        $response = $this->get('/portal');
        $response->assertStatus(200);
        $response->assertSee('DESA MADANI', false);
        $response->assertSee(url('/login'), false);
    }

    public function test_madani_login_page_renders_cleanly(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('DESA MADANI', false);
        $response->assertSee('Login Administrator', false);
    }

    public function test_descan_page_logo_links_to_descan_login(): void
    {
        $response = $this->get('/descan');
        $response->assertStatus(200);
        $response->assertSee('href="/descan/login"', false);
    }

    public function test_descan_login_page_renders_cleanly(): void
    {
        $response = $this->get('/descan/login');
        $response->assertStatus(200);
        $response->assertSee('DESCAN', false);
        $response->assertSee('Login Akun Resmi Desa', false);
    }

    public function test_descan_village_card_opens_village_menu_directly(): void
    {
        $response = $this->get('/descan');
        $response->assertStatus(200);
        $response->assertSee('/descan/menu?desa=kamisi', false);
    }

    public function test_operator_desa_logs_in_and_sees_scoped_dashboard(): void
    {
        $operator = User::create([
            'name' => 'Operator Desa Kamisi',
            'email' => 'operator.kamisi@kolut.go.id',
            'password' => Hash::make('bps7408'),
            'role' => 'operator_desa',
            'kecamatan' => 'KODEOHA',
            'desa' => 'KAMISI',
        ]);

        $loginResponse = $this->post('/login', [
            'login' => 'operator.kamisi@kolut.go.id',
            'password' => 'bps7408',
        ]);
        $loginResponse->assertRedirect(url('/descan/admin?desa=kamisi&tab=profile'));

        $dashboardResponse = $this->actingAs($operator)->get('/admin');
        $dashboardResponse->assertRedirect('/descan/admin?desa=kamisi&tab=profile');

        $operatorView = $this->actingAs($operator)->get('/descan/admin?desa=kamisi&tab=profile');
        $operatorView->assertStatus(200);
        $operatorView->assertSee('window.LOCKED_ADMIN_DESA = "kamisi"', false);
    }

    public function test_admin_dashboard_includes_video_microlearning_tab(): void
    {
        $admin = User::create([
            'name' => 'Admin BPS Kolaka Utara',
            'email' => 'admin.kolut@bps.go.id',
            'password' => Hash::make('bps7408'),
        ]);

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertStatus(200);
        $response->assertDontSee('id="tabBtnUsers"', false);
        $response->assertDontSee('id="tabBtnVideo"', false);
        $response->assertDontSee('Pengguna & Otoritas', false);
        $response->assertDontSee('Kapasitas &amp; Edukasi', false);
        $response->assertDontSee('Portal Publik WebGIS', false);
        $response->assertDontSee('Portal Desa Cantik', false);
        $response->assertSee('tabContentVideo', false);
        $response->assertSee('adminMainVideoIframe', false);
        $response->assertSee('adminVideoPlaylistList', false);
    }

    public function test_desacan_menu_renders_cleanly_for_village(): void
    {
        $response = $this->get('/descan/menu?desa=kamisi');
        $response->assertStatus(200);
        $response->assertSee('DESA KAMISI', false);
    }

    public function test_portal_desa_cantik_redirects_to_descan_portal(): void
    {
        $response = $this->get('/portal/desa-cantik');
        $response->assertRedirect('/descan');

        $descanRes = $this->get('/descan');
        $descanRes->assertStatus(200);
        $descanRes->assertSee('Desa Kamisi', false);
    }

    public function test_descan_master_admin_page_renders_cleanly(): void
    {
        $response = $this->get('/descan/admin');
        $response->assertStatus(200);
        $response->assertSee('Master Admin Desa Cantik', false);
        $response->assertSee('Badan Pusat Statistik Kabupaten Kolaka Utara', false);
        $response->assertSee('Desa Kamisi', false);
        $response->assertSee('Desa Koroha', false);
        $response->assertSee('Daftar 24 Agen Statistik Resmi', false);
        $response->assertSee('Pusat Video Microlearning Pembinaan Statistik Sektoral', false);
    }

    public function test_descan_master_admin_aliases_work(): void
    {
        $res1 = $this->get('/desacan/admin');
        $res1->assertStatus(200);

        $res2 = $this->get('/descan/master');
        $res2->assertStatus(200);
    }

    public function test_login_from_descan_redirects_to_descan_admin(): void
    {
        User::create([
            'name' => 'Administrator BPS',
            'email' => 'admin@bps.go.id',
            'password' => Hash::make('bps7408'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'login' => 'admin@bps.go.id',
            'password' => 'bps7408',
            'source' => 'descan',
            'redirect_to' => '/descan/admin',
        ]);

        $response->assertRedirect(url('/descan/admin'));
    }

    public function test_login_from_descan_json_returns_descan_admin_redirect(): void
    {
        User::create([
            'name' => 'Administrator BPS',
            'email' => 'admin@bps.go.id',
            'password' => Hash::make('bps7408'),
            'role' => 'admin',
        ]);

        $response = $this->postJson('/login', [
            'login' => 'admin@bps.go.id',
            'password' => 'bps7408',
            'source' => 'descan',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'redirect' => url('/descan/admin'),
        ]);
    }

    public function test_login_from_madani_redirects_to_madani_admin(): void
    {
        User::create([
            'name' => 'Administrator BPS',
            'email' => 'admin@bps.go.id',
            'password' => Hash::make('bps7408'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'login' => 'admin@bps.go.id',
            'password' => 'bps7408',
        ]);

        $response->assertRedirect(url('/admin'));
    }

    public function test_operator_desa_login_from_descan_redirects_to_village_menu(): void
    {
        User::create([
            'name' => 'Operator Desa Kamisi',
            'email' => 'desa.kamisi.kodeoha@kolut.go.id',
            'password' => Hash::make('bps7408'),
            'role' => 'operator_desa',
            'kecamatan' => 'KODEOHA',
            'desa' => 'KAMISI',
        ]);

        $response = $this->postJson('/login', [
            'login' => 'desa.kamisi.kodeoha@kolut.go.id',
            'password' => 'bps7408',
            'source' => 'descan',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'redirect' => url('/descan/admin?desa=kamisi&tab=profile'),
            'user' => [
                'role' => 'operator_desa',
                'desa' => 'KAMISI',
            ],
        ]);
    }
}

