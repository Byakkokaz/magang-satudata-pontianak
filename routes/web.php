<?php

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DatasetController;
use App\Http\Controllers\OpdController;
use App\Http\Controllers\VisualisasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::get('/dataset', [DatasetController::class, 'index'])->name('dataset.index');
Route::get('/dataset/{slug}', [DatasetController::class, 'show'])->name('dataset.show');

Route::get('/perangkat-daerah', [OpdController::class, 'index'])->name('opd.index');
Route::get('/visualisasi', [VisualisasiController::class, 'index'])->name('visualisasi');
