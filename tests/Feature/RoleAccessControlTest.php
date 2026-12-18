<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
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
            ->assertSee('<div class="leading-tight">Profile Desa</div>', false)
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
            ->assertDontSee('Pembina 6 Desa Binaan', false)
            ->assertDontSee('Editor &amp; Modul DESCAN (4 Menu)', false)
            ->assertDontSee('— MASTER ADMIN BPS', false)
            ->assertDontSee('<span>Portal DESCAN</span>', false)
            ->assertDontSee('Lihat Web Publik Desa', false)
            ->assertDontSee('Portal Desa Madani (133 Desa)', false)
            ->assertSee('<div class="leading-tight">Profile Desa</div>', false)
            ->assertSee('<div class="leading-tight">Galeri</div>', false)
            ->assertSee('<div class="leading-tight">Microlearning</div>', false)
            ->assertDontSee('>3 Tahap<', false)
            ->assertDontSee('>5 Sub<', false)
            ->assertDontSee('id="descanUsersCountBadge"', false)
            ->assertDontSee('id="masterTabBtn-pretest"', false)
            ->assertDontSee('id="masterTabBtn-buku"', false)
            ->assertSee('<div class="leading-tight">Produk</div>', false)
            ->assertSee('1. Publikasi', false)
            ->assertSee('2. Tabel (Data Per Dusun)', false)
            ->assertSee('Unggah Template', false)
            ->assertSee('Download Template (.xlsx)', false)
            ->assertSee('Baca File Excel (.xlsx / .csv)', false)
            ->assertDontSee('Lampiran File Tabel Tambahan', false)
            ->assertSee('3. Infografis', false)
            ->assertSee('<div class="leading-tight">Pengguna Desa</div>', false);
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

    public function test_unified_mikrolearning_role_separation_and_sequential_flow(): void
    {
        $this->seed(DatabaseSeeder::class);

        $contentPath = database_path('data/descan_public_content.json');
        $hadOriginal = file_exists($contentPath);
        $origContent = $hadOriginal ? file_get_contents($contentPath) : null;
        $uploadedPublicUrl = null;

        try {
            // 1. Master Admin BPS logs in, uploads a material PDF (stored in SQL descan_guidebooks),
            //    and configures Pretest MCQ, Video, and Material (stored in SQL descan_public_contents)
            $this->postJson('/login', [
                'login' => 'admin.bps@descan.bps.go.id',
                'password' => 'BpsKolut2026!',
            ])->assertOk();

            $this->get('/descan/admin')->assertOk()
                ->assertDontSee('Master Admin BPS Builder', false)
                ->assertSee('btnSaveUnifiedMikrolearning', false)
                ->assertSee('btnAddPretestQuestion', false);

            $pdfFile = UploadedFile::fake()->create('modul_statistik_sdi.pdf', 32, 'application/pdf');
            $uploadMatRes = $this->post('/api/descan/learning/upload-material', [
                'material_file' => $pdfFile,
                'title' => 'Modul PDF Tata Kelola Data',
            ], ['Accept' => 'application/json']);

            $uploadMatRes->assertOk()
                ->assertJsonPath('success', true)
                ->assertJsonPath('original_name', 'modul_statistik_sdi.pdf');
            $uploadedPublicUrl = $uploadMatRes->json('url');

            $this->assertDatabaseHas('descan_guidebooks', [
                'judul' => 'Modul PDF Tata Kelola Data',
                'kategori' => 'Materi Mikrolearning',
                'file_name' => 'modul_statistik_sdi.pdf',
                'file_path' => $uploadedPublicUrl,
            ]);

            $saveRes = $this->postJson('/api/descan/content/save', [
                'desa_key' => 'kamisi',
                'section' => 'mikrolearning_module',
                'payload' => [
                    'pretest_title' => 'Pretest Khusus Agen Statistik Kamisi',
                    'passing_grade' => 75,
                    'pretest_desc' => 'Kerjakan pretest pilihan ganda dulu.',
                    'pretest_questions' => [
                        [
                            'id' => 'custom_q1',
                            'question' => 'Kepanjangan dari SDI dalam Desa Cantik adalah?',
                            'options' => [
                                'A' => 'Sistem Data Internal',
                                'B' => 'Satu Data Indonesia',
                                'C' => 'Statistik Desa Integrasi',
                                'D' => 'Survei Data Induk',
                            ],
                            'correct' => 'B',
                            'explanation' => 'SDI adalah Satu Data Indonesia.',
                        ],
                        [
                            'id' => 'custom_q2',
                            'question' => 'Format file template PODES resmi yang didukung unggahan admin adalah?',
                            'options' => [
                                'A' => 'XLSX Excel',
                                'B' => 'MP3 Audio',
                                'C' => 'BMP Gambar',
                                'D' => 'ZIP Kosong',
                            ],
                            'correct' => 'A',
                            'explanation' => 'Format resmi yang dibaca sistem adalah XLSX.',
                        ],
                    ],
                    'videos' => [
                        [
                            'title' => 'Video 1: Pengantar SDI Desa',
                            'url' => 'https://www.youtube.com/embed/RXV4X0cOIA0',
                            'duration' => '5 Menit',
                            'summary' => 'Penjelasan konsep SDI.',
                        ],
                    ],
                    'materials' => [
                        [
                            'title' => 'Modul PDF Tata Kelola Data',
                            'category' => 'Buku Pedoman',
                            'summary' => 'Ringkasan modul bacaan.',
                            'content' => 'Langkah 1 verifikasi kode wilayah desa.',
                            'file_url' => '/descan/menu?menu=buku',
                        ],
                    ],
                ],
            ]);

            $saveRes->assertOk()
                ->assertJsonPath('success', true)
                ->assertJsonPath('global.mikrolearning_module.pretest_title', 'Pretest Khusus Agen Statistik Kamisi');

            $this->assertDatabaseHas('descan_public_contents', [
                'scope_type' => 'global',
                'scope_key' => 'global',
                'section' => 'mikrolearning_module',
            ]);

            $this->post('/logout');

            // 2. Admin Desa Kamisi logs in -> cannot edit module, must follow Pretest -> Video -> Materi order
            $this->postJson('/login', [
                'login' => 'admin.kamisi@descan.bps.go.id',
                'password' => 'Kamisi2026!',
            ])->assertOk();

            $this->get('/descan/admin?desa=kamisi&tab=mikrolearning')->assertOk()
                ->assertSee('3. Microlearning Desa Cantik', false)
                ->assertSee('desaStepTab-pretest', false)
                ->assertSee('desaStepTab-video', false)
                ->assertSee('desaStepTab-materi', false)
                ->assertDontSee('Master Admin BPS Builder', false);

            $this->postJson('/api/descan/content/save', [
                'desa_key' => 'kamisi',
                'section' => 'mikrolearning_module',
                'payload' => ['pretest_title' => 'Hack'],
            ])->assertForbidden();

            $operatorContent = $this->getJson('/api/descan/content/kamisi')->assertOk();
            $this->assertArrayNotHasKey('correct', $operatorContent->json('global.mikrolearning_module.pretest_questions.0'));

            // Trying to watch video or finish material before pretest must fail with 422
            $this->postJson('/api/descan/learning/submit', [
                'action' => 'video_watched',
                'desa_key' => 'kamisi',
            ])->assertStatus(422);

            // Step 1: Submit pretest answers
            $pretestSubmit = $this->postJson('/api/descan/learning/submit', [
                'action' => 'pretest',
                'desa_key' => 'kamisi',
                'answers' => [
                    'custom_q1' => 'B',
                    'custom_q2' => 'A',
                ],
            ])->assertOk()
                ->assertJsonPath('success', true)
                ->assertJsonPath('learning_progress.pretest_score', 100)
                ->assertJsonPath('learning_progress.pretest_passed', true)
                ->assertJsonPath('learning_progress.unlocked_video', true);

            // Re-submitting pretest answers must be rejected (422) and original answers/score stay locked
            $this->postJson('/api/descan/learning/submit', [
                'action' => 'pretest',
                'desa_key' => 'kamisi',
                'answers' => [
                    'custom_q1' => 'A',
                    'custom_q2' => 'D',
                ],
            ])->assertStatus(422)
                ->assertJsonPath('success', false)
                ->assertJsonPath('locked', true)
                ->assertJsonPath('learning_progress.pretest_score', 100);

            $this->assertDatabaseHas('descan_mikrolearning_progress', [
                'desa_key' => 'kamisi',
                'pretest_score' => 100,
            ]);

            // Step 3 cannot be completed before Step 2 (video watched)
            $this->postJson('/api/descan/learning/submit', [
                'action' => 'materi_completed',
                'desa_key' => 'kamisi',
            ])->assertStatus(422);

            // Step 2: Mark video watched -> unlocks Step 3
            $this->postJson('/api/descan/learning/submit', [
                'action' => 'video_watched',
                'desa_key' => 'kamisi',
            ])->assertOk()
                ->assertJsonPath('learning_progress.unlocked_materi', true);

            // Step 3: Mark material completed
            $this->postJson('/api/descan/learning/submit', [
                'action' => 'materi_completed',
                'desa_key' => 'kamisi',
            ])->assertOk()
                ->assertJsonPath('success', true);

            $this->post('/logout');

            // 3. Master Admin BPS can inspect Desa Kamisi progress summary
            $this->postJson('/login', [
                'login' => 'admin.bps@descan.bps.go.id',
                'password' => 'BpsKolut2026!',
            ])->assertOk();

            $bpsCheck = $this->getJson('/api/descan/content/kamisi')->assertOk();
            $bpsCheck->assertJsonPath('all_learning_progress.kamisi.pretest_score', 100);
            $this->assertNotEmpty($bpsCheck->json('all_learning_progress.kamisi.video_completed_at'));
            $this->assertNotEmpty($bpsCheck->json('all_learning_progress.kamisi.materi_completed_at'));

            $this->assertDatabaseHas('descan_mikrolearning_progress', [
                'desa_key' => 'kamisi',
                'pretest_score' => 100,
                'pretest_passed' => true,
                'unlocked_video' => true,
                'unlocked_materi' => true,
            ]);
        } finally {
            if ($uploadedPublicUrl) {
                $fullMatPath = public_path(ltrim($uploadedPublicUrl, '/'));
                if (file_exists($fullMatPath)) {
                    @unlink($fullMatPath);
                }
            }
            if ($hadOriginal && $origContent !== null) {
                file_put_contents($contentPath, $origContent);
            } elseif (!$hadOriginal && file_exists($contentPath)) {
                @unlink($contentPath);
            }
        }
    }

    public function test_descan_hero_kpi_strip_is_hidden_on_menu_pages(): void
    {
        $bpsAdmin = User::factory()->create([
            'role' => 'bps_admin',
            'email' => 'bps-hero@test.local',
        ]);

        $response = $this->actingAs($bpsAdmin)->get('/descan/admin');
        $response->assertOk();
        $response->assertSee('id="descanHeroKpiStrip" class="hidden', false);
        $response->assertSee("heroStrip.classList.toggle('hidden', tabKey !== 'desa')", false);
    }

    public function test_descan_dashboard_monitoring_menu_renders_for_bps_and_village_operator(): void
    {
        $bpsAdmin = User::factory()->create([
            'role' => 'bps_admin',
            'email' => 'bps-mon@test.local',
        ]);

        $bpsResponse = $this->actingAs($bpsAdmin)->get('/descan/admin');
        $bpsResponse->assertOk();
        $bpsResponse->assertSee('id="masterTabBtn-dashboard"', false);
        $bpsResponse->assertSee('id="masterTabContent-dashboard"', false);
        $bpsResponse->assertSee('id="monMikroProgressBody"', false);
        $bpsResponse->assertSee("switchDescanMasterTab('dashboard')", false);

        $villageOperator = User::factory()->create([
            'role' => 'operator_desa',
            'desa' => 'KAMISI',
            'kecamatan' => 'KODEOHA',
            'email' => 'kamisi-mon@test.local',
        ]);

        $desaResponse = $this->actingAs($villageOperator)->get('/descan/admin?desa=kamisi');
        $desaResponse->assertOk();
        $desaResponse->assertSee('id="masterTabBtn-dashboard"', false);
        $desaResponse->assertSee('id="masterTabContent-dashboard"', false);
        $desaResponse->assertSee('id="monDesaLearningStepsList"', false);
    }

    public function test_descan_login_and_admin_use_blue_theme_instead_of_burgundy(): void
    {
        $loginRes = $this->get('/descan/login');
        $loginRes->assertOk();
        $loginRes->assertSee('#1A75BB', false);
        $loginRes->assertSee('#125488', false);
        $loginRes->assertDontSee('#7A0C3C', false);
        $loginRes->assertDontSee('#5A1833', false);

        $bpsAdmin = User::factory()->create([
            'role' => 'bps_admin',
            'email' => 'bps-blue@test.local',
        ]);

        $adminRes = $this->actingAs($bpsAdmin)->get('/descan/admin');
        $adminRes->assertOk();
        $adminRes->assertSee('#1A75BB', false);
        $adminRes->assertSee('#156EB6', false);
        $adminRes->assertSee('#65B32E', false);
        $adminRes->assertSee('#F58220', false);
        $adminRes->assertSee('/images/logo-descan.png', false);
        $adminRes->assertDontSee('#7A0C3C', false);
        $adminRes->assertDontSee('#5A1833', false);
        $adminRes->assertDontSee('bg-emerald-600 hover:bg-emerald-700', false);
    }

    public function test_descan_profile_editor_saves_and_loads_from_database(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('descan_public_contents', [
            'scope_type' => 'global',
            'scope_key' => 'global',
            'section' => 'mikrolearning_module',
        ]);
        $this->assertDatabaseHas('descan_public_contents', [
            'scope_type' => 'village',
            'scope_key' => 'kamisi',
            'section' => 'profile',
        ]);

        $this->postJson('/login', [
            'login' => 'admin.bps@descan.bps.go.id',
            'password' => 'BpsKolut2026!',
        ])->assertOk();

        $saveRes = $this->postJson('/api/descan/content/save', [
            'desa_key' => 'kamisi',
            'section' => 'profile',
            'payload' => [
                'title' => 'Desa Kamisi Mandiri',
                'kecamatan' => 'Kodeoha',
                'intro' => 'Profil terupdate langsung dari database.',
                'penduduk' => 1650,
                'kk' => 410,
                'ikm' => 19,
            ],
        ]);

        $saveRes->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('village.profile.title', 'Desa Kamisi Mandiri')
            ->assertJsonPath('village.profile.penduduk', 1650);

        $profilRes = $this->getJson('/api/descan/profil/kamisi');
        $profilRes->assertOk()
            ->assertJsonPath('village.title', 'Desa Kamisi Mandiri')
            ->assertJsonPath('village.intro', 'Profil terupdate langsung dari database.')
            ->assertJsonPath('village.stats.penduduk', 1650);

        $this->assertDatabaseHas('descan_village_profiles', [
            'desa_key' => 'kamisi',
            'title' => 'Desa Kamisi Mandiri',
            'penduduk' => 1650,
            'kk' => 410,
            'ikm' => 19,
        ]);
    }

    public function test_descan_village_without_tourism_hides_destinasi_wisata_section(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->postJson('/login', [
            'login' => 'admin.bps@descan.bps.go.id',
            'password' => 'BpsKolut2026!',
        ])->assertOk();

        // 1. Disabling tourism removes all featured_places from API/public payload
        $this->postJson('/api/descan/content/save', [
            'desa_key' => 'malamala',
            'section' => 'profile',
            'payload' => [
                'title' => 'Kelurahan Mala-Mala',
                'kecamatan' => 'Kodeoha',
                'has_tourism' => false,
                'featured_places' => [],
            ],
        ])->assertOk();

        $noTourismRes = $this->getJson('/api/descan/profil/malamala');
        $noTourismRes->assertOk()
            ->assertJsonPath('village.has_tourism', false)
            ->assertJsonCount(0, 'village.featured_places');

        $this->assertDatabaseHas('descan_village_profiles', [
            'desa_key' => 'malamala',
            'has_tourism' => false,
        ]);

        // 2. Custom partial list (e.g. 2 items) preserves exact count instead of forcing 4 defaults
        $this->postJson('/api/descan/content/save', [
            'desa_key' => 'malamala',
            'section' => 'profile',
            'payload' => [
                'title' => 'Kelurahan Mala-Mala',
                'kecamatan' => 'Kodeoha',
                'has_tourism' => true,
                'featured_places' => [
                    ['title' => 'Dermaga Mala-Mala', 'subtitle' => 'Pesisir'],
                    ['title' => 'Sentra Tenun', 'subtitle' => 'IKM Desa'],
                ],
            ],
        ])->assertOk();

        $customRes = $this->getJson('/api/descan/profil/malamala');
        $customRes->assertOk()
            ->assertJsonPath('village.has_tourism', true)
            ->assertJsonCount(2, 'village.featured_places')
            ->assertJsonPath('village.featured_places.0.title', 'Dermaga Mala-Mala');

        $this->get('/descan/admin')->assertOk()
            ->assertSee('id="admProfHeroImg"', false)
            ->assertSee('id="admProfBupatiName"', false)
            ->assertDontSee('id="admProfVideoUrl"', false)
            ->assertDontSee('id="admProfHasTourism"', false);

        $this->get('/descan/menu?desa=malamala')->assertOk()
            ->assertSee('id="profilLeaderBupatiImg"', false)
            ->assertDontSee('id="profilSectionPotensiHeading"', false);
    }

    public function test_bps_admin_and_desa_admin_can_upload_galeri_images_by_subheading_to_database(): void
    {
        $this->seed(DatabaseSeeder::class);

        $pngBytes = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
        ) ?: '';

        $createdPaths = [];
        try {
            // 1. Master Admin BPS uploads image under subheading "Potensi & Kakao" (potensi)
            $this->postJson('/login', [
                'login' => 'admin.bps@descan.bps.go.id',
                'password' => 'BpsKolut2026!',
            ])->assertOk();

            $this->get('/descan/admin?tab=galeri')->assertOk()
                ->assertSee('id="portalGaleriUploadForm"', false)
                ->assertSee('Pembinaan BPS', false)
                ->assertSee('Potensi &amp; Kakao', false)
                ->assertSee('Pesona Bahari &amp; Alam', false)
                ->assertSee('Pelayanan Desa', false);

            $bpsUpload = $this->post('/api/descan/galeri/save', [
                'cat' => 'potensi',
                'desa' => 'Desa Tanggeawo',
                'title' => 'Panen Kakao Unggulan BPS',
                'desc' => 'Dokumentasi panen kakao sambung pucuk di Tanggeawo.',
                'img_file' => UploadedFile::fake()->createWithContent('kakao-tanggeawo.png', $pngBytes),
            ], ['Accept' => 'application/json']);

            $bpsUpload->assertOk()
                ->assertJsonPath('success', true)
                ->assertJsonPath('item.cat', 'potensi')
                ->assertJsonPath('item.desa_key', 'tanggeawo')
                ->assertJsonPath('item.badge', 'Potensi & Kakao');

            $bpsImgUrl = (string) $bpsUpload->json('item.img');
            $this->assertStringStartsWith('/descan/media/', $bpsImgUrl);
            $this->get($bpsImgUrl)->assertOk()->assertHeader('Content-Type', 'image/png');

            $bpsUid = (string) $bpsUpload->json('item.id');
            $this->assertDatabaseHas('descan_galeri_items', [
                'uid' => $bpsUid,
                'cat' => 'potensi',
                'desa_key' => 'tanggeawo',
                'title' => 'Panen Kakao Unggulan BPS',
            ]);

            $this->post('/logout');

            // 2. Admin Desa Kamisi uploads image under subheading "Pesona Bahari & Alam" (bahari)
            $this->postJson('/login', [
                'login' => 'admin.kamisi@descan.bps.go.id',
                'password' => 'Kamisi2026!',
            ])->assertOk();

            $this->get('/descan/admin?desa=kamisi&tab=galeri')->assertOk()
                ->assertSee('id="portalGaleriUploadForm"', false)
                ->assertSee('portalGalDesaKey', false);

            $desaUpload = $this->post('/api/descan/galeri/save', [
                'cat' => 'bahari',
                'desa' => 'Desa Kamisi',
                'desa_key' => 'kamisi',
                'title' => 'Teluk Bone Pagi Hari Kamisi',
                'desc' => 'Pesona laut dan armada nelayan Desa Kamisi.',
                'img_file' => UploadedFile::fake()->createWithContent('bahari-kamisi.png', $pngBytes),
            ], ['Accept' => 'application/json']);

            $desaUpload->assertOk()
                ->assertJsonPath('success', true)
                ->assertJsonPath('item.cat', 'bahari')
                ->assertJsonPath('item.desa_key', 'kamisi')
                ->assertJsonPath('item.badge', 'Pesona Bahari & Alam');

            $desaImgUrl = (string) $desaUpload->json('item.img');
            $createdPaths[] = public_path(ltrim($desaImgUrl, '/'));
            $desaUid = (string) $desaUpload->json('item.id');

            $this->assertDatabaseHas('descan_galeri_items', [
                'uid' => $desaUid,
                'cat' => 'bahari',
                'desa_key' => 'kamisi',
                'title' => 'Teluk Bone Pagi Hari Kamisi',
            ]);

            // Admin Desa Kamisi cannot overwrite another village or delete Tanggeawo's photo
            $this->postJson('/api/descan/galeri/save', [
                'cat' => 'pelayanan',
                'desa_key' => 'lapolu',
                'title' => 'Coba Lintas Wilayah',
                'desc' => 'Harus ditolak 403.',
                'img' => '/images/desa/lapolu.jpg',
            ])->assertForbidden();

            $this->deleteJson('/api/descan/galeri/' . $bpsUid)->assertForbidden();

            // Admin Desa Kamisi can delete their own photo
            $this->deleteJson('/api/descan/galeri/' . $desaUid)
                ->assertOk()
                ->assertJsonPath('success', true);
            $this->assertDatabaseMissing('descan_galeri_items', ['uid' => $desaUid]);

            // Public API /api/descan/galeri immediately serves the Master Admin BPS upload from DB
            $this->getJson('/api/descan/galeri')
                ->assertOk()
                ->assertJsonPath('items.0.uid', fn ($val) => $val === null)
                ->assertJsonPath('items.0.id', $bpsUid)
                ->assertJsonPath('items.0.cat', 'potensi');
        } finally {
            foreach ($createdPaths as $filePath) {
                if (file_exists($filePath)) {
                    @unlink($filePath);
                }
            }
        }
    }

    public function test_only_master_admin_bps_role_can_view_and_edit_microlearning_builder(): void
    {
        $this->seed(DatabaseSeeder::class);

        // 1. Unauthenticated guest on /descan/admin is redirected to /descan/login
        $this->get('/descan/admin')->assertRedirect('/descan/login');

        // 2. Main web Admin (role = admin, NOT admin_bps) cannot see/edit Microlearning builder or get answer keys
        $this->postJson('/login', [
            'login' => 'admin@desamadani.go.id',
            'password' => 'bps7408',
        ])->assertOk();

        $this->get('/descan/admin')->assertOk()
            ->assertDontSee('Master Admin BPS Builder', false)
            ->assertDontSee('btnSaveUnifiedMikrolearning', false)
            ->assertDontSee('btnAddPretestQuestion', false);

        $nonMasterContent = $this->getJson('/api/descan/content/kamisi')->assertOk();
        $this->assertArrayNotHasKey('correct', $nonMasterContent->json('global.mikrolearning_module.pretest_questions.0'));
        $this->assertArrayNotHasKey('all_learning_progress', $nonMasterContent->json());

        $this->postJson('/api/descan/content/save', [
            'desa_key' => 'kamisi',
            'section' => 'mikrolearning_module',
            'payload' => ['pretest_title' => 'Unauthorized Edit'],
        ])->assertForbidden();

        $this->post('/api/descan/learning/upload-material', [
            'material_file' => UploadedFile::fake()->create('hack.pdf', 10, 'application/pdf'),
        ], ['Accept' => 'application/json'])->assertForbidden();

        $this->post('/logout');

        // 3. Master Admin BPS (admin_bps) sees and edits Microlearning builder
        $this->postJson('/login', [
            'login' => 'admin.bps@descan.bps.go.id',
            'password' => 'BpsKolut2026!',
        ])->assertOk();

        $this->get('/descan/admin')->assertOk()
            ->assertDontSee('Master Admin BPS Builder', false)
            ->assertSee('btnSaveUnifiedMikrolearning', false)
            ->assertSee('btnAddPretestQuestion', false);
    }

    public function test_master_admin_can_create_multiple_tests_and_desa_admin_submits_each_independently(): void
    {
        $this->seed(DatabaseSeeder::class);

        // 1. Master Admin BPS saves 2 tests (Pretest & Post-test)
        $this->postJson('/login', [
            'login' => 'admin.bps@descan.bps.go.id',
            'password' => 'BpsKolut2026!',
        ])->assertOk();

        $this->get('/descan/admin')->assertOk()
            ->assertSee('btnAddMikroTest', false)
            ->assertSee('bpsTestsSelectorBar', false);

        $this->postJson('/api/descan/content/save', [
            'desa_key' => 'kamisi',
            'section' => 'mikrolearning_module',
            'payload' => [
                'tests' => [
                    [
                        'id' => 'test_1',
                        'title' => 'Evaluasi Pretest Kompetensi',
                        'category' => 'Pretest',
                        'passing_grade' => 70,
                        'desc' => 'Kerjakan pretest terlebih dahulu.',
                        'questions' => [
                            [
                                'id' => 'q1',
                                'question' => 'Soal Pretest 1?',
                                'options' => [
                                    'A' => 'Salah',
                                    'B' => 'Benar',
                                    'C' => 'Keliru',
                                    'D' => 'Tidak tepat',
                                ],
                                'correct' => 'B',
                                'explanation' => 'Jawaban B benar.',
                            ],
                        ],
                    ],
                    [
                        'id' => 'test_2',
                        'title' => 'Evaluasi Post-test Lanjutan',
                        'category' => 'Post-test',
                        'passing_grade' => 80,
                        'desc' => 'Kerjakan post-test setelah materi.',
                        'questions' => [
                            [
                                'id' => 'q2_1',
                                'question' => 'Soal Post-test 1?',
                                'options' => [
                                    'A' => 'Tepat sekali',
                                    'B' => 'Salah',
                                    'C' => 'Kurang tepat',
                                    'D' => 'Tidak sesuai',
                                ],
                                'correct' => 'A',
                                'explanation' => 'Jawaban A tepat sekali.',
                            ],
                        ],
                    ],
                ],
                'video' => [
                    'title' => 'Video Pembelajaran',
                    'duration' => '10 Menit',
                    'youtube_url' => '',
                    'file_url' => '',
                    'desc' => 'Deskripsi video',
                ],
                'materials' => [],
            ],
        ])->assertOk()
            ->assertJsonPath('success', true);

        $this->post('/logout');

        // 2. Admin Desa views selector bar & has answer keys hidden before each test is submitted
        $this->postJson('/login', [
            'login' => 'admin.kamisi@descan.bps.go.id',
            'password' => 'Kamisi2026!',
        ])->assertOk();

        $this->get('/descan/admin?desa=kamisi&tab=mikrolearning')->assertOk()
            ->assertSee('desaTestsSelectorBar', false);

        $beforeSubmit = $this->getJson('/api/descan/content/kamisi')
            ->assertOk()
            ->json();

        $testsBefore = $beforeSubmit['global']['mikrolearning_module']['tests'] ?? [];
        $this->assertCount(2, $testsBefore);
        $this->assertArrayNotHasKey('correct', $testsBefore[0]['questions'][0]);
        $this->assertArrayNotHasKey('correct', $testsBefore[1]['questions'][0]);

        // 3. Submit test_1 -> locks test_1, keeps test_2 unlocked and answer key hidden
        $this->postJson('/api/descan/learning/submit', [
            'action' => 'pretest',
            'desa_key' => 'kamisi',
            'test_id' => 'test_1',
            'answers' => [0 => 'B'],
        ])->assertOk()
            ->assertJsonPath('learning_progress.test_results.test_1.score', 100)
            ->assertJsonPath('learning_progress.unlocked_video', true);

        $this->postJson('/api/descan/learning/submit', [
            'action' => 'pretest',
            'desa_key' => 'kamisi',
            'test_id' => 'test_1',
            'answers' => [0 => 'A'],
        ])->assertStatus(422)
            ->assertJsonPath('locked', true);

        $afterFirst = $this->getJson('/api/descan/content/kamisi')
            ->assertOk()
            ->json();

        $testsAfterFirst = $afterFirst['global']['mikrolearning_module']['tests'] ?? [];
        $this->assertSame('B', $testsAfterFirst[0]['questions'][0]['correct'] ?? null);
        $this->assertArrayNotHasKey('correct', $testsAfterFirst[1]['questions'][0]);

        // 4. Submit test_2 -> succeeds independently and persists both test_results
        $this->postJson('/api/descan/learning/submit', [
            'action' => 'test_submit',
            'desa_key' => 'kamisi',
            'test_id' => 'test_2',
            'answers' => [0 => 'A'],
        ])->assertOk()
            ->assertJsonPath('learning_progress.test_results.test_2.score', 100)
            ->assertJsonPath('learning_progress.test_results.test_1.score', 100);
    }

    public function test_per_video_completion_unlocks_step_three_only_after_all_videos_or_manual_confirm(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->postJson('/login', [
            'login' => 'admin.kamisi@descan.bps.go.id',
            'password' => 'Kamisi2026!',
        ])->assertOk();

        // Complete pretest first (Step 1)
        $this->postJson('/api/descan/learning/submit', [
            'action' => 'pretest',
            'desa_key' => 'kamisi',
            'answers' => [0 => 'B'],
        ])->assertOk()
            ->assertJsonPath('learning_progress.unlocked_video', true);

        // Default module has 2 videos: watching video 0 keeps Step 3 locked until video 1 finishes
        $this->postJson('/api/descan/learning/submit', [
            'action' => 'video_watched',
            'desa_key' => 'kamisi',
            'item_index' => 0,
        ])->assertOk()
            ->assertJsonPath('learning_progress.watched_videos', [0])
            ->assertJsonPath('learning_progress.unlocked_materi', false);

        // Watching video 1 completes all videos and automatically unlocks Step 3
        $this->postJson('/api/descan/learning/submit', [
            'action' => 'video_watched',
            'desa_key' => 'kamisi',
            'item_index' => 1,
        ])->assertOk()
            ->assertJsonPath('learning_progress.watched_videos', [0, 1])
            ->assertJsonPath('learning_progress.unlocked_materi', true);

        // Step 3 can now be completed
        $this->postJson('/api/descan/learning/submit', [
            'action' => 'materi_completed',
            'desa_key' => 'kamisi',
        ])->assertOk()
            ->assertJsonPath('learning_progress.unlocked_materi', true);
    }

    public function test_village_admin_can_adjust_keunggulan_between_two_and_four_items(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->postJson('/login', [
            'login' => 'admin.kamisi@descan.bps.go.id',
            'password' => 'Kamisi2026!',
        ])->assertOk();

        $this->get('/descan/admin?desa=kamisi&tab=profile')->assertOk()
            ->assertSee('btnAddAdminKeunggulan', false)
            ->assertSee('addAdminKeunggulanItem', false)
            ->assertSee('removeAdminKeunggulanItem', false);

        // Fewer than 2 keunggulan must be rejected (422)
        $this->postJson('/api/descan/content/save', [
            'desa_key' => 'kamisi',
            'section' => 'profile',
            'payload' => [
                'title' => 'Desa Kamisi',
                'kecamatan' => 'Kodeoha',
                'keunggulan' => [
                    ['tag' => 'Agrowisata', 'title' => 'Kakao Unggul', 'desc' => 'Deskripsi 1'],
                ],
            ],
        ])->assertStatus(422);

        // More than 4 keunggulan must be rejected (422)
        $this->postJson('/api/descan/content/save', [
            'desa_key' => 'kamisi',
            'section' => 'profile',
            'payload' => [
                'title' => 'Desa Kamisi',
                'kecamatan' => 'Kodeoha',
                'keunggulan' => [
                    ['tag' => 'T1', 'title' => 'K1', 'desc' => 'D1'],
                    ['tag' => 'T2', 'title' => 'K2', 'desc' => 'D2'],
                    ['tag' => 'T3', 'title' => 'K3', 'desc' => 'D3'],
                    ['tag' => 'T4', 'title' => 'K4', 'desc' => 'D4'],
                    ['tag' => 'T5', 'title' => 'K5', 'desc' => 'D5'],
                ],
            ],
        ])->assertStatus(422);

        // Saving exactly 2 keunggulan persists cleanly and returns 2 items (does not backfill 4 defaults)
        $this->postJson('/api/descan/content/save', [
            'desa_key' => 'kamisi',
            'section' => 'profile',
            'payload' => [
                'title' => 'Desa Kamisi',
                'kecamatan' => 'Kodeoha',
                'keunggulan' => [
                    ['tag' => 'Agrowisata', 'title' => 'Kakao Unggul', 'desc' => 'Komoditas kakao desa'],
                    ['tag' => 'Smart Village', 'title' => 'Satu Data Kamisi', 'desc' => 'Data digital desa'],
                ],
            ],
        ])->assertOk()
            ->assertJsonPath('success', true);

        $this->getJson('/api/descan/profil/kamisi')
            ->assertOk()
            ->assertJsonCount(2, 'village.keunggulan')
            ->assertJsonPath('village.keunggulan.0.title', 'Kakao Unggul')
            ->assertJsonPath('village.keunggulan.1.title', 'Satu Data Kamisi');
    }

    public function test_village_admin_can_customize_all_tentang_desa_sections_and_charts(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->postJson('/login', [
            'login' => 'admin.kamisi@descan.bps.go.id',
            'password' => 'Kamisi2026!',
        ])->assertOk();

        $this->get('/descan/admin?desa=kamisi&tab=profile')->assertOk()
            ->assertSee('admProfAboutImg', false)
            ->assertSee('admProfAboutDesc', false)
            ->assertDontSee('admProfQuickStripsContainer', false)
            ->assertDontSee('admProfFooterEmail', false)
            ->assertSee('admProfPembinaanStepsContainer', false)
            ->assertSee('admProfGenderMale', false)
            ->assertSee('admProfJobsChartContainer', false)
            ->assertSee('admProfEduChartContainer', false)
            ->assertSee('admProfCtaImg', false)
            ->assertSee('admProfFooterAddress', false);

        $this->postJson('/api/descan/content/save', [
            'desa_key' => 'kamisi',
            'section' => 'profile',
            'payload' => [
                'title' => 'Desa Kamisi',
                'kecamatan' => 'Kodeoha',
                'hero_image' => '/images/desa/kamisi.jpg',
                'intro' => 'Intro Hero Khusus',
                'hero_portal_label' => 'Portal Resmi Kamisi 2026',
                'hero_badge_label' => 'Pembinaan Aktif',
                'hero_badge_value' => '6 Agen • Data Presisi',
                'about_tagline' => 'Profil Desa Binaan',
                'about_heading' => 'Cerita & Identitas Desa Kamisi',
                'about_desc' => 'Deskripsi khusus Tentang Desa Binaan yang berbeda dari Hero.',
                'about_image' => '/images/descan/about-kamisi.jpg',
                'about_status' => 'Maju Terdata',
                'quick_strips' => [
                    ['icon' => 'bi-patch-check-fill', 'title' => 'Data Akurat', 'subtitle' => 'Update Triwulan'],
                    ['icon' => 'bi-geo-alt-fill', 'title' => 'Peta Dusun', 'subtitle' => '3 Dusun'],
                    ['icon' => 'bi-bar-chart-steps', 'title' => 'PODES Aktif', 'subtitle' => 'Tahun 2026'],
                    ['icon' => 'bi-shop', 'title' => 'Produk Pesisir', 'subtitle' => 'Ikan Teri'],
                    ['icon' => 'bi-mortarboard-fill', 'title' => 'Agen Desa', 'subtitle' => 'Terlatih BPS'],
                ],
                'pembinaan_tagline' => 'Roadmap Pembinaan',
                'pembinaan_heading' => 'Tahapan Pembinaan Desa Kamisi',
                'pembinaan_subtext' => 'Ikuti seluruh langkah pembinaan resmi.',
                'pembinaan_steps' => [
                    ['title' => '1. Pretest Awal', 'desc' => 'Pemetaan dasar tim desa.'],
                    ['title' => '2. Tonton Video', 'desc' => 'Pelatihan statistik sektoral.'],
                    ['title' => '3. Evaluasi Akhir', 'desc' => 'Penilaian kelulusan agen.'],
                    ['title' => '4. Publikasi Resmi', 'desc' => 'Dokumen monografi & leaflet.'],
                ],
                'umkm_descs' => [
                    'Komoditas teri dan kakao unggulan Kamisi.',
                    'Unit pengolahan pangan pesisir warga.',
                    'Penguatan pemasaran melalui BUMDes Kamisi.',
                ],
                'keunggulan' => [
                    ['icon' => 'bi-water', 'tag' => 'Bahari', 'title' => 'Sentra Teri Kamisi', 'desc' => 'Hasil laut unggulan.'],
                    ['icon' => 'bi-laptop', 'tag' => 'Digital', 'title' => 'Satu Data Kamisi', 'desc' => 'Terintegrasi BPS.'],
                ],
                'gender_male' => 790,
                'gender_female' => 786,
                'jobs_chart' => [
                    ['name' => 'Nelayan', 'pct' => 50],
                    ['name' => 'Petani Kakao', 'pct' => 30],
                ],
                'education_chart' => [
                    ['label' => 'SD', 'val' => 120],
                    ['label' => 'SMA', 'val' => 210],
                ],
                'cta_tagline' => 'Akses Data Kamisi',
                'cta_title' => 'Unduh Monografi Desa Kamisi Terbaru',
                'cta_desc' => 'Seluruh publikasi resmi tersedia gratis.',
                'cta_image' => '/images/descan/cta-kamisi.jpg',
                'footer_address' => 'Jl. Poros Kamisi No. 1, Kec. Kodeoha',
                'footer_email' => 'kontak.kamisi@descan.bps.go.id',
                'footer_hours' => 'Senin – Sabtu, 08.00 – 15.00 WITA',
                'footer_phone' => '0812-3456-7890',
                'footer_social_note' => 'Ikuti kanal resmi Desa Kamisi.',
                'footer_instagram_url' => 'https://instagram.com/desakamisi',
                'footer_youtube_url' => 'https://youtube.com/@desakamisi',
            ],
        ])->assertOk()
            ->assertJsonPath('success', true);

        // Partial update should preserve custom extra_fields
        $this->postJson('/api/descan/content/save', [
            'desa_key' => 'kamisi',
            'section' => 'profile',
            'payload' => [
                'title' => 'Desa Kamisi',
                'kecamatan' => 'Kodeoha',
                'has_tourism' => false,
                'featured_places' => [],
            ],
        ])->assertOk();

        $this->getJson('/api/descan/profil/kamisi')
            ->assertOk()
            ->assertJsonPath('village.hero_portal_label', 'Portal Resmi Kamisi 2026')
            ->assertJsonPath('village.about_image', '/images/descan/about-kamisi.jpg')
            ->assertJsonPath('village.about_desc', 'Deskripsi khusus Tentang Desa Binaan yang berbeda dari Hero.')
            ->assertJsonPath('village.quick_strips.0.title', 'Data Akurat')
            ->assertJsonPath('village.pembinaan_steps.0.title', '1. Pretest Awal')
            ->assertJsonPath('village.umkm_descs.0', 'Komoditas teri dan kakao unggulan Kamisi.')
            ->assertJsonPath('village.keunggulan.0.icon', 'bi-water')
            ->assertJsonPath('village.gender_male', 790)
            ->assertJsonPath('village.gender_female', 786)
            ->assertJsonPath('village.jobs_chart.0.name', 'Nelayan')
            ->assertJsonPath('village.education_chart.1.val', 210)
            ->assertJsonPath('village.cta_image', '/images/descan/cta-kamisi.jpg')
            ->assertJsonPath('village.footer_address', 'Jl. Poros Kamisi No. 1, Kec. Kodeoha')
            ->assertJsonPath('village.footer_phone', '0812-3456-7890')
            ->assertJsonPath('village.footer_instagram_url', 'https://instagram.com/desakamisi');
    }

    public function test_master_admin_and_village_admin_can_manage_publikasi_infografis_upload_and_podes_table(): void
    {
        $this->seed(DatabaseSeeder::class);

        $contentPath = storage_path('app/descan_public_content.json');
        $contentExisted = file_exists($contentPath);
        $contentBackup = $contentExisted ? file_get_contents($contentPath) : null;

        $podesPath = database_path('data/podes_all_tables.json');
        $podesExisted = file_exists($podesPath);
        $podesBackup = $podesExisted ? file_get_contents($podesPath) : null;

        $uploadedFiles = [];

        try {
            $pngBytes = base64_decode(
                'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='
            ) ?: '';

            // 1. Master Admin BPS uploads file + saves output_global
            $this->postJson('/login', [
                'login' => 'admin.bps@descan.bps.go.id',
                'password' => 'BpsKolut2026!',
            ])->assertOk();

            $bpsUploadRes = $this->post('/api/descan/produk/upload-file', [
                'desa_key' => '__global__',
                'kind' => 'infografis',
                'produk_file' => UploadedFile::fake()->createWithContent('bps-info.png', $pngBytes),
            ], ['Accept' => 'application/json'])->assertOk()
                ->assertJsonPath('success', true);

            $bpsFileUrl = (string) $bpsUploadRes->json('url');
            $this->assertNotEmpty($bpsFileUrl);
            $uploadedFiles[] = public_path(ltrim($bpsFileUrl, '/'));

            $this->postJson('/api/descan/content/save', [
                'desa_key' => '__global__',
                'section' => 'output_global',
                'payload' => [
                    'publikasi_items' => [
                        [
                            'id' => 'pub_bps_1',
                            'title' => 'Pedoman Publikasi BPS Kolut',
                            'category' => 'BRS BPS',
                            'year' => '2026',
                            'summary' => 'Publikasi global BPS.',
                            'file_url' => $bpsFileUrl,
                        ],
                    ],
                    'tabel_items' => [],
                    'infografis_items' => [
                        [
                            'id' => 'info_bps_1',
                            'title' => 'Infografis Indikator Makro BPS',
                            'category' => 'Infografis',
                            'summary' => 'Ringkasan visual BPS.',
                            'image_url' => $bpsFileUrl,
                            'file_url' => '',
                        ],
                    ],
                    'dusun_tables' => [
                        [
                            'id' => 'dusun_bps_1',
                            'short_title' => 'Jumlah Penduduk Menurut Jenis Pekerjaan',
                            'title' => 'Jumlah Penduduk yang Bekerja Berdasarkan Jenis Pekerjaan, 2026',
                            'year' => '2026',
                            'row_header' => 'Jenis Pekerjaan',
                            'dusun_columns' => ['Dusun 1', 'Dusun 2', 'Dusun 3', 'Dusun 4'],
                            'rows' => [
                                ['label' => 'Nelayan', 'values' => [2, 20, 6, 20]],
                                ['label' => 'Petani', 'values' => [253, 171, 170, 242]],
                            ],
                        ],
                    ],
                ],
            ])->assertOk()
                ->assertJsonPath('success', true);

            // 2. Village Admin (Kamisi) cannot save output_global (403)
            $this->postJson('/login', [
                'login' => 'admin.kamisi@descan.bps.go.id',
                'password' => 'Kamisi2026!',
            ])->assertOk();

            $this->postJson('/api/descan/content/save', [
                'desa_key' => '__global__',
                'section' => 'output_global',
                'payload' => ['publikasi_items' => []],
            ])->assertForbidden();

            // 3. Village Admin (Kamisi) uploads file + saves village output + PODES data
            $desaUploadRes = $this->post('/api/descan/produk/upload-file', [
                'desa_key' => 'kamisi',
                'kind' => 'publikasi',
                'produk_file' => UploadedFile::fake()->create('monografi-kamisi.pdf', 12, 'application/pdf'),
            ], ['Accept' => 'application/json'])->assertOk()
                ->assertJsonPath('success', true);

            $desaFileUrl = (string) $desaUploadRes->json('url');
            $this->assertNotEmpty($desaFileUrl);
            $uploadedFiles[] = public_path(ltrim($desaFileUrl, '/'));

            $this->postJson('/api/descan/content/save', [
                'desa_key' => 'kamisi',
                'section' => 'output',
                'payload' => [
                    'publikasi_items' => [
                        [
                            'id' => 'pub_kamisi_1',
                            'title' => 'Monografi Digital Desa Kamisi',
                            'category' => 'Monografi Desa',
                            'year' => '2026',
                            'summary' => 'Publikasi lokal Admin Desa Kamisi.',
                            'file_url' => $desaFileUrl,
                        ],
                    ],
                    'tabel_items' => [],
                    'infografis_items' => [
                        [
                            'id' => 'info_kamisi_1',
                            'title' => 'Infografis Potensi Kakao Kamisi',
                            'category' => 'Infografis',
                            'summary' => 'Infografis desa binaan.',
                            'image_url' => '',
                            'file_url' => $desaFileUrl,
                        ],
                    ],
                    'dusun_tables' => [
                        [
                            'id' => 'dusun_kamisi_1',
                            'short_title' => 'Penduduk Menurut Pekerjaan Kamisi',
                            'title' => 'Jumlah Penduduk yang Bekerja di Desa Kamisi, 2026',
                            'year' => '2026',
                            'row_header' => 'Jenis Pekerjaan',
                            'dusun_columns' => ['Dusun 1', 'Dusun 2', 'Dusun 3'],
                            'rows' => [
                                ['label' => 'Nelayan', 'values' => [12, 15, 8]],
                                ['label' => 'Petani', 'values' => [90, 85, 70]],
                            ],
                        ],
                    ],
                ],
            ])->assertOk()
                ->assertJsonPath('success', true);

            // 3B. Submitting BOTH image_url and file_url on Infografis must fail with 422
            $this->postJson('/api/descan/content/save', [
                'desa_key' => 'kamisi',
                'section' => 'output',
                'payload' => [
                    'infografis_items' => [
                        [
                            'id' => 'info_both_invalid',
                            'title' => 'Infografis Ganda',
                            'category' => 'Infografis',
                            'image_url' => $bpsFileUrl,
                            'file_url' => $desaFileUrl,
                        ],
                    ],
                ],
            ])->assertStatus(422);

            // 4. GET /api/descan/content/kamisi merges global BPS + village outputs with author labels
            $this->getJson('/api/descan/content/kamisi')
                ->assertOk()
                ->assertJsonPath('global.output_global.publikasi_items.0.uploaded_by_role', 'admin_bps')
                ->assertJsonPath('global.output_global.publikasi_items.0.author_label', 'Master Admin BPS')
                ->assertJsonPath('global.output_global.infografis_items.0.uploaded_by_role', 'admin_bps')
                ->assertJsonPath('global.output_global.dusun_tables.0.uploaded_by_role', 'admin_bps')
                ->assertJsonPath('global.output_global.dusun_tables.0.dusun_columns.3', 'Dusun 4')
                ->assertJsonPath('village.output.publikasi_items.0.uploaded_by_role', 'operator_desa')
                ->assertJsonPath('village.output.publikasi_items.0.author_label', 'Admin Desa Kamisi')
                ->assertJsonPath('village.output.infografis_items.0.uploaded_by_role', 'operator_desa')
                ->assertJsonPath('village.output.dusun_tables.0.uploaded_by_role', 'operator_desa')
                ->assertJsonPath('village.output.dusun_tables.0.rows.0.values.0', 12);

            // 5. Village Admin can read & save PODES table data for KAMISI
            $catalog = $this->getJson('/portal/podes/catalog')->assertOk()->json('catalog');
            $this->assertIsArray($catalog);
            $firstModule = (string) ($catalog[0]['file'] ?? '');
            $firstTable = (string) ($catalog[0]['tables'][0]['sheet'] ?? '');

            $this->assertNotEmpty($firstModule);
            $this->assertNotEmpty($firstTable);

            $tableRes = $this->getJson('/admin/podes/table-data?' . http_build_query([
                'module' => $firstModule,
                'table' => $firstTable,
                'kecamatan' => 'KODEOHA',
                'desa' => 'KAMISI',
            ]))->assertOk()
                ->assertJsonPath('success', true);

            $rowValues = $tableRes->json('desa_row.values');
            $this->assertIsArray($rowValues);

            $this->postJson('/admin/podes/save', [
                'module' => $firstModule,
                'table' => $firstTable,
                'kecamatan' => 'KODEOHA',
                'desa' => 'KAMISI',
                'values' => $rowValues,
            ])->assertOk()
                ->assertJsonPath('success', true);
        } finally {
            foreach ($uploadedFiles as $path) {
                if ($path && file_exists($path)) {
                    @unlink($path);
                }
            }
            if ($contentExisted) {
                file_put_contents($contentPath, (string) $contentBackup);
            } elseif (file_exists($contentPath)) {
                @unlink($contentPath);
            }
            if ($podesExisted) {
                file_put_contents($podesPath, (string) $podesBackup);
            }
        }
    }

    public function test_public_can_export_dusun_table_as_formatted_xlsx_excel(): void
    {
        $response = $this->post('/api/descan/dusun-table/export-excel', [
            'title' => 'Jumlah Penduduk yang Bekerja Berdasarkan Jenis Pekerjaan di Kelurahan Mala-Mala, 2026',
            'short_title' => 'Jumlah Penduduk Menurut Jenis Pekerjaan',
            'row_header' => 'Jenis Pekerjaan',
            'dusun_columns' => ['Dusun 1', 'Dusun 2', 'Dusun 3', 'Dusun 4'],
            'rows' => [
                ['label' => 'Nelayan', 'values' => [2, 20, 6, 20]],
                ['label' => 'Petani', 'values' => [253, 171, 170, 242]],
            ],
        ]);

        $response->assertOk()
            ->assertHeader('content-type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

        $binary = $response->baseResponse instanceof \Symfony\Component\HttpFoundation\BinaryFileResponse
            ? file_get_contents($response->baseResponse->getFile()->getPathname())
            : $response->getContent();

        $this->assertNotEmpty($binary);

        $tmpVerify = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'verify_dusun_' . uniqid('', true) . '.xlsx';
        file_put_contents($tmpVerify, $binary);

        try {
            $zip = new \ZipArchive();
            $this->assertTrue($zip->open($tmpVerify) === true);
            $sheetXml = (string) $zip->getFromName('xl/worksheets/sheet1.xml');
            $sharedStringsXml = (string) $zip->getFromName('xl/sharedStrings.xml');
            $contentTypesXml = (string) $zip->getFromName('[Content_Types].xml');
            $zip->close();

            $this->assertStringContainsString('application/vnd.openxmlformats-package.relationships+xml', $contentTypesXml);
            $this->assertStringContainsString('Jumlah Penduduk yang Bekerja', $sharedStringsXml);
            $this->assertStringContainsString('Jenis Pekerjaan', $sharedStringsXml);
            $this->assertStringContainsString('Nelayan', $sharedStringsXml);
            $this->assertStringContainsString('SUM(B4:E4)', $sheetXml);
            $this->assertStringContainsString('<mergeCell ref="A1:F1"/>', $sheetXml);
        } finally {
            if (file_exists($tmpVerify)) {
                @unlink($tmpVerify);
            }
        }
    }

    public function test_village_admin_can_preview_uploaded_excel_and_select_columns(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->postJson('/login', [
            'login' => 'admin.kamisi@descan.bps.go.id',
            'password' => 'Kamisi2026!',
        ])->assertOk();

        // Build a real .xlsx file using the export endpoint
        $exportRes = $this->post('/api/descan/dusun-table/export-excel', [
            'title' => 'Data Pekerjaan Desa Kamisi, 2026',
            'short_title' => 'Pekerjaan Kamisi',
            'row_header' => 'Jenis Pekerjaan',
            'dusun_columns' => ['Dusun 1', 'Dusun 2', 'Dusun 3'],
            'rows' => [
                ['label' => 'Nelayan', 'values' => [10, 20, 30]],
                ['label' => 'Petani', 'values' => [40, 50, 60]],
            ],
        ])->assertOk();

        $binary = $exportRes->baseResponse instanceof \Symfony\Component\HttpFoundation\BinaryFileResponse
            ? file_get_contents($exportRes->baseResponse->getFile()->getPathname())
            : $exportRes->getContent();

        $previewRes = $this->post('/api/descan/dusun-table/preview-excel', [
            'excel_file' => UploadedFile::fake()->createWithContent('kamisi-pekerjaan.xlsx', (string) $binary),
        ], ['Accept' => 'application/json'])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('columns.0.label', 'Jenis Pekerjaan')
            ->assertJsonPath('columns.1.label', 'Dusun 1')
            ->assertJsonPath('columns.2.label', 'Dusun 2')
            ->assertJsonPath('columns.3.label', 'Dusun 3')
            ->assertJsonPath('preview_rows.0.values.A', 'Nelayan')
            ->assertJsonPath('preview_rows.0.values.B', '10');

        $token = (string) $previewRes->json('upload_token');
        $tmpFile = storage_path('app/podes_tmp/' . $token . '.xlsx');
        if (file_exists($tmpFile)) {
            @unlink($tmpFile);
        }

        // Upload a custom template and verify it is exposed via /api/descan/content/kamisi
        $tplRes = $this->post('/api/descan/dusun-table/upload-template', [
            'template_file' => UploadedFile::fake()->createWithContent('template-resmi-kamisi.xlsx', (string) $binary),
        ], ['Accept' => 'application/json'])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('template.original_name', 'template-resmi-kamisi.xlsx');

        $tplUrl = (string) $tplRes->json('template.url');
        $this->assertNotEmpty($tplUrl);

        $this->getJson('/api/descan/content/kamisi')
            ->assertOk()
            ->assertJsonPath('global.dusun_template.original_name', 'template-resmi-kamisi.xlsx')
            ->assertJsonPath('global.dusun_template.url', $tplUrl);

        $tplDiskPath = public_path(ltrim($tplUrl, '/'));
        if (file_exists($tplDiskPath)) {
            @unlink($tplDiskPath);
        }
    }

    public function test_descan_lke_menu_renders_and_persists_to_database(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Verify 3 agent accounts were seeded for Kamisi (and 18 total across 6 villages)
        $this->assertSame(18, \App\Models\User::where('role', 'agen_desa')->count());

        $this->postJson('/login', [
            'login' => 'agen1.kamisi@descan.bps.go.id',
            'password' => 'AgenKamisi2026!',
        ])->assertOk()
            ->assertJsonPath('redirect', url('/descan/admin?desa=kamisi&tab=mikrolearning'));

        $this->get('/descan/admin?desa=kamisi')
            ->assertOk()
            ->assertSee('id="masterTabBtn-mikrolearning"', false)
            ->assertSee('id="masterTabBtn-lke"', false)
            ->assertDontSee('id="masterTabBtn-profile"', false)
            ->assertDontSee('id="masterTabBtn-users"', false)
            ->assertSee('id="masterTabContent-lke"', false)
            ->assertSee('Lembar Kerja Evaluasi (LKE)', false)
            ->assertSee('descanLkeApp', false);

        // Agent Desa cannot overwrite profile/galeri/output
        $this->postJson('/api/descan/content/save', [
            'desa_key' => 'kamisi',
            'section' => 'profile',
            'payload' => ['title' => 'Unauthorized'],
        ])->assertForbidden();

        // Agent Desa can save LKE for own village
        $this->postJson('/api/descan/content/save', [
            'desa_key' => 'kamisi',
            'section' => 'lke',
            'payload' => [
                'status' => 'draft',
                'b2_1a' => 1,
                'b2_2a' => 2,
                'b2_2b' => ['Desa Kamisi', 'Desa Koroha'],
                'b2_2c' => 1,
                'summary_scores' => ['blok3' => 12, 'blok4' => 5, 'total' => 17, 'percent' => 21],
            ],
        ])->assertOk()->assertJsonPath('success', true);

        $this->getJson('/api/descan/content/kamisi')
            ->assertOk()
            ->assertJsonPath('village.lke.status', 'draft')
            ->assertJsonPath('village.lke.summary_scores.total', 17);
    }

    public function test_master_admin_can_update_own_email_and_password(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Village agent/operator cannot access master account update
        $this->postJson('/login', [
            'login' => 'agen1.kamisi@descan.bps.go.id',
            'password' => 'AgenKamisi2026!',
        ])->assertOk();

        $this->postJson('/api/descan/master-account/update', [
            'name' => 'Unauthorized',
            'email' => 'unauth@descan.bps.go.id',
        ])->assertForbidden();

        $this->post('/logout');

        // Master Admin BPS can update email & password when current_password matches
        $this->postJson('/login', [
            'login' => 'admin.bps@descan.bps.go.id',
            'password' => 'BpsKolut2026!',
        ])->assertOk();

        $this->postJson('/api/descan/master-account/update', [
            'name' => 'Master Admin BPS Baru',
            'email' => 'master.baru@descan.bps.go.id',
            'current_password' => 'BpsKolut2026!',
            'new_password' => 'MasterBaru2026!',
            'new_password_confirmation' => 'MasterBaru2026!',
        ])->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.email', 'master.baru@descan.bps.go.id');

        $this->post('/logout');

        $this->postJson('/login', [
            'login' => 'master.baru@descan.bps.go.id',
            'password' => 'MasterBaru2026!',
        ])->assertOk();
    }

    public function test_lke_crud_and_role_authorization(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $agent = User::where('email', 'agen1.kamisi@descan.bps.go.id')->firstOrFail();
        $master = User::where('email', 'admin.bps@descan.bps.go.id')->firstOrFail();

        // Create / Update LKE for Kamisi as Agent Desa
        $this->actingAs($agent)->postJson('/api/descan/content/save', [
            'desa_key' => 'kamisi',
            'section' => 'lke',
            'payload' => [
                'status' => 'draft',
                'b2_1a' => 1,
                'summary_scores' => ['blok3' => 20, 'blok4' => 5, 'total' => 25, 'percent' => 31],
            ],
        ])->assertOk()->assertJsonPath('success', true);

        // Read LKE
        $this->actingAs($agent)->getJson('/api/descan/content/kamisi')
            ->assertOk()
            ->assertJsonPath('village.lke.status', 'draft')
            ->assertJsonPath('village.lke.summary_scores.total', 25);

        // Agent Desa cannot delete another village's LKE
        $this->actingAs($agent)->deleteJson('/api/descan/lke/koroha')
            ->assertForbidden();

        // Agent Desa can delete own village's LKE
        $this->actingAs($agent)->deleteJson('/api/descan/lke/kamisi')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('deleted', true);

        // Verify deleted
        $this->actingAs($master)->getJson('/api/descan/content/kamisi')
            ->assertOk()
            ->assertJsonPath('village.lke', null);

        // Master Admin can create & delete any village's LKE
        $this->actingAs($master)->postJson('/api/descan/content/save', [
            'desa_key' => 'koroha',
            'section' => 'lke',
            'payload' => [
                'status' => 'final',
                'summary_scores' => ['blok3' => 40, 'blok4' => 20, 'total' => 60, 'percent' => 75],
            ],
        ])->assertOk()->assertJsonPath('success', true);

        $this->actingAs($master)->deleteJson('/api/descan/lke/koroha')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('deleted', true);
    }

    public function test_master_admin_can_customize_lke_questions_and_answer_options(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $agent = User::where('email', 'agen1.kamisi@descan.bps.go.id')->firstOrFail();
        $master = User::where('email', 'admin.bps@descan.bps.go.id')->firstOrFail();

        $schemaPayload = [
            'metaMap' => [
                'b3_3a' => [
                    'title' => '3a. Pembentukan Agen Statistik Desa (Edit)',
                    'evidenceHint' => 'Bukti: SK Agen Statistik terbaru (PDF).',
                ],
            ],
            'optionsMap' => [
                'b3_3a' => [
                    ['val' => 3, 'label' => 'SK sudah terbit & aktif'],
                    ['val' => 1, 'label' => 'Belum ada SK'],
                ],
            ],
        ];

        // Agent Desa cannot edit global LKE schema
        $this->actingAs($agent)->postJson('/api/descan/content/save', [
            'desa_key' => 'kamisi',
            'section' => 'lke_schema',
            'payload' => $schemaPayload,
        ])->assertForbidden();

        // Master Admin BPS can save global LKE schema
        $this->actingAs($master)->postJson('/api/descan/content/save', [
            'desa_key' => 'kamisi',
            'section' => 'lke_schema',
            'payload' => $schemaPayload,
        ])->assertOk()->assertJsonPath('success', true);

        // Both Master Admin and Agent Desa see the updated schema in global.lke_schema
        $this->actingAs($agent)->getJson('/api/descan/content/kamisi')
            ->assertOk()
            ->assertJsonPath('global.lke_schema.metaMap.b3_3a.title', '3a. Pembentukan Agen Statistik Desa (Edit)')
            ->assertJsonPath('global.lke_schema.optionsMap.b3_3a.0.label', 'SK sudah terbit & aktif');
    }

    public function test_descan_admin_redirects_to_login_after_logout_and_sets_no_cache_headers(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $this->postJson('/login', [
            'login' => 'admin.bps@descan.bps.go.id',
            'password' => 'BpsKolut2026!',
        ])->assertOk();

        $adminRes = $this->get('/descan/admin')->assertOk();
        $cacheControl = (string) $adminRes->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('no-cache', $cacheControl);

        $this->postJson('/logout')->assertOk();

        $this->get('/descan/admin')->assertRedirect('/descan/login');
    }

    public function test_per_village_and_role_routes_enforce_access_and_render_views(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $this->get('/desa-cantik/kamisi/publik')->assertOk()->assertSee('DESA KAMISI', false);
        $this->get('/desa-cantik/koroha/publik')->assertOk()->assertSee('DESA KOROHA', false);

        $this->get('/desa-cantik/kamisi/agent-desa')->assertRedirect('/descan/login');

        $agent = User::where('email', 'agen1.kamisi@descan.bps.go.id')->firstOrFail();
        $this->actingAs($agent)->get('/desa-cantik/kamisi/agent-desa')->assertOk();
        $this->actingAs($agent)->get('/desa-cantik/koroha/agent-desa')->assertRedirect('/desa-cantik/kamisi/agent-desa');
        $this->actingAs($agent)->get('/desa-cantik/kamisi/master-admin-bps')->assertRedirect('/desa-cantik/kamisi/agent-desa');

        $master = User::where('email', 'admin.bps@descan.bps.go.id')->firstOrFail();
        $this->actingAs($master)->get('/desa-cantik/kamisi/master-admin-bps')->assertOk();
        $this->actingAs($master)->get('/desa-cantik/koroha/master-admin-bps')->assertOk();
    }

    public function test_master_admin_can_create_dynamic_village_with_template_3_roles_and_public_page(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);

        $master = User::where('email', 'admin.bps@descan.bps.go.id')->firstOrFail();

        $res = $this->actingAs($master)->postJson('/api/descan/villages/create', [
            'name' => 'Desa Walasiho',
            'kecamatan' => 'Wawo',
            'year' => 2027,
            'password' => 'Walasiho2027!',
        ]);

        $res->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('village.slug', 'walasiho')
            ->assertJsonPath('public_url', '/descan/menu?desa=walasiho&menu=tentang');

        $this->assertDatabaseHas('descan_villages', ['slug' => 'walasiho', 'name' => 'Desa Walasiho']);
        $this->assertDatabaseHas('users', ['email' => 'walasiho@gmail.com', 'role' => 'operator_desa']);
        $this->assertDatabaseHas('users', ['email' => 'walasihoagent1@gmail.com', 'role' => 'agen_desa']);
        $this->assertDatabaseHas('users', ['email' => 'walasihoagent3@gmail.com', 'role' => 'agen_desa']);

        // Public profile API & SSR page render for the newly created village
        $this->getJson('/api/descan/profil/walasiho')->assertOk()->assertJsonPath('village.title', 'Desa Walasiho');
        $this->get('/descan/menu?desa=walasiho&menu=tentang')->assertOk()->assertSee('DESA WALASIHO', false);

        // Newly created Admin Desa & Agent Desa can access /descan/admin
        $newOperator = User::where('email', 'walasiho@gmail.com')->firstOrFail();
        $this->actingAs($newOperator)->get('/descan/admin')->assertOk();

        $newAgent = User::where('email', 'walasihoagent1@gmail.com')->firstOrFail();
        $this->actingAs($newAgent)->get('/descan/admin')->assertOk();
    }
}