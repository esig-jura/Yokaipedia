<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\YokaiController;

Route::get('/yokais', [YokaiController::class, 'index'])->name('yokais.index');
Route::get('/yokais/{id}', [YokaiController::class, 'show'])->name('yokais.show');
