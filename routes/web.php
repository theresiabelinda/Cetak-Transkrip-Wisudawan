<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SarjanaController;
use App\Http\Controllers\MagisterController;
use App\Http\Controllers\DoktorController;
use App\Http\Controllers\TranskripController;
use App\Http\Controllers\TranskripMagisterController;
use App\Http\Controllers\TranskripDoktorController;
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
    Route::get('/{id}/surat', [SarjanaController::class, 'cetakSurat'])->name('surat');
    Route::post('/{id}/transkrip/store-batch', [TranskripController::class, 'storeBatch'])
        ->name('transkrip.store-batch');

    Route::get('/{id}/cetak-sementara', [SarjanaController::class, 'cetakSementara'])->name('cetakSementara');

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
    Route::get('/{id}/surat', [MagisterController::class, 'cetakSurat'])->name('surat');
    Route::post('/{id}/transkrip/store-batch', [TranskripMagisterController::class, 'storeBatch'])
        ->name('transkrip.store-batch');

    Route::get('/{magister_id}/transkrip', [TranskripMagisterController::class, 'index'])->name('transkrip.index');
    Route::post('/{magister_id}/transkrip', [TranskripMagisterController::class, 'store'])->name('transkrip.store');
    Route::delete('/{magister_id}/transkrip/{matakuliah_id}', [TranskripMagisterController::class, 'destroy'])->name('transkrip.destroy');
});

// Group Utama Doktor
Route::prefix('doktor')->name('doktor.')->group(function () {
    Route::get('/', [DoktorController::class, 'index'])->name('index');
    Route::post('/', [DoktorController::class, 'store'])->name('store');
    Route::get('/{id}', [DoktorController::class, 'show'])->name('show');
    Route::put('/{id}', [DoktorController::class, 'update'])->name('update');
    Route::delete('/{id}', [DoktorController::class, 'destroy'])->name('destroy');
    Route::put('/{id}/detail', [DoktorController::class, 'updateDetail'])->name('updateDetail');
    Route::get('/{id}/cetak', [DoktorController::class, 'cetak'])->name('cetak');
    Route::get('/{id}/surat', [DoktorController::class, 'cetakSurat'])->name('surat');
    Route::post('/{id}/transkrip/store-batch', [TranskripDoktorController::class, 'storeBatch'])
        ->name('transkrip.store-batch');

    Route::get('/{doktor_id}/transkrip', [TranskripDoktorController::class, 'index'])->name('transkrip.index');
    Route::post('/{doktor_id}/transkrip', [TranskripDoktorController::class, 'store'])->name('transkrip.store');
    Route::delete('/{doktor_id}/transkrip/{matakuliah_id}', [TranskripDoktorController::class, 'destroy'])->name('transkrip.destroy');
});

Route::resource('matakuliah-master', MatakuliahMasterController::class)->names([
    'index'   => 'matakuliah-master.index',
    'store'   => 'matakuliah-master.store',
    'destroy' => 'matakuliah-master.destroy',
]);
