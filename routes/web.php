<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\YokaiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Admin\YokaiController as AdminYokaiController;
use App\Http\Middleware\EstAdmin;

Route::get('/yokais', [YokaiController::class, 'index'])->name('yokais.index');
Route::get('/yokais/{id}', [YokaiController::class, 'show'])->name('yokais.show');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Back-office : réservé aux admins connectés
Route::middleware(['auth', EstAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/yokais', [AdminYokaiController::class, 'index'])->name('yokais.index');
        Route::get('/yokais/create', [AdminYokaiController::class, 'create'])->name('yokais.create');
        Route::post('/yokais', [AdminYokaiController::class, 'store'])->name('yokais.store');
        Route::get('/yokais/{yokai}/edit', [AdminYokaiController::class, 'edit'])->name('yokais.edit');
        Route::put('/yokais/{yokai}', [AdminYokaiController::class, 'update'])->name('yokais.update');
        Route::delete('/yokais/{yokai}', [AdminYokaiController::class, 'destroy'])->name('yokais.destroy');
    });
