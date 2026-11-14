<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class WikipediaService
{
    private const URL = 'https://fr.wikipedia.org/api/rest_v1/page/summary/';
    private const USER_AGENT = 'Yokaipedia/1.0 (projet scolaire ESIG; https://github.com/esig-jura/Yokaipedia)';

    // Résumé d'un article Wikipédia à partir de son titre exact, ou null
    public function resume(?string $titre): ?array
    {
        if (! $titre) {
            return null;
        }

        // Une réponse réussie est gardée un jour. Un échec (null) n'est pas gardé.
        return Cache::remember('wikipedia.' . md5($titre), now()->addDay(), function () use ($titre) {
            try {
                $reponse = Http::withHeaders(['User-Agent' => self::USER_AGENT])
                    ->timeout(3)
                    ->get(self::URL . rawurlencode(str_replace(' ', '_', $titre)));
            } catch (Throwable $e) {
                return null;
            }

            if (! $reponse->successful()) {
                return null;
            }

            $donnees = $reponse->json();

            // Une page d'homonymie n'est pas un vrai résumé
            if (($donnees['type'] ?? null) === 'disambiguation') {
                return null;
            }

            return [
                'titre' => $donnees['title'] ?? $titre,
                'description' => $donnees['description'] ?? null,
                'extrait' => $donnees['extract'] ?? null,
                'miniature' => $donnees['thumbnail']['source'] ?? null,
                'url' => $donnees['content_urls']['desktop']['page'] ?? null,
                'licence' => 'Wikipédia, CC BY-SA',
            ];
        });
    }
}
