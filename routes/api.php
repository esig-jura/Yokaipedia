<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\YokaiApiController;
use App\Http\Middleware\EstAdmin;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes de l'API interne (préfixe /api)
|--------------------------------------------------------------------------
*/

// Routes publiques ---------------------------------------------------------

// Connexion : renvoie un token si l'email et le mot de passe sont valides
Route::post('/login', [AuthController::class, 'login']);

// Liste de tous les yōkais (publique)
Route::get('/yokai', function () {
    return \App\Models\Yokai::with('pays')->get();
});

// Recherche, filtre et tri des yōkais (publique)
Route::get('/yokai/recherche', [YokaiApiController::class, 'recherche']);

// Fiche d'un yōkai avec résumé Wikipédia (publique)
Route::get('/yokai/{yokai}', [YokaiApiController::class, 'show'])->whereNumber('yokai');

// Routes protégées : il faut un token valide (en-tête Authorization: Bearer ...)
Route::middleware('auth:sanctum')->group(function () {
    // Utilisateur connecté, avec son rôle
    Route::get('/user', function (Request $request) {
        return $request->user()->load('role');
    });

    // Déconnexion : supprime le token utilisé
    Route::post('/logout', [AuthController::class, 'logout']);
});

// Routes réservées aux administrateurs --------------------------------------
Route::middleware(['auth:sanctum', EstAdmin::class])->group(function () {
    Route::post('/yokai', [YokaiApiController::class, 'store']);
    Route::put('/yokai/{id}', [YokaiApiController::class, 'update']);
    Route::delete('/yokai/{id}', [YokaiApiController::class, 'destroy']);
});


