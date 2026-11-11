<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Yokai;
use App\Models\Danger;
use App\Models\Pays;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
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
            'pays_id' => ['required', 'exists:pays,id'],
            'danger_id' => ['required', 'exists:dangers,id'],
        ]);

        Yokai::create($donnees);

        return redirect()
            ->route('admin.yokais.index')
            ->with('success', 'Yōkai créé avec succès !');
    }

    // Affiche le formulaire de modification
    public function edit(Yokai $yokai): View
    {
        return view('admin.yokais.edit', [
            'yokai' => $yokai,
            'listePays' => Pays::orderBy('nom')->get(),
            'dangers' => Danger::orderBy('niveau')->get(),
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
