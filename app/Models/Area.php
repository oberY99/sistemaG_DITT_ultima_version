<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'codigo',
        'descripcion',
        'tipo',
        'color_primario',
        'color_secundario',
        'icono',
        'activo',
        'orden'
    ];

    protected $casts = [
        'activo' => 'boolean',
        'orden' => 'integer'
    ];

    // Relaciones
    public function poiTareas()
    {
        return $this->hasMany(PoiTarea::class);
    }

    public function usuarios()
    {
        return $this->belongsToMany(Usuario::class, 'area_usuario', 'area_id', 'usuario_id');
    }

    // Relación con proyectos - se agregará en una migración futura
    // public function proyectos()
    // {
    //     return $this->hasMany(Proyecto::class, 'area_id');
    // }

    // Scopes
    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }

    public function scopeOrdenadas($query)
    {
        return $query->orderBy('orden');
    }

    public function scopeInternas($query)
    {
        return $query->where('tipo', 'interna');
    }

    public function scopeTematicas($query)
    {
        return $query->where('tipo', 'tematica');
    }

    // Métodos auxiliares
    public function getTotalTareasPoi()
    {
        return $this->poiTareas()->count();
    }

    public function getTareasCompletadas()
    {
        return $this->poiTareas()->where('estado', 'completado')->count();
    }

    public function getPromedioAvance()
    {
        return $this->poiTareas()->avg('porcentaje_cumplimiento') ?? 0;
    }

    public function getEstadisticasPorEstado()
    {
        return $this->poiTareas()
            ->selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado')
            ->toArray();
    }

    public function getTareasRetrasadas()
    {
        return $this->poiTareas()
            ->where('fecha_limite', '<', now())
            ->where('estado', '!=', 'completado')
            ->count();
    }
}
