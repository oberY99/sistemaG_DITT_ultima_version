<?php

namespace App\Models;

use App\Scopes\ActiveScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class Proyecto extends Model
{
    /**
     * The "booted" method of the model.
     *
     * @return void
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new ActiveScope);
    }

    use HasFactory;

    protected $table = 'proyecto';
    protected $primaryKey = 'id_proyecto';
    public $timestamps = true;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'codigo',
        'titulo',
        'nombre_comercial',
        'descripcion',
        'resumen_ejecutivo',
        'fecha_inicio',
        'fecha_fin',
        'presupuesto',
        'id_estado_proyecto',
        'id_tipo_proyecto',
        'id_escuela',
        'id_sublinea_investigacion',
        'id_asesor',
        'id_trl',
        'id_linea_investigacion', // ✅ AGREGADO
        'id_fase', // ✅ AGREGADO para proyectos de innovación
        'nro_celular',
        'correo',
        'activo'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
        'presupuesto' => 'decimal:2',
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // ========== RELACIONES PRINCIPALES (SEGURAS) ==========
    public function integrantes()
    {
        return $this->hasMany(\App\Models\Integrante::class, 'proyecto_id', 'id_proyecto');
    }

    public function fase()
    {
        return $this->belongsTo(Fase::class, 'id_fase', 'id');
    }

    /**
     * Relación: Un proyecto tiene muchos presupuestos.
     */
    public function presupuestos()
    {
        return $this->hasMany(\App\Models\Presupuesto::class, 'proyecto_id', 'id_proyecto');
    }

    public function sublineaInvestigacion()
    {
        return $this->belongsTo(SublineaInvestigacion::class, 'id_sublinea_investigacion', 'id');
    }

    public function estadoProyecto()
    {
        return $this->belongsTo(EstadoProyecto::class, 'id_estado_proyecto', 'id_estado_proyecto');
    }

    public function tipoProyecto()
    {
        return $this->belongsTo(TipoProyecto::class, 'id_tipo_proyecto', 'id_tipo_proyecto');
    }

    public function escuela()
    {
        return $this->belongsTo(Escuela::class, 'id_escuela', 'id_escuela');
    }

    // ========== ✅ RELACIONES CORREGIDAS Y SEGURAS ==========

    /**
     * Relación con Línea de Investigación (SEGURA)
     */
    public function lineaInvestigacion()
    {
        // Verificar si la tabla y columna existen antes de crear la relación
        try {
            if (DB::getSchemaBuilder()->hasTable('linea_investigacion') &&
                DB::getSchemaBuilder()->hasColumn('proyecto', 'id_linea_investigacion')) {
                return $this->belongsTo(LineaInvestigacion::class, 'id_linea_investigacion', 'id_linea_investigacion');
            }
        } catch (\Exception $e) {
            // Si hay error, retornar una relación vacía
        }

        // Retornar una relación dummy para evitar errores
        return $this->belongsTo(__CLASS__, 'id', 'id')->whereRaw('1 = 0');
    }

    /**
     * Relación con TRL (Technology Readiness Level) - CORREGIDA Y SEGURA
     */
    public function trl()
    {
        try {
            if (DB::getSchemaBuilder()->hasTable('trl') &&
                DB::getSchemaBuilder()->hasColumn('proyecto', 'id_trl')) {
                return $this->belongsTo(Trl::class, 'id_trl', 'id');
            }
        } catch (\Exception $e) {
            // Si hay error, retornar una relación vacía
        }

        // Retornar una relación dummy para evitar errores
        return $this->belongsTo(__CLASS__, 'id', 'id')->whereRaw('1 = 0');
    }

    /**
     * Relación con Asesor (Persona) - CORREGIDA
     */
    public function asesor()
    {
        try {
            if (DB::getSchemaBuilder()->hasTable('persona') &&
                DB::getSchemaBuilder()->hasColumn('proyecto', 'id_asesor')) {
                return $this->belongsTo(Persona::class, 'id_asesor', 'id_persona');
            }
        } catch (\Exception $e) {
            // Si hay error, retornar una relación vacía
        }

        // Retornar una relación dummy para evitar errores
        return $this->belongsTo(__CLASS__, 'id', 'id')->whereRaw('1 = 0');
    }

    // ========== RELACIONES CON INTEGRANTES ==========

    public function integrantesActivos()
    {
        return $this->hasMany(Integrante::class, 'proyecto_id', 'id_proyecto')
                    ->where('activo', true)
                    ->orderBy('nombre', 'asc');
    }

    // ========== RELACIÓN CON VINCULACIÓN ==========

    /**
     * Relación con la tabla vinculacion (1 a 1)
     */
    public function vinculacion()
    {
        return $this->hasOne(Vinculacion::class, 'id_proyecto', 'id_proyecto');
    }

    /**
     * Verificar si el proyecto tiene vinculación
     */
    public function tieneVinculacion()
    {
        try {
            return $this->vinculacion()->exists();
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Scope para proyectos con vinculación
     */
    public function scopeConVinculacion($query)
    {
        return $query->whereHas('vinculacion');
    }

    /**
     * Scope para proyectos sin vinculación
     */
    public function scopeSinVinculacion($query)
    {
        return $query->whereDoesntHave('vinculacion');
    }

    // ========== ✅ SCOPES CORREGIDOS ==========

    /**
     * Scope para proyectos de innovación (id_fase = 1) - SEGURO
     */
    public function scopeInnovacion($query)
    {
        // Verificar si la columna id_fase existe antes de usarla
        try {
            if (DB::getSchemaBuilder()->hasColumn('proyecto', 'id_fase')) {
                return $query->where('id_fase', 1);
            }
        } catch (\Exception $e) {
            // Si no existe la columna, no filtrar por fase
        }

        return $query;
    }

    /**
     * Scope para proyectos por fase específica - SEGURO
     */
    public function scopePorFase($query, $fase)
    {
        try {
            if (DB::getSchemaBuilder()->hasColumn('proyecto', 'id_fase')) {
                return $query->where('id_fase', $fase);
            }
        } catch (\Exception $e) {
            // Si no existe la columna, no filtrar
        }

        return $query;
    }

    /**
     * Scope para proyectos por escuela
     */
    public function scopePorEscuela($query, $escuelaId)
    {
        return $query->where('id_escuela', $escuelaId);
    }

    /**
     * Scope para proyectos por estado
     */
    public function scopePorEstado($query, $estadoId)
    {
        return $query->where('id_estado_proyecto', $estadoId);
    }

    /**
     * Scope para búsqueda general
     */
    public function scopeBuscar($query, $termino)
    {
        return $query->where(function($q) use ($termino) {
            $q->where('titulo', 'like', "%{$termino}%")
              ->orWhere('codigo', 'like', "%{$termino}%")
              ->orWhere('nombre_comercial', 'like', "%{$termino}%")
              ->orWhere('descripcion', 'like', "%{$termino}%");
        });
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // ========== MÉTODOS ESTÁTICOS ==========

    public static function generarCodigo()
    {
        try {
            $ultimo = self::orderBy('id_proyecto', 'desc')->first();
            $numero = $ultimo ? ($ultimo->id_proyecto + 1) : 1;
            return 'PROY-' . str_pad($numero, 4, '0', STR_PAD_LEFT);
        } catch (\Exception $e) {
            // Si hay error, generar código básico con timestamp
            return 'PROY-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        }
    }

    /**
     * Generar código mejorado con año
     */
    public static function generarCodigoMejorado()
    {
        try {
            $year = date('Y');
            $count = self::whereYear('created_at', $year)->count() + 1;
            return 'PROJ-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        } catch (\Exception $e) {
            return 'PROJ-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        }
    }

    // ========== MÉTODOS PARA INTEGRANTES ==========

    public function getTotalIntegrantesAttribute()
    {
        try {
            return $this->integrantesActivos()->count();
        } catch (\Exception $e) {
            return 0;
        }
    }

    public function getTieneIntegrantesAttribute()
    {
        try {
            return $this->integrantesActivos()->exists();
        } catch (\Exception $e) {
            return false;
        }
    }

    public function getNombresIntegrantesAttribute()
    {
        try {
            return $this->integrantesActivos()
                        ->pluck('nombre')
                        ->implode(', ');
        } catch (\Exception $e) {
            return '';
        }
    }

    public function agregarIntegranteDesdeStorage($datosIntegrante)
    {
        $existe = $this->integrantes()
                      ->where('dni', $datosIntegrante['dni'])
                      ->where('activo', true)
                      ->exists();

        if ($existe) {
            throw new \Exception('El DNI ' . $datosIntegrante['dni'] . ' ya está registrado en este proyecto');
        }

        $integrante = new Integrante();
        $integrante->proyecto_id = $this->id_proyecto;
        $integrante->dni = $datosIntegrante['dni'];
        $integrante->nombre = $datosIntegrante['nombre'];
        $integrante->vinculo = $datosIntegrante['vinculo_universidad'] ?? ($datosIntegrante['vinculo'] ?? 'Externo'); // Compatible con wizard y clásico
        $integrante->activo = true;
        $integrante->save();

        return $integrante;
    }

    public function agregarIntegrantesDesdeStorage($listaIntegrantes)
    {
        $integrantesCreados = [];
        $errores = [];

        foreach ($listaIntegrantes as $datosIntegrante) {
            try {
                $integrante = $this->agregarIntegranteDesdeStorage($datosIntegrante);
                $integrantesCreados[] = $integrante;
            } catch (\Exception $e) {
                $errores[] = $e->getMessage();
            }
        }

        return [
            'exitosos' => $integrantesCreados,
            'errores' => $errores,
            'total_exitosos' => count($integrantesCreados),
            'total_errores' => count($errores)
        ];
    }

    public static function validarIntegrante($datos)
    {
        $errores = [];

        if (empty($datos['dni'])) {
            $errores[] = 'El DNI es obligatorio';
        } elseif (!preg_match('/^\d{8}$/', $datos['dni'])) {
            $errores[] = 'El DNI debe tener 8 dígitos';
        }

        if (empty($datos['nombre'])) {
            $errores[] = 'El nombre es obligatorio';
        } elseif (strlen($datos['nombre']) < 3) {
            $errores[] = 'El nombre debe tener al menos 3 caracteres';
        }

        if (empty($datos['correo'])) {
            $errores[] = 'El correo electrónico es obligatorio';
        } elseif (!filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo electrónico no es válido';
        }

        if (!empty($datos['celular'])) {
            if (!preg_match('/^9\d{8}$/', $datos['celular'])) {
                $errores[] = 'El celular debe tener 9 dígitos y empezar con 9';
            }
        }

        return $errores;
    }

    public function getEstadisticasIntegrantes()
    {
        try {
            return [
                'total' => $this->integrantes()->count(),
                'activos' => $this->integrantesActivos()->count(),
                'inactivos' => $this->integrantes()->where('activo', false)->count(),
                'con_celular' => $this->integrantesActivos()
                                     ->whereNotNull('celular')
                                     ->where('celular', '!=', '')
                                     ->count(),
                'ultimo_agregado' => $this->integrantesActivos()
                                         ->latest('created_at')
                                         ->first()
            ];
        } catch (\Exception $e) {
            return [
                'total' => 0,
                'activos' => 0,
                'inactivos' => 0,
                'con_celular' => 0,
                'ultimo_agregado' => null
            ];
        }
    }

    // ========== ACCESSORS CORREGIDOS ==========

    /**
     * Verificar si el proyecto tiene vinculación registrada
     */
    public function getTieneVinculacionAttribute()
    {
        return $this->tieneVinculacion();
    }

    /**
     * Obtener detalles de vinculación (si existe)
     */
    public function getDetallesVinculacionAttribute()
    {
        try {
            return $this->vinculacion ? $this->vinculacion->toArray() : null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Título corto para mostrar en listas
     */
    public function getTituloCortoAttribute()
    {
        return \Str::limit($this->titulo ?? '', 50);
    }

    /**
     * Descripción corta para mostrar en listas
     */
    public function getDescripcionCortaAttribute()
    {
        return \Str::limit($this->descripcion ?? '', 100);
    }

    /**
     * Presupuesto formateado con moneda
     */
    public function getPresupuestoFormateadoAttribute()
    {
        return 'S/. ' . number_format($this->presupuesto ?? 0, 2);
    }

    /**
     * Fecha de inicio formateada
     */
    public function getFechaInicioFormateadaAttribute()
    {
        return $this->fecha_inicio ? $this->fecha_inicio->format('d/m/Y') : '-';
    }

    /**
     * Fecha de fin formateada
     */
    public function getFechaFinFormateadaAttribute()
    {
        return $this->fecha_fin ? $this->fecha_fin->format('d/m/Y') : '-';
    }

    /**
     * Duración del proyecto en días
     */
    public function getDuracionDiasAttribute()
    {
        if ($this->fecha_inicio && $this->fecha_fin) {
            return $this->fecha_inicio->diffInDays($this->fecha_fin);
        }
        return null;
    }

    /**
     * Color del estado para UI
     */
    public function getEstadoColorAttribute()
    {
        try {
            if (!$this->estadoProyecto) return 'secondary';

            $colores = [
                'En proceso' => 'warning',
                'Completado' => 'success',
                'Cancelado' => 'danger',
                'Pausado' => 'secondary',
                'Iniciado' => 'info',
                'En revisión' => 'primary',
                'Aprobado' => 'success',
            ];

            return $colores[$this->estadoProyecto->nombre] ?? 'primary';
        } catch (\Exception $e) {
            return 'secondary';
        }
    }

    /**
     * Progreso del proyecto basado en estado (0-100)
     */
    public function getProgresoAttribute()
    {
        try {
            if (!$this->estadoProyecto) return 0;

            $progresoPorEstado = [
                'Iniciado' => 10,
                'En proceso' => 50,
                'En desarrollo' => 70,
                'En revisión' => 90,
                'Completado' => 100,
                'Aprobado' => 100,
                'Cancelado' => 0,
                'Pausado' => 25,
            ];

            return $progresoPorEstado[$this->estadoProyecto->nombre] ?? 0;
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Verificar si es proyecto de innovación - CORREGIDO
     */
    public function getEsInnovacionAttribute()
    {
        try {
            if (DB::getSchemaBuilder()->hasColumn('proyecto', 'id_fase')) {
                return $this->id_fase == 1;
            }
        } catch (\Exception $e) {
            // Si no existe la columna, asumir que es de innovación si está activo
            return $this->activo;
        }

        return false;
    }

    /**
     * Obtener nombre de la fase - CORREGIDO
     */
    public function getNombreFaseAttribute()
    {
        try {
            if (DB::getSchemaBuilder()->hasColumn('proyecto', 'id_fase')) {
                $fases = [
                    1 => 'Innovación',
                    2 => 'Desarrollo',
                    3 => 'Transferencia',
                    4 => 'Comercialización'
                ];

                return $fases[$this->id_fase] ?? 'Sin definir';
            }
        } catch (\Exception $e) {
            return 'Sin definir';
        }

        return 'Sin definir';
    }

    // ========== MÉTODOS DE VALIDACIÓN ==========

    /**
     * Verificar si el proyecto puede ser editado
     */
    public function puedeEditarse()
    {
        try {
            return $this->activo &&
                   (!$this->estadoProyecto ||
                    !in_array($this->estadoProyecto->nombre, ['Completado', 'Cancelado']));
        } catch (\Exception $e) {
            return $this->activo;
        }
    }

    /**
     * Verificar si el proyecto puede ser eliminado
     */
    public function puedeEliminarse()
    {
        try {
            return !$this->tieneVinculacion() && $this->integrantesActivos->count() === 0;
        } catch (\Exception $e) {
            return true; // Si hay error, permitir eliminación
        }
    }

    /**
     * Verificar si el proyecto está activo y en proceso
     */
    public function estaEnProceso()
    {
        try {
            return $this->activo &&
                   $this->estadoProyecto &&
                   in_array($this->estadoProyecto->nombre, ['Iniciado', 'En proceso', 'En desarrollo']);
        } catch (\Exception $e) {
            return $this->activo;
        }
    }

    // ========== MÉTODOS ESTÁTICOS ADICIONALES ==========

    /**
     * Obtener estadísticas generales de proyectos - CORREGIDO
     */
    public static function obtenerEstadisticas()
    {
        try {
            $stats = [
                'total' => self::count(),
                'activos' => self::where('activo', true)->count(),
                'esta_semana' => self::where('created_at', '>=', now()->subDays(7))->count(),
                'este_mes' => self::where('created_at', '>=', now()->subMonth())->count(),
                'presupuesto_total' => self::where('activo', true)->sum('presupuesto'),
            ];

            // Solo agregar estadísticas que dependen de columnas que podrían no existir
            try {
                if (DB::getSchemaBuilder()->hasColumn('proyecto', 'id_fase')) {
                    $stats['innovacion'] = self::where('id_fase', 1)->where('activo', true)->count();
                }
            } catch (\Exception $e) {
                $stats['innovacion'] = 0;
            }

            try {
                $stats['con_vinculacion'] = self::whereHas('vinculacion')->count();
                $stats['sin_vinculacion'] = self::whereDoesntHave('vinculacion')->where('activo', true)->count();
            } catch (\Exception $e) {
                $stats['con_vinculacion'] = 0;
                $stats['sin_vinculacion'] = $stats['activos'];
            }

            try {
                $stats['completados'] = self::whereHas('estadoProyecto', function($q) {
                    $q->where('nombre', 'Completado');
                })->count();
            } catch (\Exception $e) {
                $stats['completados'] = 0;
            }

            return $stats;
        } catch (\Exception $e) {
            return [
                'total' => 0,
                'activos' => 0,
                'innovacion' => 0,
                'con_vinculacion' => 0,
                'sin_vinculacion' => 0,
                'completados' => 0,
                'esta_semana' => 0,
                'este_mes' => 0,
                'presupuesto_total' => 0,
            ];
        }
    }

    // ========== MÉTODOS PARA RESUMEN EJECUTIVO ==========

    /**
     * Extraer problema del resumen ejecutivo
     */
    public function extraerProblema()
    {
        if (!$this->resumen_ejecutivo) return '';

        $patron = '/PROBLEMA:\s*(.*?)\s*(?=BENEFICIARIO DIRECTO:|$)/s';
        preg_match($patron, $this->resumen_ejecutivo, $matches);
        return isset($matches[1]) ? trim($matches[1]) : '';
    }

    /**
     * Extraer beneficiario del resumen ejecutivo
     */
    public function extraerBeneficiario()
    {
        if (!$this->resumen_ejecutivo) return '';

        $patron = '/BENEFICIARIO DIRECTO:\s*(.*?)\s*(?=SOLUCIÓN PROPUESTA:|$)/s';
        preg_match($patron, $this->resumen_ejecutivo, $matches);
        return isset($matches[1]) ? trim($matches[1]) : '';
    }

    /**
     * Extraer solución del resumen ejecutivo
     */
    public function extraerSolucion()
    {
        if (!$this->resumen_ejecutivo) return '';

        $patron = '/SOLUCIÓN PROPUESTA:\s*(.*?)$/s';
        preg_match($patron, $this->resumen_ejecutivo, $matches);
        return isset($matches[1]) ? trim($matches[1]) : '';
    }

    /**
     * Construir resumen ejecutivo desde partes
     */
    public function construirResumenEjecutivo($problema, $beneficiario, $solucion)
    {
        $resumen = "PROBLEMA:\n" . trim($problema) . "\n\n";
        $resumen .= "BENEFICIARIO DIRECTO:\n" . trim($beneficiario) . "\n\n";
        $resumen .= "SOLUCIÓN PROPUESTA:\n" . trim($solucion);

        return $resumen;
    }

    public function informes()
    {
        return $this->hasMany(Informes::class, 'id_proyecto', 'id_proyecto');
    }
}
