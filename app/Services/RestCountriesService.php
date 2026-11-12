<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class RestCountriesService
{
    public function urlDrapeau(?string $code): ?string
    {
        if (!$code) {
            return null;
        }

        $code = strtoupper($code);
        $cle = "restcountries.drapeau.$code";

        // Cache : évite de rappeler l'API à chaque affichage
        if ($url = Cache::get($cle)) {
            return $url;
        }

        try {
            $response = Http::withToken(config('services.restcountries.key'))
                ->timeout(5)
                ->get(config('services.restcountries.url') . "/codes.alpha_2/$code");
        } catch (ConnectionException $e) {
            Log::warning("restcountries injoignable : " . $e->getMessage());
            return null;
        }

        // Vérification du statut
        if ($response->failed()) {
            Log::warning("restcountries erreur {$response->status()} pour $code");
            return null;
        }

        // Traitement : on accepte un objet ou un tableau d'un élément
        $url = $response->json('data.objects.0.flag.url_png');

        if ($url) {
            Cache::put($cle, $url, now()->addDay());
        }

        return $url;
    }
}
