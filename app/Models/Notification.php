<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $table = 'notification';
    protected $primaryKey = 'id_notification';
    public $timestamps = false;

    protected $fillable = [
        'id_utilisateur', 'id_annonce', 'id_reservation',
        'titre', 'contenu', 'type_notification', 'est_lue',
    ];

    protected $casts = ['est_lue' => 'boolean'];
}