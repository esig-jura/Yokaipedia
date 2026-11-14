<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\YokaiController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RechercheController;
use App\Http\Controllers\Admin\YokaiAdminController;
use App\Http\Middleware\EstAdmin;

Route::get('/yokais', [YokaiController::class, 'index'])->name('yokais.index');
Route::get('/yokais/{id}', [YokaiController::class, 'show'])->name('yokais.show');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Page de recherche (publique)
Route::get('/recherche', [RechercheController::class, 'index'])->name('recherche');

// Back-office : réservé aux admins connectés
Route::middleware(['auth', EstAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/yokais', [YokaiAdminController::class, 'index'])->name('yokais.index');
        Route::get('/yokais/create', [YokaiAdminController::class, 'create'])->name('yokais.create');
        Route::post('/yokais', [YokaiAdminController::class, 'store'])->name('yokais.store');
        Route::get('/yokais/{yokai}/edit', [YokaiAdminController::class, 'edit'])->name('yokais.edit');
        Route::put('/yokais/{yokai}', [YokaiAdminController::class, 'update'])->name('yokais.update');
        Route::delete('/yokais/{yokai}', [YokaiAdminController::class, 'destroy'])->name('yokais.destroy');
    });
