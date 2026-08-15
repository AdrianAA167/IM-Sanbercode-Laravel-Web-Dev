<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\CategoryController;
/*
|--------------------------------------------------------------------------
| Web Routes - Tugas 12
|--------------------------------------------------------------------------
| 1. Home     -> ditangani DashboardController
| 2. Register -> ditangani FormController (tampilkan form)
| 3. Welcome  -> ditangani FormController (proses submit form)
*/

Route::get('/', [DashboardController::class, 'index'])->name('home');

Route::get('/register', [FormController::class, 'register'])->name('register');

Route::post('/welcome', [FormController::class, 'welcome'])->name('welcome');

Route::resource('category', CategoryController::class);