<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $table = 'reservation';
    protected $primaryKey = 'id_reservation';
    public $timestamps = false;

    protected $fillable = [
        'id_client', 'id_annonce', 'date_debut', 'date_fin',
        'montant_location', 'frais_livraison', 'montant_total',
        'mode_recuperation', 'adresse_livraison', 'statut',
    ];

    public const DELAI_REPONSE_HEURES = 24;

    public function scopeBloquante($query)
    {
        return $query->where(function ($q) {
            $q->where(fn($attente) => $attente->enAttenteActive())
                ->orWhere(function ($acceptee) {
                    $acceptee->whereIn('statut', ['CONFIRMEE', 'EN_COURS'])
                        ->whereDate('date_fin', '>=', today());
                });
        });
    }

    public function scopeEnAttenteActive($query)
    {
        return $query->where('statut', 'EN_ATTENTE')
            ->whereRaw('date_reservation > NOW() - INTERVAL ? HOUR', [self::DELAI_REPONSE_HEURES]);
    }

    public function scopeChevauche($query, string $debut, string $fin)
    {
        return $query->whereDate('date_debut', '<=', $fin)
            ->whereDate('date_fin', '>=', $debut);
    }

    public function scopeExpiree($query)
    {
        return $query->where('statut', 'EN_ATTENTE')
            ->whereRaw('date_reservation <= NOW() - INTERVAL ? HOUR', [self::DELAI_REPONSE_HEURES]);
    }

    public function peutEtreAnnulee(): bool
    {
        return $this->statut === 'EN_ATTENTE';
    }

    public function client()
    {
        return $this->belongsTo(Utilisateur::class, 'id_client', 'id_utilisateur');
    }

    public function annonce()
    {
        return $this->belongsTo(Annonce::class, 'id_annonce', 'id_annonce');
    }
}