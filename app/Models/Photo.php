<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Photo extends Model
{
    protected $table = 'photo';
    protected $primaryKey = 'id_photo';
    public $timestamps = false;

    protected $fillable = ['id_objet', 'chemin_photo', 'est_principale'];

    // Une photo appartient à un objet
    public function objet()
    {
        return $this->belongsTo(Objet::class, 'id_objet', 'id_objet');
    }
}