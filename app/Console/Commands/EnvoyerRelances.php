<?php

namespace App\Console\Commands;

use App\Models\Avis;
use App\Models\Notification;
use App\Models\Reservation;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EnvoyerRelances extends Command
{
    protected $signature = 'avis:relances';
    protected $description = 'Termine les locations passées, envoie les formulaires d\'avis et les relances';

    const RELANCE_APRES_JOURS = 2;
    const FENETRE_JOURS = 7;

    public function handle(NotificationService $notifs): int
    {
        $terminees = Reservation::whereIn('statut', ['CONFIRMEE', 'EN_COURS'])
            ->whereDate('date_fin', '<', today())
            ->update(['statut' => 'TERMINEE']);


        $reservations = Reservation::with(['annonce.objet.proprietaire', 'client'])
            ->where('statut', 'TERMINEE')
            ->whereDate('date_fin', '<', today())
            ->whereDate('date_fin', '>=', today()->subDays(self::FENETRE_JOURS))
            ->get();

        $envois = 0;

        foreach ($reservations as $r) {
            $dejaEvalue = Avis::where('id_reservation', $r->id_reservation)
                ->pluck('id_auteur')
                ->map(fn($id) => (int) $id)
                ->all();

            $participants = [
                (int) $r->id_client => $r->client->email,
                (int) $r->annonce->objet->id_proprietaire => $r->annonce->objet->proprietaire->email,
            ];

            foreach ($participants as $idUtilisateur => $email) {
                if (in_array($idUtilisateur, $dejaEvalue, true)) {
                    continue;
                }

                if (!$this->dejaEnvoye($idUtilisateur, $r, 'Évaluez votre location')) {
                    $this->envoyer(
                        $notifs,
                        $r,
                        $idUtilisateur,
                        $email,
                        'Évaluez votre location',
                        "La location « {$r->annonce->titre} » est terminée. Donnez votre avis."
                    );
                    $envois++;
                    continue;
                }

                $delaiAtteint = Carbon::parse($r->date_fin)->lte(today()->subDays(self::RELANCE_APRES_JOURS));

                if ($delaiAtteint && !$this->dejaEnvoye($idUtilisateur, $r, 'Rappel : évaluation en attente')) {
                    $this->envoyer(
                        $notifs,
                        $r,
                        $idUtilisateur,
                        $email,
                        'Rappel : évaluation en attente',
                        "N'oubliez pas d'évaluer la location « {$r->annonce->titre} »."
                    );
                    $envois++;
                }
            }
        }

        $this->info("$terminees location(s) terminée(s), $envois message(s) envoyé(s).");
        return self::SUCCESS;
    }

    private function dejaEnvoye(int $idUtilisateur, Reservation $r, string $titre): bool
    {
        return Notification::where('id_utilisateur', $idUtilisateur)
            ->where('id_reservation', $r->id_reservation)
            ->where('titre', $titre)
            ->exists();
    }

    private function envoyer(
        NotificationService $notifs,
        Reservation $r,
        int $idUtilisateur,
        string $email,
        string $titre,
        string $contenu
    ): void {
        $notifs->creer($idUtilisateur, $titre, $contenu, 'EVALUATION', $r->id_annonce, $r->id_reservation);

        $lien = route('avis.create', $r->id_reservation);

        try {
            Mail::raw("Bonjour,\n\n$contenu\n\nFormulaire : $lien", function ($m) use ($email, $titre) {
                $m->to($email)->subject($titre);
            });
        } catch (\Throwable $e) {
            Log::error('Email d\'évaluation non envoyé : ' . $e->getMessage());
        }
    }
}