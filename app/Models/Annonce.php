<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Annonce extends Model
{
    protected $table = 'annonce';

    protected $primaryKey = 'id_annonce';

    public $timestamps = false;

    public function objet(): BelongsTo
    {
        return $this->belongsTo(
            Objet::class,
            'id_objet',
            'id_objet'
        );
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(
            Reservation::class,
            'id_annonce',
            'id_annonce'
        );
    }
}