<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\Categorie;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Annonces actives avec la note moyenne de l'objet (avis visibles)
        $base = Annonce::query()
            ->select('annonce.*')
            ->addSelect(['note_moyenne' => DB::table('avis')
                ->join('reservation', 'avis.id_reservation', '=', 'reservation.id_reservation')
                ->whereColumn('reservation.id_annonce', 'annonce.id_annonce')
                ->where('avis.est_visible', true)
                ->selectRaw('AVG(avis.note_objet)')])
            ->with('objet.photos')
            ->where('statut', 'ACTIVE');

        // Annonces premium en cours
        $premium = (clone $base)
            ->whereHas('premiums', function ($q) {
                $q->where('statut', 'ACTIVE')->where('date_fin', '>=', now());
            })
            ->limit(3)
            ->get();

        // Dernières annonces publiées
        $dernieres = (clone $base)
            ->orderByDesc('date_publication')
            ->limit(4)
            ->get();

        $categories = Categorie::all();

        return view('home', compact('premium', 'dernieres', 'categories'));
    }
}