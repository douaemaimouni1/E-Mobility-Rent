<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\Reservation;
use App\Services\ReservationNotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DemandeReservationController extends Controller
{
    public function __construct(private ReservationNotificationService $agent)
    {
    }

    public function index(Request $request)
    {
        $demandes = Reservation::with(['client', 'annonce.objet'])
            ->whereHas('annonce.objet', fn($q) => $q->where('id_proprietaire', $request->user()->id_utilisateur))
            ->orderByRaw("statut = 'EN_ATTENTE' DESC")
            ->orderByDesc('date_reservation')
            ->get();

        $notesClients = DB::table('avis')
            ->join('reservation', 'avis.id_reservation', '=', 'reservation.id_reservation')
            ->whereIn('reservation.id_client', $demandes->pluck('id_client'))
            ->where('avis.type_evaluation', 'PARTENAIRE_VERS_CLIENT')
            ->where('avis.est_visible', true)
            ->groupBy('reservation.id_client')
            ->selectRaw('reservation.id_client, AVG(avis.note_sympathie) as note, COUNT(*) as nb')
            ->get()
            ->keyBy('id_client');

        return view('partenaire.demandes', compact('demandes', 'notesClients'));
    }

    public function accepter(Request $request, int $id)
    {
        $demande = $this->demande($request, $id);

        $resultat = DB::transaction(function () use ($demande) {

            Annonce::lockForUpdate()->findOrFail($demande->id_annonce);
            $r = Reservation::lockForUpdate()->findOrFail($demande->id_reservation);

            if ($r->statut !== 'EN_ATTENTE') {
                return 'deja';
            }

            if (Reservation::whereKey($r->id_reservation)->expiree()->exists()) {
                $r->update(['statut' => 'ANNULEE']);
                return 'expiree';
            }

            $conflit = Reservation::where('id_annonce', $r->id_annonce)
                ->where('id_reservation', '!=', $r->id_reservation)
                ->whereIn('statut', ['CONFIRMEE', 'EN_COURS'])
                ->whereDate('date_debut', '<=', $r->date_fin)
                ->whereDate('date_fin', '>=', $r->date_debut)
                ->lockForUpdate()
                ->exists();

            if ($conflit) {
                return 'indispo';
            }

            $r->update(['statut' => 'CONFIRMEE']);
            return 'ok';
        });

        if ($resultat === 'deja') {
            return back()->withErrors(['demande' => 'Demande déjà traitée.']);
        }

        $r = Reservation::findOrFail($demande->id_reservation);

        if ($resultat === 'expiree') {
            $this->agent->demandeExpiree($r);
            return back()->withErrors(['demande' => 'Délai de 24 h dépassé : la demande a été annulée.']);
        }

        if ($resultat === 'indispo') {
            $this->agent->objetIndisponible($r);
            return back()->withErrors(['demande' => 'Période plus disponible : la demande a été supprimée et le client prévenu.']);
        }

        $this->agent->reservationConfirmee($r);
        return back()->with('success', 'Réservation acceptée.');
    }

    public function refuser(Request $request, int $id)
    {
        $r = $this->demande($request, $id);

        $modifie = Reservation::where('id_reservation', $r->id_reservation)
            ->where('statut', 'EN_ATTENTE')
            ->update(['statut' => 'REFUSEE']);

        if (!$modifie) {
            return back()->withErrors(['demande' => 'Demande déjà traitée.']);
        }

        $this->agent->reservationRefusee($r->fresh());
        return back()->with('success', 'Réservation refusée.');
    }

    private function demande(Request $request, int $id): Reservation
    {
        $r = Reservation::with('annonce.objet')->findOrFail($id);
        abort_unless(
            (int) $r->annonce->objet->id_proprietaire === (int) $request->user()->id_utilisateur,
            403
        );
        return $r;
    }
}