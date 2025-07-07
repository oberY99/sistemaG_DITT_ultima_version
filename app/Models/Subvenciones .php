<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subvenciones extends Model
{
    use HasFactory;

    // ⭐ CONFIGURACIÓN CORREGIDA SEGÚN TU BASE DE DATOS
    protected $table = 'proyectos_subvencionados';
    protected $primaryKey = 'id';  // ✅ CAMBIADO: tu tabla usa 'id' como primary key
    public $incrementing = true;
    protected $keyType = 'int';

    // ⭐ CAMPOS FILLABLE CORREGIDOS
    protected $fillable = [
        'id_proyecto',              // ✅ Este puede ser NULL (relación opcional)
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

    // ⭐ CASTS CORREGIDOS
    protected $casts = [
        'fecha_inicio_subvencion' => 'date',
        'fecha_fin_subvencion' => 'date',
        'monto_subvencion' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ⭐ FECHAS
    protected $dates = [
        'fecha_inicio_subvencion',
        'fecha_fin_subvencion',
        'created_at',
        'updated_at'
    ];

    // ================= RELACIONES =================

    /**
     * ⭐ RELACIÓN CORREGIDA - id_proyecto puede ser NULL
     */
    public function proyecto()
    {
        return $this->belongsTo(Proyecto::class, 'id_proyecto', 'id_proyecto');
    }

    // ================= SCOPES =================

    public function scopeActivas($query)
    {
        return $query->where('estado_subvencion', '!=', 'CANCELADA')
                     ->where('estado_subvencion', '!=', 'RECHAZADA');
    }

    public function scopeBuscar($query, $termino)
    {
        return $query->where(function ($q) use ($termino) {
            $q->where('nombre_subvencion', 'like', "%{$termino}%")
              ->orWhere('entidad_financiadora', 'like', "%{$termino}%")
              ->orWhere('codigo_subvencion', 'like', "%{$termino}%")
              ->orWhere('observaciones', 'like', "%{$termino}%");
        });
    }

    public function scopePorEstado($query, $estado)
    {
        return $query->where('estado_subvencion', $estado);
    }

    public function scopePorEntidadFinanciadora($query, $entidad)
    {
        return $query->where('entidad_financiadora', 'like', "%{$entidad}%");
    }

    public function scopeDelAnoActual($query)
    {
        return $query->whereYear('created_at', date('Y'));
    }

    // ================= MÉTODOS ESTÁTICOS =================

    /**
     * ⭐ GENERAR CÓDIGO ÚNICO MEJORADO
     */
    public static function generarCodigo()
    {
        try {
            $year = date('Y');
            $prefix = 'SUB-' . $year . '-';
            
            // Buscar el último código del año actual
            $ultimo = self::where('codigo_subvencion', 'like', $prefix . '%')
                         ->orderByRaw('CAST(SUBSTRING(codigo_subvencion, ' . (strlen($prefix) + 1) . ') AS UNSIGNED) DESC')
                         ->first();

            if ($ultimo && preg_match('/' . preg_quote($prefix) . '(\d+)/', $ultimo->codigo_subvencion, $matches)) {
                $numero = intval($matches[1]) + 1;
            } else {
                $numero = 1;
            }

            return $prefix . str_pad($numero, 3, '0', STR_PAD_LEFT);
            
        } catch (\Exception $e) {
            \Log::error('Error generando código de subvención: ' . $e->getMessage());
            return 'SUB-' . date('Y') . '-' . str_pad(time() % 1000, 3, '0', STR_PAD_LEFT);
        }
    }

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
            \Log::error('Error obteniendo entidades financiadoras: ' . $e->getMessage());
            return collect([]);
        }
    }

    public static function obtenerEstadisticas()
    {
        try {
            $total = self::count();
            $activas = self::where('estado_subvencion', 'Activo')->count();
            $aprobadas = self::where('estado_subvencion', 'APROBADA')->count();
            $pendientes = self::where('estado_subvencion', 'PENDIENTE')->count();
            $rechazadas = self::where('estado_subvencion', 'RECHAZADA')->count();
            $este_ano = self::whereYear('created_at', date('Y'))->count();
            
            $monto_total_solicitado = self::sum('monto_subvencion') ?? 0;
            $monto_total_aprobado = self::where('estado_subvencion', 'APROBADA')
                                       ->sum('monto_subvencion') ?? 0;
            
            $promedio_financiacion = $total > 0 ? ($monto_total_solicitado / $total) : 0;
            $entidades_unicas = self::distinct('entidad_financiadora')
                                   ->whereNotNull('entidad_financiadora')
                                   ->where('entidad_financiadora', '!=', '')
                                   ->count('entidad_financiadora');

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
            \Log::error('Error obteniendo estadísticas: ' . $e->getMessage());
            return [
                'total' => 0, 'activas' => 0, 'aprobadas' => 0, 'pendientes' => 0,
                'rechazadas' => 0, 'este_ano' => 0, 'monto_total_solicitado' => 0,
                'monto_total_aprobado' => 0, 'promedio_financiacion' => 0, 'entidades_unicas' => 0,
            ];
        }
    }

    // ================= ACCESSORS & MUTATORS =================

    public function getMontoFormateadoAttribute()
    {
        return 'S/. ' . number_format($this->monto_subvencion ?? 0, 2, '.', ',');
    }

    public function getEstadoFormateadoAttribute()
    {
        $estados = [
            'PENDIENTE' => 'Pendiente', 'EN_EVALUACION' => 'En Evaluación',
            'APROBADA' => 'Aprobada', 'RECHAZADA' => 'Rechazada',
            'CANCELADA' => 'Cancelada', 'EN_EJECUCION' => 'En Ejecución',
            'FINALIZADA' => 'Finalizada', 'Activo' => 'Activo',
        ];
        return $estados[$this->estado_subvencion] ?? $this->estado_subvencion;
    }

    public function setMontoSubvencionAttribute($value)
    {
        $this->attributes['monto_subvencion'] = is_numeric($value) ? (float) $value : 0;
    }

    // ================= MÉTODOS DE INSTANCIA =================

    public function estaActiva()
    {
        return $this->estado_subvencion === 'Activo';
    }

    public function estaAprobada()
    {
        return $this->estado_subvencion === 'APROBADA';
    }

    public function getDuracionDiasAttribute()
    {
        if ($this->fecha_inicio_subvencion && $this->fecha_fin_subvencion) {
            return $this->fecha_inicio_subvencion->diffInDays($this->fecha_fin_subvencion);
        }
        return null;
    }

    public function estaVencida()
    {
        if ($this->fecha_fin_subvencion) {
            return $this->fecha_fin_subvencion->isPast();
        }
        return false;
    }

    // ================= EVENTOS DEL MODELO =================
    
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            \Log::info('🟢 MODELO: Creando subvención', $model->toArray());
        });

        static::created(function ($model) {
            \Log::info('✅ MODELO: Subvención creada exitosamente', [
                'id' => $model->id,  // ✅ CAMBIADO: usar 'id' no 'id_proyecto'
                'codigo' => $model->codigo_subvencion
            ]);
        });

        static::updating(function ($model) {
            \Log::info('🟡 MODELO: Actualizando subvención', $model->getDirty());
        });

        static::updated(function ($model) {
            \Log::info('✅ MODELO: Subvención actualizada exitosamente', [
                'id' => $model->id  // ✅ CAMBIADO: usar 'id' no 'id_proyecto'
            ]);
        });
    }
}