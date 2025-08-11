<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CursoHorario extends Model
{
    use HasFactory;

    protected $table = 'curso_horario';
    protected $primaryKey = 'id_curso_horario';

    protected $fillable = [
        'id_curso', 'fecha', 'hora_inicio', 'hora_fin', 'modalidad', 'aula_o_lugar', 'enlace_virtual'
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'id_curso', 'id_curso');
    }
}


