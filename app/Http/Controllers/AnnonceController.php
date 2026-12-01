<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AnnonceController extends Controller
{
    public function show($id)
    {
        $annonce = Annonce::with(['objet.photos', 'objet.categorie', 'objet.proprietaire', 'objet.vehicule'])
            ->where('statut', 'ACTIVE')
            ->findOrFail($id);

        $proprio = $annonce->objet->proprietaire;

        // Avis visibles sur cette annonce
        $avis = DB::table('avis')
            ->join('reservation', 'avis.id_reservation', '=', 'reservation.id_reservation')
            ->join('utilisateur', 'avis.id_auteur', '=', 'utilisateur.id_utilisateur')
            ->where('reservation.id_annonce', $annonce->id_annonce)
            ->where('avis.est_visible', true)
            ->where('avis.type_evaluation', 'CLIENT_VERS_PARTENAIRE')
            ->select('avis.*', 'utilisateur.prenom', 'utilisateur.nom')
            ->orderByDesc('avis.date_evaluation')
            ->get();

        // Statistiques du propriétaire (tous ses objets)
        $statsProprio = DB::table('avis')
            ->join('reservation', 'avis.id_reservation', '=', 'reservation.id_reservation')
            ->join('annonce', 'reservation.id_annonce', '=', 'annonce.id_annonce')
            ->join('objet', 'annonce.id_objet', '=', 'objet.id_objet')
            ->where('objet.id_proprietaire', $proprio->id_utilisateur)
            ->where('avis.est_visible', true)
            ->where('avis.type_evaluation', 'CLIENT_VERS_PARTENAIRE')
            ->selectRaw('AVG(avis.note_sympathie) as note, COUNT(*) as nb')
            ->first();

        $objetsLoues = DB::table('reservation')
            ->join('annonce', 'reservation.id_annonce', '=', 'annonce.id_annonce')
            ->join('objet', 'annonce.id_objet', '=', 'objet.id_objet')
            ->where('objet.id_proprietaire', $proprio->id_utilisateur)
            ->where('reservation.statut', 'TERMINEE')
            ->count();

        // Objets similaires (même catégorie)
        $similaires = Annonce::with('objet.photos')
            ->where('statut', 'ACTIVE')
            ->where('id_annonce', '!=', $annonce->id_annonce)
            ->whereHas('objet', fn ($q) => $q->where('id_categorie', $annonce->objet->id_categorie))
            ->limit(3)
            ->get();

        // Calendrier : jours déjà réservés
        $joursReserves = [];
        $reservations = $annonce->reservations()->whereIn('statut', ['CONFIRMEE', 'EN_COURS'])->get();
        foreach ($reservations as $r) {
            $d = Carbon::parse($r->date_debut);
            $fin = Carbon::parse($r->date_fin);
            while ($d->lte($fin)) {
                $joursReserves[] = $d->toDateString();
                $d->addDay();
            }
        }

        $dispoDebut = Carbon::parse($annonce->date_debut_disponibilite);
        $mois = Carbon::now()->startOfMonth()->max($dispoDebut->copy()->startOfMonth());

        return view('annonces.show', compact(
            'annonce', 'avis', 'statsProprio', 'objetsLoues',
            'similaires', 'joursReserves', 'mois'
        ));
    }
}