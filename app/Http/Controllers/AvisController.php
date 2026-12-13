<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Reservation;
use App\Services\EvaluationService;
use Illuminate\Http\Request;

class AvisController extends Controller
{
    public function __construct(private EvaluationService $service)
    {
    }

    public function index(Request $request)
    {
        $u = $request->user();

        $reservations = Reservation::with(['annonce.objet', 'client'])
            ->whereIn('statut', ['CONFIRMEE', 'EN_COURS', 'TERMINEE'])
            ->whereDate('date_fin', '<', today())
            ->where(function ($q) use ($u) {
                $q->where('id_client', $u->id_utilisateur)
                    ->orWhereHas('annonce.objet', fn($o) => $o->where('id_proprietaire', $u->id_utilisateur));
            })
            ->orderByDesc('date_fin')
            ->get();

        $avis = Avis::whereIn('id_reservation', $reservations->pluck('id_reservation'))
            ->get()->groupBy('id_reservation');

        $lignes = $reservations->map(function ($r) use ($u, $avis) {
            $type = $this->service->typePour($r, $u);
            $liste = $avis->get($r->id_reservation, collect());

            return (object) [
                'reservation' => $r,
                'type' => $type,
                'mon_avis' => $liste->firstWhere('type_evaluation', $type),
                'avis_autre' => $liste->first(fn($a) => $a->type_evaluation !== $type && $a->est_visible),
            ];
        });

        return view('avis.index', compact('lignes'));
    }

    public function create(Request $request, int $id)
    {
        $reservation = Reservation::with(['annonce.objet.proprietaire', 'annonce.objet.categorie', 'client'])
            ->findOrFail($id);
        [$type, $autre] = $this->contexte($request, $reservation);

        $categorie = $reservation->annonce->objet->categorie?->nom;
        $suggestions = $this->service->suggestionsPour($categorie, $type);

        return view('avis.create', compact('reservation', 'type', 'autre', 'categorie', 'suggestions'));
    }

    public function store(Request $request, int $id)
    {
        $reservation = Reservation::with(['annonce.objet.proprietaire', 'client'])->findOrFail($id);
        [$type] = $this->contexte($request, $reservation);

        $data = $request->validate([
            'note_objet' => [$type === 'CLIENT_VERS_PARTENAIRE' ? 'required' : 'nullable', 'integer', 'between:1,5'],
            'note_sympathie' => ['required', 'integer', 'between:1,5'],
            'commentaire' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->service->soumettre($reservation, $request->user(), $data);

        return redirect()->route('avis.index')->with('success', 'Votre avis a bien été enregistré.');
    }

    private function contexte(Request $request, Reservation $r): array
    {
        $type = $this->service->typePour($r, $request->user());
        abort_if($type === null, 403);
        abort_unless($this->service->estTerminee($r), 403, "La location n'est pas encore terminée.");

        $autre = $type === 'CLIENT_VERS_PARTENAIRE'
            ? $r->annonce->objet->proprietaire
            : $r->client;

        return [$type, $autre];
    }
}