<?php

namespace App\Services;

use App\Mail\ConfirmationClientMail;
use App\Mail\InfosClientMail;
use App\Models\Notification;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ReservationNotificationService
{
    public function __construct(private NotificationService $notifs)
    {
    }

    private function partenaire(Reservation $r)
    {
        return $r->annonce->objet->proprietaire;
    }

    public function demandeRecue(Reservation $r): void
    {
        $r->loadMissing('annonce.objet.proprietaire', 'client');

        $this->notifs->creer(
            $this->partenaire($r)->id_utilisateur,
            'Nouvelle demande de réservation',
            $r->client->prenom . ' souhaite louer « ' . $r->annonce->titre
            . ' » du ' . $r->date_debut . ' au ' . $r->date_fin . '.',
            'RESERVATION',
            $r->id_annonce,
            $r->id_reservation
        );
    }

    public function reservationConfirmee(Reservation $r): void
    {
        $r->loadMissing('annonce.objet.proprietaire', 'client');

        try {
            Mail::to($this->partenaire($r)->email)->send(new InfosClientMail($r));
        } catch (\Throwable $e) {
            Log::error('Email infos client non envoyé : ' . $e->getMessage());
        }

        try {
            Mail::to($r->client->email)->send(new ConfirmationClientMail($r));
        } catch (\Throwable $e) {
            Log::error('Email confirmation client non envoyé : ' . $e->getMessage());
        }

        $this->notifs->creer(
            $r->id_client,
            'Réservation confirmée',
            'Votre demande pour « ' . $r->annonce->titre . ' » a été acceptée.',
            'RESERVATION',
            $r->id_annonce,
            $r->id_reservation
        );
    }

    public function reservationRefusee(Reservation $r): void
    {
        $r->loadMissing('annonce');

        $this->notifs->creer(
            $r->id_client,
            'Réservation refusée',
            'Le partenaire a refusé votre demande pour « ' . $r->annonce->titre . ' ».',
            'RESERVATION',
            $r->id_annonce,
            $r->id_reservation
        );
    }

    public function demandeExpiree(Reservation $r): void
    {
        $r->loadMissing('annonce');

        $this->notifs->creer(
            $r->id_client,
            'Réservation annulée',
            'Le partenaire n\'a pas répondu dans les ' . Reservation::DELAI_REPONSE_HEURES
            . ' heures. Votre demande pour « ' . $r->annonce->titre . ' » a été annulée.',
            'RESERVATION',
            $r->id_annonce,
            $r->id_reservation
        );
    }

    public function objetIndisponible(Reservation $r): void
    {
        DB::transaction(function () use ($r) {
            $demande = Reservation::with('annonce')
                ->lockForUpdate()
                ->find($r->id_reservation);

            if (!$demande || $demande->statut !== 'EN_ATTENTE') {
                return;
            }

            Notification::where('id_reservation', $demande->id_reservation)
                ->update(['id_reservation' => null]);

            $this->notifs->creer(
                $demande->id_client,
                'Objet indisponible',
                '« ' . $demande->annonce->titre . ' » n\'est plus disponible du '
                . $demande->date_debut . ' au ' . $demande->date_fin . '.',
                'RESERVATION',
                $demande->id_annonce
            );

            $demande->delete();
        });
    }
    public function reservationAnnulee(Reservation $r): void
    {
        $r->loadMissing('annonce.objet.proprietaire');

        foreach ([$r->id_client, $this->partenaire($r)->id_utilisateur] as $id) {
            $this->notifs->creer(
                $id,
                'Réservation annulée',
                'La réservation pour « ' . $r->annonce->titre . ' » du '
                . $r->date_debut . ' au ' . $r->date_fin . ' a été annulée.',
                'RESERVATION',
                $r->id_annonce,
                $r->id_reservation
            );
        }
    }
}