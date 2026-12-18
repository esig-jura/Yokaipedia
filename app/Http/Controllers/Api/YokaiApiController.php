<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Yokai;
use App\Http\Requests\RechercheYokaiRequest;
use App\Services\WikipediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class YokaiApiController extends Controller
{
    // Liste de tous les yōkais, avec leur pays (publique)
    public function index(): JsonResponse
    {
        return response()->json(Yokai::with('pays')->get());
    }

    // Création d'un yōkai (admin)
    public function store(Request $request): JsonResponse
    {
        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image_url' => ['nullable', 'url', 'max:255'],
            'faiblesse' => ['nullable', 'string'],
            'pays_id' => ['required', 'exists:pays,id'],
            'danger_id' => ['required', 'exists:dangers,id'],
        ]);

        $yokai = Yokai::create($donnees);

        return response()->json($yokai, 201);
    }

    // Mise à jour d'un yōkai (admin)
    public function update(Request $request, string $id): JsonResponse
    {
        $yokai = Yokai::findOrFail($id);

        $donnees = $request->validate([
            'nom' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'string'],
            'image_url' => ['nullable', 'url', 'max:255'],
            'faiblesse' => ['nullable', 'string'],
            'pays_id' => ['sometimes', 'exists:pays,id'],
            'danger_id' => ['sometimes', 'exists:dangers,id'],
        ]);

        $yokai->update($donnees);

        return response()->json($yokai);
    }

    // Suppression d'un yōkai (admin)
    public function destroy(string $id): Response
    {
        Yokai::findOrFail($id)->delete();

        return response()->noContent();
    }
    // Recherche, filtre et tri (publique) : ?q=...&pays=...&danger=...&tri=...
    public function recherche(RechercheYokaiRequest $request): JsonResponse
    {
        $resultats = Yokai::with(['pays', 'danger'])
            ->recherche($request->validated())
            ->paginate(6)
            ->withQueryString();

        return response()->json($resultats);
    }

    // Fiche d'un yōkai (publique), enrichie d'un résumé Wikipédia
    public function show(Yokai $yokai, WikipediaService $wikipedia): JsonResponse
    {
        $yokai->load(['pays', 'danger']);

        return response()->json([
            ...$yokai->toArray(),
            'wikipedia' => $wikipedia->resume($yokai->wikipedia_titre),
        ]);
    }
}
