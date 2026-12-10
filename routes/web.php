<?php

use App\Http\Controllers\LokaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LokaController::class, 'landing'])->name('home');
Route::get('/tentang', [LokaController::class, 'about'])->name('about');
Route::view('/kebijakan-privasi', 'legal', ['title' => 'Kebijakan Privasi'])->name('privacy');
Route::view('/syarat-ketentuan', 'legal', ['title' => 'Syarat dan Ketentuan'])->name('terms');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LokaController::class, 'login'])->name('login');
    Route::post('/login', [LokaController::class, 'authenticate'])->name('login.submit');
    Route::get('/register', [LokaController::class, 'register'])->name('register');
    Route::post('/register', [LokaController::class, 'storeUser'])->name('register.submit');
    Route::get('/lupa-password', [LokaController::class, 'forgot'])->name('password.request');
    Route::post('/lupa-password', [LokaController::class, 'sendReset'])->name('password.email');
    Route::get('/reset-password/{token}', [LokaController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [LokaController::class, 'resetPassword'])->name('password.update');
});
Route::post('/logout', [LokaController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('dashboard')->middleware('auth')->name('dashboard.')->group(function () {
    Route::get('/', [LokaController::class, 'dashboard'])->name('home');
    Route::get('/budaya', [LokaController::class, 'catalog'])->name('culture');
    Route::get('/budaya/{slug}', [LokaController::class, 'detail'])->name('detail');
    Route::get('/tanya', [LokaController::class, 'chat'])->name('chat');
    Route::post('/tanya', [LokaController::class, 'ask'])->middleware('throttle:5,1')->name('ask');
    Route::get('/kontribusi', [LokaController::class, 'contribute'])->name('contribute');
    Route::post('/kontribusi', [LokaController::class, 'submitContribution'])->name('contribute.submit');
    Route::get('/profil', [LokaController::class, 'profile'])->name('profile');
    Route::patch('/profil', [LokaController::class, 'updateProfile'])->name('profile.update');
    Route::get('/media/kontribusi/{contribution}', [LokaController::class, 'contributionImage'])->name('media.contribution');
});
Route::prefix('admin')->middleware(['auth', 'can:moderate'])->name('admin.')->group(function () {
    Route::get('/', [LokaController::class, 'admin'])->name('home');
    Route::patch('/kontribusi/{contribution}', [LokaController::class, 'review'])->name('review');
});
