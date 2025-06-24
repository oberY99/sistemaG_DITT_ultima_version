<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocenteEscuela extends Model
{
    protected $table = 'docente_escuela';
    protected $primaryKey = 'id_docente_escuela';
    public $timestamps = true;
    
    protected $fillable = [
        'id_persona',
        'id_escuela',
        'cargo',
        'fecha_inicio',
        'activo'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'activo' => 'boolean',
    ];

    // Relación con Persona
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_persona', 'id_persona');
    }

    // Relación con Escuela
    public function escuela()
    {
        return $this->belongsTo(Escuela::class, 'id_escuela', 'id_escuela');
    }
}
