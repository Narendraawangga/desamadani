<?php

namespace App\Http\Controllers;

use App\Models\DescanGaleriItem;
use App\Models\DescanGuidebook;
use App\Models\DescanMedia;
use App\Models\DescanMikrolearningProgress;
use App\Models\DescanPublicContent;
use App\Models\DescanVillage;
use App\Models\DescanVillageProfile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdminController extends Controller
{
    /**
     * Render DESCAN BPS Admin workspace (restricted from village operators).
     */
    public function descanBps()
    {
        $user = Auth::user();
        if ($user instanceof User && $user->isOperatorDesa()) {
            return redirect('/descan/operator?desa=' . ($user->desaSlug() ?? 'kamisi'));
        }

        return view('desacan-admin', [
            'lockedDesaSlug' => null,
        ]);
    }

    /**
     * Render Master Admin Desa Cantik workspace (supports BPS admin & village operator).
     */
    /**
     * Normalize any village slug or alias to one of the 6 canonical DESCAN village slugs.
     */
    /**
     * Load active DESCAN village registry from descan_villages (with baseline auto-seed).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function getDescanVillageRegistry(): array
    {
        if (Schema::hasTable('descan_villages')) {
            DescanVillage::seedBaselineIfEmpty();
            $rows = DescanVillage::where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
            if ($rows->isNotEmpty()) {
                $registry = [];
                foreach ($rows as $row) {
                    $registry[$row->slug] = [
                        'slug' => $row->slug,
                        'key' => $row->slug,
                        'name' => $row->name,
                        'label' => $row->name,
                        'kecamatan' => strtoupper((string) $row->kecamatan),
                        'year' => (int) ($row->year ?: 2027),
                        'pillar' => $row->pillar ?: ('Desa Binaan • Kec. ' . ucwords(strtolower((string) $row->kecamatan))),
                        'description' => (string) ($row->description ?? ''),
                        'hero_image' => $row->hero_image ?: '/images/desa/kamisi.jpg',
                    ];
                }
                return $registry;
            }
        }

        $fallback = [];
        foreach (DescanVillage::baselineDefaults() as $item) {
            $fallback[$item['slug']] = [
                'slug' => $item['slug'],
                'key' => $item['slug'],
                'name' => $item['name'],
                'label' => $item['name'],
                'kecamatan' => $item['kecamatan'],
                'year' => $item['year'],
                'pillar' => $item['pillar'],
                'description' => $item['description'],
                'hero_image' => $item['hero_image'],
            ];
        }
        return $fallback;
    }

    /**
     * Build a default editorial catalog entry for dynamically added villages.
     *
     * @return array<string, mixed>
     */
    private static function buildDynamicVillageCatalogEntry(string $key): array
    {
        $reg = self::getDescanVillageRegistry();
        $meta = $reg[$key] ?? null;
        $name = (string) ($meta['name'] ?? ('Desa ' . ucfirst($key)));
        $kecTitle = ucwords(strtolower((string) ($meta['kecamatan'] ?? 'Kolaka Utara')));
        $heroImg = (string) ($meta['hero_image'] ?? '/images/desa/kamisi.jpg');
        $desc = (string) ($meta['description'] ?? "Profil resmi {$name}, Kecamatan {$kecTitle}, Kabupaten Kolaka Utara dalam Program Desa Cinta Statistik (Desa Cantik).");

        return [
            'title' => $name,
            'title_line_1' => strtoupper(str_starts_with(strtolower($name), 'kelurahan') ? 'KELURAHAN' : 'DESA'),
            'title_line_2' => strtoupper(preg_replace('/^(desa|kelurahan)\s+/i', '', $name)),
            'kecamatan' => $kecTitle,
            'tagline_categories' => ['Desa Cantik', 'Satu Data', $kecTitle],
            'hero_image' => $heroImg,
            'intro' => $desc,
            'col_intro' => $desc,
            'col_place' => "Kantor {$name}, Kecamatan {$kecTitle}.",
            'fallback_penduduk' => 1200,
            'fallback_kk' => 300,
            'fallback_ikm' => 10,
            'fallback_luas' => '12,00 km²',
            'fallback_komoditas' => 'Perkebunan & Pertanian',
            'lat' => -3.411,
            'lng' => 121.003,
            'explore_heading' => 'PESONA ' . strtoupper($name),
            'explore_desc' => $desc,
            'explore_bg' => $heroImg,
            'featured_places' => [],
            'previews' => [],
        ];
    }

    private function resolveCanonicalDescanSlug(?string $rawSlug, string $fallback = 'kamisi'): string
    {
        $clean = strtolower(preg_replace('/[\s\-_]+/', '', (string) ($rawSlug ?? '')));
        $aliasMap = [
            'kalukaluku' => 'kamisi',
            'cijati' => 'kamisi',
            'awo' => 'koroha',
            'sukamaju' => 'koroha',
            'mekarwangi' => 'malamala',
            'lametuna' => 'lapolu',
            'tegalasri' => 'lapolu',
            'sawangaoha' => 'tanggeawo',
            'harapan' => 'tanggeawo',
            'mattirowalie' => 'mattirobulu',
            'lestari' => 'mattirobulu',
        ];
        $resolved = $aliasMap[$clean] ?? $clean;
        $valid = array_keys(self::getDescanVillageRegistry());

        return in_array($resolved, $valid, true) ? $resolved : $fallback;
    }

    public function descanAdmin()
    {
        $user = Auth::user();
        if (!($user instanceof User)) {
            return redirect('/descan/login')
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
        }

        $lockedDesaSlug = null;
        $isAgentDesa = false;
        $roleFolder = 'master-admin-bps';

        if ($user->isOperatorDesa() || $user->isAgentDesa()) {
            $isAgentDesa = $user->isAgentDesa();
            $roleFolder = $isAgentDesa ? 'agent-desa' : 'admin-desa';
            $lockedDesaSlug = $user->desaSlug() ?? 'kamisi';
            $requested = strtolower(preg_replace('/[\s\-]+/', '', (string) request('desa', $lockedDesaSlug)));
            $defaultTab = $isAgentDesa ? 'mikrolearning' : 'profile';
            if ($requested !== '' && $requested !== $lockedDesaSlug) {
                return redirect('/descan/admin?desa=' . $lockedDesaSlug . '&tab=' . $defaultTab);
            }
        }

        $resolvedSlug = $this->resolveCanonicalDescanSlug($lockedDesaSlug ?? request('desa', 'kamisi'));
        $targetView = "desa-cantik.{$resolvedSlug}.{$roleFolder}.index";
        $viewName = view()->exists($targetView) ? $targetView : 'desacan-admin';

        return response()->view($viewName, [
            'lockedDesaSlug' => $lockedDesaSlug,
            'isAgentDesa' => $isAgentDesa,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
          ->header('Pragma', 'no-cache')
          ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }

    /**
     * Render a dedicated per-village and per-role panel route (/desa-cantik/{slug}/{roleFolder}).
     */
    public function descanRolePanel(string $slug, string $roleFolder)
    {
        $user = Auth::user();
        if (!($user instanceof User)) {
            return redirect('/descan/login')
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
                ->header('Pragma', 'no-cache')
                ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
        }

        $allowedRoles = ['master-admin-bps', 'admin-desa', 'agent-desa'];
        if (!in_array($roleFolder, $allowedRoles, true)) {
            $roleFolder = 'master-admin-bps';
        }

        $resolvedSlug = $this->resolveCanonicalDescanSlug($slug);
        $lockedDesaSlug = null;
        $isAgentDesa = false;

        if ($user->isAgentDesa()) {
            $ownSlug = $user->desaSlug() ?? 'kamisi';
            if ($roleFolder !== 'agent-desa' || $resolvedSlug !== $ownSlug) {
                return redirect("/desa-cantik/{$ownSlug}/agent-desa");
            }
            $lockedDesaSlug = $ownSlug;
            $isAgentDesa = true;
        } elseif ($user->isOperatorDesa()) {
            $ownSlug = $user->desaSlug() ?? 'kamisi';
            if ($roleFolder !== 'admin-desa' || $resolvedSlug !== $ownSlug) {
                return redirect("/desa-cantik/{$ownSlug}/admin-desa");
            }
            $lockedDesaSlug = $ownSlug;
            $isAgentDesa = false;
        } elseif ($roleFolder === 'agent-desa') {
            $isAgentDesa = true;
            $lockedDesaSlug = $resolvedSlug;
        } elseif ($roleFolder === 'admin-desa') {
            $isAgentDesa = false;
            $lockedDesaSlug = $resolvedSlug;
        }

        $targetView = "desa-cantik.{$resolvedSlug}.{$roleFolder}.index";
        $viewName = view()->exists($targetView) ? $targetView : 'desacan-admin';

        return response()->view($viewName, [
            'lockedDesaSlug' => $lockedDesaSlug,
            'isAgentDesa' => $isAgentDesa,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
          ->header('Pragma', 'no-cache')
          ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }

    /**
     * Render DESCAN village menu (locks logged-in operator_desa / agen_desa to their own village).
     */
    public function descanMenu(?string $slug = null)
    {
        $user = Auth::user();
        $lockedDesaSlug = null;

        if ($user instanceof User && $user->isVillageScopedDescanRole()) {
            $lockedDesaSlug = $user->desaSlug() ?? 'kamisi';
            $requested = strtolower(preg_replace('/[\s\-]+/', '', (string) ($slug ?? request('desa', $lockedDesaSlug))));
            if ($requested !== '' && $requested !== $lockedDesaSlug) {
                return redirect('/descan/operator?desa=' . $lockedDesaSlug);
            }
        }

        $resolvedSlug = $this->resolveCanonicalDescanSlug($slug ?? request('desa', $lockedDesaSlug ?? 'kamisi'), $lockedDesaSlug ?? 'kamisi');
        $villageView = "desa-cantik.{$resolvedSlug}.publik.index";
        if (view()->exists($villageView)) {
            return view($villageView, [
                'lockedDesaSlug' => $lockedDesaSlug,
            ]);
        }

        $reg = self::getDescanVillageRegistry();
        $meta = $reg[$resolvedSlug] ?? null;

        return view('desacan-menu', [
            'lockedDesaSlug' => $lockedDesaSlug,
            'initialDesaSlug' => $resolvedSlug,
            'initialDesaTitle' => strtoupper((string) ($meta['name'] ?? ('DESA ' . $resolvedSlug))),
            'initialDesaKecamatan' => ucwords(strtolower((string) ($meta['kecamatan'] ?? 'Kolaka Utara'))),
        ]);
    }

    /**
     * Display the Executive Admin Dashboard for Desa Madani.
     */
    public function index()
    {
        $admin = Auth::user();

        // Admin Desa Cantik (BPS) dikhususkan ke portal DESCAN BPS,
        // sedangkan Operator 6 Desa DESCAN hanya mengakses desanya sendiri.
        if ($admin instanceof User) {
            if ($admin->isAdminBps()) {
                return redirect('/descan/bps');
            }

            if ($admin->isAgentDesa()) {
                return redirect('/descan/admin?desa=' . ($admin->desaSlug() ?? 'kamisi') . '&tab=mikrolearning');
            }

            if ($admin->isOperatorDesa()) {
                return redirect('/descan/admin?desa=' . ($admin->desaSlug() ?? 'kamisi') . '&tab=profile');
            }
        }

        // 1. Load Enriched Podes Master Data (merged with PODES 2025 portal aggregates & images)
        $kecamatanList = self::getEnrichedKecamatanList();
        $flatDesaList = [];
        $stats = [
            'total_kecamatan' => count($kecamatanList),
            'total_desa' => 0,
            'mandiri_count' => 0,
            'maju_count' => 0,
            'berkembang_count' => 0,
            'komoditas_summary' => [],
        ];

        foreach ($kecamatanList as $kec) {
            $desaList = $kec['desaList'] ?? $kec['desa_list'] ?? [];
            foreach ($desaList as $desa) {
                $stats['total_desa']++;
                $status = strtolower($desa['status'] ?? ($kec['status_ipd'] ?? ''));

                if (str_contains($status, 'mandiri')) {
                    $stats['mandiri_count']++;
                } elseif (str_contains($status, 'maju')) {
                    $stats['maju_count']++;
                } else {
                    $stats['berkembang_count']++;
                }

                $flatDesaList[] = [
                    'kode_kec' => $kec['kode'] ?? '',
                    'nama_kec' => $kec['nama'] ?? '',
                    'nama_desa' => $desa['nama'] ?? '-',
                    'ipd' => $desa['ipd'] ?? $kec['ipd'] ?? 70,
                    'status' => $desa['status'] ?? $kec['status_ipd'] ?? 'Berkembang',
                    'komoditas' => $desa['komoditas'] ?? $kec['komoditas'] ?? 'Kakao, Cengkeh',
                    'faskes' => $desa['faskes'] ?? 'Pustu/Poskesdes',
                    'listrik' => $desa['listrik'] ?? 'PLN 24 Jam',
                    'sinyal' => $desa['sinyal'] ?? '4G Telkomsel',
                    'lat' => $desa['lat'] ?? $kec['lat'] ?? -3.5,
                    'lng' => $desa['lng'] ?? $kec['lng'] ?? 120.9,
                ];
            }
        }

        // Collect existing Kecamatan image paths for quick picker
        $kecamatanGallery = self::getKecamatanImageGallery();

        // 2. Load PODES Catalog (11 modules and all monitored variables)
        $catalogFile = database_path('data/podes_catalog.json');
        $podesCatalog = file_exists($catalogFile) ? json_decode(file_get_contents($catalogFile), true) : [];

        // 3. Load System Users
        $users = User::latest()->get();

        // 4. Data dashboard Desa Cantik (DESCAN)
        $descan = $this->buildDescanData($admin, $kecamatanList);
        $descanMonografi = \App\Models\DesaCantikMonografi::getAllDesa();

        // 5. Data Ringkasan Agregat Kabupaten (/portal/agregat & /portal)
        $portalAggregate = self::getPortalAggregateSummary($kecamatanList);
        $periodSettings = self::getPodesPeriodSettings();
        $podesPeriode = $periodSettings['active_period'];
        $availablePodesPeriods = $periodSettings['available_periods'];

        // 6. Galeri Desa Cantik (/descan) & Section Beranda (/portal)
        $descanGaleriList = self::getDescanGalleryItems();
        $descanGaleriImagePicker = self::getDescanGalleryPickerImages();
        $portalShowcaseList = self::getPortalShowcaseItems();

        // 7. Ringkasan Tingkat Kelengkapan Data Input PODES
        $podesCompleteness = self::computePodesCompleteness();

        return view('admin.dashboard', compact(
            'admin',
            'stats',
            'kecamatanList',
            'kecamatanGallery',
            'flatDesaList',
            'podesCatalog',
            'users',
            'descan',
            'descanMonografi',
            'portalAggregate',
            'podesPeriode',
            'availablePodesPeriods',
            'descanGaleriList',
            'descanGaleriImagePicker',
            'portalShowcaseList',
            'podesCompleteness'
        ));
    }

    /**
     * Compute real cell-level completeness stats from database/data/podes_all_tables.json.
     *
     * @return array<string, mixed>
     */
    private static function computePodesCompleteness(): array
    {
        $path = database_path('data/podes_all_tables.json');
        $raw = file_exists($path) ? json_decode((string) file_get_contents($path), true) : [];
        if (!is_array($raw)) {
            $raw = [];
        }

        $totalModules = count($raw);
        $totalTables = 0;
        $filledTables = 0;
        $completeTables = 0;
        $totalCells = 0;
        $filledCells = 0;
        $byModule = [];
        $allTables = [];

        foreach ($raw as $moduleName => $sheets) {
            if (!is_array($sheets)) {
                continue;
            }
            $modTables = 0;
            $modTotalCells = 0;
            $modFilledCells = 0;

            foreach ($sheets as $sheetKey => $sheetData) {
                if (!is_array($sheetData)) {
                    continue;
                }
                $columns = is_array($sheetData['columns'] ?? null) ? $sheetData['columns'] : [];
                $rows = is_array($sheetData['rows'] ?? null) ? $sheetData['rows'] : [];
                $dataRows = array_values(array_filter($rows, fn ($r) => is_array($r) && empty($r['is_total'])));

                $tableTotal = count($dataRows) * count($columns);
                $tableFilled = 0;

                foreach ($dataRows as $r) {
                    $vals = is_array($r['values'] ?? null) ? $r['values'] : [];
                    foreach ($columns as $colMeta) {
                        $colKey = (string) ($colMeta['col'] ?? '');
                        if ($colKey === '') {
                            continue;
                        }
                        $cell = trim((string) ($vals[$colKey] ?? ''));
                        if ($cell !== '' && $cell !== '-' && $cell !== '−') {
                            $tableFilled++;
                        }
                    }
                }

                $tablePct = $tableTotal > 0 ? round(($tableFilled / $tableTotal) * 100, 1) : 0.0;
                $totalTables++;
                $modTables++;
                $totalCells += $tableTotal;
                $filledCells += $tableFilled;
                $modTotalCells += $tableTotal;
                $modFilledCells += $tableFilled;

                if ($tableFilled > 0) {
                    $filledTables++;
                }
                if ($tablePct >= 90.0) {
                    $completeTables++;
                }

                $cleanTitle = preg_replace('/^(?:Tabel\s*)?[0-9]+(?:\.[0-9]+)*\s*[:.\-–]?\s*/i', '', (string) ($sheetData['title'] ?? $sheetKey));
                $allTables[] = [
                    'module' => $moduleName,
                    'module_label' => str_replace(['.xlsx', '_'], ['', ' '], $moduleName),
                    'sheet' => (string) ($sheetData['sheet'] ?? $sheetKey),
                    'title' => trim($cleanTitle) ?: (string) $sheetKey,
                    'total_cells' => $tableTotal,
                    'filled_cells' => $tableFilled,
                    'pct' => $tablePct,
                ];
            }

            $byModule[] = [
                'module' => $moduleName,
                'label' => ucwords(strtolower(str_replace(['.xlsx', '_'], ['', ' '], $moduleName))),
                'table_count' => $modTables,
                'total_cells' => $modTotalCells,
                'filled_cells' => $modFilledCells,
                'pct' => $modTotalCells > 0 ? round(($modFilledCells / $modTotalCells) * 100, 1) : 0.0,
            ];
        }

        usort($allTables, fn (array $a, array $b) => $a['pct'] <=> $b['pct']);

        return [
            'total_modules' => $totalModules,
            'total_tables' => $totalTables,
            'filled_tables' => $filledTables,
            'complete_tables' => $completeTables,
            'total_cells' => $totalCells,
            'filled_cells' => $filledCells,
            'overall_pct' => $totalCells > 0 ? round(($filledCells / $totalCells) * 100, 1) : 0.0,
            'by_module' => $byModule,
            'incomplete_tables' => array_slice(array_values(array_filter($allTables, fn (array $t) => $t['pct'] < 100.0)), 0, 15),
        ];
    }

    /**
     * Get PODES Catalog list for public portal and admin workspace.
     */
    public function getPodesCatalog()
    {
        $catalogPath = database_path('data/podes_catalog.json');
        $catalog = file_exists($catalogPath) ? json_decode(file_get_contents($catalogPath), true) : [];
        return response()->json([
            'success' => true,
            'catalog' => $catalog,
        ]);
    }

    /**
     * Return live cell-level completeness stats for the Admin Dashboard tab.
     */
    public function getPodesCompletenessJson(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'completeness' => self::computePodesCompleteness(),
        ]);
    }

    /**
     * Get specific PODES table data for a chosen Desa & Kecamatan.
     */
    public function getPodesTableData(Request $request)
    {
        $module = $request->query('module', 'KETERANGAN UMUM DESA.xlsx');
        $table = $request->query('table', '1.1');
        $kecamatan = strtoupper($request->query('kecamatan', 'RANTEANGIN'));
        $desa = strtoupper($request->query('desa', ''));

        // If logged-in user is an Operator Desa, enforce their own wilayah
        $authUser = Auth::user();
        if ($authUser && $authUser->isOperatorDesa() && $authUser->desa) {
            $kecamatan = strtoupper($authUser->kecamatan);
            $desa = strtoupper($authUser->desa);
        }

        $dataPath = database_path('data/podes_all_tables.json');
        if (!file_exists($dataPath)) {
            return response()->json([
                'success' => false,
                'message' => 'Data PODES belum di-parse. Silakan sinkronkan terlebih dahulu.'
            ], 404);
        }

        $allData = json_decode(file_get_contents($dataPath), true) ?: [];
        $moduleData = $allData[$module] ?? null;
        if (!$moduleData || !isset($moduleData[$table])) {
            return response()->json([
                'success' => false,
                'message' => "Tabel {$table} pada modul {$module} tidak ditemukan."
            ], 404);
        }

        $tableData = $moduleData[$table];
        $columns = $tableData['columns'] ?? [];
        $rows = $tableData['rows'] ?? [];

        // Filter rows for the requested kecamatan
        $kecamatanRows = [];
        $desaRow = null;
        $cleanKecTarget = str_replace([' ', '-', '_'], '', $kecamatan);
        $cleanDesaTarget = preg_replace('/[\s\-_]+/', '', (string) preg_replace('/^(DESA|KELURAHAN)\s+/i', '', $desa));

        $isAllKec = empty($kecamatan) || $kecamatan === 'ALL';
        foreach ($rows as $r) {
            $rKec = strtoupper($r['kecamatan'] ?? '');
            $cleanRKec = str_replace([' ', '-', '_'], '', $rKec);
            if ($isAllKec || $cleanRKec === $cleanKecTarget || $rKec === $kecamatan) {
                $kecamatanRows[] = $r;
                $rDesa = strtoupper($r['desa'] ?? '');
                $cleanRDesa = preg_replace('/[\s\-_]+/', '', (string) preg_replace('/^(DESA|KELURAHAN)\s+/i', '', $rDesa));
                if (!$r['is_total'] && ($cleanRDesa === $cleanDesaTarget || $rDesa === $desa || empty($desa))) {
                    if (!$desaRow) {
                        $desaRow = $r;
                    }
                }
            }
        }

        // Load monitoring items for this module & table
        $catalogPath = database_path('data/podes_catalog.json');
        $monitoringItems = [];
        if (file_exists($catalogPath)) {
            $catalog = json_decode(file_get_contents($catalogPath), true) ?: [];
            foreach ($catalog as $cat) {
                if ($cat['file'] === $module) {
                    foreach ($cat['monitoring'] as $m) {
                        $mTabel = trim($m['tabel'] ?? '');
                        if ($mTabel === $table || empty($mTabel) || str_contains($mTabel, $table)) {
                            $monitoringItems[] = $m;
                        }
                    }
                    break;
                }
            }
        }

        return response()->json([
            'success' => true,
            'module' => $module,
            'table' => $table,
            'title' => $tableData['title'] ?? "Tabel {$table}",
            'columns' => $columns,
            'desa_row' => $desaRow,
            'kecamatan_rows' => $kecamatanRows,
            'all_rows' => $rows,
            'monitoring' => $monitoringItems,
        ]);
    }

    /**
     * Save modified PODES values for a specific Desa.
     */
    public function savePodesData(Request $request)
    {
        $validated = $request->validate([
            'module' => 'required|string',
            'table' => 'required|string',
            'kecamatan' => 'required|string',
            'desa' => 'required|string',
            'values' => 'required|array',
        ]);

        $module = $validated['module'];
        $table = $validated['table'];
        $kecamatan = strtoupper($validated['kecamatan']);
        $desa = strtoupper($validated['desa']);
        $newValues = $validated['values'];

        // Enforce lock for Operator Desa
        $authUser = Auth::user();
        if ($authUser && $authUser->isOperatorDesa() && $authUser->desa) {
            $kecamatan = strtoupper($authUser->kecamatan);
            $desa = strtoupper($authUser->desa);
        }

        $dataPath = database_path('data/podes_all_tables.json');
        if (!file_exists($dataPath)) {
            return response()->json(['success' => false, 'message' => 'File data tidak ditemukan.'], 404);
        }

        $allData = json_decode(file_get_contents($dataPath), true) ?: [];
        if (!isset($allData[$module][$table]['rows'])) {
            return response()->json(['success' => false, 'message' => 'Tabel tidak ditemukan.'], 404);
        }

        $found = false;
        $cleanKecTarget = str_replace([' ', '-', '_'], '', $kecamatan);
        $cleanDesaTarget = preg_replace('/[\s\-_]+/', '', (string) preg_replace('/^(DESA|KELURAHAN)\s+/i', '', $desa));

        foreach ($allData[$module][$table]['rows'] as &$r) {
            if (!empty($r['desa']) && !$r['is_total']) {
                $cleanRKec = str_replace([' ', '-', '_'], '', strtoupper($r['kecamatan'] ?? ''));
                $cleanRDesa = preg_replace('/[\s\-_]+/', '', (string) preg_replace('/^(DESA|KELURAHAN)\s+/i', '', strtoupper($r['desa'] ?? '')));
                if (($cleanRKec === $cleanKecTarget || strtoupper($r['kecamatan']) === $kecamatan) &&
                    ($cleanRDesa === $cleanDesaTarget || strtoupper($r['desa']) === $desa)) {
                    foreach ($newValues as $col => $val) {
                        $r['values'][$col] = (string) $val;
                    }
                    $found = true;
                    break;
                }
            }
        }

        if ($found) {
            file_put_contents($dataPath, json_encode($allData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            // Integrasi otomatis: sinkronkan langsung ke dataset publik /portal/peta
            $syncResult = $this->syncPodesToPortal($module, $table, $kecamatan, $desa, $newValues);

            return response()->json([
                'success' => true,
                'message' => "Data Tabel {$table} untuk Desa {$desa} (Kec. {$kecamatan}) berhasil diperbarui dan langsung disinkronkan ke /portal/peta!",
                'synced_to_portal' => $syncResult['success'] ?? true,
                'sync_detail' => $syncResult['message'] ?? '',
                'portal_aggregate' => self::getPortalAggregateSummary(),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => "Data untuk Desa {$desa} tidak ditemukan di tabel ini."
        ], 404);
    }

    /**
     * Tambahkan Sektor / Klaster PODES baru beserta tabel dan kolom awalnya.
     * Tersinkron otomatis ke Admin (podes_catalog.json) dan Portal Madani (podes_portal_catalog.json).
     */
    public function addPodesSector(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator yang diizinkan menambahkan sektor baru.',
            ], 403);
        }

        $validated = $request->validate([
            'sector_name' => 'required|string|max:120',
            'table_title' => 'required|string|max:180',
            'columns' => 'required|array|min:1|max:20',
            'columns.*.label' => 'required|string|max:140',
            'columns.*.type' => 'nullable|in:number,decimal,percent,text',
        ], [
            'sector_name.required' => 'Nama sektor wajib diisi.',
            'table_title.required' => 'Judul tabel / indikator wajib diisi.',
            'columns.required' => 'Minimal harus ada 1 kolom data.',
        ]);

        $sectorName = trim($validated['sector_name']);
        $tableTitle = trim($validated['table_title']);

        $allTablesPath = database_path('data/podes_all_tables.json');
        $catalogPath = database_path('data/podes_catalog.json');
        $portalCatalogPath = database_path('data/podes_portal_catalog.json');

        $allTables = file_exists($allTablesPath) ? (json_decode((string) file_get_contents($allTablesPath), true) ?: []) : [];
        $catalog = file_exists($catalogPath) ? (json_decode((string) file_get_contents($catalogPath), true) ?: []) : [];
        $portalCatalog = file_exists($portalCatalogPath) ? (json_decode((string) file_get_contents($portalCatalogPath), true) ?: []) : [];

        $slug = strtoupper(str_replace('-', '_', Str::slug($sectorName)));
        $moduleFile = $slug . '.xlsx';
        if (isset($allTables[$moduleFile])) {
            $moduleFile = $slug . '_' . time() . '.xlsx';
        }

        $sectorNum = count($catalog) + 1;
        $sheetId = $sectorNum . '.1';

        // Bangun daftar kolom (mulai huruf B, C, D, ...)
        $builtCols = [];
        $defaultValues = [];
        foreach ($validated['columns'] as $idx => $colInput) {
            $colLetter = $this->indexToExcelCol($idx + 1); // 1 => B, 2 => C, ...
            $colLabel = trim((string) $colInput['label']);
            $colType = in_array($colInput['type'] ?? 'number', ['number', 'decimal', 'percent', 'text'], true)
                ? (string) $colInput['type']
                : 'number';
            $builtCols[] = [
                'col' => $colLetter,
                'label' => $colLabel,
                'type' => $colType,
            ];
            $defaultValues[$colLetter] = $colType === 'number' ? '0' : '-';
        }

        // Ambil template baris kecamatan & desa dari tabel 1.1 agar seragam dengan 15 kecamatan & 133 desa
        $refRows = $allTables['KETERANGAN UMUM DESA.xlsx']['1.1']['rows'] ?? [];
        $newRows = [];
        foreach ($refRows as $r) {
            $newRows[] = [
                'kecamatan' => $r['kecamatan'] ?? '',
                'desa' => $r['desa'] ?? '',
                'is_total' => (bool) ($r['is_total'] ?? false),
                'values' => $defaultValues,
            ];
        }

        $allTables[$moduleFile] = [
            $sheetId => [
                'sheet' => $sheetId,
                'title' => $tableTitle,
                'columns' => $builtCols,
                'rows' => $newRows,
            ],
        ];

        $newCatalogEntry = [
            'file' => $moduleFile,
            'label' => $sectorName,
            'tables' => [
                [
                    'sheet' => $sheetId,
                    'title' => $tableTitle,
                    'total_rows' => count($newRows),
                ],
            ],
            'monitoring' => [],
        ];
        $catalog[] = $newCatalogEntry;

        $newPortalEntry = [
            'file' => $moduleFile,
            'label' => $sectorName,
            'icon' => 'bi-grid-1x2',
            'sheets' => [
                [
                    'sheet' => $sheetId,
                    'title' => $tableTitle,
                    'rawTitle' => $tableTitle,
                ],
            ],
        ];
        $portalCatalog[] = $newPortalEntry;

        file_put_contents($allTablesPath, json_encode($allTables, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        file_put_contents($catalogPath, json_encode($catalog, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        file_put_contents($portalCatalogPath, json_encode($portalCatalog, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json([
            'success' => true,
            'module' => $moduleFile,
            'sheet' => $sheetId,
            'sector_name' => $sectorName,
            'catalog_entry' => $newCatalogEntry,
            'message' => "Sektor baru \"{$sectorName}\" (Tabel {$sheetId}) berhasil ditambahkan & langsung tersinkron ke Portal Madani!",
        ]);
    }

    /**
     * Tambahkan Sub-Tabel baru ke dalam Sektor/Klaster PODES yang sedang aktif.
     * Tersinkron otomatis ke Admin (podes_catalog.json) dan Portal Madani (podes_portal_catalog.json).
     */
    public function addPodesSubTable(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator yang diizinkan menambahkan sub-tabel.',
            ], 403);
        }

        $validated = $request->validate([
            'module' => 'required|string',
            'table_title' => 'required|string|max:180',
            'columns' => 'required|array|min:1|max:20',
            'columns.*.label' => 'required|string|max:140',
            'columns.*.type' => 'nullable|in:number,decimal,percent,text',
        ], [
            'table_title.required' => 'Judul sub-tabel wajib diisi.',
            'columns.required' => 'Minimal harus ada 1 kolom data.',
        ]);

        $moduleFile = $validated['module'];
        $tableTitle = trim($validated['table_title']);

        $allTablesPath = database_path('data/podes_all_tables.json');
        $catalogPath = database_path('data/podes_catalog.json');
        $portalCatalogPath = database_path('data/podes_portal_catalog.json');

        $allTables = file_exists($allTablesPath) ? (json_decode((string) file_get_contents($allTablesPath), true) ?: []) : [];
        $catalog = file_exists($catalogPath) ? (json_decode((string) file_get_contents($catalogPath), true) ?: []) : [];
        $portalCatalog = file_exists($portalCatalogPath) ? (json_decode((string) file_get_contents($portalCatalogPath), true) ?: []) : [];

        if (!isset($allTables[$moduleFile]) || !is_array($allTables[$moduleFile])) {
            return response()->json(['success' => false, 'message' => 'Sektor/klaster tidak ditemukan.'], 404);
        }

        // Tentukan nomor sub-tabel berikutnya (misal 1.5 -> 1.6)
        $existingKeys = array_keys($allTables[$moduleFile]);
        $prefix = '1';
        $maxSub = 0;
        foreach ($existingKeys as $k) {
            if (preg_match('/^(\d+)\.(\d+)$/', (string) $k, $m)) {
                $prefix = $m[1];
                $maxSub = max($maxSub, (int) $m[2]);
            }
        }
        $newSheetId = $prefix . '.' . ($maxSub + 1);

        $builtCols = [];
        $defaultValues = [];
        foreach ($validated['columns'] as $idx => $colInput) {
            $colLetter = $this->indexToExcelCol($idx + 1);
            $colLabel = trim((string) $colInput['label']);
            $colType = in_array($colInput['type'] ?? 'number', ['number', 'decimal', 'percent', 'text'], true)
                ? (string) $colInput['type']
                : 'number';
            $builtCols[] = [
                'col' => $colLetter,
                'label' => $colLabel,
                'type' => $colType,
            ];
            $defaultValues[$colLetter] = $colType === 'text' ? '-' : '0';
        }

        $refRows = $allTables['KETERANGAN UMUM DESA.xlsx']['1.1']['rows'] ?? [];
        $newRows = [];
        foreach ($refRows as $r) {
            $newRows[] = [
                'kecamatan' => $r['kecamatan'] ?? '',
                'desa' => $r['desa'] ?? '',
                'is_total' => (bool) ($r['is_total'] ?? false),
                'values' => $defaultValues,
            ];
        }

        $allTables[$moduleFile][$newSheetId] = [
            'sheet' => $newSheetId,
            'title' => $tableTitle,
            'columns' => $builtCols,
            'rows' => $newRows,
        ];

        $newTableMeta = [
            'sheet' => $newSheetId,
            'title' => $tableTitle,
            'total_rows' => count($newRows),
        ];

        foreach ($catalog as &$catItem) {
            if (($catItem['file'] ?? '') === $moduleFile) {
                if (!isset($catItem['tables']) || !is_array($catItem['tables'])) {
                    $catItem['tables'] = [];
                }
                $catItem['tables'][] = $newTableMeta;
                break;
            }
        }
        unset($catItem);

        foreach ($portalCatalog as &$pItem) {
            if (($pItem['file'] ?? '') === $moduleFile) {
                if (!isset($pItem['sheets']) || !is_array($pItem['sheets'])) {
                    $pItem['sheets'] = [];
                }
                $pItem['sheets'][] = [
                    'sheet' => $newSheetId,
                    'title' => $tableTitle,
                    'rawTitle' => $tableTitle,
                ];
                break;
            }
        }
        unset($pItem);

        file_put_contents($allTablesPath, json_encode($allTables, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        file_put_contents($catalogPath, json_encode($catalog, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        file_put_contents($portalCatalogPath, json_encode($portalCatalog, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json([
            'success' => true,
            'module' => $moduleFile,
            'sheet' => $newSheetId,
            'table_meta' => $newTableMeta,
            'message' => "Sub-tabel baru \"{$tableTitle}\" (Tabel {$newSheetId}) berhasil ditambahkan & langsung tersinkron ke Portal Madani!",
        ]);
    }

    /**
     * Tambahkan kolom baru pada tabel PODES yang sedang aktif.
     */
    public function addPodesColumn(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator yang diizinkan menambahkan kolom.',
            ], 403);
        }

        $validated = $request->validate([
            'module' => 'required|string',
            'table' => 'required|string',
            'column_label' => 'required|string|max:140',
            'column_type' => 'nullable|in:number,decimal,percent,text',
            'default_value' => 'nullable|string|max:100',
        ], [
            'column_label.required' => 'Nama kolom wajib diisi.',
        ]);

        $module = $validated['module'];
        $table = $validated['table'];
        $colLabel = trim($validated['column_label']);
        $colType = in_array($validated['column_type'] ?? 'number', ['number', 'decimal', 'percent', 'text'], true)
            ? (string) $validated['column_type']
            : 'number';
        $defaultVal = trim((string) ($validated['default_value'] ?? ''));
        if ($defaultVal === '') {
            $defaultVal = $colType === 'text' ? '-' : '0';
        }

        $allTablesPath = database_path('data/podes_all_tables.json');
        if (!file_exists($allTablesPath)) {
            return response()->json(['success' => false, 'message' => 'Basis data PODES tidak ditemukan.'], 404);
        }

        $allTables = json_decode((string) file_get_contents($allTablesPath), true) ?: [];
        if (!isset($allTables[$module][$table])) {
            return response()->json(['success' => false, 'message' => 'Tabel tidak ditemukan.'], 404);
        }

        $cols = $allTables[$module][$table]['columns'] ?? [];
        $nextColLetter = $this->indexToExcelCol(count($cols) + 1);

        $cols[] = [
            'col' => $nextColLetter,
            'label' => $colLabel,
            'type' => $colType,
        ];
        $allTables[$module][$table]['columns'] = $cols;

        foreach ($allTables[$module][$table]['rows'] as &$r) {
            if (!isset($r['values']) || !is_array($r['values'])) {
                $r['values'] = [];
            }
            $r['values'][$nextColLetter] = $defaultVal;
        }
        unset($r);

        file_put_contents($allTablesPath, json_encode($allTables, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json([
            'success' => true,
            'col' => $nextColLetter,
            'label' => $colLabel,
            'message' => "Kolom \"{$colLabel}\" berhasil ditambahkan ke Tabel {$table} dan siap diisi & tampil di Analisis Madani!",
        ]);
    }

    /**
     * Hapus Sektor/Klaster PODES beserta seluruh sub-tabelnya.
     */
    public function deletePodesSector(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json(['success' => false, 'message' => 'Hanya Administrator yang diizinkan menghapus sektor.'], 403);
        }

        $module = (string) $request->input('module', '');
        $allTablesPath = database_path('data/podes_all_tables.json');
        $catalogPath = database_path('data/podes_catalog.json');
        $portalCatalogPath = database_path('data/podes_portal_catalog.json');

        $allTables = file_exists($allTablesPath) ? (json_decode((string) file_get_contents($allTablesPath), true) ?: []) : [];
        $catalog = file_exists($catalogPath) ? (json_decode((string) file_get_contents($catalogPath), true) ?: []) : [];
        $portalCatalog = file_exists($portalCatalogPath) ? (json_decode((string) file_get_contents($portalCatalogPath), true) ?: []) : [];

        if (count($catalog) <= 1) {
            return response()->json(['success' => false, 'message' => 'Minimal harus tersisa 1 sektor.'], 422);
        }

        unset($allTables[$module]);
        $catalog = array_values(array_filter($catalog, fn($c) => ($c['file'] ?? '') !== $module));
        $portalCatalog = array_values(array_filter($portalCatalog, fn($p) => ($p['file'] ?? '') !== $module));

        file_put_contents($allTablesPath, json_encode($allTables, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        file_put_contents($catalogPath, json_encode($catalog, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        file_put_contents($portalCatalogPath, json_encode($portalCatalog, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json([
            'success' => true,
            'next_module' => $catalog[0]['file'] ?? '',
            'next_table' => $catalog[0]['tables'][0]['sheet'] ?? '',
            'message' => 'Sektor berhasil dihapus & disinkronkan ke Portal Madani.',
        ]);
    }

    /**
     * Hapus Sub-Tabel dari Sektor/Klaster PODES aktif.
     */
    public function deletePodesSubTable(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json(['success' => false, 'message' => 'Hanya Administrator yang diizinkan menghapus sub-tabel.'], 403);
        }

        $module = (string) $request->input('module', '');
        $table = (string) $request->input('table', '');

        $allTablesPath = database_path('data/podes_all_tables.json');
        $catalogPath = database_path('data/podes_catalog.json');
        $portalCatalogPath = database_path('data/podes_portal_catalog.json');

        $allTables = file_exists($allTablesPath) ? (json_decode((string) file_get_contents($allTablesPath), true) ?: []) : [];
        $catalog = file_exists($catalogPath) ? (json_decode((string) file_get_contents($catalogPath), true) ?: []) : [];
        $portalCatalog = file_exists($portalCatalogPath) ? (json_decode((string) file_get_contents($portalCatalogPath), true) ?: []) : [];

        if (!isset($allTables[$module][$table])) {
            return response()->json(['success' => false, 'message' => 'Sub-tabel tidak ditemukan.'], 404);
        }
        if (count($allTables[$module]) <= 1) {
            return response()->json(['success' => false, 'message' => 'Minimal harus tersisa 1 sub-tabel dalam sektor ini. Gunakan Hapus Sektor jika ingin menghapus seluruh sektor.'], 422);
        }

        unset($allTables[$module][$table]);
        $nextTable = array_key_first($allTables[$module]) ?? '';

        foreach ($catalog as &$catItem) {
            if (($catItem['file'] ?? '') === $module) {
                $catItem['tables'] = array_values(array_filter($catItem['tables'] ?? [], fn($t) => ($t['sheet'] ?? '') !== $table));
                break;
            }
        }
        unset($catItem);

        foreach ($portalCatalog as &$pItem) {
            if (($pItem['file'] ?? '') === $module) {
                $pItem['sheets'] = array_values(array_filter($pItem['sheets'] ?? [], fn($s) => ($s['sheet'] ?? '') !== $table));
                break;
            }
        }
        unset($pItem);

        file_put_contents($allTablesPath, json_encode($allTables, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        file_put_contents($catalogPath, json_encode($catalog, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        file_put_contents($portalCatalogPath, json_encode($portalCatalog, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json([
            'success' => true,
            'next_table' => $nextTable,
            'message' => "Sub-tabel {$table} berhasil dihapus & disinkronkan ke Portal Madani.",
        ]);
    }

    /**
     * Hapus satu kolom dari Sub-Tabel PODES aktif.
     */
    public function deletePodesColumn(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json(['success' => false, 'message' => 'Hanya Administrator yang diizinkan menghapus kolom.'], 403);
        }

        $module = (string) $request->input('module', '');
        $table = (string) $request->input('table', '');
        $colKey = (string) $request->input('col', '');

        $allTablesPath = database_path('data/podes_all_tables.json');
        $allTables = file_exists($allTablesPath) ? (json_decode((string) file_get_contents($allTablesPath), true) ?: []) : [];

        if (!isset($allTables[$module][$table])) {
            return response()->json(['success' => false, 'message' => 'Tabel tidak ditemukan.'], 404);
        }

        $cols = $allTables[$module][$table]['columns'] ?? [];
        if (count($cols) <= 1) {
            return response()->json(['success' => false, 'message' => 'Minimal harus tersisa 1 kolom dalam tabel ini.'], 422);
        }

        $allTables[$module][$table]['columns'] = array_values(array_filter($cols, fn($c) => ($c['col'] ?? '') !== $colKey));
        foreach ($allTables[$module][$table]['rows'] as &$r) {
            if (isset($r['values'][$colKey])) {
                unset($r['values'][$colKey]);
            }
        }
        unset($r);

        file_put_contents($allTablesPath, json_encode($allTables, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json([
            'success' => true,
            'message' => "Kolom {$colKey} berhasil dihapus dari Tabel {$table}!",
        ]);
    }

    /**
     * Ubah nama Sektor/Klaster PODES aktif.
     */
    public function updatePodesSector(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json(['success' => false, 'message' => 'Hanya Administrator yang diizinkan mengubah sektor.'], 403);
        }

        $validated = $request->validate([
            'module' => 'required|string',
            'sector_name' => 'required|string|max:120',
        ]);

        $module = $validated['module'];
        $sectorName = trim($validated['sector_name']);

        $catalogPath = database_path('data/podes_catalog.json');
        $portalCatalogPath = database_path('data/podes_portal_catalog.json');
        $catalog = file_exists($catalogPath) ? (json_decode((string) file_get_contents($catalogPath), true) ?: []) : [];
        $portalCatalog = file_exists($portalCatalogPath) ? (json_decode((string) file_get_contents($portalCatalogPath), true) ?: []) : [];

        foreach ($catalog as &$c) {
            if (($c['file'] ?? '') === $module) {
                $c['label'] = $sectorName;
                break;
            }
        }
        unset($c);

        foreach ($portalCatalog as &$p) {
            if (($p['file'] ?? '') === $module) {
                $p['label'] = $sectorName;
                break;
            }
        }
        unset($p);

        file_put_contents($catalogPath, json_encode($catalog, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        file_put_contents($portalCatalogPath, json_encode($portalCatalog, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json([
            'success' => true,
            'sector_name' => $sectorName,
            'message' => "Nama sektor berhasil diubah menjadi \"{$sectorName}\"!",
        ]);
    }

    /**
     * Ubah judul Sub-Tabel PODES aktif.
     */
    public function updatePodesSubTable(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json(['success' => false, 'message' => 'Hanya Administrator yang diizinkan mengubah sub-tabel.'], 403);
        }

        $validated = $request->validate([
            'module' => 'required|string',
            'table' => 'required|string',
            'table_title' => 'required|string|max:180',
        ]);

        $module = $validated['module'];
        $table = $validated['table'];
        $title = trim($validated['table_title']);

        $allTablesPath = database_path('data/podes_all_tables.json');
        $catalogPath = database_path('data/podes_catalog.json');
        $portalCatalogPath = database_path('data/podes_portal_catalog.json');

        $allTables = file_exists($allTablesPath) ? (json_decode((string) file_get_contents($allTablesPath), true) ?: []) : [];
        $catalog = file_exists($catalogPath) ? (json_decode((string) file_get_contents($catalogPath), true) ?: []) : [];
        $portalCatalog = file_exists($portalCatalogPath) ? (json_decode((string) file_get_contents($portalCatalogPath), true) ?: []) : [];

        if (!isset($allTables[$module][$table])) {
            return response()->json(['success' => false, 'message' => 'Sub-tabel tidak ditemukan.'], 404);
        }

        $allTables[$module][$table]['title'] = $title;

        foreach ($catalog as &$c) {
            if (($c['file'] ?? '') === $module) {
                foreach ($c['tables'] as &$t) {
                    if (($t['sheet'] ?? '') === $table) {
                        $t['title'] = $title;
                        break;
                    }
                }
                unset($t);
                break;
            }
        }
        unset($c);

        foreach ($portalCatalog as &$p) {
            if (($p['file'] ?? '') === $module) {
                foreach ($p['sheets'] as &$s) {
                    if (($s['sheet'] ?? '') === $table) {
                        $s['title'] = $title;
                        $s['rawTitle'] = $title;
                        break;
                    }
                }
                unset($s);
                break;
            }
        }
        unset($p);

        file_put_contents($allTablesPath, json_encode($allTables, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        file_put_contents($catalogPath, json_encode($catalog, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        file_put_contents($portalCatalogPath, json_encode($portalCatalog, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json([
            'success' => true,
            'table_title' => $title,
            'message' => "Judul Sub-Tabel {$table} berhasil diperbarui!",
        ]);
    }

    /**
     * Ubah nama dan jenis kolom pada Sub-Tabel PODES aktif.
     */
    public function updatePodesColumn(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json(['success' => false, 'message' => 'Hanya Administrator yang diizinkan mengubah kolom.'], 403);
        }

        $validated = $request->validate([
            'module' => 'required|string',
            'table' => 'required|string',
            'col' => 'required|string',
            'column_label' => 'required|string|max:140',
            'column_type' => 'nullable|in:number,decimal,percent,text',
        ]);

        $module = $validated['module'];
        $table = $validated['table'];
        $colKey = $validated['col'];
        $colLabel = trim($validated['column_label']);
        $colType = in_array($validated['column_type'] ?? 'number', ['number', 'decimal', 'percent', 'text'], true)
            ? (string) $validated['column_type']
            : 'number';

        $allTablesPath = database_path('data/podes_all_tables.json');
        $allTables = file_exists($allTablesPath) ? (json_decode((string) file_get_contents($allTablesPath), true) ?: []) : [];

        if (!isset($allTables[$module][$table])) {
            return response()->json(['success' => false, 'message' => 'Tabel tidak ditemukan.'], 404);
        }

        $found = false;
        foreach ($allTables[$module][$table]['columns'] as &$c) {
            if (($c['col'] ?? '') === $colKey) {
                $c['label'] = $colLabel;
                $c['type'] = $colType;
                $found = true;
                break;
            }
        }
        unset($c);

        if (!$found) {
            return response()->json(['success' => false, 'message' => 'Kolom tidak ditemukan.'], 404);
        }

        file_put_contents($allTablesPath, json_encode($allTables, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json([
            'success' => true,
            'message' => "Kolom {$colKey} berhasil diperbarui menjadi \"{$colLabel}\"!",
        ]);
    }

    /**
     * Konversi indeks kolom (0 => A, 1 => B, ..., 26 => AA) menjadi huruf kolom Excel.
     */
    private function indexToExcelCol(int $index): string
    {
        $letter = '';
        $num = $index + 1;
        while ($num > 0) {
            $mod = ($num - 1) % 26;
            $letter = chr(65 + $mod) . $letter;
            $num = intdiv($num - $mod, 26);
        }
        return $letter;
    }

    /**
     * Luas wilayah resmi tiap kecamatan (km²) sesuai publikasi BPS Kolaka Utara.
     */
    private const KECAMATAN_OFFICIAL_AREA_KM2 = [
        'ranteangin' => 83.35,
        'lambai' => 97.97,
        'wawo' => 260.96,
        'lasusua' => 269.32,
        'katoi' => 144.49,
        'kodeoha' => 137.26,
        'tiwu' => 35.47,
        'ngapa' => 222.71,
        'watunohu' => 33.40,
        'pakue' => 150.68,
        'pakueutara' => 223.80,
        'pakuetengah' => 174.47,
        'batuputih' => 236.56,
        'porehu' => 571.60,
        'tolala' => 282.42,
    ];

    /**
     * Hitung luas wilayah fallback desa (km²) berdasarkan proporsi poligon resmi kecamatan.
     */
    private function computeDefaultDesaAreaKm2(string $kecamatan, string $desa): float
    {
        $cleanKec = strtolower(str_replace([' ', '-', '_'], '', $kecamatan));
        $kecBaseArea = self::KECAMATAN_OFFICIAL_AREA_KM2[$cleanKec] ?? 0.0;
        if ($kecBaseArea <= 0) {
            return 0.0;
        }

        $polyFile = public_path('data/kolut_desa_polygons.json');
        if (!file_exists($polyFile)) {
            return round($kecBaseArea, 2);
        }

        $geo = json_decode((string) file_get_contents($polyFile), true);
        $features = is_array($geo['features'] ?? null) ? $geo['features'] : [];
        $cleanDesa = strtolower(trim((string) preg_replace('/^(desa|kelurahan)\s+/i', '', $desa)));

        $totalPolyArea = 0.0;
        $targetPolyArea = 0.0;

        foreach ($features as $f) {
            $props = $f['properties'] ?? [];
            $fKec = strtolower(str_replace([' ', '-', '_'], '', (string) ($props['kecamatan'] ?? '')));
            if ($fKec !== $cleanKec) {
                continue;
            }
            $ring = ($f['geometry']['type'] ?? '') === 'Polygon' ? ($f['geometry']['coordinates'][0] ?? null) : null;
            if (!is_array($ring) || count($ring) < 3) {
                continue;
            }
            $a = 0.0;
            $n = count($ring);
            for ($i = 0; $i < $n - 1; $i++) {
                $a += ($ring[$i][0] * $ring[$i + 1][1]) - ($ring[$i + 1][0] * $ring[$i][1]);
            }
            $area = abs($a) / 2.0;
            $totalPolyArea += $area;

            $fDesa = strtolower(trim((string) preg_replace('/^(desa|kelurahan)\s+/i', '', (string) ($props['nama'] ?? ($props['desa'] ?? '')))));
            if ($fDesa === $cleanDesa) {
                $targetPolyArea = $area;
            }
        }

        if ($totalPolyArea > 0 && $targetPolyArea > 0) {
            return round($kecBaseArea * ($targetPolyArea / $totalPolyArea), 2);
        }

        return round($kecBaseArea, 2);
    }

    /**
     * Hitung total luas wilayah satu kecamatan (menggabungkan override kecamatan, override desa & fallback poligon).
     */
    private function computeKecamatanTotalAreaKm2(array $portalDesas, string $kecamatan, array $portalKecMap = []): float
    {
        $cleanKec = strtolower(str_replace([' ', '-', '_'], '', $kecamatan));
        foreach ($portalKecMap as $kKey => $kObj) {
            $cleanKKey = strtolower(str_replace([' ', '-', '_'], '', (string) $kKey));
            if ($cleanKKey === $cleanKec && (float) ($kObj['luas_km2'] ?? 0) > 0) {
                return round((float) $kObj['luas_km2'], 2);
            }
        }

        $sum = 0.0;
        $count = 0;

        foreach ($portalDesas as $d) {
            $dKec = strtolower(str_replace([' ', '-', '_'], '', (string) ($d['kecamatan'] ?? '')));
            if ($dKec !== $cleanKec) {
                continue;
            }
            $count++;
            $override = (float) ($d['demografi']['luas_km2'] ?? 0);
            $sum += $override > 0 ? $override : $this->computeDefaultDesaAreaKm2($kecamatan, (string) ($d['nama'] ?? ''));
        }

        if ($count === 0) {
            return self::KECAMATAN_OFFICIAL_AREA_KM2[$cleanKec] ?? 0.0;
        }

        return round($sum, 2);
    }

    /**
     * Get editable executive summary fields (dusun, kk, penduduk, kepadatan, luas) for a village.
     */
    public function getPodesVillageSummary(Request $request): JsonResponse
    {
        $kecRaw = (string) $request->query('kecamatan', '');
        $desaRaw = (string) $request->query('desa', '');
        $kecTarget = str_replace([' ', '-', '_'], '', strtoupper($kecRaw));
        $desaTarget = preg_replace('/[\s\-_]+/', '', (string) preg_replace('/^(DESA|KELURAHAN)\s+/i', '', strtoupper($desaRaw)));

        $completeJsonPath = public_path('data/podes_kolut_complete_2025.json');
        if (!file_exists($completeJsonPath)) {
            return response()->json(['success' => false, 'message' => 'Dataset portal tidak ditemukan.'], 404);
        }

        $portal = json_decode((string) file_get_contents($completeJsonPath), true) ?: [];
        $allDesas = $portal['desa'] ?? [];

        foreach ($allDesas as $d) {
            $dKec = str_replace([' ', '-', '_'], '', strtoupper((string) ($d['kecamatan'] ?? '')));
            $dNama = preg_replace('/[\s\-_]+/', '', (string) preg_replace('/^(DESA|KELURAHAN)\s+/i', '', strtoupper((string) ($d['nama'] ?? ''))));
            if ($dKec === $kecTarget && $dNama === $desaTarget) {
                $dem = is_array($d['demografi'] ?? null) ? $d['demografi'] : [];
                $ling = is_array($d['lingkungan'] ?? null) ? $d['lingkungan'] : [];
                $pem = is_array($d['pemerintahan'] ?? null) ? $d['pemerintahan'] : [];

                $kk = (int) ($dem['kk'] ?? (((int) ($ling['pln_kk'] ?? 0)) + ((int) ($ling['non_pln_kk'] ?? 0)) + ((int) ($ling['tanpa_listrik_kk'] ?? 0))));
                $dusun = (int) ($dem['dusun'] ?? ($pem['kadus'] ?? 0));
                $luasKm2 = (float) ($dem['luas_km2'] ?? 0);
                if ($luasKm2 <= 0) {
                    $luasKm2 = $this->computeDefaultDesaAreaKm2((string) ($d['kecamatan'] ?? $kecRaw), (string) ($d['nama'] ?? $desaRaw));
                }

                return response()->json([
                    'success' => true,
                    'summary' => [
                        'dusun' => $dusun,
                        'kk' => $kk,
                        'penduduk_total' => (int) ($dem['penduduk_total'] ?? 0),
                        'kepadatan_km2' => (float) ($dem['kepadatan_km2'] ?? 0),
                        'luas_km2' => $luasKm2,
                        'kec_luas_km2' => $this->computeKecamatanTotalAreaKm2($allDesas, (string) ($d['kecamatan'] ?? $kecRaw), $portal['kecamatan'] ?? []),
                        'dusun_areas' => is_array($dem['dusun_areas'] ?? null) ? $dem['dusun_areas'] : [],
                    ],
                ]);
            }
        }

        return response()->json(['success' => false, 'message' => 'Desa tidak ditemukan.'], 404);
    }

    /**
     * Save editable non-PODES fields (dusun, luas_km2, dan opsional luas per dusun) for a village.
     */
    public function savePodesVillageSummary(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'kecamatan' => 'required|string',
            'desa' => 'required|string',
            'dusun' => 'required|integer|min:0|max:999',
            'luas_km2' => 'required|numeric|min:0|max:999999',
            'kec_luas_km2' => 'nullable|numeric|min:0|max:999999',
            'dusun_areas' => 'nullable|array',
            'dusun_areas.*.nama' => 'nullable|string|max:80',
            'dusun_areas.*.luas_km2' => 'nullable|numeric|min:0|max:999999',
        ]);

        $kecTarget = str_replace([' ', '-', '_'], '', strtoupper($validated['kecamatan']));
        $desaTarget = preg_replace('/[\s\-_]+/', '', (string) preg_replace('/^(DESA|KELURAHAN)\s+/i', '', strtoupper($validated['desa'])));

        $completeJsonPath = public_path('data/podes_kolut_complete_2025.json');
        $completeJsPath = public_path('data/podes_kolut_complete_2025.js');
        if (!file_exists($completeJsonPath)) {
            return response()->json(['success' => false, 'message' => 'Dataset portal tidak ditemukan.'], 404);
        }

        $portal = json_decode((string) file_get_contents($completeJsonPath), true) ?: [];
        $updated = false;

        $cleanDusunAreas = [];
        if (!empty($validated['dusun_areas']) && is_array($validated['dusun_areas'])) {
            foreach ($validated['dusun_areas'] as $idx => $da) {
                $cleanDusunAreas[] = [
                    'nama' => trim((string) ($da['nama'] ?? '')) ?: ('Dusun ' . ($idx + 1)),
                    'luas_km2' => round((float) ($da['luas_km2'] ?? 0), 2),
                ];
            }
        }

        foreach ($portal['desa'] as &$d) {
            $dKec = str_replace([' ', '-', '_'], '', strtoupper((string) ($d['kecamatan'] ?? '')));
            $dNama = preg_replace('/[\s\-_]+/', '', (string) preg_replace('/^(DESA|KELURAHAN)\s+/i', '', strtoupper((string) ($d['nama'] ?? ''))));
            if ($dKec === $kecTarget && $dNama === $desaTarget) {
                $luasKm2 = round((float) $validated['luas_km2'], 2);
                $d['demografi']['dusun'] = (int) $validated['dusun'];
                $d['demografi']['luas_km2'] = $luasKm2;
                $d['demografi']['dusun_areas'] = $cleanDusunAreas;
                $d['pemerintahan']['kadus'] = (int) $validated['dusun'];
                $pendTotal = (int) ($d['demografi']['penduduk_total'] ?? 0);
                if ($luasKm2 > 0 && $pendTotal > 0) {
                    $d['demografi']['kepadatan_km2'] = round($pendTotal / $luasKm2, 2);
                }
                $updated = true;
                break;
            }
        }
        unset($d);

        if (!$updated) {
            return response()->json(['success' => false, 'message' => 'Desa tidak ditemukan di dataset portal.'], 404);
        }

        if (!empty($portal['desaList']) && is_array($portal['desaList'])) {
            foreach ($portal['desaList'] as &$dl) {
                $dlKec = str_replace([' ', '-', '_'], '', strtoupper((string) ($dl['kecamatan'] ?? '')));
                $dlNama = preg_replace('/[\s\-_]+/', '', (string) preg_replace('/^(DESA|KELURAHAN)\s+/i', '', strtoupper((string) ($dl['nama'] ?? ''))));
                if ($dlKec === $kecTarget && $dlNama === $desaTarget) {
                    $dl['demografi']['dusun'] = (int) $validated['dusun'];
                    $dl['demografi']['luas_km2'] = round((float) $validated['luas_km2'], 2);
                    break;
                }
            }
            unset($dl);
        }

        if ($request->has('kec_luas_km2') && $validated['kec_luas_km2'] !== null && (float) $validated['kec_luas_km2'] > 0) {
            $kecLuasInput = round((float) $validated['kec_luas_km2'], 2);
            if (!empty($portal['kecamatan']) && is_array($portal['kecamatan'])) {
                foreach ($portal['kecamatan'] as $kKey => &$kObj) {
                    $cleanKKey = str_replace([' ', '-', '_'], '', strtoupper((string) $kKey));
                    if ($cleanKKey === $kecTarget) {
                        $kObj['luas_km2'] = $kecLuasInput;
                        break;
                    }
                }
                unset($kObj);
            }
        }

        $encodedJson = json_encode($portal, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        file_put_contents($completeJsonPath, $encodedJson);
        $this->compileCompleteJs($portal, $completeJsPath);

        $kecLuasKm2 = $this->computeKecamatanTotalAreaKm2($portal['desa'] ?? [], $validated['kecamatan'], $portal['kecamatan'] ?? []);

        return response()->json([
            'success' => true,
            'kec_luas_km2' => $kecLuasKm2,
            'message' => "Jumlah Dusun & Luas Wilayah untuk Desa {$validated['desa']} berhasil disimpan dan langsung tersinkron ke /portal/peta!",
        ]);
    }

    /**
     * Action endpoint untuk sinkronisasi manual ke /portal/peta.
     */
    public function syncPodesToPortalAction(Request $request): JsonResponse
    {
        $result = $this->syncPodesToPortal();
        return response()->json($result, $result['success'] ? 200 : 500);
    }

    /**
     * Sinkronisasi data tabular PODES ke dataset resmi /portal/peta (complete JSON & JS).
     */
    public function syncPodesToPortal(?string $module = null, ?string $table = null, ?string $kecamatan = null, ?string $desa = null, ?array $newValues = null): array
    {
        $completeJsonPath = public_path('data/podes_kolut_complete_2025.json');
        $completeJsPath = public_path('data/podes_kolut_complete_2025.js');
        if (!file_exists($completeJsonPath)) {
            return ['success' => false, 'message' => 'File podes_kolut_complete_2025.json tidak ditemukan.'];
        }

        $complete = json_decode(file_get_contents($completeJsonPath), true) ?: [];
        if (empty($complete['desa'])) {
            return ['success' => false, 'message' => 'Struktur desa pada complete JSON kosong.'];
        }

        // Pastikan kecamatanList dan desaList tersedia
        if (!isset($complete['kecamatanList']) || !isset($complete['desaList'])) {
            if (file_exists($completeJsPath)) {
                $jsContent = file_get_contents($completeJsPath);
                if (!isset($complete['kecamatanList']) && preg_match('/const KECAMATAN_LIST = (\[.*?\]);\s*const DESA_LIST/s', $jsContent, $mKec)) {
                    $complete['kecamatanList'] = json_decode($mKec[1], true);
                }
                if (!isset($complete['desaList']) && preg_match('/const DESA_LIST = (\[.*?\]);\s*\/\/\s*Attach/s', $jsContent, $mDesa)) {
                    $complete['desaList'] = json_decode($mDesa[1], true);
                }
            }
        }

        // 1. Jika ada data spesifik yang diupdate, perbarui langsung record terkait
        if ($kecamatan && $desa && $newValues !== null) {
            $this->applySingleDesaRecordToComplete($complete, $module, $table, $kecamatan, $desa, $newValues);
        }

        // 2. Rekalkulasi agregat seluruh kecamatan dan kabupaten
        $this->recalculateCompleteAggregates($complete);

        // 3. Simpan pembaruan ke podes_kolut_complete_2025.json
        file_put_contents($completeJsonPath, json_encode($complete, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        // 4. Kompilasi ulang podes_kolut_complete_2025.js untuk grafik publik /portal/peta
        $this->compileCompleteJs($complete, $completeJsPath);

        return [
            'success' => true,
            'message' => 'Dataset resmi /portal/peta berhasil disinkronkan (15 Kecamatan & 133 Desa).',
        ];
    }

    /**
     * Batch-sync multiple updated PODES rows from Excel import into portal dataset and recalculate aggregates.
     *
     * @param array<int, array{kecamatan: string, desa: string, values: array<string, mixed>}> $updatedRows
     * @return array<string, mixed>
     */
    private function syncBatchPodesRowsToPortal(string $module, string $table, array $updatedRows): array
    {
        $completeJsonPath = public_path('data/podes_kolut_complete_2025.json');
        $completeJsPath = public_path('data/podes_kolut_complete_2025.js');
        if (!file_exists($completeJsonPath)) {
            return ['success' => false, 'message' => 'File podes_kolut_complete_2025.json tidak ditemukan.'];
        }

        $complete = json_decode(file_get_contents($completeJsonPath), true) ?: [];
        if (empty($complete['desa'])) {
            return ['success' => false, 'message' => 'Struktur desa pada complete JSON kosong.'];
        }

        foreach ($updatedRows as $entry) {
            $this->applySingleDesaRecordToComplete(
                $complete,
                $module,
                $table,
                (string) ($entry['kecamatan'] ?? ''),
                (string) ($entry['desa'] ?? ''),
                is_array($entry['values'] ?? null) ? $entry['values'] : []
            );
        }

        $this->recalculateCompleteAggregates($complete);
        file_put_contents($completeJsonPath, json_encode($complete, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        $this->compileCompleteJs($complete, $completeJsPath);

        return [
            'success' => true,
            'message' => 'Dataset portal berhasil diperbarui secara batch dari impor Excel PODES.',
        ];
    }

    /**
     * Apply updated values for one village across all complete dataset collections.
     *
     * @param array<string, mixed> $complete
     * @param array<string, mixed> $newValues
     */
    private function applySingleDesaRecordToComplete(
        array &$complete,
        ?string $module,
        ?string $table,
        string $kecamatan,
        string $desa,
        array $newValues
    ): void {
        $cleanKec = strtoupper(str_replace([' ', '-', '_'], '', $kecamatan));
        $cleanDesa = strtoupper(preg_replace('/^(DESA|KELURAHAN)\s+/i', '', trim($desa)));

        foreach ($complete['desa'] as &$d) {
            $dKec = strtoupper(str_replace([' ', '-', '_'], '', $d['kecamatan'] ?? ''));
            $dDesa = strtoupper(preg_replace('/^(DESA|KELURAHAN)\s+/i', '', trim($d['nama'] ?? '')));
            if (($dKec === $cleanKec || strtoupper($d['kecamatan'] ?? '') === $kecamatan) &&
                ($dDesa === $cleanDesa || strtoupper($d['nama'] ?? '') === $desa)) {
                $this->applyValuesToCompleteDesa($d, $module, $table, $newValues);
                break;
            }
        }
        unset($d);

        $matchingKecKey = null;
        foreach (array_keys($complete['kecamatan'] ?? []) as $kKey) {
            if (str_replace([' ', '-', '_'], '', strtoupper($kKey)) === $cleanKec) {
                $matchingKecKey = $kKey;
                break;
            }
        }
        if ($matchingKecKey && isset($complete['kecamatan'][$matchingKecKey]['desa_list'])) {
            foreach ($complete['kecamatan'][$matchingKecKey]['desa_list'] as &$d) {
                $dDesa = strtoupper(preg_replace('/^(DESA|KELURAHAN)\s+/i', '', trim($d['nama'] ?? '')));
                if ($dDesa === $cleanDesa || strtoupper($d['nama'] ?? '') === $desa) {
                    $this->applyValuesToCompleteDesa($d, $module, $table, $newValues);
                    break;
                }
            }
            unset($d);
        }

        if (!empty($complete['desaList'])) {
            foreach ($complete['desaList'] as &$d) {
                $dKec = strtoupper(str_replace([' ', '-', '_'], '', $d['kecamatan'] ?? ''));
                $dDesa = strtoupper(preg_replace('/^(DESA|KELURAHAN)\s+/i', '', trim($d['nama'] ?? '')));
                if (($dKec === $cleanKec || strtoupper($d['kecamatan'] ?? '') === $kecamatan) &&
                    ($dDesa === $cleanDesa || strtoupper($d['nama'] ?? '') === $desa)) {
                    $this->applyValuesToDesaListItem($d, $module, $table, $newValues);
                    break;
                }
            }
            unset($d);
        }
    }

    /**
     * Menerapkan nilai baru ke struktur desa pada complete JSON.
     */
    protected function applyValuesToCompleteDesa(array &$d, ?string $module, ?string $table, array $newValues): void
    {
        $modUpper = strtoupper($module ?? '');

        // 1. IMK & Sentra (Tabel 5.6)
        if ((str_contains($modUpper, 'SARANA EKONOMI') || str_contains($modUpper, 'INDUSTRI')) && $table === '5.6') {
            if (isset($newValues['B']) && is_numeric($newValues['B'])) {
                $d['ekonomi']['imk'] = (int) $newValues['B'];
            }
            if (isset($newValues['C']) && is_numeric($newValues['C'])) {
                $d['ekonomi']['sentra'] = (int) $newValues['C'];
            }
        }

        // 2. Sarana Perdagangan & Akomodasi (Tabel 5.1)
        if ((str_contains($modUpper, 'SARANA EKONOMI') || str_contains($modUpper, 'INDUSTRI')) && $table === '5.1') {
            if (isset($newValues['B']) && is_numeric($newValues['B'])) $d['ekonomi']['minimarket'] = (int) $newValues['B'];
            if (isset($newValues['C']) && is_numeric($newValues['C'])) $d['ekonomi']['resto'] = (int) $newValues['C'];
            if (isset($newValues['D']) && is_numeric($newValues['D'])) $d['ekonomi']['hotel'] = (int) $newValues['D'];
            if (isset($newValues['E']) && is_numeric($newValues['E'])) $d['ekonomi']['penginapan'] = (int) $newValues['E'];
        }

        // 3. Pertokoan & Pasar (Tabel 5.2)
        if ((str_contains($modUpper, 'SARANA EKONOMI') || str_contains($modUpper, 'INDUSTRI')) && $table === '5.2') {
            if (isset($newValues['B']) && is_numeric($newValues['B'])) $d['ekonomi']['pertokoan'] = (int) $newValues['B'];
            if (isset($newValues['C']) && is_numeric($newValues['C'])) $d['ekonomi']['pasar_perm'] = (int) $newValues['C'];
            if (isset($newValues['D']) && is_numeric($newValues['D'])) $d['ekonomi']['pasar_semi'] = (int) $newValues['D'];
            if (isset($newValues['E']) && is_numeric($newValues['E'])) $d['ekonomi']['pasar_tanpa'] = (int) $newValues['E'];
        }

        // 4. Listrik & Lingkungan (Tabel 2.1)
        if (str_contains($modUpper, 'PERUMAHAN') && $table === '2.1') {
            if (isset($newValues['B']) && is_numeric($newValues['B'])) $d['lingkungan']['pln_kk'] = (int) $newValues['B'];
            if (isset($newValues['C']) && is_numeric($newValues['C'])) $d['lingkungan']['non_pln_kk'] = (int) $newValues['C'];
            if (isset($newValues['D']) && is_numeric($newValues['D'])) $d['lingkungan']['tanpa_listrik_kk'] = (int) $newValues['D'];
        }

        // 5. Kesehatan & Posyandu (Tabel 3.2 & 3.3)
        if (str_contains($modUpper, 'KESEHATAN') && ($table === '3.2' || $table === '10.1')) {
            $faskesCols = ['B' => 'rs', 'C' => 'puskesmas_inap', 'D' => 'puskesmas_non', 'E' => 'pustu', 'F' => 'poskesdes', 'G' => 'polindes', 'H' => 'apotek'];
            foreach ($faskesCols as $col => $key) {
                if (isset($newValues[$col]) && is_numeric($newValues[$col])) {
                    $d['kesehatan'][$key] = (int) $newValues[$col];
                }
            }
            $d['kesehatan']['total_faskes'] = ($d['kesehatan']['rs'] ?? 0) + ($d['kesehatan']['puskesmas_inap'] ?? 0) + ($d['kesehatan']['puskesmas_non'] ?? 0) + ($d['kesehatan']['pustu'] ?? 0) + ($d['kesehatan']['poskesdes'] ?? 0) + ($d['kesehatan']['polindes'] ?? 0) + ($d['kesehatan']['apotek'] ?? 0);
        }
        if (str_contains($modUpper, 'KESEHATAN') && $table === '3.3') {
            if (isset($newValues['B']) && is_numeric($newValues['B'])) $d['kesehatan']['posyandu_aktif'] = (int) $newValues['B'];
            if (isset($newValues['C']) && is_numeric($newValues['C'])) $d['kesehatan']['posbindu'] = (int) $newValues['C'];
        }

        // 6. Pendidikan (Tabel 3.1)
        if (str_contains($modUpper, 'PENDIDIKAN') && ($table === '3.1' || $table === '9.1')) {
            $schCols = ['B' => 'tk', 'C' => 'sd_neg', 'D' => 'sd_swas', 'E' => 'smp_neg', 'F' => 'smp_swas', 'G' => 'sma_neg', 'H' => 'sma_swas', 'I' => 'smk_neg'];
            foreach ($schCols as $col => $key) {
                if (isset($newValues[$col]) && is_numeric($newValues[$col])) {
                    $d['pendidikan'][$key] = (int) $newValues[$col];
                }
            }
            $d['pendidikan']['total_sekolah'] = ($d['pendidikan']['tk'] ?? 0) + ($d['pendidikan']['sd_neg'] ?? 0) + ($d['pendidikan']['sd_swas'] ?? 0) + ($d['pendidikan']['smp_neg'] ?? 0) + ($d['pendidikan']['smp_swas'] ?? 0) + ($d['pendidikan']['sma_neg'] ?? 0) + ($d['pendidikan']['sma_swas'] ?? 0) + ($d['pendidikan']['smk_neg'] ?? 0);
        }

        // 7. Aparatur Desa (Tabel 7.1)
        if (str_contains($modUpper, 'PEMERINTAH') && $table === '7.1') {
            if (isset($newValues['B']) && is_numeric($newValues['B'])) $d['pemerintahan']['kades'] = (int) $newValues['B'];
            if (isset($newValues['C']) && is_numeric($newValues['C'])) $d['pemerintahan']['sekdes'] = (int) $newValues['C'];
            if (isset($newValues['D']) && is_numeric($newValues['D'])) $d['pemerintahan']['kadus'] = (int) $newValues['D'];
            if (isset($newValues['E']) && is_numeric($newValues['E'])) $d['pemerintahan']['kaur_kasi'] = (int) $newValues['E'];
            if (isset($newValues['F']) && is_numeric($newValues['F'])) {
                $d['pemerintahan']['total_aparat'] = (int) $newValues['F'];
            } else {
                $d['pemerintahan']['total_aparat'] = ($d['pemerintahan']['kades'] ?? 0) + ($d['pemerintahan']['sekdes'] ?? 0) + ($d['pemerintahan']['kadus'] ?? 0) + ($d['pemerintahan']['kaur_kasi'] ?? 0);
            }
        }

        // 8. BUMDes (Tabel 6.3)
        if (str_contains($modUpper, 'KEUANGAN') && $table === '6.3') {
            if (isset($newValues['B'])) {
                $v = $newValues['B'];
                $d['pemerintahan']['bumdes'] = is_numeric($v) ? (int) $v : (strtolower(trim((string)$v)) === 'ada' ? 1 : 0);
            }
        }

        // 9. Demografi (Tabel 2.1 Kependudukan)
        if (str_contains($modUpper, 'KEPENDUDUKAN') && $table === '2.1') {
            if (isset($newValues['B']) && is_numeric($newValues['B'])) $d['demografi']['penduduk_l'] = (int) $newValues['B'];
            if (isset($newValues['C']) && is_numeric($newValues['C'])) $d['demografi']['penduduk_p'] = (int) $newValues['C'];
            if (isset($newValues['D']) && is_numeric($newValues['D'])) {
                $d['demografi']['penduduk_total'] = (int) $newValues['D'];
            } elseif (isset($newValues['B']) || isset($newValues['C'])) {
                $d['demografi']['penduduk_total'] = (int) ($d['demografi']['penduduk_l'] ?? 0) + (int) ($d['demografi']['penduduk_p'] ?? 0);
            }
            if (isset($newValues['F']) && is_numeric($newValues['F'])) $d['demografi']['kepadatan_km2'] = (float) $newValues['F'];
            if (isset($newValues['G']) && is_numeric($newValues['G'])) {
                $d['demografi']['sex_ratio'] = (float) $newValues['G'];
            } elseif ((int) ($d['demografi']['penduduk_p'] ?? 0) > 0 && (isset($newValues['B']) || isset($newValues['C']))) {
                $d['demografi']['sex_ratio'] = round(((int) ($d['demografi']['penduduk_l'] ?? 0) / (int) $d['demografi']['penduduk_p']) * 100, 1);
            }
        }

        // 10. Status Pemerintahan (Tabel 1.1)
        if (str_contains($modUpper, 'UMUM') && $table === '1.1') {
            if (isset($newValues['C']) && (int) $newValues['C'] > 0) {
                $d['status'] = 'Kelurahan';
            } elseif (isset($newValues['B']) && (int) $newValues['B'] > 0) {
                $d['status'] = 'Desa';
            }
        }
    }

    /**
     * Menerapkan nilai baru ke struktur desaList (camelCase) yang dipakai desa_madani_engine.js.
     */
    protected function applyValuesToDesaListItem(array &$d, ?string $module, ?string $table, array $newValues): void
    {
        $modUpper = strtoupper($module ?? '');

        // 1. IMK
        if ((str_contains($modUpper, 'SARANA EKONOMI') || str_contains($modUpper, 'INDUSTRI')) && $table === '5.6') {
            if (isset($newValues['B']) && is_numeric($newValues['B'])) {
                $d['ekonomi']['ikm'] = (int) $newValues['B'];
            }
        }

        // 2. Listrik PLN
        if (str_contains($modUpper, 'PERUMAHAN') && $table === '2.1') {
            if (isset($newValues['B']) && is_numeric($newValues['B'])) {
                $d['lingkungan']['pln'] = (int) $newValues['B'];
            }
        }

        // 3. Pasar permanen & semi permanen
        if ((str_contains($modUpper, 'SARANA EKONOMI') || str_contains($modUpper, 'INDUSTRI')) && $table === '5.2') {
            if (isset($newValues['C']) && is_numeric($newValues['C'])) $d['ekonomi']['pasarPerm'] = (int) $newValues['C'];
            if (isset($newValues['D']) && is_numeric($newValues['D'])) $d['ekonomi']['pasarSemi'] = (int) $newValues['D'];
            if (isset($newValues['B']) && is_numeric($newValues['B'])) $d['ekonomi']['toko'] = (int) $newValues['B'];
        }

        // 4. Kesehatan & Posyandu
        if (str_contains($modUpper, 'KESEHATAN') && ($table === '3.2' || $table === '10.1')) {
            $faskesSum = 0;
            foreach (['B', 'C', 'D', 'E', 'F', 'G', 'H'] as $c) {
                if (isset($newValues[$c]) && is_numeric($newValues[$c])) {
                    $faskesSum += (int) $newValues[$c];
                }
            }
            if ($faskesSum > 0) {
                if (!isset($d['sosial'])) $d['sosial'] = [];
                $d['sosial']['totalSaranaKesehatan'] = $faskesSum;
            }
        }
        if (str_contains($modUpper, 'KESEHATAN') && $table === '3.3') {
            if (isset($newValues['B']) && is_numeric($newValues['B'])) {
                if (!isset($d['sosial'])) $d['sosial'] = [];
                $d['sosial']['posyandu'] = (int) $newValues['B'];
            }
        }

        // 5. Pendidikan
        if (str_contains($modUpper, 'PENDIDIKAN') && ($table === '3.1' || $table === '9.1')) {
            $schSum = 0;
            foreach (['B', 'C', 'D', 'E', 'F', 'G', 'H', 'I'] as $c) {
                if (isset($newValues[$c]) && is_numeric($newValues[$c])) {
                    $schSum += (int) $newValues[$c];
                }
            }
            if ($schSum > 0) {
                if (!isset($d['sosial'])) $d['sosial'] = [];
                $d['sosial']['totalSaranaPendidikan'] = $schSum;
            }
        }

        // 6. Total Aparat
        if (str_contains($modUpper, 'PEMERINTAH') && $table === '7.1') {
            if (!isset($d['pemerintah'])) $d['pemerintah'] = [];
            if (isset($newValues['F']) && is_numeric($newValues['F'])) {
                $d['pemerintah']['totalAparat'] = (int) $newValues['F'];
            } else {
                $apSum = 0;
                foreach (['B', 'C', 'D', 'E'] as $col) {
                    if (isset($newValues[$col]) && is_numeric($newValues[$col])) {
                        $apSum += (int) $newValues[$col];
                    }
                }
                if ($apSum > 0) {
                    $d['pemerintah']['totalAparat'] = $apSum;
                }
            }
        }

        // 7. BUMDes
        if (str_contains($modUpper, 'KEUANGAN') && $table === '6.3') {
            if (isset($newValues['B'])) {
                $v = $newValues['B'];
                if (!isset($d['keuangan'])) $d['keuangan'] = [];
                $d['keuangan']['bumdes'] = is_numeric($v) ? (int) $v : (strtolower(trim((string)$v)) === 'ada' ? 1 : 0);
            }
        }

        // 8. Total Penduduk
        if (str_contains($modUpper, 'KEPENDUDUKAN') && $table === '2.1') {
            if (isset($newValues['D']) && is_numeric($newValues['D'])) {
                $d['penduduk'] = (int) $newValues['D'];
            }
        }
    }

    /**
     * Hitung ulang agregat Kecamatan & Kabupaten agar sinkron sempurna.
     */
    protected function recalculateCompleteAggregates(array &$complete): void
    {
        $desaArr = $complete['desa'] ?? [];
        if (empty($desaArr)) return;

        // Group desa per kecamatan
        $kecGroup = [];
        foreach ($desaArr as $d) {
            $kecName = strtoupper($d['kecamatan'] ?? '');
            if (!isset($kecGroup[$kecName])) $kecGroup[$kecName] = [];
            $kecGroup[$kecName][] = $d;
        }

        $kabTotImk = 0;
        $kabTotPln = 0;
        $kabTotFaskes = 0;
        $kabTotSekolah = 0;
        $kabTotAparat = 0;
        $kabTotBumdes = 0;
        $kabTotPenduduk = 0;
        $kabTotPendudukL = 0;
        $kabTotPendudukP = 0;

        foreach ($complete['kecamatan'] as $kKey => &$kObj) {
            $cleanKKey = strtoupper(str_replace([' ', '-', '_'], '', $kKey));
            $villages = [];
            foreach ($kecGroup as $gKec => $vList) {
                if (str_replace([' ', '-', '_'], '', $gKec) === $cleanKKey) {
                    $villages = $vList;
                    break;
                }
            }

            if (!empty($villages)) {
                $kImk = array_sum(array_map(fn($v) => (int) ($v['ekonomi']['imk'] ?? 0), $villages));
                $kPln = array_sum(array_map(fn($v) => (int) ($v['lingkungan']['pln_kk'] ?? 0), $villages));
                $kFaskes = array_sum(array_map(fn($v) => (int) ($v['kesehatan']['total_faskes'] ?? 0), $villages));
                $kSekolah = array_sum(array_map(fn($v) => (int) ($v['pendidikan']['total_sekolah'] ?? 0), $villages));
                $kAparat = array_sum(array_map(fn($v) => (int) ($v['pemerintahan']['total_aparat'] ?? 0), $villages));
                $kBumdes = array_sum(array_map(fn($v) => (int) ($v['pemerintahan']['bumdes'] ?? 0), $villages));
                $kPendTotal = array_sum(array_map(fn($v) => (int) ($v['demografi']['penduduk_total'] ?? 0), $villages));
                $kPendL = array_sum(array_map(fn($v) => (int) ($v['demografi']['penduduk_l'] ?? 0), $villages));
                $kPendP = array_sum(array_map(fn($v) => (int) ($v['demografi']['penduduk_p'] ?? 0), $villages));

                $kObj['imk'] = $kImk;
                $kObj['pln_kk'] = $kPln;
                $kObj['faskes'] = $kFaskes;
                $kObj['sekolah'] = $kSekolah;
                $kObj['aparat'] = $kAparat;
                $kObj['bumdes'] = $kBumdes;
                $kObj['penduduk_total'] = $kPendTotal;
                $kObj['penduduk_l'] = $kPendL;
                $kObj['penduduk_p'] = $kPendP;

                // Sync ke kecamatanList jika ada
                if (!empty($complete['kecamatanList'])) {
                    foreach ($complete['kecamatanList'] as &$kListItem) {
                        if (strcasecmp($kListItem['nama'] ?? '', $kObj['nama'] ?? '') === 0) {
                            $kListItem['ekonomi']['ikm'] = $kImk;
                            break;
                        }
                    }
                    unset($kListItem);
                }

                $kabTotImk += $kImk;
                $kabTotPln += $kPln;
                $kabTotFaskes += $kFaskes;
                $kabTotSekolah += $kSekolah;
                $kabTotAparat += $kAparat;
                $kabTotBumdes += $kBumdes;
                $kabTotPenduduk += $kPendTotal;
                $kabTotPendudukL += $kPendL;
                $kabTotPendudukP += $kPendP;
            }
        }
        unset($kObj);

        // Update Kabupaten Totals
        if (isset($complete['kabupaten'])) {
            $complete['kabupaten']['total_imk'] = $kabTotImk;
            $complete['kabupaten']['total_pln_kk'] = $kabTotPln;
            $complete['kabupaten']['total_faskes'] = $kabTotFaskes;
            $complete['kabupaten']['total_sekolah'] = $kabTotSekolah;
            $complete['kabupaten']['total_aparat'] = $kabTotAparat;
            $complete['kabupaten']['total_bumdes'] = $kabTotBumdes;
            $complete['kabupaten']['total_penduduk'] = $kabTotPenduduk;
            $complete['kabupaten']['total_penduduk_l'] = $kabTotPendudukL;
            $complete['kabupaten']['total_penduduk_p'] = $kabTotPendudukP;
            if (isset($complete['kabupaten']['ekonomi'])) {
                $complete['kabupaten']['ekonomi']['ikm'] = $kabTotImk;
            }
            if (isset($complete['kabupaten']['lingkungan'])) {
                $complete['kabupaten']['lingkungan']['pln'] = $kabTotPln;
            }
        }
    }

    /**
     * Kompilasi ulang file JavaScript podes_kolut_complete_2025.js.
     */
    protected function compileCompleteJs(array $complete, string $jsPath): void
    {
        $kabupatenJson = json_encode($complete['kabupaten'] ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $kecListJson = json_encode($complete['kecamatanList'] ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $desaListJson = json_encode($complete['desaList'] ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $kecMapJson = json_encode($complete['kecamatan'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $desaArrJson = json_encode($complete['desa'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        $jsContent = <<<JS
/**
 * DATABASE RESMI PODES BPS 2025 KABUPATEN KOLAKA UTARA
 * Sumber: Potensi Desa (PODES) BPS 2025 Kabupaten Kolaka Utara (100% Terverifikasi)
 * Cakupan: 15 Kecamatan • 133 Desa/Kelurahan • 41 Tabel Statistik Resmi
 */
window.PODES_2025_DATABASE = (function() {
  const KABUPATEN_TOTALS = {$kabupatenJson};

  const KECAMATAN_LIST = {$kecListJson};

  const DESA_LIST = {$desaListJson};

  // Attach enriched master structures for multi-domain explorer
  const enrichedKecMap = {$kecMapJson};
  const enrichedDesaArr = {$desaArrJson};

  return {
    kabupaten: KABUPATEN_TOTALS,
    kabupatenOverview: KABUPATEN_TOTALS,
    kecamatanList: KECAMATAN_LIST,
    desaList: DESA_LIST,
    kecamatan: enrichedKecMap,
    desa: enrichedDesaArr
  };
})();

window.PODES_KOLUT_2025 = window.PODES_2025_DATABASE;
window.PODES_KOLUT_MASTER_2025 = window.PODES_2025_DATABASE;
window.PODES_KOLUT_MASTER = window.PODES_2025_DATABASE;

JS;

        file_put_contents($jsPath, $jsContent);
    }

    /**
     * Save / Update Master Data Potensi Desa (podes_master.json).
     */
    public function saveDesaMaster(Request $request)
    {
        $validated = $request->validate([
            'nama_desa' => 'required|string|max:100',
            'nama_kec' => 'required|string|max:100',
            'ipd' => 'nullable|numeric|min:0|max:100',
            'status' => 'nullable|string',
            'komoditas' => 'nullable|string|max:255',
            'faskes' => 'nullable|string|max:255',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
        ]);

        $hasIpd = $request->has('ipd') && $validated['ipd'] !== null;
        $hasStatus = $request->has('status') && !empty($validated['status']);

        $authUser = Auth::user();
        if ($authUser && $authUser->isOperatorDesa() && $authUser->desa) {
            $validated['nama_kec'] = $authUser->kecamatan;
            $validated['nama_desa'] = $authUser->desa;
        }

        $podesFile = database_path('data/podes_master.json');
        if (!file_exists($podesFile)) {
            return response()->json(['success' => false, 'message' => 'File data podes_master.json tidak ditemukan.'], 404);
        }

        $kecamatanList = json_decode(file_get_contents($podesFile), true) ?: [];
        $kecNamaTarget = trim(strtoupper($validated['nama_kec']));
        $desaNamaTarget = trim(strtoupper($validated['nama_desa']));

        $kecFound = false;
        $desaFound = false;
        $savedLat = (float) ($validated['lat'] ?? -3.5291);
        $savedLng = (float) ($validated['lng'] ?? 120.9855);
        $savedDesaSnapshot = null;

        foreach ($kecamatanList as &$kec) {
            if (strtoupper($kec['nama']) === $kecNamaTarget) {
                $kecFound = true;
                if (!isset($kec['desaList']) || !is_array($kec['desaList'])) {
                    $kec['desaList'] = [];
                }

                foreach ($kec['desaList'] as &$d) {
                    if (strtoupper($d['nama']) === $desaNamaTarget) {
                        if ($hasIpd) {
                            $d['ipd'] = (float) $validated['ipd'];
                        }
                        if ($hasStatus) {
                            $d['status'] = $validated['status'];
                        }
                        if (!empty($validated['komoditas'])) {
                            $d['komoditas'] = $validated['komoditas'];
                        }
                        if (!empty($validated['faskes'])) {
                            $d['faskes'] = $validated['faskes'];
                        }
                        if (!empty($validated['lat'])) {
                            $d['lat'] = (float) $validated['lat'];
                        }
                        if (!empty($validated['lng'])) {
                            $d['lng'] = (float) $validated['lng'];
                        }
                        $savedLat = (float) ($d['lat'] ?? $savedLat);
                        $savedLng = (float) ($d['lng'] ?? $savedLng);
                        $savedDesaSnapshot = $d;
                        $desaFound = true;
                        break;
                    }
                }

                // Jika desa baru
                if (!$desaFound) {
                    $savedLat = !empty($validated['lat']) ? (float) $validated['lat'] : (float) ($kec['lat'] ?? -3.5291);
                    $savedLng = !empty($validated['lng']) ? (float) $validated['lng'] : (float) ($kec['lng'] ?? 120.9855);
                    $newDesa = [
                        'nama' => $validated['nama_desa'],
                        'status' => $hasStatus ? $validated['status'] : 'Berkembang',
                        'sektor' => 'pertanian',
                        'lat' => $savedLat,
                        'lng' => $savedLng,
                        'topografi' => 'Dataran Rendah',
                        'penduduk' => 0,
                        'kk' => 0,
                        'luas' => '0 km²',
                        'ipd' => $hasIpd ? (float) $validated['ipd'] : 0.0,
                        'potensi' => !empty($validated['komoditas']) ? 'Potensi komoditas ' . $validated['komoditas'] : '-',
                        'komoditas' => $validated['komoditas'] ?? '-',
                        'bumdes' => '-',
                        'faskes' => $validated['faskes'] ?? '-',
                        'sekolah' => '-',
                        'sinyal' => '-',
                    ];
                    $kec['desaList'][] = $newDesa;
                    $kec['desa_count'] = count($kec['desaList']);
                    $savedDesaSnapshot = $newDesa;
                    $desaFound = true;
                }

                break;
            }
        }

        if (!$kecFound) {
            return response()->json([
                'success' => false,
                'message' => "Kecamatan {$validated['nama_kec']} tidak ditemukan di data master."
            ], 422);
        }

        file_put_contents($podesFile, json_encode($kecamatanList, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Sinkronkan desa baru/terbarui ke dataset Portal Desa Madani (/portal/peta)
        $this->syncDesaMasterToPortal($validated['nama_desa'], $validated['nama_kec']);

        return response()->json([
            'success' => true,
            'message' => "Desa {$validated['nama_desa']} (Kec. {$validated['nama_kec']}) berhasil disimpan & disinkronkan ke Portal Desa Madani!",
            'desa' => [
                'nama_desa' => $validated['nama_desa'],
                'nama_kec' => $validated['nama_kec'],
                'ipd' => (float) ($savedDesaSnapshot['ipd'] ?? 0),
                'status' => $savedDesaSnapshot['status'] ?? 'Berkembang',
                'komoditas' => $savedDesaSnapshot['komoditas'] ?? '-',
                'faskes' => $savedDesaSnapshot['faskes'] ?? '-',
                'lat' => $savedLat,
                'lng' => $savedLng,
            ]
        ]);
    }

    /**
     * Sinkronkan penambahan/perubahan desa di podes_master.json ke dataset Portal Desa Madani.
     */
    protected function syncDesaMasterToPortal(string $namaDesa, string $namaKec): void
    {
        $completeJsonPath = public_path('data/podes_kolut_complete_2025.json');
        $completeJsPath = public_path('data/podes_kolut_complete_2025.js');
        if (!file_exists($completeJsonPath)) {
            return;
        }

        $complete = json_decode(file_get_contents($completeJsonPath), true);
        if (!is_array($complete)) {
            return;
        }

        if (!isset($complete['desa']) || !is_array($complete['desa'])) {
            $complete['desa'] = [];
        }
        if (!isset($complete['desaList']) || !is_array($complete['desaList'])) {
            $complete['desaList'] = [];
        }

        $cleanTargetDesa = strtoupper(trim($namaDesa));
        $cleanTargetKec = strtoupper(trim($namaKec));

        $existsInDesa = false;
        $maxId = 0;
        foreach ($complete['desa'] as $dItem) {
            $maxId = max($maxId, (int) ($dItem['id'] ?? 0));
            if (
                strtoupper(trim((string) ($dItem['nama'] ?? ''))) === $cleanTargetDesa &&
                strtoupper(trim((string) ($dItem['kecamatan'] ?? ''))) === $cleanTargetKec
            ) {
                $existsInDesa = true;
            }
        }

        $newId = $maxId + 1;
        if (!$existsInDesa) {
            $complete['desa'][] = [
                'id' => $newId,
                'nama' => $namaDesa,
                'kecamatan' => $namaKec,
                'status' => 'Desa',
                'demografi' => ['penduduk_total' => 0, 'penduduk_l' => 0, 'penduduk_p' => 0],
                'ekonomi' => ['imk' => 0],
                'pendidikan' => ['total_sekolah' => 0],
                'kesehatan' => ['total_faskes' => 0],
                'lingkungan' => ['pln_kk' => 0],
                'pemerintahan' => ['total_aparat' => 0, 'bumdes' => 0],
            ];
        }

        $existsInDesaList = false;
        foreach ($complete['desaList'] as $dlItem) {
            if (
                strtoupper(trim((string) ($dlItem['nama'] ?? ''))) === $cleanTargetDesa &&
                strtoupper(trim((string) ($dlItem['kecamatan'] ?? ''))) === $cleanTargetKec
            ) {
                $existsInDesaList = true;
                break;
            }
        }

        if (!$existsInDesaList) {
            $complete['desaList'][] = [
                'id' => $newId,
                'nama' => $namaDesa,
                'status' => 'Desa',
                'kecamatan' => $namaKec,
                'topografi' => 'Dataran Rendah',
                'penduduk' => 0,
                'ekonomi' => ['ikm' => 0, 'pasarPerm' => 0, 'pasarSemi' => 0, 'bank' => 0, 'ksp' => 0, 'kur' => 'Tidak Ada'],
                'lingkungan' => ['pln' => 0, 'nonPln' => 0, 'bukanListrik' => 0, 'bebasPencemaran' => '-', 'sampah' => '-', 'polaTanam' => '-'],
                'sosial' => ['totalSaranaPendidikan' => 0, 'totalSaranaKesehatan' => 0],
                'keuangan' => ['bumdes' => 0, 'tanahKas' => 0, 'perdes' => '-'],
                'umum' => ['topografi' => 'Dataran Rendah', 'laut' => '-', 'hutan' => '-', 'komoditas' => '-'],
                'pemerintah' => ['kades' => 0, 'sekdes' => 0, 'bpd' => 0, 'totalAparat' => 0],
            ];
        }

        if (isset($complete['kabupaten']) && is_array($complete['kabupaten'])) {
            $complete['kabupaten']['total_desa'] = count($complete['desa']);
        }

        $this->recalculateCompleteAggregates($complete);
        file_put_contents($completeJsonPath, json_encode($complete, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
        $this->compileCompleteJs($complete, $completeJsPath);
    }

    /**
     * Load Kecamatan master data enriched with PODES 2025 portal aggregates & images.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getEnrichedKecamatanList(): array
    {
        $podesFile = database_path('data/podes_master.json');
        if (!file_exists($podesFile)) {
            return [];
        }

        $masterList = json_decode(file_get_contents($podesFile), true) ?: [];
        $completeFile = public_path('data/podes_kolut_complete_2025.json');
        $completeKecMap = [];

        if (file_exists($completeFile)) {
            $completeJson = json_decode(file_get_contents($completeFile), true);
            if (is_array($completeJson) && isset($completeJson['kecamatan']) && is_array($completeJson['kecamatan'])) {
                $completeKecMap = $completeJson['kecamatan'];
            }
        }

        $enriched = [];
        foreach ($masterList as $idx => $kec) {
            if (!is_array($kec)) {
                continue;
            }
            $enriched[] = self::enrichSingleKecamatan($kec, $completeKecMap, $idx);
        }

        return $enriched;
    }

    /**
     * List local images available under public/images/kecamatan for Admin selection.
     *
     * @return array<int, string>
     */
    public static function getKecamatanImageGallery(): array
    {
        $dir = public_path('images/kecamatan');
        if (!is_dir($dir)) {
            return [];
        }

        $files = scandir($dir) ?: [];
        $gallery = [];
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }
            if (preg_match('/\.(jpe?g|png|webp)$/i', $file) === 1) {
                $gallery[] = '/images/kecamatan/' . $file;
            }
        }
        sort($gallery);

        return $gallery;
    }

    /**
     * Enrich one Kecamatan entry using PODES complete aggregates & portal metadata defaults.
     *
     * @param  array<string, mixed>  $kec
     * @param  array<string, array<string, mixed>>  $completeKecMap
     * @return array<string, mixed>
     */
    private static function enrichSingleKecamatan(array $kec, array $completeKecMap, int $fallbackOrder = 0): array
    {
        $portalMetaMap = [
            'KATOI' => ['foto' => '/images/kecamatan/katoi.jpg', 'tag' => 'Pesisir & Agribisnis Cengkeh', 'order' => 1],
            'LAMBAI' => ['foto' => '/images/kecamatan/lambai.jpg', 'tag' => 'Perkebunan & Panorama Perbukitan', 'order' => 2],
            'LASUSUA' => ['foto' => '/images/kecamatan/lasusua.jpg', 'tag' => 'Ibu Kota & Wisata Bahari', 'order' => 3],
            'KODEOHA' => ['foto' => '/images/kecamatan/kodeoha.jpg', 'tag' => 'Sentra Utama Kakao Rakyat', 'order' => 4],
            'BATU PUTIH' => ['foto' => '/images/kecamatan/batu-putih.jpg', 'tag' => 'Tebing Pesisir & Hasil Bumi', 'order' => 5],
            'RANTEANGIN' => ['foto' => '/images/kecamatan/ranteangin.jpg', 'tag' => 'Lumbung Sawah & Lembah', 'order' => 6],
            'WAWO' => ['foto' => '/images/kecamatan/wawo.jpg', 'tag' => 'Danau Biru & Gerbang Selatan', 'order' => 7],
            'TIWU' => ['foto' => '/images/kecamatan/tiwu.jpg', 'tag' => 'Kakao & Agroforestri', 'order' => 8],
            'NGAPA' => ['foto' => '/images/kecamatan/ngapa.jpg', 'tag' => 'Pusat Perdagangan & Kakao', 'order' => 9],
            'WATUNOHU' => ['foto' => '/images/kecamatan/watunohu.jpg', 'tag' => 'Koridor Kakao & Rempah Lada', 'order' => 10],
            'PAKUE' => ['foto' => '/images/kecamatan/pakue.jpg', 'tag' => 'Lanskap Teluk Bone & Perkebunan', 'order' => 11],
            'PAKUE UTARA' => ['foto' => '/images/kecamatan/pakue-utara.jpg', 'tag' => 'Sentra Olahan Kakao & Kelapa', 'order' => 12],
            'PAKUE TENGAH' => ['foto' => '/images/kecamatan/pakue-tengah.jpg', 'tag' => 'Perbukitan Alami & Rempah Lada', 'order' => 13],
            'POREHU' => ['foto' => '/images/kecamatan/porehu.jpg', 'tag' => 'Episentrum Industri Minyak Nilam', 'order' => 14],
            'TOLALA' => ['foto' => '/images/kecamatan/tolala.jpg', 'tag' => 'Ujung Utara Bahari & Lada', 'order' => 15],
        ];

        $collapse = static function (?string $str): string {
            return str_replace([' ', '-', '_'], '', mb_strtoupper(trim((string) $str)));
        };

        $candidates = array_filter([
            $kec['nama'] ?? null,
            $kec['base_key'] ?? null,
            ...((isset($kec['aliases']) && is_array($kec['aliases'])) ? $kec['aliases'] : []),
        ]);
        $candidateCollapsed = array_map($collapse, $candidates);

        // Find portal meta default
        $defaultMeta = null;
        foreach ($portalMetaMap as $metaKey => $metaVal) {
            if (in_array($collapse($metaKey), $candidateCollapsed, true)) {
                $defaultMeta = $metaVal;
                break;
            }
        }

        // Find matching complete PODES 2025 kecamatan record by name/aliases
        $completeKec = null;
        foreach ($completeKecMap as $ckKey => $ckVal) {
            if (in_array($collapse($ckKey), $candidateCollapsed, true) || in_array($collapse($ckVal['nama'] ?? ''), $candidateCollapsed, true)) {
                $completeKec = $ckVal;
                break;
            }
        }

        $sumL = 0;
        $sumP = 0;
        $sumImk = 0;
        $sumBumdes = 0;
        $sumSekolah = 0;
        $sumFaskes = 0;
        $sumPln = 0;
        $sumAparat = 0;
        $commCounts = [];
        $featuredProducts = [];
        $featuredDesaCount = 0;

        $completeDesaList = is_array($completeKec['desa_list'] ?? null) ? $completeKec['desa_list'] : [];
        foreach ($completeDesaList as $cd) {
            $sumL += (int) ($cd['demografi']['penduduk_l'] ?? 0);
            $sumP += (int) ($cd['demografi']['penduduk_p'] ?? 0);
            $sumImk += (int) ($cd['ekonomi']['imk'] ?? 0);
            $sumBumdes += (int) ($cd['pemerintahan']['bumdes'] ?? 0);
            $sumSekolah += (int) ($cd['pendidikan']['total_sekolah'] ?? 0);
            $sumFaskes += (int) ($cd['kesehatan']['total_faskes'] ?? 0);
            $sumPln += (int) ($cd['lingkungan']['pln_kk'] ?? 0);
            $sumAparat += (int) ($cd['pemerintahan']['total_aparat'] ?? 0);

            $comm = trim((string) ($cd['ekonomi']['komoditas'] ?? ''));
            if ($comm !== '' && $comm !== '-') {
                $commCounts[$comm] = ($commCounts[$comm] ?? 0) + 1;
            }

            $m = trim((string) ($cd['ekonomi']['prod_unggulan_makanan'] ?? ''));
            $nm = trim((string) ($cd['ekonomi']['prod_unggulan_non_makanan'] ?? ''));
            $hasProd = false;
            if ($m !== '' && $m !== '-') {
                $hasProd = true;
                if (!in_array($m, $featuredProducts, true)) {
                    $featuredProducts[] = $m;
                }
            }
            if ($nm !== '' && $nm !== '-') {
                $hasProd = true;
                if (!in_array($nm, $featuredProducts, true)) {
                    $featuredProducts[] = $nm;
                }
            }
            if ($hasProd) {
                $featuredDesaCount++;
            }
        }

        arsort($commCounts);
        $dominantCommFromDesa = (string) (array_key_first($commCounts) ?? '');

        $pendudukL = array_key_exists('penduduk_l', $kec) && $kec['penduduk_l'] !== null
            ? (int) $kec['penduduk_l']
            : ($sumL > 0 ? $sumL : (int) ($completeKec['penduduk_l'] ?? 0));
        $pendudukP = array_key_exists('penduduk_p', $kec) && $kec['penduduk_p'] !== null
            ? (int) $kec['penduduk_p']
            : ($sumP > 0 ? $sumP : (int) ($completeKec['penduduk_p'] ?? 0));
        $pendudukTotal = array_key_exists('penduduk_total', $kec) && $kec['penduduk_total'] !== null
            ? (int) $kec['penduduk_total']
            : ($pendudukL + $pendudukP);

        $desaArr = $kec['desaList'] ?? $kec['desa_list'] ?? [];
        $desaCount = isset($kec['desa_count']) && (int) $kec['desa_count'] > 0
            ? (int) $kec['desa_count']
            : (count($desaArr) > 0 ? count($desaArr) : count($completeDesaList));

        $kec['foto'] = !empty($kec['foto'])
            ? (string) $kec['foto']
            : ($defaultMeta['foto'] ?? '/images/jadesta/kebun_kakao_totallang.jpg');
        $kec['tag'] = !empty($kec['tag'])
            ? (string) $kec['tag']
            : ($defaultMeta['tag'] ?? (string) ($kec['potensi_utama'] ?? 'Potensi Wilayah Kolaka Utara'));
        $kec['portal_order'] = isset($kec['urutan']) && (int) $kec['urutan'] > 0
            ? (int) $kec['urutan']
            : ($defaultMeta['order'] ?? ($fallbackOrder + 16));
        $kec['desa_count'] = $desaCount;
        $kec['penduduk_l'] = $pendudukL;
        $kec['penduduk_p'] = $pendudukP;
        $kec['penduduk_total'] = $pendudukTotal;
        $kec['imk'] = array_key_exists('imk', $kec) && $kec['imk'] !== null
            ? (int) $kec['imk']
            : (int) ($completeKec['imk'] ?? $sumImk);
        $kec['bumdes'] = array_key_exists('bumdes', $kec) && $kec['bumdes'] !== null
            ? (int) $kec['bumdes']
            : (int) ($completeKec['bumdes'] ?? $sumBumdes);
        $kec['total_sekolah'] = array_key_exists('total_sekolah', $kec) && $kec['total_sekolah'] !== null
            ? (int) $kec['total_sekolah']
            : (int) ($completeKec['sekolah'] ?? $sumSekolah);
        $kec['total_faskes'] = array_key_exists('total_faskes', $kec) && $kec['total_faskes'] !== null
            ? (int) $kec['total_faskes']
            : (int) ($completeKec['faskes'] ?? $sumFaskes);
        $kec['pln_kk'] = array_key_exists('pln_kk', $kec) && $kec['pln_kk'] !== null
            ? (int) $kec['pln_kk']
            : (int) ($completeKec['pln_kk'] ?? $sumPln);
        $kec['aparat'] = array_key_exists('aparat', $kec) && $kec['aparat'] !== null
            ? (int) $kec['aparat']
            : (int) ($completeKec['aparat'] ?? $sumAparat);
        $kec['komoditas_dominan'] = !empty($kec['komoditas_dominan'])
            ? (string) $kec['komoditas_dominan']
            : ($dominantCommFromDesa !== '' ? $dominantCommFromDesa : (string) ($kec['komoditas'] ?? 'Kakao & Cengkeh'));
        $kec['produk_unggulan'] = array_key_exists('produk_unggulan', $kec) && $kec['produk_unggulan'] !== null
            ? (string) $kec['produk_unggulan']
            : implode(', ', array_slice($featuredProducts, 0, 8));
        $kec['produk_unggulan_desa_count'] = array_key_exists('produk_unggulan_desa_count', $kec) && $kec['produk_unggulan_desa_count'] !== null
            ? (int) $kec['produk_unggulan_desa_count']
            : $featuredDesaCount;

        return $kec;
    }

    /**
     * Create a new Kecamatan or update/rename an existing Kecamatan in PODES master data.
     */
    public function saveKecamatan(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator yang diizinkan menambah atau mengubah data Kecamatan.',
            ], 403);
        }

        $validated = $request->validate([
            'original_nama' => 'nullable|string|max:100',
            'nama' => 'required|string|max:100',
            'kode' => 'nullable|string|max:30',
            'ipd' => 'nullable|numeric|min:0|max:100',
            'status_ipd' => 'nullable|string',
            'tag' => 'nullable|string|max:150',
            'foto' => 'nullable|string|max:255',
            'foto_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'komoditas' => 'nullable|string|max:255',
            'komoditas_dominan' => 'nullable|string|max:255',
            'potensi_utama' => 'nullable|string|max:255',
            'odtw' => 'nullable|string|max:255',
            'produk_unggulan' => 'nullable|string|max:500',
            'produk_unggulan_desa_count' => 'nullable|integer|min:0',
            'penduduk_total' => 'nullable|integer|min:0',
            'penduduk_l' => 'nullable|integer|min:0',
            'penduduk_p' => 'nullable|integer|min:0',
            'imk' => 'nullable|integer|min:0',
            'bumdes' => 'nullable|integer|min:0',
            'total_sekolah' => 'nullable|integer|min:0',
            'total_faskes' => 'nullable|integer|min:0',
            'pln_kk' => 'nullable|integer|min:0',
            'desa_count' => 'nullable|integer|min:0',
            'lat' => 'nullable|numeric|between:-90,90',
            'lng' => 'nullable|numeric|between:-180,180',
        ]);

        $validated['ipd'] = (float) ($validated['ipd'] ?? 70);
        $validated['status_ipd'] = $validated['status_ipd'] ?? 'Mandiri';

        $newNama = trim($validated['nama']);
        if ($newNama === '') {
            return response()->json([
                'success' => false,
                'message' => 'Nama Kecamatan tidak boleh kosong.',
            ], 422);
        }

        $podesFile = database_path('data/podes_master.json');
        if (!file_exists($podesFile)) {
            return response()->json([
                'success' => false,
                'message' => 'File data podes_master.json tidak ditemukan.',
            ], 404);
        }

        $kecamatanList = json_decode(file_get_contents($podesFile), true) ?: [];
        $originalNama = trim((string) ($validated['original_nama'] ?? ''));
        $isEdit = $originalNama !== '';
        $editIndex = null;

        if ($isEdit) {
            foreach ($kecamatanList as $idx => $kec) {
                $existingNama = trim((string) ($kec['nama'] ?? ''));
                if (mb_strtoupper($existingNama) === mb_strtoupper($originalNama)) {
                    $editIndex = $idx;
                    break;
                }
            }

            if ($editIndex === null) {
                return response()->json([
                    'success' => false,
                    'message' => "Kecamatan {$originalNama} tidak ditemukan di data master.",
                ], 404);
            }
        }

        // Prevent duplicate Kecamatan names (case-insensitive)
        foreach ($kecamatanList as $idx => $kec) {
            if ($isEdit && $idx === $editIndex) {
                continue;
            }
            $existingNama = trim((string) ($kec['nama'] ?? ''));
            if (mb_strtoupper($existingNama) === mb_strtoupper($newNama)) {
                return response()->json([
                    'success' => false,
                    'message' => "Nama Kecamatan {$newNama} sudah terdaftar.",
                ], 422);
            }
        }

        // Handle uploaded Kecamatan card photo if present
        $uploadedFotoUrl = null;
        if ($request->hasFile('foto_file')) {
            $file = $request->file('foto_file');
            $targetDir = public_path('images/kecamatan');
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $slug = Str::slug($newNama) ?: 'kecamatan';
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = $slug . '-' . time() . '-' . Str::lower(Str::random(4)) . '.' . $ext;
            $file->move($targetDir, $filename);
            $uploadedFotoUrl = '/images/kecamatan/' . $filename;
        }

        $oldNama = null;
        $savedKecamatan = [];

        if ($isEdit) {
            $oldNama = trim((string) ($kecamatanList[$editIndex]['nama'] ?? $originalNama));
            $aliases = $kecamatanList[$editIndex]['aliases'] ?? [];
            if (!is_array($aliases)) {
                $aliases = [];
            }
            if (!isset($kecamatanList[$editIndex]['base_key']) || trim((string) $kecamatanList[$editIndex]['base_key']) === '') {
                $kecamatanList[$editIndex]['base_key'] = $oldNama;
            }
            if (mb_strtoupper($oldNama) !== mb_strtoupper($newNama) && !in_array($oldNama, $aliases, true)) {
                $aliases[] = $oldNama;
            }
            $kecamatanList[$editIndex]['aliases'] = $aliases;
            $kecamatanList[$editIndex]['nama'] = $newNama;

            $kodeInput = trim((string) ($validated['kode'] ?? ''));
            if ($kodeInput !== '') {
                $kecamatanList[$editIndex]['kode'] = $kodeInput;
            }

            $kecamatanList[$editIndex]['ipd'] = (float) $validated['ipd'];
            $kecamatanList[$editIndex]['status_ipd'] = $validated['status_ipd'];

            if ($uploadedFotoUrl !== null) {
                $kecamatanList[$editIndex]['foto'] = $uploadedFotoUrl;
            } elseif (isset($validated['foto']) && trim((string) $validated['foto']) !== '') {
                $kecamatanList[$editIndex]['foto'] = trim((string) $validated['foto']);
            }

            if (array_key_exists('tag', $validated) && trim((string) $validated['tag']) !== '') {
                $kecamatanList[$editIndex]['tag'] = trim((string) $validated['tag']);
            }

            $komoditasInput = trim((string) ($validated['komoditas'] ?? ''));
            if ($komoditasInput !== '') {
                $kecamatanList[$editIndex]['komoditas'] = $komoditasInput;
            }

            if (array_key_exists('komoditas_dominan', $validated) && trim((string) $validated['komoditas_dominan']) !== '') {
                $kecamatanList[$editIndex]['komoditas_dominan'] = trim((string) $validated['komoditas_dominan']);
            }

            $potensiInput = trim((string) ($validated['potensi_utama'] ?? ''));
            if ($potensiInput !== '') {
                $kecamatanList[$editIndex]['potensi_utama'] = $potensiInput;
            }

            $odtwInput = trim((string) ($validated['odtw'] ?? ''));
            if ($odtwInput !== '') {
                $kecamatanList[$editIndex]['odtw'] = $odtwInput;
            }

            if (array_key_exists('produk_unggulan', $validated) && $validated['produk_unggulan'] !== null) {
                $kecamatanList[$editIndex]['produk_unggulan'] = trim((string) $validated['produk_unggulan']);
            }
            if (isset($validated['produk_unggulan_desa_count'])) {
                $kecamatanList[$editIndex]['produk_unggulan_desa_count'] = (int) $validated['produk_unggulan_desa_count'];
            }

            if (isset($validated['penduduk_l']) || isset($validated['penduduk_p']) || isset($validated['penduduk_total'])) {
                $hasL = isset($validated['penduduk_l']);
                $hasP = isset($validated['penduduk_p']);
                $hasTotal = isset($validated['penduduk_total']);
                $valL = $hasL ? (int) $validated['penduduk_l'] : (int) ($kecamatanList[$editIndex]['penduduk_l'] ?? 0);
                $valP = $hasP ? (int) $validated['penduduk_p'] : (int) ($kecamatanList[$editIndex]['penduduk_p'] ?? 0);

                if ($hasTotal && (!(isset($validated['penduduk_l']) && isset($validated['penduduk_p'])) || (int) $validated['penduduk_total'] !== ($valL + $valP))) {
                    $totalPop = (int) $validated['penduduk_total'];
                    $prevSum = $valL + $valP;
                    if ($prevSum > 0 && (!$hasL || !$hasP || $prevSum === (int) ($kecamatanList[$editIndex]['penduduk_total'] ?? $prevSum))) {
                        $valL = (int) round($totalPop * ($valL / $prevSum));
                        $valP = max(0, $totalPop - $valL);
                    }
                    $kecamatanList[$editIndex]['penduduk_total'] = $totalPop;
                    $kecamatanList[$editIndex]['penduduk_l'] = $valL;
                    $kecamatanList[$editIndex]['penduduk_p'] = $valP;
                } else {
                    $kecamatanList[$editIndex]['penduduk_l'] = $valL;
                    $kecamatanList[$editIndex]['penduduk_p'] = $valP;
                    $kecamatanList[$editIndex]['penduduk_total'] = $valL + $valP;
                }
            }

            foreach (['imk', 'bumdes', 'total_sekolah', 'total_faskes', 'pln_kk'] as $intField) {
                if (isset($validated[$intField])) {
                    $kecamatanList[$editIndex][$intField] = (int) $validated[$intField];
                }
            }

            if (array_key_exists('lat', $validated) && $validated['lat'] !== null) {
                $kecamatanList[$editIndex]['lat'] = (float) $validated['lat'];
            }
            if (array_key_exists('lng', $validated) && $validated['lng'] !== null) {
                $kecamatanList[$editIndex]['lng'] = (float) $validated['lng'];
            }

            $desaList = $kecamatanList[$editIndex]['desaList'] ?? $kecamatanList[$editIndex]['desa_list'] ?? [];
            $kecamatanList[$editIndex]['desa_count'] = isset($validated['desa_count']) && (int) $validated['desa_count'] > 0
                ? (int) $validated['desa_count']
                : count($desaList);
            $savedKecamatan = $kecamatanList[$editIndex];
        } else {
            $kodeInput = trim((string) ($validated['kode'] ?? ''));
            $kodeValue = $kodeInput !== '' ? $kodeInput : $this->generateNextKecamatanCode($kecamatanList);
            $valL = isset($validated['penduduk_l']) ? (int) $validated['penduduk_l'] : 0;
            $valP = isset($validated['penduduk_p']) ? (int) $validated['penduduk_p'] : 0;
            $valTotal = isset($validated['penduduk_total']) ? (int) $validated['penduduk_total'] : ($valL + $valP);
            if ($valTotal > 0 && $valL === 0 && $valP === 0) {
                $valL = (int) ceil($valTotal / 2);
                $valP = max(0, $valTotal - $valL);
            }

            $savedKecamatan = [
                'kode' => $kodeValue,
                'nama' => $newNama,
                'base_key' => $newNama,
                'aliases' => [],
                'foto' => $uploadedFotoUrl ?? (trim((string) ($validated['foto'] ?? '')) !== '' ? trim((string) $validated['foto']) : '/images/jadesta/kebun_kakao_totallang.jpg'),
                'tag' => trim((string) ($validated['tag'] ?? '')) !== '' ? trim((string) $validated['tag']) : 'Wilayah Kecamatan Baru',
                'lat' => isset($validated['lat']) && $validated['lat'] !== null ? (float) $validated['lat'] : -3.5291,
                'lng' => isset($validated['lng']) && $validated['lng'] !== null ? (float) $validated['lng'] : 120.9855,
                'ipd' => (float) $validated['ipd'],
                'status_ipd' => $validated['status_ipd'],
                'potensi_utama' => trim((string) ($validated['potensi_utama'] ?? '')) !== ''
                    ? trim((string) $validated['potensi_utama'])
                    : 'Pengembangan Ekonomi & Agribisnis Wilayah',
                'komoditas' => trim((string) ($validated['komoditas'] ?? '')) !== ''
                    ? trim((string) $validated['komoditas'])
                    : 'Kakao, Cengkeh, Kelapa',
                'komoditas_dominan' => trim((string) ($validated['komoditas_dominan'] ?? '')) !== ''
                    ? trim((string) $validated['komoditas_dominan'])
                    : (trim((string) ($validated['komoditas'] ?? '')) !== '' ? trim((string) $validated['komoditas']) : 'Kakao & Cengkeh'),
                'produk_unggulan' => trim((string) ($validated['produk_unggulan'] ?? '')),
                'produk_unggulan_desa_count' => isset($validated['produk_unggulan_desa_count']) ? (int) $validated['produk_unggulan_desa_count'] : 0,
                'penduduk_l' => $valL,
                'penduduk_p' => $valP,
                'penduduk_total' => $valTotal,
                'imk' => isset($validated['imk']) ? (int) $validated['imk'] : 0,
                'bumdes' => isset($validated['bumdes']) ? (int) $validated['bumdes'] : 0,
                'total_sekolah' => isset($validated['total_sekolah']) ? (int) $validated['total_sekolah'] : 0,
                'total_faskes' => isset($validated['total_faskes']) ? (int) $validated['total_faskes'] : 0,
                'pln_kk' => isset($validated['pln_kk']) ? (int) $validated['pln_kk'] : 0,
                'desa_count' => isset($validated['desa_count']) ? (int) $validated['desa_count'] : 0,
                'odtw' => trim((string) ($validated['odtw'] ?? '')) !== ''
                    ? trim((string) $validated['odtw'])
                    : '-',
                'desaList' => [],
            ];

            $kecamatanList[] = $savedKecamatan;
        }

        file_put_contents($podesFile, json_encode($kecamatanList, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        if ($isEdit && $oldNama !== null && mb_strtoupper($oldNama) !== mb_strtoupper($newNama)) {
            $this->propagateKecamatanRename($oldNama, $newNama);
        }

        $enrichedList = self::getEnrichedKecamatanList();
        $enrichedSaved = $savedKecamatan;
        foreach ($enrichedList as $item) {
            if (mb_strtoupper((string) ($item['nama'] ?? '')) === mb_strtoupper($newNama)) {
                $enrichedSaved = $item;
                break;
            }
        }

        return response()->json([
            'success' => true,
            'mode' => $isEdit ? 'edit' : 'create',
            'old_nama' => $oldNama,
            'total_kecamatan' => count($kecamatanList),
            'message' => $isEdit
                ? "Data Kecamatan {$newNama} berhasil diperbarui!"
                : "Kecamatan baru {$newNama} berhasil ditambahkan!",
            'kecamatan' => $enrichedSaved,
        ]);
    }

    /**
     * Generate the next Kemendagri-style 74.08.XX code for a new Kecamatan.
     *
     * @param  array<int, array<string, mixed>>  $kecamatanList
     */
    private function generateNextKecamatanCode(array $kecamatanList): string
    {
        $maxSuffix = 0;

        foreach ($kecamatanList as $kec) {
            $kode = trim((string) ($kec['kode'] ?? ''));
            if (preg_match('/^74\.08\.(\d+)$/', $kode, $matches) === 1) {
                $num = (int) $matches[1];
                if ($num > $maxSuffix) {
                    $maxSuffix = $num;
                }
            }
        }

        return sprintf('74.08.%02d', $maxSuffix + 1);
    }

    /**
     * Propagate a Kecamatan rename to Operator Desa user records and PODES tabular JSON.
     */
    private function propagateKecamatanRename(string $oldNama, string $newNama): void
    {
        $oldUpper = mb_strtoupper(trim($oldNama));
        $newUpper = mb_strtoupper(trim($newNama));
        $oldCollapsed = str_replace([' ', '-', '_'], '', $oldUpper);

        User::whereRaw('UPPER(kecamatan) = ?', [$oldUpper])
            ->update(['kecamatan' => $newUpper]);

        $dataPath = database_path('data/podes_all_tables.json');
        if (!file_exists($dataPath)) {
            return;
        }

        $allData = json_decode(file_get_contents($dataPath), true);
        if (!is_array($allData)) {
            return;
        }

        $dirty = false;
        foreach ($allData as &$moduleTables) {
            if (!is_array($moduleTables)) {
                continue;
            }
            foreach ($moduleTables as &$tableData) {
                if (!isset($tableData['rows']) || !is_array($tableData['rows'])) {
                    continue;
                }
                foreach ($tableData['rows'] as &$row) {
                    $rowKec = mb_strtoupper(trim((string) ($row['kecamatan'] ?? '')));
                    if ($rowKec === '') {
                        continue;
                    }
                    $rowCollapsed = str_replace([' ', '-', '_'], '', $rowKec);
                    if ($rowKec === $oldUpper || $rowCollapsed === $oldCollapsed) {
                        $row['kecamatan'] = $newUpper;
                        $dirty = true;
                    }
                }
            }
        }

        if ($dirty) {
            file_put_contents($dataPath, json_encode($allData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
    }

    /**
     * Sync PODES files from storage/app/podes_raw.
     */
    public function syncPodesFiles()
    {
        $scriptCatalog = database_path('data/build_podes_catalog.py');
        if (file_exists($scriptCatalog)) {
            shell_exec("python " . escapeshellarg($scriptCatalog));
        }

        $script = database_path('data/build_podes_tables_data.py');
        if (file_exists($script)) {
            shell_exec("python " . escapeshellarg($script));
        }

        return back()->with('success', '12 File Spreadsheet PODES berhasil disinkronkan ke basis data!');
    }

    /**
     * Upload a new or replacement PODES Excel (.xlsx/.xls) workbook into storage/app/podes_raw
     * and trigger catalog/table/portal synchronization when valid.
     */
    public function uploadPodesExcel(Request $request): JsonResponse|\Illuminate\Http\RedirectResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User) || $authUser->isOperatorDesa() || $authUser->isAdminBps()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya Administrator Desa Madani yang diizinkan mengunggah file master Excel PODES.',
                ], 403);
            }

            return back()->withErrors(['excel_file' => 'Hanya Administrator Desa Madani yang diizinkan mengunggah file Excel PODES.']);
        }

        $validated = $request->validate([
            'excel_file' => ['required', 'file', 'extensions:xlsx,xls', 'max:25600'],
            'target_module' => ['nullable', 'string', 'max:255'],
        ], [
            'excel_file.required' => 'Silakan pilih file Excel (.xlsx atau .xls) terlebih dahulu.',
            'excel_file.extensions' => 'Format file harus berupa Excel (.xlsx atau .xls).',
            'excel_file.max' => 'Ukuran file Excel maksimal 25 MB.',
        ]);

        $file = $request->file('excel_file');
        $rawDir = storage_path('app/podes_raw');
        if (!is_dir($rawDir)) {
            mkdir($rawDir, 0755, true);
        }

        $targetModule = trim((string) ($validated['target_module'] ?? ''));
        if ($targetModule !== '') {
            $safeName = basename($targetModule);
        } else {
            $ext = strtolower($file->getClientOriginalExtension() ?: 'xlsx');
            $base = preg_replace('/[^A-Za-z0-9._\-\s,()]+/', '', pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            $base = trim((string) $base) !== '' ? trim((string) $base) : ('PODES_UPLOAD_' . time());
            $safeName = $base . '.' . $ext;
        }

        if (!preg_match('/\.(xlsx|xls)$/i', $safeName)) {
            $safeName .= '.xlsx';
        }

        $file->move($rawDir, $safeName);
        $savedPath = $rawDir . DIRECTORY_SEPARATOR . $safeName;

        $syncedData = false;
        if ($this->isValidXlsxWorkbook($savedPath)) {
            $scriptCatalog = database_path('data/build_podes_catalog.py');
            if (file_exists($scriptCatalog)) {
                shell_exec('python ' . escapeshellarg($scriptCatalog));
            }

            $scriptTables = database_path('data/build_podes_tables_data.py');
            if (file_exists($scriptTables)) {
                shell_exec('python ' . escapeshellarg($scriptTables));
            }

            $this->syncPodesToPortal();
            $syncedData = true;
        }

        $message = $syncedData
            ? "File Excel \"{$safeName}\" berhasil dimasukkan & disinkronkan ke basis data PODES!"
            : "File Excel \"{$safeName}\" berhasil disimpan ke storage/app/podes_raw/.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'filename' => $safeName,
                'synced' => $syncedData,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Check whether the uploaded file is a genuine OOXML (.xlsx) workbook archive.
     */
    private function isValidXlsxWorkbook(string $path): bool
    {
        if (!file_exists($path) || filesize($path) < 100 || !class_exists(\ZipArchive::class)) {
            return false;
        }

        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            return false;
        }

        $hasWorkbook = $zip->locateName('xl/workbook.xml') !== false;
        $zip->close();

        return $hasWorkbook;
    }

    /**
     * Read and preview sheets, columns, and sample rows from an uploaded .xlsx file
     * without saving to the master dataset yet.
     */
    public function previewPodesExcel(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User) || $authUser->isOperatorDesa() || $authUser->isAdminBps()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator Desa Madani yang diizinkan membaca preview Excel PODES.',
            ], 403);
        }

        $tmpDir = storage_path('app/podes_tmp');
        if (!is_dir($tmpDir)) {
            mkdir($tmpDir, 0755, true);
        }
        $this->pruneExpiredTmpExcelFiles($tmpDir);

        $uploadToken = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $request->input('upload_token', ''));
        $filename = trim((string) $request->input('filename', ''));

        if ($request->hasFile('excel_file')) {
            $request->validate([
                'excel_file' => ['required', 'file', 'extensions:xlsx,xls', 'max:25600'],
            ], [
                'excel_file.required' => 'Silakan pilih file Excel (.xlsx) terlebih dahulu.',
                'excel_file.extensions' => 'Format file harus berupa Excel (.xlsx).',
                'excel_file.max' => 'Ukuran file Excel maksimal 25 MB.',
            ]);

            $file = $request->file('excel_file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'xlsx');
            if ($ext === 'xls') {
                return response()->json([
                    'success' => false,
                    'message' => 'Format .xls (Excel lama) belum mendukung preview otomatis. Silakan Save As ke format .xlsx lalu unggah ulang.',
                ], 422);
            }

            $uploadToken = Str::random(24);
            $filename = basename($file->getClientOriginalName());
            $file->move($tmpDir, $uploadToken . '.xlsx');
        }

        if ($uploadToken === '' || !file_exists($tmpDir . DIRECTORY_SEPARATOR . $uploadToken . '.xlsx')) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi preview file Excel tidak ditemukan. Silakan pilih file Excel kembali.',
            ], 404);
        }

        $tmpPath = $tmpDir . DIRECTORY_SEPARATOR . $uploadToken . '.xlsx';
        if (!$this->isValidXlsxWorkbook($tmpPath)) {
            @unlink($tmpPath);
            return response()->json([
                'success' => false,
                'message' => 'File tidak terbaca sebagai workbook .xlsx yang valid. Pastikan file tidak rusak atau terenkripsi password.',
            ], 422);
        }

        $requestedSheet = $request->input('sheet');
        $parsed = $this->parseXlsxWorkbookForPreview($tmpPath, is_string($requestedSheet) ? $requestedSheet : null);
        if (!$parsed['success']) {
            return response()->json($parsed, 422);
        }

        return response()->json([
            'success' => true,
            'upload_token' => $uploadToken,
            'filename' => $filename !== '' ? $filename : 'Dokumen.xlsx',
            'sheets' => $parsed['sheets'],
            'selected_sheet' => $parsed['selected_sheet'],
            'title' => $parsed['title'],
            'columns' => $parsed['columns'],
            'preview_rows' => $parsed['rows'],
            'total_rows' => count($parsed['rows']),
            'suggested_key_col' => $parsed['suggested_key_col'],
        ]);
    }

    /**
     * Import only the user-selected & mapped columns from a previously previewed .xlsx file
     * into the target PODES module & table, then sync to /portal/peta.
     */
    public function importPodesExcelColumns(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User) || $authUser->isOperatorDesa() || $authUser->isAdminBps()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator Desa Madani yang diizinkan mengimpor kolom Excel PODES.',
            ], 403);
        }

        $validated = $request->validate([
            'upload_token' => ['required', 'string', 'regex:/^[A-Za-z0-9_-]+$/'],
            'sheet' => ['required', 'string', 'max:120'],
            'target_module' => ['required', 'string', 'max:255'],
            'target_table' => ['required', 'string', 'max:64'],
            'key_col' => ['required', 'string', 'regex:/^[A-Z]{1,3}$/'],
            'selected_columns' => ['required', 'array', 'min:1'],
            'selected_columns.*.source_col' => ['required', 'string', 'regex:/^[A-Z]{1,3}$/'],
            'selected_columns.*.target_col' => ['required', 'string', 'max:20'],
            'selected_columns.*.label' => ['nullable', 'string', 'max:255'],
        ], [
            'selected_columns.required' => 'Pilih minimal 1 kolom Excel yang ingin diinput.',
            'selected_columns.min' => 'Pilih minimal 1 kolom Excel yang ingin diinput.',
        ]);

        $tmpPath = storage_path('app/podes_tmp/' . $validated['upload_token'] . '.xlsx');
        if (!file_exists($tmpPath) || !$this->isValidXlsxWorkbook($tmpPath)) {
            return response()->json([
                'success' => false,
                'message' => 'File preview sudah kedaluwarsa. Silakan pilih file Excel lagi.',
            ], 404);
        }

        $parsed = $this->parseXlsxWorkbookForPreview($tmpPath, $validated['sheet']);
        if (!$parsed['success']) {
            return response()->json($parsed, 422);
        }

        $dataPath = database_path('data/podes_all_tables.json');
        if (!file_exists($dataPath)) {
            return response()->json([
                'success' => false,
                'message' => 'Basis data PODES (podes_all_tables.json) tidak ditemukan.',
            ], 404);
        }

        $allData = json_decode(file_get_contents($dataPath), true) ?: [];
        $targetModule = $validated['target_module'];
        $targetTable = $validated['target_table'];

        if (!isset($allData[$targetModule][$targetTable]['rows'])) {
            return response()->json([
                'success' => false,
                'message' => "Tabel tujuan {$targetTable} pada modul {$targetModule} tidak ditemukan.",
            ], 404);
        }

        $existingCols = $allData[$targetModule][$targetTable]['columns'] ?? [];
        $existingColLetters = array_map(fn ($c) => strtoupper((string) ($c['col'] ?? '')), $existingCols);

        $columnMappings = [];
        $addedColumns = 0;
        foreach ($validated['selected_columns'] as $sel) {
            $srcCol = strtoupper($sel['source_col']);
            $tgtCol = strtoupper(trim((string) $sel['target_col']));
            $label = trim((string) ($sel['label'] ?? ''));

            if ($tgtCol === '__NEW__' || !preg_match('/^[A-Z]{1,3}$/', $tgtCol)) {
                $tgtCol = $this->nextAvailableExcelColumn($existingColLetters);
                $existingColLetters[] = $tgtCol;
                $existingCols[] = [
                    'col' => $tgtCol,
                    'label' => $label !== '' ? $label : "Kolom {$tgtCol}",
                ];
                $addedColumns++;
            } elseif (!in_array($tgtCol, $existingColLetters, true)) {
                $existingColLetters[] = $tgtCol;
                $existingCols[] = [
                    'col' => $tgtCol,
                    'label' => $label !== '' ? $label : "Kolom {$tgtCol}",
                ];
                $addedColumns++;
            }

            $columnMappings[] = [
                'source_col' => $srcCol,
                'target_col' => $tgtCol,
            ];
        }
        $allData[$targetModule][$targetTable]['columns'] = $existingCols;

        // Index source rows from uploaded sheet by normalized village name
        $keyCol = strtoupper($validated['key_col']);
        $sourceByDesa = [];
        $sourceByDesaAndKec = [];
        $kecHints = ['RANTEANGIN', 'LAMBAI', 'WAWO', 'LASUSUA', 'KATOI', 'KODEOHA', 'TIWU', 'NGAPA', 'WATUNOHU', 'PAKUE', 'PAKUETENGAH', 'PAKUEUTARA', 'BATUPUTIH', 'POREHU', 'TOLALA'];
        $currentSrcKec = '';

        foreach ($parsed['rows'] as $srcRow) {
            $rawName = trim((string) ($srcRow['values'][$keyCol] ?? ''));
            if ($rawName === '') {
                continue;
            }
            $collapsedUpper = str_replace([' ', '-', '_'], '', strtoupper($rawName));
            if (in_array($collapsedUpper, $kecHints, true)) {
                $currentSrcKec = $collapsedUpper;
                continue;
            }
            $cleanDesa = $this->normalizeDesaKeyForImport($rawName);
            if ($cleanDesa === '' || str_contains(strtoupper($rawName), 'KOLAKA UTARA') || str_contains(strtoupper($rawName), 'KABUPATEN')) {
                continue;
            }

            $sourceByDesa[$cleanDesa] = $srcRow['values'];
            if ($currentSrcKec !== '') {
                $sourceByDesaAndKec[$currentSrcKec . '|' . $cleanDesa] = $srcRow['values'];
            }
        }

        $updatedRows = 0;
        $batchSyncRows = [];
        foreach ($allData[$targetModule][$targetTable]['rows'] as &$row) {
            if (!empty($row['is_total']) || empty($row['desa'])) {
                continue;
            }
            $rowDesa = $this->normalizeDesaKeyForImport((string) $row['desa']);
            $rowKec = str_replace([' ', '-', '_'], '', strtoupper((string) ($row['kecamatan'] ?? '')));

            $matchedValues = $sourceByDesaAndKec[$rowKec . '|' . $rowDesa] ?? ($sourceByDesa[$rowDesa] ?? null);
            if ($matchedValues === null) {
                continue;
            }

            if (!isset($row['values']) || !is_array($row['values'])) {
                $row['values'] = [];
            }

            $mappedForDesa = [];
            foreach ($columnMappings as $map) {
                $val = $matchedValues[$map['source_col']] ?? '';
                if ($val === '-' || $val === '−') {
                    $val = '0';
                }
                $row['values'][$map['target_col']] = (string) $val;
                $mappedForDesa[$map['target_col']] = (string) $val;
            }
            $batchSyncRows[] = [
                'kecamatan' => strtoupper((string) ($row['kecamatan'] ?? '')),
                'desa' => strtoupper((string) $row['desa']),
                'values' => $mappedForDesa,
            ];
            $updatedRows++;
        }
        unset($row);

        file_put_contents($dataPath, json_encode($allData, JSON_UNESCAPED_UNICODE));
        $syncResult = $this->syncBatchPodesRowsToPortal($targetModule, $targetTable, $batchSyncRows);
        @unlink($tmpPath);

        $colCount = count($columnMappings);
        return response()->json([
            'success' => true,
            'updated_rows' => $updatedRows,
            'imported_columns' => $colCount,
            'added_columns' => $addedColumns,
            'synced_to_portal' => (bool) ($syncResult['success'] ?? false),
            'message' => "{$colCount} kolom terpilih dari Excel berhasil diinput ke {$updatedRows} baris desa pada {$targetTable}!",
            'portal_aggregate' => self::getPortalAggregateSummary(),
        ]);
    }

    /**
     * Parse an OOXML (.xlsx) file cleanly using PHP ZipArchive & SimpleXML for preview & import.
     *
     * @return array{success: bool, message?: string, sheets?: array<int, array<string, mixed>>, selected_sheet?: string, title?: string, columns?: array<int, array<string, string>>, rows?: array<int, array<string, mixed>>, suggested_key_col?: string}
     */
    private function parseXlsxWorkbookForPreview(string $path, ?string $requestedSheet = null): array
    {
        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            return ['success' => false, 'message' => 'Gagal membuka arsip .xlsx.'];
        }

        try {
            $sharedStrings = [];
            $ssXml = $zip->getFromName('xl/sharedStrings.xml');
            if ($ssXml !== false) {
                $ssTree = @simplexml_load_string($ssXml);
                if ($ssTree !== false) {
                    foreach ($ssTree->si as $si) {
                        if (isset($si->t)) {
                            $sharedStrings[] = (string) $si->t;
                        } else {
                            $parts = [];
                            foreach ($si->r as $run) {
                                $parts[] = (string) ($run->t ?? '');
                            }
                            $sharedStrings[] = implode('', $parts);
                        }
                    }
                }
            }

            $wbXml = $zip->getFromName('xl/workbook.xml');
            $relsXml = $zip->getFromName('xl/_rels/workbook.xml.rels');
            if ($wbXml === false || $relsXml === false) {
                return ['success' => false, 'message' => 'Struktur XML workbook (.xlsx) tidak lengkap.'];
            }

            $wbTree = @simplexml_load_string($wbXml);
            $relsTree = @simplexml_load_string($relsXml);
            if ($wbTree === false || $relsTree === false) {
                return ['success' => false, 'message' => 'Gagal membaca metadata sheet pada workbook Excel.'];
            }

            $relMap = [];
            foreach ($relsTree->Relationship as $rel) {
                $id = (string) $rel['Id'];
                $target = ltrim((string) $rel['Target'], '/');
                if (!str_starts_with($target, 'xl/')) {
                    $target = 'xl/' . $target;
                }
                $relMap[$id] = $target;
            }

            $sheetTargets = [];
            $sheetsMeta = [];
            foreach ($wbTree->sheets->sheet as $sheetEl) {
                $name = (string) $sheetEl['name'];
                $rAttrs = $sheetEl->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships');
                $rId = (string) ($rAttrs['id'] ?? '');
                if ($name !== '' && isset($relMap[$rId])) {
                    $sheetTargets[$name] = $relMap[$rId];
                    $sheetsMeta[] = ['name' => $name];
                }
            }

            if (empty($sheetTargets)) {
                return ['success' => false, 'message' => 'Tidak ditemukan sheet yang dapat dibaca pada file Excel ini.'];
            }

            $selectedSheet = ($requestedSheet !== null && isset($sheetTargets[$requestedSheet]))
                ? $requestedSheet
                : array_key_first($sheetTargets);

            // Prefer first non-MONITORING sheet by default when none explicitly requested
            if ($requestedSheet === null) {
                foreach (array_keys($sheetTargets) as $candidate) {
                    if (strtoupper($candidate) !== 'MONITORING') {
                        $selectedSheet = $candidate;
                        break;
                    }
                }
            }

            $sheetXml = $zip->getFromName($sheetTargets[$selectedSheet]);
            if ($sheetXml === false) {
                return ['success' => false, 'message' => "Konten sheet '{$selectedSheet}' tidak ditemukan."];
            }

            $sheetTree = @simplexml_load_string($sheetXml);
            if ($sheetTree === false) {
                return ['success' => false, 'message' => "Konten XML sheet '{$selectedSheet}' tidak valid."];
            }

            $rawRows = [];
            $allColSet = [];
            if (isset($sheetTree->sheetData->row)) {
                foreach ($sheetTree->sheetData->row as $rowEl) {
                    $rowNum = (int) ($rowEl['r'] ?? (count($rawRows) + 1));
                    $vals = [];
                    foreach ($rowEl->c as $cellEl) {
                        $ref = (string) ($cellEl['r'] ?? '');
                        $col = preg_replace('/[^A-Z]/i', '', strtoupper($ref));
                        if ($col === '') {
                            continue;
                        }
                        $type = (string) ($cellEl['t'] ?? '');
                        $val = '';
                        if ($type === 'inlineStr' && isset($cellEl->is)) {
                            if (isset($cellEl->is->t)) {
                                $val = (string) $cellEl->is->t;
                            } else {
                                $tParts = [];
                                foreach ($cellEl->is->r as $run) {
                                    $tParts[] = (string) ($run->t ?? '');
                                }
                                $val = implode('', $tParts);
                            }
                        } elseif (isset($cellEl->v)) {
                            $rawVal = (string) $cellEl->v;
                            if ($type === 's') {
                                $idx = (int) $rawVal;
                                $val = $sharedStrings[$idx] ?? $rawVal;
                            } else {
                                $val = $rawVal;
                            }
                        }
                        $val = trim(str_replace(["\r\n", "\r", "\n"], ' ', $val));
                        $vals[$col] = $val;
                        $allColSet[$col] = true;
                    }

                    $hasNonEmpty = false;
                    foreach ($vals as $v) {
                        if ($v !== '') {
                            $hasNonEmpty = true;
                            break;
                        }
                    }
                    if ($hasNonEmpty) {
                        $rawRows[] = ['row' => $rowNum, 'values' => $vals];
                    }
                }
            }

            if (empty($rawRows)) {
                return ['success' => false, 'message' => "Sheet '{$selectedSheet}' kosong."];
            }

            $cols = array_keys($allColSet);
            usort($cols, fn (string $a, string $b) => $this->excelColumnToIndex($a) <=> $this->excelColumnToIndex($b));

            // Detect PODES template (RANTEANGIN start row) vs generic tabular Excel (row 0 as header)
            $dataStartIdx = -1;
            foreach ($rawRows as $idx => $rr) {
                $valA = strtoupper((string) ($rr['values']['A'] ?? ''));
                if ($valA !== '' && str_contains($valA, 'RANTEANGIN')) {
                    $dataStartIdx = $idx;
                    break;
                }
            }

            $title = '';
            $colLabels = [];
            $dataRows = [];

            if ($dataStartIdx > 0) {
                $title = (string) ($rawRows[0]['values']['A'] ?? ($rawRows[1]['values']['A'] ?? $selectedSheet));
                $headerRows = array_slice($rawRows, 1, $dataStartIdx - 1);
                foreach ($cols as $c) {
                    $parts = [];
                    foreach ($headerRows as $hr) {
                        $hv = trim((string) ($hr['values'][$c] ?? ''));
                        if ($hv !== '' && !str_starts_with($hv, '(') && !str_starts_with($hv, '[') && !in_array($hv, $parts, true)) {
                            $parts[] = $hv;
                        }
                    }
                    $colLabels[$c] = !empty($parts) ? implode(' - ', $parts) : "Kolom {$c}";
                }
                $dataRows = array_slice($rawRows, $dataStartIdx);
            } else {
                // Scan first few non-empty rows to pick actual multi-column header row (skipping single-cell banner titles)
                $headerRowIdx = 0;
                $scanLimit = min(6, count($rawRows));
                $bestCount = 0;
                for ($i = 0; $i < $scanLimit; $i++) {
                    $nonEmptyCount = 0;
                    foreach ($rawRows[$i]['values'] as $v) {
                        if (trim((string) $v) !== '') {
                            $nonEmptyCount++;
                        }
                    }
                    if ($nonEmptyCount > $bestCount && ($i === 0 || $bestCount <= 1)) {
                        $bestCount = $nonEmptyCount;
                        $headerRowIdx = $i;
                    }
                }

                $title = $headerRowIdx > 0
                    ? trim((string) (reset($rawRows[0]['values']) ?: $selectedSheet))
                    : $selectedSheet;
                $headerRow = $rawRows[$headerRowIdx]['values'];
                foreach ($cols as $c) {
                    $hv = trim((string) ($headerRow[$c] ?? ''));
                    $colLabels[$c] = $hv !== '' ? $hv : "Kolom {$c}";
                }
                $dataRows = array_slice($rawRows, $headerRowIdx + 1);
            }

            // Fill missing column keys consistently per row & pick sample values
            $formattedRows = [];
            $sampleByCol = [];
            foreach ($dataRows as $dr) {
                $rowVals = [];
                foreach ($cols as $c) {
                    $v = (string) ($dr['values'][$c] ?? '');
                    $rowVals[$c] = $v;
                    if (!isset($sampleByCol[$c]) && $v !== '') {
                        $sampleByCol[$c] = $v;
                    }
                }
                $formattedRows[] = [
                    'row' => $dr['row'],
                    'values' => $rowVals,
                ];
            }

            // Drop completely empty ghost columns that lack both a header label and any data cell
            $activeCols = [];
            foreach ($cols as $c) {
                $hasHeader = ($colLabels[$c] ?? '') !== "Kolom {$c}";
                $hasSample = isset($sampleByCol[$c]);
                if ($hasHeader || $hasSample) {
                    $activeCols[] = $c;
                }
            }
            if (!empty($activeCols)) {
                $cols = $activeCols;
            }

            $suggestedKeyCol = $cols[0] ?? 'A';
            foreach ($cols as $c) {
                $lbl = strtolower($colLabels[$c] ?? '');
                if (str_contains($lbl, 'desa') || str_contains($lbl, 'kelurahan') || str_contains($lbl, 'wilayah')) {
                    $suggestedKeyCol = $c;
                    break;
                }
            }

            $columnsMeta = [];
            foreach ($cols as $c) {
                $columnsMeta[] = [
                    'col' => $c,
                    'label' => $colLabels[$c] ?? "Kolom {$c}",
                    'sample' => $sampleByCol[$c] ?? '-',
                ];
            }

            return [
                'success' => true,
                'sheets' => $sheetsMeta,
                'selected_sheet' => $selectedSheet,
                'title' => $title !== '' ? $title : $selectedSheet,
                'columns' => $columnsMeta,
                'rows' => $formattedRows,
                'suggested_key_col' => $suggestedKeyCol,
            ];
        } finally {
            $zip->close();
        }
    }

    /**
     * Convert Excel column letters (e.g. A, Z, AA) to 1-based numeric index.
     */
    private function excelColumnToIndex(string $col): int
    {
        $col = strtoupper($col);
        $index = 0;
        for ($i = 0; $i < strlen($col); $i++) {
            $index = $index * 26 + (ord($col[$i]) - ord('A') + 1);
        }

        return $index;
    }

    /**
     * Return the next unused uppercase Excel column letter after all existing columns.
     *
     * @param array<int, string> $existingColLetters
     */
    private function nextAvailableExcelColumn(array $existingColLetters): string
    {
        $maxIdx = 1;
        foreach ($existingColLetters as $c) {
            if ($c !== '') {
                $maxIdx = max($maxIdx, $this->excelColumnToIndex($c));
            }
        }
        $n = $maxIdx + 1;
        $letter = '';
        while ($n > 0) {
            $rem = ($n - 1) % 26;
            $letter = chr(ord('A') + $rem) . $letter;
            $n = intdiv($n - 1, 26);
        }

        return $letter;
    }

    /**
     * Normalize village names for resilient matching between Excel and PODES rows.
     */
    private function normalizeDesaKeyForImport(string $name): string
    {
        $clean = strtoupper(trim($name));
        $clean = preg_replace('/^[0-9]+[\.\)\-\s]+/', '', $clean);
        $clean = preg_replace('/^(DESA|KELURAHAN|KEL\.?)\s+/i', '', (string) $clean);
        $clean = preg_replace('/[\s_-]+/', ' ', (string) $clean);

        return trim((string) $clean);
    }

    /**
     * Remove temporary uploaded preview workbooks older than 2 hours.
     */
    private function pruneExpiredTmpExcelFiles(string $tmpDir): void
    {
        $files = glob($tmpDir . DIRECTORY_SEPARATOR . '*.xlsx') ?: [];
        $cutoff = time() - 7200;
        foreach ($files as $f) {
            if (is_file($f) && filemtime($f) < $cutoff) {
                @unlink($f);
            }
        }
    }

    /**
     * Load custom PODES Excel templates manifest.
     *
     * @return array<string, array<string, mixed>>
     */
    private function getCustomTemplatesManifest(): array
    {
        $manifestPath = storage_path('app/podes_templates/manifest.json');
        if (!file_exists($manifestPath)) {
            return [];
        }

        $decoded = json_decode(file_get_contents($manifestPath), true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * Persist custom PODES Excel templates manifest.
     *
     * @param array<string, array<string, mixed>> $manifest
     */
    private function saveCustomTemplatesManifest(array $manifest): void
    {
        $dir = storage_path('app/podes_templates');
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents(
            $dir . DIRECTORY_SEPARATOR . 'manifest.json',
            json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }

    /**
     * Resolve an uploaded custom template file for a module if present on disk.
     *
     * @return array{path: string, meta: array<string, mixed>}|null
     */
    private function resolveCustomTemplatePath(string $module): ?array
    {
        $manifest = $this->getCustomTemplatesManifest();
        $entry = $manifest[$module] ?? null;
        if (!is_array($entry) || empty($entry['stored_name'])) {
            return null;
        }

        $safeName = basename((string) $entry['stored_name']);
        $fullPath = storage_path('app/podes_templates/' . $safeName);
        if (!is_file($fullPath)) {
            return null;
        }

        return [
            'path' => $fullPath,
            'meta' => $entry,
        ];
    }

    /**
     * Check whether a PODES module file exists in podes_catalog.json.
     */
    private function catalogHasModule(string $module): bool
    {
        $catalogPath = database_path('data/podes_catalog.json');
        if (!file_exists($catalogPath)) {
            return false;
        }

        $catalog = json_decode(file_get_contents($catalogPath), true) ?: [];
        foreach ($catalog as $entry) {
            if (($entry['file'] ?? '') === $module) {
                return true;
            }
        }

        return false;
    }

    /**
     * Return JSON status of templates for each PODES file (custom vs default).
     */
    public function listPodesTemplates(): JsonResponse
    {
        $catalogPath = database_path('data/podes_catalog.json');
        $catalog = file_exists($catalogPath) ? (json_decode(file_get_contents($catalogPath), true) ?: []) : [];
        $manifest = $this->getCustomTemplatesManifest();

        $items = [];
        foreach ($catalog as $entry) {
            $file = (string) ($entry['file'] ?? '');
            if ($file === '') {
                continue;
            }
            $custom = $this->resolveCustomTemplatePath($file);
            $meta = $custom['meta'] ?? ($manifest[$file] ?? null);

            $items[] = [
                'file' => $file,
                'tables_count' => count($entry['tables'] ?? []),
                'has_custom' => $custom !== null,
                'original_name' => $custom ? (string) ($meta['original_name'] ?? '') : null,
                'uploaded_at' => $custom ? (string) ($meta['uploaded_at'] ?? '') : null,
                'uploaded_by' => $custom ? (string) ($meta['uploaded_by'] ?? '') : null,
                'size_bytes' => $custom ? (int) filesize($custom['path']) : null,
            ];
        }

        return response()->json([
            'success' => true,
            'templates' => $items,
        ]);
    }

    /**
     * Upload a custom Excel template (.xlsx/.xls) for a specific PODES file/module.
     */
    public function uploadPodesTemplate(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User) || $authUser->isOperatorDesa() || $authUser->isAdminBps()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator Desa Madani yang diizinkan mengunggah template Excel PODES.',
            ], 403);
        }

        $validated = $request->validate([
            'module' => ['required', 'string', 'max:255'],
            'template_file' => ['required', 'file', 'extensions:xlsx,xls', 'max:25600'],
        ], [
            'module.required' => 'Target file PODES wajib dipilih.',
            'template_file.required' => 'Pilih file template Excel (.xlsx atau .xls) terlebih dahulu.',
            'template_file.extensions' => 'Format template harus berupa Excel (.xlsx atau .xls).',
            'template_file.max' => 'Ukuran file template maksimal 25 MB.',
        ]);

        $module = trim($validated['module']);
        if (!$this->catalogHasModule($module)) {
            return response()->json([
                'success' => false,
                'message' => "File PODES \"{$module}\" tidak ditemukan dalam katalog.",
            ], 404);
        }

        $file = $request->file('template_file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'xlsx');
        if ($ext === 'xlsx' && !$this->isValidXlsxWorkbook($file->getRealPath())) {
            return response()->json([
                'success' => false,
                'message' => 'File .xlsx bukan workbook Excel yang valid atau rusak.',
            ], 422);
        }

        $tplDir = storage_path('app/podes_templates');
        if (!is_dir($tplDir)) {
            mkdir($tplDir, 0755, true);
        }

        $manifest = $this->getCustomTemplatesManifest();
        if (!empty($manifest[$module]['stored_name'])) {
            $oldPath = $tplDir . DIRECTORY_SEPARATOR . basename((string) $manifest[$module]['stored_name']);
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $storedName = 'tpl_' . substr(sha1($module), 0, 16) . '.' . $ext;
        $file->move($tplDir, $storedName);

        $baseName = preg_replace('/[^A-Za-z0-9._-]+/', '_', pathinfo($module, PATHINFO_FILENAME));
        $downloadName = 'TEMPLATE_' . trim((string) $baseName, '_') . '.' . $ext;
        $savedPath = $tplDir . DIRECTORY_SEPARATOR . $storedName;

        $meta = [
            'stored_name' => $storedName,
            'download_name' => $downloadName,
            'original_name' => basename($file->getClientOriginalName()),
            'uploaded_at' => now()->toIso8601String(),
            'uploaded_by' => $authUser->name ?? $authUser->email,
        ];
        $manifest[$module] = $meta;
        $this->saveCustomTemplatesManifest($manifest);

        return response()->json([
            'success' => true,
            'module' => $module,
            'message' => "Template untuk \"{$module}\" berhasil diunggah.",
            'template' => [
                'file' => $module,
                'has_custom' => true,
                'original_name' => $meta['original_name'],
                'uploaded_at' => $meta['uploaded_at'],
                'uploaded_by' => $meta['uploaded_by'],
                'size_bytes' => is_file($savedPath) ? (int) filesize($savedPath) : null,
            ],
        ]);
    }

    /**
     * Delete custom uploaded template for a PODES file so downloads revert to default.
     */
    public function deletePodesTemplate(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User) || $authUser->isOperatorDesa() || $authUser->isAdminBps()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator Desa Madani yang diizinkan menghapus template khusus.',
            ], 403);
        }

        $validated = $request->validate([
            'module' => ['required', 'string', 'max:255'],
        ]);

        $module = trim($validated['module']);
        $manifest = $this->getCustomTemplatesManifest();
        if (isset($manifest[$module])) {
            $oldName = basename((string) ($manifest[$module]['stored_name'] ?? ''));
            if ($oldName !== '') {
                $oldPath = storage_path('app/podes_templates/' . $oldName);
                if (is_file($oldPath)) {
                    @unlink($oldPath);
                }
            }
            unset($manifest[$module]);
            $this->saveCustomTemplatesManifest($manifest);
        }

        return response()->json([
            'success' => true,
            'module' => $module,
            'message' => "Template khusus untuk \"{$module}\" dihapus dan dikembalikan ke template bawaan sistem.",
        ]);
    }

    /**
     * Download an .xlsx input template for a specific PODES file/cluster.
     * Serves custom uploaded template if present, otherwise builds from master schema.
     */
    public function downloadPodesTemplate(Request $request): BinaryFileResponse|JsonResponse
    {
        $module = trim((string) $request->query('module', ''));
        $requestedTable = trim((string) $request->query('table', ''));

        if ($requestedTable === '') {
            $custom = $this->resolveCustomTemplatePath($module);
            if ($custom !== null) {
                $ext = strtolower(pathinfo($custom['path'], PATHINFO_EXTENSION) ?: 'xlsx');
                $mime = $ext === 'xls'
                    ? 'application/vnd.ms-excel'
                    : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
                $baseName = preg_replace('/[^A-Za-z0-9._-]+/', '_', pathinfo($module, PATHINFO_FILENAME));
                $downloadName = $custom['meta']['download_name'] ?? ('TEMPLATE_' . trim((string) $baseName, '_') . '.' . $ext);

                return response()->download($custom['path'], $downloadName, ['Content-Type' => $mime]);
            }
        }

        $catalogPath = database_path('data/podes_catalog.json');
        $dataPath = database_path('data/podes_all_tables.json');
        if (!file_exists($catalogPath) || !file_exists($dataPath)) {
            return response()->json([
                'success' => false,
                'message' => 'Katalog atau data master PODES belum tersedia.',
            ], 404);
        }

        $catalog = json_decode(file_get_contents($catalogPath), true) ?: [];
        $allData = json_decode(file_get_contents($dataPath), true) ?: [];

        $catalogEntry = null;
        foreach ($catalog as $entry) {
            if (($entry['file'] ?? '') === $module) {
                $catalogEntry = $entry;
                break;
            }
        }

        if ($catalogEntry === null || !isset($allData[$module])) {
            return response()->json([
                'success' => false,
                'message' => 'Template file PODES tidak ditemukan.',
            ], 404);
        }

        $tablesMeta = $catalogEntry['tables'] ?? [];
        if ($requestedTable !== '') {
            $tablesMeta = array_values(array_filter(
                $tablesMeta,
                fn (array $t): bool => (string) ($t['sheet'] ?? '') === $requestedTable
            ));
        }

        $sheetsSpec = [];
        $usedSheetNames = [];

        foreach ($tablesMeta as $tblMeta) {
            $sheetKey = (string) ($tblMeta['sheet'] ?? '');
            if ($sheetKey === '' || !isset($allData[$module][$sheetKey])) {
                continue;
            }

            $tableData = $allData[$module][$sheetKey];
            $sheetName = $this->sanitizeXlsxSheetName($sheetKey, $usedSheetNames);
            $usedSheetNames[] = $sheetName;

            $sheetsSpec[] = [
                'name' => $sheetName,
                'title' => trim((string) ($tableData['title'] ?? $tblMeta['title'] ?? $sheetKey)) . ' (TEMPLATE PODES)',
                'columns' => $tableData['columns'] ?? [],
                'rows' => $tableData['rows'] ?? [],
            ];
        }

        if (empty($sheetsSpec)) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada sub-tabel yang dapat dibuatkan template pada file ini.',
            ], 404);
        }

        $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'podes_tpl_' . Str::random(16) . '.xlsx';
        if (!$this->buildPodesTemplateXlsx($sheetsSpec, $tmpPath)) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat file template Excel (.xlsx).',
            ], 500);
        }

        $baseName = preg_replace('/[^A-Za-z0-9._-]+/', '_', pathinfo($module, PATHINFO_FILENAME));
        $downloadFilename = 'TEMPLATE_' . trim((string) $baseName, '_') . '.xlsx';

        return response()->download(
            $tmpPath,
            $downloadFilename,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        )->deleteFileAfterSend(true);
    }

    /**
     * Build a multi-sheet OOXML .xlsx template workbook from PODES table schemas.
     *
     * @param array<int, array{name: string, title: string, columns: array<int, array<string, mixed>>, rows: array<int, array<string, mixed>>}> $sheetsSpec
     */
    private function buildPodesTemplateXlsx(array $sheetsSpec, string $outputPath): bool
    {
        if (!class_exists(\ZipArchive::class)) {
            return false;
        }

        $zip = new \ZipArchive();
        if ($zip->open($outputPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return false;
        }

        $sharedStrings = [];
        $sharedMap = [];
        $addSharedString = function (string $text) use (&$sharedStrings, &$sharedMap): int {
            if (!isset($sharedMap[$text])) {
                $sharedMap[$text] = count($sharedStrings);
                $sharedStrings[] = $text;
            }

            return $sharedMap[$text];
        };

        $sheetFilesXml = [];
        $workbookSheetsXml = '';
        $workbookRelsXml = '';
        $overrideTypesXml = '';

        foreach ($sheetsSpec as $idx => $spec) {
            $sheetNum = $idx + 1;
            $rId = 'rId' . $sheetNum;

            $workbookSheetsXml .= '<sheet name="' . htmlspecialchars($spec['name'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . '" sheetId="' . $sheetNum . '" r:id="' . $rId . '"/>';
            $workbookRelsXml .= '<Relationship Id="' . $rId . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $sheetNum . '.xml"/>';
            $overrideTypesXml .= '<Override PartName="/xl/worksheets/sheet' . $sheetNum . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';

            $columns = $spec['columns'];
            $titleStrIdx = $addSharedString($spec['title']);

            $rowsXml = '<row r="1"><c r="A1" t="s" s="3"><v>' . $titleStrIdx . '</v></c></row>';

            $headerCells = '<c r="A2" t="s" s="1"><v>' . $addSharedString('Nama Desa / Kecamatan') . '</v></c>';
            foreach ($columns as $colDef) {
                $colLetter = strtoupper(trim((string) ($colDef['col'] ?? '')));
                if (!preg_match('/^[A-Z]{1,3}$/', $colLetter) || $colLetter === 'A') {
                    continue;
                }
                $colLabel = trim((string) ($colDef['label'] ?? "Kolom {$colLetter}"));
                $headerCells .= '<c r="' . $colLetter . '2" t="s" s="1"><v>' . $addSharedString($colLabel) . '</v></c>';
            }
            $rowsXml .= '<row r="2">' . $headerCells . '</row>';

            $rowNum = 3;
            $lastKec = '';
            foreach ($spec['rows'] as $row) {
                $rawDesa = trim((string) ($row['desa'] ?? ''));
                if (!empty($row['is_total']) || $rawDesa === '' || str_contains(strtoupper($rawDesa), '[TOTAL')) {
                    continue;
                }

                $kecName = strtoupper(trim((string) ($row['kecamatan'] ?? '')));
                if ($kecName !== '' && $kecName !== $lastKec) {
                    $lastKec = $kecName;
                    $kecIdx = $addSharedString($kecName);
                    $rowsXml .= '<row r="' . $rowNum . '"><c r="A' . $rowNum . '" t="s" s="2"><v>' . $kecIdx . '</v></c></row>';
                    $rowNum++;
                }

                $desaIdx = $addSharedString($rawDesa);
                $rowsXml .= '<row r="' . $rowNum . '"><c r="A' . $rowNum . '" t="s" s="0"><v>' . $desaIdx . '</v></c></row>';
                $rowNum++;
            }

            $colsWidthXml = '<cols><col min="1" max="1" width="32" customWidth="1"/>';
            if (!empty($columns)) {
                $maxColIdx = 2;
                foreach ($columns as $colDef) {
                    $cL = strtoupper(trim((string) ($colDef['col'] ?? '')));
                    if ($cL !== '') {
                        $maxColIdx = max($maxColIdx, $this->excelColumnToIndex($cL));
                    }
                }
                $colsWidthXml .= '<col min="2" max="' . $maxColIdx . '" width="22" customWidth="1"/>';
            }
            $colsWidthXml .= '</cols>';

            $sheetFilesXml[$sheetNum] = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
                . $colsWidthXml
                . '<sheetData>' . $rowsXml . '</sheetData>'
                . '</worksheet>';
        }

        $relIdx = count($sheetsSpec) + 1;
        $workbookRelsXml .= '<Relationship Id="rId' . $relIdx . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>';
        $workbookRelsXml .= '<Relationship Id="rId' . ($relIdx + 1) . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';

        $siXml = '';
        foreach ($sharedStrings as $str) {
            $siXml .= '<si><t xml:space="preserve">' . htmlspecialchars($str, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</t></si>';
        }

        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="3">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF1E3A8A"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF065F46"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="4">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFEFF6FF"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFECFDF5"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFCBD5E1"/></left><right style="thin"><color rgb="FFCBD5E1"/></right><top style="thin"><color rgb="FFCBD5E1"/></top><bottom style="thin"><color rgb="FFCBD5E1"/></bottom></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="4">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1"/>'
            . '</cellXfs>'
            . '</styleSheet>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . $overrideTypesXml
            . '</Types>';

        $rootRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets>' . $workbookSheetsXml . '</sheets>'
            . '</workbook>';

        $workbookRelsFullXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . $workbookRelsXml
            . '</Relationships>';

        $sharedStringsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="' . count($sharedStrings) . '" uniqueCount="' . count($sharedStrings) . '">'
            . $siXml
            . '</sst>';

        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $rootRelsXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRelsFullXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/sharedStrings.xml', $sharedStringsXml);

        foreach ($sheetFilesXml as $num => $xml) {
            $zip->addFromString('xl/worksheets/sheet' . $num . '.xml', $xml);
        }

        return $zip->close();
    }

    /**
     * Sanitize an Excel worksheet tab name to be unique and <= 31 characters.
     *
     * @param array<int, string> $existingNames
     */
    private function sanitizeXlsxSheetName(string $name, array $existingNames): string
    {
        $clean = preg_replace('/[\\\\\/\?\*\:\[\]]/', '_', trim($name)) ?: 'Sheet';
        $base = mb_substr($clean, 0, 31);
        $candidate = $base;
        $counter = 2;

        while (in_array($candidate, $existingNames, true)) {
            $suffix = '_' . $counter;
            $candidate = mb_substr($base, 0, 31 - strlen($suffix)) . $suffix;
            $counter++;
        }

        return $candidate;
    }

    /**
     * Convert a 1-based column index to an Excel column letter (e.g., 1 => A, 27 => AA).
     */
    private function indexToExcelColumn(int $index): string
    {
        $col = '';
        while ($index > 0) {
            $mod = ($index - 1) % 26;
            $col = chr(65 + $mod) . $col;
            $index = (int) (($index - 1) / 26);
        }

        return $col ?: 'A';
    }

    /**
     * Export a Data Per Dusun table as a styled Microsoft Excel (.xlsx) workbook.
     */
    public function exportDescanDusunTableExcel(Request $request): BinaryFileResponse|JsonResponse
    {
        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:300'],
            'short_title' => ['nullable', 'string', 'max:200'],
            'row_header' => ['nullable', 'string', 'max:120'],
            'dusun_columns' => ['required', 'array', 'min:1'],
            'dusun_columns.*' => ['nullable', 'string', 'max:100'],
            'rows' => ['required', 'array', 'min:1'],
            'rows.*.label' => ['nullable', 'string', 'max:150'],
            'rows.*.values' => ['nullable', 'array'],
        ]);

        $title = trim((string) ($validated['title'] ?? 'Data Per Dusun')) ?: 'Data Per Dusun';
        $shortTitle = trim((string) ($validated['short_title'] ?? '')) ?: $title;
        $rowHeader = trim((string) ($validated['row_header'] ?? 'Kategori')) ?: 'Kategori';
        $dusunColumns = array_values(array_map(
            static fn ($col, $i): string => trim((string) $col) ?: ('Dusun ' . ($i + 1)),
            $validated['dusun_columns'],
            array_keys($validated['dusun_columns'])
        ));

        $colCount = count($dusunColumns);
        $rows = [];
        foreach ($validated['rows'] as $row) {
            if (!is_array($row)) {
                continue;
            }
            $label = trim((string) ($row['label'] ?? ''));
            if ($label === '') {
                continue;
            }
            $rawVals = is_array($row['values'] ?? null) ? $row['values'] : [];
            $vals = [];
            for ($c = 0; $c < $colCount; $c++) {
                $v = $rawVals[$c] ?? 0;
                $vals[] = is_numeric($v) ? (str_contains((string) $v, '.') ? (float) $v : (int) $v) : 0;
            }
            $rows[] = ['label' => $label, 'values' => $vals];
        }

        if (empty($rows)) {
            $rows[] = ['label' => '-', 'values' => array_fill(0, $colCount, 0)];
        }

        $tmpPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'dusun_tbl_' . Str::random(16) . '.xlsx';
        $built = $this->buildDusunTableXlsx([
            'title' => $title,
            'short_title' => $shortTitle,
            'row_header' => $rowHeader,
            'dusun_columns' => $dusunColumns,
            'rows' => $rows,
        ], $tmpPath);

        if (!$built) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat file Excel (.xlsx).',
            ], 500);
        }

        $slug = Str::slug($shortTitle);
        $downloadFilename = ($slug !== '' ? $slug : 'data-per-dusun') . '.xlsx';

        return response()->download(
            $tmpPath,
            $downloadFilename,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        )->deleteFileAfterSend(true);
    }

    /**
     * Read and preview an uploaded .xlsx or .csv file for Data Per Dusun column selection.
     */
    public function previewDescanDusunExcel(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User)) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login sebagai Admin terlebih dahulu.',
            ], 401);
        }

        $tmpDir = storage_path('app/podes_tmp');
        if (!is_dir($tmpDir)) {
            mkdir($tmpDir, 0755, true);
        }
        $this->pruneExpiredTmpExcelFiles($tmpDir);

        $uploadToken = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $request->input('upload_token', ''));
        $filename = trim((string) $request->input('filename', ''));
        $targetPath = '';
        $ext = 'xlsx';

        if ($request->hasFile('excel_file')) {
            $request->validate([
                'excel_file' => ['required', 'file', 'extensions:xlsx,csv,txt', 'max:20480'],
            ], [
                'excel_file.required' => 'Silakan pilih file Excel (.xlsx) atau CSV terlebih dahulu.',
                'excel_file.extensions' => 'Format file harus berupa .xlsx atau .csv.',
                'excel_file.max' => 'Ukuran file maksimal 20 MB.',
            ]);

            $file = $request->file('excel_file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'xlsx');
            $uploadToken = Str::random(24);
            $filename = basename($file->getClientOriginalName());
            $targetPath = $tmpDir . DIRECTORY_SEPARATOR . $uploadToken . '.' . $ext;
            $file->move($tmpDir, $uploadToken . '.' . $ext);
        } elseif (is_string($request->input('file_url')) && trim((string) $request->input('file_url')) !== '') {
            $rawUrl = trim((string) $request->input('file_url'));
            $basename = basename(parse_url($rawUrl, PHP_URL_PATH) ?: '');
            $safePath = public_path('uploads/descan_produk/' . $basename);
            if ($basename === '' || !file_exists($safePath) || !is_file($safePath)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File lampiran Excel/CSV tidak ditemukan di server.',
                ], 404);
            }
            $ext = strtolower(pathinfo($safePath, PATHINFO_EXTENSION) ?: 'xlsx');
            if (!in_array($ext, ['xlsx', 'csv', 'txt'], true)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya file berformat .xlsx atau .csv yang dapat dibaca langsung.',
                ], 422);
            }
            $uploadToken = Str::random(24);
            $filename = $basename;
            $targetPath = $tmpDir . DIRECTORY_SEPARATOR . $uploadToken . '.' . $ext;
            copy($safePath, $targetPath);
        } elseif ($uploadToken !== '') {
            foreach (['xlsx', 'csv', 'txt'] as $candExt) {
                $candPath = $tmpDir . DIRECTORY_SEPARATOR . $uploadToken . '.' . $candExt;
                if (file_exists($candPath)) {
                    $targetPath = $candPath;
                    $ext = $candExt;
                    break;
                }
            }
        }

        if ($targetPath === '' || !file_exists($targetPath)) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi baca file Excel tidak ditemukan. Silakan pilih file kembali.',
            ], 404);
        }

        if ($ext === 'csv' || $ext === 'txt') {
            $parsed = $this->parseCsvForDusunPreview($targetPath, $filename !== '' ? $filename : 'Dokumen.csv');
        } else {
            if (!$this->isValidXlsxWorkbook($targetPath)) {
                @unlink($targetPath);
                return response()->json([
                    'success' => false,
                    'message' => 'File tidak terbaca sebagai workbook .xlsx yang valid.',
                ], 422);
            }
            $requestedSheet = $request->input('sheet');
            $parsed = $this->parseXlsxWorkbookForPreview($targetPath, is_string($requestedSheet) ? $requestedSheet : null);
        }

        if (empty($parsed['success'])) {
            return response()->json($parsed, 422);
        }

        return response()->json([
            'success' => true,
            'upload_token' => $uploadToken,
            'filename' => $filename !== '' ? $filename : 'Dokumen.' . $ext,
            'sheets' => $parsed['sheets'] ?? [['name' => 'CSV']],
            'selected_sheet' => $parsed['selected_sheet'] ?? 'CSV',
            'title' => $parsed['title'] ?? '',
            'columns' => $parsed['columns'] ?? [],
            'preview_rows' => $parsed['rows'] ?? [],
            'total_rows' => count($parsed['rows'] ?? []),
        ]);
    }

    /**
     * Upload (or reset) the official Data Per Dusun Excel template file.
     */
    public function uploadDescanDusunTemplate(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User)) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login sebagai Admin terlebih dahulu.',
            ], 401);
        }

        if ($request->boolean('reset')) {
            $this->upsertDescanContentRecord('global', 'global', 'dusun_template', [], $authUser->id);

            return response()->json([
                'success' => true,
                'message' => 'Template dikembalikan ke template bawaan sistem.',
                'template' => null,
            ]);
        }

        $request->validate([
            'template_file' => ['required', 'file', 'extensions:xlsx,xls,csv', 'max:20480'],
        ], [
            'template_file.required' => 'Pilih file template Excel (.xlsx, .xls, atau .csv) terlebih dahulu.',
            'template_file.extensions' => 'Format template harus berupa Excel (.xlsx/.xls) atau .csv.',
            'template_file.max' => 'Ukuran file template maksimal 20 MB.',
        ]);

        $file = $request->file('template_file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'xlsx');
        $originalName = basename($file->getClientOriginalName());
        $filename = 'template_dusun_' . time() . '_' . Str::random(6) . '.' . $ext;

        $destDir = public_path('uploads/descan_produk');
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }

        $file->move($destDir, $filename);

        $tplData = [
            'url' => '/uploads/descan_produk/' . $filename,
            'original_name' => $originalName,
            'ext' => $ext,
            'uploaded_by' => $authUser->name,
            'updated_at' => now()->toIso8601String(),
        ];

        $this->upsertDescanContentRecord('global', 'global', 'dusun_template', $tplData, $authUser->id);

        return response()->json([
            'success' => true,
            'message' => 'Template Excel berhasil diunggah!',
            'template' => $tplData,
        ]);
    }

    /**
     * Parse a CSV file into the same preview structure as parseXlsxWorkbookForPreview.
     *
     * @return array<string, mixed>
     */
    private function parseCsvForDusunPreview(string $path, string $filename): array
    {
        $raw = @file_get_contents($path);
        if ($raw === false || trim($raw) === '') {
            return ['success' => false, 'message' => 'File CSV kosong atau tidak dapat dibaca.'];
        }

        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw) ?? $raw;
        $lines = preg_split('/\r\n|\r|\n/', trim($raw)) ?: [];
        $firstLine = $lines[0] ?? '';
        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';

        $parsedRows = [];
        foreach ($lines as $line) {
            if (trim($line) === '') {
                continue;
            }
            $cells = str_getcsv($line, $delimiter);
            if (!empty(array_filter($cells, static fn ($v) => trim((string) $v) !== ''))) {
                $parsedRows[] = $cells;
            }
        }

        if (empty($parsedRows)) {
            return ['success' => false, 'message' => 'Tidak ada baris data pada file CSV ini.'];
        }

        $headerIdx = (count($parsedRows) > 1 && count($parsedRows[0]) === 1 && count($parsedRows[1]) > 1) ? 1 : 0;
        $title = $headerIdx === 1 ? trim((string) $parsedRows[0][0]) : pathinfo($filename, PATHINFO_FILENAME);
        $headerCells = $parsedRows[$headerIdx];
        $dataSlice = array_slice($parsedRows, $headerIdx + 1);

        $columns = [];
        foreach ($headerCells as $cIdx => $label) {
            $colLetter = $this->indexToExcelColumn($cIdx + 1);
            $cleanLabel = trim((string) $label) ?: ('Kolom ' . $colLetter);
            $sample = '';
            foreach ($dataSlice as $dr) {
                $sv = trim((string) ($dr[$cIdx] ?? ''));
                if ($sv !== '') {
                    $sample = $sv;
                    break;
                }
            }
            $columns[] = ['col' => $colLetter, 'label' => $cleanLabel, 'sample' => $sample];
        }

        $formattedRows = [];
        foreach ($dataSlice as $rIdx => $dr) {
            $rowVals = [];
            foreach ($columns as $cIdx => $colDef) {
                $rowVals[$colDef['col']] = trim((string) ($dr[$cIdx] ?? ''));
            }
            $formattedRows[] = [
                'row_number' => $headerIdx + $rIdx + 2,
                'values' => $rowVals,
            ];
        }

        return [
            'success' => true,
            'sheets' => [['name' => 'CSV']],
            'selected_sheet' => 'CSV',
            'title' => $title,
            'columns' => $columns,
            'rows' => $formattedRows,
        ];
    }

    /**
     * Build a formatted single-sheet OOXML (.xlsx) workbook for a Data Per Dusun table.
     *
     * @param array{title: string, short_title: string, row_header: string, dusun_columns: array<int, string>, rows: array<int, array{label: string, values: array<int, int|float>}>} $table
     */
    private function buildDusunTableXlsx(array $table, string $outputPath): bool
    {
        if (!class_exists(\ZipArchive::class)) {
            return false;
        }

        $zip = new \ZipArchive();
        if ($zip->open($outputPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return false;
        }

        $sharedStrings = [];
        $sharedMap = [];
        $totalStringRefs = 0;
        $addSharedString = static function (string $text) use (&$sharedStrings, &$sharedMap, &$totalStringRefs): int {
            $totalStringRefs++;
            if (!isset($sharedMap[$text])) {
                $sharedMap[$text] = count($sharedStrings);
                $sharedStrings[] = $text;
            }

            return $sharedMap[$text];
        };

        $dusunCols = $table['dusun_columns'];
        $rows = $table['rows'];
        $totalColIndex = count($dusunCols) + 2; // A = category, B.. = dusuns, last = Total
        $lastColLetter = $this->indexToExcelColumn($totalColIndex);
        $lastDusunLetter = $this->indexToExcelColumn(count($dusunCols) + 1);

        // Row 1: Merged centered title + Row 2: Spacer
        $rowsXml = '<row r="1" ht="28" customHeight="1">'
            . '<c r="A1" t="s" s="5"><v>' . $addSharedString($table['title']) . '</v></c>';
        for ($c = 2; $c <= $totalColIndex; $c++) {
            $rowsXml .= '<c r="' . $this->indexToExcelColumn($c) . '1" s="5"/>';
        }
        $rowsXml .= '</row>';
        $rowsXml .= '<row r="2" ht="8" customHeight="1"/>';

        // Row 3: Dark Emerald Header (#132a1e, white bold)
        $rowsXml .= '<row r="3" ht="26" customHeight="1">';
        $rowsXml .= '<c r="A3" t="s" s="6"><v>' . $addSharedString($table['row_header']) . '</v></c>';
        foreach ($dusunCols as $idx => $colLabel) {
            $letter = $this->indexToExcelColumn($idx + 2);
            $rowsXml .= '<c r="' . $letter . '3" t="s" s="1"><v>' . $addSharedString($colLabel) . '</v></c>';
        }
        $rowsXml .= '<c r="' . $lastColLetter . '3" t="s" s="1"><v>' . $addSharedString('Total') . '</v></c>';
        $rowsXml .= '</row>';

        // Rows 4..(3+N): Data rows with numeric cells and SUM row total
        $dataStartRow = 4;
        $colTotals = array_fill(0, count($dusunCols), 0);
        $grandTotal = 0;

        foreach ($rows as $rIdx => $row) {
            $excelRow = $dataStartRow + $rIdx;
            $isAlt = ($rIdx % 2) === 1;
            $catStyle = $isAlt ? '7' : '2';
            $numStyle = $isAlt ? '8' : '3';

            $rowsXml .= '<row r="' . $excelRow . '" ht="21" customHeight="1">';
            $rowsXml .= '<c r="A' . $excelRow . '" t="s" s="' . $catStyle . '"><v>' . $addSharedString($row['label']) . '</v></c>';

            $rowSum = 0;
            foreach ($dusunCols as $cIdx => $unused) {
                $val = $row['values'][$cIdx] ?? 0;
                $numVal = is_numeric($val) ? (0 + $val) : 0;
                $rowSum += $numVal;
                $colTotals[$cIdx] += $numVal;
                $letter = $this->indexToExcelColumn($cIdx + 2);
                $rowsXml .= '<c r="' . $letter . $excelRow . '" s="' . $numStyle . '"><v>' . $numVal . '</v></c>';
            }

            $grandTotal += $rowSum;
            $rowsXml .= '<c r="' . $lastColLetter . $excelRow . '" s="4"><f>SUM(B' . $excelRow . ':' . $lastDusunLetter . $excelRow . ')</f><v>' . $rowSum . '</v></c>';
            $rowsXml .= '</row>';
        }

        // Bottom Total Row
        $dataEndRow = $dataStartRow + count($rows) - 1;
        $totalRowNum = $dataEndRow + 1;
        $rowsXml .= '<row r="' . $totalRowNum . '" ht="23" customHeight="1">';
        $rowsXml .= '<c r="A' . $totalRowNum . '" t="s" s="9"><v>' . $addSharedString('Total') . '</v></c>';
        foreach ($dusunCols as $cIdx => $unused) {
            $letter = $this->indexToExcelColumn($cIdx + 2);
            $rowsXml .= '<c r="' . $letter . $totalRowNum . '" s="4"><f>SUM(' . $letter . $dataStartRow . ':' . $letter . $dataEndRow . ')</f><v>' . $colTotals[$cIdx] . '</v></c>';
        }
        $rowsXml .= '<c r="' . $lastColLetter . $totalRowNum . '" s="4"><f>SUM(' . $lastColLetter . $dataStartRow . ':' . $lastColLetter . $dataEndRow . ')</f><v>' . $grandTotal . '</v></c>';
        $rowsXml .= '</row>';

        // Auto-fit column widths
        $maxLabelLen = mb_strlen($table['row_header']);
        foreach ($rows as $row) {
            $maxLabelLen = max($maxLabelLen, mb_strlen($row['label']));
        }
        $catWidth = max(24, min(48, $maxLabelLen + 6));
        $colsXml = '<cols><col min="1" max="1" width="' . $catWidth . '" customWidth="1"/>';
        foreach ($dusunCols as $cIdx => $colLabel) {
            $w = max(14, min(28, mb_strlen($colLabel) + 6));
            $colNo = $cIdx + 2;
            $colsXml .= '<col min="' . $colNo . '" max="' . $colNo . '" width="' . $w . '" customWidth="1"/>';
        }
        $colsXml .= '<col min="' . $totalColIndex . '" max="' . $totalColIndex . '" width="15" customWidth="1"/></cols>';

        $sheetName = $this->sanitizeXlsxSheetName($table['short_title'] ?: 'Data Per Dusun', []);
        $sheetXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<dimension ref="A1:' . $lastColLetter . $totalRowNum . '"/>'
            . '<sheetViews><sheetView tabSelected="1" workbookViewId="0"/></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="15"/>'
            . $colsXml
            . '<sheetData>' . $rowsXml . '</sheetData>'
            . '<mergeCells count="1"><mergeCell ref="A1:' . $lastColLetter . '1"/></mergeCells>'
            . '<pageMargins left="0.7" right="0.7" top="0.75" bottom="0.75" header="0.3" footer="0.3"/>'
            . '</worksheet>';

        $siXml = '';
        foreach ($sharedStrings as $str) {
            $siXml .= '<si><t xml:space="preserve">' . htmlspecialchars($str, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</t></si>';
        }

        // Styles:
        // 0: default
        // 1: Dark emerald header centered (#132a1e, white bold)
        // 2: Data text left-aligned bordered
        // 3: Data number (#,##0) centered bordered
        // 4: Total number (#,##0) bold mint (#E8F5E9, #132a1e text)
        // 5: Merged title centered bold 13pt (#132a1e, bottom accent border)
        // 6: Dark emerald header left-aligned (#132a1e, white bold)
        // 7: Alt row text left-aligned (#F8FAF9)
        // 8: Alt row number (#,##0) centered (#F8FAF9)
        // 9: Total label left-aligned bold mint (#E8F5E9, #132a1e text)
        $stylesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<fonts count="4">'
            . '<font><sz val="11"/><color rgb="FF1E293B"/><name val="Calibri"/><family val="2"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/><family val="2"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FF132A1E"/><name val="Calibri"/><family val="2"/></font>'
            . '<font><b/><sz val="13"/><color rgb="FF132A1E"/><name val="Calibri"/><family val="2"/></font>'
            . '</fonts>'
            . '<fills count="6">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF132A1E"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFE8F5E9"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF8FAF9"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFFFFFFF"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="3">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border><left style="thin"><color rgb="FFE2E8F0"/></left><right style="thin"><color rgb="FFE2E8F0"/></right><top style="thin"><color rgb="FFE2E8F0"/></top><bottom style="thin"><color rgb="FFE2E8F0"/></bottom><diagonal/></border>'
            . '<border><left/><right/><top/><bottom style="medium"><color rgb="FF1B4332"/></bottom><diagonal/></border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="10">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="5" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="3" fontId="0" fillId="5" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="3" fontId="2" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="0" borderId="2" xfId="0" applyFont="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="1" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '<xf numFmtId="3" fontId="0" fillId="4" borderId="1" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="left" vertical="center"/></xf>'
            . '</cellXfs>'
            . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
            . '<dxfs count="0"/>'
            . '<tableStyles count="0" defaultTableStyle="TableStyleMedium2" defaultPivotStyle="PivotStyleLight16"/>'
            . '</styleSheet>';

        $contentTypesXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>';

        $rootRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbookXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<bookViews><workbookView xWindow="0" yWindow="0" windowWidth="24000" windowHeight="12000"/></bookViews>'
            . '<sheets><sheet name="' . htmlspecialchars($sheetName, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '" sheetId="1" r:id="rId1"/></sheets>'
            . '<calcPr calcId="191029"/>'
            . '</workbook>';

        $workbookRelsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>'
            . '<Relationship Id="rId3" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $sharedStringsXml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="' . $totalStringRefs . '" uniqueCount="' . count($sharedStrings) . '">'
            . $siXml
            . '</sst>';

        $zip->addFromString('[Content_Types].xml', $contentTypesXml);
        $zip->addFromString('_rels/.rels', $rootRelsXml);
        $zip->addFromString('xl/workbook.xml', $workbookXml);
        $zip->addFromString('xl/_rels/workbook.xml.rels', $workbookRelsXml);
        $zip->addFromString('xl/styles.xml', $stylesXml);
        $zip->addFromString('xl/sharedStrings.xml', $sharedStringsXml);
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheetXml);

        return $zip->close();
    }

    /**
     * Store new system user (Admin or Operator Desa).
     */
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['nullable', 'string', 'in:admin,admin_bps,operator_desa,agent_desa'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'desa' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
        ], [
            'name.required' => 'Nama operator / admin wajib diisi.',
            'email.required' => 'Alamat email atau username wajib diisi.',
            'email.unique' => 'Email atau username ini sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'role.in' => 'Peran akun tidak valid.',
        ]);

        $role = $validated['role'] ?? 'admin';
        $needsWilayah = in_array($role, ['operator_desa', 'agent_desa'], true);

        if ($needsWilayah && (empty($validated['kecamatan']) || empty($validated['desa']))) {
            return back()->with('error', 'Kecamatan dan Desa wajib dipilih untuk Akun Operator / Agen Desa.');
        }

        User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
            'role' => $role,
            'kecamatan' => $needsWilayah ? strtoupper($validated['kecamatan']) : null,
            'desa' => $needsWilayah ? strtoupper($validated['desa']) : null,
            'phone' => $validated['phone'] ?? null,
        ]);

        $roleText = match ($role) {
            'operator_desa' => "Operator Desa {$validated['desa']}",
            'agent_desa' => "Agen Statistik Desa {$validated['desa']}",
            'admin_bps' => 'Admin Desa Cantik (BPS)',
            default => 'Admin Desa Madani',
        };
        return back()->with('success', "Akun {$roleText} ({$validated['name']}) berhasil ditambahkan!");
    }

    /**
     * Bulk generate accounts for all 133 Desa in Kolaka Utara.
     */
    public function generateAllVillageAccounts()
    {
        $podesFile = database_path('data/podes_master.json');
        if (!file_exists($podesFile)) {
            return back()->with('error', 'File podes_master.json tidak ditemukan.');
        }

        $kecamatanList = json_decode(file_get_contents($podesFile), true) ?: [];
        $createdCount = 0;
        $existingCount = 0;

        foreach ($kecamatanList as $kec) {
            $namaKec = $kec['nama'];
            $desaList = $kec['desaList'] ?? $kec['desa_list'] ?? [];

            foreach ($desaList as $d) {
                $namaDesa = $d['nama'];
                // Clean slug for email: desa.pitulua.lasusua@kolut.go.id
                $slugDesa = Str::slug($namaDesa, '');
                $slugKec = Str::slug($namaKec, '');
                $email = "desa.{$slugDesa}.{$slugKec}@kolut.go.id";

                $user = User::where('email', $email)->orWhere(function ($q) use ($namaKec, $namaDesa) {
                    $q->where('role', 'operator_desa')
                      ->where('kecamatan', strtoupper($namaKec))
                      ->where('desa', strtoupper($namaDesa));
                })->first();

                if (!$user) {
                    User::create([
                        'name' => "Operator {$namaDesa}",
                        'email' => $email,
                        'password' => Hash::make('bps7408'),
                        'role' => 'operator_desa',
                        'kecamatan' => strtoupper($namaKec),
                        'desa' => strtoupper($namaDesa),
                        'phone' => null,
                    ]);
                    $createdCount++;
                } else {
                    $existingCount++;
                }
            }
        }

        return back()->with('success', "Selesai! {$createdCount} akun Operator Desa berhasil digenerate otomatis (Default password: bps7408). {$existingCount} akun sudah ada.");
    }

    /**
     * Export all system users to CSV.
     */
    public function exportUsersCSV()
    {
        $users = User::orderBy('role')->orderBy('kecamatan')->orderBy('desa')->get();

        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="daftar_akun_pengguna_desa_madani.csv"',
        ];

        $callback = function () use ($users) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['No', 'Nama Lengkap', 'Email / Akun Login', 'Peran (Role)', 'Kecamatan', 'Desa / Kelurahan', 'Nomor HP', 'Default Password']);

            foreach ($users as $idx => $u) {
                fputcsv($file, [
                    $idx + 1,
                    $u->name,
                    $u->email,
                    $u->role === 'admin' ? 'Administrator BPS' : 'Operator Desa',
                    $u->kecamatan ?? 'Semua',
                    $u->desa ?? 'Semua',
                    $u->phone ?? '-',
                    $u->role === 'operator_desa' ? 'bps7408' : '(Tersandi)',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Delete user from system.
     */
    public function deleteUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $userName = $user->name;
        $user->delete();

        return back()->with('success', "Akun {$userName} berhasil dihapus.");
    }

    /**
     * Data tampilan dashboard Desa Cantik (DESCAN).
     * Nilai kelengkapan, skor, agenda dan tim masih data contoh; ganti dengan
     * query database/tabel sendiri saat modulnya sudah tersedia.
     */
    private function buildDescanData($admin, array $kecamatanList): array
    {
        $desa = ($admin && $admin->isOperatorDesa() && $admin->desa) ? $admin->desa : 'Kalu Kaluku';
        $kecamatan = ($admin && $admin->isOperatorDesa() && $admin->kecamatan) ? $admin->kecamatan : 'Kodeoha';

        // IPD rata-rata per kecamatan (dari podes_master.json)
        $ipdKec = [];
        foreach ($kecamatanList as $kec) {
            $ipdKec[] = [
                'nama' => ucwords(strtolower($kec['nama'] ?? '-')),
                'ipd' => round((float) ($kec['ipd'] ?? 0), 2),
            ];
        }

        return [
            'desa' => $desa,
            'kecamatan' => $kecamatan,
            'indikator_terisi' => 41,
            'indikator_total' => 44,
            'kelengkapan' => [
                ['label' => 'Data Kependudukan & Ketenagakerjaan', 'terisi' => 12, 'total' => 12],
                ['label' => 'Perumahan, Sanitasi & Lingkungan Hidup', 'terisi' => 10, 'total' => 10],
                ['label' => 'Pertanian, Perkebunan & Perikanan Bahari', 'terisi' => 11, 'total' => 13],
                ['label' => 'Akses Transportasi & Sarana Komunikasi', 'terisi' => 6, 'total' => 9],
            ],
            'skor_tren' => [
                'labels' => ['Sesi 1', 'Sesi 2', 'Sesi 3', 'Sesi 4', 'Sesi 5'],
                'pretest' => [62, 68, 71, 74, 78],
                'posttest' => [74, 80, 84, 86, 88.5],
            ],
            'ipd_kecamatan' => $ipdKec,
        ];
    }

    /**
     * Build Kabupaten Kolaka Utara aggregate summary with optional Admin override.
     *
     * @param  array<int, array<string, mixed>>|null  $preloadedKecamatanList
     * @return array<string, mixed>
     */
    public static function getPortalAggregateSummary(?array $preloadedKecamatanList = null): array
    {
        $kecamatanList = $preloadedKecamatanList ?? self::getEnrichedKecamatanList();
        $totalKecamatan = count($kecamatanList);
        $totalDesa = 0;
        $totalL = 0;
        $totalP = 0;
        $totalJiwa = 0;
        $totalImk = 0;
        $totalPln = 0;
        $totalBumdes = 0;
        $totalSekolah = 0;
        $totalFaskes = 0;

        foreach ($kecamatanList as $kec) {
            if (!is_array($kec)) {
                continue;
            }
            $desaArr = $kec['desaList'] ?? $kec['desa_list'] ?? [];
            $totalDesa += isset($kec['desa_count']) ? (int) $kec['desa_count'] : count($desaArr);
            $kL = (int) ($kec['penduduk_l'] ?? 0);
            $kP = (int) ($kec['penduduk_p'] ?? 0);
            $kTot = (int) ($kec['penduduk_total'] ?? ($kL + $kP));
            $totalL += $kL;
            $totalP += $kP;
            $totalJiwa += $kTot;
            $totalImk += (int) ($kec['imk'] ?? 0);
            $totalPln += (int) ($kec['pln_kk'] ?? 0);
            $totalBumdes += (int) ($kec['bumdes'] ?? 0);
            $totalSekolah += (int) ($kec['total_sekolah'] ?? 0);
            $totalFaskes += (int) ($kec['total_faskes'] ?? 0);
        }

        if ($totalJiwa === 0) {
            $totalJiwa = $totalL + $totalP;
        }

        $kepadatanSum = 0.0;
        $kepadatanDesaCount = 0;
        $totalNonPln = 0;
        $totalTanpaListrik = 0;

        $completeFile = public_path('data/podes_kolut_complete_2025.json');
        if (file_exists($completeFile)) {
            $completeJson = json_decode((string) file_get_contents($completeFile), true);
            if (is_array($completeJson) && isset($completeJson['kecamatan']) && is_array($completeJson['kecamatan'])) {
                foreach ($completeJson['kecamatan'] as $ck) {
                    $desaItems = is_array($ck['desa_list'] ?? null) ? $ck['desa_list'] : [];
                    foreach ($desaItems as $cd) {
                        $rawKep = str_replace(',', '.', (string) ($cd['demografi']['kepadatan_km2'] ?? '0'));
                        $cleanKep = (float) preg_replace('/[^0-9.]/', '', $rawKep);
                        $kepadatanSum += $cleanKep;
                        $kepadatanDesaCount++;
                        $totalNonPln += (int) ($cd['lingkungan']['non_pln_kk'] ?? 0);
                        $totalTanpaListrik += (int) ($cd['lingkungan']['tanpa_listrik_kk'] ?? 0);
                    }
                }
            }
        }

        $avgKepadatan = $kepadatanDesaCount > 0 ? round($kepadatanSum / $kepadatanDesaCount, 1) : 241.8;
        $sexRatio = $totalP > 0 ? round(($totalL / $totalP) * 100, 1) : 100.0;
        $totalListrikKk = $totalPln + $totalNonPln + $totalTanpaListrik;
        $rasioListrik = $totalListrikKk > 0 ? round(($totalPln / $totalListrikKk) * 100, 2) : 99.55;

        $defaults = [
            'judul_ringkasan' => 'Ringkasan Agregat Kabupaten Kolaka Utara',
            'label_sumber' => 'BPS PODES 2025',
            'total_penduduk' => $totalJiwa,
            'total_penduduk_l' => $totalL,
            'total_penduduk_p' => $totalP,
            'kepadatan_rata' => $avgKepadatan,
            'total_kecamatan' => $totalKecamatan,
            'total_desa' => $totalDesa,
            'rasio_jenis_kelamin' => $sexRatio,
            'total_imk' => $totalImk,
            'rasio_listrik' => $rasioListrik,
            'total_pln_kk' => $totalPln,
            'total_bumdes' => $totalBumdes,
            'total_sekolah' => $totalSekolah,
            'total_faskes' => $totalFaskes,
        ];

        $overrideFile = database_path('data/portal_aggregate_override.json');
        $overrideData = [];
        $isCustom = false;
        $updatedAt = null;
        $updatedBy = null;

        if (file_exists($overrideFile)) {
            $parsed = json_decode((string) file_get_contents($overrideFile), true);
            if (is_array($parsed) && !empty($parsed['is_custom'])) {
                $isCustom = true;
                $overrideData = is_array($parsed['values'] ?? null) ? $parsed['values'] : [];
                $updatedAt = $parsed['updated_at'] ?? null;
                $updatedBy = $parsed['updated_by'] ?? null;
            }
        }

        $active = $defaults;
        if ($isCustom) {
            foreach ($overrideData as $key => $val) {
                if (array_key_exists($key, $active) && $val !== null && $val !== '') {
                    $active[$key] = $val;
                }
            }
        }

        return [
            'is_custom' => $isCustom,
            'updated_at' => $updatedAt,
            'updated_by' => $updatedBy,
            'defaults' => $defaults,
            'active' => $active,
            'meta' => [
                'total_non_pln_kk' => $totalNonPln,
                'total_tanpa_listrik_kk' => $totalTanpaListrik,
            ],
        ];
    }

    /**
     * Return fresh Portal Aggregate Summary computed live from PODES datasets.
     */
    public function getPortalAggregateSummaryJson(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'aggregate' => self::getPortalAggregateSummary(),
        ]);
    }

    /**
     * Save or reset the Kabupaten Kolaka Utara portal aggregate summary override.
     */
    public function savePortalAggregate(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator yang diizinkan mengubah Ringkasan Agregat Portal.',
            ], 403);
        }

        $overrideFile = database_path('data/portal_aggregate_override.json');
        $action = trim((string) $request->input('action', 'save'));

        if ($action === 'reset') {
            if (file_exists($overrideFile)) {
                @unlink($overrideFile);
            }

            return response()->json([
                'success' => true,
                'message' => 'Ringkasan Agregat Kabupaten dikembalikan ke perhitungan otomatis dari Master Kecamatan.',
                'aggregate' => self::getPortalAggregateSummary(),
            ]);
        }

        $validated = $request->validate([
            'judul_ringkasan' => 'nullable|string|max:120',
            'label_sumber' => 'nullable|string|max:60',
            'total_penduduk_l' => 'required|integer|min:0',
            'total_penduduk_p' => 'required|integer|min:0',
            'total_penduduk' => 'required|integer|min:0',
            'kepadatan_rata' => 'required|numeric|min:0',
            'total_kecamatan' => 'required|integer|min:0',
            'total_desa' => 'required|integer|min:0',
            'rasio_jenis_kelamin' => 'required|numeric|min:0',
            'total_imk' => 'required|integer|min:0',
            'rasio_listrik' => 'required|numeric|min:0|max:100',
            'total_pln_kk' => 'required|integer|min:0',
        ]);

        $payload = [
            'is_custom' => true,
            'updated_at' => now()->format('d M Y H:i'),
            'updated_by' => $authUser->name,
            'values' => [
                'judul_ringkasan' => trim((string) ($validated['judul_ringkasan'] ?? '')) ?: 'Ringkasan Agregat Kabupaten Kolaka Utara',
                'label_sumber' => trim((string) ($validated['label_sumber'] ?? '')) ?: 'BPS PODES 2025',
                'total_penduduk_l' => (int) $validated['total_penduduk_l'],
                'total_penduduk_p' => (int) $validated['total_penduduk_p'],
                'total_penduduk' => (int) $validated['total_penduduk'],
                'kepadatan_rata' => round((float) $validated['kepadatan_rata'], 1),
                'total_kecamatan' => (int) $validated['total_kecamatan'],
                'total_desa' => (int) $validated['total_desa'],
                'rasio_jenis_kelamin' => round((float) $validated['rasio_jenis_kelamin'], 1),
                'total_imk' => (int) $validated['total_imk'],
                'rasio_listrik' => round((float) $validated['rasio_listrik'], 2),
                'total_pln_kk' => (int) $validated['total_pln_kk'],
            ],
        ];

        $dir = dirname($overrideFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($overrideFile, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json([
            'success' => true,
            'message' => 'Ringkasan Agregat Kabupaten Kolaka Utara berhasil disimpan dan disinkronkan ke Portal Publik!',
            'aggregate' => self::getPortalAggregateSummary(),
        ]);
    }

    /**
     * Serve rich editorial Profil Desa data integrated live with PODES backend files.
     *
     * @return JsonResponse
     */
    public function getDescanProfil(?string $desaKey = null): JsonResponse
    {
        $normalize = static function (?string $name): string {
            return strtolower(preg_replace('/[\s\-]+/', '', (string) $name));
        };

        $masterMap = [];
        $masterFile = database_path('data/podes_master.json');
        if (file_exists($masterFile)) {
            $kecList = json_decode((string) file_get_contents($masterFile), true) ?: [];
            foreach ($kecList as $kec) {
                $kecName = (string) ($kec['nama'] ?? '');
                foreach (($kec['desaList'] ?? []) as $d) {
                    $key = $normalize((string) ($d['nama'] ?? ''));
                    if ($key !== '') {
                        $d['kecamatan_nama'] = $kecName;
                        $masterMap[$key] = $d;
                    }
                }
            }
        }

        $completeMap = [];
        $completeFile = public_path('data/podes_kolut_complete_2025.json');
        if (file_exists($completeFile)) {
            $completeJson = json_decode((string) file_get_contents($completeFile), true) ?: [];
            foreach (($completeJson['desaList'] ?? []) as $d) {
                $key = $normalize((string) ($d['nama'] ?? ''));
                if ($key !== '') {
                    $completeMap[$key] = $d;
                }
            }
        }

        $targetKeys = array_keys(self::getDescanVillageRegistry());
        $villages = [];
        foreach ($targetKeys as $index => $key) {
            $villages[$key] = $this->buildDescanProfilRecord($key, $index + 1, $masterMap, $completeMap);
        }

        $requestedKey = $normalize($desaKey);
        if ($requestedKey !== '' && $requestedKey !== 'all') {
            $selected = $villages[$requestedKey] ?? null;
            if ($selected === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Profil desa tidak ditemukan.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'source' => 'podes-backend-live',
                'synced_at' => now()->toIso8601String(),
                'village' => $selected,
                'villages' => $villages,
            ]);
        }

        return response()->json([
            'success' => true,
            'source' => 'podes-backend-live',
            'synced_at' => now()->toIso8601String(),
            'villages' => $villages,
        ]);
    }

    /**
     * Build a normalized editorial profile record for a DESCAN village from PODES datasets.
     *
     * @param  array<string, array<string, mixed>>  $masterMap
     * @param  array<string, array<string, mixed>>  $completeMap
     * @return array<string, mixed>
     */
    private function buildDescanProfilRecord(string $key, int $stepIndex, array $masterMap, array $completeMap): array
    {
        $catalog = $this->getDescanEditorialCatalog();
        $base = $catalog[$key] ?? self::buildDynamicVillageCatalogEntry($key);
        $master = $masterMap[$key] ?? [];
        $complete = $completeMap[$key] ?? [];

        $penduduk = (int) ($complete['penduduk'] ?? $master['penduduk'] ?? $base['fallback_penduduk']);
        $plnKk = (int) ($complete['lingkungan']['pln'] ?? 0);
        $kk = $plnKk > 0 ? $plnKk : (int) ($master['kk'] ?? $base['fallback_kk']);
        $ikm = (int) ($complete['ekonomi']['ikm'] ?? $base['fallback_ikm']);
        $ipd = (float) ($master['ipd'] ?? 70);
        $status = (string) ($master['status'] ?? 'Mandiri');
        $komoditas = (string) ($master['komoditas'] ?? $complete['umum']['komoditas'] ?? $base['fallback_komoditas']);
        $topografi = (string) ($complete['topografi'] ?? $master['topografi'] ?? 'Pesisir & Dataran Produktif');
        $luas = (string) ($master['luas'] ?? $base['fallback_luas']);
        $bumdesCount = (int) ($complete['keuangan']['bumdes'] ?? 1);
        $eduTotal = (int) ($complete['sosial']['totalSaranaPendidikan'] ?? 2);
        $healthTotal = (int) ($complete['sosial']['totalSaranaKesehatan'] ?? 1);
        $sinyal = (string) ($master['sinyal'] ?? 'Listrik PLN 24 Jam, 4G Kuat');
        $kecamatan = (string) ($complete['kecamatan'] ?? $master['kecamatan_nama'] ?? $base['kecamatan']);

        $featuredPlaces = $base['featured_places'];
        $categoryCycle = ['andalan', 'andalan', 'potensi', 'layanan'];
        foreach ($featuredPlaces as $pIdx => &$placeItem) {
            $placeItem['category_type'] = $categoryCycle[$pIdx] ?? 'andalan';
        }
        unset($placeItem);
        if (isset($featuredPlaces[2])) {
            $featuredPlaces[2]['metric'] = "{$ikm} Unit IMK • {$komoditas}";
        }
        if (isset($featuredPlaces[3])) {
            $featuredPlaces[3]['metric'] = "{$eduTotal} Pendidikan • {$healthTotal} Kesehatan";
        }

        // Apply live public profile overrides saved from DESCAN Admin Panel
        $publicContent = self::loadDescanPublicContent();
        $profileOverride = $publicContent['villages'][$key]['profile'] ?? [];
        $title = !empty($profileOverride['title']) ? (string) $profileOverride['title'] : $base['title'];
        $kecamatan = !empty($profileOverride['kecamatan']) ? (string) $profileOverride['kecamatan'] : $kecamatan;
        $intro = !empty($profileOverride['intro']) ? (string) $profileOverride['intro'] : $base['intro'];
        if (isset($profileOverride['penduduk']) && is_numeric($profileOverride['penduduk'])) {
            $penduduk = (int) $profileOverride['penduduk'];
        }
        if (isset($profileOverride['kk']) && is_numeric($profileOverride['kk'])) {
            $kk = (int) $profileOverride['kk'];
        }
        if (!empty($profileOverride['luas'])) {
            $luas = (string) $profileOverride['luas'];
        }
        if (!empty($profileOverride['komoditas'])) {
            $komoditas = (string) $profileOverride['komoditas'];
        }
        if (!empty($profileOverride['topografi'])) {
            $topografi = (string) $profileOverride['topografi'];
        }
        if (isset($profileOverride['ikm']) && is_numeric($profileOverride['ikm'])) {
            $ikm = (int) $profileOverride['ikm'];
        }
        $dusunCount = isset($profileOverride['dusun']) && is_numeric($profileOverride['dusun']) ? (int) $profileOverride['dusun'] : null;
        $rtCount = isset($profileOverride['rt']) && is_numeric($profileOverride['rt']) ? (int) $profileOverride['rt'] : null;
        if (isset($profileOverride['bumdes']) && is_numeric($profileOverride['bumdes'])) {
            $bumdesCount = (int) $profileOverride['bumdes'];
        }
        $heroImage = !empty($profileOverride['hero_image']) ? (string) $profileOverride['hero_image'] : $base['hero_image'];

        $hasTourism = array_key_exists('has_tourism', $profileOverride)
            ? filter_var($profileOverride['has_tourism'], FILTER_VALIDATE_BOOLEAN)
            : !(array_key_exists('featured_places', $profileOverride) && is_array($profileOverride['featured_places']) && count($profileOverride['featured_places']) === 0);

        if (!$hasTourism) {
            $featuredPlaces = [];
        } elseif (!empty($profileOverride['featured_places']) && is_array($profileOverride['featured_places'])) {
            $customPlaces = [];
            foreach (array_values($profileOverride['featured_places']) as $idx => $ovPlace) {
                if (!is_array($ovPlace)) {
                    continue;
                }
                $ovTitle = trim((string) ($ovPlace['title'] ?? ''));
                $ovSub = trim((string) ($ovPlace['subtitle'] ?? ''));
                $ovDesc = trim((string) ($ovPlace['description'] ?? ''));
                $ovImg = trim((string) ($ovPlace['image'] ?? ''));
                if ($ovTitle === '' && $ovSub === '' && $ovDesc === '' && $ovImg === '') {
                    continue;
                }
                $basePlace = $featuredPlaces[$idx] ?? [
                    'title' => $ovTitle,
                    'subtitle' => $kecamatan,
                    'metric' => 'Potensi Desa',
                    'image' => $heroImage,
                    'description' => $ovDesc,
                    'category_type' => $categoryCycle[$idx] ?? 'andalan',
                ];
                $customPlaces[] = array_merge($basePlace, array_filter($ovPlace, static fn ($val) => $val !== null && $val !== ''));
            }
            $featuredPlaces = $customPlaces;
            if (empty($featuredPlaces)) {
                $hasTourism = false;
            }
        }

        $defaultKeunggulan = [
            [
                'icon' => 'bi-tree-fill',
                'tag' => 'Agrowisata',
                'title' => 'Pertanian & Komoditas Unggul',
                'desc' => "Didukung lahan produktif {$komoditas} yang menjadi tulang punggung ekonomi masyarakat.",
            ],
            [
                'icon' => 'bi-laptop',
                'tag' => 'Smart Village',
                'title' => 'Desa Digital Satu Data',
                'desc' => "Tata kelola profil dan potensi wilayah terintegrasi sistem digital bersama akses {$sinyal}.",
            ],
            [
                'icon' => 'bi-people-fill',
                'tag' => 'Sosial',
                'title' => 'Kerukunan & Budaya Lokal',
                'desc' => "Semangat gotong royong dan kebersamaan warga {$title} yang terjaga kuat di setiap lingkungan.",
            ],
            [
                'icon' => 'bi-award-fill',
                'tag' => "Status {$status}",
                'title' => 'Kemandirian Tata Kelola',
                'desc' => "Capaian Indeks Pembangunan Desa ({$ipd}) dengan pelayanan publik responsif dan tertib.",
            ],
        ];
        $resolvedKeunggulan = $defaultKeunggulan;
        if (!empty($profileOverride['keunggulan']) && is_array($profileOverride['keunggulan'])) {
            $customKeunggulan = [];
            foreach (array_slice(array_values($profileOverride['keunggulan']), 0, 4) as $idx => $ovKeung) {
                if (!is_array($ovKeung)) {
                    continue;
                }
                $tag = trim((string) ($ovKeung['tag'] ?? ''));
                $kTitle = trim((string) ($ovKeung['title'] ?? ''));
                $desc = trim((string) ($ovKeung['desc'] ?? ''));
                if ($tag === '' && $kTitle === '' && $desc === '') {
                    continue;
                }
                $fallback = $defaultKeunggulan[$idx] ?? [
                    'icon' => 'bi-stars',
                    'tag' => 'Keunggulan',
                    'title' => 'Keunggulan Desa',
                    'desc' => '',
                ];
                $customKeunggulan[] = [
                    'icon' => trim((string) ($ovKeung['icon'] ?? '')) ?: $fallback['icon'],
                    'tag' => $tag !== '' ? $tag : $fallback['tag'],
                    'title' => $kTitle !== '' ? $kTitle : $fallback['title'],
                    'desc' => $desc,
                ];
            }
            if (count($customKeunggulan) > 0) {
                $resolvedKeunggulan = $customKeunggulan;
            }
        }

        $usiaChart = (!empty($profileOverride['usia_chart']) && is_array($profileOverride['usia_chart']) && count($profileOverride['usia_chart']) === 4)
            ? array_map('intval', $profileOverride['usia_chart'])
            : [26, 48, 17, 9];

        $defaultQuickStrips = [
            ['icon' => 'bi-patch-check-fill', 'title' => 'Data Terverifikasi', 'subtitle' => 'Standar Satu Data'],
            ['icon' => 'bi-geo-alt-fill', 'title' => 'Peta & Spasial', 'subtitle' => 'Batas & Wilayah Desa'],
            ['icon' => 'bi-bar-chart-steps', 'title' => 'Statistik Sektoral', 'subtitle' => 'Tabulasi PODES 2026'],
            ['icon' => 'bi-shop', 'title' => 'Potensi UMKM', 'subtitle' => 'Komoditas & IKM Desa'],
            ['icon' => 'bi-mortarboard-fill', 'title' => 'Pembinaan BPS', 'subtitle' => 'Agen Statistik Aktif'],
        ];
        $resolvedQuickStrips = $defaultQuickStrips;
        if (!empty($profileOverride['quick_strips']) && is_array($profileOverride['quick_strips'])) {
            foreach (array_slice(array_values($profileOverride['quick_strips']), 0, 5) as $idx => $ovStrip) {
                if (!is_array($ovStrip) || !isset($resolvedQuickStrips[$idx])) {
                    continue;
                }
                $resolvedQuickStrips[$idx] = [
                    'icon' => trim((string) ($ovStrip['icon'] ?? '')) ?: $resolvedQuickStrips[$idx]['icon'],
                    'title' => trim((string) ($ovStrip['title'] ?? '')) ?: $resolvedQuickStrips[$idx]['title'],
                    'subtitle' => trim((string) ($ovStrip['subtitle'] ?? '')) ?: $resolvedQuickStrips[$idx]['subtitle'],
                ];
            }
        }

        $defaultPembinaanSteps = [
            ['title' => 'Pre-test Agen', 'desc' => 'Pemetaan pemahaman awal aparatur dan agen statistik desa.'],
            ['title' => 'Video Mikrolearning', 'desc' => 'Pembelajaran materi statistik sektoral & pengisian PODES.'],
            ['title' => 'Post-test & Sertifikat', 'desc' => 'Evaluasi kelulusan agen statistik desa binaan BPS.'],
            ['title' => 'Publikasi & Output', 'desc' => 'Akses monografi desa, tabel sektoral, BRS, dan leaflet resmi.'],
        ];
        $resolvedPembinaanSteps = $defaultPembinaanSteps;
        if (!empty($profileOverride['pembinaan_steps']) && is_array($profileOverride['pembinaan_steps'])) {
            foreach (array_slice(array_values($profileOverride['pembinaan_steps']), 0, 4) as $idx => $ovStep) {
                if (!is_array($ovStep) || !isset($resolvedPembinaanSteps[$idx])) {
                    continue;
                }
                $resolvedPembinaanSteps[$idx] = [
                    'title' => trim((string) ($ovStep['title'] ?? '')) ?: $resolvedPembinaanSteps[$idx]['title'],
                    'desc' => trim((string) ($ovStep['desc'] ?? '')) ?: $resolvedPembinaanSteps[$idx]['desc'],
                ];
            }
        }

        $defaultUmkmDescs = [
            'Produk perkebunan, pertanian, dan hasil kelautan bernilai ekonomi tinggi yang dikelola masyarakat.',
            'Usaha pengolahan pangan, hasil perkebunan, serta kerajinan kreatif rumah tangga warga desa.',
            'Penguatan pemasaran produk lokal serta kemudahan layanan usaha desa yang terintegrasi.',
        ];
        $resolvedUmkmDescs = $defaultUmkmDescs;
        if (!empty($profileOverride['umkm_descs']) && is_array($profileOverride['umkm_descs'])) {
            foreach (array_slice(array_values($profileOverride['umkm_descs']), 0, 3) as $idx => $ovDesc) {
                $trimmed = trim((string) $ovDesc);
                if ($trimmed !== '') {
                    $resolvedUmkmDescs[$idx] = $trimmed;
                }
            }
        }

        $aboutImage = trim((string) ($profileOverride['about_image'] ?? '')) ?: $heroImage;
        $aboutDesc = trim((string) ($profileOverride['about_desc'] ?? '')) ?: $intro;
        $aboutTagline = trim((string) ($profileOverride['about_tagline'] ?? '')) ?: 'Tentang Desa Binaan';
        $aboutHeading = trim((string) ($profileOverride['about_heading'] ?? '')) ?: "Mengenal Lebih Dekat {$title}";
        $aboutStatus = trim((string) ($profileOverride['about_status'] ?? '')) ?: $status;

        $ctaImage = trim((string) ($profileOverride['cta_image'] ?? '')) ?: $heroImage;
        $jobsChart = null;
        if (!empty($profileOverride['jobs_chart']) && is_array($profileOverride['jobs_chart'])) {
            $parsedJobs = [];
            foreach ($profileOverride['jobs_chart'] as $jobItem) {
                if (!is_array($jobItem)) {
                    continue;
                }
                $jName = trim((string) ($jobItem['name'] ?? ''));
                if ($jName === '') {
                    continue;
                }
                $parsedJobs[] = ['name' => $jName, 'pct' => max(0, (int) ($jobItem['pct'] ?? 0))];
            }
            if (!empty($parsedJobs)) {
                $jobsChart = $parsedJobs;
            }
        }

        $educationChart = null;
        if (!empty($profileOverride['education_chart']) && is_array($profileOverride['education_chart'])) {
            $parsedEdu = [];
            foreach ($profileOverride['education_chart'] as $eduItem) {
                if (!is_array($eduItem)) {
                    continue;
                }
                $eLabel = trim((string) ($eduItem['label'] ?? ''));
                if ($eLabel === '') {
                    continue;
                }
                $parsedEdu[] = ['label' => $eLabel, 'val' => max(0, (int) ($eduItem['val'] ?? 0))];
            }
            if (!empty($parsedEdu)) {
                $educationChart = $parsedEdu;
            }
        }

        $genderMale = isset($profileOverride['gender_male']) && $profileOverride['gender_male'] !== '' && is_numeric($profileOverride['gender_male'])
            ? max(0, (int) $profileOverride['gender_male'])
            : null;
        $genderFemale = isset($profileOverride['gender_female']) && $profileOverride['gender_female'] !== '' && is_numeric($profileOverride['gender_female'])
            ? max(0, (int) $profileOverride['gender_female'])
            : null;

        return [
            'key' => $key,
            'step' => str_pad((string) $stepIndex, 2, '0', STR_PAD_LEFT),
            'title' => $title,
            'title_line_1' => $base['title_line_1'],
            'title_line_2' => $base['title_line_2'],
            'kecamatan' => $kecamatan,
            'kabupaten' => 'Kabupaten Kolaka Utara',
            'tagline_categories' => $base['tagline_categories'],
            'hero_image' => $heroImage,
            'hero_portal_label' => trim((string) ($profileOverride['hero_portal_label'] ?? '')) ?: 'Portal Resmi Profil & Satu Data Desa Cantik 2026',
            'hero_badge_label' => trim((string) ($profileOverride['hero_badge_label'] ?? '')) ?: 'Pembinaan BPS',
            'hero_badge_value' => trim((string) ($profileOverride['hero_badge_value'] ?? '')) ?: '4 Agen Statistik • Modul Lengkap',
            'about_tagline' => $aboutTagline,
            'about_heading' => $aboutHeading,
            'about_desc' => $aboutDesc,
            'about_image' => $aboutImage,
            'about_status' => $aboutStatus,
            'bupati_name' => trim((string) ($profileOverride['bupati_name'] ?? '')),
            'bupati_photo' => trim((string) ($profileOverride['bupati_photo'] ?? '')),
            'wabup_name' => trim((string) ($profileOverride['wabup_name'] ?? '')),
            'wabup_photo' => trim((string) ($profileOverride['wabup_photo'] ?? '')),
            'kades_name' => trim((string) ($profileOverride['kades_name'] ?? '')),
            'kades_photo' => trim((string) ($profileOverride['kades_photo'] ?? '')),
            'office_lat' => isset($profileOverride['office_lat']) && is_numeric($profileOverride['office_lat'])
                ? (float) $profileOverride['office_lat']
                : (float) ($master['lat'] ?? $base['lat']),
            'office_lng' => isset($profileOverride['office_lng']) && is_numeric($profileOverride['office_lng'])
                ? (float) $profileOverride['office_lng']
                : (float) ($master['lng'] ?? $base['lng']),
            'section_visibility' => array_merge([
                'hero' => true,
                'about' => true,
                'map' => true,
                'keunggulan' => true,
                'umkm' => true,
                'video' => true,
                'footer' => true,
            ], is_array($profileOverride['section_visibility'] ?? null) ? array_map(static fn ($v) => filter_var($v, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? true, $profileOverride['section_visibility']) : []),
            'quick_strips' => $resolvedQuickStrips,
            'pembinaan_tagline' => trim((string) ($profileOverride['pembinaan_tagline'] ?? '')) ?: 'Tahapan Program',
            'pembinaan_heading' => trim((string) ($profileOverride['pembinaan_heading'] ?? '')) ?: 'Alur Pembinaan & Satu Data Desa',
            'pembinaan_subtext' => trim((string) ($profileOverride['pembinaan_subtext'] ?? '')) ?: 'Klik salah satu tahapan untuk membuka modul pembinaan melalui portal atau sidebar menu.',
            'pembinaan_steps' => $resolvedPembinaanSteps,
            'umkm_descs' => $resolvedUmkmDescs,
            'gender_male' => $genderMale,
            'gender_female' => $genderFemale,
            'jobs_chart' => $jobsChart,
            'education_chart' => $educationChart,
            'cta_tagline' => trim((string) ($profileOverride['cta_tagline'] ?? '')) ?: 'Satu Data Desa Cantik',
            'cta_title' => trim((string) ($profileOverride['cta_title'] ?? '')) ?: 'Siap Mengakses Monografi & Output Statistik Desa?',
            'cta_desc' => trim((string) ($profileOverride['cta_desc'] ?? '')) ?: 'Unduh dokumen monografi, tabel statistik sektoral, publikasi makro, dan buku pedoman desa binaan.',
            'cta_image' => $ctaImage,
            'footer_address' => trim((string) ($profileOverride['footer_address'] ?? '')) ?: "Kantor {$title}, Kecamatan {$kecamatan}, Kabupaten Kolaka Utara, Sulawesi Tenggara.",
            'footer_email' => trim((string) ($profileOverride['footer_email'] ?? '')) ?: "admin.{$key}@descan.bps.go.id",
            'footer_hours' => trim((string) ($profileOverride['footer_hours'] ?? '')) ?: 'Senin – Jumat, 08.00 – 16.00 WITA',
            'footer_phone' => trim((string) ($profileOverride['footer_phone'] ?? '')) ?: 'Layanan PST BPS & Operator Desa',
            'footer_social_note' => trim((string) ($profileOverride['footer_social_note'] ?? '')) ?: 'Terhubung dengan ekosistem Satu Data Desa Madani Kolaka Utara.',
            'footer_instagram_url' => trim((string) ($profileOverride['footer_instagram_url'] ?? '')),
            'footer_youtube_url' => trim((string) ($profileOverride['footer_youtube_url'] ?? '')),
            'has_tourism' => $hasTourism,
            'intro' => $intro,
            'keunggulan' => $resolvedKeunggulan,
            'usia_chart' => $usiaChart,
            'summary_columns' => [
                [
                    'label' => 'Mengenal Wilayah',
                    'text' => $base['col_intro'] . " Berada di Kecamatan {$kecamatan} dengan luas {$luas} dan topografi {$topografi}.",
                ],
                [
                    'label' => 'Tempat Andalan',
                    'text' => $base['col_place'],
                ],
                [
                    'label' => 'Keunggulan & Data PODES',
                    'text' => "Dihuni " . number_format($penduduk, 0, ',', '.') . " jiwa ({$kk} KK) dengan komoditas {$komoditas}, {$ikm} unit IMK, status {$status} (IPD {$ipd}), serta {$sinyal}.",
                ],
            ],
            'featured_places' => $featuredPlaces,
            'explore_showcase' => [
                'heading' => $base['explore_heading'],
                'cta_label' => 'Jelajahi Pesona & Potensi Desa',
                'description' => $base['explore_desc'],
                'bg_image' => $base['explore_bg'],
                'previews' => $base['previews'],
            ],
            'stats' => [
                'penduduk' => $penduduk,
                'kk' => $kk,
                'ikm' => $ikm,
                'ipd' => $ipd,
                'status' => $status,
                'luas' => $luas,
                'komoditas' => $komoditas,
                'topografi' => $topografi,
                'dusun' => $dusunCount ?? 3,
                'rt' => $rtCount ?? 8,
                'bumdes' => $bumdesCount,
                'pendidikan' => $eduTotal,
                'kesehatan' => $healthTotal,
                'sinyal' => $sinyal,
                'lat' => isset($profileOverride['office_lat']) && is_numeric($profileOverride['office_lat'])
                    ? (float) $profileOverride['office_lat']
                    : (float) ($master['lat'] ?? $base['lat']),
                'lng' => isset($profileOverride['office_lng']) && is_numeric($profileOverride['office_lng'])
                    ? (float) $profileOverride['office_lng']
                    : (float) ($master['lng'] ?? $base['lng']),
            ],
        ];
    }

    /**
     * Curated editorial metadata, landmarks, and visual showcase assets per DESCAN village.
     *
     * @return array<string, array<string, mixed>>
     */
    private function getDescanEditorialCatalog(): array
    {
        return [
            'kamisi' => [
                'title' => 'Desa Kamisi',
                'title_line_1' => 'DESA',
                'title_line_2' => 'KAMISI',
                'kecamatan' => 'Kodeoha',
                'tagline_categories' => ['Pesisir', 'Kakao', 'Jelajah'],
                'hero_image' => '/images/desa/kamisi.jpg',
                'intro' => 'Temukan ketenangan pesisir Teluk Bone dan lereng hijau kebun kakao. Nikmati udara segar pantai serta keramahan masyarakat bahari di selatan Kolaka Utara.',
                'col_intro' => 'Permukiman pesisir yang asri di Kecamatan Kodeoha dengan panorama laut terbuka.',
                'col_place' => 'Pantai Teluk Bone, tambatan perahu nelayan teri, dan perbukitan kakao rakyat.',
                'fallback_penduduk' => 1576,
                'fallback_kk' => 394,
                'fallback_ikm' => 14,
                'fallback_luas' => '14,80 km²',
                'fallback_komoditas' => 'Ikan Teri, Kakao, Kelapa',
                'lat' => -3.411,
                'lng' => 121.003,
                'explore_heading' => 'PESONA BAHARI & ALAM KAMISI',
                'explore_desc' => 'Kami menghadirkan pengalaman autentik untuk menikmati indahnya pesisir Teluk Bone, wisata kebun kakao, dan kehidupan ramah masyarakat bahari Desa Kamisi.',
                'explore_bg' => '/images/desacan/galeri-pantai.jpg',
                'featured_places' => [
                    ['rank' => '4.9', 'title' => 'Senja di Pesisir Teluk Bone', 'subtitle' => 'Pantai & Panorama Laut', 'description' => 'Nikmati ketenangan ombak pesisir Teluk Bone dengan angin laut sejuk dan pemandangan matahari terbenam yang memukau.', 'image' => '/images/desacan/galeri-pantai.jpg', 'metric' => 'Pesisir Utama'],
                    ['rank' => '4.8', 'title' => 'Jelajah Kebun Kakao Rakyat', 'subtitle' => 'Wisata Kebun & Perbukitan', 'description' => 'Berjalan menyusuri hamparan kebun kakao seluas 190 Ha yang rindang dan mengenal proses panen biji kakao pilihan.', 'image' => '/images/jadesta/kebun_kakao_totallang.jpg', 'metric' => '190 Ha Asri'],
                    ['rank' => '4.7', 'title' => 'Dermaga Perahu Nelayan Teri', 'subtitle' => 'Aktivitas Bahari Pagi', 'description' => 'Saksikan langsung aktivitas tradisional nelayan teri saat perahu bersandar di dermaga pagi dengan hasil laut segar.', 'image' => '/images/desa/kamisi.jpg', 'metric' => 'Tradisi Bahari'],
                    ['rank' => '4.9', 'title' => 'Taman Pesisir & Pohon Kelapa', 'subtitle' => 'Santai Tepi Pantai', 'description' => 'Area bersantai di bawah deretan pohon kelapa yang meneduhkan sambil menikmati sajian kuliner khas pesisir.', 'image' => '/images/kecamatan/kodeoha.jpg', 'metric' => 'Spot Santai'],
                ],
                'previews' => [
                    ['title' => 'Video Pesona Kamisi', 'subtitle' => 'Tur visual pesisir', 'image' => '/images/desa/kamisi.jpg', 'action' => 'video', 'is_video' => true],
                    ['title' => 'Galeri Pantai & Kebun', 'subtitle' => 'Koleksi foto alam', 'image' => '/images/desacan/galeri/foto_pencanangan.png', 'action' => 'galeri', 'is_video' => false],
                ],
            ],
            'malamala' => [
                'title' => 'Kelurahan Mala-Mala',
                'title_line_1' => 'KELURAHAN',
                'title_line_2' => 'MALA-MALA',
                'kecamatan' => 'Kodeoha',
                'tagline_categories' => ['Pesisir', 'Niaga', 'Jelajah'],
                'hero_image' => '/images/desa/malamala.jpg',
                'intro' => 'Temukan harmoni pesisir Teluk Bone dan pusat kehidupan hangat Kecamatan Kodeoha. Rasakan kenyamanan wilayah pesisir dengan akses mudah dan pemandangan menawan.',
                'col_intro' => 'Jantung Kecamatan Kodeoha dengan garis pantai terbuka dan akses utama yang nyaman.',
                'col_place' => 'Koridor pantai Mala-Mala, sentra kuliner pesisir, serta perbukitan hijau.',
                'fallback_penduduk' => 1272,
                'fallback_kk' => 318,
                'fallback_ikm' => 2,
                'fallback_luas' => '12,40 km²',
                'fallback_komoditas' => 'Kakao, Kelapa, Hasil Laut',
                'lat' => -3.418,
                'lng' => 121.012,
                'explore_heading' => 'PESONA PESISIR & ALAM MALA-MALA',
                'explore_desc' => 'Kami menghadirkan pengalaman perjalanan menyenangkan untuk menikmati garis pantai Mala-Mala, kuliner pesisir lokal, serta keramahan masyarakat Kecamatan Kodeoha.',
                'explore_bg' => '/images/desa/malamala.jpg',
                'featured_places' => [
                    ['rank' => '4.9', 'title' => 'Panorama Pantai Mala-Mala', 'subtitle' => 'Pesisir Barat Kodeoha', 'description' => 'Rasakan hembusan angin laut yang tenang di sepanjang pantai berpasir bersih dengan panorama perbukitan di kejauhan.', 'image' => '/images/desa/malamala.jpg', 'metric' => 'Pantai Indah'],
                    ['rank' => '4.8', 'title' => 'Wisata Kebun Kakao & Kopra', 'subtitle' => 'Hijau Perkebunan Warga', 'description' => 'Temukan kesegaran udara pedalaman perkebunan kakao dan kelapa rakyat yang menjadi kebanggaan masyarakat sekitar.', 'image' => '/images/jadesta/kebun_kakao_totallang.jpg', 'metric' => 'Agrowisata'],
                    ['rank' => '4.8', 'title' => 'Koridor Kuliner Pesisir', 'subtitle' => 'Sajian Hasil Laut Segar', 'description' => 'Cicipi hidangan laut segar hasil tangkapan harian nelayan lokal dengan cita rasa khas Kolaka Utara.', 'image' => '/images/desacan/galeri-pantai.jpg', 'metric' => 'Kuliner Lokal'],
                    ['rank' => '4.9', 'title' => 'Alun-Alun Pusat Kecamatan', 'subtitle' => 'Ruang Komunitas Terbuka', 'description' => 'Titik temu warga yang asri dan nyaman dengan akses fasilitas umum lengkap bagi setiap pengunjung.', 'image' => '/images/kecamatan/kodeoha.jpg', 'metric' => 'Pusat Kegiatan'],
                ],
                'previews' => [
                    ['title' => 'Video Pesona Mala-Mala', 'subtitle' => 'Tur visual pesisir', 'image' => '/images/desa/malamala.jpg', 'action' => 'video', 'is_video' => true],
                    ['title' => 'Galeri Foto Mala-Mala', 'subtitle' => 'Momen & keindahan alam', 'image' => '/images/kecamatan/kodeoha.jpg', 'action' => 'galeri', 'is_video' => false],
                ],
            ],
            'lapolu' => [
                'title' => 'Desa Lapolu',
                'title_line_1' => 'DESA',
                'title_line_2' => 'LAPOLU',
                'kecamatan' => 'Tiwu',
                'tagline_categories' => ['Lembah', 'Cengkeh', 'Alam'],
                'hero_image' => '/images/desa/lapolu.jpg',
                'intro' => 'Selami kesejukan lembah hijau, aroma kebun cengkeh, dan aliran sungai jernih. Destinasi terbaik untuk menikmati ketenangan alam pedesaan Tiwu.',
                'col_intro' => 'Lembah hijau nan sejuk di kaki perbukitan Kecamatan Tiwu.',
                'col_place' => 'Perbukitan cengkeh, taman agrowisata nilam, dan aliran sungai alami.',
                'fallback_penduduk' => 1264,
                'fallback_kk' => 321,
                'fallback_ikm' => 75,
                'fallback_luas' => '18,20 km²',
                'fallback_komoditas' => 'Cengkeh, Nilam, Kakao',
                'lat' => -3.35,
                'lng' => 120.982,
                'explore_heading' => 'PESONA LEMBAH HIJAU LAPOLU',
                'explore_desc' => 'Desa Lapolu mengajak Anda menikmati perbukitan cengkeh yang sejuk, wisata edukasi minyak atsiri nilam, serta suara gemericik sungai pegunungan yang jernih.',
                'explore_bg' => '/images/desacan/sawah-terrace.jpg',
                'featured_places' => [
                    ['rank' => '4.9', 'title' => 'Lembah Cengkeh Perbukitan', 'subtitle' => 'Panorama Hijau Tiwu', 'description' => 'Hamparan pohon cengkeh harum di perbukitan asri dengan pemandangan lembah yang menenangkan jiwa.', 'image' => '/images/desa/lapolu.jpg', 'metric' => 'Bukit Hijau'],
                    ['rank' => '4.8', 'title' => 'Piknik Tepian Sawah & Lembah', 'subtitle' => 'Suasana Pedesaan Tenang', 'description' => 'Area terbuka alami dengan hamparan hijau dan hembusan angin pegunungan untuk melepas penat.', 'image' => '/images/desacan/sawah-terrace.jpg', 'metric' => 'Wisata Alam'],
                    ['rank' => '4.9', 'title' => 'Air Terjun & Aliran Sungai Tiwu', 'subtitle' => 'Kesegaran Mata Air Alami', 'description' => 'Nikmati jernihnya air pegunungan yang mengalir alami di tengah pepohonan rimbun Kecamatan Tiwu.', 'image' => '/images/desacan/galeri-airterjun.jpg', 'metric' => 'Mata Air Jernih'],
                    ['rank' => '4.8', 'title' => 'Edukasi Penyulingan Nilam', 'subtitle' => 'Kerajinan Atsiri Warga', 'description' => 'Lihat langsung proses pengolahan daun nilam menjadi minyak atsiri berkualitas khas perajin Desa Lapolu.', 'image' => '/images/jadesta/kebun_kakao_totallang.jpg', 'metric' => 'Kriya Lokal'],
                ],
                'previews' => [
                    ['title' => 'Video Alam Lapolu', 'subtitle' => 'Lembah cengkeh & nilam', 'image' => '/images/desa/lapolu.jpg', 'action' => 'video', 'is_video' => true],
                    ['title' => 'Galeri Foto Lapolu', 'subtitle' => 'Keindahan alam Tiwu', 'image' => '/images/kecamatan/tiwu.jpg', 'action' => 'galeri', 'is_video' => false],
                ],
            ],
            'tanggeawo' => [
                'title' => 'Desa Tanggeawo',
                'title_line_1' => 'DESA',
                'title_line_2' => 'TANGGEAWO',
                'kecamatan' => 'Tiwu',
                'tagline_categories' => ['Kebun', 'Hijau', 'Harmoni'],
                'hero_image' => '/images/desa/tanggeawo.jpg',
                'intro' => 'Nikmati hamparan hijau taman hortikultura dan pemandangan perbukitan subur yang memanjakan mata. Ruang damai untuk menyatu dengan alam pedesaan.',
                'col_intro' => 'Dataran subur Kecamatan Tiwu dengan lingkungan asri dan bebas polusi.',
                'col_place' => 'Kebun sayuran segar, terasering hijau, dan sentra kuliner olahan warga.',
                'fallback_penduduk' => 564,
                'fallback_kk' => 141,
                'fallback_ikm' => 46,
                'fallback_luas' => '11,60 km²',
                'fallback_komoditas' => 'Hortikultura, Kakao, Pangan',
                'lat' => -3.356,
                'lng' => 120.976,
                'explore_heading' => 'PESONA TAMAN HIJAU TANGGEAWO',
                'explore_desc' => 'Rasakan segarnya udara dataran subur Tanggeawo sambil berkeliling kebun buah dan sayuran segar serta mencicipi olahan rumahan kreatif masyarakat.',
                'explore_bg' => '/images/desacan/galeri-sawah.jpg',
                'featured_places' => [
                    ['rank' => '4.9', 'title' => 'Hamparan Hijau Hortikultura', 'subtitle' => 'Lumbung Sayur Segar', 'description' => 'Pemandangan terasering hijau penuh tanaman produktif yang dirawat sepenuh hati oleh petani lokal.', 'image' => '/images/desacan/galeri-sawah.jpg', 'metric' => 'Lanskap Subur'],
                    ['rank' => '4.8', 'title' => 'Kebun Kakao Rindang Asri', 'subtitle' => 'Jalur Teduh Pedesaan', 'description' => 'Nikmati jalan santai di antara pepohonan kakao yang teduh dengan udara pagi yang menyegarkan.', 'image' => '/images/desa/tanggeawo.jpg', 'metric' => 'Udara Segar'],
                    ['rank' => '4.8', 'title' => 'Kampung Kuliner Kreatif', 'subtitle' => 'Produk Olahan Warga', 'description' => 'Temukan aneka camilan tradisional dan hasil olahan kebun buatan tangan keluarga kreatif desa.', 'image' => '/images/jadesta/kebun_kakao_totallang.jpg', 'metric' => 'Cita Rasa Khas'],
                    ['rank' => '4.7', 'title' => 'Pendopo Tani & Bukit Tiwu', 'subtitle' => 'Spot Santai Komunitas', 'description' => 'Tempat berkumpul yang hangat di kaki bukit hijau untuk bercengkerama bersama masyarakat setempat.', 'image' => '/images/kecamatan/tiwu.jpg', 'metric' => 'Ramah Wisata'],
                ],
                'previews' => [
                    ['title' => 'Video Alam Tanggeawo', 'subtitle' => 'Lembah hijau hortikultura', 'image' => '/images/desa/tanggeawo.jpg', 'action' => 'video', 'is_video' => true],
                    ['title' => 'Galeri Tanggeawo', 'subtitle' => 'Potret desa asri', 'image' => '/images/desacan/galeri-sawah.jpg', 'action' => 'galeri', 'is_video' => false],
                ],
            ],
            'mattirobulu' => [
                'title' => 'Desa Mattiro Bulu',
                'title_line_1' => 'DESA',
                'title_line_2' => 'MATTIRO BULU',
                'kecamatan' => 'Tiwu',
                'tagline_categories' => ['Gunung', 'Bukit', 'Jelajah'],
                'hero_image' => '/images/desa/mattirobulu.jpg',
                'intro' => 'Memandang gugusan bukit hijau dan kabut pagi yang menyelimuti lembah Tiwu. Harmoni alam pegunungan yang menenangkan dan autentik.',
                'col_intro' => 'Dataran tinggi menawan dengan sudut pandang 360 derajat ke pegunungan.',
                'col_place' => 'Puncak pandang Mattiro Bulu, perkebunan rempah cengkeh, dan padang hijau.',
                'fallback_penduduk' => 856,
                'fallback_kk' => 324,
                'fallback_ikm' => 20,
                'fallback_luas' => '16,50 km²',
                'fallback_komoditas' => 'Cengkeh, Pala, Ternak',
                'lat' => -3.344,
                'lng' => 120.991,
                'explore_heading' => 'PESONA PUNCAK MATTIRO BULU',
                'explore_desc' => 'Nikmati keindahan pagi berkabut dari perbukitan Mattiro Bulu, menyusuri jalur kebun rempah, dan merasakan keramahan tradisi desa pegunungan.',
                'explore_bg' => '/images/desacan/galeri-airterjun.jpg',
                'featured_places' => [
                    ['rank' => '5.0', 'title' => 'Puncak Pandang Mattiro Bulu', 'subtitle' => 'Panorama Pegunungan 360°', 'description' => 'Spot terbaik menyambut matahari terbit di atas hamparan awan tipis dan lembah hijau Kecamatan Tiwu.', 'image' => '/images/desa/mattirobulu.jpg', 'metric' => 'Puncak Ikonik'],
                    ['rank' => '4.9', 'title' => 'Perbukitan Rempah Cengkeh', 'subtitle' => 'Aroma Alami Pegunungan', 'description' => 'Jalur perkebunan cengkeh dan pala di lereng bukit dengan udara pegunungan yang sejuk sepanjang hari.', 'image' => '/images/desacan/sawah-terrace.jpg', 'metric' => 'Kebun Rempah'],
                    ['rank' => '4.8', 'title' => 'Curug & Lembah Air Jernih', 'subtitle' => 'Aliran Mata Air Bukit', 'description' => 'Gemericik air pegunungan yang jernih di sela bebatuan alami dan pepohonan rindang.', 'image' => '/images/desacan/galeri-airterjun.jpg', 'metric' => 'Alam Lestari'],
                    ['rank' => '4.8', 'title' => 'Padang Hijau & Budaya Panen', 'subtitle' => 'Tradisi Warga Pegunungan', 'description' => 'Kehidupan agraris peternakan rakyat dan suasana kekeluargaan khas masyarakat lereng bukit.', 'image' => '/images/kecamatan/tiwu.jpg', 'metric' => 'Tradisi Asli'],
                ],
                'previews' => [
                    ['title' => 'Video Puncak Mattiro Bulu', 'subtitle' => 'Pesona bukit berkabut', 'image' => '/images/desa/mattirobulu.jpg', 'action' => 'video', 'is_video' => true],
                    ['title' => 'Galeri Pegunungan', 'subtitle' => 'Foto puncak & lembah', 'image' => '/images/desacan/galeri-airterjun.jpg', 'action' => 'galeri', 'is_video' => false],
                ],
            ],
            'koroha' => [
                'title' => 'Desa Koroha',
                'title_line_1' => 'DESA',
                'title_line_2' => 'KOROHA',
                'kecamatan' => 'Kodeoha',
                'tagline_categories' => ['Pesisir', 'Kakao', 'Santai'],
                'hero_image' => '/images/desa/koroha.jpg',
                'intro' => 'Perpaduan indah antara pesisir Teluk Bone yang tenang dan kebun kakao rakyat yang rindang. Destinasi desa yang ramah, asri, dan penuh cerita.',
                'col_intro' => 'Koridor pesisir dan perkebunan kakao subur di pesisir barat Kodeoha.',
                'col_place' => 'Pantai nelayan Koroha, lorong kebun kakao, dan pesisir matahari terbenam.',
                'fallback_penduduk' => 1340,
                'fallback_kk' => 335,
                'fallback_ikm' => 16,
                'fallback_luas' => '13,20 km²',
                'fallback_komoditas' => 'Kakao, Ikan Laut, Kelapa',
                'lat' => -3.405,
                'lng' => 121.001,
                'explore_heading' => 'PESONA PESISIR & KAKAO KOROHA',
                'explore_desc' => 'Rasakan ketenangan senja di Pantai Koroha, berjalan di bawah rindangnya kebun kakao rakyat, dan nikmati kehangatan suasana kampung pesisir Kodeoha.',
                'explore_bg' => '/images/desa/koroha.jpg',
                'featured_places' => [
                    ['rank' => '4.9', 'title' => 'Pantai Senja Teluk Bone', 'subtitle' => 'Pesisir Nelayan Koroha', 'description' => 'Panorama langit jingga senja di tepi pantai tenang dengan deretan perahu kayu nelayan lokal.', 'image' => '/images/desacan/galeri-pantai.jpg', 'metric' => 'Sunset Spot'],
                    ['rank' => '4.8', 'title' => 'Lorong Hijau Kebun Kakao', 'subtitle' => 'Agrowisata Rindang', 'description' => 'Kebun kakao rakyat terawat dengan suasana teduh dan segar di sisi timur wilayah desa.', 'image' => '/images/desa/koroha.jpg', 'metric' => 'Kebun Kakao'],
                    ['rank' => '4.8', 'title' => 'Kampung Olahan Kelapa & Laut', 'subtitle' => 'Cita Rasa Khas Warga', 'description' => 'Pusat kerajinan rumahan dan olahan pangan khas pesisir yang dibuat langsung oleh masyarakat desa.', 'image' => '/images/jadesta/kebun_kakao_totallang.jpg', 'metric' => 'Karya Warga'],
                    ['rank' => '4.9', 'title' => 'Beranda Pesisir Kodeoha', 'subtitle' => 'Jalur Santai Tepi Pantai', 'description' => 'Jalur pesisir yang nyaman untuk bersepeda sore dan menikmati pemandangan teluk yang damai.', 'image' => '/images/kecamatan/kodeoha.jpg', 'metric' => 'Jalur Pesisir'],
                ],
                'previews' => [
                    ['title' => 'Video Profil Koroha', 'subtitle' => 'Senja pesisir & kakao', 'image' => '/images/desa/koroha.jpg', 'action' => 'video', 'is_video' => true],
                    ['title' => 'Galeri Desa Koroha', 'subtitle' => 'Koleksi foto desa', 'image' => '/images/descan/galeri/foto_pencanangan.png', 'action' => 'galeri', 'is_video' => false],
                ],
            ],
        ];
    }

    /**
     * Get specific Desa Cantik Monografi data by slug.
     */
    public function getDescanMonografi(Request $request): JsonResponse
    {
        $slug = $request->query('slug', 'lapolu');
        $desa = \App\Models\DesaCantikMonografi::getDesa($slug);

        if (!$desa) {
            return response()->json([
                'success' => false,
                'message' => "Data Desa Cantik dengan slug {$slug} tidak ditemukan."
            ], 404);
        }

        return response()->json([
            'success' => true,
            'slug' => $slug,
            'data' => $desa,
        ]);
    }

    /**
     * Save / Update Desa Cantik Monografi data by slug.
     */
    public function saveDescanMonografi(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'slug' => 'required|string',
            'data' => 'required|array',
        ]);

        $slug = strtolower(trim($validated['slug']));
        $data = $validated['data'];

        $updated = \App\Models\DesaCantikMonografi::saveDesa($slug, $data);

        return response()->json([
            'success' => true,
            'message' => 'Data Monografi Desa Cantik berhasil disimpan ke database!',
            'slug' => $slug,
            'data' => $updated,
        ]);
    }

    /**
     * Default unified Microlearning module curriculum (Pretest MCQs, Videos, Materials).
     *
     * @return array<string, mixed>
     */
    public static function defaultDescanMicrolearningModule(): array
    {
        return [
            'pretest_title' => 'Evaluasi Pretest Kompetensi Agen Statistik Desa Cantik 2026',
            'passing_grade' => 70,
            'pretest_desc' => 'Kerjakan soal Pretest pilihan ganda terlebih dahulu untuk membuka akses ke Video Materi dan Materi Pembelajaran.',
            'pretest_questions' => [
                [
                    'id' => 'q1',
                    'question' => 'Apa tujuan utama penyelenggaraan program Desa Cinta Statistik (Desa Cantik) oleh BPS?',
                    'options' => [
                        'A' => 'Menggantikan seluruh perangkat desa dengan tenaga luar',
                        'B' => 'Meningkatkan kapasitas aparat/agen desa dalam tata kelola data statistik sektoral yang berkualitas',
                        'C' => 'Mengurangi jumlah pendataan penduduk di tingkat kecamatan',
                        'D' => 'Menghapus kewajiban pelaporan monografi desa',
                    ],
                    'correct' => 'B',
                    'explanation' => 'Program Desa Cantik bertujuan membina aparat dan agen desa agar mampu mengelola data statistik mikro secara mandiri sesuai standar Satu Data Indonesia.',
                ],
                [
                    'id' => 'q2',
                    'question' => 'Standar pengelolaan data nasional yang menjadi acuan integrasi data Desa Cantik & PODES adalah...',
                    'options' => [
                        'A' => 'Format Bebas Tanpa Metadata',
                        'B' => 'Satu Data Indonesia (SDI)',
                        'C' => 'Arsip Manual Kertas Lepas',
                        'D' => 'Sistem Acak Tanpa Validasi',
                    ],
                    'correct' => 'B',
                    'explanation' => 'Seluruh variabel statistik desa disusun dengan prinsip Satu Data Indonesia (standar data, metadata, interoperabilitas, dan kode referensi).',
                ],
                [
                    'id' => 'q3',
                    'question' => 'Langkah pertama yang wajib dilakukan operator desa sebelum menginput angka indikator ke template Excel PODES/Monografi adalah...',
                    'options' => [
                        'A' => 'Memeriksa kelengkapan, konsistensi, dan definisi operasional tiap kolom variabel',
                        'B' => 'Mengisi angka perkiraan tanpa verifikasi lapangan',
                        'C' => 'Menghapus kolom nama desa dan kecamatan',
                        'D' => 'Mengubah format file menjadi gambar JPEG',
                    ],
                    'correct' => 'A',
                    'explanation' => 'Pengecekan definisi operasional dan konsistensi antar-kolom mencegah kesalahan hitung saat sinkronisasi ke portal.',
                ],
                [
                    'id' => 'q4',
                    'question' => 'Manfaat utama penyajian Monografi dan Statistik Sektoral Desa yang akurat bagi pemerintah desa adalah...',
                    'options' => [
                        'A' => 'Sekadar formalitas dokumentasi tahunan',
                        'B' => 'Dasar perencanaan pembangunan desa dan penentuan sasaran program yang tepat guna',
                        'C' => 'Menambah beban administrasi tanpa fungsi evaluasi',
                        'D' => 'Membatasi akses informasi bagi masyarakat',
                    ],
                    'correct' => 'B',
                    'explanation' => 'Data statistik yang akurat menjadi landasan perencanaan berbasis bukti (evidence-based planning) di tingkat desa.',
                ],
            ],
            'videos' => [
                [
                    'title' => '1. Profil & Pengenalan Program Desa Cantik (DESCAN)',
                    'url' => 'https://www.youtube.com/embed/RXV4X0cOIA0?enablejsapi=1&rel=0',
                    'duration' => '',
                    'summary' => 'Memahami konsep dasar Desa Cinta Statistik, peran Agen Statistik Desa, serta integrasi data dengan BPS.',
                ],
                [
                    'title' => '2. Konsep Dasar Statistik Sektoral & Pengolahan Data Desa',
                    'url' => '/videos/Kolaka_Utara.mp4',
                    'duration' => '',
                    'summary' => 'Panduan praktis memahami metadata, verifikasi data kependudukan, dan penyusunan indikator mikro desa.',
                ],
            ],
            'materials' => [
                [
                    'title' => 'Pedoman Praktik Statistik Sektoral & Excel Desa Cantik 2026',
                    'category' => 'Buku Pedoman Utama',
                    'summary' => 'Panduan 30 lembar praktik input data kependudukan, rumus monografi, cleansing data, dan pivot tabel standar Satu Data Indonesia.',
                    'content' => "1. Pastikan nama desa/kelurahan dan kecamatan sesuai master kode wilayah BPS.\n2. Lakukan data cleansing untuk angka kosong, tanda strip (-), dan penjumlahan otomatis antar kolom.\n3. Simpan hasil akhir dalam format Excel (.xlsx) sesuai template resmi sebelum diunggah.",
                    'file_url' => '/descan/menu?menu=buku',
                ],
                [
                    'title' => 'Panduan Pengisian Lembar Kerja Evaluasi (LKE) & Monografi Desa',
                    'category' => 'Modul Evaluasi Desa',
                    'summary' => 'Acuan resmi penyusunan bukti dukung dokumen output desa Cantik dan sinkronisasi data PODES.',
                    'content' => "1. Siapkan SK Tim Agen Statistik Desa dan dokumentasi pencanangan.\n2. Susun Profil Desa, Monografi Desa, Tabel Statistik Sektoral, Publikasi Makro, dan Leaflet Infografis.\n3. Lakukan verifikasi berkala bersama Pembina BPS Kabupaten Kolaka Utara.",
                    'file_url' => '/descan/output',
                ],
            ],
        ];
    }

    /**
     * Load persisted DESCAN public content & learning data from SQL database (with JSON fallback).
     *
     * @return array<string, mixed>
     */
    public static function loadDescanPublicContent(): array
    {
        $path = database_path('data/descan_public_content.json');
        $decoded = file_exists($path) ? json_decode((string) file_get_contents($path), true) : null;

        $global = is_array($decoded['global'] ?? null) ? $decoded['global'] : [];
        $villages = is_array($decoded['villages'] ?? null) ? $decoded['villages'] : [];
        $learningProgress = is_array($decoded['learning_progress'] ?? null) ? $decoded['learning_progress'] : [];

        if (Schema::hasTable('descan_public_contents')) {
            foreach (DescanPublicContent::all() as $row) {
                if ($row->scope_type === 'global') {
                    $global[$row->section] = $row->payload;
                } else {
                    if (!isset($villages[$row->scope_key]) || !is_array($villages[$row->scope_key])) {
                        $villages[$row->scope_key] = [];
                    }
                    $villages[$row->scope_key][$row->section] = $row->payload;
                }
            }
        }

        if (Schema::hasTable('descan_village_profiles')) {
            foreach (DescanVillageProfile::all() as $profRow) {
                if (!isset($villages[$profRow->desa_key]) || !is_array($villages[$profRow->desa_key])) {
                    $villages[$profRow->desa_key] = [];
                }
                $existingProfile = is_array($villages[$profRow->desa_key]['profile'] ?? null)
                    ? $villages[$profRow->desa_key]['profile']
                    : [];
                $villages[$profRow->desa_key]['profile'] = array_merge($existingProfile, $profRow->toProfilePayload());
            }
        }

        if (Schema::hasTable('descan_mikrolearning_progress')) {
            foreach (DescanMikrolearningProgress::all() as $prog) {
                $learningProgress[$prog->desa_key] = $prog->toApiArray();
            }
        }

        $defaultModule = self::defaultDescanMicrolearningModule();
        $savedModule = is_array($global['mikrolearning_module'] ?? null) ? $global['mikrolearning_module'] : [];

        // Keep legacy overrides if an older payload already wrote mikrolearning/pretest/buku_pedoman
        if (empty($savedModule)) {
            if (!empty($global['pretest']) && is_array($global['pretest'])) {
                $savedModule['pretest_title'] = $global['pretest']['title'] ?? $defaultModule['pretest_title'];
                $savedModule['passing_grade'] = $global['pretest']['passing_grade'] ?? $defaultModule['passing_grade'];
                $savedModule['pretest_desc'] = $global['pretest']['desc'] ?? $defaultModule['pretest_desc'];
            }
            if (!empty($global['mikrolearning']) && is_array($global['mikrolearning'])) {
                $savedModule['videos'] = $global['mikrolearning'];
            }
            if (!empty($global['buku_pedoman']) && is_array($global['buku_pedoman'])) {
                $bp = $global['buku_pedoman'];
                $savedModule['materials'] = [[
                    'title' => (string) ($bp['title'] ?? $defaultModule['materials'][0]['title']),
                    'category' => 'Buku Pedoman Utama',
                    'summary' => (string) ($bp['desc'] ?? $defaultModule['materials'][0]['summary']),
                    'content' => $defaultModule['materials'][0]['content'],
                    'file_url' => (string) ($bp['url'] ?? '/descan/menu?menu=buku'),
                ]];
            }
        }

        $legacyTitle = trim((string) ($savedModule['pretest_title'] ?? $defaultModule['pretest_title'])) ?: $defaultModule['pretest_title'];
        $legacyPassing = (int) ($savedModule['passing_grade'] ?? $defaultModule['passing_grade']);
        $legacyDesc = trim((string) ($savedModule['pretest_desc'] ?? $defaultModule['pretest_desc'])) ?: $defaultModule['pretest_desc'];
        $legacyQuestions = (is_array($savedModule['pretest_questions'] ?? null) && !empty($savedModule['pretest_questions']))
            ? array_values($savedModule['pretest_questions'])
            : $defaultModule['pretest_questions'];

        $rawTests = is_array($savedModule['tests'] ?? null) && !empty($savedModule['tests'])
            ? array_values($savedModule['tests'])
            : [[
                'id' => 'test_1',
                'title' => $legacyTitle,
                'category' => 'Pretest',
                'passing_grade' => $legacyPassing,
                'desc' => $legacyDesc,
                'questions' => $legacyQuestions,
            ]];

        $firstTest = $rawTests[0];

        $resolvedVideos = (is_array($savedModule['videos'] ?? null) && !empty($savedModule['videos']))
            ? array_values($savedModule['videos'])
            : $defaultModule['videos'];

        $resolvedVideos = array_map(static function ($video) {
            if (!is_array($video)) {
                return $video;
            }
            $url = (string) ($video['url'] ?? '');
            if (preg_match('/(dQw4w9WgXcQ|tVzS4sM0uG4|2nF2Q3g8bNo)/', $url) === 1) {
                $video['url'] = '/videos/Kolaka_Utara.mp4';
            }

            return $video;
        }, $resolvedVideos);

        $mergedModule = [
            'pretest_title' => trim((string) ($firstTest['title'] ?? $legacyTitle)) ?: $defaultModule['pretest_title'],
            'passing_grade' => (int) ($firstTest['passing_grade'] ?? $legacyPassing),
            'pretest_desc' => trim((string) ($firstTest['desc'] ?? $legacyDesc)) ?: $defaultModule['pretest_desc'],
            'pretest_questions' => (is_array($firstTest['questions'] ?? null) && !empty($firstTest['questions']))
                ? array_values($firstTest['questions'])
                : $defaultModule['pretest_questions'],
            'tests' => $rawTests,
            'videos' => $resolvedVideos,
            'materials' => (is_array($savedModule['materials'] ?? null) && !empty($savedModule['materials']))
                ? array_values($savedModule['materials'])
                : $defaultModule['materials'],
        ];

        $global['mikrolearning_module'] = $mergedModule;
        $savedOutputGlobal = is_array($global['output_global'] ?? null) ? $global['output_global'] : [];
        $global['output_global'] = [
            'publikasi_items' => is_array($savedOutputGlobal['publikasi_items'] ?? null) ? array_values($savedOutputGlobal['publikasi_items']) : [],
            'tabel_items' => is_array($savedOutputGlobal['tabel_items'] ?? null) ? array_values($savedOutputGlobal['tabel_items']) : [],
            'infografis_items' => is_array($savedOutputGlobal['infografis_items'] ?? null) ? array_values($savedOutputGlobal['infografis_items']) : [],
            'dusun_tables' => is_array($savedOutputGlobal['dusun_tables'] ?? null) ? array_values($savedOutputGlobal['dusun_tables']) : [],
        ];
        $global['dusun_template'] = is_array($global['dusun_template'] ?? null) ? $global['dusun_template'] : null;

        return [
            'global' => $global,
            'villages' => $villages,
            'learning_progress' => $learningProgress,
        ];
    }

    /**
     * Upsert one section payload into descan_public_contents SQL table.
     *
     * @param array<string, mixed> $payload
     */
    private function upsertDescanContentRecord(
        string $scopeType,
        string $scopeKey,
        string $section,
        array $payload,
        ?int $userId
    ): void {
        DescanPublicContent::updateOrCreate(
            [
                'scope_type' => $scopeType,
                'scope_key' => $scopeKey,
                'section' => $section,
            ],
            [
                'payload' => $payload,
                'updated_by' => $userId,
            ]
        );

        if ($scopeType === 'village' && $section === 'profile' && Schema::hasTable('descan_village_profiles')) {
            DescanVillageProfile::upsertFromPayload($scopeKey, $payload, $userId);
        }
    }

    /**
     * Populate baseline DESCAN profiles and unified Mikrolearning curriculum into SQL database if missing.
     */
    public static function seedBaselineDescanPublicContents(?int $userId = null): int
    {
        if (!Schema::hasTable('descan_public_contents')) {
            return 0;
        }

        $seeded = 0;

        $globalRow = DescanPublicContent::firstOrCreate(
            [
                'scope_type' => 'global',
                'scope_key' => 'global',
                'section' => 'mikrolearning_module',
            ],
            [
                'payload' => self::defaultDescanMicrolearningModule(),
                'updated_by' => $userId,
            ]
        );
        if ($globalRow->wasRecentlyCreated) {
            $seeded++;
        }

        $controller = new self();
        $profilJson = $controller->getDescanProfil('all')->getData(true);
        $villages = is_array($profilJson['villages'] ?? null) ? $profilJson['villages'] : [];

        foreach ($villages as $key => $v) {
            if (!is_array($v)) {
                continue;
            }
            $stats = is_array($v['stats'] ?? null) ? $v['stats'] : [];
            $profilePayload = [
                'title' => (string) ($v['title'] ?? ''),
                'kecamatan' => (string) ($v['kecamatan'] ?? ''),
                'hero_image' => (string) ($v['hero_image'] ?? ''),
                'intro' => (string) ($v['intro'] ?? ''),
                'penduduk' => (int) ($stats['penduduk'] ?? 0),
                'kk' => (int) ($stats['kk'] ?? 0),
                'luas' => (string) ($stats['luas'] ?? ''),
                'dusun' => (int) ($stats['dusun'] ?? 3),
                'rt' => (int) ($stats['rt'] ?? 8),
                'komoditas' => (string) ($stats['komoditas'] ?? ''),
                'topografi' => (string) ($stats['topografi'] ?? ''),
                'ikm' => (int) ($stats['ikm'] ?? 0),
                'bumdes' => (int) ($stats['bumdes'] ?? 1),
                'usia_chart' => is_array($v['usia_chart'] ?? null) ? $v['usia_chart'] : [26, 48, 17, 9],
                'has_tourism' => (bool) ($v['has_tourism'] ?? true),
                'featured_places' => is_array($v['featured_places'] ?? null) ? array_slice($v['featured_places'], 0, 4) : [],
                'keunggulan' => is_array($v['keunggulan'] ?? null) ? array_slice($v['keunggulan'], 0, 4) : [],
                'video_title' => '',
                'video_url' => '',
            ];

            $row = DescanPublicContent::firstOrCreate(
                [
                    'scope_type' => 'village',
                    'scope_key' => (string) $key,
                    'section' => 'profile',
                ],
                [
                    'payload' => $profilePayload,
                    'updated_by' => $userId,
                ]
            );
            if ($row->wasRecentlyCreated) {
                $seeded++;
            }

            if (Schema::hasTable('descan_village_profiles')) {
                $existingProfile = DescanVillageProfile::where('desa_key', (string) $key)->first();
                if (!$existingProfile) {
                    DescanVillageProfile::upsertFromPayload((string) $key, $profilePayload, $userId);
                }
            }
        }

        if (Schema::hasTable('descan_galeri_items') && DescanGaleriItem::count() === 0) {
            self::seedBaselineDescanGalleryItems($userId);
        }

        return $seeded;
    }

    /**
     * Resolve canonical 6-village slug from a gallery desa display name when applicable.
     */
    private static function resolveDescanDesaKeyFromName(string $desaName): ?string
    {
        $normalized = strtolower(preg_replace('/^(desa|kelurahan|kel\.?)\s+/i', '', trim($desaName)));
        $slug = preg_replace('/[\s\-]+/', '', $normalized);
        $valid = array_keys(self::getDescanVillageRegistry());

        return in_array($slug, $valid, true) ? $slug : null;
    }

    /**
     * Format official display name for a DESCAN key.
     */
    private static function formatDescanVillageLabel(string $desaKey): string
    {
        $reg = self::getDescanVillageRegistry();
        if (isset($reg[$desaKey]['name'])) {
            return (string) $reg[$desaKey]['name'];
        }

        return match ($desaKey) {
            'kamisi' => 'Desa Kamisi',
            'koroha' => 'Desa Koroha',
            'malamala' => 'Kel. Mala-Mala',
            'lapolu' => 'Desa Lapolu',
            'tanggeawo' => 'Desa Tanggeawo',
            'mattirobulu' => 'Desa Mattiro Bulu',
            default => 'Desa ' . ucfirst($desaKey),
        };
    }

    /**
     * Seed baseline DESCAN gallery documentation items into SQL table if empty.
     */
    public static function seedBaselineDescanGalleryItems(?int $userId = null): int
    {
        if (!Schema::hasTable('descan_galeri_items')) {
            return 0;
        }

        $seeded = 0;
        foreach (self::getDescanGalleryDefaults() as $index => $item) {
            $row = DescanGaleriItem::firstOrCreate(
                ['uid' => (string) $item['id']],
                [
                    'cat' => (string) $item['cat'],
                    'desa' => (string) $item['desa'],
                    'desa_key' => self::resolveDescanDesaKeyFromName((string) $item['desa']),
                    'title' => (string) $item['title'],
                    'desc' => (string) $item['desc'],
                    'img' => (string) $item['img'],
                    'badge' => (string) $item['badge'],
                    'sort_order' => $index,
                    'updated_by' => $userId,
                ]
            );
            if ($row->wasRecentlyCreated) {
                $seeded++;
            }
        }

        return $seeded;
    }

    /**
     * Allowed categories for Desa Cantik (DESCAN) public gallery.
     *
     * @var array<string, string>
     */
    public const DESCAN_GALERI_CATEGORIES = [
        'pembinaan' => 'Pembinaan BPS',
        'potensi' => 'Potensi & Kakao',
        'bahari' => 'Pesona Bahari & Alam',
        'pelayanan' => 'Pelayanan Desa',
    ];

    /**
     * Default seeded photo items for the Desa Cantik (DESCAN) gallery modal.
     *
     * @return array<int, array<string, string>>
     */
    public static function getDescanGalleryDefaults(): array
    {
        return [
            [
                'id' => 'gal-1',
                'cat' => 'pembinaan',
                'desa' => 'Kec. Kodeoha',
                'title' => 'Pelatihan Literasi Statistik Aparatur',
                'desc' => 'Bimbingan teknis konsep, definisi, dan standarisasi kuesioner PODES bersama BPS Kolaka Utara.',
                'img' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=800&q=80',
                'badge' => 'Pembinaan BPS',
            ],
            [
                'id' => 'gal-2',
                'cat' => 'pembinaan',
                'desa' => 'Kec. Tiwu',
                'title' => 'Verifikasi & Rekonsiliasi Data Sektoral',
                'desc' => 'Penyelarasan indikator kemiskinan ekstrem dan bansos P3KE bersama tim verifikator desa.',
                'img' => 'https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=800&q=80',
                'badge' => 'SDI Kolut',
            ],
            [
                'id' => 'gal-3',
                'cat' => 'potensi',
                'desa' => 'Desa Tanggeawo',
                'title' => 'Sentra Perkebunan Kakao Unggulan',
                'desc' => 'Budidaya kakao rakyat sambung pucuk produktif dengan pembibitan varietas unggul Kolaka Utara.',
                'img' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=800&q=80',
                'badge' => 'Potensi Kakao',
            ],
            [
                'id' => 'gal-4',
                'cat' => 'potensi',
                'desa' => 'Desa Lapolu',
                'title' => 'Agroindustri Cengkeh & Penyulingan Nilam',
                'desc' => 'Hasil panen perkebunan cengkeh perbukitan serta pengolahan minyak atsiri nilam bernilai ekspor.',
                'img' => 'https://images.unsplash.com/photo-1607623814075-e51df1bdc82f?auto=format&fit=crop&w=800&q=80',
                'badge' => 'Cengkeh & Nilam',
            ],
            [
                'id' => 'gal-5',
                'cat' => 'bahari',
                'desa' => 'Desa Kamisi',
                'title' => 'Pesisir Bahari & Sentra Teri Tradisional',
                'desc' => 'Armada nelayan Teluk Bone dan penjemuran ikan teri asin tradisional pesisir Kodeoha.',
                'img' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
                'badge' => 'Pesona Bahari',
            ],
            [
                'id' => 'gal-6',
                'cat' => 'bahari',
                'desa' => 'Desa Mattiro Bulu',
                'title' => 'Bentang Alam Perbukitan & Sumber Air',
                'desc' => 'Panorama alam perbukitan asri yang menopang ketahanan pangan dan irigasi persawahan.',
                'img' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=800&q=80',
                'badge' => 'Panorama Alam',
            ],
            [
                'id' => 'gal-7',
                'cat' => 'pelayanan',
                'desa' => 'Kel. Mala-Mala',
                'title' => 'Pelayanan Adminduk Terpadu Desa',
                'desc' => 'Pusat layanan administrasi satu pintu dan pencatatan kependudukan digital presisi.',
                'img' => 'https://images.unsplash.com/photo-1497215728101-856f4ea42174?auto=format&fit=crop&w=800&q=80',
                'badge' => 'Layanan Desa',
            ],
            [
                'id' => 'gal-8',
                'cat' => 'pelayanan',
                'desa' => 'Desa Lametuna',
                'title' => 'Posyandu Terpadu & Penanganan Stunting',
                'desc' => 'Pemeriksaan rutin kesehatan ibu-anak dan pemantauan gizi balita terdata di dashboard desa.',
                'img' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=800&q=80',
                'badge' => 'Posyandu Presisi',
            ],
        ];
    }

    /**
     * Return public-facing DESCAN content (profile, galeri, mikrolearning_module, output) & village learning progress.
     */
    public function getDescanPublicContent(?string $desaKey = null): JsonResponse
    {
        $content = self::loadDescanPublicContent();
        $key = strtolower(preg_replace('/[\s\-]+/', '', (string) ($desaKey ?? 'kamisi')));
        $villageBucket = $content['villages'][$key] ?? [];
        $progressBucket = $content['learning_progress'][$key] ?? [];

        $authUser = Auth::user();
        $isMasterAdmin = $authUser instanceof User && $authUser->isAdminBps();
        $isOperator = $authUser instanceof User && $authUser->isOperatorDesa();
        $isAgent = $authUser instanceof User && $authUser->isAgentDesa();
        if ($isOperator || $isAgent) {
            $ownKey = $authUser->desaSlug() ?? $key;
            $progressBucket = $content['learning_progress'][$ownKey] ?? [];
        }
        if ($isAgent) {
            $ownKey = $authUser->desaSlug() ?? $key;
            $agentLkeRow = DescanPublicContent::where('scope_type', 'agent_lke')
                ->where('scope_key', $ownKey . ':' . $authUser->id)
                ->where('section', 'lke')
                ->first();
            if ($agentLkeRow && is_array($agentLkeRow->payload)) {
                $villageBucket['lke'] = $agentLkeRow->payload;
            } else {
                unset($villageBucket['lke']);
            }
        }

        $global = $content['global'];
        // Hide answer keys from uncompleted operator/public quiz payloads per test until submitted
        $hasCompletedPretest = !empty($progressBucket['pretest_completed_at']);
        $testResults = is_array($progressBucket['test_results'] ?? null) ? $progressBucket['test_results'] : [];
        $stripQuestionKeys = static function (array $q): array {
            unset($q['correct'], $q['explanation']);
            return $q;
        };

        if (!$isMasterAdmin) {
            if (!$hasCompletedPretest && isset($global['mikrolearning_module']['pretest_questions'])) {
                $global['mikrolearning_module']['pretest_questions'] = array_map(
                    $stripQuestionKeys,
                    $global['mikrolearning_module']['pretest_questions']
                );
            }
            if (isset($global['mikrolearning_module']['tests']) && is_array($global['mikrolearning_module']['tests'])) {
                foreach ($global['mikrolearning_module']['tests'] as $tIdx => $testEntry) {
                    $tId = (string) ($testEntry['id'] ?? ('test_' . ($tIdx + 1)));
                    $testCompleted = !empty($testResults[$tId]['completed_at']) || ($tIdx === 0 && $hasCompletedPretest);
                    if (!$testCompleted && isset($testEntry['questions']) && is_array($testEntry['questions'])) {
                        $global['mikrolearning_module']['tests'][$tIdx]['questions'] = array_map(
                            $stripQuestionKeys,
                            $testEntry['questions']
                        );
                    }
                }
            }
        }

        $response = [
            'success' => true,
            'desa_key' => $key,
            'global' => $global,
            'village' => $villageBucket,
            'villages_meta' => array_values(self::getDescanVillageRegistry()),
            'learning_progress' => $progressBucket,
            'all' => [
                'global' => $global,
                'villages' => $content['villages'],
            ],
        ];

        if ($isMasterAdmin) {
            $response['all_learning_progress'] = $content['learning_progress'];
            $response['agent_lke_records'] = $this->loadAgentLkeRecords();
        }

        return response()->json($response);
    }

    /**
     * Build per-agent LKE status & payload list across all villages for Master Admin BPS.
     *
     * @return array<int, array<string, mixed>>
     */
    private function loadAgentLkeRecords(): array
    {
        $agents = User::where('role', 'agen_desa')
            ->orderBy('desa')
            ->orderBy('id')
            ->get(['id', 'name', 'email', 'desa', 'kecamatan']);

        $lkeRows = DescanPublicContent::where('scope_type', 'agent_lke')
            ->where('section', 'lke')
            ->get()
            ->keyBy('scope_key');

        $records = [];
        foreach ($agents as $agent) {
            $desaSlug = $agent->desaSlug() ?? strtolower(preg_replace('/[\s\-]+/', '', (string) $agent->desa));
            $scopeKey = $desaSlug . ':' . $agent->id;
            $row = $lkeRows->get($scopeKey);
            $payload = ($row && is_array($row->payload)) ? $row->payload : null;
            $links = is_array($payload['evidenceLinks'] ?? null) ? $payload['evidenceLinks'] : [];
            $uploadedCount = count(array_filter($links, static fn ($v): bool => trim((string) $v) !== ''));
            if (trim((string) ($payload['b5_22d_url'] ?? '')) !== '') {
                $uploadedCount++;
            }

            $records[] = [
                'agent_id' => $agent->id,
                'agent_name' => $agent->name,
                'agent_email' => $agent->email,
                'desa_key' => $desaSlug,
                'desa' => $agent->desa ?: strtoupper($desaSlug),
                'kecamatan' => $agent->kecamatan ?: '-',
                'has_saved' => $payload !== null,
                'status' => (string) ($payload['status'] ?? 'belum'),
                'nominasi' => isset($payload['b2_1a']) ? ((int) $payload['b2_1a'] === 1 ? 'Ya' : 'Tidak') : '-',
                'uploaded_count' => $uploadedCount,
                'saved_at' => $payload['saved_at'] ?? ($row?->updated_at?->toIso8601String()),
                'lke' => $payload,
            ];
        }

        return $records;
    }

    /**
     * Retrieve persisted DESCAN gallery items from SQL table (or JSON/built-in defaults fallback).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getDescanGalleryItems(): array
    {
        if (Schema::hasTable('descan_galeri_items')) {
            $sqlItems = DescanGaleriItem::orderBy('sort_order')
                ->orderByDesc('id')
                ->get();

            if ($sqlItems->isNotEmpty()) {
                return $sqlItems->map(static fn (DescanGaleriItem $row): array => $row->toApiArray())->all();
            }
        }

        $galeriFile = database_path('data/descan_galeri.json');
        if (file_exists($galeriFile)) {
            $decoded = json_decode((string) file_get_contents($galeriFile), true);
            if (is_array($decoded)) {
                $normalized = [];
                foreach ($decoded as $index => $item) {
                    if (!is_array($item)) {
                        continue;
                    }
                    $cat = (string) ($item['cat'] ?? 'pembinaan');
                    if (!array_key_exists($cat, self::DESCAN_GALERI_CATEGORIES)) {
                        $cat = 'pembinaan';
                    }
                    $id = trim((string) ($item['id'] ?? ''));
                    if ($id === '') {
                        $id = 'gal-' . ($index + 1);
                    }
                    $normalized[] = [
                        'id' => $id,
                        'cat' => $cat,
                        'desa' => trim((string) ($item['desa'] ?? 'Kolaka Utara')),
                        'title' => trim((string) ($item['title'] ?? 'Dokumentasi Desa Cantik')),
                        'desc' => trim((string) ($item['desc'] ?? '')),
                        'img' => trim((string) ($item['img'] ?? '/images/desa-cantik-hero.jpg')),
                        'badge' => trim((string) ($item['badge'] ?? '')) ?: (self::DESCAN_GALERI_CATEGORIES[$cat] ?? 'Dokumentasi BPS'),
                        'updated_at' => $item['updated_at'] ?? null,
                    ];
                }

                return $normalized;
            }
        }

        return self::getDescanGalleryDefaults();
    }

    /**
     * Collect existing image paths under public/images for quick gallery picking.
     *
     * @return array<int, string>
     */
    public static function getDescanGalleryPickerImages(): array
    {
        $folders = [
            'images/descan/galeri',
            'images/descan/artikel',
            'images/descan',
            'images/desa',
            'images/kecamatan',
            'images/jadesta',
        ];
        $paths = [];
        foreach ($folders as $folder) {
            $dir = public_path($folder);
            if (!is_dir($dir)) {
                continue;
            }
            foreach (scandir($dir) ?: [] as $file) {
                if (preg_match('/\.(jpg|jpeg|png|webp)$/i', $file)) {
                    $paths[] = '/' . $folder . '/' . $file;
                }
            }
        }

        return array_values(array_unique($paths));
    }

    /**
     * Public API returning DESCAN gallery items for /descan and /descan/menu.
     */
    public function getDescanGaleriApi(): JsonResponse
    {
        $items = self::getDescanGalleryItems();

        return response()->json([
            'success' => true,
            'total' => count($items),
            'categories' => self::DESCAN_GALERI_CATEGORIES,
            'items' => $items,
        ]);
    }

    /**
     * Save admin edits for DESCAN public page sections.
     */
    public function saveDescanPublicContent(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User)) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login sebagai Admin terlebih dahulu.',
            ], 401);
        }

        $validated = $request->validate([
            'desa_key' => ['nullable', 'string', 'max:40'],
            'agent_id' => ['nullable', 'integer'],
            'section' => ['required', 'string', Rule::in(['profile', 'galeri', 'mikrolearning', 'pretest', 'buku_pedoman', 'mikrolearning_module', 'output', 'output_global', 'lke', 'lke_schema'])],
            'payload' => ['required', 'array'],
        ]);

        $section = $validated['section'];
        $desaKey = strtolower(preg_replace('/[\s\-]+/', '', (string) ($validated['desa_key'] ?? 'kamisi')));
        if ($desaKey === '') {
            $desaKey = 'kamisi';
        }

        if (in_array($section, ['mikrolearning', 'pretest', 'buku_pedoman', 'mikrolearning_module', 'output_global', 'lke_schema'], true) && !$authUser->isAdminBps()) {
            return response()->json([
                'success' => false,
                'message' => 'Pengaturan ini hanya dapat dilihat dan diubah oleh Master Admin BPS.',
            ], 403);
        }

        if ($authUser->isAgentDesa()) {
            if ($section !== 'lke') {
                return response()->json([
                    'success' => false,
                    'message' => 'Agent Desa hanya dapat mengisi dan menyimpan LKE Desa Cantik.',
                ], 403);
            }
            $ownSlug = $authUser->desaSlug() ?? 'kamisi';
            if ($desaKey !== $ownSlug) {
                return response()->json([
                    'success' => false,
                    'message' => 'Agent Desa hanya dapat mengubah LKE wilayah desanya sendiri.',
                ], 403);
            }
        }

        if ($authUser->isOperatorDesa()) {
            $ownSlug = $authUser->desaSlug() ?? 'kamisi';
            if ($desaKey !== $ownSlug) {
                return response()->json([
                    'success' => false,
                    'message' => 'Operator Desa hanya dapat mengubah konten wilayah desanya sendiri.',
                ], 403);
            }
        }

        if ($section === 'mikrolearning_module') {
            $oldMikroPayload = DescanPublicContent::where('scope_type', 'global')
                ->where('scope_key', 'global')
                ->where('section', 'mikrolearning_module')
                ->value('payload');
            $normalizedModule = $this->normalizeMicrolearningModulePayload($validated['payload']);
            $this->upsertDescanContentRecord('global', 'global', 'mikrolearning_module', $normalizedModule, $authUser->id);
            $this->upsertDescanContentRecord('global', 'global', 'mikrolearning', $normalizedModule['videos'], $authUser->id);
            $this->upsertDescanContentRecord('global', 'global', 'pretest', [
                'title' => $normalizedModule['pretest_title'],
                'passing_grade' => $normalizedModule['passing_grade'],
                'desc' => $normalizedModule['pretest_desc'],
            ], $authUser->id);

            $firstMaterial = $normalizedModule['materials'][0] ?? null;
            if ($firstMaterial) {
                $this->upsertDescanContentRecord('global', 'global', 'buku_pedoman', [
                    'title' => $firstMaterial['title'],
                    'url' => $firstMaterial['file_url'],
                    'desc' => $firstMaterial['summary'],
                ], $authUser->id);
            }
            $this->cleanupReplacedDescanMedia(is_array($oldMikroPayload) ? $oldMikroPayload : null, $normalizedModule);
        } elseif (in_array($section, ['mikrolearning', 'pretest', 'buku_pedoman', 'lke_schema'], true)) {
            $oldGlobalPayload = DescanPublicContent::where('scope_type', 'global')
                ->where('scope_key', 'global')
                ->where('section', $section)
                ->value('payload');
            $this->upsertDescanContentRecord('global', 'global', $section, $validated['payload'], $authUser->id);
            $this->cleanupReplacedDescanMedia(is_array($oldGlobalPayload) ? $oldGlobalPayload : null, $validated['payload']);
        } elseif ($section === 'output_global') {
            if ($err = $this->validateInfografisItemsExclusivity($validated['payload'])) {
                return response()->json(['success' => false, 'message' => $err], 422);
            }
            $normalizedOutput = $this->normalizeDescanOutputPayload($validated['payload'], $authUser, []);
            $this->upsertDescanContentRecord('global', 'global', 'output_global', $normalizedOutput, $authUser->id);
        } else {
            $payloadToSave = $validated['payload'];
            if ($section === 'output') {
                if ($err = $this->validateInfografisItemsExclusivity($payloadToSave)) {
                    return response()->json(['success' => false, 'message' => $err], 422);
                }
                $existingOutputRecord = DescanPublicContent::where('scope_type', 'village')
                    ->where('scope_key', $desaKey)
                    ->where('section', 'output')
                    ->first();
                $existingOutputPayload = is_array($existingOutputRecord?->payload) ? $existingOutputRecord->payload : [];
                $payloadToSave = $this->normalizeDescanOutputPayload($payloadToSave, $authUser, $existingOutputPayload);
            }
            if ($section === 'profile') {
                $existingRecord = DescanPublicContent::where('scope_type', 'village')
                    ->where('scope_key', $desaKey)
                    ->where('section', 'profile')
                    ->first();
                $existingPayload = is_array($existingRecord?->payload) ? $existingRecord->payload : [];
                $payloadToSave = array_merge($existingPayload, $payloadToSave);
            }
            if ($section === 'profile' && array_key_exists('keunggulan', $validated['payload'])) {
                $rawKeunggulan = is_array($payloadToSave['keunggulan']) ? array_values($payloadToSave['keunggulan']) : [];
                $normalizedKeunggulan = [];
                foreach ($rawKeunggulan as $kIdx => $kItem) {
                    if (!is_array($kItem)) {
                        continue;
                    }
                    $kTag = trim((string) ($kItem['tag'] ?? ''));
                    $kTitle = trim((string) ($kItem['title'] ?? ''));
                    $kDesc = trim((string) ($kItem['desc'] ?? ''));
                    if ($kTag === '' && $kTitle === '' && $kDesc === '') {
                        continue;
                    }
                    $defaultIcons = ['bi-tree-fill', 'bi-laptop', 'bi-people-fill', 'bi-award-fill'];
                    $normalizedKeunggulan[] = [
                        'icon' => trim((string) ($kItem['icon'] ?? '')) ?: ($defaultIcons[$kIdx] ?? 'bi-stars'),
                        'tag' => $kTag,
                        'title' => $kTitle,
                        'desc' => $kDesc,
                    ];
                }
                if (count($normalizedKeunggulan) < 2) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Minimal harus memiliki 2 keunggulan utama desa.',
                    ], 422);
                }
                if (count($normalizedKeunggulan) > 4) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Maksimal hanya dapat menambahkan 4 keunggulan utama desa.',
                    ], 422);
                }
                $payloadToSave['keunggulan'] = $normalizedKeunggulan;
            }
            if ($section === 'lke') {
                $targetAgentId = $authUser->isAgentDesa()
                    ? $authUser->id
                    : (!empty($validated['agent_id']) ? (int) $validated['agent_id'] : null);
                if ($targetAgentId !== null) {
                    $agentUser = User::find($targetAgentId);
                    $payloadToSave['agent_id'] = $targetAgentId;
                    $payloadToSave['agent_name'] = $agentUser?->name ?? $authUser->name;
                    $payloadToSave['agent_email'] = $agentUser?->email ?? $authUser->email;
                    $this->upsertDescanContentRecord('agent_lke', $desaKey . ':' . $targetAgentId, 'lke', $payloadToSave, $authUser->id);
                } else {
                    $this->upsertDescanContentRecord('village', $desaKey, $section, $payloadToSave, $authUser->id);
                }
            } else {
                $oldVillagePayload = $existingOutputPayload ?? $existingPayload ?? null;
                $this->upsertDescanContentRecord('village', $desaKey, $section, $payloadToSave, $authUser->id);
                if (in_array($section, ['output', 'profile'], true)) {
                    $this->cleanupReplacedDescanMedia(is_array($oldVillagePayload) ? $oldVillagePayload : null, $payloadToSave);
                }
            }
        }

        $content = self::loadDescanPublicContent();
        $villageResponse = $content['villages'][$desaKey] ?? [];
        if ($section === 'lke' && $authUser->isAgentDesa()) {
            $villageResponse['lke'] = $payloadToSave;
        }

        return response()->json([
            'success' => true,
            'message' => 'Perubahan berhasil disimpan ke database dan langsung tersinkron ke halaman publik!',
            'section' => $section,
            'desa_key' => $desaKey,
            'global' => $content['global'],
            'village' => $villageResponse,
        ]);
    }

    /**
     * Automatically delete orphaned descan_media & descan_guidebooks rows when old /descan/media/{id} links are replaced.
     *
     * @param  array<string, mixed>|null  $oldPayload
     * @param  array<string, mixed>  $newPayload
     */
    private function cleanupReplacedDescanMedia(?array $oldPayload, array $newPayload): void
    {
        if (empty($oldPayload) || !Schema::hasTable('descan_media')) {
            return;
        }

        $extractIds = static function (array $payload): array {
            $json = json_encode($payload, JSON_UNESCAPED_SLASHES) ?: '';
            preg_match_all('/\/descan\/media\/(\d+)/', $json, $matches);
            return array_values(array_unique(array_map('intval', $matches[1] ?? [])));
        };

        $oldIds = $extractIds($oldPayload);
        if (empty($oldIds)) {
            return;
        }
        $newIds = $extractIds($newPayload);
        $removedIds = array_values(array_diff($oldIds, $newIds));
        if (empty($removedIds)) {
            return;
        }

        // Verify none of the removed IDs are still referenced by any other saved section or gallery item
        $allContentJson = DescanPublicContent::pluck('payload')
            ->map(static fn ($p): string => json_encode($p, JSON_UNESCAPED_SLASHES) ?: '')
            ->implode("\n");
        $allGaleriImg = Schema::hasTable('descan_galeri_items')
            ? DescanGaleriItem::pluck('img')->implode("\n")
            : '';

        foreach ($removedIds as $mediaId) {
            $needle = '/descan/media/' . $mediaId;
            if (str_contains($allContentJson, $needle) || str_contains($allGaleriImg, $needle)) {
                continue;
            }
            DescanMedia::where('id', $mediaId)->delete();
            if (Schema::hasTable('descan_guidebooks')) {
                DescanGuidebook::where('file_path', $needle)->delete();
            }
        }
    }

    /**
     * Ensure each Infografis item uses either an image or a PDF/HD file, never both.
     *
     * @param array<string, mixed> $payload
     */
    private function validateInfografisItemsExclusivity(array $payload): ?string
    {
        if (!array_key_exists('infografis_items', $payload) || !is_array($payload['infografis_items'])) {
            return null;
        }

        foreach ($payload['infografis_items'] as $item) {
            if (!is_array($item)) {
                continue;
            }
            $title = trim((string) ($item['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $hasImg = trim((string) ($item['image_url'] ?? '')) !== '';
            $hasFile = trim((string) ($item['file_url'] ?? '')) !== '';

            if (!$hasImg && !$hasFile) {
                return "Infografis \"{$title}\" wajib mengunggah salah satu: Gambar (PNG/JPG) atau File PDF.";
            }
            if ($hasImg && $hasFile) {
                return "Infografis \"{$title}\" hanya boleh mengunggah salah satu saja (Gambar atau File PDF), tidak bisa keduanya.";
            }
        }

        return null;
    }

    /**
     * Normalize Produk (Publikasi, Tabel, Infografis) payload and stamp author role/label per item.
     *
     * @param array<string, mixed> $payload
     * @param array<string, mixed> $existingPayload
     * @return array<string, mixed>
     */
    private function normalizeDescanOutputPayload(array $payload, User $authUser, array $existingPayload): array
    {
        $isBps = $authUser->isAdminBps();
        $defaultRole = $isBps ? 'admin_bps' : 'operator_desa';
        $defaultAuthor = $isBps
            ? 'Master Admin BPS'
            : ('Admin ' . ($authUser->desa ? ('Desa ' . ucwords(strtolower($authUser->desa))) : 'Desa'));

        $normalizeBucket = static function (array $items, array $existingItems) use ($isBps, $defaultRole, $defaultAuthor): array {
            $bpsProtected = [];
            if (!$isBps) {
                foreach ($existingItems as $ex) {
                    if (is_array($ex) && ($ex['uploaded_by_role'] ?? '') === 'admin_bps') {
                        $bpsProtected[] = $ex;
                    }
                }
            }
            $result = [];
            foreach ($items as $idx => $item) {
                if (!is_array($item)) {
                    continue;
                }
                $title = trim((string) ($item['title'] ?? ''));
                if ($title === '') {
                    continue;
                }
                $role = trim((string) ($item['uploaded_by_role'] ?? ''));
                $author = trim((string) ($item['author_label'] ?? ''));
                if (!$isBps && $role === 'admin_bps') {
                    // Village operators cannot spoof or overwrite BPS items inside their payload
                    continue;
                }
                $entry = $item;
                $entry['id'] = trim((string) ($item['id'] ?? '')) ?: ('item_' . time() . '_' . $idx);
                $entry['title'] = $title;
                $entry['uploaded_by_role'] = $role !== '' ? $role : $defaultRole;
                $entry['author_label'] = $author !== '' ? $author : $defaultAuthor;
                $result[] = $entry;
            }
            if (!$isBps && !empty($bpsProtected)) {
                $existingIds = array_map(static fn ($x) => $x['id'] ?? '', $result);
                foreach ($bpsProtected as $bp) {
                    if (!in_array($bp['id'] ?? '', $existingIds, true)) {
                        $result[] = $bp;
                    }
                }
            }

            return array_values($result);
        };

        $merged = array_merge($existingPayload, $payload);
        foreach (['publikasi_items', 'tabel_items', 'infografis_items'] as $bucket) {
            if (array_key_exists($bucket, $payload) && is_array($payload[$bucket])) {
                $existingBucket = is_array($existingPayload[$bucket] ?? null) ? $existingPayload[$bucket] : [];
                $merged[$bucket] = $normalizeBucket($payload[$bucket], $existingBucket);
            } else {
                $merged[$bucket] = is_array($merged[$bucket] ?? null) ? array_values($merged[$bucket]) : [];
            }
        }

        if (array_key_exists('dusun_tables', $payload) && is_array($payload['dusun_tables'])) {
            $existingTables = is_array($existingPayload['dusun_tables'] ?? null) ? $existingPayload['dusun_tables'] : [];
            $bpsProtectedTables = [];
            if (!$isBps) {
                foreach ($existingTables as $exTbl) {
                    if (is_array($exTbl) && ($exTbl['uploaded_by_role'] ?? '') === 'admin_bps') {
                        $bpsProtectedTables[] = $exTbl;
                    }
                }
            }

            $normalizedTables = [];
            foreach ($payload['dusun_tables'] as $tIdx => $tbl) {
                if (!is_array($tbl)) {
                    continue;
                }
                $title = trim((string) ($tbl['title'] ?? ''));
                if ($title === '') {
                    continue;
                }
                $role = trim((string) ($tbl['uploaded_by_role'] ?? ''));
                $author = trim((string) ($tbl['author_label'] ?? ''));
                if (!$isBps && $role === 'admin_bps') {
                    continue;
                }

                $dusunCols = array_values(array_filter(array_map(
                    static fn ($col) => trim((string) $col),
                    is_array($tbl['dusun_columns'] ?? null) ? $tbl['dusun_columns'] : []
                ), static fn ($col) => $col !== ''));
                if (empty($dusunCols)) {
                    $dusunCols = ['Dusun 1', 'Dusun 2', 'Dusun 3'];
                }

                $colCount = count($dusunCols);
                $rows = [];
                foreach ((is_array($tbl['rows'] ?? null) ? $tbl['rows'] : []) as $row) {
                    if (!is_array($row)) {
                        continue;
                    }
                    $label = trim((string) ($row['label'] ?? ''));
                    if ($label === '') {
                        continue;
                    }
                    $rawVals = is_array($row['values'] ?? null) ? $row['values'] : [];
                    $vals = [];
                    for ($c = 0; $c < $colCount; $c++) {
                        $v = $rawVals[$c] ?? 0;
                        $vals[] = is_numeric($v) ? (str_contains((string) $v, '.') ? (float) $v : (int) $v) : 0;
                    }
                    $rows[] = [
                        'label' => $label,
                        'values' => $vals,
                    ];
                }

                $normalizedTables[] = [
                    'id' => trim((string) ($tbl['id'] ?? '')) ?: ('dusun_tbl_' . time() . '_' . $tIdx),
                    'short_title' => trim((string) ($tbl['short_title'] ?? '')) ?: $title,
                    'title' => $title,
                    'year' => trim((string) ($tbl['year'] ?? '')) ?: '2026',
                    'row_header' => trim((string) ($tbl['row_header'] ?? '')) ?: 'Kategori',
                    'dusun_columns' => $dusunCols,
                    'rows' => $rows,
                    'uploaded_by_role' => $role !== '' ? $role : $defaultRole,
                    'author_label' => $author !== '' ? $author : $defaultAuthor,
                ];
            }

            if (!$isBps && !empty($bpsProtectedTables)) {
                $existingIds = array_map(static fn ($x) => $x['id'] ?? '', $normalizedTables);
                foreach ($bpsProtectedTables as $bp) {
                    if (!in_array($bp['id'] ?? '', $existingIds, true)) {
                        $normalizedTables[] = $bp;
                    }
                }
            }

            $merged['dusun_tables'] = array_values($normalizedTables);
        } else {
            $merged['dusun_tables'] = is_array($merged['dusun_tables'] ?? null) ? array_values($merged['dusun_tables']) : [];
        }

        return $merged;
    }

    /**
     * Normalize a list of multiple-choice questions (A, B, C, D).
     *
     * @param  array<int, mixed>  $rawQuestions
     * @return array<int, array<string, mixed>>
     */
    private function normalizeQuestionList(array $rawQuestions): array
    {
        $questions = [];
        foreach ($rawQuestions as $idx => $q) {
            if (!is_array($q)) {
                continue;
            }
            $text = trim((string) ($q['question'] ?? ''));
            if ($text === '') {
                continue;
            }
            $opts = is_array($q['options'] ?? null) ? $q['options'] : [];
            $correct = strtoupper(trim((string) ($q['correct'] ?? 'A')));
            if (!in_array($correct, ['A', 'B', 'C', 'D'], true)) {
                $correct = 'A';
            }
            $questions[] = [
                'id' => trim((string) ($q['id'] ?? '')) ?: ('q' . ($idx + 1)),
                'question' => $text,
                'options' => [
                    'A' => trim((string) ($opts['A'] ?? '')),
                    'B' => trim((string) ($opts['B'] ?? '')),
                    'C' => trim((string) ($opts['C'] ?? '')),
                    'D' => trim((string) ($opts['D'] ?? '')),
                ],
                'correct' => $correct,
                'explanation' => trim((string) ($q['explanation'] ?? '')),
            ];
        }

        return $questions;
    }

    /**
     * Sanitize and normalize unified Mikrolearning module payload from Master Admin BPS (supports multiple tests).
     *
     * @param array<string, mixed> $payload
     * @return array<string, mixed>
     */
    private function normalizeMicrolearningModulePayload(array $payload): array
    {
        $tests = [];
        $rawTests = is_array($payload['tests'] ?? null) ? $payload['tests'] : [];

        if (!empty($rawTests)) {
            foreach (array_values($rawTests) as $tIdx => $t) {
                if (!is_array($t)) {
                    continue;
                }
                $tQuestions = $this->normalizeQuestionList(is_array($t['questions'] ?? null) ? $t['questions'] : []);
                $tTitle = trim((string) ($t['title'] ?? ''));
                if ($tTitle === '' && empty($tQuestions)) {
                    continue;
                }
                $tId = trim((string) ($t['id'] ?? '')) ?: ('test_' . ($tIdx + 1));
                $tCategory = trim((string) ($t['category'] ?? ($tIdx === 0 ? 'Pretest' : 'Post-test / Evaluasi'))) ?: 'Evaluasi';
                $tests[] = [
                    'id' => $tId,
                    'title' => $tTitle !== '' ? $tTitle : ('Test #' . ($tIdx + 1)),
                    'category' => $tCategory,
                    'passing_grade' => max(0, min(100, (int) ($t['passing_grade'] ?? 70))),
                    'desc' => trim((string) ($t['desc'] ?? '')),
                    'questions' => $tQuestions,
                ];
            }
        }

        if (empty($tests)) {
            $legacyQuestions = $this->normalizeQuestionList(is_array($payload['pretest_questions'] ?? null) ? $payload['pretest_questions'] : []);
            $tests[] = [
                'id' => 'test_1',
                'title' => trim((string) ($payload['pretest_title'] ?? '')) ?: 'Pretest Kompetensi Agen Statistik Desa Cantik',
                'category' => 'Pretest',
                'passing_grade' => max(0, min(100, (int) ($payload['passing_grade'] ?? 70))),
                'desc' => trim((string) ($payload['pretest_desc'] ?? '')),
                'questions' => $legacyQuestions,
            ];
        }

        $firstTest = $tests[0];

        $videos = [];
        foreach (($payload['videos'] ?? []) as $v) {
            if (!is_array($v)) {
                continue;
            }
            $title = trim((string) ($v['title'] ?? ''));
            $url = trim((string) ($v['url'] ?? ''));
            if ($title === '' && $url === '') {
                continue;
            }
            $videos[] = [
                'title' => $title !== '' ? $title : 'Video Materi',
                'url' => $url,
                'duration' => trim((string) ($v['duration'] ?? '')),
                'summary' => trim((string) ($v['summary'] ?? '')),
            ];
        }

        $materials = [];
        foreach (($payload['materials'] ?? []) as $m) {
            if (!is_array($m)) {
                continue;
            }
            $title = trim((string) ($m['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $materials[] = [
                'title' => $title,
                'category' => trim((string) ($m['category'] ?? 'Materi Pembelajaran')) ?: 'Materi Pembelajaran',
                'summary' => trim((string) ($m['summary'] ?? '')),
                'content' => trim((string) ($m['content'] ?? '')),
                'file_url' => trim((string) ($m['file_url'] ?? '')),
            ];
        }

        return [
            'pretest_title' => $firstTest['title'],
            'passing_grade' => $firstTest['passing_grade'],
            'pretest_desc' => $firstTest['desc'],
            'pretest_questions' => $firstTest['questions'],
            'tests' => $tests,
            'videos' => $videos,
            'materials' => $materials,
        ];
    }

    /**
     * Record village operator progress through Mikrolearning: 1) Pretest -> 2) Video -> 3) Materi.
     */
    public function submitDescanLearningProgress(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User)) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $validated = $request->validate([
            'action' => ['required', 'string', Rule::in(['pretest', 'test_submit', 'video_watched', 'materi_completed'])],
            'desa_key' => ['nullable', 'string', 'max:40'],
            'test_id' => ['nullable', 'string', 'max:60'],
            'answers' => ['nullable', 'array'],
            'item_index' => ['nullable', 'integer', 'min:0'],
        ]);

        $desaKey = strtolower(preg_replace('/[\s\-]+/', '', (string) ($validated['desa_key'] ?? 'kamisi')));
        if ($authUser->isOperatorDesa() || $authUser->isAgentDesa()) {
            $ownSlug = $authUser->desaSlug() ?? 'kamisi';
            if ($validated['desa_key'] !== null && $validated['desa_key'] !== '' && $desaKey !== $ownSlug) {
                return response()->json([
                    'success' => false,
                    'message' => 'Operator Desa hanya dapat mengerjakan dan menyimpan progres desanya sendiri.',
                ], 403);
            }
            $desaKey = $ownSlug;
        } elseif ($desaKey === '') {
            $desaKey = 'kamisi';
        }

        $content = self::loadDescanPublicContent();
        $module = $content['global']['mikrolearning_module'];
        $progress = is_array($content['learning_progress'][$desaKey] ?? null)
            ? $content['learning_progress'][$desaKey]
            : [];

        $action = $validated['action'];

        $testResults = is_array($progress['test_results'] ?? null) ? $progress['test_results'] : [];

        if (in_array($action, ['pretest', 'test_submit'], true)) {
            $testsList = is_array($module['tests'] ?? null) && !empty($module['tests'])
                ? array_values($module['tests'])
                : [[
                    'id' => 'test_1',
                    'title' => (string) ($module['pretest_title'] ?? 'Pretest'),
                    'category' => 'Pretest',
                    'passing_grade' => (int) ($module['passing_grade'] ?? 70),
                    'questions' => $module['pretest_questions'] ?? [],
                ]];

            $requestedTestId = trim((string) ($validated['test_id'] ?? ''));
            $targetIdx = 0;
            $targetTest = $testsList[0];

            if ($requestedTestId !== '') {
                $found = false;
                foreach ($testsList as $idx => $tItem) {
                    if ((string) ($tItem['id'] ?? '') === $requestedTestId) {
                        $targetIdx = $idx;
                        $targetTest = $tItem;
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    return response()->json([
                        'success' => false,
                        'message' => "Test dengan ID {$requestedTestId} tidak ditemukan.",
                    ], 404);
                }
            }

            $resolvedTestId = (string) ($targetTest['id'] ?? ('test_' . ($targetIdx + 1)));
            $isFirstTest = $targetIdx === 0;
            $alreadyLocked = !empty($testResults[$resolvedTestId]['completed_at'])
                || ($isFirstTest && !empty($progress['pretest_completed_at']));

            if ($alreadyLocked) {
                return response()->json([
                    'success' => false,
                    'locked' => true,
                    'learning_progress' => $progress,
                    'message' => 'Jawaban ' . ($targetTest['title'] ?? 'Pretest') . ' sudah dikirim dan dikunci. Jawaban tidak dapat diubah kembali.',
                ], 422);
            }

            $questions = $targetTest['questions'] ?? [];
            $answers = is_array($validated['answers'] ?? null) ? $validated['answers'] : [];
            $total = count($questions);
            $correctCount = 0;
            $review = [];

            foreach ($questions as $idx => $q) {
                $qId = (string) ($q['id'] ?? ('q' . ($idx + 1)));
                $selected = strtoupper(trim((string) ($answers[$qId] ?? ($answers[$idx] ?? ''))));
                $expected = strtoupper(trim((string) ($q['correct'] ?? 'A')));
                $isCorrect = $selected !== '' && $selected === $expected;
                if ($isCorrect) {
                    $correctCount++;
                }
                $review[] = [
                    'id' => $qId,
                    'selected' => $selected,
                    'correct' => $expected,
                    'is_correct' => $isCorrect,
                    'explanation' => (string) ($q['explanation'] ?? ''),
                ];
            }

            $score = $total > 0 ? (int) round(($correctCount / $total) * 100) : 100;
            $passingGrade = (int) ($targetTest['passing_grade'] ?? 70);
            $completedAt = now()->toIso8601String();

            $testResults[$resolvedTestId] = [
                'test_id' => $resolvedTestId,
                'title' => (string) ($targetTest['title'] ?? 'Test'),
                'category' => (string) ($targetTest['category'] ?? 'Evaluasi'),
                'score' => $score,
                'correct' => $correctCount,
                'total' => $total,
                'passed' => $score >= $passingGrade,
                'answers' => $answers,
                'review' => $review,
                'completed_at' => $completedAt,
            ];
            $progress['test_results'] = $testResults;

            if ($isFirstTest) {
                $progress['pretest_score'] = $score;
                $progress['pretest_correct'] = $correctCount;
                $progress['pretest_total'] = $total;
                $progress['pretest_passed'] = $score >= $passingGrade;
                $progress['pretest_answers'] = $answers;
                $progress['pretest_review'] = $review;
                $progress['pretest_completed_at'] = $completedAt;
            }
            $progress['unlocked_video'] = true;
            $progress['updated_by'] = $authUser->name;
        } elseif ($action === 'video_watched') {
            if (empty($progress['unlocked_video']) && empty($progress['pretest_completed_at'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kerjakan Pretest terlebih dahulu sebelum menonton Video Materi.',
                ], 422);
            }

            $watched = is_array($progress['watched_videos'] ?? null) ? $progress['watched_videos'] : [];
            $videoCount = count($module['videos'] ?? []);

            if (isset($validated['item_index'])) {
                $idx = (int) $validated['item_index'];
                if (!in_array($idx, $watched, true)) {
                    $watched[] = $idx;
                }
                $watched = array_values(array_unique(array_map('intval', $watched)));
                $allWatched = count($watched) >= max(1, $videoCount);
                $progress['watched_videos'] = $watched;
                if ($allWatched) {
                    $progress['video_completed_at'] = $progress['video_completed_at'] ?? now()->toIso8601String();
                    $progress['unlocked_materi'] = true;
                }
            } else {
                $watched = $videoCount > 0 ? range(0, $videoCount - 1) : [0];
                $progress['watched_videos'] = array_values($watched);
                $progress['video_completed_at'] = now()->toIso8601String();
                $progress['unlocked_materi'] = true;
            }
            $progress['updated_by'] = $authUser->name;
        } elseif ($action === 'materi_completed') {
            if (empty($progress['unlocked_materi']) && empty($progress['video_completed_at'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tonton Video Materi terlebih dahulu sebelum menyelesaikan Materi.',
                ], 422);
            }

            $completed = is_array($progress['completed_materials'] ?? null) ? $progress['completed_materials'] : [];
            if (isset($validated['item_index'])) {
                $idx = (int) $validated['item_index'];
                if (!in_array($idx, $completed, true)) {
                    $completed[] = $idx;
                }
            } else {
                $matCount = count($module['materials'] ?? []);
                $completed = $matCount > 0 ? range(0, $matCount - 1) : [0];
            }

            $progress['completed_materials'] = array_values($completed);
            $progress['materi_completed_at'] = now()->toIso8601String();
            $progress['updated_by'] = $authUser->name;
        }

        $savedProgress = DescanMikrolearningProgress::updateOrCreate(
            ['desa_key' => $desaKey],
            [
                'pretest_score' => $progress['pretest_score'] ?? null,
                'pretest_correct' => $progress['pretest_correct'] ?? null,
                'pretest_total' => $progress['pretest_total'] ?? null,
                'pretest_passed' => (bool) ($progress['pretest_passed'] ?? false),
                'pretest_answers' => $progress['pretest_answers'] ?? null,
                'pretest_review' => $progress['pretest_review'] ?? null,
                'pretest_completed_at' => $progress['pretest_completed_at'] ?? null,
                'unlocked_video' => (bool) ($progress['unlocked_video'] ?? false),
                'watched_videos' => $progress['watched_videos'] ?? null,
                'video_completed_at' => $progress['video_completed_at'] ?? null,
                'unlocked_materi' => (bool) ($progress['unlocked_materi'] ?? false),
                'completed_materials' => $progress['completed_materials'] ?? null,
                'materi_completed_at' => $progress['materi_completed_at'] ?? null,
                'test_results' => $progress['test_results'] ?? ($testResults ?: null),
                'updated_by' => $authUser->name,
            ]
        );

        return response()->json([
            'success' => true,
            'desa_key' => $desaKey,
            'learning_progress' => $savedProgress->toApiArray(),
            'module' => $module,
            'message' => match ($action) {
                'pretest', 'test_submit' => 'Evaluasi selesai! Progres belajar Anda telah tersimpan.',
                'video_watched' => !empty($progress['unlocked_materi'])
                    ? 'Video Materi selesai ditonton! Akses Materi Pembelajaran sekarang telah terbuka.'
                    : 'Progres video berhasil dicatat! Tonton seluruh video hingga selesai untuk membuka Materi Pembelajaran.',
                default => 'Selamat! Seluruh rangkaian Mikrolearning telah dipelajari.',
            },
        ]);
    }

    /**
     * Upload a learning material document (PDF/Word/PPT/Excel) for DESCAN Mikrolearning (Master Admin BPS only).
     */
    public function uploadDescanMaterialFile(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User) || !$authUser->isAdminBps()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Master Admin BPS yang diizinkan mengunggah dokumen materi pembelajaran.',
            ], 403);
        }

        $request->validate([
            'material_file' => ['required', 'file', 'extensions:pdf,doc,docx,ppt,pptx,xls,xlsx', 'max:20480'],
        ], [
            'material_file.required' => 'Pilih file dokumen materi terlebih dahulu.',
            'material_file.extensions' => 'Format file harus PDF, Word, PowerPoint, atau Excel.',
            'material_file.max' => 'Ukuran file materi maksimal 20 MB.',
        ]);

        $file = $request->file('material_file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
        $originalName = basename($file->getClientOriginalName());
        $fileSize = (int) ($file->getSize() ?: 0);

        $publicUrl = $this->storeUploadedImageInDatabase($file, $originalName, $authUser->id);

        $guidebook = DescanGuidebook::create([
            'judul' => trim((string) $request->input('title', '')) ?: pathinfo($originalName, PATHINFO_FILENAME),
            'kategori' => 'Materi Mikrolearning',
            'kode_referensi' => 'MIKRO-' . now()->format('YmdHis'),
            'deskripsi' => 'Dokumen materi pembelajaran Mikrolearning DESCAN oleh ' . ($authUser->name ?? 'Master Admin BPS'),
            'file_path' => $publicUrl,
            'file_name' => $originalName,
            'file_ext' => $ext,
            'file_size' => $fileSize,
            'uploaded_by' => $authUser->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Dokumen materi berhasil diunggah dan tersimpan di database!',
            'guidebook_id' => $guidebook->id,
            'url' => $publicUrl,
            'original_name' => $originalName,
        ]);
    }

    /**
     * Upload a Produk document or infographic asset (PDF/Office/Image) by Master Admin BPS or Admin Desa.
     */
    public function uploadDescanProdukFile(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User)) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login sebagai Admin terlebih dahulu.',
            ], 401);
        }

        $request->validate([
            'produk_file' => ['required', 'file', 'extensions:pdf,doc,docx,ppt,pptx,xls,xlsx,csv,png,jpg,jpeg,webp', 'max:20480'],
        ], [
            'produk_file.required' => 'Pilih file dokumen atau gambar terlebih dahulu.',
            'produk_file.extensions' => 'Format file harus PDF, Word, Excel, PowerPoint, CSV, atau gambar (PNG/JPG/WEBP).',
            'produk_file.max' => 'Ukuran file maksimal 20 MB.',
        ]);

        $file = $request->file('produk_file');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'pdf');
        $originalName = basename($file->getClientOriginalName());
        $publicUrl = $this->storeUploadedImageInDatabase($file, $originalName, $authUser->id);

        return response()->json([
            'success' => true,
            'message' => 'File produk berhasil diunggah dan tersimpan di database!',
            'url' => $publicUrl,
            'original_name' => $originalName,
            'ext' => $ext,
        ]);
    }

    /**
     * Upload an image from device/gallery for DESCAN Profile or Berita/Produk.
     */
    public function uploadDescanImage(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User)) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $request->validate([
            'image' => ['required', 'image', 'max:20480'],
            'desa_key' => ['nullable', 'string', 'max:40'],
        ], [
            'image.required' => 'Silakan pilih file gambar terlebih dahulu.',
            'image.image' => 'File yang diunggah harus berupa gambar (JPG, PNG, WEBP).',
            'image.max' => 'Ukuran gambar maksimal 20 MB.',
        ]);

        $file = $request->file('image');
        $desaKey = strtolower(preg_replace('/[^a-z0-9]/', '', (string) $request->input('desa_key', 'desa'))) ?: 'desa';
        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = "descan_{$desaKey}_" . time() . '_' . Str::random(6) . ".{$ext}";

        $mediaUrl = $this->storeUploadedImageInDatabase($file, $filename, $authUser->id);

        return response()->json([
            'success' => true,
            'message' => 'Gambar berhasil diunggah dan disimpan ke database!',
            'url' => $mediaUrl,
        ]);
    }

    /**
     * Store an uploaded image file directly into the descan_media database table.
     */
    private function storeUploadedImageInDatabase(\Illuminate\Http\UploadedFile $file, string $filename, ?int $userId = null): string
    {
        $realPath = $file->getRealPath();
        $rawBytes = $realPath !== false ? file_get_contents($realPath) : '';
        $mimeType = $file->getMimeType() ?: 'image/jpeg';

        $media = DescanMedia::create([
            'filename' => $filename,
            'mime_type' => $mimeType,
            'size' => $file->getSize() ?: strlen((string) $rawBytes),
            'data' => base64_encode((string) $rawBytes),
            'created_by' => $userId,
        ]);

        return '/descan/media/' . $media->id;
    }

    /**
     * Serve an uploaded DESCAN image stored in the database.
     */
    public function serveDescanMedia(int $id): \Illuminate\Http\Response
    {
        $media = DescanMedia::find($id);
        if (!$media) {
            abort(404);
        }

        $binary = base64_decode($media->data, true);
        if ($binary === false) {
            abort(404);
        }

        $safeFilename = str_replace('"', '', (string) ($media->filename ?: 'file'));

        return response($binary, 200)
            ->header('Content-Type', $media->mime_type ?: 'application/octet-stream')
            ->header('Content-Disposition', 'inline; filename="' . $safeFilename . '"')
            ->header('Cache-Control', 'public, max-age=31536000');
    }

    /**
     * Get PODES Period settings (active period & available period list).
     */
    public static function getPodesPeriodSettings(): array
    {
        $file = database_path('data/podes_period_setting.json');
        $defaultPeriods = [
            'PODES 2024-2025',
            'PODES 2025-2026',
            'PODES 2026',
            'Sensus Ekonomi 2026',
            'PODES 2026-2027',
        ];

        if (file_exists($file)) {
            $data = json_decode(file_get_contents($file), true) ?: [];
            $active = $data['active_period'] ?? config('podes.periode_label', 'PODES 2024-2025');
            $available = $data['available_periods'] ?? $defaultPeriods;
            if (!in_array($active, $available)) {
                array_unshift($available, $active);
            }
            return [
                'active_period' => $active,
                'available_periods' => array_values(array_unique($available)),
            ];
        }

        return [
            'active_period' => config('podes.periode_label', 'PODES 2024-2025'),
            'available_periods' => $defaultPeriods,
        ];
    }

    /**
     * Set active PODES Period (can select or enter custom year/period).
     */
    public function setPodesPeriod(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'period' => 'required|string|max:60',
        ]);

        $newPeriod = trim($validated['period']);
        $file = database_path('data/podes_period_setting.json');
        $settings = self::getPodesPeriodSettings();

        $settings['active_period'] = $newPeriod;
        if (!in_array($newPeriod, $settings['available_periods'])) {
            $settings['available_periods'][] = $newPeriod;
        }

        $dir = dirname($file);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($file, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json([
            'success' => true,
            'message' => "Periode data berhasil diubah ke {$newPeriod}!",
            'active_period' => $newPeriod,
            'available_periods' => $settings['available_periods'],
        ]);
    }

    /**
     * List DESCAN village operator accounts for Master Admin (admin & admin_bps only).
     */
    public function getDescanVillageUsers(): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User) || $authUser->isOperatorDesa() || $authUser->isAgentDesa()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Master Admin / Admin BPS yang dapat mengelola pengguna desa.',
            ], 403);
        }

        $users = User::query()
            ->whereIn('role', ['operator_desa', 'agen_desa'])
            ->orderBy('desa')
            ->orderBy('role')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'role', 'kecamatan', 'desa', 'phone', 'created_at']);

        return response()->json([
            'success' => true,
            'users' => $users,
        ]);
    }

    /**
     * Create or update a DESCAN village operator account (admin & admin_bps only).
     */
    public function saveDescanVillageUser(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User) || $authUser->isOperatorDesa() || $authUser->isAgentDesa()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Master Admin / Admin BPS yang dapat mengelola pengguna desa.',
            ], 403);
        }

        $userId = $request->input('id');
        $existingUser = $userId ? User::find($userId) : null;
        if ($userId && !($existingUser instanceof User)) {
            return response()->json([
                'success' => false,
                'message' => 'Akun pengguna desa tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($existingUser?->id)],
            'password' => [$existingUser ? 'nullable' : 'required', 'string', 'min:6'],
            'role' => ['nullable', 'string', Rule::in(['operator_desa', 'agen_desa'])],
            'kecamatan' => ['required', 'string', 'max:100'],
            'desa' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
        ], [
            'name.required' => 'Nama pengguna desa wajib diisi.',
            'email.required' => 'Email login wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan oleh akun lain.',
            'password.required' => 'Password wajib diisi untuk akun baru.',
            'password.min' => 'Password minimal 6 karakter.',
            'kecamatan.required' => 'Kecamatan wajib dipilih.',
            'desa.required' => 'Desa wajib dipilih.',
        ]);

        $targetRole = $validated['role'] ?? ($existingUser?->role ?: 'operator_desa');

        if ($existingUser instanceof User) {
            if (!$existingUser->isOperatorDesa() && !$existingUser->isAgentDesa()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Hanya akun Operator Desa atau Agent Desa yang dapat diubah melalui menu ini.',
                ], 403);
            }

            $updateData = [
                'name' => trim($validated['name']),
                'email' => strtolower(trim($validated['email'])),
                'role' => $targetRole,
                'kecamatan' => strtoupper(trim($validated['kecamatan'])),
                'desa' => strtoupper(trim($validated['desa'])),
                'phone' => !empty($validated['phone']) ? trim($validated['phone']) : null,
            ];
            if (!empty($validated['password'])) {
                $updateData['password'] = Hash::make($validated['password']);
            }
            $existingUser->update($updateData);

            return response()->json([
                'success' => true,
                'message' => "Akun {$existingUser->name} berhasil diperbarui.",
                'user' => $existingUser->fresh()->only(['id', 'name', 'email', 'role', 'kecamatan', 'desa', 'phone']),
            ]);
        }

        $created = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make((string) $validated['password']),
            'role' => $targetRole,
            'kecamatan' => strtoupper(trim($validated['kecamatan'])),
            'desa' => strtoupper(trim($validated['desa'])),
            'phone' => !empty($validated['phone']) ? trim($validated['phone']) : null,
        ]);

        $roleTitle = $targetRole === 'agen_desa' ? 'Agent Desa' : 'Operator Desa';

        return response()->json([
            'success' => true,
            'message' => "Akun {$roleTitle} {$created->desa} berhasil ditambahkan.",
            'user' => $created->only(['id', 'name', 'email', 'role', 'kecamatan', 'desa', 'phone']),
        ]);
    }

    /**
     * Delete a DESCAN village operator account (admin & admin_bps only).
     */
    public function deleteDescanVillageUser(User $user): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User) || $authUser->isOperatorDesa() || $authUser->isAgentDesa()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Master Admin / Admin BPS yang dapat menghapus pengguna desa.',
            ], 403);
        }

        if ($user->id === $authUser->id) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak dapat menghapus akun Anda sendiri.',
            ], 422);
        }

        if (!$user->isOperatorDesa() && !$user->isAgentDesa()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya akun Operator Desa atau Agent Desa yang dapat dihapus melalui menu ini.',
            ], 403);
        }

        $name = $user->name;
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => "Akun {$name} berhasil dihapus.",
        ]);
    }

    /**
     * Create a new DESCAN gallery item or update an existing item (Admin only).
     */
    public function saveDescanGaleri(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator yang diizinkan menambah atau mengubah Galeri Desa Cantik.',
            ], 403);
        }

        $validated = $request->validate([
            'id' => 'nullable|string|max:60',
            'title' => 'required|string|max:160',
            'desc' => 'required|string|max:600',
            'cat' => ['required', 'string', Rule::in(array_keys(self::DESCAN_GALERI_CATEGORIES))],
            'desa' => 'required|string|max:100',
            'badge' => 'nullable|string|max:60',
            'img' => 'nullable|string|max:500',
            'img_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'title.required' => 'Judul foto wajib diisi.',
            'desc.required' => 'Deskripsi singkat wajib diisi.',
            'cat.required' => 'Kategori foto wajib dipilih.',
            'cat.in' => 'Kategori foto tidak valid.',
            'desa.required' => 'Nama desa/wilayah wajib diisi.',
            'img_file.image' => 'Berkas yang diunggah harus berupa gambar.',
            'img_file.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'img_file.max' => 'Ukuran gambar maksimal 4 MB.',
        ]);

        $title = trim($validated['title']);
        $desc = trim($validated['desc']);
        $desa = trim($validated['desa']);
        $cat = trim($validated['cat']);
        $badge = trim((string) ($validated['badge'] ?? ''));
        if ($badge === '') {
            $badge = self::DESCAN_GALERI_CATEGORIES[$cat] ?? 'Dokumentasi BPS';
        }

        $imgInput = trim((string) ($validated['img'] ?? ''));
        if ($imgInput !== '' && !preg_match('#^(https?://|/)#i', $imgInput)) {
            return response()->json([
                'success' => false,
                'message' => 'URL atau path gambar harus diawali "/" atau "https://".',
            ], 422);
        }

        $items = self::getDescanGalleryItems();
        $targetId = trim((string) ($validated['id'] ?? ''));
        $isEdit = $targetId !== '';
        $editIndex = null;

        if ($isEdit) {
            foreach ($items as $idx => $entry) {
                if ((string) ($entry['id'] ?? '') === $targetId) {
                    $editIndex = $idx;
                    break;
                }
            }

            if ($editIndex === null) {
                return response()->json([
                    'success' => false,
                    'message' => "Item galeri dengan ID {$targetId} tidak ditemukan.",
                ], 404);
            }
        }

        $uploadedImgUrl = null;
        if ($request->hasFile('img_file')) {
            $file = $request->file('img_file');
            $slug = Str::slug($title) ?: 'galeri';
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = $slug . '-' . time() . '-' . Str::lower(Str::random(4)) . '.' . $ext;
            $uploadedImgUrl = $this->storeUploadedImageInDatabase($file, $filename, $authUser->id);
        }

        if ($isEdit) {
            $existingImg = (string) ($items[$editIndex]['img'] ?? '');
            $finalImg = $uploadedImgUrl ?? ($imgInput !== '' ? $imgInput : $existingImg);
            if ($finalImg === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'Foto atau URL gambar wajib diisi.',
                ], 422);
            }

            $savedItem = [
                'id' => $targetId,
                'cat' => $cat,
                'desa' => $desa,
                'title' => $title,
                'desc' => $desc,
                'img' => $finalImg,
                'badge' => $badge,
                'updated_at' => now()->format('d M Y H:i'),
            ];
            $items[$editIndex] = $savedItem;
        } else {
            $finalImg = $uploadedImgUrl ?? $imgInput;
            if ($finalImg === '') {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan unggah foto atau isi URL/path gambar terlebih dahulu.',
                ], 422);
            }

            $savedItem = [
                'id' => 'gal-' . Str::lower(Str::random(8)),
                'cat' => $cat,
                'desa' => $desa,
                'title' => $title,
                'desc' => $desc,
                'img' => $finalImg,
                'badge' => $badge,
                'updated_at' => now()->format('d M Y H:i'),
            ];
            array_unshift($items, $savedItem);
        }

        $this->writeDescanGalleryFile($items);

        return response()->json([
            'success' => true,
            'mode' => $isEdit ? 'edit' : 'create',
            'item' => $savedItem,
            'items' => array_values($items),
            'total' => count($items),
            'message' => $isEdit
                ? "Foto galeri \"{$title}\" berhasil diperbarui!"
                : "Foto galeri baru \"{$title}\" berhasil ditambahkan!",
        ]);
    }

    /**
     * Delete a DESCAN gallery item by ID (Admin only).
     */
    public function deleteDescanGaleri(string $id): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator yang diizinkan menghapus item Galeri Desa Cantik.',
            ], 403);
        }

        $items = self::getDescanGalleryItems();
        $foundIndex = null;
        $deletedItem = null;

        foreach ($items as $idx => $entry) {
            if ((string) ($entry['id'] ?? '') === $id) {
                $foundIndex = $idx;
                $deletedItem = $entry;
                break;
            }
        }

        if ($foundIndex === null) {
            return response()->json([
                'success' => false,
                'message' => "Item galeri dengan ID {$id} tidak ditemukan.",
            ], 404);
        }

        array_splice($items, $foundIndex, 1);
        $this->writeDescanGalleryFile($items);

        return response()->json([
            'success' => true,
            'deleted_id' => $id,
            'items' => array_values($items),
            'total' => count($items),
            'message' => 'Foto galeri "' . ($deletedItem['title'] ?? $id) . '" berhasil dihapus!',
        ]);
    }

    /**
     * Reset DESCAN gallery items back to built-in default dataset (Admin only).
     */
    public function resetDescanGaleri(): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator yang diizinkan mereset Galeri Desa Cantik.',
            ], 403);
        }

        if (Schema::hasTable('descan_galeri_items')) {
            DescanGaleriItem::query()->delete();
        }

        $galeriFile = database_path('data/descan_galeri.json');
        if (file_exists($galeriFile)) {
            @unlink($galeriFile);
        }

        $defaults = self::getDescanGalleryDefaults();

        return response()->json([
            'success' => true,
            'items' => $defaults,
            'total' => count($defaults),
            'message' => 'Galeri Desa Cantik dikembalikan ke 8 dokumentasi bawaan BPS.',
        ]);
    }

    /**
     * Built-in default items for the Beranda (/portal) zig-zag showcase section.
     *
     * @return array<int, array<string, string>>
     */
    public static function getPortalShowcaseDefaults(): array
    {
        return app(\App\Services\PortalShowcaseService::class)->getDefaults();
    }

    /**
     * Load Beranda (/portal) showcase items from JSON storage or built-in defaults.
     *
     * @return array<int, array<string, string>>
     */
    public static function getPortalShowcaseItems(): array
    {
        return app(\App\Services\PortalShowcaseService::class)->getItems();
    }

    /**
     * Create or update a Beranda (/portal) showcase section item (Admin only).
     */
    public function savePortalShowcase(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator yang diizinkan mengatur section Beranda.',
            ], 403);
        }

        $validated = $request->validate([
            'id' => 'nullable|string|max:60',
            'title' => 'required|string|max:160',
            'watermark' => 'nullable|string|max:100',
            'badge' => 'nullable|string|max:80',
            'desc' => 'required|string|max:600',
            'glow' => ['nullable', 'string', Rule::in(['emerald', 'blue', 'teal', 'amber', 'cyan'])],
            'img' => 'nullable|string|max:500',
            'img_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'title.required' => 'Judul section wajib diisi.',
            'desc.required' => 'Deskripsi section wajib diisi.',
            'img_file.image' => 'Berkas yang diunggah harus berupa gambar.',
            'img_file.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'img_file.max' => 'Ukuran gambar maksimal 4 MB.',
        ]);

        $imgInput = trim((string) ($validated['img'] ?? ''));
        if ($imgInput !== '' && !preg_match('#^(https?://|/)#i', $imgInput)) {
            return response()->json([
                'success' => false,
                'message' => 'URL atau path gambar harus diawali "/" atau "https://".',
            ], 422);
        }

        try {
            $result = app(\App\Services\PortalShowcaseService::class)->saveItem([
                'id' => trim((string) ($validated['id'] ?? '')),
                'title' => trim($validated['title']),
                'watermark' => trim((string) ($validated['watermark'] ?? '')),
                'badge' => trim((string) ($validated['badge'] ?? '')),
                'desc' => trim($validated['desc']),
                'glow' => trim((string) ($validated['glow'] ?? 'emerald')) ?: 'emerald',
                'img' => $imgInput,
            ], $request->file('img_file'));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }

        $title = $result['item']['title'];

        return response()->json([
            'success' => true,
            'item' => $result['item'],
            'items' => $result['items'],
            'total' => count($result['items']),
            'message' => $result['is_edit']
                ? "Section \"{$title}\" berhasil diperbarui & langsung tampil di Beranda (/portal)."
                : "Section baru \"{$title}\" berhasil ditambahkan ke Beranda (/portal).",
        ]);
    }

    /**
     * Delete a Beranda (/portal) showcase section item (Admin only).
     */
    public function deletePortalShowcase(string $id): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator yang diizinkan menghapus section Beranda.',
            ], 403);
        }

        try {
            $result = app(\App\Services\PortalShowcaseService::class)->deleteItem($id);
        } catch (\RuntimeException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }

        return response()->json([
            'success' => true,
            'items' => $result['items'],
            'total' => count($result['items']),
            'message' => "Section \"{$result['deleted_title']}\" berhasil dihapus dari Beranda (/portal).",
        ]);
    }

    /**
     * Reset Beranda (/portal) showcase section items to built-in defaults (Admin only).
     */
    public function resetPortalShowcase(): JsonResponse
    {
        $authUser = Auth::user();
        if ($authUser === null || $authUser->isOperatorDesa()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Administrator yang diizinkan mereset section Beranda.',
            ], 403);
        }

        $defaults = app(\App\Services\PortalShowcaseService::class)->reset();

        return response()->json([
            'success' => true,
            'items' => $defaults,
            'total' => count($defaults),
            'message' => 'Section Beranda (/portal) dikembalikan ke 5 item bawaan.',
        ]);
    }

    /**
     * Save (create/update) a DESCAN gallery photo by category subheading in SQL database
     * for both Master Admin BPS and Village Operators (locked to their own village).
     */
    public function saveDescanPortalGaleri(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User)) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        $validated = $request->validate([
            'id' => 'nullable|string|max:60',
            'title' => 'required|string|max:160',
            'desc' => 'required|string|max:600',
            'cat' => ['required', 'string', Rule::in(array_keys(self::DESCAN_GALERI_CATEGORIES))],
            'desa' => 'nullable|string|max:100',
            'desa_key' => 'nullable|string|max:40',
            'badge' => 'nullable|string|max:60',
            'img' => 'nullable|string|max:500',
            'img_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
        ], [
            'title.required' => 'Judul foto wajib diisi.',
            'desc.required' => 'Deskripsi singkat wajib diisi.',
            'cat.required' => 'Sub judul / kategori galeri wajib dipilih.',
            'cat.in' => 'Sub judul / kategori galeri tidak valid.',
            'img_file.image' => 'File yang diunggah harus berupa gambar.',
            'img_file.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'img_file.max' => 'Ukuran gambar maksimal 20 MB.',
        ]);

        self::seedBaselineDescanGalleryItems($authUser->id);

        $requestedKeyRaw = trim((string) ($validated['desa_key'] ?? ''));
        $requestedKey = $requestedKeyRaw !== '' ? strtolower(preg_replace('/[\s\-]+/', '', $requestedKeyRaw)) : null;

        if ($authUser->isOperatorDesa()) {
            $ownSlug = $authUser->desaSlug() ?? 'kamisi';
            if ($requestedKey !== null && $requestedKey !== $ownSlug) {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin Desa hanya dapat mengunggah atau mengubah foto galeri wilayah desanya sendiri.',
                ], 403);
            }
            $desaKey = $ownSlug;
            $desaLabel = self::formatDescanVillageLabel($ownSlug);
        } else {
            $desaInput = trim((string) ($validated['desa'] ?? ''));
            $desaKey = $requestedKey ?? ($desaInput !== '' ? self::resolveDescanDesaKeyFromName($desaInput) : null);
            $desaLabel = $desaInput !== ''
                ? $desaInput
                : ($desaKey !== null ? self::formatDescanVillageLabel($desaKey) : 'Kolaka Utara');
        }

        $title = trim($validated['title']);
        $desc = trim($validated['desc']);
        $cat = trim($validated['cat']);
        $badge = trim((string) ($validated['badge'] ?? '')) ?: (self::DESCAN_GALERI_CATEGORIES[$cat] ?? 'Dokumentasi BPS');

        $imgInput = trim((string) ($validated['img'] ?? ''));
        if ($imgInput !== '' && !preg_match('#^(https?://|/)#i', $imgInput)) {
            return response()->json([
                'success' => false,
                'message' => 'URL atau path gambar harus diawali "/" atau "https://".',
            ], 422);
        }

        $targetId = trim((string) ($validated['id'] ?? ''));
        $existingModel = $targetId !== '' ? DescanGaleriItem::where('uid', $targetId)->first() : null;
        if ($targetId !== '' && !$existingModel) {
            return response()->json([
                'success' => false,
                'message' => "Item galeri dengan ID {$targetId} tidak ditemukan.",
            ], 404);
        }

        if ($existingModel && $authUser->isOperatorDesa()) {
            $ownSlug = $authUser->desaSlug() ?? 'kamisi';
            if ($existingModel->desa_key !== $ownSlug) {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin Desa hanya dapat mengubah foto galeri milik desanya sendiri.',
                ], 403);
            }
        }

        $uploadedImgUrl = null;
        if ($request->hasFile('img_file')) {
            $file = $request->file('img_file');
            $slug = Str::slug($title) ?: 'galeri';
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = $slug . '-' . time() . '-' . Str::lower(Str::random(4)) . '.' . $ext;
            $uploadedImgUrl = $this->storeUploadedImageInDatabase($file, $filename, $authUser->id);
        }

        $finalImg = $uploadedImgUrl ?? ($imgInput !== '' ? $imgInput : ($existingModel?->img ?? ''));
        if ($finalImg === '') {
            return response()->json([
                'success' => false,
                'message' => 'Silakan pilih file gambar atau masukkan URL foto terlebih dahulu.',
            ], 422);
        }

        if ($existingModel) {
            $existingModel->update([
                'cat' => $cat,
                'desa' => $desaLabel,
                'desa_key' => $desaKey,
                'title' => $title,
                'desc' => $desc,
                'img' => $finalImg,
                'badge' => $badge,
                'updated_by' => $authUser->id,
            ]);
            $savedModel = $existingModel->fresh();
        } else {
            $minOrder = (int) (DescanGaleriItem::min('sort_order') ?? 0);
            $savedModel = DescanGaleriItem::create([
                'uid' => 'gal-' . Str::lower(Str::random(8)),
                'cat' => $cat,
                'desa' => $desaLabel,
                'desa_key' => $desaKey,
                'title' => $title,
                'desc' => $desc,
                'img' => $finalImg,
                'badge' => $badge,
                'sort_order' => $minOrder - 1,
                'updated_by' => $authUser->id,
            ]);
        }

        $items = self::getDescanGalleryItems();

        return response()->json([
            'success' => true,
            'mode' => $existingModel ? 'edit' : 'create',
            'item' => $savedModel->toApiArray(),
            'items' => $items,
            'categories' => self::DESCAN_GALERI_CATEGORIES,
            'total' => count($items),
            'message' => $existingModel
                ? "Foto galeri \"{$title}\" berhasil diperbarui di database!"
                : "Foto baru \"{$title}\" berhasil diunggah ke sub judul \"" . (self::DESCAN_GALERI_CATEGORIES[$cat] ?? $cat) . "\" dan disimpan ke database!",
        ]);
    }

    /**
     * Delete a DESCAN gallery item from SQL database (Master Admin BPS or owning Admin Desa).
     */
    public function deleteDescanPortalGaleri(string $id): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User)) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        self::seedBaselineDescanGalleryItems($authUser->id);

        $item = DescanGaleriItem::where('uid', $id)->first();
        if (!$item) {
            return response()->json([
                'success' => false,
                'message' => "Item galeri dengan ID {$id} tidak ditemukan.",
            ], 404);
        }

        if ($authUser->isOperatorDesa()) {
            $ownSlug = $authUser->desaSlug() ?? 'kamisi';
            if ($item->desa_key !== $ownSlug) {
                return response()->json([
                    'success' => false,
                    'message' => 'Admin Desa hanya dapat menghapus foto galeri milik desanya sendiri.',
                ], 403);
            }
        }

        $deletedTitle = $item->title;
        $item->delete();

        $items = self::getDescanGalleryItems();

        return response()->json([
            'success' => true,
            'deleted_id' => $id,
            'items' => $items,
            'total' => count($items),
            'message' => "Foto galeri \"{$deletedTitle}\" berhasil dihapus dari database!",
        ]);
    }

    /**
     * Persist DESCAN gallery items array into database/data/descan_galeri.json and SQL table.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    private function writeDescanGalleryFile(array $items): void
    {
        if (Schema::hasTable('descan_galeri_items')) {
            $uids = [];
            foreach (array_values($items) as $index => $entry) {
                if (!is_array($entry)) {
                    continue;
                }
                $uid = trim((string) ($entry['id'] ?? '')) ?: ('gal-' . ($index + 1));
                $uids[] = $uid;
                DescanGaleriItem::updateOrCreate(
                    ['uid' => $uid],
                    [
                        'cat' => (string) ($entry['cat'] ?? 'pembinaan'),
                        'desa' => (string) ($entry['desa'] ?? 'Kolaka Utara'),
                        'desa_key' => self::resolveDescanDesaKeyFromName((string) ($entry['desa'] ?? '')),
                        'title' => (string) ($entry['title'] ?? 'Dokumentasi Desa Cantik'),
                        'desc' => (string) ($entry['desc'] ?? ''),
                        'img' => (string) ($entry['img'] ?? '/images/desa-cantik-hero.jpg'),
                        'badge' => (string) ($entry['badge'] ?? 'Dokumentasi BPS'),
                        'sort_order' => $index,
                        'updated_by' => Auth::id(),
                    ]
                );
            }
            if (!empty($uids)) {
                DescanGaleriItem::whereNotIn('uid', $uids)->delete();
            }
        }

        $galeriFile = database_path('data/descan_galeri.json');
        $dir = dirname($galeriFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($galeriFile, json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    /**
     * Resolve a Google Maps URL (including maps.app.goo.gl short links) into decimal lat/lng.
     */
    public function resolveDescanMapsUrl(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:1000'],
        ]);

        $rawUrl = trim((string) $validated['url']);
        $host = strtolower((string) parse_url($rawUrl, PHP_URL_HOST));
        $allowedHosts = [
            'maps.app.goo.gl',
            'goo.gl',
            'google.com',
            'www.google.com',
            'maps.google.com',
            'google.co.id',
            'www.google.co.id',
        ];
        if (!in_array($host, $allowedHosts, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya tautan Google Maps resmi yang didukung.',
            ], 422);
        }

        $extractCoords = static function (string $text): ?array {
            if (preg_match('/!3d(-?\d{1,2}\.\d+)!4d(-?\d{1,3}\.\d+)/', $text, $m)) {
                return [(float) $m[1], (float) $m[2]];
            }
            if (preg_match('/@(-?\d{1,2}\.\d+),(-?\d{1,3}\.\d+)/', $text, $m)) {
                return [(float) $m[1], (float) $m[2]];
            }
            if (preg_match('/[?&](?:q|ll|query)=(-?\d{1,2}\.\d+),(-?\d{1,3}\.\d+)/', $text, $m)) {
                return [(float) $m[1], (float) $m[2]];
            }
            if (preg_match('/(-?\d{1,2}\.\d+)\s*,\s*(-?\d{1,3}\.\d+)/', $text, $m)) {
                return [(float) $m[1], (float) $m[2]];
            }
            return null;
        };

        $direct = $extractCoords($rawUrl);
        if ($direct !== null) {
            return response()->json([
                'success' => true,
                'lat' => $direct[0],
                'lng' => $direct[1],
                'resolved_url' => $rawUrl,
            ]);
        }

        try {
            $resp = \Illuminate\Support\Facades\Http::timeout(6)
                ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
                ->withOptions(['allow_redirects' => ['max' => 6, 'track_redirects' => true]])
                ->get($rawUrl);

            $effectiveUrl = (string) ($resp->effectiveUri() ?? $rawUrl);
            $history = $resp->header('X-Guzzle-Redirect-History');
            $candidates = trim($effectiveUrl . "\n" . (is_string($history) ? $history : '') . "\n" . substr($resp->body(), 0, 20000));

            $coords = $extractCoords($candidates);
            if ($coords !== null) {
                return response()->json([
                    'success' => true,
                    'lat' => $coords[0],
                    'lng' => $coords[1],
                    'resolved_url' => $effectiveUrl,
                ]);
            }
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengurai tautan Google Maps: ' . $e->getMessage(),
            ], 422);
        }

        return response()->json([
            'success' => false,
            'message' => 'Koordinat tidak ditemukan pada tautan tersebut. Silakan salin koordinat (contoh: -3.411, 121.003).',
        ], 422);
    }

    /**
     * Update the currently authenticated Master Admin BPS / Admin account (name, email, password).
     */
    public function updateDescanMasterAccount(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User) || (!$authUser->isAdminBps() && !$authUser->isAdmin())) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Master Admin yang dapat mengubah akun ini.',
            ], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($authUser->id)],
            'current_password' => ['nullable', 'string'],
            'new_password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama akun wajib diisi.',
            'email.required' => 'Email login wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan oleh akun lain.',
            'new_password.min' => 'Password baru minimal 6 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $updateData = [
            'name' => trim((string) $validated['name']),
            'email' => strtolower(trim((string) $validated['email'])),
        ];

        if (!empty($validated['new_password'])) {
            $current = (string) ($validated['current_password'] ?? '');
            if ($current === '' || !Hash::check($current, (string) $authUser->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Password saat ini tidak sesuai.',
                ], 422);
            }
            $updateData['password'] = Hash::make((string) $validated['new_password']);
        }

        $authUser->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Akun Master Admin berhasil diperbarui.',
            'user' => $authUser->fresh()->only(['id', 'name', 'email', 'role']),
        ]);
    }

    /**
     * Default seeded Desa Binaan list grouped across years (2024, 2025, 2026).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getDescanBinaanDefaults(): array
    {
        return [
            [
                'id' => 'bin-2026-kamisi',
                'key' => 'kamisi',
                'year' => 2027,
                'name' => 'Desa Kamisi',
                'kec' => 'Kec. Kodeoha',
                'pillar' => 'Desa Pesisir • Kec. Kodeoha',
                'desc' => 'Desa Kamisi merupakan salah satu sentra perikanan tangkap ikan teri tradisional unggulan di kawasan pesisir Teluk Bone. Selain sektor kelautan, perekonomian masyarakatnya juga ditopang oleh hasil perkebunan kakao dan kelapa rakyat yang produktif.',
                'photo' => '/images/desa/kamisi.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80',
                'url' => '/descan/menu?desa=kamisi&menu=tentang',
                'secondary_url' => '',
            ],
            [
                'id' => 'bin-2026-malamala',
                'key' => 'malamala',
                'year' => 2027,
                'name' => 'Kelurahan Mala-Mala',
                'kec' => 'Kec. Kodeoha',
                'pillar' => 'Ibukota Kecamatan • Kec. Kodeoha',
                'desc' => 'Kelurahan Mala-Mala merupakan pusat pemerintahan sekaligus simpul utama layanan administrasi publik di Kecamatan Kodeoha. Wilayah pesisir ini juga menjadi jantung aktivitas perdagangan serta perputaran ekonomi masyarakat setempat.',
                'photo' => '/images/desa/malamala.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1577495508048-b635879837f1?auto=format&fit=crop&w=900&q=80',
                'url' => '/descan/menu?desa=malamala&menu=tentang',
                'secondary_url' => '',
            ],
            [
                'id' => 'bin-2026-lapolu',
                'key' => 'lapolu',
                'year' => 2027,
                'name' => 'Desa Lapolu',
                'kec' => 'Kec. Tiwu',
                'pillar' => 'Desa Perbukitan • Kec. Tiwu',
                'desc' => 'Desa Lapolu merupakan wilayah dataran tinggi di Kecamatan Tiwu yang menonjol dengan hasil perkebunan cengkeh dan kakao berkualitas. Desa ini juga dikenal memiliki potensi unggulan pada usaha penyulingan minyak atsiri nilam bernilai ekonomis tinggi.',
                'photo' => '/images/desa/lapolu.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80',
                'url' => '/descan/menu?desa=lapolu&menu=tentang',
                'secondary_url' => '',
            ],
            [
                'id' => 'bin-2026-tanggeawo',
                'key' => 'tanggeawo',
                'year' => 2027,
                'name' => 'Desa Tanggeawo',
                'kec' => 'Kec. Tiwu',
                'pillar' => 'Sentra Pertanian • Kec. Tiwu',
                'desc' => 'Desa Tanggeawo merupakan desa agraris subur di Kecamatan Tiwu dengan komoditas utama berupa perkebunan kakao rakyat. Keberagaman tanaman hortikultura dan hasil pertanian lahan pangan turut menjadi penopang utama kesejahteraan warganya.',
                'photo' => '/images/desa/tanggeawo.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1625246333195-78d9c38ad449?auto=format&fit=crop&w=900&q=80',
                'url' => '/descan/menu?desa=tanggeawo&menu=tentang',
                'secondary_url' => '',
            ],
            [
                'id' => 'bin-2026-mattirobulu',
                'key' => 'mattirobulu',
                'year' => 2027,
                'name' => 'Desa Mattiro Bulu',
                'kec' => 'Kec. Tiwu',
                'pillar' => 'Desa Dataran Tinggi • Kec. Tiwu',
                'desc' => 'Desa Mattiro Bulu merupakan desa berpanorama perbukitan asri yang diberkahi ketersediaan sumber mata air alami melimpah. Potensi alam tersebut mendukung berkembangnya usaha penyulingan minyak nilam, peternakan, serta perkebunan produktif milik warga.',
                'photo' => '/images/desa/mattirobulu.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1516253593875-bd7ba052fbc5?auto=format&fit=crop&w=900&q=80',
                'url' => '/descan/menu?desa=mattirobulu&menu=tentang',
                'secondary_url' => '',
            ],
            [
                'id' => 'bin-2026-koroha',
                'key' => 'koroha',
                'year' => 2027,
                'name' => 'Desa Koroha',
                'kec' => 'Kec. Kodeoha',
                'pillar' => 'Desa Pesisir & Kebun • Kec. Kodeoha',
                'desc' => 'Desa Koroha merupakan wilayah pesisir di Kecamatan Kodeoha yang sukses memadukan potensi perikanan laut Teluk Bone dengan sektor agraris. Di sektor darat, desa ini mengandalkan produktivitas perkebunan kelapa serta pengembangan kakao melalui teknik sambung pucuk.',
                'photo' => '/images/desa/koroha.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?auto=format&fit=crop&w=900&q=80',
                'url' => '/descan/menu?desa=koroha&menu=tentang',
                'secondary_url' => '',
            ],
            [
                'id' => 'bin-2025-woitombo',
                'key' => 'woitombo',
                'year' => 2025,
                'name' => 'Desa Woitombo',
                'kec' => 'Kec. Lambai',
                'pillar' => 'Desa Binaan 2025 • Kec. Lambai',
                'desc' => 'Desa Woitombo merupakan desa binaan Program Desa Cantik Tahun 2025 di Kecamatan Lambai yang unggul dalam tata kelola layanan portal digital desa. Kemajuan digitalisasi tersebut berjalan beriringan dengan penguatan sektor pertanian serta perkebunan kakao masyarakat.',
                'photo' => '/images/desa/woitombo.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=900&q=80',
                'url' => 'https://www.woipedia.site/',
                'secondary_url' => 'https://woitombo.digitaldesa.id/',
            ],
            [
                'id' => 'bin-2024-katoi',
                'key' => 'katoi',
                'year' => 2026,
                'name' => 'Desa Katoi',
                'kec' => 'Kec. Katoi',
                'pillar' => 'Desa Binaan 2024 • Kec. Katoi',
                'desc' => 'Desa Katoi merupakan wilayah percontohan Program Desa Cantik Tahun 2026 di Kecamatan Katoi yang menjadi pelopor keterbukaan data statistik desa. Inovasi tata kelola data ini dimanfaatkan secara aktif untuk mendorong kemajuan dan produktivitas sektor pertanian setempat.',
                'photo' => '/images/desa/katoi.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=900&q=80',
                'url' => 'https://www.katoi.site/',
                'secondary_url' => '',
            ],
            [
                'id' => 'bin-2024-maruge',
                'key' => 'maruge',
                'year' => 2026,
                'name' => 'Desa Maruge',
                'kec' => 'Kec. Katoi',
                'pillar' => 'Desa Binaan 2024 • Kec. Katoi',
                'desc' => 'Desa Maruge merupakan desa binaan Program Desa Cantik Tahun 2026 di Kecamatan Katoi yang memiliki tata kelola data wilayah terstruktur. Kekuatan ekonomi desa ini bertumpu pada produktivitas perkebunan kakao dan usaha pertanian mandiri masyarakatnya.',
                'photo' => '/images/desa/maruge.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=900&q=80',
                'url' => 'https://www.maruge.site/',
                'secondary_url' => '',
            ],
            [
                'id' => 'bin-2024-lanipanipa',
                'key' => 'lanipanipa',
                'year' => 2026,
                'name' => 'Desa Lanipa-nipa',
                'kec' => 'Kec. Katoi',
                'pillar' => 'Desa Binaan 2024 • Kec. Katoi',
                'desc' => 'Desa Lanipa-nipa merupakan wilayah pesisir sekaligus sentra perkebunan di Kecamatan Katoi yang telah mengembangkan portal informasi desa secara mandiri. Sebagai desa binaan Program Desa Cantik Tahun 2026, desa ini memadukan potensi sumber daya alam dengan transparansi informasi publik.',
                'photo' => '/images/desa/lanipanipa.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=900&q=80',
                'url' => 'https://www.lanipa-nipa.site/',
                'secondary_url' => '',
            ],
            [
                'id' => 'bin-2024-alipato',
                'key' => 'alipato',
                'year' => 2024,
                'name' => 'Desa Alipato',
                'kec' => 'Kec. Pakue',
                'pillar' => 'Desa Binaan 2024 • Kec. Pakue',
                'desc' => 'Desa Alipato merupakan desa binaan Program Desa Cantik Tahun 2024 di Kecamatan Pakue yang mengandalkan sektor perkebunan kakao, cengkeh, dan pertanian warga dengan tata kelola data desa yang terstruktur.',
                'photo' => '/images/kecamatan/pakue.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80',
                'url' => 'https://info-alipato.kim.id/',
                'secondary_url' => '',
            ],
            [
                'id' => 'bin-2023-watuliwu',
                'key' => 'watuliwu',
                'year' => 2023,
                'name' => 'Desa Watuliwu',
                'kec' => 'Kec. Lasusua',
                'pillar' => 'Desa Binaan 2023 • Kec. Lasusua',
                'desc' => 'Desa Watuliwu merupakan desa binaan Program Desa Cantik Tahun 2023 di Kecamatan Lasusua yang mengandalkan potensi pertanian, perkebunan kakao, serta tata kelola administrasi data statistik desa.',
                'photo' => '/images/kecamatan/lasusua.jpg',
                'fallback' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80',
                'url' => 'https://sites.google.com/view/desawatuliwu/halaman-muka',
                'secondary_url' => '',
            ],
        ];
    }

    /**
     * Load persisted Desa Binaan list across years from database/data/descan_binaan_years.json.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function getDescanBinaanVillages(): array
    {
        $file = database_path('data/descan_binaan_years.json');
        $items = null;
        if (file_exists($file)) {
            $decoded = json_decode((string) file_get_contents($file), true);
            if (is_array($decoded) && !empty($decoded)) {
                $items = array_values($decoded);
            }
        }
        if ($items === null) {
            $items = self::getDescanBinaanDefaults();
        }

        // Merge any dynamically created villages from descan_villages table
        $existingKeys = [];
        foreach ($items as $it) {
            if (!empty($it['key'])) {
                $existingKeys[(string) $it['key']] = true;
            }
        }
        foreach (self::getDescanVillageRegistry() as $slug => $meta) {
            if (!isset($existingKeys[$slug])) {
                $kecTitle = ucwords(strtolower((string) ($meta['kecamatan'] ?? 'Kolaka Utara')));
                $items[] = [
                    'id' => 'bin-' . ($meta['year'] ?? 2027) . '-' . $slug,
                    'key' => $slug,
                    'year' => (int) ($meta['year'] ?? 2027),
                    'name' => (string) $meta['name'],
                    'kec' => 'Kec. ' . $kecTitle,
                    'pillar' => (string) ($meta['pillar'] ?? ("Desa Binaan • Kec. {$kecTitle}")),
                    'desc' => (string) ($meta['description'] ?: "Profil resmi {$meta['name']}, Kecamatan {$kecTitle}, Kabupaten Kolaka Utara dalam Program Desa Cinta Statistik (Desa Cantik)."),
                    'photo' => (string) ($meta['hero_image'] ?: '/images/desa/kamisi.jpg'),
                    'fallback' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=80',
                    'url' => "/descan/menu?desa={$slug}&menu=tentang",
                    'secondary_url' => '',
                ];
            }
        }

        return $items;
    }

    /**
     * Persist Desa Binaan list into database/data/descan_binaan_years.json.
     *
     * @param  array<int, array<string, mixed>>  $items
     */
    private function writeDescanBinaanFile(array $items): void
    {
        $file = database_path('data/descan_binaan_years.json');
        $dir = dirname($file);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        file_put_contents($file, json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

    /**
     * Public API returning Desa Binaan list across years.
     */
    public function getDescanBinaanApi(): JsonResponse
    {
        $items = self::getDescanBinaanVillages();

        return response()->json([
            'success' => true,
            'total' => count($items),
            'items' => $items,
        ]);
    }

    /**
     * List all active DESCAN villages from the dynamic registry.
     */
    public function getDescanVillagesApi(): JsonResponse
    {
        $items = array_values(self::getDescanVillageRegistry());

        return response()->json([
            'success' => true,
            'total' => count($items),
            'items' => $items,
        ]);
    }

    /**
     * Create a new DESCAN village with built-in template content & 3-role user accounts.
     */
    public function createDescanVillage(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User) || !$authUser->isAdminBps()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Master Admin BPS yang dapat menambahkan desa binaan baru.',
            ], 403);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'kecamatan' => ['required', 'string', 'max:80'],
            'year' => ['nullable', 'integer', 'min:2020', 'max:2035'],
            'description' => ['nullable', 'string', 'max:1000'],
            'hero_image' => ['nullable', 'string', 'max:500'],
            'password' => ['nullable', 'string', 'min:6', 'max:64'],
            'admin_email' => ['nullable', 'email', 'max:120'],
            'agent1_email' => ['nullable', 'email', 'max:120'],
            'agent2_email' => ['nullable', 'email', 'max:120'],
            'agent3_email' => ['nullable', 'email', 'max:120'],
        ], [
            'name.required' => 'Nama desa/kelurahan wajib diisi.',
            'kecamatan.required' => 'Nama kecamatan wajib diisi.',
        ]);

        DescanVillage::seedBaselineIfEmpty();

        $rawName = trim($validated['name']);
        $normalized = strtolower(preg_replace('/^(desa|kelurahan|kel\.?)\s+/i', '', $rawName));
        $slug = preg_replace('/[^a-z0-9]+/', '', $normalized);
        if ($slug === '') {
            $slug = 'desa' . time();
        }
        if (DescanVillage::where('slug', $slug)->exists()) {
            return response()->json([
                'success' => false,
                'message' => "Desa dengan kode/slug '{$slug}' sudah terdaftar.",
            ], 422);
        }

        $kecUpper = strtoupper(trim($validated['kecamatan']));
        $kecTitle = ucwords(strtolower($kecUpper));
        $year = (int) ($validated['year'] ?? 2027);
        $heroImage = trim((string) ($validated['hero_image'] ?? '')) ?: '/images/desa/kamisi.jpg';
        $desc = trim((string) ($validated['description'] ?? ''))
            ?: "Profil resmi {$rawName}, Kecamatan {$kecTitle}, Kabupaten Kolaka Utara dalam Program Desa Cinta Statistik (Desa Cantik).";
        $nextOrder = ((int) DescanVillage::max('sort_order')) + 1;

        $village = DescanVillage::create([
            'slug' => $slug,
            'name' => $rawName,
            'kecamatan' => $kecUpper,
            'year' => $year,
            'pillar' => "Desa Binaan {$year} • Kec. {$kecTitle}",
            'description' => $desc,
            'hero_image' => $heroImage,
            'is_active' => true,
            'sort_order' => $nextOrder,
        ]);

        // 1. Seed default template content (profile & output) so public page works immediately
        $this->upsertDescanContentRecord('village', $slug, 'profile', [
            'title' => $rawName,
            'kecamatan' => $kecTitle,
            'hero_image' => $heroImage,
            'intro' => $desc,
            'about_tagline' => 'Pimpinan Daerah & Pemerintah Desa',
            'about_heading' => "Pimpinan Daerah & Kepala {$rawName}",
            'about_desc' => "Profil pimpinan Kabupaten Kolaka Utara bersama Kepala {$rawName} dalam mendukung penyelenggaraan Program Desa Cinta Statistik (Desa Cantik).",
            'bupati_name' => 'Bupati Kolaka Utara',
            'wabup_name' => 'Wakil Bupati Kolaka Utara',
            'kades_name' => "Kepala {$rawName}",
            'office_lat' => -3.411,
            'office_lng' => 121.003,
            'section_visibility' => [
                'hero' => true,
                'about' => true,
                'map' => true,
                'footer' => true,
            ],
        ], $authUser->id);

        $this->upsertDescanContentRecord('village', $slug, 'output', [
            'publikasi_items' => [],
            'tabel_items' => [],
            'infografis_items' => [],
            'dusun_tables' => [],
        ], $authUser->id);

        // 2. Auto-provision Admin Desa + 3 Agent Desa accounts (Master Admin BPS already has global access)
        $plainPassword = trim((string) ($validated['password'] ?? '')) ?: 'Descan2026!';
        $createdAccounts = [];

        $adminEmail = strtolower(trim((string) ($validated['admin_email'] ?? ''))) ?: "{$slug}@gmail.com";
        $agentEmails = [
            1 => strtolower(trim((string) ($validated['agent1_email'] ?? ''))) ?: "{$slug}agent1@gmail.com",
            2 => strtolower(trim((string) ($validated['agent2_email'] ?? ''))) ?: "{$slug}agent2@gmail.com",
            3 => strtolower(trim((string) ($validated['agent3_email'] ?? ''))) ?: "{$slug}agent3@gmail.com",
        ];

        $accountSpecs = [
            [
                'role' => 'operator_desa',
                'role_label' => 'Admin Desa',
                'name' => "Operator {$rawName}",
                'email' => $adminEmail,
            ],
        ];
        for ($i = 1; $i <= 3; $i++) {
            $accountSpecs[] = [
                'role' => 'agen_desa',
                'role_label' => "Agent {$i} Desa",
                'name' => "Agent {$i} {$rawName}",
                'email' => $agentEmails[$i],
            ];
        }

        foreach ($accountSpecs as $spec) {
            $user = User::firstOrCreate(
                ['email' => $spec['email']],
                [
                    'name' => $spec['name'],
                    'password' => Hash::make($plainPassword),
                    'role' => $spec['role'],
                    'kecamatan' => $kecUpper,
                    'desa' => $rawName,
                ]
            );
            $createdAccounts[] = [
                'id' => $user->id,
                'role' => $spec['role'],
                'role_label' => $spec['role_label'],
                'name' => $user->name,
                'email' => $user->email,
                'password' => $plainPassword,
            ];
        }

        return response()->json([
            'success' => true,
            'message' => "{$rawName} berhasil ditambahkan beserta template bawaan, halaman publik, dan akun 3 role!",
            'village' => $village,
            'public_url' => "/descan/menu?desa={$slug}&menu=tentang",
            'accounts' => $createdAccounts,
        ], 201);
    }

    /**
     * Delete a custom DESCAN village (protects the 6 baseline villages).
     */
    public function deleteDescanVillage(string $slug): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User) || !$authUser->isAdminBps()) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya Master Admin BPS yang dapat menghapus desa binaan.',
            ], 403);
        }

        $baselineSlugs = array_column(DescanVillage::baselineDefaults(), 'slug');
        if (in_array($slug, $baselineSlugs, true)) {
            return response()->json([
                'success' => false,
                'message' => '6 desa binaan bawaan tidak dapat dihapus.',
            ], 422);
        }

        $village = DescanVillage::where('slug', $slug)->first();
        if (!$village) {
            return response()->json([
                'success' => false,
                'message' => 'Desa tidak ditemukan.',
            ], 404);
        }

        $village->delete();
        DescanPublicContent::where('scope_type', 'village')->where('scope_key', $slug)->delete();

        return response()->json([
            'success' => true,
            'message' => "{$village->name} berhasil dihapus.",
        ]);
    }

    /**
     * Create or update a Desa Binaan entry by year (Admin only).
     */
    public function saveDescanBinaan(Request $request): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User)) {
            return response()->json(['success' => false, 'message' => 'Silakan login terlebih dahulu.'], 401);
        }

        $validated = $request->validate([
            'id' => 'nullable|string|max:100',
            'year' => 'required|integer|min:2020|max:2035',
            'name' => 'required|string|max:120',
            'kec' => 'required|string|max:120',
            'pillar' => 'nullable|string|max:160',
            'desc' => 'nullable|string|max:600',
            'photo' => 'nullable|string|max:300',
            'url' => 'required|string|max:300',
            'secondary_url' => 'nullable|string|max:300',
        ]);

        $items = self::getDescanBinaanVillages();
        $id = trim((string) ($validated['id'] ?? ''));
        $slug = preg_replace('/[^a-z0-9]+/', '', strtolower((string) $validated['name'])) ?: 'desa';

        $entry = [
            'id' => $id !== '' ? $id : ('bin-' . $validated['year'] . '-' . $slug . '-' . substr((string) time(), -4)),
            'key' => $slug,
            'year' => (int) $validated['year'],
            'name' => trim((string) $validated['name']),
            'kec' => trim((string) $validated['kec']),
            'pillar' => trim((string) ($validated['pillar'] ?? '')) ?: ('Desa Binaan ' . $validated['year']),
            'desc' => trim((string) ($validated['desc'] ?? '')) ?: ('Desa binaan Program Desa Cantik Tahun ' . $validated['year'] . '.'),
            'photo' => trim((string) ($validated['photo'] ?? '')) ?: '/images/desa-cantik-hero.jpg',
            'fallback' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80',
            'url' => trim((string) $validated['url']),
            'secondary_url' => trim((string) ($validated['secondary_url'] ?? '')),
        ];

        $updated = false;
        foreach ($items as $idx => $existing) {
            if (($existing['id'] ?? '') === $entry['id']) {
                $entry['fallback'] = $existing['fallback'] ?? $entry['fallback'];
                $items[$idx] = $entry;
                $updated = true;
                break;
            }
        }

        if (!$updated) {
            array_unshift($items, $entry);
        }

        usort($items, fn (array $a, array $b) => ((int) ($b['year'] ?? 0)) <=> ((int) ($a['year'] ?? 0)));
        $this->writeDescanBinaanFile($items);

        return response()->json([
            'success' => true,
            'item' => $entry,
            'items' => $items,
            'message' => $updated ? 'Data desa binaan berhasil diperbarui.' : 'Desa binaan baru berhasil ditambahkan.',
        ]);
    }

    /**
     * Delete a Desa Binaan entry (Admin only).
     */
    public function deleteDescanBinaan(string $id): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User)) {
            return response()->json(['success' => false, 'message' => 'Silakan login terlebih dahulu.'], 401);
        }

        $items = array_values(array_filter(
            self::getDescanBinaanVillages(),
            fn (array $item) => ($item['id'] ?? '') !== $id
        ));

        $this->writeDescanBinaanFile($items);

        return response()->json([
            'success' => true,
            'items' => $items,
            'message' => 'Desa binaan berhasil dihapus.',
        ]);
    }

    /**
     * Delete saved LKE Desa Cantik data for a specific village.
     */
    public function deleteDescanLke(Request $request, string $desaKey): JsonResponse
    {
        $authUser = Auth::user();
        if (!($authUser instanceof User)) {
            return response()->json(['success' => false, 'message' => 'Silakan login sebagai Admin terlebih dahulu.'], 401);
        }

        $normalizedKey = strtolower(preg_replace('/[\s\-]+/', '', $desaKey));
        if ($normalizedKey === '') {
            $normalizedKey = 'kamisi';
        }

        $targetAgentId = null;
        if ($authUser->isAgentDesa()) {
            $ownSlug = $authUser->desaSlug() ?? 'kamisi';
            if ($normalizedKey !== $ownSlug) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda hanya dapat menghapus data LKE wilayah desa Anda sendiri.',
                ], 403);
            }
            $targetAgentId = $authUser->id;
        } elseif ($authUser->isOperatorDesa()) {
            $ownSlug = $authUser->desaSlug() ?? 'kamisi';
            if ($normalizedKey !== $ownSlug) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda hanya dapat menghapus data LKE wilayah desa Anda sendiri.',
                ], 403);
            }
        } elseif ($authUser->isAdminBps() || $authUser->isAdmin()) {
            $reqAgent = $request->query('agent_id') ?? $request->input('agent_id');
            if ($reqAgent !== null && $reqAgent !== '') {
                $targetAgentId = (int) $reqAgent;
            }
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki hak akses untuk menghapus data LKE.',
            ], 403);
        }

        $deleted = $targetAgentId !== null
            ? DescanPublicContent::where('scope_type', 'agent_lke')
                ->where('scope_key', $normalizedKey . ':' . $targetAgentId)
                ->where('section', 'lke')
                ->delete()
            : DescanPublicContent::where('scope_type', 'village')
                ->where('scope_key', $normalizedKey)
                ->where('section', 'lke')
                ->delete();

        return response()->json([
            'success' => true,
            'desa_key' => $normalizedKey,
            'deleted' => $deleted > 0,
            'message' => $deleted > 0
                ? 'Data LKE desa berhasil dihapus.'
                : 'Data LKE desa sudah kosong atau belum tersimpan.',
        ]);
    }

    /**
     * Update authenticated admin user's profile details.
     */
    public function updateAdminProfile(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!($user instanceof User)) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login tidak valid. Silakan masuk kembali.',
            ], 401);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan oleh akun lain.',
        ]);

        $user->name = trim($validated['name']);
        $user->email = trim($validated['email']);
        $user->phone = isset($validated['phone']) ? trim((string) $validated['phone']) : null;
        if (array_key_exists('kecamatan', $validated)) {
            $user->kecamatan = trim((string) ($validated['kecamatan'] ?? '')) ?: null;
        }
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Profil akun berhasil diperbarui.',
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'kecamatan' => $user->kecamatan,
            ],
        ]);
    }

    /**
     * Update authenticated admin user's password after verifying current password.
     */
    public function updateAdminPassword(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (!($user instanceof User)) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi login tidak valid. Silakan masuk kembali.',
            ], 401);
        }

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'new_password.required' => 'Kata sandi baru wajib diisi.',
            'new_password.min' => 'Kata sandi baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (!Hash::check($validated['current_password'], (string) $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Kata sandi saat ini tidak sesuai.',
                'errors' => [
                    'current_password' => ['Kata sandi saat ini tidak sesuai.'],
                ],
            ], 422);
        }

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Kata sandi berhasil diperbarui.',
        ]);
    }
}
