<?php

namespace App\Http\Controllers;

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
     * Mostrar el formulario de registro
     */
    public function create()
    {
        try {
            // Obtener escuelas activas - usando campos exactos de tu BD
            $escuelas = Escuela::where('activo', true)
                              ->orderBy('nombre', 'asc')
                              ->get();
            
            // Si no hay escuelas, crear algunas básicas
            if ($escuelas->isEmpty()) {
                $this->crearEscuelasBasicas();
                $escuelas = Escuela::where('activo', true)->orderBy('nombre', 'asc')->get();
            }

            // Obtener tipos de proyecto (si existe la tabla)
            $tiposProyecto = [];
            try {
                if (DB::getSchemaBuilder()->hasTable('tipo_proyecto')) {
                    $tiposProyecto = TipoProyecto::where('activo', true)->get();
                }
            } catch (\Exception $e) {
                // Si no existe la tabla, continuar sin tipos
            }

            // Obtener estados de proyecto (si existe la tabla)
            $estadosProyecto = [];
            try {
                if (DB::getSchemaBuilder()->hasTable('estado_proyecto')) {
                    $estadosProyecto = EstadoProyecto::where('activo', true)->get();
                }
            } catch (\Exception $e) {
                // Si no existe la tabla, continuar sin estados
            }

            $sublineasInvestigacion = \App\Models\SublineaInvestigacion::select(['id as id_sublinea_investigacion', 'nombre', 'id_linea_investigacion'])
                ->where('activo', 1)
                ->orderBy('nombre')
                ->get();

            $oficinas = \App\Models\Oficina::orderBy('nombre', 'asc')->get();
            return view('proyectos.registro', compact('escuelas', 'tiposProyecto', 'estadosProyecto', 'sublineasInvestigacion', 'oficinas'));

        } catch (\Exception $e) {
            // Si hay error, devolver vista con arrays vacíos
            $sublineasInvestigacion = \App\Models\SublineaInvestigacion::select(['id as id_sublinea_investigacion', 'nombre', 'id_linea_investigacion'])
                ->where('activo', 1)
                ->orderBy('nombre')
                ->get();
            $oficinas = \App\Models\Oficina::orderBy('nombre', 'asc')->get();
            return view('proyectos.registro', [
                'escuelas' => collect([]),
                'tiposProyecto' => collect([]),
                'estadosProyecto' => collect([]),
                'sublineasInvestigacion' => $sublineasInvestigacion
            ])->withErrors(['error' => 'Error al cargar datos: ' . $e->getMessage()]);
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
            Escuela::create($escuela);
        }
    }

    /**
     * Almacenar nuevo proyecto
     */
    public function store(Request $request)
    {
        // Validación de datos
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'nombre_comercial' => 'nullable|string|max:255',
            'descripcion' => 'required|string',
            'resumen_ejecutivo' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after:fecha_inicio',
            'presupuesto' => 'nullable|numeric|min:0',
            'id_escuela' => 'required|exists:escuela,id_escuela',
            'id_tipo_proyecto' => 'nullable|exists:tipo_proyecto,id_tipo_proyecto',
        ], [
            'titulo.required' => 'El título del proyecto es obligatorio',
            'descripcion.required' => 'La descripción del proyecto es obligatoria',
            'resumen_ejecutivo.required' => 'El resumen ejecutivo es obligatorio',
            'fecha_inicio.required' => 'La fecha de inicio es obligatoria',
            'fecha_fin.after' => 'La fecha de fin debe ser posterior a la fecha de inicio',
            'id_escuela.required' => 'Debe seleccionar una escuela',
            'id_escuela.exists' => 'La escuela seleccionada no es válida',
            'presupuesto.numeric' => 'El presupuesto debe ser un número válido',
            'presupuesto.min' => 'El presupuesto no puede ser negativo'
        ]);

        try {
            DB::beginTransaction();

            // Crear nuevo proyecto
            $proyecto = new Proyecto();
            $proyecto->codigo = Proyecto::generarCodigo();
            $proyecto->titulo = $validated['titulo'];
            $proyecto->nombre_comercial = $validated['nombre_comercial'];
            $proyecto->descripcion = $validated['descripcion'];
            $proyecto->resumen_ejecutivo = $validated['resumen_ejecutivo'];
            $proyecto->fecha_inicio = $validated['fecha_inicio'];
            $proyecto->fecha_fin = $validated['fecha_fin'];
            $proyecto->presupuesto = $validated['presupuesto'] ?? 0;
            $proyecto->id_escuela = $validated['id_escuela'];
            $proyecto->id_tipo_proyecto = $validated['id_tipo_proyecto'];
            
            // Estado por defecto (puedes ajustar según tu lógica)
            $estadoInicial = EstadoProyecto::where('activo', true)->first();
            $proyecto->id_estado_proyecto = $estadoInicial ? $estadoInicial->id_estado_proyecto : 1;
            
            $proyecto->activo = true;
            $proyecto->save();

            DB::commit();

            return redirect()->route('proyecto.registro')
                           ->with('success', 'Proyecto registrado exitosamente. Código: ' . $proyecto->codigo);

        } catch (Exception $e) {
            DB::rollBack();
            
            return back()
                ->withErrors(['error' => 'Error al registrar el proyecto: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Mostrar lista de proyectos (opcional)
     */
    public function index()
    {
        $proyectos = Proyecto::with(['escuela', 'tipoProyecto', 'estadoProyecto'])
                            ->activos()
                            ->orderBy('created_at', 'desc')
                            ->paginate(10);

        return view('proyectos.index', compact('proyectos'));
    }

    /**
     * Mostrar proyecto específico
     */
    public function show($id)
    {
        $proyecto = Proyecto::with(['escuela', 'tipoProyecto', 'estadoProyecto', 'asesor'])
                           ->findOrFail($id);

        return view('proyectos.show', compact('proyecto'));
    }

    /**
     * API: Obtener proyectos en formato JSON
     */
    public function apiIndex()
    {
        try {
            $proyectos = Proyecto::with(['escuela', 'tipoProyecto', 'estadoProyecto'])
                                ->activos()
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
     * API: Crear proyecto via JSON
     */
    public function apiStore(Request $request)
    {
        try {
            $validated = $request->validate([
                'titulo' => 'required|string|max:255',
                'nombre_comercial' => 'nullable|string|max:255',
                'descripcion' => 'required|string',
                'resumen_ejecutivo' => 'required|string',
                'fecha_inicio' => 'required|date',
                'fecha_fin' => 'nullable|date|after:fecha_inicio',
                'presupuesto' => 'nullable|numeric|min:0',
                'id_escuela' => 'required|exists:escuela,id_escuela',
                'id_tipo_proyecto' => 'nullable|exists:tipo_proyecto,id_tipo_proyecto',
            ]);

            DB::beginTransaction();

            $proyecto = new Proyecto();
            $proyecto->codigo = Proyecto::generarCodigo();
            $proyecto->titulo = $validated['titulo'];
            $proyecto->nombre_comercial = $validated['nombre_comercial'];
            $proyecto->descripcion = $validated['descripcion'];
            $proyecto->resumen_ejecutivo = $validated['resumen_ejecutivo'];
            $proyecto->fecha_inicio = $validated['fecha_inicio'];
            $proyecto->fecha_fin = $validated['fecha_fin'];
            $proyecto->presupuesto = $validated['presupuesto'] ?? 0;
            $proyecto->id_escuela = $validated['id_escuela'];
            $proyecto->id_tipo_proyecto = $validated['id_tipo_proyecto'];
            
            $estadoInicial = EstadoProyecto::where('activo', true)->first();
            $proyecto->id_estado_proyecto = $estadoInicial ? $estadoInicial->id_estado_proyecto : 1;
            
            $proyecto->activo = true;
            $proyecto->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Proyecto creado exitosamente',
                'data' => $proyecto->load(['escuela', 'tipoProyecto', 'estadoProyecto'])
            ], 201);

        } catch (Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Error al crear proyecto: ' . $e->getMessage()
            ], 500);
        }
    }
}