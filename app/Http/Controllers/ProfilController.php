<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function show()
    {
        $u = Auth::user();

        if ($u->role === 'ADMIN') {
            return view('profil.show', [
                'utilisateur' => $u,
                'stats' => (object) ['nb' => 0, 'note' => null],
                'objetsLoues' => 0,
                'historique' => collect(),
                'nbUtilisateurs' => \App\Models\Utilisateur::count(),
                'nbCategories' => \App\Models\Categorie::count(),
                'nbAnnonces' => \App\Models\Annonce::where('statut', 'ACTIVE')->count(),
            ]);
        }

        if ($u->role === 'PARTENAIRE') {
            $avis = DB::table('avis')
                ->join('reservation', 'avis.id_reservation', '=', 'reservation.id_reservation')
                ->join('annonce', 'reservation.id_annonce', '=', 'annonce.id_annonce')
                ->join('objet', 'annonce.id_objet', '=', 'objet.id_objet')
                ->where('objet.id_proprietaire', $u->id_utilisateur)
                ->where('avis.type_evaluation', 'CLIENT_VERS_PARTENAIRE');
        } else {
            $avis = DB::table('avis')
                ->join('reservation', 'avis.id_reservation', '=', 'reservation.id_reservation')
                ->where('reservation.id_client', $u->id_utilisateur)
                ->where('avis.type_evaluation', 'PARTENAIRE_VERS_CLIENT');
        }

        $stats = $avis->where('avis.est_visible', true)
            ->selectRaw('AVG(avis.note_sympathie) as note, COUNT(*) as nb')
            ->first();

        $objetsLoues = DB::table('reservation')
            ->where('id_client', $u->id_utilisateur)
            ->where('statut', 'TERMINEE')
            ->count();

        // Historique : 3 dernières réservations
        $historique = DB::table('reservation')
            ->join('annonce', 'reservation.id_annonce', '=', 'annonce.id_annonce')
            ->where('reservation.id_client', $u->id_utilisateur)
            ->orderByDesc('reservation.date_reservation')
            ->limit(3)
            ->select(
                'annonce.titre',
                'reservation.date_debut',
                'reservation.date_fin',
                'reservation.statut'
            )
            ->get();

        return view('profil.show', [
            'utilisateur' => $u,
            'stats' => $stats,
            'objetsLoues' => $objetsLoues,
            'historique' => $historique,
        ]);
    }

    public function edit()
    {
        return view('profil.edit', [
            'utilisateur' => Auth::user()
        ]);
    }

    public function update(Request $request)
    {
        $u = Auth::user();

        $data = $request->validate([
            'nom' => 'required|string|max:100',
            'prenom' => 'required|string|max:100',
            'email' => 'required|email:rfc,dns|max:150|unique:utilisateur,email,' . $u->id_utilisateur . ',id_utilisateur',
            'telephone' => 'nullable|string|max:20',
            'ville' => 'nullable|string|max:100',
            'adresse' => 'nullable|string|max:255',
        ]);

        $u->update($data);

        return redirect()
            ->route('profil.show')
            ->with('succes', 'Profil mis à jour.');
    }

    public function updatePassword(Request $request)
    {
        $u = Auth::user();

        $request->validate([
            'ancien_mot_de_passe' => 'required',
            'mot_de_passe' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->ancien_mot_de_passe, $u->mot_de_passe)) {
            return back()->withErrors([
                'ancien_mot_de_passe' => 'Ancien mot de passe incorrect.'
            ]);
        }

        $u->mot_de_passe = Hash::make($request->mot_de_passe);
        $u->save();

        return redirect()
            ->route('profil.show')
            ->with('succes', 'Mot de passe modifié.');
    }
}
