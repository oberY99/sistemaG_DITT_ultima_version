<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proyecto extends Model
{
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

    // ========== RELACIONES EXISTENTES ==========
    
    public function estadoProyecto()
    {
        return $this->belongsTo(EstadoProyecto::class, 'id_estado_proyecto');
    }

    public function tipoProyecto()
    {
        return $this->belongsTo(TipoProyecto::class, 'id_tipo_proyecto');
    }

    public function escuela()
    {
        return $this->belongsTo(Escuela::class, 'id_escuela');
    }

    // ========== ✅ NUEVAS RELACIONES AGREGADAS ==========

    /**
     * Relación con Línea de Investigación
     */
    public function lineaInvestigacion()
    {
        return $this->belongsTo(LineaInvestigacion::class, 'id_linea_investigacion', 'id_linea_investigacion');
    }

    /**
     * Relación con TRL (Technology Readiness Level)
     */
    public function trl()
    {
        return $this->belongsTo(Trl::class, 'id_trl', 'id');
    }

    /**
     * Relación con Asesor (Persona)
     */
    public function asesor()
    {
        return $this->belongsTo(Persona::class, 'id_asesor', 'id_persona');
    }

    // ========== RELACIONES CON INTEGRANTES ==========

    public function integrantes()
    {
        return $this->hasMany(Integrante::class, 'proyecto_id', 'id_proyecto');
    }

    public function integrantesActivos()
    {
        return $this->hasMany(Integrante::class, 'proyecto_id', 'id_proyecto')
                    ->where('activo', true)
                    ->orderBy('nombre', 'asc');
    }

    // ========== ✅ RELACIÓN CORREGIDA CON COLABORACIÓN ==========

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
        return $this->vinculacion()->exists();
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

    // ========== ✅ NUEVOS SCOPES AGREGADOS ==========

    /**
     * Scope para proyectos de innovación (id_fase = 1)
     */
    public function scopeInnovacion($query)
    {
        return $query->where('id_fase', 1);
    }

    /**
     * Scope para proyectos por fase específica
     */
    public function scopePorFase($query, $fase)
    {
        return $query->where('id_fase', $fase);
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

    // ========== MÉTODOS EXISTENTES ==========

    public static function generarCodigo()
    {
        $ultimo = self::orderBy('id_proyecto', 'desc')->first();
        $numero = $ultimo ? ($ultimo->id_proyecto + 1) : 1;
        return 'PROY-' . str_pad($numero, 4, '0', STR_PAD_LEFT);
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    // ========== MÉTODOS PARA INTEGRANTES ==========

    public function getTotalIntegrantesAttribute()
    {
        return $this->integrantesActivos()->count();
    }

    public function getTieneIntegrantesAttribute()
    {
        return $this->integrantesActivos()->exists();
    }

    public function getNombresIntegrantesAttribute()
    {
        return $this->integrantesActivos()
                    ->pluck('nombre')
                    ->implode(', ');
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
    }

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
        return $this->vinculacion ? $this->vinculacion->toArray() : null;
    }

    // ========== ✅ NUEVOS ACCESSORS AGREGADOS ==========

    /**
     * Título corto para mostrar en listas
     */
    public function getTituloCortoAttribute()
    {
        return \Str::limit($this->titulo, 50);
    }

    /**
     * Descripción corta para mostrar en listas
     */
    public function getDescripcionCortaAttribute()
    {
        return \Str::limit($this->descripcion, 100);
    }

    /**
     * Presupuesto formateado con moneda
     */
    public function getPresupuestoFormateadoAttribute()
    {
        return 'S/. ' . number_format($this->presupuesto, 2);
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
    }

    /**
     * Progreso del proyecto basado en estado (0-100)
     */
    public function getProgresoAttribute()
    {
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
    }

    /**
     * Verificar si es proyecto de innovación
     */
    public function getEsInnovacionAttribute()
    {
        return $this->id_fase == 1;
    }

    /**
     * Obtener nombre de la fase
     */
    public function getNombreFaseAttribute()
    {
        $fases = [
            1 => 'Innovación',
            2 => 'Desarrollo',
            3 => 'Transferencia',
            4 => 'Comercialización'
        ];

        return $fases[$this->id_fase] ?? 'Sin definir';
    }

    // ========== ✅ NUEVOS MÉTODOS DE VALIDACIÓN ==========

    /**
     * Verificar si el proyecto puede ser editado
     */
    public function puedeEditarse()
    {
        return $this->activo && 
               (!$this->estadoProyecto || 
                !in_array($this->estadoProyecto->nombre, ['Completado', 'Cancelado']));
    }

    /**
     * Verificar si el proyecto puede ser eliminado
     */
    public function puedeEliminarse()
    {
        return !$this->tieneVinculacion() && $this->integrantesActivos->count() === 0;
    }

    /**
     * Verificar si el proyecto está activo y en proceso
     */
    public function estaEnProceso()
    {
        return $this->activo && 
               $this->estadoProyecto && 
               in_array($this->estadoProyecto->nombre, ['Iniciado', 'En proceso', 'En desarrollo']);
    }

    // ========== ✅ MÉTODOS ESTÁTICOS ADICIONALES ==========

    /**
     * Obtener estadísticas generales de proyectos
     */
    public static function obtenerEstadisticas()
    {
        return [
            'total' => self::count(),
            'activos' => self::where('activo', true)->count(),
            'innovacion' => self::where('id_fase', 1)->where('activo', true)->count(),
            'con_vinculacion' => self::whereHas('vinculacion')->count(),
            'sin_vinculacion' => self::whereDoesntHave('vinculacion')->where('activo', true)->count(),
            'completados' => self::whereHas('estadoProyecto', function($q) {
                $q->where('nombre', 'Completado');
            })->count(),
            'esta_semana' => self::where('created_at', '>=', now()->subDays(7))->count(),
            'este_mes' => self::where('created_at', '>=', now()->subMonth())->count(),
            'presupuesto_total' => self::where('activo', true)->sum('presupuesto'),
        ];
    }

    /**
     * Generar código mejorado con año
     */
    public static function generarCodigoMejorado()
    {
        $year = date('Y');
        $count = self::whereYear('created_at', $year)->count() + 1;
        
        return 'PROJ-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    // ========== ✅ MÉTODOS PARA RESUMEN EJECUTIVO ==========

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
}