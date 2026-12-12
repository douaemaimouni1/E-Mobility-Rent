<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Annonce;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'utilisateurs' => Utilisateur::count(),
            'clients'      => Utilisateur::where('role', 'CLIENT')->count(),
            'partenaires'  => Utilisateur::where('role', 'PARTENAIRE')->count(),
            'annonces'     => Annonce::where('statut', 'ACTIVE')->count(),
            'en_cours'     => DB::table('reservation')->whereIn('statut', ['CONFIRMEE', 'EN_COURS'])->count(),
            'bloques'      => Utilisateur::where('compte_actif', false)->count(),
        ];

        $reservations = DB::table('reservation')
            ->join('utilisateur', 'reservation.id_client', '=', 'utilisateur.id_utilisateur')
            ->join('annonce', 'reservation.id_annonce', '=', 'annonce.id_annonce')
            ->orderByDesc('reservation.date_reservation')
            ->limit(5)
            ->select('utilisateur.prenom', 'utilisateur.nom', 'annonce.titre',
                     'reservation.date_debut', 'reservation.date_fin', 'reservation.statut')
            ->get();

        return view('admin.dashboard', compact('stats', 'reservations'));
    }
}