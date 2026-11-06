<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Yokai;
use Illuminate\View\View;
use Illuminate\Http\Request;

class YokaiController extends Controller
{
    // Liste paginée des yōkais avec leur pays et leur danger
    public function index(): View
    {
        return view('admin.yokais.index', [
            'yokais' => Yokai::with(['pays', 'danger'])->orderBy('id')->paginate(10),
        ]);
    }
}
