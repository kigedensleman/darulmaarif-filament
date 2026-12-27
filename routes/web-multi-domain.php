<?php

use App\Http\Controllers\FoundationController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\UnitSiteController;
use Illuminate\Support\Facades\Route;

Route::middleware('site.unit')->group(function () {
    Route::get('/portal-preview', [UnitSiteController::class, 'home'])->name('preview.home');
});

Route::domain('darulmaarif.biz.id')->middleware('site.unit')->group(function () {
    Route::get('/', [FoundationController::class, 'home'])->name('foundation.home');
    Route::get('/unit', [FoundationController::class, 'units'])->name('foundation.units');
    Route::get('/halaman/{slug}', [UnitSiteController::class, 'page'])->name('foundation.page');
    Route::get('/berita', [UnitSiteController::class, 'posts'])->name('foundation.posts');
    Route::get('/berita/{slug}', [UnitSiteController::class, 'postShow'])->name('foundation.post.show');
    Route::get('/galeri', [UnitSiteController::class, 'gallery'])->name('foundation.gallery');
    Route::get('/ppdb', [PpdbController::class, 'create'])->name('foundation.ppdb');
    Route::post('/ppdb', [PpdbController::class, 'store'])->name('foundation.ppdb.store');
    Route::get('/kontak', [UnitSiteController::class, 'contactForm'])->name('foundation.contact');
    Route::post('/kontak', [UnitSiteController::class, 'contactStore'])->name('foundation.contact.store');
});

Route::domain('{subdomain}.darulmaarif.biz.id')
    ->whereIn('subdomain', ['paud', 'mdtu', 'mts'])
    ->middleware('site.unit')
    ->group(function () {
        Route::get('/', [UnitSiteController::class, 'home'])->name('unit.home');
        Route::get('/profil/{slug}', [UnitSiteController::class, 'page'])->name('unit.page');
        Route::get('/berita', [UnitSiteController::class, 'posts'])->name('unit.posts');
        Route::get('/berita/{slug}', [UnitSiteController::class, 'postShow'])->name('unit.post.show');
        Route::get('/galeri', [UnitSiteController::class, 'gallery'])->name('unit.gallery');
        Route::get('/ppdb', [PpdbController::class, 'create'])->name('unit.ppdb');
        Route::post('/ppdb', [PpdbController::class, 'store'])->name('unit.ppdb.store');
        Route::get('/kontak', [UnitSiteController::class, 'contactForm'])->name('unit.contact');
        Route::post('/kontak', [UnitSiteController::class, 'contactStore'])->name('unit.contact.store');
    });
