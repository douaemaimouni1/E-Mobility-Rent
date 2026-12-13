<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Annonce extends Model
{
    protected $table = 'annonce';
    protected $primaryKey = 'id_annonce';
    public $timestamps = false;

    protected $fillable = [
        'id_objet', 'titre', 'prix_jour', 'ville', 'adresse_retrait',
        'date_debut_disponibilite', 'date_fin_disponibilite',
        'livraison_possible', 'prix_livraison', 'statut',
    ];

    public function scopeDisponible($query)
    {
        return $query->where('statut', 'ACTIVE')
            ->whereDoesntHave('reservations', fn($q) => $q->bloquante());
    }

    public function estReservee(): bool
    {
        return $this->reservations()->bloquante()->exists();
    }

    // Une annonce concerne un objet
    public function objet()
    {
        return $this->belongsTo(Objet::class, 'id_objet', 'id_objet');
    }

    // Une annonce peut avoir plusieurs réservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class, 'id_annonce', 'id_annonce');
    }

    // Une annonce peut avoir plusieurs périodes premium
    public function premiums()
    {
        return $this->hasMany(Premium::class, 'id_annonce', 'id_annonce');
    }
    public function photos()
{
    return $this->hasMany(Photo::class, 'id_objet', 'id_objet');
}
}