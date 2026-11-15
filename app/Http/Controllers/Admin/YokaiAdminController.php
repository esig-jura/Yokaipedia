<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Yokai;
use App\Models\Danger;
use App\Models\Pays;
use App\Services\RestCountriesService;
use App\Services\WikipediaService;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class YokaiAdminController extends Controller
{
    // Liste paginée des yōkais avec leur pays, leur danger et le drapeau du pays
    public function index(RestCountriesService $restCountries): View
    {
        $yokais = Yokai::with(['pays', 'danger'])->orderBy('id')->paginate(10);

        // Un seul appel (ou une lecture du cache) par code pays distinct
        $drapeaux = [];
        foreach ($yokais as $yokai) {
            $code = $yokai->pays?->code;

            if ($code && !array_key_exists($code, $drapeaux)) {
                $drapeaux[$code] = $restCountries->urlDrapeau($code);
            }
        }

        return view('admin.yokais.index', compact('yokais', 'drapeaux'));
    }

    // Affiche le formulaire de création d'un yōkai
    public function create(): View
    {
        return view('admin.yokais.create', [
            'listePays' => Pays::orderBy('nom')->get(),
            'dangers' => Danger::orderBy('niveau')->get(),
        ]);
    }

    // Stocke un nouveau yōkai
    public function store(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'faiblesse' => ['nullable', 'string'],
            'wikipedia_titre' => ['nullable', 'string', 'max:255'],
            'pays_id' => ['required', 'exists:pays,id'],
            'danger_id' => ['required', 'exists:dangers,id'],
        ]);

        Yokai::create($donnees);

        return redirect()
            ->route('admin.yokais.index')
            ->with('succes', 'Yōkai créé avec succès !');
    }

    // Affiche le formulaire de modification, avec un aperçu de l'article Wikipédia
    public function edit(Yokai $yokai, WikipediaService $wikipedia): View
    {
        return view('admin.yokais.edit', [
            'yokai' => $yokai,
            'listePays' => Pays::orderBy('nom')->get(),
            'dangers' => Danger::orderBy('niveau')->get(),
            'wikipedia' => $wikipedia->resume($yokai->wikipedia_titre),
        ]);
    }

// Valide puis met à jour le yōkai
    public function update(Request $request, Yokai $yokai): RedirectResponse
    {
        $donnees = $request->validate($this->regles());

        $yokai->update($donnees);

        return redirect()
            ->route('admin.yokais.index')
            ->with('succes', 'Yōkai modifié.');
    }

// Règles de validation communes à l'ajout et à la modification
    private function regles(): array
    {
        return [
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'faiblesse' => ['nullable', 'string'],
            'wikipedia_titre' => ['nullable', 'string', 'max:255'],
            'pays_id' => ['required', 'exists:pays,id'],
            'danger_id' => ['required', 'exists:dangers,id'],
        ];
    }
    // Supprime le yōkai
    public function destroy(Yokai $yokai): RedirectResponse
    {
        $yokai->delete();

        return redirect()
            ->route('admin.yokais.index')
            ->with('succes', 'Yōkai supprimé.');
    }
}
