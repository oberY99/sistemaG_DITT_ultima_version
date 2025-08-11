<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    use HasFactory;

    protected $table = 'curso';
    protected $primaryKey = 'id_curso';

    protected $fillable = [
        'codigo', 'nombre', 'descripcion', 'modalidad', 'fecha_inicio', 'fecha_fin', 'duracion_horas', 'cupos', 'estado', 'activo',
        'lugar', 'enlace_virtual', 'responsable_persona_id', 'organizador', 'certificado', 'requisitos', 'objetivos', 'temario', 'costo'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'activo' => 'boolean',
        'certificado' => 'boolean',
        'costo' => 'decimal:2'
    ];

    public function inscripciones()
    {
        return $this->hasMany(CursoInscripcion::class, 'id_curso', 'id_curso');
    }

    public function docentes()
    {
        return $this->belongsToMany(Persona::class, 'curso_docente', 'id_curso', 'id_persona')
            ->withPivot(['rol','horas_asignadas','remuneracion','observaciones'])
            ->withTimestamps();
    }

    public function horarios()
    {
        return $this->hasMany(CursoHorario::class, 'id_curso', 'id_curso');
    }

    public function documentos()
    {
        return $this->hasMany(CursoDocumento::class, 'id_curso', 'id_curso');
    }

    public function getCuposDisponiblesAttribute(): int
    {
        $ocupados = $this->inscripciones()->where('estado', 'Inscrito')->count();
        return max(0, (int)($this->cupos ?? 0) - $ocupados);
    }

    public static function generarCodigo(): string
    {
        $ultimo = static::orderBy('id_curso', 'desc')->first();
        $n = $ultimo ? $ultimo->id_curso + 1 : 1;
        return 'CUR-' . date('Y') . '-' . str_pad($n, 4, '0', STR_PAD_LEFT);
    }
}
