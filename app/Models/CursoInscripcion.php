<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class CursoInscripcion extends Model
{
    use HasFactory;

    protected $table = 'curso_inscripcion';
    protected $primaryKey = 'id_curso_inscripcion';

    protected $fillable = [
        'id_curso', 'id_persona', 'dni', 'nombre', 'correo', 'estado', 'activo'
    ];

    protected $casts = [
        'activo' => 'boolean'
    ];

    public function curso()
    {
        return $this->belongsTo(Curso::class, 'id_curso', 'id_curso');
    }

    public function persona()
    {
        try {
            if (DB::getSchemaBuilder()->hasTable('persona')) {
                return $this->belongsTo(Persona::class, 'id_persona', 'id_persona');
            }
        } catch (\Exception $e) {}
        return $this->belongsTo(__CLASS__, 'id', 'id')->whereRaw('1=0');
    }
}
