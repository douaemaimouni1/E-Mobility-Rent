<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    public function show($id)
    {
        $client = Utilisateur::where('role', 'CLIENT')->findOrFail($id);

        // Avis visibles laissés par les partenaires sur ce client
        $avisQuery = DB::table('avis')
            ->join('reservation', 'avis.id_reservation', '=', 'reservation.id_reservation')
            ->where('reservation.id_client', $client->id_utilisateur)
            ->where('avis.type_evaluation', 'PARTENAIRE_VERS_CLIENT')
            ->where('avis.est_visible', true);

        $stats = (clone $avisQuery)
            ->selectRaw('AVG(avis.note_sympathie) as note, COUNT(*) as nb')
            ->first();

        $avis = (clone $avisQuery)
            ->join('utilisateur', 'avis.id_auteur', '=', 'utilisateur.id_utilisateur')
            ->orderByDesc('avis.date_evaluation')
            ->limit(5)
            ->select('avis.*', 'utilisateur.prenom', 'utilisateur.nom')
            ->get();

        $objetsLoues = DB::table('reservation')
            ->where('id_client', $client->id_utilisateur)
            ->where('statut', 'TERMINEE')
            ->count();

        return view('clients.show', compact('client', 'stats', 'avis', 'objetsLoues'));
    }
}