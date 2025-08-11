<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActividadAsistencia extends Model
{
    use HasFactory;

    protected $table = 'actividad_asistencia';
    protected $primaryKey = 'id_actividad_asistencia';

    protected $fillable = [
        'id_actividad_inscripcion', 'id_actividad_horario', 'asistio', 'justificacion', 'calificacion'
    ];

    protected $casts = [
        'asistio' => 'boolean',
        'calificacion' => 'decimal:2'
    ];

    public function inscripcion()
    {
        return $this->belongsTo(ActividadInscripcion::class, 'id_actividad_inscripcion', 'id_actividad_inscripcion');
    }

    public function horario()
    {
        return $this->belongsTo(ActividadHorario::class, 'id_actividad_horario', 'id_actividad_horario');
    }
}


