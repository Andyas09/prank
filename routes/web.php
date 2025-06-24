<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\PanggilanController;

use Symfony\Component\Process\Process;
use App\Models\Panggilan;




// Route Home dengan Prediksi ML
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'welcome']);



// Route::get('/', function () {
//     return view('welcome');
// })->name('home');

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

    Route::get('/history', fn() => view('history'))->name('history');
    Route::get('/profile', fn() => view('profile'))->name('profile');
});

// Import & Update Panggilan
Route::post('/panggilan/import', [PanggilanController::class, 'import'])->name('panggilan.import');
Route::put('/panggilan/{id}', [PanggilanController::class, 'update'])->name('panggilan.update');

// Export Excel
Route::get('/panggilan/excel', [PanggilanController::class, 'exportExcel'])->name('panggilan.export.excel');

// (Optional) Jika ingin export PDF, tinggal aktifkan ini:
// Route::get('/panggilan/export/pdf', [PanggilanController::class, 'exportPDF'])->name('panggilan.export.pdf');
