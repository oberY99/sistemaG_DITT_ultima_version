<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProyectoCumplimiento extends Model
{
    use HasFactory;

    /**
     * El nombre de la tabla asociada al modelo.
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
     *
     * @var array
     */
    protected $fillable = [
        'id_proyecto_subvencionado',
        'titulo',
        'descripcion',
        'estado',
        'prioridad',
        'fecha_inicio',
        'fecha_vencimiento',
        'fecha_completado',
        'porcentaje_avance',
        'observaciones',
        'riesgos_identificados',
        'acciones_correctivas',
    ];

    /**
     * Los atributos que deben ser convertidos a tipos específicos.
     * ⚠️ CORREGIDO: En Laravel 9+ se usa $casts en lugar de $dates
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
     * ✅ NUEVA: Relación con informes
     */
    public function informes()
    {
        return $this->hasMany(Informes::class, 'id_cumplimiento', 'id');
    }

    /**
     * ✅ NUEVO: Scope para cumplimientos activos
     */
    public function scopeActivos($query)
    {
        return $query->whereIn('estado', ['Pendiente', 'En Progreso', 'En Revisión']);
    }

    /**
     * ✅ NUEVO: Scope por estado
     */
    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado', $estado);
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
     * ✅ NUEVO: Obtener el nombre completo para mostrar en select
     */
    public function getNombreCompletoAttribute()
    {
        $proyecto = $this->proyecto_titulo ?? 'Sin proyecto';
        return "{$proyecto} - Cumplimiento #{$this->id}";
    }

    /**
     * ✅ NUEVO: Obtener color del estado para UI
     */
    public function getEstadoColorAttribute()
    {
        $colores = [
            'Pendiente' => 'warning',
            'En Progreso' => 'primary', 
            'En Revisión' => 'info',
            'Completado' => 'success',
            'Vencido' => 'danger',
            'Cancelado' => 'secondary',
        ];

        return $colores[$this->estado] ?? 'secondary';
    }

    /**
     * ✅ NUEVO: Verificar si está vencido
     */
    public function getEstaVencidoAttribute()
    {
        if (!$this->fecha_vencimiento || $this->estado === 'Completado') {
            return false;
        }

        return $this->fecha_vencimiento->isPast();
    }

    /**
     * ✅ NUEVO: Obtener días restantes
     */
    public function getDiasRestantesAttribute()
    {
        if (!$this->fecha_vencimiento || $this->estado === 'Completado') {
            return null;
        }

        return now()->diffInDays($this->fecha_vencimiento, false);
    }
}