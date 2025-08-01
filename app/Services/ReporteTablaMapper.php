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
                'descripcion' => 'Proyectos registrados en el sistema'
            ],
            'Persona' => [
                'modelo' => \App\Models\Persona::class,
                'tabla' => 'persona',
                'llave_primaria' => 'id_persona',
                'nombre_display' => 'Personas',
                'icono' => 'fa-users',
                'color' => 'success',
                'descripcion' => 'Catálogo de personas (estudiantes, docentes, externos)'
            ],
            'Integrante' => [
                'modelo' => \App\Models\Integrante::class,
                'tabla' => 'integrantes',
                'llave_primaria' => 'id',
                'nombre_display' => 'Integrantes',
                'icono' => 'fa-user-friends',
                'color' => 'info',
                'descripcion' => 'Integrantes asignados a proyectos'
            ],
            'Presupuesto' => [
                'modelo' => \App\Models\Presupuesto::class,
                'tabla' => 'presupuesto',
                'llave_primaria' => 'id_presupuesto',
                'nombre_display' => 'Presupuestos',
                'icono' => 'fa-money-bill-wave',
                'color' => 'warning',
                'descripcion' => 'Presupuestos asignados a proyectos'
            ],
            'Vinculacion' => [
                'modelo' => \App\Models\Vinculacion::class,
                'tabla' => 'vinculacion',
                'llave_primaria' => 'id_vinculacion',
                'nombre_display' => 'Vinculaciones',
                'icono' => 'fa-handshake',
                'color' => 'danger',
                'descripcion' => 'Vinculaciones de proyectos con organizaciones'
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
        $porPagina = 25
    ) {
        \Illuminate\Support\Facades\Log::info('[REPORTE_DEBUG] generarConsulta - Inicio', [
            'modelo_clave' => $modeloClave,
            'columnas' => $columnas,
            'filtros' => $filtros,
            'ordenar_por' => $ordenarPor,
            'orden_direccion' => $ordenDireccion,
            'pagina' => $pagina,
            'por_pagina' => $porPagina
        ]);
        $modeloInfo = self::obtenerModelo($modeloClave);
        if (!$modeloInfo) {
            return ['resultados' => collect([]), 'total' => 0];
        }

        $modeloClass = $modeloInfo['modelo'];
        $modeloInstancia = new $modeloClass();
        $query = $modeloInstancia->newQuery();

        $columnasDirectas = [];
        $relacionesACargar = [];

        // 1. Separar columnas directas y de relaciones
        foreach ($columnas as $columna) {
            if (strpos($columna, '.') !== false) {
                [$relacion, $campo] = explode('.', $columna, 2);
                if (!isset($relacionesACargar[$relacion])) {
                    $relacionesACargar[$relacion] = ['campos' => []];
                }
                $relacionesACargar[$relacion]['campos'][] = $campo;
            } else {
                $columnasDirectas[] = $columna;
            }
        }

        // 2. Asegurar que las claves foráneas de las relaciones BelongsTo se seleccionen
        // Esto es CRÍTICO para que el Eager Loading funcione.
        foreach (array_keys($relacionesACargar) as $nombreRelacion) {
            if (method_exists($modeloInstancia, $nombreRelacion)) {
                $relacionObj = $modeloInstancia->$nombreRelacion();
                if ($relacionObj instanceof \Illuminate\Database\Eloquent\Relations\BelongsTo) {
                    $columnasDirectas[] = $relacionObj->getForeignKeyName();
                }
            }
        }

        // 3. Añadir siempre la clave primaria del modelo principal y seleccionar columnas únicas
        $columnasDirectas[] = $modeloInfo['llave_primaria'];
        $query->select(array_unique($columnasDirectas));

        // 4. Construir el with para Eager Loading con selección de campos optimizada
        $withCargar = [];
        foreach ($relacionesACargar as $nombreRelacion => $info) {
            if (!method_exists($modeloInstancia, $nombreRelacion)) continue;

            $camposRelacion = $info['campos'];
            $relacionObj = $modeloInstancia->$nombreRelacion();

            $withCargar[$nombreRelacion] = function ($queryRelacion) use ($camposRelacion, $relacionObj) {
                $clavesRelacion = [];
                if ($relacionObj instanceof \Illuminate\Database\Eloquent\Relations\BelongsTo) {
                    $clavesRelacion[] = $relacionObj->getOwnerKeyName(); // ej: 'id' en la tabla fases
                } elseif ($relacionObj instanceof \Illuminate\Database\Eloquent\Relations\HasMany) {
                    $clavesRelacion[] = $relacionObj->getForeignKeyName(); // ej: 'id_proyecto' en la tabla integrantes
                }
                $selectFinal = array_unique(array_merge($clavesRelacion, $camposRelacion));
                $queryRelacion->select($selectFinal);
            };
        }

        if (!empty($withCargar)) {
            Log::info('[REPORTE_DEBUG] generarConsulta - Relaciones para Eager Loading', ['withCargar' => array_keys($withCargar)]);
            $query->with($withCargar);
        }

        // Aplicar filtros
        $query = self::aplicarFiltros($query, $filtros);

        // Aplicar seguridad por rol
        $user = Auth::user();
        $query = self::aplicarSeguridadPorRol($query, $modeloClave, $user->id, $user->rol);

        // Obtener total antes de paginar
        $total = $query->count();

        // Ordenar resultados
        if ($ordenarPor) {
            // Si el orden es por un campo de relación, necesitamos una estrategia diferente
            if (strpos($ordenarPor, '.') !== false) {
                [$relacion, $campoRelacion] = explode('.', $ordenarPor, 2);
                $query->join(
                    $relacion,
                    $modeloInfo['tabla'].'.'.$modeloInfo['llave_primaria'],
                    '=',
                    $relacion.'.'.$modeloInfo['tabla'].'_id'
                )
                ->orderBy($relacion.'.'.$campoRelacion, $ordenDireccion);
            } else {
                $query->orderBy($ordenarPor, $ordenDireccion);
            }
        }

        // Aplicar paginación y obtener resultados
        $registros = $query->skip(($pagina - 1) * $porPagina)
                          ->take($porPagina)
                          ->get();

        // Transformar los resultados para el formato esperado
        $resultados = $registros->map(function($registro) use ($columnas) {
            Log::info('[REPORTE_DEBUG] formatearResultados - Procesando registro', ['id' => $registro->id, 'relations_loaded' => array_keys($registro->getRelations())]);

            // Verificamos si la relación resumen está cargada y si tiene datos
            if ($registro->relationLoaded('resumenProyecto')) {
                $resumenData = $registro->getRelationValue('resumenProyecto');
                Log::info('[REPORTE_DEBUG] formatearResultados - Relación `resumenProyecto` está cargada.', ['resumen_data' => $resumenData ? $resumenData->toArray() : null]);
            } else {
                Log::info('[REPORTE_DEBUG] formatearResultados - Relación `resumenProyecto` NO está cargada.');
            }

            $resultado = [];

            foreach ($columnas as $columna) {
                if (strpos($columna, '.') !== false) {
                    // Campo de una relación
                    list($relacion, $campo) = explode('.', $columna, 2);

                    // Si la relación está cargada
                    if ($registro->relationLoaded($relacion)) {
                        // Usamos getRelationValue para obtener la relación ya cargada de forma segura
                        $relacionObj = $registro->getRelationValue($relacion);

                        // Si es una colección (HasMany o BelongsToMany), tomamos el primer elemento
                        if ($relacionObj instanceof \Illuminate\Database\Eloquent\Collection) {
                            $valor = $relacionObj->first() ? $relacionObj->first()->$campo : null;
                        } else {
                            // Si es un modelo único (HasOne o BelongsTo)
                            $valor = $relacionObj ? $relacionObj->$campo : null;
                        }
                    } else {
                        // Si la relación no está cargada, evitamos el acceso para prevenir errores
                        $valor = null;
                    }

                    // LOG: Buscando columnas para relación específica
                    \Illuminate\Support\Facades\Log::info('[REPORTE_DEBUG] formatearResultados - Buscando columnas para relación ' . $relacion, [
                        'total_columnas' => count($columnas),
                        'columnas' => $columnas
                    ]);

                    // LOG: Encontrada columna para esta relación
                    \Illuminate\Support\Facades\Log::info('[REPORTE_DEBUG] formatearResultados - Columna encontrada para relación ' . $relacion, [
                        'columna' => $columna
                    ]);
                } else {
                    // Campo directo del modelo principal
                    $valor = $registro->$columna;
                }

                // Formatear valor si es necesario, PERO mantener las colecciones como arrays
                if (is_object($valor)) {
                    if (method_exists($valor, '__toString')) {
                        $valor = (string) $valor;
                    } else {
                        // No convertir colecciones a JSON, se manejarán en la vista
                        if (!($valor instanceof \Illuminate\Support\Collection)) {
                            $valor = json_encode($valor);
                        }
                    }
                } elseif (is_array($valor)) {
                    // No convertir a JSON para que la vista pueda iterar
                }

                $resultado[$columna] = $valor;

                // LOG: Valor asignado a columna de relación
                \Illuminate\Support\Facades\Log::info('[REPORTE_DEBUG] formatearResultados - Valor asignado para columna ' . $columna, [
                    'valor' => $valor,
                    'tipo' => gettype($valor)
                ]);
            }

            return $resultado;
        });

        return [
            'resultados' => $resultados,
            'total' => $total
        ];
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
                    $escuelaId = \App\Models\User::find($userId)->escuela_id ?? null;
                    if ($escuelaId) {
                        $query->where('id_escuela', $escuelaId);
                    }
                }
                // Si es docente o estudiante, mostrar solo proyectos donde participa
                elseif (in_array($userRole, ['docente', 'estudiante'])) {
                    $personaId = \App\Models\User::find($userId)->persona_id ?? null;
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
                    $escuelaId = \App\Models\User::find($userId)->escuela_id ?? null;
                    if ($escuelaId) {
                        // Usa la relación para filtrar personas que pertenecen a una escuela específica
                        $query->whereHas('docenteEscuela', function($q) use ($escuelaId) {
                            $q->where('id_escuela', $escuelaId);
                        });
                    }
                } elseif (!in_array($userRole, ['admin', 'super_admin'])) {
                    // Para otros roles no-admin, limitar a ver solo su propio perfil por defecto
                    $personaId = \App\Models\User::find($userId)->persona_id ?? null;
                    $query->where('id_persona', $personaId ?? 0);
                }
                break;

            case 'Integrante':
                // Mostrar solo integrantes de proyectos a los que el usuario tiene acceso
                if (!in_array($userRole, ['admin', 'super_admin'])) {
                    $escuelaId = \App\Models\User::find($userId)->escuela_id ?? null;
                    $personaId = \App\Models\User::find($userId)->persona_id ?? null;

                    $query->whereHas('proyecto', function ($q) use ($userRole, $escuelaId, $personaId) {
                        if (in_array($userRole, ['director_escuela', 'coordinador']) && $escuelaId) {
                            $q->where('id_escuela', $escuelaId);
                        } elseif (in_array($userRole, ['docente', 'estudiante']) && $personaId) {
                            $q->whereHas('integrantes', function ($q2) use ($personaId) {
                                $q2->where('persona_id', $personaId);
                            })->orWhere('id_asesor', $personaId);
                        }
                    });
                }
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
