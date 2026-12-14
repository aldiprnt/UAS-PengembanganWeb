<?php

use App\Http\Controllers\AldiController;
use App\Http\Controllers\AntrianKlinikController;
use App\Http\Controllers\BiodataControllerWeda;
use App\Http\Controllers\DwiController;
use App\Http\Controllers\PortofolioWedaController;
use Illuminate\Support\Facades\Route;

// Dashboard klinik (halaman awal)
Route::get('/', [AntrianKlinikController::class, 'dashboard'])->name('beranda');

Route::get('/biodata', [BiodataControllerWeda::class, 'index'])->name('biodata.index');

// Punya Aldi & Dwi
Route::resource('/aldi', AldiController::class);
Route::resource('/dwi', DwiController::class);

// CRUD Portofolio (Weda) — tabel tb_biodata_weda
Route::prefix('biodata/portofolio')
    ->name('portofolio.')
    ->controller(PortofolioWedaController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/tambah', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('/{portofolio}/ubah', 'edit')->name('edit');
        Route::put('/{portofolio}', 'update')->name('update');
        Route::delete('/{portofolio}', 'destroy')->name('destroy');
    });

// Antrian Klinik
Route::prefix('antrian')
    ->name('antrian.')
    ->controller(AntrianKlinikController::class)
    ->group(function () {
        Route::get('/ambil/{layanan}', 'ambil')->whereIn('layanan', ['konsultasi', 'store'])->name('ambil');
        Route::post('/', 'simpan')->name('simpan');
        Route::get('/tiket/{antrian}', 'tiket')->name('tiket');

        // Halaman petugas
        Route::get('/kelola', 'kelola')->name('kelola');
        Route::post('/kelola/{layanan}/panggil', 'panggil')->whereIn('layanan', ['konsultasi', 'store'])->name('panggil');
        Route::patch('/kelola/{antrian}/selesai', 'selesai')->name('selesai');
    });