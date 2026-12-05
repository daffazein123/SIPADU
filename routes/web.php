
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ActivityLogController;

// Halaman utama
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->middleware('guest')
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('guest')
    ->name('login.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');


// ======================================
// DATA DOKUMEN SIPADU
// ======================================

Route::middleware('auth')->group(function () {

    // Daftar dokumen
    Route::get('/documents', [DocumentController::class, 'index'])
        ->name('documents.index');

    // Form tambah dokumen
    Route::get('/documents/create', [DocumentController::class, 'create'])
        ->name('documents.create');

    // Simpan dokumen
    Route::post('/documents', [DocumentController::class, 'store'])
        ->name('documents.store');

    // Detail dokumen
    Route::get('/documents/{id}', [DocumentController::class, 'show'])
        ->name('documents.show');

    // Preview PDF
    Route::get('/documents/{id}/preview', [DocumentController::class, 'preview'])
        ->name('documents.preview');

    // Download PDF
    Route::get('/documents/{id}/download', [DocumentController::class, 'download'])
        ->name('documents.download');

    // Form edit dokumen
    Route::get('/documents/{id}/edit', [DocumentController::class, 'edit'])
        ->name('documents.edit');

    // Update dokumen
    Route::put('/documents/{id}', [DocumentController::class, 'update'])
        ->name('documents.update');

    // Hapus dokumen
    Route::delete('/documents/{id}', [DocumentController::class, 'destroy'])
        ->name('documents.destroy');

    // Manajemen Kategori
Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');

Route::get('/categories/create', [CategoryController::class, 'create'])
    ->name('categories.create');

Route::post('/categories', [CategoryController::class, 'store'])
    ->name('categories.store');

Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])
    ->name('categories.edit');

Route::put('/categories/{id}', [CategoryController::class, 'update'])
    ->name('categories.update');

Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])
    ->name('categories.destroy');
    Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])
    ->name('reports.export');
    Route::get('/reports/export-pdf', [ReportController::class, 'exportPdf'])
    ->name('reports.export-pdf');
    // Riwayat Aktivitas
Route::get('/activity-logs', [ActivityLogController::class, 'index'])
    ->name('activity-logs.index');

});
