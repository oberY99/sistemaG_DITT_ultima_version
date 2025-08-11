<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CursoAsistencia extends Model
{
    use HasFactory;

    protected $table = 'curso_asistencia';
    protected $primaryKey = 'id_curso_asistencia';

    protected $fillable = [
        'id_curso_inscripcion', 'id_curso_horario', 'asistio', 'justificacion', 'calificacion'
    ];

    protected $casts = [
        'asistio' => 'boolean',
        'calificacion' => 'decimal:2'
    ];

    public function inscripcion()
    {
        return $this->belongsTo(CursoInscripcion::class, 'id_curso_inscripcion', 'id_curso_inscripcion');
    }

    public function horario()
    {
        return $this->belongsTo(CursoHorario::class, 'id_curso_horario', 'id_curso_horario');
    }
}


