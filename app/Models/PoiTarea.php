<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoiTarea extends Model
{
    use HasFactory;

    protected $fillable = [
        'area_id',
        'area_tematica_id',
        'usuario_id',
        'tarea_operativa_poi_2025',
        'descripcion',
        'unidad_medida',
        'meta_anual',
        'resultado_actual',
        'porcentaje_cumplimiento',
        'propuesta_mejora_ajustes',
        'fecha_inicio',
        'fecha_limite',
        'estado',
        'prioridad',
        'observaciones',
        'ultima_actualizacion',
        'responsable_seguimiento_id',
        'activo'
    ];

    protected $casts = [
        'meta_anual' => 'decimal:2',
        'resultado_actual' => 'decimal:2',
        'porcentaje_cumplimiento' => 'decimal:2',
        'fecha_inicio' => 'date',
        'fecha_limite' => 'date',
        'ultima_actualizacion' => 'date',
        'activo' => 'boolean'
    ];

    // Relaciones
    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id', 'id_usuario');
    }

    public function responsableSeguimiento()
    {
        return $this->belongsTo(Usuario::class, 'responsable_seguimiento_id', 'id_usuario');
    }

    public function areaTematica()
    {
        return $this->belongsTo(Area::class, 'area_tematica_id');
    }

    // Scopes
    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }

    public function scopePorArea($query, $areaId)
    {
        return $query->where('area_id', $areaId);
    }

    public function scopePorUsuario($query, $usuarioId)
    {
        return $query->where('usuario_id', $usuarioId);
    }

    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    public function scopeRetrasadas($query)
    {
        return $query->where('fecha_limite', '<', now())
                    ->where('estado', '!=', 'completado');
    }

    public function scopeProximasAVencer($query, $dias = 7)
    {
        return $query->whereBetween('fecha_limite', [now(), now()->addDays($dias)])
                    ->where('estado', '!=', 'completado');
    }

    // Mutadores
    public function setResultadoActualAttribute($value)
    {
        $this->attributes['resultado_actual'] = $value;
        $this->calcularPorcentajeCumplimiento();
    }

    // Métodos auxiliares
    public function calcularPorcentajeCumplimiento()
    {
        if ($this->meta_anual > 0) {
            $porcentaje = ($this->resultado_actual / $this->meta_anual) * 100;
            $this->attributes['porcentaje_cumplimiento'] = min($porcentaje, 100);
        }
    }

    public function actualizarProgreso($nuevoResultado, $observaciones = null)
    {
        $this->resultado_actual = $nuevoResultado;
        $this->calcularPorcentajeCumplimiento();
        $this->ultima_actualizacion = now();

        if ($observaciones) {
            $this->observaciones = $observaciones;
        }

        // Actualizar estado automáticamente
        if ($this->porcentaje_cumplimiento >= 100) {
            $this->estado = 'completado';
        } elseif ($this->porcentaje_cumplimiento > 0) {
            $this->estado = 'en_progreso';
        }

        $this->save();
    }

    public function estaRetrasada()
    {
        return $this->fecha_limite &&
               $this->fecha_limite < now() &&
               $this->estado !== 'completado';
    }

    public function diasParaVencer()
    {
        if (!$this->fecha_limite) return null;

        $dias = now()->diffInDays($this->fecha_limite, false);
        return $dias;
    }

    public function getEstadoColorAttribute()
    {
        return [
            'pendiente' => '#ffc107',
            'en_progreso' => '#17a2b8',
            'completado' => '#28a745',
            'retrasado' => '#dc3545'
        ][$this->estado] ?? '#6c757d';
    }

    public function getPrioridadColorAttribute()
    {
        return [
            'baja' => '#28a745',
            'media' => '#ffc107',
            'alta' => '#fd7e14',
            'critica' => '#dc3545'
        ][$this->prioridad] ?? '#6c757d';
    }
}
