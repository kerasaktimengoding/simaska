<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicInputController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/riwayat-santunan/{deathReport}', [HomeController::class, 'deathDetail'])->name('death.detail');
Route::get('/dokumen/{document}/unduh', [HomeController::class, 'downloadDocument'])->name('document.download');

Route::prefix('input')->name('input.')->group(function () {
    Route::get('/', [PublicInputController::class, 'index'])->name('index');
    Route::post('/household', [PublicInputController::class, 'storeHouseholdMember'])->name('household');
    Route::post('/payment', [PublicInputController::class, 'storePayment'])->name('payment');
    Route::post('/death-report', [PublicInputController::class, 'storeDeathReport'])->name('death');
    Route::post('/announcement', [PublicInputController::class, 'storeAnnouncement'])->name('announcement');
});
