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
use Illuminate\Support\Facades\Schema;
use Exception;

class ProyectoController extends Controller
{
    /**
     * Listado de proyectos (vista del módulo)
     */
    public function index()
    {
        return view('proyectos.listado');
    }

    /**
     * Mostrar detalle de un proyecto.
     */
    public function show($id)
    {
        try {
            $proyecto = Proyecto::with([
                'escuela',
                'estadoProyecto',
                'tipoProyecto',
                'integrantes.persona',
                'vinculacion'
            ])->where('id_proyecto', $id)->firstOrFail();

            return view('proyectos.show', compact('proyecto'));
        } catch (\Exception $e) {
            return redirect()
                ->route('proyectos.listado')
                ->withErrors(['error' => 'Proyecto no encontrado o error al cargar el detalle.']);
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

            // Cargar fases/unidades; si no existen, crear básicas
            if (\App\Models\Fase::count() === 0) { $this->crearFasesBasicas(); }
            $fasesQuery = \App\Models\Fase::where('activo', true);
            try {
                if (Schema::hasColumn('fases_ditt', 'orden')) {
                    $fasesQuery = $fasesQuery->orderBy('orden')->orderBy('nombre');
                } else {
                    $fasesQuery = $fasesQuery->orderBy('nombre');
                }
            } catch (\Throwable $e) {
                $fasesQuery = $fasesQuery->orderBy('nombre');
            }
            $fases = $fasesQuery->get();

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
            ->with('error', 'Error al cargar datos: ' . $e->getMessage());
        }
    }

    /**
     * Crear proyecto (flujo interno simple en pantalla completa).
     */
    public function createInternal()
    {
        $escuelas = Escuela::where('activo', true)->orderBy('nombre', 'asc')->get();
        if (\App\Models\Fase::count() === 0) { $this->crearFasesBasicas(); }
        $fasesQuery = \App\Models\Fase::query();
        try {
            if (Schema::hasColumn('fases_ditt', 'activo')) {
                $fasesQuery = $fasesQuery->where('activo', true);
            }
        } catch (\Throwable $e) {}
        try {
            if (Schema::hasColumn('fases_ditt', 'orden')) {
                $fasesQuery = $fasesQuery->orderBy('orden')->orderBy('nombre');
            } else {
                $fasesQuery = $fasesQuery->orderBy('nombre');
            }
        } catch (\Throwable $e) {
            $fasesQuery = $fasesQuery->orderBy('nombre');
        }
        $fases = $fasesQuery->get();
        return view('proyectos.create', compact('escuelas', 'fases'));
    }

    /**
     * Almacenar nuevo proyecto
     */
    public function store(Request $request)
    {
        $modoSimple = (bool)$request->boolean('modo_simple');

        if ($modoSimple) {
            // Modo rápido: solo datos generales
            $validated = $request->validate([
                'titulo' => 'required|string|max:255',
                'nombre_comercial' => 'nullable|string|max:255',
                'descripcion' => 'nullable|string',
                'objetivo' => 'nullable|string',
                'fecha_inicio' => 'required|date',
                'fecha_fin' => 'nullable|date|after:fecha_inicio',
                'presupuesto' => 'nullable|numeric|min:0',
                // Ya no es obligatoria la escuela principal. Usamos múltiples en pivote.
                'id_escuela' => 'nullable|exists:escuela,id_escuela',
                'escuelas_asociadas' => 'nullable|array',
                'escuelas_asociadas.*' => 'integer|exists:escuela,id_escuela',
            ], [
                'titulo.required' => 'El título del proyecto es obligatorio',
                'fecha_inicio.required' => 'La fecha de inicio es obligatoria',
                'id_escuela.required' => 'Debe seleccionar una escuela',
            ]);
        } else {
            // Validaciones completas (wizard)
            $validated = $request->validate([
                'titulo' => 'required|string|max:255',
                'nombre_comercial' => 'nullable|string|max:255',
                'descripcion' => 'required|string',
                'objetivo' => 'nullable|string',
                'problema' => 'required|string',
                'beneficiario' => 'required|string',
                'solucion' => 'required|string',
                'fecha_inicio' => 'required|date',
                'fecha_fin' => 'nullable|date|after:fecha_inicio',
                'presupuesto' => 'nullable|numeric|min:0',
                'id_escuela' => 'nullable|exists:escuela,id_escuela',
                'escuelas_asociadas' => 'nullable|array',
                'escuelas_asociadas.*' => 'integer|exists:escuela,id_escuela',
                'id_tipo_proyecto' => 'nullable|exists:tipo_proyecto,id_tipo_proyecto',
                'id_trl' => 'nullable|exists:trl,id',
                'id_linea_investigacion' => 'required|exists:linea_investigacion,id_linea_investigacion',
                'id_sublinea_investigacion' => 'required|exists:sub_linea_investigacion,id',
                'integrantes' => 'nullable|json',
                'id_fase' => 'required|exists:fases_ditt,id',
            ], [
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
        }

        // Integrantes (opcional en modo completo; si vienen, se procesan)
        $integrantes = [];
        if (!$modoSimple && !empty($validated['integrantes'])) {
            $integrantes = json_decode($validated['integrantes'], true) ?: [];
        }

        try {
            DB::beginTransaction();

            // Crear nuevo proyecto - Solo campos que REALMENTE existen en BD
            $proyecto = new Proyecto();
            $proyecto->codigo = Proyecto::generarCodigo();
            $proyecto->titulo = $validated['titulo'];
            $proyecto->nombre_comercial = $validated['nombre_comercial'];
            $proyecto->descripcion = $validated['descripcion'] ?? null;
            $proyecto->objetivo = $validated['objetivo'] ?? null;

            // Combinar problema, beneficiario y solución en resumen_ejecutivo (para compatibilidad)
            $resumen_ejecutivo = $validated['descripcion'];


            if (!$modoSimple) {
                $proyecto->resumen_ejecutivo = $resumen_ejecutivo;
            }

            // Guardar en campos estructurados como en el Wizard




            $proyecto->fecha_inicio = $validated['fecha_inicio'];
            $proyecto->fecha_fin = $validated['fecha_fin'];
            $proyecto->presupuesto = $validated['presupuesto'] ?? 0;
            $proyecto->id_escuela = $validated['id_escuela'] ?? null;
            $proyecto->id_tipo_proyecto = $validated['id_tipo_proyecto'] ?? null;
            $proyecto->id_trl = $validated['id_trl'] ?? null;
            $proyecto->id_linea_investigacion = $validated['id_linea_investigacion'] ?? null;
            $proyecto->id_sublinea_investigacion = $validated['id_sublinea_investigacion'] ?? null;
            $proyecto->id_fase = $validated['id_fase'];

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

            // Sincronizar escuelas asociadas (pivote)
            try {
                $escuelasAsociadas = collect((array)$request->input('escuelas_asociadas', []))
                    ->filter(fn($id) => is_numeric($id))
                    ->map(fn($id) => (int)$id)
                    ->unique()
                    ->values()
                    ->toArray();
                if (!empty($escuelasAsociadas)) {
                    $proyecto->escuelas()->sync($escuelasAsociadas);
                }
            } catch (\Throwable $e) {
                // continuar sin romper flujo
            }

            // Crear/actualizar el registro en la tabla resumen_proyecto en modo completo
            if (!$modoSimple) {
                $resumen = \App\Models\ResumenProyecto::firstOrNew(['id_proyecto' => $proyecto->id_proyecto]);
                $resumen->problema = $validated['problema'] ?? ($request->input('problema') ?? null);
                $resumen->beneficiario = $validated['beneficiario'] ?? ($request->input('beneficiario') ?? null);
                $resumen->solucion_propuesta = $validated['solucion'] ?? ($request->input('solucion') ?? null);
                $resumen->activo = true;
                $resumen->save();
            }

            // Procesar integrantes
            if (!$modoSimple && !empty($integrantes)) {
                $resultado = $proyecto->agregarIntegrantesDesdeStorage($integrantes);
                if ($resultado['total_errores'] > 0) {
                    DB::rollBack();
                    return back()->withErrors(['integrantes' => implode(', ', $resultado['errores'])])->withInput();
                }
            }

            DB::commit();

            if ($modoSimple) {
                return redirect()->route('proyectos.listar')
                    ->with('success', 'Proyecto creado (modo rápido). Código: ' . $proyecto->codigo);
            }

            // Flujo completo: redirección configurable
            $redirectTo = $request->input('redirect_to');
            if ($redirectTo === 'listar') {
                return redirect()->route('proyectos.listar')
                    ->with('success', 'Proyecto registrado exitosamente. Código: ' . $proyecto->codigo);
            }
            // Por defecto, ir a Vinculación como antes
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
            $proyecto = Proyecto::with(['escuela', 'integrantesActivos', 'vinculacion', 'resumenProyectoRelation'])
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

            // Asegurar fases básicas
            if (\App\Models\Fase::count() === 0) { $this->crearFasesBasicas(); }
            $fasesQuery = \App\Models\Fase::query();
            try { if (Schema::hasColumn('fases_ditt', 'activo')) { $fasesQuery->where('activo', true); } } catch (\Throwable $e) {}
            try {
                if (Schema::hasColumn('fases_ditt', 'orden')) {
                    $fasesQuery = $fasesQuery->orderBy('orden')->orderBy('nombre');
                } else {
                    $fasesQuery = $fasesQuery->orderBy('nombre');
                }
            } catch (\Throwable $e) {
                $fasesQuery = $fasesQuery->orderBy('nombre');
            }
            $fases = $fasesQuery->get();

            return view('proyectos.edit', compact(
                'proyecto',
                'escuelas',
                'tiposProyecto',
                'lineasInvestigacion',
                'trls',
                'fases'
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

            $modoSimple = (bool)$request->boolean('modo_simple');

            if ($modoSimple) {
                // Validaciones mínimas para edición rápida
                $validated = $request->validate([
                    'titulo' => 'required|string|max:255',
                    'nombre_comercial' => 'nullable|string|max:255',
                    'descripcion' => 'nullable|string',
                    'objetivo' => 'nullable|string',
                    'fecha_inicio' => 'required|date',
                    'fecha_fin' => 'nullable|date|after:fecha_inicio',
                    'presupuesto' => 'nullable|numeric|min:0',
                    'id_escuela' => 'nullable|exists:escuela,id_escuela',
                    'escuelas_asociadas' => 'nullable|array',
                    'escuelas_asociadas.*' => 'integer|exists:escuela,id_escuela',
                ]);
            } else {
                // Validaciones completas (wizard) - CORREGIDAS
                $validated = $request->validate([
                    'titulo' => 'required|string|max:255',
                    'nombre_comercial' => 'nullable|string|max:255',
                    'descripcion' => 'required|string',
                    'objetivo' => 'nullable|string', // ✅ AGREGADO
                    'resumen_ejecutivo' => 'nullable|string', // ✅ AGREGADO
                    'problema' => 'required|string',
                    'beneficiario' => 'required|string',
                    'solucion' => 'required|string',
                    'fecha_inicio' => 'required|date',
                    'fecha_fin' => 'nullable|date|after:fecha_inicio',
                    'presupuesto' => 'nullable|numeric|min:0',
                    'id_escuela' => 'nullable|exists:escuela,id_escuela', // ✅ CAMBIADO A nullable
                    'id_fase' => 'nullable|exists:fases_ditt,id', // ✅ AGREGADO
                    'id_tipo_proyecto' => 'nullable|exists:tipo_proyecto,id_tipo_proyecto',
                    'id_trl' => 'nullable|exists:niveles_trl,id_nivel_trl', // ✅ CORREGIDO
                    'id_linea_investigacion' => 'required|exists:linea_investigacion,id_linea_investigacion',
                    'id_sublinea_investigacion' => 'required|exists:sub_linea_investigacion,id',
                    'escuelas_asociadas' => 'nullable|array', // ✅ AGREGADO
                    'escuelas_asociadas.*' => 'integer|exists:escuela,id_escuela', // ✅ AGREGADO
                ]);
            }

            DB::beginTransaction();

            // Actualizar campos comunes
            $proyecto->titulo = $validated['titulo'];
            $proyecto->nombre_comercial = $validated['nombre_comercial'] ?? null;
            $proyecto->descripcion = $validated['descripcion'] ?? null;
            $proyecto->objetivo = $validated['objetivo'] ?? null;
            $proyecto->fecha_inicio = $validated['fecha_inicio'];
            $proyecto->fecha_fin = $validated['fecha_fin'] ?? null;
            $proyecto->presupuesto = $validated['presupuesto'] ?? 0;
            $proyecto->id_escuela = $validated['id_escuela'] ?? null;

            if (!$modoSimple) {
                // Usar resumen ejecutivo del formulario si está presente, sino generarlo desde partes
                if (!empty($validated['resumen_ejecutivo'])) {
                    $proyecto->resumen_ejecutivo = $validated['resumen_ejecutivo'];
                } else {
                    // Resumen ejecutivo desde partes
                    $resumen_ejecutivo = "PROBLEMA:\n" . ($validated['problema'] ?? $request->input('problema')) . "\n\n";
                    $resumen_ejecutivo .= "BENEFICIARIO DIRECTO:\n" . ($validated['beneficiario'] ?? $request->input('beneficiario')) . "\n\n";
                    $resumen_ejecutivo .= "SOLUCIÓN PROPUESTA:\n" . ($validated['solucion'] ?? $request->input('solucion'));
                    $proyecto->resumen_ejecutivo = $resumen_ejecutivo;
                }
                $proyecto->id_tipo_proyecto = $validated['id_tipo_proyecto'] ?? null;
                $proyecto->id_fase = $validated['id_fase'] ?? null; // ✅ AGREGADO
                $proyecto->id_trl = $validated['id_trl'] ?? null;
                $proyecto->id_linea_investigacion = $validated['id_linea_investigacion'];

                if (!empty($validated['id_sublinea_investigacion'])) {
                    $proyecto->id_sublinea_investigacion = $validated['id_sublinea_investigacion'];
                }
            }

            $proyecto->save();

            // Guardar/actualizar resumen_proyecto en edición (modo completo)
            if (!$modoSimple) {
                $resumen = \App\Models\ResumenProyecto::firstOrNew(['id_proyecto' => $proyecto->id_proyecto]);
                $resumen->problema = $validated['problema'] ?? ($request->input('problema') ?? $resumen->problema);
                $resumen->beneficiario = $validated['beneficiario'] ?? ($request->input('beneficiario') ?? $resumen->beneficiario);
                $resumen->solucion_propuesta = $validated['solucion'] ?? ($request->input('solucion') ?? $resumen->solucion_propuesta);
                $resumen->activo = true;
                $resumen->save();
            }

            DB::commit();

            // Sincronizar escuelas asociadas (pivote)
            try {
                $escuelasAsociadas = collect((array)$request->input('escuelas_asociadas', []))
                    ->filter(fn($id) => is_numeric($id))
                    ->map(fn($id) => (int)$id)
                    ->unique()
                    ->values()
                    ->toArray();
                $proyecto->escuelas()->sync($escuelasAsociadas);
            } catch (\Throwable $e) {}

            if ($modoSimple) {
                return redirect()->route('proyectos.listar')
                    ->with('success', 'Proyecto actualizado (modo rápido).');
            }

            return redirect()->route('proyectos.show', $id)
                ->with('success', 'Proyecto actualizado exitosamente.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            
            return back()
                ->withErrors($e->errors())
                ->withInput();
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

    /**
     * Crear fases/unidades básicas si no existen
     */
    private function crearFasesBasicas(): void
    {
        $basicas = [
            ['nombre' => 'Dirección de Innovación y Transferencia Tecnológica', 'descripcion' => 'DITT', 'activo' => true, 'orden' => 1],
            ['nombre' => 'Incubadora', 'descripcion' => 'Unidad de incubación', 'activo' => true, 'orden' => 2],
            ['nombre' => 'Dirección de Investigación', 'descripcion' => 'Unidad de investigación', 'activo' => true, 'orden' => 3],
        ];
        foreach ($basicas as $f) {
            \App\Models\Fase::firstOrCreate(['nombre' => $f['nombre']], $f);
        }
    }
}
