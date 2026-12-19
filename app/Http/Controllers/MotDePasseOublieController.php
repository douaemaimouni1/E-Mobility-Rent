<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordMail;
use App\Models\Code2fa;
use App\Models\Utilisateur;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class MotDePasseOublieController extends Controller
{
    const VALIDITE_MIN = 30;

    // Formulaire : saisie de l'email
    public function showForm()
    {
        return view('auth.mot-de-passe-oublie');
    }

    public function envoyerLien(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $u = Utilisateur::where('email', $request->email)->first();

        if ($u && $u->compte_actif) {
            $token = Str::random(64);

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $u->email],
                ['token' => Hash::make($token), 'created_at' => now()]
            );

            $lien = route('password.reset', ['token' => $token, 'email' => $u->email]);
            Mail::to($u->email)->send(new ResetPasswordMail($lien, $u->prenom));
        }

        
        return back()->with('succes', 'Si un compte correspond à cette adresse, un email vient d\'être envoyé.');
    }

    public function showReset(Request $request, $token)
    {
        return view('auth.reinitialisation', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    // Enregistre le nouveau mot de passe
    public function reset(Request $request)
    {
        $request->validate([
            'token'        => 'required',
            'email'        => 'required|email',
            'mot_de_passe' => 'required|string|min:8|confirmed',
        ]);

        $erreur = ['email' => 'Lien invalide ou expiré. Refaites une demande.'];

        $enreg = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$enreg
            || now()->gt(Carbon::parse($enreg->created_at)->addMinutes(self::VALIDITE_MIN))
            || !Hash::check($request->token, $enreg->token)) {
            return back()->withErrors($erreur);
        }

        $u = Utilisateur::where('email', $request->email)->first();
        if (!$u || !$u->compte_actif) {
            return back()->withErrors($erreur);
        }

        $u->mot_de_passe = Hash::make($request->mot_de_passe);
        $u->save();

        // Lien à usage unique, et on repart de zéro pour la 2FA
        DB::table('password_reset_tokens')->where('email', $u->email)->delete();
        Code2fa::where('id_utilisateur', $u->id_utilisateur)->delete();
        Cache::forget('2fa_envois_' . $u->id_utilisateur);

        return redirect()->route('login')->with('succes', 'Mot de passe modifié. Vous pouvez vous connecter.');
    }
}