<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoDesarrollo extends Model
{
    use HasFactory;

    protected $table = 'estados_desarrollo';

    protected $fillable = [
        'nombre',
    ];
}
