<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\AssesmenController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MinatController;
use App\Http\Controllers\Admin\LombaController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\AsesmenKelolaController;
use App\Http\Controllers\Admin\RekomendasiController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\KriteriaController;
use App\Http\Controllers\Admin\TpkController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/assesmen/cek-nim', [AssesmenController::class, 'cekNim'])->name('assesmen.cek-nim');
Route::get('/assesmen', [AssesmenController::class, 'index'])->name('assesmen');
Route::post('/assesmen', [AssesmenController::class, 'store'])->name('assesmen.store');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout.post');

// ========== LOGIN GOOGLE (SSO) ==========
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('auth.google.callback');
Route::redirect('/dashboard', '/admin/dashboard');

Route::prefix('admin')->name('admin.')->middleware(['ceklogin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/rekomendasi', [RekomendasiController::class, 'index'])->name('rekomendasi');
    Route::get('/rekomendasi/lomba/{id}', [RekomendasiController::class, 'kandidatLomba'])->name('rekomendasi.lomba');

    Route::get('/minat', [MinatController::class, 'index'])->name('minat');
    Route::get('/skill', [SkillController::class, 'index'])->name('skill');
    Route::get('/lomba', [LombaController::class, 'index'])->name('lomba');
    Route::get('/asesmen', [AsesmenKelolaController::class, 'index'])->name('asesmen');
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa');
    Route::get('/mahasiswa/export', [MahasiswaController::class, 'export'])->name('mahasiswa.export');
    Route::get('/mahasiswa/template', [MahasiswaController::class, 'downloadTemplate'])->name('mahasiswa.template');

    Route::middleware(['admin'])->group(function () {
        Route::get('/kriteria', [KriteriaController::class, 'index'])->name('kriteria');
        Route::get('/tpk', [TpkController::class, 'index'])->name('tpk');
        Route::get('/tpk/export', [TpkController::class, 'exportExcel'])->name('tpk.export');
        Route::post('/minat', [MinatController::class, 'store'])->name('minat.store');
        Route::put('/minat/{id}', [MinatController::class, 'update'])->name('minat.update');
        Route::delete('/minat/{id}', [MinatController::class, 'destroy'])->name('minat.destroy');
        Route::post('/minat/{id}/skill', [MinatController::class, 'storeSkill'])->name('minat.skill.store');
        Route::delete('/skill/{id}', [MinatController::class, 'destroySkill'])->name('minat.skill.destroy');

        Route::post('/skill', [SkillController::class, 'store'])->name('skill.store');
        Route::put('/skill/{id}', [SkillController::class, 'update'])->name('skill.update');
        Route::delete('/skill/{id}', [SkillController::class, 'destroy'])->name('skill.destroy');

        Route::post('/lomba', [LombaController::class, 'store'])->name('lomba.store');
        Route::put('/lomba/{id}', [LombaController::class, 'update'])->name('lomba.update');
        Route::delete('/lomba/{id}', [LombaController::class, 'destroy'])->name('lomba.destroy');
        Route::post('/lomba/{id}/cabang', [LombaController::class, 'storeCabang'])->name('lomba.cabang.store');
        Route::put('/lomba/cabang/{idCabang}', [LombaController::class, 'updateCabang'])->name('lomba.cabang.update');
        Route::delete('/lomba/cabang/{idCabang}', [LombaController::class, 'destroyCabang'])->name('lomba.cabang.destroy');

        Route::post('/mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
        Route::post('/mahasiswa/import', [MahasiswaController::class, 'import'])->name('mahasiswa.import');
        Route::put('/mahasiswa/{id}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
        Route::delete('/mahasiswa/{id}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');

        Route::post('/asesmen', [AsesmenKelolaController::class, 'store'])->name('asesmen.store');
        Route::put('/asesmen/{id}', [AsesmenKelolaController::class, 'update'])->name('asesmen.update');
        Route::put('/asesmen/{id}/tutup', [AsesmenKelolaController::class, 'tutup'])->name('asesmen.tutup');
        Route::put('/asesmen/{id}/aktifkan', [AsesmenKelolaController::class, 'aktifkan'])->name('asesmen.aktifkan');
        Route::delete('/asesmen/{id}', [AsesmenKelolaController::class, 'destroy'])->name('asesmen.destroy');
        Route::put('/kriteria/{id}', [KriteriaController::class, 'update'])->name('kriteria.update');
        Route::post('/tpk/save-weights', [TpkController::class, 'saveWeights'])->name('tpk.save_weights');
    });
});