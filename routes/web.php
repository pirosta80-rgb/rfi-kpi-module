<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RfiController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\InspectionSequenceController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// ==================== GUEST ROUTES (Belum Login) ====================
Route::middleware('guest')->group(function () {
    Route::get('/', function () {
        return redirect()->route('login');
    });

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// ==================== AUTH ROUTES (Sudah Login) ====================
Route::post('/logout', [LogoutController::class, 'logout'])->name('logout');

// ==================== DASHBOARD ROUTES (Pakai Middleware Role) ====================
Route::middleware(['auth'])->group(function () {

    // ==================== ADMIN ROUTES ====================
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('dashboard');

        // CRUD Users
        Route::resource('users', UserController::class);

        // CRUD Projects
        Route::resource('projects', ProjectController::class);

        // CRUD Inspection Sequences (SLA)
        Route::resource('sequences', InspectionSequenceController::class);
    });

    // ==================== PRODUKSI ROUTES ====================
    Route::middleware(['role:produksi'])->prefix('produksi')->name('produksi.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'produksiDashboard'])->name('dashboard');

        // CRUD RFI untuk Produksi
        Route::resource('rfi', RfiController::class);
    });

    // ==================== QC ROUTES ====================
    Route::middleware(['role:qc'])->prefix('qc')->name('qc.')->group(function () {
        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'qcDashboard'])->name('dashboard');

        // TODO: Tambahkan route untuk QC (ambil RFI, selesaikan inspeksi, dll)
    });

    // ==================== DEFAULT DASHBOARD REDIRECT ====================
    Route::get('/dashboard', function () {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'qc') {
            return redirect()->route('qc.dashboard');
        } else {
            return redirect()->route('produksi.dashboard');
        }
    })->name('dashboard');
});
