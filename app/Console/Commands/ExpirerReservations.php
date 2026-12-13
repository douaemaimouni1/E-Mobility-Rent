<?php

namespace App\Console\Commands;

use App\Models\Reservation;
use App\Services\ReservationNotificationService;
use Illuminate\Console\Command;

class ExpirerReservations extends Command
{
    protected $signature = 'reservations:expirer';
    protected $description = 'Annule les demandes restées sans réponse après 24 heures';

    public function handle(ReservationNotificationService $notifications): int
    {
        $n = 0;

        foreach (Reservation::expiree()->get() as $r) {
            $annulee = Reservation::whereKey($r->id_reservation)
                ->where('statut', 'EN_ATTENTE')
                ->update(['statut' => 'ANNULEE']);

            if ($annulee) {
                $notifications->demandeExpiree($r);
                $n++;
            }
        }

        $this->info("$n demande(s) expirée(s).");
        return self::SUCCESS;
    }
}
