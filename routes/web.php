<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\peminjamanController;
use App\Http\Controllers\Auth\LoginRegisterController;  

Route::controller(LoginRegisterController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::get('/register', 'register')->name('register');
    Route::post('/store', 'store')->name('store');
    Route::post('/authenticate', 'authenticate')->name('authenticate');
    Route::get('/home', 'home')->name('home');
    Route::get('/logout', 'logout')->name('logout');
});


// resource untuk buku
Route::resource('buku', BukuController::class);
Route::resource('peminjaman', PeminjamanController::class);
