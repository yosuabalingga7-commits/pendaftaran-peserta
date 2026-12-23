<?php

use App\Http\Controllers\Admin\AdminRegistrationController;
use App\Http\Controllers\Admin\KabupatenController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublicRegistrationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\DashboardController; 
use App\Http\Controllers\PetaKerjasamaController; 
use App\Http\Controllers\Admin\UserController; // TAMBAHAN: Import User Controller

// ==========================================
// PUBLIC ROUTES (Akses Peserta)
// ==========================================
Route::get('/', [PublicRegistrationController::class, 'index'])->name('public.index');
Route::get('/daftar', [PublicRegistrationController::class, 'create'])->name('public.create');
Route::post('/daftar', [PublicRegistrationController::class, 'store'])->middleware('throttle:5,1');
Route::get('/daftar/sukses/{kode}', [PublicRegistrationController::class, 'success'])->name('public.success');
Route::get('/daftar/bukti/{kode}', [PublicRegistrationController::class, 'downloadPdf'])->name('public.pdf');
Route::match(['get', 'post'], '/cek-status', [PublicRegistrationController::class, 'checkStatus'])->name('public.check-status');
Route::get('/daftar/perbaiki/{kode}', [PublicRegistrationController::class, 'edit'])->name('public.edit');
Route::put('/daftar/perbaiki/{kode}', [PublicRegistrationController::class, 'update'])->name('public.update');

// ==========================================
// AUTHENTICATION ROUTES (Autentikasi Admin)
// ==========================================
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ==========================================
// ADMIN & PIMPINAN ROUTES
// ==========================================
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    
    // --- TAMBAHAN BARU: SMART REDIRECT (/admin) ---
    // Mencegah Error 404 jika user mengetik /admin di browser.
    // Middleware ('auth') di atas memastikan orang luar (belum login) tidak bisa masuk ke sini.
    Route::get('/', function () {
        if (auth()->user()->role === 'pimpinan') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('admin.registrations.index');
    })->name('index');

    // --- RUTE BERSAMA (Admin & Pimpinan) ---
    // TAMBAHAN: Profil & Peta Bisa diakses Admin & Pimpinan
    Route::get('/peta-kerjasama', [PetaKerjasamaController::class, 'index'])->name('peta.index');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile.index');
    Route::put('/profile', [UserController::class, 'updateProfile'])->name('profile.update');

    // --- RUTE KHUSUS PIMPINAN ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('role:pimpinan');

    // --- RUTE KHUSUS ADMIN ---
    Route::middleware('role:admin')->group(function () {
        
        // Manajemen User
        Route::resource('/users', UserController::class)->except(['show', 'create', 'edit']);

        // Data Pendaftar
        Route::get('/registrations', [AdminRegistrationController::class, 'index'])->name('registrations.index');
        Route::get('/registrations/{registration}', [AdminRegistrationController::class, 'show'])->name('registrations.show');
        Route::patch('/registrations/{registration}/status', [AdminRegistrationController::class, 'updateStatus'])->name('registrations.update-status');
        Route::get('/registrations/export', [AdminRegistrationController::class, 'exportExcel'])->name('registrations.export');
        Route::get('/berkas/{path}', [AdminRegistrationController::class, 'showFile'])->where('path', '.*')->name('file');

        // Master Data
        Route::resource('/kabupatens', KabupatenController::class)->except(['show']);
        Route::resource('/programs', ProgramController::class)->except(['show']);
    });
});

// ==========================================
// API ROUTES (Untuk AJAX Peta Kerja Sama)
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/api/peta-kerjasama', [PetaKerjasamaController::class, 'getData']);
    Route::post('/api/peta-kerjasama/update', [PetaKerjasamaController::class, 'updateStatus']);
});