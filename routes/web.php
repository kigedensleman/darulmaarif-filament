<?php

use App\Http\Controllers\FoundationController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\UnitSiteController;
use App\Services\SmartPortalClient;
use Illuminate\Support\Facades\Route;

Route::middleware('site.unit')->get('/', function (SmartPortalClient $smart) {
    if (app('currentUnit')->scope === 'foundation') {
        return app(FoundationController::class)->home($smart);
    }

    return app(UnitSiteController::class)->home($smart);
})->name('local.home');

Route::middleware('site.unit')->get('/unit', [FoundationController::class, 'units'])->name('local.units');
Route::middleware('site.unit')->get('/berita', [UnitSiteController::class, 'posts'])->name('local.posts');
Route::middleware('site.unit')->get('/berita/{slug}', [UnitSiteController::class, 'postShow'])->name('local.post.show');
Route::middleware('site.unit')->get('/galeri', [UnitSiteController::class, 'gallery'])->name('local.gallery');
Route::middleware('site.unit')->get('/ppdb', [PpdbController::class, 'create'])->name('local.ppdb');
Route::middleware('site.unit')->post('/ppdb', [PpdbController::class, 'store'])->name('local.ppdb.store');
Route::middleware('site.unit')->get('/kontak', [UnitSiteController::class, 'contactForm'])->name('local.contact');
Route::middleware('site.unit')->post('/kontak', [UnitSiteController::class, 'contactStore'])->name('local.contact.store');
