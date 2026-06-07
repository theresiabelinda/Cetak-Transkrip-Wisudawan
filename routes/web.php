<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SarjanaController;
use App\Http\Controllers\MagisterController;
use App\Http\Controllers\TranskripController;
use App\Http\Controllers\MatakuliahMasterController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin', [DashboardController::class, 'index'])->name('dashboard.index');

// Group Utama Sarjana
Route::prefix('sarjana')->name('sarjana.')->group(function () {
    Route::get('/', [SarjanaController::class, 'index'])->name('index');
    Route::post('/', [SarjanaController::class, 'store'])->name('store');
    Route::get('/{id}', [SarjanaController::class, 'show'])->name('show');
    Route::put('/{id}', [SarjanaController::class, 'update'])->name('update');
    Route::delete('/{id}', [SarjanaController::class, 'destroy'])->name('destroy');
    Route::put('/{id}/detail', [SarjanaController::class, 'updateDetail'])->name('updateDetail');
    Route::get('/{id}/cetak', [SarjanaController::class, 'cetak'])->name('cetak');

    Route::get('/{sarjana_id}/transkrip', [TranskripController::class, 'index'])->name('transkrip.index');
    Route::post('/{sarjana_id}/transkrip', [TranskripController::class, 'store'])->name('transkrip.store');
    Route::delete('/{sarjana_id}/transkrip/{matakuliah_id}', [TranskripController::class, 'destroy'])->name('transkrip.destroy');
});

// Group Utama Magister
Route::prefix('magister')->name('magister.')->group(function () {
    Route::get('/', [MagisterController::class, 'index'])->name('index');
    Route::post('/', [MagisterController::class, 'store'])->name('store');
    Route::get('/{id}', [MagisterController::class, 'show'])->name('show');
    Route::put('/{id}', [MagisterController::class, 'update'])->name('update');
    Route::delete('/{id}', [MagisterController::class, 'destroy'])->name('destroy');
    Route::put('/{id}/detail', [MagisterController::class, 'updateDetail'])->name('updateDetail');
    Route::get('/{id}/cetak', [MagisterController::class, 'cetak'])->name('cetak');

    Route::get('/{magister_id}/transkrip', [MagisterController::class, 'index'])->name('transkrip.index');
    Route::post('/{magister_id}/transkrip', [MagisterController::class, 'store'])->name('transkrip.store');
    Route::delete('/{magister_id}/transkrip/{matakuliah_id}', [MagisterController::class, 'destroy'])->name('transkrip.destroy');
});

Route::resource('matakuliah-master', MatakuliahMasterController::class)->names([
    'index'   => 'matakuliah-master.index',
    'store'   => 'matakuliah-master.store',
    'destroy' => 'matakuliah-master.destroy',
]);
