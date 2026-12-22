<?php
//routes/web.php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\PasswordChangeController;
use App\Http\Controllers\FallbackRedirectController;
use App\Http\Controllers\Localization\LocaleSwitchingController;
use App\Http\Controllers\Public\POST\AppointmentRequestController as PublicAppointmentRequestController;
use App\Http\Controllers\Public\POST\ContactMessageController as PublicContactMessageController;
use App\Http\Controllers\Public\GET\HomePageController as PublicHomePageController;
use App\Http\Controllers\Public\GET\AboutPageController as PublicAboutPageController;
use App\Http\Controllers\Public\GET\ServicesPageController as PublicServicesPageController;
use App\Http\Controllers\Public\GET\DoctorsPageController as PublicDoctorsPageController;
use App\Http\Controllers\Public\GET\GallaryPageController as PublicGallaryPageController;
use App\Http\Controllers\Public\GET\PrivacyPageController as PublicPrivacyPageController;
use App\Http\Controllers\Public\GET\TermsPageController as PublicTermsPageController;
use App\Http\Controllers\Public\GET\ContactPageController as PublicContactPageController;
use App\Livewire\AppHomePage;
use App\Livewire\Patients\Index as PatientsIndexPage;
use App\Models\Patient;
use Illuminate\Support\Facades\Route;

Route::prefix('{locale}')
    ->where(['locale' => implode('|', array_keys(config('localization.languages'))),])
    ->group(function () {

        Route::name('public.')->group(function () {
            Route::get('/', PublicHomePageController::class)->name('home');
            Route::get('/about',  PublicAboutPageController::class)->name('about');
            Route::get('/services',  PublicServicesPageController::class)->name('services');
            Route::get('/doctors',  PublicDoctorsPageController::class)->name('doctors');
            Route::get('/gallery',  PublicGallaryPageController::class)->name('gallery');
            Route::get('/privacy',  PublicPrivacyPageController::class)->name('privacy');
            Route::get('/terms',  PublicTermsPageController::class)->name('terms');
            Route::get('/contact', PublicContactPageController::class)->name('contact');
        });

        Route::post('/contact-request', PublicContactMessageController::class)->middleware('throttle:5,1')->name('contact.store');
        Route::post('/appointment-request', PublicAppointmentRequestController::class)->middleware('throttle:5,1')->name('appointment.store');

        Route::middleware('guest')->group(function () {
            Route::view('/login', 'auth.login');
            Route::post('/login', LoginController::class)->name('login');
        });

        Route::middleware(['auth', 'FixAuthURLs'])->prefix('app')->group(function () {
            Route::get('/', AppHomePage::class)->name('app');
            Route::get('/patients', PatientsIndexPage::class)->name('app.patients.index')->can('viewAny', Patient::class);

            Route::view('/change-password', 'auth.change-password')->name('password.change');
            Route::post('/change-password', PasswordChangeController::class)->name('password.update');
            Route::post('/logout', LogoutController::class)->name('logout');
        });

        Route::redirect('/home', '/')->name('home.redirect');
        Route::redirect('/index', '/')->name('index.redirect');
    });

Route::post('/locale-switcher', LocaleSwitchingController::class)->name('locale.switcher');
Route::fallback(FallbackRedirectController::class)->name('fallback');
