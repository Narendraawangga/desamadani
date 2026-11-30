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
            'name' => 'Administrator Desa Madani',
            'email' => 'admin@bps.go.id',
            'password' => Hash::make('bps7408'),
        ]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Portal Eksekutif Admin');
        $response->assertSee('Desa Madani');
        $response->assertSee('Ringkasan Eksekutif');
        $response->assertSee('Master Data Desa');
        $response->assertSee('Administrator Desa Madani');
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
}

