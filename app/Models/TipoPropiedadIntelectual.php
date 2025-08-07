<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoPropiedadIntelectual extends Model
{
    use HasFactory;

    protected $table = 'tipos_propiedad_intelectual';

    protected $fillable = [
        'nombre',
    ];
}
