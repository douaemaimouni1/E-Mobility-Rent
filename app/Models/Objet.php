<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Objet extends Model
{
    protected $table = 'objet';
    protected $primaryKey = 'id_objet';
    public $timestamps = false;

    protected $fillable = [
        'id_proprietaire',
        'id_categorie',
        'nom',
        'description',
        'marque',
        'modele',
        'etat',
        'type_objet',
    ];

    // Un objet appartient à un propriétaire
    public function proprietaire()
    {
        return $this->belongsTo(Utilisateur::class, 'id_proprietaire', 'id_utilisateur');
    }

    // Un objet appartient à une catégorie
    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'id_categorie', 'id_categorie');
    }

    // Un objet a plusieurs photos
    public function photos()
    {
        return $this->hasMany(Photo::class, 'id_objet', 'id_objet');
    }

    // La photo principale de l'objet
    public function photoPrincipale()
    {
        return $this->hasOne(Photo::class, 'id_objet', 'id_objet')
            ->where('est_principale', true);
    }

    // Un objet a une annonce
    public function annonce()
    {
        return $this->hasOne(Annonce::class, 'id_objet', 'id_objet');
    }

    public function vehicule()
    {
        return $this->hasOne(Vehicule::class, 'id_objet', 'id_objet');
    }

}