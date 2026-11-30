<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/login', [LoginController::class, 'show'])
    ->name('login');
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.proses');
Route::get('/register', [RegisterController::class, 'show'])
    ->name('register');
Route::post('/register', [RegisterController::class, 'register'])
    ->name('register.proses');
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');
Route::middleware('auth')->group(function () {
Route::get('/buku', [BukuController::class, 'index'])
    ->name('buku.index');
Route::middleware('can:kelola-buku')->group(function () {
Route::resource('buku', BukuController::class)
    ->except(['index', 'show']);

    });

});
