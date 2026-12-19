<?php

//pour lire la colonne mot de passe
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Utilisateur extends Authenticatable
{
    protected $table = 'utilisateur';
    protected $primaryKey = 'id_utilisateur';
    public $timestamps = false;

    protected $fillable = [
        'nom', 'prenom', 'email', 'mot_de_passe',
        'telephone', 'ville', 'adresse', 'role',
    ];

    protected $hidden = ['mot_de_passe'];

    
    public function getAuthPassword()
    {
        return $this->mot_de_passe;
    }

    // Un utilisateur (partenaire) possède plusieurs objets
    public function objets()
    {
        return $this->hasMany(Objet::class, 'id_proprietaire', 'id_utilisateur');
    }
}