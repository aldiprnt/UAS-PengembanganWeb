<?php

use App\Http\Controllers\BiodataControllerWeda;
use App\Http\Controllers\AldiController;
use App\Http\Controllers\DwiController;
use App\Http\Controllers\PortofolioWedaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/biodata', [BiodataControllerWeda::class, 'index'])->name('biodata.index');
Route::get('/aldi', [AldiController::class, 'index'])->name('aldi.index');
Route::get('/dwi', [DwiController::class, 'index'])->name('dwi.index');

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