<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Escuela;
use App\Models\TipoProyecto;
use App\Models\EstadoProyecto;
use App\Models\Colaboracion; // ✅ CORREGIDO: Usar Colaboracion en lugar de Vinculacion
use App\Models\LineaInvestigacion;
use App\Models\Trl;
use App\Models\Integrante; // ✅ AGREGADO: Para manejar integrantes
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

            // ✅ AGREGADO: Cargar líneas de investigación activas
            $lineasInvestigacion = collect([]);
            try {
                if (DB::getSchemaBuilder()->hasTable('linea_investigacion')) {
                    $lineasInvestigacion = \App\Models\LineaInvestigacion::orderBy('nombre', 'asc')->get();
                }
            } catch (\Exception $e) {
                // Si no existe la tabla, continuar sin líneas
            }

            // ✅ CORREGIDO: SÍ cargar TRL (esta columna SÍ existe)
            $trls = collect([]);
            try {
                $trls = Trl::orderBy('id', 'asc')->get();
            } catch (\Exception $e) {
                // Si hay error, continuar con colección vacía
            }

            return view('proyectos.registro', compact(
                'escuelas', 
                'tiposProyecto',
                'lineasInvestigacion', // Pasar líneas a la vista
                'trls'
            ));

        } catch (\Exception $e) {
            // Si hay error, devolver vista con arrays vacíos
            return view('proyectos.registro', [
                'escuelas' => collect([]),
                'tiposProyecto' => collect([]),
                'lineasInvestigacion' => collect([]),
                'trls' => collect([])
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
        // ✅ VALIDACIONES CORREGIDAS - Solo campos que REALMENTE existen en BD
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
            'id_trl' => 'nullable|exists:trl,id', // Corregido: columna correcta para TRL
            'id_linea_investigacion' => 'required|exists:linea_investigacion,id_linea_investigacion', // NUEVO
            'integrantes' => 'required|json',
        ], [
            // ✅ MENSAJES PERSONALIZADOS CORREGIDOS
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

        // ✅ VALIDAR QUE HAY AL MENOS UN INTEGRANTE
        $integrantes = json_decode($validated['integrantes'], true);
        if (empty($integrantes) || count($integrantes) === 0) {
            return back()->withErrors(['integrantes' => 'Debe agregar al menos un integrante al proyecto'])->withInput();
        }

        try {
            DB::beginTransaction();

            // ✅ CREAR NUEVO PROYECTO - Solo campos que REALMENTE existen en BD
            $proyecto = new Proyecto();
            $proyecto->codigo = Proyecto::generarCodigo();
            $proyecto->titulo = $validated['titulo'];
            $proyecto->nombre_comercial = $validated['nombre_comercial'];
            $proyecto->descripcion = $validated['descripcion'];
            
            // ✅ COMBINAR PROBLEMA, BENEFICIARIO Y SOLUCIÓN EN RESUMEN_EJECUTIVO
            $resumen_ejecutivo = "PROBLEMA:\n" . $validated['problema'] . "\n\n";
            $resumen_ejecutivo .= "BENEFICIARIO DIRECTO:\n" . $validated['beneficiario'] . "\n\n";
            $resumen_ejecutivo .= "SOLUCIÓN PROPUESTA:\n" . $validated['solucion'];
            $proyecto->resumen_ejecutivo = $resumen_ejecutivo;
            
            $proyecto->fecha_inicio = $validated['fecha_inicio'];
            $proyecto->fecha_fin = $validated['fecha_fin'];
            $proyecto->presupuesto = $validated['presupuesto'] ?? 0;
            $proyecto->id_escuela = $validated['id_escuela'];
            $proyecto->id_tipo_proyecto = $validated['id_tipo_proyecto'];
            $proyecto->id_trl = $validated['id_trl'] ?? null;
            $proyecto->id_linea_investigacion = $validated['id_linea_investigacion']; // NUEVO
            
            // ✅ CAMPO ID_ASESOR - NULL por defecto (SÍ existe en BD)
            $proyecto->id_asesor = null;
            
            // ✅ CAMPOS ADICIONALES que SÍ existen en BD
            $proyecto->nro_celular = null;
            $proyecto->correo = null;
            
            // ✅ ESTADO POR DEFECTO
            try {
                $estadoInicial = EstadoProyecto::where('activo', true)->first();
                $proyecto->id_estado_proyecto = $estadoInicial ? $estadoInicial->id_estado_proyecto : 1;
            } catch (\Exception $e) {
                $proyecto->id_estado_proyecto = 1; // Estado por defecto
            }
            
            $proyecto->activo = true;
            $proyecto->save();

            // ✅ PROCESAR INTEGRANTES
            if (!empty($integrantes)) {
                $resultado = $proyecto->agregarIntegrantesDesdeStorage($integrantes);
                if ($resultado['total_errores'] > 0) {
                    DB::rollBack();
                    return back()->withErrors(['integrantes' => implode(', ', $resultado['errores'])])->withInput();
                }
            }

            DB::commit();

            // ✅ REDIRIGIR CON ÉXITO Y PROYECTO_ID EN SESIÓN
            return redirect()->route('proyecto.registro')
                            ->with('success', 'Proyecto registrado exitosamente. Código: ' . $proyecto->codigo)
                            ->with('proyecto_id', $proyecto->id_proyecto); // ✅ USAR id_proyecto

        } catch (Exception $e) {
            DB::rollBack();
            
            return back()
                ->withErrors(['error' => 'Error al registrar el proyecto: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * ✅ CORREGIDO: Mostrar formulario de vinculación (SIN DUPLICADOS)
     */
    public function createVinculacion($id)
    {
        try {
            // ✅ BUSCAR PROYECTO POR id_proyecto (clave primaria correcta)
            $proyecto = Proyecto::with(['escuela', 'vinculacion'])->where('id_proyecto', $id)->firstOrFail();
            
            // ✅ VERIFICAR SI YA EXISTE VINCULACIÓN USANDO LA RELACIÓN CORRECTA
            $vinculacionExistente = $proyecto->vinculacion;
            
            // Consultar OER activos
            $oers = \App\Models\Oer::orderBy('nombre')->get();
            // Consultar AER activos
            $aers = \App\Models\Aer::orderBy('nombre')->get();

            // Obtener todos los ODS
            $ods = \App\Models\Ods::orderBy('nombre')->get();
            return view('proyectos.vinculacion', compact('proyecto', 'vinculacionExistente', 'oers', 'aers', 'ods'));
            
        } catch (\Exception $e) {
            return redirect()->route('proyecto.registro')
                            ->withErrors(['error' => 'No se pudo cargar el formulario de vinculación: ' . $e->getMessage()]);
        }
    }

    /**
     * ✅ CORREGIDO: Almacenar datos de vinculación (SIN DUPLICADOS)
                    'nombre_apellido_asesores_mentores' => $validated['nombre_apellido_asesores_mentores'],
                    'institucion_asesores_mentores' => $validated['institucion_asesores_mentores'],
                    'telefono_asesores_mentores' => $validated['telefono_asesores_mentores'],
                    'observaciones' => $validated['observaciones'],
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );

            DB::commit();

            return redirect()->route('vinculacion.create', $id)->with([
                'success' => 'Vinculación guardada exitosamente para el proyecto: ' . $proyecto->codigo
            ]);

        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error al registrar la vinculación: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Listar proyectos
     */
    public function index()
    {
        try {
            $proyectos = Proyecto::with(['escuela', 'tipoProyecto', 'estadoProyecto', 'vinculacion'])
                                ->activos()
                                ->orderBy('created_at', 'desc')
                                ->paginate(10);

            return view('proyectos.index', compact('proyectos'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al cargar proyectos: ' . $e->getMessage()]);
        }
    }

    /**
     * Mostrar proyecto específico
     */
    public function show($id)
    {
        try {
            $proyecto = Proyecto::with(['escuela', 'tipoProyecto', 'estadoProyecto', 'vinculacion'])
                               ->where('id_proyecto', $id)
                               ->firstOrFail();

            return view('proyectos.show', compact('proyecto'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al cargar proyecto: ' . $e->getMessage()]);
        }
    }

    /**
     * API: Obtener proyectos en formato JSON
     */
    public function apiIndex()
    {
        try {
            $proyectos = Proyecto::with(['escuela', 'tipoProyecto', 'estadoProyecto', 'vinculacion'])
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
}