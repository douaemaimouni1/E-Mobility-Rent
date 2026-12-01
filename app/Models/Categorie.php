<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $table = 'categorie';          // nom de la table
    protected $primaryKey = 'id_categorie';  // clé primaire
    public $timestamps = false;             

    protected $fillable = ['nom', 'description']; // colonnes modifiables
}