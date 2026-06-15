<?php

use App\Http\Controllers\Admin\MataKuliahController;
use App\Http\Controllers\Admin\ProdiController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KaprodiPengajuanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TuPengajuanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect()->route('dashboard') : redirect()->route('login');
})->name('starter');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::patch('/notifikasi/{notifikasi}/read', [NotifikasiController::class, 'read'])->name('notifikasi.read');

    Route::middleware('role:mahasiswa')->group(function () {
        Route::resource('pengajuan', PengajuanController::class)->only(['index', 'create', 'store', 'show']);
        Route::get('/pengajuan/{pengajuan}/download', [PengajuanController::class, 'download'])->name('pengajuan.download');
        Route::get('/pengajuan/{pengajuan}/print', [PengajuanController::class, 'print'])->name('pengajuan.print');
    });

    Route::prefix('kaprodi')->name('kaprodi.')->middleware('role:kaprodi')->group(function () {
        Route::get('/pengajuan', [KaprodiPengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/{pengajuan}', [KaprodiPengajuanController::class, 'show'])->name('pengajuan.show');
        Route::patch('/pengajuan/{pengajuan}/review', [KaprodiPengajuanController::class, 'review'])->name('pengajuan.review');
    });

    Route::prefix('tu')->name('tu.')->middleware('role:manajer_operasional,tata_usaha')->group(function () {
        Route::get('/pengajuan', [TuPengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/{pengajuan}', [TuPengajuanController::class, 'show'])->name('pengajuan.show');
        Route::post('/pengajuan/{pengajuan}/upload', [TuPengajuanController::class, 'upload'])->name('pengajuan.upload');
        Route::patch('/pengajuan/{pengajuan}/generate', [TuPengajuanController::class, 'generate'])->name('pengajuan.generate');
    });

    Route::prefix('admin')->name('admin.')->middleware('role:manajer_operasional')->group(function () {
        Route::resource('user', AdminUserController::class)->except(['show']);
        Route::resource('prodi', ProdiController::class)->except(['show']);
        Route::resource('matkul', MataKuliahController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';

