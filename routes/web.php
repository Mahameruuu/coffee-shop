<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TransactionHistoryController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/transaksi', [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('/transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::get('/riwayat-transaksi', [TransactionHistoryController::class, 'index'])->name('riwayat-transaksi.index');
    Route::get('/riwayat-transaksi/{transaksi}', [TransactionHistoryController::class, 'show'])->name('riwayat-transaksi.show');
    Route::get('/riwayat-transaksi/{transaksi}/receipt', [TransactionHistoryController::class, 'receipt'])->name('riwayat-transaksi.receipt');

    Route::middleware('role:admin')->group(function () {
        Route::resource('kasir', KasirController::class)->except('show');
        Route::resource('member', MemberController::class)->except('show');
        Route::resource('menu', MenuController::class)->except('show');
        Route::resource('users', UserController::class)->except('show');
        Route::put('/users/{user}/password', [UserController::class, 'updatePassword'])->name('users.password.update');

        Route::get('/laporan/harian', [ReportController::class, 'daily'])->name('reports.daily');
        Route::get('/laporan/bulanan', [ReportController::class, 'monthly'])->name('reports.monthly');
        Route::get('/laporan/tahunan', [ReportController::class, 'yearly'])->name('reports.yearly');
        Route::get('/laporan/{type}/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
        Route::get('/laporan/{type}/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
