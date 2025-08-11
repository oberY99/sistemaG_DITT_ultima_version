<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SemilleroIntegrante extends Model
{
    use HasFactory;

    protected $table = 'semillero_integrante';
    protected $primaryKey = 'id_semillero_integrante';

    protected $fillable = [
        'id_semillero',
        'id_persona',
        'id_rol_proyecto',
        'dni',
        'nombre',
        'correo',
        'rol',
        'fecha_inicio',
        'fecha_fin',
        'activo',
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'fecha_ingreso' => 'date',
        'fecha_salida' => 'date',
        'activo' => 'boolean',
    ];

    public function semillero()
    {
        return $this->belongsTo(Semillero::class, 'id_semillero', 'id_semillero');
    }

    public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_persona', 'id_persona');
    }

    public function documentos()
    {
        return $this->hasMany(\App\Models\SemilleroIntegranteDocumento::class, 'id_semillero_integrante', 'id_semillero_integrante');
    }
}
