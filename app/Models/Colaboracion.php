<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Colaboracion extends Model
{
    use HasFactory;

    protected $table = 'colaboracion'; // Tu tabla se llama 'colaboracion' (singular)
    protected $primaryKey = 'id_colaboracion';
    
    protected $fillable = [
        'id_proyecto',
        'oer_vinculado',
        'aer_vinculada', 
        'ods_vinculado',
        'nombre_instituciones_privadas',
        'representante_instituciones_privadas',
        'nombre_instituciones_publicas',
        'representante_instituciones_publicas',
        'nombre_instituciones_sin_fines_lucro',
        'representante_instituciones_sin_fines_lucro',
        'nombre_apellido_asesores_mentores',
        'institucion_asesores_mentores',
        'telefono_asesores_mentores',
        'observaciones',
        'id_persona'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación con el proyecto
     */
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto'); // ✅ CORREGIDO: usar id_proyecto
    }

    /**
     * Relación con persona
     */
    public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_persona', 'id');
    }

    /**
     * Obtener todas las instituciones privadas como array
     */
    public function getInstitucionesPrivadasArray()
    {
        return array_filter(array_map('trim', explode(',', $this->nombre_instituciones_privadas ?? '')));
    }

    /**
     * Obtener todas las instituciones públicas como array
     */
    public function getInstitucionesPublicasArray()
    {
        return array_filter(array_map('trim', explode(',', $this->nombre_instituciones_publicas ?? '')));
    }

    /**
     * Obtener todas las instituciones sin fines de lucro como array
     */
    public function getInstitucionesSinFinesLucroArray()
    {
        if (!$this->nombre_instituciones_sin_fines_lucro) {
            return [];
        }
        return array_filter(array_map('trim', explode(',', $this->nombre_instituciones_sin_fines_lucro)));
    }

    /**
     * Obtener todos los asesores como array
     */
    public function getAsesoresArray()
    {
        return array_filter(array_map('trim', explode(',', $this->nombre_apellido_asesores_mentores ?? '')));
    }

    /**
     * Scope para obtener colaboraciones con sus proyectos
     */
    public function scopeConProyecto($query)
    {
        return $query->with('proyecto');
    }

    /**
     * Scope para buscar por proyecto
     */
    public function scopePorProyecto($query, $proyectoId)
    {
        return $query->where('id_proyecto', $proyectoId);
    }
}