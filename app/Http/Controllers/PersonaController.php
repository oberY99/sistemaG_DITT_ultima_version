<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\Estudiante;
use App\Models\DocenteEscuela;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PersonaController extends Controller
{
    /**
     * Búsqueda AJAX de persona por DNI
     */
    public function buscarPorDni(Request $request)
    {
        $dni = $request->query('dni');
        if (!$dni || strlen($dni) !== 8) {
            return response()->json(['success' => false, 'message' => 'DNI inválido'], 400);
        }
        $persona = \App\Models\Persona::where('nro_doc', $dni)->first();
        if ($persona) {
            return response()->json([
                'success' => true,
                'id_persona' => $persona->id_persona,
                'nombre' => $persona->nombres,
                'apellidos' => $persona->apellidos ?? '',
                'nombre_completo' => trim($persona->nombres . ' ' . ($persona->apellidos ?? '')),
            ]);
        } else {
            return response()->json(['success' => false, 'message' => 'No se encontró persona con ese DNI'], 404);
        }
    }

    /**
     * Registro rápido de persona (modal)
     * Espera: id_tipo_doc_person, nro_doc, nombres, id_genero, id_tipo_persona, correo, telefono
     * Devuelve JSON con success y datos de la persona
     */
    public function registroRapido(Request $request)
    {
        // Cargar cargos administrativos para el select (solo si es una petición GET para mostrar formulario)
        if ($request->isMethod('get')) {
            $cargos = \App\Models\CargoAdministrativo::orderBy('nombre')->get();
            return view('proyectos.registro', compact('cargos'));
        }
        // Iniciar transacción para asegurar consistencia
        DB::beginTransaction();
        
        try {
            // Depuración: Registrar los datos de la solicitud
            Log::info('Datos de la solicitud:', $request->all());
            Log::info('Tipo de persona:', ['id_tipo_persona' => $request->id_tipo_persona]);
            // Primero validamos el tipo de persona
            $request->validate([
                'id_tipo_persona' => 'required|exists:tipo_persona,id_tipo_persona'
            ]);

            // Validación básica para todos los tipos de persona
            $baseRules = [
                'id_tipo_doc_person' => 'required|exists:tipo_doc_person,id_tipo_doc_person',
                'nro_doc'            => 'required|digits:8|unique:persona,nro_doc',
                'nombres'            => 'required|string|max:255',
                'fecha_nacimiento'   => 'required|date',
                'id_genero'          => 'required|exists:genero,id_genero',
                'correo'             => 'required|email|max:150|unique:persona,correo',
                'telefono'           => 'required|string|max:20',
            ];

            // Validación específica según tipo de persona
            $esEstudiante = $request->id_tipo_persona == 1;
            $esDocente = $request->id_tipo_persona == 2;
            $esAdministrativo = $request->id_tipo_persona == 3;
            $esExterno = $request->id_tipo_persona == 4;
            
            // Depuración: Registrar el tipo de persona recibido
            Log::info('Tipo de persona recibido:', [
                'id_tipo_persona' => $request->id_tipo_persona,
                'esEstudiante' => $esEstudiante,
                'esDocente' => $esDocente,
                'esAdministrativo' => $esAdministrativo,
                'esExterno' => $esExterno,
                'todos_los_datos' => $request->all()
            ]);
            
            // Reglas para cada tipo de persona
            if ($esDocente || $esEstudiante) {
                $baseRules['id_escuela'] = 'required|exists:escuela,id_escuela';
                
                // Validar código de estudiante solo para estudiantes
                if ($esEstudiante) {
                    $baseRules['codigo_estudiante'] = 'required|string|max:20|unique:estudiante,codigo';
                }
            }
            
            // Validar cargo solo para Administrativos (3)
            if ($esAdministrativo) {
                $baseRules['cargo'] = 'required|string|max:100';
                Log::info('Aplicando validación de cargo para Administrativo');
                Log::info('Datos del cargo recibidos:', ['cargo' => $request->cargo]);
            } else {
                Log::info('No se aplica validación de cargo para este tipo de persona: ' . $request->id_tipo_persona);
                // Si el cargo está presente pero no es requerido, lo eliminamos de la solicitud
                if ($request->has('cargo')) {
                    $request->request->remove('cargo');
                }
                // Asegurarse de que no haya reglas de validación para cargo
                if (isset($baseRules['cargo'])) {
                    unset($baseRules['cargo']);
                }
            }
            
            // Depuración: Registrar las reglas de validación que se aplicarán
            Log::info('Reglas de validación a aplicar:', $baseRules);
            Log::info('Datos recibidos en la solicitud:', $request->all());

            try {
                // Validar los datos
                $data = $request->validate($baseRules);
                Log::info('Validación exitosa. Datos validados:', $data);
            } catch (\Illuminate\Validation\ValidationException $e) {
                Log::error('Error de validación:', [
                    'errors' => $e->errors(),
                    'request_data' => $request->all(),
                    'validation_rules' => $baseRules
                ]);
                throw $e;
            }

            // Crear la persona
            $persona = new \App\Models\Persona();
            $persona->fill([
                'id_tipo_doc_person' => $data['id_tipo_doc_person'],
                'nro_doc' => $data['nro_doc'],
                'nombres' => $data['nombres'],
                'fecha_nacimiento' => $data['fecha_nacimiento'],
                'id_genero' => $data['id_genero'],
                'id_tipo_persona' => $data['id_tipo_persona'] ?? 4, // 4 = Externo
                'correo' => $data['correo'],
                'telefono' => $data['telefono'],
                'activo' => true
            ]);
            $persona->save();

            $responseData = [
                'success' => true,
                'persona' => [
                    'id_persona' => $persona->id_persona,
                    'nombres' => $persona->nombres,
                    'nro_doc' => $persona->nro_doc,
                    'correo' => $persona->correo,
                    'telefono' => $persona->telefono
                ]
            ];

            // Si es docente, crear el registro en docente_escuela
            if ($esDocente) {
                // Asegurarse de que el campo cargo no se envíe para docentes
                if (isset($data['cargo']) && $request->id_tipo_persona != 1) {
                    unset($data['cargo']);
                }
                // Crear registro en docente_escuela con solo los campos necesarios
                $docenteEscuela = new \App\Models\DocenteEscuela([
                    'id_persona' => $persona->id_persona,
                    'id_escuela' => $data['id_escuela']
                ]);
                
                // Solo establecer el campo cargo si es Administrador (tipo_persona = 1)
                if ($request->id_tipo_persona == 1 && isset($data['cargo'])) {
                    $docenteEscuela->cargo = $data['cargo'];
                }
                $docenteEscuela->save();

                $responseData['docente_escuela'] = [
                    'id_escuela' => $docenteEscuela->id_escuela,
                    'cargo' => $docenteEscuela->cargo
                ];
            }
            // Si es estudiante, crear el registro en la tabla estudiante
            elseif ($esEstudiante) {
                // Asegurarse de que el campo cargo no se envíe para estudiantes
                if (isset($data['cargo'])) {
                    unset($data['cargo']);
                }
                
                // Depuración: Registrar los datos recibidos
                Log::info('Datos recibidos para estudiante:', [
                    'codigo_estudiante' => $request->codigo_estudiante,
                    'id_persona' => $persona->id_persona,
                    'id_escuela' => $data['id_escuela'] ?? null,
                    'todos_los_datos' => $request->all()
                ]);
                
                // Crear registro de estudiante
                $estudiante = new \App\Models\Estudiante([
                    'id_persona' => $persona->id_persona,
                    'id_escuela' => $data['id_escuela'],
                    'codigo' => $request->codigo_estudiante, // Usar el código de estudiante proporcionado
                    // Nota: Se han eliminado los campos que no existen en la tabla
                ]);
                $estudiante->save();

                $responseData['estudiante'] = [
                    'id_estudiante' => $estudiante->id_estudiante,
                    'id_escuela' => $estudiante->id_escuela,
                    'codigo' => $estudiante->codigo
                ];
            }

            // Si es administrativo, crear el registro en la tabla administrativo
            elseif ($esAdministrativo) {
                // Depuración: Registrar los datos recibidos
                Log::info('Datos recibidos para administrativo:', [
                    'id_persona' => $persona->id_persona,
                    'id_oficina' => $request->id_oficina ?? null,
                    'id_cargo' => $request->cargo ?? null,
                    'todos_los_datos' => $request->all()
                ]);

                $administrativo = new \App\Models\Administrativo([
                    'id_persona' => $persona->id_persona,
                    'id_oficina' => $request->id_oficina ?? null,
                    'id_cargo' => $request->cargo,
                    'activo' => true
                ]);
                $administrativo->save();

                $responseData['administrativo'] = [
                    'id_administrativo' => $administrativo->id_administrativo,
                    'id_oficina' => $administrativo->id_oficina,
                    'id_cargo' => $administrativo->id_cargo
                ];
            }

            // Si todo salió bien, confirmar la transacción
            DB::commit();

            return response()->json($responseData);

        } catch (\Illuminate\Validation\ValidationException $ve) {
            DB::rollBack();
            return response()->json([
                'success' => false, 
                'message' => 'Error de validación',
                'errors' => $ve->errors()
            ], 422);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error en registroRapido: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Error al guardar los datos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**


     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }


}
