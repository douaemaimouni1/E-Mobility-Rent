<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Avis extends Model
{
    protected $table = 'avis';
    protected $primaryKey = 'id_avis';
    public $timestamps = false;

    protected $fillable = [
        'id_reservation',
        'id_auteur',
        'type_evaluation',
        'note_objet',
        'note_sympathie',
        'commentaire',
        'est_visible',
    ];

    protected $casts = ['est_visible' => 'boolean'];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class, 'id_reservation', 'id_reservation');
    }

    public function auteur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_auteur', 'id_utilisateur');
    }


    public function scopeVisible($query)
    {
        return $query->where('est_visible', true);
    }
}