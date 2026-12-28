
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ReportController;

// Mengatur halaman yang dapat diakses sebelum login.
Route::middleware('guest')->group(function () {

    // Menampilkan halaman login.
    Route::get('/', [AuthController::class, 'showLogin'])
        ->name('login');

    // Memproses data login.
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// Mengatur halaman yang hanya dapat diakses setelah login.
Route::middleware('auth')->group(function () {

    // Halaman utama aplikasi setelah pengguna berhasil login.
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Memproses logout pengguna.
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // ==========================================
    // MODUL ADMIN
    // ==========================================

    // Halaman khusus Admin.
    Route::middleware('role:admin')->group(function () {

        Route::get('/admin', function () {
            return 'Halaman khusus Admin';
        })->name('admin.index');

        // Fitur pengelolaan kategori hanya untuk Admin.
        Route::resource('categories', CategoryController::class)
            ->except(['index', 'show']);
    });

    // ==========================================
    // MODUL KATEGORI
    // ==========================================

    // Semua pengguna yang sudah login dapat melihat kategori.
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');

    // ==========================================
    // MODUL TRANSAKSI
    // ==========================================

    // Admin, Finance, dan Viewer dapat melihat transaksi.
    Route::get('/transactions', [TransactionController::class, 'index'])
        ->name('transactions.index');

    // Admin dan Finance dapat mengelola transaksi.
    Route::middleware('role:admin,finance')->group(function () {

        // Menampilkan formulir tambah transaksi.
        Route::get('/transactions/create', [TransactionController::class, 'create'])
            ->name('transactions.create');

        // Menyimpan transaksi baru.
        Route::post('/transactions', [TransactionController::class, 'store'])
            ->name('transactions.store');

        // Menampilkan formulir edit transaksi.
        Route::get('/transactions/{transaction}/edit', [TransactionController::class, 'edit'])
            ->name('transactions.edit');

        // Memperbarui transaksi.
        Route::put('/transactions/{transaction}', [TransactionController::class, 'update'])
            ->name('transactions.update');

        // Menghapus transaksi.
        Route::delete('/transactions/{transaction}', [TransactionController::class, 'destroy'])
            ->name('transactions.destroy');

    // ==========================================
    // MODUL TRANSAKSI
    // ==========================================

    // Menampilkan laporan keuangan untuk semua pengguna yang sudah login.
    Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');
    });

    // ==========================================
    // MODUL LAPORAN
    // ==========================================

    // Halaman khusus Admin dan Finance.
    Route::middleware('role:admin,finance')->group(function () {

        Route::get('/finance', function () {
            return 'Halaman khusus Finance';
        })->name('finance.index');
    });

    Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])
    ->name('reports.pdf');

});
