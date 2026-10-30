<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Liste de tous les yōkais (publique)
Route::get('/yokai', function () {
    return \App\Models\Yokai::all();
});

// Connexion : renvoie un token si l'email et le mot de passe sont valides
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées : il faut un token valide (en-tête Authorization: Bearer ...)
Route::middleware('auth:sanctum')->group(function () {
    // Utilisateur connecté, avec son rôle
    Route::get('/user', function (Request $request) {
        return $request->user()->load('role');
    });

    // Déconnexion : supprime le token utilisé
    Route::post('/logout', [AuthController::class, 'logout']);
});
