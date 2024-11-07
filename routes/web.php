<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PeriodeController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlternatifController;
use App\Http\Controllers\HasilPerhitunganController;
use App\Http\Controllers\SubKriteriaController;
use App\Http\Controllers\PerbandinganKriteriaController;
use App\Http\Controllers\PerbandinganSubKriteriaController;

Route::group(['middleware' => 'guest'], function() {
    Route::get('/', [UserController::class, 'index'])->name('/');
    Route::post('/login', [UserController::class, 'login'])->name('login');
});

Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function() {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::resource('/periode', PeriodeController::class)->except('show');
    Route::resource('/alternatif', AlternatifController::class)->except('show');
    Route::get('/alternatif/kriteria/{alternatif?}', [AlternatifController::class, 'kriteria'])->name('alternatif.kriteria');
    Route::post('/alternatif/kriteria', [AlternatifController::class, 'kriteria_store'])->name('alternatif.kriteria.store');
    Route::resource('/kriteria', KriteriaController::class)->parameters(['kriteria' => 'kriteria'])->except('show');
    Route::resource('/subkriteria', SubKriteriaController::class)->parameters(['subkriteria' => 'subkriteria'])->except('show');

    /** Perhitungan AHP */
    Route::resource('/perbandingan-kriteria', PerbandinganKriteriaController::class)->parameters(['perbandingan-kriteria' => 'perbandingan-kriteria'])->only(['index', 'store']);
    Route::resource('/perbandingan-sub-kriteria', PerbandinganSubKriteriaController::class)->only(['index', 'store']);
    Route::get('/perbandingan-sub-kriteria/{id}/html', [PerbandinganSubKriteriaController::class, 'getPerbandinganSubKriteriaHTML']);
    Route::get('/matriks-perbandingan-sub-kriteria/{id}/html', [PerbandinganSubKriteriaController::class, 'getMatriksPerbandinganSubKriteriaHTML']);
    Route::get('/matriks-nilai-sub-kriteria/{id}/html', [PerbandinganSubKriteriaController::class, 'getMatriksNilaiSubKriteriaHTML']);
    Route::get('/penjumlahan-baris/{id}/html', [PerbandinganSubKriteriaController::class, 'getMatriksPenjumlahanSetiapBarisHTML']);
    Route::get('/rasio-konsistensi/{id}/html', [PerbandinganSubKriteriaController::class, 'getRasioKonsistensiHTML']);
    
    /** Hasil Perhitungan */
    Route::get('/hasil-perhitungan', [HasilPerhitunganController::class, 'index'])->name('hasil-perhitungan');
    Route::get('/hasil-perhitungan/periode/{periode_id}', [HasilPerhitunganController::class, 'hasil_perhitungan_per_periode'])->name('hasil-perhitungan-per-periode');

    Route::get('/password', [UserController::class, 'password'])->name('password.index');
    Route::put('/password', [UserController::class, 'password_update'])->name('password.update');
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');
});