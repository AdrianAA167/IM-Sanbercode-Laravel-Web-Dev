<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormController;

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
