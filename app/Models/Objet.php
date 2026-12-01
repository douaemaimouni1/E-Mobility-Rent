<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Objet extends Model
{
    protected $table = 'objet';

    protected $primaryKey = 'id_objet';

    public $timestamps = false;

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(
            Categorie::class,
            'id_categorie',
            'id_categorie'
        );
    }

    public function annonce(): HasOne
    {
        return $this->hasOne(
            Annonce::class,
            'id_objet',
            'id_objet'
        );
    }

    public function photoPrincipale(): HasOne
    {
        return $this->hasOne(
            Photo::class,
            'id_objet',
            'id_objet'
        )->where('est_principale', true);
    }
}