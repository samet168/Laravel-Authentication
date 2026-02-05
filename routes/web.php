<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('auth.processLogin');
Route::get('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/register/process', [AuthController::class, 'processRegister'])->name('auth.processRegister');
Route::get('/index', [AuthController::class, 'index'])->name('auth.index');
Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');

