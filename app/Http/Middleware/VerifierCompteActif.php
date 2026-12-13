<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifierCompteActif
{
    public function handle(Request $request, Closure $next)
    {
        $u = $request->user();

        if (!$u || $u->compte_actif) {
            return $next($request);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $message = 'Votre compte a été désactivé par l\'administrateur.';

        if ($request->expectsJson()) {
            $request->session()->flash('errors', (new \Illuminate\Support\ViewErrorBag)->put(
                'default',
                new \Illuminate\Support\MessageBag(['email' => $message])
            ));

            return response()->json(['redirection' => route('login')], 401);
        }

        return redirect()->route('login')->withErrors(['email' => $message]);
    }
}
