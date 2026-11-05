<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\YokaiController;
use App\Http\Controllers\LoginController;

Route::get('/yokais', [YokaiController::class, 'index'])->name('yokais.index');
Route::get('/yokais/{id}', [YokaiController::class, 'show'])->name('yokais.show');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
