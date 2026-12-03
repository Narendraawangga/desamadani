<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class PodesWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_authenticated_admin_can_fetch_podes_table_data(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@bps.go.id',
        ]);

        $response = $this->actingAs($admin)->getJson('/admin/podes/table-data?module=KETERANGAN%20UMUM%20DESA.xlsx&table=1.1&kecamatan=LASUSUA&desa=PITULUA');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'table' => '1.1',
            ])
            ->assertJsonStructure([
                'success',
                'module',
                'table',
                'title',
                'columns',
                'desa_row',
                'kecamatan_rows',
                'monitoring',
            ]);
    }

    public function test_authenticated_admin_can_save_podes_cell_value(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@bps.go.id',
        ]);

        $payload = [
            'module' => 'KETERANGAN UMUM DESA.xlsx',
            'table' => '1.1',
            'kecamatan' => 'LASUSUA',
            'desa' => 'PITULUA',
            'values' => [
                'B' => '1.0',
                'C' => '0',
            ],
        ];

        $response = $this->actingAs($admin)->postJson('/admin/podes/save', $payload);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'synced_to_portal' => true,
            ]);
    }

    public function test_authenticated_admin_can_trigger_sync_podes_to_portal(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@bps.go.id',
        ]);

        $response = $this->actingAs($admin)->postJson('/admin/podes/sync-portal');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);
    }

    public function test_guest_cannot_access_podes_api(): void
    {
        $response = $this->getJson('/admin/podes/table-data');
        $response->assertStatus(401);
    }

    public function test_portal_peta_renders_map_directory_and_cascading_podes_selector(): void
    {
        $response = $this->get('/portal/peta');

        $response->assertStatus(200)
            ->assertSee('id="portalNavLoginBtn"', false)
            ->assertSee('id="mapPresisi"', false)
            ->assertSee('id="presisiQuickVillageList"', false)
            ->assertSee('window.PODES_PORTAL_CATALOG', false)
            ->assertSee('id="portalPodesModuleSelect"', false)
            ->assertSee('id="portalPodesSheetPillsContainer"', false);
    }

    public function test_admin_podes_workspace_displays_upload_excel_button_and_modal(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@bps.go.id',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertStatus(200)
            ->assertSee('id="btnOpenUploadExcel"', false)
            ->assertSee('Masukkan File Excel', false)
            ->assertSee('id="modalUploadExcel"', false)
            ->assertSee('id="btnToggleUploadExcelFullscreen"', false)
            ->assertSee('id="btnExcelLayoutTable"', false)
            ->assertSee('id="btnExcelLayoutCols"', false)
            ->assertSee('id="previewExcelRowSearch"', false)
            ->assertSee('Isi Keseluruhan Data Excel', false)
            ->assertSee('/admin/podes/upload-excel', false);
    }

    public function test_authenticated_admin_can_upload_podes_excel_file(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@bps.go.id',
            'role' => 'admin',
        ]);

        $filename = 'TEST_PODES_UPLOAD_' . uniqid() . '.xlsx';
        $expectedPath = storage_path('app/podes_raw/' . $filename);

        try {
            $file = UploadedFile::fake()->create($filename, 16, 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');

            $response = $this->actingAs($admin)->postJson('/admin/podes/upload-excel', [
                'excel_file' => $file,
            ]);

            $response->assertStatus(200)
                ->assertJson([
                    'success' => true,
                    'filename' => $filename,
                ]);

            $this->assertFileExists($expectedPath);
        } finally {
            if (file_exists($expectedPath)) {
                @unlink($expectedPath);
            }
        }
    }

    public function test_operator_desa_cannot_upload_podes_excel_file(): void
    {
        $operator = User::factory()->create([
            'email' => 'operator.kamisi@descan.bps.go.id',
            'role' => 'operator_desa',
            'kecamatan' => 'KODEOHA',
            'desa' => 'KAMISI',
        ]);

        $file = UploadedFile::fake()->create('test.xlsx', 16);

        $response = $this->actingAs($operator)->postJson('/admin/podes/upload-excel', [
            'excel_file' => $file,
        ]);

        $response->assertStatus(403)
            ->assertJson(['success' => false]);
    }

    public function test_admin_can_preview_and_import_selected_columns_from_xlsx_workbook(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@bps.go.id',
            'role' => 'admin',
        ]);

        $allTablesPath = database_path('data/podes_all_tables.json');
        $portalJsonPath = public_path('data/podes_kolut_complete_2025.json');
        $portalJsPath = public_path('data/podes_kolut_complete_2025.js');

        $origAllTables = file_exists($allTablesPath) ? file_get_contents($allTablesPath) : null;
        $origPortalJson = file_exists($portalJsonPath) ? file_get_contents($portalJsonPath) : null;
        $origPortalJs = file_exists($portalJsPath) ? file_get_contents($portalJsPath) : null;

        $tmpXlsxPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'podes_preview_' . uniqid() . '.xlsx';
        $uploadToken = null;

        try {
            $zip = new \ZipArchive();
            $this->assertTrue($zip->open($tmpXlsxPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true);
            $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/></Types>');
            $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
            $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="SheetData" sheetId="1" r:id="rId1"/></sheets></workbook>');
            $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/></Relationships>');
            $zip->addFromString('xl/sharedStrings.xml', '<?xml version="1.0" encoding="UTF-8"?><sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><si><t>Nama Desa</t></si><si><t>Nilai Baru</t></si><si><t>Kolom Abai</t></si><si><t>Pitulua</t></si><si><t>Catatan</t></si></sst>');
            $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData><row r="1"><c r="A1" t="s"><v>0</v></c><c r="B1" t="s"><v>1</v></c><c r="C1" t="s"><v>2</v></c></row><row r="2"><c r="A2" t="s"><v>3</v></c><c r="B2"><v>77</v></c><c r="C2" t="s"><v>4</v></c></row></sheetData></worksheet>');
            $zip->close();

            $uploaded = new UploadedFile(
                $tmpXlsxPath,
                'custom_podes.xlsx',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                null,
                true
            );

            $previewRes = $this->actingAs($admin)->post('/admin/podes/preview-excel', [
                'excel_file' => $uploaded,
            ], ['Accept' => 'application/json']);

            $previewRes->assertStatus(200)
                ->assertJsonPath('success', true)
                ->assertJsonPath('selected_sheet', 'SheetData')
                ->assertJsonPath('suggested_key_col', 'A')
                ->assertJsonPath('preview_rows.0.values.A', 'Pitulua')
                ->assertJsonPath('preview_rows.0.values.B', '77');

            $uploadToken = $previewRes->json('upload_token');

            $importRes = $this->actingAs($admin)->postJson('/admin/podes/import-excel-columns', [
                'upload_token' => $uploadToken,
                'sheet' => 'SheetData',
                'target_module' => 'KETERANGAN UMUM DESA.xlsx',
                'target_table' => '1.1',
                'key_col' => 'A',
                'selected_columns' => [
                    ['source_col' => 'B', 'target_col' => 'B', 'label' => 'Nilai Baru'],
                ],
            ]);

            $importRes->assertStatus(200)
                ->assertJsonPath('success', true)
                ->assertJsonPath('imported_columns', 1)
                ->assertJsonPath('updated_rows', 1);

            $checkRes = $this->actingAs($admin)->getJson('/admin/podes/table-data?module=KETERANGAN%20UMUM%20DESA.xlsx&table=1.1&kecamatan=LASUSUA&desa=PITULUA');
            $checkRes->assertStatus(200)
                ->assertJsonPath('desa_row.values.B', '77');
        } finally {
            if (file_exists($tmpXlsxPath)) {
                @unlink($tmpXlsxPath);
            }
            if ($uploadToken) {
                $tmpStored = storage_path('app/podes_tmp/' . $uploadToken . '.xlsx');
                if (file_exists($tmpStored)) {
                    @unlink($tmpStored);
                }
            }
            if ($origAllTables !== null) {
                file_put_contents($allTablesPath, $origAllTables);
            }
            if ($origPortalJson !== null) {
                file_put_contents($portalJsonPath, $origPortalJson);
            }
            if ($origPortalJs !== null) {
                file_put_contents($portalJsPath, $origPortalJs);
            }
        }
    }

    public function test_preview_excel_returns_all_rows_and_skips_single_cell_title_banner(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@bps.go.id',
            'role' => 'admin',
        ]);

        $tmpXlsxPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'test_podes_full_rows_' . uniqid() . '.xlsx';
        $uploadToken = null;

        try {
            $zip = new \ZipArchive();
            $this->assertTrue($zip->open($tmpXlsxPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true);

            $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/></Types>');
            $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
            $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Data20Baris" sheetId="1" r:id="rId1"/></sheets></workbook>');
            $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/></Relationships>');

            $sharedStrings = ['LAPORAN DATA PODES 2025', 'Nama Desa', 'Nilai Indikator'];
            $rowsXml = '<row r="1"><c r="A1" t="s"><v>0</v></c></row>'
                . '<row r="2"><c r="A2" t="s"><v>1</v></c><c r="B2" t="s"><v>2</v></c></row>';

            for ($i = 1; $i <= 20; $i++) {
                $strIdx = count($sharedStrings);
                $sharedStrings[] = 'Desa Contoh ' . $i;
                $excelRow = $i + 2;
                $rowsXml .= '<row r="' . $excelRow . '"><c r="A' . $excelRow . '" t="s"><v>' . $strIdx . '</v></c><c r="B' . $excelRow . '"><v>' . ($i * 10) . '</v></c></row>';
            }

            $siXml = '';
            foreach ($sharedStrings as $str) {
                $siXml .= '<si><t>' . htmlspecialchars($str, ENT_XML1) . '</t></si>';
            }

            $zip->addFromString('xl/sharedStrings.xml', '<?xml version="1.0" encoding="UTF-8"?><sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="' . count($sharedStrings) . '" uniqueCount="' . count($sharedStrings) . '">' . $siXml . '</sst>');
            $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>' . $rowsXml . '</sheetData></worksheet>');
            $zip->close();

            $uploaded = new UploadedFile(
                $tmpXlsxPath,
                'full_rows.xlsx',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                null,
                true
            );

            $previewRes = $this->actingAs($admin)->post('/admin/podes/preview-excel', [
                'excel_file' => $uploaded,
            ], ['Accept' => 'application/json']);

            $previewRes->assertStatus(200)
                ->assertJsonPath('success', true)
                ->assertJsonPath('total_rows', 20)
                ->assertJsonCount(20, 'preview_rows')
                ->assertJsonPath('columns.0.label', 'Nama Desa')
                ->assertJsonPath('columns.1.label', 'Nilai Indikator')
                ->assertJsonPath('preview_rows.19.values.A', 'Desa Contoh 20')
                ->assertJsonPath('preview_rows.19.values.B', '200');

            $uploadToken = $previewRes->json('upload_token');
        } finally {
            if (file_exists($tmpXlsxPath)) {
                @unlink($tmpXlsxPath);
            }
            if ($uploadToken) {
                $tmpStored = storage_path('app/podes_tmp/' . $uploadToken . '.xlsx');
                if (file_exists($tmpStored)) {
                    @unlink($tmpStored);
                }
            }
        }
    }

    public function test_admin_podes_workspace_has_year_dropdown_and_can_update_period(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@bps.go.id',
            'role' => 'admin',
        ]);

        $periodFile = database_path('data/podes_period_setting.json');
        $hadOriginal = file_exists($periodFile);
        $originalContent = $hadOriginal ? file_get_contents($periodFile) : null;

        try {
            $page = $this->actingAs($admin)->get('/admin');
            $page->assertStatus(200)
                ->assertSee('id="podesSelectPeriode"', false)
                ->assertSee('list-group list-group-flush border rounded-3 overflow-hidden mb-4" id="formInputsContainer"', false)
                ->assertDontSee('id="summarySidebarDesa"', false)
                ->assertDontSee('id="modeBtnMatrix"', false)
                ->assertDontSee('id="modeBtnChart"', false)
                ->assertDontSee('id="modeBtnMonitoring"', false)
                ->assertSee('PODES 2024-2025', false)
                ->assertSee('PODES 2025-2026', false);

            $res = $this->actingAs($admin)->postJson('/admin/podes/set-periode', [
                'period' => 'PODES 2026',
            ]);

            $res->assertStatus(200)
                ->assertJsonPath('success', true)
                ->assertJsonPath('active_period', 'PODES 2026');

            $updatedPage = $this->actingAs($admin)->get('/admin');
            $updatedPage->assertStatus(200)
                ->assertSee('<option value="PODES 2026" selected>', false);
        } finally {
            if ($hadOriginal && $originalContent !== null) {
                file_put_contents($periodFile, $originalContent);
            } elseif (!$hadOriginal && file_exists($periodFile)) {
                @unlink($periodFile);
            }
        }
    }

    public function test_admin_can_download_xlsx_template_for_each_podes_file_and_preview_it(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@bps.go.id',
            'role' => 'admin',
        ]);

        $page = $this->actingAs($admin)->get('/admin');
        $page->assertStatus(200)
            ->assertSee('id="btnDropdownTemplatePodes"', false)
            ->assertSee('id="templatePodesModuleSelect"', false)
            ->assertSee('id="btnDownloadExcelTemplate"', false)
            ->assertSee('Template Tiap File (.xlsx)', false)
            ->assertSee('KETERANGAN UMUM DESA.xlsx', false)
            ->assertSee('KEPENDUDUKAN.xlsx', false);

        $notFound = $this->actingAs($admin)->getJson('/admin/podes/template?module=TIDAK_ADA.xlsx');
        $notFound->assertStatus(404);

        $res = $this->actingAs($admin)->get('/admin/podes/template?module=' . urlencode('KETERANGAN UMUM DESA.xlsx'));
        $res->assertStatus(200);
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $res->headers->get('content-type')
        );

        $tmpTemplateCopy = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'downloaded_tpl_' . uniqid() . '.xlsx';
        $uploadToken = null;

        try {
            $downloadedFile = $res->baseResponse->getFile();
            $this->assertTrue(copy($downloadedFile->getPathname(), $tmpTemplateCopy));

            $uploaded = new UploadedFile(
                $tmpTemplateCopy,
                'TEMPLATE_KETERANGAN_UMUM_DESA.xlsx',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                null,
                true
            );

            $previewRes = $this->actingAs($admin)->post('/admin/podes/preview-excel', [
                'excel_file' => $uploaded,
            ], ['Accept' => 'application/json']);

            $previewRes->assertStatus(200)
                ->assertJsonPath('success', true)
                ->assertJsonPath('selected_sheet', '1.1')
                ->assertJsonPath('suggested_key_col', 'A')
                ->assertJsonPath('columns.0.label', 'Nama Desa / Kecamatan')
                ->assertJsonPath('columns.1.col', 'B');

            $this->assertGreaterThan(100, (int) $previewRes->json('total_rows'));
            $this->assertCount(5, $previewRes->json('sheets'));
            $uploadToken = $previewRes->json('upload_token');
        } finally {
            if (file_exists($tmpTemplateCopy)) {
                @unlink($tmpTemplateCopy);
            }
            if ($uploadToken) {
                $tmpStored = storage_path('app/podes_tmp/' . $uploadToken . '.xlsx');
                if (file_exists($tmpStored)) {
                    @unlink($tmpStored);
                }
            }
        }
    }

    public function test_admin_can_upload_replace_and_reset_custom_template_per_podes_file(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@bps.go.id',
            'role' => 'admin',
        ]);
        $operator = User::factory()->create([
            'email' => 'op.pitulua@descan.bps.go.id',
            'role' => 'operator_desa',
            'kecamatan' => 'LASUSUA',
            'desa' => 'PITULUA',
        ]);

        $page = $this->actingAs($admin)->get('/admin');
        $page->assertStatus(200)
            ->assertDontSee('id="aggPreviewTotalPenduduk"', false)
            ->assertSee('id="modalManagePodesTemplates"', false)
            ->assertSee('id="btnOpenManageTemplatesModal"', false)
            ->assertSee('id="btnOpenManageTemplatesFromUpload"', false);

        $tplDir = storage_path('app/podes_templates');
        $manifestPath = $tplDir . DIRECTORY_SEPARATOR . 'manifest.json';
        $hadManifest = file_exists($manifestPath);
        $origManifest = $hadManifest ? file_get_contents($manifestPath) : null;
        $tmpXlsxPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'custom_tpl_' . uniqid() . '.xlsx';

        try {
            $zip = new \ZipArchive();
            $this->assertTrue($zip->open($tmpXlsxPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === true);
            $zip->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/></Types>');
            $zip->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
            $zip->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="TemplateKhusus21" sheetId="1" r:id="rId1"/></sheets></workbook>');
            $zip->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/></Relationships>');
            $zip->addFromString('xl/sharedStrings.xml', '<?xml version="1.0" encoding="UTF-8"?><sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="2" uniqueCount="2"><si><t>TEMPLATE KHUSUS KEPENDUDUKAN</t></si><si><t>Nama Desa</t></si></sst>');
            $zip->addFromString('xl/worksheets/sheet1.xml', '<?xml version="1.0" encoding="UTF-8"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData><row r="1"><c r="A1" t="s"><v>0</v></c><c r="B1" t="s"><v>1</v></c></row></sheetData></worksheet>');
            $zip->close();

            $uploadedFile = new UploadedFile(
                $tmpXlsxPath,
                'custom_kependudukan_tpl.xlsx',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                null,
                true
            );

            $forbiddenRes = $this->actingAs($operator)->post('/admin/podes/upload-template', [
                'module' => 'KEPENDUDUKAN.xlsx',
                'template_file' => $uploadedFile,
            ], ['Accept' => 'application/json']);
            $forbiddenRes->assertStatus(403);

            $uploadRes = $this->actingAs($admin)->post('/admin/podes/upload-template', [
                'module' => 'KEPENDUDUKAN.xlsx',
                'template_file' => $uploadedFile,
            ], ['Accept' => 'application/json']);

            $uploadRes->assertStatus(200)
                ->assertJsonPath('success', true)
                ->assertJsonPath('module', 'KEPENDUDUKAN.xlsx')
                ->assertJsonPath('template.has_custom', true)
                ->assertJsonPath('template.original_name', 'custom_kependudukan_tpl.xlsx');

            $listRes = $this->actingAs($admin)->getJson('/admin/podes/templates');
            $listRes->assertStatus(200)
                ->assertJsonPath('success', true);
            $kependudukanEntry = collect($listRes->json('templates'))->firstWhere('file', 'KEPENDUDUKAN.xlsx');
            $this->assertNotNull($kependudukanEntry);
            $this->assertTrue($kependudukanEntry['has_custom']);
            $this->assertSame('custom_kependudukan_tpl.xlsx', $kependudukanEntry['original_name']);

            $dlRes = $this->actingAs($admin)->get('/admin/podes/template?module=' . urlencode('KEPENDUDUKAN.xlsx'));
            $dlRes->assertStatus(200);
            $dlZip = new \ZipArchive();
            $this->assertTrue($dlZip->open($dlRes->baseResponse->getFile()->getPathname()) === true);
            $wbXml = (string) $dlZip->getFromName('xl/workbook.xml');
            $dlZip->close();
            $this->assertStringContainsString('TemplateKhusus21', $wbXml);

            $delRes = $this->actingAs($admin)->deleteJson('/admin/podes/template?module=' . urlencode('KEPENDUDUKAN.xlsx'));
            $delRes->assertStatus(200)
                ->assertJsonPath('success', true);

            $listAfter = $this->actingAs($admin)->getJson('/admin/podes/templates');
            $entryAfter = collect($listAfter->json('templates'))->firstWhere('file', 'KEPENDUDUKAN.xlsx');
            $this->assertFalse($entryAfter['has_custom']);
        } finally {
            if (file_exists($tmpXlsxPath)) {
                @unlink($tmpXlsxPath);
            }
            $storedCustom = $tplDir . DIRECTORY_SEPARATOR . 'tpl_' . substr(sha1('KEPENDUDUKAN.xlsx'), 0, 16) . '.xlsx';
            if (file_exists($storedCustom)) {
                @unlink($storedCustom);
            }
            if ($hadManifest && $origManifest !== null) {
                file_put_contents($manifestPath, $origManifest);
            } elseif (!$hadManifest && file_exists($manifestPath)) {
                @unlink($manifestPath);
            }
        }
    }

    public function test_portal_aggregate_summary_auto_updates_when_podes_values_change(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@bps.go.id',
            'role' => 'admin',
        ]);

        $allTablesPath = database_path('data/podes_all_tables.json');
        $portalJsonPath = public_path('data/podes_kolut_complete_2025.json');
        $portalJsPath = public_path('data/podes_kolut_complete_2025.js');

        $origAllTables = file_exists($allTablesPath) ? file_get_contents($allTablesPath) : null;
        $origPortalJson = file_exists($portalJsonPath) ? file_get_contents($portalJsonPath) : null;
        $origPortalJs = file_exists($portalJsPath) ? file_get_contents($portalJsPath) : null;

        try {
            $beforeRes = $this->actingAs($admin)->getJson('/admin/portal-agregat/summary');
            $beforeRes->assertStatus(200)
                ->assertJsonPath('success', true)
                ->assertJsonStructure([
                    'success',
                    'aggregate' => [
                        'is_custom',
                        'defaults' => [
                            'total_penduduk',
                            'total_penduduk_l',
                            'total_penduduk_p',
                            'kepadatan_rata',
                            'total_kecamatan',
                            'total_desa',
                            'rasio_jenis_kelamin',
                            'total_imk',
                            'rasio_listrik',
                            'total_pln_kk',
                        ],
                        'meta' => [
                            'total_non_pln_kk',
                            'total_tanpa_listrik_kk',
                        ],
                    ],
                ]);

            $initialImk = (int) $beforeRes->json('aggregate.defaults.total_imk');

            $tableRes = $this->actingAs($admin)->getJson('/admin/podes/table-data?module=' . urlencode('SARANA EKONOMI DAN INDUSTRI.xlsx') . '&table=5.6&kecamatan=LASUSUA&desa=PITULUA');
            $tableRes->assertStatus(200);
            $oldPituluaImk = (int) round((float) str_replace(',', '.', (string) $tableRes->json('desa_row.values.B')));
            $newPituluaImk = $oldPituluaImk + 15;

            $saveRes = $this->actingAs($admin)->postJson('/admin/podes/save', [
                'module' => 'SARANA EKONOMI DAN INDUSTRI.xlsx',
                'table' => '5.6',
                'kecamatan' => 'LASUSUA',
                'desa' => 'PITULUA',
                'values' => [
                    'B' => (string) $newPituluaImk,
                ],
            ]);

            $saveRes->assertStatus(200)
                ->assertJsonPath('success', true)
                ->assertJsonPath('portal_aggregate.defaults.total_imk', $initialImk + 15);

            $afterRes = $this->actingAs($admin)->getJson('/admin/portal-agregat/summary');
            $afterRes->assertStatus(200)
                ->assertJsonPath('aggregate.defaults.total_imk', $initialImk + 15);
        } finally {
            if ($origAllTables !== null) {
                file_put_contents($allTablesPath, $origAllTables);
            }
            if ($origPortalJson !== null) {
                file_put_contents($portalJsonPath, $origPortalJson);
            }
            if ($origPortalJs !== null) {
                file_put_contents($portalJsPath, $origPortalJs);
            }
        }
    }
}

