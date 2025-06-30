<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Subvenciones extends Model
{
    use HasFactory;

    protected $table = 'subvenciones';
    protected $primaryKey = 'id_subvencion';
    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'codigo_subvencion',
        'nombre_programa',
        'entidad_financiadora',
        'monto_solicitado',
        'monto_aprobado',
        'fecha_convocatoria',
        'fecha_presentacion',
        'fecha_resolucion',
        'estado_subvencion',
        'id_proyecto', // Relación con proyecto
        'observaciones',
        'documentos_adjuntos',
        'numero_expediente',
        'modalidad_subvencion',
        'duracion_meses',
        'porcentaje_financiacion',
        'contrapartida_requerida',
        'activo'
    ];
    
    protected $casts = [
        'fecha_convocatoria' => 'date',
        'fecha_presentacion' => 'date',
        'fecha_resolucion' => 'date',
        'monto_solicitado' => 'decimal:2',
        'monto_aprobado' => 'decimal:2',
        'contrapartida_requerida' => 'decimal:2',
        'porcentaje_financiacion' => 'decimal:2',
        'duracion_meses' => 'integer',
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // ========== RELACIONES ==========

    /**
     * Relación con el proyecto subvencionado
     */
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    /**
     * Una subvención puede tener muchos documentos
     */
    public function documentos()
    {
        return $this->hasMany(DocumentoSubvencion::class, 'id_subvencion', 'id_subvencion');
    }

    /**
     * Una subvención puede tener muchos seguimientos
     */
    public function seguimientos()
    {
        return $this->hasMany(SeguimientoSubvencion::class, 'id_subvencion', 'id_subvencion');
    }

    // ========== SCOPES ==========

    /**
     * Scope para subvenciones activas
     */
    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Scope para subvenciones por estado
     */
    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado_subvencion', $estado);
    }

    /**
     * Scope para subvenciones aprobadas
     */
    public function scopeAprobadas($query)
    {
        return $query->where('estado_subvencion', 'APROBADA');
    }

    /**
     * Scope para subvenciones pendientes
     */
    public function scopePendientes($query)
    {
        return $query->where('estado_subvencion', 'PENDIENTE');
    }

    /**
     * Scope para subvenciones rechazadas
     */
    public function scopeRechazadas($query)
    {
        return $query->where('estado_subvencion', 'RECHAZADA');
    }

    /**
     * Scope para búsqueda general
     */
    public function scopeBuscar($query, $termino)
    {
        return $query->where(function($q) use ($termino) {
            $q->where('codigo_subvencion', 'like', "%{$termino}%")
              ->orWhere('nombre_programa', 'like', "%{$termino}%")
              ->orWhere('entidad_financiadora', 'like', "%{$termino}%")
              ->orWhere('numero_expediente', 'like', "%{$termino}%")
              ->orWhereHas('proyecto', function($pq) use ($termino) {
                  $pq->where('titulo', 'like', "%{$termino}%")
                    ->orWhere('codigo', 'like', "%{$termino}%");
              });
        });
    }

    /**
     * Scope para subvenciones por entidad financiadora
     */
    public function scopePorEntidadFinanciadora($query, $entidad)
    {
        return $query->where('entidad_financiadora', 'like', "%{$entidad}%");
    }

    /**
     * Scope para subvenciones por rango de fechas
     */
    public function scopePorRangoFechas($query, $fechaInicio, $fechaFin)
    {
        return $query->whereBetween('fecha_convocatoria', [$fechaInicio, $fechaFin]);
    }

    /**
     * Scope para subvenciones de este año
     */
    public function scopeEsteAno($query)
    {
        return $query->whereYear('fecha_convocatoria', date('Y'));
    }

    // ========== MÉTODOS ESTÁTICOS ==========

    /**
     * Generar código único para subvención
     */
    public static function generarCodigo()
    {
        try {
            $year = date('Y');
            $count = self::whereYear('created_at', $year)->count() + 1;
            return 'SUBV-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        } catch (\Exception $e) {
            return 'SUBV-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        }
    }

    /**
     * Obtener estadísticas de subvenciones
     */
    public static function obtenerEstadisticas()
    {
        try {
            return [
                'total' => self::count(),
                'activas' => self::activas()->count(),
                'aprobadas' => self::aprobadas()->count(),
                'pendientes' => self::pendientes()->count(),
                'rechazadas' => self::rechazadas()->count(),
                'este_ano' => self::esteAno()->count(),
                'monto_total_solicitado' => self::activas()->sum('monto_solicitado'),
                'monto_total_aprobado' => self::aprobadas()->sum('monto_aprobado'),
                'promedio_financiacion' => self::aprobadas()->avg('porcentaje_financiacion'),
                'entidades_unicas' => self::activas()->distinct('entidad_financiadora')->count('entidad_financiadora'),
            ];
        } catch (\Exception $e) {
            return [
                'total' => 0,
                'activas' => 0,
                'aprobadas' => 0,
                'pendientes' => 0,
                'rechazadas' => 0,
                'este_ano' => 0,
                'monto_total_solicitado' => 0,
                'monto_total_aprobado' => 0,
                'promedio_financiacion' => 0,
                'entidades_unicas' => 0,
            ];
        }
    }

    /**
     * Obtener entidades financiadoras únicas
     */
    public static function obtenerEntidadesFinanciadoras()
    {
        try {
            return self::activas()
                      ->distinct('entidad_financiadora')
                      ->pluck('entidad_financiadora')
                      ->filter()
                      ->sort()
                      ->values();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    // ========== ACCESSORS ==========

    /**
     * Código formateado para mostrar
     */
    public function getCodigoFormateadoAttribute()
    {
        return strtoupper($this->codigo_subvencion ?? 'N/A');
    }

    /**
     * Monto solicitado formateado
     */
    public function getMontoSolicitadoFormateadoAttribute()
    {
        return 'S/. ' . number_format($this->monto_solicitado ?? 0, 2);
    }

    /**
     * Monto aprobado formateado
     */
    public function getMontoAprobadoFormateadoAttribute()
    {
        return 'S/. ' . number_format($this->monto_aprobado ?? 0, 2);
    }

    /**
     * Porcentaje de financiación formateado
     */
    public function getPorcentajeFinanciacionFormateadoAttribute()
    {
        return number_format($this->porcentaje_financiacion ?? 0, 1) . '%';
    }

    /**
     * Contrapartida formateada
     */
    public function getContrapartidaFormateadaAttribute()
    {
        return 'S/. ' . number_format($this->contrapartida_requerida ?? 0, 2);
    }

    /**
     * Fecha de convocatoria formateada
     */
    public function getFechaConvocatoriaFormateadaAttribute()
    {
        return $this->fecha_convocatoria ? $this->fecha_convocatoria->format('d/m/Y') : '-';
    }

    /**
     * Fecha de presentación formateada
     */
    public function getFechaPresentacionFormateadaAttribute()
    {
        return $this->fecha_presentacion ? $this->fecha_presentacion->format('d/m/Y') : '-';
    }

    /**
     * Fecha de resolución formateada
     */
    public function getFechaResolucionFormateadaAttribute()
    {
        return $this->fecha_resolucion ? $this->fecha_resolucion->format('d/m/Y') : '-';
    }

    /**
     * Color del estado para UI
     */
    public function getEstadoColorAttribute()
    {
        $colores = [
            'PENDIENTE' => 'warning',
            'EN_EVALUACION' => 'info',
            'APROBADA' => 'success',
            'RECHAZADA' => 'danger',
            'CANCELADA' => 'secondary',
            'EN_EJECUCION' => 'primary',
            'FINALIZADA' => 'dark',
        ];

        return $colores[$this->estado_subvencion] ?? 'secondary';
    }

    /**
     * Icono del estado para UI
     */
    public function getEstadoIconoAttribute()
    {
        $iconos = [
            'PENDIENTE' => 'fas fa-clock',
            'EN_EVALUACION' => 'fas fa-search',
            'APROBADA' => 'fas fa-check-circle',
            'RECHAZADA' => 'fas fa-times-circle',
            'CANCELADA' => 'fas fa-ban',
            'EN_EJECUCION' => 'fas fa-play-circle',
            'FINALIZADA' => 'fas fa-flag-checkered',
        ];

        return $iconos[$this->estado_subvencion] ?? 'fas fa-question-circle';
    }

    /**
     * Duración formateada
     */
    public function getDuracionFormateadaAttribute()
    {
        if (!$this->duracion_meses) return '-';
        
        $anos = intval($this->duracion_meses / 12);
        $meses = $this->duracion_meses % 12;
        
        $resultado = [];
        if ($anos > 0) {
            $resultado[] = $anos . ' año' . ($anos > 1 ? 's' : '');
        }
        if ($meses > 0) {
            $resultado[] = $meses . ' mes' . ($meses > 1 ? 'es' : '');
        }
        
        return implode(' y ', $resultado);
    }

    /**
     * Tiempo transcurrido desde la presentación
     */
    public function getTiempoTranscurridoAttribute()
    {
        if (!$this->fecha_presentacion) return '-';
        
        return $this->fecha_presentacion->diffForHumans();
    }

    /**
     * Progreso basado en el estado
     */
    public function getProgresoAttribute()
    {
        $progresoPorEstado = [
            'PENDIENTE' => 20,
            'EN_EVALUACION' => 50,
            'APROBADA' => 75,
            'EN_EJECUCION' => 90,
            'FINALIZADA' => 100,
            'RECHAZADA' => 0,
            'CANCELADA' => 0,
        ];

        return $progresoPorEstado[$this->estado_subvencion] ?? 0;
    }

    /**
     * Verificar si está aprobada
     */
    public function getEstaAprobadaAttribute()
    {
        return in_array($this->estado_subvencion, ['APROBADA', 'EN_EJECUCION', 'FINALIZADA']);
    }

    /**
     * Verificar si está en proceso
     */
    public function getEstaEnProcesoAttribute()
    {
        return in_array($this->estado_subvencion, ['PENDIENTE', 'EN_EVALUACION', 'EN_EJECUCION']);
    }

    /**
     * Verificar si puede editarse
     */
    public function getPuedeEditarseAttribute()
    {
        return $this->activo && in_array($this->estado_subvencion, ['PENDIENTE', 'EN_EVALUACION']);
    }

    /**
     * Verificar si puede eliminarse
     */
    public function getPuedeEliminarseAttribute()
    {
        return $this->activo && $this->estado_subvencion === 'PENDIENTE';
    }

    /**
     * Obtener nombre corto de la entidad financiadora
     */
    public function getEntidadCortoAttribute()
    {
        return \Str::limit($this->entidad_financiadora ?? '', 20);
    }

    /**
     * Obtener nombre corto del programa
     */
    public function getProgramaCortoAttribute()
    {
        return \Str::limit($this->nombre_programa ?? '', 30);
    }

    // ========== MÉTODOS DE VALIDACIÓN ==========

    /**
     * Validar datos de subvención
     */
    public static function validarDatos($datos)
    {
        $errores = [];

        if (empty($datos['nombre_programa'])) {
            $errores[] = 'El nombre del programa es obligatorio';
        }

        if (empty($datos['entidad_financiadora'])) {
            $errores[] = 'La entidad financiadora es obligatoria';
        }

        if (empty($datos['monto_solicitado']) || $datos['monto_solicitado'] <= 0) {
            $errores[] = 'El monto solicitado debe ser mayor a 0';
        }

        if (!empty($datos['monto_aprobado']) && $datos['monto_aprobado'] < 0) {
            $errores[] = 'El monto aprobado no puede ser negativo';
        }

        if (!empty($datos['porcentaje_financiacion']) && 
            ($datos['porcentaje_financiacion'] < 0 || $datos['porcentaje_financiacion'] > 100)) {
            $errores[] = 'El porcentaje de financiación debe estar entre 0 y 100';
        }

        return $errores;
    }

    // ========== MÉTODOS PARA REPORTES ==========

    /**
     * Obtener estadísticas por entidad financiadora
     */
    public static function estadisticasPorEntidad()
    {
        try {
            return self::selectRaw('
                entidad_financiadora,
                COUNT(*) as total_subvenciones,
                SUM(CASE WHEN estado_subvencion = "APROBADA" THEN 1 ELSE 0 END) as aprobadas,
                SUM(monto_solicitado) as monto_total_solicitado,
                SUM(monto_aprobado) as monto_total_aprobado,
                AVG(porcentaje_financiacion) as promedio_financiacion
            ')
            ->where('activo', true)
            ->groupBy('entidad_financiadora')
            ->orderBy('monto_total_aprobado', 'desc')
            ->get();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    /**
     * Obtener subvenciones por año
     */
    public static function subvencionePorAno($ano = null)
    {
        $ano = $ano ?? date('Y');
        
        try {
            return self::selectRaw('
                MONTH(fecha_convocatoria) as mes,
                COUNT(*) as total,
                SUM(CASE WHEN estado_subvencion = "APROBADA" THEN 1 ELSE 0 END) as aprobadas,
                SUM(monto_solicitado) as monto_solicitado,
                SUM(monto_aprobado) as monto_aprobado
            ')
            ->whereYear('fecha_convocatoria', $ano)
            ->where('activo', true)
            ->groupBy('mes')
            ->orderBy('mes')
            ->get();
        } catch (\Exception $e) {
            return collect([]);
        }
    }
}