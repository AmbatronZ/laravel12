<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\TermConditionController;

// ── Public
Route::get('/', [AboutController::class, 'index'])->name('about');
Route::get('/about', [AboutController::class, 'index'])->name('about.page');

// ── Admin Panel
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', fn() => redirect()->route('admin.partners.index'));
    Route::resource('partners', PartnerController::class);
});

// --- Terms & Conditions API 
Route::prefix('admin')->name('admin.')->group(function () {

    Route::resource('terms', TermConditionController::class);

});