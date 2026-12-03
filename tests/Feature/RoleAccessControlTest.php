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
            ->assertSee('<div class="leading-tight">Galeri Kegiatan</div>', false)
            ->assertSee('<div class="leading-tight">Microlearning</div>', false)
            ->assertDontSee('>3 Tahap<', false)
            ->assertDontSee('>5 Sub<', false)
            ->assertDontSee('id="descanUsersCountBadge"', false)
            ->assertDontSee('id="masterTabBtn-pretest"', false)
            ->assertDontSee('id="masterTabBtn-buku"', false)
            ->assertSee('<div class="leading-tight">Output Desa</div>', false)
            ->assertSee('1. Profil Desa', false)
            ->assertSee('2. Monografi Desa', false)
            ->assertSee('3. Tabel Statistik Sektoral', false)
            ->assertSee('4. Publikasi Statistik Makro', false)
            ->assertSee('5. Leaflet Infografis', false)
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
                ->assertSee('Master Admin BPS Builder', false)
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
                ->assertSee('Modul Pembelajaran Admin Desa', false)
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
            ->assertSee('id="admProfHasTourism"', false)
            ->assertSee('toggleAdminTourismSection', false)
            ->assertSee('saveAdminTourismChangeSilently', false);

        $this->get('/descan/menu?desa=malamala')->assertOk()
            ->assertSee('id="btnPotensiTabDestinasi"', false)
            ->assertSee('id="profilSectionPotensiHeading"', false);
    }
}