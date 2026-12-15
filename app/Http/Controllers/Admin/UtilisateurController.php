<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use App\Services\NotificationService;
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
    public function toggleStatut($id, NotificationService $notifications)
    {
        $u = Utilisateur::findOrFail($id);
        if ($u->role === 'ADMIN') {
        abort(404);
         }

        if ($u->id_utilisateur === auth()->id()) {
            return back()->withErrors(['utilisateur' => 'Vous ne pouvez pas bloquer votre propre compte.']);
        }

        $u->compte_actif = !$u->compte_actif;
        $u->save();

        $this->prevenir($u, $notifications);

        return back()->with('succes', $u->compte_actif ? 'Compte débloqué.' : 'Compte bloqué.');
    }

    private function prevenir(Utilisateur $u, NotificationService $notifications): void
    {
        $titre = $u->compte_actif ? 'Compte réactivé' : 'Compte désactivé';
        $contenu = $u->compte_actif
            ? 'Votre compte a été réactivé par l\'administrateur. Vous pouvez de nouveau vous connecter.'
            : 'Votre compte a été désactivé par l\'administrateur. Vous ne pouvez plus vous connecter.';

        $notifications->creer($u->id_utilisateur, $titre, $contenu, 'SYSTEME');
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


        public function show($id)
    {
        $u = Utilisateur::findOrFail($id);

        $annonces = DB::table('annonce')
            ->join('objet', 'annonce.id_objet', '=', 'objet.id_objet')
            ->where('objet.id_proprietaire', $u->id_utilisateur)
            ->orderByDesc('annonce.date_publication')
            ->select('annonce.id_annonce', 'annonce.titre', 'annonce.ville', 'annonce.prix_jour', 'annonce.statut')
            ->get();

        $reservationsClient = DB::table('reservation')
            ->join('annonce', 'reservation.id_annonce', '=', 'annonce.id_annonce')
            ->where('reservation.id_client', $u->id_utilisateur)
            ->orderByDesc('reservation.date_reservation')
            ->select('annonce.titre', 'reservation.date_debut', 'reservation.date_fin', 'reservation.montant_total', 'reservation.statut')
            ->get();

        $reservationsRecues = DB::table('reservation')
            ->join('annonce', 'reservation.id_annonce', '=', 'annonce.id_annonce')
            ->join('objet', 'annonce.id_objet', '=', 'objet.id_objet')
            ->where('objet.id_proprietaire', $u->id_utilisateur)
            ->orderByDesc('reservation.date_reservation')
            ->select('annonce.titre', 'reservation.date_debut', 'reservation.date_fin', 'reservation.statut')
            ->get();

        $avisDonnes = DB::table('avis')
            ->where('id_auteur', $u->id_utilisateur)
            ->orderByDesc('date_evaluation')
            ->get();

        $avisRecus = DB::table('avis')
            ->join('reservation', 'avis.id_reservation', '=', 'reservation.id_reservation')
            ->join('annonce', 'reservation.id_annonce', '=', 'annonce.id_annonce')
            ->join('objet', 'annonce.id_objet', '=', 'objet.id_objet')
            ->where(function ($q) use ($u) {
                $q->where(function ($w) use ($u) {
                    $w->where('avis.type_evaluation', 'CLIENT_VERS_PARTENAIRE')
                      ->where('objet.id_proprietaire', $u->id_utilisateur);
                })->orWhere(function ($w) use ($u) {
                    $w->where('avis.type_evaluation', 'PARTENAIRE_VERS_CLIENT')
                      ->where('reservation.id_client', $u->id_utilisateur);
                });
            })
            ->orderByDesc('avis.date_evaluation')
            ->select('avis.*')
            ->get();

        return view('admin.utilisateurs.show', compact(
            'u', 'annonces', 'reservationsClient', 'reservationsRecues', 'avisDonnes', 'avisRecus'
        ));
    }
}