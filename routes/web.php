<?php

use App\Http\Controllers\YokaiController;
use Illuminate\Support\Facades\Route;

Route::get('/yokais', [YokaiController::class, 'index'])->name('yokais.index');
Route::get('/yokais/{id}', [YokaiController::class, 'show'])->name('yokais.show');
