<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Afficher le formulaire d'inscription
    public function showRegister()
    {
        return view('auth.register');
    }

    // Enregistrer un nouvel utilisateur
    public function register(Request $request)
    {
        $data = $request->validate([
            'nom'          => 'required|string|max:100',
            'prenom'       => 'required|string|max:100',
            'email'        => 'required|email|max:150|unique:utilisateur,email',
            'mot_de_passe' => 'required|string|min:8|confirmed',
            'telephone'    => 'nullable|string|max:20',
            'ville'        => 'nullable|string|max:100',
            'role'         => 'required|in:CLIENT,PARTENAIRE',
        ]);

        $data['mot_de_passe'] = Hash::make($data['mot_de_passe']);

        $utilisateur = Utilisateur::create($data);

        Auth::login($utilisateur);

        return redirect('/');
    }

    // Afficher le formulaire de connexion
    public function showLogin()
    {
        return view('auth.login');
    }

    // Connecter l'utilisateur
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'        => 'required|email',
            'mot_de_passe' => 'required',
        ]);

        $utilisateur = Utilisateur::where('email', $credentials['email'])->first();

        if ($utilisateur
            && $utilisateur->compte_actif
            && Hash::check($credentials['mot_de_passe'], $utilisateur->mot_de_passe)) {
            Auth::login($utilisateur);
            $request->session()->regenerate();
            return redirect('/');
        }

        return back()->withErrors(['email' => 'Email ou mot de passe incorrect.'])->onlyInput('email');
    }

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}