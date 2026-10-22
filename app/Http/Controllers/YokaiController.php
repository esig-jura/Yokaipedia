<?php

namespace App\Http\Controllers;

use App\Models\Yokai;
use Illuminate\View\View;

class YokaiController extends Controller
{
    public function index(): View
    {
        return view('yokai.liste', [
            'yokais' => Yokai::all(),
        ]);
    }

    public function show(string $id): View
    {
        return view('yokai.detail', [
            'yokai' => Yokai::findOrFail($id),
        ]);
    }
}
