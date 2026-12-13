<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\Reservation;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\DB;

class PartenaireController extends Controller
{
    public function show($id)
    {
        $partenaire = Utilisateur::where('role', 'PARTENAIRE')->findOrFail($id);

        $reservationsPartenaire = Reservation::whereHas(
            'annonce.objet',
            fn($q) => $q->where('id_proprietaire', $partenaire->id_utilisateur)
        )->select('id_reservation');

        $avisQuery = DB::table('avis')
            ->whereIn('avis.id_reservation', $reservationsPartenaire)
            ->where('avis.type_evaluation', 'CLIENT_VERS_PARTENAIRE')
            ->where('avis.est_visible', true);

        $stats = (clone $avisQuery)
            ->selectRaw('AVG(COALESCE(avis.note_objet, avis.note_sympathie)) as note, COUNT(*) as nb')
            ->first();

        $avis = (clone $avisQuery)
            ->join('utilisateur', 'avis.id_auteur', '=', 'utilisateur.id_utilisateur')
            ->orderByDesc('avis.date_evaluation')
            ->limit(10)
            ->select('avis.*', 'utilisateur.prenom', 'utilisateur.nom')
            ->get();

        $objetsLoues = Reservation::where('statut', 'TERMINEE')
            ->whereHas(
                'annonce.objet',
                fn($q) => $q->where('id_proprietaire', $partenaire->id_utilisateur)
            )
            ->count();

        $u = auth()->user();
        $voitTout = $u && ($u->role === 'ADMIN' || (int) $u->id_utilisateur === (int) $partenaire->id_utilisateur);

        $annonces = Annonce::query()
            ->when(
                $voitTout,
                fn($q) => $q->where('statut', 'ACTIVE'),
                fn($q) => $q->disponible()
            )
            ->whereHas(
                'objet',
                fn($q) => $q->where('id_proprietaire', $partenaire->id_utilisateur)
            )
            ->orderByDesc('id_annonce')
            ->get();

        return view('partenaires.show', compact('partenaire', 'stats', 'avis', 'objetsLoues', 'annonces'));
    }
}
