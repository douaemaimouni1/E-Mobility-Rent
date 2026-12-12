<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\Categorie;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Annonces actives avec leurs évaluations
        $base = Annonce::query()
            ->select('annonce.*')
            ->addSelect([
                'note_moyenne' => DB::table('avis')
                    ->join(
                        'reservation',
                        'avis.id_reservation',
                        '=',
                        'reservation.id_reservation'
                    )
                    ->whereColumn(
                        'reservation.id_annonce',
                        'annonce.id_annonce'
                    )
                    ->where('avis.est_visible', true)
                    ->where(
                        'avis.type_evaluation',
                        'CLIENT_VERS_PARTENAIRE'
                    )
                    ->selectRaw('AVG(avis.note_objet)')
            ])
            ->with([
                'objet.photos',
                'objet.categorie'
            ])
            ->where('statut', 'ACTIVE');

        // Annonces premium actuellement actives
        $premium = (clone $base)
            ->whereHas('premiums', function ($q) {
                $q->where('statut', 'ACTIVE')
                    ->where('date_debut', '<=', now())
                    ->where('date_fin', '>=', now());
            })
            ->orderByDesc('date_publication')
            ->limit(3)
            ->get();

        // Les 8 dernières annonces
        $dernieres = (clone $base)
            ->orderByDesc('date_publication')
            ->orderByDesc('id_annonce')
            ->limit(8)
            ->get();

        // Toutes les catégories
        $categories = Categorie::all();

        return view('home', compact(
            'premium',
            'dernieres',
            'categories'
        ));
    }
}