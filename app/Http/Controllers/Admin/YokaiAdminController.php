<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Danger;
use App\Models\Pays;
use App\Models\Yokai;
use App\Services\RestCountriesService;
use App\Services\WikipediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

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
        $donnees = $request->validate($this->regles());
        unset($donnees['image']);

        if ($request->hasFile('image')) {
            $donnees['image_url'] = $this->enregistrerImage($request);
        }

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
        unset($donnees['image']);

        $ancienne = null;
        if ($request->hasFile('image')) {
            $ancienne = $yokai->image_url;
            $donnees['image_url'] = $this->enregistrerImage($request);
        }

        $yokai->update($donnees);
        $this->supprimerImage($ancienne);

        return redirect()
            ->route('admin.yokais.index')
            ->with('succes', 'Yōkai modifié.');
    }

    // Supprime le yōkai et son image uploadée
    public function destroy(Yokai $yokai): RedirectResponse
    {
        $image = $yokai->image_url;

        $yokai->delete();
        $this->supprimerImage($image);

        return redirect()
            ->route('admin.yokais.index')
            ->with('succes', 'Yōkai supprimé.');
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
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    private function enregistrerImage(Request $request): string
    {
        $chemin = $request->file('image')->store('yokais', 'public');

        if ($chemin === false) {
            abort(500, "L'image n'a pas pu être enregistrée.");
        }

        return '/storage/' . $chemin;
    }

    // Ne supprime que les images uploadées (pas celles de public/images)
    private function supprimerImage(?string $url): void
    {
        if ($url && Str::startsWith($url, '/storage/yokais/')) {
            Storage::disk('public')->delete(Str::after($url, '/storage/'));
        }
    }
}
