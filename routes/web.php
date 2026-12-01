<?php

use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\ReportController as AdminReportControllerAlias;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/** 公開画面：トップ（バグ報告フォーム）。誰でも投稿できる。 */
Route::get('/', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/create', [ReportController::class, 'create'])->name('reports.create');
Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');

/**
 * 管理画面：開発者ログイン必須。未ログインのアクセスは
 * auth ミドルウェアがログインページへリダイレクトする。
 * ログイン画面は Laravel Breeze が提供する（routes/auth.php）。
 */
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminReportControllerAlias::class, 'index'])->name('dashboard');
    Route::get('/reports', [AdminReportController::class, 'index'])->name('reports.index');
    Route::patch('/reports/{report}', [AdminReportControllerAlias::class, 'update'])->name('reports.update');
    Route::patch('/reports/{report}/status', [AdminReportController::class, 'updateStatus'])->name('reports.updateStatus');
    Route::delete('/reports/{report}', [AdminReportControllerAlias::class, 'destroy'])->name('reports.destroy');
});

// Breeze の /dashboard は管理画面へ案内する
Route::get('/dashboard', fn () => redirect()->route('admin.dashboard'))
    ->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
