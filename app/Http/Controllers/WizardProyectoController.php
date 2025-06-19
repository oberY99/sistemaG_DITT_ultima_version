<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Proyecto;
use App\Models\Vinculacion;
use App\Models\InstitucionColaboradora;
use App\Models\Persona;
use App\Models\Integrante;

class WizardProyectoController extends Controller
{
    /**
     * Store a newly created proyecto from wizard
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        // Ensure the request is JSON
        if (!$request->expectsJson()) {
            $request->headers->set('Accept', 'application/json');
        }

        // Validate the request data
        $validator = Validator::make($request->all(), [
            // Proyecto data
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
            'problema' => 'required|string',
            'objetivo_general' => 'required|string',
            'justificacion' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after:fecha_inicio',
            'id_escuela' => 'required|exists:escuela,id_escuela',
            'id_tipo_proyecto' => 'required|exists:tipo_proyecto,id_tipo_proyecto',
            'id_estado_proyecto' => 'sometimes|exists:estado_proyecto,id_estado_proyecto',
            'id_linea_investigacion' => 'required|exists:linea_investigacion,id_linea_investigacion',
            'nombre_comercial' => 'nullable|string|max:255',
            'resumen_ejecutivo' => 'nullable|string',
            'presupuesto' => 'nullable|numeric|min:0',
            'id_trl' => 'nullable|exists:trl,id_trl',
            'palabras_clave' => 'nullable|string|max:255',
            'codigo' => 'nullable|string|max:50|unique:proyecto,codigo',
            'activo' => 'boolean',
            
            // Vinculacion data
            'vinculacion' => 'required|array',
            'vinculacion.oer' => 'required|array|min:1',
            'vinculacion.aer' => 'required|array|min:1',
            'vinculacion.ods' => 'required|array|min:1',
            'vinculacion.instituciones' => 'required|array|min:1',
            'vinculacion.instituciones.*.tipo' => 'required|string|max:255',
            'vinculacion.instituciones.*.nombre' => 'required|string|max:255',
            'vinculacion.instituciones.*.representante' => 'required|string|max:255',
            'vinculacion.instituciones.*.cargo' => 'nullable|string|max:255',
            'vinculacion.instituciones.*.email' => 'nullable|email|max:255',
            'vinculacion.instituciones.*.telefono' => 'nullable|string|max:20',
            'vinculacion.instituciones.*.direccion' => 'nullable|string|max:500',
            
            // Integrantes data
            'integrantes' => 'required|array|min:1',
            'integrantes.*.dni' => 'required|string|max:8',
            'integrantes.*.nombres' => 'required|string|max:255',
            'integrantes.*.apellidos' => 'required|string|max:255',
            'integrantes.*.email' => 'required|email|max:255',
            'integrantes.*.telefono' => 'nullable|string|max:20',
            'integrantes.*.rol' => 'required|string|in:docente,estudiante,externo',
            'integrantes.*.es_responsable' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Error de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        
        try {
            // 1. Crear el proyecto
            $proyectoData = $request->only([
                'titulo', 'descripcion', 'problema', 'objetivo_general', 'justificacion',
                'fecha_inicio', 'fecha_fin', 'id_escuela', 'id_tipo_proyecto', 'id_estado_proyecto',
                'id_linea_investigacion', 'nombre_comercial', 'resumen_ejecutivo', 'presupuesto',
                'id_trl', 'palabras_clave', 'codigo'
            ]);
            
            // Set default values if not provided
            $proyectoData['activo'] = $request->input('activo', true);
            $proyectoData['codigo'] = $proyectoData['codigo'] ?? 'PROY-' . strtoupper(uniqid());
            
            $proyecto = Proyecto::create($proyectoData);
            
            // 2. Crear la vinculación
            $vinculacionData = $request->input('vinculacion');
            $vinculacion = $proyecto->vinculacion()->create([
                'oer' => $vinculacionData['oer'],
                'aer' => $vinculacionData['aer'],
                'ods' => $vinculacionData['ods'],
                'instituciones' => $vinculacionData['instituciones']
            ]);
            
            // 3. Procesar instituciones colaboradoras
            if (!empty($vinculacionData['instituciones'])) {
                foreach ($vinculacionData['instituciones'] as $institucionData) {
                    $vinculacion->institucionesColaboradoras()->create([
                        'tipo' => $institucionData['tipo'],
                        'nombre' => $institucionData['nombre'],
                        'representante' => $institucionData['representante'],
                        'cargo' => $institucionData['cargo'] ?? null,
                        'email' => $institucionData['email'] ?? null,
                        'telefono' => $institucionData['telefono'] ?? null,
                        'direccion' => $institucionData['direccion'] ?? null,
                    ]);
                }
            }
            
            // 4. Procesar integrantes
            if (!empty($request->input('integrantes'))) {
                foreach ($request->input('integrantes') as $integranteData) {
                    // Buscar o crear persona
                    $persona = Persona::firstOrCreate(
                        ['nro_doc' => $integranteData['dni']],
                        [
                            'nombres' => $integranteData['nombres'],
                            'apellidos' => $integranteData['apellidos'],
                            'email' => $integranteData['email'],
                            'telefono' => $integranteData['telefono'] ?? null,
                        ]
                    );
                    
                    // Crear relación con el proyecto
                    $proyecto->integrantes()->create([
                        'id_persona' => $persona->id_persona,
                        'rol' => $integranteData['rol'],
                        'es_responsable' => $integranteData['es_responsable'] ?? false,
                        'fecha_inicio' => now(),
                        'activo' => true
                    ]);
                }
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Proyecto creado exitosamente',
                'data' => [
                    'proyecto_id' => $proyecto->id_proyecto,
                    'codigo' => $proyecto->codigo
                ]
            ], 201);
            
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error al guardar proyecto desde wizard: ' . $e->getMessage());
            \Log::error($e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la solicitud',
                'error' => config('app.debug') ? $e->getMessage() : 'Error interno del servidor'
            ], 500);
        }
    }
    
    /**
     * Update an existing proyecto from wizard
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        // Similar to store but for updates
        // Implementation would follow the same pattern as store()
        // but with proper update logic for each model
    }
}
