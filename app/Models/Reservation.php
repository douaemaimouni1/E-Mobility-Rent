<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $table = 'reservation';

    protected $primaryKey = 'id_reservation';

    public $timestamps = false;

    protected $fillable = [
        'id_client',
        'id_annonce',
        'date_debut',
        'date_fin',
        'montant_location',
        'frais_livraison',
        'montant_total',
        'mode_recuperation',
        'adresse_livraison',
        'statut',
    ];

    public function annonce(): BelongsTo
    {
        return $this->belongsTo(
            Annonce::class,
            'id_annonce',
            'id_annonce'
        );
    }
}