<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use Illuminate\Http\Request;

class UtilisateurController extends Controller
{
    public function index(Request $request)
    {
        $q = Utilisateur::query();

        if ($request->filled('role')) {
            $q->where('role', $request->role);
        }
        if ($request->filled('q')) {
            $mot = '%' . $request->q . '%';
            $q->where(function ($w) use ($mot) {
                $w->where('nom', 'like', $mot)
                  ->orWhere('prenom', 'like', $mot)
                  ->orWhere('email', 'like', $mot);
            });
        }

        $utilisateurs = $q->orderByDesc('date_inscription')->paginate(15)->withQueryString();

        return view('admin.utilisateurs.index', compact('utilisateurs'));
    }

    // Bloquer / débloquer un compte
    public function toggleStatut($id)
    {
        $u = Utilisateur::findOrFail($id);

        if ($u->id_utilisateur === auth()->id()) {
            return back()->withErrors(['utilisateur' => 'Vous ne pouvez pas bloquer votre propre compte.']);
        }

        $u->compte_actif = !$u->compte_actif;
        $u->save();

        return back()->with('succes', $u->compte_actif ? 'Compte débloqué.' : 'Compte bloqué.');
    }

    public function destroy($id)
    {
        $u = Utilisateur::findOrFail($id);

        if ($u->id_utilisateur === auth()->id()) {
            return back()->withErrors(['utilisateur' => 'Vous ne pouvez pas supprimer votre propre compte.']);
        }

        try {
            $u->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->withErrors(['utilisateur' => 'Suppression impossible : ce compte a des objets, réservations ou avis. Bloquez-le à la place.']);
        }

        return back()->with('succes', 'Compte supprimé.');
    }
}