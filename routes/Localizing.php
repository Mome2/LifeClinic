<?php
//routes/Localizing.php

use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\LocaleSwitchController;
use App\Http\Controllers\LocaleRedirectController;
use App\Http\Controllers\ContactPageController;
use Illuminate\Support\Facades\Route;

// Localized routes.
Route::prefix('{locale}')
    ->name('localized.')
    ->where(['locale' => implode('|', array_keys(config('localization.languages'))),])
    ->group(function () {
        Route::post('/switchLocale', LocaleSwitchController::class)->name('locale.switch');
        Route::get('/', HomePageController::class)->name('home');
        Route::redirect('/home', '/')->name('home.redirect');
        Route::redirect('/index', '/')->name('index.redirect');
        Route::view('/about', 'public.about')->name('pages.about');
        Route::view('/services', 'public.services')->name('pages.services');
        Route::view('/doctors', 'public.doctors')->name('pages.doctors');
        Route::view('/prices', 'public.prices')->name('pages.prices');
        Route::view('/gallery', 'public.gallery')->name('pages.gallery');
        Route::view('/privacy', 'public.privacy')->name('pages.privacy');
        Route::view('/terms', 'public.terms')->name('pages.terms');
        Route::get('/contact', ContactPageController::class)->name('pages.contact');
        Route::post('/contact', [ContactMessageController::class, 'store'])
            ->middleware('throttle:5,1')
            ->name('contact.store');
        require __DIR__ . '/web.php';
    });


// Catch unprefixed URLs.
Route::fallback(LocaleRedirectController::class)
    ->name('localized.fallback');
