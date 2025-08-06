<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluacionTrl extends Model
{
    use HasFactory;

    protected $table = 'evaluaciones_trl';
    protected $primaryKey = 'id_evaluacion_trl';
    public $timestamps = true;

    protected $fillable = [
        'id_transferencia',
        'nivel_trl_anterior',
        'nivel_trl_actual',
        'fecha_evaluacion',
        'evaluado_por',
        'justificacion',
        'evidencias',
        'observaciones',
        'recomendaciones',
        'proxima_evaluacion',
        'aprobado',
        'aprobado_por',
        'fecha_aprobacion',
        'activo'
    ];

    protected $casts = [
        'fecha_evaluacion' => 'date',
        'proxima_evaluacion' => 'date',
        'fecha_aprobacion' => 'datetime',
        'evidencias' => 'array',
        'aprobado' => 'boolean',
        'activo' => 'boolean'
    ];

    /**
     * Relaciones
     */
    public function transferencia()
    {
        return $this->belongsTo(TransferenciaTecnologica::class, 'id_transferencia');
    }

    public function evaluador()
    {
        return $this->belongsTo(User::class, 'evaluado_por');
    }

    public function aprobador()
    {
        return $this->belongsTo(User::class, 'aprobado_por');
    }

    public function nivelTrlAnterior()
    {
        return $this->belongsTo(NivelTrl::class, 'nivel_trl_anterior', 'nivel');
    }

    public function nivelTrlActual()
    {
        return $this->belongsTo(NivelTrl::class, 'nivel_trl_actual', 'nivel');
    }

    /**
     * Scopes
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    public function scopeAprobados($query)
    {
        return $query->where('aprobado', true);
    }

    public function scopePendientes($query)
    {
        return $query->where('aprobado', false);
    }

    /**
     * Accessors
     */
    public function getEstadoBadgeAttribute()
    {
        return $this->aprobado ? 'success' : 'warning';
    }

    public function getEstadoTextoAttribute()
    {
        return $this->aprobado ? 'Aprobado' : 'Pendiente';
    }

    public function getAvanceTrlAttribute()
    {
        if (!$this->nivel_trl_anterior) {
            return 'Evaluación inicial';
        }
        
        $diferencia = $this->nivel_trl_actual - $this->nivel_trl_anterior;
        
        if ($diferencia > 0) {
            return "Avance de {$diferencia} nivel(es)";
        } elseif ($diferencia < 0) {
            return "Retroceso de " . abs($diferencia) . " nivel(es)";
        } else {
            return "Sin cambios";
        }
    }

    /**
     * Eventos del modelo
     */
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            if (auth()->check()) {
                $model->evaluado_por = auth()->id();
            }
        });
        
        static::updated(function ($model) {
            // Si se aprueba la evaluación, actualizar el nivel TRL en la transferencia
            if ($model->wasChanged('aprobado') && $model->aprobado) {
                $model->transferencia()->update([
                    'nivel_trl' => $model->nivel_trl_actual
                ]);
            }
        });
    }
}
