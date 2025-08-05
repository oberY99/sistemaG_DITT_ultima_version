<?php

namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;

class ReporteTablaMapper
{
    /**
     * Obtiene modelos disponibles para el constructor de reportes Livewire
     * @return array
     */
    public static function getModelosDisponibles()
    {
        $modelos = self::obtenerModelosDisponibles();
        $resultado = [];

        foreach ($modelos as $clave => $info) {
            $resultado[$clave] = $info['nombre_display'];
        }

        return $resultado;
    }

    /**
     * Obtiene un mapeo de las tablas disponibles para reportes
     * @return array
     */
    public static function obtenerModelosDisponibles()
    {
        return [
            'PanelProyectos' => [
                'modelo' => \App\Models\Proyecto::class,
                'tabla' => 'proyecto',
                'llave_primaria' => 'id_proyecto',
                'nombre_display' => 'Panel de Control de Proyectos',
                'icono' => 'fa-tachometer-alt',
                'color' => 'dark',
                'descripcion' => 'Análisis estratégico del estado, fase y recursos de los proyectos.',
                'es_reporte_experto' => true,
                'columnas_predeterminadas' => [
                    'codigo' => 'Código',
                    'titulo' => 'Título del Proyecto',
                    'estadoProyecto.nombre' => 'Estado',
                    'fase.nombre' => 'Fase',
                    'escuela.nombre' => 'Escuela',
                    'asesor.nombres' => 'Asesor',
                    'fecha_inicio' => 'Fecha de Inicio',
                    'fecha_fin' => 'Fecha de Fin',
                    'presupuesto' => 'Presupuesto',
                ]
            ],
            'Proyecto' => [
                'modelo' => \App\Models\Proyecto::class,
                'tabla' => 'proyecto',
                'llave_primaria' => 'id_proyecto',
                'nombre_display' => 'Proyectos',
                'icono' => 'fa-project-diagram',
                'color' => 'primary',
                'descripcion' => 'Proyectos registrados en el sistema',
                'mapeo_relaciones' => [
                    'id_escuela' => ['relacion' => 'escuela', 'campo' => 'nombre'],
                    'id_estado_proyecto' => ['relacion' => 'estadoProyecto', 'campo' => 'nombre'],
                    'id_fase' => ['relacion' => 'fase', 'campo' => 'nombre'],
                    'id_asesor' => ['relacion' => 'asesor', 'campo' => 'nombres'],
                ]
            ],
            'Persona' => [
                'modelo' => \App\Models\Persona::class,
                'tabla' => 'persona',
                'llave_primaria' => 'id_persona',
                'nombre_display' => 'Personas',
                'icono' => 'fa-users',
                'color' => 'success',
                'descripcion' => 'Catálogo de personas (estudiantes, docentes, externos)',
                'mapeo_relaciones' => [
                    'id_escuela' => ['relacion' => 'docenteEscuela', 'campo' => 'nombre'],
                ]
            ],
            'Integrante' => [
                'modelo' => \App\Models\Integrante::class,
                'tabla' => 'integrantes',
                'llave_primaria' => 'id_integrante',
                'nombre_display' => 'Integrantes',
                'icono' => 'fa-user-friends',
                'color' => 'info',
                'descripcion' => 'Integrantes asignados a proyectos',
                'mapeo_relaciones' => [
                    'id_proyecto' => ['relacion' => 'proyecto', 'campo' => 'titulo'],
                    'id_persona' => ['relacion' => 'persona', 'campo' => 'nombres'],
                ]
            ],
            'Presupuesto' => [
                'modelo' => \App\Models\Presupuesto::class,
                'tabla' => 'presupuesto',
                'llave_primaria' => 'id_presupuesto',
                'nombre_display' => 'Presupuestos',
                'icono' => 'fa-money-bill-wave',
                'color' => 'warning',
                'descripcion' => 'Presupuestos asignados a proyectos',
                'mapeo_relaciones' => [
                    'id_proyecto' => ['relacion' => 'proyecto', 'campo' => 'titulo'],
                ]
            ],
            'Vinculacion' => [
                'modelo' => \App\Models\Vinculacion::class,
                'tabla' => 'vinculacion',
                'llave_primaria' => 'id_vinculacion',
                'nombre_display' => 'Vinculaciones',
                'icono' => 'fa-handshake',
                'color' => 'danger',
                'descripcion' => 'Vinculaciones de proyectos con ODS, OER, etc.',
                'mapeo_relaciones' => [
                    'id_proyecto' => ['relacion' => 'proyecto', 'campo' => 'titulo'],
                    'ods' => [
                        'relacion' => 'ods',
                        'campo' => 'nombre',
                        'tipo' => 'belongsToMany',
                        'agregado' => 'implode',
                        'modelo' => 'App\Models\Ods',
                        'nombre_display' => 'ODS Vinculados'
                    ],
                    'oer' => [
                        'relacion' => 'oer',
                        'campo' => 'nombre',
                        'tipo' => 'belongsToMany',
                        'agregado' => 'implode',
                        'modelo' => 'App\Models\Oer',
                        'nombre_display' => 'OER Vinculados'
                    ],
                    'aer' => [
                        'relacion' => 'aer',
                        'campo' => 'nombre',
                        'tipo' => 'belongsToMany',
                        'agregado' => 'implode',
                        'modelo' => 'App\Models\Aer',
                        'nombre_display' => 'AER Vinculados'
                    ],
                ]
            ],
            'Escuela' => [
                'modelo' => \App\Models\Escuela::class,
                'tabla' => 'escuela',
                'llave_primaria' => 'id_escuela',
                'nombre_display' => 'Escuelas',
                'icono' => 'fa-university',
                'color' => 'secondary',
                'descripcion' => 'Catálogo de escuelas/facultades'
            ],
            'Subvenciones' => [
                'modelo' => \App\Models\Subvenciones::class,
                'tabla' => 'proyectos_subvencionados',
                'llave_primaria' => 'id_proyecto_subvencionado',
                'nombre_display' => 'Proyectos Subvencionados',
                'icono' => 'fa-project-diagram',
                'color' => 'primary',
                'descripcion' => 'Proyectos subvencionados'
            ],
            'resumen_proyecto' => [
                'modelo' => \App\Models\ResumenProyecto::class,
                'tabla' => 'resumen_proyecto',
                'llave_primaria' => 'id_resumen',
                'nombre_display' => 'Resumen de Proyectos',
                'icono' => 'fa-project-diagram',
                'color' => 'primary',
                'descripcion' => 'Resumen de proyectos'
            ],




        ];
    }

    /**
     * Obtiene un modelo por su clave
     * @param string $modeloClave
     * @return array|null
     */
    public static function obtenerModelo($modeloClave)
    {
        \Illuminate\Support\Facades\Log::info('[REPORTE_DEBUG] obtenerModelo - Inicio', [
            'modelo_clave' => $modeloClave
        ]);
        $modelos = self::obtenerModelosDisponibles();
        return $modelos[$modeloClave] ?? null;
    }

    /**
     * Obtiene relaciones disponibles para un modelo
     * @param string $modeloClave
     * @return array
     */
    public static function obtenerRelaciones($modeloClave)
    {
        \Illuminate\Support\Facades\Log::info('[REPORTE_DEBUG] obtenerRelaciones - Inicio', [
            'modelo_clave' => $modeloClave
        ]);
        $modeloInfo = self::obtenerModelo($modeloClave);
        if (!$modeloInfo) return [];

        $modeloClass = $modeloInfo['modelo'];
        $modelo = new $modeloClass();
        $relaciones = [];

        // Reflexión para obtener todos los métodos que podrían ser relaciones
        $reflection = new \ReflectionClass($modelo);
        $methods = $reflection->getMethods(\ReflectionMethod::IS_PUBLIC);

        foreach ($methods as $method) {
            // Excluir métodos de la clase base y métodos estáticos
            if ($method->class === Model::class || $method->isStatic()) {
                continue;
            }

            // Excluir getters, scopes, métodos comunes y métodos que requieren argumentos obligatorios
            if (
                Str::startsWith($method->name, 'get') ||
                Str::startsWith($method->name, 'scope') ||
                in_array($method->name, ['boot', 'booted', 'save', 'delete', 'update']) ||
                $method->getNumberOfRequiredParameters() > 0
            ) {
                continue;
            }

            try {
                $relacion = $modelo->{$method->name}();

                // Verificar que la relación sea un objeto y no un boolean u otro tipo
                if (!is_object($relacion)) {
                    continue;
                }

                // Si es una relación Eloquent
                if (method_exists($relacion, 'getRelated')) {
                    $tipoRelacion = class_basename(get_class($relacion));
                    $modeloRelacionado = get_class($relacion->getRelated());
                    $nombreTabla = $relacion->getRelated()->getTable();

                    // Excluir relaciones específicas o tablas pivot
                    if (Str::contains($method->name, ['scope', 'attribute'])) {
                        continue;
                    }

                    $infoRelacion = [
                        'tipo' => $tipoRelacion,
                        'modelo' => $modeloRelacionado,
                        'tabla' => $nombreTabla,
                        'nombre_display' => ucfirst(str_replace('_', ' ', $method->name))
                    ];

                    if ($relacion instanceof \Illuminate\Database\Eloquent\Relations\BelongsTo) {
                        $infoRelacion['columna_local'] = $relacion->getQualifiedForeignKeyName(); // Clave en la tabla actual
                        $infoRelacion['columna_remota'] = $relacion->getQualifiedOwnerKeyName(); // Clave en la tabla remota
                    } elseif ($relacion instanceof \Illuminate\Database\Eloquent\Relations\HasOne) {
                        $infoRelacion['columna_local'] = $relacion->getQualifiedParentKeyName(); // Clave en la tabla actual
                        $infoRelacion['columna_remota'] = $relacion->getQualifiedForeignKeyName(); // Clave en la tabla remota
                    } elseif ($relacion instanceof \Illuminate\Database\Eloquent\Relations\HasMany) {
                        $infoRelacion['columna_local'] = $relacion->getQualifiedParentKeyName(); // Clave en la tabla actual
                        $infoRelacion['columna_remota'] = $relacion->getQualifiedForeignKeyName(); // Clave en la tabla remota
                    } elseif ($relacion instanceof \Illuminate\Database\Eloquent\Relations\BelongsToMany) {
                        $infoRelacion['tabla_pivote'] = $relacion->getTable();
                        $infoRelacion['columna_local'] = $relacion->getQualifiedForeignPivotKeyName();
                        $infoRelacion['columna_remota'] = $relacion->getQualifiedRelatedPivotKeyName();
                    } else { // Fallback para HasOne y otras
                        $infoRelacion['columna_local'] = $relacion->getQualifiedParentKeyName() ?? null;
                        $infoRelacion['columna_remota'] = $relacion->getQualifiedForeignKeyName() ?? null;
                    }

                    $relaciones[$method->name] = $infoRelacion;
                }
            } catch (\Exception $e) {
                // Ignorar métodos que no son relaciones
                continue;
            }
        }

        return $relaciones;
    }

    /**
     * Obtiene columnas de una tabla con sus tipos
     * @param string $tabla
     * @return array
     */
    public static function obtenerColumnasDeTabla($tabla)
    {
        try {
            $columnas = [];
            $esquema = DB::getSchemaBuilder();

            if (!$esquema->hasTable($tabla)) {
                return [];
            }

            $columnasInfo = $esquema->getColumnListing($tabla);

            foreach ($columnasInfo as $columna) {
                $tipo = $esquema->getColumnType($tabla, $columna);

                // Nombres amigables para el usuario
                $nombreDisplay = ucfirst(str_replace('_', ' ', $columna));

                // Detectar llaves foráneas (normalmente terminan en _id)
                $esLlaveForanea = Str::endsWith($columna, '_id') ||
                                 Str::startsWith($columna, 'id_');

                $columnas[$columna] = [
                    'nombre' => $columna,
                    'nombre_display' => $nombreDisplay,
                    'tipo' => $tipo,
                    'es_llave_foranea' => $esLlaveForanea
                ];
            }

            return $columnas;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Error al obtener columnas de tabla {$tabla}: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtiene columnas disponibles para un modelo (solo columnas directas)
     * @param string $modeloClave
     * @return array
     */
    public static function getColumnasDisponibles($modeloClave)
    {
        $resultado = [];
        $modeloInfo = self::obtenerModelo($modeloClave);

        if (!$modeloInfo) {
            return [];
        }

        $tabla = $modeloInfo['tabla'];
        $columnas = self::obtenerColumnasDeTabla($tabla);

        foreach ($columnas as $columna => $info) {
            $resultado[] = $columna;
        }

        return $resultado;
    }

    /**
     * Obtiene relaciones disponibles para un modelo
     * @param string $modeloClave
     * @return array
     */
    public static function getRelacionesDisponibles($modeloClave)
    {
        return self::obtenerRelaciones($modeloClave);
    }

    /**
     * Obtiene columnas disponibles para una relación específica
     * @param string $modeloClave
     * @param string $relacion
     * @return array
     */
    public static function getColumnasRelacion($modeloClave, $relacion)
    {
        $relaciones = self::obtenerRelaciones($modeloClave);

        if (!isset($relaciones[$relacion])) {
            return [];
        }

        $tablaRelacion = $relaciones[$relacion]['tabla'];
        $columnas = self::obtenerColumnasDeTabla($tablaRelacion);

        $resultado = [];
        foreach ($columnas as $columna => $info) {
            $resultado[] = $columna;
        }

        return $resultado;
    }

    /**
     * Obtener columnas disponibles para un modelo incluyendo sus relaciones
     * @param string $modeloClave
     * @return array
     */
    public static function obtenerColumnasDisponibles($modeloClave)
    {
        $modeloInfo = self::obtenerModelo($modeloClave);
        if (!$modeloInfo) return [];

        $tabla = $modeloInfo['tabla'];
        $resultado = [
            'base' => [
                'tabla' => $tabla,
                'nombre_display' => $modeloInfo['nombre_display'],
                'columnas' => self::obtenerColumnasDeTabla($tabla)
            ]
        ];

        // Obtener relaciones y sus columnas
        $relaciones = self::obtenerRelaciones($modeloClave);
        foreach ($relaciones as $nombreRelacion => $infoRelacion) {
            // Validamos que la tabla de la relación existe
            if (!Schema::hasTable($infoRelacion['tabla'])) {
                continue;
            }

            $resultado['relaciones'][$nombreRelacion] = [
                'tabla' => $infoRelacion['tabla'],
                'nombre_display' => $infoRelacion['nombre_display'],
                'tipo' => $infoRelacion['tipo'],
                'columnas' => self::obtenerColumnasDeTabla($infoRelacion['tabla'])
            ];
        }

        return $resultado;
    }

    /**
     * Aplicar filtros a una consulta de base de datos
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array $filtros
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function aplicarFiltros($query, $filtros)
    {
        if (empty($filtros)) {
            return $query;
        }

        foreach ($filtros as $filtro) {
            if (!isset($filtro['campo']) || !isset($filtro['operador']) || !isset($filtro['valor'])) {
                continue;
            }

            $campo = $filtro['campo'];
            $operador = $filtro['operador'];
            $valor = $filtro['valor'];

            // Si el campo incluye un punto, es una relación
            if (strpos($campo, '.') !== false) {
                [$relacion, $campoRelacion] = explode('.', $campo, 2);

                $query->whereHas($relacion, function($q) use ($campoRelacion, $operador, $valor) {
                    self::aplicarCondicion($q, $campoRelacion, $operador, $valor);
                });
            } else {
                self::aplicarCondicion($query, $campo, $operador, $valor);
            }
        }

        return $query;
    }

    /**
     * Aplicar una condición específica a la consulta
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $campo
     * @param string $operador
     * @param mixed $valor
     * @return void
     */
    private static function aplicarCondicion($query, $campo, $operador, $valor)
    {
        switch ($operador) {
            case '=':
            case '!=':
            case '>':
            case '>=':
            case '<':
            case '<=':
                $query->where($campo, $operador, $valor);
                break;

            case 'like':
                $query->where($campo, 'LIKE', "%{$valor}%");
                break;

            case 'in':
                if (is_string($valor)) {
                    $valor = explode(',', $valor);
                }
                $query->whereIn($campo, $valor);
                break;

            case 'between':
                if (is_string($valor)) {
                    $valor = explode(',', $valor);
                }
                if (count($valor) === 2) {
                    $query->whereBetween($campo, $valor);
                }
                break;

            case 'null':
                $query->whereNull($campo);
                break;

            case 'not_null':
                $query->whereNotNull($campo);
                break;
        }
    }

    /**
     * Genera una consulta para el reporte en base a parámetros
     * @param string $modeloClave
     * @param array $columnas
     * @param array $filtros
     * @param string $ordenarPor
     * @param string $ordenDireccion
     * @param int $pagina
     * @param int $porPagina
     * @return array
     */
    public static function generarConsulta(
        $modeloClave,
        $columnas = [],
        $filtros = [],
        $ordenarPor = null,
        $ordenDireccion = 'asc',
        $pagina = 1,
        $porPagina = 25,
        $paraExportar = false
    )
    {
        try {
            $modeloInfo = self::obtenerModelo($modeloClave);
            if (!$modeloInfo) {
                Log::error('[REPORTE_ERROR] Modelo no encontrado', ['modelo_clave' => $modeloClave]);
                return ['resultados' => collect([]), 'total' => 0, 'error' => 'Modelo no configurado.'];
            }

            $modeloClass = $modeloInfo['modelo'];
            $modeloInstancia = new $modeloClass();
            $query = $modeloInstancia->newQuery();

            // Asegurar que las columnas de la tabla principal siempre se seleccionen
            $query->select($modeloInfo['tabla'] . '.*');

            $columnasDirectas = [];
            $relacionesACargar = [];

            foreach ($columnas as $columna) {
                if (str_contains($columna, '.')) {
                    [$relacion, $campo] = explode('.', $columna, 2);
                    if (!isset($relacionesACargar[$relacion])) {
                        $relacionesACargar[$relacion] = ['campos' => []];
                    }
                    $relacionesACargar[$relacion]['campos'][] = $campo;
                } else {
                    $columnasDirectas[] = $columna;
                }
            }

            // Usar el mapeo para cargar relaciones automáticamente
            $mapeoRelaciones = $modeloInfo['mapeo_relaciones'] ?? [];
            foreach ($columnasDirectas as $columna) {
                if (isset($mapeoRelaciones[$columna])) {
                    $relacionNombre = $mapeoRelaciones[$columna]['relacion'];
                    if (!isset($relacionesACargar[$relacionNombre])) {
                        // Añadir la relación para que se cargue
                        $relacionesACargar[$relacionNombre] = ['campos' => []];
                    }
                }
            }

            foreach (array_keys($relacionesACargar) as $nombreRelacion) {
                if (method_exists($modeloInstancia, $nombreRelacion)) {
                    $relacionObj = $modeloInstancia->$nombreRelacion();
                    if ($relacionObj instanceof \Illuminate\Database\Eloquent\Relations\BelongsTo) {
                        $columnasDirectas[] = $relacionObj->getForeignKeyName();
                    }
                }
            }

            $columnasDirectas[] = $modeloInfo['llave_primaria'];
            $query->select(array_unique($columnasDirectas));

            $withCargar = [];
            foreach ($relacionesACargar as $nombreRelacion => $info) {
                if (!method_exists($modeloInstancia, $nombreRelacion)) continue;

                $camposRelacion = $info['campos'];
                $relacionObj = $modeloInstancia->$nombreRelacion();

                $withCargar[$nombreRelacion] = function ($queryRelacion) use ($camposRelacion, $relacionObj) {
                    $clavesRelacion = [];
                    if ($relacionObj instanceof \Illuminate\Database\Eloquent\Relations\BelongsTo) {
                        $clavesRelacion[] = $relacionObj->getOwnerKeyName(); // ej: 'id' en tabla remota
                    } elseif ($relacionObj instanceof \Illuminate\Database\Eloquent\Relations\HasOne) {
                        $clavesRelacion[] = $relacionObj->getForeignKeyName(); // ej: 'id_proyecto' en tabla remota
                    } elseif ($relacionObj instanceof \Illuminate\Database\Eloquent\Relations\HasMany) {
                        $clavesRelacion[] = $relacionObj->getForeignKeyName(); // ej: 'id_proyecto' en tabla remota
                    }
                    $selectFinal = array_unique(array_merge($clavesRelacion, $camposRelacion));
                    $queryRelacion->select($selectFinal);
                };
            }

            if (!empty($withCargar)) {
                $query->with($withCargar);
            }

            self::aplicarFiltros($query, $filtros);

            $user = Auth::user();
            if ($user) {
                self::aplicarSeguridadPorRol($query, $modeloClave, $user->id, $user->rol);
            }

            $total = $query->count();

            if ($ordenarPor) {
                if (str_contains($ordenarPor, '.')) {
                    // Implementación de ordenamiento por relación
                    try {
                        [$nombreRelacion, $campoRelacion] = explode('.', $ordenarPor, 2);
                        $relacionObj = $modeloInstancia->$nombreRelacion();
                        $tablaRelacion = $relacionObj->getRelated()->getTable();
                        $llaveForanea = $relacionObj->getForeignKeyName(); // Ej: 'id_usuario' en la tabla 'personas'
                        $llavePropietaria = $relacionObj->getOwnerKeyName(); // Ej: 'id' en la tabla 'usuarios'

                        $aliasTablaRelacion = 'orden_' . $nombreRelacion;

                        $query->join("$tablaRelacion as $aliasTablaRelacion", "{$modeloInfo['tabla']}.$llaveForanea", '=', "$aliasTablaRelacion.$llavePropietaria")
                              ->orderBy("$aliasTablaRelacion.$campoRelacion", $ordenDireccion);

                    } catch (\Throwable $e) {
                        Log::warning('[REPORTE_WARNING] Fallo al intentar ordenar por relación', [
                            'ordenarPor' => $ordenarPor,
                            'error' => $e->getMessage()
                        ]);
                    }
                } else {
                    $query->orderBy($modeloInfo['tabla'].'.'.$ordenarPor, $ordenDireccion);
                }
            }

            if ($porPagina > 0) {
                $query->skip(($pagina - 1) * $porPagina)->take($porPagina);
            }

            $registros = $query->get();

            $resultados = $registros->map(function ($registro) use ($columnas, $paraExportar, $mapeoRelaciones) {
                $resultado = [];
                $columnasPorRelacion = [];

                // 1. Agrupar columnas por relación para un procesamiento eficiente
                foreach ($columnas as $columna) {
                    if (str_contains($columna, '.')) {
                        [$relacion, $campo] = explode('.', $columna, 2);
                        $columnasPorRelacion[$relacion][] = $campo;
                    } else {
                        // Columnas directas se procesan de inmediato
                        if (isset($mapeoRelaciones[$columna]) && $registro->relationLoaded($mapeoRelaciones[$columna]['relacion'])) {
                            $infoMapeo = $mapeoRelaciones[$columna];
                            $relacion = $registro->{$infoMapeo['relacion']};
                            $resultado[$columna] = $relacion ? $relacion->{$infoMapeo['campo']} : null;
                        } else {
                            $resultado[$columna] = $registro->{$columna};
                        }
                    }
                }

                // 2. Procesar cada relación agrupada
                foreach ($columnasPorRelacion as $relacionNombre => $campos) {
                    if ($registro->relationLoaded($relacionNombre) && $relacionValor = $registro->getRelationValue($relacionNombre)) {
                        
                        // Caso A: La relación es una COLECCIÓN (HasMany, etc.)
                        if ($relacionValor instanceof \Illuminate\Support\Collection) {
                            if ($relacionValor->isNotEmpty()) {
                                $infoIntegrantes = $relacionValor->map(function ($item) use ($campos) {
                                    $partes = [];
                                    foreach ($campos as $campo) {
                                        $partes[] = ucfirst($campo) . ': ' . ($item->{$campo} ?? 'N/A');
                                    }
                                    return implode(' - ', $partes);
                                });

                                $separador = $paraExportar ? "\n" : '<br>';
                                $valorFinal = $infoIntegrantes->implode($separador);

                                // Consolidar toda la info en la primera columna de la relación
                                $resultado[$relacionNombre . '.' . $campos[0]] = $valorFinal;
                                
                                // Si no es para exportar, se mantienen las columnas de relleno.
                                // Si es para exportar, estas columnas no se crearán, resultando en un excel más limpio.
                                if (!$paraExportar) {
                                    for ($i = 1; $i < count($campos); $i++) {
                                        $resultado[$relacionNombre . '.' . $campos[$i]] = '...';
                                    }
                                }
                            } else {
                                $resultado[$relacionNombre . '.' . $campos[0]] = null;
                            }

                        // Caso B: La relación es un OBJETO ÚNICO (BelongsTo, HasOne)
                        } else {
                            foreach ($campos as $campo) {
                                $resultado[$relacionNombre . '.' . $campo] = $relacionValor->{$campo};
                            }
                        }
                    } else {
                        // Si la relación no existe o está vacía, llenar todos sus campos con null
                        foreach ($campos as $campo) {
                            $resultado[$relacionNombre . '.' . $campo] = null;
                        }
                    }
                }
                return $resultado;
            });

            return ['resultados' => $resultados, 'total' => $total];

        } catch (\Throwable $e) {
            Log::error('[REPORTE_ERROR] Falla crítica en generarConsulta', [
                'modelo_clave' => $modeloClave,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return ['resultados' => collect([]), 'total' => 0, 'error' => 'Ocurrió un error inesperado al generar el reporte.'];
        }
    }

    /**
     * Aplicar seguridad por rol de usuario
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $modeloClave
     * @param int $userId
     * @param string $userRole
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public static function aplicarSeguridadPorRol($query, $modeloClave, $userId, $userRole)
    {
        // Si es admin, no aplicar restricciones
        if ($userRole === 'admin' || $userRole === 'super_admin') {
            return $query;
        }

        // Seguridad específica por modelo
        switch ($modeloClave) {
            case 'Proyecto':
                // Si es de una escuela, mostrar solo proyectos de su escuela
                if (in_array($userRole, ['director_escuela', 'coordinador'])) {
                    $escuelaId = \App\Models\Usuario::find($userId)->escuela_id ?? null;
                    if ($escuelaId) {
                        $query->where('id_escuela', $escuelaId);
                    }
                }
                // Si es docente o estudiante, mostrar solo proyectos donde participa
                elseif (in_array($userRole, ['docente', 'estudiante'])) {
                    $personaId = \App\Models\Usuario::find($userId)->persona_id ?? null;
                    if ($personaId) {
                        $query->whereHas('integrantes', function($q) use ($personaId) {
                            $q->where('persona_id', $personaId);
                        })->orWhere('id_asesor', $personaId);
                    }
                }
                break;

            case 'Persona':
                // Si es de una escuela, mostrar solo personas de su escuela
                if (in_array($userRole, ['director_escuela', 'coordinador'])) {
                    $escuelaId = \App\Models\Usuario::find($userId)->escuela_id ?? null;
                    if ($escuelaId) {
                        // Usa la relación para filtrar personas que pertenecen a una escuela específica
                        $query->whereHas('docenteEscuela', function($q) use ($escuelaId) {
                            $q->where('id_escuela', $escuelaId);
                        });
                    }
                } else {
                    // Para otros roles, no se aplica un filtro a nivel de persona, permitiendo ver todos los registros.
                    // La seguridad se manejará en las relaciones si es necesario.
                }
                break;

            case 'Integrante':
                // No se aplican filtros restrictivos para el rol de Integrante, se permite ver todo.
                break;

            // Añadir más modelos según necesidad
            default:
                // Para otros modelos, por defecto no se aplican restricciones adicionales
                // Un administrador ya tiene acceso completo por la guarda inicial.
                // Para otros roles, esto significa que verán todos los datos a menos que se
                // defina una regla específica.
                break;
        }

        return $query;
    }

    /**
     * Prepara nombres de columnas para encabezados legibles
     * @param array $columnas
     * @return array
     */
    public static function prepararEncabezados($columnas)
    {
        $encabezados = [];

        foreach ($columnas as $columna) {
            if (strpos($columna, '.') !== false) {
                $partes = explode('.', $columna);
                $relacion = str_replace('_', ' ', $partes[0]);
                $campo = str_replace('_', ' ', $partes[1]);
                $encabezados[$columna] = ucwords($relacion) . ': ' . ucwords($campo);
            } else {
                $encabezados[$columna] = ucwords(str_replace('_', ' ', $columna));
            }
        }

        return $encabezados;
    }

    /**
     * Guarda una configuración de reporte personalizado
     * @param array $datos
     * @return \App\Models\Reporte
     */
    public static function guardarConfiguracionReporte($datos)
    {
        $reporte = \App\Models\Reporte::updateOrCreate(
            ['id' => $datos['id'] ?? null],
            [
                'titulo' => $datos['titulo'],
                'descripcion' => $datos['descripcion'] ?? null,
                'modelo' => $datos['modelo'],
                'columnas' => json_encode($datos['columnas']),
                'filtros' => json_encode($datos['filtros']),
                'usuario_id' => $datos['usuario_id'],
                'es_publico' => $datos['es_publico'] ? 1 : 0
            ]
        );

        return $reporte;
    }

    /**
     * Obtiene reportes guardados por usuario o públicos
     * @param int $usuarioId
     * @return \Illuminate\Support\Collection
     */
    public static function obtenerReportesGuardados($usuarioId)
    {
        return \App\Models\Reporte::where(function($query) use ($usuarioId) {
            $query->where('usuario_id', $usuarioId)
                ->orWhere('es_publico', 1);
        })
        ->orderBy('titulo')
        ->get();
    }
}
