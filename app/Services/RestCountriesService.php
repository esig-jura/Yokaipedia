<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class RestCountriesService
{
    private const URL = 'https://api.restcountries.com/countries/v5';

    // Renvoie l'URL du drapeau (PNG) d'un pays à partir de son code ISO, ou null
    public function drapeau(?string $code): ?string
    {
        $cle = config('services.restcountries.key');

        if (! $code || ! $cle) {
            return null;
        }

        $code = strtoupper($code);

        // Une réponse réussie est gardée un jour. Un échec (null) n'est pas gardé.
        return Cache::remember("drapeau.$code", now()->addDay(), function () use ($code, $cle) {
            try {
                $reponse = Http::withToken($cle)
                    ->timeout(3)
                    ->get(self::URL . "/codes.alpha_2/$code", [
                        'response_fields' => 'flag.url_png',
                    ]);
            } catch (Throwable $e) {
                return null;
            }

            if (! $reponse->successful()) {
                return null;
            }

            return $reponse->json('data.objects.0.flag.url_png');
        });
    }
}
