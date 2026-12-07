<?php

use App\Http\Controllers\AssetController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ---------- Public website ----------
Route::view('/', 'landing')->name('landing');

// ---------- Autentikasi ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// ---------- Management system ----------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Hanya Admin: kelola aset, kategori, pengguna, persetujuan
    Route::middleware('role:admin')->group(function () {
        Route::get('assets/create', [AssetController::class, 'create'])->name('assets.create');
        Route::post('assets', [AssetController::class, 'store'])->name('assets.store');
        Route::get('assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
        Route::put('assets/{asset}', [AssetController::class, 'update'])->name('assets.update');
        Route::delete('assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');

        Route::resource('categories', CategoryController::class)->except(['show', 'create']);
        Route::resource('users', UserController::class)->except(['show']);

        Route::post('loans/{loan}/approve', [LoanController::class, 'approve'])->name('loans.approve');
        Route::post('loans/{loan}/reject', [LoanController::class, 'reject'])->name('loans.reject');

        Route::get('maintenance/create', [MaintenanceController::class, 'create'])->name('maintenance.create');
        Route::post('maintenance', [MaintenanceController::class, 'store'])->name('maintenance.store');
        Route::post('maintenance/{record}/complete', [MaintenanceController::class, 'complete'])->name('maintenance.complete');
    });

    // Semua peran: lihat aset & riwayat peminjaman
    Route::get('assets', [AssetController::class, 'index'])->name('assets.index');
    Route::get('assets/{asset}', [AssetController::class, 'show'])->name('assets.show');
    Route::get('loans', [LoanController::class, 'index'])->name('loans.index');

    // Admin & Staff: mengajukan dan mengembalikan
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('loans/create', [LoanController::class, 'create'])->name('loans.create');
        Route::post('loans', [LoanController::class, 'store'])->name('loans.store');
        Route::post('loans/{loan}/return', [LoanController::class, 'returnAsset'])->name('loans.return');
    });

    // Admin & Manager: pemeliharaan (lihat) dan laporan
    Route::middleware('role:admin,manager')->group(function () {
        Route::get('maintenance', [MaintenanceController::class, 'index'])->name('maintenance.index');
        Route::get('reports/inventory', [ReportController::class, 'inventory'])->name('reports.inventory');
        Route::get('reports/inventory/export', [ReportController::class, 'export'])->name('reports.export');
    });
});
