<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\PanggilanController;
use Symfony\Component\Process\Process;
use App\Models\Panggilan;
// Route Home dengan Prediksi ML
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanController;
use App\Models\Laporan;
use App\Http\Controllers\ProfileController;



Route::get('/', [HomeController::class, 'welcome']);



// Autentikasi Admin
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');

Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

// Middleware Admin
Route::middleware(['auth:admin'])->group(function () {

    Route::get('/panggilan/prank', [PanggilanController::class, 'index'])->name('panggilan.prank');


    Route::get('/panggilan/pengaduan', [PanggilanController::class, 'pengaduan'])->name('panggilan.pengaduan');

    Route::get('/panggilan/informasi', [PanggilanController::class, 'informasi'])->name('panggilan.informasi');
    // Route untuk menampilkan halaman kelola panggilan informasi


    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    Route::put('/laporan/{id}', [PanggilanController::class, 'update']);

    // route delete panggilan
    Route::delete('/laporan/{id}', [PanggilanController::class, 'destroy']);

    // Route untuk mengunduh laporan dalam format PDF
    Route::get('/laporan/unduh-pdf', [LaporanController::class, 'exportPdf'])->name('laporan_pdf.exportPdf');

    // Route untuk mengunduh laporan dalam format Excel
    Route::get('/laporan/unduh-excel', [LaporanController::class, 'exportExcel'])->name('laporan.exportExcel');

    // Route::get('/laporan/excel', [PanggilanController::class, 'exportExcel'])->name('laporan.export.excel');

    // // Export PDF
    // Route::get('/laporan/pdf', [PanggilanController::class, 'exportPdf'])->name('laporan.export.pdf');


    // route profile
    Route::get('/profile', function () {
        $admin = auth('admin')->user();
        return view('profile', compact('admin'));
    })->name('profile');

    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    
    // route edit panggilan
    Route::put('/panggilan/{id}', [PanggilanController::class, 'update']);
    
    // route delete panggilan
    Route::delete('/panggilan/{id}', [PanggilanController::class, 'destroy']);
    
    // Route untuk menyimpan panggilan baru
    Route::post('/panggilan', [PanggilanController::class, 'store'])->name('panggilan.store');
});


// Import & Update Panggilan
Route::post('/panggilan/import', [PanggilanController::class, 'import'])->name('panggilan.import');
Route::put('/panggilan/{id}', [PanggilanController::class, 'update'])->name('panggilan.update');

// Export Excel
Route::get('/panggilan/excel', [PanggilanController::class, 'exportExcel'])->name('panggilan.export.excel');

// Export PDF
Route::get('/panggilan/pdf', [PanggilanController::class, 'exportPdf'])->name('panggilan.export.pdf');


