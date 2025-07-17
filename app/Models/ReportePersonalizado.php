<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ReportePersonalizado extends Model
{
    protected $table = 'reporte_personalizado';
    protected $primaryKey = 'id_reporte';
    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'id_usuario',
        'nombre',
        'descripcion',
        'modelo_base',
        'columnas_seleccionadas',
        'filtros',
        'ordenamiento',
        'es_publico',
        'activo'
    ];

    protected $casts = [
        'columnas_seleccionadas' => 'array',
        'filtros' => 'array',
        'ordenamiento' => 'array',
        'es_publico' => 'boolean',
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Usuario que creó este reporte
     */
    public function usuario()
    {
        return $this->belongsTo(\App\Models\User::class, 'id_usuario', 'id');
    }

    /**
     * Scope para reportes accesibles por el usuario actual
     * (propios o públicos)
     */
    public function scopeAccesiblesPorUsuario($query)
    {
        $userId = Auth::id();
        
        return $query->where(function(Builder $q) use ($userId) {
            $q->where('id_usuario', $userId)
              ->orWhere('es_publico', true);
        })->where('activo', true);
    }

    /**
     * Scope para reportes propios del usuario
     */
    public function scopePropios($query)
    {
        return $query->where('id_usuario', Auth::id())
                    ->where('activo', true);
    }

    /**
     * Scope para reportes públicos
     */
    public function scopePublicos($query)
    {
        return $query->where('es_publico', true)
                    ->where('activo', true);
    }
}
