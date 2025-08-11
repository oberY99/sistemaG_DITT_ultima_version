<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActividadHorario extends Model
{
    use HasFactory;

    protected $table = 'actividad_horario';
    protected $primaryKey = 'id_actividad_horario';

    protected $fillable = [
        'id_actividad_formativa', 'fecha', 'hora_inicio', 'hora_fin', 'modalidad', 'aula_o_lugar', 'enlace_virtual'
    ];

    protected $casts = [
        'fecha' => 'date',
    ];

    public function actividad()
    {
        return $this->belongsTo(ActividadFormativa::class, 'id_actividad_formativa', 'id_actividad_formativa');
    }
}


