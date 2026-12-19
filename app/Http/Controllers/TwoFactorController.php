<?php

namespace App\Http\Controllers;

use App\Mail\CodeVerificationMail;
use App\Models\Code2fa;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class TwoFactorController extends Controller
{
    const MAX_ENVOIS     = 5;
    const DUREE_SECONDES = 60;
    const BLOCAGE_MIN    = 15;

    private static function cle($id): string
    {
        return '2fa_envois_' . $id;
    }

    public static function envoisFaits($id): int
    {
        return (int) Cache::get(self::cle($id), 0);
    }

    public static function envoyerCode(Utilisateur $u): bool
    {
        if (self::envoisFaits($u->id_utilisateur) >= self::MAX_ENVOIS) {
            return false;
        }

        Code2fa::where('id_utilisateur', $u->id_utilisateur)
            ->whereNull('date_utilisation')->delete();

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        Code2fa::create([
            'id_utilisateur'    => $u->id_utilisateur,
            'code_hash'         => Hash::make($code),
            'date_expiration'   => now()->addSeconds(self::DUREE_SECONDES),
            'nombre_tentatives' => 0,
        ]);

        $n = self::envoisFaits($u->id_utilisateur) + 1;
        Cache::put(self::cle($u->id_utilisateur), $n, now()->addMinutes(self::BLOCAGE_MIN));

        Mail::to($u->email)->send(new CodeVerificationMail($code, $u->prenom));

        return true;
    }

    private function masquer(string $email): string
    {
        [$local, $domaine] = explode('@', $email);
        return substr($local, 0, 1) . '***@' . $domaine;
    }

    private function codeActif($id)
    {
        return Code2fa::where('id_utilisateur', $id)
            ->whereNull('date_utilisation')->orderByDesc('id_code')->first();
    }

    public function show(Request $request)
    {
        $id = $request->session()->get('2fa_user_id');
        if (!$id) {
            return redirect()->route('login');
        }

        $u = Utilisateur::findOrFail($id);
        $enreg = $this->codeActif($id);
        $faits = self::envoisFaits($id);

        return view('auth.verification', [
            'emailMasque' => $this->masquer($u->email),
            'restantes'   => max(0, self::MAX_ENVOIS - $faits),
            'expireDans'  => $enreg ? (int) max(0, now()->diffInSeconds($enreg->date_expiration, false)) : 0,
            'bloque'      => $faits >= self::MAX_ENVOIS && (!$enreg || now()->gt($enreg->date_expiration)),
        ]);
    }

    public function verify(Request $request)
    {
        $request->validate(['code' => 'required|digits:6']);

        $id = $request->session()->get('2fa_user_id');
        if (!$id) {
            return redirect()->route('login');
        }

        $enreg = $this->codeActif($id);

        if (!$enreg || now()->gt($enreg->date_expiration)) {
            return back()->withErrors(['code' => 'Code expiré. Cliquez sur « Renvoyer un nouveau code ».']);
        }

        if (!Hash::check($request->code, $enreg->code_hash)) {
            return back()->withErrors(['code' => 'Code incorrect.']);
        }

        $enreg->update(['date_utilisation' => now()]);
        Cache::forget(self::cle($id));
     //connecte l'utilisateur
        Auth::loginUsingId($id);

        $request->session()->forget('2fa_user_id');
        $request->session()->regenerate();

        return Auth::user()->role === 'ADMIN'
            ? redirect()->route('admin.dashboard')
            : redirect()->intended(route('home'));
    }

    public function renvoyer(Request $request)
    {
        $id = $request->session()->get('2fa_user_id');
        if (!$id) {
            return redirect()->route('login');
        }

        if (!self::envoyerCode(Utilisateur::findOrFail($id))) {
            return back()->withErrors(['code' => 'Nombre maximum de codes atteint. Réessayez dans ' . self::BLOCAGE_MIN . ' minutes.']);
        }

        return back()->with('succes', 'Un nouveau code a été envoyé.');
    }
}
