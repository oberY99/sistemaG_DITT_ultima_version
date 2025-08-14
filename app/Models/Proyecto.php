<?php

namespace App\Models;

use App\Scopes\ActiveScope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;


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
        'objetivo',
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
    /**
     * Relación con los integrantes del proyecto
     */
    public function integrantes()
    {
        // La clave foránea en la tabla 'integrantes' es 'proyecto_id' (convención de Laravel).
        // La clave local en la tabla 'proyecto' es 'id_proyecto'.
        return $this->hasMany(\App\Models\Integrante::class, 'proyecto_id', 'id_proyecto');
    }

    /*public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_persona', 'id_persona');
    }*/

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

    public function documentos()
    {
        return $this->hasMany(\App\Models\ProyectoDocumento::class, 'id_proyecto', 'id_proyecto');
    }

    /**
     * Relación N:M con escuelas (proyecto_escuela)
     */
    public function escuelas()
    {
        return $this->belongsToMany(Escuela::class, 'proyecto_escuela', 'id_proyecto', 'id_escuela')
                    ->withTimestamps();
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
        return $this->belongsTo(NivelTrl::class, 'id_trl', 'id_nivel_trl');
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

    /*
    public function integrantesActivos()
    {
        return $this->hasMany(Integrante::class, 'proyecto_id', 'id_proyecto')
                    ->where('activo', true)
                    ->orderBy('nombre', 'asc');
    }
    */

    // ========== RELACIÓN CON VINCULACIÓN ==========

    /**
     * Relación con la tabla vinculacion (1 a 1)
     */
    /**
     * Relación con la tabla resumen_proyecto (1 a 1)
     *
     * NOTA IMPORTANTE: Se cambió el nombre de este método de `resumen()` a `resumenProyecto()` para evitar
     * un error crítico donde al invocar esta relación se activaba accidentalmente el método eliminarEnCascada(),
     * lo que causaba que los datos del resumen no aparecieran en los reportes.
     *
     * El bug original provocaba que cuando se accedía a la relación `resumen`, aparecía el log
     * "Proyecto eliminado con éxito" debido a esta activación incorrecta.
     */
    /**
     * ACCESOR para resumenProyecto.
     *
     * Se ha convertido la relación en un accesor para forzar la carga manual de los datos.
     * Esto evita que el generador de reportes intente construir un JOIN automático de forma incorrecta,
     * que era la causa del error al no respetar la configuración de la tabla 'proyecto' y la clave 'id_proyecto'.
     *
     * @return \App\Models\ResumenProyecto|null
     */
    public function getResumenProyectoAttribute()
    {
        // Cargamos manualmente la relación para evitar el JOIN automático defectuoso.
        // El método loadMissing() es eficiente porque solo carga la relación si no ha sido cargada previamente.
        $this->loadMissing('resumenProyectoRelation');
        return $this->getRelationValue('resumenProyectoRelation');
    }

    /**
     * Esta es la definición REAL de la relación, pero con un nombre diferente para que no sea descubierta
     * automáticamente por el generador de reportes. El accesor de arriba la usará.
     */
    public function resumenProyectoRelation()
    {
        return $this->hasOne(ResumenProyecto::class, 'id_proyecto', 'id_proyecto');
    }



    public function vinculacion()
    {
        return $this->hasOne(Vinculacion::class, 'id_proyecto', 'id_proyecto');
    }

    /**
     * Relación con Instituciones Colaboradoras (Muchos a Muchos)
     */
    // public function institucionesColaboradoras()
    // {
    //     // Esta relación es incorrecta según la estructura de la BD. La relación correcta es Proyecto -> Vinculacion -> InstitucionColaboradora
    //     // return $this->belongsToMany(InstitucionColaboradora::class, 'proyecto_institucion', 'proyecto_id', 'institucion_id');
    // }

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
              ->orWhere('descripcion', 'like', "%{$termino}%")
              ->orWhere('objetivo', 'like', "%{$termino}%");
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
        // Verificar si el DNI ya existe en este proyecto
        $existe = $this->integrantes()
                      ->where('dni', $datosIntegrante['dni'])
                      ->where('activo', true)
                      ->exists();

        if ($existe) {
            throw new \Exception('El DNI ' . $datosIntegrante['dni'] . ' ya está registrado en este proyecto');
        }

        // Crear el nuevo integrante con todos los datos necesarios
        $integrante = new Integrante();
        $integrante->proyecto_id = $this->id_proyecto;
        $integrante->dni = $datosIntegrante['dni'];
        $integrante->nombre = $datosIntegrante['nombre'];
        $integrante->vinculo = $datosIntegrante['vinculo_universidad'] ?? ($datosIntegrante['vinculo'] ?? 'Externo');
        $integrante->activo = true;

        // Asegurarse de que el id_persona se guarde si está presente
        if (isset($datosIntegrante['id_persona']) && !empty($datosIntegrante['id_persona'])) {
            $integrante->id_persona = $datosIntegrante['id_persona'];
        }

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

    /**
     * Elimina el proyecto y todas sus relaciones en cascada
     *
     * Este método elimina todas las relaciones del proyecto en el siguiente orden:
     * 1. Integrantes
     * 2. Vinculaciones (OER, OER-AER, ODS)
     * 3. Instituciones Colaboradoras
     * 4. Resumen del Proyecto
     * 5. El Proyecto mismo
     *
     * @param bool $forzarEliminacionPermanente Si es true, elimina permanentemente los registros
     * @return array Resultado con información sobre la eliminación
     */
    public function eliminarEnCascada($forzarEliminacionPermanente = false)
    {
        // Inicializar contadores para el informe
        $resultado = [
            'proyecto_id' => $this->id_proyecto,
            'codigo' => $this->codigo,
            'titulo' => $this->titulo,
            'eliminados' => [
                'integrantes' => 0,
                'vinculacion_oer_aer' => 0,
                'vinculacion_oer' => 0,
                'vinculacion_ods' => 0,
                'instituciones_colaboradoras' => 0,
                'vinculacion' => 0,
                'resumen_proyecto' => 0,
                'proyecto' => 0
            ],
            'errores' => []
        ];

        try {
            // Usar transacción para garantizar integridad de datos
            DB::beginTransaction();

            // 1. Eliminar integrantes
            try {
                $integrantesCount = $this->integrantes()->count();
                if ($forzarEliminacionPermanente) {
                    $resultado['eliminados']['integrantes'] = $this->integrantes()->delete();
                } else {
                    $resultado['eliminados']['integrantes'] = $this->integrantes()->update(['activo' => false]);
                }

                // Si los números no coinciden, registrar advertencia
                if ($resultado['eliminados']['integrantes'] != $integrantesCount && $integrantesCount > 0) {
                    Log::warning("No se eliminaron todos los integrantes del proyecto {$this->id_proyecto}");
                }
            } catch (\Exception $e) {
                $resultado['errores'][] = "Error al eliminar integrantes: {$e->getMessage()}";
                Log::error("Error al eliminar integrantes del proyecto {$this->id_proyecto}: {$e->getMessage()}");
            }

            // 2. Eliminar vinculaciones si existen
            if ($this->vinculacion) {
                $vinculacion = $this->vinculacion;

                // 2.1 Eliminar vinculacion_oer_aer
                try {
                    $oerIds = [];

                    // Obtener IDs de vinculacion_oer
                    if ($vinculacion->vinculacionOer) {
                        foreach ($vinculacion->vinculacionOer as $vinculacionOer) {
                            $oerIds[] = $vinculacionOer->id_vinculacion_oer;
                        }
                    }

                    // Eliminar vinculacion_oer_aer relacionados con esos IDs
                    if (!empty($oerIds)) {
                        if ($forzarEliminacionPermanente) {
                            $resultado['eliminados']['vinculacion_oer_aer'] = DB::table('vinculacion_oer_aer')
                                ->whereIn('id_vinculacion_oer', $oerIds)
                                ->delete();
                        } else {
                            // Si la tabla tiene campo activo
                            $hasActivoField = DB::getSchemaBuilder()->hasColumn('vinculacion_oer_aer', 'activo');
                            if ($hasActivoField) {
                                $resultado['eliminados']['vinculacion_oer_aer'] = DB::table('vinculacion_oer_aer')
                                    ->whereIn('id_vinculacion_oer', $oerIds)
                                    ->update(['activo' => false]);
                            } else {
                                // Si no tiene campo activo, eliminar
                                $resultado['eliminados']['vinculacion_oer_aer'] = DB::table('vinculacion_oer_aer')
                                    ->whereIn('id_vinculacion_oer', $oerIds)
                                    ->delete();
                            }
                        }
                    }
                } catch (\Exception $e) {
                    $resultado['errores'][] = "Error al eliminar vinculacion_oer_aer: {$e->getMessage()}";
                    Log::error("Error al eliminar vinculacion_oer_aer del proyecto {$this->id_proyecto}: {$e->getMessage()}");
                }

                // 2.2 Eliminar vinculacion_oer
                try {
                    if ($forzarEliminacionPermanente) {
                        $resultado['eliminados']['vinculacion_oer'] = $vinculacion->vinculacionOer()->delete();
                    } else {
                        // Si la tabla tiene campo activo
                        $hasActivoField = DB::getSchemaBuilder()->hasColumn('vinculacion_oer', 'activo');
                        if ($hasActivoField) {
                            $resultado['eliminados']['vinculacion_oer'] = $vinculacion->vinculacionOer()->update(['activo' => false]);
                        } else {
                            // Si no tiene campo activo, eliminar
                            $resultado['eliminados']['vinculacion_oer'] = $vinculacion->vinculacionOer()->delete();
                        }
                    }
                } catch (\Exception $e) {
                    $resultado['errores'][] = "Error al eliminar vinculacion_oer: {$e->getMessage()}";
                    Log::error("Error al eliminar vinculacion_oer del proyecto {$this->id_proyecto}: {$e->getMessage()}");
                }

                // 2.3 Eliminar vinculacion_ods
                try {
                    if ($forzarEliminacionPermanente) {
                        $resultado['eliminados']['vinculacion_ods'] = $vinculacion->vinculacionOds()->delete();
                    } else {
                        // Si la tabla tiene campo activo
                        $hasActivoField = DB::getSchemaBuilder()->hasColumn('vinculacion_ods', 'activo');
                        if ($hasActivoField) {
                            $resultado['eliminados']['vinculacion_ods'] = $vinculacion->vinculacionOds()->update(['activo' => false]);
                        } else {
                            // Si no tiene campo activo, eliminar
                            $resultado['eliminados']['vinculacion_ods'] = $vinculacion->vinculacionOds()->delete();
                        }
                    }
                } catch (\Exception $e) {
                    $resultado['errores'][] = "Error al eliminar vinculacion_ods: {$e->getMessage()}";
                    Log::error("Error al eliminar vinculacion_ods del proyecto {$this->id_proyecto}: {$e->getMessage()}");
                }

                // 2.4 Eliminar instituciones colaboradoras
                try {
                    if ($forzarEliminacionPermanente) {
                        $resultado['eliminados']['instituciones_colaboradoras'] = DB::table('institucion_colaboradora')
                            ->where('id_vinculacion', $vinculacion->id_vinculacion)
                            ->delete();
                    } else {
                        // Si la tabla tiene campo activo
                        $hasActivoField = DB::getSchemaBuilder()->hasColumn('institucion_colaboradora', 'activo');
                        if ($hasActivoField) {
                            $resultado['eliminados']['instituciones_colaboradoras'] = DB::table('institucion_colaboradora')
                                ->where('id_vinculacion', $vinculacion->id_vinculacion)
                                ->update(['activo' => false]);
                        } else {
                            // Si no tiene campo activo, eliminar
                            $resultado['eliminados']['instituciones_colaboradoras'] = DB::table('institucion_colaboradora')
                                ->where('id_vinculacion', $vinculacion->id_vinculacion)
                                ->delete();
                        }
                    }
                } catch (\Exception $e) {
                    $resultado['errores'][] = "Error al eliminar instituciones_colaboradoras: {$e->getMessage()}";
                    Log::error("Error al eliminar instituciones_colaboradoras del proyecto {$this->id_proyecto}: {$e->getMessage()}");
                }

                // 2.5 Finalmente eliminar la vinculación
                try {
                    if ($forzarEliminacionPermanente) {
                        $resultado['eliminados']['vinculacion'] = DB::table('vinculacion')
                            ->where('id_vinculacion', $vinculacion->id_vinculacion)
                            ->delete();
                    } else {
                        // Si la tabla tiene campo activo
                        $hasActivoField = DB::getSchemaBuilder()->hasColumn('vinculacion', 'activo');
                        if ($hasActivoField) {
                            $resultado['eliminados']['vinculacion'] = DB::table('vinculacion')
                                ->where('id_vinculacion', $vinculacion->id_vinculacion)
                                ->update(['activo' => false]);
                        } else {
                            // Si no tiene campo activo, eliminar
                            $resultado['eliminados']['vinculacion'] = DB::table('vinculacion')
                                ->where('id_vinculacion', $vinculacion->id_vinculacion)
                                ->delete();
                        }
                    }
                } catch (\Exception $e) {
                    $resultado['errores'][] = "Error al eliminar vinculacion: {$e->getMessage()}";
                    Log::error("Error al eliminar vinculacion del proyecto {$this->id_proyecto}: {$e->getMessage()}");
                }
            }

            // 3. Eliminar resumen del proyecto
            try {
                if ($forzarEliminacionPermanente) {
                    $resultado['eliminados']['resumen_proyecto'] = DB::table('resumen_proyecto')
                        ->where('id_proyecto', $this->id_proyecto)
                        ->delete();
                } else {
                    // Si la tabla tiene campo activo
                    $hasActivoField = DB::getSchemaBuilder()->hasColumn('resumen_proyecto', 'activo');
                    if ($hasActivoField) {
                        $resultado['eliminados']['resumen_proyecto'] = DB::table('resumen_proyecto')
                            ->where('id_proyecto', $this->id_proyecto)
                            ->update(['activo' => false]);
                    } else {
                        // Si no tiene campo activo, eliminar
                        $resultado['eliminados']['resumen_proyecto'] = DB::table('resumen_proyecto')
                            ->where('id_proyecto', $this->id_proyecto)
                            ->delete();
                    }
                }
            } catch (\Exception $e) {
                $resultado['errores'][] = "Error al eliminar resumen_proyecto: {$e->getMessage()}";
                Log::error("Error al eliminar resumen_proyecto del proyecto {$this->id_proyecto}: {$e->getMessage()}");
            }

            // 4. Finalmente, eliminar o desactivar el proyecto
            try {
                if ($forzarEliminacionPermanente) {
                    // Para evitar el scope global y poder eliminar
                    $resultado['eliminados']['proyecto'] = static::withoutGlobalScopes()->where('id_proyecto', $this->id_proyecto)->delete();
                } else {
                    $resultado['eliminados']['proyecto'] = static::withoutGlobalScopes()->where('id_proyecto', $this->id_proyecto)->update(['activo' => false]);
                }
            } catch (\Exception $e) {
                $resultado['errores'][] = "Error al eliminar proyecto: {$e->getMessage()}";
                Log::error("Error al eliminar proyecto {$this->id_proyecto}: {$e->getMessage()}");
                throw $e; // Re-lanzar para que la transacción falle
            }

            // Confirmar transacción si todo salió bien
            DB::commit();

            // Loggear resultado exitoso
            Log::info("Proyecto {$this->id_proyecto} eliminado con éxito", $resultado);

            return $resultado;

        } catch (\Exception $e) {
            // Si hay error, revertir todos los cambios
            DB::rollBack();

            $mensaje = "Error durante la eliminación en cascada del proyecto {$this->id_proyecto}: {$e->getMessage()}";
            Log::error($mensaje);

            $resultado['errores'][] = $mensaje;
            return $resultado;
        }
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
        return Str::limit($this->titulo ?? '', 50);
    }

    /**
     * Descripción corta para mostrar en listas
     */
    public function getDescripcionCortaAttribute()
    {
        return Str::limit($this->descripcion ?? '', 100);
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
        try {
            return $this->fecha_inicio ? \Carbon\Carbon::parse($this->fecha_inicio)->format('d/m/Y') : '-';
        } catch (\Throwable $e) {
            return '-';
        }
    }

    /**
     * Fecha de fin formateada
     */
    public function getFechaFinFormateadaAttribute()
    {
        try {
            return $this->fecha_fin ? \Carbon\Carbon::parse($this->fecha_fin)->format('d/m/Y') : '-';
        } catch (\Throwable $e) {
            return '-';
        }
    }

    /**
     * Duración del proyecto en días
     */
    public function getDuracionDiasAttribute()
    {
        try {
            if ($this->fecha_inicio && $this->fecha_fin) {
                $ini = \Carbon\Carbon::parse($this->fecha_inicio);
                $fin = \Carbon\Carbon::parse($this->fecha_fin);
                return $ini->diffInDays($fin);
            }
            return null;
        } catch (\Throwable $e) {
            return null;
        }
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
            // Usar la relación 'integrantes' y filtrar por activos directamente.
            return !$this->tieneVinculacion() && $this->integrantes()->where('activo', true)->count() === 0;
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
