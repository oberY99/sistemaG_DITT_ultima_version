<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrativo extends Model
{
    protected $table = 'administrativo';
    protected $primaryKey = 'id_administrativo';
    public $timestamps = true;

    protected $fillable = [
        'id_persona',
        'id_oficina',
        'id_cargo',
        'activo'
    ];
}
