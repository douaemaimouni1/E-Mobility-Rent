<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Premium extends Model
{
    protected $table = 'premium';
    protected $primaryKey = 'id_premium';
    public $timestamps = false;

    protected $fillable = [
        'id_annonce', 'duree_jours', 'montant',
        'date_debut', 'date_fin', 'statut',
    ];

    // Un premium appartient à une annonce
    public function annonce()
    {
        return $this->belongsTo(Annonce::class, 'id_annonce', 'id_annonce');
    }
}