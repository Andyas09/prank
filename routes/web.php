<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\PanggilanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuditLogController;
use App\Http\Middleware\CheckRole;

// ========================
// Halaman Utama & Login
// ========================

Route::get('/', [HomeController::class, 'welcome']);

Route::get('/login', fn() => redirect()->route('admin.login'))->name('login');

Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');


// ========================
// ADMIN & OPERATOR (akses umum/edit saja)
// ========================

Route::middleware(['auth:admin', CheckRole::class . ':admin,operator'])->group(function () {

    // Halaman Laporan (lihat saja)
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    // Lihat Panggilan
    Route::get('/panggilan/prank', [PanggilanController::class, 'index'])->name('panggilan.prank');
    Route::get('/panggilan/pengaduan', [PanggilanController::class, 'pengaduan'])->name('panggilan.pengaduan');
    Route::get('/panggilan/informasi', [PanggilanController::class, 'informasi'])->name('panggilan.informasi');

    // Edit panggilan
    Route::put('/panggilan/{id}', [PanggilanController::class, 'update']);

    // Edit Profil
    Route::get('/profile', fn() => view('profile', ['admin' => auth('admin')->user()]))->name('profile');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});


// ========================
// ADMIN ONLY (akses penuh: upload, delete, export)
// ========================

Route::middleware(['auth:admin', CheckRole::class . ':admin'])->group(function () {

    // Tambah / Hapus Panggilan
    Route::post('/panggilan', [PanggilanController::class, 'store'])->name('panggilan.store');
    Route::delete('/panggilan/{id}', [PanggilanController::class, 'destroy']);

    // Upload file
    Route::post('/panggilan/import', [PanggilanController::class, 'import'])->name('panggilan.import');

    // Ekspor data
    Route::get('/panggilan/excel', [PanggilanController::class, 'exportExcel'])->name('panggilan.export.excel');
    Route::get('/panggilan/pdf', [PanggilanController::class, 'exportPdf'])->name('panggilan.export.pdf');

    // Ekspor laporan
    Route::get('/laporan/unduh-pdf', [LaporanController::class, 'exportPdf'])->name('laporan_pdf.exportPdf');
    Route::get('/laporan/unduh-excel', [LaporanController::class, 'exportExcel'])->name('laporan.exportExcel');

    // Hapus & Edit Laporan
    Route::put('/laporan/{id}', [PanggilanController::class, 'update']);
    Route::delete('/laporan/{id}', [PanggilanController::class, 'destroy']);

    // Log Audit
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit_logs.index');
    Route::get('/audit-logs/export/excel', [AuditLogController::class, 'exportExcel'])->name('audit_logs.export.excel');
    Route::get('/audit-logs/export/pdf', [AuditLogController::class, 'exportPdf'])->name('audit_logs.export.pdf');
});
