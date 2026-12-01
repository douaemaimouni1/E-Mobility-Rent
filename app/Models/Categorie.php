<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    protected $table = 'categorie';

    protected $primaryKey = 'id_categorie';

    public $timestamps = false;

    public function objets(): HasMany
    {
        return $this->hasMany(
            Objet::class,
            'id_categorie',
            'id_categorie'
        );
    }
}