<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class ReporteProgramado extends Model
{
    protected $table = 'reporte_programado';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'id_reporte',
        'id_usuario',
        'frecuencia',
        'formato',
        'enviar_email',
        'guardar_archivo',
        'activo',
        'proxima_ejecucion',
        'ultima_ejecucion',
        'ultimo_estado',
        'ultimo_error',
        'total_ejecuciones',
        'intentos_fallidos'
    ];

    protected $casts = [
        'enviar_email' => 'boolean',
        'guardar_archivo' => 'boolean',
        'activo' => 'boolean',
        'proxima_ejecucion' => 'datetime',
        'ultima_ejecucion' => 'datetime',
        'total_ejecuciones' => 'integer',
        'intentos_fallidos' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Relación con el reporte personalizado
     */
    public function reporte(): BelongsTo
    {
        return $this->belongsTo(ReportePersonalizado::class, 'id_reporte', 'id_reporte');
    }

    /**
     * Relación con el usuario
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'id_usuario', 'id_usuario');
    }

    /**
     * Scope para reportes activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Scope para reportes pendientes de ejecución
     */
    public function scopePendientes($query)
    {
        return $query->where('activo', true)
                    ->where('proxima_ejecucion', '<=', now());
    }

    /**
     * Scope para reportes por frecuencia
     */
    public function scopePorFrecuencia($query, string $frecuencia)
    {
        return $query->where('frecuencia', $frecuencia);
    }

    /**
     * Scope para reportes ejecutados en un rango de fechas
     */
    public function scopeEjecutadosEntre($query, Carbon $desde, Carbon $hasta)
    {
        return $query->whereBetween('ultima_ejecucion', [$desde, $hasta]);
    }

    /**
     * Verifica si el reporte debe ejecutarse
     */
    public function debeEjecutarse(): bool
    {
        return $this->activo && 
               $this->proxima_ejecucion && 
               $this->proxima_ejecucion->lte(now());
    }

    /**
     * Obtiene el estado legible del último resultado
     */
    public function getEstadoLegibleAttribute(): string
    {
        switch ($this->ultimo_estado) {
            case 'exitoso':
                return 'Ejecutado correctamente';
            case 'fallido':
                return 'Error en ejecución';
            case 'pendiente':
                return 'Pendiente de ejecución';
            default:
                return 'Sin ejecutar';
        }
    }

    /**
     * Obtiene la frecuencia en formato legible
     */
    public function getFrecuenciaLegibleAttribute(): string
    {
        switch ($this->frecuencia) {
            case 'diario':
                return 'Diariamente';
            case 'semanal':
                return 'Semanalmente';
            case 'mensual':
                return 'Mensualmente';
            case 'trimestral':
                return 'Trimestralmente';
            case 'anual':
                return 'Anualmente';
            default:
                return ucfirst($this->frecuencia);
        }
    }

    /**
     * Obtiene el tiempo hasta la próxima ejecución
     */
    public function getTiempoHastaProximaEjecucionAttribute(): string
    {
        if (!$this->proxima_ejecucion) {
            return 'No programado';
        }

        $diff = now()->diffInMinutes($this->proxima_ejecucion, false);
        
        if ($diff < 0) {
            return 'Pendiente de ejecución';
        } elseif ($diff < 60) {
            return "En {$diff} minutos";
        } elseif ($diff < 1440) {
            $horas = floor($diff / 60);
            return "En {$horas} horas";
        } else {
            $dias = floor($diff / 1440);
            return "En {$dias} días";
        }
    }

    /**
     * Obtiene la tasa de éxito del reporte
     */
    public function getTasaExitoAttribute(): float
    {
        if ($this->total_ejecuciones == 0) {
            return 0;
        }

        $exitosos = $this->total_ejecuciones - $this->intentos_fallidos;
        return round(($exitosos / $this->total_ejecuciones) * 100, 2);
    }

    /**
     * Marca el reporte como ejecutado exitosamente
     */
    public function marcarComoExitoso(): void
    {
        $this->update([
            'ultima_ejecucion' => now(),
            'ultimo_estado' => 'exitoso',
            'ultimo_error' => null,
            'intentos_fallidos' => 0,
            'total_ejecuciones' => $this->total_ejecuciones + 1
        ]);
    }

    /**
     * Marca el reporte como fallido
     */
    public function marcarComoFallido(string $error): void
    {
        $this->update([
            'ultima_ejecucion' => now(),
            'ultimo_estado' => 'fallido',
            'ultimo_error' => $error,
            'intentos_fallidos' => $this->intentos_fallidos + 1
        ]);
    }

    /**
     * Desactiva el reporte programado
     */
    public function desactivar(): void
    {
        $this->update(['activo' => false]);
    }

    /**
     * Activa el reporte programado
     */
    public function activar(): void
    {
        $this->update(['activo' => true]);
    }
}
