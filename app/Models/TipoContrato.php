<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoContrato extends Model
{
    use HasFactory;

    protected $table = 'tt_tipos_contrato';

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];

    public $timestamps = false;
}
