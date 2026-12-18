<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\PusatBantuanController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/auth/status', [AuthController::class, 'checkAuth'])->name('auth.status');

// Admin Portal Routes (Protected by Auth Middleware)
Route::middleware('auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/dashboard', [AdminController::class, 'index']);
    Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::delete('/admin/users/{user}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::post('/admin/users/generate-desa', [AdminController::class, 'generateAllVillageAccounts'])->name('admin.users.generate-desa');
    Route::get('/admin/users/export-csv', [AdminController::class, 'exportUsersCSV'])->name('admin.users.export-csv');
    Route::post('/admin/profile/update', [AdminController::class, 'updateAdminProfile'])->name('admin.profile.update');
    Route::post('/admin/profile/password', [AdminController::class, 'updateAdminPassword'])->name('admin.profile.password');

    // PODES API Routes
    Route::get('/admin/podes/table-data', [AdminController::class, 'getPodesTableData'])->name('admin.podes.table-data');
    Route::get('/admin/podes/completeness', [AdminController::class, 'getPodesCompletenessJson'])->name('admin.podes.completeness');
    Route::post('/admin/podes/save', [AdminController::class, 'savePodesData'])->name('admin.podes.save');
    Route::post('/admin/podes/add-sector', [AdminController::class, 'addPodesSector'])->name('admin.podes.add-sector');
    Route::match(['post', 'put'], '/admin/podes/update-sector', [AdminController::class, 'updatePodesSector'])->name('admin.podes.update-sector');
    Route::match(['post', 'delete'], '/admin/podes/delete-sector', [AdminController::class, 'deletePodesSector'])->name('admin.podes.delete-sector');
    Route::post('/admin/podes/add-subtable', [AdminController::class, 'addPodesSubTable'])->name('admin.podes.add-subtable');
    Route::match(['post', 'put'], '/admin/podes/update-subtable', [AdminController::class, 'updatePodesSubTable'])->name('admin.podes.update-subtable');
    Route::match(['post', 'delete'], '/admin/podes/delete-subtable', [AdminController::class, 'deletePodesSubTable'])->name('admin.podes.delete-subtable');
    Route::post('/admin/podes/add-column', [AdminController::class, 'addPodesColumn'])->name('admin.podes.add-column');
    Route::match(['post', 'put'], '/admin/podes/update-column', [AdminController::class, 'updatePodesColumn'])->name('admin.podes.update-column');
    Route::match(['post', 'delete'], '/admin/podes/delete-column', [AdminController::class, 'deletePodesColumn'])->name('admin.podes.delete-column');
    Route::get('/admin/podes/summary', [AdminController::class, 'getPodesVillageSummary'])->name('admin.podes.summary');
    Route::post('/admin/podes/save-summary', [AdminController::class, 'savePodesVillageSummary'])->name('admin.podes.save-summary');
    Route::post('/admin/podes/sync', [AdminController::class, 'syncPodesFiles'])->name('admin.podes.sync');
    Route::get('/admin/podes/template', [AdminController::class, 'downloadPodesTemplate'])->name('admin.podes.template');
    Route::get('/admin/podes/templates', [AdminController::class, 'listPodesTemplates'])->name('admin.podes.templates');
    Route::post('/admin/podes/upload-template', [AdminController::class, 'uploadPodesTemplate'])->name('admin.podes.upload-template');
    Route::delete('/admin/podes/template', [AdminController::class, 'deletePodesTemplate'])->name('admin.podes.delete-template');
    Route::post('/admin/podes/upload-excel', [AdminController::class, 'uploadPodesExcel'])->name('admin.podes.upload-excel');
    Route::post('/admin/podes/preview-excel', [AdminController::class, 'previewPodesExcel'])->name('admin.podes.preview-excel');
    Route::post('/admin/podes/import-excel-columns', [AdminController::class, 'importPodesExcelColumns'])->name('admin.podes.import-excel-columns');
    Route::post('/admin/podes/sync-portal', [AdminController::class, 'syncPodesToPortalAction'])->name('admin.podes.sync-portal');
    Route::post('/admin/podes/set-periode', [AdminController::class, 'setPodesPeriod'])->name('admin.podes.set-periode');
    Route::post('/admin/desa/save', [AdminController::class, 'saveDesaMaster'])->name('admin.desa.save');
    Route::post('/admin/kecamatan/save', [AdminController::class, 'saveKecamatan'])->name('admin.kecamatan.save');
    Route::post('/admin/portal-agregat/save', [AdminController::class, 'savePortalAggregate'])->name('admin.portal-agregat.save');
    Route::get('/admin/portal-agregat/summary', [AdminController::class, 'getPortalAggregateSummaryJson'])->name('admin.portal-agregat.summary');
    Route::get('/admin/descan/data', [AdminController::class, 'getDescanMonografi'])->name('admin.descan.data');
    Route::post('/admin/descan/save', [AdminController::class, 'saveDescanMonografi'])->name('admin.descan.save');
    Route::post('/admin/descan/resolve-maps-url', [AdminController::class, 'resolveDescanMapsUrl'])->name('admin.descan.resolve-maps-url');
    Route::get('/api/descan/users', [AdminController::class, 'getDescanVillageUsers'])->name('api.descan.users.index');
    Route::post('/api/descan/users/save', [AdminController::class, 'saveDescanVillageUser'])->name('api.descan.users.save');
    Route::delete('/api/descan/users/{user}', [AdminController::class, 'deleteDescanVillageUser'])->name('api.descan.users.delete');
    Route::post('/api/descan/master-account/update', [AdminController::class, 'updateDescanMasterAccount'])->name('api.descan.master-account.update');
    Route::post('/admin/descan-galeri/save', [AdminController::class, 'saveDescanGaleri'])->name('admin.descan-galeri.save');
    Route::delete('/admin/descan-galeri/{id}', [AdminController::class, 'deleteDescanGaleri'])->name('admin.descan-galeri.delete');
    Route::post('/admin/descan-galeri/reset', [AdminController::class, 'resetDescanGaleri'])->name('admin.descan-galeri.reset');
    Route::post('/admin/portal-showcase/save', [AdminController::class, 'savePortalShowcase'])->name('admin.portal-showcase.save');
    Route::delete('/admin/portal-showcase/{id}', [AdminController::class, 'deletePortalShowcase'])->name('admin.portal-showcase.delete');
    Route::post('/admin/portal-showcase/reset', [AdminController::class, 'resetPortalShowcase'])->name('admin.portal-showcase.reset');
});

// Halaman Utama: Langsung masuk ke Web Utama (Portal ditiadakan dan masuk ke Beranda)
Route::get('/', function () {
    return view('dashboard', ['activePage' => (int) request('page', 1)]);
});

Route::get('/home', function () {
    return view('dashboard', ['activePage' => (int) request('page', 1)]);
});

// Public PODES API Routes (Integrated with Portal & Admin)
Route::get('/portal/podes/table-data', [AdminController::class, 'getPodesTableData'])->name('portal.podes.table-data');
Route::get('/portal/podes/catalog', [AdminController::class, 'getPodesCatalog'])->name('portal.podes.catalog');
Route::post('/api/pusat-bantuan/ask', [PusatBantuanController::class, 'ask'])->name('portal.pusat-bantuan.ask');
Route::get('/api/descan/profil/{desaKey?}', [AdminController::class, 'getDescanProfil'])->name('descan.api.profil');
Route::get('/api/descan/content/{desaKey?}', [AdminController::class, 'getDescanPublicContent'])->name('descan.api.content');
Route::get('/descan/media/{id}', [AdminController::class, 'serveDescanMedia'])->whereNumber('id')->name('descan.media.show');
Route::post('/api/descan/content/save', [AdminController::class, 'saveDescanPublicContent'])->middleware('auth')->name('descan.api.content.save');
Route::delete('/api/descan/lke/{desaKey}', [AdminController::class, 'deleteDescanLke'])->middleware('auth')->name('descan.api.lke.delete');
Route::post('/api/descan/upload-image', [AdminController::class, 'uploadDescanImage'])->middleware('auth')->name('descan.api.upload_image');
Route::post('/api/descan/produk/upload-file', [AdminController::class, 'uploadDescanProdukFile'])->middleware('auth')->name('descan.api.produk.upload_file');
Route::post('/api/descan/dusun-table/export-excel', [AdminController::class, 'exportDescanDusunTableExcel'])->name('descan.api.dusun_table.export_excel');
Route::post('/api/descan/dusun-table/preview-excel', [AdminController::class, 'previewDescanDusunExcel'])->middleware('auth')->name('descan.api.dusun_table.preview_excel');
Route::post('/api/descan/dusun-table/upload-template', [AdminController::class, 'uploadDescanDusunTemplate'])->middleware('auth')->name('descan.api.dusun_table.upload_template');
Route::post('/api/descan/learning/submit', [AdminController::class, 'submitDescanLearningProgress'])->middleware('auth')->name('descan.api.learning.submit');
Route::post('/api/descan/learning/upload-material', [AdminController::class, 'uploadDescanMaterialFile'])->middleware('auth')->name('descan.api.learning.upload_material');
Route::get('/api/descan/galeri', [AdminController::class, 'getDescanGaleriApi'])->name('descan.api.galeri');
Route::post('/api/descan/galeri/save', [AdminController::class, 'saveDescanPortalGaleri'])->middleware('auth')->name('descan.api.galeri.save');
Route::delete('/api/descan/galeri/{id}', [AdminController::class, 'deleteDescanPortalGaleri'])->middleware('auth')->name('descan.api.galeri.delete');
Route::get('/api/descan/binaan', [AdminController::class, 'getDescanBinaanApi'])->name('descan.api.binaan');
Route::post('/api/descan/binaan/save', [AdminController::class, 'saveDescanBinaan'])->middleware('auth')->name('descan.api.binaan.save');
Route::delete('/api/descan/binaan/{id}', [AdminController::class, 'deleteDescanBinaan'])->middleware('auth')->name('descan.api.binaan.delete');
Route::get('/api/descan/villages', [AdminController::class, 'getDescanVillagesApi'])->name('descan.api.villages');
Route::post('/api/descan/villages/create', [AdminController::class, 'createDescanVillage'])->middleware('auth')->name('descan.api.villages.create');
Route::delete('/api/descan/villages/{slug}', [AdminController::class, 'deleteDescanVillage'])->middleware('auth')->name('descan.api.villages.delete');

// Web Utama: Portal Satu Data, WebGIS & Analitik Kemandirian Desa Madani Kolaka Utara (5 Halaman Modular)
Route::get('/portal', function () {
    return view('dashboard', ['activePage' => (int) request('page', 1)]);
});
Route::get('/portal/beranda', function () {
    return view('dashboard', ['activePage' => 1]);
});
Route::get('/portal/agregat', function () {
    return view('dashboard', ['activePage' => 2]);
});
Route::get('/portal/ringkasan', function () {
    return view('dashboard', ['activePage' => 2]);
});
Route::get('/portal/peta', function () {
    return view('dashboard', ['activePage' => 3]);
});
Route::get('/portal/spasial', function () {
    return view('dashboard', ['activePage' => 3]);
});
Route::get('/portal/desa-cantik', function () {
    return redirect('/descan');
});
Route::get('/portal/tentang', function () {
    return view('dashboard', ['activePage' => 5, 'activeSub' => 'madani']);
});
Route::get('/portal/publikasi', function () {
    return view('dashboard', ['activePage' => 5, 'activeSub' => 'publikasi']);
});

Route::get('/dashboard', function () {
    return view('dashboard', ['activePage' => (int) request('page', 1)]);
});

Route::get('/se2026', function () {
    return view('dashboard', ['activePage' => (int) request('page', 1)]);
});

// Dashboard Menu Utama DESCAN (Desa Cantik - 6 Desa Binaan)
Route::get('/descan', function () {
    return view('desacan', [
        'binaanVillages' => \App\Http\Controllers\AdminController::getDescanBinaanVillages(),
    ]);
});

Route::get('/desacan', function () {
    return view('desacan', [
        'binaanVillages' => \App\Http\Controllers\AdminController::getDescanBinaanVillages(),
    ]);
});

Route::get('/desa-cantik', function () {
    return view('desacan', [
        'binaanVillages' => \App\Http\Controllers\AdminController::getDescanBinaanVillages(),
    ]);
});

Route::get('/descan/galeri', function () {
    return view('descan-kegiatan', [
        'items' => \App\Http\Controllers\AdminController::getDescanGalleryItems(),
        'categories' => \App\Http\Controllers\AdminController::DESCAN_GALERI_CATEGORIES,
    ]);
});

Route::get('/desacan/galeri', function () {
    return redirect('/descan/galeri');
});

Route::get('/descan/kegiatan', function () {
    return redirect('/descan/galeri');
});

Route::get('/desacan/kegiatan', function () {
    return redirect('/descan/galeri');
});

// Halaman Publik Khusus Output Program Resmi Desa Cantik (Tersendiri & Warna Hijau Desa Madani)
Route::get('/descan/output', function () {
    return view('descan-output');
});
Route::get('/desacan/output', function () {
    return view('descan-output');
});
Route::get('/output-desa', function () {
    return view('descan-output');
});
Route::get('/descan-output', function () {
    return view('descan-output');
});

// Halaman Login Administrator & Operator Desa Madani
Route::get('/login', function () {
    $user = \Illuminate\Support\Facades\Auth::user();
    if ($user instanceof \App\Models\User && !request()->has('switch')) {
        if ($user->isAdminBps()) {
            return redirect('/descan/bps');
        }
        if ($user->isOperatorDesa()) {
            return redirect('/descan/operator?desa=' . ($user->desaSlug() ?? 'kamisi'));
        }

        return redirect('/admin');
    }

    return view('login');
})->name('login');

Route::get('/admin/login', function () {
    $user = \Illuminate\Support\Facades\Auth::user();
    if ($user instanceof \App\Models\User && !request()->has('switch')) {
        if ($user->isAdminBps()) {
            return redirect('/descan/bps');
        }
        if ($user->isOperatorDesa()) {
            return redirect('/descan/operator?desa=' . ($user->desaSlug() ?? 'kamisi'));
        }

        return redirect('/admin');
    }

    return view('login');
})->name('admin.login');

// Halaman Login Akun Resmi Desa Cantik (DESCAN - Admin BPS & 6 Desa Binaan)
Route::get('/descan/login', function () {
    return view('desacan-login');
})->name('descan.login');

Route::get('/desacan/login', function () {
    return view('desacan-login');
});

// Halaman Khusus Admin BPS Desa Cantik (Monitoring, Upload Pembinaan & Video Edukasi)
Route::get('/descan/bps', [AdminController::class, 'descanBps']);
Route::get('/descan/admin-bps', [AdminController::class, 'descanBps']);

// Halaman Khusus Admin Operator Desa (View Materi BPS, Input LKE & Upload Output Program Desa)
Route::get('/descan/operator', [AdminController::class, 'descanMenu']);

// Halaman Menu Utama Desa DESCAN (Detail Desa Binaan dengan Multi-Menu)
Route::get('/descan/menu', [AdminController::class, 'descanMenu']);
Route::get('/descan/desa/{slug?}', [AdminController::class, 'descanMenu']);
Route::get('/desacan/menu', [AdminController::class, 'descanMenu']);
Route::get('/desacan/desa/{slug?}', [AdminController::class, 'descanMenu']);

// Halaman Master Admin Desa Cantik (Khusus BPS Kabupaten Kolaka Utara & Operator Desa terkunci)
Route::get('/descan/admin', [AdminController::class, 'descanAdmin'])->name('descan.admin');
Route::get('/desacan/admin', [AdminController::class, 'descanAdmin']);
Route::get('/descan/master', [AdminController::class, 'descanAdmin']);

// Route Khusus Per Desa & Peran (desa-cantik/{slug}/{publik|master-admin-bps|admin-desa|agent-desa})
Route::get('/desa-cantik/{slug}/publik', [AdminController::class, 'descanMenu'])->name('desa-cantik.publik');
Route::get('/desa-cantik/{slug}/master-admin-bps', [AdminController::class, 'descanRolePanel'])
    ->defaults('roleFolder', 'master-admin-bps')
    ->name('desa-cantik.master-admin-bps');
Route::get('/desa-cantik/{slug}/admin-desa', [AdminController::class, 'descanRolePanel'])
    ->defaults('roleFolder', 'admin-desa')
    ->name('desa-cantik.admin-desa');
Route::get('/desa-cantik/{slug}/agent-desa', [AdminController::class, 'descanRolePanel'])
    ->defaults('roleFolder', 'agent-desa')
    ->name('desa-cantik.agent-desa');

Route::get('/descan/statistik', function () {
    return view('descan-statistik');
});

Route::get('/desacan/statistik', function () {
    return view('descan-statistik');
});



