<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\WargaDashboardController;
use App\Http\Controllers\AdminTransactionController;
use App\Http\Controllers\PetugasDashboardController;
use App\Http\Controllers\AdminAnnouncementController;
use App\Http\Controllers\PetugasTransactionController;

// 1. Landing Page untuk Guest (belum login)
Route::get('/', [LandingPageController::class, 'index'])
    ->name('landingpage');

// 2. Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// 4. Admin Routes
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    // Manajemen Pengguna
    Route::resource('users', AdminUserController::class);

    // Manajemen Kategori
    Route::resource('categories', AdminCategoryController::class);

    // Transaksi (lihat semua + validasi)
    Route::get('/transactions/pending', [AdminTransactionController::class, 'pending'])
        ->name('transactions.pending');

    Route::get('/transactions', [AdminTransactionController::class, 'index'])
        ->name('transactions.index');

    Route::get('/transactions/{transaction}', [AdminTransactionController::class, 'show'])
        ->name('transactions.show');

    Route::get('/transactions/{transaction}/edit', [AdminTransactionController::class, 'edit'])
        ->name('transactions.edit');

    Route::put('/transactions/{transaction}', [AdminTransactionController::class, 'update'])
        ->name('transactions.update');

    Route::delete('/transactions/{transaction}', [AdminTransactionController::class, 'destroy'])
        ->name('transactions.destroy');

    // Approve & Reject
    Route::post('/transactions/{transaction}/approve', [AdminTransactionController::class, 'approve'])
        ->name('transactions.approve');

    Route::post('/transactions/{transaction}/reject', [AdminTransactionController::class, 'reject'])
        ->name('transactions.reject');

   // Laporan
    Route::get('/reports/monthly', [AdminReportController::class, 'monthly'])->name('reports.monthly');
    Route::get('/reports/yearly', [AdminReportController::class, 'yearly'])->name('reports.yearly');
    Route::get('/reports/export', [AdminReportController::class, 'export'])->name('reports.export');

    // Ekspor PDF
    Route::get('/reports/monthly/pdf', [AdminReportController::class, 'exportMonthlyPdf'])->name('reports.monthly.pdf');
    Route::get('/reports/yearly/pdf', [AdminReportController::class, 'exportYearlyPdf'])->name('reports.yearly.pdf');
    // Pengumuman
    Route::resource('announcements', AdminAnnouncementController::class);

    // Pengaturan
    Route::get('/settings', [AdminSettingController::class, 'edit'])
        ->name('settings.edit');

    Route::put('/settings', [AdminSettingController::class, 'update'])
        ->name('settings.update');
});

// 5. Petugas Routes
Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {

    Route::get('/dashboard', [PetugasDashboardController::class, 'index'])
        ->name('dashboard');

    // Riwayat Transaksi
    Route::get('/transactions', [PetugasTransactionController::class, 'index'])
        ->name('transactions.index');

    Route::get('/transactions/{transaction}', [PetugasTransactionController::class, 'show'])
        ->name('transactions.show');

    Route::get('/transactions/{transaction}/edit', [PetugasTransactionController::class, 'edit'])
        ->name('transactions.edit');

    Route::put('/transactions/{transaction}', [PetugasTransactionController::class, 'update'])
        ->name('transactions.update');

    // Input Pendapatan
    Route::get('/income/create', [PetugasTransactionController::class, 'createIncome'])
        ->name('income.create');

    Route::post('/income', [PetugasTransactionController::class, 'storeIncome'])
        ->name('income.store');

    // Input Belanja
    Route::get('/expense/create', [PetugasTransactionController::class, 'createExpense'])
        ->name('expense.create');

    Route::post('/expense', [PetugasTransactionController::class, 'storeExpense'])
        ->name('expense.store');

    // Preview Laporan
    Route::get('/reports/preview', [PetugasTransactionController::class, 'previewReport'])
        ->name('reports.preview');
});

// 6. Warga Routes
Route::middleware(['auth', 'role:warga'])
    ->prefix('warga')
    ->name('warga.')
    ->group(function () {

    Route::get('/dashboard', [WargaDashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/transactions', [WargaDashboardController::class, 'transactions'])
        ->name('transactions');

    Route::get('/reports/pdf', [WargaDashboardController::class, 'downloadPdf'])
        ->name('reports.pdf');
});

