<?php

use Illuminate\Support\Facades\Route;

Route::get('/yokais', function () {
    $datas = \App\Models\Yokai::all();
    return $datas;
});
