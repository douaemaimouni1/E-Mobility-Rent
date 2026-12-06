<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Code2fa extends Model
{
    protected $table = 'code_2fa';
    protected $primaryKey = 'id_code';
    public $timestamps = false;

    protected $fillable = [
        'id_utilisateur', 'code_hash', 'date_expiration',
        'date_utilisation', 'nombre_tentatives',
    ];

    protected $casts = [
        'date_expiration' => 'datetime',
    ];
}