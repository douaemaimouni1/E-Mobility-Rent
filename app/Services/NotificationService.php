<?php

namespace App\Services;

use App\Models\Annonce;
use App\Models\Notification;
use App\Models\Utilisateur;

class NotificationService
{
    public function creer(
        int $idUtilisateur,
        string $titre,
        string $contenu,
        string $type,
        ?int $idAnnonce = null,
        ?int $idReservation = null
    ): Notification {
        return Notification::create([
            'id_utilisateur'    => $idUtilisateur,
            'id_annonce'        => $idAnnonce,
            'id_reservation'    => $idReservation,
            'titre'             => $titre,
            'contenu'           => $contenu,
            'type_notification' => $type,
            'est_lue'           => false,
        ]);
    }

 
    public function annonceChangee(Annonce $annonce, string $action = 'creation'): void
    {
        $titre = $action === 'creation' ? 'Nouvelle annonce' : 'Annonce modifiée';
        $contenu = $annonce->titre . ' à ' . $annonce->ville;

        Utilisateur::where('role', 'CLIENT')
            ->where('notifications_actives', true)
            ->where('compte_actif', true)
            ->chunkById(200, function ($clients) use ($annonce, $titre, $contenu) {
                foreach ($clients as $client) {
                    $this->creer(
                        $client->id_utilisateur, $titre, $contenu,
                        'ANNONCE', $annonce->id_annonce
                    );
                }
            }, 'id_utilisateur');
    }
}