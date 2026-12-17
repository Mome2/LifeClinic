<?php
//routes/web.php
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogoutController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login');
    Route::post('/login', LoginController::class)->name('login');
});
Route::middleware(['auth'])->prefix('dashboard')->group(function () {
    Route::view('/', 'app.dashboard')->name('dashboard');
    Route::view('/change-password', 'auth.change-password')->name('password.change');
    Route::post('/change-password', [ProfileController::class, 'UpdatePassword'])->name('password.update');
    Route::post('/logout', LogoutController::class)->name('logout');
});
