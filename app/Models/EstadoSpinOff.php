<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoSpinOff extends Model
{
    use HasFactory;

    protected $table = 'estados_spin_off';

    protected $fillable = [
        'nombre',
        'descripcion',
        'orden',
        'color_badge',
    ];
}

