<?php

use App\Http\Controllers\AuthContoller;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register',[AuthContoller::class, 'registerForm'])->name('registerform');
Route::post('/register',[AuthContoller::class, 'register'])->name('register');

Route::get('/login',[AuthContoller::class, 'loginForm'])->name('loginform');
Route::post('/login',[AuthContoller::class, 'login'])->name('login');

Route::get('/logout',[AuthContoller::class, 'logout'])->name('logout');

Route::get('/dashboard',[DashboardController::class, 'dashboard'])->middleware('authcheck')->name('dashboard');
Route::post('/csvfile',[DashboardController::class, 'csvfileUpload'])->middleware('authcheck')->name('csvfile');
