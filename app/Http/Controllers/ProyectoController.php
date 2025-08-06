<?php

namespace App\Http\Controllers; // ✅ CAMBIADO: Removido "Proyecto"

use App\Http\Controllers\Controller;
use App\Models\ResumenProyecto;
use App\Models\Proyecto;
use App\Models\Escuela;
use App\Models\TipoProyecto;
use App\Models\EstadoProyecto;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class ProyectoController extends Controller
{
    /**
     * ✅ MÉTODO INDEX CORREGIDO - Ahora retorna 'inicio' en lugar de 'dashboard'
     * Mostrar listado de proyectos (usado por la ruta /inicio)
     */
    public function index()
    {
        try {
            // Obtener proyectos con sus relaciones
            $proyectos = Proyecto::with(['escuela', 'estadoProyecto', 'tipoProyecto'])
                                ->where('activo', true)
                                ->orderBy('created_at', 'desc')
                                ->paginate(10);

            // ✅ CORREGIDO: Cambiar 'dashboard' por 'inicio'
            return view('inicio', compact('proyectos'));

        } catch (\Exception $e) {
            // En caso de error, retornar vista con colección vacía
            return view('inicio', ['proyectos' => collect()])
                   ->withErrors(['error' => 'Error al cargar proyectos: ' . $e->getMessage()]);
        }
    }

    /**
     * Mostrar el formulario de registro
     */
    public function create()
    {
        try {
            // Obtener escuelas activas
            $escuelas = Escuela::where('activo', true)
                            ->orderBy('nombre', 'asc')
                            ->get();

            // Si no hay escuelas, crear algunas básicas
            if ($escuelas->isEmpty()) {
                $this->crearEscuelasBasicas();
                $escuelas = Escuela::where('activo', true)->orderBy('nombre', 'asc')->get();
            }

            // Obtener tipos de proyecto
            $tiposProyecto = collect([]);
            try {
                if (DB::getSchemaBuilder()->hasTable('tipo_proyecto')) {
                    $tiposProyecto = TipoProyecto::where('activo', true)->get();
                }
            } catch (\Exception $e) {
                // Si no existe la tabla, continuar sin tipos
            }

            // Cargar líneas de investigación activas
            $lineasInvestigacion = collect([]);
            try {
                if (DB::getSchemaBuilder()->hasTable('linea_investigacion')) {
                    $lineasInvestigacion = \App\Models\LineaInvestigacion::orderBy('nombre', 'asc')->get();
                }
            } catch (\Exception $e) {
                // Si no existe la tabla, continuar sin líneas
            }

            // Cargar TRL
            $trls = collect([]);
            try {
                if (DB::getSchemaBuilder()->hasTable('trl')) {
                    $trls = \App\Models\Trl::orderBy('id', 'asc')->get();
                }
            } catch (\Exception $e) {
                // Si hay error, continuar con colección vacía
            }

            // Cargar fases
            $fases = \App\Models\Fase::orderBy('nombre', 'asc')->get();

            $sublineasInvestigacion = \App\Models\SublineaInvestigacion::select(['id as id_sublinea_investigacion', 'nombre', 'id_linea_investigacion'])
    ->where('activo', 1)
    ->orderBy('nombre')
    ->get();

            // Cargar oficinas desde la tabla oficina
            $oficinas = \App\Models\Oficina::orderBy('nombre', 'asc')->get();
            // Cargar cargos administrativos desde la tabla cargo_administrativo
            $cargos = \App\Models\CargoAdministrativo::orderBy('nombre')->get();

            return view('proyectos.registro', compact(
                'escuelas',
                'tiposProyecto',
                'lineasInvestigacion',
                'trls',
                'sublineasInvestigacion',
                'oficinas',
                'cargos',
                'fases'
            ));

        } catch (\Exception $e) {
            // Si hay error, devolver vista con arrays vacíos
            $escuelas = collect();
            $tiposProyecto = collect();
            $lineasInvestigacion = collect();
            $trls = collect();
            $sublineasInvestigacion = collect();
            $oficinas = collect();
            $cargos = collect();
            $fases = collect();

            return view('proyectos.registro', compact(
                'escuelas',
                'tiposProyecto',
                'lineasInvestigacion',
                'trls',
                'sublineasInvestigacion',
                'oficinas',
                'cargos',
                'fases'
            ))
            ->withErrors(['error' => 'Error al cargar datos: ' . $e->getMessage()]);
        }
    }

    /**
     * Almacenar nuevo proyecto
     */
    public function store(Request $request)
    {
        // Validaciones corregidas - Solo campos que REALMENTE existen en BD
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'nombre_comercial' => 'nullable|string|max:255',
            'descripcion' => 'required|string',
            'problema' => 'required|string',
            'beneficiario' => 'required|string',
            'solucion' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'presupuesto' => 'nullable|numeric|min:0',
            'id_escuela' => 'required|exists:escuela,id_escuela',
            'id_tipo_proyecto' => 'nullable|exists:tipo_proyecto,id_tipo_proyecto',
            'id_trl' => 'nullable|exists:trl,id',
            'id_sublinea_investigacion' => 'required|exists:sub_linea_investigacion,id',
            'integrantes' => 'required|json',
            'id_fase' => 'nullable|exists:fases_ditt,id',
        ], [
            // Mensajes personalizados
            'titulo.required' => 'El título del proyecto es obligatorio',
            'descripcion.required' => 'La descripción del proyecto es obligatoria',
            'problema.required' => 'El problema es obligatorio',
            'beneficiario.required' => 'El beneficiario directo es obligatorio',
            'solucion.required' => 'La solución propuesta es obligatoria',
            'fecha_inicio.required' => 'La fecha de inicio es obligatoria',
            'fecha_fin.after' => 'La fecha de fin debe ser posterior a la fecha de inicio',
            'id_escuela.required' => 'Debe seleccionar una escuela',
            'id_escuela.exists' => 'La escuela seleccionada no es válida',
            'presupuesto.numeric' => 'El presupuesto debe ser un número válido',
            'presupuesto.min' => 'El presupuesto no puede ser negativo',
            'integrantes.required' => 'Debe agregar al menos un integrante',
            'integrantes.json' => 'El formato de los integrantes no es válido',
        ]);

        // Validar que hay al menos un integrante
        $integrantes = json_decode($validated['integrantes'], true);
        if (empty($integrantes) || count($integrantes) === 0) {
            return back()->withErrors(['integrantes' => 'Debe agregar al menos un integrante al proyecto'])->withInput();
        }

        try {
            DB::beginTransaction();

            // Crear nuevo proyecto - Solo campos que REALMENTE existen en BD
            $proyecto = new Proyecto();
            $proyecto->codigo = Proyecto::generarCodigo();
            $proyecto->titulo = $validated['titulo'];
            $proyecto->nombre_comercial = $validated['nombre_comercial'];
            $proyecto->descripcion = $validated['descripcion'];

            // Combinar problema, beneficiario y solución en resumen_ejecutivo (para compatibilidad)
            $resumen_ejecutivo = $validated['descripcion'];


            $proyecto->resumen_ejecutivo = $resumen_ejecutivo;

            // Guardar en campos estructurados como en el Wizard




            $proyecto->fecha_inicio = $validated['fecha_inicio'];
            $proyecto->fecha_fin = $validated['fecha_fin'];
            $proyecto->presupuesto = $validated['presupuesto'] ?? 0;
            $proyecto->id_escuela = $validated['id_escuela'];
            $proyecto->id_tipo_proyecto = $validated['id_tipo_proyecto'];
            $proyecto->id_trl = $validated['id_trl'] ?? null;
            $proyecto->id_sublinea_investigacion = $validated['id_sublinea_investigacion'];
            $proyecto->id_fase = $validated['id_fase'] ?? null;

            // Campo ID_ASESOR - NULL por defecto
            $proyecto->id_asesor = null;

            // Campos adicionales que existen en BD
            $proyecto->nro_celular = null;
            $proyecto->correo = null;

            // Estado por defecto
            try {
                $estadoInicial = EstadoProyecto::where('activo', true)->first();
                $proyecto->id_estado_proyecto = $estadoInicial ? $estadoInicial->id_estado_proyecto : 1;
            } catch (\Exception $e) {
                $proyecto->id_estado_proyecto = 1; // Estado por defecto
            }

            $proyecto->activo = true;
            $proyecto->save();

            // Crear el registro en la tabla resumen_proyecto
            ResumenProyecto::create([
                'id_proyecto' => $proyecto->id_proyecto,
                'problema' => $validated['problema'],
                'beneficiario' => $validated['beneficiario'],
                'solucion_propuesta' => $validated['solucion'],
                'activo' => true,
            ]);

            // Procesar integrantes
            if (!empty($integrantes)) {
                $resultado = $proyecto->agregarIntegrantesDesdeStorage($integrantes);
                if ($resultado['total_errores'] > 0) {
                    DB::rollBack();
                    return back()->withErrors(['integrantes' => implode(', ', $resultado['errores'])])->withInput();
                }
            }

            DB::commit();

            // Redirigir directamente a la página de vinculación con el ID del proyecto
            return redirect()->route('vinculacion.create', ['id' => $proyecto->id_proyecto])
                            ->with('success', 'Proyecto registrado exitosamente. Código: ' . $proyecto->codigo)
                            ->with('proyecto_id', $proyecto->id_proyecto);

        } catch (Exception $e) {
            DB::rollBack();

            return back()
                ->withErrors(['error' => 'Error al registrar el proyecto: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Devuelve los datos de un proyecto en formato JSON para la API.
     */
    public function getProyectoJson($id)
    {
        try {
            $proyecto = Proyecto::with(['trl', 'integrantes.persona'])
                               ->where('id_proyecto', $id)
                               ->firstOrFail();

            // Formatear los investigadores para que el frontend los consuma fácilmente
            $investigadores = $proyecto->integrantes->map(function ($integrante) {
                return [
                    'id' => $integrante->persona->id_persona, // ID de la persona
                    'nombre_completo' => $integrante->persona->nombres . ' ' . $integrante->persona->apellido_paterno . ' ' . $integrante->persona->apellido_materno
                ];
            });

            $data = $proyecto->toArray();
            $data['investigadores'] = $investigadores;
            // Asegurarnos de que el nivel TRL se envíe correctamente
            $data['id_trl'] = $proyecto->trl ? $proyecto->trl->id : null;
            $data['nombre_trl'] = $proyecto->trl ? $proyecto->trl->nombre : null;


            return response()->json($data);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Proyecto no encontrado o error al cargar datos.'], 404);
        }
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit($id)
    {
        try {
            $proyecto = Proyecto::with(['escuela', 'integrantesActivos', 'vinculacion'])
                               ->where('id_proyecto', $id)
                               ->firstOrFail();

            // Obtener escuelas activas
            $escuelas = Escuela::where('activo', true)->orderBy('nombre', 'asc')->get();

            // Obtener tipos de proyecto
            $tiposProyecto = collect([]);
            try {
                if (DB::getSchemaBuilder()->hasTable('tipo_proyecto')) {
                    $tiposProyecto = TipoProyecto::where('activo', true)->get();
                }
            } catch (\Exception $e) {
                // Si no existe la tabla, continuar sin tipos
            }

            // Cargar líneas de investigación activas
            $lineasInvestigacion = collect([]);
            try {
                if (DB::getSchemaBuilder()->hasTable('linea_investigacion')) {
                    $lineasInvestigacion = \App\Models\LineaInvestigacion::orderBy('nombre', 'asc')->get();
                }
            } catch (\Exception $e) {
                // Si no existe la tabla, continuar sin líneas
            }

            // Cargar TRL
            $trls = collect([]);
            try {
                if (DB::getSchemaBuilder()->hasTable('trl')) {
                    $trls = \App\Models\Trl::orderBy('id', 'asc')->get();
                }
            } catch (\Exception $e) {
                // Si hay error, continuar con colección vacía
            }

            return view('proyectos.edit', compact(
                'proyecto',
                'escuelas',
                'tiposProyecto',
                'lineasInvestigacion',
                'trls'
            ));

        } catch (\Exception $e) {
            return redirect()->route('inicio')
                            ->withErrors(['error' => 'Error al cargar proyecto para edición: ' . $e->getMessage()]);
        }
    }

    /**
     * Actualizar proyecto existente
     */
    public function update(Request $request, $id)
    {
        try {
            $proyecto = Proyecto::where('id_proyecto', $id)->firstOrFail();

            // Validaciones similares al store
            $validated = $request->validate([
                'titulo' => 'required|string|max:255',
                'nombre_comercial' => 'nullable|string|max:255',
                'descripcion' => 'required|string',
                'problema' => 'required|string',
                'beneficiario' => 'required|string',
                'solucion' => 'required|string',
                'fecha_inicio' => 'required|date',
                'fecha_fin' => 'nullable|date|after:fecha_inicio',
                'presupuesto' => 'nullable|numeric|min:0',
                'id_escuela' => 'required|exists:escuela,id_escuela',
                'id_tipo_proyecto' => 'nullable|exists:tipo_proyecto,id_tipo_proyecto',
                'id_trl' => 'nullable|exists:trl,id',
                'id_linea_investigacion' => 'required|exists:linea_investigacion,id_linea_investigacion',
            ]);

            DB::beginTransaction();

            // Actualizar campos del proyecto
            $proyecto->titulo = $validated['titulo'];
            $proyecto->nombre_comercial = $validated['nombre_comercial'];
            $proyecto->descripcion = $validated['descripcion'];

            // Combinar problema, beneficiario y solución en resumen_ejecutivo (para compatibilidad)
            $resumen_ejecutivo = "PROBLEMA:\n" . $validated['problema'] . "\n\n";
            $resumen_ejecutivo .= "BENEFICIARIO DIRECTO:\n" . $validated['beneficiario'] . "\n\n";
            $resumen_ejecutivo .= "SOLUCIÓN PROPUESTA:\n" . $validated['solucion'];
            $proyecto->resumen_ejecutivo = $resumen_ejecutivo;

            // Guardar en campos estructurados como en el Wizard




            $proyecto->fecha_inicio = $validated['fecha_inicio'];
            $proyecto->fecha_fin = $validated['fecha_fin'];
            $proyecto->presupuesto = $validated['presupuesto'] ?? 0;
            $proyecto->id_escuela = $validated['id_escuela'];
            $proyecto->id_tipo_proyecto = $validated['id_tipo_proyecto'];
            $proyecto->id_trl = $validated['id_trl'];
            $proyecto->id_linea_investigacion = $validated['id_linea_investigacion'];

            $proyecto->save();

            DB::commit();

            return redirect()->route('proyectos.show', $id)
                            ->with('success', 'Proyecto actualizado exitosamente.');

        } catch (Exception $e) {
            DB::rollBack();

            return back()
                ->withErrors(['error' => 'Error al actualizar el proyecto: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Eliminar proyecto (soft delete)
     */
    public function destroy($id)
    {
        try {
            $proyecto = Proyecto::where('id_proyecto', $id)->firstOrFail();

            DB::beginTransaction();

            // Desactivar el proyecto en lugar de eliminarlo
            $proyecto->activo = false;
            $proyecto->save();

            // También desactivar sus integrantes
            if ($proyecto->integrantesActivos) {
                $proyecto->integrantesActivos()->update(['activo' => false]);
            }

            DB::commit();

            return redirect()->route('inicio')
                            ->with('success', 'Proyecto Eliminado exitosamente.');

        } catch (Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Error al desactivar el proyecto: ' . $e->getMessage()]);
        }
    }

    /**
     * API: Obtener proyectos en formato JSON
     */
    public function apiIndex()
    {
        try {
            $proyectos = Proyecto::with(['escuela', 'tipoProyecto', 'estadoProyecto', 'vinculacion', 'integrantesActivos'])
                                ->where('activo', true)
                                ->get();

            return response()->json([
                'success' => true,
                'data' => $proyectos
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener proyectos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Buscar proyectos
     */
    public function apiBuscar(Request $request)
    {
        try {
            $query = $request->get('q', '');
            $limit = $request->get('limit', 10);

            $proyectos = Proyecto::with(['escuela', 'integrantesActivos', 'vinculacion'])
                                ->where('activo', true)
                                ->where(function($q) use ($query) {
                                    $q->where('titulo', 'LIKE', "%{$query}%")
                                      ->orWhere('codigo', 'LIKE', "%{$query}%")
                                      ->orWhere('nombre_comercial', 'LIKE', "%{$query}%")
                                      ->orWhere('descripcion', 'LIKE', "%{$query}%");
                                })
                                ->limit($limit)
                                ->get();

            return response()->json([
                'success' => true,
                'data' => $proyectos,
                'total' => $proyectos->count()
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error en la búsqueda: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener estadísticas en tiempo real para AJAX
     */
    public function getStats()
    {
        try {
            $stats = [
                'total_proyectos' => Proyecto::count(),
                'proyectos_activos' => Proyecto::where('activo', true)->count(),
                'con_vinculacion' => Proyecto::whereHas('vinculacion')->count(),
                'sin_vinculacion' => Proyecto::whereDoesntHave('vinculacion')->where('activo', true)->count(),
                'total_integrantes' => \App\Models\Integrante::where('activo', true)->count(),
                'presupuesto_total' => Proyecto::where('activo', true)->sum('presupuesto'),
                'esta_semana' => Proyecto::where('created_at', '>=', now()->subDays(7))->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estadísticas: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear escuelas básicas si no existen
     */
    private function crearEscuelasBasicas()
    {
        $escuelasBasicas = [
            ['codigo' => 'EIS', 'nombre' => 'Escuela de Ingeniería de Sistemas', 'abreviatura' => 'EIS', 'activo' => true],
            ['codigo' => 'EII', 'nombre' => 'Escuela de Ingeniería Industrial', 'abreviatura' => 'EII', 'activo' => true],
            ['codigo' => 'EIC', 'nombre' => 'Escuela de Ingeniería Civil', 'abreviatura' => 'EIC', 'activo' => true],
            ['codigo' => 'EAD', 'nombre' => 'Escuela de Administración', 'abreviatura' => 'EAD', 'activo' => true],
            ['codigo' => 'ECO', 'nombre' => 'Escuela de Contabilidad', 'abreviatura' => 'ECO', 'activo' => true],
        ];

        foreach ($escuelasBasicas as $escuela) {
            Escuela::firstOrCreate(
                ['codigo' => $escuela['codigo']],
                $escuela
            );
        }
    }
}
