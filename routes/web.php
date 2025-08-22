<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [App\Http\Controllers\AuthController::class, 'register'])->name('register');
Route::post('/register', [App\Http\Controllers\AuthController::class, 'registerPost'])->name('register.post');
Route::get('/dashboard',[App\Http\Controllers\AuthController::class, 'dashboard'])->name('dashboard');
Route::get('/logout',[App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
Route::get('/login',[App\Http\Controllers\AuthController::class, 'login'])->name('login');
Route::post('/login',[App\Http\Controllers\AuthController::class, 'loginPost'])->name('login.post');

