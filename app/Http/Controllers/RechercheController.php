<?php

namespace App\Http\Controllers;

use App\Http\Requests\RechercheYokaiRequest;
use App\Models\Pays;
use App\Models\Yokai;
use App\Models\Danger;
use Illuminate\View\View;
use Illuminate\Http\Request;

class RechercheController extends Controller
{
    // Page de recherche : même logique de filtre que l'API (scopeRecherche)
    public function index(RechercheYokaiRequest $request): View
    {
        $filtres = $request->validated();

        return view('recherche', [
            'yokais' => Yokai::with(['pays', 'danger'])
                ->recherche($filtres)
                ->paginate(6)
                ->withQueryString(),
            'listePays' => Pays::orderBy('nom')->get(),
            'dangers' => Danger::orderBy('niveau')->get(),
            'filtres' => $filtres,
        ]);
    }
}
