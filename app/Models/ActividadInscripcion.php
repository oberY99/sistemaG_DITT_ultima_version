<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ActividadInscripcion extends Model
{
    use HasFactory;

    protected $table = 'actividad_inscripcion';
    protected $primaryKey = 'id_actividad_inscripcion';

    protected $fillable = [
        'id_actividad_formativa', 'id_persona', 'dni', 'nombre', 'correo', 'estado', 'activo'
    ];

    protected $casts = [
        'activo' => 'boolean'
    ];

    public function actividad()
    {
        return $this->belongsTo(ActividadFormativa::class, 'id_actividad_formativa', 'id_actividad_formativa');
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
