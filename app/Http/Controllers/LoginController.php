<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    // Affiche le formulaire
    public function show(): View
    {
        return view('login');
    }

    // Traite le formulaire (validation, puis connexion)
    public function login(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($donnees)) {
            $request->session()->regenerate();

            // Admin : back-office, utilisateur normal : liste publique
            if (Auth::user()->role?->nom === 'admin') {
                return redirect()->route('admin.yokais.index');
            }

            return redirect()->route('yokais.index');
        }

        return back()
            ->withErrors(['email' => 'Identifiants invalides.'])
            ->onlyInput('email');
    }

    // Déconnexion
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('yokais.index');
    }
}
