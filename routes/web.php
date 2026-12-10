<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\SurveiController;

Route::view('/skm', 'skm.home')->name('home');
Route::view('/', 'home')->name('home');

Route::post('/skm/check', [HomeController::class, 'index'])
    ->name('skm.check');

// Login
Route::view('/login', 'login')->name('login');
Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');
Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// Survei
Route::view('/survei', 'survei')->name('survei');
Route::post('/survei', [SurveiController::class, 'store'])
    ->name('survei.store');