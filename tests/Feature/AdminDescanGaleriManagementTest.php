<?php

namespace Tests\Feature;

use App\Http\Controllers\AdminController;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDescanGaleriManagementTest extends TestCase
{
    use RefreshDatabase;

    protected ?string $originalGaleriBackup = null;

    protected bool $hadOriginalGaleriFile = false;

    /** @var array<int, string> */
    protected array $createdUploadedFiles = [];

    protected function setUp(): void
    {
        parent::setUp();

        $galeriFile = database_path('data/descan_galeri.json');
        $this->hadOriginalGaleriFile = file_exists($galeriFile);
        if ($this->hadOriginalGaleriFile) {
            $contents = file_get_contents($galeriFile);
            $this->originalGaleriBackup = $contents !== false ? $contents : null;
        }
    }

    protected function tearDown(): void
    {
        foreach ($this->createdUploadedFiles as $filePath) {
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }

        $galeriFile = database_path('data/descan_galeri.json');
        if ($this->hadOriginalGaleriFile && $this->originalGaleriBackup !== null) {
            file_put_contents($galeriFile, $this->originalGaleriBackup);
        } elseif (file_exists($galeriFile)) {
            @unlink($galeriFile);
        }

        parent::tearDown();
    }

    /**
     * Create a sample administrator account for gallery tests.
     */
    protected function createAdminUser(): User
    {
        return User::create([
            'name' => 'Admin Utama',
            'email' => 'admin.galeri@desamadani.test',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
        ]);
    }

    /**
     * Create a sample operator_desa account to verify RBAC boundaries.
     */
    protected function createOperatorUser(): User
    {
        return User::create([
            'name' => 'Operator Desa Latowu',
            'email' => 'operator.latowu@desamadani.test',
            'password' => Hash::make('secret123'),
            'role' => 'operator_desa',
            'desa_binaan' => 'desa_latowu',
        ]);
    }

    /**
     * Generate a minimal valid 1x1 PNG UploadedFile without requiring GD.
     */
    protected function makeFakePngUpload(string $filename = 'dokumentasi.png'): UploadedFile
    {
        $pngBytes = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        );

        return UploadedFile::fake()->createWithContent($filename, $pngBytes !== false ? $pngBytes : '');
    }

    public function test_guest_and_operator_cannot_mutate_descan_galeri(): void
    {
        $payload = [
            'title' => 'Foto Uji Akses',
            'desc' => 'Deskripsi uji akses endpoint galeri.',
            'cat' => 'pembinaan',
            'desa' => 'Desa Latowu',
            'img' => '/images/desa1.jpg',
        ];

        $this->postJson('/admin/descan-galeri/save', $payload)->assertStatus(401);
        $this->deleteJson('/admin/descan-galeri/gal-1')->assertStatus(401);
        $this->postJson('/admin/descan-galeri/reset')->assertStatus(401);

        $operator = $this->createOperatorUser();

        $this->actingAs($operator)
            ->postJson('/admin/descan-galeri/save', $payload)
            ->assertStatus(403)
            ->assertJsonPath('success', false);

        $this->actingAs($operator)
            ->deleteJson('/admin/descan-galeri/gal-1')
            ->assertStatus(403)
            ->assertJsonPath('success', false);

        $this->actingAs($operator)
            ->postJson('/admin/descan-galeri/reset')
            ->assertStatus(403)
            ->assertJsonPath('success', false);
    }

    public function test_admin_dashboard_renders_descan_galeri_management_workspace(): void
    {
        $galeriFile = database_path('data/descan_galeri.json');
        if (file_exists($galeriFile)) {
            @unlink($galeriFile);
        }

        $admin = $this->createAdminUser();
        $operator = $this->createOperatorUser();

        $adminResponse = $this->actingAs($admin)->get('/admin');
        $adminResponse->assertStatus(200);
        $adminResponse->assertSee('tabBtnGaleri', false);
        $adminResponse->assertSee('tabContentGaleri', false);
        $adminResponse->assertSee('formGaleriEditor', false);
        $adminResponse->assertSee('DESCAN_GALERI_ITEMS', false);
        $adminResponse->assertSee('Pelatihan Literasi Statistik Aparatur', false);

        $operatorResponse = $this->actingAs($operator)->get('/admin');
        $operatorResponse->assertStatus(200);
        $operatorResponse->assertDontSee('tabBtnGaleri', false);
        $operatorResponse->assertDontSee('tabContentGaleri', false);
    }

    public function test_public_galeri_api_and_descan_page_serve_gallery_and_conditional_admin_shortcut(): void
    {
        $galeriFile = database_path('data/descan_galeri.json');
        if (file_exists($galeriFile)) {
            @unlink($galeriFile);
        }

        $expectedCount = count(AdminController::getDescanGalleryDefaults());

        $apiResponse = $this->getJson('/api/descan/galeri');
        $apiResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('total', $expectedCount)
            ->assertJsonStructure([
                'success',
                'total',
                'categories' => ['pembinaan', 'potensi', 'bahari', 'pelayanan'],
                'items' => [
                    '*' => ['id', 'cat', 'desa', 'title', 'desc', 'img', 'badge'],
                ],
            ]);

        $guestDescan = $this->get('/descan');
        $guestDescan->assertStatus(200);
        $guestDescan->assertSee('descanGaleriModal', false);
        $guestDescan->assertSee('descanGaleriDatabase', false);
        $guestDescan->assertDontSee('Kelola Galeri (Admin)', false);
        $guestDescan->assertDontSee('/admin?tab=galeri', false);

        $operator = $this->createOperatorUser();
        $operatorDescan = $this->actingAs($operator)->get('/descan');
        $operatorDescan->assertStatus(200);
        $operatorDescan->assertDontSee('Kelola Galeri (Admin)', false);

        $admin = $this->createAdminUser();
        $adminDescan = $this->actingAs($admin)->get('/descan');
        $adminDescan->assertStatus(200);
        $adminDescan->assertSee('Kelola Galeri (Admin)', false);
        $adminDescan->assertSee('/admin?tab=galeri', false);
    }

    public function test_admin_can_create_gallery_item_with_uploaded_image_and_syncs_to_public_descan(): void
    {
        $galeriFile = database_path('data/descan_galeri.json');
        if (file_exists($galeriFile)) {
            @unlink($galeriFile);
        }

        $admin = $this->createAdminUser();
        $defaultCount = count(AdminController::getDescanGalleryDefaults());

        $response = $this->actingAs($admin)->post('/admin/descan-galeri/save', [
            'title' => 'Workshop Verifikasi Monografi Latowu',
            'desc' => 'Pelatihan pemutakhiran data profil desa bersama agen statistik.',
            'cat' => 'pembinaan',
            'desa' => 'Desa Latowu',
            'badge' => 'Workshop Desa',
            'img_file' => $this->makeFakePngUpload('workshop-latowu.png'),
        ], [
            'Accept' => 'application/json',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('mode', 'create')
            ->assertJsonPath('total', $defaultCount + 1)
            ->assertJsonPath('item.title', 'Workshop Verifikasi Monografi Latowu')
            ->assertJsonPath('item.desa', 'Desa Latowu')
            ->assertJsonPath('item.cat', 'pembinaan')
            ->assertJsonPath('item.badge', 'Workshop Desa');

        $uploadedImgUrl = (string) $response->json('item.img');
        $this->assertStringStartsWith('/images/descan/galeri/', $uploadedImgUrl);

        $uploadedFilePath = public_path(ltrim($uploadedImgUrl, '/'));
        $this->createdUploadedFiles[] = $uploadedFilePath;
        $this->assertFileExists($uploadedFilePath);

        $this->getJson('/api/descan/galeri')
            ->assertStatus(200)
            ->assertJsonPath('total', $defaultCount + 1)
            ->assertJsonPath('items.0.title', 'Workshop Verifikasi Monografi Latowu')
            ->assertJsonPath('items.0.img', $uploadedImgUrl);

        $descanHtml = $this->get('/descan');
        $descanHtml->assertStatus(200);
        $descanHtml->assertSee('Workshop Verifikasi Monografi Latowu', false);
    }

    public function test_admin_can_edit_and_delete_and_reset_gallery_items(): void
    {
        $galeriFile = database_path('data/descan_galeri.json');
        if (file_exists($galeriFile)) {
            @unlink($galeriFile);
        }

        $admin = $this->createAdminUser();
        $defaults = AdminController::getDescanGalleryDefaults();
        $defaultCount = count($defaults);

        $editResponse = $this->actingAs($admin)->postJson('/admin/descan-galeri/save', [
            'id' => 'gal-1',
            'title' => 'Monitoring Kakao Desa Lawolatu Terkini',
            'desc' => 'Pembaruan data komoditas kakao unggulan dan pendampingan lapang.',
            'cat' => 'potensi',
            'desa' => 'Desa Lawolatu',
            'badge' => '',
            'img' => '',
        ]);

        $editResponse->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('mode', 'edit')
            ->assertJsonPath('total', $defaultCount)
            ->assertJsonPath('item.id', 'gal-1')
            ->assertJsonPath('item.title', 'Monitoring Kakao Desa Lawolatu Terkini')
            ->assertJsonPath('item.cat', 'potensi')
            ->assertJsonPath('item.badge', 'Potensi & Kakao')
            ->assertJsonPath('item.img', $defaults[0]['img']);

        $this->getJson('/api/descan/galeri')
            ->assertStatus(200)
            ->assertJsonPath('items.0.title', 'Monitoring Kakao Desa Lawolatu Terkini');

        $this->actingAs($admin)
            ->deleteJson('/admin/descan-galeri/gal-1')
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('deleted_id', 'gal-1')
            ->assertJsonPath('total', $defaultCount - 1);

        $this->actingAs($admin)
            ->deleteJson('/admin/descan-galeri/gal-tidak-ada')
            ->assertStatus(404)
            ->assertJsonPath('success', false);

        $this->actingAs($admin)
            ->postJson('/admin/descan-galeri/reset')
            ->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('total', $defaultCount)
            ->assertJsonPath('items.0.id', 'gal-1');

        $this->assertFileDoesNotExist($galeriFile);
    }

    public function test_save_descan_galeri_validates_required_fields_and_image_url(): void
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)
            ->postJson('/admin/descan-galeri/save', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'desc', 'cat', 'desa']);

        $this->actingAs($admin)
            ->postJson('/admin/descan-galeri/save', [
                'title' => 'Tanpa Foto',
                'desc' => 'Item tanpa URL atau file.',
                'cat' => 'pelayanan',
                'desa' => 'Desa Kalu-Kaluku',
            ])
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        $this->actingAs($admin)
            ->postJson('/admin/descan-galeri/save', [
                'title' => 'URL Tidak Valid',
                'desc' => 'Menguji penolakan protokol berbahaya.',
                'cat' => 'pelayanan',
                'desa' => 'Desa Kalu-Kaluku',
                'img' => 'javascript:alert(1)',
            ])
            ->assertStatus(422)
            ->assertJsonPath('success', false);

        $this->actingAs($admin)
            ->postJson('/admin/descan-galeri/save', [
                'id' => 'id-tidak-ditemukan',
                'title' => 'Edit Hilang',
                'desc' => 'ID tidak ditemukan pada dataset galeri.',
                'cat' => 'bahari',
                'desa' => 'Desa Lametuna',
                'img' => '/images/desa2.jpg',
            ])
            ->assertStatus(404)
            ->assertJsonPath('success', false);
    }
}
