<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CbmAssetController;
use App\Http\Controllers\CbmReminderController;
use App\Http\Controllers\CbmUploadController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\EquipmentStatusController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\PltaController;
use App\Http\Controllers\RepairSubmissionController;
use App\Http\Controllers\UploadController;
use Illuminate\Support\Facades\Route;

// ================================
// LANDING PAGE (halaman awal publik)
// ================================

Route::get('/', [LandingController::class, 'index'])
    ->name('landing');

Route::get('/landing/stats', [LandingController::class, 'statsData'])
    ->name('landing.stats');

// ================================
// LOGIN
// ================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login/detect-role', [AuthController::class, 'detectRole'])
    ->middleware('throttle:30,1')
    ->name('login.detect-role');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::post('/switch-role', [AuthController::class, 'switchRole'])
    ->middleware('auth')
    ->name('role.switch');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ================================
// HALAMAN PUBLIK (dapat diakses tanpa login — guest = Reviewer/read-only)
// ================================

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::get('/dashboard/map-data', [DashboardController::class, 'mapData'])
    ->name('dashboard.map-data');

// STATUS EQUIPMENT (dibuka dari klik stat card Normal/Abnormal di dashboard)
Route::get('/equipment-status', [EquipmentStatusController::class, 'index'])
    ->name('status.index');

// PLTA
Route::get('/plta/{slug}', [PltaController::class, 'show'])
    ->name('plta.show');

// PENGAJUAN PERBAIKAN EQUIPMENT OLEH REVIEWER (tanpa login)
Route::post('/equipment/{assetnum}/repair-submissions', [RepairSubmissionController::class, 'store'])
    ->middleware('throttle:30,1')
    ->name('repair-submissions.store');

// PENGINGAT REVIEWER -> CBM (tanpa login, tidak mengubah data apa pun)   <-- BARU
Route::post('/cbm-reminders', [CbmReminderController::class, 'store'])
    ->middleware('throttle:20,1')
    ->name('cbm-reminders.store');

// ================================
// HALAMAN PROTECTED (butuh login — operasi write/edit/upload)
// ================================

Route::middleware('auth')->group(function () {

    // UPLOAD
    Route::get('/upload', [UploadController::class, 'index'])
        ->name('upload.index');

    Route::post('/upload', [UploadController::class, 'preview'])
        ->name('upload.preview');

    Route::post('/upload/confirm', [UploadController::class, 'commit'])
        ->name('upload.commit');

    Route::get('/upload/result/{history}', [UploadController::class, 'result'])
        ->name('upload.result');

    // UPLOAD CBM
    Route::prefix('cbm/upload')->name('cbm.upload.')->group(function () {
        Route::get('/', [CbmUploadController::class, 'index'])->name('index');
        Route::get('/template/{parameter}', [CbmUploadController::class, 'template'])->name('template');
        Route::post('/preview', [CbmUploadController::class, 'preview'])->name('preview');
        Route::post('/auto-create', [CbmUploadController::class, 'autoCreate'])->name('auto-create');
        Route::post('/confirm', [CbmUploadController::class, 'confirm'])->name('confirm');
        Route::post('/cancel', [CbmUploadController::class, 'cancel'])->name('cancel');
    });

    // EQUIPMENT
    Route::get('/equipment/create', [EquipmentController::class, 'create'])
        ->name('equipment.create');

    Route::post('/equipment', [EquipmentController::class, 'store'])
        ->name('equipment.store');

    Route::patch('/equipment/{assetnum}/status', [EquipmentController::class, 'updateStatus'])
        ->name('equipment.update-status');

    // NOTIFIKASI & APPROVAL PENGAJUAN PERBAIKAN (khusus SO / Tester)
    Route::prefix('repair-submissions')->name('repair-submissions.')->group(function () {
        Route::get('/', [RepairSubmissionController::class, 'index'])->name('index');
        Route::get('/pending-count', [RepairSubmissionController::class, 'pendingCount'])->name('pending-count');
        Route::post('/{submission}/approve', [RepairSubmissionController::class, 'approve'])->name('approve');
        Route::post('/{submission}/decline', [RepairSubmissionController::class, 'decline'])->name('decline');
    });

    // INBOX PENGINGAT UNTUK CBM / TESTER   <-- BARU
    Route::prefix('cbm-reminders')->name('cbm-reminders.')->group(function () {
        Route::get('/', [CbmReminderController::class, 'index'])->name('index');
        Route::get('/pending-count', [CbmReminderController::class, 'pendingCount'])->name('pending-count');
        Route::post('/{reminder}/reply', [CbmReminderController::class, 'reply'])->name('reply');
    });

    // ASSET CBM (khusus peran CBM)
    Route::prefix('cbm/asset')->name('cbm.asset.')->group(function () {
        Route::get('/', [CbmAssetController::class, 'create'])->name('create');
        Route::post('/', [CbmAssetController::class, 'store'])->name('store');
        Route::get('/equipments', [CbmAssetController::class, 'equipments'])->name('equipments');
        Route::post('/alias', [CbmAssetController::class, 'updateAlias'])->name('alias');
    });
});