<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SublineaInvestigacion extends Model
{
    use HasFactory;

    protected $table = 'sub_linea_investigacion';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
        'id_linea_investigacion',
    ];

    public function lineaInvestigacion()
    {
        return $this->belongsTo(LineaInvestigacion::class, 'id_linea_investigacion', 'id_linea_investigacion');
    }
}
