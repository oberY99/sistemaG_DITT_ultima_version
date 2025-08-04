<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vinculacion extends Model
{
    use HasFactory;

    protected $table = 'vinculacion';
    protected $primaryKey = 'id_vinculacion';
    public $timestamps = true; // Asumiendo que usas timestamps

    protected $guarded = []; // O usa $fillable según prefieras

    // Relación con el proyecto
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto');
    }

    // --- RELACIONES BELONGS TO MANY PARA REPORTES ---

    public function ods()
    {
        return $this->belongsToMany(Ods::class, 'vinculacion_ods', 'id_vinculacion', 'id_ods');
    }

    public function oer()
    {
        return $this->belongsToMany(Oer::class, 'vinculacion_oer', 'id_vinculacion', 'id_oer');
    }

    public function aer()
    {
        // Corregido para usar la tabla pivote correcta según el archivo de migración.
        return $this->belongsToMany(Aer::class, 'vinculacion_oer_aer', 'id_vinculacion', 'id_aer');
    }

    public function institucionesColaboradoras()
    {
        return $this->hasMany(InstitucionColaboradora::class, 'id_vinculacion');
    }
}