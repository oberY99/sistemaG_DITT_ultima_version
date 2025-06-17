<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LineaInvestigacion extends Model
{
    use HasFactory;

    protected $table = 'linea_investigacion';
    protected $primaryKey = 'id_linea_investigacion';
    
    protected $fillable = [
        'codigo',
        'nombre', 
        'descripcion'
    ];


}