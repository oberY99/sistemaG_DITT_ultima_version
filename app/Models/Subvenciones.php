<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subvenciones extends Model
{
    use HasFactory;

    // ⭐ CONFIGURACIÓN DE TABLA CORREGIDA
    protected $table = 'proyectos_subvencionados';
    protected $primaryKey = 'id_proyecto';
    public $incrementing = true;
    protected $keyType = 'int';

    // ⭐ SOLO LOS CAMPOS QUE EXISTEN EN TU TABLA
    protected $fillable = [
        'id_proyecto',
        'nombre_subvencion',
        'entidad_financiadora',
        'monto_subvencion',
        'fecha_inicio_subvencion',
        'fecha_fin_subvencion',
        'estado_subvencion',
        'codigo_subvencion',
        'observaciones',
        'created_at',
        'updated_at'
    ];

    // ⭐ SOLO LOS CASTS NECESARIOS
    protected $casts = [
        'fecha_inicio_subvencion' => 'date',
        'fecha_fin_subvencion' => 'date',
        'monto_subvencion' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ⭐ FECHAS SIMPLIFICADAS
    protected $dates = [
        'fecha_inicio_subvencion',
        'fecha_fin_subvencion',
        'created_at',
        'updated_at'
    ];

    // ================= RELACIONES =================

    /**
     * Relación con el modelo Proyecto (si existe)
     */
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    // ================= SCOPES CORREGIDOS =================

    /**
     * Scope para obtener solo registros activos
     * Como tu tabla no tiene campo 'activo', filtramos por estado
     */
    public function scopeActivas($query)
    {
        return $query->where('estado_subvencion', '!=', 'CANCELADA')
                     ->where('estado_subvencion', '!=', 'RECHAZADA');
    }

    /**
     * Scope para buscar por texto (solo campos que existen)
     */
    public function scopeBuscar($query, $termino)
    {
        return $query->where(function ($q) use ($termino) {
            $q->where('nombre_subvencion', 'like', "%{$termino}%")
              ->orWhere('entidad_financiadora', 'like', "%{$termino}%")
              ->orWhere('codigo_subvencion', 'like', "%{$termino}%")
              ->orWhere('observaciones', 'like', "%{$termino}%");
        });
    }

    /**
     * Scope para filtrar por estado
     */
    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado_subvencion', $estado);
    }

    /**
     * Scope para filtrar por entidad financiadora
     */
    public function scopePorEntidadFinanciadora($query, $entidad)
    {
        return $query->where('entidad_financiadora', 'like', "%{$entidad}%");
    }

    /**
     * Scope para obtener subvenciones del año actual
     */
    public function scopeDelAnoActual($query)
    {
        return $query->whereYear('created_at', date('Y'));
    }

    // ================= MÉTODOS ESTÁTICOS CORREGIDOS =================

    /**
     * Generar código único para subvención
     */
    public static function generarCodigo()
    {
        try {
            $year = date('Y');
            $ultimo = self::where('codigo_subvencion', 'like', "SUB-{$year}-%")
                         ->orderBy('codigo_subvencion', 'desc')
                         ->first();

            if ($ultimo && preg_match('/SUB-' . $year . '-(\d+)/', $ultimo->codigo_subvencion, $matches)) {
                $numero = intval($matches[1]) + 1;
            } else {
                $numero = 1;
            }

            return 'SUB-' . $year . '-' . str_pad($numero, 3, '0', STR_PAD_LEFT);
        } catch (\Exception $e) {
            // Si hay error, generar código simple
            return 'SUB-' . date('Y') . '-' . str_pad(rand(1, 999), 3, '0', STR_PAD_LEFT);
        }
    }

    /**
     * Obtener entidades financiadoras únicas
     */
    public static function obtenerEntidadesFinanciadoras()
    {
        try {
            return self::whereNotNull('entidad_financiadora')
                      ->where('entidad_financiadora', '!=', '')
                      ->distinct()
                      ->pluck('entidad_financiadora')
                      ->sort()
                      ->values();
        } catch (\Exception $e) {
            return collect([]);
        }
    }

    /**
     * Obtener estadísticas generales (CORREGIDAS)
     */
    public static function obtenerEstadisticas()
    {
        try {
            $total = self::count();
            $activas = self::where('estado_subvencion', 'Activo')->count();
            $aprobadas = self::where('estado_subvencion', 'APROBADA')->count();
            $pendientes = self::where('estado_subvencion', 'PENDIENTE')->count();
            $rechazadas = self::where('estado_subvencion', 'RECHAZADA')->count();
            $este_ano = self::whereYear('created_at', date('Y'))->count();
            
            // Montos usando solo campos que existen
            $monto_total_solicitado = self::sum('monto_subvencion') ?? 0;
            $monto_total_aprobado = self::where('estado_subvencion', 'APROBADA')
                                       ->sum('monto_subvencion') ?? 0;
            
            // Promedio de financiación
            $promedio_financiacion = $total > 0 ? ($monto_total_solicitado / $total) : 0;
            
            // Entidades únicas
            $entidades_unicas = self::distinct('entidad_financiadora')->count('entidad_financiadora');

            return [
                'total' => $total,
                'activas' => $activas,
                'aprobadas' => $aprobadas,
                'pendientes' => $pendientes,
                'rechazadas' => $rechazadas,
                'este_ano' => $este_ano,
                'monto_total_solicitado' => $monto_total_solicitado,
                'monto_total_aprobado' => $monto_total_aprobado,
                'promedio_financiacion' => $promedio_financiacion,
                'entidades_unicas' => $entidades_unicas,
            ];
        } catch (\Exception $e) {
            // Si hay error, devolver estadísticas vacías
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

    // ================= ACCESSORS & MUTATORS SIMPLIFICADOS =================

    /**
     * Accessor para formatear el monto
     */
    public function getMontoFormateadoAttribute()
    {
        return 'S/. ' . number_format($this->monto_subvencion ?? 0, 2, '.', ',');
    }

    /**
     * Accessor para obtener el estado formateado
     */
    public function getEstadoFormateadoAttribute()
    {
        $estados = [
            'PENDIENTE' => 'Pendiente',
            'EN_EVALUACION' => 'En Evaluación',
            'APROBADA' => 'Aprobada',
            'RECHAZADA' => 'Rechazada',
            'CANCELADA' => 'Cancelada',
            'EN_EJECUCION' => 'En Ejecución',
            'FINALIZADA' => 'Finalizada',
            'Activo' => 'Activo',
        ];

        return $estados[$this->estado_subvencion] ?? $this->estado_subvencion;
    }

    // ================= MÉTODOS DE INSTANCIA SIMPLIFICADOS =================

    /**
     * Verificar si la subvención está activa
     */
    public function estaActiva()
    {
        return $this->estado_subvencion === 'Activo';
    }

    /**
     * Verificar si la subvención está aprobada
     */
    public function estaAprobada()
    {
        return $this->estado_subvencion === 'APROBADA';
    }

    /**
     * Obtener duración en días si hay fechas
     */
    public function getDuracionDiasAttribute()
    {
        if ($this->fecha_inicio_subvencion && $this->fecha_fin_subvencion) {
            return $this->fecha_inicio_subvencion->diffInDays($this->fecha_fin_subvencion);
        }
        return null;
    }

    /**
     * Verificar si la subvención está vencida
     */
    public function estaVencida()
    {
        if ($this->fecha_fin_subvencion) {
            return $this->fecha_fin_subvencion->isPast();
        }
        return false;
    }
}