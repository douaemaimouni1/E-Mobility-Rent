<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicule extends Model
{
    protected $table = 'vehicule';
    protected $primaryKey = 'id_objet';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['id_objet', 'autonomie_km', 'vitesse_max_kmh', 'poids_kg', 'puissance_w'];
}