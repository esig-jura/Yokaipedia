<?php

namespace App\Http\Controllers;

use App\Models\Yokai;
use App\Http\Requests\RechercheYokaiRequest;
use Illuminate\View\View;

class YokaiController extends Controller
{
    public function index(): View
    {
        return view('yokai', [
            'yokais' => Yokai::with(['pays', 'danger'])->get(),
        ]);
    }

    public function show(string $id): View
    {
        return view('detail', [
            'yokai' => Yokai::with(['pays', 'danger'])->findOrFail($id),
        ]);
    }
}
