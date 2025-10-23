<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;


Route::get('/', [PageController::class, 'login'])->name('login');
Route::get('/dashboard', [PageController::class, 'dashboard'])->name('dashboard');
Route::get('/pengelolaan', [PageController::class, 'pengelolaan'])->name('pengelolaan');
Route::get('/profile', [PageController::class, 'profile'])->name('profile');
Route::post('/login-process', [PageController::class, 'handleLogin'])->name('login.handle');
Route::get('/logout', [PageController::class, 'logout'])->name('logout');