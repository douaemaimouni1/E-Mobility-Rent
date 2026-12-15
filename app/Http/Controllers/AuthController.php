<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nom'          => 'required|string|max:100',
            'prenom'       => 'required|string|max:100',
            'email' => 'required|email:rfc,dns|max:150|unique:utilisateur,email',
            'mot_de_passe' => 'required|string|min:8|confirmed',
            'telephone'    => 'nullable|string|max:20',
            'ville'        => 'nullable|string|max:100',
            'role'         => 'required|in:CLIENT,PARTENAIRE',
        ]);

        $data['mot_de_passe'] = Hash::make($data['mot_de_passe']);

        $utilisateur = Utilisateur::create($data);

        
        $request->session()->put('2fa_user_id', $utilisateur->id_utilisateur);
        TwoFactorController::envoyerCode($utilisateur);

        return redirect()->route('2fa.show');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'        => 'required|email',
            'mot_de_passe' => 'required',
            [
           'email.email'  => 'Adresse email invalide.',
           'email.unique' => 'Cette adresse est déjà utilisée.',
]
        ]);

        $utilisateur = Utilisateur::where('email', $credentials['email'])->first();

        if ($utilisateur
            && $utilisateur->compte_actif
            && Hash::check($credentials['mot_de_passe'], $utilisateur->mot_de_passe)) {

            $request->session()->put('2fa_user_id', $utilisateur->id_utilisateur);

            
            if (!TwoFactorController::envoyerCode($utilisateur)) {
                $request->session()->forget('2fa_user_id');
                return back()
                    ->withErrors(['email' => 'Nombre maximum de codes atteint. Réessayez dans 15 minutes.'])
                    ->onlyInput('email');
            }

            return redirect()->route('2fa.show');
        }

        return back()->withErrors(['email' => 'Email ou mot de passe incorrect.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}