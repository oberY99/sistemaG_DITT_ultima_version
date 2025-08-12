<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class ProyectoCumplimiento extends Model
{
    use HasFactory;

    /**
     * El nombre de la tabla asociada al modelo.
     * IMPORTANTE: Tu tabla se llama 'cumplimiento' no 'proyecto_cumplimiento'
     *
     * @var string
     */
    protected $table = 'cumplimiento';

    /**
     * La clave primaria de la tabla.
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Los atributos que se pueden asignar masivamente.
     * AGREGADO: campos faltantes
     *
     * @var array
     */
    protected $fillable = [
        'id_proyecto_subvencionado',
        'titulo',
        'descripcion',              // AGREGADO
        'porcentaje_avance',
        'estado',
        'prioridad',               // AGREGADO
        'fecha_inicio',
        'fecha_vencimiento',
        'fecha_completado',
        'observaciones',           // AGREGADO
        'riesgos_identificados',   // AGREGADO
        'acciones_correctivas',    // AGREGADO
    ];

    /**
     * Los atributos que deben ser convertidos a tipos específicos.
     *
     * @var array
     */
    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_vencimiento' => 'date',
        'fecha_completado' => 'date',
        'porcentaje_avance' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Mutador para asegurar el formato de porcentaje_avance
    public function setPorcentajeAvanceAttribute($value)
    {
        $this->attributes['porcentaje_avance'] = $value !== null ? number_format((float)$value, 2, '.', '') : null;
    }

    // Accesor para formatear el valor al recuperarlo
    public function getPorcentajeAvanceAttribute($value)
    {
        return $value !== null && is_numeric($value) ? (float)$value : 0.00;
    }

    /**
     * Relación con el modelo Proyecto.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto_subvencionado', 'id_proyecto');
    }

    /**
     * Relación con los informes.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function informes()
    {
        return $this->hasMany(Informes::class, 'id_cumplimiento', 'id');
    }

    /**
     * Scope para cumplimientos activos.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActivos($query)
    {
        return $query->whereIn('estado', ['Pendiente', 'En Progreso', 'En Riesgo']);
    }

    /**
     * Scope por estado.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $estado
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
    }

    /**
     * Scope para filtrar por año.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param int $ano
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDelAno($query, $ano)
    {
        return $query->whereYear('fecha_vencimiento', $ano);
    }

    /**
     * Scope para buscar.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $termino
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBuscar($query, $termino)
    {
        return $query->where(function ($q) use ($termino) {
            $q->where('estado', 'like', '%' . $termino . '%')
              ->orWhere('id_proyecto_subvencionado', 'like', '%' . $termino . '%')
              ->orWhere('titulo', 'like', '%' . $termino . '%')
              ->orWhereHas('proyecto', function ($q) use ($termino) {
                  $q->where('titulo', 'like', '%' . $termino . '%');
              });
        });
    }

    /**
     * Obtener el título del proyecto relacionado.
     *
     * @return string|null
     */
    public function getProyectoTituloAttribute()
    {
        return optional($this->proyecto)->titulo;
    }

    /**
     * Obtener la descripción del proyecto relacionado.
     *
     * @return string|null
     */
    public function getProyectoDescripcionAttribute()
    {
        return optional($this->proyecto)->descripcion;
    }

    /**
     * Obtener el nombre completo para mostrar en select.
     *
     * @return string
     */
    public function getNombreCompletoAttribute()
    {
        $proyecto = $this->proyecto_titulo ?? 'Sin proyecto';
        return "{$proyecto} - Cumplimiento #{$this->id}";
    }

    /**
     * Obtener color del estado para UI (compatible con Bootstrap).
     *
     * @return string
     */
    public function getEstadoColorAttribute()
    {
        $colores = [
            'Pendiente' => 'warning',
            'En Progreso' => 'primary',
            'En Riesgo' => 'warning',
            'Completado' => 'success',
            'Retrasado' => 'danger',
            'Vencido' => 'danger',
            'Cancelado' => 'secondary',
        ];

        return $colores[$this->estado] ?? 'secondary';
    }

    /**
     * Verificar si está vencido.
     *
     * @return bool
     */
    public function getEstaVencidoAttribute()
    {
        if (!$this->fecha_vencimiento || in_array($this->estado, ['Completado', 'Cancelado'])) {
            return false;
        }

        return $this->fecha_vencimiento->isPast();
    }

    /**
     * Obtener días restantes.
     *
     * @return int|null
     */
    public function getDiasRestantesAttribute()
    {
        if (!$this->fecha_vencimiento || in_array($this->estado, ['Completado', 'Cancelado'])) {
            return null;
        }

        return now()->diffInDays($this->fecha_vencimiento, false);
    }

    /**
     * Obtener el mes del cumplimiento para el cronograma.
     *
     * @return int|null
     */
    public function getMesCumplimientoAttribute()
    {
        return $this->fecha_vencimiento ? Carbon::parse($this->fecha_vencimiento)->month : null;
    }

    /**
     * Obtener el nombre del mes en español.
     *
     * @return string
     */
    public function getNombreMesAttribute()
    {
        $meses = [
            1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
            5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
            9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
        ];

        return $meses[$this->mes_cumplimiento] ?? 'Sin mes';
    }

    /**
     * Obtener clase CSS para la barra de progreso.
     *
     * @return string
     */
    public function getProgressClassAttribute()
    {
        return match ($this->estado) {
            'Completado' => 'bg-success',
            'En Progreso' => 'bg-primary',
            'Retrasado' => 'bg-danger',
            'En Riesgo' => 'bg-warning',
            default => 'bg-secondary'
        };
    }

    /**
     * Verificar si el cumplimiento necesita atención urgente.
     *
     * @return bool
     */
    public function getNecesitaAtencionAttribute()
    {
        if ($this->esta_vencido) {
            return true;
        }

        if ($this->dias_restantes !== null && $this->dias_restantes <= 3 && $this->dias_restantes >= 0) {
            return true;
        }

        if (in_array($this->estado, ['En Riesgo', 'Retrasado'])) {
            return true;
        }

        return false;
    }

    // NUEVOS MÉTODOS AGREGADOS PARA COMPATIBILIDAD
    
    /**
     * Obtener estado de cumplimiento formateado
     *
     * @return array
     */
    public function getEstadoCumplimientoAttribute()
    {
        if ($this->fecha_completado) {
            return [
                'texto' => $this->fecha_completado->format('d/m/Y'),
                'clase' => 'text-success',
                'icono' => 'fas fa-check-circle'
            ];
        } else {
            return [
                'texto' => 'Sin cumplir',
                'clase' => 'text-warning',
                'icono' => 'fas fa-clock'
            ];
        }
    }

    /**
     * Verificar si puede ser editado
     *
     * @return bool
     */
    public function getPuedeEditarseAttribute()
    {
        return !in_array($this->estado, ['Completado', 'Cancelado']);
    }

    /**
     * Obtener porcentaje como entero para inputs
     *
     * @return int
     */
    public function getPorcentajeEnteroAttribute()
    {
        return (int) $this->porcentaje_avance;
    }

    /**
     * Obtener fechas formateadas para inputs date
     *
     * @return array
     */
    public function getFechasFormateasdas()
    {
        return [
            'fecha_inicio' => $this->fecha_inicio ? $this->fecha_inicio->format('Y-m-d') : '',
            'fecha_vencimiento' => $this->fecha_vencimiento ? $this->fecha_vencimiento->format('Y-m-d') : '',
            'fecha_completado' => $this->fecha_completado ? $this->fecha_completado->format('Y-m-d') : '',
        ];
    }
}