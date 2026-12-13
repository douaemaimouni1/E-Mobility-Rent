<?php

namespace App\Services;

use App\Models\Avis;
use App\Models\Reservation;
use App\Models\Utilisateur;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EvaluationService
{
    const DELAI_AVIS_JOURS = 7;

    public function typePour(Reservation $r, Utilisateur $u): ?string
    {
        $r->loadMissing('annonce.objet');

        if ((int) $r->id_client === (int) $u->id_utilisateur) {
            return 'CLIENT_VERS_PARTENAIRE';
        }
        if ((int) $r->annonce->objet->id_proprietaire === (int) $u->id_utilisateur) {
            return 'PARTENAIRE_VERS_CLIENT';
        }
        return null;
    }

    public function suggestionsPour(?string $categorie, string $type): array
    {
        $role = $type === 'CLIENT_VERS_PARTENAIRE' ? 'client' : 'partenaire';
        $nom = Str::lower(Str::ascii($categorie ?? ''));
        $listes = config('commentaires');

        $cle = collect(array_keys($listes))
            ->reject(fn($k) => in_array($k, ['defaut', 'commun']))
            ->first(fn($k) => Str::contains($nom, $k)) ?? 'defaut';

        return array_merge($listes[$cle][$role], $listes['commun'][$role]);
    }

    public function estTerminee(Reservation $r): bool
    {
        return in_array($r->statut, ['CONFIRMEE', 'EN_COURS', 'TERMINEE'])
            && Carbon::parse($r->date_fin)->endOfDay()->isPast();
    }

    public function soumettre(Reservation $r, Utilisateur $auteur, array $data): Avis
    {
        $type = $this->typePour($r, $auteur);
        abort_if($type === null, 403, 'Vous ne participez pas à cette location.');
        abort_unless($this->estTerminee($r), 403, "La location n'est pas encore terminée.");

        if (
            Avis::where('id_reservation', $r->id_reservation)
                ->where('type_evaluation', $type)->exists()
        ) {
            throw ValidationException::withMessages([
                'note_sympathie' => 'Vous avez déjà évalué cette location.',
            ]);
        }

        $avis = DB::transaction(function () use ($r, $auteur, $type, $data) {
            if ($r->statut !== 'TERMINEE') {
                $r->update(['statut' => 'TERMINEE']);
            }

            $avis = Avis::create([
                'id_reservation' => $r->id_reservation,
                'id_auteur' => $auteur->id_utilisateur,
                'type_evaluation' => $type,
                'note_objet' => $type === 'CLIENT_VERS_PARTENAIRE' ? ($data['note_objet'] ?? null) : null,
                'note_sympathie' => $data['note_sympathie'],
                'commentaire' => $data['commentaire'] ?? null,
                'est_visible' => false,
            ]);

            if (Avis::where('id_reservation', $r->id_reservation)->count() >= 2) {
                Avis::where('id_reservation', $r->id_reservation)->update(['est_visible' => true]);
            }

            return $avis;
        });

        $r->loadMissing('annonce.objet');
        $idAutre = $type === 'CLIENT_VERS_PARTENAIRE'
            ? $r->annonce->objet->id_proprietaire
            : $r->id_client;

        $message = Avis::where('id_reservation', $r->id_reservation)->count() >= 2
            ? "Les deux évaluations de « {$r->annonce->titre} » sont maintenant visibles."
            : "Une évaluation a été déposée pour « {$r->annonce->titre} ». Elle sera visible après la vôtre, ou "
            . self::DELAI_AVIS_JOURS . ' jours après la fin de la location.';

        app(NotificationService::class)->creer(
            $idAutre,
            'Nouvel avis reçu',
            $message,
            'EVALUATION',
            $r->id_annonce,
            $r->id_reservation
        );

        return $avis;
    }
}