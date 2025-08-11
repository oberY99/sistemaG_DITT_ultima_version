<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActividadDocumento extends Model
{
    use HasFactory;

    protected $table = 'actividad_documento';
    protected $primaryKey = 'id_actividad_documento';

    protected $fillable = [
        'id_actividad_formativa', 'nombre', 'path', 'tipo', 'visible_a_inscritos'
    ];

    protected $casts = [
        'visible_a_inscritos' => 'boolean',
    ];

    public function actividad()
    {
        return $this->belongsTo(ActividadFormativa::class, 'id_actividad_formativa', 'id_actividad_formativa');
    }
}


