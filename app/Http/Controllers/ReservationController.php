<?php

namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ReservationController extends Controller
{
    public function create(int $idAnnonce)
    {
        $annonce = Annonce::with([
            'objet.categorie',
            'objet.photoPrincipale'
        ])
            ->where('statut', 'ACTIVE')
            ->findOrFail($idAnnonce);

        if ($annonce->estReservee()) {
            return redirect()
                ->route('reservations.index')
                ->withErrors(['demande' => 'Cette annonce est déjà réservée.']);
        }

        return view('reservations.create', compact('annonce'));
    }

    public function verifierDisponibilite(
        Request $request,
        int $idAnnonce
    ): JsonResponse {

        $data = $request->validate([
            'date_debut' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today'
            ],
            'date_fin' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:date_debut'
            ]
        ]);

        $annonce = Annonce::where('statut', 'ACTIVE')
            ->findOrFail($idAnnonce);

        if ($annonce->estReservee()) {
            return response()->json([
                'disponible' => false,
                'message' => 'Cette annonce est déjà réservée.'
            ]);
        }

        $dateDebut = Carbon::parse($data['date_debut']);
        $dateFin = Carbon::parse($data['date_fin']);

        $debutDisponibilite = Carbon::parse(
            $annonce->date_debut_disponibilite
        );

        $finDisponibilite = Carbon::parse(
            $annonce->date_fin_disponibilite
        );

        if (
            $dateDebut->lt($debutDisponibilite) ||
            $dateFin->gt($finDisponibilite)
        ) {
            return response()->json([
                'disponible' => false,
                'message' => 'Le véhicule n’est pas disponible pendant cette période.'
            ]);
        }

        $reservationExistante = Reservation::where(
            'id_annonce',
            $idAnnonce
        )
            ->whereIn('statut', [
                'CONFIRMEE',
                'EN_COURS'
            ])
            ->whereDate('date_debut', '<=', $data['date_fin'])
            ->whereDate('date_fin', '>=', $data['date_debut'])
            ->exists();

        if ($reservationExistante) {
            return response()->json([
                'disponible' => false,
                'message' => 'Ce véhicule est déjà réservé pour les dates sélectionnées.'
            ]);
        }

        return response()->json([
            'disponible' => true,
            'message' => 'Le véhicule est disponible pour cette période.'
        ]);
    }

    public function store(Request $request, int $idAnnonce)
    {
        $client = $request->user();

        if (
            !$client ||
            !$client->getAttribute('id_utilisateur') ||
            $client->getAttribute('role') !== 'CLIENT' ||
            !$client->getAttribute('compte_actif')
        ) {
            return back()
                ->withErrors([
                    'auth' => 'Vous devez être connecté avec un compte client actif pour réserver.'
                ])
                ->withInput();
        }

        $idClient = $client->getAttribute('id_utilisateur');

        $data = $request->validate([
            'date_debut' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today'
            ],

            'date_fin' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:date_debut'
            ],

            'mode_recuperation' => [
                'required',
                Rule::in(['RETRAIT', 'LIVRAISON'])
            ],

            'adresse_livraison' => [
                'nullable',
                'required_if:mode_recuperation,LIVRAISON',
                'string',
                'max:255'
            ]
        ]);

        $reservation = DB::transaction(function () use ($idAnnonce, $idClient, $data) {
            $annonce = Annonce::where('statut', 'ACTIVE')
                ->lockForUpdate()
                ->findOrFail($idAnnonce);

            if ($annonce->estReservee()) {
                throw ValidationException::withMessages([
                    'date_debut' => 'Cette annonce est déjà réservée.'
                ]);
            }

            $debut = Carbon::parse($data['date_debut']);
            $fin = Carbon::parse($data['date_fin']);

            $debutDisponible = Carbon::parse(
                $annonce->date_debut_disponibilite
            );

            $finDisponible = Carbon::parse(
                $annonce->date_fin_disponibilite
            );

            if (
                $debut->lt($debutDisponible) ||
                $fin->gt($finDisponible)
            ) {
                throw ValidationException::withMessages([
                    'date_debut' =>
                        'Les dates choisies sont en dehors de la période de disponibilité.'
                ]);
            }

            $dejaReserve = Reservation::where(
                'id_annonce',
                $idAnnonce
            )
                ->whereIn('statut', [
                    'CONFIRMEE',
                    'EN_COURS'
                ])
                ->whereDate('date_debut', '<=', $data['date_fin'])
                ->whereDate('date_fin', '>=', $data['date_debut'])
                ->exists();

            if ($dejaReserve) {
                throw ValidationException::withMessages([
                    'date_debut' =>
                        'Ce véhicule est déjà réservé pour cette période.'
                ]);
            }

            if (
                $data['mode_recuperation'] === 'LIVRAISON' &&
                !$annonce->livraison_possible
            ) {
                throw ValidationException::withMessages([
                    'mode_recuperation' =>
                        'La livraison n’est pas disponible pour cette annonce.'
                ]);
            }

            $nombreJours = (int) $debut->diffInDays($fin) + 1;

            $prixJourCentimes = (int) round(
                (float) $annonce->prix_jour * 100
            );

            $montantLocationCentimes =
                $nombreJours * $prixJourCentimes;

            $fraisLivraisonCentimes = 0;

            if ($data['mode_recuperation'] === 'LIVRAISON') {
                $fraisLivraisonCentimes = (int) round(
                    (float) $annonce->prix_livraison * 100
                );
            }

            $montantTotalCentimes =
                $montantLocationCentimes +
                $fraisLivraisonCentimes;

            $reservation = new Reservation();

            $reservation->id_client = $idClient;
            $reservation->id_annonce = $idAnnonce;

            $reservation->date_debut = $data['date_debut'];
            $reservation->date_fin = $data['date_fin'];

            $reservation->montant_location = number_format(
                $montantLocationCentimes / 100,
                2,
                '.',
                ''
            );

            $reservation->frais_livraison = number_format(
                $fraisLivraisonCentimes / 100,
                2,
                '.',
                ''
            );

            $reservation->montant_total = number_format(
                $montantTotalCentimes / 100,
                2,
                '.',
                ''
            );

            $reservation->mode_recuperation =
                $data['mode_recuperation'];

            $reservation->adresse_livraison =
                $data['mode_recuperation'] === 'LIVRAISON'
                ? $data['adresse_livraison']
                : null;

            $reservation->statut = 'EN_ATTENTE';

            $reservation->save();

            return $reservation;
        });


        app(\App\Services\ReservationNotificationService::class)->demandeRecue($reservation);

        return redirect()
            ->route('reservations.index')
            ->with(
                'success',
                'Votre demande de réservation n°' .
                $reservation->id_reservation .
                ' a été enregistrée avec succès.'
            );
    }

    public function index(Request $request)
    {
        $reservations = Reservation::with('annonce')
            ->where('id_client', $request->user()->id_utilisateur)
            ->orderByDesc('date_reservation')
            ->get();

        return view('reservations.index', compact('reservations'));
    }

    public function annuler(Request $request, int $id)
    {
        $reservation = Reservation::with('annonce.objet')->findOrFail($id);
        $idUtilisateur = (int) $request->user()->id_utilisateur;

        abort_unless((int) $reservation->id_client === $idUtilisateur, 403);

        $modifie = Reservation::where('id_reservation', $id)
            ->where('statut', 'EN_ATTENTE')
            ->update(['statut' => 'ANNULEE']);

        if (!$modifie) {
            return back()->withErrors(['demande' => 'Cette réservation ne peut plus être annulée.']);
        }

        app(\App\Services\ReservationNotificationService::class)->reservationAnnulee($reservation->fresh());

        return back()->with('success', 'Réservation annulée.');
    }
}
