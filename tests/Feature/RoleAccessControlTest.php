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
            ->assertJsonPath('redirect', url('/descan/operator?desa=kamisi'));

        $this->get('/admin')->assertRedirect('/descan/operator?desa=kamisi');
        $this->get('/descan/bps')->assertRedirect('/descan/operator?desa=kamisi');
        $this->get('/descan/menu?desa=lapolu')->assertRedirect('/descan/operator?desa=kamisi');
        $this->get('/descan/operator?desa=kamisi')->assertOk()
            ->assertSee('window.LOCKED_DESCAN_VILLAGE = "kamisi"', false);
    }
}