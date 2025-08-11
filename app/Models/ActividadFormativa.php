<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActividadFormativa extends Model
{
    use HasFactory;

    protected $table = 'actividad_formativa';
    protected $primaryKey = 'id_actividad_formativa';

    protected $fillable = [
        'codigo', 'nombre', 'descripcion', 'tipo', 'modalidad', 'fecha', 'duracion_horas', 'cupos', 'estado', 'activo'
    ];

    protected $casts = [
        'fecha' => 'date',
        'activo' => 'boolean'
    ];

    public function inscripciones()
    {
        return $this->hasMany(ActividadInscripcion::class, 'id_actividad_formativa', 'id_actividad_formativa');
    }

    public function horarios()
    {
        return $this->hasMany(ActividadHorario::class, 'id_actividad_formativa', 'id_actividad_formativa');
    }

    public function documentos()
    {
        return $this->hasMany(ActividadDocumento::class, 'id_actividad_formativa', 'id_actividad_formativa');
    }

    public function docentes()
    {
        return $this->belongsToMany(Persona::class, 'actividad_docente', 'id_actividad_formativa', 'id_persona')
            ->withPivot(['rol','horas_asignadas','remuneracion','observaciones'])
            ->withTimestamps();
    }

    public static function generarCodigo(): string
    {
        $ultimo = static::orderBy('id_actividad_formativa', 'desc')->first();
        $n = $ultimo ? $ultimo->id_actividad_formativa + 1 : 1;
        return 'ACT-' . date('Y') . '-' . str_pad($n, 4, '0', STR_PAD_LEFT);
    }
}
