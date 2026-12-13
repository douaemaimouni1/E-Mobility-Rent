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

    public function peutEtreAnnulee(): bool
    {
        return $this->statut === 'EN_ATTENTE';
    }

    // Une réservation appartient à un client
    public function client()
    {
        return $this->belongsTo(Utilisateur::class, 'id_client', 'id_utilisateur');
    }

    // Une réservation concerne une annonce
    public function annonce()
    {
        return $this->belongsTo(Annonce::class, 'id_annonce', 'id_annonce');
    }
}